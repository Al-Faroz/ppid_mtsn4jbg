# Catatan Pembacaan Kode PPID — Peta dan Log

> Dokumen kerja untuk memahami implementasi repository sebelum merancang website CI4 baru.
> Basis pemetaan: branch `main`, tree SHA `1a82ecb4a6dd3f66c7ab3b260c1046580196eb15`.
> Status dokumen ini: **peta awal selesai; pembacaan file per file belum selesai**.

## 1. Batas pembacaan

1. **Tidak membaca seluruh source framework CodeIgniter 4.** Source framework berada pada dependency Composer, bukan kode aplikasi yang perlu dibedah satu per satu.
2. File bawaan/skeleton CI4 di dalam repository hanya dibaca jika berpengaruh pada konfigurasi atau perilaku aplikasi. Contoh utama: `app/Config/Routes.php`, lalu konfigurasi relevan seperti `Filters.php`, `Database.php`, `App.php`, `Autoload.php`, `Services.php`, `Security.php`, dan konfigurasi autentikasi/session yang benar-benar dipakai.
3. Fokus utama adalah **kode aplikasi PPID**: Controllers, Models, Services, Libraries, Filters, Commands, Helpers, Contracts, Views, migrations, seeders, scripts, tests, serta CSS/JS buatan aplikasi.
4. Folder `vendor/` bukan kode buatan proyek. Tidak dibaca file demi file; dependency dicatat dari `composer.json` dan dipelajari pada bagian yang dipakai aplikasi bila diperlukan.
5. File gambar/font/vendor asset tidak dibaca seperti source code. Dicatat sebagai aset dan ditelusuri pemakaiannya dari view/CSS/JS.
6. Setiap file yang benar-benar dibaca dicatat dengan path, kategori, fungsi, isi/implementasi aktual, relasi penting, dan status. **Tidak boleh ditandai selesai sebelum kontennya benar-benar dibaca.**

## 2. Peta repository

Hasil tree recursive branch `main`: **377 file**. Angka ini mencakup source, dokumentasi, aset, file runtime, dan file pendukung; bukan berarti 376 file harus dibaca sebagai kode aplikasi.

| Area | Jumlah file | Perlakuan |
|---|---:|---|
| Root repository | 16 | Baca file kendali proyek, dependency, konfigurasi, dan entry point yang relevan |
| `.github/workflows` | 1 | Baca workflow CI |
| `app/` seluruh subfolder | 150 | Area utama; pisahkan konfigurasi skeleton dari kode PPID |
| `assets/` | 83 | Baca CSS/JS aplikasi; inventaris aset statis dan library UI tanpa membedah file biner |
| `database/` | 12 | Baca fixture dan konfigurasi/berkas database yang ada |
| `database/patches/` | 9 | Baca patch SQL satu per satu dan catat dampaknya |
| `docs/` | 49 | Dokumen normatif dan petunjuk kerja; bukan pengganti pembacaan kode |
| `public/` | 1 | Baca entry/aturan publik yang ada |
| `scripts/` | 8 | Baca script operasional satu per satu |
| `tests/` seluruh subfolder | 47 | Baca test dan test support; hubungkan dengan fitur yang diuji |
| `uploads/` | 2 | Inventaris file; tidak menganggap data upload sebagai source code |
| `vendor/` | 1 | Dependency eksternal; tidak dibedah sebagai kode proyek |
| `writable/` | 7 | Runtime/generated; tidak dibaca sebagai source aplikasi |

### 2.1 Peta rinci folder aplikasi

| Folder | File | Fokus |
|---|---:|---|
| `app/Commands` | 3 | Perintah sinkronisasi/operasional |
| `app/Config` | 44 | Hanya konfigurasi relevan yang mengubah perilaku aplikasi; bukan semua default CI4 |
| `app/Config/Boot` | 3 | Periksa hanya bila ada modifikasi atau pengaruh terhadap runtime |
| `app/Contracts` | 1 | Kontrak integrasi |
| `app/Controllers` | 7 | Controller publik dan dasar |
| `app/Controllers/Manager` | 8 | Alur admin/operator dan otorisasi |
| `app/Database/Migrations` | 1 | Skema database melalui migration |
| `app/Database/Seeds` | 11 | Data awal dan aturan seed |
| `app/Filters` | 4 | Autentikasi, otorisasi, pembatasan akses |
| `app/Helpers` | 1 | Fungsi helper |
| `app/Language` | 2 | Resource bahasa |
| `app/Libraries` | 7 | Komponen/library aplikasi |
| `app/Models` | 1 | Akses dan aturan data |
| `app/Services` | 8 | Logika bisnis dan integrasi |
| `app/Views` | 44 | Template publik, manager, auth, komponen objek, dan error |
| `app/ThirdParty` | 1 | Inventaris; cek apakah kode lokal atau library pihak ketiga |

> Jumlah di tabel rinci adalah jumlah file yang tercatat di masing-masing folder pada tree, bukan perkiraan.

## 3. Urutan pembacaan

Urutan ini sengaja mengikuti alur sistem agar pembacaan tidak lompat-lompat.

### Tahap 0 — Pegangan dan konfigurasi aplikasi
- `AGENTS.md`, `composer.json`, `README.md` (untuk konteks, bukan norma utama).
- Dokumen aktif: `docs/MASTER-CMS.md`, `docs/00-ringkasan-ai.md`, `docs/STATUS.md`.
- Konfigurasi yang benar-benar berpengaruh: Routes, Filters, Database, App, Autoload, Services, Security, Auth/AuthGroups, Session, Migrations, dan konfigurasi spesifik PPID lain yang terbukti dipakai.
- Catat batas CI4 skeleton vs modifikasi PPID.

### Tahap 1 — Pintu masuk dan akses
- Routes → Filters → BaseController → controller autentikasi/manager.
- Telusuri role Super Admin dan Operator dari route sampai pemeriksaan di controller/service.

### Tahap 2 — Model data
- Migration → Models → Seeds → fixtures/patch SQL.
- Cocokkan tabel, relasi, constraint, dan transaksi dengan Master CMS v3.7.

### Tahap 3 — Logika bisnis dan integrasi
- Services, Libraries, Contracts, Commands, Helpers.
- Kelompokkan per domain: halaman/blok, objek, item konten, media, embed, Drive Album, SAPA, WordPress, SEO, audit, dan pengaturan.

### Tahap 4 — Controller per domain
- Controller dibaca satu per satu, lalu hubungkan method, route, service, model, view, dan aturan akses.
- Dahulukan alur CRUD dan alur publik yang dipakai pengunjung.

### Tahap 5 — Tampilan dan frontend
- Views per domain, layout, partial, komponen objek, halaman publik dan manager.
- CSS/JS aplikasi dibaca satu per satu; aset Sneat/library pihak ketiga dicatat sebagai dependency UI, bukan dianggap kode bisnis PPID.

### Tahap 6 — Pengujian dan otomasi
- Tests unit/feature/session/database dan support.
- Scripts dan workflow CI.
- Catat perilaku yang diuji dan celah yang belum diuji; jangan mengklaim tes lulus tanpa menjalankannya.

### Tahap 7 — Rekonsiliasi pemahaman
- Telusuri silang seluruh catatan dan Master CMS v3.7.
- Susun gambaran arsitektur aktual, alur data, dependensi, fitur yang bisa dipertahankan, dan masalah yang perlu diperbaiki.
- Baru setelah itu susun rancangan website CI4 baru.

## 4. Status pembacaan

| Tahap | Status | Catatan |
|---|---|---|
| Pemetaan tree repository | **Selesai** | 376 file terinventarisasi dari tree branch main |
| Dokumen pegangan | Berjalan | Master CMS v3.7 dan sebagian aturan repository sudah diperiksa |
| Konfigurasi relevan | Belum selesai | Beberapa file sudah pernah dibaca pada konteks sebelumnya; akan diverifikasi dan dicatat ulang secara terstruktur |
| Kode aplikasi PPID | Belum selesai | Belum ada klaim bahwa seluruh file sudah dibaca |
| Database dan integrasi | Belum selesai | Menunggu pembacaan per file |
| Views dan frontend | Belum selesai | Menunggu pembacaan per file |
| Tests, scripts, CI | Belum selesai | Menunggu pembacaan per file |

## 5. Format catatan setiap file

Untuk setiap file yang dibaca, gunakan format berikut:

### `path/ke/file`
- **Kategori:** CI4 skeleton / konfigurasi PPID / kode aplikasi PPID / test / script / aset / dependency.
- **Fungsi:** tanggung jawab file.
- **Isi aktual:** class, method, aturan, query, validasi, proses, atau struktur penting yang benar-benar ada di file.
- **Relasi:** route, controller, service, model, view, tabel, file, atau integrasi yang berhubungan.
- **Catatan:** perilaku penting, batasan, dan hal yang harus dipertahankan/diperiksa.
- **Status:** selesai dibaca / belum dibaca.

## 6. Aturan kerja

- Kerjakan di branch `main`, sesuai `AGENTS.md`.
- Jangan mengubah kode aplikasi selama tahap inventaris/pembacaan kecuali ada instruksi terpisah.
- Catatan harus bertambah berdasarkan file yang sungguh-sungguh dibaca, bukan hasil menebak dari nama file.
- Jangan mengulang audit umum jika pekerjaan yang diminta adalah membaca implementasi.
- Jangan mengarang konten resmi atau data produksi.
- Jangan mengubah database produksi, menghapus data, atau menjalankan patch database tanpa kebutuhan dan prosedur aman.


## 7. Log pembacaan aktual — Batch 1

Batch ini dibaca langsung dari isi file di branch `main`. Catatan berikut bukan tebakan dari nama file.

### `AGENTS.md`
- **Kategori:** aturan kerja repository.
- **Fungsi:** menetapkan batasan kerja agent dan aturan perubahan.
- **Isi aktual:** mewajibkan membaca ringkasan AI, Master CMS, dan STATUS; menetapkan Master CMS sebagai satu-satunya dokumen normatif; menerapkan alur main-only; menetapkan `halaman_blok` sebagai sumber penempatan konten/objek; menyebut jenis objek aktif; membatasi sumber Drive/Embed ke allowlist; melarang data resmi rekaan; membedakan hak Super Admin dan Operator; mengharuskan PHPUnit memakai `ppid_test`; melarang commit rahasia, dump produksi, vendor, dan runtime; melarang klaim tes tanpa bukti; serta mewajibkan pembaruan STATUS dan CHANGELOG setelah perubahan.
- **Relasi:** semua pekerjaan repository, Master CMS v3.7, routes/filters, database, tests, dan workflow.
- **Catatan:** menjadi aturan operasional wajib selama pembacaan dan perubahan berikutnya.
- **Status:** selesai dibaca.

### `composer.json`
- **Kategori:** konfigurasi dependency proyek.
- **Fungsi:** mendefinisikan versi PHP, dependency, autoload, dan perintah tes.
- **Isi aktual:** PHP `^8.2`; CodeIgniter Framework `^4.7`; Shield `^1.5`; Settings `^2.1`; HTMLPurifier `^4.19`; dependency pengembangan Faker, vfsStream, PHPUnit `^10.5.16`. Namespace `App\\` dipetakan ke `app/`, `Config\\` ke `app/Config/`, dan test support ke `tests/_support`. Script test menjalankan PHPUnit.
- **Relasi:** semua class aplikasi, Shield, Settings, sanitasi HTML, dan suite test.
- **Catatan:** source framework dan package berada di dependency Composer; bukan file custom PPID yang perlu dibaca satu per satu.
- **Status:** selesai dibaca.

### `app/Config/Routes.php`
- **Kategori:** konfigurasi routing CI4 yang dimodifikasi untuk PPID.
- **Fungsi:** memetakan URL ke controller/method serta filter akses.
- **Isi aktual:** route publik untuk home, sitemap, dan media; route Shield dengan registrasi, magic-link, login, dan logout default dikecualikan; login GET/POST memakai rate filter dan throttle; logout hanya POST. Area manager memakai session, `ppidSession`, dan group filter. Ada kelompok route media, halaman/editor, objek, item-konten, dan master. Route khusus tersedia untuk embed HTML, berita WordPress, serta social image. Catch-all halaman CMS bertingkat diletakkan paling akhir dan didaftarkan dari slug terpanjang ke terpendek.
- **Relasi:** Home, SitemapController, MediaController, DashboardController, HalamanController, PagePreviewController, ObjekController, EmbedHtmlController, ItemKontenController, MasterController, PublicPageController, serta filter di `Filters.php`.
- **Catatan:** route publik `media/(:num)` diarahkan ke MediaController pada namespace Manager; route publik tetap terpisah dari endpoint manajemen. Otorisasi lanjutan perlu dicek di controller, bukan diasumsikan selesai hanya dari route.
- **Status:** selesai dibaca.

### `app/Config/Filters.php`
- **Kategori:** konfigurasi filter CI4/Shield dan filter PPID.
- **Fungsi:** mendaftarkan alias filter, filter wajib, dan filter global.
- **Isi aktual:** alias CSRF, toolbar, honeypot, invalid chars, secure headers, CORS, HTTPS, page cache, performance, Shield session/group/auth rates, serta filter custom `AdminSessionTimeout`, `LoginAttemptThrottle`, dan `SuperAdminOnly`. Filter wajib sebelum request memuat forcehttps dan pagecache; sesudah request pagecache, performance, toolbar. CSRF aktif global sebelum request dan secureheaders sesudah request.
- **Relasi:** Routes.php dan class filter custom di `app/Filters`.
- **Catatan:** perlu telusuri implementasi tiga filter custom serta kecocokan urutan filter terhadap route.
- **Status:** selesai dibaca.

### `app/Config/Database.php`
- **Kategori:** konfigurasi database CI4 yang dimodifikasi untuk PPID.
- **Fungsi:** mendefinisikan koneksi default dan koneksi pengujian.
- **Isi aktual:** default group adalah `default`, driver MySQLi, database fallback `ppid`, charset utf8mb4, strict mode aktif, port default 3306. Kredensial dan sejumlah parameter koneksi diambil dari environment. Group tes menggunakan database terpisah `ppid_test`; komentar file secara eksplisit melarang PHPUnit memakai database aplikasi.
- **Relasi:** migration, model, seeder, PHPUnit, dan script reset database tes.
- **Catatan:** isi constructor bagian akhir perlu dilanjutkan pembacaannya pada batch konfigurasi berikutnya; jangan mengubah konfigurasi DB atau menjalankan reset.
- **Status:** selesai dibaca untuk bagian yang diambil; **perlu lanjutkan sisa file**.

### `app/Config/App.php`
- **Kategori:** konfigurasi dasar aplikasi CI4.
- **Fungsi:** mengatur URL dasar dan perilaku aplikasi HTTP.
- **Isi aktual yang telah dibaca:** class turunan BaseConfig; baseURL fallback `http://localhost/ppid/`; allowed hostnames kosong; indexPage kosong; URI protocol `REQUEST_URI`. File berisi konfigurasi CI4 standar yang panjang.
- **Relasi:** URL helper, routing, redirect, asset, dan konfigurasi runtime.
- **Catatan:** pembacaan output file terpotong; perlu baca sisa file sebelum status dinyatakan selesai.
- **Status:** sebagian dibaca; **belum selesai**.

### `app/Config/Services.php`
- **Kategori:** konfigurasi service CI4.
- **Fungsi:** tempat override atau deklarasi service khusus aplikasi.
- **Isi aktual:** class `Config\\Services` memperluas BaseService; contoh method service hanya komentar, tidak ada override service aktif pada file ini.
- **Relasi:** mekanisme service CI4 dan pemanggilan `service()` dari aplikasi.
- **Catatan:** saat ini file tampak sebagai skeleton default, bukan tempat logika bisnis PPID.
- **Status:** selesai dibaca.

### `app/Config/Auth.php`
- **Kategori:** konfigurasi Shield yang disesuaikan untuk PPID.
- **Fungsi:** menentukan view autentikasi, redirect, dan opsi login.
- **Isi aktual:** memakai view login/layout PPID; redirect login ke manager, logout ke login, dan penolakan permission/group ke manager; registrasi dan magic-link login dinonaktifkan; session menggunakan field `user`, remember-me dinonaktifkan.
- **Relasi:** Shield, route login/logout, view Auth, dan filter session.
- **Catatan:** pastikan perilaku redirect dan penolakan akses cocok dengan alur role di controller/filter.
- **Status:** selesai dibaca.

### `app/Config/AuthGroups.php`
- **Kategori:** konfigurasi role/permission Shield untuk PPID.
- **Fungsi:** mendefinisikan grup, permission, dan matriks akses.
- **Isi aktual:** default group `operator`; grup `superadmin` dan `operator`; permission meliputi admin access/settings, content, navigation, users, dan system; Super Admin memperoleh wildcard seluruh domain, Operator hanya admin.access dan content.manage.
- **Relasi:** Shield GroupFilter, route manager, filter SuperAdminOnly, serta pemeriksaan otorisasi pada controller.
- **Catatan:** matriks konfigurasi tidak menggantikan pemeriksaan izin pada operasi sensitif.
- **Status:** selesai dibaca.

### `app/Config/Security.php`
- **Kategori:** konfigurasi keamanan CI4.
- **Fungsi:** mengatur CSRF.
- **Isi aktual yang telah dibaca:** CSRF memakai session; token randomization nonaktif; header token `X-CSRF-TOKEN`; token kedaluwarsa 7200 detik; token diregenerasi setiap submit; redirect saat gagal aktif pada production.
- **Relasi:** filter CSRF global yang didaftarkan di Filters.php dan form POST pada view.
- **Catatan:** file perlu dilanjutkan jika bagian setelah konfigurasi redirect belum tercakup.
- **Status:** sebagian dibaca; **perlu verifikasi sisa file**.

### `app/Config/Session.php`
- **Kategori:** konfigurasi session CI4.
- **Fungsi:** menentukan penyimpanan, cookie, durasi, dan pembaruan session.
- **Isi aktual yang telah dibaca:** driver FileHandler; cookie `ci_session`; expiration 28800 detik; save path `WRITEPATH . 'session'`; matchIP false; timeToUpdate 300 detik.
- **Relasi:** Shield SessionAuth, filter ppidSession, login/logout, dan direktori writable/session.
- **Catatan:** file perlu dilanjutkan jika masih ada konfigurasi setelah bagian yang diambil.
- **Status:** sebagian dibaca; **perlu verifikasi sisa file**.


## 8. Log pembacaan aktual — Batch 2 (Area Konfigurasi CI4 dan PPID)

**Area yang dikerjakan:** konfigurasi inti yang memengaruhi URL, database, keamanan, session, autentikasi, settings, dan perilaku runtime. Tidak membedah semua konfigurasi default CI4 yang tidak relevan.

### `app/Config/Database.php` — pembacaan lengkap
- **Kategori:** konfigurasi database CI4 yang dimodifikasi.
- **Fungsi:** menentukan koneksi aplikasi dan koneksi pengujian.
- **Isi aktual:** `filesPath` menunjuk ke `app/Database`; default group `default`; koneksi utama MySQLi dengan fallback database `ppid`, utf8mb4, strict mode, dan nilai koneksi yang dapat dioverride dari environment. Group `tests` memakai fallback database `ppid_test`. Constructor membaca environment untuk host/user/password/database/driver/debug/port pada koneksi utama dan host/user/password/database/driver/port pada koneksi tes. Jika `PPID_DB_GROUP=tests` atau `ENVIRONMENT=testing`, default group dipindah ke `tests` agar proses Spark/seed yang memakai `db_connect()` tidak menulis ke database aplikasi.
- **Relasi:** PHPUnit, migration, seeders, Models, scripts database.
- **Catatan:** pengaman pemilihan group tes penting; jangan mengubah atau menjalankan perintah reset database tanpa prosedur aman.
- **Status:** selesai dibaca lengkap.

### `app/Config/App.php` — pembacaan lengkap
- **Kategori:** konfigurasi inti CI4.
- **Fungsi:** mengatur identitas URL dan parameter runtime aplikasi.
- **Isi aktual:** baseURL fallback localhost/ppid dan dioverride oleh `app.baseURL`; allowed hostnames kosong; indexPage kosong; URI protocol REQUEST_URI; karakter URL dibatasi ke pola alfanumerik dan karakter URL yang diizinkan; locale default dan supported locale `id`; negosiasi locale nonaktif; timezone `Asia/Jakarta`; charset UTF-8; force HTTPS global fallback false tetapi dapat dioverride dari environment; proxy IP kosong; CSP global nonaktif.
- **Relasi:** URL helper, routing, redirect, tanggal/waktu, request, dan konfigurasi CSP.
- **Catatan:** konfigurasi baseURL dan HTTPS dipengaruhi environment; jangan menyimpulkan nilai produksi dari fallback lokal.
- **Status:** selesai dibaca lengkap.

### `app/Config/Security.php` — pembacaan lengkap
- **Kategori:** konfigurasi keamanan CI4.
- **Fungsi:** mengatur perlindungan CSRF.
- **Isi aktual:** CSRF berbasis session; randomisasi token nonaktif; nama token `csrf_test_name`; header `X-CSRF-TOKEN`; cookie `csrf_cookie_name`; expiry 7200 detik; regenerasi token setiap submit; redirect kegagalan hanya aktif pada production.
- **Relasi:** filter CSRF global pada Filters.php dan form POST.
- **Catatan:** nama token/cookie masih memakai nama default CI4; perubahan harus diuji bersama form dan request AJAX.
- **Status:** selesai dibaca lengkap.

### `app/Config/Session.php` — pembacaan lengkap
- **Kategori:** konfigurasi session CI4.
- **Fungsi:** mengatur penyimpanan dan siklus hidup session.
- **Isi aktual:** driver FileHandler; cookie `ci_session`; expiration 28800 detik; save path `writable/session`; matchIP false; regenerasi ID tiap 300 detik; session lama dihancurkan saat regenerasi; DBGroup null; retry lock 100.000 mikrodetik dan maksimum 300 kali untuk handler yang membutuhkan lock.
- **Relasi:** Shield SessionAuth, AdminSessionTimeout, login/logout, writable/session.
- **Catatan:** durasi session framework dan batas waktu absolut/idle buatan PPID harus dibaca bersama implementasi `AdminSessionTimeout` dan event login/logout.
- **Status:** selesai dibaca lengkap.

### `app/Config/Settings.php`
- **Kategori:** konfigurasi package Settings.
- **Fungsi:** memilih backend penyimpanan Settings.
- **Isi aktual:** pada environment testing menggunakan handler array; di environment lain menggunakan handler database.
- **Relasi:** package codeigniter4/settings, pengaturan sistem, test isolation.
- **Catatan:** sengaja memisahkan feature test dari database fixture reset; runtime tetap memakai database.
- **Status:** selesai dibaca lengkap.

### `app/Config/Events.php`
- **Kategori:** konfigurasi event CI4 dengan hook khusus PPID.
- **Fungsi:** mendaftarkan listener lifecycle dan autentikasi.
- **Isi aktual:** pada pre_system, selain testing, memeriksa agar zlib output compression tidak aktif, membersihkan output buffer dan memulai buffer baru. Saat CI_DEBUG aktif dan bukan CLI, mengaktifkan collector query database, toolbar, dan hot-reload route pada development. Listener login mencatat `ppid_auth_started_at` dan `ppid_last_activity_at`; listener logout menghapus kedua session key tersebut.
- **Relasi:** Debug Toolbar, database events, HotReloader, Shield login/logout, AdminSessionTimeout.
- **Catatan:** event login/logout menjadi sumber timestamp awal session absolut dan aktivitas; cocokkan dengan filter timeout.
- **Status:** selesai dibaca lengkap.

### `app/Config/ContentSecurityPolicy.php`
- **Kategori:** konfigurasi CSP CI4.
- **Fungsi:** menyediakan default directive Content Security Policy.
- **Isi aktual:** reportOnly false; reportURI/reportTo null; upgradeInsecureRequests false; script/style/image/base/child/connect/form/object dan directive lain sebagian besar dibatasi ke self; beberapa directive dibiarkan null agar mengikuti default CI4; nonce style/script menggunakan placeholder dan autoNonce true.
- **Relasi:** App.php (`CSPEnabled=false`) dan SecureHeaders filter.
- **Catatan:** CSP global belum aktif melalui App config; jangan menganggap deklarasi directive otomatis diterapkan.
- **Status:** selesai dibaca lengkap.

### `app/Config/DocTypes.php`
- **Kategori:** konfigurasi format dokumen CI4.
- **Fungsi:** daftar doctype HTML/XHTML/MathML/SVG.
- **Isi aktual:** menyediakan mapping berbagai doctype termasuk HTML5; properti html5 true untuk void element compatibility.
- **Relasi:** renderer/doctype helper CI4.
- **Catatan:** tidak tampak memuat logika bisnis PPID dan tidak perlu menjadi fokus rancangan aplikasi baru.
- **Status:** selesai dibaca lengkap.

### `app/Config/Publisher.php`
- **Kategori:** konfigurasi Publisher CI4.
- **Fungsi:** membatasi direktori dan ekstensi yang boleh dipublikasikan oleh Publisher.
- **Isi aktual:** ROOTPATH menerima pola semua file; FCPATH dibatasi ke ekstensi aset/web tertentu seperti CSS, JS, HTML, XML, JSON, font, gambar, dan SVG.
- **Relasi:** CI4 Publisher bila digunakan.
- **Catatan:** perlu cek pemakaian Publisher pada aplikasi sebelum menganggap konfigurasi ini jalur aktif.
- **Status:** selesai dibaca lengkap.

### `app/Config/Paths.php`
- **Kategori:** konfigurasi jalur inti CI4.
- **Fungsi:** menunjukkan lokasi framework, app, writable, tests, views, dan env.
- **Isi aktual:** systemDirectory menunjuk ke `vendor/codeigniter4/framework/system`; appDirectory ke `app`; writableDirectory ke `writable`; testsDirectory ke `tests`; viewDirectory ke `app/Views`; envDirectory ke root proyek.
- **Relasi:** front controller, Composer dependency, runtime CI4, tests, dan view renderer.
- **Catatan:** menegaskan bahwa source framework berada di vendor dependency, bukan perlu disalin/dibaca sebagai source PPID.
- **Status:** selesai dibaca lengkap.

### `app/Config/Validation.php`
- **Kategori:** konfigurasi validasi CI4.
- **Fungsi:** mendaftarkan ruleset dan template pesan validasi.
- **Isi aktual:** ruleset Rules, FormatRules, FileRules, CreditCardRules; template list/single menggunakan view bawaan CI4; tidak mendefinisikan custom rule di file ini.
- **Relasi:** validasi request di controller/service.
- **Catatan:** custom validation logic, jika ada, harus dicari di kode aplikasi, bukan diasumsikan ada di file konfigurasi ini.
- **Status:** selesai dibaca lengkap.

### `app/Config/Modules.php`
- **Kategori:** konfigurasi module discovery CI4.
- **Fungsi:** mengatur auto-discovery package dan elemen aplikasi.
- **Isi aktual:** auto-discovery aktif, discovery di Composer aktif, daftar allow/exclude package kosong; alias discovery aktif untuk events, filters (ditandai deprecated oleh komentar), registrars, routes, dan services.
- **Relasi:** Composer packages, Routes, Filters, Events, Services.
- **Catatan:** perilaku discovery bergantung pada dependency yang terpasang.
- **Status:** selesai dibaca lengkap.

## 9. Rekap area konfigurasi

- **Selesai dibaca lengkap pada Batch 2:** Database, App, Security, Session, Settings, Events, ContentSecurityPolicy, DocTypes, Publisher, Paths, Validation, Modules.
- **Sudah dibaca pada Batch 1:** Routes, Filters, Services, Auth, AuthGroups.
- **Masih tersisa untuk seleksi konfigurasi relevan:** Autoload, Constants, Migrations, CURLRequest, Cache, Email, Encryption, Logger, Toolbar, View, WorkerMode, serta konfigurasi lain hanya jika terbukti digunakan atau dimodifikasi untuk kebutuhan PPID.
- **Area berikutnya:** `app/Filters` dan `app/Controllers` — baca per file dan telusuri alur akses dari route sampai controller.


## 10. Log pembacaan aktual — Batch 3 (Area Filters dan Base Controller)

### `app/Filters/AdminSessionTimeout.php`
- **Kategori:** filter custom PPID.
- **Fungsi:** menerapkan batas sesi administrasi pada request yang melewati filter.
- **Isi aktual:** jika user tidak login, dua key session waktu PPID dihapus. Jika login, filter membaca waktu mulai autentikasi dan aktivitas terakhir. Bila salah satunya belum ada, keduanya diinisialisasi ke waktu sekarang. Jika `AdminSessionPolicy::isExpired()` menyatakan sesi kedaluwarsa, user di-logout dan diarahkan ke login dengan pesan sesi berakhir. Jika belum kedaluwarsa, waktu aktivitas terakhir diperbarui. Method after kosong.
- **Relasi:** Routes.php (alias ppidSession), Events.php (mengisi/menghapus timestamp), AdminSessionPolicy.
- **Catatan:** aturan durasi sebenarnya berada di AdminSessionPolicy; harus dibaca pada area Libraries berikutnya.
- **Status:** selesai dibaca lengkap.

### `app/Filters/LoginAttemptThrottle.php`
- **Kategori:** filter custom PPID.
- **Fungsi:** membatasi percobaan login gagal berdasarkan IP.
- **Isi aktual:** menghitung waktu awal window dari konstanta LoginAttemptPolicy; mengambil nama tabel login dari Shield Settings; query tabel login untuk percobaan email/password gagal dari IP saat ini dalam window, urut terbaru dan dibatasi jumlah maksimum. Jika policy menyatakan terkunci, menghitung sisa lockout dan mengembalikan HTTP 429 dengan view `auth/throttled` dan nilai retryMinutes. Jika tidak terkunci, request dilanjutkan.
- **Relasi:** Routes.php pada POST login, Shield login table/settings, LoginAttemptPolicy, view `app/Views/auth/throttled`.
- **Catatan:** kebijakan angka window, maksimum gagal, dan lockout ada di LoginAttemptPolicy; harus dibaca bersama filter ini.
- **Status:** selesai dibaca lengkap.

### `app/Filters/SuperAdminOnly.php`
- **Kategori:** filter otorisasi custom PPID.
- **Fungsi:** membatasi endpoint khusus Super Admin.
- **Isi aktual:** hanya user yang sudah login dan berada di group `superadmin` yang dapat melanjutkan. Selain itu menghasilkan HTTP 403, Content-Type text/plain UTF-8, body `403 Forbidden`.
- **Relasi:** alias superadminOnly pada Filters.php, route manager/system, Shield AuthGroups.
- **Catatan:** ini menghasilkan 403 nyata, bukan sekadar menyembunyikan tombol di UI.
- **Status:** selesai dibaca lengkap.

### `app/Filters/.gitkeep`
- **Kategori:** placeholder repository.
- **Fungsi:** menjaga folder tetap terlacak Git.
- **Isi aktual:** file placeholder, tidak memuat logika aplikasi.
- **Relasi:** folder app/Filters.
- **Catatan:** tidak ada kode yang perlu dianalisis.
- **Status:** selesai diperiksa.

### `app/Controllers/BaseController.php`
- **Kategori:** base controller aplikasi, mengikuti skeleton CI4.
- **Fungsi:** menyediakan kelas dasar untuk controller aplikasi.
- **Isi aktual:** memperluas CI4 Controller; initController menerima request, response, logger, lalu memanggil parent initController. Contoh pemuatan helper/model/session hanya komentar; tidak ada helper atau service PPID yang benar-benar diinisialisasi di sini.
- **Relasi:** controller aplikasi yang memperluas BaseController.
- **Catatan:** jangan menganggap helper tertentu otomatis tersedia dari BaseController; pemuatan aktual perlu ditelusuri pada controller/helper masing-masing.
- **Status:** selesai dibaca lengkap.

## 11. Rekap kemajuan per area

| Area | Status |
|---|---|
| Peta repository | Selesai |
| Konfigurasi inti terpilih | Selesai untuk file yang tercantum di Batch 1–2 |
| Filters dan BaseController | Selesai |
| Libraries (termasuk policy yang dipakai filter) | Belum dibaca |
| Controllers | Belum dibaca |
| Services / Commands / Contracts | Belum dibaca |
| Database / Models / Seeds | Belum dibaca |
| Views / CSS / JS | Belum dibaca |
| Tests / Scripts / CI | Belum dibaca |

**Batch berikutnya:** area Libraries, dimulai dari AdminSessionPolicy dan LoginAttemptPolicy agar aturan yang dipanggil Filters dapat dipahami sebelum membaca controller.


## 12. Log pembacaan aktual — Batch 4 (Area Libraries dan Contracts)

### `app/Libraries/AdminSessionPolicy.php`
- **Kategori:** policy aplikasi PPID.
- **Fungsi:** menentukan kapan sesi admin kedaluwarsa.
- **Isi aktual:** idle timeout 1.800 detik (30 menit) dan absolute timeout 28.800 detik (8 jam). Timestamp tidak valid, nol/negatif, atau waktu sekarang lebih awal dari timestamp dianggap expired. Selain itu expired jika idle mencapai 30 menit atau umur sesi mencapai 8 jam.
- **Relasi:** AdminSessionTimeout filter dan Events login/logout.
- **Catatan:** dua batas waktu diterapkan bersamaan; aktivitas hanya memperbarui idle clock, bukan absolute clock.
- **Status:** selesai dibaca lengkap.

### `app/Libraries/LoginAttemptPolicy.php`
- **Kategori:** policy aplikasi PPID.
- **Fungsi:** menetapkan batas percobaan login gagal.
- **Isi aktual:** maksimum 5 percobaan gagal dalam window 900 detik; lockout berlangsung 900 detik. `isLockedOut()` mengembalikan true saat jumlah percobaan gagal mencapai atau melebihi 5.
- **Relasi:** LoginAttemptThrottle filter.
- **Catatan:** filter memakai timestamp kegagalan terakhir untuk menghitung sisa lockout.
- **Status:** selesai dibaca lengkap.

### `app/Libraries/AuditLogger.php`
- **Kategori:** library audit aplikasi PPID.
- **Fungsi:** menulis aktivitas ke tabel `log_audit`.
- **Isi aktual:** menerima koneksi database opsional, default ke db_connect(). Method record mengambil user aktif, lalu menyimpan user_id, username/email/system, aksi, entitas, entitas_id, ringkasan maksimum 255 karakter, IP, user agent maksimum 255 karakter, dan timestamp. Jika insert gagal atau affectedRows bukan 1, melempar RuntimeException.
- **Relasi:** tabel log_audit, auth user, request service, controller/service yang melakukan mutasi.
- **Catatan:** logger melempar exception saat gagal. Pastikan pemanggil menempatkan operasi audit dalam transaksi yang sama dengan mutasi sesuai Master CMS v3.7.
- **Status:** selesai dibaca lengkap.

### `app/Libraries/EmbedHtmlFile.php`
- **Kategori:** library penyimpanan file Embed Internal/HTML.
- **Fungsi:** memasang, memvalidasi, mencari, dan menghapus file HTML embed lokal.
- **Isi aktual:** batas ukuran 5 MB; sumber harus file yang bisa dibaca, ukuran 1 byte sampai 5 MB, isi tidak kosong, dan pola PHP/server-side tertentu ditolak. Menghitung SHA-256, membentuk versi timestamp-checksum, menyimpan ke `writable/uploads/html-embeds/{objectId}` melalui file sementara dengan LOCK_EX lalu rename atomik. Metadata hasil berisi version, filename, checksum, bytes, installed_at, status active. filePath hanya menerima metadata aktif dengan pola nama versi tertentu dan memastikan realpath berada tepat di direktori objectId. delete menghapus file hasil resolusi aman.
- **Relasi:** EmbedHtmlController, EmbedHtmlAssetController, objek Embed Internal/HTML, writable uploads.
- **Catatan:** pemeriksaan pola PHP bukan sandbox HTML; keamanan render, origin, CSP, dan akses harus ditelusuri pada controller/view yang menggunakan file.
- **Status:** selesai dibaca lengkap.

### `app/Libraries/LandingHeroSlides.php`
- **Kategori:** normalizer konten Hero landing page.
- **Fungsi:** membaca dan memvalidasi konfigurasi slide Hero.
- **Isi aktual:** decode hanya menerima string JSON non-kosong yang menghasilkan list array. Dua slide legacy tertentu yang teridentifikasi sebagai contoh simulasi disembunyikan. Setiap slide lain harus berupa array dan memiliki string non-kosong untuk judul, deskripsi, label/url portal, dan label/url manajemen. Hasil dikembalikan sebagai array berindeks ulang.
- **Relasi:** pengaturan Hero/landing page, view landing, seeder/controller yang menyimpan slide.
- **Catatan:** hanya dua sample legacy yang dikenali spesifik yang disaring; slide operator lain yang valid tetap dipertahankan.
- **Status:** selesai dibaca lengkap.

### `app/Libraries/TrustedSourceRegistry.php`
- **Kategori:** registry allowlist integrasi.
- **Fungsi:** memvalidasi sumber tepercaya untuk Google Drive Album dan Embed Internal serta membatasi perubahan target yang masih direferensikan.
- **Isi aktual:** driveSources membaca setting `Ppid.drive_album_sources` bila raw tidak diberikan; format per baris key|label|folderId, mendukung baris kosong/komentar, validasi key, label maksimal 100 karakter, pola folder ID, dan menolak key duplikat. embedSources membaca `Ppid.embed_internal_sources`; format key|label|origin|prefix; origin wajib URL HTTPS tanpa user/password/path/query/fragment, prefix harus path aman tanpa traversal `..`, key dan label divalidasi, duplikat ditolak. findReferencedSourceChanges mendeteksi key referensi yang dihapus atau target identity field-nya berubah, tetapi tidak menganggap perubahan label sebagai perubahan tujuan. resolveEmbedUrl memastikan source key ada, path aman, tidak memakai // atau traversal, dan path masih berada di prefix allowlist sebelum menyusun URL.
- **Relasi:** Settings, objek Album Drive/Embed Internal, controller Master/Objek, Google Drive service, renderer objek.
- **Catatan:** operator memilih source key; mereka tidak boleh mengirim folder ID/origin arbitrary. Ini adalah batas keamanan integrasi penting.
- **Status:** selesai dibaca lengkap.

### `app/Libraries/.gitkeep`
- **Kategori:** placeholder repository.
- **Fungsi:** menjaga folder Libraries terlacak Git.
- **Isi aktual:** tidak memuat logika.
- **Relasi:** folder app/Libraries.
- **Status:** selesai diperiksa.

### `app/Contracts/DriveAccessTokenProviderInterface.php`
- **Kategori:** kontrak integrasi aplikasi.
- **Fungsi:** menetapkan kontrak penyedia access token Google Drive.
- **Isi aktual:** interface hanya mendefinisikan method `accessToken(): string` dengan maksud mengembalikan bearer token OAuth 2.0 berumur pendek.
- **Relasi:** GoogleServiceAccountTokenProvider dan GoogleDriveApiClient.
- **Catatan:** implementasi konkret harus sesuai kontrak dan tidak membocorkan token ke log/output.
- **Status:** selesai dibaca lengkap.

