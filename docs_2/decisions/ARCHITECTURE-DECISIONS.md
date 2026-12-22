# Architecture Decisions

**Versi:** 0.3.0-draft — 22 Desember 2026  
Status Accepted hanya untuk keputusan produk/arah domain yang disetujui pemilik. Rancangan teknis lain tetap Proposed.

## ADR-001 — Single-site boundary
- Status: **Accepted**
- Konteks: CMS LT mengelola satu website.
- Keputusan: satu instalasi untuk satu website; tidak ada tenant selector atau tenant_id lintas tabel.
- Konsekuensi: slug unik dalam satu situs; ekspansi multi-site butuh keputusan dan migrasi baru.
- Sumber: keputusan pemilik Tahap 2.

## ADR-002 — Modular monolith
- Status: **Proposed**
- Konteks: Page, Navigation, Page Block, Object, Media, Auth, dan Audit saling terkait; volume dan tim belum diketahui.
- Pilihan: modular monolith, microservices, serverless composition.
- Usulan: satu aplikasi deployable dengan layer presentation, application, domain, infrastructure dan batas modul eksplisit.
- Alasan: transaksi lintas Page/Block/Object lebih sederhana; microservices menambah biaya distribusi dan observability tanpa dasar kebutuhan.
- Risiko: disiplin dependency dan scaling bersama; mitigasi kontrak modul dan ownership data.
- Persetujuan: Menunggu pemilik.

## ADR-003 — Management dan public rendering
- Status: **Proposed**
- Pilihan: aplikasi terpisah, satu aplikasi dengan route/layout boundary, headless API + frontend terpisah.
- Usulan: satu backend melayani management dan public rendering; route, auth, layout, cache, dan policy dipisah. Headless bukan baseline V1.
- Alasan: satu domain model dan preview/public rendering konsisten.
- Persetujuan: Menunggu pemilik.

## ADR-004 — Page dan Navigation terpisah
- Status: **Accepted**
- Keputusan: Page menyimpan metadata/konten; Menu/Submenu menyimpan struktur dan referensi tujuan Page. Menghapus/menonaktifkan node navigasi tidak menghapus Page.
- Sumber: Catatan_siANJING_ke-2.md §13 dan keputusan produk.
- Konsekuensi: Page Manager dan Navigation Manager berbeda.

## ADR-005 — Object Instance reusable dan placement terpisah
- Status: **Accepted**
- Keputusan: Object Type Registry mendefinisikan katalog; Object Instance menyimpan konfigurasi; Page Block adalah placement/referensi pada Page. Melepas placement tidak menghapus instance.
- Sumber: Catatan_siANJING_ke-2.md §15 dan Data & Content Rules.

## ADR-006 — Draft dan Terbit tanpa approval berjenjang
- Status: **Accepted**
- Keputusan: lifecycle publikasi baseline Draft/Terbit; Pengelola Konten yang berhak dapat publish/unpublish langsung; tidak ada Reviewer/Publisher/approval queue.
- Sumber: keputusan pemilik Tahap 2.

## ADR-007 — Registry Objek dan payload fleksibel terkontrol
- Status: **Proposed**
- Pilihan: tabel khusus per jenis, satu JSON blob tanpa validasi, registry + config/item terstruktur.
- Usulan: registry Object Type; Object Instance dengan konfigurasi JSON tervalidasi per jenis; Object Item untuk koleksi; relasi inti tetap relational/FK.
- Alasan: menghindari schema explosion tanpa menghilangkan constraint inti.
- Risiko: schema versioning dan query JSON; mitigasi validator per jenis, config_version, indeks sesuai kebutuhan nyata.
- Persetujuan: Menunggu pemilik.

## ADR-008 — Provider adapter
- Status: **Proposed**
- Keputusan usulan: Drive, YouTube, dan Storage diakses melalui adapter infrastructure; domain memakai kontrak internal dan error mapping.
- Risiko: perlu kontrak dan pengujian provider; secret/quota dikelola adapter.
- Persetujuan: Menunggu pemilik.

## ADR-009 — Transaksi operasi kritis
- Status: **Proposed**
- Usulan: save layout, create-from-page, reorder, publish, delete/reuse dan audit terkait memakai transaksi konsisten; audit ditulis dalam transaksi yang sama bila diwajibkan.
- Risiko: lock contention; transaksi pendek dan lock order konsisten.
- Persetujuan: Menunggu pemilik.

## ADR-010 — Preview tidak memublikasikan
- Status: **Proposed**
- Usulan: preview draft memakai renderer yang sama dalam mode terproteksi; tidak mengubah status Page atau cache publik.
- Token preview, expiry, revocation, dan session model TBD.
- Persetujuan: Menunggu pemilik.

## ADR-011 — Media storage abstraction
- Status: **Proposed**
- Usulan: Media Asset menyimpan metadata/storage key; Storage Adapter dapat memakai local atau object storage. Public/private delivery dipisah.
- Persetujuan: Menunggu pemilik.

## Aturan perubahan
ADR Accepted tidak diubah diam-diam. Revisi membuat ADR pengganti dan menandai keputusan lama Superseded. ADR Proposed bukan instruksi implementasi final.
