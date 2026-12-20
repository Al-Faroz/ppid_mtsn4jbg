# Laporan Audit Teknis CMS PPID — v3.0

> **ARSIP AUDIT HISTORIS.** Audit ini merekam kondisi repository pada 18 Desember 2026 dan Master v3.0. Temuan, jumlah tabel/data, baseline commit, dan rekomendasi di bawah bukan representasi otomatis kondisi `main` saat ini. Untuk keputusan aktif, gunakan `docs/MASTER-CMS.md` v3.2 dan lakukan verifikasi ulang pada source serta dump SQL terbaru.
## Tahap 3A — Penutupan Audit Teknis
**Tanggal:** 18 Desember 2026  
**Repository:** `Al-Faroz/ppid_mtsn4jbg`  
**Branch:** `main`  
**Commit yang diaudit:** `bd51d71614a145f16a45c8043d1030ec8023660d`  
**Acuan normatif:** `docs/MASTER-CMS-v3.0.md`  
**Rencana:** `docs/PLAN-REFACTORING-v3.0.md`

> **Status:** Tahap 3A selesai. Audit ini tidak mengubah kode, skema, seeder, maupun database. Temuan menjadi dasar desain Tahap 3B.

---

## 1. Ringkasan eksekutif

Repository berada pada kondisi bersih di `main` dan dapat dijadikan baseline implementasi. Environment lokal, koneksi database, konfigurasi database tes, dan PHPUnit telah diperiksa bersama pemilik proyek.

Baseline PHPUnit berhasil: **72 tests, 241 assertions, 0 failures, 0 errors**. Ini membuktikan tes yang ada lulus pada kondisi saat ini, tetapi belum membuktikan kontrak CMS v3.0 terpenuhi. Code coverage masih terbatas: classes 24,00%, methods 35,63%, lines 34,18%.

Temuan paling menentukan untuk refactoring:

1. Pembuatan Halaman dinamis belum membuat blok Teks Kaya awal dan belum satu transaksi dengan pembuatan konten.
2. Editor masih memakai relasi `halaman_objek` dan daftar checkbox, bukan model blok halaman.
3. Website publik masih placeholder; belum ada routing halaman dinamis dan renderer blok.
4. Tidak ada model aplikasi di `app/Models`; controller mengakses database langsung dengan Query Builder.
5. Registry dan seeder masih membawa arsitektur konten v2.4 (24 jenis Objek dan 13 jenis Konten).
6. Skema aplikasi memiliki 19 tabel; belum ada tabel khusus untuk identitas/urutan blok halaman.
7. Tabel lama memiliki FK dan unique constraint yang harus diperhitungkan sebelum migrasi data.

**Tidak ditemukan blocker environment untuk melanjutkan desain.** Tahap 4A belum boleh langsung dimulai sebelum desain model data dan strategi migrasi Tahap 3B diselesaikan.

## 2. Baseline repository dan environment

### 2.1 Git

- Branch lokal dan remote: `main`.
- HEAD: `bd51d71614a145f16a45c8043d1030ec8023660d` (`docs: link refactoring plan in README`).
- Working tree lokal dilaporkan bersih dan sinkron dengan `origin/main`.
- Workflow: main-only; tidak membuat branch/PR paralel, tidak force push, tidak rewrite history.

### 2.2 Environment lokal

| Komponen | Hasil pemeriksaan |
|---|---|
| PHP CLI | 8.2.12 |
| Ekstensi | intl, mbstring, mysqli, pdo_mysql, pdo_sqlite, fileinfo, gd, curl, openssl, zip tersedia |
| Composer | 2.11.1 |
| Node.js / npm | 26.14.0 / 11.21.3 |
| MariaDB | 10.4.32 |
| CodeIgniter | 4.7.7 |
| PHPUnit | 10.5.67 |

Tidak diperlukan instalasi tambahan untuk memulai pekerjaan fondasi. Kebutuhan paket editor Rich Text ditentukan pada tahap 4C setelah evaluasi library dan lisensi.

### 2.3 Database dan PHPUnit

- `php spark db:table halaman` berhasil terhubung ke database `ppid` pada localhost:3306 melalui MySQLi.
- `phpunit.dist.xml` mengarahkan koneksi tes ke database `ppid_test`.
- `Config/Database.php` mengganti default connection group menjadi `tests` saat environment `testing`.
- Database `ppid_test` tersedia dan berisi tabel aplikasi serta tabel autentikasi; terdapat pula tabel `factories` untuk pengujian.
- Database aplikasi dan database tes terpisah. PHPUnit tidak boleh diarahkan ke `ppid`.
- `migrate:status` menunjukkan empat migrasi resmi vendor Shield/Settings. Tidak ditemukan migrasi aplikasi buatan sendiri pada folder `app/Database/Migrations`; hal ini konsisten dengan keputusan K43 bahwa skema aplikasi dikelola melalui SQL.

