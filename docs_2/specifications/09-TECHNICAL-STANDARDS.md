# 09 — Technical Standards

**Versi:** 0.4.0-draft | **Tanggal:** 22 Desember 2026  
**Status:** standar rancangan Tahap 3 untuk baseline CI4 + MySQL; menunggu persetujuan pemilik pada keputusan yang berstatus rekomendasi.  
**Batas:** CMS LT single-site. Dokumen ini bukan standar implementasi CMS PPID.

## 1. Stack baseline
- Backend: CodeIgniter 4.7.7.
- Runtime: PHP 8.2 sebagai compatibility floor dan baseline pengembangan lokal (XAMPP 3.3.0); production direkomendasikan PHP 8.4.1+ minimum; PHP 8.5 preferred bila tersedia. Ekstensi minimum CI4 termasuk intl dan mbstring, ditambah mysqli/pdo_mysql, fileinfo, curl, dan gd sesuai fitur media. Source wajib kompatibel PHP 8.2. PHP 8.2 upstream security support berakhir 31 Desember 2026.
- Database: MySQL 8.4 LTS, InnoDB, utf8mb4.
- Frontend: Vite 8.x; JavaScript ES modules, TypeScript pada modul kompleks.
- Public rendering: server-side rendering CI4.
- Deployment target: cPanel 138.0.46 dengan Apache atau LiteSpeed sesuai konfigurasi hosting dan HTTPS; tidak mensyaratkan VPS, Nginx, akses root, atau PHP-FPM khusus.
- Media: persistent filesystem di luar webroot melalui Storage Adapter.
- Versi adalah baseline rekomendasi yang diperiksa pada 22 Desember 2026; pin ulang berdasarkan patch/security status ketika project scaffold dibuat.

## 2. Prinsip arsitektur
1. Modular monolith: satu aplikasi deployable, modul domain terpisah.
2. Management dan public site berbagi backend; route, layout, session, permission, cache, dan error handling dipisah.
3. Domain tidak bergantung pada vendor UI atau provider eksternal.
4. Server adalah sumber kebenaran untuk validasi, permission, status, relasi, dan transaksi.
5. Satu sumber kebenaran untuk Page, Navigation, Page Block, Object Instance, Media, dan publikasi.
6. Empty state jujur; tidak ada data simulasi dalam seed produksi.

## 3. Struktur aplikasi yang dituju
- app/Modules/Identity
- app/Modules/Pages
- app/Modules/Navigation
- app/Modules/PageBuilder
- app/Modules/Objects
- app/Modules/Media
- app/Modules/Integrations
- app/Modules/SiteSettings
- app/Modules/Audit
- app/Modules/PublicSite
- resources/js dan resources/css untuk source frontend
- public/assets/build untuk output Vite
- storage/media untuk file persisten privat/publik sesuai policy; pada cPanel letakkan di luar `public_html` bila memungkinkan
Struktur dapat memakai namespace/module layout CI4; jangan membuat framework modular tambahan tanpa kebutuhan.

## 4. Standar backend
- Controller tipis: parse request, autentikasi, validasi bentuk, panggil use case, bentuk response.
- Business rule berada di application/domain service.
- Repository/query service milik modul mengelola persistence; modul lain memakai application contract.
- Request DTO/command divalidasi server-side: tipe, panjang, enum, FK, state, permission.
- ORM/query builder menggunakan binding; raw SQL dinamis hanya melalui allowlist.
- Slug unik per site; perubahan title tidak otomatis mengubah slug.
- Waktu database disimpan UTC; timezone tampilan Asia/Jakarta sebagai default konfigurasi situs, bukan asumsi hardcode domain.
- ID internal BIGINT UNSIGNED untuk MySQL V1; ID publik tidak mengekspos urutan internal bila tidak diperlukan.

