# REFACTORING 2 — Program Refactoring CMS PPID

Tanggal mulai: 19 Desember 2026  
Branch kerja: `main`  
Baseline repository saat pembukaan: `7cc0132e6da9d90b7fbdd1c9c71fec33f5dbed1c`  
Dump database acuan: `ppid (7).sql` (ekspor 19 Desember 2026 15:35, MariaDB 10.4.32).

## Mandat

Melaksanakan refactoring nyata terhadap Master Dokumen, kode aplikasi, schema, seed, SQL patch, dan test. Perubahan boleh menyentuh seluruh komponen selama hasilnya konsisten dengan Master CMS yang berlaku, data penting terlindungi, dan dapat diuji.

Dokumen ini adalah catatan program dan pelaksanaan. Ketentuan produk/arsitektur yang mengikat tetap berada di `docs/MASTER-CMS.md`.

## Sasaran arsitektur

1. Satu model halaman dan satu alur Page Editor untuk Landing Page maupun halaman dinamis.
2. `halaman_blok` menjadi satu-satunya urutan konten halaman.
3. Teks Kaya dan gambar inline merupakan kemampuan native editor, bukan objek Library.
4. Tujuh objek presentasi tetap: Tombol CTA, Datatable, Grafik, Statistik, Kalender, Album Foto Google Drive, Embed Internal.
5. Integrasi eksternal (SAPA, WordPress, Google Drive, dan sumber lain yang disetujui) dipisahkan dari objek presentasi. Koneksi/API bukan jenis objek presentasi.
6. Satu sumber/dataset integrasi dapat dipakai oleh beberapa objek presentasi melalui kontrak data yang tervalidasi.
7. Cache diterapkan pada batas integrasi/sumber eksternal dengan TTL, last-success, status, invalidasi, dan fallback yang eksplisit. Data lokal manual tidak diberi cache eksternal tanpa alasan performa yang terukur.
8. Landing Page dirender melalui mekanisme blok/objek yang sama; tidak ada slot konten hardcode yang menjadi jalur kedua.
9. Schema kanonik, seed, service, controller, route, view, dan test harus menggambarkan model yang sama. Tidak boleh ada implementasi paralel yang sudah dipensiunkan.

## Prinsip integrasi dan cache

- SAPA: adapter sumber API → normalisasi dataset metrik → cache snapshot dan metadata sinkronisasi → objek Statistik/Grafik/Datatable dapat mengonsumsi dataset sesuai kontrak.
- WordPress: adapter REST → normalisasi daftar artikel dan media unggulan → cache post/media → blok/objek presentasi berita mengonsumsi dataset.
- Google Drive: adapter Drive → sinkronisasi metadata file/foto dan strategi penyajian media → objek Album Foto mengonsumsi dataset album.
- Embed Internal: bukan API dataset dan bukan HTML cache. Browser memuat iframe dari origin yang diizinkan; CMS menyimpan konfigurasi sumber/path/atribut aman dan menyediakan fallback.
- CTA, Grafik manual, Statistik manual, Datatable lokal, dan Kalender lokal tidak memerlukan cache integrasi secara default.

Detail implementasi autentikasi, tabel generik atau tabel adapter khusus, format dataset, TTL, dan strategi invalidasi diputuskan setelah audit pemanggil, skema, dump, batasan hosting, dan test. Jangan menambahkan abstraksi generik tanpa kebutuhan nyata; jangan pula mempertahankan tabel khusus jika terbukti duplikasi yang menghambat.

## Urutan eksekusi

1. Inventaris dan pembacaan seluruh file program aktif satu per satu, termasuk konfigurasi, routes, controllers, services, libraries, filters, seeds, views, scripts, SQL, dan tests.
2. Rekonsiliasi Master, dokumen turunan, schema kanonik, semua SQL patch/fixture, serta dump database terakhir. Catat perbedaan struktur dan data.
3. Finalisasi Master revisi dan desain schema target.
4. Terapkan refactoring dalam irisan yang konsisten: fondasi data/integrasi, halaman/editor, objek/renderer, integrasi/cache, frontend, keamanan, dan test.
5. Jalankan PHPUnit, PHP lint, pemeriksaan route, pemeriksaan SQL/FK, seed idempotensi, dan uji alur yang relevan. Jangan menyatakan lulus jika belum dijalankan.
6. Perbarui STATUS, CHANGELOG, dan dokumen turunan agar tidak ada instruksi yang saling bertentangan.
7. Push langsung ke `main` secara fast-forward. Tidak force push dan tidak menghapus histori.

