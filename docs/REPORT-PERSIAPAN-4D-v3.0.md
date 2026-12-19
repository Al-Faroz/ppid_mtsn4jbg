# LAPORAN PERSIAPAN TAHAP 4D — REGISTRY DAN OBJEK KHUSUS

**Tanggal:** 19 Desember 2026  
**Repository:** `Al-Faroz/ppid_mtsn4jbg`  
**Branch:** `main`  
**Head yang diperiksa:** `fdff945524a89ea173094490c373230b7fd21ed6`  
**Master normatif:** `docs/MASTER-CMS-v3.0.md`  
**Plan:** `docs/PLAN-REFACTORING-v3.0.md`

## 1. Tujuan dan batas pemeriksaan

Laporan ini menyiapkan pekerjaan Tahap 4D berdasarkan Master CMS v3.0 dan Plan Refactoring v3.0. Pemeriksaan dilakukan pada source repository dan dokumen; tidak ada perubahan kode aplikasi, skema, seeder, atau database.

**Gerbang tahap:** Tahap 4C masih menunggu acceptance browser pemilik proyek. Karena Plan menetapkan urutan linier dan melarang memulai tahap berikutnya sebelum acceptance, laporan ini bukan persetujuan untuk mengimplementasikan 4D. Temuan dipakai untuk menghindari implementasi yang salah saat 4D resmi dibuka.

## 2. Dokumen normatif yang dibaca

- `docs/MASTER-CMS-v3.0.md`, terutama §5.4–5.5, §6.1–6.5, dan ketentuan renderer/preview.
- `docs/PLAN-REFACTORING-v3.0.md`, terutama Tahap 4C, 4D, 4E, strategi data, dan acceptance.
- `docs/STATUS.md`.
- `docs/START-POINT-PPID-CMS-v3.0.md`.
- `docs/08-daftar-keputusan-final.md`.
- `docs/10-panduan-kerja-ai.md`.
- `docs/15-alur-kerja-repo.md`.
- `docs/STRUKTUR-MENU-AWAL-WEBSITE.md`.

Master menetapkan tujuh objek khusus: Button CTA, Datatable, Grafik, Statistik, Kalender, Album Foto Google Drive, dan Embed Internal. Tahap 4D sendiri hanya mengerjakan lima jenis pertama. Album Foto dan Embed Internal tetap pada tahap integrasi tersendiri setelah registry/renderer stabil.

## 3. Kondisi repository yang diverifikasi

Head `main` pada saat audit adalah `fdff945524a89ea173094490c373230b7fd21ed6`. GitHub Actions CI run #537 pada head tersebut selesai dengan status **success**. Ini adalah bukti CI repository pada head yang diperiksa, bukan acceptance browser 4C.

File implementasi yang ditelusuri:

- `app/Controllers/Manager/ObjekController.php`
- `app/Views/manager/objek/form.php`
- `app/Views/manager/objek/index.php`
- `app/Services/PageBlockService.php`
- `app/Database/Seeds/PpidRegistrySeeder.php`
- `app/Config/Routes.php`
- `database/schema.sql`
- `database/patches/001_cms_v3_page_blocks.sql`
- `tests/feature/ObjekManagementTest.php`
- `tests/unit/ObjekV3RegistryContractTest.php`

Kondisi umum:
- Registry tujuh kode objek dan CRUD dasar instance Library telah tersedia.
- Page Editor memasang instance melalui `halaman_blok`; `PageBlockService` mengenali tujuh kode objek v3.0.
- Form objek memakai definisi field yang ditulis langsung pada `ObjekController::typeDefinitions()`.
- Seeder menyimpan definisi registry/default config tersendiri. Definisi controller dan seeder belum menjadi satu kontrak tunggal yang dijamin konsisten.
- Belum ditemukan controller/service/view renderer publik untuk lima objek; `Home::index()` dan CDA masih merupakan pekerjaan Tahap 4E.
- Belum ditemukan modul CRUD item konten yang lengkap untuk baris Datatable/Kalender.
- Route yang tersedia untuk objek saat ini adalah CRUD Library; route item konten belum tersedia.

## 4. Temuan gap per jenis objek

### 4.1 Button CTA — belum memenuhi seluruh kontrak

**Master §6.1 mensyaratkan:** label, tujuan berupa URL/rute internal yang diizinkan, gaya visual terkurasi, opsi tab baru, dan teks aksesibilitas. URL berbahaya harus ditolak; tab baru wajib memakai `noopener noreferrer`.

