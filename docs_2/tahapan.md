# Tahapan Pengerjaan CMS LT

## Tahap 1 — Inventarisasi sumber
**Status:** Selesai untuk keluaran inventaris.
- Pemulihan 34 dokumen.
- Inventaris catatan diskusi, repository referensi, schema, dependency, dan batas bukti.

## Tahap 2 — Perumusan produk dan kebutuhan
**Status:** Baseline dokumen tersedia.
- Product Overview, Functional Requirements, Role & Permission Matrix, Data & Content Rules, Acceptance Criteria.
- Keputusan pemilik yang telah diberikan dicatat terpisah dari usulan.

## Tahap 3 — Perancangan sistem dan arsitektur
**Status:** Delapan keluaran rancangan tersedia dan diselaraskan.
- Technical Standards, Dependency Register, Architecture Decisions, Technology Decisions.
- System Context, System Architecture, Module & Component, ERD.
- Baseline kompatibilitas PHP 8.2 untuk XAMPP 3.3.0 lokal; deployment cPanel Apache/LiteSpeed dikelola user.
- Arsitektur modular monolith; rendering publik server-side; storage melalui adapter.
- Implementasi dan runtime test belum dilakukan.

## Tahap 4 — Perancangan UI/UX dan alur kerja
**Status:** Sembilan keluaran dokumentasi telah disusun sebagai baseline desain V1.
1. UI/UX Guidelines — prinsip, shell, pola tiap modul, forms/tables/dialogs, feedback, keyboard, accessibility, acceptance.
2. Layout Specification — management shell, 16 layar/layout, editor, navigation, object, media, public site, overlay dan scroll.
3. Design System — token warna/typography/spacing/radius/elevation, breakpoint, komponen, ikon, motion, governance. Nilai visual merupakan usulan netral, bukan brand final.
4. Responsive Specification — perilaku xs sampai desktop, tiap modul, Page Editor, tree, tabel, public objects, zoom dan touch.
5. Workflow Specification — 15 workflow inti dari login hingga public read, termasuk jalur gagal, validasi, permission, transaksi, dan feedback.
6. Information Architecture — sitemap management, katalog 14 Objek, public navigation, user journey, cross-link.
7. Activity / Workflow Diagram — create/edit page, publish, reorder navigation, update reusable object, delete, upload.
8. Sequence Diagram — save editor, publish, update object, upload media, public render, protected preview.
9. State Lifecycle — Page, Navigation, Object, Page Block, Media, Integration, Account, dan invariants.
**Batas:** pedoman dan diagram adalah rancangan, bukan bukti implementasi atau usability test. Warna/typography final dan identitas brand masih memerlukan persetujuan; alur utama tidak menunggu keputusan brand.

## Tahap 5 — Infrastruktur, keamanan, dan pengujian
**Status:** Empat keluaran rancangan selesai; implementasi dan eksekusi test belum dimulai.
1. Deployment & Infrastructure — deployment cPanel, pemisahan environment, build/release, migration, backup/restore, monitoring, rollback, go-live checklist.
2. Security & Access Control — trust boundary, role/permission, authentication/session, input/output, upload, SSRF, audit, threat register, security gates.
3. Test Strategy — test layers, environment, fixture, severity, quality gates, regression, browser/viewport, evidence, definition of test complete.
4. Test Case Register — skenario terhubung FR/AC/threat untuk auth, Page, Navigation, Object, Media, public renderer, security, deployment, responsive, accessibility.
**Batas:** seluruh test case Not Ready sampai source aplikasi dan environment tersedia. Tidak ada deployment, audit runtime, backup/restore drill, atau test aplikasi yang diklaim.

## Tahap 6 — Implementasi aplikasi
- Scaffold CI4, Composer/NPM manifests, Vite, env template, CI workflow.
- Buat migration schema fisik, seed sistem minimum, auth/permission, test database terisolasi.
- PoC Editor.js + CKEditor 5 dengan license gate.
- Implementasikan Storage Adapter, renderer, dan integration contracts.
- Jalankan automated test, security checks, browser acceptance, dan review.

## Tahap 6 — Implementasi bertahap dan acceptance
- Implementasikan modul sesuai dependency order.
- Uji use case, akses role, transaksi, rendering publik, responsive UI, dan aksesibilitas.
- Acceptance pemilik sebelum rilis.

## Aturan
Tahap dokumentasi, implementasi, pengujian, dan acceptance adalah status terpisah. Tahap tidak dinyatakan selesai hanya karena rencana ditulis.
