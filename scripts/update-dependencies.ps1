[CmdletBinding()]
param()

$ErrorActionPreference = "Stop"
Set-StrictMode -Version Latest

if (-not (Get-Command composer -ErrorAction SilentlyContinue)) {
    throw "Composer tidak ditemukan pada PATH."
}

composer update codeigniter4/shield codeigniter4/settings ezyang/htmlpurifier --with-all-dependencies
if ($LASTEXITCODE -ne 0) { throw "Composer gagal memperbarui composer.lock." }

composer validate --strict
if ($LASTEXITCODE -ne 0) { throw "Validasi Composer setelah update gagal." }

Write-Host "Dependensi dan composer.lock berhasil diperbarui." -ForegroundColor Green