**Kondisi source:**
- `typeDefinitions()` mendefinisikan data `label` dan `url`; konfigurasi hanya `gaya` dan `buka_tab_baru`.
- Form menampilkan field URL HTML dan tidak menyediakan field teks aksesibilitas.
- Validasi URL saat ini hanya menerima URL absolut HTTP/HTTPS. Belum ada kontrak/rute internal yang diizinkan.
- Belum ada renderer untuk membuktikan atribut keamanan tautan tab baru.

**Pekerjaan saat 4D dibuka:**
1. Tetapkan resolver tujuan internal berdasarkan route/allowlist yang eksplisit; jangan menerima path arbitrer.
2. Tambahkan teks aksesibilitas dan validasi panjang/isi.
3. Validasi URL eksternal dengan skema HTTP/HTTPS; tolak skema berbahaya, kredensial URL, dan pola yang tidak diizinkan.
4. Renderer wajib menerapkan `rel="noopener noreferrer"` ketika tab baru aktif.
5. Tambahkan tes validasi POST dan tes HTML renderer untuk eksternal, internal, tab baru, serta payload berbahaya.

### 4.2 Datatable — fondasi konfigurasi ada, pengelolaan data belum ada

**Master §6.2 mensyaratkan:** judul/pengantar, kolom, urutan, pencarian/filter/paginasi sesuai kebutuhan, pengelolaan baris melalui form terstruktur, aturan lampiran per kumpulan, dan tampilan mobile yang dapat digunakan.

**Kondisi source:**
- Definisi form Datatable pada `ObjekController::typeDefinitions()` memiliki konfigurasi profil dokumen, mode aksi, sumber, kategori/tahun, filter, pencarian, dan jumlah baris.
- Definisi tersebut tidak memiliki field data untuk judul/pengantar atau kolom. Seeder memberi default `kolom => []`, tetapi form tidak mengelolanya.
- Tabel `item_konten` pada `database/schema.sql` sudah memiliki `objek_id`, `judul`, `slug`, `ringkasan`, `isi`, `file_id`, `tanggal`, `tanggal_selesai`, `lokasi`, `urutan`, `status`, dan soft delete.
- Route/controller CRUD item konten belum ditemukan.
- Belum ada renderer tabel publik/preview.

**Pekerjaan saat 4D dibuka:**
1. Tetapkan kontrak kolom: label, kunci field, tipe tampilan, urutan, dan aturan field yang boleh ditampilkan. Jangan menerima definisi kolom mentah tanpa validasi.
2. Tambahkan judul/pengantar dan pengelolaan kolom pada form terstruktur.
3. Bangun CRUD item per instance Datatable; validasi kepemilikan item terhadap objek, slug unik, urutan, status, dan lampiran.
4. Terapkan profil dokumen pada tingkat instance: tabel dengan dokumen mewajibkan lampiran pada item yang dipublish; tabel tanpa dokumen tidak menyediakan/menerima lampiran.
5. Filter kategori/tahun tidak boleh bergantung pada seed kategori PPID atau tahun statis. Kebutuhan taxonomy generik belum boleh diasumsikan tersedia; selaraskan dengan keputusan Master/Plan sebelum menambahkan ketergantungan.
6. Tambahkan pencarian, paginasi, empty state, error state, dan layout responsif.
7. Tes isolasi item antarobjek, lampiran wajib/opsional, draft/publish, soft delete, validasi, dan otorisasi.

### 4.3 Grafik — field dasar tersedia, kontrak belum lengkap

**Master §6.3 mensyaratkan:** form terstruktur; jenis batang/garis/pie; judul, label, nilai, legenda, palet; konsistensi jumlah label dan nilai; sumber manual.

**Kondisi source:**
- Form telah menyediakan judul, jenis, label, dan nilai serta konfigurasi warna/tinggi.
- Validasi kesamaan jumlah label dan nilai telah ada.
- Field legenda eksplisit belum ditemukan pada definisi form.
- Renderer dan preview belum tersedia.
- Tes perilaku khusus Grafik masih perlu ditambahkan; tes kontrak saat ini terutama memeriksa keberadaan string definisi jenis.

**Pekerjaan saat 4D dibuka:**
1. Tambahkan legenda sesuai kontrak Master.
2. Validasi nilai numerik, label tidak kosong, jumlah pasangan sama, dan batas jumlah data.
3. Pertahankan hanya tipe batang/garis/pie serta palet terkurasi.
4. Pastikan tidak ada pemanggilan SAPA atau sumber eksternal otomatis.
5. Siapkan renderer/preview melalui kontrak komponen yang akan dipakai CDA 4E.
6. Tes payload valid/tidak valid dan data kosong.

