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
| SRC-004 | Repository CMS lama / CMS PPID | [Al-Faroz/ppid_mtsn4jbg](https://github.com/Al-Faroz/ppid_mtsn4jbg/tree/d9b1c4cbfae6f38ddf14bbbdfc7e9d890f1d646b) — snapshot commit `d9b1c4cbfae6f38ddf14bbbdfc7e9d890f1d646b` | Bukti implementasi pada snapshot | Git tree, konfigurasi inti, controller, service, library, filter, seeder, skema SQL, test utama, CI, dan dependency | Bukti hanya untuk isi repository pada commit tersebut. Bukan implementasi CMS LT. File harus dibuka langsung; catatan pembacaan tidak menggantikannya. |
| SRC-005 | Master CMS PPID v3.7 | [docs/MASTER-CMS.md](https://github.com/Al-Faroz/ppid_mtsn4jbg/blob/d9b1c4cbfae6f38ddf14bbbdfc7e9d890f1d646b/docs/MASTER-CMS.md) | Normatif untuk PPID; referensi terbatas | 645 baris; spesifikasi normatif PPID v3.7 | **Bukan Master CMS LT.** Hanya untuk memahami batas dan keputusan proyek PPID; jangan menyalin requirement, arsitektur, role, schema, atau aturan PPID ke CMS LT. |
| SRC-006 | Instruksi repository PPID | [AGENTS.md](https://github.com/Al-Faroz/ppid_mtsn4jbg/blob/d9b1c4cbfae6f38ddf14bbbdfc7e9d890f1d646b/AGENTS.md) | Aturan kerja repository PPID | Main-only, keamanan, test database, dan aturan CMS PPID | Berlaku pada repository PPID, bukan aturan produk CMS LT. Keterangan jumlah jenis Objek berbeda dengan kode aktif snapshot; lihat §7. |

## 4. Snapshot repository CMS lama

- Repository: `Al-Faroz/ppid_mtsn4jbg`
- Branch: `main`
- Snapshot awal pemeriksaan: commit `d9b1c4cbfae6f38ddf14bbbdfc7e9d890f1d646b`
- Tree SHA snapshot tersebut: `37c588a11e74d5cce6fd72a61ff5392f5284d788`
- Commit dokumentasi inventaris terbaru: lihat riwayat Git folder `docs_2/`.

Git tree pada snapshot awal memuat **417 file/blob dan 97 direktori**. Jumlah direkonsiliasi: 400 blob di subtree yang dirinci di bawah, 16 blob root-level, dan 1 blob di .github/, total 417. Rincian blob:

| Area | File/blob | Keterangan |
|---|---:|---|
| `.github/` | 1 | Workflow CI |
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

Blob root-level — 16 file: .env.example, .gitignore, .htaccess, AGENTS.md, LICENSE, README.md, builds, composer.json, composer.lock, env, favicon.ico, index.php, phpunit.dist.xml, preload.php, robots.txt, dan spark.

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
- `composer.lock`: CodeIgniter Framework `v4.7.7`, Shield `v1.5.0`, Settings `v2.4.0`, HTMLPurifier `v4.19.1`, PHPUnit `10.5.67`; total 36 package. Ini fakta snapshot PPID, bukan rekomendasi PHPUnit CMS LT.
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


## 11. Inventaris final paket dokumentasi CMS LT — 34 file

Daftar berikut diperiksa terhadap path repository pada branch `main` untuk finalisasi Tahap 6. Daftar ini adalah inventaris dokumentasi LT, bukan inventaris seluruh file repository PPID.

### Root — 6 file
1. `docs_2/README.md`
2. `docs_2/Master_Dokumen_Utama.md`
3. `docs_2/Catatan_Progres.md`
4. `docs_2/tahapan.md`
5. `docs_2/DAFTAR_ISTILAH.md`
6. `docs_2/CHANGELOG.md`

### Specifications — 12 file
7. `docs_2/specifications/01-PRODUCT-OVERVIEW.md`
8. `docs_2/specifications/02-FUNCTIONAL-REQUIREMENTS.md`
9. `docs_2/specifications/03-UI-UX-GUIDELINES.md`
10. `docs_2/specifications/04-LAYOUT-SPECIFICATION.md`
11. `docs_2/specifications/05-DESIGN-SYSTEM.md`
12. `docs_2/specifications/06-WORKFLOW-SPECIFICATION.md`
13. `docs_2/specifications/07-ROLE-PERMISSION-MATRIX.md`
14. `docs_2/specifications/08-DEPENDENCY-REGISTER.md`
15. `docs_2/specifications/09-TECHNICAL-STANDARDS.md`
16. `docs_2/specifications/10-DATA-AND-CONTENT-RULES.md`
17. `docs_2/specifications/11-RESPONSIVE-SPECIFICATION.md`
18. `docs_2/specifications/12-ACCEPTANCE-CRITERIA.md`

### Decisions — 3 file
19. `docs_2/decisions/ARCHITECTURE-DECISIONS.md`
20. `docs_2/decisions/TECHNOLOGY-DECISIONS.md`
21. `docs_2/decisions/CHANGELOG-DECISIONS.md`

### Diagrams — 10 file
22. `docs_2/diagrams/01-SYSTEM-CONTEXT.md`
23. `docs_2/diagrams/02-SYSTEM-ARCHITECTURE.md`
24. `docs_2/diagrams/03-MODULE-COMPONENT.md`
25. `docs_2/diagrams/04-ENTITY-RELATIONSHIP.md`
26. `docs_2/diagrams/05-INFORMATION-ARCHITECTURE.md`
27. `docs_2/diagrams/06-ACTIVITY-WORKFLOW.md`
28. `docs_2/diagrams/07-SEQUENCE-DIAGRAM.md`
29. `docs_2/diagrams/08-STATE-LIFECYCLE.md`
30. `docs_2/diagrams/09-DEPLOYMENT-INFRASTRUCTURE.md`
31. `docs_2/diagrams/10-SECURITY-ACCESS-CONTROL.md`

### Testing — 2 file
32. `docs_2/testing/TEST-STRATEGY.md`
33. `docs_2/testing/TEST-CASE-REGISTER.md`

### References — 1 file
34. `docs_2/references/REFERENCE-INVENTORY.md`

**Rekonsiliasi jumlah:** 6 + 12 + 3 + 10 + 2 + 1 = 34 file. Daftar yang sama tercantum pada Master Dokumen Utama. Glosarium `DAFTAR_ISTILAH.md` sudah ada di repository dan diperbarui; bukan file baru yang mengubah jumlah paket.

## 12. Hasil validasi silang Tahap 6

| Area | Pemeriksaan | Hasil / perlakuan |
|---|---|---|
| Struktur | Seluruh 34 path indeks | Diperiksa terhadap path branch main; jumlah sesuai 34. |
| Produk | Single-site, dua role, direct publish/delete, Draft/Terbit | Dipertahankan sebagai keputusan pemilik. |
| Page & Navigation | Page tidak bergantung pada Navigation | Konsisten pada FR, ADR, workflow, IA, activity, sequence, dan ERD. |
| Object | 14 jenis; instance reusable terpisah dari placement | Konsisten pada Product Overview, FR, ADR, ERD, module/component, IA, workflow, acceptance, test. |
| Editor | Editor.js mengendalikan block; CKEditor 5 untuk Rich Text | Diperjelas pada Technology Decisions, Technical Standards, Product Overview, dan glossary. |
| Drag-and-drop | SortableJS untuk tree/item, bukan lifecycle block Editor.js | Dipertahankan pada TDR, UI/UX, workflow, dan glossary. |
| Role | Dua role internal; Pengunjung Publik bukan role | Diselaraskan pada Product Overview, Role Matrix, Security, Acceptance, glossary. |
| Runtime | PHP 8.2 + CI4 4.7.7 | PHP 8.2 compatibility floor lokal; PHP 8.3+ production direkomendasikan karena PHP 8.2 security support berakhir 31-12-2026. |
| Database | MySQL 8.4 LTS, InnoDB, utf8mb4 | Rekomendasi desain; versi hosting belum diperiksa. |
| Frontend | Vite 8.x, Node build-time | Tidak menjadi runtime requirement hosting. |
| Deployment | cPanel 138.0.46, Apache/LiteSpeed sesuai provider | Versi panel ditetapkan pemilik; ketersediaan PHP/MySQL tetap ditentukan provider. |
| Test runner | PHPUnit 11.5.x untuk PHP 8.2 | Hanya Life Support sejak 06-02-2026; jalur upgrade toolchain PHP 8.4.1+/PHPUnit 13.5.x. |
| Test traceability | Test Case Register ↔ FR/AC/TH | 73 test case, seluruhnya Not Ready; ID dan referensi ditinjau ulang. |
| Data production | Tidak ada dummy content | Seed produksi hanya sistem minimum; fixture hanya di database test. |
| ERD/schema | ERD adalah rancangan, bukan migration/live schema | Tidak mengklaim schema fisik sudah dibuat atau dijalankan. |

### Konflik yang ditemukan dan dikoreksi

1. Product Overview masih menyatakan framework/database/hosting/runtime belum ditetapkan, padahal TDR dan Technical Standards sudah memiliki baseline rekomendasi dan target cPanel. Bagian tersebut diperbarui agar status rekomendasi dibedakan dari keputusan pemilik.
2. Role & Permission Matrix mencampur status role yang disetujui dengan RBAC yang masih rekomendasi. Pemisahan status diperjelas.
3. PHPUnit 10.5.x sebelumnya salah disebut sebagai baseline yang mendapat bug-fix support. Dokumen kini menyebut PHPUnit 11.5.x hanya Life Support untuk PHP 8.2 dan mencatat jalur upgrade PHP 8.4.1+/PHPUnit 13.5.x.
4. Decision Changelog memuat baseline lama PHP 8.4 dan Linux VPS/Nginx/PHP-FPM. Status diperjelas dengan target cPanel 138.0.46, PHP 8.2 compatibility floor lokal, dan PHP 8.3+ production recommendation.
5. Penomoran Tahap 6 sebelumnya sempat tumpang tindih antara finalisasi dokumentasi dan implementasi. Roadmap kini menetapkan Tahap 6 untuk integrasi dokumentasi dan Tahap 7 untuk implementasi.
6. NFR kompatibilitas dan AC responsivitas belum selaras dengan runtime/viewport baseline. Requirement dan acceptance kini merujuk PHP 8.2 serta matriks viewport Test Strategy.
7. Security trust-boundary diagram semula menggambarkan public request melalui autentikasi. Diagram dipisah menjadi public read tanpa login CMS dan management/protected preview melalui session serta authorization.

### Batas validasi

- Pemeriksaan ini adalah validasi dokumentasi, struktur path, status, dan konsistensi silang; bukan compiler/parser formal untuk seluruh Mermaid diagram.
- Tidak menjalankan source aplikasi, database, package installation, CI, PHPUnit, browser/E2E, load test, vulnerability scan, penetration test, deployment, atau restore drill.
- Tidak memverifikasi versi PHP/MySQL yang tersedia pada hosting aktual.
- Lisensi CKEditor 5, lisensi transitive, dan security advisory dependency harus diperiksa kembali pada saat package lock dibuat.
- Rekomendasi CI4/database/Vite/storage/RBAC tidak diubah menjadi keputusan pemilik secara sepihak.


## 13. Rekonsiliasi keputusan pemilik setelah audit ulang

Keputusan eksplisit pemilik tanggal 22 Desember 2026 yang diterapkan lintas dokumen:
1. Target hosting cPanel 138.0.46; Apache/LiteSpeed mengikuti konfigurasi provider.
2. Menu dan Submenu dapat menargetkan Page, internal URL, dan external URL; Menu parent boleh tanpa target.
3. Object lifecycle Draft → Aktif → Nonaktif.
4. Preview Page hanya menampilkan Draft tersimpan; perubahan lokal harus disimpan atau preview dibatalkan.
5. SEO V1 otomatis: SEO Title dari Page title; Meta Description dari Summary lalu excerpt teks bersih; override manual untuk keduanya; slug auto saat create dan editable; canonical/robots otomatis; OG Title/Description mengikuti SEO; OG Image manual; X Card mengikuti OG.
6. Delete menggunakan Trash, restore, dan permanent purge.

### Pemeriksaan tambahan lintas dokumen
- FR-016, ERD, IA, workflow, dan acceptance kini sama-sama mendukung target Menu/Submenu Page/internal/external URL.
- FR-024, UI/UX, sequence, state lifecycle, dan acceptance kini menyatakan preview hanya membaca Draft tersimpan.
- Object lifecycle pada FR, ERD, State Lifecycle, UI, dan acceptance sama-sama Draft/Aktif/Nonaktif.
- Page, Navigation, Object, dan Media Trash memakai deleted_at/deleted_by; restore dan purge dibedakan; audit historis dipertahankan.
- SEO fields pada ERD dan FR: seo_title, seo_description, seo_og_image_media_id; canonical/robots dihitung renderer.
- Audit Event dan cache invalidation job masuk transaksi yang sama; invalidasi diproses setelah commit. Bila gagal, renderer bypass cache scope terdampak sampai retry.
- Test Case Register menjadi 73 test ID unik; pemetaan media upload, public error, logging, deployment, responsive, Trash, SEO, dan Object lifecycle diperbaiki.

### Snapshot file count yang direkonsiliasi
- Subtree .github, app, assets, database, docs, docs_2, public, scripts, tests, uploads, vendor, dan writable: 401 blob.
- Root-level: 16 blob.
- Total: 417 blob. Tree entries 514 (417 blob + 97 directory).
