# Changelog CMS LT

## 2026-12-22 — Rekonsiliasi dan penyelesaian rancangan Tahap 3
- Mengganti daftar TBD yang terlalu umum dengan baseline teknis konkret: CI4 4.7.7/PHP 8.4, MySQL 8.4 LTS, Vite 8.x, SSR, filesystem persisten melalui Storage Adapter, Linux VPS + Nginx/PHP-FPM.
- Memisahkan keputusan produk yang telah disetujui dari rekomendasi stack yang masih menunggu persetujuan pemilik.
- Melengkapi ADR modular monolith, satu backend, registry Objek, provider adapter, transaksi atomik, preview terproteksi, storage abstraction, rendering server-side, dan lifecycle.
- Memperbarui Dependency Register dengan versi baseline, lisensi/ketentuan, dan license gates.
- Memperbarui System Context, System Architecture, Module & Component, dan ERD.
- ERD kini memuat tabel fisik V1, PK/FK, indeks, constraint, dan relasi media langsung.
- Tidak mengubah source aplikasi, database, dependency, atau runtime. Tidak mengklaim migration/PoC/test telah dijalankan.
