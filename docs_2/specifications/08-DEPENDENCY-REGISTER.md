# 08 — Dependency Register

**Versi:** 0.4.0-draft | **Tanggal pemeriksaan:** 22 Desember 2026  
**Status:** pemetaan dependency 14 Objek disetujui sebagai arah produk; versi baseline dicatat dari registry/dokumentasi yang tersedia. Belum ada package yang diklaim terpasang di aplikasi CMS LT. Pengembangan lokal menggunakan XAMPP 3.3.0/PHP 8.2; deployment target cPanel.

## 1. Aturan
- Pin versi exact saat scaffold dan simpan lockfile; jangan memakai latest/CDN runtime.
- Versi di bawah adalah baseline hasil pemeriksaan, bukan jaminan kompatibilitas integrasi.
- Semua license transitive dan advisories diperiksa sebelum release.
- Fitur premium tidak boleh digunakan tanpa lisensi.
- Load asset secara lokal dan lazy-load sesuai jenis Objek.
- CKEditor 5 menjadi license gate sebelum distribusi/produksi.

## 2. Baseline dependency
| ID | Dependency | Versi baseline | Lisensi/ketentuan | Fungsi dan catatan |
|---|---|---:|---|---|
| DEP-001 | Editor.js | 2.31.7 | Apache-2.0 | Page Builder; JSON output; tools resmi seperlunya. |
| DEP-002 | CKEditor 5 | 49.3.1 | Dual: GPL-2.0-or-later / commercial | Rich Text; pilih jalur lisensi; premium/import Word bukan asumsi. |
| DEP-003 | Bootstrap | 5.3.x | MIT | UI dasar, accordion, grid dan komponen. Pin patch exact. |
| DEP-004 | SortableJS | 1.15.x | MIT | Navigation tree dan item ordering; bukan pengendali blok Editor.js. |
| DEP-005 | Tabulator | 6.x | MIT (cek edisi/komponen) | Datatable dan Document Library; uji fitur yang digunakan. |
| DEP-006 | Chart.js | 4.x | MIT | Grafik batang/garis/pie. |
| DEP-007 | CountUp.js | 2.x | MIT | Animasi angka statistik; hormati prefers-reduced-motion. |
| DEP-008 | FullCalendar | 6.x | MIT untuk standard plugins; premium plugins berbayar | Kalender; jangan gunakan plugin premium tanpa persetujuan lisensi. |
| DEP-009 | Google API Client for PHP | 2.x | Apache-2.0 | Google Drive API server-side; cek API Terms dan quota. |
| DEP-010 | PhotoSwipe | 5.x | MIT | Presentasi galeri foto. |
| DEP-011 | iFrame Resizer | 5.x | MIT | Ukuran iframe; bukan proteksi SSRF atau origin validation. |
| DEP-012 | HTMLPurifier | 4.19.x | LGPL-2.1 | Sanitasi HTML server-side; allowlist eksplisit dan tes XSS. |
| DEP-013 | Embed HTML Bridge | Internal | Internal | Isolasi/embed delivery; bukan package pihak ketiga. |
| DEP-014 | PDF.js | 5.x | Apache-2.0 | Preview PDF; worker dibundel lokal dan file size dibatasi. |
| DEP-015 | GLightbox | 3.x | MIT | Presentasi/lightbox media/video. |
| DEP-016 | YouTube IFrame Player API | API eksternal | Terms of Service Google/YouTube | Pemutar video; bukan dependency npm inti. |
| DEP-017 | Swiper.js | 12.x | MIT | Carousel Testimoni/Card Collection. |
| DEP-018 | Editor.js tools | Versi kompatibel dengan core | Lisensi per package; umumnya Apache/MIT tetapi wajib periksa | Pilih tools minimal; setiap tool punya schema data dan test sendiri. |
| DEP-019 | CodeIgniter 4 | 4.7.7 | MIT | Backend framework baseline; PHP 8.2+. |
| DEP-020 | PHP | 8.2.x minimum | PHP License | Runtime baseline untuk XAMPP lokal; source harus kompatibel PHP 8.2. Hosting cPanel dapat memakai versi lebih baru yang didukung CI4. |
| DEP-021 | MySQL Server | 8.4 LTS | GPLv2; opsi komersial Oracle | Database; InnoDB + utf8mb4. Periksa ketentuan distribusi bila membundel. |
| DEP-022 | Vite | 8.4.x | MIT | Frontend build; Node minimal mengikuti versi resmi, pin LTS. |
| DEP-023 | Node.js | 22 LTS atau LTS lebih baru yang kompatibel | MIT | Build-time saja; bukan runtime production aplikasi PHP. |
| DEP-024 | PHPUnit | 11.5.x (temporary baseline; pin patch saat scaffold) | BSD-3-Clause | PHP 8.2 compatible, tetapi sejak 6 Feb 2026 berada pada Life Support (bukan Bugfix Support). Dipakai hanya bila local runtime tetap PHP 8.2; rencanakan upgrade runtime/toolchain ke PHP 8.4.1+ dan PHPUnit 13.5.x. |
| DEP-025 | PHPStan | 2.x | MIT | Static analysis PHP; baseline level ditetapkan bertahap. |
| DEP-026 | ESLint | 9.x/10.x sesuai kompatibilitas plugin | MIT | Lint JavaScript/TypeScript. |
| DEP-027 | Storage Adapter | Internal | Internal | Abstraksi filesystem lokal; S3-compatible adapter hanya bila diperlukan. |