## 13. Rekap kemajuan setelah Batch 4

| Area | Status |
|---|---|
| Peta repository | Selesai |
| Konfigurasi inti terpilih | Selesai untuk file yang tercatat |
| Filters dan BaseController | Selesai |
| Libraries dan Contracts | Selesai |
| Controllers | Belum dibaca |
| Services / Commands | Belum dibaca |
| Database / Models / Seeds | Belum dibaca |
| Views / CSS / JS | Belum dibaca |
| Tests / Scripts / CI | Belum dibaca |

**Area berikutnya:** Controllers. Urutan pembacaan dimulai dari controller publik dan controller dasar, kemudian controller Manager per domain. Setiap controller akan dibaca utuh dan dicatat bersama route, service, model, view, dan pemeriksaan aksesnya.


## 14. Log pembacaan aktual — Batch 5 (Controller Publik)

### `app/Controllers/Home.php`
- **Kategori:** controller publik.
- **Fungsi:** melayani halaman beranda.
- **Isi aktual:** membuat PageRendererService dan mencari landing page. Jika tidak ditemukan, menampilkan view `public/landing_empty`. Jika ditemukan, merender landing page melalui renderer halaman/blok yang sama dengan halaman CMS lain.
- **Relasi:** Routes '/', PageRendererService, view public/landing_empty.
- **Catatan:** controller tidak memanggil integrasi secara langsung; integrasi dikonsumsi melalui objek halaman sesuai komentar implementasi.
- **Status:** selesai dibaca lengkap.

### `app/Controllers/PublicPageController.php`
- **Kategori:** controller halaman publik.
- **Fungsi:** merender halaman CMS berdasarkan slug hierarkis dan menangani redirect path lama.
- **Isi aktual:** menggabungkan segmen URL menjadi slug, mencari halaman publish melalui PageRendererService, dan merender jika ditemukan. Jika tidak, mencari satu baris redirect berdasarkan dari_path. Target harus berupa path internal dengan segmen yang diizinkan, bukan path eksternal atau double slash; redirect self-loop ditolak. Status hanya boleh 301/302/307/308. Tujuan redirect juga harus merupakan halaman dinamis yang sudah publish; selain itu 404. Not-found menggunakan status 404 dan view public/not_found.
- **Relasi:** catch-all Routes, PageRendererService, tabel redirect, view public/not_found.
- **Catatan:** hanya satu hop redirect; tidak mengikuti rantai redirect. Validasi target membatasi redirect ke halaman internal yang sudah publish.
- **Status:** selesai dibaca lengkap.

### `app/Controllers/PublicSocialImageController.php`
- **Kategori:** controller aset SEO publik.
- **Fungsi:** menghasilkan gambar Open Graph/social preview PNG.
- **Isi aktual:** memeriksa ekstensi GD; jika tidak tersedia mengembalikan 503. Jika tersedia, membuat kanvas 1200×630, menggambar panel/ornamen, simbol sederhana, dan teks identitas PPID, mengeluarkan PNG, lalu mengirim header image/png, cache publik 1 hari, dan nosniff.
- **Relasi:** route `seo/og-image.png`, pengaturan SEO/social preview, GD.
- **Catatan:** implementasi saat ini menggambar gambar generik langsung di controller; perlu ditelusuri apakah konfigurasi pemilih gambar default yang disebut Master CMS v3.7 digunakan di tempat lain.
- **Status:** selesai dibaca lengkap.

### `app/Controllers/PublicWordPressNewsController.php`
- **Kategori:** controller endpoint API publik.
- **Fungsi:** menyediakan dataset berita WordPress dalam JSON dengan pagination dan pencarian.
- **Isi aktual:** page dibatasi 1–100; per_page dibatasi 1–24 dengan default 9; search dipotong 100 karakter. Mengambil dataset maksimal 100 dari IntegrationDatasetService, filter judul/ringkasan secara case-insensitive, menghitung pagination, mengembalikan data dan metadata dengan cache 60 detik serta stale-while-revalidate 120. Exception dicatat sebagai error log dan menghasilkan HTTP 503 dengan pesan umum.
- **Relasi:** route api/public/wordpress-news, IntegrationDatasetService, WordPress sync/cache.
- **Catatan:** pesan error publik tidak membocorkan exception; detail exception tetap masuk log server.
- **Status:** selesai dibaca lengkap.

### `app/Controllers/SitemapController.php`
- **Kategori:** controller SEO publik.
- **Fungsi:** menghasilkan sitemap XML.
- **Isi aktual:** menambahkan URL beranda sebagai canonical landing walaupun status editorial draft, selama row beranda rezim landing tidak terhapus. Mengambil halaman dinamis berstatus publish, bukan mockup, tidak terhapus, diurutkan slug. Membentuk XML urlset dengan loc dan lastmod yang di-escape untuk XML. Header application/xml dan cache 900 detik.
- **Relasi:** route sitemap.xml, tabel halaman, site_url.
- **Catatan:** halaman mockup tidak dimasukkan; halaman landing beranda diperlakukan khusus.
- **Status:** selesai dibaca lengkap.

### `app/Controllers/EmbedHtmlAssetController.php`
- **Kategori:** controller penyaji aset Embed HTML.
- **Fungsi:** melayani file HTML embed aktif secara publik dan preview untuk manager.
- **Isi aktual:** show hanya mencari objek aktif/tidak terhapus dengan jenis embed_html aktif. preview mencari objek embed_html yang tidak terhapus tanpa syarat aktif; route preview dilindungi filter manager. Keduanya membaca metadata file_html dari JSON objek dan meminta EmbedHtmlFile memvalidasi path. Response HTML menerapkan nosniff, no-referrer, no-store, dan CSP ketat: default-src none, script/style hanya inline dan CDN allowlist, img/media https/data, connect-src none, object-src none, base-uri none, form-action none, frame-ancestors origin situs, sandbox allow-scripts. Preview menambah no-cache dan X-Robots-Tag noindex/nofollow.
- **Relasi:** Routes.php, EmbedHtmlFile, tabel objek dan jenis_objek, manager preview.
- **Catatan:** sandbox iframe dan CSP merupakan lapisan isolasi penting; view renderer yang memasang iframe perlu dibaca untuk memastikan atribut sandbox dan origin sesuai.
- **Status:** selesai dibaca lengkap.

## 15. Rekap kemajuan controller

| Area | Status |
|---|---|
| Controller publik | Selesai untuk 6 file Batch 5 |
| Controller Manager | Belum dibaca |
| BaseController | Selesai pada Batch 3 |
| Libraries / Contracts | Selesai |
| Services / Commands | Belum dibaca |
| Database / Models / Seeds | Belum dibaca |
| Views / CSS / JS | Belum dibaca |
| Tests / Scripts / CI | Belum dibaca |

**Batch berikutnya:** Controller Manager. Dibaca per domain, dimulai Dashboard dan Media, kemudian Halaman/Editor, Objek/Embed, Item Konten, Master, dan Preview.


## 16. Log pembacaan aktual — Batch 6 (Manager: Dashboard dan Media Library)

### `app/Controllers/Manager/DashboardController.php`
- **Kategori:** controller manager.
- **Fungsi:** menyajikan dashboard administrasi dan ringkasan sistem.
- **Isi aktual:** index menghitung halaman aktif, halaman publish/draft, objek aktif, media, menu/submenu aktif, dan total mockup pada halaman/objek/struktur organisasi. Mengambil sinkronisasi WordPress dan SAPA terbaru serta 8 aktivitas audit terbaru. system hanya mengembalikan view manager/system. Helper private menghitung row tanpa deleted_at, status, mockup, dan sinkronisasi terbaru.
- **Relasi:** route manager dan manager/system; tabel halaman, objek, file, menu, sub_menu, struktur_organisasi, wp_log_sinkron, sapa_log_sinkron, log_audit; view manager/dashboard dan manager/system.
- **Catatan:** route system memakai SuperAdminOnly; index dashboard memakai group superadmin/operator. Ringkasan hanya query baca.
- **Status:** selesai dibaca lengkap.

### `app/Controllers/Manager/MediaController.php`
- **Kategori:** controller manager dan endpoint publik media.
- **Fungsi:** mengelola Media Library, upload, pencarian picker editor, metadata, soft delete, restore, dan delivery gambar publik.
- **Isi aktual:**
  - Konstanta upload maksimum 5 MB; MIME yang diizinkan JPEG/PNG/GIF/WebP.
  - index menampilkan media lokal aktif dengan pencarian judul/alt, pagination 25 per halaman, serta sampai 50 arsip terhapus.
  - search menyediakan picker gambar untuk editor, mengambil metadata terpilih saja, pagination 24 item, dan membentuk URL `/media/{id}`.
  - upload mendukung respons JSON atau redirect; validasi file, judul, alt, ukuran, MIME, dimensi maksimum 6000×6000 dan 20 megapiksel. File disimpan dengan nama acak ke writable/uploads/media. Record database dan AuditLogger ditulis dalam transaksi; bila gagal, transaksi dibatalkan dan file fisik dibersihkan.
  - update mengunci row file aktif dengan `FOR UPDATE`, memperbarui judul/alt, mencatat audit, dan commit dalam transaksi.
  - delete mengunci row media aktif, menghitung referensi dari halaman_blok_media, halaman og_file_id, item_konten, struktur_organisasi, cache WordPress, serta setting logo/favicon/landing hero/Open Graph. Jika masih dipakai, penghapusan ditolak. Jika tidak, memakai soft delete dan audit dalam transaksi.
  - restore mengunci row arsip, memverifikasi path tetap di media directory, file fisik ada, MIME sesuai, ukuran/dimensi/pixel sesuai batas, lalu menghapus deleted_at dan mencatat audit dalam transaksi.
  - show hanya menyajikan record lokal aktif dengan MIME allowlist; memvalidasi prefix path, realpath di bawah media root, ukuran, MIME, dimensi, dan isi file sebelum mengirim inline dengan nosniff, CSP sandbox, dan cache 1 jam.
- **Relasi:** Routes.php, AuditLogger, tabel file, halaman_blok_media, halaman, item_konten, struktur_organisasi, wp_cache_post, settings; view manager/media/index dan editor picker.
- **Catatan:** operasi upload/update/delete/restore menggunakan transaksi dan audit. Delete melindungi referensi media dari penghapusan; restore dan delivery memeriksa ulang file fisik, tidak hanya mempercayai metadata database.
- **Status:** selesai dibaca lengkap.

## 17. Rekap kemajuan setelah Batch 6

| Area | Status |
|---|---|
| Peta repository | Selesai |
| Konfigurasi inti terpilih | Selesai untuk file yang tercatat |
| Filters dan BaseController | Selesai |
| Libraries dan Contracts | Selesai |
| Controller publik | Selesai |
| Manager Dashboard dan Media | Selesai |
| Manager Halaman/Editor | Belum dibaca |
| Manager Objek/Embed | Belum dibaca |
| Manager Item Konten | Belum dibaca |
| Manager Master dan Page Preview | Belum dibaca |
| Services / Commands | Belum dibaca |
| Database / Models / Seeds | Belum dibaca |
| Views / CSS / JS | Belum dibaca |
| Tests / Scripts / CI | Belum dibaca |

**Batch berikutnya:** Manager Halaman/Editor. Karena controllernya panjang, pembacaan dan catatan dapat dipecah per rentang method, tetapi satu file baru boleh dinyatakan selesai setelah seluruh isi file dibaca.


## 18. Log pembacaan aktual — Batch 7 (Manager: Halaman, Editor, Preview)

### `app/Controllers/Manager/HalamanController.php`
- **Kategori:** controller manager domain Halaman/Page Editor.
- **Fungsi:** mengelola metadata halaman, status publikasi, lifecycle soft delete/restore, serta komposisi blok halaman.
- **Isi aktual per method:**
  - `editor(id)`: mengambil halaman aktif; mengambil blok aktif dan blok terhapus melalui PageBlockService; mengambil daftar objek aktif dari jenis CTA, datatable, grafik, statistik, kalender, album Drive, embed internal, dan embed HTML; mengirim data ke view editor dan URL pencarian media.
  - `saveEditor(id)`: memvalidasi halaman aktif, memulai transaksi dan mengunci row halaman `FOR UPDATE` agar perubahan editor terserialisasi terhadap soft delete. Mendukung aksi add_text, attach_object, save_text, toggle, delete, restore, dan move. ID divalidasi; operasi blok didelegasikan ke PageBlockService; setiap aksi dicatat melalui AuditLogger; transaksi di-commit atau rollback. Exception dicatat dan pesan dikembalikan ke halaman editor.
  - `index()`: daftar halaman berdasarkan updated_at, filter aktif/terhapus, pencarian judul/slug, dan status draft/publish.
  - `create()`: menampilkan form kosong.
  - `store()`: validasi metadata halaman; menolak slug duplikat termasuk halaman terhapus; menetapkan rezim dinamis, is_mockup 0, user pembuat/pengubah dan timestamp; membuat halaman melalui PageBlockService.
  - `edit(id)`: mengambil halaman aktif dan menampilkan form metadata.
  - `update(id)`: mengambil halaman aktif, validasi metadata, mempertahankan slug/template halaman landing. Dalam transaksi mengunci row; memeriksa ulang slug; saat slug berubah, membersihkan redirect konflik tujuan baru, memperbarui redirect yang menunjuk slug lama, dan membuat/memperbarui redirect 301 dari slug lama ke slug baru. Menyimpan metadata, menandai is_mockup 0, mencatat audit, lalu commit/rollback.
  - `delete(id)`: menolak halaman landing; mengunci row; menolak penghapusan bila halaman masih direferensikan menu/sub_menu; jika aman, mengubah status draft dan soft delete, lalu audit dalam transaksi.
  - `restore(id)`: hanya memulihkan halaman non-landing yang terhapus; mengunci row; mengembalikan deleted_at null dan status draft; mencatat audit dalam transaksi.
  - `publish(id)` / `unpublish(id)`: memanggil helper perubahan status publish/draft.
  - `changePublicationStatus()`: mengunci row, menghindari operasi no-op, mengubah status dan diubah_oleh; saat publish mengubah is_mockup menjadi 0; mencatat audit; transaksi commit/rollback.
  - `validatedPage()`: validasi judul, slug, ringkasan, status, template, SEO meta title/description/keywords, canonical URL, robots. Slug lowercase dengan karakter terbatas dan maksimal 4 segmen. Canonical URL harus URL HTTP/HTTPS. Landing tidak boleh mengganti template/slug melalui form.
  - `slugExists()`: memeriksa keunikan slug, termasuk halaman soft-deleted, kecuali ID yang sedang diperbarui.
- **Relasi:** Routes manager/halaman; PageBlockService; AuditLogger; tabel halaman, halaman_blok, objek, jenis_objek, redirect, menu, sub_menu; view manager/halaman/editor, index, form; MediaController search.
- **Catatan:** transaksi dan row lock dipakai untuk mencegah race antara edit/publish/delete/restore. Penempatan blok ditangani PageBlockService dan `halaman_blok`, bukan tabel penempatan paralel. Metadata SEO disimpan di record halaman. Controller ini panjang; seluruh isi file telah dibaca.
- **Status:** selesai dibaca lengkap.

### `app/Controllers/Manager/PagePreviewController.php`
- **Kategori:** controller preview manager.
- **Fungsi:** merender preview halaman yang belum tentu dipublikasikan.
- **Isi aktual:** meminta PageRendererService mencari halaman preview berdasarkan ID; jika tidak ada mengembalikan 404. Jika ada, merender halaman dengan mode preview true dan header private/no-store/no-cache, Pragma no-cache, Expires 0, serta X-Robots-Tag noindex/nofollow.
- **Relasi:** route manager preview, PageRendererService, view renderer/layout publik.
- **Catatan:** route preview harus tetap dilindungi filter autentikasi/session/role; header mencegah cache dan indexing preview.
- **Status:** selesai dibaca lengkap.

## 19. Rekap kemajuan setelah Batch 7

| Area | Status |
|---|---|
| Peta repository | Selesai |
| Konfigurasi inti terpilih | Selesai untuk file tercatat |
| Filters / BaseController | Selesai |
| Libraries / Contracts | Selesai |
| Controller publik | Selesai |
| Manager Dashboard / Media | Selesai |
| Manager Halaman / Editor / Preview | Selesai |
| Manager Objek / Embed | Belum dibaca |
| Manager Item Konten | Belum dibaca |
| Manager Master | Belum dibaca |
| Services / Commands | Belum dibaca |
| Database / Models / Seeds | Belum dibaca |
| Views / CSS / JS | Belum dibaca |
| Tests / Scripts / CI | Belum dibaca |

**Batch berikutnya:** Controller Objek dan Embed. Setelah itu Item Konten dan Master.


## 20. Log pembacaan aktual — Batch 8 (Manager: Objek dan Embed HTML)

### `app/Controllers/Manager/ObjekController.php`
- **Kategori:** controller manager domain Objek.
- **Fungsi:** mengelola instance objek reusable, konfigurasi data/tampilan per jenis objek, referensi ke halaman dan item konten, sinkronisasi album Drive, serta lifecycle objek.
- **Isi aktual per kelompok method:**
  - Konstanta `ACTIVE_TYPES` membatasi editor ke CTA, Datatable, Grafik, Statistik, Kalender, Album Foto Drive, Embed Internal, dan Embed HTML. Palet warna yang diterima: forest, emerald, teal, mint, gold, white.
  - `index()`: daftar objek aktif/terhapus dengan join jenis_objek, filter jenis dan pencarian nama, serta hitungan penggunaan halaman dan item konten.
  - `create()`: menyiapkan form berdasarkan jenis terpilih, opsi pemasangan langsung ke halaman dinamis aktif, tahun aktif, gambar lokal, daftar sumber Drive/Embed tepercaya, dan definisi field per tipe.
  - `store()`: validasi jenis; bila dibuat dari editor, mengunci halaman dinamis target lebih dulu, lalu mengunci jenis objek. Validasi data, memastikan jenis dan instance aktif bila langsung dipasang, membuat instance dan audit. Jika ada halaman tujuan, sekaligus membuat row `halaman_blok` urutan terakhir dan audit pemasangan. Seluruh proses satu transaksi.
  - `edit()`: mengambil objek aktif, menentukan status sinkronisasi album jika tipe Drive, dan mengirim data penggunaan/reference halaman, tahun, gambar, sumber tepercaya, dan definisi tipe ke form.
  - `update()`: mengunci row jenis dan objek. Validasi mempertahankan jenis instance (tidak boleh berganti tipe). Untuk Embed HTML, metadata file_html yang dibuat endpoint upload dipertahankan dari row terkunci agar penyimpanan form biasa tidak menimpa upload yang berjalan bersamaan. Instance tidak bisa aktif bila registry jenis nonaktif. Menyimpan data/config, mockup flag, user pengubah, timestamp, dan audit dalam transaksi.
  - `syncAlbum()`: hanya menerima objek aktif tipe album_foto_drive; mengambil source key dari data objek, mencocokkan allowlist Drive, lalu menjalankan GoogleDriveAlbumSyncService secara manual dan memberi status/count.
  - `albumStatus()`: membaca log sinkronisasi terakhir dan jumlah foto tersedia serta public-readable untuk source/folder yang dipilih.
  - `delete()`: mengunci objek, menghitung semua referensi halaman (termasuk blok nonaktif/terhapus) dan item konten; menolak soft delete jika masih direferensikan. Jika tidak ada referensi, menonaktifkan dan soft delete serta mencatat audit dalam transaksi.
  - `restore()`: mengunci jenis objek sebagai mutex sebelum mengunci instance. Memastikan tipe masih didukung, JSON data valid, source Drive/Embed masih ada dan masih diizinkan. Status aktif hanya dapat dipulihkan jika jenis registry aktif. Mencatat audit dan transaksi.
  - `validatedObject()`: validasi jenis dan nama, melarang perubahan jenis setelah instance dibuat, memastikan jenis registry aktif (atau jenis saat ini untuk edit), lalu memvalidasi konten dan konfigurasi berdasarkan definisi tipe. Menggabungkan konfigurasi default jenis dengan konfigurasi instance.
  - `lockObjectTypeRow()`: mengambil row jenis dengan `FOR UPDATE` untuk menyerialisasi update instance dengan perubahan registry/allowlist.
  - `typeDefinitions()`: mendefinisikan struktur field konten dan config untuk CTA, Datatable, Grafik, Statistik, Kalender, Album Drive, Embed Internal, Embed HTML.
  - `validatedTypedContent()`: memvalidasi konten per tipe. Drive/Embed hanya memakai source key allowlist; path Embed Internal di-resolve melalui TrustedSourceRegistry; gambar harus berasal dari Media Library; angka harus finite; CTA destination dibatasi ke URL HTTP(S) atau root-relative aman; grafik maksimal 30 pasangan label/nilai, label dibatasi panjang, angka finite, pie tidak menerima nilai negatif dan total harus positif.
  - `isAllowedCtaDestination()`: menolak whitespace/control chars/backslash; root-relative tidak boleh protocol-relative, traversal, encoded separator/control char; absolute URL harus valid HTTP/HTTPS tanpa user/password.
  - `validatedTypedConfig()`: memvalidasi kolom Datatable maksimal 8 field allowlist tanpa duplikat; palet warna dan select allowlist; angka positif dengan batas kolom 2–6 dan tinggi 200–2000; tahun harus taxonomy aktif; checkbox dikonversi boolean.
  - Helper data `taxonomyValueExists()`, `activeYears()`, `availableImages()`, `imageFileExists()`, `objectTypes()` mengambil taxonomy/tahun/gambar/jenis yang aktif.
  - Helper penggunaan `pageUsageCount()` menghitung halaman dengan blok aktif; `pageReferenceCount()` menghitung semua halaman yang pernah mereferensikan objek termasuk blok nonaktif/terhapus; `itemUsageCount()` menghitung item konten; `pageUsageDetails()` mengelompokkan referensi per halaman menjadi aktif/nonaktif/terhapus.
- **Relasi:** Routes manager/objek; TrustedSourceRegistry; AuditLogger; GoogleDriveAlbumSyncService; tabel objek, jenis_objek, halaman, halaman_blok, item_konten, tahun, file, drive_album_sync_log, drive_album_file; view manager/objek/index dan form.
- **Catatan:** penggunaan row locks konsisten dengan aturan agar perubahan jenis/allowlist, attach, update, delete, dan restore tidak saling menyalip. Objek reusable tidak boleh dihapus selama masih punya referensi yang dipertahankan untuk kemungkinan restore. Konten dan konfigurasi tipe didefinisikan di controller ini, jadi perubahan jenis objek perlu sinkron dengan renderer, view form, migration/seed, dan tests.
- **Status:** selesai dibaca lengkap; file dibaca dalam beberapa rentang karena panjang.

### `app/Controllers/Manager/EmbedHtmlController.php`
- **Kategori:** controller manager upload Embed HTML.
- **Fungsi:** menerima file HTML untuk objek Embed HTML, memasangnya sebagai versi immutable, dan menyimpan metadata.
- **Isi aktual:** mencari objek aktif yang jenisnya embed_html; menolak bila tidak ada. File harus valid, belum dipindahkan, dan ekstensi .html. EmbedHtmlFile memasang file dari temporary upload. Metadata file_html dimasukkan ke JSON data objek. Dalam transaksi, update data objek dan AuditLogger dicatat; bila gagal, rollback dan file versi baru dihapus. Log server menyimpan exception; redirect menampilkan pesan kegagalan/sukses.
- **Relasi:** Routes manager objek embed upload, EmbedHtmlFile, AuditLogger, tabel objek/jenis_objek, EmbedHtmlAssetController untuk penyajian, view form objek.
- **Catatan:** upload file dan update metadata dipisah dari penyimpanan form objek biasa; update ObjekController mempertahankan metadata file dari row terkunci. File versi baru dibersihkan jika transaksi metadata gagal.
- **Status:** selesai dibaca lengkap.

## 21. Rekap kemajuan setelah Batch 8

| Area | Status |
|---|---|
| Peta repository | Selesai |
| Konfigurasi inti terpilih | Selesai untuk file tercatat |
| Filters / BaseController | Selesai |
| Libraries / Contracts | Selesai |
| Controller publik | Selesai |
| Manager Dashboard / Media | Selesai |
| Manager Halaman / Editor / Preview | Selesai |
| Manager Objek / Embed HTML | Selesai |
| Manager Item Konten | Belum dibaca |
| Manager Master | Belum dibaca |
| Services / Commands | Belum dibaca |
| Database / Models / Seeds | Belum dibaca |
| Views / CSS / JS | Belum dibaca |
| Tests / Scripts / CI | Belum dibaca |

**Batch berikutnya:** Manager Item Konten dan Master.


## 22. Log pembacaan aktual — Batch 9 (Manager: Item Konten dan Master)

### `app/Controllers/Manager/ItemKontenController.php`
- **Kategori:** controller manager untuk item data Datatable dan agenda Kalender.
- **Fungsi:** menyediakan CRUD, pencarian, pagination, soft delete/restore, dan validasi item sesuai konfigurasi objek induk.
- **Isi aktual per method:**
  - `index()`: tanpa object ID menampilkan objek aktif jenis datatable/kalender beserta jumlah item aktif. Dengan object ID, memuat objek valid, membaca konfigurasi, mencari item aktif/terhapus, menerapkan pencarian judul/ringkasan/isi, dan pagination. Dataset WordPress `wordpress.berita` dibuat read-only dan tidak menampilkan item lokal.
  - `create()`: hanya untuk objek aktif datatable/kalender; dataset WordPress ditolak; menghitung urutan berikutnya dan membuka form.
  - `store()`: transaksi; mengunci object type dan instance melalui lockManageableObject; validasi item; urutan baru dihitung ulang di server saat parent object terkunci; menyimpan user/timestamp dan audit.
  - `edit()`: memuat item yang cocok dengan objek; dataset WordPress read-only.
  - `update()`: mengunci objek dan item row; validasi sesuai konfigurasi objek; memperbarui item/user/timestamp dan audit dalam transaksi.
  - `delete()`: mengunci objek dan item; soft delete dan audit dalam transaksi.
  - `restore()`: mengunci objek dan item arsip; menghapus deleted_at dan audit dalam transaksi.
  - `lockManageableObject()`: mengambil kandidat object type, mengunci row jenis lalu row objek dengan urutan lock yang sama dengan ObjekController; mensyaratkan jenis dan instance aktif, tipe datatable/kalender, dan bukan dataset WordPress.
  - `isWordPressDataset()`: memeriksa konfigurasi dataset_sumber.
  - `findDatatable()`: mengambil instance aktif tipe datatable/kalender.
  - `validatedItem()` untuk Kalender: validasi judul, slug, ringkasan, isi, tautan, lokasi, tanggal/waktu, status, urutan; memastikan tanggal/waktu selesai tidak mendahului mulai; membentuk slug dan memeriksa duplikasi.
  - `validatedItem()` untuk Datatable: field input dikendalikan kolom yang disimpan di konfigurasi Objek. Hanya field judul, ringkasan, tautan, isi, tanggal, tanggal_selesai, lokasi yang dapat diisi. Profil dokumen dapat diwajibkan dari setting profil_dokumen atau kolom tautan berlabel dokumen; dokumen wajib memakai Google Drive/Docs dan tautan wajib ada sebelum publish. Tautan umum dibatasi path internal atau URL HTTPS tanpa kredensial. Tanggal selesai tidak boleh lebih awal dari tanggal mulai. Jika kolom judul tidak dipakai, judul identitas/search diturunkan dari kolom teks pertama yang terisi. Slug dibentuk dari input atau judul dan harus unik.
  - `slugify()`: lowercase, transliterasi UTF-8 ke ASCII bila memungkinkan, karakter non-alfanumerik diganti tanda hubung, lalu trim tanda hubung.
- **Relasi:** Routes item-konten; ObjekController; AuditLogger; tabel objek, jenis_objek, item_konten; view manager/item_konten/objects, index, form.
- **Catatan:** urutan lock object type → object → item konsisten untuk mencegah item dibuat ketika objek/jenis sedang dinonaktifkan atau dihapus. Dataset berita WordPress bukan sumber item yang dapat diedit lokal; artikel dikelola pada WordPress.
- **Status:** selesai dibaca lengkap.

### `app/Controllers/Manager/MasterController.php`
- **Kategori:** controller manager untuk data master, navigasi, pengguna, pengaturan, integrasi, dan activity log.
- **Fungsi:** mengelola taxonomy tahun, menu/submenu, akun, pengaturan situs, sumber integrasi, gambar artikel WordPress, sinkronisasi, dan retensi audit.
- **Isi aktual per kelompok method:**
  - Konstanta SETTINGS memetakan grup pengaturan umum, sosial, link, WordPress, SAPA, SEO, landing, dan integrasi ke daftar key Settings.
  - `index(resource)`: resource yang diizinkan tahun/menu/submenu/users/activity. Menu, submenu, users, activity hanya Super Admin. Membaca daftar sesuai resource; activity dibatasi 200 log terbaru.
  - `create/store/edit/update()`: CRUD tahun/menu/submenu/users. `canManage()` mengizinkan Super Admin semua resource yang didukung dan Operator hanya tahun. Mutasi data master mencatat AuditLogger dalam transaksi. Pengguna diarahkan ke saveUser.
  - `delete()`: user tidak boleh menghapus diri sendiri dan Super Admin terakhir tidak boleh dihapus; menggunakan Shield UserModel dan audit. Tahun tidak dapat dihapus bila dipakai item_konten. Menu delete mengunci parent, semua halaman target, lalu submenu; hanya submenu yang ikut dihapus melalui cascade diberi `deleted_with_menu=1`. Submenu delete mengunci parent menu, halaman target dinamis, lalu row submenu. Data memakai soft delete dan audit transaksi.
  - `restore()`: restore user dengan audit. Restore submenu mewajibkan parent menu dan halaman dinamis tujuan sudah aktif. Restore menu hanya memulihkan submenu yang ditandai deleted_with_menu dan halaman tujuannya masih aktif/dinamis; submenu lain tetap terhapus. Ini menjaga submenu yang sebelumnya dihapus secara mandiri agar tidak ikut hidup kembali.
  - `purgeActivity()`: Super Admin saja; menghapus log_audit lebih tua dari satu tahun dan menulis event retensi dalam transaksi yang sama sehingga kegagalan audit membatalkan purge.
  - `syncIntegration(source)`: hanya superadmin/operator; source wp atau sapa memanggil WordPressNewsSyncService/SapaStatisticsSyncService dengan trigger manual. Audit dicatat oleh service dalam transaksi snapshot; controller tidak menambah event duplikat.
  - `saveWordPressImage(postId)`: hanya superadmin/operator; menerima referensi /media/ID atau kosong, mengunci media lokal valid dan row cache artikel WordPress, menyimpan gambar lokal dan audit dalam transaksi.
  - `settings(group)`: beranda diarahkan ke Page Editor. Grup lain harus terdaftar dalam SETTINGS. Grup umum/sosial/link/seo memerlukan Super Admin; integrasi/wp/sapa/landing memiliki aturan akses lebih luas sesuai group. Membaca Settings; landing slide dinormalisasi melalui LandingHeroSlides; wp/sapa menyertakan status sync; wp menampilkan maksimal 100 cache post; beberapa grup mendapat daftar gambar lokal. Mengirim flags canEdit, canEditDriveSources, canEditEmbedSources ke view.
  - `saveSettings(group)`: beranda tidak lagi disimpan di halaman setting. Integrasi membatasi perubahan embed_internal_sources untuk Super Admin. Landing memvalidasi background dari Media Library, maksimal 8 slide, seluruh field wajib, batas panjang judul/deskripsi, URL HTTPS/path internal, autoplay 0 atau 5–20 detik, lalu menyimpan grup melalui persistSettings.
  - Validasi settings umum: logo harus gambar Media Library; favicon harus PNG Media Library; WordPress origin dibatasi ke HTTPS domain matsafour.mtsn4jombang.sch.id tanpa port/path tambahan; SAPA harus endpoint HTTPS Google Apps Script; Open Graph boleh URL HTTP(S) atau gambar Media Library; URL link harus URL HTTP/HTTPS atau path lokal; sumber Drive/Embed harus lolos TrustedSourceRegistry dan format baris harus valid; TTL/timeout/jumlah berita dibatasi rentang numerik.
  - `persistSettings()`: memakai MySQL named lock `ppid_settings_writer` untuk serialisasi penulis Settings; memulai transaksi; mengunci jenis objek Drive/Embed sebelum mengubah allowlist dan menolak perubahan target yang masih direferensikan; mengunci file media yang ditetapkan sebagai logo/favicon/hero/OG; menghapus duplikat legacy key Settings dengan mempertahankan row terbaru; memanggil Settings setMany dan AuditLogger; commit/rollback; selalu mencoba melepas named lock.
  - `referencedIntegrationSourceChanges()`: membandingkan allowlist saat ini dengan usulan untuk source key yang masih direferensikan objek (termasuk objek soft-deleted); perubahan label tidak dianggap perubahan target, tetapi penghapusan/pengalihan folder Drive atau origin/prefix Embed ditolak.
  - `formatSourceImpact()`: menyusun nama objek terdampak, maksimal lima nama per key.
  - `saveUser()`: validasi email, username, group superadmin/operator, password minimal 12 karakter untuk akun baru/perubahan password; mencegah Super Admin menurunkan akses sendiri atau menghapus/menurunkan Super Admin terakhir; membuat/memperbarui Shield user, mengaktifkan akun baru, syncGroups, audit dalam transaksi.
  - `validatedData()`: tahun 1991–2199 dan flag aktif; menu nama/urutan/aktif dengan halaman target dinamis atau landing; submenu wajib menu induk dan halaman dinamis.
  - `lockNavigationReferences()`: lock parent menu untuk submenu lalu lock halaman tujuan; menu boleh menunjuk dinamis/landing, submenu hanya dinamis.
  - `pageReferenceExists()` / `menuReferenceExists()`: memastikan referensi ada dan belum soft-deleted.
  - `lockActiveSuperAdminIds()`: mengunci seluruh akun Super Admin aktif agar perubahan role/delete tidak membuat dua request sama-sama menghapus Super Admin terakhir. `countSuperAdmins()` menghitung akun aktif dan tidak terhapus.
  - `isAllowedSettingUrl()`: menolak nilai kosong/control chars/backslash; path lokal tidak boleh protocol-relative; URL eksternal harus HTTP/HTTPS tanpa user/password.
  - `table()`, `canManage()`, `isSuperAdmin()`, `forbidden()`: pemetaan resource ke tabel, otorisasi resource, pengecekan group, dan respons 403.
- **Relasi:** Routes manager/master dan settings; UserModel/Shield; Settings; AuditLogger; TrustedSourceRegistry; LandingHeroSlides; WordPressNewsSyncService/SapaStatisticsSyncService; tabel tahun, menu, sub_menu, halaman, item_konten, users/auth_groups_users, log_audit, settings, file, wp_cache_post, jenis_objek, objek; views manager/master/index, form, settings.
- **Catatan:** controller ini memuat banyak domain. Otorisasi dicek di method, bukan hanya tampilan. Lock order untuk navigasi, Super Admin, media, allowlist integrasi, dan Settings dibuat eksplisit untuk mengurangi race condition. Integrasi Drive dan Embed mempertahankan target sumber yang sudah direferensikan.
- **Status:** selesai dibaca lengkap.

## 23. Rekap kemajuan setelah Batch 9

| Area | Status |
|---|---|
| Peta repository | Selesai |
| Konfigurasi inti terpilih | Selesai untuk file tercatat |
| Filters / BaseController | Selesai |
| Libraries / Contracts | Selesai |
| Controller publik | Selesai |
| Manager Dashboard / Media | Selesai |
| Manager Halaman / Editor / Preview | Selesai |
| Manager Objek / Embed HTML | Selesai |
| Manager Item Konten | Selesai |
| Manager Master | Selesai |
| Services / Commands | Belum dibaca |
| Database / Models / Seeds | Belum dibaca |
| Views / CSS / JS | Belum dibaca |
| Tests / Scripts / CI | Belum dibaca |

**Batch berikutnya:** Services. Mulai dari PageBlockService dan PageRendererService karena keduanya menjadi pusat alur konten halaman.


## 24. Log pembacaan aktual — Batch 10 (Services: PageBlockService dan PageRendererService)

### `app/Services/PageBlockService.php`
- **Kategori:** service inti CMS / Page Editor.
- **Fungsi:** membuat halaman dan mengelola blok teks kaya/objek, urutan, status, soft delete/restore, sanitasi HTML, dan relasi media inline.
- **Isi aktual per kelompok method:**
  - Konstruktor menerima BaseConnection opsional atau memakai db_connect.
  - `createPage()`: hanya menerima rezim dinamis/landing; dalam satu transaksi membuat row halaman, membuat satu blok Teks Kaya native awal dengan urutan 1, mencatat audit halaman, lalu commit/rollback.
  - `listForPage()`: memastikan halaman aktif, mengambil blok beserta nama objek dan jenis objek, urut urutan/id; dapat menyertakan blok terhapus.
  - `createRichText()`: sanitasi HTML, ekstrak ID media inline, transaksi dan lock halaman, lock seluruh file media yang direferensikan, membuat blok teks kaya dan junction halaman_blok_media.
  - `updateRichText()`: sanitasi dan ekstrak media, lock halaman dan blok teks kaya, lock file media, update konten, mengganti seluruh junction media dengan referensi baru, transaksi commit/rollback.
  - `attachObject()`: validasi override JSON, lock halaman, kandidat objek, jenis objek, lalu instance objek; hanya objek dan jenis aktif yang termasuk allowlist tipe CMS dapat dipasang. Membuat blok objek dengan urutan berikutnya.
  - `reorder()`: memastikan ID yang dikirim unik dan tepat sama dengan semua ID blok aktif milik halaman; menulis ulang urutan mulai 1 dalam transaksi.
  - `setActive()` dan `softDelete()`: memperbarui blok milik halaman; soft delete juga menonaktifkan blok.
  - `restore()`: lock halaman; untuk blok objek lock jenis lalu objek dan pastikan masih aktif/diizinkan; lock blok arsip; untuk rich text lock ulang media inline; mengembalikan deleted_at null dan aktif 1.
  - `lockEditablePage()` / `assertEditablePage()`: memverifikasi halaman belum soft-deleted; versi lock memakai SELECT FOR UPDATE.
  - `nextOrder()`: mengambil urutan maksimum blok aktif dan menambah satu.
  - `updateOwnedBlock()`: memastikan blok milik halaman sebelum update dan secara default tidak menerima blok terhapus.
  - `sanitizeRichTextForOutput()`: membuka sanitasi pada batas render agar data legacy/bypass editor juga disaring.
  - `sanitizeRichText()`: HTMLPurifier allowlist elemen teks, heading, list, quote, link, tabel, figure, figcaption, dan img dengan atribut terbatas; skema URI http/https/mailto; menambahkan definisi HTML5 figure/figcaption bila tersedia.
  - `normalizeInlineImages()`: bila DOMDocument tidak tersedia, menghapus seluruh tag img. Jika tersedia, parse fragment dalam container; membatasi alignment dan class indent; link hanya http/https/mailto/root-relative aman/anchor; gambar harus mengacu ke row Media Library lokal aktif dengan MIME gambar yang diizinkan. Src dinormalisasi ke endpoint /media/{id}; width dibatasi dan height/style/handler berbahaya dibuang; figure class dibatasi ke alignment/wrap/shape yang didukung.
  - `lockInlineMediaFiles()`: mengunci semua media ID unik secara urut dan memastikan seluruhnya lokal, aktif, memiliki path, dan MIME valid; jika ada yang hilang, penyimpanan dibatalkan.
  - `inlineMediaIds()`: mengambil ID media dari URL /media/{id} yang muncul pada HTML; mempertahankan satu entry per kemunculan agar junction dapat mencerminkan penggunaan berulang.
