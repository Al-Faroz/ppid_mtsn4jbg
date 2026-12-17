[CmdletBinding()]
param(
    [string]$DatabaseName = "ppid",
    [switch]$Test,
    [switch]$SkipSeeder
)

$ErrorActionPreference = "Stop"
Set-StrictMode -Version Latest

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

if ($Test) {
    $DatabaseName = "ppid_test"
}

if ($DatabaseName -notmatch '^[A-Za-z0-9_]+$') {
    throw "Nama database tidak valid: $DatabaseName"
}

if (-not $Test -and -not $SkipSeeder) {
    $configuredDatabase = Get-LocalEnvValue "database.default.database" "ppid"
    if ($configuredDatabase -ne $DatabaseName) {
        throw "DatabaseName harus sama dengan database.default.database pada .env sebelum menjalankan seeder. .env=$configuredDatabase, parameter=$DatabaseName."
    }
}

$mysql = if ($env:MYSQL_BIN) { $env:MYSQL_BIN } else { "E:\xampp\mysql\bin\mysql.exe" }
if (-not (Test-Path -LiteralPath $mysql -PathType Leaf)) {
    $resolved = Get-Command mysql.exe -ErrorAction SilentlyContinue
    if (-not $resolved) { $resolved = Get-Command mysql -ErrorAction SilentlyContinue }
    if ($resolved) { $mysql = $resolved.Source } else { throw "mysql executable tidak ditemukan. Set MYSQL_BIN atau periksa instalasi XAMPP." }
}

if (-not (Test-Path -LiteralPath "database/schema.sql" -PathType Leaf)) {
    throw "database/schema.sql tidak ditemukan. Jalankan dari root repository."
}

$vendorSchema = "database/vendor-shield.sql"
if (-not (Test-Path -LiteralPath $vendorSchema -PathType Leaf)) {
    throw "$vendorSchema belum tersedia. Jalankan scripts/export-vendor-schema.ps1 terlebih dahulu."
}

$mysqlUser = if ($env:MYSQL_USER) { $env:MYSQL_USER } else { Get-LocalEnvValue "database.default.username" "root" }
$mysqlPassword = if ($env:MYSQL_PWD) { $env:MYSQL_PWD } else { Get-LocalEnvValue "database.default.password" "" }
$mysqlHost = if ($env:MYSQL_HOST) { $env:MYSQL_HOST } else { Get-LocalEnvValue "database.default.hostname" "127.0.0.1" }
$mysqlPort = if ($env:MYSQL_PORT) { $env:MYSQL_PORT } else { Get-LocalEnvValue "database.default.port" "3306" }
$env:MYSQL_PWD = $mysqlPassword
$mysqlArgs = @("-u", $mysqlUser, "-h", $mysqlHost, "-P", $mysqlPort)

Write-Host "Target database: $DatabaseName" -ForegroundColor Cyan

& $mysql @mysqlArgs -e "CREATE DATABASE IF NOT EXISTS $DatabaseName CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
if ($LASTEXITCODE -ne 0) { throw "Gagal membuat/mengakses database $DatabaseName." }

# Hapus tabel hanya dari database target yang dipilih.
$tables = & $mysql @mysqlArgs --batch --skip-column-names $DatabaseName -e "SHOW TABLES;"
if ($LASTEXITCODE -ne 0) { throw "Gagal membaca tabel database $DatabaseName." }

foreach ($tableName in $tables) {
    $tableName = "$tableName".Trim()
    if ($tableName) {
        & $mysql @mysqlArgs $DatabaseName -e "SET FOREIGN_KEY_CHECKS=0; DROP TABLE IF EXISTS $tableName; SET FOREIGN_KEY_CHECKS=1;"
        if ($LASTEXITCODE -ne 0) { throw "Gagal menghapus tabel $tableName dari $DatabaseName." }
    }
}

& $mysql @mysqlArgs --default-character-set=utf8mb4 $DatabaseName -e "source $vendorSchema"
if ($LASTEXITCODE -ne 0) { throw "Gagal mengimpor vendor-shield.sql." }

& $mysql @mysqlArgs --default-character-set=utf8mb4 $DatabaseName -e "source database/schema.sql"
if ($LASTEXITCODE -ne 0) { throw "Gagal mengimpor database/schema.sql." }

if (-not $Test -and -not $SkipSeeder) {
    php spark db:seed DatabaseSeeder
    if ($LASTEXITCODE -ne 0) { throw "Seeder gagal dijalankan." }
}

& $mysql @mysqlArgs $DatabaseName -e "SELECT COUNT(*) AS jumlah_tabel FROM information_schema.tables WHERE table_schema=DATABASE(); SHOW TABLES;"
if ($LASTEXITCODE -ne 0) { throw "Verifikasi database gagal." }

Write-Host "Reset database $DatabaseName selesai." -ForegroundColor Green
