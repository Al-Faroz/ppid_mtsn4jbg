# 01 — Product Overview

**Versi:** 0.2.0-draft | **Tanggal:** 22 Desember 2026  
**Status:** Baseline produk V1; keputusan pemilik Tahap 2 dan keputusan tambahan 22-12-2026 telah direkonsiliasi.  
**Batas:** CMS LT (LematTeles), bukan CMS PPID.

## 1. Ringkasan produk
CMS LT dirumuskan sebagai Content Management System untuk mengelola halaman dan konten situs web melalui area pengelola. Pengelola mengatur navigasi terpisah dari halaman, menyusun isi halaman menggunakan blok Teks Kaya dan referensi Objek, serta mengelola Objek reusable melalui Object Library/Object Manager. Halaman yang memenuhi status publikasi disajikan kepada pengunjung.

Rumusan ini diturunkan dari keputusan Page Editor, Navigation Manager, Page Manager, dan Object Manager pada 22 Desember 2026. CMS LT ditetapkan untuk mengelola satu website (single-site). Identitas organisasi/situs dan deployment masih terbuka.

## 2. Masalah dan tujuan
Pengelolaan halaman, navigasi, dan komponen konten membutuhkan alur yang saling terhubung tetapi tidak saling mengunci. Halaman tidak harus selalu tampil di navigasi. Konten berulang perlu dikelola sebagai instance Objek reusable. Penyusunan halaman perlu berbasis blok dengan editor teks yang memadai.

Tujuan:
1. Mengelola halaman secara terpisah dari Menu/Submenu.
2. Menyediakan Page Editor berbasis blok untuk Teks Kaya dan Objek.
3. Menyediakan Object Library/Object Manager bagi 14 jenis Objek yang disetujui sebagai arah produk.
4. Memungkinkan satu instance Objek digunakan pada beberapa halaman, dengan informasi dampak sebelum perubahan.
5. Menyediakan preview dan rendering halaman publik.
6. Menjaga integritas data, otorisasi server-side, sanitasi konten, dan validasi sumber eksternal.

Hasil yang diharapkan: halaman dapat dibuat tanpa navigasi; Menu/Submenu dan blok dapat disusun ulang; Objek reusable tidak diduplikasi tak terkendali; pengunjung hanya melihat halaman yang tersedia untuk publik; operasi penyusunan memiliki alternatif non-drag-and-drop. Target kuantitatif belum ditetapkan.

## 3. Aktor
| Aktor | Interaksi | Status |
|---|---|---|
| Pengunjung publik | Membaca halaman yang dipublikasikan | Aktor publik |
| Administrator Sistem | Mengelola akun, role/permission, konfigurasi sistem | Keputusan disetujui |
| Pengelola Konten | Mengelola halaman, navigasi, blok, media, dan Objek; dapat menerbitkan dan menghapus konten | Keputusan disetujui |

Dua role internal CMS LT adalah Administrator Sistem dan Pengelola Konten. Pengunjung publik bukan role pengelola. Tidak ada role Penulis/Editor/Reviewer terpisah pada baseline ini.

## 4. Ruang lingkup baseline
- Area pengelola dengan autentikasi dan otorisasi.
- Navigation Manager: tree Menu/Submenu, CRUD, status aktif, reorder, pemindahan Submenu antar-Menu; Menu dan Submenu dapat mengarah ke Page, internal URL, atau external URL.
- Page Manager: daftar dan pengelolaan halaman terpisah dari navigasi, metadata dasar, status, SEO V1 otomatis, Trash/restore, preview Draft tersimpan, akses ke editor.
- Page Editor: Editor.js sebagai builder blok; CKEditor 5 untuk blok Teks Kaya; tambah, edit, urut, nonaktifkan, dan lepas/hapus blok sesuai aturan.
- Object Library/Object Manager untuk 14 jenis Objek dengan lifecycle Draft → Aktif → Nonaktif.
- Preview hanya dari Draft yang sudah tersimpan dan rendering halaman publik.
- Pengelolaan data/item/sumber sesuai karakteristik tiap Objek.
- Validasi server-side, otorisasi, sanitasi konten, validasi URL/sumber eksternal, dan konsistensi relasi.

### Katalog 14 jenis Objek
| No. | Jenis |
|---:|---|
| 1 | CTA Button |
| 2 | Datatable |
| 3 | Grafik |
| 4 | Statistik |
| 5 | Kalender |
| 6 | Album Foto Google Drive |
| 7 | Embed Internal |
| 8 | Embed HTML |
| 9 | FAQ / Tanya Jawab |
| 10 | Document Library / Pustaka Dokumen |
| 11 | Video / Video Gallery |
| 12 | Pengumuman / Announcement |
| 13 | Testimoni / Ulasan |
| 14 | Card Collection / Kumpulan Kartu |

Jenis dan jumlah di atas disetujui sebagai arah produk, bukan klaim implementasi. Field, provider, format file, batas item, dan perilaku detail ditetapkan saat desain domain.

### Di luar baseline / belum disepakati
Multi-site/multi-tenant; workflow editorial berjenjang; kolaborasi real-time; komentar internal; formulir publik; ticketing; e-commerce/pembayaran; membership; aplikasi mobile native; API headless; analitik pengunjung; newsletter/notifikasi pemasaran; impor/migrasi massal. Tidak boleh dianggap wajib tanpa keputusan baru.

