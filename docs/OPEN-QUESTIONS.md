# OPEN-QUESTIONS — Catatan Keputusan (v2.4)

> **Semua keputusan desain sudah final** (jawaban pemilik proyek, 15 Des 2026): hosting hanya `public_html` (OQ-16), tanpa halaman Berita (OQ-03), dan semua default lain disetujui.
> Yang tersisa adalah data OQ-21, OQ-22, serta logo mandiri OQ-23. Palet warna dan pola editor sudah diputuskan di K50–K59. Selama data yang tersisa belum ada, AI memakai defaultnya dan tidak perlu bertanya.
> ID OQ dipertahankan karena dirujuk di file 01–14.

## Masih menunggu data dari pemilik proyek

| ID | Data yang dibutuhkan | Dipakai sementara | Dibutuhkan saat |
|---|---|---|---|
| OQ-21 | Verifikasi nama/jabatan pejabat (referensi 2021 + Kepala Madrasah 2026) | Seed apa adanya, bertanda `is_mockup` | Go-live (Tahap 12) |
| OQ-22 | Contoh respons asli endpoint WP (RKX API Studio) dan data/API SAPA + daftar metrik awal (file 13 §13.3) | Adapter dummy + asumsi file 13 | Tahap 6 dan 7 |
| OQ-23 | Berkas logo/favikon mandiri (file 14 §14.7). Palet warna dan arah tampilan sudah diberikan melalui screenshot portal | Palet forest/emerald, teal, mint, gold, putih + font sistem (file 14) | Tahap 5 |

## Keputusan terjawab (arsip)

