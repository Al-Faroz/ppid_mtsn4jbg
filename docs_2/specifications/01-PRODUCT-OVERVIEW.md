# 01 — Product Overview

**Versi:** 0.2.0-draft | **Tanggal:** 22 Desember 2026  
**Status:** Baseline Tahap 2; menunggu persetujuan pemilik.  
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
- Navigation Manager: tree Menu/Submenu, CRUD, status aktif, reorder, pemindahan Submenu antar-Menu, pemilihan tujuan halaman.
- Page Manager: daftar dan pengelolaan halaman terpisah dari navigasi, metadata dasar, status, preview, akses ke editor.
- Page Editor: Editor.js sebagai builder blok; CKEditor 5 untuk blok Teks Kaya; tambah, edit, urut, nonaktifkan, dan lepas/hapus blok sesuai aturan.
- Object Library/Object Manager untuk 14 jenis Objek.
- Preview dan rendering halaman publik.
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
Editor.js dan CKEditor 5 disetujui sebagai arah rancangan, bukan bukti dependency telah dipasang. Pemetaan dependency per jenis Objek tercatat di Catatan_siANJING_ke-2.md sebagai baseline kandidat; versi, lisensi, kompatibilitas, dan konfigurasi final harus diverifikasi. Google Drive, YouTube, dan embed digunakan hanya pada jenis terkait dengan validasi sumber aman.

Framework/backend, database, hosting, runtime, dan deployment CMS LT belum ditetapkan. Stack PPID tidak otomatis diwariskan.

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
| SEO metadata/redirect | Belum dipastikan sebagai scope LT |
| Hosting/runtime/database | Belum diputuskan |
| Volume dan target performa | Belum diputuskan |

## 8. Ukuran keberhasilan
Alur utama dapat dilakukan aktor berhak; data tetap konsisten; halaman publik sesuai status dan susunan tersimpan; tidak ada konten rekaan; hasil dibuktikan dengan pengujian dan acceptance terpisah.

## 9. Sumber
Catatan_siANJING_ke-2.md §§2, 10–15 (Editor.js + CKEditor 5, 14 Objek, Navigation/Page Manager, drag-and-drop, Object Manager); Master_Dokumen_Utama.md §§4–13; snapshot kode CMS lama sebagai referensi historis, bukan requirement otomatis.