### 4.4 Statistik — form dasar ada, penanda dummy dan renderer belum dibuktikan

**Master §6.4 mensyaratkan:** label, nilai, satuan/keterangan, gaya warna terkurasi; nilai dummy wajib ditandai dan tidak boleh disajikan sebagai angka resmi.

**Kondisi source:**
- Field label, nilai, satuan, dan keterangan telah tersedia.
- Palet warna terkurasi telah tersedia.
- Entitas Objek memiliki penanda `is_mockup`, tetapi belum ada renderer yang membuktikan penanda tersebut ditampilkan dengan jelas pada preview/publik.
- Renderer belum tersedia.

**Pekerjaan saat 4D dibuka:**
1. Validasi nilai dan batas format angka tanpa mengubah nilai menjadi klaim resmi.
2. Tetapkan perilaku penanda mockup pada preview dan renderer.
3. Pastikan renderer tidak mengambil data SAPA; Statistik halaman tetap manual.
4. Tes empty state, mockup badge/label, variasi palet, dan kontras.

### 4.5 Kalender — struktur data tersedia, form belum sesuai

**Master §6.5 mensyaratkan:** judul, tanggal mulai/selesai, deskripsi, lokasi bila diperlukan; desktop dapat memakai kalender dan mobile menyediakan daftar kronologis.

**Kondisi source:**
- Tabel `item_konten` menyediakan `judul`, `ringkasan`, `isi`, `tanggal`, `tanggal_selesai`, dan `lokasi`.
- Definisi form Kalender saat ini hanya memiliki konfigurasi `mode`, `bulan_awal`, kategori, dan tahun; belum ada pengelolaan item agenda.
- Form membatasi pilihan mode ke `bulan,agenda`, sementara default seeder menyimpan `mode => kalender`. Nilai default tersebut tidak termasuk opsi form; saat diedit/dikirim ulang, pilihan dapat berubah tanpa pemetaan yang jelas.
- Belum ada CRUD item agenda dan renderer kalender/daftar kronologis.

**Pekerjaan saat 4D dibuka:**
1. Selaraskan kontrak mode/default antara Master, seeder, controller, dan form. Jangan memperbaiki dengan mengganti nilai secara diam-diam.
2. Bangun CRUD agenda melalui `item_konten` dengan validasi tanggal mulai/selesai, zona waktu yang konsisten, judul, deskripsi, dan lokasi opsional.
3. Tetapkan kebijakan item tanpa tanggal selesai serta rentang tanggal tidak valid.
4. Sediakan tampilan desktop dan daftar kronologis mobile.
5. Tes tanggal batas, rentang terbalik, agenda kosong, urutan kronologis, dan isolasi antarobjek Kalender.

## 5. Temuan lintas objek dan arsitektur

### 5.1 Definisi registry terduplikasi
Definisi jenis/field/default config terdapat di `PpidRegistrySeeder` dan `ObjekController::typeDefinitions()`. Risiko: seeder dapat menulis default yang tidak dikenali form atau form menerima field yang tidak tercatat dalam registry. Sebelum memperluas jenis objek, tetapkan satu kontrak registry yang menjadi sumber definisi dan tes konsistensinya. Perubahan ini tidak boleh menghapus/menimpa instance yang sudah ada.

### 5.2 Renderer belum tersedia
Renderer publik dan preview konsisten merupakan acceptance 4D, tetapi CDA/preview bersama diselesaikan pada 4E. Pada 4D, setiap jenis harus menyiapkan kontrak data dan template renderer yang dapat dipanggil oleh renderer bersama kelak. Jangan membangun routing publik/renderer root sebagai pekerjaan terselubung 4D; itu lingkup 4E.

### 5.3 Reuse dan dampak perubahan
Library sudah menampilkan jumlah pemakai dan meminta konfirmasi sebelum perubahan instance. Pekerjaan 4D harus mempertahankan perilaku tersebut untuk semua jenis, termasuk jumlah item konten. Melepas referensi dari halaman tidak boleh menghapus instance atau item kontennya. Penghapusan instance harus ditolak jika masih direferensikan blok atau item.

### 5.4 Taxonomy legacy
Controller masih memuat pilihan kategori/tahun dan validasi ke tabel `kategori_data`/`tahun`. Master dan Plan menolak kategori klasifikasi PPID serta tahun statis, sementara kebutuhan taxonomy generik ditunda sampai ada keputusan. Karena itu, jangan menambah field kategori/tahun baru pada Datatable/Kalender sebelum kebutuhan generik diputuskan dan diselaraskan dengan Plan. Jangan menghapus tabel/FK legacy pada pekerjaan ini.

