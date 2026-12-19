# 10 — Panduan Tahap dan Acceptance

> Versi 3.1. Seluruh pekerjaan wajib mengikuti [MASTER-CMS.md](MASTER-CMS.md); dokumen ini hanya prosedur kerja dan acceptance turunan.

| Tahap | Pekerjaan | Output | Batas |
|---|---|---|---|
| 1 | Penyusunan ulang Master Dokumen | Master v3.0 disetujui | Tidak mengubah kode/database |
| 2 | Audit repository dan dump SQL | Laporan kondisi aktual dan gap | Tidak refactor/reset |
| 3 | Plan Refactoring | Rencana linier, reset, schema, tes, acceptance | Tidak implementasi sebelum disetujui |
| 4 | Implementasi CMS | CMS sesuai v3.0 | Tidak mengisi konten final website |
| 5 | Pengisian website | Konten berdasarkan rancangan pemilik proyek | Tidak mengarang data resmi |

Fase 1 mencakup pembangunan template Landing Page dengan data dummy. Mandat refactoring dan rebuild database mengikuti Master v3.1; tidak perlu meminta persetujuan ulang untuk keputusan teknis yang sudah dicakup mandat tersebut. Ketika data nyata diperlukan, AI meminta data kepada pemilik proyek. Rancangan isi semua halaman disusun pemilik proyek secara terpisah.

## Siklus implementasi
1. Periksa head `main` terbaru.
2. Edit langsung pada `main`, lakukan pemeriksaan yang tersedia.
3. Commit/push; sampaikan SHA, file berubah, ringkasan, dan langkah uji.
4. Pemilik proyek menjalankan `git pull --ff-only origin main`.
5. Pemilik proyek menjalankan PHPUnit dan pemeriksaan tahap.
6. Jika gagal, perbaiki di `main`, push, pull dan test ulang.
7. Tahap selesai hanya setelah acceptance disetujui. Jangan mulai tahap berikutnya sebelum itu.

Tidak ada branch/PR per tahap sebagai pola standar. Dilarang force push/rewrite history.

## Acceptance Page Editor
- Halaman baru otomatis memiliki Teks Kaya.
- Teks dapat diformat, disimpan, dibuka ulang, dan dirender konsisten.
- Gambar dapat disisipkan di posisi kursor dengan alt/caption.
- Blok khusus dapat ditambah, diatur, disusun ulang, disimpan, dan dirender.
- Objek reusable dapat dipilih dari Library; dampak perubahan lintas halaman terlihat dan dikonfirmasi.
- Alur normal tidak memerlukan JSON/HTML/JavaScript mentah.
- Draft tidak tampil publik; hak publish benar.
- Blok yang dilepas/dipindah tidak menyebabkan kehilangan konten.

## Acceptance Album Foto
- Hanya folder Drive yang disetujui yang dapat digunakan.
- Daftar foto tersinkron otomatis; perubahan folder tercermin.
- Tidak mengunduh ulang seluruh foto tanpa kebutuhan.
- Foto privat tidak terekspos tanpa izin.
- Kegagalan Drive memakai cache/empty state yang benar.
- Kredensial tidak ada di repository.

## Acceptance Embed Internal
- Sumber hanya dari allowlist.
- URL sembarang/skema berbahaya ditolak.
- Iframe responsif, memiliki title, dan fallback link.
- CSP/frame-ancestors dan autentikasi subdomain diuji.
- Tidak ada bypass login atau paparan data terbatas.

## Acceptance Landing Page Fase 1
- Template selesai dan responsif.
- Data dummy diberi penanda.
- Konten dinamis tidak di-hardcode di view.
- Empty/error state ditangani.
- Data nyata diminta dari pemilik proyek, bukan dikarang.

## Verifikasi
PHP lint, PHPUnit (database tes terpisah), route/config check, import schema/seeder/CI bila menyentuh DB, diff/secret scan, browser acceptance, responsive check, dan security check sesuai dampak perubahan. Jangan menyatakan tes lulus jika belum dijalankan.
