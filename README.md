# CMS PPID MTsN 4 Jombang

Aplikasi CMS PPID dengan CMA (admin) dan CDA (website publik), dibangun menggunakan CodeIgniter 4.

> **Acuan normatif:** [Master CMS v3.3](docs/MASTER-CMS.md). **Status:** [docs/STATUS.md](docs/STATUS.md).

## Urutan kerja
1. Penyusunan ulang Master Dokumen.
2. Audit repository aktual dan dump SQL.
3. [Plan Refactoring v3.1](docs/PLAN-REFACTORING-v3.1.md).
4. Implementasi CMS bertahap melalui pola main-only.
5. Pengisian konten berdasarkan rancangan pemilik proyek.

Baca `docs/00-ringkasan-ai.md`, `docs/MASTER-CMS.md`, `docs/DATA-MENU-HALAMAN-SEED.md`, `docs/DESAIN-MODEL-DATA.md`, `docs/PLAN-REFACTORING-v3.1.md`, dan `docs/STATUS.md`. Master CMS v3.3 adalah satu-satunya acuan normatif; dokumen lama hanya arsip rekonsiliasi.

## Database v3.1 (prosedur upgrade schema)

Setelah menarik perubahan terbaru, upgrade database aplikasi dilakukan dengan script yang membuat backup penuh terlebih dahulu:

```powershell
git pull --ff-only origin main
.\scripts\db-upgrade-v3.1.ps1 -DatabaseName ppid
```

Script hanya menerima target `ppid`, memeriksa kesesuaian dengan `.env`, membuat backup di `backups/`, memigrasikan struktur legacy, lalu menjalankan seed halaman dan navigasi. Akun pengguna dan Settings diverifikasi sebelum/sesudah. Jangan menjalankan patch SQL secara manual tanpa backup.

Database pengujian harus tetap terpisah:

```powershell
.\scripts\db-reset.ps1 -Test
.\scripts\db-seed-test.ps1
vendor\bin\phpunit
```

`db-reset.ps1 -Test` hanya menghapus dan membangun ulang `ppid_test`; `db-seed-test.ps1` mengunci seeder ke database uji. Jangan mengarahkan PHPUnit ke database aplikasi.

## Stack awal
CodeIgniter 4; PHP 8.2 lokal (perlu diverifikasi ulang); MariaDB/MySQL; Bootstrap 5/Sneat; Shield; Settings; PHPUnit dengan database tes terpisah.

## Git workflow
AI mengedit `main`, commit/push, pemilik proyek pull dengan `git pull --ff-only origin main`, menjalankan tes, dan mengirim hasil. Jika gagal, AI memperbaiki langsung di `main`. Branch/PR bukan pola standar kecuali diminta khusus. Lihat [docs/15-alur-kerja-repo.md](docs/15-alur-kerja-repo.md).

Jangan commit `.env`, password, token, service-account key, dump database produksi, data pengguna, `vendor/`, atau data runtime. PHPUnit tidak boleh menggunakan database aplikasi.