- **Relasi:** HalamanController, halaman, halaman_blok, halaman_blok_media, file, objek, jenis_objek, AuditLogger, HTMLPurifier, MediaController.
- **Catatan:** `halaman_blok` adalah model penempatan tunggal; objek reusable dipasang sebagai referensi. Native Rich Text dan referensi media dikelola bersama dalam transaksi. Sanitasi terjadi saat penyimpanan dan sekali lagi saat render.
- **Status:** selesai dibaca lengkap.

### `app/Services/PageRendererService.php`
- **Kategori:** service inti renderer halaman publik/preview.
- **Fungsi:** mengambil halaman, menyusun blok publik, menggabungkan data integrasi, membangun navigasi, dan merender layout.
- **Isi aktual per kelompok method:**
  - Konstruktor menerima koneksi database opsional atau db_connect.
  - `findPublishedBySlug()`: hanya mengambil halaman rezim dinamis berstatus publish dan belum terhapus.
  - `findLandingPage()`: mengutamakan row canonical slug beranda rezim landing yang belum terhapus meski draft/seed-owned; fallback hanya ke landing lain yang publish, non-mockup, dan belum terhapus.
  - `findPreviewPage()`: mengambil halaman belum terhapus berdasarkan ID tanpa mensyaratkan publish.
  - `blocksForPage()`: mengambil blok aktif dan belum terhapus sesuai urutan. Teks Kaya disanitasi ulang melalui PageBlockService. Untuk blok objek, hanya tipe allowlist aktif dan instance aktif yang dimuat; pada mode publik objek mockup dikecualikan kecuali CTA. Data/config JSON di-decode dan override blok digabungkan ke konfigurasi objek.
  - Album Drive: membaca source key allowlist, status sync terakhir/berhasil, dan maksimal 100 foto yang available/public_readable. URL thumbnail dan web view harus lolos safeDriveUrl.
  - Embed HTML: memeriksa paket file melalui EmbedHtmlFile, checksum 64 hex, membentuk URL endpoint embed-html dengan versi checksum, serta membatasi tinggi 200–2000.
  - Embed Internal: URL di-resolve melalui TrustedSourceRegistry, tinggi dibatasi 200–2000, dan origin HTTPS dikumpulkan untuk kebijakan frame.
  - Statistik: dataset SAPA overview/metric diambil dari IntegrationDatasetService. Jika kode dataset dipilih, snapshot integrasi menjadi authoritative; nilai manual stale tidak ditampilkan saat dataset tidak tersedia.
  - Kalender: mengambil item publish dan belum terhapus, diurut tanggal dan waktu mulai.
  - Datatable: konfigurasi menentukan kolom, pencarian, page size, sumber dataset, sort key/direction. Dataset WordPress mengambil IntegrationDatasetService, pencarian judul/ringkasan, pagination; dataset lokal mengambil item publish, join file metadata, pencarian hanya kolom relevan, sort yang diizinkan dan pagination. Query key/page key unik per object ID.
  - `safeDriveUrl()`: hanya URL HTTPS dari host drive.google.com, lh3.googleusercontent.com, atau drive.usercontent.google.com; menolak kredensial, port, fragment, host lain.
  - `navigation()`: mengambil menu aktif sesuai urutan; menu yang menunjuk halaman hanya ditampilkan bila target publish dan belum terhapus; menu tanpa halaman tetap bisa tampil sebagai label bila punya submenu publish; submenu hanya yang aktif, belum terhapus, dan target halaman publish.
  - `renderPage()`: mengambil blok; pada publik menyaring placeholder/simulasi yang ditandai, menyembunyikan objek mockup/galeri tertentu dari Landing, menghapus blok teks kosong/duplikat, menghindari CTA duplikat, mengelola CTA Program Madrasah hanya jika halaman program canonical publish non-mockup tersedia, dan menghapus heading statistik bila tidak ada nilai statistik madrasah terverifikasi. Untuk Landing, statistik SAPA overview pertama dipindah ke panel Hero; background hanya menerima referensi /media/ID; slides dinormalisasi melalui LandingHeroSlides. Kontak Landing dirender dari settings alamat/email/telepon. Preview mempertahankan blok mockup/placeholder untuk pemeriksaan editor. Halaman publik dirender ke public/page lalu public/layout dengan navigation, template, preview flag, dan origin embed.
- **Relasi:** Home, PublicPageController, PagePreviewController; PageBlockService; IntegrationDatasetService; TrustedSourceRegistry; EmbedHtmlFile; LandingHeroSlides; tabel halaman, halaman_blok, objek, jenis_objek, item_konten, file, menu, sub_menu, Drive album; view public/page, public/layout, public/landing_hero, public/landing_contact.
- **Catatan:** renderer adalah pusat aturan publik vs preview. Ia sengaja menyaring data placeholder dan mockup untuk publik, tetapi preview tetap memberi operator gambaran penuh. Perubahan renderer harus diuji terhadap semua tipe objek, Landing, SEO/navigation, dataset integrasi, dan preview.
- **Status:** selesai dibaca lengkap.

## 25. Rekap kemajuan setelah Batch 10

| Area | Status |
|---|---|
| Peta repository | Selesai |
| Konfigurasi inti terpilih | Selesai untuk file tercatat |
| Filters / BaseController | Selesai |
| Libraries / Contracts | Selesai |
| Controller publik | Selesai |
| Manager Dashboard / Media | Selesai |
| Manager Halaman / Editor / Preview | Selesai |
| Manager Objek / Embed HTML | Selesai |
| Manager Item Konten / Master | Selesai |
| Services: PageBlockService / PageRendererService | Selesai |
| Services integrasi | Belum dibaca |
| Commands | Belum dibaca |
| Database / Models / Seeds | Belum dibaca |
| Views / CSS / JS | Belum dibaca |
| Tests / Scripts / CI | Belum dibaca |

**Batch berikutnya:** IntegrationDatasetService, kemudian service integrasi SAPA, WordPress, dan Google Drive.


## 26. Log pembacaan aktual — Batch 11 (Services: Dataset, WordPress, SAPA, Google Drive)

### `app/Services/IntegrationDatasetService.php`
- **Kategori:** service read-only dataset integrasi.
- **Fungsi:** menyediakan snapshot SAPA dan berita WordPress dalam bentuk terstruktur untuk renderer/controller publik.
- **Isi aktual:** memetakan kode statistik SAPA ke kode metrik internal; `sapaMetric()` mengambil metrik aktif dan metadata sinkronisasi. `sapaOverview()` menyusun total ulasan, rata-rata, distribusi bintang 1–5, per layanan dari key sumber perLayanan, mengurut layanan berdasarkan rating/jumlah, menghitung total layanan valid, membatasi daftar publik menjadi lima, mengambil lima ulasan terbaru, dan mengembalikan metadata serta available flag. `sapaRecentReviews()` membaca tabel opsional sapa_ulasan dengan limit 1–20. `wordpressNews()` mengambil cache post, memvalidasi URL domain Matsafour, menyusun judul/ringkasan/tanggal/tautan/gambar, dan mengembalikan schema fields serta metadata. `syncMetadata()` menyajikan status attempt terakhir, sukses terakhir, dan stale berdasarkan TTL setting. `safeLocalImagePath()` hanya menerima /media/ID yang menunjuk media lokal aktif ber-MIME gambar dan mengubahnya ke endpoint media tervalidasi. `safeMatsafourUrl()` hanya menerima HTTPS host Matsafour tanpa kredensial/port/fragment.
- **Relasi:** PageRendererService, PublicWordPressNewsController, tabel sapa_metrik, sapa_ulasan, sapa_log_sinkron, wp_cache_post, wp_log_sinkron, file, Settings.
- **Catatan:** service ini read-only; snapshot dataset dipersiapkan oleh sync services. Public SAPA service ranking memang menampilkan lima layanan tertinggi, sambil menyimpan jumlah layanan valid total.
- **Status:** selesai dibaca lengkap.

### `app/Services/WordPressNewsSyncService.php`
- **Kategori:** service integrasi WordPress Matsafour.
- **Fungsi:** mengambil, memvalidasi, menormalisasi, dan memublikasikan snapshot berita WordPress ke cache lokal.
- **Isi aktual:** membaca base URL/timeout/jumlah post dari Settings dengan default Matsafour; memakai MySQL named lock agar sinkronisasi tidak overlap; base URL dan redirect dibatasi ke HTTPS domain Matsafour. Mengambil WP REST API posts dengan featured media/content. Memastikan response HTTP sukses dan JSON top-level list; setiap artikel harus memenuhi bentuk field, ID unik, URL HTTPS host tepat, judul nonkosong, lalu normalisasi judul/ringkasan/tanggal/gambar. Snapshot nonkosong yang mengandung artikel invalid atau duplikat ditolak agar cache lama tidak dihapus parsial. Setelah lolos validasi, transaksi menghapus cache post yang tidak lagi dikembalikan, upsert post baru, mempertahankan gambar lokal override, menulis sync log sukses dan AuditLogger secara atomik. Kegagalan rollback, menulis sync log gagal (best effort), log warning, dan mengembalikan success false. Named lock dilepas pada finally. Method pendukung memvalidasi bentuk artikel, ID unik, list JSON, mempertahankan image override, mengambil cache post, memilih featured image atau gambar inline konten, memvalidasi URL media Matsafour, membatasi redirect/base URL, dan membersihkan HTML ke plain text.
- **Relasi:** MasterController syncIntegration/saveWordPressImage; IntegrationDatasetService; tabel wp_cache_post, wp_log_sinkron; Settings; AuditLogger; CURLRequest/WordPress REST API.
- **Catatan:** cache diperlakukan sebagai snapshot publik terkini, bukan arsip append-only. Kegagalan validasi tidak menghapus snapshot terakhir yang berhasil. Override gambar lokal bertahan saat sinkronisasi metadata remote.
- **Status:** selesai dibaca lengkap.

### `app/Services/SapaStatisticsSyncService.php`
- **Kategori:** service integrasi SAPA.
- **Fungsi:** mengambil data agregat dan ulasan SAPA dari Google Apps Script, memvalidasi kontrak, dan memperbarui snapshot lokal.
- **Isi aktual:** membaca endpoint/timeout dari Settings; named lock mencegah sync bersamaan. Endpoint wajib HTTPS script.google.com/macros/s/.../exec. Mengirim POST action ulasanPublik; redirect 301/302/303/307/308 ditangani eksplisit hanya ke script.googleusercontent.com/macros/echo dan diikuti GET, bukan replay POST. Response harus 2xx dan JSON object dengan terbaru sebagai list. normalizePayload memvalidasi success, total, rata-rata 0–5, distribusi lima bintang, per layanan, konsistensi total distribusi dan total jumlah per layanan. Membentuk metrik agregat dan metrik per layanan dengan key hash stabil. Maksimal 20 ulasan terbaru divalidasi nama/layanan/bintang/urut/waktu/komentar dan dibersihkan dari tag. Transaksi menonaktifkan metrik per layanan lama, upsert metrik, mengganti snapshot ulasan bila tabel ada, menulis log sukses, setting last-sync, dan AuditLogger dalam satu transaksi. Kegagalan rollback, mencatat log gagal best effort dan warning; lock dilepas di finally. `cachedMetrics()` menyediakan metrik aktif yang ditampilkan di beranda. `assertDatabaseWrite()` mengangkat error driver untuk operasi tulis tertentu.
- **Relasi:** MasterController syncIntegration, IntegrationDatasetService, PageRendererService, tabel sapa_metrik, sapa_ulasan, sapa_log_sinkron, Settings, AuditLogger, Google Apps Script.
- **Catatan:** validasi total ulasan terhadap distribusi bintang dan jumlah per layanan mencegah snapshot tidak konsisten dipublikasikan. Tabel ulasan bersifat optional untuk kompatibilitas database lama, sedangkan metrik agregat utama tetap menjadi snapshot primer.
- **Status:** selesai dibaca lengkap.

### `app/Services/GoogleDriveApiClient.php`
- **Kategori:** adapter read-only Google Drive API v3.
- **Fungsi:** mengambil metadata gambar folder Drive dan memeriksa izin publik tanpa memutuskan sendiri kebijakan tampilan.
- **Isi aktual:** menerima DriveAccessTokenProviderInterface dan transport Closure opsional; default transport memakai curlrequest GET tanpa follow redirects. `listImageFiles()` validasi folder ID dan page token, meminta file image dari folder tertentu dengan shared drive support, validasi bentuk metadata, allowlist MIME jpeg/png/gif/webp/avif, normalisasi nama/tanggal/ukuran/deskripsi, dan URL Drive/thumbnail aman. `isPubliclyReadable()` membaca seluruh halaman permission dan hanya menerima permission type anyone + role reader; mendeteksi token pagination berulang dan membatasi halaman. Internal get() menambahkan bearer token, timeout, menolak token invalid, status non-2xx, JSON malformed, dan payload bukan object. Helper normalisasi tanggal/ukuran dan safeGoogleDriveUrl membatasi host HTTPS Google yang diizinkan.
- **Relasi:** DriveAccessTokenProviderInterface, GoogleServiceAccountTokenProvider, GoogleDriveAlbumSyncService, Google Drive API v3.
- **Catatan:** pemisahan adapter dan policy sinkronisasi membuat client hanya mengumpulkan metadata/permission; keputusan publik ditangani service album. Redirect transport tidak diikuti otomatis.
- **Status:** selesai dibaca lengkap.

### `app/Services/GoogleServiceAccountTokenProvider.php`
- **Kategori:** penyedia OAuth 2.0 service-account.
- **Fungsi:** menghasilkan bearer token sementara untuk akses Drive read-only.
- **Isi aktual:** credentials path berasal dari argumen atau environment PPID_GOOGLE_DRIVE_SERVICE_ACCOUNT_FILE; transport dapat diinjeksi. Token cache in-memory hingga mendekati expiry. Membaca JSON service account dari file eksternal yang harus readable dan berada di luar repository, ukuran maksimal 64 KB, memvalidasi type/client_email/private_key/token_uri. Membuat JWT RS256 dengan scope drive.readonly, menandatangani private key OpenSSL, meminta token ke oauth2.googleapis.com/token dengan JWT bearer grant, memvalidasi access_token/token_type bearer/expires_in 60–3600 detik, lalu cache token hingga expiry minus 60 detik. Error dibungkus RuntimeException tanpa menyimpan credential ke repository.
- **Relasi:** DriveAccessTokenProviderInterface, GoogleDriveApiClient, environment runtime, OpenSSL, Google OAuth token endpoint.
- **Catatan:** credential JSON wajib disimpan di luar repository; jangan pernah mencatat private key/token ke log atau dokumen.
- **Status:** selesai dibaca lengkap.

### `app/Services/GoogleDriveAlbumSyncService.php`
- **Kategori:** service sinkronisasi album Drive.
- **Fungsi:** memublikasikan snapshot metadata folder Drive tepercaya ke tabel lokal.
- **Isi aktual:** validasi source key dan folder ID; named lock per source mencegah sync overlap. Semua halaman daftar file dibaca sebelum transaksi; token pagination berulang/berlebihan ditolak. Memeriksa permission tiap file melalui GoogleDriveApiClient. Dalam transaksi, mengunci jenis objek album_foto_drive dan membaca allowlist Settings terbaru; snapshot ditolak jika source key/folder ID berubah selama sync. Upsert metadata file dan status public_readable, menandai file yang tidak lagi ada sebagai available=0, menulis log sukses dan AuditLogger atomik. Kegagalan rollback, mencatat log gagal best effort, dan melepas lock pada finally.
- **Relasi:** GoogleDriveApiClient, GoogleServiceAccountTokenProvider, TrustedSourceRegistry, MasterController/ObjekController, tabel drive_album_file, drive_album_sync_log, settings, jenis_objek, AuditLogger.
- **Catatan:** semua remote read selesai sebelum transaksi database dibuka, sehingga snapshot API parsial/gagal tidak menandai cache lama sebagai hilang. Hanya anyone-reader yang dianggap dapat ditampilkan publik.
- **Status:** selesai dibaca lengkap.

## 27. Rekap kemajuan setelah Batch 11

| Area | Status |
|---|---|
| Peta repository | Selesai |
| Konfigurasi inti terpilih | Selesai untuk file tercatat |
| Filters / BaseController | Selesai |
| Libraries / Contracts | Selesai |
| Semua Controller | Selesai |
| Services inti halaman | Selesai |
| Services dataset dan integrasi | Selesai untuk 5 service yang tercatat |
| Services Google Drive | Selesai |
| Commands | Belum dibaca |
| Database / Models / Seeds | Belum dibaca |
| Views / CSS / JS | Belum dibaca |
| Tests / Scripts / CI | Belum dibaca |

**Batch berikutnya:** Commands (DriveAlbumSync, SapaSync, WordPressSync), lalu file Database migration/seeder.


## 28. Log pembacaan aktual — Batch 12 (Commands)

### `app/Commands/DriveAlbumSync.php`
- **Kategori:** Spark command aplikasi.
- **Fungsi:** sinkronisasi terjadwal seluruh folder Album Drive yang terdaftar tepercaya.
- **Isi aktual:** nama command `drive:sync-albums`; mengambil daftar TrustedSourceRegistry driveSources. Jika kosong, memberi pesan dan exit success. Untuk setiap source memanggil GoogleDriveAlbumSyncService dengan trigger otomatis, menampilkan jumlah foto atau error. Jika satu atau lebih gagal, exit error dan menyatakan snapshot sumber gagal dipertahankan; jika semua berhasil, total metadata foto ditampilkan.
- **Relasi:** TrustedSourceRegistry, GoogleDriveAlbumSyncService, settings allowlist, Drive sync logs.
- **Status:** selesai dibaca lengkap.

### `app/Commands/SapaSync.php`
- **Kategori:** Spark command aplikasi.
- **Fungsi:** menjalankan sinkronisasi SAPA sesuai jadwal/TTL atau secara paksa.
- **Isi aktual:** nama command `sapa:sync`; opsi --force. Tanpa force, berhenti sukses bila jadwal otomatis nonaktif. TTL dibatasi 0–86400; jika TTL positif dan sukses terakhir masih fresh, sinkronisasi dilewati. Jika perlu, memanggil SapaStatisticsSyncService dengan trigger manual saat force, otomatis selain itu; gagal menghasilkan EXIT_ERROR, sukses menampilkan jumlah metrik dan waktu sinkronisasi.
- **Relasi:** Settings Ppid.sapa_jadwal_aktif/sapa_ttl, sapa_log_sinkron, SapaStatisticsSyncService.
- **Status:** selesai dibaca lengkap.

### `app/Commands/WordPressSync.php`
- **Kategori:** Spark command aplikasi.
- **Fungsi:** sinkronisasi cache berita WordPress berdasarkan TTL atau force.
- **Isi aktual:** nama command `wordpress:sync`; opsi --force. Membaca wp_ttl dan nilai maksimum diambil_pada dari wp_cache_post; bila belum force dan cache masih fresh, proses dilewati. Jika perlu memanggil WordPressNewsSyncService dengan trigger manual/otomatis; gagal EXIT_ERROR, sukses menampilkan jumlah artikel dan waktu sinkronisasi.
- **Relasi:** Settings Ppid.wp_ttl, wp_cache_post, WordPressNewsSyncService.
- **Catatan:** pengecekan TTL WordPress berbasis waktu data cache terakhir, sedangkan SAPA memakai log sukses sinkronisasi.
- **Status:** selesai dibaca lengkap.

## 29. Rekap kemajuan setelah Batch 12

| Area | Status |
|---|---|
| Peta repository | Selesai |
| Konfigurasi inti terpilih | Selesai untuk file tercatat |
| Filters / BaseController | Selesai |
| Libraries / Contracts | Selesai |
| Semua Controller | Selesai |
| Semua Services | Selesai |
| Commands | Selesai |
| Database migration / seeds | Belum dibaca |
| Models / Helpers / ThirdParty | Belum dibaca |
| Views / CSS / JS | Belum dibaca |
| Tests / Scripts / CI | Belum dibaca |

**Batch berikutnya:** database migration dan seeder, lalu Models/Helpers. 


## 30. Log pembacaan aktual — Batch 13 (Database Seeders)

### `app/Database/Seeds/DatabaseSeeder.php`
- **Kategori:** orchestrator seeder CI4.
- **Fungsi:** menjalankan seeder aplikasi dalam urutan dependency.
- **Isi aktual:** memanggil PpidRegistrySeeder, PpidEmbedHtmlObjectsSeeder, PpidTaxonomySeeder, PpidAdminSeeder, PpidSettingsSeeder, PpidOfficialChannelsSeeder, PpidOrganizationSeeder, PpidPagesSeeder, lalu PpidNavigationSeeder.
- **Relasi:** seluruh seeder PPID.
- **Catatan:** urutan registry sebelum migrasi tipe objek, halaman sebelum navigasi.
- **Status:** selesai dibaca lengkap.

### `app/Database/Seeds/PpidRegistrySeeder.php`
- **Kategori:** seeder registry jenis objek.
- **Fungsi:** memastikan registry jenis objek aktif sesuai kontrak CMS.
- **Isi aktual:** mendefinisikan CTA, Datatable, Grafik, Statistik, Kalender, Album Foto Google Drive, Embed Internal, Embed HTML beserta nama, skema field, konfigurasi default, dan flag kontainer. Menonaktifkan jenis di luar allowlist aktif tanpa menghapus registry historis/instance/FK. Upsert per kode; data lama jenis yang tidak aktif tetap tersimpan.
- **Relasi:** tabel jenis_objek, ObjekController typeDefinitions, PageRendererService, object views.
- **Catatan:** Rich Text dan gambar inline bukan jenis objek Library; keduanya native Page Editor.
- **Status:** selesai dibaca lengkap.

### `app/Database/Seeds/PpidTaxonomySeeder.php`
- **Kategori:** seeder taxonomy legacy.
- **Fungsi:** mempertahankan entry seeder tanpa menambahkan taxonomy rekaan.
- **Isi aktual:** sengaja tidak membuat kategori/tahun. Komentar menyebut taxonomy klasifikasi lama dipensiunkan; tahun kalender/dokumen dikelola operator melalui tabel tahun.
- **Relasi:** DatabaseSeeder, MasterController resource tahun.
- **Catatan:** tidak mengarang data tahun.
- **Status:** selesai dibaca lengkap.

### `app/Database/Seeds/PpidAdminSeeder.php`
- **Kategori:** seeder akun awal.
- **Fungsi:** membuat Super Admin pertama dari environment.
- **Isi aktual:** membaca PPID_SUPERADMIN_EMAIL, PPID_SUPERADMIN_PASSWORD, PPID_SUPERADMIN_USERNAME. Bila email/password kosong, mencatat warning dan berhenti. Mencari user berdasarkan email; bila belum ada membuat akun Shield aktif. Jika akun tersedia, memastikan group superadmin. Tidak menimpa password/username akun yang sudah ditemukan.
- **Relasi:** Shield UserModel/User entity, environment .env, auth groups.
- **Catatan:** kredensial tidak ditanam dalam source; seeder tidak membuat password default.
- **Status:** selesai dibaca lengkap.

### `app/Database/Seeds/PpidSettingsSeeder.php`
- **Kategori:** seeder default Settings.
- **Fungsi:** mengisi nilai awal setting PPID yang belum ada.
- **Isi aktual:** daftar default identitas situs/madrasah, kontak, logo/favicon kosong, footer, sosial, tautan layanan, disclaimer, WordPress, SAPA, Drive/Embed allowlist kosong, pencarian, SEO, Hero, audit retention, sitemap TTL. Setiap key hanya diisi bila Settings get bernilai null; nilai operator yang sudah tersimpan tidak ditimpa.
- **Relasi:** Settings Ppid.*, MasterController settings/saveSettings, PageRendererService, integration services.
- **Catatan:** daftar default berisi sejumlah nilai identitas/kontak awal; perlu diperlakukan sebagai data konfigurasi yang perlu verifikasi pemilik, bukan sebagai konten yang selalu di-reset.
- **Status:** selesai dibaca lengkap.

### `app/Database/Seeds/PpidEmbedHtmlObjectsSeeder.php`
- **Kategori:** seeder perbaikan tipe objek legacy.
- **Fungsi:** memindahkan tiga instance Embed Internal legacy tertentu ke jenis Embed HTML.
- **Isi aktual:** mensyaratkan registry embed_html sudah ada; hanya memeriksa ID objek 74, 75, 76 dan hanya mengubah jenis bila saat ini embed_internal. Mempertahankan ID, nama, JSON data, status aktif/mockup, timestamp selain updated_at, dan semua referensi halaman_blok.
- **Relasi:** PpidRegistrySeeder, tabel objek, jenis_objek, halaman_blok.
- **Catatan:** operasi sangat spesifik berdasarkan ID historis; tidak melakukan migrasi massal.
- **Status:** selesai dibaca lengkap.

### `app/Database/Seeds/PpidOfficialChannelsSeeder.php`
- **Kategori:** seeder default kanal resmi.
- **Fungsi:** mengisi kanal resmi/tautan layanan bila setting kosong.
- **Isi aktual:** daftar website resmi, Instagram, TikTok, Facebook, YouTube, WhatsApp, email, telepon, SAPA dan tautan layanan. Hanya mengisi key bila null atau string kosong; nilai nonkosong yang dikelola di CMS dipertahankan.
- **Relasi:** Settings Ppid.*, MasterController settings.
- **Catatan:** seeder ini menggunakan nilai literal yang perlu dikonfirmasi sebagai kanal resmi; ia tidak menimpa nilai nonkosong.
- **Status:** selesai dibaca lengkap.

### `app/Database/Seeds/PpidOrganizationSeeder.php`
- **Kategori:** seeder struktur organisasi.
- **Fungsi:** tidak membuat data struktur organisasi bawaan.
- **Isi aktual:** sengaja kosong; komentar menjelaskan data organisasi lama ditandai mockup dan nama/hierarki/visibilitas harus diberikan atau dikonfirmasi pemilik.
- **Relasi:** tabel struktur_organisasi, Master CMS.
- **Catatan:** mencegah nama/jabatan organisasi resmi direka.
- **Status:** selesai dibaca lengkap.

### `app/Database/Seeds/PpidNavigationSeeder.php`
- **Kategori:** seeder navigasi default.
- **Fungsi:** memasang menu dan submenu default tanpa menimpa perubahan operator.
- **Isi aktual:** mendefinisikan menu Beranda, Tentang Kami, PPID, Layanan, Info Publikasi, Program Madrasah, Kontak dan daftar submenu/kode/label. Dalam transaksi, mencari halaman berdasarkan kode untuk target menu; mencari menu/submenu berdasarkan stable code termasuk row soft-deleted. Row terhapus sengaja dilewati; row aktif yang sudah ada tidak diubah. Hanya record yang belum ada yang dibuat dengan label/urutan/halaman awal. Jika halaman target belum tersedia, melempar exception. Transaksi rollback saat gagal.
- **Relasi:** PpidPagesSeeder, tabel halaman/menu/sub_menu.
- **Catatan:** idempotent dan tidak menghidupkan ulang menu/submenu yang sengaja dihapus operator.
- **Status:** selesai dibaca lengkap.

### `app/Database/Seeds/PpidPagesSeeder.php`
- **Kategori:** seeder struktur halaman dan objek integrasi landing.
- **Fungsi:** memasang kerangka halaman starter kosong dan dua objek integrasi landing.
- **Isi aktual:** mendefinisikan kode, judul, slug, rezim, ringkasan untuk Beranda dan halaman-halaman Tentang Kami, PPID, Layanan, Info Publikasi, Program Madrasah, Kontak. Dalam transaksi, mencari halaman aktif berdasarkan slug; bila sudah ada, row dianggap authoritative dan metadata/konten tidak ditimpa. Bila belum ada, membuat halaman draft dengan is_mockup 1, metadata SEO dasar dan robots noindex,nofollow. Tidak membuat naskah demo, item tabel, metrik palsu, atau CTA placeholder.
  - `seedLandingNews()`: memastikan registry Datatable aktif; membuat atau memperbarui objek bernama SEED:1:Beranda — Kabar Terbaru WordPress menjadi dataset wordpress.berita, tampilan kartu, maksimal enam baris, lalu memasang ke Beranda bila belum ada referensi. Referensi yang sudah ada termasuk soft-deleted dipertahankan.
  - `seedLandingSapa()`: memastikan registry Statistik aktif; membuat/memperbarui objek SAPA overview dan memasang ke Beranda bila belum ada referensi.
  - `attachSeedObject()`: tidak menimpa penempatan existing, termasuk order/status/override/deleted state.
- **Relasi:** DatabaseSeeder, PpidRegistrySeeder, PageBlockService, PageRendererService, tabel halaman, objek, jenis_objek, halaman_blok, WordPress/SAPA integration.
- **Catatan:** seed halaman bersifat struktur awal; tidak boleh menghapus atau menimpa konten editorial operator. Konten publik placeholder ditangani renderer, bukan dibuat ulang oleh seeder.
- **Status:** selesai dibaca lengkap.

### Placeholder seeder
- `app/Database/Seeds/.gitkeep`: placeholder agar folder Seeds tetap terlacak Git; selesai diperiksa.
- `app/Database/Migrations/.gitkeep`: placeholder folder migration; selesai diperiksa. Tidak ada migration aplikasi di folder ini pada tree yang diperiksa.
- `app/Models/.gitkeep`, `app/Helpers/.gitkeep`, `app/ThirdParty/.gitkeep`: placeholder folder, tidak memuat kode aplikasi; selesai diperiksa.

## 31. Rekap kemajuan setelah Batch 13

| Area | Status |
|---|---|
| Peta repository | Selesai |
| Konfigurasi inti terpilih | Selesai untuk file tercatat |
| Filters / BaseController | Selesai |
| Libraries / Contracts | Selesai |
| Semua Controller | Selesai |
| Semua Services | Selesai |
| Commands | Selesai |
| Database Seeds | Selesai |
| Database Migrations | Tidak ada implementasi; hanya .gitkeep |
| Models / Helpers / ThirdParty | Tidak ada implementasi; hanya .gitkeep |
| Views / CSS / JS | Belum dibaca |
| Tests / Scripts / CI | Belum dibaca |

**Batch berikutnya:** Views, mulai dari layout publik dan layout manager, lalu view per domain. CSS/JS dibaca setelah hubungan view dan aset terpetakan.


## 32. Batch 14 — Layout dan halaman publik

### `app/Views/public/layout.php`
- Layout utama untuk halaman publik dan landing; membungkus header, navigasi, hero, isi halaman, footer, serta skrip frontend.
- Mengambil pengaturan SEO default dari Settings: judul, deskripsi, robots, dan gambar OG. Homepage memprioritaskan pengaturan SEO situs; halaman konten memprioritaskan metadata halaman.
- Preview dan halaman bertanda mockup dipaksa `noindex,nofollow`; konten mockup di halaman juga memicu noindex.
- Menyusun canonical, Open Graph, Twitter Card, favicon, stylesheet publik, dan stylesheet landing bersyarat.
- Memvalidasi path media untuk logo/favicon/gambar OG dan memeriksa MIME gambar OG lokal dari tabel `file`.
- Header menampilkan brand MTsN 4 Jombang dan tautan SPMB eksternal. Footer mengambil identitas/kontak/kanal dari Settings dan menampilkan kanal resmi.
- Menampilkan breadcrumb dari navigasi bertingkat bila path cocok. Konten dirender melalui slot `$content`; hero melalui `$landingHero`.
- Skrip inline menjalankan reveal dan counter dengan IntersectionObserver serta menghormati reduced-motion. Memuat `embed-html-bridge.js`.
- Catatan: variabel `$siteName` diambil tetapi teks brand header masih literal “MTsN 4 JOMBANG”; judul SEO memakai pengaturan dinamis. Ini catatan perilaku aktual, bukan usulan perubahan.

### `app/Views/public/landing_hero.php`
- Merender hero landing berdasarkan daftar slide yang sudah difilter dan dideduplikasi menggunakan fingerprint judul/deskripsi/URL.
- Background hanya menerima path media lokal dengan pola `/media/{id}`.
- Tautan slide hanya menerima path internal satu garis atau URL HTTPS; label tombol harus terisi. Mendukung tombol portal dan manajemen.
- Bila slide kosong, menampilkan status hero belum tersedia, bukan membuat konten contoh.
- Menampilkan konten SAPA dari `$sapaContent`; jika kosong, menampilkan status data SAPA belum tersedia.
- Slider menyediakan tombol sebelumnya/berikutnya dan dot bila lebih dari satu slide. Autoplay hanya berjalan jika durasi minimal lima detik, berhenti saat hover/fokus/tab tersembunyi, dan tidak aktif pada reduced-motion.

### `app/Views/public/landing_empty.php`
- Halaman fallback mandiri ketika landing page belum dikonfigurasi.
- Membaca judul, deskripsi, robots, dan gambar OG default dari Settings; canonical diarahkan ke homepage.
- Gambar OG dapat berupa media lokal yang diverifikasi MIME-nya atau URL HTTP(S).
- Menampilkan pesan jujur “Beranda sedang disiapkan” tanpa data dummy. Memuat stylesheet publik.

### `app/Views/public/landing_contact.php`
- Partial kontak landing; menerima alamat, email, dan telepon.
- Tidak dirender bila ketiga data kosong. Email divalidasi, nomor telepon dinormalisasi untuk tautan tel:, seluruh teks di-escape.
- Memakai atribut `data-reveal` untuk animasi reveal.

### `app/Views/public/navigation.php`
- Merender navigasi utama dari array navigasi yang diberikan controller/service, termasuk grup dan submenu.
- Menentukan `aria-current` berdasarkan path halaman aktif.
- JavaScript mengelola menu mobile, submenu, hover desktop, klik di luar, Escape, dan resize; memperbarui atribut aksesibilitas expanded/hidden.
- Tidak melakukan query data sendiri; sumber data disediakan melalui variabel `$navigation`.

### `app/Views/public/page.php`
- Renderer utama untuk blok isi halaman. Menerima `$page` dan `$blocks`.
- Mengizinkan dua jenis blok: rich text (`teks_kaya`) dan objek dari daftar tipe yang diizinkan.
- Rich text ditampilkan sebagai HTML yang diasumsikan telah disanitasi pada lapisan service/editor.
- Objek dirender secara dinamis melalui view `public/objects/{kode}`, dengan data objek, item, pagination, dan halaman.
- Pada landing, mendeteksi nama seksi dari teks kaya (“Portal Layanan Digital”, “Kabar Terbaru”, “Program Unggulan”, “Statistik Madrasah”), mengelompokkan dan mengurutkan grup presentasi berdasarkan prioritas tanpa mengubah urutan tersimpan di `halaman_blok`.
- Menambahkan class semantik berdasarkan tipe objek dan atribut reveal; dataset WordPress berita diberi class `is-news`.

### `app/Views/public/not_found.php`
- Halaman 404 publik mandiri dengan stylesheet publik, identitas portal, pesan halaman tidak ditemukan, dan tautan kembali ke beranda.
- Tidak memakai layout utama dan tidak mengambil konten halaman dari database.

### `app/Views/components/objects/button_cta.php`
- Komponen CTA bersama untuk preview editor dan rendering publik.
- Membaca data label, URL, teks aksesibilitas serta konfigurasi gaya dan tab baru.
- Memvalidasi ulang URL saat render: menerima path internal aman atau URL HTTP(S) valid tanpa kredensial; menolak skema berbahaya, kontrol whitespace, backslash, path traversal dan bentuk encoded tertentu.
- Menghasilkan anchor hanya jika label dan tujuan valid; meng-escape atribut/teks dan menambahkan rel noopener noreferrer untuk tab baru.

## 33. Batch 15 — View objek publik

### `app/Views/public/objects/album_foto_drive.php`
- Menampilkan album foto Google Drive berdasarkan `album_photos` yang lolos filter thumbnail dan tautan lihat.
- Mendukung jumlah kolom 2–6, caption opsional, link file Drive, dan dialog lightbox per album.
- Menampilkan metadata sinkronisasi terakhir; jika sync gagal, menjelaskan snapshot sebelumnya tetap dipakai. State kosong menyatakan belum ada foto publik.
- Dialog memakai native HTML dialog, fallback membuka foto di tab baru bila `showModal` tidak tersedia.

### `app/Views/public/objects/datatable.php`
- Renderer tabel data umum dan kartu berita WordPress.
- Mendukung kolom konfigurasi, pencarian GET, preservasi parameter query lain, reset pencarian, dan pagination.
- Untuk dataset WordPress, menampilkan status snapshot (last success, gagal, stale, belum pernah berhasil) serta layout kartu berita jika konfigurasi tampilan kartu.
- Memvalidasi tautan item saat render: path internal aman atau HTTPS tanpa user/password; menolak skema non-HTTPS eksternal, path traversal, backslash, kontrol, dan encoding berisiko.
- Tabel menangani field file_id sebagai status dokumen terverifikasi, tautan sebagai link aman, isi sebagai teks tanpa tag, dan nilai lain sebagai teks escaped.
- Kartu berita menampilkan gambar bila ada; bila tidak, memakai placeholder dokumentasi belum tersedia. Tidak menciptakan data berita.

### `app/Views/public/objects/embed_html.php`
- Menampilkan file HTML internal melalui iframe dengan judul dan tinggi yang dibatasi 200–2000 px.
- URL disediakan oleh layer data objek; bila tidak ada, menampilkan status konten belum tersedia.
- Iframe memakai referrerpolicy no-referrer dan sandbox hanya allow-scripts.

### `app/Views/public/objects/embed_internal.php`
- Menampilkan URL embed internal yang telah disediakan layer data, dengan tinggi 200–2000 px.
- Judul berasal dari data objek/nama objek. Link buka tab baru dapat dimatikan melalui konfigurasi.
- Iframe memakai sandbox allow-forms, allow-scripts, allow-same-origin dan referrerpolicy no-referrer.
- Jika sumber/path tidak disetujui, menampilkan pesan bahwa sumber belum disetujui atau path tidak diizinkan.

### `app/Views/public/objects/grafik.php`
- Renderer grafik SVG mandiri untuk tipe bar, line, dan pie; tidak memakai library chart eksternal pada view ini.
- Membatasi data maksimum 30 pasangan, menerima label scalar nonkosong maksimal 80 karakter dan nilai numerik finite.
- Menormalkan nilai dengan absolute maximum sebelum menghitung geometri agar nilai ekstrem tidak menyebabkan overflow; tinggi dibatasi 200–2000 px.
- Memilih warna dari palette internal. Grafik pie menolak nilai negatif dan total nonpositif dengan pesan status; line/bar tetap menampilkan daftar nilai sebagai aksesibilitas/fallback.
- Menampilkan status bila pasangan data valid kosong; menandai objek mockup sebagai data simulasi.

