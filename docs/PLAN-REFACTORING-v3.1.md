# PLAN REFACTORING — PPID CMS v3.1
## Baseline implementasi 19 Desember 2026

Acuan tunggal: MASTER-CMS.md. Struktur website dan seed: DATA-MENU-HALAMAN-SEED.md. Model data: DESAIN-MODEL-DATA.md. Plan ini menggantikan plan v3.0 yang telah diarsipkan dan dinyatakan tidak boleh dijalankan.

## 1. Tujuan

Menyelesaikan refactoring CMS PPID menjadi satu sistem halaman berbasis blok, dengan navigasi database, Library Objek reusable, media inline, renderer publik, integrasi aman, serta database awal yang berisi data simulasi realistis untuk pengujian.

## 2. Keputusan teknis final

1. halaman_blok adalah satu-satunya mekanisme penempatan konten/objek.
2. Teks Kaya adalah konten native halaman; gambar inline direlasikan melalui halaman_blok_media.
3. Objek reusable: CTA, Datatable, Grafik, Statistik, Kalender, Album Foto Drive, dan Embed Internal.
4. halaman_objek, jenis_konten, kategori_data, halaman.jenis_konten_id, dan item_konten.kategori_id dipensiunkan.
5. tahun tetap tersedia sebagai referensi tahun, bukan klasifikasi informasi publik.
6. Menu/submenu disimpan di database dan menunjuk halaman.
7. Slug dapat bertingkat; URL internal dibangun melalui helper aplikasi.
8. Seed contoh hanya untuk development/testing; di production statusnya draft.
9. Reset database pengujian hanya boleh menyentuh ppid_test.
10. Akun, autentikasi, Settings, konfigurasi, secret, dan audit harus dipertahankan.

## 3. Tahap dan status

### Tahap A — Skema database v3.1 dan migrasi
**Status: implementasi dan CI selesai; penerapan database lokal menunggu.**

- Skema fresh v3.1 menghapus struktur legacy.
- Patch 003 memindahkan penempatan objek lama ke halaman_blok, mengarsipkan label kategori sebagai teks, dan menghapus tabel/kolom legacy.
- Script upgrade membuat backup penuh, memverifikasi target ppid, menjalankan patch dan seeder, serta memeriksa jumlah akun/Settings.
- CI menguji migrasi legacy pada MySQL 5.7 dan MariaDB 10.4.
- Setelah pull, pemilik proyek menjalankan script upgrade pada database lokal.

### Tahap B — Data awal website dan navigasi
**Status: implementasi dan CI selesai; verifikasi browser lokal menunggu.**

- Seeder membuat 35 halaman, 7 menu, 29 submenu, 34 objek, 21 item data, dan 68 blok.
- Seeder idempoten dan menonaktifkan menu lama yang tidak lagi digunakan.
- Struktur halaman mengikuti dokumen data website.
- Naskah contoh ditandai mockup; sumber eksternal tetap placeholder/nonaktif.
- Navigasi publik membaca tabel menu dan submenu.
- Halaman bertingkat didukung pada route publik dan editor.

### Tahap C — Page Editor dan media inline
**Status: perlu audit dan penyelesaian.**

1. Audit alur editor dari halaman baru sampai publish.
2. Pastikan halaman dinamis otomatis memiliki blok Teks Kaya.
3. Pastikan insert, edit, reorder, hide/show, delete/restore blok konsisten.
4. Pastikan gambar inline tersimpan sebagai media dan direlasikan ke blok.
5. Pastikan upload, alt text, preview, sanitasi HTML, dan validasi media konsisten.
6. Pastikan preview draft tidak dapat diakses publik tanpa otorisasi.
7. Tambahkan tes operator untuk alur editor end-to-end.

### Tahap D — Library Objek
**Status: implementasi inti tersedia; kontrak registry dan renderer fallback kini ditambah pengujian otomatis. Acceptance Tahap D menunggu PHPUnit lokal dan pemeriksaan browser.**

1. Pastikan seluruh 7 tipe objek memiliki schema field dan default config.
2. Audit CRUD objek, validasi payload, dan penyimpanan konfigurasi.
3. Pastikan objek dapat dipakai ulang pada banyak halaman melalui halaman_blok.
4. Pastikan hitungan penggunaan objek hanya membaca blok aktif.
5. Pastikan soft delete/restore menolak penghapusan objek yang masih digunakan.
6. Pastikan setiap tipe objek memiliki preview dan state kosong/error yang benar. Tipe Drive/Embed tetap menampilkan placeholder aman sampai Tahap F.
7. Verifikasi registry aktif memuat tepat tujuh tipe Master, JSON schema/default valid, dan template renderer tersedia.

