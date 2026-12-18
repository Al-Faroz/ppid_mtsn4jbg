## 18 Desember 2026 — Koreksi kebutuhan kategori

- Pemilik proyek menetapkan bahwa kategori `Berkala`, `Serta Merta`, `Setiap Saat`, dan `Dikecualikan` tidak diperlukan dalam CMS PPID.
- Tidak ada empat kategori bawaan dan tidak ada seed kategori otomatis. Record kategori yang ditemukan pada dump lama hanya data historis, bukan requirement.
- `kategori_data` dan FK `item_konten.kategori_id` dipertahankan sementara untuk kompatibilitas skema; penggunaannya sebagai pengelompokan generik belum disetujui dan ditinjau pada desain Tahap 4C.
- `PpidTaxonomySeeder` dijadikan no-op agar instalasi baru maupun pengulangan seeder tidak membuat kategori tersebut. Tidak ada penghapusan record dari database `ppid` melalui perubahan ini.
- Perubahan ini mengoreksi Master CMS v3.0, Desain Model Data, Plan Refactoring, dan status implementasi. Master v3.0 tetap acuan normatif setelah koreksi ini.

## 18 Desember 2026 — Rekonstruksi baseline seeder CMS v3.0

- Audit CI #407 menemukan akar kegagalan: assertion CI masih mengharapkan 24 jenis Objek, padahal registry aktif v3.0 tepat tujuh. Query JSON belum pernah dijalankan karena pemeriksaan jumlah record berhenti lebih dahulu.
- `PpidRegistrySeeder` kini hanya menulis tujuh jenis Objek v3.0. `jenis_konten` tidak diisi pada instalasi bersih; tabel/FK tetap dipertahankan sebagai metadata legacy dan data historis pada database yang sudah ada tidak dihapus.
- `PpidPagesSeeder` tidak lagi menanam 35 halaman mockup v2.4. Halaman tidak dibuat otomatis karena spesifikasi baru belum menetapkan identitas dan slug final. Halaman dinamis dibuat melalui modul Halaman agar blok Rich Text awal dibuat atomik; Landing Page dikelola modul khusus.
- `PpidNavigationSeeder` menunda konfigurasi menu sampai modul navigasi diterima dan relasi halaman/tujuannya tersedia. Acuan hierarki yang disetujui tetap `docs/STRUKTUR-MENU-AWAL-WEBSITE.md`.
- `PpidOrganizationSeeder` tidak lagi memasukkan nama/jabatan mockup yang belum diverifikasi sebagai data resmi.
- Koreksi pemilik proyek 18 Desember 2026: empat kategori klasifikasi `Berkala`, `Serta Merta`, `Setiap Saat`, dan `Dikecualikan` tidak diperlukan. `PpidTaxonomySeeder` tidak boleh membuat kategori bawaan; tahun juga tidak di-seed statis.
- CI #414 pada commit `2cbbb15802b0225a13486a2064c184a533f281ed` **PASS** pada MySQL 5.7 dan MariaDB 10.4. Seeder dijalankan dua kali, pemeriksaan schema/registry/JSON lulus, PHP syntax lulus, PHPUnit **85 tes / 314 assertions PASS** pada kedua engine.
- Ini adalah rekonstruksi baseline seeder untuk database baru/tes, bukan reset database aplikasi. Database `ppid` tidak disentuh. Data lama pada database yang sudah ada tetap menunggu inventaris, backup, simulasi reset konten, dan persetujuan pelaksanaan.
- Tahap 4B masih **belum diterima** sampai penerimaan browser Super Admin dan Operator selesai. Jangan mulai Tahap 4C sebelum gerbang 4B ditutup.


# STATUS — Progres Pengerjaan CMS PPID MTsN 4 Jombang

> **Diperbarui:** 18 Desember 2026 · **Master normatif:** v3.0 · **Plan Refactoring:** disetujui · **Pola Git:** main-only.

## Status aktif
- **Struktur menu awal:** nama dan hierarki final menurut tabel koreksi pemilik proyek, dicatat di `docs/STRUKTUR-MENU-AWAL-WEBSITE.md`: 7 menu utama (Beranda, Tentang Kami, PPID, Layanan, Info Publikasi, Program Madrasah, Kontak). Lima submenu Program Madrasah dan dua submenu Kontak sudah ditambahkan. Kode resmi lima submenu Program Madrasah, slug/URL, serta sebagian identitas halaman CMS belum diberikan dan tidak boleh ditebak. Navigasi tetap dinamis.
- **Tahap aktif:** Rekonsiliasi dokumentasi dan perbaikan ulang Tahap 4B. Implementasi awal commit `86ad1d7` belum diterima; hasil PHPUnit lokal terakhir 73/74 tes dengan 1 failure pada `ObjekManagementTest`.
- **Master CMS v3.0** adalah acuan normatif dan **Plan Refactoring v3.0 telah disetujui pemilik proyek pada 18 Desember 2026**.
- **Tahap 3A — Penutupan audit teknis: selesai** pada repository `main` commit `bd51d71614a145f16a45c8043d1030ec8023660d`. Tidak ada perubahan kode, skema, seeder, atau database selama audit.
- **Baseline lokal:** PHP 8.2.12, MariaDB 10.4.32, CodeIgniter 4.7.7, Composer 2.11.1, Node.js 26.14.0, npm 11.21.3, PHPUnit 10.5.67.
- **Baseline PHPUnit:** 72 tests, 241 assertions, 0 failures, 0 errors. Coverage: classes 24,00%, methods 35,63%, lines 34,18%.
- Database aplikasi `ppid` dan database tes `ppid_test` telah diverifikasi terpisah. PHPUnit menggunakan `ppid_test`.
- **Tahap 3B — Desain model data dan strategi migrasi: selesai.** Struktur blok, relasi media, metadata legacy, mapping registry, DDL target, urutan patch, backup/rollback, dan 25 tes telah ditetapkan.
- **Tahap 3B — desain model data: diterima untuk implementasi melalui instruksi melanjutkan pengerjaan pada 18 Desember 2026.**
- **Tahap 4A — Fondasi Halaman dan blok: implementasi awal sudah di-commit; menunggu penerapan patch hanya pada `ppid_test` dan pengujian lokal.
- Data konten lama belum di-reset. Persetujuan Plan tidak otomatis menjadi izin reset; reset database aplikasi memerlukan backup, verifikasi target, simulasi, dan persetujuan eksplisit tersendiri.
- Pola Git: **main-only**. Tidak membuat branch/PR paralel, tidak force push, dan tidak rewrite history.

## Urutan kerja
1. Master Dokumen v3.0.
2. Audit repository dan dump SQL.
3. Plan Refactoring v3.0 — disetujui.
4. Tahap 3A audit teknis — selesai.
5. Tahap 3B desain model data dan strategi migrasi — selesai.
6. Tahap 4A — Fondasi Halaman dan blok; implementasi awal tersedia, menunggu pengujian lokal dan acceptance.
7. Implementasi CMS berurutan; setiap tahap harus memenuhi acceptance sebelum tahap berikutnya.
8. Pengisian konten website berdasarkan rancangan pemilik proyek.

## Keputusan struktur menu awal — koreksi 18 Desember 2026
- Struktur menu final diperbarui berdasarkan tabel koreksi pemilik proyek: tujuh menu utama termasuk Kontak; Program Madrasah kini memiliki lima submenu; Kontak memiliki dua submenu.
- Dokumen `docs/STRUKTUR-MENU-AWAL-WEBSITE.md` menggantikan daftar sebelumnya yang belum lengkap.
- Kode resmi lima submenu Program Madrasah, slug, URL final, serta sebagian identitas halaman induk/halaman CMS belum diberikan.
- Menu dan Halaman CMS terpisah serta dihubungkan dengan relasi. Navigasi CMS tetap dinamis.
- Konfigurasi awal dimasukkan pada Tahap 4H setelah modul navigasi diterima.