### `app/Views/public/objects/kalender.php`
- Menampilkan agenda dalam mode agenda atau kalender bulanan.
- Memvalidasi tanggal ISO `Y-m-d`; rentang akhir yang invalid atau sebelum tanggal mulai diperlakukan sebagai satu hari.
- Mengembangkan event lintas bulan ke setiap bulan terkait dan menandai tanggal aktif di grid Senin–Minggu.
- Daftar agenda menampilkan tanggal, jam, lokasi, ringkasan, isi teks, dan tautan informasi bila path internal atau URL HTTPS yang valid.
- State kosong menyatakan belum ada agenda yang dipublikasikan.

### `app/Views/public/objects/statistik.php`
- Menampilkan statistik angka umum atau dashboard SAPA berdasarkan struktur data objek.
- Statistik angka mendukung label, nilai, satuan, keterangan, warna dari palette, dan atribut count-up.
- Cabang SAPA menangani metric yang belum tersedia, overview belum tersedia, dan overview tersedia.
- Dashboard SAPA menampilkan total ulasan, rata-rata penilaian, sebaran bintang, penilaian per layanan, dan ulasan terbaru bila tersedia.
- Seluruh nilai teks di-escape; ulasan terbaru membatasi bintang 0–5 dan komentar dirender sebagai teks dengan newline.
- Menampilkan label data simulasi bila objek ditandai mockup.

### `app/Views/public/objects/tombol_cta.php`
- Adapter view objek CTA publik.
- Menormalisasi data/config menjadi array lalu meneruskan ke komponen bersama `components/objects/button_cta`, sehingga aturan validasi dan markup CTA terpusat.


## 34. Batch 16 — Layout autentikasi dan view Manager dasar

### `app/Views/Auth/layout.php`
- Layout khusus halaman autentikasi Shield; memakai asset CSS Sneat, favicon bawaan Sneat, dan `ppid-admin.css`.
- Seluruh halaman autentikasi diberi robots noindex,nofollow dan menyediakan section title/main.

### `app/Views/Auth/login.php`
- Form login email/password yang extend layout Auth.
- Menampilkan error umum, error validasi, dan pesan sukses dari session.
- Menggunakan CSRF field, old email, autocomplete username/current-password, required, dan autofocus.
- Menyatakan akses hanya untuk Super Admin dan Operator terdaftar.

### `app/Views/auth/throttled.php`
- Halaman status pembatasan login ketika throttle aktif.
- Menampilkan durasi retry dalam menit dari variabel controller dan tautan kembali ke login.

### `app/Views/manager/layout.php`
- Layout utama seluruh modul Manager berbasis Sneat.
- Mengatur favicon dan logo dari Settings dengan validasi pola media lokal; fallback ke asset Sneat.
- Menentukan role Super Admin dari user Shield, membangun sidebar modul halaman, hero, objek, media, integrasi WordPress/SAPA, dan administrasi sistem.
- Menu administrasi sistem, pengguna, activity log, menu, serta pengaturan umum/sosial/link/SEO hanya ditampilkan untuk Super Admin. Hak akses sebenarnya tetap harus ditegakkan controller/route.
- Menampilkan user aktif, role, form logout POST dengan CSRF, area section content, footer, dan seluruh dependency JS Sneat (jQuery, Popper, Bootstrap, Perfect Scrollbar, helpers, menu, main).
- Menandai seluruh area Manager noindex,nofollow.

### `app/Views/manager/dashboard.php`
- Dashboard ringkasan jumlah halaman, objek, media, halaman publish/draft, menu/submenu, dan jumlah record mockup/unverified.
- Menyediakan shortcut pembuatan/pengelolaan halaman, objek, media, dan navigasi (shortcut navigasi hanya Super Admin).
- Menampilkan status sinkronisasi WordPress/SAPA melalui partial bersama dan delapan aktivitas terbaru.
- Data angka dan aktivitas seluruhnya berasal dari variabel controller; view tidak membuat dataset sendiri.
- Catatan: teks dashboard menyebut “Data contoh / mockup” dan mengarahkan penggantian mockup dengan informasi resmi; angka yang ditampilkan merupakan summary controller.

### `app/Views/manager/system.php`
- Landing menu Area Super Admin.
- Menyediakan kartu tautan menuju pengguna, menu/submenu, activity log, serta pengaturan umum, sosial media, link, WordPress, SAPA, SEO, dan sumber tepercaya.
- Tidak melakukan operasi administrasi sendiri.

### `app/Views/manager/partials/sync_status.php`
- Partial status sinkronisasi yang dipakai dashboard.
- Menampilkan “Belum pernah” bila data sync null; selain itu menampilkan badge sukses/gagal dan waktu record.

### `app/Views/manager/halaman/index.php`
- Daftar halaman aktif atau terhapus.
- Daftar aktif mendukung pencarian judul/slug dan filter status draft/publish; menyediakan reset filter.
- Menampilkan judul, slug, status, penanda landing, dan status mockup.
- Aksi: editor isi, pengaturan halaman, soft-delete (kecuali landing), restore sebagai Draft. Form mutasi memakai CSRF.
- Pesan sukses/error dibaca dari flash session.

### `app/Views/manager/halaman/form.php`
- Form tambah/ubah metadata dasar halaman.
- Field: judul, slug multi-segmen, status, template (default/article/wide), ringkasan, metadata SEO (meta title, description, keywords, canonical, robots).
- Kode seed ditampilkan disabled dan tidak dapat diubah pada form ini.
- Halaman rezim landing tidak dapat memilih template biasa karena memakai varian Landing Page.
- Keterangan perubahan slug menyatakan sistem membentuk redirect 301 dari alamat lama.
- Submit memakai CSRF; edit/tambah diarahkan ke endpoint sesuai ID atau collection.


## 35. Batch 17 — Media, Item Konten, dan Master

### `app/Views/manager/media/index.php`
- Halaman Media Library untuk upload gambar JPEG/PNG/GIF/WebP dengan batas 5 MB, nama media, dan teks alternatif.
- Menampilkan daftar media dengan pratinjau, dimensi, ukuran, MIME, edit metadata, lihat file, dan hapus.
- Mendukung pencarian dan pagination; menampilkan maksimal 50 record arsip terhapus serta aksi pulihkan.
- Semua operasi POST menyertakan CSRF; penghapusan memakai konfirmasi browser.
- Keterangan UI menyebut file yang masih digunakan tidak dapat dihapus; validasi pemakaian dilakukan di controller/service, bukan oleh view.

### `app/Views/manager/item_konten/index.php`
- Daftar baris konten milik objek Datatable atau Kalender.
- Menampilkan konfigurasi sumber, mode, dan kolom untuk Datatable; mendukung pencarian, pagination, daftar aktif/terhapus, dan restore.
- Dataset WordPress ditandai baca-saja; view tidak menyediakan tambah/edit/hapus lokal untuk sumber tersebut.
- Kalender menampilkan nama kegiatan, rentang tanggal/jam, dan lokasi. Datatable menampilkan kolom terpilih dari konfigurasi.
- Link data diperiksa secara dasar sebelum ditampilkan; isi dipotong dan di-strip tag untuk daftar admin.
- Aksi mutasi menggunakan form POST dengan CSRF; data dan status disuplai controller.

### `app/Views/manager/item_konten/form.php`
- Form tambah/ubah item untuk Kalender atau Datatable.
- Kalender: nama, ringkasan, deskripsi, tanggal/jam mulai dan selesai, lokasi, tautan HTTPS, slug, urutan, status.
- Datatable: field dibangun dari daftar kolom konfigurasi yang diizinkan (judul, ringkasan, tautan, isi, tanggal, tanggal_selesai, lokasi); jenis input disesuaikan.
- Profil dokumen mengubah petunjuk tautan menjadi Google Drive/Docs; form tidak mengunggah dokumen ke server.
- Slug boleh kosong untuk dibentuk dari judul; urutan menentukan urutan tampil; status draft/publish.
- CSRF disertakan; validasi penuh tetap berada di controller/service.

### `app/Views/manager/item_konten/objects.php`
- Halaman pemilih objek yang mendukung pengelolaan item.
- Menampilkan nama, jumlah item, aktif/nonaktif, dan penanda mockup; tautan menuju halaman kelola data.
- State kosong mengarahkan operator membuat objek melalui menu Objek.

### `app/Views/manager/master/index.php`
- View generik daftar master berdasarkan resource: users, activity, dan resource master lain.
- Resource users menampilkan ID, username, email, status aktivasi/penghapusan, edit, soft-delete, restore.
- Activity menampilkan waktu, pengguna, aksi, entitas, ringkasan; menyediakan purge log yang lebih tua dari satu tahun dengan konfirmasi.
- Resource lain menampilkan nama/tahun, slug/kode/tahun, status, urutan, edit, soft-delete, restore.
- Resource menu menyediakan tautan kelola submenu. Semua operasi POST memakai CSRF.

### `app/Views/manager/master/form.php`
- Form generik untuk users, tahun, menu, dan submenu.
- Users: username, email, password (min. 12 karakter saat tambah), dan group Operator/Super Admin.
- Tahun: angka 1991–2199 dan status aktif.
- Menu: nama, halaman langsung opsional, urutan, status.
- Submenu: menu induk, halaman wajib, nama, urutan, status.
- Data pilihan halaman/menu diberikan oleh controller; submit memakai CSRF.


## 36. Batch 18 — Pengaturan Manager dan daftar Objek

### `app/Views/manager/master/settings.php`
- View pengaturan dinamis per grup dengan kontrol hak edit melalui `canEdit`, `canEditDriveSources`, dan `canEditEmbedSources`.
- Grup landing: memilih background dari Media Library, interval autoplay 0–20 detik, mengelola slide (maksimum delapan melalui JS), judul/deskripsi, dan dua tombol Portal/Manajemen beserta URL. Menjelaskan bahwa background tetap sama pada seluruh slide dan empty state digunakan jika belum ada konten.
- Grup WordPress/SAPA: menampilkan waktu sukses terakhir dan percobaan terbaru, pesan error, serta tombol sinkronisasi manual. View menegaskan data publik dibaca dari snapshot lokal.
- Grup WordPress juga menyediakan override gambar lokal per artikel, tetap tersimpan lintas sinkronisasi, atau kembali ke gambar asli WordPress.
- Form konfigurasi umum dibentuk dari array `$keys`; jenis input ditentukan berdasarkan nama key.
- Logo/favicon dipilih dari Media Library; favicon dibatasi ke PNG. SEO OG mendukung media lokal atau URL eksternal, pratinjau gambar, dan sinkronisasi pilihan melalui JS.
- Allowlist Drive dan Embed Internal diedit sebagai baris teks format tertentu, dengan kontrol akses terpisah. SAPA source URL, WP base URL, TTL, timeout, jumlah berita, flag boolean, deskripsi, teks, dan URL lain memakai kontrol sesuai jenis.
- Tombol simpan pengaturan hanya ditampilkan jika `canEdit`; operator tetap dapat menjalankan sinkronisasi jika diizinkan controller.
- View mengandung JavaScript untuk slide hero dan preview OG; validasi input dan otorisasi final berada pada controller/service.

### `app/Views/manager/objek/index.php`
- Daftar objek dengan tab filter tipe: CTA, Datatable, Grafik, Statistik, Kalender, Album Foto Drive, Embed Internal, Embed HTML.
- Mendukung pencarian, daftar aktif/terhapus, status tipe aktif, status instance, jumlah halaman pemakai, jumlah item konten, dan penanda mockup.
- Datatable menampilkan sumber WordPress snapshot baca-saja atau data lokal, mode tabel/kartu, dan daftar label kolom.
- Aksi restore meminta status aktif/nonaktif; objek aktif Datatable/Kalender menyediakan shortcut kelola data/agenda; seluruh objek menyediakan edit dan soft-delete.
- Daftar tipe berasal dari controller/registry, label tipe dipetakan di view.


## 37. Batch 19 — Form Objek dan Page Editor

### `app/Views/manager/objek/form.php`
- Form tunggal untuk membuat/mengubah instance reusable dari jenis yang terdaftar. Jenis dikunci setelah instance dibuat.
- Menggabungkan konfigurasi default registry dengan konfigurasi tersimpan, lalu membangun field konten/konfigurasi dari `typeDefinitions`.
- Mendukung field sumber tepercaya Drive/Embed Internal, URL tujuan, path, pilihan gambar Media Library, select, rich text, list, number, dan teks.
- Grafik memakai pasangan label/nilai hingga 30 baris; JS tambah/hapus baris dan mencegah menghapus baris terakhir.
- Datatable menyediakan builder kolom hingga delapan, field pilihan, label kolom, pilihan dataset WordPress/SAPA, mode tampilan, sorting, profil dokumen, dan opsi konfigurasi lainnya sesuai definisi tipe.
- Statistik dapat memakai nilai manual atau dataset SAPA. Keterangan UI menyebut saat snapshot SAPA tidak tersedia, nilai manual lama tidak dipakai.
- Album Foto Drive dan Embed Internal menyembunyikan pengaturan teknis di dalam details; sumber harus dipilih dari allowlist.
- Instance Album Foto yang sudah ada menampilkan jumlah foto dan status sinkronisasi, pesan gagal, serta tombol sync manual.
- Instance Embed HTML yang sudah ada menampilkan nama file, ukuran, waktu unggah, SHA-256, preview, dan form upload HTML tunggal maksimum 5 MB. Petunjuk menyatakan CSS/JS inline dan CDN tertentu didukung; fitur jaringan/API/form/plugin/navigasi dibatasi.
- Menampilkan dampak perubahan reusable berdasarkan jumlah halaman aktif, referensi tersimpan (termasuk nonaktif/terhapus), item konten, dan daftar halaman terdampak. Submit meminta konfirmasi bila ada referensi.
- Menyediakan status aktif dan flag mockup; bila dibuat dari Page Editor, halaman tujuan dikirim tersembunyi dan instance dapat otomatis ditempatkan ke halaman.
- Form dan upload memakai CSRF. JavaScript mengelola builder grafik dan kolom; validasi keamanan final tetap pada controller/service.

### `app/Views/manager/halaman/editor.php`
- Editor halaman berbasis blok dengan canvas utama dan sidebar. CSS responsif mengubah dua kolom menjadi satu kolom pada layar kecil.
- Header menyediakan preview, publish/unpublish, dan kembali ke daftar. Publish/unpublish memakai POST + CSRF dan konfirmasi.
- Setiap blok menampilkan jenis, ID, urutan, tombol naik/turun, toggle aktif, dan hapus. Penghapusan blok tidak menghapus instance Library; blok terhapus memiliki aksi restore.
- Blok Teks Kaya memiliki contenteditable editor, toolbar format (bold/italic/underline/strike/code/sub/sup), list, heading, blockquote, alignment, indent, separator, tabel, tautan, undo/redo. HTML dikirim ke textarea tersembunyi saat submit.
- Editor menyediakan history lokal hingga 100 snapshot, shortcut Ctrl/Cmd+Z dan Y, serta pemulihan selection.
- Paste Word/Excel HTML dibangun ulang dengan allowlist elemen semantik. Script/style/iframe/object/embed/SVG/MathML/meta/link/XML dibuang; atribut hanya dipertahankan pada subset terkontrol; URL paste dibatasi pada HTTP(S), mailto, path internal satu slash, dan fragment.
- Operasi editor membatasi formatting pada satu block; menyediakan list bertingkat, indent paragraf, tabel dengan batas 1–20 baris dan 1–10 kolom, serta link dengan skema yang diizinkan.
- Media Library tertanam pada sidebar: upload AJAX, pencarian, pagination/load more, preview gambar, pemilihan teks alternatif, caption, alignment, ukuran, dan alur teks (normal/wrap/shape). Upload membutuhkan alt text dan memperbarui CSRF token bila response mengirim hash baru.
- Gambar disisipkan sebagai figure/img dengan media ID, alt text, optional width/caption, dan class layout. CSS khusus mengatur float/wrap/shape dan menonaktifkan float pada mobile.
- Object picker memakai dialog, pencarian client-side, radio selection, dan submit attach_object ke endpoint editor.
- Sidebar juga menampilkan slug, status publikasi, template, rezim halaman, serta tautan edit metadata.
- File dibaca dalam rentang baris 1–760 dan 760–980; seluruh file telah tercakup pada pembacaan ini.


## 38. Batch 20 — View bawaan dan error pages

### `app/Views/welcome_message.php`
- Halaman sambutan bawaan CodeIgniter 4, bukan halaman portal PPID.
- Memuat logo SVG, menu dokumentasi/community/contribute, informasi versi CI4, petunjuk lokasi controller/view, statistik runtime, environment, dan JavaScript toggle menu.
- Berisi konten dan tautan framework; bukan konten resmi MTsN/PPID. Dipakai hanya bila route/controller mengarah ke view bawaan ini.

### `app/Views/errors/cli/error_404.php`
- Template error 404 untuk CLI; menulis kode error dan pesan melalui helper CLI CodeIgniter.

### `app/Views/errors/cli/error_exception.php`
- Template exception CLI; menampilkan class exception, pesan, file/baris, rantai previous exception, dan backtrace bila SHOW_DEBUG_BACKTRACE aktif.
- Argumen backtrace diringkas untuk object/array agar output tidak mencetak isi object secara penuh.

### `app/Views/errors/cli/production.php`
- Template produksi CLI yang menyertakan template exception CLI; komentar menyatakan error tetap ditampilkan di CLI.

### `app/Views/errors/html/debug.css`
- Stylesheet halaman exception/debug HTML CodeIgniter: tema warna, header/environment bar, source listing, tab, tabel, trace, dan panel argumen.

### `app/Views/errors/html/debug.js`
- JavaScript utilitas halaman debug CodeIgniter: inisialisasi tab, perpindahan konten tab, ekstraksi hash link, dan toggle tampilan elemen.

### `app/Views/errors/html/error_400.php`
- Template HTTP 400 mandiri. Pada non-production menampilkan pesan error yang di-escape; pada production memakai pesan generik terjemahan.

### `app/Views/errors/html/error_404.php`
- Template HTTP 404 mandiri. Pada non-production menampilkan pesan ter-escape; pada production memakai pesan generik “cannot find”.

### `app/Views/errors/html/production.php`
- Halaman error generik production, noindex, tanpa detail exception.
- Memuat dan memadatkan CSS debug bawaan, lalu menampilkan judul “Whoops” dan pesan gangguan umum.


### `app/Views/errors/html/error_exception.php`
- Template exception/debug HTML CodeIgniter; menampilkan environment, waktu, PHP/CI version, title/code, pesan, file/baris, potongan source, dan rantai previous exception.
- Jika SHOW_DEBUG_BACKTRACE aktif, menyediakan tab Backtrace, Server, Request, Response, Files, Memory.
- Backtrace dapat membuka argumen fungsi dan source line; panel Server menampilkan `_SERVER`, `_SESSION`, dan user constants.
- Panel Request menampilkan URI, method, IP, AJAX/CLI/secure flags, user agent, GET/POST/COOKIE, dan request headers.
- Panel Response menampilkan status dan response headers; panel Files daftar file ter-include; panel Memory menampilkan penggunaan, peak, dan limit.
- Memuat debug.css/debug.js dan memberi noindex. Ini template framework untuk mode debug, bukan tampilan publik PPID.
- Catatan keamanan operasional: halaman debug memuat informasi sensitif request/session/server; harus tetap dibatasi ke environment non-production sesuai konfigurasi framework.


## 39. Batch 21 — Script pemeliharaan dan database

### scripts/check-inline-editor-js.mjs
- Script Node.js membaca app/Views/manager/halaman/editor.php, mengambil inline script non-src, lalu mem-parse tiap blok dengan vm.Script.
- Gagal bila tidak ada inline JS, ada syntax error, masih memakai document.execCommand, atau shortcut undo/redo keyboard hilang.
- Ini pemeriksaan syntax/kontrak statis, bukan browser end-to-end test.

### scripts/db-patch-006-item-konten-tautan.ps1
- Patch database aplikasi yang hanya menerima target ppid; memeriksa .env agar nama DB cocok dan menolak environment testing/test group.
- Menemukan mysql/mysqldump, membaca credential dari .env, memeriksa keberadaan kolom item_konten.tautan.
- Bila kolom belum ada, membuat backup penuh sebelum menjalankan SQL patch 006; memverifikasi kolom sesudah patch.
- Idempotent bila kolom sudah tersedia. Backup gagal atau verifikasi gagal menghentikan proses.

### scripts/db-populate-informasi-berkala.ps1
- Script patch konten aplikasi untuk target ppid; memastikan .env cocok dan menolak konfigurasi testing.
- Memastikan objek ID 81 cocok dengan nama SEED:5_A:Informasi Berkala dan bukan mockup.
- Membuat backup penuh, menjalankan patch 009, lalu memverifikasi tepat 38 item konten aktif pada objek 81 dan memastikan placeholder objek ID 75–80 serta 82–84 tidak tersisa.
- Output menyatakan CTA dan integrasi nyata dipertahankan; script ini merupakan operasi database aplikasi dan tidak boleh dijalankan tanpa backup/otorisasi yang sesuai.

### scripts/db-reset.ps1
- Reset skema khusus database uji ppid_test; harus dipanggil dengan switch -Test, jika tidak langsung dibatalkan.
- Menghapus semua tabel yang ada pada ppid_test dengan foreign key checks nonaktif per operasi, lalu import database/vendor-shield.sql dan database/schema.sql.
- Tidak menjalankan seeder aplikasi. Memiliki pemeriksaan file wajib, konfigurasi MySQL lokal, target terkunci, dan verifikasi tabel akhir.
- Tidak menyentuh database aplikasi ppid.

### scripts/db-seed-test.ps1
- Menjalankan DatabaseSeeder dua kali ke database ppid_test untuk menguji idempotensi.
- Mengunci koneksi dengan CI_ENVIRONMENT=testing dan PPID_DB_GROUP=tests, lalu mengembalikan environment variables sebelumnya.
- Memverifikasi angka expected pages=35, menus=7, submenus=29, objects=34, items=21; menghentikan proses jika tidak sama.

### scripts/db-upgrade-v3.1.ps1
- Script upgrade terkontrol database aplikasi ppid; memverifikasi target .env dan menolak testing/test group.
- Membuat backup penuh terlebih dahulu, memeriksa kondisi schema legacy sebelum patch 003; menjalankan patch hanya jika tiga tabel dan dua kolom legacy masih lengkap, melewati jika semuanya sudah tidak ada, dan menolak kondisi parsial.
- Memastikan patch snapshot Drive 004, SAPA 005, item_konten.tautan 006, submenu ownership 007, dan Drive sync folder identity 008 tersedia dan diterapkan.
- Menjalankan DatabaseSeeder, memverifikasi jumlah akun tidak berubah, settings tidak berkurang, struktur legacy hilang, dan melaporkan jumlah seed.
- Catatan penting: nama file/label v3.1 bersifat historis; script tetap perlu dinilai terhadap master/schema terbaru sebelum digunakan. Tidak berarti ini prosedur upgrade aktif saat ini.

### scripts/export-vendor-schema.ps1
- Menyiapkan database kosong sesuai nama DB pada .env, lalu menjalankan migrasi resmi CodeIgniter Shield dan Settings.
- Memastikan tabel paket penting tersedia (users, auth_identities, auth_groups_users, auth_logins, settings).
- Mengekspor struktur paket ke database/vendor-shield.sql dan migration ledger ke dump sementara, lalu menggabungkan ledger ke file hasil.
- Menormalkan collation MySQL/MariaDB dan menghapus default NULL eksplisit yang tidak kompatibel pada kolom TEXT/BLOB; memverifikasi format hasil.
- Script mengharuskan DB kosong dan vendor/autoload tersedia; ini proses pembuatan artefak skema paket, bukan migrasi rutin pada DB berisi data.

### scripts/update-dependencies.ps1
- Menjalankan composer update terarah untuk Shield, Settings, HTMLPurifier beserta dependency terkait.
- Menjalankan composer validate --strict; menghentikan proses bila Composer tidak tersedia atau salah satu perintah gagal.


## 40. Batch 22 — Infrastruktur dan pengujian dasar

### tests/README.md
- Panduan bawaan CodeIgniter untuk instalasi PHPUnit, konfigurasi database group tests, menjalankan suite, coverage, dan struktur test case.
- Beberapa petunjuk versi PHPUnit di README bersifat template lama; versi aktual ditentukan composer.lock/composer.json.

### tests/.htaccess
- Menolak akses HTTP ke direktori tests untuk Apache 2.4 dan fallback Apache lama.

### tests/index.html
- Halaman 403 statis untuk mencegah directory listing/akses langsung.

### tests/_support/Database/Migrations/2020-02-22-222222_example_migration.php
- Fixture migrasi contoh CodeIgniter untuk membuat tabel factories pada DB group tests; down menghapus tabel.

### tests/_support/Database/Seeds/ExampleSeeder.php
- Seeder fixture contoh yang mengosongkan factories dan memasukkan tiga record factory contoh untuk pengujian model.

### tests/_support/Libraries/ConfigReader.php
- Turunan Config App dengan constructor kosong agar test dapat membaca nilai config tanpa memuat override eksternal.

### tests/_support/Models/ExampleModel.php
- Model fixture factories dengan return object, allowed fields, timestamp, dan tanpa soft delete secara default.

### tests/database/AuditLoggerIntegrationTest.php
- Integration test memastikan AuditLogger memasukkan record ke log_audit dan record dapat dibaca kembali dengan username system, aksi, entitas, ID, dan timestamp; record test dibersihkan di finally.

### tests/database/ExampleDatabaseTest.php
- Contoh DatabaseTestTrait dengan migration/seed fixture; menguji findAll berisi tiga record dan perilaku soft delete menyembunyikan record dari model tetapi tetap menyisakan row fisik.
- Refresh dimatikan agar schema aplikasi SQL tidak diregresikan oleh fixture starter.

### tests/database/FoundationSchemaTest.php
- Memastikan tabel fondasi PPID dan tabel snapshot integrasi ada di database tests.
- Memastikan tabel/kolom legacy jenis_konten, kategori_data, halaman_objek, jenis_konten_id, kategori_id tidak ada; memastikan folder_id pada drive_album_sync_log ada.

### tests/session/ExampleSessionTest.php
- Test contoh sederhana untuk set/get session value.

### tests/unit/AdminAuthConfigurationTest.php
- Memastikan registrasi publik, magic link, dan remember-me dinonaktifkan; hanya role Super Admin/Operator terkonfigurasi dan Operator default punya admin.access.

### tests/unit/AdminRouteConfigurationTest.php
- Memeriksa route Manager mensyaratkan session, ppidSession, dan group role; route Super Admin memakai superadminOnly; logout POST-only dan login dilindungi throttle; alias filter eksplisit terdaftar.

### tests/unit/AdminSessionPolicyTest.php
- Menguji batas idle 30 menit, absolute lifetime 8 jam, timestamp invalid, dan timestamp masa depan pada AdminSessionPolicy.

### tests/unit/BrandingSettingsTest.php
- Kontrak branding: logo/favicon di pengaturan, proteksi hapus media yang sedang dipakai, hero background melalui site_url dan tanpa inline style, embed sizing berbasis atribut, serta layout publik/admin membaca logo/favicon dari Settings.

### tests/unit/ButtonCtaRendererTest.php
- Menguji escape label/URL, kelas CTA, aria-label, atribut target/rel ketika tab baru aktif, dan tidak ada atribut tab baru ketika dinonaktifkan.

### tests/unit/DriveAlbumSyncCommandTest.php
- Menguji scheduled command hanya memakai trusted Drive sources, pemicu otomatis, exit error, urutan lock → remote read → transaction → row lock → re-read setting → identity check → snapshot write, release lock, dan scoping riwayat folder.
- Menguji konsistensi allowlist Drive antara command, controller, dan PageRendererService.

### tests/unit/EmbedHtmlSingleFileContractTest.php
- Kontrak upload/render Embed HTML satu file: batas 5 MB, ekstensi HTML, metadata file_html, URL asset, iframe sandbox scripts-only, tidak mengizinkan form, CSP form-action/connect-src none, route asset tunggal, dan master document tidak menyatakan ZIP.

### tests/unit/LandingHeroSlidesTest.php
- Menguji settings kosong/malformed menghasilkan no slides, slide simulasi legacy disupresi, dan slide authored operator dipertahankan.

### tests/unit/LoginAttemptPolicyTest.php
- Menguji empat kegagalan tidak lockout, kegagalan kelima memicu lockout, dan jumlah lebih tinggi tetap terkunci.


## 41. Batch 23 — Kontrak SEO, bridge, trusted source, dan Google auth

### tests/unit/PublicSeoConfigurationTest.php
- Menguji layout publik memakai setting SEO global dan metadata sosial, picker gambar OG dari Media Library, serta noindex untuk preview/mockup.

### tests/unit/PublicSeoInfrastructureTest.php
- Menguji route sitemap, deklarasi sitemap di robots.txt, hanya halaman publish/non-mockup masuk sitemap, MIME XML, prioritas SEO homepage, dan MIME gambar OG lokal dinamis.
- Test ini secara eksplisit mengharapkan og:image:width/height tidak ada pada layout.

### tests/unit/PublicSocialImageContractTest.php
- Menguji metadata gambar sosial raster, OG secure_url/type/width/height, Twitter image, route seo/og-image.png, dan output imagepng controller.
- Temuan kontrak: test ini mengharapkan og:image:width dan og:image:height ada, berlawanan dengan PublicSeoInfrastructureTest yang mengharapkan keduanya tidak ada. Ini konflik assertion antar-test; belum diverifikasi dengan menjalankan PHPUnit.

### tests/unit/PublicWordPressNewsBridgeContractTest.php
- Menguji bridge Embed HTML ke endpoint cache lokal WordPress: limit dataset 100, batas jumlah 24, sanitasi substring, route API, script bridge, request/response message source validation, same-origin credentials, CSP connect-src none, iframe sandbox scripts-only tanpa allow-same-origin.

### tests/unit/RichTextPasteContractTest.php
- Regression contract paste HTML dari clipboard; memastikan format Word/Excel dan tabel dipertahankan melalui allowlist, atribut colspan/rowspan, URL aman, serta script/style/iframe/object/embed dibuang.

### tests/unit/TaxonomySeederContractTest.php
- Memastikan PpidTaxonomySeeder tidak membuat kategori atau tahun default.

### tests/unit/TrustedSourceRegistryTest.php
- Menguji parsing folder Drive unik dan valid, mencegah penghapusan/perubahan identitas sumber yang sedang direferensikan, validasi origin HTTPS/path prefix Embed Internal, dan penolakan path traversal/URL eksternal/unknown source.

### tests/unit/GoogleServiceAccountTokenProviderTest.php
- Membuat credential RSA temporer untuk menguji JWT OAuth service account, token bearer yang di-cache singkat, endpoint Google token tanpa redirect, issuer/scope/audience claims.
- Menguji penolakan credential file di dalam repository, response OAuth malformed, dan kegagalan tertutup saat credential kosong sebelum request jaringan.


## 42. Batch 24 — Pengujian integrasi Google Drive, SAPA, WordPress

### tests/unit/GoogleDriveApiClientTest.php
- Menguji query Drive hanya mengambil metadata gambar dari folder target, pagination token, page size maksimum 1000, bearer token, dan redirect nonaktif.
- Metadata file rusak membatalkan seluruh snapshot; folder ID invalid ditolak sebelum request.
- Permission publik harus anyone:reader; pencarian permission mengikuti pagination, token berulang ditolak, HTTP error/JSON malformed/ID file invalid ditolak.

### tests/unit/IntegrationDatasetServiceTest.php
- Memastikan hanya tujuh metrik agregat SAPA yang dapat diikat dan metrik individual tidak tersedia.
- Memastikan layanan SAPA diurutkan lalu dibatasi lima teratas, ulasan terbaru dibatasi, dan facade hanya membaca snapshot lokal WP/SAPA tanpa request remote.
- Menguji featured image URL tepercaya, override gambar lokal hanya dari media aktif lokal, rendering binding pada PageRendererService, dan integrasi landing WordPress cards/SAPA.
- Integration DB test menulis tujuh layanan dengan ranking berbeda dan memastikan overview mengembalikan total tujuh, tampil lima, urutan peringkat benar; transaksi di-rollback.
- Menguji state freshness snapshot WordPress dan tidak ada label keterangan jumlah layanan yang tak diperlukan.

### tests/unit/SapaStatisticsSyncServiceTest.php
- Menguji normalisasi metrik agregat, distribusi bintang, rating per layanan, review publik terbaru, pembersihan HTML komentar, dan tidak menyimpan field internal.
- Snapshot ulasan harus JSON list; object JSON ditolak. Field teks review non-string ditolak, bukan dipaksa menjadi string.
- Total agregat distribusi dan per layanan harus konsisten; payload invalid ditolak.
- Menguji command menghormati TTL dan force bypass, snapshot review opsional tidak memblokir agregat utama bila tabel tidak ada, pesan kegagalan DB spesifik, endpoint action ulasanPublik, dan penyimpanan snapshot yang tervalidasi.

### tests/unit/WordPressNewsSyncServiceTest.php
- Menguji HTML artikel dinormalisasi menjadi teks biasa, jumlah berita homepage 1–24, dan respons artikel harus JSON list.
- Bentuk field post wajib valid; judul/excerpt/date malformed dan ID duplikat membatalkan snapshot.
- Base URL dan redirect dibatasi ke host Matsafour HTTPS; port/path/query/fragment/host asing ditolak.
- Featured image hanya menerima media HTTPS dari host Matsafour; gambar dari host tidak tepercaya ditolak.
- Refresh cache mempertahankan override gambar lokal Media Library; post baru mulai tanpa override.
- Menguji endpoint REST read-only, field yang diminta, tabel cache/log, penghapusan post yang tidak ada pada snapshot, dan proteksi agar snapshot invalid tidak menggantikan cache sukses terakhir.


## 43. Batch 25 — Kontrak test modul Halaman, Landing, Master, dan Registry Objek

### `tests/unit/HalamanModuleContractTest.php`
- Berisi 24 test kontrak lintas modul halaman, editor, media, objek, datatable, grafik, dan kalender.
- Editor rich text: memastikan formatting memakai DOM Range, mendukung alignment/separator/indent, list bertingkat, paste teks biasa/HTML, drop, dan tidak memakai API deprecated `document.execCommand`.
- Media Library: menguji batas upload 5 MB, pemeriksaan image signature/dimensi, header keamanan, referensi media inline, route role-protected, pencarian dan pagination.
- SEO: halaman preview, halaman mockup, serta halaman yang berisi objek mockup harus noindex.
- Halaman: route role-protected; query blok mengkualifikasi kolom join dan mengurutkan; metadata/publikasi/restore mengunci row dalam transaksi; perubahan slug menghasilkan redirect 301 tanpa chain.
- Landing: menggunakan editor dan renderer bersama, tidak dapat dihapus, dan controller Home tidak memanggil integrasi langsung atau memakai model slot lama.
- Batas tanggung jawab: HalamanController tidak mengerjakan CRUD objek/item konten; objek dapat ditempatkan tanpa pembatasan content-type legacy.
- Renderer: grafik pie memiliki warna segmen berbeda; bar/line mendukung nilai negatif dengan skala berpusat nol; kalender mendukung mode agenda/bulan dan fallback mobile.
- Integritas objek: membedakan penggunaan aktif dari seluruh referensi tersimpan; perubahan/penghapusan objek memperhitungkan blok nonaktif/terhapus; tautan dokumen Google Drive tervalidasi.
- Catatan kontrak: nama test terakhir menyatakan tujuh tipe objek dan daftar kode hanya mencakup CTA, Datatable, Grafik, Statistik, Kalender, Album Foto Drive, Embed Internal. Embed HTML belum masuk daftar tujuh ini.

### `tests/unit/LandingPageContractTest.php`
- Berisi 30 test kontrak landing page, pengaturan Hero, SAPA, seeder halaman, navigasi responsif, integrasi, dan Embed HTML.
- Hero: setting terstruktur dan tersedia untuk kedua role CMS; background wajib media aktif dengan MIME gambar; slide dideduplikasi; tombol eksternal harus mengikuti kebijakan URL.
- Canonical homepage: halaman `beranda` rezim `landing` menjadi prioritas tanpa bergantung pada status publish/is_mockup di query pemilihan canonical; renderer tetap memiliki mekanisme penekanan konten mockup tersendiri.
- Rendering: memakai partial Hero khusus, mengekstrak panel SAPA, menghindari duplikasi slide/panel SAPA, tidak merender container utama kosong, dan memiliki empty state jujur.
- Tidak ada default slide/konten simulasi; seeder membuat halaman draft kosong, tidak menurunkan status/menulis ulang halaman existing, tidak mengarang seksi editorial, CTA, tujuan portal, atau galeri.
- Seeder hanya memasang objek integrasi live WordPress/SAPA dan mempertahankan penempatan existing; tidak membuat data konten contoh.
- Program dan CTA homepage dipisah; galeri tidak ditampilkan. Kontak footer berasal dari Settings dan tidak menggandakan/menebak informasi kontak.
- Tampilan publik: stylesheet bersama responsif, skip navigation, navigasi desktop wrap tanpa horizontal scroll, hamburger mobile satu state, layout SAPA/KPI responsif, glass visual system, urutan seksi, reduced-motion dan aksesibilitas.
- Kontrak brand: header publik menggunakan branding tetap dan tujuan SPMB hardcoded; ini perilaku yang secara eksplisit diuji.
- Embed HTML: preview Manager harus terautentikasi dan terpisah dari endpoint publik; pembuatan instance dari Page Editor dan page block dilakukan atomik; asset response mematikan cache dan mempertahankan sandbox policy.

### `tests/unit/MasterModuleConfigurationTest.php`
- Berisi 30 test konfigurasi dan kontrak Master/administrasi.
- Akses: route Master mewajibkan role admin terautentikasi; pembatasan role juga ditegakkan di controller; daftar resource CRUD tidak mencampur Settings dan Activity.
- Mutasi CRUD, pengaturan, dan audit memakai transaksi; penulisan Settings memakai named lock, melepas lock pada finally, menormalkan duplikasi row legacy sebelum upsert, dan memakai library Settings bawaan.
- Pengelolaan Super Admin: operasi hapus/ubah role memakai row lock dan transaksi; akun sendiri tidak dapat dikunci keluar; Super Admin terakhir tidak dapat dihapus atau diturunkan role.
- Sumber tepercaya: Drive sources dapat dikelola dua role, Embed Internal hanya Super Admin; perubahan allowlist melindungi referensi objek aktif maupun arsip; perubahan tipe objek dan sumber diserialisasi dengan row lock.
- Menu/submenu: penghapusan mengunci parent/page/child dalam urutan konsisten; validasi referensi mengikuti rezim halaman; restore melacak cascade ownership; mutasi navigasi diserialisasi terhadap penghapusan halaman.
- Audit: sync audit dimiliki service sinkronisasi atomik; AuditLogger tidak menerima nilai lama/baru; user dibuat melalui lifecycle Shield.
- Settings: key dan validasi mengikuti Master Document; URL umum menolak embedded credentials; WordPress base URL harus origin tanpa port/path/query/fragment; URL Hero eksternal harus HTTPS case-insensitive.
- Legacy homepage settings diarahkan ke Page Editor bersama. Retensi activity hanya menghapus record lebih lama dari satu tahun.
- Upgrade DB: seeder boleh menambah setting default yang hilang tanpa mengurangi row yang ada; test merujuk script historis `db-upgrade-v3.1.ps1`.
- WordPress image override: harus memakai Media Library aktif dan file yang direferensikan dilindungi; route khusus tersedia.
- Shield filter `superadminOnly` harus tetap terdaftar.

