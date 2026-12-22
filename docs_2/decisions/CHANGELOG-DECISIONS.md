# Changelog Keputusan CMS LT

Catat perubahan status keputusan. Dokumen ini tidak menggantikan isi ADR/TDR. Baris historis dipertahankan; koreksi ditambahkan sebagai catatan rekonsiliasi dan bukan persetujuan produk baru.

| Tanggal | ID keputusan | Perubahan | Alasan | Persetujuan |
|---|---|---|---|---|
| 22-12-2026 | ADR-001, ADR-004, ADR-005, ADR-006 | Accepted | Turunan langsung keputusan produk dan arah domain yang telah disetujui | Pemilik proyek |
| 22-12-2026 | ADR-002, ADR-003, ADR-007–ADR-011 | Proposed | Rekomendasi arsitektur Tahap 3, belum disetujui sebagai implementasi | Menunggu pemilik |
| 22-12-2026 | TDR-001–TDR-003 | Accepted as direction/candidate mapping | Arah Editor.js + CKEditor 5, SortableJS, dan mapping dependency 14 Objek telah disetujui; versi/lisensi tetap perlu verifikasi | Pemilik proyek untuk arah produk |
| 22-12-2026 | ADR-002, ADR-003, ADR-007–ADR-016 | Proposed baseline | Modular monolith, satu backend, registry Object, adapter, transaksi/audit, protected preview, SSR, storage adapter, single-role V1, no dummy production content | Rekomendasi rancangan; menunggu pemilik |
| 22-12-2026 | TDR-004–TDR-011 | Recommended baseline | CI4 4.7.7/PHP 8.2, MySQL 8.4 LTS, Vite 8.x, SSR, local persistent storage, cPanel Apache/LiteSpeed, single-role V1, Object Registry | Rekomendasi rancangan; bukan persetujuan eksplisit pemilik |
| 22-12-2026 | DEP-001–DEP-027 | Baseline version/license review | Versi awal dan license gates dicatat; CKEditor 5 dual-license wajib diputuskan sebelum produksi | Verifikasi registry/lockfile lanjutan saat scaffold |
| 22-12-2026 | TDR-004–TDR-011 / DEP-024 | Reconciled for Stage 6 | Baseline dirapikan menjadi PHP 8.2 (bukan PHP 8.4), cPanel Apache/LiteSpeed (bukan asumsi Linux VPS/Nginx/PHP-FPM), dan PHPUnit 10.5.x yang kompatibel dengan PHP 8.2. | Koreksi konsistensi dokumentasi; bukan perubahan keputusan produk |

## Catatan status

- Rekomendasi teknis tetap berstatus rekomendasi sampai pemilik menyetujuinya secara eksplisit.
- Target hosting cPanel/Apache/LiteSpeed dan PHP 8.2 adalah batas operasional yang diberikan pemilik; konfigurasi/provider aktual belum diperiksa.
- CKEditor 5 license model, lisensi dependency transitive, dan security advisories harus diperiksa saat dependency dikunci.
- Tidak ada baris changelog ini yang menyatakan package sudah terpasang atau implementasi telah diuji.