## Perbaikan ulang Tahap 4B
- Implementasi awal commit `86ad1d7` belum diterima. PHPUnit lokal terakhir yang dilaporkan: 73/74 tes, satu failure `ObjekManagementTest::testPageEditorAllowsObjectWithoutLegacyTypeCompatibilityAndSavesOrder`.
- Akar masalah mengindikasikan ketidaksinkronan kontrak lama `halaman_objek` dan editor baru `halaman_blok`; perbaikan harus menyelaraskan alur Library dan editor, bukan hanya mengubah assertion.
- Langkah berikutnya: audit PageBlockService, controller, view, route, ObjekController, transaksi, sanitizer, legacy references, dan seluruh tes terkait sebelum perubahan kode.
- Tidak ada perubahan database aplikasi atau `ppid_test` pada langkah dokumentasi/review.

## Hasil Tahap 3B
- Sumber kebenaran blok: `halaman_blok`; relasi media inline: `halaman_blok_media`.
- `halaman.jenis_konten_id` nullable pada desain target; FK legacy dipertahankan sementara.
- `halaman_objek` dipertahankan sebagai legacy dan tidak menjadi sumber editor/renderer setelah cutover.
- Desain DDL menjadi dasar `database/schema.sql` dan patch `database/patches/001_cms_v3_page_blocks.sql` pada Tahap 4A. Patch belum dijalankan pada database mana pun.

## Implementasi Tahap 4A — fondasi awal

- Commit awal: `373acb7`; perapian service dan fixture: `fb2712f`; tes Landing Page dan cleanup: `62ad8df`.
- `database/schema.sql` kini memuat kolom `halaman.jenis_konten_id` nullable serta tabel `halaman_blok` dan `halaman_blok_media`.
- Patch untuk database yang sudah ada tersedia di `database/patches/001_cms_v3_page_blocks.sql`.
- `PageBlockService` menyediakan pembuatan halaman atomik, blok Teks Kaya, blok Objek v3.0, pembacaan, pengubahan Teks Kaya, pengurutan, aktif/nonaktif, soft delete, dan restore.
- Pembuatan halaman dinamis melalui modul Halaman menghasilkan satu blok Teks Kaya kosong dalam transaksi yang sama dengan metadata dan Activity Log. Metadata Jenis Konten pada halaman baru menjadi NULL. Rezim Landing Page tidak membuat blok.
- Daftar Halaman memakai LEFT JOIN agar halaman tanpa Jenis Konten tetap tampil. `halaman_objek` tidak dihapus dan belum dimigrasikan.
- Tes Foundation dan feature diperbarui. **Belum ada hasil PHPUnit untuk commit ini**; CI push #351 masih queued saat status diperbarui.
- Patch SQL belum dijalankan. Database aplikasi `ppid` tidak disentuh; langkah uji berikutnya hanya menerapkan patch ke `ppid_test`.

## Pembagian konten
Pemilik proyek menyusun rancangan isi tiap halaman secara mandiri. AI tidak membuat naskah final. Saat implementasi Landing Page dimulai, gunakan dummy untuk pengujian dan minta data nyata dari pemilik proyek ketika diperlukan.

## Riwayat implementasi sebelum v3.0 (arsip)
## Posisi terakhir sebelum Master v3.0 (arsip)

