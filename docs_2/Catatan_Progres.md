# Catatan Progres CMS LT

## 2026-12-22 — Audit ulang dan rekonsiliasi keputusan pemilik

### Keputusan pemilik yang baru dicatat
1. Target hosting: cPanel 138.0.46; Apache/LiteSpeed sesuai konfigurasi hosting yang dikelola pemilik.
2. Menu dan Submenu dapat menargetkan Page, internal URL, dan external URL; Menu parent boleh tanpa target.
3. Object lifecycle: Draft → Aktif → Nonaktif.
4. Preview Page hanya menampilkan Draft yang sudah tersimpan; perubahan lokal harus disimpan atau preview dibatalkan.
5. SEO V1 disetujui: SEO Title otomatis dari judul Page dengan override; Meta Description otomatis dari Summary lalu excerpt teks bersih dengan override; slug otomatis saat create dan editable; canonical/robots otomatis; OG Title/Description mengikuti SEO metadata; OG Image dipilih manual; X Card mengikuti Open Graph.
6. Delete menggunakan Trash, restore, dan permanent purge.

### Pekerjaan koreksi
1. Menambahkan ADR-017 sampai ADR-021 untuk keputusan Navigation target, Object lifecycle, saved preview, Trash, dan SEO V1.
2. Menambahkan FR-076/077 untuk publish/unpublish langsung; FR-080–086 untuk SEO; FR-090–095 untuk Trash, restore/purge, dan prasyarat unpublish Page Terbit.
3. Menambahkan acceptance AC-060–067 serta AC-NFR-008–010 untuk SEO, navigation target, Object lifecycle, saved preview, Trash, media, audit atomicity, cache recovery, dan reproducible build.
4. Memperbarui ERD: target fields Menu/Submenu, status Object Draft/Aktif/Nonaktif, SEO fields, soft-delete metadata, dan cache invalidation outbox.
5. Memperbarui lifecycle, activity, sequence, system architecture, deployment, security, IA, workflow, UI/UX, dan layout.
6. Menyelaraskan Role & Permission Matrix: move-to-Trash/restore untuk Pengelola Konten; permanent purge direkomendasikan hanya untuk Administrator Sistem.
7. Menambahkan NFR-011–013 untuk audit atomicity, cache consistency, dan build reproducibility; memperbarui Test Case Register menjadi **75 test case**, memperbaiki referensi yang salah/kurang tepat, dan menambah cakupan keputusan baru.
8. Memperbaiki runtime documentation: PHP 8.2 adalah compatibility floor lokal; PHP 8.4.1+ production direkomendasikan karena PHP 8.2 berakhir security support 31 Desember 2026. PHPUnit 11.5.x kompatibel PHP 8.2 tetapi hanya Life Support; target upgrade PHP 8.4.1+/PHPUnit 13.5.x.
9. Menetapkan target control panel secara eksplisit sebagai cPanel 138.0.46 tanpa mengasumsikan versi PHP/MySQL yang dipasang provider.
10. Memperbaiki Reference Inventory: snapshot tree 417 blob direkonsiliasi menjadi 400 blob di subtree terdaftar, 16 root-level blob, dan 1 blob .github; jumlah sekarang cocok.
11. Memperbarui Master, README, Tahapan, Daftar Istilah, Changelog, Decision Changelog, dan catatan progres ini.

### File yang diperbarui pada unit ini
- Master_Dokumen_Utama.md
- README.md
- Catatan_Progres.md
- tahapan.md
- DAFTAR_ISTILAH.md
- CHANGELOG.md
- references/REFERENCE-INVENTORY.md
- specifications/01-PRODUCT-OVERVIEW.md
- specifications/02-FUNCTIONAL-REQUIREMENTS.md
- specifications/03-UI-UX-GUIDELINES.md
- specifications/04-LAYOUT-SPECIFICATION.md
- specifications/06-WORKFLOW-SPECIFICATION.md
- specifications/07-ROLE-PERMISSION-MATRIX.md
- specifications/08-DEPENDENCY-REGISTER.md
- specifications/09-TECHNICAL-STANDARDS.md
- specifications/10-DATA-AND-CONTENT-RULES.md
- specifications/12-ACCEPTANCE-CRITERIA.md
- decisions/ARCHITECTURE-DECISIONS.md
- decisions/TECHNOLOGY-DECISIONS.md
- decisions/CHANGELOG-DECISIONS.md
- diagrams/02-SYSTEM-ARCHITECTURE.md
- diagrams/04-ENTITY-RELATIONSHIP.md
- diagrams/05-INFORMATION-ARCHITECTURE.md
- diagrams/06-ACTIVITY-WORKFLOW.md
- diagrams/07-SEQUENCE-DIAGRAM.md
- diagrams/08-STATE-LIFECYCLE.md
- diagrams/09-DEPLOYMENT-INFRASTRUCTURE.md
- testing/TEST-STRATEGY.md
- testing/TEST-CASE-REGISTER.md