### Tahap E — Renderer publik
**Status: renderer inti tujuh tipe tersedia; tes regresi ditambah untuk fallback Album Foto Drive dan Embed Internal. Acceptance renderer masih menunggu PHPUnit lokal serta pemeriksaan browser desktop/mobile.**

1. Audit renderer Teks Kaya dan sanitasi.
2. Audit CTA, Datatable, Grafik, Statistik, Kalender, Album Foto, dan Embed.
3. Pastikan internal URL menggunakan site_url() dan external URL divalidasi.
4. Pastikan pagination, filter, pencarian, tanggal, dan zona waktu benar.
5. Pastikan mockup memiliki label dan meta robots noindex; production seed harus draft.
6. Pastikan halaman tetap stabil ketika sumber eksternal gagal.
7. Pastikan Album Foto/Embed tidak mengeluarkan iframe atau URL sumber yang belum diverifikasi saat integrasi belum tersedia.

### Tahap F — Integrasi eksternal
**Status: menunggu sumber dan izin eksternal.**

- Album Foto: menunggu folder Google Drive dan izin akses.
- Embed Internal: menunggu domain/subdomain dan path yang diizinkan.
- Kabar Madrasah dan Pengadaan: audit metode mirror Matsafour, izin, cache, sanitasi, dan fallback.
- Form PTSP dan Pengaduan: menunggu URL/endpoint dan kebijakan privasi.
- Integrasi tidak boleh diaktifkan dengan URL, folder ID, token, atau kredensial rekaan.

### Tahap G — Security, acceptance, dan rilis
**Status: belum final.**

- Audit role Super Admin/Operator.
- Audit CSRF, XSS, SSRF, iframe allowlist, upload, file access, dan rate limit.
- Audit preview/publish, redirect, audit log, backup, dan restore.
- Acceptance operator/guru dan pengujian browser desktop/mobile.
- Dokumentasikan prosedur deployment dan rollback.

## 4. Test matrix wajib

| Area | Pengujian |
|---|---|
| Skema fresh | Import schema, FK, indeks, tidak ada tabel legacy |
| Migrasi | Pindah halaman_objek, arsip label kategori, drop struktur lama |
| Seeder | Jalankan dua kali; jumlah dan relasi tidak berlipat |
| Navigasi | Menu, submenu, halaman indeks, halaman detail |
| Slug | Satu sampai empat segmen, redirect lama, slug duplikat |
| Editor | Teks Kaya, media inline, reorder, status blok, preview |
| Objek | Semua tipe, reusable, usage count, soft delete/restore |
| Renderer | Halaman publik, empty/error state, CTA, tabel, kalender |
| Integrasi | Kegagalan sumber, fallback, allowlist, sanitasi |
| Keamanan | Role, CSRF, XSS, SSRF, upload, akses file |
| Database | MySQL 5.7 dan MariaDB 10.4 |
| Akun dan Settings | Jumlah dan identitas terlindungi tetap ada setelah upgrade |

CI baseline v3.1 lulus pada MySQL 5.7 dan MariaDB 10.4: 122 tes dan 535 assertions pada masing-masing matriks.

## 5. Prosedur lokal setelah pull

Jalankan dari root repository, dengan XAMPP MySQL aktif dan .env menunjuk database aplikasi ppid:

~~~powershell
git pull --ff-only origin main
.\scripts\db-upgrade-v3.1.ps1 -DatabaseName ppid
~~~

Kemudian siapkan database tes terpisah:

~~~powershell
.\scripts\db-reset.ps1 -Test
.\scripts\db-seed-test.ps1
vendor\bin\phpunit
~~~

Script upgrade membuat backup penuh terlebih dahulu. Script reset pengujian hanya menargetkan ppid_test. Jangan menjalankan reset terhadap ppid.

## 6. Kriteria selesai

Refactoring dianggap selesai jika:
- tidak ada dependensi runtime pada struktur legacy;
- seluruh menu dan halaman pada dokumen data tersedia;
- seluruh 7 tipe objek dapat dibuat, dipakai ulang, dan dirender;
- editor Teks Kaya dan media inline berfungsi end-to-end;
- integrasi memiliki allowlist, sanitasi, fallback, dan sumber terverifikasi;
- seluruh test matrix lulus;
- operator dapat mengelola halaman tanpa perubahan kode;
- data akun, autentikasi, Settings, secret, dan audit terlindungi;
- acceptance browser lokal dan prosedur backup/restore terdokumentasi.
