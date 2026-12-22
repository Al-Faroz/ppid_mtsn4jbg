# Reference Inventory — CMS LT (LematTeles)

> Inventaris sumber untuk merumuskan CMS LT sebelum implementasi. Setiap sumber memiliki batas otoritas; keberadaan dokumen atau kode PPID tidak otomatis menjadikannya requirement CMS LT.

## 1. Prinsip otoritas sumber

CMS LT adalah proyek tersendiri. Repository `Al-Faroz/ppid_mtsn4jbg` adalah repository CMS lama yang diperiksa sebagai referensi implementasi, bukan repository implementasi CMS LT dan bukan sumber requirement otomatis.

Urutan penggunaan:
1. **Percakapan dan persetujuan pemilik proyek:** sumber kebutuhan, arahan, koreksi, dan keputusan.
2. **Catatan keputusan/diskusi:** bahan penelusuran keputusan; harus dibaca bersama konteks percakapan.
3. **File repository CMS lama yang dibuka langsung:** bukti kondisi implementasi pada snapshot tertentu.
4. **Schema, konfigurasi, dependency lock, test, dan CI:** bukti teknis sesuai batas masing-masing; bukan bukti database live atau acceptance pengguna.
5. **Analisis/perancangan AI:** hasil turunan yang diberi label Analisis/Usulan sampai disetujui.

## 2. Kategori informasi

| Kode | Kategori | Aturan |
|---|---|---|
| F | Fakta terverifikasi | Harus dibuktikan file/kode/config/schema pada snapshot yang jelas. |
| D | Keputusan disetujui | Harus berasal dari persetujuan eksplisit pemilik dan konteksnya dicatat. |
| R | Requirement | Kebutuhan yang diturunkan dari tujuan/tugas pengguna; status persetujuannya dinyatakan. |
| A | Analisis | Penalaran AI dari sumber yang disebutkan; bukan keputusan pengguna. |
| P | Proposal | Rancangan yang diajukan; belum final sebelum disetujui. |
| O | Isu terbuka | Informasi belum tersedia, konflik sumber, atau keputusan belum dibuat. |

## 3. Register sumber utama