### Validasi dan batas
- Struktur dokumentasi tetap 34 file.
- Test Case Register saat ini berisi 75 ID unik dan seluruhnya Not Ready.
- Audit static menelusuri ID FR/AC/TH, tautan internal, dan konsistensi keputusan/ERD/lifecycle/sequence.
- Tree snapshot CMS PPID memiliki 417 blob: 400 pada subtree yang tercantum di tabel inventaris, 16 file root-level, dan 1 file .github; jumlah kini direkonsiliasi.
- Tidak ada source aplikasi, schema live, package runtime, atau deployment yang diubah.
- Memeriksa 75 test ID unik, seluruhnya Not Ready; referensi FR/NFR/AC/TH terdefinisi dan tidak ada ID duplikat.
- Tidak menjalankan PHPUnit, CI, parser Mermaid formal, browser/E2E, security scan runtime, license audit final, deployment, atau backup/restore drill.
- PHPUnit 11.5.x adalah pilihan sementara untuk PHP 8.2, bukan toolchain dengan bug-fix support. Upgrade PHP dan test runner tetap menjadi rekomendasi sebelum produksi.
- CKEditor 5 tetap memiliki license gate sebelum distribusi/produksi.

### Status
Rekonsiliasi keputusan pemilik dan koreksi audit dokumentasi telah diterapkan. Tahap 6 tetap dokumentasi; implementasi aplikasi berada pada Tahap 7.

---

## 2026-12-22 — Tahap 5: Infrastruktur, keamanan, dan pengujian

### Target
Menyelesaikan empat keluaran rancangan operasional, keamanan, dan pengujian berdasarkan baseline PHP 8.2, CI4, MySQL, cPanel 138.0.46 Apache/LiteSpeed, dua role internal, dan requirement Tahap 2–4.

### Pekerjaan aktual
1. Membaca Master Dokumen Utama, Technical Standards, Technology Decisions, Architecture Decisions, Role & Permission Matrix, Acceptance Criteria, Workflow Specification, dan dokumen pengujian yang sudah ada.
2. Mengganti kerangka Deployment & Infrastructure dengan diagram deployment, pemisahan environment, webroot boundary, build/release, prosedur cPanel, migration/rollback, backup/restore, monitoring, risiko, dan go-live checklist.
3. Mengganti kerangka Security & Access Control dengan trust boundary diagram, authorization matrix, authentication/session controls, input/output security, upload, SSRF, data protection, audit, threat register, dan security acceptance gates.
4. Mengembangkan Test Strategy menjadi risk-based test approach yang mencakup unit sampai E2E, security, accessibility, responsive, performance, operational test, quality gates, regression, environment, fixture, dan evidence.
5. Mengisi Test Case Register dengan skenario terhubung FR/AC/threat untuk identity, Page, Navigation, Object, Media, Public Site, security, deployment, responsive, dan accessibility.
6. Menyelaraskan Threat IDs dengan referensi Test Case Register.
7. Memperbarui README, tahapan, Master index, dan Changelog.

### File yang diperbarui
- diagrams/09-DEPLOYMENT-INFRASTRUCTURE.md
- diagrams/10-SECURITY-ACCESS-CONTROL.md
- testing/TEST-STRATEGY.md
- testing/TEST-CASE-REGISTER.md
- README.md
- tahapan.md
- CHANGELOG.md
- Master_Dokumen_Utama.md
- Catatan_Progres.md

### Verifikasi dan batas
- Empat dokumen utama Tahap 5 ditulis dan disimpan.
- Test Case Register ditautkan ke FR, AC, dan threat IDs.
- Seluruh test case ditandai Not Ready karena aplikasi belum dibangun.
- Tidak ada source aplikasi, database, package, atau runtime yang diubah.
- Tidak menjalankan deployment, audit security runtime, vulnerability scan aplikasi, backup/restore drill, automated test, browser test, atau performance test.
- RPO 24 jam/RTO 8 jam dan session lifetime adalah usulan awal, bukan kebijakan yang disetujui.

