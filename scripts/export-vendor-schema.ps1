[CmdletBinding()]
param(
    [string]$DatabaseName = "ppid"
)

$ErrorActionPreference = "Stop"
Set-StrictMode -Version Latest

if ($DatabaseName -notmatch '^[A-Za-z0-9_]+$') {
    throw "Nama database tidak valid: $DatabaseName"
}

function Get-LocalEnvValue {
    param([string]$Name, [string]$Default = "")
    if (-not (Test-Path -LiteralPath ".env" -PathType Leaf)) {
        return $Default
    }

    foreach ($line in Get-Content -LiteralPath ".env") {
        if ($line -match "^\s*$([regex]::Escape($Name))\s*=\s*(.*?)\s*$") {
            $value = $Matches[1].Trim()
            if ($value.Length -ge 2) {
                if (($value.StartsWith("'") -and $value.EndsWith("'")) -or ($value.StartsWith('"') -and $value.EndsWith('"'))) {
                    $value = $value.Substring(1, $value.Length - 2)
                }
            }
            return $value
        }
    }

    return $Default
}

$configuredDatabase = Get-LocalEnvValue "database.default.database" "ppid"
if ($configuredDatabase -ne $DatabaseName) {
    throw "DatabaseName harus sama dengan database.default.database pada .env. .env=$configuredDatabase, parameter=$DatabaseName."
}

$mysql = if ($env:MYSQL_BIN) { $env:MYSQL_BIN } else { "E:\xampp\mysql\bin\mysql.exe" }
$mysqldump = if ($env:MYSQLDUMP_BIN) { $env:MYSQLDUMP_BIN } else { "E:\xampp\mysql\bin\mysqldump.exe" }

if (-not (Test-Path -LiteralPath $mysql -PathType Leaf)) {
    $resolved = Get-Command mysql.exe -ErrorAction SilentlyContinue
    if (-not $resolved) { $resolved = Get-Command mysql -ErrorAction SilentlyContinue }
    if ($resolved) { $mysql = $resolved.Source } else { throw "mysql executable tidak ditemukan." }
}
if (-not (Test-Path -LiteralPath $mysqldump -PathType Leaf)) {
    $resolved = Get-Command mysqldump.exe -ErrorAction SilentlyContinue
    if (-not $resolved) { $resolved = Get-Command mysqldump -ErrorAction SilentlyContinue }
    if ($resolved) { $mysqldump = $resolved.Source } else { throw "mysqldump executable tidak ditemukan." }
}
if (-not (Test-Path -LiteralPath "vendor/autoload.php" -PathType Leaf)) {
    throw "Dependensi Composer belum terpasang. Jalankan scripts/update-dependencies.ps1."
}
if (-not (Test-Path -LiteralPath "database/schema.sql" -PathType Leaf)) {
    throw "Jalankan script dari root repository."
}

$mysqlUser = if ($env:MYSQL_USER) { $env:MYSQL_USER } else { Get-LocalEnvValue "database.default.username" "root" }
$mysqlPassword = if ($env:MYSQL_PWD) { $env:MYSQL_PWD } else { Get-LocalEnvValue "database.default.password" "" }
$mysqlHost = if ($env:MYSQL_HOST) { $env:MYSQL_HOST } else { Get-LocalEnvValue "database.default.hostname" "127.0.0.1" }
$mysqlPort = if ($env:MYSQL_PORT) { $env:MYSQL_PORT } else { Get-LocalEnvValue "database.default.port" "3306" }
$env:MYSQL_PWD = $mysqlPassword
$mysqlArgs = @("-u", $mysqlUser, "-h", $mysqlHost, "-P", $mysqlPort)

& $mysql @mysqlArgs -e "CREATE DATABASE IF NOT EXISTS ${DatabaseName} CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
if ($LASTEXITCODE -ne 0) { throw "Tidak dapat membuka database $DatabaseName." }

$existing = & $mysql @mysqlArgs --batch --skip-column-names $DatabaseName -e "SHOW TABLES;"
if ($LASTEXITCODE -ne 0) { throw "Tidak dapat memeriksa database $DatabaseName." }
if (@($existing).Count -gt 0) {
    throw "Database $DatabaseName harus kosong sebelum ekspor migrasi resmi Shield/Settings. Tabel ditemukan: $($existing -join ', ')."
}