### `tests/unit/ObjectRegistryContractTest.php`
- Berisi 12 test kontrak registry objek, lock transaksi, referensi media, dan rendering publik.
- Attach/delete objek diserialisasi dengan row lock; Page Editor mengunci halaman sebelum mutasi; restore objek mengunci tipe dan objek lalu memvalidasi trusted source.
- Tipe master nonaktif tidak boleh di-attach atau dirender publik; picker dan daftar objek memperlihatkan status tipe master efektif.
- Restore blok halaman mengunci page, jenis objek, instance objek, dan blok sebelum validasi/restore; transaksi rollback/commit diuji secara statis.
- Referensi item/media: insert item mengunci objek/jenis; media restore/delete mengunci row; rich text mengunci media dan menyimpan junction `halaman_blok_media`.
- Pengaturan identitas media mengunci file sebelum menyimpan Settings, memakai named lock dan finally release.
- Renderer publik menerima konteks halaman; tautan lokal datatable mensyaratkan HTTPS.
- Registry test menguji tujuh jenis aktif, JSON schema/default valid, kode renderer cocok, dan file view tersedia.
- Daftar tujuh jenis yang diharapkan sama dengan test HalamanModuleContractTest; `embed_html` tidak tercantum. Perlu dibandingkan dengan registry/seeder aktif sebelum menyimpulkan apakah ini celah atau tipe khusus di luar daftar tujuh.


## 44. Batch 26 — Feature tests dan database integration tests

### `tests/database/GoogleDriveAlbumSyncServiceTest.php`
- Berisi tujuh integration test untuk sinkronisasi album Drive.
- Menguji foto folder tepercaya yang dapat dibaca publik, persetujuan/availability file, permission publik yang ditemukan pada halaman API berikutnya, dan kegagalan permission API.
- Memastikan kegagalan API atau perubahan folder tepercaya ketika remote read sedang berlangsung tidak menimpa snapshot lama.
- Menguji advisory lock per sumber agar dua proses sync bersamaan tidak berjalan tumpang tindih.

### `tests/feature/AdminAccessTest.php`
- Menguji halaman login dapat dibuka, pengunjung anonim diarahkan ke login saat membuka Manager, dan Operator dapat membuka dashboard.
- Memastikan ringkasan workspace ditampilkan dan Operator tidak dapat mengelola user/menu atau membuka dashboard sistem Super Admin.
- Menguji hitungan Super Admin berdasarkan kolom group Shield dan mengabaikan akun deleted/inactive.

### `tests/feature/HalamanManagementTest.php`
- Berisi 44 feature test untuk siklus halaman, role, Page Editor, rich text, Media Library, SEO routing, dan audit.
- Menguji publish/unpublish, template halaman, submenu navigasi, preview draft tanpa publish/cache, daftar halaman, dan pembatasan akses Super Admin.
- Rich text: upload/insert gambar hanya dari Media Library, relasi inline media tetap sinkron, sanitasi output mempertahankan markup lama yang aman dan membuang active content, save–reopen–preview–public render, dan audit blok.
- Media: proteksi hapus file yang direferensikan blok/organisasi/override WordPress; verifikasi byte image dan MIME fisik; batas ukuran/dimensi; penolakan path traversal dan metadata palsu; metadata update, soft delete, restore dengan validasi file fisik; pencarian/pagination.
- Page Editor: upload/pencarian media, restore blok terhapus, reorder/toggle/detach object, invalid action tidak memutasi data, dan rich text native.
- Halaman: create/update slug, batas kedalaman 4 segmen, slug reserved, canonical URL HTTP(S), redirect permanen langsung tanpa chain, halaman landing menggunakan editor bersama tetapi tidak dapat dihapus.
- Transaksi: kegagalan insert audit harus rollback update halaman dan create tahun; soft-delete/restore menulis audit; restore halaman selalu kembali sebagai Draft.

### `tests/feature/ItemKontenManagementTest.php`
- Berisi 17 feature test untuk pengelolaan item Datatable dan Kalender.
- Menolak jenis objek master nonaktif; tautan kelola item harus scoped ke objek aktif yang tepat.
- Dataset WordPress read-only dan mutasi ditolak.
- Datatable: form/persist mengikuti konfigurasi kolom, label/values daftar mengikuti konfigurasi, slug dinormalisasi, urutan baru otomatis dan dapat diedit, jumlah kolom/opsi dibatasi sesuai schema.
- Kalender: field tautan informasi agenda, tanggal mulai wajib, validasi rentang, edit/soft-delete/restore dalam scope objek; ID objek lain tidak dapat dipakai untuk mutasi.
- Profil dokumen: tautan Google Drive wajib hanya untuk item publish dan tidak memakai attachment Media Library; profil non-dokumen menolak rentang tanggal invalid.

### `tests/feature/ObjekManagementTest.php`
- Berisi 34 feature test untuk CRUD reusable object, registry typed fields, validasi, preview, page attachment, dan sinkronisasi album.
- Datatable: default registry dipakai saat opsi kosong, tampilan kartu WordPress, konfigurasi sorting, maksimum delapan kolom.
- CTA: internal route aman, aksesibilitas text, URL eksternal hanya HTTP/HTTPS, skema berbahaya dan protocol-relative ditolak.
- Grafik: label grafik khusus, pasangan label/nilai, legend, validasi pasangan, pie nonnegatif, nested array ditolak tanpa warning/persistensi, preview sama dengan renderer publik.
- Statistik: mode manual/SAPA, snapshot authoritative, overview SAPA, field form yang relevan, penolakan nilai non-finite.
- Lifecycle object: tipe tidak dapat diubah setelah dibuat; typed value invalid ditolak; objek dengan referensi blok aktif/nonaktif/terhapus atau item tidak dapat dihapus; object tanpa referensi dapat soft-delete/restore.
- Page Editor: attach reusable object melalui blok, pembuatan instance dari editor kembali ke editor tanpa otomatis membuat placement; invalid return page tidak boleh redirect arbitrary; object/jenis master nonaktif ditolak.
- Album: Operator melihat panel sync/status; endpoint menolak objek non-album dan sumber di luar trusted registry.

### `tests/feature/PublicPageRenderingTest.php`
- Berisi 40 feature test rendering publik dan routing.
- Halaman: hanya publish aktif yang tampil; draft/deleted tidak publik; redirect slug lama menuju halaman publish; redirect invalid/self-reference/destination draft/deleted menjadi 404; nested slug didukung.
- Blok: urutan dan status aktif dihormati; rich text tersanitasi; CTA menolak destination unsafe.
- Datatable: pencarian/pagination, sort direction, tanggal tanpa tanggal di akhir, link unsafe tidak menjadi href, attachment hanya tersedia bila verified dan belum deleted.
- Grafik: bar/line/pie, data invalid/uneven, label kosong/panjang, kategori penuh di luar SVG, preview memakai pasangan tervalidasi, nilai ekstrem tetap dalam geometri valid.
- Statistik SAPA tidak fallback ke nilai manual stale; mockup tidak dirender; placeholder mockup tidak terpublikasi setelah konversi halaman.
- Kalender: link agenda aman, hanya agenda aktif/publish, urutan kronologis, multi-day, grid bulanan desktop dan agenda mobile, rentang event lintas bulan.
- Landing: canonical beranda tetap memakai shell landing walau flag mockup legacy; presentasi kurasi mempertahankan urutan blok tersimpan; menghilangkan duplikasi portal, rich text, serta orphan contact/statistics; statistik manual nyata dipertahankan dan preview dapat menampilkan objek mockup.
- Root menggunakan landing atau empty state aman, bukan welcome page framework. Album/embed punya placeholder aman ketika integrasi unavailable; album hanya menampilkan foto publik dari folder tepercaya; embed memakai iframe responsive dengan frame policy scoped.
- Test terakhir memastikan urutan presentasi berita sebelum program tidak mengubah urutan blok yang tersimpan.

## 45. Batch 27 — Unit test tambahan dan kontrak CSP

### `tests/unit/HealthTest.php`
- Dua test dasar framework untuk memastikan APPPATH terdefinisi dan baseURL telah diset. Ini pemeriksaan bootstrap, bukan pengujian fitur PPID.

### `tests/unit/MasterRouteAccessTest.php`
- Dua test memastikan pengguna anonim tidak dapat membuka modul Master maupun pengaturan sistem.

### `tests/unit/ObjekV3RegistryContractTest.php`
- Lima test kontrak versi registry objek V3.
- Menetapkan delapan tipe objek terstruktur, termasuk `embed_html`, harus memiliki definisi di controller dan dukungan Page Editor.
- Memastikan field Drive/Embed memakai trusted source registry, opsi Datatable (tabel/kartu dan profil dokumen) dikonsumsi renderer, opsi album/grafik/embed sesuai view.
- Memastikan view objek publik dan Page Editor tidak memakai inline style attributes/properties yang melanggar CSP; media picker memakai class-based styling.
- Memastikan konfigurasi trusted Drive/Embed dibagi sesuai role dan menu sumber tepercaya tersedia.

### `tests/unit/RichTextSanitizerContractTest.php`
- Empat test sanitizer output: nested list, tabel kompleks (caption, scope, rowspan, colspan, tfoot), skema link aman, format semantik dan heading H1–H6.
- Memastikan HTTPS/HTTP/mailto/path internal/fragment dipertahankan; javascript/data/vbscript/protocol-relative/file URL kehilangan href.
- Memastikan output sanitizer idempotent dan atribut style tidak lolos.

### `tests/unit/LandingHeroSlidesTest.php`
- Tiga test decoder slide Hero: null/kosong/JSON malformed/object JSON menghasilkan array kosong; slide simulasi legacy dikenal disupresi; slide yang dibuat Operator tetap dipertahankan.

### `tests/unit/OfficialChannelsSeederContractTest.php`
- Satu test memastikan seeder kanal resmi hanya mengisi setting yang null/kosong dan mempertahankan setiap nilai non-empty yang sudah dikelola CMA.


## 46. Batch 28 — Stylesheet aplikasi dan bridge frontend

### `assets/css/admin.css`
- Stylesheet custom untuk shell admin generik dan halaman autentikasi. Menetapkan palet hijau/emas, typography, card, button, alert, auth form, sidebar, topbar, dashboard metric, panel sinkronisasi, dan footer.
- Menyediakan responsive breakpoints 1100, 760, dan 480 px; sidebar menjadi header ringkas pada mobile, dashboard grid berubah satu kolom, kartu statistik menjadi dua kolom lalu menyesuaikan ukuran.
- File ini bukan stylesheet utama Manager Sneat yang sekarang dipakai layout Manager; tetap menjadi asset admin generik/legacy dan perlu dicatat terpisah dari `ppid-admin.css`.

### `assets/css/landing-page.css`
- Stylesheet komposisi khusus landing yang melengkapi `public-site.css`; tidak menggantikan shared component styling.
- Mengatur section grid 12 kolom, section layanan CTA, kartu berita, CTA program, statistik madrasah, dan kontak.
- Memakai permukaan glassmorphism: translucent background, blur/saturate, highlight tepi, shadow/glow, fallback tanpa backdrop-filter, dan focus state.
- Responsive: layanan/statistik berubah dari grid desktop ke 2/1 kolom; berita 3 kolom ke 2 lalu 1; CTA program dan teks statistik menyesuaikan lebar layar.
- Memiliki aturan khusus placeholder berita tanpa gambar, empat CTA layanan terpusat, panel statistik yang lebih pekat, dan penataan layanan rata tengah sesuai revisi desain.
- Menggunakan class hasil klasifikasi section dari renderer; tidak menentukan isi atau urutan data.

### `assets/css/ppid-admin.css`
- Override tema Sneat untuk branding PPID: logo/brand mark, avatar, catatan menu, status dot, disabled menu, dan ukuran brand.
- Mengatur sidebar/navbar dan perilaku responsive; pada viewport lebih kecil menu disembunyikan/diubah mengikuti pola Sneat.
- Refinement dashboard melalui selector kontekstual: heading, card hover, card header/body, tabel, dan outline button.
- Tidak menggantikan vendor CSS Sneat; dimuat sebagai layer override aplikasi.

### `assets/css/public-site.css`
- Shared design system publik untuk header, brand, CTA header, navigasi desktop/mobile, submenu, skip-link, hero, slider, SAPA dashboard, main/page heading, rich text, object cards, tabel, datatable search/pagination, kartu berita, grafik, agenda/kalender, album/lightbox, mockup note, preview banner, kontak, footer, dan empty/404 state.
- Menyediakan typography, spacing, palette, focus-visible, responsive breakpoints 900/760/520 px, reduced-motion, dan fallback bila backdrop-filter tidak tersedia.
- Mengatur kalender: grid bulanan disembunyikan pada mobile dan agenda kronologis menjadi fallback.
- Mengatur SAPA: KPI, distribusi bintang, layanan, ulasan, panel glass, ukuran teks minimum, ulasan horizontal di mobile, serta revisi layout desktop KPI di atas dan detail panel 1/3 + 2/3.
- Mengatur tabel rich text responsif, overflow horizontal aman, breadcrumb, tinggi empty state 404, reveal transition, dan glass tokens.
- Tidak menyimpan data; seluruh class/selector menerima markup dari view.
- Catatan pemeliharaan: terdapat beberapa blok revisi bertanggal/berlabel R01–R12 dan versi Master CMS v3.5 yang menimpa aturan sebelumnya. Saat mengubah CSS, urutan cascade akhir penting; jangan menghapus blok lama hanya karena ada deklarasi serupa tanpa memastikan efek akhir.

### `assets/js/embed-html-bridge.js`
- Bridge parent-page untuk komunikasi antara iframe Embed HTML internal dan endpoint cache berita WordPress lokal.
- Mengizinkan source message hanya dari iframe dengan origin sama dan path `/embed-html/{id}`; menyimpan `contentWindow` yang lolos pemeriksaan.
- Menerima request type `ppid:wordpress-news:request`, membatasi requestId, page (1–100), per_page (1–24), dan search (100 karakter).
- Mengambil endpoint `api/public/wordpress-news` dengan same-origin credentials, Accept JSON, dan no-store; membungkus error menjadi payload failure.
- Mengirim response type `ppid:wordpress-news:response` ke source iframe. Ini bridge data read-only; tidak memberi akses arbitrary fetch atau endpoint bebas ke iframe.


## 47. Batch 29 — Skema SQL, paket autentikasi, dan patch database

### `database/schema.sql`
- Skema inti PPID untuk MySQL 5.7+/MariaDB 10.4+, charset utf8mb4; payload JSON disimpan LONGTEXT.
- Membuat tabel registry `jenis_objek`, master `tahun`, Media Library `file`, `halaman`, reusable `objek`, dan `item_konten`.
- Navigasi: `menu`, `sub_menu` (termasuk `deleted_with_menu` untuk ownership soft-delete).
- Organisasi: `struktur_organisasi`; SEO routing: `redirect`; pencarian: `indeks_pencarian`; audit: `log_audit`.
- Integrasi WordPress: `wp_cache_post`, `wp_log_sinkron`. Integrasi SAPA: `sapa_metrik`, `sapa_ulasan`, `sapa_log_sinkron`.
- Model placement tunggal: `halaman_blok`; junction inline media: `halaman_blok_media`.
- Google Drive Album: `drive_album_file` dan `drive_album_sync_log` (termasuk folder_id dan index sumber/folder/tanggal).
- FK penting memakai ON DELETE RESTRICT untuk menjaga referensi halaman/objek/media; junction blok-media memakai cascade untuk row blok dan restrict untuk file.
- Script menonaktifkan FK checks selama deklarasi lalu mengaktifkannya kembali. Tidak berisi INSERT data aplikasi.

### `database/vendor-shield.sql`
- Dump skema tabel dependency CodeIgniter Shield dan Settings, bukan tabel domain PPID.
- Tabel Shield: users, auth_groups_users, auth_identities, auth_logins, auth_permissions_users, auth_remember_tokens, auth_token_logins.
- Tabel Settings: settings. Tabel framework: migrations.
- Berisi migration ledger paket Shield/Settings dengan version, class, namespace, time, dan batch.
- Digunakan bersama `database/schema.sql` oleh script reset test/ekspor vendor schema; bukan pengganti migrasi dependency aktif pada runtime.

### `database/patches/001_cms_v3_page_blocks.sql`
- Patch fondasi CMS v3.0 untuk schema lama: mengubah `halaman.jenis_konten_id` menjadi nullable, membuat `halaman_blok` dan `halaman_blok_media`.
- DDL CREATE TABLE IF NOT EXISTS bersifat dapat diulang, tetapi ALTER TABLE awal bukan patch universal; komentar mewajibkan backup dan uji clone/test lebih dahulu.

### `database/patches/002_item_konten_calendar_times.sql`
- Menambahkan `waktu_mulai` dan `waktu_selesai` TIME nullable ke `item_konten`; tidak mengubah data lama.

### `database/patches/003_retire_legacy_page_and_category_schema.sql`
- Patch migrasi satu kali dari model lama ke `halaman_blok`.
- Memindahkan placement `halaman_objek` ke blok objek jika belum ada; menyimpan label kategori lama ke ringkasan item; menghapus FK/kolom taxonomy lama dan tabel `halaman_objek`, `jenis_konten`, `kategori_data`.
- Dibungkus transaksi; komentar menyebut users/auth/settings tidak disentuh. Operasi destruktif untuk schema legacy dan memerlukan backup terverifikasi.

### `database/patches/004_google_drive_album_snapshot.sql`
- Membuat snapshot tabel `drive_album_file` dan log `drive_album_sync_log` bila belum ada.
- Log patch awal tidak memiliki `folder_id`; identitas folder ditambahkan oleh patch 008.
- Tidak mengubah user, auth, settings, atau konten existing.

### `database/patches/005_sapa_public_reviews_snapshot.sql`
- Membuat tabel cache ulasan publik `sapa_ulasan` dengan unique source order dan index urutan.

### `database/patches/006_item_konten_tautan.sql`
- Menambahkan kolom `item_konten.tautan VARCHAR(2048)` hanya jika belum tersedia melalui pemeriksaan information_schema dan prepared DDL.

### `database/patches/007_submenu_restore_ownership.sql`
- Menambahkan `sub_menu.deleted_with_menu` jika belum tersedia. Flag membedakan submenu yang ikut terhapus bersama parent menu dari submenu yang dihapus mandiri.

### `database/patches/008_drive_sync_log_folder_identity.sql`
- Menambahkan `drive_album_sync_log.folder_id` nullable jika belum ada dan index `(source_key, folder_id, created_at)`.
- Row historis tetap NULL karena identitas folder asal tidak dapat direkonstruksi secara andal.

### `database/patches/009_cleanup_mockups_and_seed_informasi_berkala.sql`
- Patch data konten idempotent untuk DB aplikasi `ppid`; bukan schema reset.
- Dalam transaksi, menghapus placement rich-text yang ID-nya ditentukan hanya jika teksnya menyebut simulasi/contoh; menghapus placement dan item pada placeholder objek 75–84 selain objek 81; menghapus objek placeholder yang ditandai mockup.
- Mempertahankan CTA instance 50–73 dan 85–98, mengoreksi flag mockup menjadi false tanpa menghapus placement/tombol.
- Membersihkan item simulasi objek 81; mengganti disclaimer simulasi pada blok halaman 60 dengan pengantar faktual; mengatur objek 81 sebagai tabel dokumen dengan kolom judul/tautan dan profil tanpa attachment.
- Menambahkan item dokumen 3–38 hanya bila slug atau judul belum ada; 38 baris diharapkan. Item 1–2 yang sudah ada dipertahankan.
- Post-condition SQL menghitung jumlah item aktif, memeriksa objek 81, dan menghitung placeholder tersisa.
- Operasi delete/update bersifat spesifik ID/rentang; jangan dijalankan ulang pada database berbeda tanpa memeriksa ID dan identitas objek yang menjadi target. File berisi tautan Drive dan nama dokumen resmi yang ditentukan sebagai data sumber.


## 48. Batch 30 — Root config, CI workflow, dan fixture migrasi

### `.env.example`
- Template environment lokal: development, baseURL, database aplikasi `ppid`, database test `ppid_test`, MySQLi.
- Menyediakan path opsional service-account JSON di luar repo dan variabel bootstrap Super Admin.
- Mengingatkan .env aktual dan credential tidak boleh masuk Git; password Super Admin hanya diisi lokal sebelum seeding.

### `.github/workflows/ci.yml`
- Workflow GitHub Actions bernama PPID Foundation CI; berjalan pada push ke main/tahap-* dan PR ke main; concurrency mencegah run pada ref yang sama dibatalkan otomatis.
- Matrix database: MariaDB 10.4 dan MySQL 5.7; runner Ubuntu; service database khusus `ppid_test`.
- Validasi Node 22 untuk inline JS editor; PHP 8.2 dengan intl, mbstring, mysqli, curl, gd, zip, fileinfo dan pcov.
- Parse syntax tiga script PowerShell: db-reset, db-upgrade-v3.1, db-seed-test.
- Menjalankan composer validate/install dari lock file; memeriksa vendor/.htaccess.
- Menulis .env CI dengan database test terisolasi dan kredensial Super Admin sementara yang dibuat saat workflow berjalan.
- Reset test DB dari SQL artifacts; menguji migrasi legacy v3.0 dengan fixture dan patch 003; memeriksa tabel/kolom legacy hilang, dua placement berhasil migrasi, dan label kategori lama dipertahankan.
- Menjalankan DatabaseSeeder dua kali; membandingkan row counts untuk idempotensi; memverifikasi 30 tabel, count seed 7 menu/29 submenu/0 tahun/8 jenis objek/35 halaman/2 objek/2 blok/0 organisasi/0 indeks; item konten kosong; canonical landing draft mockup; tidak ada halaman mockup publish; relasi menu valid; tidak ada jenis objek aktif di luar delapan kode; akun Super Admin tepat satu; seluruh JSON payload valid.
- Menjalankan PHP lint seluruh file PHP di app/tests dan PHPUnit.
- Catatan: nama workflow “Foundation CI” tetapi cakupannya telah meliputi fitur CMS, integrasi, schema dan feature test. Konfigurasi ini dibaca, bukan dijalankan dalam sesi ini.

### `.gitignore`
- Mengabaikan OS/IDE files, .env, phpunit.xml lokal, backup, runtime writable, logs, sessions, uploads, debugbar, coverage/build, vendor kecuali vendor/.htaccess, dan file export sementara.
- Mengizinkan placeholder directory index dan uploads .htaccess/.gitkeep.
- Mencegah dump database dan artefak runtime masuk repository.

### `.htaccess`
- Hardening root Apache: Options -Indexes, ServerSignature Off.
- Rewrite menolak akses ke app, writable, vendor, tests, database, scripts, docs, build; menolak dotfiles kecuali .well-known; menolak ekstensi env/ini/log/sql/dist/lock/backup.
- Route existing file/directory langsung; request lain diteruskan ke index.php; meneruskan Authorization header.
- Menyediakan deny rules untuk Apache 2.4 dan versi lama, serta fallback ErrorDocument 404 bila mod_rewrite tidak tersedia.

### `AGENTS.md`
- Instruksi kerja agent: baca ringkasan AI, Master CMS, STATUS; Master CMS menjadi acuan normatif; main-only; penempatan tunggal `halaman_blok`; teks kaya native; trusted allowlist Drive/Embed; dummy hanya development bertanda; role checks route/controller; test DB terpisah; larangan commit rahasia/runtime; klaim test hanya berdasarkan hasil aktual; update STATUS/CHANGELOG dan Master jika keputusan normatif berubah.
- Dokumen ini adalah instruksi repository yang membatasi workflow, bukan implementasi aplikasi.

### `README.md`
- README pengantar CodeIgniter 4 PPID, stack, workflow main-only, prosedur test, dan prosedur upgrade schema.
- Menyebut Master CMS v3.3 dan Plan Refactoring v3.1 serta command upgrade `db-upgrade-v3.1.ps1`.
- Catatan konsistensi: README mengandung rujukan versi/prosedur historis. Jangan menjadikannya otoritas jika bertentangan dengan Master CMS dan STATUS terkini; AGENTS.md secara eksplisit menetapkan Master sebagai satu-satunya acuan normatif.

### `composer.json`
- Mendefinisikan PHP ^8.2, CodeIgniter ^4.7, Shield ^1.5, Settings ^2.1, HTMLPurifier ^4.19; dev dependencies Faker, vfsstream, PHPUnit ^10.5.16.
- PSR-4 App dan Config; Tests Support hanya untuk autoload-dev; exclude migration classmap; Composer test script menjalankan PHPUnit.

### `phpunit.dist.xml`
- Bootstrap PHPUnit dari CI4 vendor test bootstrap; suite App mencakup direktori tests.
- Mengaktifkan strict output/risky/warning failure; coverage Clover/HTML/PHP/text ke build/logs.
- Source coverage mencakup app, mengecualikan Views dan Routes.
- Mengatur baseURL dan database.tests ke `ppid_test`; database aplikasi default tidak ditetapkan sebagai target suite.
- Menetapkan konstanta HOMEPATH, CONFIGPATH, PUBLICPATH dan menonaktifkan scream deprecations.

### `index.php`
- Front controller web CodeIgniter; memeriksa PHP minimal 8.2, menetapkan FCPATH/chdir, memuat app Config Paths, lalu menjalankan Boot::bootWeb.

### `preload.php`
- Contoh OPcache preload bawaan CodeIgniter; memuat framework system dengan daftar direktori/file yang dikecualikan, bootstrap Boot, lalu require_once file PHP terpilih.
- Bukan proses runtime request normal; hanya aktif bila dikonfigurasi melalui opcache.preload.

### `robots.txt`
- Mengizinkan semua crawler dan menetapkan sitemap ke `https://mtsn4jombang.sch.id/sitemap.xml`.
- Ini nilai literal dalam file; sitemap controller juga membuat route dinamis. Perlu diperiksa konsistensi domain saat domain deployment berubah.

### `spark`
- Front controller CLI CodeIgniter; menolak PHP-CGI, memeriksa PHP minimal 8.2, mengaktifkan error display CLI, menetapkan FCPATH ke public, memuat Paths dan menjalankan Boot::bootSpark.

### `database/fixtures/legacy-v3.0-migration.sql`
- Fixture schema minimal MySQL/MariaDB untuk menguji patch 003.
- Membuat tabel legacy jenis_konten/kategori_data/halaman_objek dan FK legacy, bersama tabel halaman/objek/halaman_blok/item_konten.
- Memasukkan dua placement lama, satu placement blok existing, dan satu item dengan kategori/ringkasan; CI menguji migrasi placement dan pelestarian kategori sebagai ringkasan.
- Data ini fixture test, bukan data produksi atau seed default aplikasi.


## 49. Batch 31 — Script template Sneat dan utilitas build

### `builds`
- Script CLI bawaan CodeIgniter untuk mengubah dependency framework antara release stabil ^4.7, branch development, atau next minor ^4.8-dev.
- Mengubah composer.json minimum-stability/repository/require dan path vendor di Paths.php/phpunit config; setelah itu meminta composer update.
- Script ini dapat memodifikasi beberapa file konfigurasi project. Bukan script build PPID harian; jangan jalankan tanpa tujuan eksplisit.

### `assets/sneat/css/demo.css`
- CSS demo Sneat untuk contoh brand, spacing, layout demo, navbar dan dropdown. Bukan stylesheet utama halaman Manager PPID.

### `assets/sneat/js/config.js`
- Mengisi global `window.config` dengan palette, background, border, font dan warna tema yang dibaca dari `window.Helpers.getCssVar`.

### `assets/sneat/js/extended-ui-perfect-scrollbar.js`
- Inisialisasi contoh Perfect Scrollbar pada elemen vertical/horizontal/both-scrollbars jika elemen tersebut ada.

### `assets/sneat/js/form-basic-inputs.js`
- Contoh demo checkbox indeterminate pada elemen `#defaultCheck2`. Tidak ditemukan sebagai dependency fitur PPID inti.

### `assets/sneat/js/main.js`
- Inisialisasi layout Sneat: class iOS, menu vertical, scroll ke menu aktif, toggle collapsed menu, hover menu delay, menu shadow, Bootstrap tooltip, accordion state, auto-update layout, password toggle, speech-to-text, dan collapsed state desktop.

### `assets/sneat/js/pages-account-settings-account.js`
- Contoh halaman account settings: preview image upload dengan object URL dan reset image/file input. Bukan form user Manager PPID yang sudah dibangun sendiri.

### `assets/sneat/js/ui-modals.js`
- Demo modal video YouTube: memasang source autoplay pada iframe saat trigger diklik dan mengosongkan source saat modal ditutup. Selector modal diharapkan ada pada halaman demo.

### `assets/sneat/js/ui-popover.js`
- Inisialisasi Bootstrap Popover untuk elemen data-bs-toggle=popover; konfigurasi template menyetel html true dan sanitize false. Hanya aman dipakai pada konten yang sepenuhnya dipercaya.

### `assets/sneat/js/ui-toasts.js`
- Demo toast Bootstrap dengan pilihan tipe/posisi, membuat toast saat tombol demo ditekan, dan dispose instance sebelumnya. Bukan alur notifikasi domain PPID.

### Aset Sneat lain yang terinventarisasi
- `assets/sneat/vendor/css/core.css`: core CSS Sneat/Bootstrap (±800 KB).
- `assets/sneat/vendor/css/pages/page-auth.css`, `page-icons.css`, `page-misc.css`: CSS halaman autentikasi, ikon, dan miscellaneous.
- `assets/sneat/vendor/fonts/iconify-icons.css`: stylesheet font/iconify (±1.28 MB).
- `assets/sneat/vendor/js/bootstrap.js`, `helpers.js`, `menu.js`: runtime Bootstrap dan helper/menu Sneat.
- `assets/sneat/vendor/libs/jquery/jquery.js`, `popper/popper.js`, `perfect-scrollbar/perfect-scrollbar.js` dan CSS-nya: dependency UI.
- `assets/sneat/vendor/libs/apex-charts/apexcharts.js` dan CSS: library chart; file aplikasi grafik publik sendiri menggunakan SVG renderer.
- `assets/sneat/vendor/libs/highlight/highlight.js` dan CSS: syntax highlighting; `masonry.js`: layout masonry.
- `assets/sneat/js/dashboards-analytics.js`: skrip contoh dashboard analytics Sneat; `assets/sneat/js/main.js` merupakan layout bootstrap utama.
- File PNG/JPG/ICO dalam `assets/sneat/img/` adalah gambar/avatar/background/ilustrasi/logo/brand demo dan favicon template. File-file tersebut adalah binary asset, bukan source PHP/JS; inventarisasi berdasarkan path dan tipe, bukan klaim bahwa pixel/image content telah dianalisis.
- Aset vendor Sneat merupakan library/template pihak ketiga yang dipakai sebagai dependency UI. Jangan mencampur fungsinya dengan kode bisnis PPID; perubahan khusus aplikasi sebaiknya berada pada stylesheet/skrip custom.


## 50. Batch 32 — Dokumen arah kerja dan Master CMS aktif

### `docs/00-ringkasan-ai.md`
- Peta sumber kebenaran proyek: MASTER-CMS v3.7 sebagai acuan normatif tunggal; STATUS untuk pekerjaan/commit/verifikasi; CHANGELOG untuk riwayat; dokumen panduan, desain data, menu, dan open questions sebagai turunan.
- Menetapkan invariants: `halaman_blok` satu-satunya sumber susunan konten; tidak ada konten dummy publik; satu shell/stylesheet publik untuk landing dan halaman dinamis; uji desktop/tablet/mobile; hindari override CSS historis.
- Merangkum status visual Green Glass, renderer landing yang mengurutkan presentasi tanpa mengubah urutan data, status CI/browser acceptance, dan pekerjaan Teks Kaya V2.
- Dokumen ini menyebut Master CMS v3.7 bertanggal 21 Desember 2026. Ini mengoreksi README yang masih menyebut v3.3.

### `docs/MASTER-CMS.md`
- Spesifikasi normatif tunggal versi 3.7 tanggal 21 Desember 2026, 645 baris; menggantikan spesifikasi lama. Kode/schema lama adalah bukti kondisi, bukan sumber kebutuhan.
- Invarian transaksi: Settings group + audit atomik; roster Super Admin dikunci sebelum hapus/turun role; attach dan delete Objek mengunci row Objek yang sama; operasi multi-tabel diaudit dalam transaksi; renderer menerima konteks Halaman; tautan Datatable hanya path internal atau HTTPS dan divalidasi saat simpan/render.
- Mengatur tujuan CMS/CMA/CDA, prinsip tanpa konten dummy, fase pembangunan CMS dan pengisian website, reset konten lama dengan proteksi akun/auth/settings/secret, dan larangan taxonomy kategori Berkala/Serta Merta/Setiap Saat/Dikecualikan.
- Arsitektur Page Editor: `halaman_blok` tunggal, Teks Kaya native, inline image via `halaman_blok_media`, reusable Objek Library, modal picker, dan create-from-page yang sekaligus attach dalam satu transaksi.
- Teks Kaya V2 merupakan target bertahap, bukan klaim fitur yang sudah selesai: toolbar penuh, schema/allowlist, sanitasi, tabel/galeri, group/columns, interaksi, aksesibilitas, round-trip, browser tests, dan POC editor lokal sebelum migrasi.
- Spesifikasi delapan tipe Objek: CTA, Datatable, Grafik, Statistik, Kalender, Album Foto Drive, Embed Internal, Embed HTML. Embed HTML tepat satu file mandiri maksimum 5 MB, di luar public, sandbox scripts-only tanpa same-origin/form/top-navigation, CSP terbatas, CDN hanya allowlist, dan bridge data internal terkontrol.
- Integrasi WordPress/SAPA/Drive dipisahkan dari Objek presentasi: adapter, validasi payload, snapshot/cache, TTL, stale-if-error, lock per sumber, dan request publik hanya membaca cache lokal.
- Landing menggunakan shell/renderer/Page Editor yang sama, komposisi Hero split + SAPA, section yang dikurasi, data nyata, empty state, satu sumber menu, dan tidak boleh ada konten/angka/kontak yang direka.
- Bagian 18 menetapkan Green Glass visual system, SAPA, CTA, section, shell global, navigasi desktop/mobile, reveal/reduced-motion, dan acceptance visual; bagian 19 mengunci picker, create-and-attach, Embed HTML, Tahap A legacy Teks Kaya, sitemap dan social sharing.
- Dokumen memuat riwayat versi dan invarian lanjutan untuk lock, restore, trusted source, schema renderer, media references, CSP, dan SEO. Ini acuan utama saat melakukan pekerjaan kode berikutnya.

### `docs/STATUS.md`
- Log status dan riwayat implementasi yang sangat panjang (1.117 baris), berisi commit, file berubah, test/CI, langkah deployment, risiko dan batas acceptance.
- Bagian teratas (21 Desember 2026) mencatat pemilih visual OG, social preview PNG 1200×630, bridge berita WordPress untuk Embed HTML, dashboard admin, paste Word/Excel, responsive layout, rich text table, audit Teks Kaya V2, Embed HTML satu file, branding SPMB, rebuild frontend, revisi SAPA/landing, integrasi, serta sitemap.
- Status berulang kali membedakan code committed dari acceptance browser; banyak entri menyatakan screenshot desktop/tablet/mobile, CI terbaru, deploy, atau WhatsApp debugger masih perlu diverifikasi.
- Ada catatan historis berlapis tanggal 19–21 Desember dan beberapa blok status lama; saat menentukan status terkini gunakan bagian paling atas/terbaru, jangan menyimpulkan dari heading lama di bagian bawah.
- Master §19.4 menegaskan commit implementasi bukan acceptance otomatis dan Teks Kaya V2 belum selesai.


## 51. Batch 33 — Dokumen turunan awal dan status historisnya

### `docs/01-identitas-lingkup.md`
- Dokumen identitas awal proyek, identitas madrasah, visi, struktur organisasi, sejarah, ruang lingkup, dan peran.
- Masih memuat seed awal dan referensi 2021/2026. Konten institusi di dalamnya tidak otomatis menjadi seed aktif; harus mengikuti DATA-MENU-HALAMAN-SEED dan Master v3.7.

### `docs/02-aturan-dasar-cms.md`
- Prinsip awal CMS: content-as-data, pemisahan konten/struktur/presentasi, reusable object, konfigurasi, single source of truth, role-based governance, audit, rezim halaman, dan relasi entitas.
- Dokumen awal ini menjadi bahan sejarah; model aktual sekarang mengikuti Master v3.7 dan schema kanonik.

### `docs/03-model-konten.md`
- Rancangan model konten generasi awal: Halaman, Objek, relasi halaman_objek, Item Konten, Kategori Data, Tahun, registry jenis objek.
- Mengandung model taxonomy/placement legacy yang sudah diganti oleh `halaman_blok` tunggal dan keputusan penghapusan kategori. Jangan jadikan relasi legacy sebagai implementasi aktif.

### `docs/04-aturan-per-area.md`
- Aturan awal per area: landing, halaman dinamis, navigasi, Drive, media, WordPress, SAPA, external links, soft delete, kategori/tahun, pencarian, SEO/redirect, responsive, security, detail item, halaman sistem.
- Beberapa ketentuan integrasi dan kategori berasal dari arsitektur awal; rekonsiliasi ke Master v3.7 sebelum implementasi.

### `docs/05-hak-akses-role.md`
- Matriks awal Super Admin dan Operator. Super Admin punya akses sistem/pengguna/menu/settings; Operator mengelola konten.
- Beberapa kewenangan lama menyebut kategori/tahun/organisasi; hak aktif saat ini mengikuti Master dan controller/route yang benar-benar diimplementasikan.

### `docs/06-aturan-teknis.md`
- Spesifikasi awal PHP 8.2, ekstensi, MariaDB/MySQL, Apache, Composer, struktur shared hosting, cache, timeout, backup, dan web-cron.
- Mencatat asumsi environment lokal dan hosting historis; versi runtime deployment harus diverifikasi aktual.

### `docs/07-konten-awal-mockup.md`
- Dokumen awal mengusulkan instalasi berisi mockup, menu/halaman/objek/organisasi/visi.
- Ini bertentangan dengan Master v3.7 yang melarang konten dummy publik dan seed editorial. Jangan gunakan daftar mockup lama sebagai data default aktif; fixture hanya di DB test.

