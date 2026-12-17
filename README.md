# CMS PPID MTsN 4 Jombang

Aplikasi CMS PPID dengan dua bagian: **CMA** (Content Management Application/admin) dan **CDA** (Content Delivery Application/frontend publik), dibangun menggunakan CodeIgniter 4.

> **Status:** Tahap 1 — Fondasi sedang dikerjakan. Lihat [docs/STATUS.md](docs/STATUS.md) untuk progres yang terverifikasi.

## Master Dokumen

Master Dokumen di folder [docs/](docs/) adalah sumber kebenaran proyek. Sebelum mengubah kode, baca berurutan:

1. [00 — Ringkasan untuk AI](docs/00-ringkasan-ai.md)
2. [STATUS — Progres pengerjaan](docs/STATUS.md)
3. Dokumen relevan dengan tahap yang sedang dikerjakan.
4. [09 — Yang tidak boleh dilakukan AI](docs/09-yang-tidak-boleh-dilakukan-ai.md)

Keputusan desain final dan alur kerja repo tercatat di dokumen 08, 10, dan 15. Acuan visual Beranda Opsi B tersedia di `docs/Opsi B — Hero split + panel statistik-html.zip`.

## Stack dan lingkungan

- CodeIgniter 4
- PHP 8.2 untuk XAMPP lokal (CLI saat ini 8.2.12); versi PHP hosting diverifikasi terpisah sebelum deploy.
- MariaDB lokal 10.4.32; skema disiapkan kompatibel dengan MariaDB dan MySQL sesuai dokumen 12.
- Bootstrap 5 untuk frontend
- Sneat Free untuk admin
- CodeIgniter Shield untuk autentikasi
- `codeigniter4/settings` untuk pengaturan
- PHPUnit dengan database tes terpisah `ppid_test`

Ekstensi PHP lokal yang diperlukan: `curl`, `fileinfo`, `gd`, `intl`, `json`, `mbstring`, `mysqli`, `openssl`, dan `zip`.

## Setup lokal Windows / PowerShell

Jalankan dari root repository:

```powershell
# Pertama kali atau ketika dependensi berubah:
.\scripts\update-dependencies.ps1

# Database ppid harus kosong saat mengekspor migrasi resmi paket:
.\scripts\export-vendor-schema.ps1

# Bangun database aplikasi dan database tes:
.\scripts\db-reset.ps1
.\scripts\db-reset.ps1 -Test

# Tes dan server pengembangan:
vendor\bin\phpunit
php spark serve
```

`db-reset.ps1` bersifat destruktif terhadap tabel pada database target. Default target adalah `ppid`; opsi `-Test` hanya menggunakan `ppid_test`. Pastikan target benar sebelum menjalankan.

Skrip membaca parameter koneksi CLI dari `.env`. Variabel lingkungan `MYSQL_BIN`, `MYSQLDUMP_BIN`, `MYSQL_USER`, `MYSQL_PWD`, `MYSQL_HOST`, dan `MYSQL_PORT` dapat digunakan untuk override.

### Akun Super Admin awal

Seeder membuat akun Super Admin hanya jika variabel berikut diisi pada file `.env` lokal:

```ini
PPID_SUPERADMIN_USERNAME = superadmin
PPID_SUPERADMIN_EMAIL = alamat-email-admin
PPID_SUPERADMIN_PASSWORD = password-kuat-dan-unik
```

Tidak ada kredensial default di source code. Jangan mengirim atau melakukan commit file `.env`.

## Struktur penting

- `app/` — kode aplikasi CI4
- `database/schema.sql` — skema tabel aplikasi PPID
- `database/vendor-shield.sql` — hasil ekspor skema migrasi resmi Shield/Settings
- `scripts/` — skrip PowerShell fondasi
- `tests/` — PHPUnit
- `docs/` — Master Dokumen dan acuan visual

## Aturan penting

- Jangan membuat migrasi CI4 buatan sendiri; skema aplikasi dikelola melalui `database/schema.sql` dan patch SQL.
- Data menu, halaman, kategori, tahun, dan metrik harus berasal dari database.
- Halaman dinamis mereferensikan Objek; jangan menggandakan konten objek ke halaman.
- Tidak ada modul Berita internal; Berita WordPress hanya berupa grid di Beranda.
- Jangan commit `.env`, `vendor/`, data runtime, atau unggahan pengguna.
- Jangan merge tahap sebelum tes dan kriteria penerimaan di Master Dokumen lulus.
