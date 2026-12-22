# Changelog CMS LT

Catatan perubahan dokumentasi CMS LT. Perubahan kode aplikasi, deployment, dan test runtime harus dicatat terpisah pada riwayat implementasi.

## 2026-12-22 — Tahap 6: Integrasi dan finalisasi dokumentasi
- Melengkapi Master Dokumen Utama versi 1.0.0-draft sebagai indeks normatif, kontrak dokumentasi, baseline produk/teknis, arsitektur, keamanan, pengujian, dan Definition of Done.
- Menyelaraskan README dan roadmap agar status Tahap 1–6 dan rencana Tahap 7 tidak saling tumpang tindih.
- Memutakhirkan Daftar Istilah agar definisi Page, Navigation, Page Block, Object Type/Instance/Item/Placement, role, permission, security, dan testing konsisten.
- Memutakhirkan Reference Inventory untuk menautkan paket 34 file serta membedakan fakta sumber, keputusan pemilik, rekomendasi, dan hal yang belum diverifikasi.
- Merevisi Product Overview: baseline CI4/PHP 8.2, MySQL 8.4 LTS, Vite 8.x, SSR, Storage Adapter, dan cPanel ditulis sebagai rekomendasi/batas operasional yang statusnya jelas; tidak lagi menyatakan semua teknologi belum memiliki baseline.
- Memperjelas Role & Permission Matrix: dua role internal adalah keputusan disetujui; RBAC adalah rekomendasi implementasi.
- Mengoreksi baseline test runner: PHPUnit 11.5.x kompatibel PHP 8.2 tetapi hanya Life Support; target toolchain jangka lanjut PHP 8.4.1+ dengan PHPUnit 13.5.x.
- Mengoreksi Decision Changelog dan TDR agar target hosting adalah cPanel 138.0.46, PHP 8.2 compatibility floor lokal, dan production PHP 8.4.1+ direkomendasikan.
- Menyelaraskan NFR kompatibilitas dan AC responsivitas dengan PHP 8.2 serta viewport test matrix.
- Memperbaiki Security trust-boundary diagram agar public read tidak melewati autentikasi CMS, sementara protected preview tetap melalui authorization.
- Melakukan validasi silang spesifikasi, ADR/TDR, diagram, acceptance, security threat, dan test register; mempertahankan status rekomendasi serta batas bukti.
- Merekonsiliasi keputusan pemilik tambahan: Menu/Submenu target Page/internal/external URL; Object lifecycle Draft/Aktif/Nonaktif; preview hanya Draft tersimpan; Trash/restore/purge; SEO V1 otomatis dengan OG image manual.
- Menambahkan requirement, acceptance, ERD, lifecycle, workflow, UI layout, SEO metadata, Trash, audit transaction, cache invalidation outbox, dan test coverage.
- Tidak mengubah source aplikasi, database, package runtime, atau deployment; tidak mengklaim test aplikasi/security runtime telah dijalankan.

## 2026-12-22 — Tahap 5: Infrastruktur, keamanan, dan pengujian
- Menyusun Deployment & Infrastructure untuk target cPanel 138.0.46 Apache/LiteSpeed, PHP 8.2, pemisahan webroot/environment, build artifact, migration, rollback, backup/restore, monitoring, dan go-live.
- Menyusun Security & Access Control dengan trust boundary, dua role, authentication/session, authorization, content security, upload, SSRF, audit, dan threat register.
- Menyusun Test Strategy berbasis risiko, lapisan pengujian, environment isolation, fixture, quality gates, regression, browser/viewport, evidence, dan definition of test complete.
- Memperbarui Test Case Register menjadi 75 skenario terhubung FR/AC/threat untuk alur inti, security, deployment, responsive, dan accessibility.
- Seluruh test case berstatus Not Ready; tidak ada klaim implementasi, deployment, audit runtime, backup/restore, atau test aplikasi telah dijalankan.

