# 08 — Daftar Keputusan Final

> Versi 3.0. K1–K59 adalah riwayat v2.4 dan berlaku hanya jika tidak bertentangan dengan Master CMS v3.0. K60–K70 adalah keputusan terbaru.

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
| K50 | Halaman dinamis adalah kontainer fleksibel ala Page/Post WordPress; isi dari seed Master Dokumen hanya contoh awal dan dapat ditambah, diubah, dihapus, serta diurutkan. Beranda tetap landing page dengan komposisi slot khusus | 17 Des 2026 | Final |
| K51 | Jenis Konten Excel/Master Dokumen hanya label pemetaan penulis; tidak tampil sebagai field wajib editor, tidak mengatur template, dan tidak membatasi Objek. Registry/tabel/kolom lama dipertahankan sementara untuk kompatibilitas; jangan hapus tanpa perubahan skema terencana | 17 Des 2026 | Final |
| K52 | Registry Jenis Objek berisi kemampuan komponen yang disediakan developer; admin/operator membuat dan memakai instance Objek. Halaman mereferensikan instance, tidak menyalin kontennya. Pustaka Objek disusun dengan tab per jenis, cari, tambah, edit, dan jumlah pemakai | 17 Des 2026 | Final |
| K53 | Editor Halaman memakai pola blok WordPress: Teks Kaya sebagai konten dasar; tombol Tambah Objek bisa membuat instance atau memilih instance reusable; field form khusus per jenis, bukan JSON mentah | 17 Des 2026 | Final |
| K54 | Jenis khusus yang disepakati: Datatable, Grafik, Number Card Content, Kalender; kemampuan dasar editor juga mencakup Teks Kaya, Gambar, dan Tombol. Tree/Bagan tidak didukung sebagai Objek; halaman Struktur Organisasi menggunakan gambar resmi dan empty state bila aset belum tersedia | 17 Des 2026 | Final |
| K55 | Datatable adalah satu jenis kontainer tabel. “Daftar Pengumuman” hanya nama/konteks kumpulan Datatable. Profil Datatable “dengan dokumen” mewajibkan file di setiap item yang dipublish; “tanpa dokumen” tidak menyediakan field file. Tampilan tabel tetap tabel; mode tampilan daftar tidak ditambahkan | 17 Des 2026 | Final |
| K56 | File dokumen adalah lampiran Item Konten, bukan kontainer/jenis Objek File Dokumen tersendiri. Baris Datatable dan Kalender disimpan di `item_konten` | 17 Des 2026 | Final |
| K57 | SAPA hanya mengisi statistik pada slot tetap Beranda. Grafik dan Number Card Content pada Halaman diinput manual dan tidak mengambil nilai SAPA | 17 Des 2026 | Final |
| K58 | Grafik manual mendukung batang, garis, pie; grafik dan Number Card Content mempunyai pilihan warna/palet yang harmonis dengan referensi portal madrasah (forest/emerald, teal, mint, gold, putih). Gold aksen; warna teks tetap kontras; pilihan berupa swatch terkontrol | 17 Des 2026 | Final |
| K59 | Master Dokumen disusun ulang agar Tahap 4B mencakup editor Halaman dan Pustaka Objek; 4C Item Konten; 4D Gambar dan Google Drive. Tahap berikutnya bergantung pada penyelesaian tahap sebelumnya; pekerjaan kode 4B yang sudah ada perlu dinilai ulang terhadap kontrak baru | 17 Des 2026 | Final |


| K60 | Master CMS v3.0 menjadi spesifikasi normatif baru; dokumen v2.4 yang belum direkonsiliasi menjadi arsip/referensi | 18 Des 2026 | Final |
| K61 | Rancangan isi website (halaman, hierarki, naskah, data, media final) disusun terpisah oleh pemilik proyek | 18 Des 2026 | Final |
| K62 | Setiap halaman dinamis baru otomatis memiliki editor/konten dasar Teks Kaya; tidak wajib membuat Objek Teks Kaya terpisah | 18 Des 2026 | Final |
| K63 | Gambar dapat disisipkan langsung di dalam Teks Kaya melalui Media Library; bukan keharusan membuat Objek Gambar terpisah | 18 Des 2026 | Final |
| K64 | Objek khusus: Button CTA, Datatable, Grafik, Statistik, Kalender, Album Foto Google Drive, Embed Internal | 18 Des 2026 | Final |
| K65 | Album Foto memakai folder Google Drive internal tepercaya dan harus mendukung sinkronisasi otomatis | 18 Des 2026 | Final |
| K66 | Embed Internal menampilkan subdomain/aplikasi madrasah melalui iframe dengan allowlist; bukan HTML/JavaScript bebas | 18 Des 2026 | Final |
| K67 | Fase 1 membangun CMS termasuk template Landing Page dengan data dummy; data nyata diminta dari pemilik proyek saat dibutuhkan | 18 Des 2026 | Final |
| K68 | Data konten lama disusun ulang setelah audit repository/dump SQL dan Plan Refactoring disetujui; tidak ada reset pada tahap dokumentasi | 18 Des 2026 | Final |
| K69 | Urutan wajib: Master Dokumen → audit repository/dump SQL → Plan Refactoring → implementasi CMS → pengisian konten website | 18 Des 2026 | Final |
| K70 | Pola Git standar main-only: AI commit/push, pemilik proyek pull/test, evaluasi/perbaikan dan acceptance; tanpa branch/PR per tahap | 18 Des 2026 | Final |

## 8.2 Perubahan di Masa Depan

| # | Perubahan | Prosedur |
|---|---|---|
| P1 | Penambahan kemampuan/jenis Objek baru | Developer: registry + form/validasi + template + deploy |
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
