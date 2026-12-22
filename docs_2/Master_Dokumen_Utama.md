# MASTER DOKUMEN UTAMA — CMS LT (LematTeles)

> **Versi:** 1.1.0-draft (rekonsiliasi keputusan pemilik 22 Desember 2026)  
> **Tanggal:** 22 Desember 2026  
> **Status:** Baseline dokumentasi terpadu; siap menjadi pedoman implementasi setelah pemilik meninjau keputusan teknis yang masih berstatus rekomendasi.  
> **Ruang lingkup:** CMS LT/LematTeles. Bukan CMS PPID.

## 1. Tujuan dan cara menggunakan Master

Dokumen ini adalah indeks normatif dan kontrak pemeliharaan dokumentasi CMS LT. Gunakan bersama spesifikasi, keputusan, diagram, strategi pengujian, dan Reference Inventory. Master mengatur otoritas sumber, status keputusan, aturan perubahan, traceability, dan gerbang implementasi.

Master tidak menggantikan detail teknis pada dokumen spesifik. Jika ada perbedaan:
1. persetujuan eksplisit pemilik mengungguli rekomendasi;
2. Master versi terakhir yang disetujui mengatur hierarki;
3. spesifikasi mendefinisikan kebutuhan dan perilaku;
4. ADR/TDR mencatat keputusan dan statusnya;
5. diagram harus konsisten dengan spesifikasi/keputusan;
6. Test Strategy dan Test Case Register mendefinisikan pembuktian;
7. Reference Inventory mencatat asal dan batas otoritas sumber.

Jika konflik menyangkut kebutuhan atau preferensi pemilik, hentikan hanya bagian yang terdampak, tampilkan kedua rujukan, dampak, dan opsi; jangan diam-diam memilih. Konflik editorial/teknis yang dapat diselesaikan dari keputusan yang sudah ada harus langsung direkonsiliasi dan dicatat.

## 2. Identitas dan batas proyek

- **Nama:** CMS LT (LematTeles).
- **Produk:** CMS untuk mengelola satu website melalui area pengelola, Page Editor berbasis blok, Navigation Manager terpisah, Object Library reusable, dan public renderer.
- **Repository dokumentasi sementara:** `Al-Faroz/ppid_mtsn4jbg`, folder `docs_2/`.
- **Batas repository:** repository PPID hanya tempat sementara dokumen dan sumber referensi. CMS LT adalah produk terpisah; tidak mewarisi schema, role, requirement, source, seed, atau implementasi PPID otomatis.
- **Aplikasi CMS LT:** belum dinyatakan terimplementasi. Dokumen ini tidak mengklaim ada source aplikasi, database, package, deployment, atau runtime test.
- **Tujuan akhir dokumentasi:** dipindahkan ke repository CMS LT yang ditentukan pemilik. Salinan sementara hanya dihapus setelah pemindahan diverifikasi dan atas instruksi pemilik.

## 3. Otoritas sumber dan kategori informasi

### 3.1 Urutan otoritas
1. Persetujuan eksplisit pemilik proyek.
2. Master Dokumen Utama yang disetujui.
3. Spesifikasi produk/functional/UI/data/acceptance yang disetujui.
4. ADR/TDR sesuai status keputusan.
5. Diagram yang konsisten dengan spesifikasi dan keputusan.
6. Test Strategy, Test Case Register, serta bukti aktual.
7. Catatan progres dan changelog.
8. Reference Inventory dan sumber eksternal sebagai bukti/bahan, bukan requirement otomatis.
9. Analisis AI sebagai usulan sampai disetujui.

### 3.2 Label wajib
- **Disetujui:** dinyatakan eksplisit oleh pemilik.
- **Rekomendasi/Usulan:** keputusan teknis yang diajukan, belum disetujui pemilik.
- **Belum diputuskan:** belum ada pilihan.
- **Perlu verifikasi:** butuh pemeriksaan versi, lisensi, kompatibilitas, implementasi, atau bukti.
- **Ditolak:** tidak dipilih.
- **Tergantikan:** keputusan sebelumnya diganti; simpan jejak.
- **Not Ready / Not Run / Pass / Fail / Blocked / Not Applicable:** status test sesuai Test Strategy.

