# Audit Menyeluruh Repository PPID — 20 Desember 2026

## Status audit

- Repository: `Al-Faroz/ppid_mtsn4jbg`
- Branch: `main`
- Commit yang diperiksa: `ffa27f0a290a99060cd7e49f391337097424777b`
- Inventaris: 340 file pada Git tree rekursif (termasuk vendor asset Sneat, dokumentasi, SQL, dan tests).
- Metode: inspeksi statis file inti, konfigurasi, controller, service, renderer, SQL schema/patch, seeder, test suite, dokumentasi normatif, dan hasil GitHub Actions.
- Batas: ini audit repository pada commit di atas. Tidak mengakses database lokal/hosting, tidak menjalankan browser lokal, dan tidak mengklaim pengujian manual. Tidak ada kode aplikasi atau database yang diubah oleh audit ini.

## Ringkasan eksekutif

Repository sudah memiliki fondasi CMS yang cukup lengkap: autentikasi Shield, dua role, Page Editor, Library Objek, Media Library, renderer blok, integrasi SAPA/WordPress/Google Drive, audit log, SQL schema, seeders, dan CI dua engine.

Namun, repository belum layak diberi status stabil/diterima. CI terbaru gagal pada kedua engine. Ada setidaknya dua bug/ketidaksinkronan yang teridentifikasi langsung dari kode dan tes, serta beberapa risiko arsitektur operasional yang perlu ditangani sebelum rilis.

## Temuan terkonfirmasi

### P0 — CI gagal pada kedua engine

Workflow push untuk commit ini: run #1341, status failure pada MySQL 5.7 dan MariaDB 10.4. Tahap instalasi Composer, reset DB tes, migrasi fixture, seeder idempoten, dan PHP syntax check berhasil. PHPUnit gagal pada kedua engine.

Hasil MySQL 5.7: 222 tes, 1.131 assertions, 2 failures.

1. `PublicPageRenderingTest::testAlbumAndEmbedRenderSafePlaceholdersWhenIntegrationsAreUnavailable`
2. `BrandingSettingsTest::testHeroBackgroundUsesApplicationBaseUrlForMediaAssets`

Rincian:

- Tes branding masih mengharapkan string `background-image:` di `app/Views/public/landing_hero.php`. Implementasi terbaru memang sudah menggunakan elemen `<img class="landing-hero-background">` karena CSP membatasi style inline. Ini tes yang tertinggal dari perubahan implementasi, bukan alasan mengembalikan pola lama.
- Tes album mengharapkan pesan empty-state `Belum ada foto publik pada folder album ini.`. View `app/Views/public/objects/album_foto_drive.php` hanya merender grid ketika foto tersedia dan tidak memiliki cabang `else` untuk pesan ketika koleksi kosong. Ini bug tampilan yang nyata.

Tindakan: tambahkan empty-state yang ramah dan aman; selaraskan tes branding dengan kontrak elemen gambar; jalankan ulang seluruh matriks CI.

### P1 — Embed Internal bergantung pada inline style yang diblokir CSP

File: `app/Views/public/objects/embed_internal.php`.

View mengatur tinggi wrapper dan ukuran iframe melalui atribut `style` inline. Konfigurasi CSP menetapkan `styleSrcAttr = 'self'`, yang tidak mengizinkan atribut style inline. Akibatnya, tinggi wrapper dan tinggi iframe dapat diabaikan browser. Ini membuat perilaku embed tidak konsisten atau tampak sangat pendek.

Tindakan: pindahkan presentasi ke class/CSS terkontrol; bila tinggi dinamis diperlukan, gunakan mekanisme yang sesuai dengan CSP dan validasi nilainya. Tambahkan feature test yang memeriksa markup/class, lalu uji browser.

### P1 — Kedalaman URL slug tidak konsisten dengan routing

File:
- `app/Controllers/Manager/HalamanController.php` — validasi slug mengizinkan beberapa segmen tanpa batas jumlah.
- `app/Config/Routes.php` — route publik hanya disediakan untuk satu sampai empat segmen.
- `app/Controllers/PublicPageController.php` — controller menerima parameter slug yang digabungkan.

Akibat: halaman yang slug-nya memiliki lima segmen atau lebih dapat lolos validasi dan tersimpan, tetapi tidak memiliki route yang cocok.

Tindakan: samakan batas validasi dengan kemampuan routing yang benar-benar didukung, atau ubah routing agar menerima kedalaman yang memang diizinkan. Tambahkan tes batas 1, 2, 3, 4, dan 5 segmen.