## 2026-12-22 — Tahap 4: Perancangan UI/UX dan alur kerja
- Menyusun UI/UX Guidelines untuk shell management, Page Manager, Page Editor, Navigation, Object Library, Media, Settings, public site, feedback states, keyboard, dan accessibility.
- Menetapkan layout inventory 16 layar termasuk management, editor, admin, public page, dan error states.
- Menyusun Design System baseline: semantic color, typography, spacing, radius, elevation, breakpoint, component states, icon, motion, dan governance. Nilai visual masih usulan netral; bukan identitas brand final.
- Menyusun Responsive Specification untuk management desktop-first, public mobile-first, dan perilaku tiap modul.
- Mendefinisikan 15 workflow inti termasuk jalur sukses/gagal, validasi, permission, transaksi, dan feedback.
- Menyusun Information Architecture untuk sitemap management, katalog 14 Object, public navigation, dan user journeys.
- Menambahkan activity, sequence, dan state lifecycle diagrams.
- Tidak mengubah source aplikasi atau menjalankan usability/browser test karena aplikasi CMS LT belum tersedia.

## 2026-12-22 — Penyesuaian runtime dan deployment CMS LT
- Menetapkan PHP 8.2 sebagai compatibility floor lokal karena lingkungan XAMPP 3.3.0; PHP 8.2 security support berakhir 31 Desember 2026.
- Menyesuaikan target deployment ke cPanel 138.0.46; tidak mensyaratkan VPS, Nginx, root access, atau PHP-FPM khusus.
- Menetapkan Vite/Node hanya pada tahap build; hasil asset diunggah ke hosting.
- Menambahkan ketentuan source, .env, vendor, dan storage privat berada di luar public_html bila custom document root tidak tersedia.
- Tidak mengubah aplikasi atau menjalankan runtime test.

## 2026-12-22 — Tahap 3: Perancangan sistem dan arsitektur
- Menyusun Technical Standards, Dependency Register, Architecture Decisions, Technology Decisions, System Context, System Architecture, Module & Component, dan ERD.
- Memisahkan keputusan produk yang disetujui dari rekomendasi arsitektur/teknologi.
- Tidak mengubah source aplikasi, database, dependency, atau runtime.

## 2026-12-22 — Tahap 2: Perumusan produk dan kebutuhan
- Menyusun Product Overview, Functional Requirements, Role & Permission Matrix, Data & Content Rules, dan Acceptance Criteria.
- Mencatat keputusan single-site, dua role internal, direct publish/delete, dan workflow Draft/Terbit tanpa approval berjenjang.

## 2026-12-22 — Tahap 1: Inventarisasi sumber
- Memulihkan struktur dokumentasi CMS LT dan menyusun Reference Inventory.
- Memisahkan sumber percakapan, catatan diskusi, bukti repository CMS lama, fakta teknis, dan isu terbuka.

## 2026-12-22 — Rekonsiliasi keputusan pemilik setelah audit ulang
- Mencatat keputusan cPanel 138.0.46 sebagai target control panel.
- Menu dan Submenu dapat menargetkan Page, internal URL, external URL; Menu parent boleh tanpa target.
- Object lifecycle disetujui Draft → Aktif → Nonaktif.
- Preview Page hanya menampilkan Draft tersimpan; perubahan lokal harus disimpan atau preview dibatalkan.
- Delete menggunakan Trash, restore, dan permanent purge.
- SEO V1 disetujui: SEO Title/Meta Description otomatis dengan override, slug auto saat create dan editable, canonical/robots otomatis, Open Graph Title/Description inherited, OG Image manual, X Card mengikuti OG.
- Menambah FR-076/077, FR-080–086, FR-090–095, NFR-011–013; acceptance AC-060–067 dan AC-NFR-008–010; test register bertambah menjadi 75 test case.
- Menyelaraskan ERD, lifecycle, workflow, sequence, security, layout, UI/UX, glossary, Master, README, roadmap, dan Reference Inventory.
- Mengoreksi dukungan toolchain: PHPUnit 11.5.x hanya Life Support untuk PHP 8.2; PHP 8.2 berakhir security support 31 Desember 2026; PHP 8.4.1+/PHPUnit 13.5.x adalah jalur upgrade jangka lanjut.