**Peringatan:** jangan menjalankan `migrate:refresh`, `migrate:rollback`, reset script, TRUNCATE, atau DROP terhadap database aplikasi sebagai bagian dari persiapan. Perubahan skema mengikuti `database/schema.sql` dan patch SQL sesuai keputusan K43.

### 2.4 Baseline pengujian

Perintah yang dijalankan pemilik proyek:

```powershell
php vendor/bin/phpunit
```

Hasil: **OK (72 tests, 241 assertions)**.

| Coverage | Hasil |
|---|---:|
| Classes | 24,00% (6/25) |
| Methods | 35,63% (31/87) |
| Lines | 34,18% (431/1261) |

Cakupan tes yang ada meliputi Auth/role, konfigurasi route, session policy, halaman, objek, audit log, master data, dan schema dasar. Tes pembuatan halaman belum menguji pembuatan blok Teks Kaya otomatis; tes editor masih menguji relasi Objek lama.

## 3. Inventaris repository aktual

### 3.1 Entry point dan routing

- Front controller `index.php` berada di root repository.
- `public/` hanya berisi `.gitkeep`; root proyek menjadi document root pada konfigurasi lokal saat ini.
- `.htaccess` root memblokir direktori privat seperti `app`, `writable`, `vendor`, `tests`, `database`, `scripts`, `docs`, dan `build`, serta file konfigurasi/dump.
- Route publik yang terdaftar saat ini hanya root `/` menuju `Home::index`.
- Route admin mencakup login/logout, dashboard, halaman, objek, master data, dan pengaturan sistem.
- Belum ada route publik berbasis slug, preview halaman, atau route renderer dinamis.

### 3.2 Controller, model, library

- Controller utama yang relevan: `Home`, `Manager/HalamanController`, `Manager/ObjekController`, `Manager/MasterController`, dan `Manager/DashboardController`.
- `app/Models` belum memiliki model aplikasi (hanya `.gitkeep`).
- Controller menggunakan Query Builder langsung.
- Library aplikasi yang relevan: `AuditLogger`, `PageContentTypePolicy`, `AdminSessionPolicy`, dan `LoginAttemptPolicy`.
- `AuditLogger` menulis catatan ke `log_audit`; aksi dicatat tanpa payload isi konten.
- `PageContentTypePolicy` adalah kebijakan kompatibilitas lama untuk jenis konten dan referensi Objek; pemakaiannya harus dievaluasi terhadap K51 dan Master v3.0.

### 3.3 Halaman dan editor saat ini

**`HalamanController::store()`:**
- Memvalidasi metadata halaman dan slug.
- Membuat record `halaman` sebagai rezim `dinamis`, status draft sesuai form, dan `is_mockup=0`.
- Tidak membuat blok/konten Teks Kaya awal.
- Insert halaman dan penulisan audit tidak dibungkus satu transaksi dengan pembuatan konten.

**`HalamanController::editor()` dan `saveEditor()`:**
- Membaca dan menyimpan relasi pada `halaman_objek`.
- Jenis Objek yang diizinkan ditulis sebagai daftar hardcode.
- Penyimpanan menghapus relasi yang tidak dipilih dan menambah/memperbarui urutan relasi.
- Tidak terdapat identitas blok halaman independen atau payload Teks Kaya milik halaman.

**View editor:**
- `app/Views/manager/halaman/editor.php` adalah daftar Objek dengan checkbox, urutan, dan status tampil.
- Belum ada canvas blok, inserter, toolbar blok, panel pengaturan blok, atau preview renderer yang konsisten dengan Master v3.0.

**Form halaman:**
- Masih terhubung ke metadata legacy `jenis_konten_id`.
- K51 menetapkan Jenis Konten sebagai label pemetaan lama, bukan pengatur editor/template atau pembatas Objek. Penanganan kolom FK legacy perlu diputuskan di Tahap 3B.

### 3.4 Objek dan registry

- `ObjekController` mengelola instance reusable melalui tabel `objek` dan relasi `halaman_objek`.
- Jenis yang dapat dipakai controller dibatasi oleh konstanta `ACTIVE_TYPES`; daftar ini berbeda dari seluruh registry yang diisi seeder.
- `PpidRegistrySeeder` mengisi 24 jenis Objek dan 13 jenis Konten lama. Jenis historis seperti `teks_kaya`, `gambar_tunggal`, `galeri`, `file_dokumen`, `tree`, dan `embed_drive` tidak otomatis menjadi jenis khusus v3.0.
- Master v3.0 menetapkan tujuh objek khusus: Button CTA, Datatable, Grafik, Statistik, Kalender, Album Foto Google Drive, dan Embed Internal. Teks Kaya serta gambar inline adalah kemampuan dasar editor, bukan objek Library wajib.