### 5.5 Keamanan dan role
Seluruh endpoint item harus memakai filter autentikasi/role yang sama dengan modul Manager. Semua perubahan data harus memakai CSRF, validasi server-side, audit log, transaksi untuk mutasi yang saling terkait, serta query terikat. Operator tidak boleh mengirim JSON/HTML/JavaScript mentah sebagai jalan pintas form.

## 6. Kesenjangan pengujian

Tes yang sudah ada mencakup CRUD dasar Library, validasi Statistik, audit, referensi blok, larangan hapus objek terpakai, dan pemeriksaan string kontrak tujuh jenis. Tes tersebut belum membuktikan seluruh perilaku Master untuk masing-masing jenis.

Matriks tes yang wajib ditambahkan saat implementasi:

| Jenis | Tes validasi | Tes CRUD data | Tes renderer/preview | Tes keamanan/regresi |
|---|---|---|---|---|
| Button CTA | URL/rute, label, aksesibilitas, gaya | create/update instance | atribut tautan dan tampilan | skema berbahaya, tab baru aman |
| Datatable | kolom, tipe, profil lampiran, filter | item create/edit/order/publish/delete/restore | tabel, search, pagination, mobile | item tidak lintas objek, lampiran sesuai profil |
| Grafik | tipe, angka, pasangan label/nilai, legenda | update data grafik | batang/garis/pie, empty state | tidak ada sumber SAPA |
| Statistik | nilai, label, satuan, palet | update instance | mockup jelas, kontras, empty state | tidak mengklaim data resmi |
| Kalender | tanggal mulai/selesai, lokasi opsional | agenda create/edit/order/publish/delete | desktop calendar, mobile chronology | rentang tanggal dan isolasi objek |

Tes lintas tahap:
- Semua operasi diuji sebagai Operator dan Super Admin.
- Perubahan instance reusable menampilkan dampak halaman/item dan meminta konfirmasi.
- Kegagalan validasi/transaksi tidak mengubah data sebelumnya.
- CI MySQL 5.7 dan MariaDB 10.4, PHPUnit penuh, PHP lint, route check, dan seeder idempotency.
- Browser acceptance untuk form, CRUD item, preview, responsivitas, dan role setelah tahap terkait.

## 7. Urutan implementasi yang direkomendasikan setelah gerbang 4C dibuka

Urutan ini mengikuti Plan dan tidak mengubah urutan normatif:

1. **4D.1 Button CTA:** kontrak field lengkap, tujuan internal/eksternal tervalidasi, renderer component contract, tes.
2. **4D.2 Datatable:** kontrak kolom, CRUD item, profil lampiran, query/listing, tes.
3. **4D.3 Grafik:** field legenda, validasi data manual, kontrak renderer, tes.
4. **4D.4 Statistik:** validasi, penanda mockup, kontrak renderer, tes.
5. **4D.5 Kalender:** kontrak mode, CRUD agenda, validasi tanggal, tampilan data untuk renderer, tes.

Setiap sub-tahap harus selesai dan diuji sebelum pindah ke jenis berikutnya. Album Foto Google Drive dan Embed Internal tidak dimasukkan ke lima sub-tahap ini.

## 8. Keputusan yang tidak boleh diasumsikan

- Jangan menganggap acceptance browser 4C sudah selesai hanya karena CI hijau.
- Jangan menganggap preview publik tersedia; renderer bersama dan CDA tetap 4E.
- Jangan membuat kategori PPID atau tahun statis.
- Jangan mengarang field, klasifikasi, data agenda, angka statistik, URL resmi, atau data kelembagaan.
- Jangan mengubah skema/database hanya karena form belum lengkap. Audit skema dan desain terpisah dahulu jika perubahan benar-benar diperlukan.
- Jangan melakukan reset atau seeder terhadap database aplikasi.
- Jangan mengaktifkan Album Foto Drive/Embed Internal sebagai fitur publik sebelum tahap integrasinya.

## 9. Status akhir audit persiapan

**Audit persiapan 4D: SELESAI sebagai analisis source dan dokumen.**  
**Implementasi 4D: BELUM DIMULAI.**  
**Acceptance 4C: MENUNGGU browser acceptance pemilik proyek.**  
**Database aplikasi: TIDAK DIUBAH.**

Laporan ini menjadi checklist awal ketika gerbang 4D resmi dibuka. Jika source `main` berubah sebelum implementasi, fetch ulang dan rekonsiliasi file terdampak terlebih dahulu.