- **Tahap aktif:** Tahap 4B — Editor Halaman & Pustaka Objek, branch `tahap-4b-modul-objek`, berbasis merge commit PR #4 `2044f19`. Kontrak v2.4 diterapkan: editor kontainer Halaman dan form terstruktur untuk Objek aktif. PHPUnit lokal 72/241 PASS; CI push #312 pada `d740de6` PASS untuk MySQL 5.7 dan MariaDB 10.4. Menunggu PR dan penerimaan browser.
- **Terakhir selesai:** Tahap 0–3 dan Tahap 4A — Modul Halaman (PR #4 merged ke `main`, merge commit `2044f192ce73eb902ad2e34a119046fca93de434`). Validasi Tahap 4A: PHPUnit lokal 62 tes/185 assertions PASS; CI MySQL 5.7 dan MariaDB 10.4 PASS. Hosting tetap ditunda sampai Tahap 12 — Deploy.
- **Validasi lokal:** PASS dilaporkan pemilik proyek pada 16 Des 2026: Composer, ekspor skema resmi Shield/Settings, reset DB utama dan DB tes, seeder dua kali, PHPUnit, serta uji Apache lengkap setelah pull `6354bec`. Keenam path file 06 §6.3 (`/.env`, `/app/Config/App.php`, `/writable/logs/`, `/vendor/autoload.php`, `/composer.json`, `/.git/config`) menghasilkan HTTP 403.
- **Validasi CI Tahap 1:** commit `de64d8d` PASS untuk push dan pull request pada MySQL 5.7 serta MariaDB 10.4. **Validasi CI Tahap 2:** PR #2, commit `44fa32e`, PASS pada MySQL 5.7 dan MariaDB 10.4; masing-masing 20 tes dan 55 assertions.
- **Kriteria Tahap 1:** PASS dan PR #1 merged. Tidak ada blocker Tahap 1 terkait hosting; verifikasi hosting dipindahkan ke Tahap 12 — Deploy.

## Tahap (file 10)

| # | Tahap | Status | Catatan |
|---|---|---|---|
| 0 | Cek lingkungan lokal | ☑ | PHP 8.2.12, ekstensi wajib, MariaDB 10.4.32, Composer 2.11.1, Git 2.56.0 terverifikasi. Hosting diperiksa menjelang Tahap 12. |
| 1 | Fondasi (setup CI4, `schema.sql`, seeder) | ☑ | PASS: reset DB + seeder lokal, PHPUnit, enam path HTTP sensitif 403, CI MySQL 5.7 + MariaDB 10.4 (push dan PR). Hosting dipindahkan ke Tahap 12. |
| 2 | Admin: Auth, layout Sneat, dashboard | ☑ | PASS: login/logout Shield, role Super Admin/Operator, dashboard Sneat, throttling, session timeout, CSRF dan pembatasan route. Operator menerima HTTP 403 saat membuka `/manager/system` (uji browser pemilik proyek). PHPUnit lokal pada head `ee14d9f`: 20 tes/56 assertions, tanpa kegagalan; satu warning karena driver code coverage tidak tersedia. CI run #199 pada head `ee14d9f`: success. PR #2 squash-merged ke `main` pada 17 Des 2026, merge commit `8f512743d534f0b0cb008dd25f1fbd2afd27f87e`.
| 3 | Modul master (menu, sub-menu, kategori, tahun, user, setting) | ☑ | PR #3 squash-merged ke `main` pada 17 Des 2026, merge commit `80d97f79fa3e33ee721f3a78907aad1c9433343b`. PHPUnit lokal pemilik proyek 35 tes/102 assertions PASS; CI PASS; penerimaan browser setelah perbaikan Activity Log dilaporkan OK. |
| 4A | Modul Halaman | ☑ | PR #4 merged ke `main` pada 17 Des 2026, merge commit `2044f192ce73eb902ad2e34a119046fca93de434`; PHPUnit 62/185 dan CI MySQL 5.7/MariaDB 10.4 PASS. |
| 4B | Editor Halaman & Pustaka Objek | ◐ | Implementasi direkonsiliasi dengan Master v3.0; PHPUnit lokal pada commit `9fac36d`: 76 tes/254 assertions PASS. Perbaikan lanjutan create-from-editor, daftar halaman terdampak, dan tes kontrak editor sedang disiapkan. Browser Super Admin/Operator dan CI MySQL 5.7/MariaDB 10.4 masih menunggu. |
| 4C | Modul Item Konten | ☐ | Datatable/Kalender; profil dengan dokumen mewajibkan file per item publish, profil tanpa dokumen menyembunyikan field file; audit, pencarian, lifecycle. Dikerjakan setelah 4B selesai dan merged. |
| 4D | Gambar & Google Drive | ☐ | Upload gambar resmi dan media; metadata/link Drive untuk lampiran item. Dikerjakan setelah 4C selesai dan merged. |
| 5 | Frontend (layout, render semua jenis, routing dinamis, Beranda) | ☐ | Beranda Opsi B sesuai file 14 dan ZIP acuan. |
| 6 | Integrasi WP | ☐ | Menunggu OQ-22 |
| 7 | Integrasi SAPA | ☐ | Menunggu OQ-22 |
| 8 | Search, SEO, redirect | ☐ | |
| 9 | Responsif | ☐ | |
| 10 | Keamanan | ☐ | |
| 11 | Pengujian | ☐ | |
| 12 | Deploy | ☐ | Verifikasi versi PHP/MariaDB hosting, impor skema + seeder, konfigurasi production, HTTPS, akses file sensitif, dan go-live dilakukan setelah aplikasi lokal siap. |

Legenda: ☐ belum · ◐ berjalan · ☑ selesai dan teruji

## Keputusan / asumsi baru (dari sesi AI atau jawaban OQ)

| Tanggal | Keputusan | Sumber (OQ/sesi) |
|---|---|---|
| 16 Des 2026 | PHP lokal tetap 8.2.12 sesuai XAMPP; versi PHP hosting diverifikasi terpisah sebelum deploy. | Instruksi pemilik proyek |
| 16 Des 2026 | MariaDB lokal 10.4.32; database `ppid` terverifikasi kosong pada awal Tahap 1. | Pemeriksaan lokal |
| 16 Des 2026 | Super Admin awal hanya dibuat bila `PPID_SUPERADMIN_EMAIL` dan `PPID_SUPERADMIN_PASSWORD` tersedia di `.env`; tidak ada password default di source. | Keamanan seeder |
| 16 Des 2026 | Repository GitHub tetap Public untuk sementara atas instruksi pemilik proyek; ini pengecualian sementara dari default Private pada file 15. Tidak boleh ada `.env`, kredensial, token, atau data rahasia di commit. | Instruksi pemilik proyek |
| 16 Des 2026 | Dump vendor meniadakan `DEFAULT NULL` eksplisit pada kolom `TEXT` agar kompatibel dengan MySQL 5.7; kolom nullable tetap memiliki default NULL implisit. | docs/12 §12.9 + validasi CI |
| 17 Des 2026 | Pengembangan dan penerimaan dilakukan di lingkungan lokal terlebih dahulu. Hosting tidak menjadi blocker Tahap 1 atau tahap pengembangan; verifikasi hosting dan deployment dikerjakan pada Tahap 12 setelah aplikasi lokal siap. | Instruksi pemilik proyek |

## Implementasi Tahap 2 (selesai — PR #2 merged)

- `app/Config/Auth.php`: Shield login-only; registrasi, magic-link, dan remember-me dinonaktifkan.
- `app/Config/Routes.php`: login/logout POST dengan CSRF; `/manager` untuk Super Admin + Operator dan `/manager/system` khusus Super Admin. Route `/manager/system` memakai filter `superadminOnly` agar Operator menerima HTTP 403 eksplisit, bukan redirect Shield.
- `app/Filters/LoginAttemptThrottle.php`: blokir IP setelah 5 kegagalan login dalam jendela 15 menit; masa blokir 15 menit sejak kegagalan terakhir.
- `app/Filters/AdminSessionTimeout.php`: idle timeout 30 menit dan absolute lifetime 8 jam; waktu absolut dimulai dari event login Shield. `Session.expiration` dibatasi 8 jam; cookie produksi Secure, HttpOnly, SameSite=Lax.
- `app/Controllers/Manager/DashboardController.php`: ringkasan halaman, item, draft, mockup, serta status sinkron WP/SAPA dihitung dari database.
- `app/Views/Auth/*`, `app/Views/manager/*`: login dan dashboard menggunakan layout Sneat Free v3.0.0; aset vendor disimpan lokal di `assets/sneat/`, tanpa CDN. `assets/css/ppid-admin.css` hanya untuk identitas PPID dan penyesuaian kecil.
- Tes: `tests/unit/AdminSessionPolicyTest.php`, `tests/unit/LoginAttemptPolicyTest.php`, `tests/unit/AdminAuthConfigurationTest.php`, `tests/unit/AdminRouteConfigurationTest.php`, `tests/feature/AdminAccessTest.php`. PHPUnit CI PASS 20 tes/55 assertions pada kedua engine DB.
- `app/Config/Settings.php` menggunakan Array handler hanya saat PHPUnit agar feature test tidak bergantung pada fixture DB yang di-reset; runtime lokal/production tetap memakai Database handler.
- Aset resmi Sneat Free v3.0.0 dipin pada tag rilis `v3.0.0` (commit upstream `c6424a81f04adefce888f2e9dc8ef27745c8553e`); lisensi MIT disertakan di `assets/sneat/LICENSE`. Atribusi ThemeSelection ditampilkan pada footer admin. Font memakai fallback sistem sesuai file 14; tidak ada Google Fonts/CDN. Uji browser 17 Des 2026: pemilik proyek mengonfirmasi tampilan login Sneat sudah benar setelah aset dipindahkan dari `public/assets/` ke `assets/` (commit `7505add`, sesuai file 06 §6.3). Uji Dashboard menemukan `$sync` tidak diteruskan ke partial karena argumen kedua `$this->include()` adalah opsi include, bukan data view. Perbaikan commit `acdf6d0` mengganti kedua pemanggilan dengan `view('manager/partials/sync_status', ['sync' => ...])`. Uji browser Dashboard Super Admin/Operator tampil normal; Operator tidak melihat menu Area Super Admin. Uji akses langsung Operator ke `/manager/system` menghasilkan `403 Forbidden`. PHPUnit lokal head `ee14d9f`: 20 tes/56 assertions PASS (warning hanya driver code coverage tidak tersedia); CI run #199 PASS. PR #2 merged dengan squash commit `8f512743d534f0b0cb008dd25f1fbd2afd27f87e`.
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
- Root `.htaccess` memiliki fallback Apache lama; `vendor/.htaccess` ditambahkan dan dipastikan tetap ada setelah `composer install`. Uji HTTP lokal seluruh path sensitif file 06 §6.3 setelah pull `6354bec`: keenam path menghasilkan 403 pada 16 Des 2026.
- Impor skema pada MariaDB hosting belum dilakukan dan memang ditunda sampai Tahap 12 — Deploy; hal ini bukan blocker Tahap 1.
- Super Admin seeder melewati pembuatan akun bila `PPID_SUPERADMIN_EMAIL` dan `PPID_SUPERADMIN_PASSWORD` belum diisi di `.env`.
- Repository berstatus Public sementara atas keputusan pemilik proyek. Jangan menyimpan rahasia dan kredensial di repository.

## Catatan lingkungan

- PHP CLI lokal: 8.2.12 (`E:\\xampp\\php\\php.exe`) · Ekstensi: curl, fileinfo, gd, intl, json, mbstring, mysqli, openssl, zip tersedia.
- DB lokal: MariaDB 10.4.32 · database `ppid` dan `ppid_test` berhasil dibangun ulang (masing-masing 28 tabel) · executable `E:\\xampp\\mysql\\bin\\mysql.exe`.
- Composer: 2.11.1 · Git: 2.56.0.windows.4 · Base URL: `http://localhost/ppid/`.
- PHP/DB hosting: belum diverifikasi; sengaja dijadwalkan pada Tahap 12 — Deploy setelah aplikasi lokal siap.
- Cara menjalankan lokal: `php spark serve` atau Apache XAMPP melalui `http://localhost/ppid/`.


## Pembaruan penerimaan Tahap 2 — 17 Des 2026

- Bukti browser pemilik proyek: Dashboard Super Admin tampil; Area Super Admin terlihat dan /manager/system dapat dibuka. Dashboard Operator tampil dan menu Area Super Admin tidak terlihat.
- Setelah commit c2ef0a0, filter SuperAdminOnly semula mengembalikan HTTP 403 tetapi merender view errors/html/error_403 yang tidak tersedia pada aplikasi; uji lokal menghasilkan ViewException.
- Perbaikan pada commit 7c0b92c menghilangkan ketergantungan pada view yang tidak tersedia. Filter kini mengembalikan status HTTP 403 dengan body teks sederhana untuk pengguna non-Super Admin.
- Penerimaan akhir: pemilik proyek menarik head `ee14d9f`, menjalankan PHPUnit (20 tes/56 assertions PASS; warning code coverage saja), dan mengonfirmasi browser Operator menerima `403 Forbidden` di `/manager/system`. CI run #199 PASS. PR #2 diubah menjadi Ready for review lalu squash-merged pada 17 Des 2026; merge commit `8f512743d534f0b0cb008dd25f1fbd2afd27f87e`. Tahap 2 dinyatakan selesai.


## Implementasi Tahap 3 — branch tahap-3-modul-master

- Dibuat satu branch tahap: `tahap-3-modul-master`, berbasis `main` head `bd404a94`.
- Ditambahkan `MasterController` untuk kategori, tahun, menu, sub-menu, user Shield, Setting per grup, Activity Log, soft delete dan pulihkan.
- Ditambahkan `AuditLogger`; ringkasan log hanya menyebut jenis kejadian/entitas, tidak menyimpan nilai lama atau isi konten.
- Ditambahkan tampilan daftar/form master dan form Setting, serta tautan menu admin berbasis role.
- Route modul master memakai autentikasi dan grup Super Admin/Operator; controller mengulang pemeriksaan role untuk menu, user, activity log, dan Setting selain Beranda.
- Kategori/Tahun yang masih direferensikan `item_konten` ditolak saat soft delete. Hapus menu melakukan soft delete sub-menu terkait; pulihkan menu memulihkan sub-menu.
- Validasi lokal pemilik proyek pada commit `289ec70`: lima file PHP lolos `php -l`; PHPUnit 28 tes/77 assertions tanpa kegagalan (satu warning runner karena code coverage driver tidak tersedia); route `manager/master/*` terdaftar; tabel database `ppid` tersedia. Bukti ini mendahului perbaikan whitelist CRUD.
- Perbaikan lanjutan: `canManage()` kini membatasi CRUD hanya ke `kategori`, `tahun`, `menu`, `submenu`, dan `users`; `activity` dan `beranda` tidak lagi diperlakukan sebagai resource CRUD. Tes konfigurasi ditambahkan. Menunggu CI pada head terbaru dan pengujian lokal ulang.
- Belum dinyatakan PASS: pengujian browser CRUD/role/Setting/Activity Log dan penerimaan pemilik proyek belum dilaporkan. Kriteria menu nonaktif pada navigasi publik perlu diverifikasi saat modul navigasi frontend Tahap 5 tersedia.

### Review lanjutan Tahap 3 — 17 Des 2026

- Validasi lokal pemilik proyek pada head `69716fd`: `php -l` untuk `MasterController.php` dan `MasterModuleConfigurationTest.php` PASS; PHPUnit 29 tes/78 assertions PASS. Satu warning runner karena driver code coverage tidak tersedia.
- CI pada head `69716fd`: Push run #241 dan Pull Request run #242 keduanya success.
- Review menemukan form edit User Shield mengakses `$row['id']`, padahal entitas User berupa objek. Diperbaiki pada commit `c67dc98` agar ID akun dibaca melalui `$row->id`; tes regresi ditambahkan pada commit `e52b89b`.
- Head setelah perbaikan: `e52b89b` (CI terbaru dan PHPUnit lokal setelah perubahan ini masih harus diverifikasi). Uji browser seluruh CRUD, role, Setting, dan Activity Log masih menunggu pemilik proyek.

### Perbaikan Area Super Admin — 17 Des 2026

- Uji browser pemilik proyek memperlihatkan `/manager/system` masih memakai placeholder Tahap 2, padahal modul Pengguna, Menu, Activity Log, dan grup Setting sudah menjadi cakupan Tahap 3.
- Tampilan `app/Views/manager/system.php` diganti menjadi pusat navigasi Area Super Admin dengan tautan langsung ke Pengguna, Menu & Sub-menu, Activity Log, serta Pengaturan Umum, Sosial Media, Link Eksternal, WordPress, SAPA, dan SEO.
- Ditambahkan tes regresi yang memastikan tautan modul tersedia dan teks placeholder lama tidak muncul.
- Perlu uji browser ulang oleh pemilik proyek setelah menarik commit perbaikan; akses route tetap dibatasi filter `superadminOnly`.
### Rekonsiliasi menyeluruh Tahap 3 — 17 Desember 2026

Acuan: Master Dokumen v2.3 (docs/00, 05, 09, 10 §10.3–10.7, 11, 12, 15) dan implementasi pada branch ini.

#### Perbaikan hasil review
- Area Super Admin yang sebelumnya placeholder sudah menjadi pusat navigasi ke Pengguna, Menu & Sub-menu, Activity Log, serta enam grup pengaturan. Tes regresi memastikan placeholder tidak muncul kembali.
- Form edit User memakai properti entitas Shield ($row->id), bukan akses array.
- Kunci wp_endpoint dihapus dari grup Settings karena tidak tercantum pada daftar kunci resmi Master Dokumen v2.3.
- URL Settings sekarang dibatasi ke HTTP/HTTPS atau path lokal satu garis miring; skema lain, URL protokol-relatif (//host), karakter kontrol, dan backslash ditolak.
- Nilai wp_ttl, wp_timeout, wp_jumlah_beranda, dan sapa_timeout divalidasi sebagai integer dengan batas; form menampilkan input numerik dengan batas yang sama.
- Ditambahkan perlindungan agar akun yang sedang login tidak dapat menghapus dirinya sendiri, serta Super Admin terakhir tidak dapat dihapus atau diturunkan menjadi Operator.
- Tes regresi ditambahkan untuk tautan Area Super Admin, kesesuaian kunci Settings, validasi numerik/URL, dan pencegahan lockout Super Admin.

#### Batas penerimaan yang masih harus dibuktikan
- PHPUnit dan CI wajib dijalankan ulang pada HEAD terbaru setelah perubahan review ini.
- Pemilik proyek perlu menguji alur CRUD, Settings, Activity Log, dan pembatasan Operator pada browser lokal. Bukti browser yang tersedia sejauh ini: halaman /manager/system telah berubah dan menampilkan Area Super Admin baru.
- Kriteria Tahap 3 menyebut menu nonaktif tidak tampil di navigasi publik. Integrasi navigasi publik merupakan Tahap 5; perilaku akhirnya harus diverifikasi ketika Tahap 5 dikerjakan. Jangan mengklaim kriteria ini telah lulus pada Tahap 3.
- Tahap 3 belum PASS dan PR #3 belum boleh di-merge sebelum tes terbaru dan penerimaan browser selesai.

### Penutupan temuan retensi Activity Log — 17 Desember 2026

- Keputusan K18 Master Dokumen v2.3 mensyaratkan retensi satu tahun dan opsi penghapusan dari admin.
- Ditambahkan aksi POST khusus `manager/master/activity/purge`, hanya Super Admin, yang menghapus permanen catatan `log_audit` dengan `created_at` lebih lama dari satu tahun. Catatan audit atas aksi purge tetap dibuat setelah penghapusan.
- Halaman Activity Log menampilkan rentang retensi dan tombol penghapusan log kedaluwarsa dengan konfirmasi.
- Tes regresi kontrak ditambahkan untuk batas satu tahun, route, dan kontrol UI.
- Pemeriksaan skema memastikan relasi langsung Kategori/Tahun yang membatasi penghapusan adalah `item_konten.kategori_id` dan `item_konten.tahun_id`; pemeriksaan existing pada `item_konten` dipertahankan, tidak menambah asumsi relasi lain.
- Tes lokal dan CI pada revisi setelah penambahan retensi masih menunggu.

### Koreksi tes retensi Activity Log — 17 Desember 2026

- Pemilik proyek menjalankan PHPUnit pada commit `750cf10`: 34 tes, 92 assertions; satu error `Undefined variable $cutoff` pada tes kontrak retensi, bukan pada controller.
- Penyebab: assertion memakai string PHP bertanda kutip ganda sehingga `$cutoff` diinterpolasi ketika tes berjalan.
- Diperbaiki dengan meng-escape `$cutoff` agar assertion memeriksa ekspresi kode secara literal. Commit koreksi: `d77a160`.
- Menunggu validasi ulang PHPUnit lokal dan CI pada head `d77a160`; jangan menyatakan Tahap 3 PASS sebelum hasilnya tersedia.


### Investigasi Activity Log — 17 Desember 2026

- Penerimaan browser pemilik proyek: Kategori/Tahun, Menu/Sub-menu, Pengguna, Setting, dan pembatasan Operator dinyatakan OK; Activity Log belum menampilkan catatan.
- Penelusuran kode memastikan aksi CRUD memanggil AuditLogger::record() setelah operasi tulis dan halaman Activity Log membaca log_audit (urut terbaru, batas 200 baris). Penyebab runtime pada database lokal belum dapat dipastikan hanya dari source repository.
- AuditLogger diperkuat: memakai null-safe access untuk identitas pengguna dan memeriksa hasil INSERT serta affectedRows(). Kegagalan penyimpanan sekarang menghasilkan exception yang eksplisit, tidak diam-diam dianggap berhasil.
- Ditambahkan tests/database/AuditLoggerIntegrationTest.php: menjalankan logger pada koneksi PHPUnit ppid_test, membaca kembali baris yang ditulis, memeriksa kolom inti, lalu membersihkan fixture dalam blok finally.
- Status verifikasi: perubahan sudah dikirim ke branch tahap-3-modul-master; PHPUnit lokal pemilik proyek dan CI setelah perubahan ini masih harus dijalankan. Jika tes integrasi PASS tetapi Activity Log lokal tetap kosong, langkah diagnosis berikutnya adalah memeriksa koneksi/database aktual dan error log aplikasi pada saat aksi CRUD—tanpa mengubah .env atau database utama.
- Tahap 3 tetap belum PASS; PR #3 tetap terbuka sampai tes otomatis dan penerimaan browser Activity Log terbukti.


## Implementasi Tahap 4A — Modul Halaman (branch tahap-4a-modul-halaman)

- PR #3 Tahap 3 telah diverifikasi merged ke `main` pada merge commit `80d97f79fa3e33ee721f3a78907aad1c9433343b`.
- Branch `tahap-4a-modul-halaman` dibuat dari `main` setelah merge PR #3.
- Ditambahkan `HalamanController` dan tampilan daftar/form untuk metadata Halaman: judul, slug, Jenis Konten registry, template, ringkasan, status, dan metadata SEO.
- Jenis Konten diambil dari tabel `jenis_konten`; tipe `landing` dikecualikan agar komposisi dan pengelolaan Beranda tetap melalui jalur khusus sesuai R-05.
- Ditambahkan soft delete/pulihkan. Halaman Beranda tidak dapat diedit atau dihapus melalui modul Halaman.
- Perubahan slug membuat redirect HTTP 301, memperbarui redirect yang sebelumnya menunjuk slug lama, dan mencegah rantai/loop redirect.
- Aksi pembuatan, perubahan, penghapusan, dan pemulihan dicatat melalui `AuditLogger`.
- Route modul memakai filter session, ppidSession, dan grup Super Admin/Operator; tautan Halaman ditambahkan pada navigasi admin.
- Tes kontrak ditambahkan di `tests/unit/HalamanModuleContractTest.php`. Hasil PHPUnit lokal dan CI pada branch ini belum tersedia; uji browser pemilik proyek juga belum dilakukan.

### Review dan perbaikan Tahap 4A — 17 Desember 2026

- Review menemukan dua kondisi yang perlu dijaga: Halaman dengan Jenis Konten nonaktif harus tetap dapat disimpan ketika tipenya tidak berubah; perubahan tipe tidak boleh membuat Referensi Objek yang ada melanggar registry `objek_diizinkan`.
- `HalamanController` kini mengizinkan tipe nonaktif yang sedang dipakai hanya untuk penyimpanan ulang Halaman tersebut. Pemilihan tipe nonaktif untuk Halaman baru atau penggantian tipe tetap ditolak.
- Perubahan Jenis Konten sekarang memeriksa Referensi yang ada terhadap registry tujuan dan menolak perubahan bila ada Objek yang tidak diizinkan. Kebijakan ini diuji di `tests/unit/PageContentTypePolicyTest.php`, dengan pemeriksaan kontrak controller di `tests/unit/HalamanModuleContractTest.php`.
- Verifikasi lokal 17 Des 2026: PHP 8.2.12 `php -l` pada empat file yang berubah/ditambahkan PASS; `git diff --check` PASS; pemeriksaan kebijakan langsung mengizinkan Objek yang sesuai dan menolak yang tidak sesuai. `vendor\bin\phpunit --no-coverage` PASS: 46 tes/124 assertions pada konfigurasi database `ppid_test`. Perintah PHPUnit biasa menyelesaikan 46 tes/124 assertions tetapi mengembalikan exit code 1 karena warning driver code coverage tidak tersedia.
- Tidak ada perubahan skema, seeder, atau database aplikasi. CI untuk revisi terbaru dan uji browser belum dilakukan; Tahap 4A tetap ◐.
- Catatan uji manual untuk Super Admin dan Operator: buka `/manager/halaman`; pastikan Beranda hanya tampil read-only; edit Halaman bertipe nonaktif tanpa mengganti tipenya lalu simpan; ganti tipe Halaman yang memiliki Referensi Objek ke tipe yang tidak mengizinkan Objek tersebut dan pastikan perubahan ditolak; ubah slug Halaman sederhana dan pastikan database hanya menyimpan rantai redirect langsung; lakukan soft delete lalu pulihkan. Pastikan aksi tercatat di Activity Log. Uji perubahan ditolak tidak mengubah data.
- Tes feature `tests/feature/HalamanManagementTest.php` ditambahkan untuk daftar, pembuatan, Jenis Konten aktif/nonaktif, kompatibilitas Referensi, redirect 301 tanpa rantai, proteksi landing, soft delete/pulihkan, dan Activity Log. Seluruh fixture memakai database `ppid_test` dan dibersihkan setelah tes.
- Suite penuh mengungkap tes contoh CI4 `ExampleDatabaseTest` memundurkan semua riwayat migrasi pada `ppid_test`, sehingga tabel Shield terhapus sebelum tes Halaman. Fixture contoh diperbaiki agar tidak melakukan refresh schema, menjalankan migrasi/seed sekali, dan seed berulang secara idempoten.
- Setelah `scripts/db-reset.ps1 -Test`, verifikasi penuh 17 Des 2026: `vendor\bin\phpunit --no-coverage` PASS, 54 tes/158 assertions; `$env:XDEBUG_MODE = 'coverage'; vendor\bin\phpunit` PASS, 54 tes/158 assertions. Coverage seluruh app meningkat menjadi 18.50% baris (185/1000), 17.19% metode (11/64), dan 25.00% kelas (6/24). `HalamanController`: 89.55% baris (120/134), 36.36% metode (4/11). `git diff --check` PASS.
- CI dan penerimaan browser oleh pemilik proyek masih belum dilakukan; Tahap 4A tetap ◐. Uji manual tetap mengikuti daftar pada butir sebelumnya.

### Pemulihan status Halaman — 17 Desember 2026

- Acuan `docs/04-aturan-per-area.md` §4.9 menyatakan status saat memulihkan Halaman dipilih admin. Form daftar terhapus kini menyediakan pilihan Draft/Publish; aksi restore mewajibkan nilai valid dan mempertahankan Halaman tetap terhapus jika input tidak valid.
- Tes feature membuktikan pemulihan dengan status Publish menyimpan status tersebut, dan input status tidak valid tidak memulihkan Halaman.
- Verifikasi setelah perubahan: suite lengkap dengan Xdebug PASS, 55 tes/164 assertions; coverage keseluruhan 19.09% baris (192/1006), 17.19% metode (11/64), 25.00% kelas (6/24). `HalamanController` 90.00% baris (126/140). PHP syntax check controller dan view PASS; `git diff --check` PASS.
- Uji browser pemilik proyek dan CI revisi terbaru masih menunggu. Tahap 4A tetap ◐.

### Perluasan uji CRUD Halaman — 17 Desember 2026

- Ditambahkan skenario form edit dengan Jenis Konten nonaktif saat ini, penolakan slug yang sudah digunakan Halaman lain, form tambah hanya menampilkan Jenis Konten aktif non-landing, slug Halaman terhapus tetap dicadangkan, canonical URL skema terlarang, penghapusan redirect yang berbenturan dengan slug aktif, dan filter daftar terhapus.
- Tes feature Halaman: 16 tes/61 assertions PASS. Suite penuh dengan Xdebug: 62 tes/185 assertions PASS.
- Coverage terbaru: seluruh app 19.98% baris (201/1006), 25.00% metode (16/64), 25.00% kelas (6/24); `HalamanController` 96.43% baris (135/140), 81.82% metode (9/11).
- Uji browser pemilik proyek dan CI revisi terbaru masih menunggu. Tahap 4A tetap ◐.

### Pemeriksaan browser dan verifikasi lanjutan Tahap 4A — 17 Desember 2026

- Browser lokal sebagai Super Admin: daftar Halaman berhasil dimuat; `Beranda Landing` hanya tampil sebagai “Diatur melalui Beranda” tanpa aksi edit/hapus.
- Uji manual Super Admin berhasil: membuat Halaman uji `Uji Penerimaan Tahap 4A`, mengubah judulnya, melakukan soft delete, memulihkannya, lalu soft delete kembali. Daftar Halaman aktif sudah tidak menampilkan data uji; record uji tetap di daftar terhapus agar dapat dipulihkan dan tidak dihapus permanen.
- Activity Log menampilkan aksi `buat`, `ubah`, `hapus` (soft delete), dan `pulihkan` untuk entitas Halaman. Ini memverifikasi pencatatan aksi dari alur browser.
- PHPUnit suite terbaru berjalan dengan Xdebug pada database `ppid_test`: **62 tes, 185 assertions PASS**. Cakupan: 19.98% baris (201/1006), 25.00% metode (16/64), 25.00% kelas (6/24); `HalamanController` 96.43% baris dan 81.82% metode. Eksekusi memerlukan workaround bootstrap lokal sementara; konfigurasi repositori tidak diubah.
- Tes otomatis feature mencakup slug duplikat, kompatibilitas Jenis Konten/Referensi, redirect 301 tanpa rantai, proteksi Beranda, dan validasi/pemulihan. Skenario-skenario tersebut belum seluruhnya dicoba manual di browser. Tes feature berjalan sebagai pengguna ber-grup Operator untuk seluruh alur CRUD Halaman. Activity Log browser juga memuat aksi soft delete dan pulihkan oleh Operator; ini mendukung verifikasi aksi tersebut.
- Tidak ada perubahan skema atau database aplikasi; test suite menggunakan `ppid_test`. Tidak ada commit.
- `git diff --check` PASS. Tahap 4A masih ◐ sampai CI terbaru lulus. Uji browser khusus perubahan slug dan penolakan kompatibilitas belum dilakukan; skenario itu tercakup dalam tes feature.
### Verifikasi akses Operator Tahap 4A — 17 Desember 2026

- Pemeriksaan implementasi: seluruh skenario `HalamanManagementTest` mengautentikasi pengguna fixture yang hanya berada di grup `operator`; route modul Halaman juga dibatasi ke grup `superadmin,operator` bersama filter sesi.
- Suite lokal dijalankan ulang melalui konfigurasi PHPUnit sementara karena bootstrap default tak terbaca oleh PHP pada lingkungan kerja. Hasil: **62 tes, 185 assertions PASS** pada database `ppid_test`; tidak ada file konfigurasi sementara yang tertinggal.
- Activity Log browser mencatat aksi `hapus` (soft delete) dan `pulihkan` oleh `Operator`, selain aksi Super Admin. Uji browser dibatasi pada aksi yang memang muncul dalam log; perubahan slug dan penolakan kompatibilitas dibuktikan melalui tes feature.
- Tidak ada perubahan pada database aplikasi atau skema. `git diff --check` PASS. CI untuk revisi branch saat ini belum berjalan; Tahap 4A tetap ◐ dan Tahap 4B belum dimulai sesuai urutan kerja.
### Perbaikan kegagalan CI fixture Tahap 4A — 17 Desember 2026

- Setelah commit `9e90eda` di-push ke PR #4, CI MySQL 5.7 dan MariaDB 10.4 gagal pada 16 skenario `HalamanManagementTest`: fixture membuat kode registry `landing` yang sudah disediakan oleh seeder CI. Ini bukan kegagalan fitur Operator.
- Fixture diperbaiki agar memakai ulang `jenis_konten` dan `jenis_objek` dasar bila tersedia, membuat baris hanya jika belum ada, dan hanya menghapus baris registry yang dibuatnya sendiri saat teardown.
- Verifikasi lokal database kosong: PHPUnit **62 tes/185 assertions PASS**. Verifikasi kondisi CI: `DatabaseSeeder` dijalankan dua kali pada `ppid_test`, lalu PHPUnit **62 tes/185 assertions PASS**. Database aplikasi tidak disentuh.
- Perbaikan fixture di-commit sebagai `d72de20` dan dipush ke PR #4. CI terbaru pada commit tersebut lulus untuk MySQL 5.7 dan MariaDB 10.4. Tahap 4A tetap ◐ sampai PR #4 di-merge; Tahap 4B belum dimulai sesuai urutan kerja.

### Implementasi awal Tahap 4B — 17 Desember 2026

- Route `/manager/objek` mengizinkan Super Admin dan Operator. Daftar/form memakai registry `jenis_objek`; kode jenis tidak di-hardcode pada controller.
- CRUD menyimpan `data` dan `konfigurasi` sebagai objek JSON LONGTEXT yang tervalidasi. Field di luar `skema_field` ditolak; isi rich text pada key `isi` disanitasi dengan HTMLPurifier. Konfigurasi objek digabung dengan default registry.
- Referensi Halaman dapat dikelola pada form Objek; pilihan dibatasi ke Halaman dinamis dengan `objek_diizinkan` yang cocok. Urutan, aktif, dan `konfigurasi_override` tersimpan pada `halaman_objek`. Menghapus referensi dilakukan dengan melepas pilihan dan menyimpan. Soft delete Objek ditolak saat masih dipakai agar Halaman tidak kehilangan kontennya.
- Edit menampilkan peringatan pemakaian “Objek ini dipakai di N Halaman”. Aksi buat/ubah/hapus/pulihkan dicatat di Activity Log. Tidak ada perubahan skema atau database aplikasi.
- Tes feature Objek: 6 tes/39 assertions PASS. Suite penuh pada `ppid_test`: **68 tes/224 assertions PASS**. Coverage: 31.56% baris (374/1185), 34.18% metode (27/79), 24% kelas (6/25); `ObjekController` 96.65% baris dan 73.33% metode. PHP lint dan `git diff --check` PASS. PHPUnit memakai konfigurasi sementara untuk bootstrap lokal; file sementara dibersihkan.
- Catatan uji manual untuk Super Admin dan Operator: buka `/manager/objek`; tambah Objek Teks Kaya pada Halaman yang kompatibel, isi Data JSON dan konfigurasi, simpan; ubah isi dan pastikan peringatan jumlah Halaman; lepas referensi lalu simpan; soft delete dan pulihkan dengan status Aktif/Nonaktif; periksa Activity Log. Pastikan Jenis Objek tidak kompatibel tidak tersedia untuk Halaman yang dipilih. Uji browser dan CI untuk branch 4B belum dijalankan.
- Database yang dipakai PHPUnit hanya `ppid_test`; database aplikasi `ppid` tidak disentuh. Tidak ada commit/push.

### Penyesuaian awal Editor Objek v2.4 — 17 Desember 2026

- Form Objek diubah dari JSON mentah ke field terstruktur untuk Teks Kaya, Gambar, Tombol, Datatable, Grafik, Number Card Content, dan Kalender. Nilai grafik manual divalidasi, termasuk jumlah label/nilai; palet warna dibatasi ke pilihan bernama.
- Pustaka menampilkan tab/filter jenis dan pencarian; Referensi Halaman kini tidak memeriksa `objek_diizinkan` dan tidak menampilkan Jenis Konten. Editor Halaman kini memiliki layar terpisah untuk memilih instance reusable, mengatur urutan dan status tampil, serta menyimpan referensi tanpa menyalin konten. Metadata Jenis Konten tetap diisi internal demi FK lama.
- Registry seeder menyelaraskan label Number Card Content, format Grafik manual, profil dokumen Datatable, serta status File Dokumen/Daftar Pengumuman sebagai bukan kontainer. Tes feature/kontrak diperbarui untuk perubahan alur.
- PHP lint pada controller, seeder, view dan file tes lulus; `php spark routes` berhasil mendaftarkan route editor; `git diff --check` lulus. PHPUnit belum berhasil mulai: runtime PHP mengembalikan `is_readable() = false` untuk bootstrap CI4 meski file ada dan dapat dibaca dengan `file_get_contents`; PHPUnit menolak membuka bootstrap baik melalui konfigurasi biasa maupun sementara. Tes belum dinyatakan lulus.
- Hasil PHPUnit dari pemilik proyek setelah pemberian izin bootstrap: 69 tes/213 assertions, dengan 3 error dan 2 failure. Perbaikan lokal: fallback Jenis Konten legacy untuk fixture tanpa registry, judul form memakai cek id yang benar, assertion nilai numerik dibuat fleksibel, dan kontrak tes diperbarui karena Jenis Konten bukan lagi selector runtime. Belum dijalankan ulang dari lingkungan ini karena akses PHP ke bootstrap kembali ditolak oleh sandbox.
- Hasil PHPUnit lanjutan dari pemilik proyek: 69 tes/227 assertions, 2 error. Perbaikan fixture: teardown kini menghapus Halaman uji yang menggunakan registry Jenis Konten buatannya sebelum menghapus registry. Assertion kontrak unit memakai string literal agar `$typeId` tidak dievaluasi oleh PHP. Syntax PHP dan `git diff --check` lulus setelah koreksi; menunggu eksekusi suite lanjutan oleh pemilik proyek karena pembatasan akses bootstrap pada runtime tool.
- Pemilik proyek menjalankan ulang suite: **69 tes/228 assertions PASS**. Sesi ini menambahkan alur “Tambah Objek Baru” langsung dari Editor Halaman, otomatis menandai Halaman asal dan kembali ke editor setelah simpan; label override kini dipertahankan saat form objek diedit. Ditambahkan tes feature untuk alur kembali + pembuatan Referensi. PHP lint, `php spark routes`, dan `git diff --check` lulus setelah perubahan tambahan; tes feature baru belum dijalankan ulang.
- Pemilik proyek menjalankan suite kembali setelah fixture diperbaiki: **70 tes/232 assertions PASS**. Pekerjaan lanjutan menambahkan dropdown Kategori Data dan Tahun pada konfigurasi Datatable/Kalender, dengan validasi ID aktif di server; tes otomatis untuk perubahan dropdown ini belum dijalankan ulang.
- Editor Halaman kini menonaktifkan Objek nonaktif yang belum dipakai dan mempertahankan referensi yang sudah ada; controller juga menolak referensi baru paksa ke Objek nonaktif. Tes feature untuk penolakan tersebut ditambahkan. PHP lint dan `git diff --check` lulus; suite perlu dijalankan ulang setelah perubahan terbaru.
- Form Gambar kini memilih dari file gambar lokal yang sudah terdaftar dan server memastikan ID merujuk file gambar lokal aktif; unggah file baru tetap pada Tahap 4D. Pilihan palet warna hanya muncul untuk Grafik dan Number Card Content, sedangkan Tombol memakai gaya visual terkurasi.
- Pemilik proyek menjalankan ulang PHPUnit setelah perubahan form Gambar dan warna: **71 tes/234 assertions PASS**. Ini verifikasi otomatis terbaru; pengulangan suite dilakukan setelah ada perubahan kode berikutnya, bukan sekadar mengulang pemeriksaan yang sama.
- Pemilik proyek menjalankan ulang suite setelah pengamanan Objek nonaktif: **71 tes/234 assertions PASS**. Status Tahap 4B tetap ◐ sampai sisa verifikasi dan perapian selesai; belum ada commit/push.

### Titik lanjut Tahap 4B — sesi berikutnya

- Baca ulang bagian Tahap 4B ini dan Master Dokumen v2.4.
- Lanjutkan review Editor Halaman/Pustaka Objek terhadap K50–K59: form Gambar (integrasi upload dikerjakan di 4D), validasi field/config Grafik/Number Card/Datatable/Kalender, perilaku reusable, lalu tambah tes bila ada perubahan.
- Jalankan ulang `vendor\bin\phpunit.bat --no-coverage` di PowerShell pemilik proyek; bootstrap sebelumnya perlu izin baca via `icacls` bila kembali gagal dibuka.
- Periksa `git diff --check`, PHP lint, route, dan status Git. Database aplikasi dan `ppid_test` tidak di-reset/diubah pada sesi ini; tidak ada commit/push.
- Penerimaan browser belum dilakukan. Bila verifikasi otomatis tetap cukup untuk sesi berikutnya sesuai instruksi pemilik, catat keterbatasan tersebut tanpa mengklaim uji browser.
- Tidak ada perubahan skema/database. Belum ada commit/push. Tahap 4B tetap berjalan sampai tes dapat dijalankan dan implementasi lengkap.

### Review dan perapian Tahap 4B — 18 Desember 2026

- Review menemukan default urutan Objek baru pada Editor Halaman dapat sama; default kini bertambah dari urutan tertinggi yang sudah ada.
- Form edit Objek kini menampilkan Referensi ke Halaman dinamis yang sudah terhapus beserta penandanya. Referensi tersebut tetap terpilih saat form dibuka, sehingga penyimpanan Objek tidak melepasnya tanpa sengaja. Override yang sudah ada dipertahankan ketika label bagian diedit; form tidak menerima konfigurasi JSON mentah.
- Validasi Grafik kini menolak label kosong. Aturan validasi umum untuk field `data`/`konfigurasi` JSON lama yang tidak digunakan form terstruktur telah dibuang.
- Ditambahkan satu tes feature untuk tampilan/pelestarian referensi ke Halaman terhapus. Tidak ada perubahan skema atau database aplikasi; tidak ada commit/push.
- PHP lint untuk controller, view, dan tes PASS; `php spark routes --no-header` PASS; `git diff --check` PASS (peringatan yang tampil hanya line ending Git). Eksekusi PHPUnit dari proses PHP tool masih gagal membuka bootstrap, meskipun ACL file memberi `RX` untuk `ARD\kompa` dan `file_get_contents()` berhasil sementara `is_readable()` tetap `false`. Pemilik proyek menjalankan suite terbaru di PowerShell: **72 tes/241 assertions PASS**, termasuk tes regresi baru.
- Database aplikasi dan `ppid_test` tidak di-reset atau diubah oleh sesi ini. Penerimaan browser dan CI revisi terbaru belum dilakukan; Tahap 4B tetap ◐.

### Perbaikan assertion fixture CI Tahap 4B — 18 Desember 2026

- CI push #311 (`70ea47d`) menjalankan 72 tes pada MariaDB 10.4 dan MySQL 5.7; keduanya gagal pada assertion `Statistik/Angka` di `testObjectListDisplaysRegistryAndPageUsageWarningOnEdit`. CI memakai registry seeder dengan nama berbeda dari fixture lokal. Tidak ada kegagalan fitur; test run melaporkan satu assertion gagal pada kedua DB.
- Assertion kini membaca nama Jenis Objek dari fixture database yang sedang dipakai sebelum memeriksa daftar. PHP lint dan `git diff --check` PASS. PHPUnit dan CI ulang belum dijalankan setelah koreksi ini.
- Perubahan hanya pada tes; tidak ada perubahan database. Perlu commit/push perbaikan agar CI berjalan ulang, lalu periksa PR dan lakukan penerimaan browser.

### Hasil CI ulang Tahap 4B — 18 Desember 2026

- Pemilik proyek memperbaiki tes fixture pada commit `d740de6` dan mendorong branch `tahap-4b-modul-objek`.
- GitHub Actions run #312 pada commit tersebut **PASS** di MySQL 5.7 dan MariaDB 10.4; kedua job menyelesaikan PHPUnit dengan sukses.
- Tidak ada PR terbuka untuk branch 4B saat pemeriksaan ini. Belum ada penerimaan browser; Tahap 4B tetap ◐.

### Penyusunan ulang Master Dokumen CMS — 17 Desember 2026

- Dokumen inti dinaikkan ke v2.4: ringkasan (00), aturan CMS (02), model konten (03), aturan area (04), keputusan final (08), urutan tahap dan tes (10), seed halaman (11), skema konseptual (12), kontrak SAPA (13), desain UI (14), CHANGELOG.
- Keputusan utama: isi awal halaman bersifat fleksibel; Jenis Konten hanya metadata legacy; dua kontainer saja (Datatable/Kalender); daftar pengumuman adalah nama kumpulan; berkas adalah lampiran; grafik dan Number Card Content di halaman manual dengan palet warna; SAPA tetap khusus slot Beranda; Struktur Organisasi memakai gambar resmi.
- Urutan pengerjaan ditata menjadi 4A metadata halaman (selesai), 4B editor + pustaka Objek (aktif, perlu penyesuaian implementasi), 4C Item Konten, 4D gambar + Drive, lalu Frontend dan tahap integrasi berikutnya.
- Revisi ini hanya mengubah dokumentasi. Tidak ada perubahan kode, skema SQL, atau database. Tidak menjalankan PHPUnit karena tidak ada perubahan implementasi; pemeriksaan dokumentasi dilakukan dengan `git diff --check` dan pencarian kontradiksi.
- Catatan konsistensi: `docs/STATUS.md` mencatat tes lama 4B sebagai hasil implementasi sebelumnya; hasil itu bukan bukti lulus untuk kebutuhan baru v2.4. Perubahan kode belum dilakukan dan tidak ada commit/push.


### Perbaikan acceptance awal Tahap 4A — 18 Desember 2026

- Investigasi log PHPUnit lokal menemukan database `ppid_test` belum dibangun ulang dari `database/schema.sql` terbaru: dua tabel blok belum ada dan kolom `halaman.jenis_konten_id` belum nullable. Error teardown dan kegagalan create halaman berasal dari ketidaksesuaian skema test tersebut. Database aplikasi `ppid` tidak disentuh.
- CI run #353 pada commit `763e9fe` berhasil menjalankan kedua seeder dua kali, tetapi berhenti sebelum syntax check/PHPUnit karena guard jumlah tabel masih mengharapkan 28. Schema baru memiliki 30 tabel (dua tabel blok tambahan). Guard diperbaiki dan ditambah pemeriksaan eksplisit dua tabel blok serta nullable metadata.
- Perbaikan kode tambahan: update Halaman kini mempertahankan `jenis_konten_id = NULL` alih-alih mengubahnya menjadi `0`. Tes regresi feature ditambahkan; tes kontrak diselaraskan dengan penggunaan Jenis Konten sebagai metadata legacy.
- Master v3.0 direkonsiliasi dengan keputusan model data Tahap 3B pada `DESAIN-MODEL-DATA-v3.0.md` agar tidak ada lagi pernyataan bahwa model blok belum diputuskan.
- GitHub Actions run #358 pada commit `73308a95` **PASS**: MySQL 5.7 dan MariaDB 10.4. Kedua job lulus reset skema terisolasi, seeder idempoten, PHP syntax check, dan PHPUnit: **74 tes / 249 assertions** pada masing-masing DB.
- Status acceptance lokal masih menunggu pemilik proyek membangun ulang database `ppid_test` dari SQL repository terbaru dan menjalankan ulang PHPUnit. Gunakan hanya `scripts/db-reset.ps1 -Test`; script tersebut menghapus dan membangun ulang database `ppid_test`, bukan database aplikasi `ppid`. Jangan menjalankan tanpa memastikan target.
- Belum ada persetujuan uji browser Tahap 4A. Tahap 4A tetap ◐ sampai hasil PHPUnit lokal dan pemeriksaan browser disampaikan serta diterima.


## Tahap 4B — implementasi awal editor blok

- Editor halaman dinamis dialihkan ke `halaman_blok`; editor tidak lagi membaca/menulis `halaman_objek`.
- Canvas menyediakan blok Teks Kaya, referensi Objek Library v3.0, simpan konten tersanitasi, urut naik/turun, aktif/nonaktif, dan soft delete.
- Rich Text awal menyediakan bold, italic, underline, heading, daftar, kutipan, dan tautan. Gambar inline/Media Library belum termasuk unit ini.
- Pemulihan blok mengaktifkan kembali blok yang dipulihkan.
- AuditLogger dapat menggunakan koneksi DB yang diinjeksikan.
- Belum acceptance; PHPUnit, CI, role, dan browser acceptance masih wajib.


## Tahap 4B — Perbaikan awal Page Editor dan Library (belum acceptance)
- Library Objek tidak lagi mengelola penempatan halaman melalui `halaman_objek`; penempatan baru memakai `halaman_blok` dari Page Editor.
- Data relasi legacy tetap dipertahankan dan dihitung sebagai pemakaian untuk mencegah penghapusan objek.
- Penggunaan `item_konten.objek_id` ikut melindungi instance Library dari penghapusan.
- Form Library dibatasi pada lima jenis objek yang telah memiliki form; Album Foto Drive dan Embed Internal menunggu tahap 4F/4G.
- Audit create/update/delete/restore Objek dan operasi Page Editor menggunakan koneksi database yang sama.
- PHPUnit dan acceptance browser menunggu verifikasi lokal; Tahap 4B belum diterima.


## Tahap 4B — status verifikasi lokal 18 Desember 2026
- Pemilik proyek menarik commit `9fac36d` ke `main`; PHP lint pada `ObjekController`, `HalamanController`, `PageBlockService`, dan `ObjekManagementTest` lulus.
- `ObjekManagementTest`: 12 tes/59 assertions PASS.
- PHPUnit penuh: 76 tes/254 assertions PASS.
- Perbaikan lanjutan sedang menambahkan daftar halaman terdampak saat mengubah instance, alur membuat instance dari Page Editor, serta tes kontrak Rich Text/reorder/status/detach. Hasil pengujian untuk commit lanjutan belum tersedia.
- Tahap 4B tetap belum diterima sampai tes ulang, CI dua engine DB, dan browser acceptance Super Admin serta Operator selesai.

### Penyelarasan registry tujuh objek CMS v3.0 — 18 Desember 2026

- Registry, allowlist ObjekController, dan PageBlockService diselaraskan dengan tujuh objek khusus Master v3.0.
- Form Library kini menyediakan field terstruktur untuk Album Foto Google Drive (judul, deskripsi, sumber tepercaya) dan Embed Internal (judul, sumber tepercaya, path terbatas).
- Pengaturan Super Admin integrasi menyediakan daftar folder Drive tepercaya (kode|nama|folder_id) dan origin Embed HTTPS (kode|nama|https://origin|/path-prefix). Validasi dilakukan sebelum seluruh nilai pengaturan disimpan; Operator hanya memilih kode sumber yang telah disetujui.
- Path Embed dibatasi pada karakter path aman dan awalan yang ditetapkan; URL arbitrer, origin non-HTTPS, query, fragment, encoded path, dan traversal ditolak.
- Page Editor kini menampilkan ketujuh jenis objek pada pemilih Library.
- Ditambahkan tes unit registry sumber tepercaya dan tes kontrak tujuh jenis objek.
- **Batas implementasi:** sinkronisasi Google Drive API/cache dan renderer publik album, serta renderer iframe/CSP dan pengujian autentikasi Embed, belum dikerjakan pada unit ini. Integrasi Drive tetap memerlukan kredensial rahasia dan folder yang disetujui; Embed memerlukan daftar origin/path serta kebijakan framing aplikasi tujuan.
- Belum ada perubahan skema atau database aplikasi. PHPUnit/CI untuk commit terbaru menunggu hasil; acceptance Tahap 4B belum diberikan.