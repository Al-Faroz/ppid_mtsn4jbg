# STATUS — Progres Pengerjaan CMS PPID MTsN 4 Jombang

> Tempel file ini di awal setiap sesi AI. Akhiri sesi dengan meminta AI menulis ulang file ini versi terbaru.
> Terakhir diperbarui: 16 Des 2026 · Versi Master Dokumen: **v2.3** (PHP lokal 8.2.12, MariaDB 10.4.32, Opsi B Beranda)

## Posisi saat ini

- **Tahap aktif:** Tahap 1 — Fondasi (implementasi awal di branch `tahap-1-fondasi`; validasi lokal menunggu).
- **Terakhir selesai:** Tahap 0 — pemeriksaan lingkungan lokal.
- **Berikutnya:** sinkronkan dependensi Composer, hasilkan `database/vendor-shield.sql` melalui migrasi resmi Shield/Settings, lalu jalankan reset DB lokal dan DB tes. Jangan merge sebelum hasil validasi lokal diterima.

## Tahap (file 10)

| # | Tahap | Status | Catatan |
|---|---|---|---|
| 0 | Cek lingkungan lokal | ☑ | PHP 8.2.12, ekstensi wajib, MariaDB 10.4.32, Composer 2.11.1, Git 2.56.0 terverifikasi. Hosting diperiksa menjelang Tahap 12. |
| 1 | Fondasi (setup CI4, hosting, `schema.sql`, seeder) | ◐ | CI PASS: ekspor/reset PowerShell, migrasi resmi, seeder dua kali, jumlah data, JSON, PHP syntax, PHPUnit. Validasi lokal XAMPP dan commit artefak hasil lokal masih menunggu. |
| 2 | Admin: Auth, layout Sneat, dashboard | ☐ | |
| 3 | Modul master (menu, sub-menu, kategori, tahun, user, setting) | ☐ | |
| 4 | Modul konten (CRUD multi-jenis, upload gambar, struktur organisasi, datatable server-side) | ☐ | |
| 5 | Frontend (layout, render semua jenis, routing dinamis, Beranda) | ☐ | Beranda Opsi B sesuai file 14 dan ZIP acuan. |
| 6 | Integrasi WP | ☐ | Menunggu OQ-22 |
| 7 | Integrasi SAPA | ☐ | Menunggu OQ-22 |
| 8 | Search, SEO, redirect | ☐ | |
| 9 | Responsif | ☐ | |
| 10 | Keamanan | ☐ | |
| 11 | Pengujian | ☐ | |
| 12 | Deploy | ☐ | Verifikasi PHP dan MariaDB hosting dilakukan pada tahap ini. |

Legenda: ☐ belum · ◐ berjalan · ☑ selesai dan teruji

## Keputusan / asumsi baru (dari sesi AI atau jawaban OQ)

| Tanggal | Keputusan | Sumber (OQ/sesi) |
|---|---|---|
| 16 Des 2026 | PHP lokal tetap 8.2.12 sesuai XAMPP; versi PHP hosting diverifikasi terpisah sebelum deploy. | Instruksi pemilik proyek |
| 16 Des 2026 | MariaDB lokal 10.4.32; database `ppid` terverifikasi kosong pada awal Tahap 1. | Pemeriksaan lokal |
| 16 Des 2026 | Super Admin awal hanya dibuat bila `PPID_SUPERADMIN_EMAIL` dan `PPID_SUPERADMIN_PASSWORD` tersedia di `.env`; tidak ada password default di source. | Keamanan seeder |

## File kode yang sudah ada

| Path | Fungsi | Tahap |
|---|---|---|
| `database/schema.sql` | Skema 19 tabel aplikasi PPID sesuai file 12, LONGTEXT untuk JSON, FK/index eksplisit | 1 |
| `scripts/update-dependencies.ps1` | Sinkronisasi Composer dan composer.lock | 1 |
| `scripts/export-vendor-schema.ps1` | Migrasi resmi Shield/Settings dan ekspor vendor-shield.sql | 1 |
| `scripts/db-reset.ps1` | Reset database target dan jalankan seeder | 1 |
| `app/Config/Database.php` | Konfigurasi MariaDB lokal dan database PHPUnit terpisah ppid_test | 1 |
| `app/Config/App.php` | Base URL dari .env, locale id, Asia/Jakarta, HTTPS dari env | 1 |
| `app/Config/Filters.php` | CSRF global dan secure response headers | 1 |
| `app/Config/AuthGroups.php` | Grup Shield superadmin dan operator | 1 |
| `app/Database/Seeds/*` | Registry, taxonomy, Settings, Super Admin opsional, organisasi, 35 halaman, objek, menu/sub-menu | 1 |
| `tests/database/FoundationSchemaTest.php` | Memeriksa tabel fondasi pada ppid_test | 1 |
| `.htaccess`, `uploads/.htaccess` | Blokir akses source/private folders dan eksekusi PHP pada uploads | 1 |
| `.env.example` | Contoh konfigurasi lokal tanpa rahasia | 1 |
| `README.md`, `AGENTS.md` | Panduan proyek dan instruksi kerja AI sesuai Master Dokumen | 1 |
| `.github/workflows/ci.yml`, `public/.gitkeep` | CI PHP 8.2/MariaDB dan direktori FCPATH yang diperlukan Spark | 1 |

## Masalah yang diketahui

- `composer.json` sudah memuat Shield, Settings, dan HTMLPurifier; `composer.lock` belum diperbarui. Jalankan `scripts/update-dependencies.ps1`.
- `database/vendor-shield.sql` belum tersedia. Hasilkan setelah dependensi terpasang, menggunakan database `ppid` yang masih kosong.
- GitHub Actions PASS pada commit `69b15eaa`: PHP 8.2; MariaDB 10.4; migrasi resmi Shield/Settings; ekspor `vendor-shield.sql`; reset database melalui skrip PowerShell; seeder dua kali; Super Admin + grup Shield; validasi JSON; PHP syntax; PHPUnit 6 tes / 26 assertion.
- CI memverifikasi jumlah seed: 8 menu, 33 sub-menu, 35 halaman, 4 kategori, 1 tahun, 13 jenis konten, 24 jenis objek. Artefak CI bersifat sementara.
- Validasi lokal XAMPP belum dilakukan. Tahap 1 belum PASS sampai `composer.lock`, `database/vendor-shield.sql`, import lokal, seeder, dan PHPUnit diverifikasi.
- Seeder Super Admin melewati pembuatan akun bila dua variabel kredensial belum diisi di `.env`.
- Visibilitas repository GitHub masih perlu diselaraskan dengan aturan file 15: repository harus **Private**.

## Catatan lingkungan

- PHP CLI lokal: 8.2.12 (`E:\\xampp\\php\\php.exe`) · Ekstensi: curl, fileinfo, gd, intl, json, mbstring, mysqli, openssl, zip tersedia.
- DB lokal: MariaDB 10.4.32 · database `ppid` tersedia (0 tabel pada pemeriksaan awal) · executable `E:\\xampp\\mysql\\bin\\mysql.exe`.
- Composer: 2.11.1 · Git: 2.56.0.windows.4 · Base URL: `http://localhost/ppid/`.
- PHP/DB hosting: belum diverifikasi.
- Cara menjalankan lokal: `php spark serve` atau Apache XAMPP melalui `http://localhost/ppid/`.
