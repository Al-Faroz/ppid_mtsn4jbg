# Technology Decisions — CMS LT

**Versi:** 0.4.0-draft | **Tanggal:** 22 Desember 2026  
**Status:** rekomendasi teknis konkret untuk baseline V1; menunggu persetujuan pemilik pada pilihan yang memang belum pernah disetujui.  
**Batas:** CMS LT adalah proyek terpisah. Bukti repository PPID dipakai sebagai bahan evaluasi, bukan diwariskan otomatis.

## Ringkasan baseline yang direkomendasikan

| Area | Baseline V1 | Status |
|---|---|---|
| Backend | CodeIgniter 4.7.7; PHP 8.2 compatibility floor (local), PHP 8.4.1+ production recommended | Rekomendasi utama |
| Database | MySQL 8.4 LTS, InnoDB, utf8mb4 | Rekomendasi utama |
| Frontend build | Vite 8.x, JavaScript modular; TypeScript untuk modul kompleks | Rekomendasi utama |
| Rendering | Server-side rendering dari CI4; enhancement JS per komponen | Rekomendasi utama |
| Media | Local persistent storage di luar webroot melalui Storage Adapter | Rekomendasi V1 |
| Hosting | cPanel 138.0.46; Apache/LiteSpeed sesuai konfigurasi provider | Batas operasional disetujui pemilik |
| Editor | Editor.js + CKEditor 5 | Arah produk disetujui |
| Drag-and-drop | SortableJS untuk tree/item; Editor.js mengelola bloknya | Arah produk disetujui |
| UI | Bootstrap 5 | Mapping dependency disetujui |
| Dependency Objek | Mengikuti register DEP-001–DEP-018 | Mapping kandidat disetujui |

## TDR-001 — Editor blok dan Rich Text
- Status: **Disetujui sebagai arah produk; versi/build menunggu implementasi.**
- Keputusan: Editor.js sebagai Page Builder berbasis blok; CKEditor 5 sebagai editor Rich Text di dalam blok Teks Kaya.
- Baseline pemeriksaan: Editor.js 2.31.7 (Apache-2.0); CKEditor 5 49.3.1 (dual license GPL-2.0-or-later/commercial).
- Catatan: jangan memakai release candidate/nightly untuk produksi. CKEditor 5 hanya boleh dirilis setelah model lisensi dipilih. GPL hanya layak bila distribusi dan keseluruhan penggunaan memenuhi kewajiban GPL; selain itu gunakan lisensi komersial yang sesuai. Fitur premium seperti Import from Word, Export, dan multi-level lists tidak diasumsikan tersedia.
- Integrasi harus dibangun sebagai modul frontend lokal, bukan runtime CDN wajib.

## TDR-002 — Drag-and-drop
- Status: **Disetujui sebagai arah produk.**
- Keputusan: SortableJS untuk Navigation Manager dan pengurutan item umum. Editor.js tetap menjadi satu-satunya pengendali lifecycle dan urutan blok Page Editor.
- Alternatif tombol/keyboard wajib tersedia; backend memvalidasi struktur dan urutan sebelum menyimpan.

## TDR-003 — Mapping dependency 14 Objek
- Status: **Disetujui sebagai mapping kandidat produk; paket dan versi perlu dikunci saat implementasi.**
- Mapping lengkap ada di Dependency Register.
- Tidak ada dependency premium/fitur berbayar yang dianggap otomatis disetujui.

## TDR-004 — Backend framework
- Status: **Rekomendasi baseline: CodeIgniter 4.7.7.**
- Alasan:
  1. Catatan pembacaan repository yang disediakan memang disusun untuk memahami implementasi sebelum merancang website CI4 baru.
  2. Catatan Editor.js/CKEditor 5 menjelaskan integrasi backend CI4, controller/service, dan renderer sebagai rancangan.
  3. CMS LT berupa CMS server-rendered dengan domain modular; tidak memerlukan framework SPA atau microservices.
  4. CI4 memiliki footprint relatif ringan dan dapat dijalankan pada lingkungan Apache/LiteSpeed yang umum disediakan cPanel.
- Runtime compatibility floor: PHP 8.2 karena lingkungan lokal XAMPP 3.3.0 yang ditetapkan pemilik. CodeIgniter 4.7.7 mensyaratkan PHP 8.2+.
- Production recommendation: PHP 8.4.1+ minimum; PHP 8.5 preferred bila tersedia. PHP 8.2 upstream security support berakhir 31 Desember 2026; jangan menganggap cPanel 138.0.46 otomatis memasang versi PHP tertentu.
- Jika production memakai PHP lebih baru, CI harus menguji compatibility floor 8.2 dan target production aktual.
- Laravel tidak dipilih sebagai baseline karena tidak ada kebutuhan spesifik CMS LT yang mengharuskan ekosistem Laravel; mempertahankan dua kandidat hanya menambah pekerjaan evaluasi.
- Catatan: ini rekomendasi desain CMS LT, bukan klaim aplikasi LT sudah dibuat atau keputusan eksplisit pemilik yang telah tercatat.

