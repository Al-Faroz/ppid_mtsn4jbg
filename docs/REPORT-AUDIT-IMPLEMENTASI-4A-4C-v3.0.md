# Laporan Audit Ulang Implementasi CMS v3.0 — Tahap 4A–4C

Tanggal: 19 Desember 2026  
Branch: `main`  
Commit yang diperiksa: `228bb01d5145b752cc73dfcf285cb76e3178884e`  
Baseline pembanding: `4ad8bdb3adf94d536bec51d12366240e1c15ffb3`

## 1. Cakupan dan metode

Audit membandingkan baseline implementasi dengan `main`: 85 commit dan 15 file berubah. Pemeriksaan meliputi:
- kontrak Master CMS v3.0, Plan Refactoring, desain model data, dan keputusan final;
- fondasi Halaman/blok, Page Editor, Library Objek, Media Library, sanitizer, autentikasi, otorisasi, audit log, route, dan patch/skema;
- konsistensi transaksi, foreign key, relasi media, soft delete/restore, validasi input, dan penanganan file;
- tes feature/unit serta workflow CI.

Audit ini adalah review kode repository dan bukti CI. Ini bukan pengganti pengujian browser lokal atau acceptance pemilik proyek.

## 2. Ringkasan

**Belum layak menyatakan seluruh Tahap 4A–4C diterima.** Fondasi utama dan alur media memiliki implementasi serta tes otomatis yang berjalan di dua mesin database. Namun, masih ada beberapa hardening dan acceptance gap yang harus ditutup.

CI run #510 pada commit di atas berhasil:
- Foundation CI — MySQL 5.7: lint dan PHPUnit sukses.
- Foundation CI — MariaDB 10.4: lint dan PHPUnit sukses.

CI sukses tidak membuktikan perilaku browser, kompatibilitas editor lintas browser, atau penerimaan operator.

## 3. Hasil yang sesuai kontrak

1. **Halaman dinamis:** `PageBlockService::createPage()` membuat metadata halaman dan satu blok Teks Kaya kosong dalam transaksi yang sama. Rezim Landing Page tidak mendapat blok default.
2. **Sumber kebenaran blok:** Page Editor menggunakan `halaman_blok`; penempatan objek baru tidak membuat relasi baru pada `halaman_objek`.
3. **Objek reusable:** pemasangan blok memvalidasi objek aktif dan tujuh kode jenis objek yang disetujui. Melepas blok tidak menghapus instance Library.
4. **Rich Text:** HTML diproses melalui allowlist HTMLPurifier; gambar harus menunjuk record Media Library aktif. Link berbahaya dan gambar eksternal/data ditolak.
5. **Referensi media:** isi Rich Text dan sinkronisasi `halaman_blok_media` dilakukan dalam transaksi. Skema relasi mengizinkan satu file dipakai berulang dalam satu blok.
6. **Upload:** JPG/PNG/GIF/WebP, batas 5 MB, batas dimensi 6000 × 6000, batas 20 MP, nama file acak, dan penyimpanan di luar webroot.
7. **Pengelolaan media:** pencarian judul/alt, pagination, picker asinkron, soft delete, proteksi referensi, serta pemulihan arsip dengan validasi fisik sudah tersedia.
8. **Integrasi tepercaya:** sumber Drive dan Embed Internal berasal dari allowlist yang dikelola Super Admin; operator tidak mengirim folder ID atau origin arbitrer.
9. **Akses:** route manajemen dibatasi sesi dan group Super Admin/Operator; pengaturan sistem memakai filter Super Admin.
10. **Skema:** `database/schema.sql` dan patch 001 memuat tabel `halaman_blok` dan `halaman_blok_media`; tidak ditemukan perbedaan definisi inti pada bagian yang diperiksa.

## 4. Temuan yang perlu ditindaklanjuti

### AUD-01 — Endpoint publik media belum memvalidasi ulang isi file saat disajikan
**Prioritas: Sedang**

Lokasi: `app/Controllers/Manager/MediaController.php`, method `show()` (sekitar baris 310–342).

Endpoint memeriksa record aktif, MIME yang tercatat di database, dan containment path. Namun, sebelum membaca seluruh file ke memori, endpoint belum memeriksa bahwa isi fisik benar-benar gambar dengan MIME yang sama dan ukuran fisiknya masih dalam batas 5 MB. Validasi tersebut dilakukan pada upload dan restore, tetapi tidak pada jalur delivery.