### P1 — Patch migrasi SQL tidak benar-benar atomik pada MySQL/MariaDB

File: `database/patches/003_retire_legacy_page_and_category_schema.sql`.

Patch membungkus operasi dalam `START TRANSACTION` / `COMMIT`, tetapi menjalankan `ALTER TABLE` dan `DROP TABLE`. DDL MySQL/MariaDB melakukan implicit commit; transaksi tersebut tidak menjamin seluruh rangkaian DDL dapat di-rollback sebagai satu unit jika gagal di tengah.

Script upgrade sudah membuat backup dan mendeteksi skema parsial, itu langkah proteksi yang baik. Namun prosedur pemulihan saat DDL berhenti di tengah masih bergantung pada pemulihan manual dari backup.

Tindakan: dokumentasikan dengan tegas bahwa patch DDL bersifat bertahap/non-atomik, buat preflight dan postflight yang lebih lengkap, dan sediakan langkah restore yang dapat dijalankan. Jangan menganggap `START TRANSACTION` membuat DDL ini atomic.

### P1 — Belum ada mekanisme migrasi aplikasi yang konsisten

Tree menunjukkan `app/Database/Migrations` hanya berisi `.gitkeep`; perubahan skema aktual disimpan sebagai SQL dasar dan patch manual di `database/schema.sql` serta `database/patches/`.

Ini bukan bug runtime langsung, tetapi meningkatkan risiko database lokal, CI, dan deployment berbeda versi. Patch satu kali juga rawan dijalankan ulang atau dilewati tanpa catatan versi skema yang bisa diverifikasi secara konsisten.

Tindakan: pertahankan pendekatan skema yang sudah dipakai bila itu keputusan proyek, tetapi tetapkan prosedur versi patch, urutan eksekusi, checksum/riwayat penerapan, preflight, dan verifikasi pascamigrasi. Tidak perlu membuat tabel atau pola data bisnis baru untuk menyelesaikan masalah ini.

### P2 — Pengujian integrasi belum seimbang dengan kompleksitas modul

Coverage pada run CI yang gagal menunjukkan beberapa area dengan cakupan rendah:

- `MasterController`: 24,73% baris; 17,39% metode.
- `SapaStatisticsSyncService`: 34,93% baris; 0% metode tercakup.
- `WordPressNewsSyncService`: 31,37% baris.
- `ItemKontenController`: 62,73% baris.
- `MediaController`: 64,31% baris.
- `GoogleDriveApiClient`: 83,65% baris, tetapi hanya 14,29% metode.
- `PageRendererService`: 93,23% baris.

Angka coverage bukan ukuran kualitas tunggal. Namun untuk layanan yang memproses data eksternal dan menulis snapshot ke database, jalur gagal, redirect, data parsial, duplikasi, dan pemulihan harus diuji lebih menyeluruh.

Tindakan: prioritaskan test untuk SAPA, WordPress, Google Drive, pengaturan integrasi, serta otorisasi tindakan sensitif. Jangan sekadar mengejar persentase; uji kontrak dan efek samping.

## Ketidaksinkronan dokumentasi

1. `docs/MASTER-CMS.md` menyatakan dirinya dokumen normatif tunggal v3.3.
2. Sejumlah dokumen bernomor seperti `docs/05-hak-akses-role.md` dan `docs/12-skema-database.md` masih berisi materi v2.4 dan menyatakan arsip, tetapi judul/link internalnya masih menunjuk Master v3.0. Ini membingungkan pembaca dan alat bantu yang mengikuti tautan lama.
3. `docs/STATUS.md`, `docs/CHANGELOG.md`, rencana refactoring, dan laporan audit adalah dokumen turunan. Klaim status/acceptance di dalamnya perlu direkonsiliasi dengan keadaan CI terbaru; jangan menjadikan laporan lama sebagai bukti bahwa commit saat ini lulus.
4. Master mengharuskan satu mekanisme blok halaman dan pemisahan konten dummy dari konten resmi. Seeder masih memuat data simulasi yang harus tetap ditandai dan tidak boleh dianggap sebagai data final.

Tindakan: perbaiki tautan dan label arsip agar jelas; sinkronkan STATUS dengan commit dan CI terkini; pastikan tidak ada instruksi turunan yang bertentangan dengan Master terbaru.

## Hal yang sudah tampak baik

