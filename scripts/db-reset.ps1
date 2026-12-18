[CmdletBinding()]
param(
    [switch]$Test
)

$ErrorActionPreference = "Stop"
Set-StrictMode -Version Latest

# This script is deliberately restricted to the disposable PHPUnit database.
# It must never reset the application database or run application seeders.
if (-not $Test) {
    throw "Operasi dibatalkan. Script ini khusus database uji. Jalankan dengan -Test untuk menargetkan ppid_test."
}

$DatabaseName = "ppid_test"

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

$mysql = if ($env:MYSQL_BIN) { $env:MYSQL_BIN } else { "E:\xampp\mysql\bin\mysql.exe" }
if (-not (Test-Path -LiteralPath $mysql -PathType Leaf)) {
    $resolved = Get-Command mysql.exe -ErrorAction SilentlyContinue
    if (-not $resolved) { $resolved = Get-Command mysql -ErrorAction SilentlyContinue }
    if ($resolved) { $mysql = $resolved.Source } else { throw "mysql executable tidak ditemukan. Set MYSQL_BIN atau periksa instalasi XAMPP." }
}

foreach ($requiredFile in @("database/schema.sql", "database/vendor-shield.sql")) {
    if (-not (Test-Path -LiteralPath $requiredFile -PathType Leaf)) {
        throw "$requiredFile tidak ditemukan. Jalankan dari root repository."
    }
}

$mysqlUser = if ($env:MYSQL_USER) { $env:MYSQL_USER } else { Get-LocalEnvValue "database.default.username" "root" }
$mysqlPassword = if ($env:MYSQL_PWD) { $env:MYSQL_PWD } else { Get-LocalEnvValue "database.default.password" "" }
$mysqlHost = if ($env:MYSQL_HOST) { $env:MYSQL_HOST } else { Get-LocalEnvValue "database.default.hostname" "127.0.0.1" }
$mysqlPort = if ($env:MYSQL_PORT) { $env:MYSQL_PORT } else { Get-LocalEnvValue "database.default.port" "3306" }
$env:MYSQL_PWD = $mysqlPassword
$mysqlArgs = @("-u", $mysqlUser, "-h", $mysqlHost, "-P", $mysqlPort)

Write-Host "TARGET TERKUNCI: $DatabaseName (database uji)" -ForegroundColor Yellow
Write-Host "Database aplikasi 'ppid' tidak akan disentuh. Seeder aplikasi tidak dijalankan oleh script ini." -ForegroundColor Yellow

& $mysql @mysqlArgs -e "CREATE DATABASE IF NOT EXISTS ppid_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
if ($LASTEXITCODE -ne 0) { throw "Gagal membuat/mengakses database ppid_test." }

$tables = & $mysql @mysqlArgs --batch --skip-column-names ppid_test -e "SHOW TABLES;"
if ($LASTEXITCODE -ne 0) { throw "Gagal membaca tabel database ppid_test." }

foreach ($tableName in $tables) {
    $tableName = "$tableName".Trim()
    if ($tableName -and $tableName -match '^[A-Za-z0-9_]+$') {
        & $mysql @mysqlArgs ppid_test -e "SET FOREIGN_KEY_CHECKS=0; DROP TABLE IF EXISTS `"$tableName`"; SET FOREIGN_KEY_CHECKS=1;"
        if ($LASTEXITCODE -ne 0) { throw "Gagal menghapus tabel $tableName dari ppid_test." }
    }
}

& $mysql @mysqlArgs --default-character-set=utf8mb4 ppid_test -e "source database/vendor-shield.sql"
if ($LASTEXITCODE -ne 0) { throw "Gagal mengimpor vendor-shield.sql ke ppid_test." }

& $mysql @mysqlArgs --default-character-set=utf8mb4 ppid_test -e "source database/schema.sql"
if ($LASTEXITCODE -ne 0) { throw "Gagal mengimpor database/schema.sql ke ppid_test." }

& $mysql @mysqlArgs ppid_test -e "SELECT DATABASE() AS target_database, COUNT(*) AS jumlah_tabel FROM information_schema.tables WHERE table_schema=DATABASE(); SHOW TABLES;"
if ($LASTEXITCODE -ne 0) { throw "Verifikasi database uji gagal." }

Write-Host "Reset skema database uji ppid_test selesai. Tidak ada seeder yang dijalankan." -ForegroundColor Green
