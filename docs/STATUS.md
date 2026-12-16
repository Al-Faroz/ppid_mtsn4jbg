# STATUS — Progres Pengerjaan CMS PPID MTsN 4 Jombang

> Tempel file ini di awal setiap sesi AI. Akhiri sesi dengan meminta AI menulis ulang file ini versi terbaru.
> Terakhir diperbarui: 16 Des 2026 · Versi Master Dokumen: **v2.3** (PHP lokal 8.2.12, MariaDB 10.4.32, Opsi B Beranda)

## Posisi saat ini

- **Tahap aktif:** Tahap 1 — Fondasi (audit penerimaan akhir pada branch `tahap-1-fondasi`).
- **Terakhir selesai:** Tahap 0 — pemeriksaan lingkungan lokal.
- **Validasi lokal:** dilaporkan PASS oleh pemilik proyek pada 16 Des 2026: dependensi Composer, ekspor skema resmi Shield/Settings, reset DB utama dan DB tes, seeder dua kali, PHPUnit, serta uji akses file sensitif melalui Apache.
- **Validasi CI:** commit `d1d202d` PASS untuk event push dan pull request. Workflow sedang diperbaiki agar menguji `composer.lock` dan `database/vendor-shield.sql` yang benar-benar di-commit; tunggu CI commit perbaikan.
- **Sisa kriteria Tahap 1:** impor `database/schema.sql` pada MariaDB hosting belum dapat diverifikasi karena lingkungan/akses hosting belum disediakan. Jangan tandai Tahap 1 selesai dan jangan merge sebelum kriteria ini diselesaikan atau pemilik proyek menetapkan pengecualian.

## Tahap (file 10)

| # | Tahap | Status | Catatan |
|---|---|---|---|
| 0 | Cek lingkungan lokal | ☑ | PHP 8.2.12, ekstensi wajib, MariaDB 10.4.32, Composer 2.11.1, Git 2.56.0 terverifikasi. Hosting diperiksa menjelang Tahap 12. |
| 1 | Fondasi (setup CI4, hosting, `schema.sql`, seeder) | ◐ | Validasi lokal XAMPP dilaporkan PASS; CI commit `d1d202d` PASS. Menunggu CI yang menguji artefak commit terbaru dan impor skema pada MariaDB hosting sesuai file 10 §10.4. |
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

- Workflow CI sebelumnya menjalankan ekspor skema vendor sebelum reset, sehingga file `database/vendor-shield.sql` hasil commit tertimpa dan tidak diuji. Perbaikan workflow menghapus ekspor ulang dari job validasi dan menggunakan `composer install` agar lockfile yang diuji.
- CI pada commit `d1d202d`: dua workflow (`push` dan `pull_request`) berstatus completed/success. Hasil ini belum mencakup perubahan workflow yang sedang dibuat.
- Guard `vendor/.htaccess` dan fallback Apache 2.2 pada root `.htaccess` ditambahkan sesuai file 06 §6.3; verifikasi akses HTTP lokal perlu diulang setelah pull. Ini tetap kriteria Tahap 1 menurut file 10 §10.4; lakukan sebelum merge/deploy sesuai akses hosting yang disediakan.
- Super Admin seeder melewati pembuatan akun bila `PPID_SUPERADMIN_EMAIL` dan `PPID_SUPERADMIN_PASSWORD` belum diisi di `.env`.
- Repository berstatus Public sementara atas keputusan pemilik proyek. Pertahankan larangan menyimpan rahasia dan kredensial di repository.

## Catatan lingkungan

- PHP CLI lokal: 8.2.12 (`E:\\xampp\\php\\php.exe`) · Ekstensi: curl, fileinfo, gd, intl, json, mbstring, mysqli, openssl, zip tersedia.
- DB lokal: MariaDB 10.4.32 · database `ppid` dan `ppid_test` berhasil dibangun ulang (masing-masing 28 tabel) · executable `E:\\xampp\\mysql\\bin\\mysql.exe`.
- Composer: 2.11.1 · Git: 2.56.0.windows.4 · Base URL: `http://localhost/ppid/`.
- PHP/DB hosting: belum diverifikasi; impor skema Tahap 1 belum diuji pada hosting.
- Cara menjalankan lokal: `php spark serve` atau Apache XAMPP melalui `http://localhost/ppid/`.
