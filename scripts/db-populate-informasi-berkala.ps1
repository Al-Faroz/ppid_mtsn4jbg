[CmdletBinding()]
param(
    [Parameter(Mandatory = $true)]
    [ValidateSet("ppid")]
    [string]$DatabaseName
)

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
                return $value.Substring(1, $value.Length - 2)
            }
            return $value
        }
    }
    return $Default
}

$configuredDatabase = Get-EnvValue "database.default.database"
if ($configuredDatabase -ne $DatabaseName) {
    throw "Target database tidak cocok (.env=$configuredDatabase, argumen=$DatabaseName). Tidak ada perubahan."
}
if ((Get-EnvValue "CI_ENVIRONMENT" "development") -eq "testing" -or $env:PPID_DB_GROUP -eq "tests") {
    throw "Patch konten aplikasi tidak boleh dijalankan pada konfigurasi testing."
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

$patch = "database/patches/009_cleanup_mockups_and_seed_informasi_berkala.sql"
if (-not (Test-Path -LiteralPath $patch -PathType Leaf)) { throw "Patch $patch tidak ditemukan." }

$user = Get-EnvValue "database.default.username" "root"
$password = Get-EnvValue "database.default.password"
$hostName = Get-EnvValue "database.default.hostname" "127.0.0.1"
$port = Get-EnvValue "database.default.port" "3306"
$oldPwd = $env:MYSQL_PWD
$env:MYSQL_PWD = $password
$argsMysql = @("--host=$hostName", "--port=$port", "--user=$user", "--default-character-set=utf8mb4")

try {
    $target = (& $mysql @argsMysql --batch --skip-column-names $DatabaseName -e "SELECT COUNT(*) FROM objek WHERE id=81 AND nama='SEED:5_A:Informasi Berkala — Tabel Dokumen' AND is_mockup=0;")
    if ($LASTEXITCODE -ne 0 -or [int]$target -ne 1) {
        throw "Objek target ID 81 tidak cocok. Patch dibatalkan tanpa mengubah database."
    }

    $backupDir = "backups"
    New-Item -ItemType Directory -Force -Path $backupDir | Out-Null
    $stamp = Get-Date -Format "yyyyMMdd-HHmmss"
    $backup = Join-Path (Resolve-Path $backupDir).Path "ppid-before-content-cleanup-$stamp.sql"
    Write-Host "Membuat backup database ke $backup ..." -ForegroundColor Yellow
    $dumpErr = "$backup.err"
    $dump = Start-Process -FilePath $mysqldump -ArgumentList (@($argsMysql) + @("--single-transaction", "--routines", "--triggers", "--events", $DatabaseName)) -NoNewWindow -Wait -PassThru -RedirectStandardOutput $backup -RedirectStandardError $dumpErr
    if ($dump.ExitCode -ne 0 -or -not (Test-Path $backup) -or (Get-Item $backup).Length -lt 1024) {
        $detail = if (Test-Path $dumpErr) { Get-Content $dumpErr -Raw } else { "Tidak ada detail." }
        throw "Backup gagal; pembersihan dibatalkan. $detail"
    }
    if (Test-Path $dumpErr) { Remove-Item $dumpErr -Force }

    $patchPath = (Resolve-Path -LiteralPath $patch).Path.Replace("\", "/")
    Write-Host "Membersihkan placeholder yang tidak terpakai dan mengisi 38 dokumen Informasi Berkala..." -ForegroundColor Yellow
    & $mysql @argsMysql $DatabaseName -e "source $patchPath"
    if ($LASTEXITCODE -ne 0) { throw "Patch gagal. Backup tersedia di $backup." }

    $count = [int](& $mysql @argsMysql --batch --skip-column-names $DatabaseName -e "SELECT COUNT(*) FROM item_konten WHERE objek_id=81 AND deleted_at IS NULL;")
    if ($LASTEXITCODE -ne 0 -or $count -ne 38) {
        throw "Verifikasi jumlah dokumen gagal (ditemukan $count, target 38). Backup tersedia di $backup."
    }
    $placeholders = [int](& $mysql @argsMysql --batch --skip-column-names $DatabaseName -e "SELECT COUNT(*) FROM objek WHERE id BETWEEN 75 AND 84 AND id <> 81 AND deleted_at IS NULL;")
    if ($LASTEXITCODE -ne 0 -or $placeholders -ne 0) {
        throw "Verifikasi pembersihan placeholder gagal (tersisa $placeholders). Backup tersedia di $backup."
    }

    Write-Host "BERHASIL: 38 dokumen aktif; objek placeholder 75-80 dan 82-84 dibersihkan." -ForegroundColor Green
    Write-Host "Tombol CTA dan integrasi nyata tetap dipertahankan."
    Write-Host "Backup: $backup"
} finally {
    $env:MYSQL_PWD = $oldPwd
}