### `docs/08-daftar-keputusan-final.md`
- Rekap keputusan proyek awal (CMS CMA+CDA, Excel sebagai acuan awal, landing tetap, halaman dinamis, reusable object, dan lainnya).
- Bersifat historis/rekap; bila berbeda dengan Master v3.7, Master yang berlaku.

### `docs/09-yang-tidak-boleh-dilakukan-ai.md`
- Larangan AI awal: jangan hardcode taxonomy/tahun/SAPA/menu/jenis konten; jangan duplikasi objek; jangan membuat form permohonan/pengaduan; dokumen Drive tidak diupload ke server.
- Prinsip keamanan dan no-fabrication masih relevan, tetapi rincian aktif ditentukan Master v3.7.

### `docs/10-panduan-kerja-ai.md`
- Siklus kerja: baca AGENTS/ringkasan/Master/STATUS, periksa HEAD dan perubahan, telusuri data→controller/service→renderer/view→CSS→test, perbaiki akar masalah, tambah regression test, gunakan ppid_test, periksa diff/secret, commit main, update STATUS/CHANGELOG.
- Menetapkan acceptance Page Editor, Album Foto, Embed Internal, Landing Page, dan verifikasi. Panduan ini harus diterapkan bersama instruksi AGENTS.

### `docs/11-struktur-menu-halaman.md`
- Struktur menu/halaman hasil Excel versi arsip v2.4: 8 grup menu, 35 halaman, 33 submenu, 2 menu langsung; memetakan nama/kode/slug dan arahan isi.
- Dokumen ini diberi label arsip v2.4. Master v3.7 menunjuk DATA-MENU-HALAMAN-SEED.md sebagai acuan aktif; jangan menganggap seluruh seed lama masih valid tanpa rekonsiliasi.

### `docs/12-skema-database.md`
- Desain database generasi awal: konvensi, diagram relasi, registry, konten, taxonomy/file, navigasi, organisasi, sistem, integrasi, auth/settings, aturan data, uploads, patch/seeder tanpa migrasi CI4, akses, kompatibilitas MySQL/MariaDB.
- Diagram awal masih menampilkan `halaman_objek` dan `kategori_data`; schema aktual saat ini memakai `halaman_blok` dan tidak mengaktifkan taxonomy kategori. Gunakan database/schema.sql dan Master v3.7 sebagai rujukan aktif.

### `docs/13-kontrak-integrasi.md`
- Kontrak integrasi generasi awal untuk Drive (parse link tanpa OAuth), WordPress API, SAPA, external links dan web-cron.
- Desain Google Drive Album saat ini telah berevolusi menjadi Drive API/service account, trusted folders, public-reader permissions, snapshot, dan sync log; WordPress/SAPA kini adapter+cache sesuai Master.

### `docs/14-desain-ui.md`
- Design system awal: warna, kerangka Opsi B, komponen, struktur menu admin Sneat, editor/library, accessibility, aset dan kedalaman visual.
- Bagian awal dapat berbeda dari revisi Green Glass normatif pada Master §18. Ikuti Master untuk implementasi visual terbaru.

### `docs/15-alur-kerja-repo.md`
- Workflow main-only: periksa main, jangan menimpa perubahan, unit perubahan terukur, jalankan lint/test, commit/push, laporkan SHA dan bukti, pemilik proyek pull/test.
- Menetapkan perlindungan database, rahasia, dan lingkungan lokal. Selaras dengan AGENTS pada prinsip main-only dan tidak mengarang hasil verifikasi.


## 52. Batch 34 — Analisis repository, model data, integrasi, dan editor

### `docs/ANALISA-LENGKAP-REPO-KODING-2026-12-20.md`
- Audit statis repository per 20 Desember 2026: peta source, alur publik/Manager, tujuh tipe Objek yang dikenal saat audit, schema, security, integrations, risiko, dan rencana penutupan.
- Mencatat batas audit secara eksplisit: bukan pengganti PHPUnit/CI/browser. Baseline commit audit historis, perlu diperbarui bila dipakai untuk keputusan kondisi HEAD saat ini.

### `docs/AUDIT-REPO-MENYELURUH-2026-12-20.md`
- Laporan audit historis yang merekam CI failure pada baseline lama, masalah CSP Embed Internal, kedalaman slug, patch SQL, konsistensi migrasi, coverage integration tests, dan ketidaksinkronan dokumen.
- Berisi adendum tindak lanjut CI #1361, akses Operator, WordPress origin, dan perbaikan selanjutnya. Temuan di dalamnya bukan otomatis bug aktif saat ini; cocokkan dengan source/tes terbaru.

### `docs/CATATAN-INVENTARIS-OBJEK-CMS-2026-12-21.md`
- Inventaris tipe Objek aktual per 21 Desember: delapan kode terdaftar termasuk Embed HTML, fungsi field/pengelolaan, ketidaksinkronan dokumentasi, mapping file, dan tindak lanjut.
- Penting sebagai bukti bahwa test kontrak lama yang hanya menyebut tujuh jenis tidak mencerminkan registry delapan jenis saat ini.

### `docs/DATA-MENU-HALAMAN-SEED.md`
- Dokumen aktif turunan Master untuk struktur menu, submenu, halaman, slug, urutan, komposisi blok, kebutuhan Objek/sumber data, dan aturan seed.
- Menetapkan bahwa seed menyediakan kerangka kosong serta integrasi live, tidak membuat naskah/angka/berita/agenda/prestasi/CTA/dokumen simulasi. Data resmi yang belum ada diminta pada fase pengisian.
- Berisi inventaris menu/halaman dan acceptance checklist. Sumber data ini lebih mutakhir daripada struktur menu arsip v2.4.

### `docs/DESAIN-MODEL-DATA-v3.0.md`
- Rancangan model data/migrasi v3.0 berisi `halaman_blok`, `halaman_blok_media`, DDL, registry/payload, mapping legacy, backup/rollback, tahapan dan fixture.
- Secara eksplisit arsip desain lama yang perlu direkonsiliasi; baseline dan acuan v3.1 historis tidak mengalahkan Master v3.7.

### `docs/DESAIN-MODEL-DATA.md`
- Desain turunan model data v3.1 yang lebih baru: pemisahan halaman/konten/media/objek/navigasi/integrasi, `halaman_blok` sebagai placement tunggal, Teks Kaya native, dan tabel legacy yang dipensiunkan.
- Menyatakan schema fisik kanonis berada pada `database/schema.sql`; bila narasi berbeda, Master dan schema kanonis yang berlaku. Masih memuat daftar tujuh jenis Objek lama.

### `docs/EDITOR-RICH-TEXT-AUDIT-v3.7.md`
- Audit statis 21 Desember atas editor native contenteditable/DOM Range, PageBlockService, dependency/build, gap terhadap Master §5.6, keamanan, evaluasi native/Quill/Tiptap, urutan implementasi, acceptance gate, dan batas audit.
- Kesimpulan: baseline ada tetapi belum memenuhi Teks Kaya V2. Merekomendasikan POC editor terisolasi dan mempertahankan HTML legacy; belum ada browser acceptance.

### `docs/EDITOR-RICH-TEXT-EVALUATION-v3.0.md`
- Arsip evaluasi kandidat native contenteditable, Quill 2, Tiptap, lisensi, konsekuensi teknis, dan acceptance browser.
- Konteks awal sebelum Master v3.7; gunakan hanya sebagai sejarah, bukan keputusan aktif.

### `docs/GUIDELINE-LANDING-PAGE-DAN-TEMPLATING.md`
- Pedoman turunan desain Landing Page dan halaman dinamis: Opsi B, identitas visual, token, Hero, CTA/berita/program/SAPA/statistik/kontak, pengaturan dashboard, template dinamis, responsive/accessibility, media, data yang harus diminta, dan acceptance.
- Memuat baseline/tahapan historis dan beberapa revisi versi; Master §18 yang paling baru menjadi otoritas visual.

### `docs/INTEGRASI-GOOGLE-DRIVE.md`
- Panduan operasi Album Foto Drive: command `php spark drive:sync-albums`, jadwal Task Scheduler/cron, working directory, Service Account read-only dan penyimpanan credential di luar repo.
- Jadwal pada panduan harus dibaca bersama TTL/lock di Master dan command; command dapat dipanggil periodik tetapi tidak selalu melakukan remote sync bila cache masih fresh.

### `docs/INTEGRASI-SAPA.md`
- Panduan sumber data SAPA agregat dari action publik `ulasanPublik`, tanpa token/admin credential; ulasan individual/array terbaru tidak digunakan pada kontrak agregat awal.
- Menjelaskan pengaturan URL HTTPS Google Apps Script, manual/otomatis sync, privasi, TTL, dan ketahanan snapshot.

### `docs/INTEGRASI-WORDPRESS.md`
- Panduan konektor berita WordPress Matsafour melalui REST API posts publik; field dibatasi, HTML artikel tidak disisipkan, judul/ringkasan jadi teks biasa, tautan HTTPS harus tetap di host Matsafour.
- Menjelaskan cache/scheduler, batas verifikasi dan override gambar lokal per artikel. Endpoint publik PPID membaca snapshot lokal, bukan fetch WordPress langsung.

### `docs/OPEN-QUESTIONS.md`
- Daftar data eksternal dan konten Landing Page yang harus diminta dari pemilik proyek, serta arsip pertanyaan versi lama.
- Header menyebut Master v3.1 sehingga metadata acuannya stale; pertanyaan arsitektur yang sudah diputuskan implementer tidak perlu ditanyakan ulang. Hanya data/credential/izin eksternal yang memang tidak tersedia yang boleh diminta.


## 53. Batch 35 — Rencana, audit, standar UX, dan kontrak Teks Kaya

### `docs/LOG-PENGERJAAN-PERBAIKAN-OBJEK-CMS.md`
- Log kerja berurutan per jenis Objek: aturan eksekusi, siklus, hasil test/CI, dan tindak lanjut Datatable, Kalender, Grafik, Statistik, SAPA, dan perbaikan registry.
- Bagian paling baru memuat CI #2198/#2199 dan uji pemeringkatan SAPA/top-five. Ini log pekerjaan, bukan pengganti Master atau STATUS.

### `docs/PLAN-REFACTORING-v3.0.md`
- Plan refactoring historis untuk arsitektur halaman/blok, registry, media, Drive, Embed Internal, Landing, reset data, acceptance gates, dan test matrix.
- Mengacu Master v3.1 dan daftar tujuh Objek lama; versi v3.0 telah digantikan oleh plan v3.1. Jangan jadikan langkah eksekusi aktif tanpa rekonsiliasi.

### `docs/PLAN-REFACTORING-v3.1.md`
- Plan turunan yang menggantikan plan v3.0, dengan tahap schema/migrasi, seed/navigasi, editor/media, Library, renderer, integrasi, security/acceptance.
- Masih menyebut tujuh Objek dan menyatakan seed data simulasi realistis; ini bertentangan dengan Master v3.7/no-dummy. Gunakan sebagai histori urutan kerja saja, bukan requirement data aktif.

### `docs/PROSEDUR-UPGRADE-DATABASE-v3.1.md`
- Prosedur upgrade schema legacy melalui script PowerShell dan patch 003.
- Menjelaskan risiko DDL implicit commit di MySQL/MariaDB sehingga patch tidak atomik; mewajibkan backup, hentikan writer/scheduler, validasi target, jangan jalankan ulang pada schema parsial, dan verifikasi sesudahnya.
- Prosedur ini historis dan harus dibandingkan dengan schema/master terbaru sebelum dipakai.

### `docs/REFACTORING-2.md`
- Log refactoring generasi awal: mandat, target arsitektur, cache/integrasi, urutan eksekusi, perlindungan DB, dan catatan implementasi WordPress/SAPA/Page Editor/Landing.
- Baseline commit/dump tertulis historis; berguna untuk melacak alasan perubahan, bukan menentukan kondisi HEAD sekarang.

### `docs/REPORT-AUDIT-IMPLEMENTASI-4A-4C-v3.0.md`
- Audit implementasi tahap 4A–4C: endpoint media, paste multiline, atomisitas lifecycle/audit, CRUD Master, matriks role, preview editor.
- Memuat hasil remediasi/CI historis; temuan perlu diverifikasi terhadap implementasi/test terbaru.

### `docs/REPORT-AUDIT-TEKNIS-v3.0.md`
- Audit teknis awal: baseline repository/environment/DB/PHPUnit, inventaris source/schema, dependensi tahap 4A, risiko dan acceptance gate.
- Mengacu Master v3.0 dan commit 18 Desember; arsip sejarah audit, bukan acuan arsitektur aktif.

### `docs/REPORT-PERSIAPAN-4D-v3.0.md`
- Laporan gap awal sebelum implementasi registry/Objek khusus: CTA, Datatable, Grafik, Statistik, Kalender, duplikasi registry, renderer, reuse, taxonomy, keamanan, role dan tes.
- Snapshot historis 19 Desember; kode aktual dan Master v3.7 lebih baru.

### `docs/STANDAR-UX-LIBRARY-OBJEK-v3.0.md`
- Standar UX operator untuk Library Objek: form, label/bantuan/validasi, pola input data, preview, advanced settings, navigation/picker, acceptance tugas operator per tipe.
- Mengacu tujuh jenis Objek dan Master v3.0; perlu dibaca sebagai pedoman historis kecuali bagian yang tetap konsisten dengan Master v3.7.

### `docs/START-POINT-PPID-CMS-v3.0.md`
- Titik awal operasional refactoring: baseline repo/dump, data sistem dilindungi, arsitektur v3.0, implementasi yang ada, gap Tahap 4C, risiko reset dan urutan kerja.
- Snapshot awal 18 Desember dan dump lama; tidak boleh dipakai untuk menyimpulkan isi DB saat ini.

### `docs/STRUKTUR-MENU-AWAL-WEBSITE.md`
- Struktur menu awal final dari koreksi pemilik proyek pada 18 Desember, berisi hierarki dan batas nama/relasi.
- Menegaskan slug, URL, naskah dan data resmi yang belum diberikan tidak boleh ditebak. Digantikan sebagai acuan operasional seed oleh DATA-MENU-HALAMAN-SEED.md jika ada perbedaan.

### `docs/TAHAPAN-PERBAIKAN-OBJEK-CMS.md`
- Urutan tahap perbaikan Objek: kontrak/picker, Datatable, Kalender, Grafik/Statistik, Album Drive, Embed Internal, Embed HTML, CTA, acceptance lintas Objek.
- Menegaskan satu tahap harus menghasilkan kode dapat dipakai, tes dan commit; audit/dokumentasi saja tidak dihitung selesai; fixture hanya DB test.
- Dokumen ini menyatakan urutan kerja, tetapi status aktual setiap tahap harus dicek pada LOG/STATUS dan CI.

### `docs/TEKS-KAYA-CONTENT-CONTRACT-v1.md`
- Kontrak baseline konten HTML legacy: model penyimpanan, elemen yang diizinkan, link, inline image, fixture minimum, Tahap A acceptance, transisi schema V2, dan batas verifikasi.
- Menyatakan dokumen adalah kompatibilitas baseline, bukan schema V2; mencegah migrasi massal yang merusak konten lama.

### `docs/TEKS-KAYA-V2-EDITOR-POC-DECISION.md`
- Keputusan teknis awal POC Teks Kaya V2: kondisi repository, perbandingan Tiptap/ProseMirror dan Quill 2, rekomendasi, schema dokumen awal, adapter/penyimpanan, gerbang sebelum produksi, dan status.
- Bukan acceptance browser atau izin mengaktifkan editor baru; keputusan tetap tunduk Master §5.6 dan §19.5.

### `docs/archive/MASTER-CMS-v3.0-2026-12-18.md`
- Arsip Master CMS v3.0 yang secara eksplisit menyatakan telah digantikan sepenuhnya oleh Master CMS aktif.
- Disimpan untuk riwayat/rekonsiliasi; tidak boleh digunakan untuk keputusan, schema, seed atau implementasi.


## 54. Batch 36 — Changelog dan arsip visual

### `docs/CHANGELOG.md`
- Riwayat perubahan proyek sekitar 1.016 baris, dari versi awal CMS sampai perubahan 21 Desember 2026.
- Bagian teratas mencatat visual picker SEO OG, social preview, bridge berita WordPress pada Embed HTML, dashboard admin, paste Word/Excel, responsive public, tabel Teks Kaya, Master v3.7, header SPMB, rebuild frontend, SAPA, integrasi, lock transaksi, registry dan test/CI.
- Bagian bawah memuat sejarah tahap 4A–4J, versi v2.x/v3.0, serta perbaikan awal. Catatan lama tidak selalu menggambarkan HEAD saat ini.
- CHANGELOG harus ditambah bersama perubahan kode sesuai AGENTS/10-panduan-kerja-ai; tidak boleh menyatakan tes lulus tanpa bukti.

### `docs/Opsi B — Hero split + panel statistik-html.zip`
- Arsip ZIP berukuran sekitar 300 KB yang ditautkan sebagai referensi desain Opsi B Hero split + panel statistik.
- File merupakan aset arsip biner; isi internal belum diekstrak/dibaca pada batch ini. Catatan ini hanya mengidentifikasi keberadaan dan peran arsip berdasarkan nama file dan referensi Master §8.1, bukan klaim telah memeriksa seluruh isi ZIP.


## 55. Batch 37 — Konfigurasi CodeIgniter tambahan

### `app/Config/Autoload.php`
- PSR-4 namespace aplikasi dipetakan dari APP_NAMESPACE ke APPPATH; classmap dan file autoload tambahan kosong.
- Autoload helper auth, form, url, setting.

### `app/Config/Boot/development.php`
- Development: E_ALL, display_errors=1, SHOW_DEBUG_BACKTRACE=true, CI_DEBUG=true.

### `app/Config/Boot/production.php`
- Production: E_ALL kecuali deprecated, display_errors=0, CI_DEBUG=false. Error detail tidak ditampilkan ke publik.

### `app/Config/Boot/testing.php`
- Testing khusus PHPUnit; E_ALL, display_errors=1, backtrace aktif, CI_DEBUG=true. Komentar melarang memakai environment ini untuk development biasa.

### `app/Config/CURLRequest.php`
- cURLRequest berbagi koneksi DNS/connect, tetapi tidak berbagi seluruh request options antar-request untuk mencegah header/opsi bocor.

### `app/Config/Cache.php`
- Cache default file handler di writable/cache, backup dummy, TTL config 60 detik, prefix kosong.
- Mendefinisikan handler APCu/Dummy/File/Memcached/Predis/Redis/Wincache; cache query string disabled; cache status codes kosong (default CI dapat menyimpan berbagai status).
- Snapshot WordPress/SAPA/Drive memiliki kebijakan TTL sendiri di service/settings; jangan menyamakan TTL adapter dengan default cache framework.

### `app/Config/Constants.php`
- Mendefinisikan APP_NAMESPACE App, COMPOSER_PATH vendor/autoload.php, SUPPORTPATH tests/_support saat TESTPATH tersedia, unit waktu, dan exit status standar.

### `app/Config/Cookie.php`
- Cookie prefix/domain kosong, path slash, session cookie expiry 0, secure hanya pada production, HttpOnly true, SameSite Lax, raw false.

### `app/Config/Cors.php`
- CORS default deny: origins, origin patterns, headers, exposed headers, methods kosong; credentials false; maxAge 7200. Tidak ada origin eksternal yang dibuka secara default.

### `app/Config/Email.php`
- Konfigurasi email CodeIgniter default protocol mail, sender/recipient/SMTP kosong, SMTP TLS, port 25, timeout 5, mailType text, UTF-8, validation false, DSN false.
- Belum menunjukkan integrasi email aplikasi aktif; nilai SMTP harus disediakan melalui konfigurasi aman bila fitur email dibuat.

### `app/Config/Encryption.php`
- Encryption key kosong; driver OpenSSL, AES-256-CTR, digest SHA512, rawData true, blockSize 16, previousKeys kosong.
- Jika fitur encryption CI dipakai, encryption key harus diatur secara rahasia melalui environment; jangan commit key.

### `app/Config/Exceptions.php`
- Exception logging aktif, 404 diabaikan dari log, error view path ke app/Views/errors, sensitiveDataInTrace kosong, deprecation logging aktif pada warning.
- Handler memakai default CodeIgniter ExceptionHandler.

### `app/Config/Feature.php`
- Mengaktifkan improved auto-routing compatibility behavior, filter order baru, limit(0) sebagai all (compatibility), strict locale negotiation false.

### `app/Config/ForeignCharacters.php`
- Turunan kosong dari konfigurasi ForeignCharacters CodeIgniter; tidak menambah mapping karakter.

### `app/Config/Format.php`
- Format response JSON/XML; JSON menggunakan JSON_UNESCAPED_UNICODE dan JSON_UNESCAPED_SLASHES; encode depth 512.

### `app/Config/Generators.php`
- Memetakan template view command generator CI4 seperti make:cell/command/config/controller/entity/filter/migration/model/seeder/validation dan session:migration ke template vendor CodeIgniter.

### `app/Config/Honeypot.php`
- Honeypot aktif tersembunyi, field bernama honeypot; template default menyisipkan inline style display:none. Belum tentu dipakai pada form PPID saat ini.

### `app/Config/Hostnames.php`
- Daftar konstanta two-part TLD lintas negara untuk deteksi subdomain/domain. Ini data referensi framework, bukan allowlist host integrasi PPID.

### `app/Config/Images.php`
- Handler gambar default GD; mendukung GD dan ImageMagick. libraryPath deprecated sejak CI4 4.7.

### `app/Config/Kint.php`
- Konfigurasi debug Kint: maxDepth 6, displayCalledFrom true, collapsed default, tema rich aante-light, CLI colors true, min width 40.

### `app/Config/Logger.php`
- Threshold log 4 pada production dan 9 selain production; format tanggal Y-m-d H:i:s; file handler di WRITEPATH/logs dengan permission 0644 dan daftar level lengkap.
- Debug/info log dapat masuk file pada non-production; jangan mencatat secret/token/credential ke log.

### `app/Config/Migrations.php`
- Migration runner enabled, ledger table migrations, timestamp format Y-m-d-His_, migration lock disabled.
- App/Database/Migrations saat ini hanya placeholder; schema aplikasi dikelola melalui SQL schema/patch scripts, sedangkan tabel migrations juga dipakai dependency Shield/Settings.

### `app/Config/Mimes.php`
- Peta ekstensi ke MIME type bawaan CI4 untuk upload detection (termasuk dokumen, arsip, image, audio/video, script dan lainnya).
- Daftar MIME framework tidak sama dengan allowlist Media Library PPID; controller/service tetap membatasi gambar JPEG/PNG/GIF/WebP dan memverifikasi isi fisik.

### `app/Config/Optimize.php`
- Config cache dan locator cache keduanya disabled. Tidak dapat diganti lewat environment karena class tidak extends BaseConfig.

### `app/Config/Pager.php`
- Template pagination bawaan CI4 (default_full/simple/head), default 20 item per page.

### `app/Config/Routing.php`
- Hanya route file eksplisit Routes.php; default namespace App\Controllers, controller Home, method index.
- Auto-routing disabled, controller attributes enabled, translate URI dashes false, route priority false, multipleSegmentsOneParam false.

### `app/Config/Toolbar.php`
- Debug Toolbar collectors: timers, database, logs, views, files, routes, events; collectVarData true, maxHistory 20, maxQueries 100.
- Watch app directory untuk hot reload; menonaktifkan injection toolbar pada AJAX/HTMX/Unpoly header. Keberadaan toolbar dikendalikan CI_DEBUG/environment.

### `app/Config/UserAgents.php`
- Daftar referensi OS/platform, browser, mobile devices dan robots untuk UserAgent parser CodeIgniter. Tidak berisi kebijakan akses/otorisasi aplikasi.

### `app/Config/View.php`
- saveData true; Parser filters/plugins kosong; parser conditional restriction false; decorators kosong; appOverridesFolder overrides.

### `app/Config/WorkerMode.php`
- Pengaturan CI4 FrankenPHP worker mode; persistent services autoloader/locator/exceptions/commands/codeigniter/superglobals/cache, event listener reset kosong, garbage collection dipaksa tiap request.

### `app/Language/en/Validation.php`
- Override bahasa validasi English kosong; menggunakan default framework untuk pesan yang tidak dioverride.

### `app/.htaccess`
- Menolak semua akses HTTP langsung ke folder app dengan Apache 2.4 dan fallback versi lama.

### `app/index.html`
- Halaman 403 statis sebagai fallback directory protection.

### Placeholder direktori
- `app/Language/.gitkeep`, `app/Libraries/.gitkeep` menandai direktori kosong/tersedia untuk Git; tidak menambah runtime behavior.


## 56. Batch 38 — Common bootstrap dan library frontend vendor

### `app/Common.php`
- File extension point CodeIgniter untuk override fungsi prosedural framework atau menambahkan helper global.
- Saat ini hanya berisi komentar dokumentasi; tidak mendefinisikan fungsi aplikasi.

### `assets/sneat/js/dashboards-analytics.js`
- Skrip contoh dashboard analytics Sneat; mendefinisikan chart order/revenue/growth/statistics/income/weekly expenses dengan ApexCharts.
- Tidak menjadi sumber grafik publik PPID; grafik publik menggunakan view SVG dan konfigurasi objek sendiri.

### `assets/sneat/vendor/js/helpers.js`
- Bundle helper Sneat untuk layout admin: class manipulation, scroll active, animasi menu, collapsed state, responsive/small screen, navbar/footer layout, auto update, password toggle, speech-to-text, dan AJAX helper.
- Dependency template admin, bukan business logic PPID.

### `assets/sneat/vendor/js/menu.js`
- Implementasi Menu Sneat: bind/unbind events, open/close/toggle submenu, manage scroll, state active/disabled, update, destroy, dan helper traversal menu tree.

### `assets/sneat/vendor/js/bootstrap.js`
- Bundle Bootstrap JavaScript termasuk Popper dan plugin UI seperti dropdown/modal/tooltip/collapse/toast. File minified/bundled vendor; tidak ditulis sebagai kode PPID.

### `assets/sneat/vendor/libs/perfect-scrollbar/perfect-scrollbar.js`
- Library Perfect Scrollbar untuk custom scrolling, event management, geometry, wheel/touch/keyboard handling, update/destroy.

### `assets/sneat/vendor/libs/popper/popper.js`
- Bundle Popper positioning engine untuk floating UI/tooltip/popover/dropdown.

### `assets/sneat/vendor/libs/jquery/jquery.js`
- Bundle jQuery untuk DOM traversal/manipulation, event, selector engine, deferred/AJAX, dan kompatibilitas plugin template.

### Inventaris vendor CSS/JS tambahan
- `assets/sneat/vendor/libs/apex-charts/apexcharts.js` dan `apex-charts.css`: ApexCharts untuk chart dashboard template.
- `assets/sneat/vendor/libs/highlight/highlight.js`, `highlight.css`, `highlight-github.css`: syntax highlighting demo/documentation.
- `assets/sneat/vendor/libs/masonry/masonry.js`: masonry grid layout.
- `assets/sneat/vendor/css/core.css`: stylesheet core Sneat/Bootstrap; `page-auth.css`, `page-icons.css`, `page-misc.css`: page-specific styling; `iconify-icons.css`: icon font mapping.
- Bundle vendor tersebut adalah source distribusi pihak ketiga yang dipakai template Sneat; dokumentasi ini mengidentifikasi nama, jenis, dan fungsi library. Tidak mengklaim melakukan code review baris demi baris terhadap bundle minified/vendor besar.


## 57. Batch 39 — Environment, hardening folder, lock file, dan placeholder

### `env`
- Template environment bawaan CodeIgniter yang seluruh setting-nya dikomentari: environment, baseURL, DB, encryption, session, logger.
- Berbeda dari `.env.example` yang sudah disesuaikan dengan nama database PPID dan variabel Super Admin/Drive.

### `composer.lock`
- Lock dependency Composer; menjaga versi instalasi aktual. Paket utama: CodeIgniter Framework v4.7.7, Settings v2.4.0, Shield v1.5.0, HTMLPurifier v4.19.1, PHPUnit v10.5.67, Faker v1.24.1, vfsstream v1.6.12, dan dependency transitif.
- Versi lock adalah bukti dependency repository; bukan klaim bahwa Composer install/test dijalankan pada sesi ini.

### `LICENSE`
- Lisensi MIT dari CodeIgniter Foundation/British Columbia Institute of Technology. Berisi izin penggunaan/distribusi dan disclaimer standar.

### `uploads/.htaccess`
- Menonaktifkan directory listing dan menolak eksekusi/akses file PHP/PHTML/PHAR/PHT/PHPS melalui Apache 2.4 maupun fallback lama.
- Upload publik dimaksudkan untuk aset gambar; bukan lokasi dokumen Embed HTML yang disimpan di writable.

### `vendor/.htaccess`
- Menolak seluruh akses HTTP langsung ke dependency Composer melalui Apache 2.4 dan versi lama.

### `writable/.htaccess`
- Menolak seluruh akses HTTP langsung ke area runtime writable.

### `writable/index.html`, `writable/cache/index.html`, `writable/debugbar/index.html`, `writable/logs/index.html`, `writable/session/index.html`, `writable/uploads/index.html`
- Placeholder HTML 403 sederhana untuk mencegah directory listing/akses langsung saat konfigurasi server tidak memblokir direktori melalui aturan lain.

### `public/.gitkeep`
- Placeholder agar folder public tetap tercatat Git. File entrypoint aktual repository saat ini berada di root `index.php`; konfigurasi Paths/hosting menentukan document root dan pemisahan public directory.

### `uploads/.gitkeep`
- Placeholder direktori upload publik. File upload aktual tidak disimpan di Git; .gitignore mengizinkan hanya placeholder dan .htaccess.

### `favicon.ico`
- Binary favicon root; GitHub text fetch tidak dapat mendekode sebagai UTF-8. Dicatat sebagai binary asset berdasarkan path dan ekstensi; isi visualnya belum dianalisis pada batch ini.


## 58. Batch 40 — Inventaris nama seluruh aset gambar dan CSS vendor

### `assets/sneat/LICENSE`
- Lisensi distribusi template Sneat yang disertakan di repository. File lisensi ini terpisah dari LICENSE root CodeIgniter.

### Binary assets — gambar template Sneat
- `assets/sneat/img/avatars/1.png`, `2.png`, `3.png`, `4.png`: empat avatar contoh template.
- `assets/sneat/img/backgrounds/1.jpg`: background demo template.
- `assets/sneat/img/elements/1.png` sampai `19.png`: ilustrasi/gambar elemen demo Sneat.
- `assets/sneat/img/favicon/favicon.ico`: favicon template Sneat.
- `assets/sneat/img/icons/brands/asana.png`, `behance.png`, `dribbble.png`, `facebook.png`, `github.png`, `google.png`, `instagram.png`, `mailchimp.png`, `slack.png`, `twitter.png`: ikon brand demo.
- `assets/sneat/img/icons/unicons/cc-primary.png`, `cc-warning.png`, `chart-success.png`, `chart.png`, `paypal.png`, `wallet-info.png`, `wallet.png`: ikon UI demo.
- `assets/sneat/img/illustrations/girl-doing-yoga-light.png`, `man-with-laptop.png`, `page-misc-error-light.png`: ilustrasi halaman template.
- `assets/sneat/img/layouts/layout-container-light.png`, `layout-fluid-light.png`, `layout-without-menu-light.png`, `layout-without-navbar-light.png`: preview layout demo.
- Semua file pada daftar ini adalah binary image asset. Nama/path mengindikasikan penggunaan template; isi visual belum diperiksa satu per satu dan bukan konten resmi madrasah.

### CSS vendor tambahan
- `assets/sneat/vendor/css/pages/page-icons.css`: styling halaman demo ikon.
- `assets/sneat/vendor/css/pages/page-misc.css`: styling halaman miscellaneous/error demo.
- `assets/sneat/vendor/libs/apex-charts/apex-charts.css`: styling ApexCharts.
- `assets/sneat/vendor/libs/highlight/highlight.css` dan `highlight-github.css`: styling syntax highlight.
- `assets/sneat/vendor/libs/perfect-scrollbar/perfect-scrollbar.css`: styling scrollbar custom.

### File catatan ini
- `docs/Catatan_siANJING.md`: dokumen inventaris dan catatan pembacaan repository yang sedang diperbarui bertahap. Batch 1–40 memetakan source aplikasi, konfigurasi, view, service, seeders, tests, schema/patch, docs, scripts, assets, dan file root.



## 59. Batch 41 — Penyelesaian pemeriksaan CSS Highlight.js dan daftar path aset eksplisit

### `assets/sneat/vendor/libs/highlight/highlight-github.css`
- **Kategori:** CSS vendor pihak ketiga.
- **Fungsi:** entry stylesheet untuk tema GitHub pada Highlight.js.
- **Isi aktual:** hanya satu aturan `@import "highlight.js/styles/github.css";`. Tidak berisi deklarasi warna atau komponen tambahan sendiri; seluruh tema dimuat dari stylesheet internal paket Highlight.js.
- **Relasi:** `assets/sneat/vendor/libs/highlight/highlight.js` sebagai library syntax highlighter dan stylesheet `highlight.css`.
- **Catatan:** file ini merupakan wrapper import, bukan tema GitHub yang ditulis lokal. Keberhasilan import bergantung pada resolusi path paket/asset saat bundling atau penyajian.
- **Status:** selesai dibaca.

### `assets/sneat/vendor/libs/highlight/highlight.css`
- **Kategori:** CSS vendor pihak ketiga.
- **Fungsi:** menyediakan style dasar syntax highlighting Highlight.js dan dua tema warna.
- **Isi aktual:** aturan tampilan blok `pre code.hljs` dan inline `code.hljs`; tema Atom One Light dan Atom One Dark dengan warna untuk komentar, keyword, string, atribut, angka, selector, simbol, built-in, emphasis, strong, dan link. Kedua tema memakai selector yang sama sehingga deklarasi tema yang muncul belakangan dapat menimpa warna tema sebelumnya jika stylesheet dipakai utuh.
- **Relasi:** `highlight.js`, `highlight-github.css`, serta halaman/demo yang menampilkan potongan kode.
- **Catatan:** stylesheet demo/vendor; bukan CSS bisnis PPID. Tidak ada bukti dari pembacaan file ini saja bahwa halaman publik PPID memuatnya.
- **Status:** selesai dibaca.

### Daftar path aset gambar yang diverifikasi terhadap Git tree
Daftar berikut ditulis eksplisit agar setiap path binary yang ada di repository dapat dicocokkan satu per satu. Ini inventaris path/jenis aset, bukan klaim inspeksi visual setiap gambar.