php spark migrate -n "CodeIgniter\Shield"
if ($LASTEXITCODE -ne 0) { throw "Migrasi resmi Shield gagal." }

php spark migrate -n "CodeIgniter\Settings"
if ($LASTEXITCODE -ne 0) { throw "Migrasi resmi Settings gagal." }

$tables = & $mysql @mysqlArgs --batch --skip-column-names $DatabaseName -e "SHOW TABLES;"
if ($LASTEXITCODE -ne 0) { throw "Tidak dapat memverifikasi tabel hasil migrasi." }
$required = @("users", "auth_identities", "auth_groups_users", "auth_logins", "settings")
foreach ($name in $required) {
    if ($tables -notcontains $name) {
        throw "Tabel paket wajib '$name' tidak ditemukan. Periksa versi paket dan migrasinya."
    }
}

$outFile = "database/vendor-shield.sql"
$dataFile = "database/vendor-migrations-data.sql"
& $mysqldump @mysqlArgs --no-data --skip-add-drop-table --skip-triggers --skip-comments --skip-set-charset --result-file=$outFile $DatabaseName
if ($LASTEXITCODE -ne 0) { throw "Ekspor struktur vendor-shield.sql gagal." }

# Keep CI4's migration ledger rows so future official package migrations do not rerun.
& $mysqldump @mysqlArgs --no-create-info --skip-triggers --skip-comments --skip-set-charset --result-file=$dataFile $DatabaseName migrations
if ($LASTEXITCODE -ne 0) { throw "Ekspor data migration ledger gagal." }

$sql = [System.IO.File]::ReadAllText((Resolve-Path $outFile))
$migrationData = [System.IO.File]::ReadAllText((Resolve-Path $dataFile))
$sql = $sql + [Environment]::NewLine + $migrationData
Remove-Item -LiteralPath $dataFile -Force

$sql = $sql.Replace("utf8mb4_general_ci", "utf8mb4_unicode_ci")
$sql = $sql.Replace("utf8mb4_0900_ai_ci", "utf8mb4_unicode_ci")
$sql = $sql.Replace("utf8mb4_uca1400_ai_ci", "utf8mb4_unicode_ci")

# MySQL 5.7 rejects explicit DEFAULT clauses on TEXT/BLOB columns.
# Nullable columns already receive an implicit NULL default on both engines.
$sql = [regex]::Replace(
    $sql,
    '(?im)^(\s*`[^`]+`\s+(?:tinytext|text|mediumtext|longtext)\b[^,\r\n]*?)\s+DEFAULT\s+NULL(,?)\s*
$encoding = New-Object System.Text.UTF8Encoding -ArgumentList $false
[System.IO.File]::WriteAllText((Resolve-Path $outFile), $sql, $encoding)

if (
    $sql -notmatch 'CREATE TABLE' -or
    $sql.Contains('utf8mb4_0900_ai_ci') -or
    $sql.Contains('utf8mb4_uca1400_ai_ci') -or
    $sql -match '(?im)^\s*`[^`]+`\s+(?:tinytext|text|mediumtext|longtext)\b[^,\r\n]*\s+DEFAULT\s+'
) {
    Remove-Item -LiteralPath $outFile -Force
    throw "Hasil ekspor tidak memenuhi format kompatibilitas docs/12 §12.9."
}

Write-Host "Skema resmi Shield/Settings diekspor ke $outFile." -ForegroundColor Green
Write-Host "Tabel hasil migrasi: $($tables -join ', ')"
,
    '$1$2'
)
$encoding = New-Object System.Text.UTF8Encoding -ArgumentList $false
[System.IO.File]::WriteAllText((Resolve-Path $outFile), $sql, $encoding)

if ($sql -notmatch 'CREATE TABLE' -or $sql.Contains('utf8mb4_0900_ai_ci') -or $sql.Contains('utf8mb4_uca1400_ai_ci')) {
    Remove-Item -LiteralPath $outFile -Force
    throw "Hasil ekspor tidak memenuhi format kompatibilitas docs/12 §12.9."
}

Write-Host "Skema resmi Shield/Settings diekspor ke $outFile." -ForegroundColor Green
Write-Host "Tabel hasil migrasi: $($tables -join ', ')"
