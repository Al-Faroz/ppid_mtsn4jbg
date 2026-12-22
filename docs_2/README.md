# Dokumentasi CMS LT (LematTeles)

Dokumentasi produk, kebutuhan, rancangan, keputusan, dan pengujian CMS LT. Proyek ini terpisah dari CMS PPID.

## Status
- Tahap 1: inventaris sumber selesai.
- Tahap 2: baseline produk/kebutuhan tersedia.
- Tahap 3: delapan keluaran rancangan teknis tersedia dan telah diselaraskan dengan PHP 8.2 lokal serta deployment cPanel.
- Tahap 4: sembilan keluaran pedoman UI/UX, layout, design system, responsif, workflow, IA, activity, sequence, dan lifecycle telah disusun sebagai baseline desain V1.
- Tahap 5: empat keluaran rancangan operasional, security/access control, test strategy, dan test case register tersedia.
- Belum ada implementasi aplikasi CMS LT yang diklaim.

## Hasil Tahap 3
1. [Technical Standards](specifications/09-TECHNICAL-STANDARDS.md)
2. [Dependency Register](specifications/08-DEPENDENCY-REGISTER.md)
3. [Architecture Decisions](decisions/ARCHITECTURE-DECISIONS.md)
4. [Technology Decisions](decisions/TECHNOLOGY-DECISIONS.md)
5. [System Context](diagrams/01-SYSTEM-CONTEXT.md)
6. [System Architecture](diagrams/02-SYSTEM-ARCHITECTURE.md)
7. [Module & Component](diagrams/03-MODULE-COMPONENT.md)
8. [ERD](diagrams/04-ENTITY-RELATIONSHIP.md)

## Hasil Tahap 4
1. [UI/UX Guidelines](specifications/03-UI-UX-GUIDELINES.md)
2. [Layout Specification](specifications/04-LAYOUT-SPECIFICATION.md)
3. [Design System](specifications/05-DESIGN-SYSTEM.md)
4. [Workflow Specification](specifications/06-WORKFLOW-SPECIFICATION.md)
5. [Responsive Specification](specifications/11-RESPONSIVE-SPECIFICATION.md)
6. [Information Architecture](diagrams/05-INFORMATION-ARCHITECTURE.md)
7. [Activity / Workflow Diagrams](diagrams/06-ACTIVITY-WORKFLOW.md)
8. [Sequence Diagrams](diagrams/07-SEQUENCE-DIAGRAM.md)
9. [State Lifecycle](diagrams/08-STATE-LIFECYCLE.md)

## Baseline teknis
CodeIgniter 4.7.7 dengan kompatibilitas PHP 8.2 (XAMPP 3.3.0 lokal); MySQL 8.4 LTS sebagai baseline rancangan; Vite 8.x; server-side rendering; local persistent media storage via adapter; deployment cPanel (Apache/LiteSpeed). Hosting dikelola user.

## Keputusan produk yang telah disetujui
- Single-site.
- Dua role internal: Administrator Sistem dan Pengelola Konten.
- Pengelola Konten dapat publish/unpublish dan delete langsung sesuai permission.
- Workflow Draft/Terbit tanpa approval berjenjang.
- Page Manager terpisah dari Navigation Manager.
- Editor.js + CKEditor 5 untuk Page Editor.
- SortableJS untuk tree/item ordering; Editor.js tetap mengendalikan blok.
- 14 jenis Objek dan mapping dependency sesuai catatan keputusan.

## Prinsip kerja
Jangan mengulang pertanyaan yang sudah dijawab. Jangan mengarang data produksi. Jangan klaim tes/implementasi tanpa bukti. Pertahankan histori dan struktur dokumen.

## Hasil Tahap 5
1. [Deployment & Infrastructure](diagrams/09-DEPLOYMENT-INFRASTRUCTURE.md)
2. [Security & Access Control](diagrams/10-SECURITY-ACCESS-CONTROL.md)
3. [Test Strategy](testing/TEST-STRATEGY.md)
4. [Test Case Register](testing/TEST-CASE-REGISTER.md)

Seluruh skenario test berstatus Not Ready karena aplikasi belum dibangun. Dokumen Tahap 5 adalah rancangan dan gerbang operasional, bukan bukti deployment, audit keamanan, backup/restore, atau test aplikasi telah dijalankan.
