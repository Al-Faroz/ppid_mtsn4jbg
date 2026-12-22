# Dokumentasi CMS LT (LematTeles)

Dokumentasi produk, kebutuhan, rancangan, keputusan, dan pengujian CMS LT. Proyek ini terpisah dari CMS PPID.

## Status
- Tahap 1: inventaris sumber selesai.
- Tahap 2: baseline produk/kebutuhan tersedia.
- Tahap 3: delapan keluaran rancangan teknis telah direvisi menjadi baseline konkret; rekomendasi stack dan ERD fisik V1 telah ditulis.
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

## Rekomendasi stack V1
CodeIgniter 4.7.7 dengan kompatibilitas PHP 8.2 (XAMPP 3.3.0 lokal); MySQL-compatible database; Vite 8.x; server-side rendering; local persistent media storage via adapter; deployment cPanel (Apache/LiteSpeed). Hosting dikelola user. Statusnya rekomendasi rancangan, bukan persetujuan eksplisit atau bukti instalasi.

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
Baca Master, catatan progres, dan sumber terkait sebelum perubahan. Jangan mengulang pertanyaan yang sudah dijawab. Jangan mengarang data produksi. Jangan klaim tes/implementasi tanpa bukti. Pertahankan histori dan struktur dokumen.
