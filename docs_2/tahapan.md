# Tahapan Pengerjaan CMS LT

Dokumen ini menunjukkan status tahapan dokumentasi dan implementasi secara terpisah. Selesai menyusun rancangan tidak berarti fitur sudah dibangun atau lulus acceptance.

## Tahap 1 — Inventarisasi sumber
**Status: Selesai untuk keluaran inventaris.**
- Pemulihan paket 34 file dokumentasi.
- Inventaris percakapan, dua catatan utama, repository CMS lama, schema, dependency, test, dan CI.
- Fakta repository dipisahkan dari keputusan, requirement, analisis, proposal, dan isu terbuka.

## Tahap 2 — Perumusan produk dan kebutuhan
**Status: Baseline dokumen tersedia; approval formal per requirement tetap mengikuti status di dokumen.**
- Product Overview.
- Functional Requirements.
- Role & Permission Matrix.
- Data & Content Rules.
- Acceptance Criteria.
- Keputusan pemilik: single-site, dua role internal, direct publish/delete, workflow Draft/Terbit tanpa approval.

## Tahap 3 — Perancangan sistem dan arsitektur
**Status: Delapan keluaran rancangan tersedia.**
- Technical Standards dan Dependency Register.
- Architecture Decisions dan Technology Decisions.
- System Context, System Architecture, Module & Component, ERD.
- Baseline kompatibilitas PHP 8.2 untuk XAMPP 3.3.0 lokal; target deployment cPanel Apache/LiteSpeed.
- Rekomendasi teknis CI4 4.7.7, MySQL 8.4 LTS, Vite 8.x, SSR, modular monolith, dan Storage Adapter.
- Status rekomendasi tetap dibedakan dari persetujuan eksplisit pemilik; CKEditor 5 license gate belum diselesaikan.

## Tahap 4 — Perancangan UI/UX dan alur kerja
**Status: Sembilan keluaran baseline desain V1 tersedia.**
1. UI/UX Guidelines.
2. Layout Specification — inventaris layar dan layout modul.
3. Design System — token visual netral untuk prototyping, bukan brand final.
4. Workflow Specification — 15 workflow inti.
5. Responsive Specification.
6. Information Architecture.
7. Activity / Workflow Diagram.
8. Sequence Diagram.
9. State Lifecycle.
**Batas:** rancangan belum menjadi bukti implementasi, usability test, atau acceptance visual.

## Tahap 5 — Infrastruktur, keamanan, dan pengujian
**Status: Empat keluaran rancangan tersedia.**
1. Deployment & Infrastructure — target cPanel, environment, webroot, release, migration, backup/restore, monitoring, rollback.
2. Security & Access Control — trust boundary, role/permission, session, CSRF, sanitasi, upload, SSRF, audit, threat register.
3. Test Strategy — unit hingga E2E, security, accessibility, responsive, performance, operational gates, evidence.
4. Test Case Register — 62 skenario yang terhubung ke FR/AC/threat.
**Batas:** semua test case Not Ready sampai source dan environment tersedia. Tidak ada klaim deployment atau runtime test.

## Tahap 6 — Integrasi dan finalisasi dokumentasi
**Status: Selesai untuk keluaran dokumentasi.**
- Melengkapi Master Dokumen Utama sebagai indeks normatif dan kontrak pemeliharaan.
- Menyelaraskan README, Catatan Progres, Tahapan, Daftar Istilah, Changelog, dan Decision Changelog.
- Melengkapi Reference Inventory dengan batas otoritas sumber dan daftar 34 dokumen.
- Memvalidasi keberadaan 34 file, indeks, tautan internal, ID test, status, serta konsistensi requirement–decision–diagram–test.
- Memperbaiki konflik PHP 8.4 vs PHP 8.2, Linux VPS/Nginx vs cPanel Apache/LiteSpeed, PHPUnit 11 vs PHP 8.2, serta status teknologi yang sebelumnya ditulis seolah belum memiliki baseline.
- Memisahkan keputusan produk yang disetujui dari rekomendasi teknis yang masih menunggu persetujuan.
**Batas:** validasi ini adalah pemeriksaan dokumentasi dan konsistensi statis; bukan test runtime, license audit final, atau bukti hosting aktual.

## Tahap 7 — Implementasi aplikasi, pengujian, dan acceptance
**Status: Belum dimulai.**
1. Konfirmasi baseline teknologi yang masih berstatus rekomendasi dan penyelesaian jalur lisensi CKEditor 5.
2. Scaffold CI4, Composer/NPM manifests, Vite, env template, dan CI workflow.
3. Buat migration schema fisik, seed sistem minimum, authentication/permission, serta test database terisolasi.
4. PoC Editor.js + CKEditor 5; uji save/reload, license compliance, sanitasi, dan aksesibilitas.
5. Implementasikan Storage Adapter, Object Registry, Page Renderer, provider adapters, dan audit/transaction contracts.
6. Implementasikan modul sesuai dependency order: Identity → Pages/PageBuilder → Navigation → Objects → Media/Integrations → PublicSite → Settings/Audit.
7. Jalankan automated test, security checks, migration test, browser/E2E, responsive/accessibility, dan performance test berdasarkan workload.
8. Lakukan release rehearsal, backup/restore verification, deployment cPanel, smoke test, dan acceptance pemilik.

## Aturan status
- **Dokumentasi selesai:** artefak dan konsistensi dokumen tersedia.
- **Implementasi selesai:** kode tersedia dan pemeriksaan build/test terkait lulus.
- **Test lulus:** hasil aktual memiliki bukti yang dapat diulang.
- **Accepted:** pemilik menyetujui hasil sesuai acceptance criteria.
- Status satu kategori tidak otomatis mengubah status kategori lainnya.