## 5. Keamanan
- Password memakai password_hash/verify melalui mekanisme framework; tidak plaintext.
- Session cookie Secure, HttpOnly, SameSite=Lax (atau lebih ketat jika alur memungkinkan); regenerasi setelah login dan perubahan privilege.
- CSRF aktif pada request berbasis session/cookie.
- Permission dicek pada setiap use case sensitif.
- Output HTML di-escape sesuai konteks; Rich Text memakai allowlist sanitizer; Embed HTML tidak dieksekusi pada origin aplikasi.
- Upload memeriksa MIME aktual, ekstensi, ukuran, nama acak, checksum, path traversal, dan lokasi non-executable.
- URL/provider menggunakan allowlist. Fetch server-side menolak localhost, private, link-local, metadata IP, redirect ke jaringan terlarang, dan skema selain HTTPS.
- Secret hanya di environment/secret manager; jangan pernah di frontend, Git, log, atau DB config biasa.
- Rate limit login, preview, upload, dan sinkronisasi eksternal.
- Audit untuk login/security, perubahan role, publish/unpublish, delete, perubahan Object reusable, dan konfigurasi integrasi.

## 6. Data dan transaksi
- FK dan unique constraints menjadi penjaga integritas, bukan hanya validasi UI.
- Page–Page Block one-to-many; Object Instance dapat direferensikan banyak Page Block.
- Delete Object/Media memeriksa referensi dalam transaksi dengan lock yang konsisten.
- Save/reorder seluruh Page layout atomik.
- Create Object from Page membuat Object Instance + Page Block dalam satu transaksi.
- Publish/unpublish memperbarui status, published_at, published_by secara atomik.
- JSON hanya untuk config/item payload spesifik; relasi inti tetap relational.
- Urutan eksplisit dan deterministik; posisi disimpan integer dengan strategi reorder yang konsisten.
- Trash/soft delete hanya untuk Page, Navigation Menu/Submenu, Object Instance, dan Media Asset sesuai keputusan V1; entitas lain tidak otomatis soft delete.
- Mutasi sensitif menulis Audit Event dan cache invalidation job dalam transaksi yang sama; cache invalidation diproses setelah commit. Jika job gagal, renderer bypass cache scope terdampak sampai retry berhasil.
- Permanent purge adalah aksi terpisah dengan permission, konfirmasi, pemeriksaan relasi, dan audit; Audit Event historis tidak dihapus.

## 7. Frontend/editor
- Editor.js mengelola block lifecycle dan urutan Page Editor.
- CKEditor 5 dipasang di dalam blok Rich Text; format HTML dibatasi schema/sanitizer yang sama dengan renderer.
- SortableJS mengelola Navigation tree dan item list di luar canvas Editor.js.
- Jangan menginisialisasi dua drag-and-drop controller pada elemen yang sama.
- Vite membangun asset lokal; dependency dimuat per fitur/halaman.
- UI menyediakan loading, empty, error, disabled, success, serta alternatif keyboard/tombol untuk drag-and-drop.
- Toolbar editor hanya menampilkan fitur yang lolos simpan → buka ulang → preview → render.

## 8. Media dan integrasi
- Media metadata berada di DB; binary berada pada Storage Adapter.
- File privat tidak dapat diakses melalui URL statis; gunakan Media Delivery dengan permission.
- Google Drive API dipanggil server-side; credential tidak pernah dikirim ke browser.
- YouTube melalui official IFrame Player API dengan privacy-enhanced embed jika sesuai.
- Embed Internal dibatasi host/path allowlist.
- Embed HTML disimpan sebagai asset terisolasi dan disajikan dari origin/subdomain terpisah dengan sandbox/CSP ketat; bukan inline arbitrary script di halaman utama.
- Provider timeout/error dibedakan dari hasil kosong.

## 9. Pengujian
- Unit: domain rules, validators, permission policy.
- Integration: repository, FK, transaction, media adapter, provider adapter.
- Feature: Page CRUD, Navigation reorder, Object reuse, create-from-page, publish, preview, delete constraints.
- Browser/E2E: Editor.js + CKEditor, keyboard, responsive, public renderer.
- Security: XSS, CSRF, IDOR, SSRF, upload bypass, permission bypass, object/media in-use deletion.
- CI: composer validate, PHPUnit, PHP static analysis, frontend lint/typecheck, npm audit, production build.
- Fixture sintetis hanya di database tes terisolasi; seed produksi hanya system minimum.

