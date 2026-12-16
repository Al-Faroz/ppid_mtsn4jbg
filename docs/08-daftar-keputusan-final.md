# 08 — Daftar Keputusan Final

> Versi 2.2 · K1–K30 = keputusan asli (tidak diubah). K31–K42 = keputusan v2 yang sudah **disetujui pemilik proyek**.

## 8.1 Keputusan

| # | Keputusan | Tanggal | Status |
|---|---|---|---|
| K1 | PPID sebagai CMS (CMA + CDA) | 15 Des 2026 | Final |
| K2 | Excel = acuan standar awal yang bisa berubah (kini diwakili file 11) | 15 Des 2026 | Final |
| K3 | Beranda = landing page (komposisi tetap) | 15 Des 2026 | Final |
| K4 | Halaman lain = CMS dinamis (halaman = susunan objek) | 15 Des 2026 | Final |
| K5 | Pustaka objek terbuka; objek baru = developer | 15 Des 2026 | Final |
| K6 | Objek reusable lintas halaman | 15 Des 2026 | Final |
| K7 | Template halaman reusable | 15 Des 2026 | Final |
| K8 | Registry jenis konten dinamis; jenis baru = developer | 15 Des 2026 | Final |
| K9 | Kategori Data & Tahun = taxonomy dinamis | 15 Des 2026 | Final |
| K10 | Hak akses di level jenis konten + peran (dioperasikan lewat matriks file 05, OQ-19) | 15 Des 2026 | Final |
| K11 | Menu = entitas CMS yang dikelola admin | 15 Des 2026 | Final |
| K12 | Google Drive: link publik, dokumen di Drive | 15 Des 2026 | Final |
| K13 | WP API: live + cache, plugin RKX API Studio | 15 Des 2026 | Final |
| K14 | SAPA: mirror + jadwal update, metrik dinamis | 15 Des 2026 | Final |
| K15 | Workflow: Operator langsung publish | 15 Des 2026 | Final |
| K16 | Versioning: audit log + soft delete | 15 Des 2026 | Final |
| K17 | Search global: konten internal + artikel WP (cache) | 15 Des 2026 | Final |
| K18 | Audit log: retensi 1 tahun, opsi hapus di admin | 15 Des 2026 | Final |
| K19 | Backup manual | 15 Des 2026 | Final |
| K20 | Notifikasi: tidak perlu | 15 Des 2026 | Final |
| K21 | Dasar pengecualian DIK: tidak wajib (kolom opsional, OQ-12) | 15 Des 2026 | Final |
| K22 | Slug boleh diubah, redirect 301 otomatis | 15 Des 2026 | Final |
| K23 | Berita: grid post, klik redirect ke WP, tanpa detail di CMS | 15 Des 2026 | Final |
| K24 | Featured image di-cache ke server lokal | 15 Des 2026 | Final |
| K25 | Logo/favicon: file sistem, diunggah ke server | 15 Des 2026 | Final |
| K26 | Gambar/foto di hosting lokal (`uploads/`) | 15 Des 2026 | Final |
| K27 | Dokumen (PDF, docx, xlsx) di Google Drive | 15 Des 2026 | Final |
| K28 | Responsif: Bootstrap 5, mobile-first | 15 Des 2026 | Final |
| K29 | Konten mockup di-seed dari Excel + referensi MTsN 4 Jombang | 15 Des 2026 | Final |
| K30 | CMS untuk PPID MTsN 4 Jombang | 15 Des 2026 | Final |
| K31 | URL publik = `/{slug halaman}`; menu/sub-menu tanpa slug (OQ-02) | 15 Des 2026 | Final |
| K32 | Baris dokumen/pengumuman/agenda = `item_konten` milik objek kontainer (file 03 §3.3) | 15 Des 2026 | Final |
| K33 | Search memakai tabel `indeks_pencarian` (bukan LIKE ke JSON/file cache) | 15 Des 2026 | Final |
| K34 | Autentikasi = Shield; Setting = library `codeigniter4/settings`; tidak ada tabel setting/user buatan sendiri | 15 Des 2026 | Final |
| K35 | Slug halaman soft-deleted tetap dicadangkan sampai hapus permanen | 15 Des 2026 | Final |
| K36 | Konten seed bertanda `is_mockup` + daftar "Belum diverifikasi" + daftar periksa go-live (file 07) | 15 Des 2026 | Final |
| K37 | Penamaan tabel/kolom Bahasa Indonesia mengikuti istilah Master Dokumen; kolom standar CI4 tetap Inggris | 15 Des 2026 | Final |
| K38 | Jika ada hal tidak jelas, AI memakai default di `OPEN-QUESTIONS.md` dan mencatatnya, bukan berhenti bertanya | 15 Des 2026 | Final |
| K39 | Hosting hanya `public_html`: seluruh aplikasi di dalamnya, dilindungi `.htaccess` berlapis + uji akses wajib (file 06 §6.3), OQ-16 | 15 Des 2026 | Final |
| K40 | Pustaka frontend/admin sesuai file 06 §6.2 (OQ-17) | 15 Des 2026 | Final |
| K41 | **Tidak ada halaman Berita** di CMS; berita hanya grid di Beranda + tautan ke portal WP; tidak ada jenis konten `berita_wp` (OQ-03; mempertegas K23) | 15 Des 2026 | Final |
| K42 | Seluruh default OPEN-QUESTIONS disetujui pemilik proyek (kecuali OQ-21, 22, 23 yang menunggu data) | 15 Des 2026 | Final |
| K43 | Skema = `database/schema.sql` buatan tangan + patch SQL; **tanpa migrasi CI4 buatan sendiri** (pengecualian: tabel Shield/Settings dari migrasi resmi paketnya, diekspor ke `vendor-shield.sql`); seeder CI4 tetap dipakai | 16 Des 2026 | Final |
| K44 | Skema kompatibel MySQL (lokal) dan MariaDB (hosting) sesuai file 12 §12.9; kolom JSON = LONGTEXT | 16 Des 2026 | Final |
| K45 | PHP 8.2 untuk lingkungan lokal (saat ini CLI 8.2.12); versi PHP hosting diverifikasi terpisah dan harus kompatibel dengan aplikasi | 16 Des 2026 | Final |
| K46 | Pengujian otomatis dengan PHPUnit CI4 + DB tes terpisah (file 10 §10.7) | 16 Des 2026 | Final |
| K47 | Alur kerja repo: lokal pasang CI4 → push GitHub → AI mengerjakan di branch per tahap → lokal pull, uji, merge (file 15) | 16 Des 2026 | Final |
| K48 | Lokal memakai PowerShell; hosting punya terminal bash → deploy `git pull` + `composer install --no-dev -o` bila tersedia (file 15) | 16 Des 2026 | Final |
| K49 | Tata letak Beranda = **Opsi B** (hero split + panel statistik SAPA), dengan kedalaman visual sesuai file 14 §14.8; footer memuat kredit "By : LemahTeles @2026" | 16 Des 2026 | Final |

## 8.2 Perubahan di Masa Depan

| # | Perubahan | Prosedur |
|---|---|---|
| P1 | Penambahan jenis konten baru  | Developer: registry + template + deploy |
| P2 | Penambahan objek baru | Developer: pustaka + template + deploy |
| P3 | Perubahan komposisi landing page Beranda | Developer: template + deploy |
| P4 | Perubahan template render | Developer: template + deploy |
| P5 | Penambahan menu/sub-menu | Super Admin via admin |
| P6 | Penambahan kategori/tahun | Super Admin/Operator via admin |
| P7 | Perubahan hak akses | Revisi file 05 + developer |
| P8 | Perubahan integrasi eksternal | Revisi file 13 + developer |
| P9 | Perubahan kebijakan retensi | Revisi dokumen + admin |
| P10 | Perubahan non-fungsional | Revisi dokumen + developer |
| P11 | Perubahan skema database | Revisi file 12 + perbarui `schema.sql` + patch SQL baru (jangan edit patch lama) + catat di STATUS |
