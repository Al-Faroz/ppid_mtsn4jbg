[CmdletBinding()]
param()

$ErrorActionPreference = "Stop"
Set-StrictMode -Version Latest

if (-not (Test-Path -LiteralPath ".env" -PathType Leaf)) {
    throw ".env tidak ditemukan. Jalankan script dari root repository."
}

function Get-EnvValue {
    param([string]$Name, [string]$Default = "")
    foreach ($line in Get-Content -LiteralPath ".env") {
        if ($line -match "^\s*$([regex]::Escape($Name))\s*=\s*(.*?)\s*$") {
            $value = $Matches[1].Trim()
            if ($value.Length -ge 2 -and (($value.StartsWith("'") -and $value.EndsWith("'")) -or ($value.StartsWith('"') -and $value.EndsWith('"')))) {
                $value = $value.Substring(1, $value.Length - 2)
            }
            return $value
        }
    }
    return $Default
}

$mysql = if ($env:MYSQL_BIN) { $env:MYSQL_BIN } else { "E:\xampp\mysql\bin\mysql.exe" }
if (-not (Test-Path -LiteralPath $mysql -PathType Leaf)) {
    $cmd = Get-Command mysql.exe -ErrorAction SilentlyContinue
    if (-not $cmd) { throw "mysql.exe tidak ditemukan. Atur MYSQL_BIN." }
    $mysql = $cmd.Source
}

$mysqlUser = Get-EnvValue "database.default.username" "root"
$mysqlPassword = Get-EnvValue "database.default.password"
$mysqlHost = Get-EnvValue "database.default.hostname" "127.0.0.1"
$mysqlPort = Get-EnvValue "database.default.port" "3306"
$previousMysqlPwd = $env:MYSQL_PWD
$env:MYSQL_PWD = $mysqlPassword
$mysqlArgs = @("--host=$mysqlHost", "--port=$mysqlPort", "--user=$mysqlUser", "--default-character-set=utf8mb4")

try {
$databaseExists = & $mysql @mysqlArgs --batch --skip-column-names -e "SELECT COUNT(*) FROM information_schema.schemata WHERE schema_name='ppid_test';"
if ($LASTEXITCODE -ne 0 -or "$databaseExists".Trim() -ne "1") {
    throw "Database ppid_test belum ada. Jalankan .\scripts\db-reset.ps1 -Test terlebih dahulu."
}

# Force every db_connect() call made by Spark seeders to use ppid_test.
# PPID_DB_GROUP is handled explicitly by Config\\Database; CI_ENVIRONMENT
# remains testing so CodeIgniter loads its testing bootstrap as well.
$previousEnvironment = $env:CI_ENVIRONMENT
$previousDbGroup = $env:PPID_DB_GROUP
$env:CI_ENVIRONMENT = "testing"
$env:PPID_DB_GROUP = "tests"

try {
    Write-Host "Target seeder dikunci ke ppid_test." -ForegroundColor Yellow
    php spark db:seed DatabaseSeeder
    if ($LASTEXITCODE -ne 0) { throw "Seeder pertama gagal." }

    php spark db:seed DatabaseSeeder
    if ($LASTEXITCODE -ne 0) { throw "Seeder kedua (uji idempotensi) gagal." }
}
finally {
    $env:CI_ENVIRONMENT = $previousEnvironment
    $env:PPID_DB_GROUP = $previousDbGroup
}

$counts = & $mysql @mysqlArgs --batch --skip-column-names ppid_test -e "SELECT CONCAT('pages=',(SELECT COUNT(*) FROM halaman WHERE kode IN ('1','2_A','2_B','2_C','2_D','2_E','3','3_A','3_B','3_C','3_D','3_E','3_F','4','4_A','4_B','4_C','4_D','5','5_A','5_B','5_C','5_D','5_E','5_F','5_G','6','6_A','6_B','6_C','6_D','6_E','7','7_A','7_B')), ';menus=',(SELECT COUNT(*) FROM menu WHERE aktif=1), ';submenus=',(SELECT COUNT(*) FROM sub_menu WHERE aktif=1), ';objects=',(SELECT COUNT(*) FROM objek WHERE nama LIKE 'SEED:%' AND deleted_at IS NULL), ';items=',(SELECT COUNT(*) FROM item_konten WHERE slug LIKE 'seed-%' AND deleted_at IS NULL));"
if ($LASTEXITCODE -ne 0) { throw "Gagal memverifikasi hasil seed." }

$expected = "pages=35;menus=7;submenus=29;objects=34;items=21"
if ("$counts".Trim() -ne $expected) {
    throw "Verifikasi seed gagal. Diharapkan '$expected', diperoleh '$($counts.Trim())'. Periksa target koneksi dan hasil seeder."
}

Write-Host "Seed ppid_test selesai; idempotensi dua kali terverifikasi." -ForegroundColor Green
Write-Host $counts
} finally {
    $env:MYSQL_PWD = $previousMysqlPwd
}