- Route mutasi CMS menggunakan POST; logout juga POST.
- Grup akses route manager dibatasi ke Super Admin dan Operator, dengan filter sesi admin; halaman sistem memakai filter Super Admin.
- Media upload memeriksa MIME, ukuran, dimensi, ekstensi hasil simpan acak, lokasi penyimpanan di writable, dan referensi sebelum soft-delete.
- Renderer melakukan sanitasi ulang Teks Kaya pada batas publikasi.
- Redirect slug dibatasi satu hop dan tujuan harus berupa halaman dinamis yang publish.
- Integrasi Drive menggunakan allowlist sumber dan hanya menampilkan file yang memiliki izin publik yang sesuai.
- Seed settings hanya mengisi nilai yang belum ada, sehingga tidak menimpa semua pengaturan yang sudah dikonfigurasi.
- CI menguji dua engine database dan mengisolasi database tes dari database aplikasi.

## Area yang masih perlu audit lanjutan / verifikasi runtime

Poin berikut belum boleh dinyatakan bug tanpa uji tambahan:

- Uji browser penuh untuk semua jenis Objek, khususnya grafik, kalender, album Drive, dan Embed Internal dengan CSP aktif.
- Uji perubahan ukuran layar dan aksesibilitas Page Editor, dialog media, menu, dan lightbox.
- Uji kontrak API SAPA dan WordPress terhadap payload produksi terkini, termasuk respons kosong, redirect, rate limit, dan timeout.
- Uji Google Drive terhadap folder besar, file SVG/format gambar yang tidak diinginkan, pencabutan izin, pemindahan file, dan kuota API.
- Audit detail semua jalur CRUD `MasterController`, `ObjekController`, `ItemKontenController`, serta pemeriksaan otorisasi pada tingkat controller.
- Rekonsiliasi schema SQL dengan dump database lokal yang dipakai pemilik proyek. Audit repository tidak membuktikan isi database lokal/hosting.
- Verifikasi bahwa data dummy tidak muncul pada halaman publik, indeks pencarian, sitemap, metadata SEO, dan dashboard dengan cara yang menyesatkan.
- Pemeriksaan dependency/security advisories dan konfigurasi production yang aktual.

## Urutan perbaikan yang disarankan

1. Pulihkan CI: perbaiki empty-state Album Foto dan selaraskan tes hero dengan implementasi CSP.
2. Perbaiki Embed Internal agar sepenuhnya kompatibel CSP.
3. Samakan batas slug dengan routing dan tambah tes batas kedalaman.
4. Perkuat prosedur patch skema dan pemulihan DDL.
5. Tambahkan pengujian kontrak dan jalur gagal untuk SAPA, WordPress, Drive, serta pengaturan integrasi.
6. Rekonsiliasi dokumen turunan dan status acceptance dengan Master v3.3 serta hasil CI terbaru.
7. Lakukan uji browser lokal end-to-end sebelum menyatakan modul diterima.

## Batas perubahan

Audit ini tidak mengusulkan tabel baru, kolom baru, atau pola data bisnis baru. Semua tindak lanjut harus menggunakan struktur, tabel, relasi, registry, dan alur CMS yang sudah ada. Audit ini juga tidak mengubah data aplikasi.


## Adendum tindak lanjut — 20 Desember 2026

Pemeriksaan dan perbaikan setelah audit awal:

1. **Album Foto Drive:** view kini menampilkan empty state eksplisit saat tidak ada foto publik yang valid. Regression test publik sudah mencakup pesan empty state.
2. **Hero branding:** tes diselaraskan dengan elemen gambar CSP-safe yang memang digunakan implementasi; tidak mengembalikan inline background style.
3. **Embed Internal:** view menggunakan class wrapper dan atribut `width`/`height`, bukan atribut `style` inline. Tes unit memeriksa kontrak tersebut. Tes feature lama yang masih mengharapkan teks `height: 760px` diperbarui agar memeriksa atribut `height="760"`.
4. **Kedalaman slug:** validasi penyimpanan membatasi slug hingga empat segmen sesuai route publik yang tersedia; tes menolak slug lima segmen.
5. **Patch DDL:** file patch `003_retire_legacy_page_and_category_schema.sql` sengaja tidak diubah agar tidak mengedit patch yang mungkin telah diterapkan pada lingkungan bersama. Prosedur non-atomik, preflight, postflight, backup, dan pemulihan didokumentasikan di `docs/PROSEDUR-UPGRADE-DATABASE-v3.1.md`. Script upgrade diperkuat dengan pemeriksaan error preflight/postflight dan kesamaan jumlah akun/Settings.
6. **CI:** run #1348 gagal pada tes lama Embed Internal yang masih mengharapkan `height: 760px`; semua langkah sebelumnya termasuk PowerShell parser, PHP syntax, fixture schema/migration, dan seeder lulus pada kedua engine. Tes telah diperbarui. Run #1354 pada head `0bd6edb` masih pending saat adendum ini dibuat; belum ada klaim CI lulus.
7. **Perlindungan data:** tidak ada reset, upgrade, restore, atau seeder pada database aplikasi lokal. Tidak ada tabel/kolom aplikasi baru.