### Status
Empat keluaran dokumentasi Tahap 5 tersedia sebagai rancangan operasional, keamanan, dan pengujian. Status ini bukan bukti implementasi atau acceptance.

---


## 2026-12-22 — Tahap 4: Perancangan UI/UX dan alur kerja

### Target
Menyelesaikan sembilan keluaran pedoman antarmuka, layout, design system, responsive behavior, workflow, IA, activity, sequence, dan state lifecycle berdasarkan requirement Tahap 2 dan arsitektur Tahap 3.

### Pekerjaan aktual
1. Membaca ulang Master, Functional Requirements, Role & Permission Matrix, Data & Content Rules, dan seluruh sembilan file target Tahap 4 sebelum mengganti kerangka.
2. Menyusun UI/UX Guidelines yang mencakup shell management, Page Manager, Page Editor, Navigation Manager, Object Library/Manager, Media Library, Settings, public website, form, table, dialog, feedback, drag-and-drop alternatives, accessibility, dan acceptance.
3. Menyusun Layout Specification dengan 16 layar, struktur management desktop/tablet/mobile, layout editor tiga area, navigation tree, object/media workspace, public layout, serta overlay/scroll behavior.
4. Menyusun Design System baseline dengan semantic color, typography, spacing, radius, elevation, breakpoint, component states, icon, motion, dan governance. Identitas brand final tetap belum diberikan; nilai token dinyatakan sebagai usulan netral.
5. Menyusun Responsive Specification untuk shell dan seluruh modul, termasuk editor, tree, tabel, media, objek publik, zoom, touch, dan keyboard.
6. Menyusun 15 workflow inti: login/logout; create/edit Page; Page Editor save; protected preview; publish/unpublish; Navigation CRUD/reorder; create/place/update Object; detach/delete; media upload/delete; account/role; integration; public read.
7. Menyusun Information Architecture untuk sitemap management, katalog 14 jenis Objek, public website navigation, user journeys, dan cross-links.
8. Menyusun activity diagram untuk create/save Page, publish, reorder Navigation, update reusable Object, delete, dan upload media.
9. Menyusun sequence diagram untuk save editor, publish, update reusable Object, upload media, public page rendering, dan protected preview.
10. Menyusun state lifecycle Page, Navigation, Object Instance, Page Block, Media, Integration, Account, dan cross-state invariants.
11. Memperbarui README, tahapan, Master index, Changelog, dan jurnal progres.

### File yang diperbarui
- specifications/03-UI-UX-GUIDELINES.md
- specifications/04-LAYOUT-SPECIFICATION.md
- specifications/05-DESIGN-SYSTEM.md
- specifications/06-WORKFLOW-SPECIFICATION.md
- specifications/11-RESPONSIVE-SPECIFICATION.md
- diagrams/05-INFORMATION-ARCHITECTURE.md
- diagrams/06-ACTIVITY-WORKFLOW.md
- diagrams/07-SEQUENCE-DIAGRAM.md
- diagrams/08-STATE-LIFECYCLE.md
- README.md
- tahapan.md
- CHANGELOG.md
- Master_Dokumen_Utama.md
- Catatan_Progres.md

### Verifikasi dan batas
- Seluruh sembilan dokumen target telah ditulis dan disimpan.
- Pemeriksaan konsistensi dilakukan terhadap keputusan: single-site, dua role internal, direct publish/delete, Draft/Terbit tanpa approval, pemisahan Page dan Navigation, 14 jenis Objek, dan baseline PHP 8.2/cPanel.
- Mermaid diagram adalah rancangan; belum diuji terhadap runtime atau implementasi.
- Tidak ada source aplikasi, database, package, atau runtime yang diubah.
- Tidak menjalankan browser test, usability test, accessibility audit, atau user acceptance karena aplikasi CMS LT belum tersedia.
- Palet dan tipografi belum menjadi identitas brand final; token dicatat sebagai usulan untuk prototyping.

### Status
Sembilan keluaran dokumentasi Tahap 4 tersedia sebagai baseline desain V1. Status ini adalah penyelesaian dokumentasi rancangan, bukan implementasi atau acceptance visual oleh pemilik.

---