## 5. Prinsip produk
- Page dan Navigation terpisah; Page dapat ada tanpa Menu/Submenu.
- Isi Page tersusun dari blok Teks Kaya dan referensi Objek.
- Instance Objek reusable; perubahan memperlihatkan dampak halaman yang menggunakan.
- Placement blok berbeda dari instance; melepas placement tidak menghapus instance.
- Drag-and-drop memiliki alternatif tombol/keyboard.
- Validasi dan otorisasi dilakukan di server; HTML dan URL eksternal dibatasi.
- Data simulasi tidak boleh tampil sebagai data produksi; gunakan empty state bila belum ada data.
- Status simpan, preview, publikasi, integrasi, dan error harus jelas.

## 6. Teknologi dan integrasi
Arah produk yang telah disetujui: Editor.js sebagai block builder, CKEditor 5 untuk Rich Text, SortableJS untuk Navigation/item ordering, Bootstrap 5 sebagai UI baseline, serta katalog 14 jenis Objek. Ini bukan bukti dependency sudah dipasang.

Baseline teknis yang direkomendasikan pada Tahap 3 dan dipakai sebagai dasar rancangan Tahap 4–5:
- Backend: CodeIgniter 4.7.7; runtime minimum PHP 8.2.
- Database: MySQL 8.4 LTS, InnoDB, utf8mb4.
- Frontend build: Vite 8.x; JavaScript ES modules, TypeScript untuk modul kompleks.
- Public rendering: server-side rendering.
- Media: persistent local filesystem di luar webroot melalui Storage Adapter.
- Deployment: cPanel 138.0.46, Apache/LiteSpeed sesuai konfigurasi hosting; HTTPS; Node.js hanya pada build.

Status CodeIgniter, MySQL, Vite, dan pola media adalah rekomendasi baseline teknis, bukan persetujuan eksplisit pemilik. Versi, lisensi, compatibility, dan security advisory dikunci ulang saat scaffold. CKEditor 5 memerlukan keputusan jalur lisensi sebelum distribusi/produksi. Google Drive, YouTube, dan embed hanya digunakan pada jenis terkait dengan provider allowlist dan validasi sumber aman.

CMS LT tidak mewarisi stack, schema, atau requirement PPID secara otomatis. PHP 8.2 adalah kompatibilitas lokal XAMPP; PHP 8.2 mencapai akhir security support 31 Desember 2026 sehingga production sebaiknya memakai PHP 8.4.1+ jika tersedia. cPanel 138.0.46 adalah versi panel; ketersediaan PHP/MySQL ditentukan provider/administrator hosting.

## 7. Constraint dan isu terbuka
| Topik | Status |
|---|---|
| Cakupan situs | Satu website (single-site), disetujui |
| Workflow publikasi | Sederhana: Draft dan Terbit, tanpa approval berjenjang |
| Hak Pengelola Konten | Dapat menerbitkan dan menghapus konten secara langsung, disetujui |
| Identitas organisasi/situs | Belum diputuskan |
| Akun dan autentikasi | Belum diputuskan |
| Role internal | Administrator Sistem dan Pengelola Konten, disetujui |
| Hak publish/delete Pengelola Konten | Diizinkan langsung, disetujui |
| Status halaman/publikasi | Draft dan Terbit; workflow sederhana disetujui |
| SEO V1 | Disetujui: Title/Description otomatis dengan override; canonical dan robots otomatis; OG image manual |
| Backend/runtime | Rekomendasi CI4 4.7.7 / PHP 8.2; persetujuan teknologi masih diperlukan |
| Database | Rekomendasi MySQL 8.4 LTS; kompatibilitas hosting diverifikasi sebelum deployment |
| Hosting/deployment | cPanel 138.0.46; Apache/LiteSpeed sesuai konfigurasi provider. Paket, PHP/MySQL tersedia, kapasitas dan konfigurasi dikelola pemilik |
| Volume dan target performa | Belum diputuskan |

## 8. SEO V1
SEO V1 dibuat sederhana agar tidak membebani pengelola:
- SEO Title default mengikuti judul Page; tersedia override manual.
- Meta Description default memakai Summary; bila kosong, sistem mengambil teks awal konten yang dibersihkan dari HTML; tersedia override manual.
- Slug dibuat dari judul saat Page dibuat, dapat diedit, dan tidak berubah otomatis saat judul berikutnya berubah.
- Canonical URL dihitung otomatis dari base URL situs dan slug; tidak ada field override pada V1.
- Page Terbit default index,follow; Draft/Trash/preview noindex. Preview juga no-store.
- Open Graph Title/Description mengikuti SEO Title/Description; Open Graph Image dipilih manual dari Media Library.
- Twitter/X Card mengikuti metadata Open Graph.

## 9. Ukuran keberhasilan
Alur utama dapat dilakukan aktor berhak; data tetap konsisten; halaman publik sesuai status dan susunan tersimpan; tidak ada konten rekaan; hasil dibuktikan dengan pengujian dan acceptance terpisah.

## 10. Sumber
Catatan_siANJING_ke-2.md §§2, 10–15 (Editor.js + CKEditor 5, 14 Objek, Navigation/Page Manager, drag-and-drop, Object Manager); Master_Dokumen_Utama.md §§4–13; snapshot kode CMS lama sebagai referensi historis, bukan requirement otomatis.
