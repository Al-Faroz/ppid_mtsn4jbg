# TEKNIS — CMS LT

**Versi 0.2.0 · Stack belum dipilih.** Constraint hosting dikumpulkan sebelum requirement dikunci dan sebelum arsitektur final dibuat.

## 1. Inventaris constraint wajib
Jenis hosting; runtime/bahasa dan versi; database; SSH/shell; package manager; Node/build; cron/scheduler/worker; storage/upload; domain/HTTPS/email; backup/restore; lingkungan dev/staging/production; integrasi; jumlah situs, akun, konten, media, trafik; perangkat/browser pengguna.

Constraint ini memengaruhi requirement penjadwalan, media, keamanan, backup, dan deployment. Jangan menundanya sampai tahap akhir.

## 2. Arsitektur logis kandidat
Panel pengelola → autentikasi/otorisasi → layanan workflow dan konten → penyimpanan konten/revisi/slug → media storage. Delivery publik hanya membaca konten yang memenuhi syarat terbit. Scheduler memproses konten terjadwal bila hosting mendukung pemicu andal. Audit/log merekam tindakan penting dan kegagalan.

Ini arsitektur konseptual, bukan pilihan framework atau deployment.

## 3. Entitas domain kandidat
User, Role, Permission, Content, ContentRevision, MediaAsset, ContentMedia, PublicationSchedule, Slug/Redirect history, AuditEvent. Taxonomy hanya bila kategori/tag disetujui. Relasi, kardinalitas, multi-site scope, retensi, soft delete, dan schema belum diputuskan.

## 4. Ketentuan implementasi
- Permission diperiksa di server pada setiap operasi.
- Status berubah melalui transisi workflow yang sah.
- Draf/terjadwal tidak boleh bocor ke halaman publik, API, cache, atau preview.
- Slug unik; perubahan URL punya aturan redirect yang eksplisit.
- Revisi dapat dipulihkan dan diaudit.
- Upload divalidasi tipe/ukuran/nama dan disimpan agar tidak dapat dieksekusi.
- Rich text disanitasi dengan allowlist; jangan mengeksekusi script dari konten.
- Metadata SEO diambil dari record konten dengan fallback yang ditetapkan.
- Operasi penting memakai transaksi, logging, dan backup yang dapat dipulihkan.
- Migration terpisah dari fixture; data dummy tidak ditampilkan sebagai data nyata.

## 5. Scheduler
Penjadwalan memerlukan cron, worker, atau mekanisme platform setara. Jika hosting tidak menyediakan pemicu andal, fitur harus disesuaikan atau memakai layanan eksternal yang disetujui. Jangan menjanjikan publikasi otomatis sebelum diuji pada lingkungan target.

## 6. Dependency
Belum ada dependency disetujui. Untuk setiap kandidat catat fungsi, versi, lisensi, sumber resmi, maintenance, kompatibilitas, risiko keamanan, alternatif, dan tanggal verifikasi.

## 7. Verifikasi pra-rilis
Unit/feature test workflow; authorization test per role/endpoint; upload security; scheduler integration test; rendering slug/redirect/SEO/preview; backup/restore; deployment smoke test/rollback; aksesibilitas dan responsivitas alur inti.

Target performa, availability, RPO/RTO, browser support, dan kapasitas ditetapkan setelah profil pengguna dan hosting diketahui.

## 8. Keputusan teknis terbuka
Bahasa/framework, database, hosting/runtime, frontend publik menyatu/terpisah, rich text editor, file storage, autentikasi/RBAC, cache, search, dan integrasi. Semua berstatus Belum diputuskan sampai ada keputusan berbasis constraint dan verifikasi.