| ID | Pertanyaan | Keputusan | Status |
|---|---|---|---|
| OQ-01 | Excel menyebut "+ Form" untuk 6.A, 8.B, 8.C, tetapi Master Dokumen melarang form internal. Apakah semua tetap link eksternal (mis. Google Form)? | Ya. Semua = Tombol CTA ke URL di Setting. File 11 sudah memakai ini. | **Final** |
| OQ-02 | URL publik dibentuk dari slug halaman saja? Menu/sub-menu tanpa slug sendiri? | Ya: `/{halaman.slug}`. Baris "Ubah slug menu/sub-menu" di file 05 dianggap tidak berlaku. | **Final** |
| OQ-03 | Halaman **Berita** (grid WP + paginasi) tidak ada di Excel dan tidak ada jenis konten yang memuat objek Feed WordPress. Setujui jenis baru `berita_wp` + halaman `berita`? | **Tidak.** Berita hanya grid di Beranda + tautan ke portal WP (K41). | **Final** |
| OQ-04 | Halaman 2.B (jenis `fulltext`) butuh objek Profil Pejabat. Izinkan `profil_pejabat` di `objek_diizinkan` jenis `fulltext` (perubahan data registry, bukan objek baru)? | Keputusan lama ini digantikan K54: halaman memakai blok Teks Kaya dan Gambar; tidak ada objek Profil Pejabat tersendiri di editor baru. | **Digantikan v2.4** |
| OQ-05 | 2.F "SK Tim Pengelola" = file PDF, tetapi filter tahun Ya, sedangkan registry `file_pdf` tahun = Tidak. | Pakai `fulltext_file` (Teks Kaya + File Dokumen, tahun Ya). | **Final** |
| OQ-06 | 4.G Statistik: Excel mengisi kategori "Berkala", tetapi `fulltext_file` tidak memakai kategori. | Abaikan kategori; hanya filter tahun. | **Final** |
| OQ-07 | Mode "datatable to page" (3.A, 3.B, 4.C): klik baris membuka halaman detail item? | Ya: `/informasi/{slug}` menampilkan judul, ringkasan, isi, dan file (jika ada). | **Final** |
| OQ-08 | DIP (3.A, "Semua kategori"): apakah tabel ini agregasi seluruh item publish lintas kontainer? | Ya (konsep "satu data, banyak tampilan"). Kontainer `sumber = semua`. | **Final** |
| OQ-09 | 4.H Pengadaan: Excel menyatakan perlu konfirmasi pengelola. | Halaman dan sub-menu dibuat tetapi **nonaktif** (draft). | **Final** |
| OQ-10 | 7.F "Strategi dan Metode PPEM": singkatan belum jelas. Apa kepanjangannya, atau menu dihapus/diganti? | Halaman placeholder dibuat, sub-menu **nonaktif**. | **Final** |
| OQ-11 | 6.B (keberatan) dan 6.E (pengaduan) di Excel hanya Full Text, tetapi file 04 (4.8) menyebut link keberatan/pengaduan. | Pakai `fulltext_link`; tombol tersembunyi jika URL kosong. | **Final** |
| OQ-12 | DIK (3.B) "beserta dasar pengecualiannya" (Excel) vs K21 "dasar pengecualian tidak wajib". | Kolom `dasar_pengecualian` ada, opsional, tampil jika terisi. | **Final** |
| OQ-13 | 6.D SOP butuh dua tab. Tidak ada objek tab yang bisa membungkus Datatable. | Dua Datatable disusun berurutan dengan judul/pengantar Teks Kaya; perilaku tab tidak menjadi kebutuhan awal editor. | **Digantikan v2.4** |
| OQ-14 | Langkah-langkah ("step-by-step" di 6.A–6.E) belum diizinkan di jenis `fulltext`/`fulltext_link`. | Ditulis sebagai daftar bernomor di Teks Kaya. Objek Langkah-langkah belum dipakai seed. | **Final** |
| OQ-15 | Objek Maklumat Pelayanan tidak masuk `objek_diizinkan` jenis mana pun. | 7.A memakai Datatable dengan dokumen; file menjadi lampiran Item Konten. | **Digantikan v2.4** |
| OQ-16 | Lokasi `app/`, `writable/`, `vendor/`, `.env`: file 04 bilang ".env di luar public", file 06 menaruhnya di `public_html/`. Apakah hosting punya direktori di atas `public_html`? | **Tidak ada folder di luar `public_html`** → seluruh aplikasi di `public_html` dengan `.htaccess` berlapis + uji akses wajib (file 06 §6.3, K39). | **Final** |
| OQ-17 | Library frontend/admin. | Rich text: **TinyMCE** self-hosted (tanpa API key). Tabel: **DataTables** (BS5, server-side). Grafik: **Chart.js 4**. Kalender: **FullCalendar 6** (desktop) + list (mobile). Admin: **Sneat Free**. Ikon: Bootstrap Icons. | **Final** |
| OQ-18 | Versi database. | MariaDB 10.4+ / MySQL 5.7+, `utf8mb4`. | **Final** |
| OQ-19 | K10 "hak akses di level jenis konten + peran" tidak tercermin di matriks file 05. | Matriks file 05 yang berlaku; semua peran mengelola semua jenis konten; hanya Super Admin yang mengaktif/nonaktifkan jenis konten. | **Final** |
| OQ-20 | Mekanisme tombol "Cek Link" Drive. | Server melakukan satu HTTP HEAD/GET ke `view_url` (timeout 10 detik) dan menyimpan `status_link`; tidak ada pengecekan otomatis terjadwal. | **Final** |
| OQ-21 | Nama pejabat seed berasal dari referensi 2021 (+ Kepala Madrasah 2026). Perlu verifikasi jabatan/nama terkini; tulisan "Humasy" kemungkinan typo "Humas". | Seed dipakai apa adanya, bertanda `is_mockup`; "Humasy" diperbaiki menjadi "Humas" di seed. | Menunggu data |
| OQ-22 | **Kontrak integrasi.** Butuh: contoh JSON endpoint WP (RKX API Studio), format data SAPA (API atau scraping), daftar metrik awal. | Tahap 6–7 memakai adapter dengan antarmuka tetap dan data dummy. | Menunggu data |
| OQ-23 | **Desain.** Butuh logo/favikon mandiri; palet warna dan referensi visual. | Pemilik memberi screenshot portal sebagai referensi palet; rincian swatch ada di file 14. Logo/favikon mandiri tetap menunggu. | **Sebagian dijawab** |
| OQ-24 | Hak akses yang belum ada di matriks asli: Pengaturan Beranda, CRUD metrik SAPA, Cek Link Drive, Tandai terverifikasi, kelola redirect, SEO global, Backup. | Lihat file 05 (baris bertanda †): Pengaturan Beranda, Cek Link, Tandai terverifikasi = Super Admin + Operator; selebihnya Super Admin saja. | **Final** |
| OQ-25 | Sejarah singkat madrasah (file 01) tidak punya halaman di Excel. | Dimasukkan sebagai bagian "Tentang Madrasah" di halaman 2.A Profil PPID. | **Final** |