Risiko: file yang berubah/rusak setelah upload tetap dapat dikirim dengan Content-Type berdasarkan metadata; file besar juga dibaca seluruhnya ke memori.

Tindak lanjut: validasi `getimagesize()` terhadap MIME metadata dan ukuran file sebelum `file_get_contents()`; tambahkan tes file fisik dengan MIME tidak cocok dan file di atas batas. Pertimbangkan streaming hanya bila dibutuhkan setelah batas ukuran ditegakkan.

### AUD-02 — Konversi daftar untuk konten multiline hasil paste perlu diuji dan diperbaiki
**Prioritas: Sedang**

Lokasi: `app/Views/manager/halaman/editor.php`, fungsi JavaScript `makeList()`.

Paste teks biasa mengubah baris menjadi node `<br>`. Fungsi `makeList()` memecah text node menjadi item, tetapi memperlakukan node elemen lain—termasuk `<br>`—sebagai item tersendiri. Seleksi multiline yang berasal dari paste dapat menghasilkan item kosong/tidak sesuai harapan.

Tindak lanjut: normalisasi pilihan menjadi baris/blok sebelum membangun `li`; jangan membuat `li` untuk setiap `br`. Tambahkan tes browser untuk paste beberapa baris lalu konversi bullet/numbered list, termasuk baris kosong dan seleksi parsial.

### AUD-03 — Lifecycle Halaman belum menjamin mutasi dan audit log atomik
**Prioritas: Sedang**

Lokasi: `app/Controllers/Manager/HalamanController.php`, method `update()`, `delete()`, dan `restore()`.

Pada update, perubahan halaman/redirect diselesaikan sebelum `AuditLogger::record()` dipanggil. Pada delete dan restore, mutasi juga dilakukan sebelum pencatatan audit dan tidak dibungkus dalam transaksi bersama. Jika penulisan audit gagal, perubahan bisnis dapat tetap tersimpan tanpa jejak audit yang diwajibkan.

Tindak lanjut: satukan mutasi halaman, perubahan redirect terkait, dan audit dalam satu transaksi; tambahkan tes bahwa kegagalan audit membatalkan seluruh perubahan.

### AUD-04 — Operasi CRUD Master masih memiliki pola non-atomik
**Prioritas: Sedang**

Lokasi: `app/Controllers/Manager/MasterController.php`.

Beberapa operasi resource (termasuk soft delete/restore dan perubahan menu beserta submenu) melakukan mutasi lalu mencatat audit di luar transaksi yang sama. Penghapusan/pemulihan menu juga mengubah beberapa tabel. Pola ini berisiko menghasilkan perubahan parsial jika salah satu query atau audit gagal.

Tindak lanjut: audit transaksi per operasi CRUD; minimal bungkus mutasi multi-tabel dan audit dalam transaksi yang sama. Untuk akun Shield, gunakan pola transaksi yang sesuai dengan model/library Shield dan jangan mengubah tabel autentikasi secara langsung tanpa verifikasi.

### AUD-05 — Bukti tes otorisasi belum mencakup matriks role secara lengkap
**Prioritas: Sedang (gap verifikasi)**

Tes yang terlihat mencakup akses anonim ditolak dan Operator dapat membuka Media Library. Belum ditemukan tes feature yang membuktikan Operator mendapat HTTP 403 pada route Super Admin-only, serta Super Admin dapat mengakses fungsi tersebut. Konfigurasi filter dan pemeriksaan controller sudah ada, tetapi matriks role perlu dibuktikan otomatis.

Tindak lanjut: tambahkan feature test Operator vs Super Admin untuk `manager/system`, pengaturan integrasi, manajemen pengguna, dan resource Master yang dibatasi.

### AUD-06 — Preview Page Editor belum merupakan preview konten yang sebenarnya
**Prioritas: Acceptance lintas tahap**

Lokasi: `app/Views/manager/halaman/editor.php`, `app/Controllers/Home.php`.

Tautan “Lihat halaman” membuka URL slug publik, tetapi renderer publik masih placeholder dan belum membaca `halaman_blok`. Karena itu, hasil tersebut belum dapat membuktikan konsistensi editor dengan tampilan publik.

Tindak lanjut: jangan mengklaim acceptance preview sebelum renderer CDA pada Tahap 4E tersedia. Catat sebagai dependensi acceptance 4E dan pastikan gerbang 4B/4C tidak menyebut preview publik sudah lulus.

## 5. Batas verifikasi saat ini

