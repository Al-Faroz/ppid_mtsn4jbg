# Dokumentasi CMS LT (LematTeles)

Paket dokumentasi produk, requirement, keputusan, arsitektur, UI/UX, keamanan, operasional, dan pengujian CMS LT. Proyek ini terpisah dari CMS PPID.

## Status paket

- **Tahap 1 — Inventarisasi sumber:** selesai untuk keluaran inventaris.
- **Tahap 2 — Produk dan kebutuhan:** baseline Product Overview, Functional Requirements, Role & Permission Matrix, Data & Content Rules, Acceptance Criteria tersedia.
- **Tahap 3 — Sistem dan arsitektur:** delapan keluaran tersedia.
- **Tahap 4 — UI/UX dan workflow:** sembilan keluaran baseline desain tersedia.
- **Tahap 5 — Infrastruktur, keamanan, pengujian:** empat keluaran rancangan tersedia.
- **Tahap 6 — Integrasi dan finalisasi dokumentasi:** Master, indeks, glossary, Reference Inventory, validasi silang 34 file, dan rekonsiliasi keputusan pemilik tambahan diselesaikan.
- **Tahap 7 — Implementasi aplikasi:** belum dimulai.

## Mulai dari sini

1. [Master Dokumen Utama](Master_Dokumen_Utama.md) — otoritas, baseline, status keputusan, indeks 34 file, dan Definition of Done.
2. [Tahapan](tahapan.md) — urutan kerja dan status tahap.
3. [Daftar Istilah](DAFTAR_ISTILAH.md) — definisi istilah baku.
4. [Reference Inventory](references/REFERENCE-INVENTORY.md) — sumber, snapshot, batas bukti, dan traceability.
5. [Catatan Progres](Catatan_Progres.md) dan [Changelog](CHANGELOG.md) — histori faktual.

## Hasil Tahap 2 — Produk dan kebutuhan

- [Product Overview](specifications/01-PRODUCT-OVERVIEW.md)
- [Functional Requirements](specifications/02-FUNCTIONAL-REQUIREMENTS.md)
- [Role & Permission Matrix](specifications/07-ROLE-PERMISSION-MATRIX.md)
- [Data & Content Rules](specifications/10-DATA-AND-CONTENT-RULES.md)
- [Acceptance Criteria](specifications/12-ACCEPTANCE-CRITERIA.md)

## Hasil Tahap 3 — Sistem dan arsitektur

- [Technical Standards](specifications/09-TECHNICAL-STANDARDS.md)
- [Dependency Register](specifications/08-DEPENDENCY-REGISTER.md)
- [Architecture Decisions](decisions/ARCHITECTURE-DECISIONS.md)
- [Technology Decisions](decisions/TECHNOLOGY-DECISIONS.md)
- [System Context](diagrams/01-SYSTEM-CONTEXT.md)
- [System Architecture](diagrams/02-SYSTEM-ARCHITECTURE.md)
- [Module & Component](diagrams/03-MODULE-COMPONENT.md)
- [ERD](diagrams/04-ENTITY-RELATIONSHIP.md)

## Hasil Tahap 4 — UI/UX dan workflow

- [UI/UX Guidelines](specifications/03-UI-UX-GUIDELINES.md)
- [Layout Specification](specifications/04-LAYOUT-SPECIFICATION.md)
- [Design System](specifications/05-DESIGN-SYSTEM.md)
- [Workflow Specification](specifications/06-WORKFLOW-SPECIFICATION.md)
- [Responsive Specification](specifications/11-RESPONSIVE-SPECIFICATION.md)
- [Information Architecture](diagrams/05-INFORMATION-ARCHITECTURE.md)
- [Activity / Workflow Diagrams](diagrams/06-ACTIVITY-WORKFLOW.md)
- [Sequence Diagrams](diagrams/07-SEQUENCE-DIAGRAM.md)
- [State Lifecycle](diagrams/08-STATE-LIFECYCLE.md)

## Hasil Tahap 5 — Operasional, keamanan, dan pengujian

- [Deployment & Infrastructure](diagrams/09-DEPLOYMENT-INFRASTRUCTURE.md)
- [Security & Access Control](diagrams/10-SECURITY-ACCESS-CONTROL.md)
- [Test Strategy](testing/TEST-STRATEGY.md)
- [Test Case Register](testing/TEST-CASE-REGISTER.md)

## Baseline produk yang disetujui

- Single-site.
- Dua role internal: Administrator Sistem dan Pengelola Konten; Pengunjung Publik adalah aktor publik, bukan role CMS.
- Pengelola Konten dapat publish/unpublish dan delete langsung sesuai permission, validasi, integritas relasi, dan audit.
- Workflow Draft/Terbit tanpa approval berjenjang.
- Menu dan Submenu mendukung target Page, internal URL, external URL; Menu parent boleh tanpa target.
- Object lifecycle Draft → Aktif → Nonaktif.
- Preview hanya menampilkan Draft tersimpan.
- Delete melalui Trash → Restore/Permanent Purge.
- SEO V1 otomatis untuk Title, Description, Canonical, Robots, OG Title/Description, dan X Card; OG Image dipilih manual.
- Page Manager terpisah dari Navigation Manager.
- Editor.js + CKEditor 5 sebagai arah editor; SortableJS untuk Navigation/item ordering.
- Katalog 14 jenis Object.
- Object Instance reusable terpisah dari Page placement.
- Tidak ada konten dummy pada production; gunakan data resmi atau empty state jujur.

## Baseline teknis rekomendasi

CodeIgniter 4.7.7, PHP 8.2 compatibility floor (XAMPP lokal), PHP 8.4.1+ production direkomendasikan, MySQL 8.4 LTS, Vite 8.x, server-side rendering, local persistent media storage via Storage Adapter, deployment cPanel 138.0.46 Apache/LiteSpeed. Status backend/database/build/storage adalah rekomendasi TDR, bukan persetujuan eksplisit pemilik; lihat Technology Decisions. CKEditor 5 license gate harus diselesaikan sebelum distribusi/produksi. PHP 8.2 upstream security support berakhir 31 Desember 2026. PHPUnit 11.5.x hanya Life Support untuk PHP 8.2; target toolchain jangka lanjut adalah PHP 8.4.1+ dengan PHPUnit 13.5.x. cPanel 138.0.46 tidak menjamin versi PHP/MySQL yang dipasang provider.

## Batas status

Seluruh 75 test case berstatus Not Ready sampai source aplikasi dan environment tersedia. Dokumen ini adalah pedoman implementasi, bukan bukti implementasi, deployment, audit keamanan runtime, backup/restore drill, atau test aplikasi telah dilakukan.

Repository PPID adalah tempat sementara dokumentasi dan sumber referensi. Jangan menganggap kode/schema/role PPID sebagai CMS LT. Struktur saat ini terdiri dari 34 file; perubahan jumlah/struktur harus memperbarui Master dan Reference Inventory.
