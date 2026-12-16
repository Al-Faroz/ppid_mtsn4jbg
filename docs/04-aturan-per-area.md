# 04 — Aturan Per Area

> Versi 2.0 · Hal yang masih menunggu keputusan ditandai (OQ-xx).

## 4.1 Beranda (Landing Page)

- Slot tetap: hero, statistik SAPA, grid post WP, CTA SAPA.
- Admin mengisi konfigurasi: teks hero, jumlah artikel WP, tag/kategori WP, metrik SAPA yang ditampilkan (`sapa_metrik.tampil_beranda`), URL SAPA.
- Komposisi slot dikunci desain; perubahan = developer.
- Menu admin tersendiri: **Pengaturan Beranda**.
- Di manajemen halaman, Beranda tampil **read-only** dengan penanda "Landing"; tidak bisa dihapus.
- URL: `/` (slug `beranda` dialihkan 301 ke `/`).

## 4.2 Halaman Dinamis

- Halaman = susunan objek via referensi; template `default`: judul, breadcrumb, pengantar (`halaman.ringkasan`), objek berurutan.
- Jenis konten menentukan objek yang diizinkan (file 03).
- Alur: buat halaman → pilih jenis konten → tambah objek → atur urutan → atur konfigurasi → aktifkan → publish.
- Perubahan objek reusable berdampak ke semua halaman pemakainya (ada peringatan, file 03 §3.6).
- Objek berurutan dengan `tab_label` override yang sama dirender sebagai tab (dipakai 6.D, OQ-13).

## 4.3 Menu & Navigasi

- Menu = entitas CMS; sub-menu satu level.
- Menu dengan sub-menu tidak punya halaman langsung; menu tanpa sub-menu menunjuk satu halaman (Beranda, Regulasi).
- Menu/sub-menu **tidak punya slug**; URL = `/{halaman.slug}` (OQ-02).
- Nonaktif = tidak tampil, data tetap.
- Hapus menu = soft delete, cascade ke sub-menu, halaman tetap.
- Navigasi dibangun dari menu + sub-menu aktif, urut berdasarkan `urutan`; sub-menu yang halamannya nonaktif/terhapus/draft tidak tampil.
- Hanya Super Admin yang mengelola menu.

## 4.4 Integrasi Google Drive

- Dokumen (PDF, docx, xlsx) di Drive dengan akses "anyone with link" (tanggung jawab admin).
- Admin menempel URL; CMS mengekstrak ID dan membentuk `view_url`/`download_url` (aturan di file 13).
- CMS menyimpan metadata di tabel `file`.
- Mode tampil per objek: pratinjau inline (embed Drive viewer) atau unduh.
- Tombol **Cek Link** (admin): satu request ke `view_url`, timeout 10 detik, hasil disimpan di `status_link` (OQ-20). Tidak ada pengecekan otomatis terjadwal.
- Link mati di frontend: tampil state error ramah, bukan error teknis.
- Tidak ada OAuth, tidak ada API Drive.

## 4.5 Gambar & Media di Hosting

- Gambar di `uploads/` (struktur: file 12 §12.6).
- Upload: jpg/png/webp, maks 2 MB, validasi MIME, re-encode (GD/Imagick), nama acak.
- Featured image WP di-cache ke `uploads/wp-cache/` (maks 800 px); placeholder jika tidak ada.
- Logo/favicon di `uploads/branding/`.
- `.htaccess` di `uploads/` memblokir eksekusi PHP.
- Tidak ada upload file dokumen ke server.

## 4.6 Integrasi WordPress API

- WP API **live + cache** (bukan mirror). Plugin WP: **RKX API Studio** (endpoint kustom).
- Endpoint: `/wp-json/rkx-api-studio/v1/{nama-endpoint}` (kontrak: file 13).
- Field: id, title, excerpt, link, date, featured image URL.
- Cache file CI4, TTL dari Setting (default 900 detik). Data ringkas juga disalin ke `wp_cache_post` (untuk search).
- Fallback: cache lama → empty state.
- Beranda: grid N artikel + tautan "Lihat semua berita" ke portal WP (`wp_atribusi_url`). **Tidak ada halaman Berita di CMS** (OQ-03).
- Klik kartu → redirect ke WP (tanpa halaman detail di CMS).
- Atribusi: "Sumber: Portal Berita Madrasah" + link.
- Tombol **Sinkronkan Sekarang** di admin: hapus cache + panggil API + catat `wp_log_sinkron`.
- Timeout 10 detik, validasi respons, `rel="noopener noreferrer"`.

## 4.7 Integrasi SAPA (Mirror)

- SAPA = mirror snapshot (tanpa riwayat) + sinkron terjadwal (harian, web-cron) + manual.
- Metrik dinamis: admin menambah/mengubah/menghapus `sapa_metrik`.
- Adapter dengan antarmuka tetap; implementasi API atau scraping menunggu OQ-22 (file 13).
- Beranda: grafik bar + angka besar untuk metrik terpilih; tampil tanggal sinkron terakhir.
- Fallback: data lama tetap tampil; empty state jika belum pernah sinkron.
- Tombol akses SAPA = link eksternal dari Setting.

## 4.8 Link Eksternal