## TDR-005 — Database
- Status: **Rekomendasi baseline: MySQL 8.4 LTS + InnoDB + utf8mb4.**
- Alasan: model CMS dominan relasional (FK, unique constraint, transaksi) dengan kebutuhan JSON terbatas untuk konfigurasi Objek; MySQL 8.4 LTS menyediakan baseline dukungan jangka panjang. Skema tidak boleh bergantung pada JSON untuk relasi inti.
- PostgreSQL tidak dipilih sebagai baseline karena tidak ada kebutuhan produk yang membenarkan penambahan jalur operasional database kedua.
- MariaDB tidak dipakai sebagai target kompatibilitas paralel V1. Jika hosting hanya menyediakan MariaDB, lakukan compatibility test tersendiri sebelum deployment; jangan menyatakan kompatibel hanya karena protokol MySQL.
- Charset/collation: utf8mb4 dengan collation Unicode yang tersedia dan konsisten pada server; engine InnoDB untuk seluruh tabel transaksional.
- Hindari MySQL 5.7 dan MariaDB 10.4 sebagai target baru; keduanya hanya muncul pada matriks CI legacy PPID, bukan requirement CMS LT.

## TDR-006 — Frontend build
- Status: **Rekomendasi baseline: Vite 8.x.**
- Bahasa: JavaScript ES modules untuk baseline; TypeScript dipakai pada adapter/editor/object module yang memiliki kontrak data kompleks.
- Node.js: gunakan versi LTS aktif yang memenuhi persyaratan Vite (minimal Node 20.19 atau 22.12 pada dokumentasi yang diperiksa); pin versi di .nvmrc/.node-version dan CI.
- Asset di-build lokal, disimpan sebagai output versioned, dan dilayani dari origin website. Tidak perlu SPA penuh.
- Vite dipilih karena dapat membangun modul JS/CSS tanpa mengubah server-rendered CI4 menjadi aplikasi SPA.

## TDR-007 — Rendering publik dan preview
- Status: **Rekomendasi baseline.**
- Public pages dirender server-side oleh CI4 menggunakan PageRenderer dan renderer per blok/jenis Objek.
- JavaScript hanya untuk interaksi yang memerlukannya (grafik, kalender, carousel, tabel interaktif, galeri).
- Preview hanya membaca Draft yang telah disimpan; perubahan lokal harus disimpan atau dibatalkan. Preview memakai renderer yang sama dalam mode terproteksi; tidak mengubah status terbit dan tidak menulis cache publik.
- Alasan: SEO, aksesibilitas, first render, dan konten inti tetap tersedia tanpa JavaScript.

## TDR-008 — Penyimpanan media
- Status: **Rekomendasi V1: local persistent storage + Storage Adapter.**
- File disimpan di volume persisten di luar public webroot; akses melalui controller/route media yang memeriksa visibility dan izin.
- Database hanya menyimpan metadata dan storage key, bukan binary.
- Storage Adapter memisahkan domain dari filesystem agar dapat berpindah ke S3-compatible object storage tanpa mengubah modul Page/Object.
- Wajib ada backup media dan database yang terkoordinasi, validasi MIME/ukuran, nama acak, checksum, dan pencegahan eksekusi file.
- Jangan menyimpan upload pada folder sementara deployment yang dapat terhapus saat release.

## TDR-009 — Hosting dan deployment
- Status: **Batas operasional ditetapkan pemilik: cPanel 138.0.46; hosting/provider/paket dikelola sendiri oleh user.**
- CMS LT harus kompatibel dengan cPanel 138.0.46 pada web server Apache atau LiteSpeed sesuai konfigurasi provider; tidak mensyaratkan Nginx, akses root, VPS, atau PHP-FPM yang dikelola sendiri.
- Aplikasi harus dapat dipasang dengan document root diarahkan ke folder `public` CI4. Jika cPanel tidak mengizinkan perubahan document root, source aplikasi, `.env`, `vendor`, dan storage privat ditempatkan di luar `public_html`, sementara hanya isi folder `public` yang diekspos.
- Deployment harus dapat dilakukan melalui upload/arsip dan Composer bila terminal tersedia; jika Composer tidak tersedia di hosting, `vendor` dibangun di lingkungan lokal/CI dengan versi PHP dan platform requirement yang sesuai lalu diunggah.
- Asset Vite dibangun sebelum deployment dan hasil build diunggah bersama aplikasi; Node.js tidak menjadi syarat runtime hosting.
- HTTPS wajib. Konfigurasi domain, sertifikat, backup, kapasitas, dan pemeliharaan server merupakan tanggung jawab user/pengelola hosting, bukan blocker desain atau implementasi CMS LT.
- Jangan mengasumsikan cron, SSH, symlink, custom document root, atau pilihan PHP tertentu tersedia; fitur inti tidak boleh bergantung padanya.