Fakta repository harus menyertakan path dan commit/ref. Catatan pembacaan tidak menggantikan pemeriksaan file asli. Persetujuan arah fitur tidak otomatis berarti dependency telah dipasang atau implementasi sudah lulus.

## 4. Keputusan produk yang telah disetujui

Keputusan berikut menjadi batas produk V1:
1. **Single-site:** satu instalasi mengelola satu website.
2. **Dua role internal:** Administrator Sistem dan Pengelola Konten. Pengunjung Publik adalah aktor tanpa akun pengelola, bukan role internal.
3. **Hak langsung:** Pengelola Konten dapat publish/unpublish dan delete konten secara langsung sesuai kewenangan yang disetujui; tetap wajib validasi, permission server-side, konfirmasi tindakan destruktif, integritas relasi, dan audit.
4. **Workflow sederhana:** Draft dan Terbit; tidak ada approval berjenjang pada baseline.
5. **Page Manager terpisah dari Navigation Manager:** halaman dapat ada tanpa Menu/Submenu.
6. **Reusable Object:** Object Instance terpisah dari Page placement; satu instance dapat digunakan beberapa Page; dampak perubahan ditampilkan sebelum penyimpanan; melepas placement tidak menghapus instance.
7. **Page Editor:** Editor.js sebagai arah block builder dan CKEditor 5 untuk Rich Text.
8. **Drag-and-drop:** SortableJS untuk Navigation tree dan pengurutan item umum; Editor.js tetap mengendalikan urutan/lifecycle blok Page Editor. Alternatif tombol/keyboard wajib tersedia.
9. **Katalog 14 jenis Object:** CTA Button; Datatable; Grafik; Statistik; Kalender; Album Foto Google Drive; Embed Internal; Embed HTML; FAQ/Tanya Jawab; Document Library; Video/Video Gallery; Pengumuman; Testimoni/Ulasan; Card Collection.
10. **No dummy production:** data sintetis hanya fixture test terisolasi; produksi memakai konten nyata atau empty state jujur.
11. **Navigation targets:** Menu dan Submenu mendukung target Page, internal URL, dan external URL; Menu parent boleh tanpa target.
12. **Object lifecycle:** Draft → Aktif → Nonaktif; hanya Aktif dapat dipasang dan dirender publik.
13. **Saved preview:** Preview hanya menampilkan Draft yang sudah tersimpan; perubahan lokal harus disimpan atau dibatalkan.
14. **Trash:** Delete memindahkan item ke Trash; restore tersedia; permanent purge merupakan aksi terpisah.
15. **SEO V1:** Title/Description otomatis dengan override manual, canonical/robots otomatis, OG Image dipilih manual, X Card mengikuti Open Graph.

Keputusan tersebut tidak boleh diubah tanpa persetujuan baru dan pencatatan pada ADR/decision changelog.

## 5. Baseline teknis dan status persetujuan

| Area | Baseline rancangan | Status |
|---|---|---|
| Backend | CodeIgniter 4.7.7 | Rekomendasi TDR; belum persetujuan eksplisit pemilik |
| Runtime | PHP 8.2 compatibility floor untuk XAMPP lokal; PHP 8.4.1+ production direkomendasikan (PHP 8.5 preferred bila tersedia) | Batas lokal dari pemilik; production mengikuti siklus security support |
| Database | MySQL 8.4 LTS, InnoDB, utf8mb4 | Rekomendasi TDR; versi hosting perlu verifikasi |
| Frontend build | Vite 8.x; JS modules, TypeScript untuk modul kompleks | Rekomendasi TDR |
| Rendering | Server-side rendering CI4 | Rekomendasi arsitektur |
| UI | Bootstrap 5 | Mapping dependency arah produk |
| Editor | Editor.js + CKEditor 5 | Arah produk disetujui; lisensi CKEditor belum dituntaskan |
| Drag-and-drop | SortableJS | Arah produk disetujui |
| Media | Local persistent filesystem di luar webroot via Storage Adapter | Rekomendasi V1 |
| Hosting | cPanel 138.0.46; Apache/LiteSpeed sesuai konfigurasi hosting; HTTPS | Versi panel ditetapkan pemilik; paket server dikelola pemilik |
| Build | Node.js hanya di workstation/CI | Rekomendasi operasional; tidak diperlukan pada runtime hosting |

