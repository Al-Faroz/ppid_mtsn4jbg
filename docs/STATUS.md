# STATUS — PPID CMS MTsN 4 Jombang
## Diperbarui 19 Desember 2026

**Acuan sistem:** [MASTER-CMS.md](MASTER-CMS.md) v3.1.  
**Acuan struktur website dan seed konten:** [DATA-MENU-HALAMAN-SEED.md](DATA-MENU-HALAMAN-SEED.md) v1.0.  
**Branch kerja:** main. Pola kerja main-only; tidak menggunakan force push.

## Kondisi aktif

**Pembaruan Tahap D–E:** validasi angka Statistik menolak nilai non-finite; Grafik Pie memiliki warna segmen dan legenda yang berbeda; Kalender mengikuti mode bulanan/agenda dengan fallback agenda pada layar mobile. Lampiran Datatable hanya menerima PDF/DOCX/XLSX dengan status tautan terverifikasi (`ok`); renderer memeriksa ulang status dan penghapusan file sebelum menampilkan ketersediaannya. Validasi konfigurasi Datatable juga menolak lebih dari 8 kolom yang dikirim melalui request. URL/akses dokumen publik belum diaktifkan sebelum izin akses dipastikan. Album Foto Drive dan Embed Internal tetap menunggu sumber dan izin Tahap F.

Pengerjaan sedang berada pada tahap rekonsiliasi fondasi CMS v3.1 berdasarkan Master baru, dokumen data menu/halaman yang baru diberikan, source repository, dan dump database terbaru.

### Sudah diterapkan pada repository

1. **Seed website**
   - 35 halaman: 1 Landing Page dan 34 halaman dinamis.
   - 7 menu utama dan 29 submenu.
   - 34 objek awal: 24 CTA, 4 Datatable, 5 Embed Internal, dan 1 Album Foto Drive.
   - 21 baris item konten simulasi.
   - 68 blok halaman: 34 blok Teks Kaya dan 34 blok Objek.
   - Seeder idempoten; konten yang sudah diedit operator tidak ditimpa saat seed dijalankan ulang.
   - Seluruh data contoh diberi is_mockup; pada environment production halaman dan item contoh dibuat draft.

2. **Navigasi dan halaman publik**
   - Navigasi dibaca dari tabel menu dan sub_menu.
   - Halaman dengan slug bertingkat, misalnya /ppid/profil, didukung oleh route publik.
   - Editor Halaman menerima slug bertingkat yang tervalidasi.
   - Beranda dan halaman dinamis menampilkan penanda konten simulasi.
   - Menu lama yang tidak termasuk struktur baru dinonaktifkan oleh seeder navigasi; record lama tidak dihapus secara serampangan.

3. **Penyelarasan model data**
   - halaman_blok menjadi satu-satunya mekanisme penempatan konten/objek.
   - Skema fresh v3.1 tidak lagi membuat halaman_objek, jenis_konten, kategori_data, halaman.jenis_konten_id, atau item_konten.kategori_id.
   - Controller Halaman, Master, dan Objek diselaraskan agar tidak memakai dependensi tersebut.
   - Master kategori PPID dihapus; tabel tahun tetap tersedia untuk kebutuhan tahun yang dikelola operator.

4. **Migrasi dan pengamanan database**
   - database/patches/003_retire_legacy_page_and_category_schema.sql memindahkan relasi objek lama ke halaman_blok, mempertahankan nama kategori lama sebagai teks ringkasan item, lalu menghapus struktur legacy.
   - scripts/db-upgrade-v3.1.ps1 memeriksa target database ppid, membuat backup penuh sebelum migrasi, menjalankan patch dan seeder, serta memverifikasi jumlah akun dan Settings.
   - scripts/db-seed-test.ps1 mengunci proses seeding pengujian ke ppid_test.
   - .gitignore mengecualikan folder backup lokal.

### Database lokal

**Belum ada perubahan langsung pada database lokal ppid.** Perubahan skema dan seed sudah disiapkan di repository; penerapannya dilakukan melalui script upgrade setelah pemilik proyek menarik perubahan. Script reset yang tersedia untuk pengujian hanya menargetkan ppid_test.

Akun, autentikasi Shield, Settings, konfigurasi, secret, dan audit log diperlakukan sebagai data terlindungi. Script migrasi tidak menghapusnya dan memverifikasi jumlah akun/Settings sebelum dan sesudah.

## Status pengujian

- **CI run #747: PASS** pada MySQL 5.7 dan MariaDB 10.4.
- Masing-masing matriks: 122 tes dan 535 assertions lulus.
- Import skema fresh, seed dua kali, hitungan menu/halaman/objek/item/blok, PHP syntax check, dan migrasi legacy dengan fixture berhasil.
- Pengujian browser lokal dan penerapan patch ke database lokal belum dilakukan.

## Langkah berikutnya

1. Tarik main pada komputer lokal.
2. Jalankan scripts/db-upgrade-v3.1.ps1 -DatabaseName ppid untuk backup, migrasi, dan seed database aplikasi.
3. Jalankan scripts/db-reset.ps1 -Test, lalu scripts/db-seed-test.ps1, kemudian PHPUnit.
4. Periksa hasil tampilan CMS, menu publik, halaman, Datatable, CTA, Embed placeholder, dan konten simulasi pada browser lokal.
5. Lanjutkan Tahap C–G sesuai PLAN-REFACTORING-v3.1.md.

## Aturan

- Jangan menjalankan reset terhadap ppid; script reset pengujian hanya untuk ppid_test.
- Jangan menjalankan patch SQL manual tanpa backup.
- Jangan mengaktifkan Embed/Drive/mirror sebelum sumber, izin, dan allowlist diverifikasi.
- Jangan mengganti placeholder dengan fakta resmi yang belum diberikan.
- Laporkan commit SHA dan hasil tes yang benar-benar dijalankan; jangan mengklaim tes lokal/browser yang belum dilakukan.