## TDR-010 — Strategi identitas dan akses
- Status: **Rekomendasi baseline.**
- Dua role internal tetap: Administrator Sistem dan Pengelola Konten.
- V1 menggunakan satu role utama per akun agar matriks izin dan audit sederhana. Struktur tabel tetap dapat menggunakan user_roles agar ekspansi tidak memerlukan perubahan besar; UI tidak menyediakan multi-role sebelum ada kebutuhan yang disetujui.
- Permission diperiksa server-side pada setiap use case; jangan mengandalkan penyembunyian tombol.

## TDR-011 — Strategi konfigurasi Objek
- Status: **Rekomendasi baseline.**
- Object Type Registry + Object Instance + Object Item untuk data koleksi; JSON hanya untuk konfigurasi spesifik jenis.
- Relasi Page, placement, media, user, dan audit tetap relational/FK.
- Setiap jenis Objek memiliki schema validator, config_version, form, dan renderer sendiri.
- Jangan membuat tabel terpisah per jenis tanpa kebutuhan query/constraint yang nyata.

## Sumber verifikasi teknologi (diperiksa 22 Desember 2026)
- CodeIgniter 4.7.7 dan PHP minimum: https://codeigniter.com/download/ dan https://codeigniter.com/user_guide/intro/requirements.html
- Pengumuman CI4 4.7.7: https://forum.codeigniter.com/showthread.php?tid=94655
- Vite 8 dan kebutuhan Node: https://vite.dev/guide/ dan https://vite.dev/releases
- MySQL supported platforms/lifecycle: https://www.mysql.com/support/supportedplatforms/database.html
- Editor.js 2.31.7 dan Apache-2.0: https://www.npmjs.com/package/@editorjs/editorjs
- CKEditor 5 license: https://ckeditor.com/docs/ckeditor5/latest/getting-started/licensing/license-and-legal.html
- Catatan: versi stabil dapat berubah. Saat implementasi, cek ulang package registry, lockfile, security advisories, dan license file semua dependency langsung maupun transitive.

## Sumber verifikasi runtime dan hosting (22 Desember 2026)
- Siklus dukungan PHP: https://www.php.net/supported-versions.php
- PHPUnit supported versions: https://phpunit.de/supported-versions.html
- PHPUnit 13 release announcement: https://phpunit.de/announcements/phpunit-13.html
- cPanel 138 changelog: https://docs.cpanel.net/changelogs/138-change-log/ (memuat entri versi 138.0.46 tanggal 19 Desember 2026).

## Keputusan yang tetap membutuhkan informasi pemilik
1. Tidak ada keputusan provider/kapasitas hosting yang dibutuhkan untuk menuntaskan rancangan CMS LT; hosting dikelola user. Implementasi hanya perlu mengikuti persyaratan deployment cPanel di TDR-009.
2. Apakah CMS akan didistribusikan ke pihak lain atau hanya dipakai satu organisasi; ini menentukan model kepatuhan lisensi CKEditor.
3. Apakah fitur premium CKEditor (misalnya Import from Word) benar-benar dibutuhkan.
4. Kebijakan backup/retensi dan kebutuhan pemulihan (RPO/RTO). Provider, domain, paket, kapasitas, dan konfigurasi hosting ditangani user; bukan blocker rancangan.
Pilihan teknis di atas sudah cukup menjadi baseline desain dan tidak menghalangi penyelesaian rancangan sistem.

## TDR-012 — SEO V1
- Status: **Disetujui pemilik (22-12-2026).**
- SEO Title default dari judul Page; override manual tersedia.
- Meta Description default dari Summary, lalu excerpt teks awal yang dibersihkan dari HTML bila Summary kosong; override manual tersedia.
- Slug otomatis saat create, editable, tidak berubah otomatis saat title berubah.
- Canonical URL dihitung otomatis dari base URL situs + slug; tidak ada override canonical manual V1.
- Page Terbit default index,follow; Draft/Trash/preview noindex; preview no-store.
- Open Graph Title/Description mengikuti SEO Title/Description; OG Image dipilih manual dari Media Library; Twitter/X Card memakai metadata Open Graph.

## TDR-013 — Trash dan restore
- Status: **Disetujui pemilik untuk alur Trash → Restore/Permanent Purge; detail permission adalah rekomendasi keamanan.**
- Soft delete untuk Page, Navigation Menu/Submenu, Object Instance, dan Media Asset menggunakan deleted_at/deleted_by.
- Restore memeriksa konflik; permanent purge terpisah dan tidak menghapus Audit Event.
- Rekomendasi permission: Pengelola Konten dapat move-to-Trash dan restore; permanent purge hanya Administrator Sistem.
- Item dengan referensi aktif diblokir dari Trash/purge; Menu dan Submenu diproses atomik.

## TDR-014 — Navigation target model
- Status: **Disetujui pemilik (22-12-2026).**
- Menu dan Submenu mendukung target Page, internal URL, external URL; Menu boleh target none sebagai grouping node.
- Internal URL berupa path relatif origin situs; external URL wajib HTTPS; Page target memakai FK dan hanya Page Terbit tampil sebagai link publik.