### 5.1 Aturan penggunaan baseline
- Kode aplikasi wajib kompatibel PHP 8.2 untuk XAMPP lokal. PHP 8.2 upstream security support berakhir 31 Desember 2026; production disarankan PHP 8.4.1+ setelah verifikasi provider.
- PHPUnit 11.5.x adalah tool sementara yang kompatibel PHP 8.2 tetapi hanya Life Support sejak 6 Februari 2026. Target toolchain bug-fix supported: PHP 8.4.1+ dan PHPUnit 13.5.x.
- MySQL 8.4 LTS adalah baseline desain, bukan bukti hosting telah menyediakan versi tersebut. Jika hosting hanya menyediakan MariaDB atau versi lain, lakukan compatibility test dan catat keputusan sebelum deployment.
- Vite dan Node hanya untuk build. Hosting PHP tidak memerlukan Node runtime.
- Tidak mensyaratkan VPS, Nginx, root access, PHP-FPM khusus, SSH, cron, atau symlink untuk fungsi inti.
- Source, `.env`, `vendor`, `writable`, dan media privat tidak boleh terekspos web. Document root mengekspos hanya `public/`.
- Dependency versi exact, lockfile, security advisory, lisensi, dan fitur premium diverifikasi saat scaffold/release.
- CKEditor 5 dual-license adalah gate sebelum distribusi/produksi. Jangan menggunakan fitur premium tanpa lisensi yang sesuai.
- RPO/RTO, retensi backup/audit, session lifetime, MFA, kapasitas hosting, dan target performa belum menjadi kebijakan final.

### 5.2 Pemisahan keputusan
Arah produk yang disetujui (Editor.js, CKEditor 5, SortableJS, 14 Object, Bootstrap mapping) dibedakan dari rekomendasi teknis (CI4, MySQL, Vite, SSR, storage, RBAC, modular monolith). Status masing-masing mengikuti Technology Decisions dan Architecture Decisions. Jangan menyebut rekomendasi sebagai persetujuan pemilik.

## 6. Model arsitektur V1

Rancangan baseline adalah modular monolith dengan satu deployment CI4 yang melayani management dan public site. Modul utama: Identity, Pages, Navigation, PageBuilder, Objects, Media, Integrations, SiteSettings, Audit, PublicSite.

Prinsip lintas modul:
- Controller tipis; use case/application service menjalankan policy, validasi, transaksi, dan audit.
- Relasi inti memakai FK/constraint relasional. JSON hanya untuk config/payload jenis Object yang tervalidasi.
- Page Block adalah satu-satunya sumber susunan/placement konten di Page.
- Object Type Registry → Object Instance → Object Item (untuk koleksi); Page Block bertipe Object menyimpan FK ke instance.
- PageRenderer digunakan untuk public render dan protected preview. Preview hanya membaca Draft tersimpan, tidak mengubah status publikasi, tidak masuk cache publik, dan tidak dapat diakses publik.
- External Provider dan Storage diakses melalui adapter/allowlist; error provider tidak disamarkan menjadi data kosong.
- Operasi multi-entitas menggunakan transaksi; operasi kritis yang diaudit menulis Audit Event secara konsisten.
- Trash adalah kemampuan lifecycle lintas modul, bukan bounded context terpisah.
- Mutasi sensitif menulis Audit Event dan cache invalidation job dalam transaksi yang sama; invalidasi diproses setelah commit. Jika gagal, job tetap pending dan renderer melewati cache scope terdampak sampai retry berhasil.
- Penghapusan Object/Media memeriksa relasi dan tidak meninggalkan orphan.
- Rendering publik server-side; JS hanya untuk interaksi yang memerlukannya.

