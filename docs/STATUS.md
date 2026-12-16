# STATUS — Progres Pengerjaan CMS PPID MTsN 4 Jombang

> Tempel file ini di awal setiap sesi AI. Akhiri sesi dengan meminta AI menulis ulang file ini versi terbaru.
> Terakhir diperbarui: 16 Des 2026 · Versi Master Dokumen: **v2.3** (PHP lokal 8.2.12, MariaDB 10.4.32, Opsi B Beranda)

## Posisi saat ini

- **Tahap aktif:** Tahap 1 — Fondasi (audit penerimaan akhir pada branch `tahap-1-fondasi`).
- **Terakhir selesai:** Tahap 0 — pemeriksaan lingkungan lokal.
- **Validasi lokal:** pemilik proyek melaporkan PASS pada 16 Des 2026: Composer, ekspor skema resmi Shield/Settings, reset DB utama dan DB tes, seeder dua kali, PHPUnit, serta uji Apache untuk `/.env`, `/app/`, dan `/writable/`. Uji HTTP tambahan pada daftar lengkap file 06 §6.3 perlu diulang setelah penambahan guard `vendor/.htaccess`.
- **Validasi CI:** head `10cf488` PASS untuk event push dan pull request pada MySQL 5.7 serta MariaDB 10.4. CI menggunakan `composer.lock` dan mengimpor artefak SQL yang di-commit.
- **Sisa kriteria Tahap 1:** (1) uji HTTP lokal seluruh path sensitif sesuai file 06 §6.3 setelah pull; (2) impor `database/vendor-shield.sql` + `database/schema.sql` pada MariaDB hosting dan verifikasi jumlah data. Hosting belum tersedia untuk diverifikasi. Jangan merge sebelum kriteria ini terpenuhi atau pemilik proyek menetapkan pengecualian eksplisit.

## Tahap (file 10)

| # | Tahap | Status | Catatan |
|---|---|---|---|
| 0 | Cek lingkungan lokal | ☑ | PHP 8.2.12, ekstensi wajib, MariaDB 10.4.32, Composer 2.11.1, Git 2.56.0 terverifikasi. Hosting diperiksa menjelang Tahap 12. |
| 1 | Fondasi (setup CI4, hosting, `schema.sql`, seeder) | ◐ | CI head `10cf488` PASS pada MySQL 5.7 + MariaDB 10.4 (push dan PR); validasi lokal dilaporkan PASS. Uji HTTP lokal lengkap dan impor pada hosting masih pending. |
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
| 16 Des 2026 | Repository GitHub tetap Public untuk sementara atas instruksi pemilik proyek; ini pengecualian sementara dari default Private pada file 15. Tidak boleh ada `.env`, kredensial, token, atau data rahasia di commit. | Instruksi pemilik proyek |
| 16 Des 2026 | Dump vendor meniadakan `DEFAULT NULL` eksplisit pada kolom `TEXT` agar kompatibel dengan MySQL 5.7; kolom nullable tetap memiliki default NULL implisit. | docs/12 §12.9 + validasi CI |

## File kode yang sudah ada

| Path | Fungsi | Tahap |
|---|---|---|
| `database/schema.sql` | Skema 19 tabel aplikasi PPID sesuai file 12, LONGTEXT untuk JSON, FK/index eksplisit | 1 |
| `database/vendor-shield.sql` | Skema resmi Shield/Settings yang telah dinormalisasi untuk MySQL 5.7 dan MariaDB 10.4 | 1 |
| `scripts/update-dependencies.ps1` | Sinkronisasi Composer dan composer.lock | 1 |
| `scripts/export-vendor-schema.ps1` | Migrasi resmi Shield/Settings dan ekspor vendor-shield.sql; normalisasi collation dan DEFAULT TEXT | 1 |
| `scripts/db-reset.ps1` | Reset database target dan jalankan seeder | 1 |
| `app/Config/Database.php` | Konfigurasi MariaDB lokal dan database PHPUnit terpisah ppid_test | 1 |
| `app/Config/App.php` | Base URL dari .env, locale id, Asia/Jakarta, HTTPS dari env | 1 |
| `app/Config/Filters.php` | CSRF global dan secure response headers | 1 |
| `app/Config/AuthGroups.php` | Grup Shield superadmin dan operator | 1 |
| `app/Database/Seeds/*` | Registry, taxonomy, Settings, Super Admin opsional, organisasi, 35 halaman, 48 objek/referensi, menu/sub-menu | 1 |
| `tests/database/FoundationSchemaTest.php` | Memeriksa 19 tabel aplikasi pada ppid_test | 1 |
| `.htaccess`, `app/.htaccess`, `writable/.htaccess`, `vendor/.htaccess`, `uploads/.htaccess` | Blokir akses source/private folders dan eksekusi PHP pada uploads | 1 |
| `.env.example` | Contoh konfigurasi lokal tanpa rahasia | 1 |
| `README.md`, `AGENTS.md` | Panduan proyek dan instruksi kerja AI sesuai Master Dokumen | 1 |
| `.github/workflows/ci.yml`, `public/.gitkeep` | CI PHP 8.2 dengan matriks MySQL 5.7/MariaDB 10.4 dan direktori FCPATH untuk Spark | 1 |

## Masalah yang diketahui

- CI sebelumnya menimpa `database/vendor-shield.sql` hasil commit dengan ekspor baru sebelum pengujian. Sudah diperbaiki: CI sekarang mengimpor artefak yang benar-benar di-commit.
- CI head `10cf488` PASS pada push dan pull request untuk MySQL 5.7 dan MariaDB 10.4. Pemeriksaan mencakup 28 tabel total, 8 menu, 33 sub-menu, 35 halaman, 4 kategori, 1 tahun, 13 jenis konten, 24 jenis objek, 48 objek, 48 referensi halaman-objek, 8 struktur organisasi, 33 indeks pencarian, akun/grup Super Admin, validitas JSON, PHP syntax, dan PHPUnit.
- Root `.htaccess` memiliki fallback Apache lama; `vendor/.htaccess` ditambahkan dan dipastikan tetap ada setelah `composer install`. Uji HTTP lokal seluruh path sensitif file 06 §6.3 masih perlu dilakukan setelah pull: `/.env`, `/app/Config/App.php`, `/writable/logs/`, `/vendor/autoload.php`, `/composer.json`, dan `/.git/config` harus 403/404.
- Impor skema pada MariaDB hosting belum diverifikasi. Ini tetap kriteria Tahap 1 menurut file 10 §10.4.
- Super Admin seeder melewati pembuatan akun bila `PPID_SUPERADMIN_EMAIL` dan `PPID_SUPERADMIN_PASSWORD` belum diisi di `.env`.
- Repository berstatus Public sementara atas keputusan pemilik proyek. Jangan menyimpan rahasia dan kredensial di repository.

## Catatan lingkungan

- PHP CLI lokal: 8.2.12 (`E:\\xampp\\php\\php.exe`) · Ekstensi: curl, fileinfo, gd, intl, json, mbstring, mysqli, openssl, zip tersedia.
- DB lokal: MariaDB 10.4.32 · database `ppid` dan `ppid_test` berhasil dibangun ulang (masing-masing 28 tabel) · executable `E:\\xampp\\mysql\\bin\\mysql.exe`.
- Composer: 2.11.1 · Git: 2.56.0.windows.4 · Base URL: `http://localhost/ppid/`.
- PHP/DB hosting: belum diverifikasi; impor skema Tahap 1 belum diuji pada hosting.
- Cara menjalankan lokal: `php spark serve` atau Apache XAMPP melalui `http://localhost/ppid/`.