### 3.5 Renderer publik

- `Home::index()` saat ini hanya mengembalikan view `welcome_message`.
- Belum ada renderer blok publik, routing halaman dinamis, filter status publish untuk route publik, atau preview yang memakai renderer yang sama.
- Pembangunan CDA/renderer dinamis merupakan tahap 4E; audit ini hanya mencatat kontrak dan ketergantungannya, bukan mengerjakannya pada 4A.

## 4. Inventaris skema dan data

### 4.1 Skema aplikasi

`database/schema.sql` mendefinisikan 19 tabel aplikasi:

`jenis_objek`, `jenis_konten`, `kategori_data`, `tahun`, `file`, `halaman`, `objek`, `halaman_objek`, `item_konten`, `menu`, `sub_menu`, `struktur_organisasi`, `redirect`, `indeks_pencarian`, `log_audit`, `wp_cache_post`, `wp_log_sinkron`, `sapa_metrik`, dan `sapa_log_sinkron`.

Belum ada tabel blok halaman khusus. `halaman_objek` memiliki unique key `(halaman_id, objek_id)`, sehingga satu instance tidak dapat direferensikan dua kali pada halaman yang sama. Urutan berada di kolom `urutan`; tidak ada identitas blok mandiri untuk setiap kemunculan. Relasi halaman–Objek menggunakan FK RESTRICT, demikian pula beberapa relasi konten lainnya.

### 4.2 Dump SQL yang menjadi baseline audit Tahap 2

Ringkasan dump yang sebelumnya diberikan pemilik proyek dan dicatat dalam Plan Refactoring:

| Entitas | Jumlah |
|---|---:|
| Halaman | 38 |
| Objek | 49 (48 aktif, 1 soft-deleted) |
| Relasi halaman–objek | 48 |
| Registry jenis Objek / Konten | 24 / 13 |
| Menu / sub-menu | 8 / 33 |
| Item konten / file | 0 / 0 |
| Struktur organisasi | 8 |
| Kategori data / tahun | 4 / 2 |
| Indeks pencarian | 33 |
| Users / Settings | 3 / 49 |

Seluruh instance Objek pada dump ditandai mockup. Data halaman berstatus publish tidak otomatis berarti isinya resmi atau siap tayang. Akun, autentikasi, Settings, dan log sistem dipisahkan dari reset konten.

### 4.3 Dampak terhadap desain

Tahap 3B harus menentukan:
- Entitas dan tabel blok halaman, identitas setiap blok, urutan, status tampil, payload, dan referensi instance reusable.
- Apakah `halaman_objek` dipertahankan sementara sebagai relasi Library, dijadikan adapter transisi, atau dipensiunkan setelah mapping.
- Perlakuan `jenis_konten_id` dan FK-nya agar metadata legacy tidak membatasi editor baru.
- Lifecycle detach/delete/restore serta aturan instance reusable dan penggunaan berulang.
- Strategi SQL patch, backup, import, rollback, dan pemetaan data lama.
- Strategi seed baru yang tidak menanam kembali konten/struktur v2.4.

## 5. Peta dependensi untuk Tahap 4A

| Area | File utama | Ketergantungan / perhatian |
|---|---|---|
| Route halaman | `app/Config/Routes.php` | Filter session, role Super Admin/Operator, endpoint create/edit/editor/delete/restore |
| Filter & role | `app/Config/Filters.php`, `app/Config/AuthGroups.php`, `app/Filters/SuperAdminOnly.php`, `app/Filters/AdminSessionTimeout.php` | Otorisasi server-side tetap dipertahankan |
| Metadata halaman | `app/Controllers/Manager/HalamanController.php`, `app/Views/manager/halaman/form.php`, `index.php` | Validasi, slug, redirect, status, soft delete, rezim landing |
| Penyimpanan blok | `database/schema.sql`, kemungkinan SQL patch, layanan/model baru | Desain wajib diselesaikan di Tahap 3B; tanpa CI4 migration buatan sendiri |
| Editor halaman | `app/Controllers/Manager/HalamanController.php`, `app/Views/manager/halaman/editor.php` | Ganti model checkbox Objek dengan model blok; detail canvas penuh berada pada 4B |
| Audit | `app/Libraries/AuditLogger.php` | Catatan aksi tidak menyimpan payload sensitif; transaksi perlu konsisten |
| Registry/seeder | `PpidRegistrySeeder.php`, `PpidPagesSeeder.php`, `DatabaseSeeder.php` | Hindari seed ulang data legacy; pemetaan jenis dilakukan sebelum perubahan |
| Regression | `tests/feature/HalamanManagementTest.php`, `tests/unit/HalamanModuleContractTest.php`, `tests/database/FoundationSchemaTest.php` | Tambah tes transaksi halaman+blok, rollback, default Rich Text, landing, role, slug, dan lifecycle |
| Regression Objek | `tests/feature/ObjekManagementTest.php`, `tests/unit/PageContentTypePolicyTest.php` | Uji kompatibilitas transisi dan penggunaan reusable |