Detail: Architecture Decisions, Technical Standards, Module & Component, ERD, Sequence Diagram, dan State Lifecycle.

## 7. Standar UI/UX

- Management desktop-first; public website mobile-first.
- Setiap layar mendefinisikan loading, empty, error, disabled, success, dan unsaved state.
- Drag-and-drop harus memiliki alternatif keyboard/tombol.
- Form gagal simpan tidak menghilangkan input lama.
- Perubahan Object reusable menunjukkan daftar Page terdampak sebelum commit.
- SEO panel menampilkan nilai otomatis dengan override sederhana; OG Image dipilih manual.
- Trash memiliki daftar item, alasan blokir, Restore, dan Permanent Purge sesuai permission.
- Tidak ada data simulasi yang tampil sebagai konten resmi.
- Token warna/typography pada Design System adalah baseline netral untuk prototyping, bukan identitas brand final.
- Viewport pada dokumen responsive/test adalah matriks uji baseline, bukan klaim dukungan perangkat telah diuji.

## 8. Keamanan dan privasi

Baseline keamanan:
- Deny by default; permission diperiksa server-side pada setiap aksi dan resource.
- Authentication/session aman, rate limiting, session ID regeneration, cookie Secure/HttpOnly/SameSite, CSRF untuk mutasi berbasis session.
- Output encoding sesuai konteks; Rich Text/Embed HTML memakai sanitasi allowlist.
- Upload memvalidasi ekstensi, MIME, signature bila relevan, ukuran, path, dan storage isolation.
- External URL/provider memakai allowlist, HTTPS, DNS/IP/redirect validation, timeout, dan response size limit untuk mencegah SSRF.
- Secret hanya di konfigurasi private; tidak masuk repository, browser, audit, atau log.
- Audit append-only untuk tindakan sensitif; tidak mencatat password, token, session ID, secret, atau payload pribadi penuh.
- Draft/preview tidak boleh bocor ke public cache/index.
- Security threat register ditautkan ke test case register.

Detail: Role & Permission Matrix, Security & Access Control, Data & Content Rules, Test Strategy.

## 9. Data, status, dan lifecycle

- Page: Draft/Terbit. Status publikasi tidak identik dengan approval workflow.
- Navigation: Menu dan Submenu; dua tingkat pada baseline rancangan. Keduanya dapat menargetkan Page/internal URL/external URL; Menu parent dapat tanpa target.
- Page Block: Rich Text atau Object; urutan tersimpan atomik.
- Object Instance: reusable; lifecycle Draft/Aktif/Nonaktif; hanya Aktif dapat dipasang. Object yang masih direferensikan tidak dapat di-Trash/purge.
- Object Item: koleksi spesifik jenis Object.
- Media Asset: metadata dan storage key; file persisten disimpan di luar webroot sesuai visibility.
- Integration: status provider/sync/error terpisah dari empty data.
- Account: Administrator Sistem atau Pengelola Konten; satu role utama per akun adalah rekomendasi implementasi V1, bukan keputusan produk tambahan.
- SEO V1: SEO Title otomatis dari judul Page (override manual); Meta Description otomatis dari Summary lalu excerpt teks bersih (override manual); slug auto saat create tetapi editable; canonical dan robots otomatis; OG Title/Description mengikuti SEO; OG Image manual; X Card mengikuti OG.
- Trash: Page, Navigation Menu/Submenu, Object Instance, dan Media Asset memakai deleted_at/deleted_by. Restore memvalidasi konflik. Permanent purge memerlukan permission dan konfirmasi; audit historis tidak dihapus.

