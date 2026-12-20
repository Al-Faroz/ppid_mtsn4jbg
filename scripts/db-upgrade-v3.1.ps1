[CmdletBinding()]
param(
    [Parameter(Mandatory = $true)]
    [ValidateSet("ppid")]
    [string]$DatabaseName
)

$ErrorActionPreference = "Stop"
Set-StrictMode -Version Latest

# Controlled upgrade for the application database.
# MySQL/MariaDB DDL implicitly commits: a failed patch may leave a partial schema.
# The script therefore requires a verified backup and checks pre/post conditions.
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

$configuredDatabase = Get-EnvValue "database.default.database"
if ($configuredDatabase -ne $DatabaseName) {
    throw "Target tidak cocok. Argumen=$DatabaseName, .env database.default.database=$configuredDatabase. Tidak ada perubahan dilakukan."
}
$ciEnvironment = Get-EnvValue "CI_ENVIRONMENT" "development"
if ($ciEnvironment -eq "testing" -or $env:PPID_DB_GROUP -eq "tests") {
    throw "Upgrade database aplikasi tidak boleh dijalankan dengan CI_ENVIRONMENT=testing atau PPID_DB_GROUP=tests."
}

$mysql = if ($env:MYSQL_BIN) { $env:MYSQL_BIN } else { "E:\xampp\mysql\bin\mysql.exe" }
$mysqldump = if ($env:MYSQLDUMP_BIN) { $env:MYSQLDUMP_BIN } else { "E:\xampp\mysql\bin\mysqldump.exe" }
if (-not (Test-Path -LiteralPath $mysql -PathType Leaf)) {
    $cmd = Get-Command mysql.exe -ErrorAction SilentlyContinue
    if (-not $cmd) { throw "mysql.exe tidak ditemukan. Atur MYSQL_BIN." }
    $mysql = $cmd.Source
}
if (-not (Test-Path -LiteralPath $mysqldump -PathType Leaf)) {
    $cmd = Get-Command mysqldump.exe -ErrorAction SilentlyContinue
    if (-not $cmd) { throw "mysqldump.exe tidak ditemukan. Atur MYSQLDUMP_BIN." }
    $mysqldump = $cmd.Source
}

$mysqlUser = Get-EnvValue "database.default.username" "root"
$mysqlPassword = Get-EnvValue "database.default.password"
$mysqlHost = Get-EnvValue "database.default.hostname" "127.0.0.1"
$mysqlPort = Get-EnvValue "database.default.port" "3306"
$previousMysqlPwd = $env:MYSQL_PWD
$env:MYSQL_PWD = $mysqlPassword
$mysqlArgs = @("--host=$mysqlHost", "--port=$mysqlPort", "--user=$mysqlUser", "--default-character-set=utf8mb4")

$migration = "database/patches/003_retire_legacy_page_and_category_schema.sql"
if (-not (Test-Path -LiteralPath $migration -PathType Leaf)) {
    throw "Patch $migration tidak ditemukan."
}

$backupDirectory = "backups"
New-Item -ItemType Directory -Force -Path $backupDirectory | Out-Null
$backupDirectoryPath = (Resolve-Path -LiteralPath $backupDirectory).Path
$stamp = Get-Date -Format "yyyyMMdd-HHmmss"
$backupPath = Join-Path $backupDirectoryPath "ppid-before-cms-v3.1-$stamp.sql"