## Aturan keselamatan database

- Dump `ppid (7).sql` adalah bukti keadaan database pada saat ekspor, bukan alasan untuk mempertahankan schema yang salah.
- Sebelum reset, tentukan tabel/data yang dibuang, dipertahankan, dipindah, atau dibangun ulang. Akun/auth, Settings, konfigurasi, secret, dan audit yang masih diperlukan harus dilindungi.
- Siapkan schema final, skrip reset/upgrade eksplisit, backup/restore, seed idempoten, serta tes import dan relasi.
- Jangan menjalankan perintah terhadap database lokal pengguna dari jarak jauh. Berikan skrip yang dapat ditinjau dan perintah lokal yang presisi saat diperlukan.
- Jangan pernah menaruh kredensial atau nilai rahasia dari dump ke dokumen, log, atau Git.

## Log pekerjaan

### Pembukaan
- Repository `main` diinventaris: 321 file, termasuk 133 file di `app/`, 32 file di `tests/`, dan 37 file di `docs/`.
- Pemeriksaan awal membuktikan adanya pemisahan Landing Page melalui `Home.php`, `rezim=landing`, dan view khusus; editor blok menolak halaman Landing Page.
- Tujuh jenis objek presentasi aktif tercatat di `PpidRegistrySeeder`.
- SAPA dan WordPress saat ini memakai service/tabel cache khusus; WordPress meminta `_embed=wp:featuredmedia` tetapi gambar unggulan belum disimpan.
- Temuan tersebut adalah awal audit, belum hasil pembacaan menyeluruh.

### Implementasi awal — WordPress featured media
- `WordPressNewsSyncService` kini meminta field `_embedded` secara eksplisit dan mengekstrak featured image.
- URL featured image hanya diterima jika HTTPS dan host tepat `matsafour.mtsn4jombang.sch.id`; URL eksternal lain diabaikan.
- Nilai URL tersimpan ke kolom `wp_cache_post.gambar_url_asli` yang memang sudah ada di schema. Unduhan/proxy lokal belum diimplementasikan.
- Ditambahkan unit test untuk menerima host tepercaya dan menolak host eksternal. Test belum dieksekusi pada runtime lokal pengguna.

### Implementasi cache SAPA
- Menambahkan pengaturan `sapa_ttl` dengan default 1.800 detik (30 menit), validasi 0–86.400 detik, dan input di Manager → Pengaturan SAPA.
- Perintah `sapa:sync` kini memeriksa waktu sinkronisasi sukses terakhir pada `sapa_log_sinkron`; sinkronisasi terjadwal dilewati jika snapshot masih dalam TTL.
- `--force` tetap melewati pemeriksaan jadwal dan TTL. TTL 0 berarti tidak ada skip berbasis cache.
- Percobaan gagal tidak memperpanjang TTL karena hanya log berstatus sukses yang dijadikan acuan.
- Dokumen integrasi SAPA dan guideline Landing Page diselaraskan ke Master v3.2.
- CI untuk perubahan ini belum selesai saat catatan ditulis.

### Implementasi awal penyatuan Page Editor
- `PageBlockService` tidak lagi membatasi operasi blok hanya untuk `rezim=dinamis`; Landing Page dan halaman dinamis kini memakai layanan blok yang sama.
- Pembuatan halaman semua rezim menghasilkan blok native Teks Kaya awal.
- `PpidPagesSeeder` kini melengkapi blok Teks Kaya awal pada Landing Page yang sudah ada, tanpa menimpa konten blok yang sudah tersimpan.
- Modul Halaman kini membuka Editor dan Pengaturan untuk Landing Page. Penghapusan Landing Page tetap dilarang; slug root dan template dipertahankan saat metadata disimpan.
- Preview menerima semua rezim halaman.
- Landing Page mulai membaca dan merender blok native melalui partial `public/page`. Slot Settings lama masih aktif sebagai jalur transisi; refactoring belum dianggap selesai sampai konten slot dipindahkan dan Home/landing khusus dihapus.
- Ditambahkan/perbarui test kontrak dan feature untuk akses editor, pembuatan blok, pelestarian route root, dan rendering blok.
- CI untuk commit refactoring ini masih menunggu hasil.

