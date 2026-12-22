# Tahapan Pengerjaan CMS LT

## Tahap 1 — Inventarisasi sumber
**Status:** Selesai untuk keluaran inventaris.
- Pemulihan 34 dokumen.
- Inventaris catatan diskusi, repository referensi, schema, dependency, dan batas bukti.
- Tidak mengklaim seluruh source repository telah dibaca.

## Tahap 2 — Perumusan produk dan kebutuhan
**Status:** Baseline dokumen tersedia.
- Product Overview, Functional Requirements, Role & Permission Matrix, Data & Content Rules, Acceptance Criteria.
- Keputusan produk yang telah diberikan dicatat sebagai disetujui; status dokumen tetap mengikuti persetujuan Master.

## Tahap 3 — Perancangan sistem dan arsitektur
**Status:** Delapan keluaran rancangan tersedia sebagai baseline teknis untuk review.
1. Technical Standards — stack dan standar implementasi.
2. Dependency Register — 14 jenis Objek, dependency lintas fitur, versi baseline, license gates.
3. Architecture Decisions — modular monolith, backend/public rendering, registry, transaction, preview, storage.
4. Technology Decisions — CI4/PHP 8.2 compatibility, MySQL-compatible database, Vite 8, filesystem adapter, cPanel/Apache-LiteSpeed.
5. System Context — aktor dan integrasi.
6. System Architecture — layer, domain modules, adapters, renderer.
7. Module & Component — ownership, kontrak, use case, transaksi.
8. ERD — tabel fisik V1, PK/FK, constraint, index.
**Batas:** rekomendasi teknologi/arsitektur menunggu persetujuan pemilik; tidak ada aplikasi, migration, package, atau PoC yang diklaim dibuat.

## Tahap 4 — Desain UI/UX dan interaksi
- Finalisasi screen inventory dan user journey.
- Wireframe Navigation Manager, Page Manager, Page Editor, Object Library/Manager, Media Library, dashboard dan public page.
- Definisikan state normal/empty/loading/error/disabled/success, responsive behavior, keyboard/accessibility.
- Gunakan keputusan Tahap 2 dan rancangan modul Tahap 3; jangan mengubah requirement tanpa persetujuan.

## Tahap 5 — Persiapan implementasi
- Gunakan baseline PHP 8.2 lokal dan deployment cPanel yang dikelola user; tidak ada pekerjaan pemilihan provider hosting.
- Scaffold CI4 untuk PHP 8.2, Composer/NPM manifests, Vite, env template, CI workflow. Pastikan PHP web/CLI kompatibel.
- Buat migration schema fisik, seed sistem minimum, auth/permission, test database terisolasi.
- Buat PoC Editor.js + CKEditor 5 dengan license gate; jangan lanjut produksi sebelum legal/license diputuskan.
- Buat storage adapter, renderer, dan integration contracts.
- Jalankan test, security checks, browser acceptance, dan review.

## Tahap 6 — Implementasi bertahap dan acceptance
- Implementasikan modul sesuai dependency order.
- Uji setiap use case, akses role, transaksi, rendering publik, dan responsive UI.
- Acceptance pemilik sebelum rilis.

## Aturan
Tahap tidak dinyatakan selesai hanya karena dokumen ditulis. Status desain, implementasi, tes, dan acceptance dibedakan.