## 10. Testing, acceptance, dan evidence

- Test Strategy mendefinisikan lapisan unit, integration, contract, migration, HTTP, UI, E2E, security, accessibility, responsive, performance, dan operational.
- Test Case Register berisi 75 skenario yang menautkan test ke FR, AC, atau TH.
- Semua test case saat dokumentasi ini difinalisasi berstatus Not Ready karena source aplikasi dan environment belum dibangun.
- Not Ready bukan Pass. Hanya Pass dengan evidence aktual dapat dihitung lulus.
- P0 harus diselesaikan sebelum release; P1 perlu diselesaikan atau exception tertulis sesuai kebijakan.
- Acceptance pemilik terpisah dari test pass.
- Tidak ada klaim automated test, browser test, security audit runtime, performance test, deployment, backup/restore drill, atau acceptance yang belum dilakukan.

## 11. Otoritas dokumen dan indeks 34 file

### Root — 6 file
1. [README.md](README.md) — pintu masuk dan ringkasan status.
2. [Master_Dokumen_Utama.md](Master_Dokumen_Utama.md) — dokumen induk dan aturan.
3. [Catatan_Progres.md](Catatan_Progres.md) — jurnal pekerjaan faktual.
4. [tahapan.md](tahapan.md) — roadmap dan status tahapan.
5. [DAFTAR_ISTILAH.md](DAFTAR_ISTILAH.md) — glosarium.
6. [CHANGELOG.md](CHANGELOG.md) — riwayat perubahan dokumentasi.

### Specifications — 12 file
1. [01 Product Overview](specifications/01-PRODUCT-OVERVIEW.md)
2. [02 Functional Requirements](specifications/02-FUNCTIONAL-REQUIREMENTS.md)
3. [03 UI/UX Guidelines](specifications/03-UI-UX-GUIDELINES.md)
4. [04 Layout Specification](specifications/04-LAYOUT-SPECIFICATION.md)
5. [05 Design System](specifications/05-DESIGN-SYSTEM.md)
6. [06 Workflow Specification](specifications/06-WORKFLOW-SPECIFICATION.md)
7. [07 Role & Permission Matrix](specifications/07-ROLE-PERMISSION-MATRIX.md)
8. [08 Dependency Register](specifications/08-DEPENDENCY-REGISTER.md)
9. [09 Technical Standards](specifications/09-TECHNICAL-STANDARDS.md)
10. [10 Data & Content Rules](specifications/10-DATA-AND-CONTENT-RULES.md)
11. [11 Responsive Specification](specifications/11-RESPONSIVE-SPECIFICATION.md)
12. [12 Acceptance Criteria](specifications/12-ACCEPTANCE-CRITERIA.md)

### Decisions — 3 file
1. [Architecture Decisions](decisions/ARCHITECTURE-DECISIONS.md)
2. [Technology Decisions](decisions/TECHNOLOGY-DECISIONS.md)
3. [Decision Changelog](decisions/CHANGELOG-DECISIONS.md)

### Diagrams — 10 file
1. [01 System Context](diagrams/01-SYSTEM-CONTEXT.md)
2. [02 System Architecture](diagrams/02-SYSTEM-ARCHITECTURE.md)
3. [03 Module & Component](diagrams/03-MODULE-COMPONENT.md)
4. [04 Entity Relationship](diagrams/04-ENTITY-RELATIONSHIP.md)
5. [05 Information Architecture](diagrams/05-INFORMATION-ARCHITECTURE.md)
6. [06 Activity / Workflow](diagrams/06-ACTIVITY-WORKFLOW.md)
7. [07 Sequence Diagrams](diagrams/07-SEQUENCE-DIAGRAM.md)
8. [08 State Lifecycle](diagrams/08-STATE-LIFECYCLE.md)
9. [09 Deployment & Infrastructure](diagrams/09-DEPLOYMENT-INFRASTRUCTURE.md)
10. [10 Security & Access Control](diagrams/10-SECURITY-ACCESS-CONTROL.md)

