# Changelog Keputusan CMS LT

Catat perubahan status keputusan. Dokumen ini tidak menggantikan isi ADR/TDR. Baris historis dipertahankan; koreksi ditambahkan sebagai catatan rekonsiliasi dan bukan persetujuan produk baru.

| Tanggal | ID keputusan | Perubahan | Alasan | Persetujuan |
|---|---|---|---|---|
| 22-12-2026 | ADR-001, ADR-004, ADR-005, ADR-006 | Accepted | Turunan langsung keputusan produk dan arah domain yang telah disetujui | Pemilik proyek |
| 22-12-2026 | TDR-001–TDR-003 | Accepted as direction/candidate mapping | Arah Editor.js + CKEditor 5, SortableJS, dan mapping dependency 14 Objek telah disetujui; versi/lisensi tetap perlu verifikasi | Pemilik proyek untuk arah produk |
| 22-12-2026 | ADR-002, ADR-003, ADR-007–ADR-015 | Proposed baseline | Modular monolith, satu backend, registry Object, adapter, transaksi/audit, protected preview, SSR, storage adapter, single-role V1 | Rekomendasi rancangan; menunggu pemilik |
| 22-12-2026 | ADR-016 | Aturan proyek | Tidak ada konten dummy pada production; fixture sintetis hanya untuk database test terisolasi | Aturan proyek yang wajib dipatuhi |
| 22-12-2026 | ADR-017–ADR-021 | Accepted | Target Navigation Page/internal/external; Object Draft/Aktif/Nonaktif; preview Draft tersimpan; Trash/restore/purge; SEO V1 otomatis dengan OG image manual | Disetujui pemilik proyek |
| 22-12-2026 | TDR-004–TDR-008, TDR-010–TDR-011 | Recommended baseline | CI4 4.7.7, PHP 8.2 compatibility floor lokal, MySQL 8.4 LTS, Vite 8.x, SSR, local persistent storage, single-role V1, Object Registry | Rekomendasi teknis; menunggu evaluasi saat scaffold |
| 22-12-2026 | TDR-009 | Accepted operational constraint | Target control panel cPanel 138.0.46; Apache/LiteSpeed mengikuti konfigurasi hosting yang dikelola pemilik | Ditetapkan pemilik proyek |
| 22-12-2026 | DEP-001–DEP-027 | Baseline version/license review | Versi awal dan license gates dicatat; CKEditor 5 dual-license wajib diputuskan sebelum produksi | Verifikasi registry/lockfile lanjutan saat scaffold |
| 22-12-2026 | TDR-004 / DEP-024 | Runtime support review | PHP 8.2 adalah compatibility floor lokal, tetapi security support upstream berakhir 31-12-2026. PHPUnit 11.5.x kompatibel PHP 8.2 namun hanya Life Support; target upgrade PHP 8.4.1+/PHPUnit 13.5.x. | Rekomendasi teknis; bukan perubahan batas lokal yang ditetapkan pemilik |
| 22-12-2026 | TDR-012–TDR-014 | Accepted | SEO V1 otomatis, Trash/restore/purge, dan Navigation target model | Disetujui pemilik proyek |

## Catatan status

- Rekomendasi teknis tetap berstatus rekomendasi sampai pemilik menyetujuinya secara eksplisit.
- Target control panel cPanel 138.0.46 adalah keputusan pemilik; Apache/LiteSpeed mengikuti konfigurasi hosting. Paket PHP/MySQL dan extension aktual dikelola dan diverifikasi pemilik/provider.
- CKEditor 5 license model, lisensi dependency transitive, dan security advisories harus diperiksa saat dependency dikunci.
- Tidak ada baris changelog ini yang menyatakan package sudah terpasang atau implementasi telah diuji.