Belum dapat dibuktikan melalui repository/CI:
- perilaku paste, seleksi, toolbar, dan konversi daftar pada browser nyata;
- upload file valid/invalid dan batas ukuran dari UI;
- penyisipan gambar di posisi kursor, alt/caption/alignment/lebar, simpan dan buka ulang;
- pengalaman Operator dan Super Admin melalui browser;
- responsivitas halaman editor dan Media Library;
- konsistensi tampilan Rich Text dengan renderer publik (menunggu 4E).

## 6. Keputusan audit

1. **Jangan lanjut ke Tahap 4D.**
2. Tutup temuan AUD-01 sampai AUD-05 dengan perbaikan dan tes regresi yang relevan.
3. AUD-06 ditutup melalui implementasi dan acceptance renderer publik pada Tahap 4E; jangan menyamarkan keterbatasan ini sebagai preview yang sudah berfungsi.
4. Setelah perbaikan, jalankan kembali CI MySQL 5.7 dan MariaDB 10.4, lalu lakukan acceptance browser Tahap 4C oleh pemilik proyek.
5. Database aplikasi tidak diubah dalam audit ini. Tidak ada reset/drop database.

---
Dokumen ini mencatat hasil review pada commit yang disebut di atas. Jika `main` berubah, audit harus mengacu pada head terbaru.

## 7. Status tindak lanjut — 19 Desember 2026

Perbaikan kode dan tes telah diterapkan langsung pada `main`:

| Temuan | Implementasi | Bukti regresi | Status |
|---|---|---|---|
| AUD-01 | `e33482c`: delivery memeriksa ukuran fisik, isi gambar/MIME, dan batas dimensi sebelum membaca body. | `7c27725`: tes MIME fisik tidak cocok dan file fisik di atas 5 MB harus menghasilkan 404. | Lulus CI #532 |
| AUD-02 | `1a125a4`: node `BR` diproses sebagai batas baris; item kosong tidak dibuat dan fallback mempertahankan konten asli. | `a3ec020`: kontrak editor memeriksa perilaku batas baris. Uji browser paste/list tetap bagian acceptance manual. | Lulus CI #532; browser masih menunggu |
| AUD-03 | `4473c39`: update/delete/restore Halaman, redirect, dan AuditLogger memakai transaksi DB yang sama. | `556295c` dan tes fault-injection `testPageUpdateRollsBackWhenAuditInsertFails()`. | Lulus CI #532 |
| AUD-04 | `42c0361` dan `18ea04d`: CRUD Master, menu/submenu, dan perubahan akun melalui Shield disatukan dengan audit dalam transaksi. | `988d932` dan tes fault-injection `testMasterCreateRollsBackWhenAuditInsertFails()`. | Lulus CI #532 |
| AUD-05 | `7c27725`: feature test Operator 403 dan Super Admin 200 untuk system, integrasi, users, dan menu. | Fixture Super Admin kini menggunakan user tersendiri dan logout sebelum pergantian identitas; data fixture dibersihkan setelah tes. | Lulus CI #532 |

### Hasil CI setelah remediasi

- Run #520 pada commit `18ea04d` sebelumnya gagal karena assertion statis lama masih mengharuskan pola `new AuditLogger()`; assertion diperbarui pada `556295c`.
- Run #529 pada commit `a6c3d3b` menemukan error pergantian identitas Shield serta sembilan failure lanjutan.
- Analisis lanjutan menemukan bahwa dua tes fault-injection membuat query audit gagal dengan trigger SQL. Pada strict transaction mode CodeIgniter, status transaksi pada koneksi tes bersama tetap gagal setelah rollback. Tes berikutnya kemudian ikut rollback dan gagal.
- Perbaikan: fixture Super Admin dibuat terpisah dan sesi Operator di-logout sebelum login; kedua tes fault-injection memanggil `resetTransStatus()` setelah trigger dibuang. Impor `RuntimeException` pada `HalamanController` juga diperbaiki.
- **CI run #532 pada commit `5898687f310eb337e9fc6742389595b77fb9ee61` PASS**:
  - MySQL 5.7: **107 tests / 435 assertions**.
  - MariaDB 10.4: **107 tests / 435 assertions**.
  - PHP syntax check, Composer validation/install, schema reset test, dan seeder idempotency juga lulus.

AUD-01 sampai AUD-05 telah lulus CI. AUD-06 tetap menunggu renderer CDA/preview pada Tahap 4E. **Tahap 4D tetap diblokir sampai acceptance browser Tahap 4C oleh pemilik proyek selesai.** CI hijau tidak menggantikan acceptance browser.

Database aplikasi tidak diubah.
