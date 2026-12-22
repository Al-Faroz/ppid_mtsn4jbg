# Changelog CMS LT

Catatan perubahan dokumentasi CMS LT. Perubahan kode aplikasi, deployment, dan test runtime harus dicatat terpisah pada riwayat implementasi.

## 2026-12-22 — Tahap 6: Integrasi dan finalisasi dokumentasi
- Melengkapi Master Dokumen Utama versi 1.0.0-draft sebagai indeks normatif, kontrak dokumentasi, baseline produk/teknis, arsitektur, keamanan, pengujian, dan Definition of Done.
- Menyelaraskan README dan roadmap agar status Tahap 1–6 dan rencana Tahap 7 tidak saling tumpang tindih.
- Memutakhirkan Daftar Istilah agar definisi Page, Navigation, Page Block, Object Type/Instance/Item/Placement, role, permission, security, dan testing konsisten.
- Memutakhirkan Reference Inventory untuk menautkan paket 34 file serta membedakan fakta sumber, keputusan pemilik, rekomendasi, dan hal yang belum diverifikasi.
- Merevisi Product Overview: baseline CI4/PHP 8.2, MySQL 8.4 LTS, Vite 8.x, SSR, Storage Adapter, dan cPanel ditulis sebagai rekomendasi/batas operasional yang statusnya jelas; tidak lagi menyatakan semua teknologi belum memiliki baseline.
- Memperjelas Role & Permission Matrix: dua role internal adalah keputusan disetujui; RBAC adalah rekomendasi implementasi.
- Menyelaraskan Dependency Register: PHPUnit 10.5.x menjadi baseline yang kompatibel dengan PHP 8.2; menghapus rujukan PHPUnit 11/PHP 8.4.
- Mengoreksi Decision Changelog yang sebelumnya menyimpan baseline PHP 8.4 dan Linux VPS/Nginx/PHP-FPM, agar konsisten dengan PHP 8.2 dan cPanel Apache/LiteSpeed.
- Menyelaraskan NFR kompatibilitas dan AC responsivitas dengan PHP 8.2 serta viewport test matrix.
- Memperbaiki Security trust-boundary diagram agar public read tidak melewati autentikasi CMS, sementara protected preview tetap melalui authorization.
- Melakukan validasi silang spesifikasi, ADR/TDR, diagram, acceptance, security threat, dan test register; mempertahankan status rekomendasi serta batas bukti.
- Tidak mengubah source aplikasi, database, package runtime, atau deployment; tidak mengklaim test aplikasi/security runtime telah dijalankan.

## 2026-12-22 — Tahap 5: Infrastruktur, keamanan, dan pengujian
- Menyusun Deployment & Infrastructure untuk target cPanel Apache/LiteSpeed, PHP 8.2, pemisahan webroot/environment, build artifact, migration, rollback, backup/restore, monitoring, dan go-live.
- Menyusun Security & Access Control dengan trust boundary, dua role, authentication/session, authorization, content security, upload, SSRF, audit, dan threat register.
- Menyusun Test Strategy berbasis risiko, lapisan pengujian, environment isolation, fixture, quality gates, regression, browser/viewport, evidence, dan definition of test complete.
- Mengisi Test Case Register dengan 62 skenario terhubung FR/AC/threat untuk alur inti, security, deployment, responsive, dan accessibility.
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
- Menetapkan PHP 8.2 sebagai baseline kompatibilitas karena lingkungan lokal XAMPP 3.3.0.
- Menyesuaikan target deployment ke cPanel Apache/LiteSpeed; tidak mensyaratkan VPS, Nginx, root access, atau PHP-FPM khusus.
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
