## 2026-12-22 — Tahap 5: Infrastruktur, keamanan, dan pengujian
- Menyusun deployment/infrastructure diagram dan prosedur cPanel Apache/LiteSpeed, PHP 8.2, pemisahan webroot, build artifact, migration, rollback, backup/restore, monitoring, dan go-live.
- Menyusun security/access control model dengan trust boundaries, dua role, authentication/session, authorization, content security, upload, SSRF, audit, dan threat register.
- Menyusun Test Strategy berbasis risiko, test layers, environment isolation, fixture, quality gates, regression, browser/viewport, evidence, dan definition of test complete.
- Mengisi Test Case Register dengan skenario terhubung FR/AC/threat untuk alur inti, security, deployment, responsive, dan accessibility.
- Seluruh test case berstatus Not Ready; tidak ada klaim implementasi, deployment, audit runtime, backup/restore, atau test aplikasi telah dijalankan.

# Changelog CMS LT

## 2026-12-22 — Tahap 4: Perancangan UI/UX dan alur kerja
- Menyusun UI/UX Guidelines untuk shell management, Page Manager, Page Editor, Navigation, Object Library, Media, Settings, public site, feedback states, keyboard, dan accessibility.
- Menetapkan layout inventory 16 layar termasuk management, editor, admin, public page, dan error states.
- Menyusun Design System baseline: semantic color tokens, typography, spacing, radius, elevation, responsive breakpoints, component states, icon, motion, dan governance. Nilai visual masih usulan netral; bukan identitas brand final.
- Menyusun Responsive Specification untuk management desktop-first, public mobile-first, serta perilaku tiap modul pada mobile/tablet/desktop.
- Mendefinisikan 15 workflow inti termasuk jalur sukses/gagal, validasi, permission, transaksi, dan feedback.
- Menyusun Information Architecture untuk sitemap management, 14 jenis Objek, public navigation, dan user journeys.
- Menambahkan activity, sequence, dan state lifecycle diagrams untuk alur dan entitas utama.
- Menyelaraskan README, roadmap, dan catatan progres.
- Tidak mengubah source aplikasi, database, package, atau runtime; belum menjalankan usability/browser test karena aplikasi CMS LT belum tersedia.

## 2026-12-22 — Penyesuaian runtime dan deployment CMS LT
- Menetapkan PHP 8.2 sebagai baseline kompatibilitas karena lingkungan lokal XAMPP 3.3.0.
- Menyesuaikan panduan deployment ke cPanel berbasis Apache/LiteSpeed; menghapus asumsi wajib Linux VPS, Nginx, dan PHP-FPM khusus.
- Menetapkan bahwa hosting, provider, kapasitas, domain, dan konfigurasi server dikelola user dan bukan blocker rancangan.
- Vite/Node hanya dibutuhkan pada tahap build; hasil asset diunggah ke hosting.
- Menambahkan ketentuan keamanan penempatan source, .env, vendor, dan storage privat di luar public_html bila custom document root tidak tersedia.
- Tidak mengubah aplikasi atau menjalankan runtime test karena CMS LT belum diimplementasikan.

## 2026-12-22 — Rekonsiliasi dan penyelesaian rancangan Tahap 3
- Mengganti daftar TBD yang terlalu umum dengan baseline teknis konkret.
- Memisahkan keputusan produk yang telah disetujui dari rekomendasi stack.
- Melengkapi ADR, Dependency Register, System Context, System Architecture, Module & Component, dan ERD.
- Tidak mengubah source aplikasi, database, dependency, atau runtime.