### Testing — 2 file
1. [Test Strategy](testing/TEST-STRATEGY.md)
2. [Test Case Register](testing/TEST-CASE-REGISTER.md)

### References — 1 file
1. [Reference Inventory](references/REFERENCE-INVENTORY.md)

**Total: 6 + 12 + 3 + 10 + 2 + 1 = 34 file.** Jika file ditambah/dipindah, update indeks ini dan Reference Inventory dalam commit yang sama.

## 12. Tahapan dan kriteria kesiapan implementasi

- **Tahap 1 — Inventarisasi sumber:** selesai untuk keluaran inventaris; batas bukti sumber dicatat.
- **Tahap 2 — Produk dan kebutuhan:** baseline produk, FR, role/permission, data rules, acceptance tersedia; requirement masih memerlukan approval formal bila belum disetujui.
- **Tahap 3 — Sistem dan arsitektur:** delapan keluaran tersedia; rekomendasi stack/arsitektur tetap berlabel rekomendasi.
- **Tahap 4 — UI/UX dan workflow:** sembilan keluaran baseline desain tersedia; bukan bukti usability test.
- **Tahap 5 — Infrastruktur, keamanan, pengujian:** empat keluaran rancangan tersedia; test case Not Ready.
- **Tahap 6 — Integrasi dan finalisasi dokumentasi:** Master, indeks, glossary, Reference Inventory, dan validasi silang 34 file diselesaikan dalam unit ini.
- **Tahap 7 — Implementasi aplikasi:** scaffold, migration, auth/permission, editor, storage, renderer, modul, automated tests, security checks, release rehearsal, dan acceptance.

Implementasi dapat dimulai setelah pemilik mengonfirmasi rekomendasi teknis yang menjadi keputusan fondasi, khususnya backend/database/build, serta jalur lisensi CKEditor 5. Keputusan produk yang sudah disetujui tidak perlu ditanyakan ulang.

## 13. Aturan kerja AI dan perubahan

AI wajib:
1. Membaca Master, tahapan, progres, dan dokumen relevan sebelum bertindak.
2. Memeriksa kondisi repository aktual sebelum menulis.
3. Mengerjakan keluaran konkret; audit harus menghasilkan perbaikan/artefak yang diminta.
4. Tidak meminta ulang keputusan yang telah disetujui.
5. Tidak mengubah scope tanpa alasan dan persetujuan.
6. Tidak mengklaim commit, test, deployment, atau audit tanpa bukti.
7. Memisahkan fakta, keputusan, requirement, analisis, proposal, dan isu terbuka.
8. Menjaga file pengguna dan histori; tidak melakukan force push atau penghapusan destruktif.
9. Memperbarui changelog dan catatan progres setelah unit kerja.
10. Melaporkan hasil ringkas, file yang berubah, commit, validasi, dan keterbatasan.

Perubahan requirement memperbarui FR, AC, data rules, diagram, test, glossary, dan Master sesuai dampak. Perubahan keputusan memperbarui ADR/TDR dan Decision Changelog. Jangan menduplikasi sumber kebenaran; dokumen lain menautkan dokumen pemilik konsep.

## 14. Definition of Done dokumentasi

Satu unit dokumentasi selesai bila:
- keluaran sesuai permintaan;
- file indeks dan link internal valid;
- status dan keputusan tidak saling bertentangan;
- diagram konsisten dengan spesifikasi dan ERD;
- istilah konsisten dengan glosarium;
- test case dapat ditelusuri ke FR/AC/threat;
- jumlah dan struktur file terverifikasi;
- changelog/progres mencatat perubahan aktual;
- batas yang belum disetujui/diuji tetap dinyatakan jelas.

**Status akhir Tahap 6:** paket dokumentasi 34 file adalah baseline terpadu untuk pedoman implementasi. Status ini tidak berarti aplikasi telah dibangun, seluruh teknologi telah disetujui, atau test runtime telah lulus.