## 3. Pemetaan 14 jenis Objek
| Jenis Objek | Dependency |
|---|---|
| CTA Button | Bootstrap 5 |
| Datatable | Tabulator |
| Grafik | Chart.js |
| Statistik | CountUp.js |
| Kalender | FullCalendar |
| Album Foto Google Drive | Google API Client for PHP + PhotoSwipe |
| Embed Internal | iFrame Resizer + allowlist URL/host internal |
| Embed HTML | HTMLPurifier + Embed HTML Bridge internal |
| FAQ / Tanya Jawab | Bootstrap 5 Accordion |
| Document Library | Tabulator + PDF.js |
| Video / Video Gallery | GLightbox + YouTube IFrame Player API |
| Pengumuman | Bootstrap 5 |
| Testimoni / Ulasan | Swiper.js |
| Card Collection | Bootstrap 5 + Swiper.js |

## 4. License gates
1. **CKEditor 5:** dual license. Open-source build GPL-2.0-or-later; commercial plans memiliki syarat dan batas fitur. Tentukan apakah distribusi CMS LT memenuhi GPL atau butuh lisensi komersial. Jangan mengaktifkan premium features tanpa license.
2. **FullCalendar:** core dan standard plugins dapat digunakan di bawah MIT; fitur premium berlisensi komersial.
3. **YouTube API:** patuhi API Services Terms, branding, privacy, dan aturan pemutaran.
4. **Google API Client:** patuhi Google API Services User Data Policy/Drive API terms; credential dan token disimpan server-side.
5. **MySQL:** bedakan penggunaan server database dari redistribusi/bundling produk MySQL.
6. **Semua package:** audit LICENSE file dan dependency transitive dari lockfile final. Tabel ini bukan nasihat hukum dan bukan pengganti pemeriksaan lisensi distribusi.

## 5. Compatibility dan versi
- Aplikasi harus kompatibel dengan PHP 8.2 pada XAMPP lokal dan diuji juga pada PHP production yang lebih baru. PHPUnit 11.5.x dapat dijalankan pada PHP 8.2 tetapi hanya Life Support; target toolchain yang didukung bug-fix adalah PHP 8.4.1+ dengan PHPUnit 13.5.x. PHP 8.2 mencapai akhir security support 31 Desember 2026. PHPUnit 11.5.x hanya baseline sementara untuk PHP 8.2 (Life Support). Untuk toolchain dengan bug-fix support, upgrade ke PHP 8.4.1+ dan PHPUnit 13.5.x.
- Frontend Vite 8.x + Node LTS sesuai requirement Vite pada mesin build; Node tidak dibutuhkan pada hosting runtime.
- Browser target: dua versi mayor terakhir Chrome, Edge, Firefox, Safari; finalisasi saat acceptance UI.
- Tidak menggunakan release candidate, nightly, atau latest di production.
- Patch/minor update dilakukan terjadwal dengan test suite; major update memerlukan compatibility review.
- Dependency yang tidak dipakai oleh fitur aktif tidak dipasang.

## 6. Sumber verifikasi utama
- CI4: https://codeigniter.com/download/ ; https://codeigniter.com/user_guide/intro/requirements.html
- Vite: https://vite.dev/guide/ ; https://vite.dev/releases
- MySQL: https://www.mysql.com/support/supportedplatforms/database.html
- Editor.js: https://www.npmjs.com/package/@editorjs/editorjs
- CKEditor license: https://ckeditor.com/docs/ckeditor5/latest/getting-started/licensing/license-and-legal.html
- Package registry: npmjs.com untuk package frontend; packagist.org untuk PHP packages; repository resmi masing-masing package untuk LICENSE dan security policy.

**Batas verifikasi:** versi exact pada DEP-003–DEP-018 dan DEP-024–DEP-026 harus dikunci ulang dari registry saat package.json/composer.json dibuat. Jangan menyatakan vulnerability-free sebelum audit lockfile. CKEditor 5 license model wajib diselesaikan sebelum implementasi distribusi.


## Catatan runtime dan dukungan toolchain (22 Desember 2026)
- cPanel 138.0.46 adalah versi control panel, bukan jaminan versi PHP atau MySQL tertentu. MultiPHP Manager hanya dapat memilih versi PHP yang dipasang dan diizinkan provider/administrator.
- PHP 8.2 tetap menjadi compatibility floor untuk XAMPP lokal yang telah ditetapkan pemilik, tetapi security support upstream berakhir 31 Desember 2026.
- PHPUnit 11.5.x kompatibel dengan PHP 8.2 namun hanya Life Support sejak 6 Februari 2026. Jangan menyebutnya aktif menerima bug fixes.
- Target upgrade yang direkomendasikan: PHP 8.4.1+ dan PHPUnit 13.5.x; sebelum production, uji juga aplikasi pada versi PHP yang benar-benar tersedia di hosting.
- Sumber resmi: https://www.php.net/supported-versions.php ; https://phpunit.de/supported-versions.html ; https://docs.cpanel.net/cpanel/software/multiphp-manager-for-cpanel/ ; https://docs.cpanel.net/changelogs/138-change-log/ .