| ID | Sumber | Lokasi/snapshot | Jenis | Cakupan | Batas pemakaian |
|---|---|---|---|---|---|
| SRC-001 | Percakapan proyek CMS LT | Percakapan proyek, termasuk instruksi 22-12-2026 | D / R | Tujuan 34 dokumen; CMS LT dirumuskan sebelum implementasi; 2 catatan sebagai bahan utama; wajib membuka kode CMS lama untuk mengetahui kondisi asli; pisahkan fakta, keputusan, requirement, analisis, proposal, isu terbuka | Bukan file Git. Keputusan harus ditautkan ke konteks percakapan; jangan menambahkan keputusan yang tidak pernah disetujui. |
| SRC-002 | Catatan pembacaan kode CMS lama | [docs/Catatan_siANJING.md](https://github.com/Al-Faroz/ppid_mtsn4jbg/blob/d9b1c4cbfae6f38ddf14bbbdfc7e9d890f1d646b/docs/Catatan_siANJING.md) | Catatan kerja / peta | 2.948 baris, 71 bagian, dan log 51 batch; peta repository historis, urutan pembacaan, catatan file, views/CSS/JS, schema/patch, tests/scripts/CI, temuan silang, dan ERD dari dump SQL eksternal yang pernah diberikan | **Hanya catatan, bukan kesimpulan, spesifikasi, atau bukti final implementasi.** Setiap klaim yang digunakan wajib diverifikasi dengan membuka file aslinya di repository. Dokumen sendiri menyatakan pembacaan file per file belum selesai dan memakai tree snapshot historis. |
| SRC-003 | Catatan diskusi/keputusan editor dan Object Manager | [docs/Catatan_siANJING_ke-2.md](https://github.com/Al-Faroz/ppid_mtsn4jbg/blob/d9b1c4cbfae6f38ddf14bbbdfc7e9d890f1d646b/docs/Catatan_siANJING_ke-2.md) | Catatan keputusan/diskusi | 343 baris; Editor.js + CKEditor 5; 14 jenis Objek; dependency kandidat; Navigation Manager terpisah dari Page Manager; SortableJS; Object Library/Object Manager | Dibaca bersama percakapan yang melatarbelakangi. Dokumen menyebut konteks PPID CMS; jangan memperluas keputusan khusus PPID ke CMS LT tanpa memastikan konteks adopsinya. Bedakan keputusan arah, kandidat dependency, hal yang harus diverifikasi, dan implementasi aktual. |
| SRC-004 | Repository CMS lama / CMS PPID | [Al-Faroz/ppid_mtsn4jbg](https://github.com/Al-Faroz/ppid_mtsn4jbg/tree/7b85ac8b27a4b7638e32ab649a69191c1ee74319) — snapshot commit `d9b1c4cbfae6f38ddf14bbbdfc7e9d890f1d646b` | Bukti implementasi pada snapshot | Git tree, konfigurasi inti, controller, service, library, filter, seeder, skema SQL, test utama, CI, dan dependency | Bukti hanya untuk isi repository pada commit tersebut. Bukan implementasi CMS LT. File harus dibuka langsung; catatan pembacaan tidak menggantikannya. |
| SRC-005 | Master CMS PPID v3.7 | [docs/MASTER-CMS.md](https://github.com/Al-Faroz/ppid_mtsn4jbg/blob/d9b1c4cbfae6f38ddf14bbbdfc7e9d890f1d646b/docs/MASTER-CMS.md) | Normatif untuk PPID; referensi terbatas | 645 baris; spesifikasi normatif PPID v3.7 | **Bukan Master CMS LT.** Hanya untuk memahami batas dan keputusan proyek PPID; jangan menyalin requirement, arsitektur, role, schema, atau aturan PPID ke CMS LT. |
| SRC-006 | Instruksi repository PPID | [AGENTS.md](https://github.com/Al-Faroz/ppid_mtsn4jbg/blob/d9b1c4cbfae6f38ddf14bbbdfc7e9d890f1d646b/AGENTS.md) | Aturan kerja repository PPID | Main-only, keamanan, test database, dan aturan CMS PPID | Berlaku pada repository PPID, bukan aturan produk CMS LT. Keterangan jumlah jenis Objek berbeda dengan kode aktif snapshot; lihat §7. |

## 4. Snapshot repository CMS lama

- Repository: `Al-Faroz/ppid_mtsn4jbg`
- Branch: `main`
- Snapshot awal pemeriksaan: commit `d9b1c4cbfae6f38ddf14bbbdfc7e9d890f1d646b`
- Tree SHA snapshot tersebut: `37c588a11e74d5cce6fd72a61ff5392f5284d788`
- Commit dokumentasi inventaris terbaru: lihat riwayat Git folder `docs_2/`.

Git tree pada snapshot awal memuat **417 file/blob dan 97 direktori**. Rincian blob:

| Area | File/blob | Keterangan |
|---|---:|---|
| `app/` | 150 | Kode aplikasi, konfigurasi, controller, service, view, seed, filter |
| `assets/` | 83 | CSS/JS aplikasi, template, vendor UI, dan aset statis |
| `database/` | 12 | Schema SQL, vendor schema, fixture, dan patch |
| `docs/` | 55 | Master PPID, catatan, keputusan, audit, integrasi, dan dokumen turunan |
| `docs_2/` | 34 | Paket dokumentasi CMS LT sementara |
| `scripts/` | 8 | Script pemeliharaan, database, dan dependency |
| `tests/` | 47 | Test database, feature, session, unit, dan support |
| `public/` | 1 | File publik yang terlacak |
| `uploads/` | 2 | Proteksi direktori dan placeholder |
| `writable/` | 7 | Placeholder direktori runtime |
| `vendor/` | 1 | Proteksi direktori; dependency tidak dibundel sebagai source aplikasi |

Rincian area inti: 15 controller, 8 service, 7 library aplikasi, 4 filter (termasuk placeholder), 11 seeder, 45 view, dan 47 file konfigurasi.

Angka dihitung dari Git tree snapshot tersebut, bukan dari catatan lama.

## 5. File repository yang dibuka langsung pada Tahap 1

Daftar ini adalah pemeriksaan inti, bukan klaim bahwa seluruh 417 file telah dibaca baris demi baris.

**Konfigurasi/routing/akses**
- `AGENTS.md`, `composer.json`, `composer.lock`, `phpunit.dist.xml`, `.github/workflows/ci.yml`
- `app/Config/Routes.php`, `Filters.php`, `Database.php`, `Auth.php`, `AuthGroups.php`

**Controller**
- Publik: `Home.php`, `PublicPageController.php`, `PublicSocialImageController.php`, `PublicWordPressNewsController.php`, `SitemapController.php`, `EmbedHtmlAssetController.php`
- Manager: `DashboardController.php`, `EmbedHtmlController.php`, `HalamanController.php`, `ItemKontenController.php`, `MasterController.php`, `MediaController.php`, `ObjekController.php`, `PagePreviewController.php`

**Service, library, filter**
- `PageBlockService`, `PageRendererService`, `IntegrationDatasetService`
- `WordPressNewsSyncService`, `SapaStatisticsSyncService`
- `GoogleDriveApiClient`, `GoogleServiceAccountTokenProvider`, `GoogleDriveAlbumSyncService`
- `AuditLogger`, `EmbedHtmlFile`, `LandingHeroSlides`, `TrustedSourceRegistry`
- `AdminSessionPolicy`, `LoginAttemptPolicy`, `AdminSessionTimeout`, `LoginAttemptThrottle`, `SuperAdminOnly`

**Database, seeder, test**
- `database/schema.sql`, `database/vendor-shield.sql`
- Seeder: DatabaseSeeder, PpidRegistrySeeder, PpidTaxonomySeeder, PpidAdminSeeder, PpidSettingsSeeder, PpidOrganizationSeeder, PpidNavigationSeeder
- Test: `FoundationSchemaTest.php`, `HalamanManagementTest.php`, `ObjekManagementTest.php`, `PublicPageRenderingTest.php`

File lain yang terinventarisasi tetapi belum dibaca penuh harus dibuka langsung ketika menjadi dasar requirement/rancangan terkait. Inventaris path bukan klaim pembacaan isi.

## 6. Fakta teknis yang terverifikasi pada snapshot

### 6.1 Stack dan dependency
- `composer.json`: PHP `^8.2`, CodeIgniter Framework `^4.7`, Shield `^1.5`, Settings `^2.1`, HTMLPurifier `^4.19`.
- `composer.lock`: CodeIgniter Framework `v4.7.7`, Shield `v1.5.0`, Settings `v2.4.0`, HTMLPurifier `v4.19.1`, PHPUnit `10.5.67`; total 36 package.
- Ini dependency repository PPID pada snapshot, bukan pilihan stack CMS LT.

### 6.2 Struktur dan alur aplikasi
- Routing publik dan Manager berada di `app/Config/Routes.php`; area Manager memakai session dan group filter.
- `AuthGroups.php` mendefinisikan grup Super Admin dan Operator PPID; role ini tidak otomatis berlaku pada CMS LT.
- `HalamanController` dan `PageBlockService` memakai `halaman_blok` untuk Teks Kaya dan referensi Objek.
- `PageRendererService` menangani pengambilan halaman/blok/navigasi dan rendering publik/preview.
- `ObjekController` dan `PageBlockService` mengenali delapan jenis aktif: `tombol_cta`, `datatable`, `grafik`, `statistik`, `kalender`, `album_foto_drive`, `embed_internal`, `embed_html`.
- `IntegrationDatasetService` membaca snapshot SAPA/WordPress; sinkronisasi dilakukan oleh service dan command khusus.

### 6.3 Database
- `database/schema.sql`: 21 definisi tabel aplikasi.
- `database/vendor-shield.sql`: 9 definisi tabel autentikasi, Settings, dan migration ledger.
- Total definisi dari dua file SQL terlacak: 30; ini **bukan** verifikasi jumlah tabel database live.
- `database/schema.sql` memuat 14 constraint foreign key.
- `database/patches/` memuat 9 patch SQL (001–009).
- `app/Database/Migrations/` hanya berisi `.gitkeep`; file migration aplikasi tidak ditemukan pada snapshot.
- Database live tidak diakses pada Tahap 1.

### 6.4 Test, CI, aset
- Ada 47 file di `tests/`; workflow CI memakai matriks MariaDB 10.4 dan MySQL 5.7 dengan database `ppid_test`.
- Test yang dibuka mencakup skema, manajemen halaman, manajemen objek, dan rendering publik.
- Tidak ada PHPUnit/CI yang dijalankan dalam pekerjaan Tahap 1.
- `assets/` memiliki 83 file; area aplikasi mencakup empat stylesheet di `assets/css/` dan satu JavaScript di `assets/js/embed-html-bridge.js`, selain aset template/vendor.

## 7. Perbedaan sumber yang wajib dipertahankan

| Temuan | Sumber A | Sumber B | Perlakuan |
|---|---|---|---|
| Jumlah file | Catatan pembacaan menyebut 377 file pada tree lama `1a82ecb4...` | Snapshot saat ini: 417 file/blob | Angka lama historis; gunakan angka dari snapshot yang disebutkan. |
| Jumlah tabel | Bagian 71 catatan menyebut dump eksternal `ppid (26).sql` berisi 27 tabel | Schema terlacak: 21 + 9 = 30 definisi tabel | Jangan disamakan; dump eksternal bukan schema repository saat ini dan DB live belum diverifikasi. |
| Jenis Objek aktif | `AGENTS.md` menyebut tujuh | `ObjekController` dan `PageBlockService` berisi delapan kode aktif | Untuk kondisi kode snapshot, rujuk kode langsung; AGENTS adalah aturan PPID yang tertinggal. |
| Arah 14 jenis | Catatan diskusi menyebut 8 jenis yang ada + 6 tambahan disetujui sebagai arah | Kode aktif snapshot hanya delapan | 14 jenis adalah arah pengembangan pada catatan, bukan bukti implementasi 14 jenis. |
| Editor | Catatan diskusi menetapkan arah Editor.js + CKEditor 5 | Source Page Editor yang dibuka masih menunjukkan editor yang ada di repository lama | Keputusan arah teknologi bukan bukti dependency telah dipasang atau migrasi telah dilakukan. |

## 8. Hal yang belum dapat dipastikan

1. Repository tujuan CMS LT belum ditentukan pada sumber yang diperiksa; ini tidak menghambat penyusunan dokumentasi.
2. Database live/produksi CMS lama tidak diperiksa langsung.
3. Tidak semua 417 file dibaca baris demi baris; file inti diperiksa langsung dan file lain akan dibuka ketika relevan.
4. Hasil test terbaru belum diverifikasi dengan menjalankan test.
5. Kesesuaian setiap keputusan di `Catatan_siANJING_ke-2.md` terhadap CMS LT harus ditelusuri ke konteks percakapan yang menyetujuinya; konteks PPID tidak boleh otomatis diwariskan.
6. Tujuan produk, target pengguna, batas domain, modul lengkap, dan kebutuhan operasional CMS LT dirumuskan pada Tahap 2 dari percakapan dan arahan pemilik.

## 9. Aturan traceability untuk 34 dokumen

- **Fakta implementasi:** cantumkan repository, commit/ref, path file, dan class/method/line bila relevan. Buka file asli; jangan memakai Catatan_siANJING sebagai bukti final.
- **Keputusan pengguna:** cantumkan tanggal/konteks percakapan atau bagian catatan keputusan yang merekam persetujuan.
- **Requirement:** beri ID stabil dan tautkan ke sumber kebutuhan/keputusan.
- **Analisis/proposal:** beri label, alasan, konsekuensi, dan status persetujuan.
- **Isu terbuka:** nyatakan informasi yang belum ada, konflik sumber, dan dampaknya.
- **Diagram:** sebutkan requirement/arsitektur yang menjadi dasar dan status diagram.
- **Dependency:** verifikasi dokumentasi resmi, versi, lisensi, maintenance, dan kompatibilitas sebelum dipilih/dipasang.

## 10. Riwayat inventaris

| Tanggal | Perubahan | Status |
|---|---|---|
| 22-12-2026 | Pemulihan 34 file dan inventaris percakapan, dua catatan, repository CMS lama, schema, dependency, test, dan CI. | Tahap 1 selesai untuk keluaran inventaris sumber |