### Penyatuan jalur render Landing Page
- Controller `Home` kini hanya mencari halaman ber-rezim landing lalu menyerahkan output ke `PageRendererService::renderPage()`.
- Pemanggilan langsung `SapaStatisticsSyncService` dan `WordPressNewsSyncService` dari controller root dihapus. Pengambilan data eksternal tidak lagi menjadi tanggung jawab Home.
- Slot hardcoded `landing_slot_order` tidak lagi menentukan struktur konten pada request root. Konten publik root mengikuti urutan blok `halaman_blok`.
- View lama `public/landing.php` belum dihapus dari repository, tetapi tidak lagi menjadi jalur render aktif. Penghapusan file dan setting legacy dilakukan setelah verifikasi tidak ada dependensi lain.
- Expected block count pada CI diperbarui dari 68 menjadi 69 karena Landing Page sekarang memiliki blok Teks Kaya native.
- CI sebelumnya pada commit `5197374` gagal di langkah verifikasi jumlah data seed: workflow masih mengharapkan 68 blok setelah perubahan seeder menambahkan blok Landing Page. Ini ketidakcocokan assertion CI, bukan error seeder. Perbaikan assertion sudah masuk commit berikutnya; CI ulang masih berjalan.

### Penutupan jalur Pengaturan Beranda legacy
- Controller Home sudah menggunakan renderer bersama; pengaturan hero dan urutan slot tidak lagi menjadi sumber struktur Landing Page.
- Rute lama Manager → Pengaturan Beranda kini diarahkan ke Page Editor halaman ber-rezim landing.
- Form pengaturan tidak lagi menampilkan atau menyimpan `hero_*` dan `landing_slot_order`; validasi slot legacy dihapus.
- Seeder instalasi baru tidak lagi membuat default setting hero/slot. Nilai legacy yang mungkin masih tersimpan pada database lama tidak dihapus secara destruktif pada tahap ini.
- View `public/landing.php` masih disimpan sebagai arsip transisi dan tidak dipanggil Home. Penghapusan fisik menunggu pemeriksaan referensi final.

### Audit CI dan perbaikan namespace Home — 19 Desember 2026
- CI run #1000 (MySQL 5.7 dan MariaDB 10.4) berhasil melewati validasi script PowerShell, instalasi dependency terkunci, reset database tes, verifikasi migrasi legacy, dan seeding idempoten.
- Kedua matriks gagal pada langkah PHP syntax check: `app/Controllers/Home.php` memiliki separator namespace ganda pada deklarasi namespace dan import `PageRendererService`. PHPUnit dilewati akibat kegagalan lint.
- Penyebab dikonfirmasi dari log job CI, bukan dugaan. File diperbaiki dengan separator namespace PHP yang benar dan commit `7a62d17` pada `main`.
- CI run #1001 dipicu untuk MySQL 5.7 dan MariaDB 10.4. Hasil lint dan PHPUnit masih menunggu; jangan menandai acceptance sebelum hasil keduanya tersedia.
- Tidak ada perubahan database aplikasi atau dump SQL dalam perbaikan ini.

### Landing Page presentation variant and CI #1003 — 19 Desember 2026
- CI #1003 passed on MySQL 5.7 and MariaDB 10.4. Each engine completed PHP syntax checks and PHPUnit: 162 tests / 829 assertions.
- Master v3.2 requires Landing Page to share Page Editor, `halaman_blok`, Library Objek, preview, publishing, and renderer with dynamic pages, while allowing a curated presentation variant.
- `PageRendererService::renderPage()` now passes a curated presentation key: `landing` for the landing regime and `default` for dynamic pages. Content loading/order remains exclusively in the shared block renderer.
- Public layout adds a responsive landing presentation class. It does not revive legacy slots, hero settings, or a second content renderer.
- Added feature coverage proving a landing-regime page renders its `halaman_blok` content through the shared renderer and receives the landing presentation class.
- CI #1006 was triggered for this change; its result must be checked before acceptance.
- The seven object renderer audit found five active renderers (CTA, Datatable, Grafik, Statistik, Kalender); Album Foto Drive and Embed Internal deliberately show safe placeholders pending the integration phase. No unsupported iframe or external fetch is exposed.
- No application database reset or mutation was performed.