File `Home.php` dan renderer publik dicatat sebagai dependensi lintas tahap, tetapi perubahan CDA penuh bukan lingkup Tahap 4A.

## 6. Risiko dan keputusan yang wajib diselesaikan pada Tahap 3B

1. **Transaksi pembuatan halaman:** insert halaman dan blok Teks Kaya awal harus atomik. Kegagalan insert blok wajib rollback record halaman.
2. **Landing Page:** rezim `landing` tidak boleh menerima blok Teks Kaya default melalui alur halaman dinamis; pengelolaannya terpisah.
3. **Legacy FK:** `halaman.jenis_konten_id` saat ini NOT NULL dan FK ke `jenis_konten`. K51 tidak menghapus kewajiban integritas database secara otomatis; strategi mempertahankan/mengubah metadata harus diputuskan.
4. **Identitas blok:** jangan mengandalkan pasangan halaman–Objek sebagai identitas blok; unique key lama membatasi penggunaan instance yang sama lebih dari sekali dalam satu halaman.
5. **Urutan:** tentukan aturan urutan deterministik, validasi duplikasi, dan update atomik.
6. **Reusable object:** detach dari halaman tidak menghapus instance Library; penghapusan instance yang masih direferensikan tetap dilindungi.
7. **Soft delete dan slug:** perilaku slug reserved, redirect 301, restore, dan larangan edit/hapus Landing Page harus tetap lulus regression.
8. **Seeder:** seeder lama memuat struktur halaman dan Objek mockup v2.4. Jangan menjalankan ulang seeder setelah perubahan tanpa rencana idempotensi dan dampak data.
9. **Database produksi:** semua simulasi SQL dilakukan di database uji/clone; tidak ada reset database `ppid` tanpa backup dan persetujuan terpisah.
10. **Kompatibilitas:** lokal hanya memverifikasi MariaDB 10.4.32. Perubahan SQL harus tetap diuji pada MySQL 5.7 dan MariaDB 10.4 melalui CI atau lingkungan yang sesuai.

## 7. Checklist penutupan Tahap 3A

- [x] Head `main` diverifikasi dan dicatat.
- [x] Environment lokal diverifikasi.
- [x] Database aplikasi dan database tes dibedakan.
- [x] Status migrasi vendor diperiksa.
- [x] PHPUnit penuh dijalankan pemilik proyek: 72/241 PASS.
- [x] Pohon repository dan seluruh route aplikasi diinventaris.
- [x] Controller, filter, library, view, seeder, dan skema yang berkaitan dengan Halaman/Objek diperiksa.
- [x] Keberadaan model aplikasi dan entry point publik diperiksa.
- [x] Dependensi dan risiko menuju Tahap 3B/4A dicatat.
- [x] Tidak ada perubahan kode, skema, seeder, atau database dalam audit ini.

## 8. Hasil dan gerbang berikutnya

**Tahap 3A: SELESAI.**

Tidak ada blocker environment. Blocker urutan adalah desain model data dan strategi migrasi yang belum difinalisasi; karena itu Tahap 4A belum dimulai.

Tahap berikutnya adalah **Tahap 3B — Desain model data dan strategi migrasi**. Output-nya harus berupa desain tabel/relasi final, pemetaan data lama, urutan SQL, strategi backup/rollback, dan fixture tes. Setelah desain diterima, implementasi 4A dapat dimulai.

---

## Batas audit

Audit repository dilakukan terhadap `main` pada commit yang tercantum di atas. Pemeriksaan browser dan CI pada commit audit ini tidak dilakukan dalam sesi audit ini. Hasil PHPUnit dan environment berasal dari output lokal yang diberikan pemilik proyek. Dump SQL adalah dump baseline Tahap 2; pemeriksaan ulang record aktual sebelum reset tetap wajib.