- `assets/sneat/img/avatars/1.png` — aset gambar biner template Sneat; nama/path mengidentifikasi kelompok avatar, background, elemen, ikon, ilustrasi, atau preview layout. Konten visual individual tidak diklaim telah ditinjau.
- `assets/sneat/img/avatars/2.png` — aset gambar biner template Sneat; nama/path mengidentifikasi kelompok avatar, background, elemen, ikon, ilustrasi, atau preview layout. Konten visual individual tidak diklaim telah ditinjau.
- `assets/sneat/img/avatars/3.png` — aset gambar biner template Sneat; nama/path mengidentifikasi kelompok avatar, background, elemen, ikon, ilustrasi, atau preview layout. Konten visual individual tidak diklaim telah ditinjau.
- `assets/sneat/img/avatars/4.png` — aset gambar biner template Sneat; nama/path mengidentifikasi kelompok avatar, background, elemen, ikon, ilustrasi, atau preview layout. Konten visual individual tidak diklaim telah ditinjau.
- `assets/sneat/img/backgrounds/1.jpg` — aset gambar biner template Sneat; nama/path mengidentifikasi kelompok avatar, background, elemen, ikon, ilustrasi, atau preview layout. Konten visual individual tidak diklaim telah ditinjau.
- `assets/sneat/img/elements/1.png` — aset gambar biner template Sneat; nama/path mengidentifikasi kelompok avatar, background, elemen, ikon, ilustrasi, atau preview layout. Konten visual individual tidak diklaim telah ditinjau.
- `assets/sneat/img/elements/10.png` — aset gambar biner template Sneat; nama/path mengidentifikasi kelompok avatar, background, elemen, ikon, ilustrasi, atau preview layout. Konten visual individual tidak diklaim telah ditinjau.
- `assets/sneat/img/elements/11.png` — aset gambar biner template Sneat; nama/path mengidentifikasi kelompok avatar, background, elemen, ikon, ilustrasi, atau preview layout. Konten visual individual tidak diklaim telah ditinjau.
- `assets/sneat/img/elements/12.png` — aset gambar biner template Sneat; nama/path mengidentifikasi kelompok avatar, background, elemen, ikon, ilustrasi, atau preview layout. Konten visual individual tidak diklaim telah ditinjau.
- `assets/sneat/img/elements/13.png` — aset gambar biner template Sneat; nama/path mengidentifikasi kelompok avatar, background, elemen, ikon, ilustrasi, atau preview layout. Konten visual individual tidak diklaim telah ditinjau.
- `assets/sneat/img/elements/14.png` — aset gambar biner template Sneat; nama/path mengidentifikasi kelompok avatar, background, elemen, ikon, ilustrasi, atau preview layout. Konten visual individual tidak diklaim telah ditinjau.
- `assets/sneat/img/elements/15.png` — aset gambar biner template Sneat; nama/path mengidentifikasi kelompok avatar, background, elemen, ikon, ilustrasi, atau preview layout. Konten visual individual tidak diklaim telah ditinjau.
- `assets/sneat/img/elements/16.png` — aset gambar biner template Sneat; nama/path mengidentifikasi kelompok avatar, background, elemen, ikon, ilustrasi, atau preview layout. Konten visual individual tidak diklaim telah ditinjau.
- `assets/sneat/img/elements/17.png` — aset gambar biner template Sneat; nama/path mengidentifikasi kelompok avatar, background, elemen, ikon, ilustrasi, atau preview layout. Konten visual individual tidak diklaim telah ditinjau.
- `assets/sneat/img/elements/18.png` — aset gambar biner template Sneat; nama/path mengidentifikasi kelompok avatar, background, elemen, ikon, ilustrasi, atau preview layout. Konten visual individual tidak diklaim telah ditinjau.
- `assets/sneat/img/elements/19.png` — aset gambar biner template Sneat; nama/path mengidentifikasi kelompok avatar, background, elemen, ikon, ilustrasi, atau preview layout. Konten visual individual tidak diklaim telah ditinjau.
- `assets/sneat/img/elements/2.png` — aset gambar biner template Sneat; nama/path mengidentifikasi kelompok avatar, background, elemen, ikon, ilustrasi, atau preview layout. Konten visual individual tidak diklaim telah ditinjau.
- `assets/sneat/img/elements/3.png` — aset gambar biner template Sneat; nama/path mengidentifikasi kelompok avatar, background, elemen, ikon, ilustrasi, atau preview layout. Konten visual individual tidak diklaim telah ditinjau.
- `assets/sneat/img/elements/4.png` — aset gambar biner template Sneat; nama/path mengidentifikasi kelompok avatar, background, elemen, ikon, ilustrasi, atau preview layout. Konten visual individual tidak diklaim telah ditinjau.
- `assets/sneat/img/elements/5.png` — aset gambar biner template Sneat; nama/path mengidentifikasi kelompok avatar, background, elemen, ikon, ilustrasi, atau preview layout. Konten visual individual tidak diklaim telah ditinjau.
- `assets/sneat/img/elements/6.png` — aset gambar biner template Sneat; nama/path mengidentifikasi kelompok avatar, background, elemen, ikon, ilustrasi, atau preview layout. Konten visual individual tidak diklaim telah ditinjau.
- `assets/sneat/img/elements/7.png` — aset gambar biner template Sneat; nama/path mengidentifikasi kelompok avatar, background, elemen, ikon, ilustrasi, atau preview layout. Konten visual individual tidak diklaim telah ditinjau.
- `assets/sneat/img/elements/8.png` — aset gambar biner template Sneat; nama/path mengidentifikasi kelompok avatar, background, elemen, ikon, ilustrasi, atau preview layout. Konten visual individual tidak diklaim telah ditinjau.
- `assets/sneat/img/elements/9.png` — aset gambar biner template Sneat; nama/path mengidentifikasi kelompok avatar, background, elemen, ikon, ilustrasi, atau preview layout. Konten visual individual tidak diklaim telah ditinjau.
- `assets/sneat/img/favicon/favicon.ico` — aset gambar biner template Sneat; nama/path mengidentifikasi kelompok avatar, background, elemen, ikon, ilustrasi, atau preview layout. Konten visual individual tidak diklaim telah ditinjau.
- `assets/sneat/img/icons/brands/asana.png` — aset gambar biner template Sneat; nama/path mengidentifikasi kelompok avatar, background, elemen, ikon, ilustrasi, atau preview layout. Konten visual individual tidak diklaim telah ditinjau.
- `assets/sneat/img/icons/brands/behance.png` — aset gambar biner template Sneat; nama/path mengidentifikasi kelompok avatar, background, elemen, ikon, ilustrasi, atau preview layout. Konten visual individual tidak diklaim telah ditinjau.
- `assets/sneat/img/icons/brands/dribbble.png` — aset gambar biner template Sneat; nama/path mengidentifikasi kelompok avatar, background, elemen, ikon, ilustrasi, atau preview layout. Konten visual individual tidak diklaim telah ditinjau.
- `assets/sneat/img/icons/brands/facebook.png` — aset gambar biner template Sneat; nama/path mengidentifikasi kelompok avatar, background, elemen, ikon, ilustrasi, atau preview layout. Konten visual individual tidak diklaim telah ditinjau.
- `assets/sneat/img/icons/brands/github.png` — aset gambar biner template Sneat; nama/path mengidentifikasi kelompok avatar, background, elemen, ikon, ilustrasi, atau preview layout. Konten visual individual tidak diklaim telah ditinjau.
- `assets/sneat/img/icons/brands/google.png` — aset gambar biner template Sneat; nama/path mengidentifikasi kelompok avatar, background, elemen, ikon, ilustrasi, atau preview layout. Konten visual individual tidak diklaim telah ditinjau.
- `assets/sneat/img/icons/brands/instagram.png` — aset gambar biner template Sneat; nama/path mengidentifikasi kelompok avatar, background, elemen, ikon, ilustrasi, atau preview layout. Konten visual individual tidak diklaim telah ditinjau.
- `assets/sneat/img/icons/brands/mailchimp.png` — aset gambar biner template Sneat; nama/path mengidentifikasi kelompok avatar, background, elemen, ikon, ilustrasi, atau preview layout. Konten visual individual tidak diklaim telah ditinjau.
- `assets/sneat/img/icons/brands/slack.png` — aset gambar biner template Sneat; nama/path mengidentifikasi kelompok avatar, background, elemen, ikon, ilustrasi, atau preview layout. Konten visual individual tidak diklaim telah ditinjau.
- `assets/sneat/img/icons/brands/twitter.png` — aset gambar biner template Sneat; nama/path mengidentifikasi kelompok avatar, background, elemen, ikon, ilustrasi, atau preview layout. Konten visual individual tidak diklaim telah ditinjau.
- `assets/sneat/img/icons/unicons/cc-primary.png` — aset gambar biner template Sneat; nama/path mengidentifikasi kelompok avatar, background, elemen, ikon, ilustrasi, atau preview layout. Konten visual individual tidak diklaim telah ditinjau.
- `assets/sneat/img/icons/unicons/cc-warning.png` — aset gambar biner template Sneat; nama/path mengidentifikasi kelompok avatar, background, elemen, ikon, ilustrasi, atau preview layout. Konten visual individual tidak diklaim telah ditinjau.
- `assets/sneat/img/icons/unicons/chart-success.png` — aset gambar biner template Sneat; nama/path mengidentifikasi kelompok avatar, background, elemen, ikon, ilustrasi, atau preview layout. Konten visual individual tidak diklaim telah ditinjau.
- `assets/sneat/img/icons/unicons/chart.png` — aset gambar biner template Sneat; nama/path mengidentifikasi kelompok avatar, background, elemen, ikon, ilustrasi, atau preview layout. Konten visual individual tidak diklaim telah ditinjau.
- `assets/sneat/img/icons/unicons/paypal.png` — aset gambar biner template Sneat; nama/path mengidentifikasi kelompok avatar, background, elemen, ikon, ilustrasi, atau preview layout. Konten visual individual tidak diklaim telah ditinjau.
- `assets/sneat/img/icons/unicons/wallet-info.png` — aset gambar biner template Sneat; nama/path mengidentifikasi kelompok avatar, background, elemen, ikon, ilustrasi, atau preview layout. Konten visual individual tidak diklaim telah ditinjau.
- `assets/sneat/img/icons/unicons/wallet.png` — aset gambar biner template Sneat; nama/path mengidentifikasi kelompok avatar, background, elemen, ikon, ilustrasi, atau preview layout. Konten visual individual tidak diklaim telah ditinjau.
- `assets/sneat/img/illustrations/girl-doing-yoga-light.png` — aset gambar biner template Sneat; nama/path mengidentifikasi kelompok avatar, background, elemen, ikon, ilustrasi, atau preview layout. Konten visual individual tidak diklaim telah ditinjau.
- `assets/sneat/img/illustrations/man-with-laptop.png` — aset gambar biner template Sneat; nama/path mengidentifikasi kelompok avatar, background, elemen, ikon, ilustrasi, atau preview layout. Konten visual individual tidak diklaim telah ditinjau.
- `assets/sneat/img/illustrations/page-misc-error-light.png` — aset gambar biner template Sneat; nama/path mengidentifikasi kelompok avatar, background, elemen, ikon, ilustrasi, atau preview layout. Konten visual individual tidak diklaim telah ditinjau.
- `assets/sneat/img/layouts/layout-container-light.png` — aset gambar biner template Sneat; nama/path mengidentifikasi kelompok avatar, background, elemen, ikon, ilustrasi, atau preview layout. Konten visual individual tidak diklaim telah ditinjau.
- `assets/sneat/img/layouts/layout-fluid-light.png` — aset gambar biner template Sneat; nama/path mengidentifikasi kelompok avatar, background, elemen, ikon, ilustrasi, atau preview layout. Konten visual individual tidak diklaim telah ditinjau.
- `assets/sneat/img/layouts/layout-without-menu-light.png` — aset gambar biner template Sneat; nama/path mengidentifikasi kelompok avatar, background, elemen, ikon, ilustrasi, atau preview layout. Konten visual individual tidak diklaim telah ditinjau.
- `assets/sneat/img/layouts/layout-without-navbar-light.png` — aset gambar biner template Sneat; nama/path mengidentifikasi kelompok avatar, background, elemen, ikon, ilustrasi, atau preview layout. Konten visual individual tidak diklaim telah ditinjau.

- **Hasil pemeriksaan:** 49 path gambar ditemukan pada Git tree branch `main` saat batch ini dikerjakan.
- **Batasan:** isi biner tidak dapat dibaca sebagai source UTF-8 melalui pembaca file teks. Untuk analisis visual diperlukan pengambilan/preview gambar; belum dilakukan dalam batch ini.



## 60. Batch 42 — Rekonsiliasi kontrak Master, registry Objek, dan test SEO

### `AGENTS.md`
- **Temuan aktual:** butir 5 masih menyebut tujuh jenis Objek dan tidak mencantumkan Embed HTML.
- **Bukti silang:** `docs/MASTER-CMS.md` §5.1 dan §6.8 secara eksplisit mengatur Embed HTML sebagai jenis Objek tersendiri. `app/Controllers/Manager/ObjekController.php` mendefinisikan delapan kode pada `ACTIVE_TYPES`, termasuk `embed_html`. `tests/unit/ObjekV3RegistryContractTest.php` memeriksa delapan jenis tersebut.
- **Kesimpulan:** instruksi agent pada `AGENTS.md` tertinggal dari Master aktif dan implementasi. Ini inkonsistensi dokumentasi, bukan bukti bahwa Embed HTML tidak aktif.
- **Tindakan:** dicatat saja pada tahap inventaris; tidak mengubah `AGENTS.md` atau aturan produk tanpa instruksi perubahan terpisah.

### `app/Controllers/Manager/ObjekController.php`
- **Kategori:** controller manajemen Objek.
- **Isi aktual yang diverifikasi ulang:** `ACTIVE_TYPES` berisi `tombol_cta`, `datatable`, `grafik`, `statistik`, `kalender`, `album_foto_drive`, `embed_internal`, dan `embed_html`. Alur create/store dapat memasang instance baru langsung ke `halaman_blok` dalam transaksi; update mempertahankan metadata file Embed HTML dari row yang dikunci; restore memvalidasi jenis registry dan sumber tepercaya.
- **Relasi:** Page Editor/HalamanController, `halaman_blok`, TrustedSourceRegistry, AuditLogger, dan view form Objek.
- **Status:** isi file dibaca ulang pada batch ini; rincian method lengkap telah dicatat pada batch controller sebelumnya.

### `app/Database/Seeds/PpidEmbedHtmlObjectsSeeder.php`
- **Kategori:** seeder migrasi/penyesuaian instance Embed HTML.
- **Fungsi:** memindahkan tiga instance Embed Internal yang secara eksplisit disetujui ke jenis `embed_html`.
- **Isi aktual:** memastikan jenis `embed_html` sudah ada di registry; jika belum, melempar RuntimeException. Hanya ID objek 74, 75, dan 76 yang diperiksa. Jika objek ada dan jenis saat ini tepat `embed_internal`, `jenis_objek_id` diperbarui ke ID jenis Embed HTML serta `updated_at` diubah. ID, nama, JSON data, flag aktif/mockup, dan referensi `halaman_blok` dipertahankan. Seeder tidak menyentuh instance lain.
- **Relasi:** `PpidRegistrySeeder`, tabel `jenis_objek`, tabel `objek`, dan referensi `halaman_blok`.
- **Catatan:** komentar file menyebut tiga instance legacy yang disetujui; Master §6.8 menyebut pemetaan tiga seed yang sama. Seeder tidak dijalankan pada batch ini.
- **Status:** selesai dibaca.

### Konflik kontrak metadata Open Graph pada test

**File yang dibandingkan:**
- `tests/unit/PublicSeoInfrastructureTest.php` — mengharuskan `app/Views/public/layout.php` tidak mengandung `og:image:width` dan `og:image:height`.
- `tests/unit/PublicSocialImageContractTest.php` — mengharuskan layout yang sama mengandung kedua metadata tersebut.
- `app/Views/public/layout.php` — hasil pembacaan aktual hanya mengeluarkan `og:image`, `og:image:secure_url`, `og:image:type` bila MIME tersedia, dan `twitter:image`. Tidak ada deklarasi `og:image:width` maupun `og:image:height` pada isi file saat ini.
- **Kesimpulan:** kedua test saling bertentangan; test Infrastructure cocok dengan implementasi aktual untuk dua metadata dimensi tersebut, sedangkan test Social Image menuntut metadata yang tidak ada. Tidak bisa menyatakan keduanya benar secara bersamaan.
- **Batas keputusan:** ini belum menentukan apakah implementasi harus ditambah dimensi atau assertion test Social Image harus diselaraskan. Perlu keputusan kontrak SEO yang konsisten dan/atau verifikasi spesifikasi metadata sebelum mengubah kode/test.
- **Status:** konflik didokumentasikan; PHPUnit tidak dijalankan.

### `tests/unit/PublicSeoInfrastructureTest.php`
- **Fungsi:** kontrak infrastruktur SEO publik.
- **Isi aktual:** memeriksa route dan deklarasi sitemap pada robots.txt; controller sitemap memfilter status publish dan `is_mockup = 0` serta menghasilkan XML UTF-8. Test homepage memeriksa default SEO global, metadata halaman, lookup media berdasarkan ID, dan secara eksplisit melarang meta dimensi OG image.
- **Status:** selesai dibaca.

### `tests/unit/PublicSocialImageContractTest.php`
- **Fungsi:** kontrak social image publik.
- **Isi aktual:** memeriksa URL `seo/og-image.png`, metadata `og:image:secure_url`, `og:image:type`, dimensi width/height, Twitter image, route image, serta pemanggilan `imagepng($image)` pada controller.
- **Status:** selesai dibaca.

### `tests/unit/ObjekV3RegistryContractTest.php`
- **Fungsi:** kontrak registry Objek v3, renderer, dan dukungan editor.
- **Isi aktual:** memeriksa delapan kode jenis Objek pada controller dan Page Editor; sumber tepercaya Drive/Embed; konfigurasi Datatable, Album, Grafik, Embed Internal; penggunaan konfigurasi oleh renderer publik; larangan inline style pada view objek; sandbox/referrer policy Embed HTML; serta batas CSP media picker.
- **Status:** selesai dibaca.



## 61. Batch 43 — Pembacaan test database

### `tests/database/AuditLoggerIntegrationTest.php`
- **Kategori:** integration test database.
- **Fungsi:** memverifikasi bahwa `AuditLogger` benar-benar menyimpan record audit dan record tersebut dapat dibaca kembali dari database tes.
- **Isi aktual:** membuka koneksi eksplisit ke group `tests`; membuat nilai ringkasan unik memakai `random_bytes(8)`; memanggil `AuditLogger::record('buat', 'kategori', 987654, $summary)`; mengambil baris `log_audit` berdasarkan ringkasan; memeriksa bahwa hasil berupa array, username adalah `system`, aksi `buat`, entitas `kategori`, ID entitas `987654`, dan `created_at` tidak kosong. Blok `finally` menghapus record berdasarkan ringkasan unik agar data tes dibersihkan meskipun assertion gagal.
- **Relasi:** `App\\Libraries\\AuditLogger`, konfigurasi koneksi `tests`, tabel `log_audit`.
- **Catatan:** test menggunakan database group `tests` secara langsung dan tidak bergantung pada default group. Test ini tidak membuktikan seluruh variasi aksi/entitas atau perilaku audit saat transaksi induk gagal.
- **Status:** selesai dibaca; test tidak dijalankan pada batch ini.

### `tests/database/ExampleDatabaseTest.php`
- **Kategori:** test database contoh bawaan CI4/test support.
- **Fungsi:** menguji integrasi sederhana antara `DatabaseTestTrait`, fixture migration/seeder, dan model contoh.
- **Isi aktual:** memakai `DatabaseTestTrait`; menonaktifkan refresh database, mengaktifkan migrateOnce dan seedOnce, serta menetapkan `ExampleSeeder` sebagai seeder. `testModelFindAll()` memeriksa model contoh mengembalikan tiga record. `testSoftDeleteLeavesRow()` mengaktifkan properti soft-delete model melalui helper test, mengambil record pertama, menghapusnya, memastikan pencarian model tidak lagi menemukannya, lalu memastikan row fisiknya masih ada di tabel.
- **Relasi:** `tests/_support/Database/Migrations/2020-02-22-222222_example_migration.php`, `tests/_support/Database/Seeds/ExampleSeeder.php`, dan `tests/_support/Models/ExampleModel.php`.
- **Catatan:** komentar file menegaskan skema aplikasi diimpor dari SQL dan tidak boleh diregresikan oleh fixture contoh ini. Test ini menguji perilaku fixture/model contoh, bukan modul CMS PPID.
- **Status:** selesai dibaca; test tidak dijalankan pada batch ini.

### `tests/database/FoundationSchemaTest.php`
- **Kategori:** integration test skema database.
- **Fungsi:** memeriksa keberadaan tabel fondasi CMS v3 pada database tes serta ketiadaan tabel/kolom legacy tertentu.
- **Isi aktual:** menghubungkan ke group `tests`, mengambil daftar tabel, lalu memastikan tabel `jenis_objek`, `tahun`, `file`, `halaman`, `objek`, `halaman_blok`, `halaman_blok_media`, `item_konten`, `menu`, `sub_menu`, `struktur_organisasi`, `redirect`, `indeks_pencarian`, `log_audit`, tabel cache/log WordPress, tabel SAPA, dan tabel sinkronisasi Drive tersedia. Test juga memastikan tabel legacy `jenis_konten`, `kategori_data`, dan `halaman_objek` tidak ada; kolom `jenis_konten_id` pada `halaman` dan `kategori_id` pada `item_konten` tidak ada; serta kolom `folder_id` tersedia pada `drive_album_sync_log`.
- **Relasi:** konfigurasi `Config\\Database`, skema SQL aplikasi, tabel CMS, integrasi WordPress/SAPA/Google Drive.
- **Catatan:** test hanya memeriksa daftar tabel dan keberadaan/ketiadaan kolom yang disebut; tidak memvalidasi seluruh tipe kolom, foreign key, index, atau isi data.
- **Status:** selesai dibaca; test tidak dijalankan pada batch ini.


## 62. Batch 44 — Pembacaan test session dan konfigurasi akses admin

### `tests/session/ExampleSessionTest.php`
- **Kategori:** test session contoh CI4.
- **Fungsi:** memeriksa operasi dasar penyimpanan dan pembacaan nilai melalui service session.
- **Isi aktual:** mengambil service `session`, menyimpan nilai integer `123` pada key `logged_in`, lalu memastikan pembacaan key tersebut menghasilkan nilai integer yang sama.
- **Relasi:** service session CI4 dan konfigurasi session aplikasi.
- **Catatan:** ini hanya smoke test operasi set/get; tidak menguji autentikasi, expiry, regenerasi ID, atau kebijakan session admin PPID.
- **Status:** selesai dibaca; tidak dijalankan pada batch ini.

### `tests/unit/AdminAuthConfigurationTest.php`
- **Kategori:** unit test konfigurasi autentikasi.
- **Fungsi:** mengunci beberapa keputusan konfigurasi Shield untuk autentikasi admin PPID.
- **Isi aktual:** test pertama memastikan registrasi publik dan magic-link login dinonaktifkan serta opsi remember-me bernilai false. Test kedua memastikan group `superadmin` dan `operator` tersedia, default group adalah `operator`, dan matrix permission Operator memuat `admin.access`.
- **Relasi:** `Config\\Auth` dan `Config\\AuthGroups`.
- **Catatan:** test ini memeriksa properti konfigurasi yang disebut; tidak menguji proses login aktual atau seluruh permission masing-masing role.
- **Status:** selesai dibaca; tidak dijalankan pada batch ini.

### `tests/unit/AdminRouteConfigurationTest.php`
- **Kategori:** unit test kontrak route dan filter admin.
- **Fungsi:** memastikan deklarasi route manager memakai filter session/role yang diharapkan, logout hanya menerima POST, login memakai throttle, dan alias filter tersedia.
- **Isi aktual:** membaca teks `app/Config/Routes.php` lalu mencari deklarasi filter manager `session`, `ppidSession`, dan `group:superadmin,operator`; mencari filter `superadminOnly`; serta memastikan teks `sync-album` ada. Test berikutnya memeriksa route POST logout dan filter login `auth-rates` bersama `loginAttemptThrottle`. Test terakhir membuat konfigurasi `Filters` dan memastikan alias `session`, `group`, `auth-rates`, `ppidSession`, `loginAttemptThrottle`, serta `superadminOnly` terdaftar.
- **Relasi:** `app/Config/Routes.php`, `app/Config/Filters.php`, dan filter Shield/custom.
- **Catatan:** sebagian assertion berbasis pencarian substring pada source route, bukan simulasi request HTTP; test ini mengunci keberadaan deklarasi, bukan membuktikan seluruh rantai otorisasi runtime.
- **Status:** selesai dibaca; tidak dijalankan pada batch ini.

### `tests/unit/AdminSessionPolicyTest.php`
- **Kategori:** unit test kebijakan session admin.
- **Fungsi:** memeriksa batas idle dan batas umur absolut session serta penanganan timestamp tidak valid.
- **Isi aktual:** memastikan session belum expired pada timestamp contoh sebelum batas idle; expired tepat pada 30 menit tidak aktif; expired tepat pada delapan jam umur absolut; timestamp login nol dianggap expired; dan timestamp aktivitas yang berada di masa depan terhadap waktu sekarang dianggap expired.
- **Relasi:** `App\\Libraries\\AdminSessionPolicy` dan filter `AdminSessionTimeout`.
- **Catatan:** angka uji menunjukkan batas idle 1.800 detik dan umur absolut 28.800 detik. Test menguji policy murni dengan timestamp yang diberikan, bukan integrasi filter/session penuh.
- **Status:** selesai dibaca; tidak dijalankan pada batch ini.


## 63. Batch 45 — Pembacaan test branding, CTA, Drive Album, dan Embed HTML

### `tests/unit/BrandingSettingsTest.php`
- **Kategori:** unit/contract test branding dan kompatibilitas CSP.
- **Fungsi:** mengunci kontrak pengaturan logo/favicon, perlindungan aset branding dari penghapusan, markup hero, embed internal, dan pemakaian branding oleh layout publik/admin.
- **Isi aktual:** memeriksa source `MasterController` memuat key `favicon_path` dan pasangan key logo/favicon; view settings memiliki pemeriksaan tipe/format melalui `in_array(` dan string MIME `image/png`. Test media memastikan `MediaController` mengenali aset yang sedang dipakai sebagai logo maupun favicon melalui variabel `$usedAsLogo` dan `$usedAsFavicon`. Test hero mengharuskan URL background dibentuk melalui `site_url(ltrim(...))`, elemen gambar memakai class `landing-hero-background`, atribut src di-escape, dan tidak ada atribut inline `style=`. Test embed internal memeriksa class `embed-frame`, atribut height dinamis, width 100%, dan tidak memakai style inline. Test layout publik dan admin memastikan keduanya membaca `Ppid.favicon_path`, `Ppid.logo_path`, serta rute `/media/`.
- **Relasi:** MasterController, MediaController, view settings, landing hero, renderer embed internal, layout publik dan manager.
- **Catatan:** test memeriksa kontrak source/markup melalui substring; bukan pengujian upload atau penghapusan file secara end-to-end.
- **Status:** selesai dibaca; tidak dijalankan pada batch ini.

### `tests/unit/ButtonCtaRendererTest.php`
- **Kategori:** unit test renderer Objek CTA.
- **Fungsi:** memverifikasi escaping konten/URL, kelas gaya tombol, atribut aksesibilitas, dan keamanan pembukaan tab baru.
- **Isi aktual:** merender view `components/objects/button_cta` dengan label berisi tag HTML, URL eksternal dengan query string, teks aksesibilitas, gaya outline, dan opsi tab baru. Assertion memeriksa URL di-escape sebagai atribut, kelas Bootstrap `btn btn-outline-primary` tetap ada bersama hook `public-cta-button--outline` dan `public-cta-button`, aria-label di-escape, target blank disertai `rel="noopener noreferrer"`, dan label diubah menjadi teks escaped. Test kedua memakai URL internal `/layanan`, gaya primary, dan tab baru nonaktif; memeriksa kelas yang sesuai serta tidak adanya target blank/rel.
- **Relasi:** `app/Views/components/objects/button_cta.php`, konfigurasi objek CTA, helper `site_url()` dan escaping view CI4.
- **Catatan:** cakupan test adalah hasil HTML renderer untuk dua variasi; tidak menguji penyimpanan konfigurasi CTA di database.
- **Status:** selesai dibaca; tidak dijalankan pada batch ini.

### `tests/unit/DriveAlbumSyncCommandTest.php`
- **Kategori:** unit/contract test command dan layanan sinkronisasi Google Drive Album.
- **Fungsi:** mengunci pemakaian allowlist sumber tepercaya, trigger otomatis, urutan lock dan transaksi sinkronisasi, identitas folder pada log, serta konsistensi allowlist di command/controller/renderer.
- **Isi aktual:** test pertama memeriksa command `DriveAlbumSync` mengambil sumber dari `TrustedSourceRegistry::driveSources()`, memanggil service sync dengan trigger `otomatis`, memakai nama command `drive:sync-albums`, dan memiliki jalur `EXIT_ERROR`. Test kedua membaca source `GoogleDriveAlbumSyncService`, menemukan posisi advisory lock `GET_LOCK`, pembacaan remote image, awal transaksi, lock row jenis objek `FOR UPDATE`, pembacaan setting sumber Drive, pemeriksaan identitas dengan `hash_equals`, dan penulisan snapshot `drive_album_file`; assertion memastikan urutannya lock → remote read → transaction → type lock → setting read → identity check → snapshot write. Test ini juga mencari query riwayat terbaru, pelepasan lock, dan blok finally. Test ketiga memeriksa kolom `folder_id` pada schema, patch 008, index komposit source/folder/tanggal, registrasi patch di script upgrade v3.1, penyimpanan folder ID oleh service, dan filter folder ID oleh controller. Test keempat memastikan command, controller, dan renderer publik semuanya memanggil allowlist Drive yang sama.
- **Relasi:** DriveAlbumSync command, GoogleDriveAlbumSyncService, TrustedSourceRegistry, schema.sql, patch 008, script upgrade, ObjekController, PageRendererService.
- **Catatan:** sebagian besar assertion menguji keberadaan teks dan urutan posisi kode dalam source; test ini bukan simulasi komunikasi Google Drive atau uji konkurensi database nyata.
- **Status:** selesai dibaca; tidak dijalankan pada batch ini.

### `tests/unit/EmbedHtmlSingleFileContractTest.php`
- **Kategori:** contract test fitur Embed HTML.
- **Fungsi:** memastikan alur upload, penyimpanan, rendering, route, sandbox, dan dokumentasi menggunakan satu file HTML mandiri, bukan paket ZIP.
- **Isi aktual:** membaca library `EmbedHtmlFile`, controller upload manager, controller asset publik, PageRendererService, form objek, view publik, Routes, dan Master CMS. Assertion memeriksa batas ukuran 5 MiB; ekstensi upload harus html; input upload bernama `file_html`; data tersimpan pada key `file_html`; renderer mengambil key tersebut dan membentuk URL `embed-html/{id}`; form menerima `.html,text/html` serta tidak menawarkan `paket_html` atau ZIP; iframe memakai `sandbox="allow-scripts"` tanpa `allow-forms`; response asset menerapkan `form-action 'none'`, `connect-src 'none'`, dan sandbox CSP `allow-scripts`; route hanya memiliki pola ID numerik dan tidak memiliki subpath asset bebas; Master CMS menyebut tepat satu file dan tidak menyatakan ZIP sebagai format yang diterima.
- **Relasi:** EmbedHtmlFile, EmbedHtmlController, EmbedHtmlAssetController, PageRendererService, form Objek, view publik Embed HTML, Routes, Master CMS.
- **Catatan:** test ini mengunci kontrak satu file HTML dan pembatasan sandbox melalui pemeriksaan source; tidak menguji upload file berbahaya atau rendering browser aktual.
- **Status:** selesai dibaca; tidak dijalankan pada batch ini.


## 64. Batch 46 — Pembacaan test Google Drive dan layanan dataset integrasi

### `tests/unit/GoogleDriveApiClientTest.php`
- **Kategori:** unit test klien Google Drive API.
- **Fungsi:** menguji validasi folder/file ID, pemfilteran metadata gambar, pagination, otorisasi akses publik, dan penolakan respons API yang tidak valid.
- **Isi aktual:** menyediakan token provider palsu melalui implementasi anonim `DriveAccessTokenProviderInterface`. Test daftar file menyuntikkan callback HTTP dan payload berisi JPEG, PDF, serta SVG; hanya JPEG yang diterima sebagai metadata gambar, ukuran dikonversi menjadi integer, waktu modifikasi dinormalisasi, token halaman diteruskan, page size dibatasi menjadi 1000, header Bearer dipasang, dan redirect dinonaktifkan. Test lain memastikan satu metadata file rusak membatalkan seluruh snapshot; folder ID tidak valid ditolak sebelum callback HTTP dipanggil; akses publik hanya diterima untuk permission `anyone/reader`; permission dapat ditemukan pada halaman pagination berikutnya; token halaman berulang ditolak; HTTP 403 dan JSON rusak ditolak; serta identifier permission/file yang malformed ditolak.
- **Relasi:** `GoogleDriveApiClient`, `DriveAccessTokenProviderInterface`, Google Drive Files API dan Permissions API.
- **Catatan:** request jaringan disimulasikan lewat callback; test tidak mengakses Google Drive sungguhan.
- **Status:** selesai dibaca; tidak dijalankan pada batch ini.

### `tests/unit/GoogleServiceAccountTokenProviderTest.php`
- **Kategori:** unit test penyedia OAuth service-account Google.
- **Fungsi:** memeriksa pembuatan dan cache access token, validasi lokasi/isi kredensial, dan penolakan respons OAuth yang tidak sesuai.
- **Isi aktual:** helper membuat pasangan RSA sementara dan file JSON kredensial service account di direktori temporary OS. Test token membuat provider dengan callback HTTP palsu, memanggil `accessToken()` dua kali, memastikan hanya satu request, endpoint token Google benar, redirect dinonaktifkan, JWT assertion terdiri dari tiga bagian, serta claim `iss`, scope Drive readonly, dan `aud` sesuai. File temporary dihapus dalam finally. Test berikutnya menulis file kredensial sementara di root repository dan mengharapkan provider menolaknya. Test respons OAuth menolak token bertipe `MAC`, bukan Bearer. Test kredensial kosong memastikan exception terjadi sebelum callback jaringan dipanggil.
- **Relasi:** `GoogleServiceAccountTokenProvider`, konfigurasi lokasi kredensial service account, endpoint OAuth Google, dan `GoogleDriveApiClient`.
- **Catatan:** private key dibangkitkan saat test, bukan berasal dari kredensial proyek. Test memakai callback HTTP palsu dan tidak meminta token Google sungguhan.
- **Status:** selesai dibaca; tidak dijalankan pada batch ini.

### `tests/unit/IntegrationDatasetServiceTest.php`
- **Kategori:** unit dan integration test dataset sinkronisasi WordPress/SAPA.
- **Fungsi:** mengunci whitelist metrik agregat SAPA, batas lima layanan teratas, penggunaan snapshot lokal, sanitasi URL gambar WordPress, struktur presentasi landing page, dan ranking layanan aktual pada database tes.
- **Isi aktual:** memeriksa daftar kode metrik SAPA berisi tujuh kode agregat serta tidak memasukkan ulasan individual. Pemeriksaan source memastikan layanan SAPA mengurutkan layanan dan membatasi hasil lima item, menyertakan lima ulasan terbaru, dan membatasi parameter limit 1–20. Test facade memastikan dataset membaca tabel snapshot WordPress dan SAPA beserta metadata TTL, memuat domain WordPress Matsafour, dan tidak memanggil curlrequest. Test renderer memeriksa binding dataset WordPress/SAPA pada PageRendererService. Test gambar WordPress memeriksa penggunaan URL gambar asli dan override lokal yang divalidasi. Test landing memeriksa seed SAPA overview sebagai blok kedua, mode kartu, class news-card-grid, lazy loading, dan selector CSS layout. Test view memastikan beberapa teks/metadata internal tidak ditampilkan pada statistik SAPA serta status snapshot WordPress ditampilkan. Test `safeLocalImagePath` menolak path relatif, traversal, ID media tidak valid, URL eksternal, dan path media dengan ekstensi; source harus memeriksa jenis file lokal dan soft-delete serta membentuk URL media dari ID. Test database terakhir memakai koneksi `tests`, membuka transaksi, menghapus metrik terkait di dalam transaksi, menambahkan metrik overview dan tujuh layanan dengan nilai berbeda, lalu memastikan service menghasilkan total tujuh layanan tetapi hanya lima teratas dengan urutan layanan 7 sampai 3. Transaksi selalu di-rollback.
- **Relasi:** IntegrationDatasetService, PageRendererService, PpidPagesSeeder, view statistik/datatable, landing-page.css, tabel `sapa_metrik`, tabel cache/log WordPress dan SAPA.
- **Catatan:** test database menggunakan transaksi dan rollback pada koneksi group `tests`; test tidak menjalankan sinkronisasi remote. Assertion source berbasis substring mengunci beberapa detail implementasi/markup secara tekstual.
- **Status:** selesai dibaca; tidak dijalankan pada batch ini.

### `tests/unit/LoginAttemptPolicyTest.php`
- **Kategori:** unit test kebijakan pembatasan percobaan login.
- **Fungsi:** memverifikasi ambang jumlah kegagalan yang menyebabkan lockout.
- **Isi aktual:** memastikan empat kegagalan belum mengunci akses, kegagalan kelima memicu lockout, dan jumlah kegagalan sembilan tetap berada dalam kondisi terkunci.
- **Relasi:** `App\\Libraries\\LoginAttemptPolicy` dan filter `LoginAttemptThrottle`.
- **Catatan:** test menguji policy berdasarkan jumlah kegagalan; tidak menguji penyimpanan counter, periode reset, alamat IP, atau respons HTTP filter.
- **Status:** selesai dibaca; tidak dijalankan pada batch ini.


## 65. Batch 47 — Pembacaan test SEO, bridge WordPress, rich text paste, dan sinkronisasi SAPA

### `tests/unit/PublicSeoConfigurationTest.php`
- **Kategori:** unit/contract test SEO publik.
- **Fungsi:** memastikan layout publik memakai default SEO global, pengaturan gambar Open Graph melalui media picker, dan halaman preview/mockup diberi instruksi noindex.
- **Isi aktual:** test pertama membaca layout publik dan memeriksa penggunaan setting `seo_judul_default`, `seo_deskripsi_default`, `seo_robots_default`, `seo_og_default`, metadata Open Graph title/description/url, Twitter card, dan nilai `noindex,nofollow`. Test kedua membaca view pengaturan master dan memastikan elemen picker/preview SEO OG tersedia, input bernama `seo_og_default`, dan integrasi ke `manager/media`. Test ketiga memastikan kondisi `$isNoIndex = ! empty($preview)` dan ekspresi robots noindex untuk preview.
- **Relasi:** `app/Views/public/layout.php`, `app/Views/manager/master/settings.php`, pengaturan `Ppid`, dan MediaController/media picker.
- **Catatan:** test mengunci kontrak melalui pencarian teks pada view; tidak melakukan crawl SEO atau memeriksa hasil render browser.
- **Status:** selesai dibaca; tidak dijalankan pada batch ini.

### `tests/unit/PublicWordPressNewsBridgeContractTest.php`
- **Kategori:** contract test bridge WordPress pada Embed HTML.
- **Fungsi:** memastikan konten Embed HTML dapat meminta berita WordPress melalui endpoint lokal publik, bukan mengakses API WordPress langsung.
- **Isi aktual:** membaca controller berita WordPress, JavaScript bridge, Routes, layout publik, view Embed HTML, dan controller asset. Assertion memeriksa controller mengambil `wordpressNews(100)`, membatasi teks melalui `min(24,...)` dan `mb_substr`; route endpoint lokal `api/public/wordpress-news` tersedia; layout memuat `embed-html-bridge.js`; iframe memiliki class `embed-html-frame`; bridge memakai message type `ppid:wordpress-news:request`, memvalidasi `event.source`, dan melakukan fetch dengan credentials same-origin; controller asset menetapkan `connect-src 'none'`; iframe hanya mengizinkan script dan tidak mengaktifkan `allow-same-origin`.
- **Relasi:** PublicWordPressNewsController, assets/js/embed-html-bridge.js, Routes, public layout, embed_html view, EmbedHtmlAssetController.
- **Catatan:** assertion memeriksa source dan markup; tidak mensimulasikan komunikasi postMessage antar-frame di browser.
- **Status:** selesai dibaca; tidak dijalankan pada batch ini.

### `tests/unit/RichTextPasteContractTest.php`
- **Kategori:** regression contract test editor teks kaya.
- **Fungsi:** mengunci dukungan paste HTML terformat dari clipboard, terutama tabel Word/Excel, sambil memeriksa daftar elemen/atribut yang diproses dan URL paste yang diamankan.
- **Isi aktual:** membaca `app/Views/manager/halaman/editor.php`; memastikan editor mengambil data clipboard `text/html` dan `text/plain`; allowlist mencakup TABLE/CAPTION/THEAD/TBODY/TFOOT/TR/TH/TD dan elemen format STRONG/B/EM/I/U/S/DEL; atribut tabel colspan/rowspan diproses; fungsi `safePasteUrl` tersedia; elemen SCRIPT/STYLE/IFRAME/OBJECT/EMBED disebut dalam daftar elemen yang ditangani; dan string kebijakan lama `plain-text paste policy` tidak ada.
- **Relasi:** view Page Editor, editor native, sanitasi/paste rich text.
- **Catatan:** test memeriksa kontrak source secara tekstual; tidak menjalankan simulasi clipboard browser atau pengujian paste lintas aplikasi.
- **Status:** selesai dibaca; tidak dijalankan pada batch ini.

### `tests/unit/SapaStatisticsSyncServiceTest.php`
- **Kategori:** unit/contract test sinkronisasi statistik SAPA.
- **Fungsi:** memeriksa normalisasi payload agregat dan ulasan publik, validasi konsistensi statistik, perilaku cache TTL, toleransi tabel ulasan opsional, pesan kegagalan database, dan penyimpanan snapshot SAPA.
- **Isi aktual:** test normalisasi memanggil method privat melalui Reflection dengan payload contoh; memeriksa sembilan metrik, pembulatan rata-rata, jumlah rating bintang lima, key metrik per layanan berbasis hash, sanitasi komentar HTML, dan pembuangan field internal. Test decode memastikan `terbaru` harus berupa JSON list, bukan object JSON. Test field ulasan malformed memastikan nilai array pada nama/layanan/komentar/waktu ditolak alih-alih dipaksa menjadi string. Test lain menolak total agregat yang tidak konsisten dan payload distribusi yang tidak valid. Kontrak command/settings memeriksa TTL default 1800 detik, hanya status sinkronisasi sukses yang menjadi dasar cache, opsi force melewati TTL, serta setting TTL tersedia pada seeder/controller/view. Test berikutnya memastikan tabel `sapa_ulasan` bersifat opsional untuk snapshot agregat utama, method `assertDatabaseWrite` memberikan konteks operasi database yang gagal, dan service memakai action publik `ulasanPublik`, menulis tabel metrik/ulasan/log sinkronisasi, memvalidasi host sumber script.google.com, serta memeriksa kesesuaian total distribusi dan total layanan. File ini hanya mendeklarasikan test-test tersebut; tidak ada eksekusi test pada batch ini.
- **Relasi:** SapaStatisticsSyncService, command SapaSync, PpidSettingsSeeder, MasterController, view pengaturan, tabel `sapa_metrik`, `sapa_ulasan`, `sapa_log_sinkron`.
- **Catatan:** pengujian memakai Reflection untuk method privat dan pencarian substring untuk kontrak source. Tidak menghubungi endpoint SAPA nyata pada test yang dibaca.
- **Status:** selesai dibaca; tidak dijalankan pada batch ini.