## 10. Operasi
- Dev/test/staging/production dipisah sejauh fasilitas hosting memungkinkan; local development menggunakan XAMPP 3.3.0 dengan PHP 8.2; production sebaiknya menggunakan PHP 8.4.1+ (PHP 8.5 preferred bila tersedia) karena PHP 8.2 berakhir security support pada 31 Desember 2026.
- Backup DB dan media dengan jadwal serta retention yang ditentukan operator; restore diuji berkala.
- Deployment atomic/release-based; migration destructive memerlukan backup dan rollback plan.
- Hanya folder `public` CI4 yang diekspos sebagai document root. Pada cPanel yang tidak mendukung custom document root, tempatkan source, `.env`, `vendor`, dan storage privat di luar `public_html`; expose hanya aset dan entry point dari folder `public`.
- Log aplikasi, security/audit, dan web access dipisah; redaksi token/secret.
- Monitoring disk, database, HTTP error, backup, dan provider quota menggunakan fasilitas yang tersedia pada cPanel/hosting.
- Target RPO/RTO dan kapasitas paket hosting merupakan parameter operasional yang dikelola user; CMS LT tidak mensyaratkan provider atau paket tertentu.

## 11. Konvensi kualitas
- PSR-12 untuk PHP; strict typing untuk class baru; namespace per modul.
- ESLint + formatter untuk JS/TS; lockfile wajib committed.
- Migration reversible sejauh memungkinkan; migration data besar dipisah dari schema migration.
- Tidak ada query database di view; tidak ada business logic di JavaScript yang dapat melewati server validation.
- Setiap requirement implementasi memiliki test ID dan acceptance link.

## 12. Persyaratan deployment cPanel
- Aplikasi harus berjalan pada Apache/LiteSpeed dengan rewrite URL ke `public/index.php` dan konfigurasi `.htaccess` yang sesuai.
- PHP CLI dan PHP web harus menggunakan versi kompatibel; compatibility floor PHP 8.2; production target PHP 8.4.1+ minimum (PHP 8.5 preferred bila tersedia). PHPUnit 11.5.x hanya tool sementara yang kompatibel PHP 8.2 dan sudah Life Support; toolchain bug-fix supported memerlukan PHP 8.4.1+ dan PHPUnit 13.5.x. Bila CLI tidak tersedia, proses build/dependency diselesaikan sebelum upload.
- Composer dependencies dipasang dengan `--no-dev` untuk produksi. Jika Composer tidak tersedia pada akun hosting, `vendor` disiapkan di lingkungan build yang kompatibel.
- Vite hanya diperlukan pada tahap build; server produksi cukup menyajikan hasil build statis.
- Database harus menyediakan driver MySQLi/PDO MySQL yang didukung CI4. Charset `utf8mb4` dan InnoDB digunakan.
- Upload dan media privat tidak boleh tersimpan di direktori yang dapat dieksekusi atau diakses tanpa policy.
- CMS LT tidak mensyaratkan SSH, cron, Node.js, root access, Nginx, atau custom PHP-FPM pool untuk fungsi inti.

## 13. Sumber
PHP lifecycle: https://www.php.net/supported-versions.php ; PHPUnit lifecycle: https://phpunit.de/supported-versions.html ; cPanel MultiPHP Manager: https://docs.cpanel.net/cpanel/software/multiphp-manager-for-cpanel/ ; cPanel 138 changelog: https://docs.cpanel.net/changelogs/138-change-log/ .
CodeIgniter requirements/download, MySQL lifecycle, Vite guide/releases, Editor.js package metadata, CKEditor licensing, Master CMS LT dan keputusan proyek. Rujukan resmi dan batas lisensi dicatat pada Technology Decisions dan Dependency Register.