Temuan yang sudah diperbaiki pada kode harus tetap melewati CI penuh dan browser acceptance. Area runtime SAPA/WordPress/Drive, role/controller, responsif, dan aksesibilitas tetap terbuka untuk verifikasi lanjutan.


## Adendum audit — 20 Desember 2026 (CI #1361 dan akses Operator)

### Verifikasi CI terbaru

- CI #1361 pada commit kode `7a4705f29d5419c9ce1b25106a18c8988982d393` selesai dengan status **success**.
- Job MariaDB 10.4 dan MySQL 5.7 sama-sama berhasil, termasuk PHP syntax check dan PHPUnit. Workflow fixture database dan seed terisolasi juga berhasil.
- Pengujian baru memverifikasi izin publik yang ditemukan pada halaman permission API berikutnya serta memastikan kegagalan API izin tidak menimpa snapshot album sebelumnya.

### Hasil audit alur Operator

- Route `manager/master` dan `manager/objek` menggunakan filter sesi dan grup `superadmin,operator`.
- `MasterController::settings('integrasi')` mengizinkan kedua role melihat halaman, dan view menampilkan field sumber tanpa atribut disabled ketika `canEdit` aktif.
- `MasterController::saveSettings('integrasi')` menerima kedua role. Registry Drive/Embed memvalidasi format dan menolak penghapusan/perubahan target yang masih direferensikan objek, termasuk objek soft-deleted.
- `ObjekController::syncAlbum()` tersedia melalui route POST di grup yang sama; sumber harus ada pada trusted registry sebelum service dipanggil. Form edit Album menampilkan status sinkronisasi dan tombol POST manual.
- Feature test yang ada memverifikasi Operator dapat membuat Objek, membuka panel sinkronisasi Album beserta status terakhir, dan sumber yang tidak terdaftar tidak dapat memicu sinkronisasi. Kontrak role dan registry juga diperiksa oleh unit test.
- Operator tetap tidak dapat mengelola akun, Menu/Sub-menu, Activity Log penuh, dashboard sistem, atau mengubah endpoint WordPress/SAPA. Sinkronisasi WordPress/SAPA tetap dapat dijalankan sesuai pembatasan pengaturan.

### Kesimpulan dan batas

Tidak ditemukan bug otorisasi pada alur penambahan sumber tepercaya dan sinkronisasi Album oleh Operator dari inspeksi kode dan tes yang tersedia. Tidak ada perubahan kode aplikasi, schema, tabel, kolom, atau data database pada tahap verifikasi ini. Database lokal `ppid` tidak disentuh.

Belum dilakukan login browser lokal sebagai Operator, sinkronisasi terhadap Google Drive produksi, verifikasi kredensial Service Account, maupun konfigurasi scheduler pada host. Hal tersebut tetap menjadi acceptance runtime, bukan sesuatu yang dibuktikan oleh CI.


## Adendum audit — penguatan origin WordPress (20 Desember 2026)

- Pemeriksaan pengaturan integrasi menemukan perbedaan validasi: controller sebelumnya menerima URL dengan port, path, query, atau fragment selama host dan skema cocok; service menolak sebagian bentuk tersebut tetapi belum menolak port eksplisit.
- Controller dan service kini menerima hanya origin HTTPS `matsafour.mtsn4jombang.sch.id`, tanpa userinfo, port, query, fragment, atau path selain kosong/`/`. Redirect WordPress tetap divalidasi terpisah dan menolak port serta host di luar allowlist.
- Regression test service mencakup host asing, port nonstandar, path tambahan, query, dan fragment. Tes konfigurasi memastikan controller menerapkan seluruh batasan origin yang sama.
- CI #1368 pada commit `493324b8bdadb5424904e90243bac486f97535dd` **PASS** pada MySQL 5.7 dan MariaDB 10.4, termasuk PHP syntax check dan PHPUnit.
- Tidak ada perubahan skema, tabel, kolom, atau data database. Database aplikasi lokal tidak disentuh. Koneksi eksternal WordPress nyata dan acceptance browser belum dilakukan.