## 66. Batch 48 — Pembacaan test taxonomy, trusted source, WordPress sync, dan panduan test

### `tests/unit/TaxonomySeederContractTest.php`
- **Kategori:** contract test seeder taksonomi.
- **Fungsi:** mencegah seeder taksonomi membuat kategori data dan tahun default secara otomatis.
- **Isi aktual:** membaca `PpidTaxonomySeeder.php` dan memastikan source tidak memuat pemanggilan tabel `kategori_data` maupun `tahun`, serta tidak mendefinisikan variabel `$categories`.
- **Relasi:** `app/Database/Seeds/PpidTaxonomySeeder.php`.
- **Catatan:** test ini mengunci tidak adanya seed kategori/tahun melalui pemeriksaan string; tidak menguji isi database setelah seeding.
- **Status:** selesai dibaca; tidak dijalankan pada batch ini.

### `tests/unit/TrustedSourceRegistryTest.php`
- **Kategori:** unit test registri sumber tepercaya.
- **Fungsi:** memeriksa parsing konfigurasi folder Google Drive, perlindungan sumber yang sudah direferensikan, serta pembatasan URL Embed pada origin HTTPS dan prefix path yang disetujui.
- **Isi aktual:** Drive sources hanya menerima entri well-formed dan unik; entri duplikat atau tanpa ID tidak dimasukkan. Perubahan label sumber Drive tidak dianggap perubahan identitas bila field pembanding hanya `folder_id`, sedangkan perubahan origin embed yang direferensikan terdeteksi. Penghapusan sumber Drive yang masih direferensikan juga terdeteksi. Resolusi embed menerima path di dalam prefix yang dikonfigurasi dan menolak path di luar prefix, URL absolut ke host lain, traversal `..` yang di-encode satu atau dua kali, query, dan key sumber yang tidak dikenal. Registry juga menolak origin HTTP dan prefix path yang mengandung traversal.
- **Relasi:** `App\Libraries\TrustedSourceRegistry`; registrasi Drive Album dan Embed Internal.
- **Catatan:** test memakai input konfigurasi dan referensi buatan dalam unit test; tidak mengakses Google Drive atau host embed eksternal.
- **Status:** selesai dibaca; tidak dijalankan pada batch ini.

### `tests/unit/WordPressNewsSyncServiceTest.php`
- **Kategori:** unit/contract test sinkronisasi berita WordPress.
- **Fungsi:** menguji normalisasi konten, validitas snapshot JSON, pembatasan sumber dan redirect, validasi gambar, preservasi override media lokal, dan kontrak penyimpanan cache berita.
- **Isi aktual:** method `plainText` mengubah HTML menjadi teks biasa. Jumlah post homepage dibatasi antara 1 dan 24. Snapshot harus berupa JSON list; object JSON ditolak. Bentuk post divalidasi untuk tipe field title/excerpt/date, dan ID post harus unik. Base URL dibatasi ke host HTTPS `matsafour.mtsn4jombang.sch.id` tanpa port/path/query/fragment tambahan; redirect juga harus tetap pada host HTTPS tepercaya. Featured image diterima dari media WordPress atau inline content hanya bila URL berada pada host media tepercaya. Saat post disegarkan, `gambar_path_lokal` yang dikelola lokal dipertahankan; post baru mendapat nilai null. Pemeriksaan source service memastikan REST endpoint read-only, field request terbatas, tabel cache/log digunakan, post yang tidak lagi ada dibersihkan, snapshot kosong hasil normalisasi dari input nonkosong ditolak, snapshot sukses sebelumnya dipertahankan sebagai fallback, row cache dikunci dengan `FOR UPDATE`, jumlah hasil normalisasi harus sesuai, dan redirect divalidasi.
- **Relasi:** `App\Services\WordPressNewsSyncService`, endpoint REST WordPress matsafour, tabel `wp_cache_post` dan `wp_log_sinkron`.
- **Catatan:** test memanggil beberapa method privat melalui Reflection dan memeriksa source secara tekstual. Tidak ada bukti dari file ini bahwa sinkronisasi ke WordPress nyata dijalankan saat test.
- **Status:** selesai dibaca; tidak dijalankan pada batch ini.

### `tests/README.md`
- **Kategori:** panduan bawaan CodeIgniter 4 untuk menjalankan test.
- **Fungsi:** menjelaskan kebutuhan PHPUnit, konfigurasi database test, perintah menjalankan test, coverage, konfigurasi PHPUnit, dan pola penulisan test.
- **Isi aktual:** menyarankan instalasi dependency dengan Composer; menjelaskan Xdebug untuk coverage; meminta konfigurasi grup database `tests` pada `app/Config/Database.php` atau `.env`; memberi perintah PHPUnit untuk seluruh suite maupun direktori tertentu; menjelaskan output coverage text/HTML; menyebut `phpunit.dist.xml`; dan menggunakan `CIUnitTestCase` sebagai basis test.
- **Relasi:** CodeIgniter 4 testing, PHPUnit, `phpunit.dist.xml`, konfigurasi database group `tests`.
- **Catatan penting:** dokumentasi ini merupakan quick-start generik bawaan dan menyebut PHPUnit 9.x sebagai versi saat penulisan. Informasi versi tersebut tidak boleh dianggap sebagai versi runtime repository saat ini; versi aktual perlu dilihat dari dependency/lingkungan, bukan disimpulkan dari README. Petunjuk konfigurasi database juga bersifat umum dan harus dibaca bersama konfigurasi test aktif proyek serta aturan pemisahan database test.
- **Status:** selesai dibaca; tidak menjalankan perintah test atau coverage pada batch ini.


## 67. Batch 49 — Pembacaan pemeriksaan editor dan script database

### `scripts/check-inline-editor-js.mjs`
- **Kategori:** pemeriksaan sintaks JavaScript inline editor.
- **Fungsi:** memvalidasi blok JavaScript inline pada view editor halaman tanpa menjalankan browser.
- **Isi aktual:** membaca `app/Views/manager/halaman/editor.php`, mengambil seluruh elemen `script` tanpa atribut `src`, gagal bila tidak ada blok inline, lalu mengompilasi tiap blok menggunakan `node:vm` `Script`. Script juga menggagalkan pemeriksaan bila masih ada `document.execCommand` atau ekspresi shortcut undo/redo `restoreEditorHistory(event.shiftKey?'redo':'undo')` tidak ditemukan.
- **Relasi:** view editor halaman dan runtime Node.js.
- **Batas pemeriksaan:** kompilasi sintaks bukan pengujian perilaku DOM, interaksi editor, atau kompatibilitas browser. File ini hanya memeriksa satu view yang ditentukan secara hard-coded.
- **Status:** selesai dibaca; script tidak dijalankan pada batch ini.

### `scripts/db-patch-006-item-konten-tautan.ps1`
- **Kategori:** script PowerShell patch skema database aplikasi.
- **Fungsi:** menambahkan kolom `item_konten.tautan` dengan menjalankan SQL patch nomor 006 secara terkendali.
- **Isi aktual:** wajib menerima parameter database yang dibatasi ke `ppid`; membaca konfigurasi database dari `.env`; memastikan target sama dengan database yang dikonfigurasi; menolak lingkungan testing atau grup `tests`; mencari executable MySQL dan mysqldump; memeriksa apakah kolom sudah ada; membuat dump database sebelum perubahan; menjalankan `database/patches/006_item_konten_tautan.sql`; lalu memverifikasi keberadaan kolom. Password diteruskan melalui environment variable `MYSQL_PWD` dan nilai sebelumnya dipulihkan dalam blok `finally`.
- **Relasi:** `.env`, tabel `item_konten`, SQL patch 006, MySQL/MariaDB, folder `backups`.
- **Catatan operasional:** script dapat mengubah database aplikasi `ppid`. Jangan menjalankannya hanya untuk keperluan pembacaan dokumentasi. Backup diwajibkan oleh alur script sebelum patch diterapkan.
- **Status:** selesai dibaca; tidak dijalankan.

### `scripts/db-populate-informasi-berkala.ps1`
- **Kategori:** script PowerShell pembersihan placeholder dan pengisian konten database aplikasi.
- **Fungsi:** menjalankan patch SQL untuk membersihkan objek placeholder tertentu dan mengisi objek Informasi Berkala.
- **Isi aktual:** parameter target dibatasi ke `ppid`; memvalidasi nama database terhadap `.env`; menolak konfigurasi testing/grup `tests`; mencari MySQL dan mysqldump; memastikan objek ID 81 memiliki nama dengan awalan `SEED:5_A:Informasi Berkala` dan `is_mockup=0`; membuat dump penuh sebelum menjalankan `database/patches/009_cleanup_mockups_and_seed_informasi_berkala.sql`; kemudian memverifikasi terdapat tepat 38 item aktif pada objek 81 dan tidak ada objek aktif pada rentang ID 75–84 selain ID 81. Pesan akhirnya menyatakan CTA dan integrasi nyata dipertahankan.
- **Relasi:** objek ID 81, tabel `objek` dan `item_konten`, SQL patch 009, database `ppid`, folder `backups`.
- **Catatan operasional:** script ini melakukan perubahan data yang bersifat destruktif terhadap placeholder pada database aplikasi. Validasi ID/nama objek dan backup adalah prasyarat penting. Jangan menjalankannya sebagai bagian dari pembacaan file.
- **Status:** selesai dibaca; tidak dijalankan.

### `scripts/db-reset.ps1`
- **Kategori:** script reset skema database PHPUnit.
- **Fungsi:** mengosongkan dan membangun ulang skema database uji `ppid_test`, bukan database aplikasi.
- **Isi aktual:** hanya berjalan jika switch `-Test` diberikan; target database ditetapkan konstan ke `ppid_test`. Script mencari MySQL, membaca kredensial dari environment atau `.env`, memastikan `database/schema.sql` dan `database/vendor-shield.sql` tersedia, membuat database uji bila belum ada, menghapus semua tabel yang ditemukan setelah mematikan pemeriksaan foreign key, mengimpor `vendor-shield.sql` dan `schema.sql`, lalu menampilkan hasil verifikasi tabel. Script secara eksplisit menyatakan tidak menjalankan seeder aplikasi dan tidak menyentuh database `ppid`.
- **Relasi:** `database/schema.sql`, `database/vendor-shield.sql`, database `ppid_test`, MySQL.
- **Catatan operasional:** meskipun targetnya database uji, script menghapus seluruh tabel di `ppid_test`. Pastikan target dan isi database uji benar sebelum menjalankannya. Tidak ada backup otomatis pada script ini.
- **Status:** selesai dibaca; tidak dijalankan pada batch ini.


## 68. Batch 50 — Pembacaan script seed test, upgrade, ekspor schema vendor, dan dependency

### `scripts/db-seed-test.ps1`
- **Kategori:** script PowerShell untuk menjalankan dan memverifikasi seeder pada database PHPUnit.
- **Fungsi:** menjalankan `DatabaseSeeder` dua kali pada database `ppid_test` untuk memeriksa idempotensi dan memverifikasi jumlah data seed.
- **Isi aktual:** membaca kredensial MySQL dari `.env`; memastikan database `ppid_test` sudah ada; menyimpan environment sebelumnya; mengatur `CI_ENVIRONMENT=testing` dan `PPID_DB_GROUP=tests`; menjalankan `php spark db:seed DatabaseSeeder` dua kali; mengembalikan environment; lalu memeriksa jumlah halaman, menu aktif, submenu aktif, objek berawalan `SEED:`, dan item ber-slug `seed-`. Nilai yang diharapkan adalah `pages=35;menus=7;submenus=29;objects=34;items=21`.
- **Relasi:** `scripts/db-reset.ps1`, `DatabaseSeeder`, konfigurasi database group `tests`, database `ppid_test`.
- **Catatan operasional:** script hanya memeriksa keberadaan database uji sebelum seeding. Pastikan konfigurasi database dan seeder tetap benar-benar mengarah ke `ppid_test`. Script tidak membuat backup.
- **Status:** selesai dibaca; tidak dijalankan.

### `scripts/db-upgrade-v3.1.ps1`
- **Kategori:** script PowerShell upgrade skema database aplikasi.
- **Fungsi:** melakukan migrasi bertahap menuju skema CMS v3.1, memastikan beberapa patch tambahan tersedia, menjalankan seeder, dan memeriksa data penting sebelum/sesudah upgrade.
- **Isi aktual:** target database dibatasi ke `ppid` dan harus cocok dengan `.env`; lingkungan testing ditolak. Script membuat dump penuh sebelum perubahan, menghitung akun dan settings, lalu memeriksa apakah seluruh tiga tabel dan dua kolom legacy tersedia. Bila lengkap, patch 003 dijalankan; bila seluruhnya sudah tidak ada, patch dilewati; kondisi parsial dihentikan. Berikutnya script menjalankan patch 004 Google Drive snapshot, 005 SAPA public reviews snapshot, 006 kolom tautan item konten, 007 penanda pemulihan submenu, dan 008 identitas folder pada log sinkronisasi Drive. Setelah itu `DatabaseSeeder` dijalankan. Pemeriksaan akhir memastikan jumlah akun tidak berubah, jumlah settings tidak berkurang, struktur legacy sudah tidak ada, dan menampilkan ringkasan jumlah seed.
- **Relasi:** `database/patches/003_...` sampai `008_...`, `DatabaseSeeder`, tabel `users`, `settings`, database `ppid`, folder `backups`.
- **Catatan penting:** komentar dan output script menyebut konten simulasi pada tahap seeding. Ini harus dipahami sebagai perilaku script pada saat dibuat, bukan izin untuk menambah atau mengembalikan dummy content pada CMS aktif. DDL MySQL/MariaDB dapat commit secara implisit; backup diperlukan karena kegagalan dapat meninggalkan skema parsial. Script ini menyentuh database aplikasi dan tidak dijalankan dalam pembacaan ini.
- **Status:** selesai dibaca; tidak dijalankan.

### `scripts/export-vendor-schema.ps1`
- **Kategori:** script PowerShell ekspor struktur tabel vendor Shield/Settings.
- **Fungsi:** membangun database sementara/target yang harus kosong, menjalankan migrasi resmi paket Shield dan Settings, lalu mengekspor struktur tabel dan migration ledger ke `database/vendor-shield.sql`.
- **Isi aktual:** memvalidasi nama database dan kecocokannya dengan `.env`; mencari MySQL, mysqldump, dan autoload Composer; memastikan `database/schema.sql` tersedia; membuat database bila belum ada; menolak database yang sudah berisi tabel; menjalankan migrasi namespace `CodeIgniter\Shield` dan `CodeIgniter\Settings`; memverifikasi tabel wajib users, auth identities/groups/logins, dan settings; mengekspor schema tanpa data serta migration ledger; kemudian mencoba menormalisasi collation dan default kolom teks agar kompatibel dengan MySQL 5.7. Output ditujukan ke `database/vendor-shield.sql`.
- **Relasi:** CodeIgniter Shield, CodeIgniter Settings, `database/vendor-shield.sql`, `database/vendor-migrations-data.sql`, database yang dipilih, Composer.
- **Catatan pemeriksaan source:** isi file yang dibaca memperlihatkan bagian regex penghapusan `DEFAULT NULL` pada kolom TEXT/BLOB terpecah oleh blok penulisan file dan argumen pengganti `'$1$2'` muncul setelah pemanggilan `WriteAllText`, diikuti blok penulisan/validasi kedua. Struktur tersebut tampak tidak konsisten dan berpotensi menjadi kesalahan sintaks/urutan PowerShell. Ini dicatat sebagai temuan pembacaan, bukan dinyatakan sudah diuji; script tidak dijalankan. Perlu pemeriksaan khusus terhadap keseluruhan blok regex sebelum script digunakan.
- **Catatan operasional:** parameter default adalah `ppid`; script membuat database jika belum ada tetapi menolak database yang sudah memiliki tabel. Karena target default dapat berupa database aplikasi, jangan jalankan tanpa memastikan target kosong dan aman.
- **Status:** selesai dibaca; tidak dijalankan.

### `scripts/update-dependencies.ps1`
- **Kategori:** script PowerShell pemutakhiran dependency Composer.
- **Fungsi:** memperbarui tiga dependency tertentu beserta dependency terkait, memvalidasi konfigurasi Composer, dan memperbarui lockfile.
- **Isi aktual:** memastikan perintah Composer tersedia; menjalankan `composer update codeigniter4/shield codeigniter4/settings ezyang/htmlpurifier --with-all-dependencies`; menjalankan `composer validate --strict`; dan menggagalkan proses bila salah satu perintah memiliki exit code nonzero.
- **Relasi:** `composer.json`, `composer.lock`, paket CodeIgniter Shield, CodeIgniter Settings, HTML Purifier.
- **Catatan operasional:** script melakukan pembaruan dependency dan dapat mengubah `composer.lock`; bukan sekadar pemeriksaan. Perubahan versi harus ditinjau dan diuji sebelum digabungkan.
- **Status:** selesai dibaca; tidak dijalankan.


## 69. Batch 51 — Pembacaan perlindungan direktori dan fixture pendukung PHPUnit

### tests/.htaccess
- **Kategori:** aturan akses Apache untuk direktori test.
- **Fungsi:** menolak akses HTTP langsung ke seluruh isi direktori tests.
- **Isi aktual:** pada Apache dengan authz_core_module, menerapkan Require all denied; pada konfigurasi Apache lama tanpa modul tersebut, menerapkan Deny from all.
- **Relasi:** direktori tests/, konfigurasi Apache/HTTP server.
- **Catatan:** aturan ini hanya berlaku pada server yang membaca .htaccess dan mengizinkan override terkait. Ini bukan pengganti pengamanan akses pada server yang tidak menggunakan Apache.
- **Status:** selesai dibaca; tidak diuji pada server.

### tests/_support/Database/Migrations/2020-02-22-222222_example_migration.php
- **Kategori:** fixture migration contoh CodeIgniter untuk test.
- **Fungsi:** membuat tabel factories pada database group tests untuk kebutuhan test yang menggunakan migration contoh.
- **Isi aktual:** class ExampleMigration menetapkan $DBGroup = 'tests'; method up() membuat kolom id, name, uid, class, icon, summary, timestamp, dan soft-delete timestamp; menambahkan index pada name, uid, kombinasi deleted_at/id, dan created_at; lalu membuat tabel factories. Method down() menghapus tabel tersebut.
- **Relasi:** CodeIgniter Migration Forge, database group tests, fixture ExampleSeeder.php dan ExampleModel.php.
- **Catatan:** ini adalah migration contoh pada area support test, bukan migration skema PPID produksi.
- **Status:** selesai dibaca; tidak dijalankan.

### tests/_support/Database/Seeds/ExampleSeeder.php
- **Kategori:** fixture seeder contoh untuk test.
- **Fungsi:** mengisi tabel factories dengan tiga record contoh.
- **Isi aktual:** menyiapkan record Test Factory, Widget Factory, dan Evil Factory; mengosongkan tabel melalui emptyTable(); kemudian memasukkan setiap record satu per satu.
- **Relasi:** tabel factories yang dibuat oleh ExampleMigration; model contoh ExampleModel.php.
- **Catatan:** data di dalam file merupakan data fixture untuk pengujian, bukan data resmi madrasah atau konten PPID. Karena seeder mengosongkan tabel target, penggunaannya harus dibatasi pada database test.
- **Status:** selesai dibaca; tidak dijalankan.

### tests/_support/Libraries/ConfigReader.php
- **Kategori:** helper pembaca konfigurasi untuk test.
- **Fungsi:** menyediakan turunan dari Config\App yang tidak menjalankan constructor induk.
- **Isi aktual:** class ConfigReader memperluas Config\App dan memiliki constructor kosong. Komentar menyatakan tujuannya mencegah constructor memuat nilai eksternal sehingga nilai lokal dari file konfigurasi dapat dibaca.
- **Relasi:** app/Config/App.php, test yang perlu membaca nilai konfigurasi lokal tanpa proses pemuatan nilai eksternal.
- **Catatan:** class ini tidak mengimplementasikan pembacaan file tambahan; perilaku yang tersedia hanya meniadakan constructor induk.
- **Status:** selesai dibaca; tidak dijalankan.

### tests/_support/Models/ExampleModel.php
- **Kategori:** fixture model contoh CodeIgniter untuk test.
- **Fungsi:** memetakan model ke tabel factories yang digunakan fixture migration dan seeder.
- **Isi aktual:** class ExampleModel menggunakan tabel factories, primary key id, return type object, tanpa soft delete, allowed fields name/uid/class/icon/summary, timestamp aktif, validation rules dan messages kosong, serta skipValidation false.
- **Relasi:** ExampleMigration.php, ExampleSeeder.php, tabel test factories.
- **Catatan:** model ini merupakan contoh pendukung test, bukan model domain aplikasi PPID.
- **Status:** selesai dibaca; tidak dijalankan.

### tests/index.html
- **Kategori:** halaman statis penolakan akses direktori.
- **Fungsi:** menampilkan pesan 403 Forbidden apabila direktori test diakses sebagai halaman web.
- **Isi aktual:** dokumen HTML minimal dengan judul 403 Forbidden dan paragraf Directory access is forbidden.
- **Relasi:** perlindungan akses direktori tests/, bersama tests/.htaccess.
- **Status:** selesai dibaca; tidak diuji pada web server.


## 70. Pemeriksaan silang implementasi aktual — temuan yang memengaruhi CMS

Pemeriksaan dilakukan terhadap Master CMS v3.7, source aktual, kontrak test, workflow CI, dan log CI pada commit dokumentasi terakhir. Bagian ini membedakan bug implementasi, test yang tertinggal, serta catatan operasional yang tidak lagi sesuai dengan kode. Tidak ada kode aplikasi atau database yang diubah dalam pemeriksaan ini.

### A. Temuan terkonfirmasi — CI gagal pada dua database

- Workflow CI run 50961612894 (PPID Foundation CI, run 2326) berstatus failure pada MariaDB 10.4 dan MySQL 5.7.
- Pada masing-masing job, langkah setup database, seed, validasi JavaScript, validasi PowerShell yang dipilih workflow, dan PHP syntax check selesai sukses. Langkah PHPUnit gagal.
- Hasil PHPUnit: 343 tests, 2.025 assertions, 1 error, 5 failures.
- Rincian error dan failure:
  1. PublicWordPressNewsBridgeContractTest::testEmbedHtmlWordPressBridgeUsesOnlyTheLocalPublicCacheEndpoint — error karena FCPATH/assets/js/embed-html-bridge.js tidak ditemukan.
  2. HalamanModuleContractTest::testRichTextEditorUsesRangeBasedFormattingWithoutDeprecatedExecCommand — kontrak test editor tidak sesuai dengan implementasi editor saat ini.
  3. ObjectRegistryContractTest::testMediaRestoreAndSiteIdentityUseDeliverableImageTypes — kontrak pemeriksaan source media/identitas gagal.
  4. ObjekV3RegistryContractTest::testPageEditorMediaPickerAvoidsInlineStyleMutationsUnderCsp — pemeriksaan source editor gagal.
  5. PublicSeoConfigurationTest::testSeoOgSettingUsesMediaLibraryPickerInsteadOfManualMediaId — test masih mengharapkan atribut name="seo_og_default".
  6. PublicSocialImageContractTest::testPublicLayoutAlwaysPublishesRasterSocialImageMetadata — layout tidak memuat og:image:width dan og:image:height.
- Rujukan workflow: https://github.com/Al-Faroz/ppid_mtsn4jbg/actions/runs/50961612894

### B. Potensi masalah penyajian JavaScript bridge Embed HTML

- Source aktual: file bridge berada di assets/js/embed-html-bridge.js.
- Pemanggil aktual: app/Views/public/layout.php meminta URL assets/js/embed-html-bridge.js.
- Kontrak test: PublicWordPressNewsBridgeContractTest.php membaca FCPATH . 'assets/js/embed-html-bridge.js', yang pada CI mengarah ke direktori publik public/assets/js/.
- Kondisi repository: file terlacak berada di root assets/js/; tidak ditemukan file public/assets/js/embed-html-bridge.js pada tree repository.
- Dampak: test gagal sebelum memeriksa kontrak bridge. Jika proses deployment tidak menyalin/memublikasikan folder root assets ke document root public/assets, browser tidak akan memperoleh file bridge dan integrasi berita WordPress dari iframe Embed HTML tidak berjalan.
- Status: path publik/deployment mapping perlu diperbaiki atau dibuktikan. Jangan menganggap bridge aktif hanya karena file source ada.

### C. Kontradiksi metadata SEO Open Graph

- app/Views/public/layout.php saat ini menghasilkan og:image, og:image:secure_url, og:image:type bila diketahui, dan twitter:image; tidak menghasilkan og:image:width maupun og:image:height.
- tests/unit/PublicSeoInfrastructureTest.php justru mensyaratkan kedua metadata dimensi tidak ada.
- tests/unit/PublicSocialImageContractTest.php mensyaratkan kedua metadata dimensi ada.
- docs/STATUS.md menyatakan dimensi 1200×630 telah ditambahkan, tetapi source layout aktual tidak mengeluarkannya.
- Dampak: kontrak test saling bertentangan dan salah satunya gagal pada CI. Catatan STATUS juga tidak menggambarkan output aktual.
- Keputusan yang belum diambil: tentukan satu kontrak SEO. Jika dimensi dipertahankan sebagai target, tambahkan metadata width/height pada layout dan ubah test lama yang melarangnya. Jika tidak menjadi kebutuhan, hapus klaim STATUS dan sesuaikan test baru. Jangan menyelesaikan dengan membiarkan dua test berlawanan.

### D. Test SEO pemilih gambar tertinggal dari form dan controller

- app/Views/manager/master/settings.php mengirim field seo_og_media dan seo_og_external; form tidak mengirim name="seo_og_default" dari hidden preview.
- MasterController::saveSettings() secara eksplisit membaca seo_og_external dan seo_og_media, memilih nilai yang diisi, lalu menyimpannya ke key Settings seo_og_default. Komentar controller menyebut penyimpanan tidak boleh bergantung pada JavaScript preview.
- Karena itu, kegagalan PublicSeoConfigurationTest pada ekspektasi name="seo_og_default" merupakan test yang tertinggal dari kontrak form sebelumnya, bukan bukti bahwa pemilih gambar gagal menyimpan.
- Tindakan yang tepat: perbarui kontrak test untuk memeriksa nama field baru dan pemetaan server-side. Jangan mengembalikan hidden input sebagai satu-satunya sumber nilai hanya demi meluluskan test lama.

### E. Kontrak test Page Editor tidak seluruhnya mengikuti implementasi terbaru

- Editor saat ini menerima text/html lebih dahulu, membangun ulang HTML melalui allowlist semantik, lalu menggunakan text/plain sebagai fallback. Ini berbeda dari kontrak lama yang mengasumsikan paste teks biasa sebagai jalur utama.
- Test HalamanModuleContractTest masih memeriksa detail implementasi lama seperti bentuk ekspresi pemrosesan plain text dan helper tertentu. Test tersebut perlu direkonsiliasi terhadap perilaku yang benar-benar diwajibkan Master v3.7, bukan sekadar diubah agar string tertentu muncul.
- ObjekV3RegistryContractTest mencari substring style= secara mentah. Source editor memuat node.getAttribute('style') saat membaca clipboard Office untuk mengambil format tebal/miring/garis bawah. Itu bukan atribut style pada elemen editor yang dirender. Pemeriksaan substring ini menghasilkan false positive terhadap kode parser clipboard.
- Namun, pemeriksaan CSP tetap perlu memisahkan tiga hal: atribut style pada markup editor, mutasi element.style saat runtime, dan pembacaan atribut style dari HTML clipboard yang kemudian dibuang. Ketiganya bukan kondisi yang sama.
- Dampak: beberapa failure CI berasal dari test yang terlalu terikat pada bentuk source lama atau pencarian substring yang tidak membedakan konteks. Acceptance tetap harus memeriksa perilaku paste, sanitasi, simpan-buka ulang, dan CSP di browser.

### F. Script seed test memiliki angka ekspektasi yang sudah usang

- scripts/db-seed-test.ps1 mengharapkan objects=34;items=21.
- app/Database/Seeds/DatabaseSeeder.php memanggil PpidPagesSeeder, dan implementasi seeder saat ini membuat 35 halaman kosong serta dua Objek integrasi aktif (WordPress dan SAPA), tanpa item konten simulasi.
- Workflow CI pada run yang diperiksa berhasil menjalankan seed dan secara eksplisit memverifikasi objek=2 serta item_konten=0 pada database uji.
- Dampak: db-seed-test.ps1 akan gagal pada verifikasi akhir meskipun seeder saat ini bekerja sesuai Master. Angka ekspektasi script harus diperbarui mengikuti kontrak seed terkini; jangan mengubah seeder untuk memenuhi angka lama.
- Pesan di db-upgrade-v3.1.ps1 yang menyebut “konten simulasi” juga sudah tidak akurat terhadap seeder aktual. Script upgrade memanggil DatabaseSeeder yang sekarang memasang halaman kosong dan integrasi nyata, bukan data konten simulasi.

### G. Script ekspor schema vendor belum tercakup validasi PowerShell CI

- scripts/export-vendor-schema.ps1 yang dibaca masih memiliki blok [regex]::Replace( yang terpotong: argumen pola berhenti pada baris yang belum menutup string/pemanggilan, lalu kode encoding dan penulisan file muncul sebelum argumen pengganti '$1$2' yang terletak setelah blok output.
- Ini merupakan indikasi kuat bahwa susunan source script tidak valid dan perlu diperbaiki sebelum digunakan.
- Langkah “Validate PowerShell database scripts” pada .github/workflows/ci.yml hanya mem-parse db-reset.ps1, db-upgrade-v3.1.ps1, dan db-seed-test.ps1. Script ekspor vendor tidak termasuk daftar tersebut, sehingga keberhasilan langkah CI itu tidak membuktikan export-vendor-schema.ps1 valid.
- Dampak: generator database/vendor-shield.sql berisiko tidak dapat dijalankan. Jangan jalankan script ini pada database aplikasi; perbaiki dan validasi parser pada target database sementara yang kosong terlebih dahulu.

### H. Kesesuaian yang dikonfirmasi pada seeder dan model blok

- PpidPagesSeeder menyatakan dan menjalankan pola halaman starter kosong; konten editorial yang ada tidak ditimpa. Dua Objek Landing yang dibuat menggunakan dataset integrasi WordPress dan SAPA, bukan angka atau berita simulasi.
- PageBlockService dan HalamanController menggunakan halaman_blok untuk Teks Kaya dan referensi Objek. Ini sejalan dengan invarian Master bahwa halaman_blok merupakan sumber tunggal susunan konten.
- Routes.php menempatkan modul Manager di balik filter session, session policy, dan group Super Admin/Operator. Pemeriksaan kewenangan tambahan pada MasterController juga terlihat untuk menu, submenu, users, activity, dan perubahan allowlist Embed Internal.
- ObjekController dan Page Editor saat ini mengenali delapan kode jenis Objek, termasuk embed_html. Daftar tujuh jenis pada AGENTS.md tetap tertinggal dari Master v3.7 dan registry aktif.
- Temuan kesesuaian ini bersifat pemeriksaan source; bukan pengganti acceptance browser atau pengujian konkurensi database.

### Prioritas tindak lanjut

1. P1 — pastikan asset bridge tersedia pada document root dan perbaiki error CI FCPATH/assets/js/embed-html-bridge.js.
2. P1 — rekonsiliasi lima failure PHPUnit dengan source aktual; jangan menurunkan standar perilaku hanya untuk menyesuaikan string test.
3. P1 — tetapkan satu kontrak metadata dimensi Open Graph dan selaraskan layout, test, serta STATUS.
4. P2 — perbarui ekspektasi db-seed-test.ps1 dari kondisi seed aktual.
5. P2 — perbaiki parser/struktur export-vendor-schema.ps1 dan masukkan file tersebut ke validasi PowerShell CI.
6. P2 — selaraskan keterangan lama db-upgrade-v3.1.ps1 dengan perilaku seeder saat ini.

Batas pemeriksaan: tidak ada perubahan source aplikasi, database, atau konfigurasi produksi. Run CI yang dicatat di atas adalah bukti aktual kegagalan pada HEAD yang diperiksa, bukan hasil tes yang dijalankan ulang secara lokal.


## 71. ERD sederhana berdasarkan dump struktur database `ppid` — 22 Desember 2026

Sumber: dump struktur `ppid (26).sql` yang diberikan pengguna. Dump dibuat dari MariaDB 10.4.32. Analisis ini menggunakan definisi tabel, indeks, dan constraint pada dump; tidak membaca atau menyalin isi record.

### Ringkasan skema

- Terdapat **27 tabel**: tabel inti CMS, integrasi WordPress/SAPA, autentikasi Shield, pengaturan CI4, migration ledger, dan tabel fixture `factories`.
- Relasi pada ERD di bawah adalah **foreign key yang benar-benar didefinisikan** di dump, bukan dugaan berdasarkan nama kolom.
- Kolom seperti `dibuat_oleh`, `diubah_oleh`, `user_id` pada log, dan `entitas_id` pada indeks pencarian tidak semuanya memiliki foreign key. Relasi logis tersebut tidak digambar sebagai relasi FK.
- `indeks_pencarian` bersifat polimorfik melalui pasangan `tipe` dan `entitas_id`; targetnya dapat berupa halaman, item, atau data WordPress. Database tidak menetapkan FK ke ketiga tabel tersebut.
- `halaman_blok.jenis_blok` menentukan apakah blok berisi konten langsung atau referensi objek melalui `objek_id`. FK ke `objek` tersedia, sedangkan `objek_id` nullable.

### ERD relasi foreign key

```mermaid
erDiagram
    users ||--o{ auth_groups_users : "user_id"
    users ||--o{ auth_identities : "user_id"
    users ||--o{ auth_permissions_users : "user_id"
    users ||--o{ auth_remember_tokens : "user_id"

    file o|--o{ halaman : "og_file_id"
    halaman ||--o{ halaman_blok : "halaman_id"
    objek o|--o{ halaman_blok : "objek_id"
    halaman_blok ||--o{ halaman_blok_media : "halaman_blok_id"
    file ||--o{ halaman_blok_media : "file_id"

    jenis_objek ||--o{ objek : "jenis_objek_id"
    objek ||--o{ item_konten : "objek_id"
    tahun o|--o{ item_konten : "tahun_id"
    file o|--o{ item_konten : "file_id"

    halaman o|--o{ menu : "halaman_id"
    menu ||--o{ sub_menu : "menu_id"
    halaman ||--o{ sub_menu : "halaman_id"

    struktur_organisasi o|--o{ struktur_organisasi : "parent_id"
    file o|--o{ struktur_organisasi : "foto_file_id"
```

### Kelompok tabel dan peran

| Kelompok | Tabel | Peran utama |
|---|---|---|
| Struktur halaman | `halaman`, `halaman_blok`, `halaman_blok_media` | Halaman, susunan blok, dan media yang dilekatkan pada blok |
| Registry objek | `jenis_objek`, `objek`, `item_konten`, `tahun` | Jenis objek, konfigurasi/data objek, item konten, dan tahun |
| Media | `file` | Metadata file lokal/Drive, URL, status tautan, dimensi, dan ukuran |
| Navigasi | `menu`, `sub_menu` | Menu dan submenu yang dapat mengarah ke halaman |
| Profil organisasi | `struktur_organisasi` | Struktur jabatan hierarkis dan foto dari tabel file |
| SEO/pencarian | `indeks_pencarian`, `redirect` | Indeks pencarian polimorfik dan aturan redirect |
| Integrasi WordPress | `wp_cache_post`, `wp_log_sinkron` | Cache berita dan riwayat sinkronisasi |
| Integrasi SAPA | `sapa_metrik`, `sapa_log_sinkron` | Snapshot metrik dan riwayat sinkronisasi |
| Audit | `log_audit` | Catatan aksi pengguna; `user_id` tidak memiliki FK |
| Autentikasi Shield | `users`, `auth_groups_users`, `auth_identities`, `auth_logins`, `auth_permissions_users`, `auth_remember_tokens`, `auth_token_logins` | Akun, grup, identitas, login, permission, dan token |
| Infrastruktur | `settings`, `migrations`, `factories` | Pengaturan CI4, catatan migration, dan tabel fixture bawaan |

### Relasi penting dan batasan integritas

1. **Halaman sebagai pusat komposisi konten.** Satu `halaman` dapat memiliki banyak `halaman_blok`. Setiap blok dapat merujuk ke satu `objek` (opsional) dan dapat memiliki banyak relasi media melalui `halaman_blok_media`.
2. **Objek dan item konten.** Satu `jenis_objek` dapat memiliki banyak `objek`; satu `objek` dapat memiliki banyak `item_konten`. Item dapat merujuk ke `tahun` dan `file`, keduanya opsional.
3. **Navigasi.** `menu` dapat merujuk ke halaman secara opsional. Setiap `sub_menu` wajib merujuk ke `menu` dan `halaman`.
4. **Media bersama.** Tabel `file` dipakai oleh metadata OG halaman, media blok, item konten, dan foto struktur organisasi.
5. **Struktur organisasi.** `struktur_organisasi.parent_id` adalah self-reference untuk membentuk hierarki; `foto_file_id` mengarah ke `file`.
6. **Autentikasi.** Empat tabel relasi autentikasi yang memiliki FK ke `users` adalah groups, identities, permissions, dan remember tokens. `auth_logins` dan `auth_token_logins` memiliki kolom `user_id` serta indeks, tetapi dump tidak mendefinisikan FK untuk keduanya.

### Kolom relasional tanpa foreign key

- `halaman.dibuat_oleh`, `halaman.diubah_oleh`; `objek.dibuat_oleh`, `objek.diubah_oleh`; `item_konten.dibuat_oleh`, `item_konten.diubah_oleh`; `file.dibuat_oleh`: berpotensi menunjuk ke `users.id`, tetapi tidak dijaga oleh FK pada skema ini.
- `log_audit.user_id`, `sapa_log_sinkron.user_id`, `wp_log_sinkron.user_id`: menyimpan identitas pengguna pada log tanpa FK.
- `indeks_pencarian.entitas_id`: tidak memiliki FK karena target ditentukan oleh `tipe`.
- `auth_logins.user_id` dan `auth_token_logins.user_id`: hanya memiliki index pada dump, tanpa FK.

**Catatan:** ERD ini menggambarkan struktur aktual pada dump tanggal 22 Desember 2026. Ini bukan usulan perubahan skema dan tidak menyatakan bahwa seluruh relasi logis harus ditambahkan sebagai foreign key. Tidak ada source aplikasi atau database yang diubah dalam penyusunan catatan ini.