try {
Write-Host "TARGET DATABASE: $DatabaseName" -ForegroundColor Yellow
Write-Host "Membuat backup penuh sebelum migrasi: $backupPath" -ForegroundColor Yellow
$dumpArgs = @($mysqlArgs) + @("--single-transaction", "--routines", "--triggers", "--events", $DatabaseName)
$dumpErrorPath = "$backupPath.err"
$dumpProcess = Start-Process -FilePath $mysqldump -ArgumentList $dumpArgs -NoNewWindow -Wait -PassThru -RedirectStandardOutput $backupPath -RedirectStandardError $dumpErrorPath
if ($dumpProcess.ExitCode -ne 0 -or -not (Test-Path -LiteralPath $backupPath) -or (Get-Item -LiteralPath $backupPath).Length -lt 1024) {
    $dumpError = if (Test-Path -LiteralPath $dumpErrorPath) { Get-Content -LiteralPath $dumpErrorPath -Raw } else { "Tidak ada detail error." }
    throw "Backup gagal; migrasi dibatalkan. Detail: $dumpError"
}
if (Test-Path -LiteralPath $dumpErrorPath) { Remove-Item -LiteralPath $dumpErrorPath -Force }

$beforeUsers = [int](& $mysql @mysqlArgs --batch --skip-column-names $DatabaseName -e "SELECT COUNT(*) FROM users;")
if ($LASTEXITCODE -ne 0) { throw "Gagal membaca jumlah akun sebelum migrasi." }
$beforeSettings = [int](& $mysql @mysqlArgs --batch --skip-column-names $DatabaseName -e "SELECT COUNT(*) FROM settings;")
if ($LASTEXITCODE -ne 0) { throw "Gagal membaca jumlah pengaturan sebelum migrasi." }

$legacyTables = [int](& $mysql @mysqlArgs --batch --skip-column-names $DatabaseName -e "SELECT COUNT(*) FROM information_schema.tables WHERE table_schema='$DatabaseName' AND table_name IN ('halaman_objek','jenis_konten','kategori_data');")
if ($LASTEXITCODE -ne 0) { throw "Gagal memeriksa tabel legacy." }
$legacyColumns = [int](& $mysql @mysqlArgs --batch --skip-column-names $DatabaseName -e "SELECT COUNT(*) FROM information_schema.columns WHERE table_schema='$DatabaseName' AND ((table_name='halaman' AND column_name='jenis_konten_id') OR (table_name='item_konten' AND column_name='kategori_id'));")
if ($LASTEXITCODE -ne 0) { throw "Gagal memeriksa kolom legacy." }
$migrationPath = (Resolve-Path -LiteralPath $migration).Path.Replace("\", "/")
if ($legacyTables -eq 3 -and $legacyColumns -eq 2) {
    Write-Host "Menerapkan migrasi skema v3.1..." -ForegroundColor Yellow
    & $mysql @mysqlArgs $DatabaseName -e "source $migrationPath"
    if ($LASTEXITCODE -ne 0) {
        throw "Migrasi SQL gagal. Gunakan backup $backupPath untuk pemulihan bila diperlukan."
    }
} elseif ($legacyTables -eq 0 -and $legacyColumns -eq 0) {
    Write-Host "Skema legacy sudah tidak ditemukan; melewati patch satu kali." -ForegroundColor DarkYellow
} else {
    throw "Skema legacy terdeteksi dalam kondisi parsial (tabel=$legacyTables, kolom=$legacyColumns). Jangan lanjutkan; pulihkan backup atau audit manual."
}

# Reconcile optional snapshot tables before later patches and seeders use them.
# Both patches are CREATE TABLE IF NOT EXISTS and preserve existing data.
$driveSnapshotMigration = "database/patches/004_google_drive_album_snapshot.sql"
if (-not (Test-Path -LiteralPath $driveSnapshotMigration -PathType Leaf)) {
    throw "Patch $driveSnapshotMigration tidak ditemukan."
}
$driveSnapshotMigrationPath = (Resolve-Path -LiteralPath $driveSnapshotMigration).Path.Replace("\", "/")
Write-Host "Memastikan tabel snapshot Google Drive tersedia..." -ForegroundColor Yellow
& $mysql @mysqlArgs $DatabaseName -e "source $driveSnapshotMigrationPath"
if ($LASTEXITCODE -ne 0) {
    throw "Pembuatan tabel snapshot Drive gagal. Gunakan backup $backupPath untuk pemulihan bila diperlukan."
}

$sapaSnapshotMigration = "database/patches/005_sapa_public_reviews_snapshot.sql"
if (-not (Test-Path -LiteralPath $sapaSnapshotMigration -PathType Leaf)) {
    throw "Patch $sapaSnapshotMigration tidak ditemukan."
}
$sapaSnapshotMigrationPath = (Resolve-Path -LiteralPath $sapaSnapshotMigration).Path.Replace("\", "/")
Write-Host "Memastikan tabel snapshot ulasan SAPA tersedia..." -ForegroundColor Yellow
& $mysql @mysqlArgs $DatabaseName -e "source $sapaSnapshotMigrationPath"
if ($LASTEXITCODE -ne 0) {
    throw "Pembuatan tabel snapshot SAPA gagal. Gunakan backup $backupPath untuk pemulihan bila diperlukan."
}

$tautanMigration = "database/patches/006_item_konten_tautan.sql"
if (-not (Test-Path -LiteralPath $tautanMigration -PathType Leaf)) {
    throw "Patch $tautanMigration tidak ditemukan."
}
$tautanMigrationPath = (Resolve-Path -LiteralPath $tautanMigration).Path.Replace("\", "/")
Write-Host "Memastikan kolom tautan item konten tersedia..." -ForegroundColor Yellow
& $mysql @mysqlArgs $DatabaseName -e "source $tautanMigrationPath"
if ($LASTEXITCODE -ne 0) {
    throw "Migrasi kolom tautan gagal. Gunakan backup $backupPath untuk pemulihan bila diperlukan."
}

$submenuMigration = "database/patches/007_submenu_restore_ownership.sql"
if (-not (Test-Path -LiteralPath $submenuMigration -PathType Leaf)) {
    throw "Patch $submenuMigration tidak ditemukan."
}
$submenuMigrationPath = (Resolve-Path -LiteralPath $submenuMigration).Path.Replace("\", "/")
Write-Host "Memastikan penanda pemulihan Sub-menu tersedia..." -ForegroundColor Yellow
& $mysql @mysqlArgs $DatabaseName -e "source $submenuMigrationPath"
if ($LASTEXITCODE -ne 0) {
    throw "Migrasi penanda pemulihan Sub-menu gagal. Gunakan backup $backupPath untuk pemulihan bila diperlukan."
}

$driveLogMigration = "database/patches/008_drive_sync_log_folder_identity.sql"
if (-not (Test-Path -LiteralPath $driveLogMigration -PathType Leaf)) {
    throw "Patch $driveLogMigration tidak ditemukan."
}
$driveLogMigrationPath = (Resolve-Path -LiteralPath $driveLogMigration).Path.Replace("\", "/")
Write-Host "Memastikan riwayat sinkronisasi Drive terikat pada identitas folder..." -ForegroundColor Yellow
& $mysql @mysqlArgs $DatabaseName -e "source $driveLogMigrationPath"
if ($LASTEXITCODE -ne 0) {
    throw "Migrasi identitas folder riwayat Drive gagal. Gunakan backup $backupPath untuk pemulihan bila diperlukan."
}

Write-Host "Menjalankan seeder halaman, navigasi, objek, dan konten simulasi..." -ForegroundColor Yellow
php spark db:seed DatabaseSeeder
if ($LASTEXITCODE -ne 0) {
    throw "Seeder gagal. Skema sudah dimigrasikan; periksa log dan pulihkan dari backup jika diperlukan."
}

$afterUsers = [int](& $mysql @mysqlArgs --batch --skip-column-names $DatabaseName -e "SELECT COUNT(*) FROM users;")
if ($LASTEXITCODE -ne 0) { throw "Gagal memverifikasi jumlah akun setelah migrasi." }
$afterSettings = [int](& $mysql @mysqlArgs --batch --skip-column-names $DatabaseName -e "SELECT COUNT(*) FROM settings;")
if ($LASTEXITCODE -ne 0) { throw "Gagal memverifikasi jumlah pengaturan setelah migrasi." }
# The settings seeder may add newly introduced defaults, but must never
# remove existing settings. PpidSettingsSeeder only inserts missing keys.
if ($afterUsers -ne $beforeUsers -or $afterSettings -lt $beforeSettings) {
    throw "Jumlah akun berubah atau pengaturan lama berkurang (users $beforeUsers->$afterUsers, settings $beforeSettings->$afterSettings). Hentikan penggunaan dan audit backup."
}

$remainingLegacy = [int](& $mysql @mysqlArgs --batch --skip-column-names $DatabaseName -e "SELECT (SELECT COUNT(*) FROM information_schema.tables WHERE table_schema='$DatabaseName' AND table_name IN ('halaman_objek','jenis_konten','kategori_data')) + (SELECT COUNT(*) FROM information_schema.columns WHERE table_schema='$DatabaseName' AND ((table_name='halaman' AND column_name='jenis_konten_id') OR (table_name='item_konten' AND column_name='kategori_id'));")
if ($LASTEXITCODE -ne 0 -or $remainingLegacy -ne 0) {
    throw "Postflight gagal: struktur legacy masih ditemukan atau pemeriksaan schema gagal. Hentikan penggunaan dan audit backup."
}

$report = & $mysql @mysqlArgs --batch --skip-column-names $DatabaseName -e "SELECT CONCAT('pages=',(SELECT COUNT(*) FROM halaman WHERE kode IN ('1','2_A','2_B','2_C','2_D','2_E','3','3_A','3_B','3_C','3_D','3_E','3_F','4','4_A','4_B','4_C','4_D','5','5_A','5_B','5_C','5_D','5_E','5_F','5_G','6','6_A','6_B','6_C','6_D','6_E','7','7_A','7_B')), ';menus=',(SELECT COUNT(*) FROM menu WHERE aktif=1), ';submenus=',(SELECT COUNT(*) FROM sub_menu WHERE aktif=1), ';seed_objects=',(SELECT COUNT(*) FROM objek WHERE nama LIKE 'SEED:%' AND deleted_at IS NULL), ';seed_items=',(SELECT COUNT(*) FROM item_konten WHERE slug LIKE 'seed-%' AND deleted_at IS NULL));"
if ($LASTEXITCODE -ne 0) { throw "Verifikasi seed gagal." }

Write-Host "Upgrade CMS v3.1 selesai." -ForegroundColor Green
Write-Host "Akun: $beforeUsers -> $afterUsers | Settings: $beforeSettings -> $afterSettings"
Write-Host $report
Write-Host "Backup: $backupPath"
} finally {
    $env:MYSQL_PWD = $previousMysqlPwd
}