- Permohonan, keberatan, pengaduan, kotak lapor, buku tamu, SAPA = tombol/link; kunci Setting di file 11 §11.6.
- `rel="noopener noreferrer"`, tab baru opsional, disclaimer "Anda akan keluar dari situs PPID" (opsional).
- Validasi URL: hanya `http`/`https`; tolak `javascript:` dan skema lain.
- Tombol tersembunyi jika URL kosong.

## 4.9 Workflow Konten & Soft Delete

- Status: **Draft**, **Publish**; soft delete lewat `deleted_at`.
- Operator langsung publish (tanpa approval).
- Soft delete: tidak tampil publik, bisa dipulihkan; pulihkan mengosongkan `deleted_at` dan status dipilih admin.
- Hapus permanen: hanya Super Admin.
- Audit log: siapa, kapan, aksi, entitas, ringkasan; **tanpa isi lama**. Retensi 1 tahun; Super Admin dapat menghapus log.
- Admin: filter "Tampilkan yang terhapus", tombol Pulihkan/Hapus Permanen, daftar "Belum diverifikasi" (`is_mockup`).

## 4.10 Kategori Data & Tahun

- Taxonomy dinamis; admin tambah/ubah/hapus.
- Item konten: kategori many-to-one; tahun many-to-one, opsional (menurut jenis konten).
- Hapus ditolak jika masih dipakai; soft delete jika tidak. Nonaktif = tidak muncul di form baru, data lama tetap.
- Filter frontend: dropdown tahun + kategori di halaman yang mendukung (kategori disembunyikan bila dikunci objek). Default: tahun terbaru, kategori "Semua".

## 4.11 Search Global

- Cakupan: halaman, item konten, artikel WP (lewat `indeks_pencarian`). File Drive hanya lewat judul metadata.
- `LIKE`, multi-kata AND, case-insensitive; tanpa regex/fuzzy/stemming.
- Urutan: cocok di judul > ringkasan > isi, lalu tanggal terbaru.
- Halaman `/search?q={kata}` + paginasi (default 10); kotak pencarian di header semua halaman.
- Sanitasi input, binding parameter, tanpa CAPTCHA.
- Setting: aktif/nonaktif, jumlah per halaman, cakupan WP, minimal karakter.

## 4.12 SEO & Redirect

- Per halaman: meta title, description, keywords, OG, canonical, robots; default otomatis dari judul + ringkasan.
- `sitemap.xml` otomatis (di-cache dengan TTL, diperbarui saat konten berubah); `robots.txt` menunjuk sitemap.
- Ubah slug → redirect 301 otomatis (aturan anti-loop: file 12 §12.5).
- Canonical untuk halaman duplikat dan variasi filter.
- Open Graph + Twitter Card otomatis + override; default global di Setting.

## 4.13 Responsif

- Bootstrap 5, mobile-first. Breakpoint: xs <576, sm ≥576, md ≥768, lg ≥992, xl ≥1200, xxl ≥1400.
- Navigasi: hamburger di mobile, horizontal di desktop.
- Grid post: 1 kolom mobile, 2 tablet, 3 desktop. Galeri: 1–2 mobile, 3–4 desktop.
- Datatable dan tabel statis: scroll horizontal di mobile. Kalender: list di mobile. Tree: scroll/collapse di mobile.
- Accordion/tab: accordion di mobile. Langkah-langkah: vertikal di mobile.
- Form (admin): lebar penuh, label di atas.
- Gambar: `max-width: 100%`, tinggi auto, lazy load. Video: 16:9 responsif.
- Tipografi: body min 16 px; touch target min 44 px; viewport meta wajib.

## 4.14 Keamanan

- Autentikasi: **CodeIgniter Shield**; password hash bcrypt/argon2; session HttpOnly/Secure/SameSite; wajib HTTPS.
- Login throttling 5 kali per 15 menit; session idle 30 menit, absolut 8 jam.
- RBAC: filter Shield (`authAdmin` = `session` + `group:superadmin,operator`; `roleSuperAdmin` = `group:superadmin`) **dan** cek di controller.
- CSRF di semua form + AJAX. XSS: `esc()`/`esc_attr()` di view; rich text disanitasi **HTMLPurifier (wajib)**. SQL: Query Builder + binding.
- Upload gambar: validasi MIME, re-encode, `.htaccess` blokir PHP.
- `.env` dan kode aplikasi tidak boleh bisa diakses web (file 06); production mode (error tidak tampil).
- Header: `X-Content-Type-Options: nosniff`, `X-Frame-Options`, `Referrer-Policy`; CSP opsional.
- Link eksternal: noopener noreferrer, validasi URL. Web-cron dilindungi token (`hash_equals`).
- Audit log: semua aksi admin, retensi 1 tahun.

## 4.15 Halaman Detail Item

- Rute publik `/informasi/{item.slug}` untuk item pada Datatable `mode_aksi = detail` dan pada Post (OQ-07).
- Tampil: judul, kategori, tahun, tanggal, ringkasan, isi, tombol file (jika ada). Item draft/terhapus → 404.
- Bukan halaman detail Berita (itu tetap di WP).

## 4.16 Halaman Sistem

- Halaman error 403, 404, 500 bertema situs; 500 tidak menampilkan detail teknis.
- Mode pemeliharaan sederhana (opsional): Super Admin menyalakan lewat Setting.
