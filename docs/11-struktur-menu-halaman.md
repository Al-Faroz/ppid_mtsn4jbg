> **ARSIP / BUKAN SEED KONTEN BARU:** Dokumen ini adalah rancangan lama v2.4. Pemilik proyek menyusun rancangan isi website baru secara terpisah. Jangan gunakan daftar/isi seed di bawah sebagai konten final atau seed baru. Acuan sistem: [MASTER-CMS-v3.0.md](MASTER-CMS-v3.0.md).

# 11 — Struktur Menu & Halaman (ARSIP v2.4) (Seed dari Excel)

> **Status:** v2.4 — daftar awal/seed dari `Draft_Final_PPID.xlsx` (Sheet1, 35 baris), diselaraskan dengan keputusan CMS terbaru.
> File ini menjadi **acuan seed** menggantikan Excel. Jika berbeda dengan Excel, **file ini yang berlaku**.
> Kolom Jenis Konten dan objek awal adalah **pemetaan seed** untuk membantu pengelola memulai. Keduanya bukan batasan editor; semua isi dapat diedit setelah aplikasi berjalan. Gambar resmi yang belum tersedia harus diunggah pengelola dan tidak boleh dibuat-buat.

## 11.1 Ringkasan

| Item | Jumlah |
|---|---|
| Grup menu | 8 |
| Halaman total | 35 (1 landing + 34 dinamis) |
| Sub-menu (punya kode, mis. 2.A) | 33, di bawah 6 grup (Profil, Daftar Informasi, Informasi Publik, Layanan Informasi, Standar Layanan, Kontak dan Fasilitas) |
| Menu langsung ke halaman (tanpa sub-menu) | 2 — Beranda, Regulasi |

## 11.2 Pemetaan historis teks "Jenis Konten" Excel

Tabel berikut dokumentasi asal pemetaan dari Excel, bukan konfigurasi izin editor. Kolom/registry lama tetap ada sementara untuk kompatibilitas dan tidak menjadi aturan runtime.

| Teks di Excel | Kode registry | Catatan |
|---|---|---|
| Dashboard | `landing` | Beranda |
| Page (Full Text) | `fulltext` | |
| Page (Full Text, file) | `fulltext_file` | |
| Page (Full Text, foto) | `fulltext_foto` | |
| Page (Full Text, tabel) | `fulltext_tabel` | |
| Page (Full Text) + Form / Page (Form) | `fulltext_link` | Form = tombol link eksternal (OQ-01) |
| Page (Full Text, foto) + Form | `fulltext_foto_link` | OQ-01 |
| Page (tree diagram) | (metadata legacy) | Halaman Struktur Organisasi memakai gambar resmi |
| Page (file PDF) / (file PDF/gambar) | Datatable dengan dokumen | Dokumen adalah lampiran item, bukan objek kontainer |
| Page (datatable to page) | `datatable` + `mode_aksi = detail` | Klik baris → halaman detail item (OQ-07) |
| Page (datatable to File/Download) | `datatable` + `mode_aksi = file` | Klik baris → buka/unduh file Drive |
| Page (Post) | Datatable tanpa dokumen | “Daftar Pengumuman” adalah nama kumpulan, bukan jenis objek |
| Page (tabel/kalender) | `kalender` | Desktop: kalender; mobile: list |
| Belum ditentukan | `placeholder` | |

## 11.3 Seed Menu

| Kode | Menu | Urutan | Punya sub-menu | Halaman langsung |
|---|---|---|---|---|
| 1 | BERANDA | 1 | Tidak | `beranda` |
| 2 | PROFIL | 2 | Ya (6) | — |
| 3 | DAFTAR INFORMASI | 3 | Ya (2) | — |
| 4 | INFORMASI PUBLIK | 4 | Ya (8) | — |
| 5 | REGULASI | 5 | Tidak | `regulasi` |
| 6 | LAYANAN INFORMASI | 6 | Ya (6) | — |
| 7 | STANDAR LAYANAN | 7 | Ya (6) | — |
| 8 | KONTAK DAN FASILITAS | 8 | Ya (5) | — |

Aturan: menu yang punya sub-menu **tidak** memiliki halaman langsung (hanya dropdown). Menu tanpa sub-menu menunjuk langsung ke satu halaman.

## 11.4 Seed Halaman

Kolom **Kat.** dan **Thn.** = nilai awal filter pada Objek Datatable/Kalender, bukan nilai terkunci; pengelola dapat mengubahnya di editor.

| Kode | Halaman | Slug (= URL `/{slug}`) | Metadata pemetaan (legacy) | Kat. | Thn. | Objek awal yang dapat diedit |
|---|---|---|---|---|---|---|
| 1 | Beranda | `beranda` (tampil di `/`) | `landing` | – | – | Slot tetap: hero, statistik SAPA, grid post WP, CTA SAPA |
| 2.A | Profil PPID | `profil-ppid` | `fulltext` | – | – | Teks Kaya |
| 2.B | Profil Pejabat | `profil-pejabat` | `fulltext` | – | – | Teks Kaya dan Gambar (diisi/diperbarui operator) |
| 2.C | Visi, Misi, dan Moto | `visi-misi-moto` | `fulltext` | – | – | Teks Kaya |
| 2.D | Tugas dan Fungsi | `tugas-fungsi` | `fulltext` | – | – | Teks Kaya |
| 2.E | Struktur Organisasi | `struktur-organisasi` | (pemetaan lama) | – | – | Teks Kaya, Gambar resmi Struktur Organisasi |
| 2.F | SK Tim Pengelola PPID | `sk-tim-pengelola-ppid` | (pemetaan lama) | – | Ya | Teks Kaya, Datatable dengan dokumen |
| 3.A | Daftar Informasi Publik (DIP) | `daftar-informasi-publik` | (pemetaan lama) | Semua | Ya | Datatable tanpa dokumen, sumber: semua item publish |
| 3.B | Daftar Informasi yang Dikecualikan (DIK) | `daftar-informasi-dikecualikan` | (pemetaan lama) | Dikecualikan | Ya | Datatable tanpa dokumen + kolom dasar pengecualian (opsional) |
| 4.A | Informasi Berkala | `informasi-berkala` | `datatable` (file) | Berkala | Ya | Datatable |
| 4.B | Informasi Serta Merta | `informasi-serta-merta` | (pemetaan lama) | Serta Merta | Ya | Datatable tanpa dokumen; nama kumpulan “Daftar Pengumuman” |
| 4.C | Informasi Tersedia Setiap Saat | `informasi-setiap-saat` | `datatable` (detail) | Setiap Saat | Ya | Datatable |
| 4.D | Rencana dan Anggaran | `rencana-anggaran` | `datatable` (file) | Berkala | Ya | Datatable |
| 4.E | Laporan | `laporan` | `datatable` (file) | Berkala | Ya | Datatable |
| 4.F | Agenda Kegiatan | `agenda-kegiatan` | `kalender` | Berkala | Ya | Kalender |
| 4.G | Statistik Madrasah | `statistik-madrasah` | (pemetaan lama) | – | – | Teks Kaya, Number Card Content dan/atau Grafik manual; nilai hanya setelah diverifikasi |
| 4.H | Pengadaan Barang/Jasa | `pengadaan-barang-jasa` | `datatable` (file) | Berkala | Ya | Datatable — **nonaktif** (OQ-09) |
| 5 | Regulasi | `regulasi` | `datatable` (file) | Setiap Saat | Ya | Datatable |
| 6.A | Tata Cara Permohonan Informasi | `tata-cara-permohonan` | `fulltext_link` | – | – | Teks Kaya, Tombol CTA (link permohonan) |
| 6.B | Tata Cara Pengajuan Keberatan | `tata-cara-keberatan` | `fulltext_link` (OQ-11) | – | – | Teks Kaya, Tombol CTA (link keberatan) |
| 6.C | Tata Cara Sengketa Informasi | `tata-cara-sengketa` | `fulltext` | – | – | Teks Kaya |
| 6.D | SOP Layanan | `sop-layanan` | `datatable` (file) | Setiap Saat | Ya | Datatable ×2, tab: "SOP Layanan Informasi Publik" dan "SOP Unit Lain" (OQ-13) |
| 6.E | Tata Cara Pengaduan Masyarakat dan Whistleblowing | `tata-cara-pengaduan` | `fulltext_link` (OQ-11) | – | – | Teks Kaya, Tombol CTA (link pengaduan) |
| 6.F | Layanan Ramah Disabilitas dan Kelompok Rentan | `layanan-ramah-disabilitas` | `fulltext_foto` | – | – | Teks Kaya dan satu atau beberapa Objek Gambar |
| 7.A | Maklumat Pelayanan | `maklumat-pelayanan` | (pemetaan lama) | – | – | Datatable dengan dokumen |
| 7.B | Jadwal Pelayanan | `jadwal-pelayanan` | `fulltext_tabel` | – | – | Teks Kaya dan Datatable tanpa dokumen |
| 7.C | Biaya/Tarif Layanan | `biaya-layanan` | `fulltext` | – | – | Teks Kaya |
| 7.D | Standar Pelayanan | `standar-pelayanan` | (pemetaan lama) | – | – | Datatable dengan dokumen |
| 7.E | Arah Kebijakan Layanan | `arah-kebijakan-layanan` | `fulltext` | – | – | Teks Kaya |
| 7.F | (Strategi dan Metode PPEM) | `strategi-metode` | `placeholder` | – | – | Teks Kaya berisi pemberitahuan — **nonaktif** (OQ-10) |
| 8.A | Kontak dan Kanal Layanan | `kontak` | `fulltext` | – | – | Teks Kaya (data dari Setting: alamat, email, telepon, sosial media) |
| 8.B | Kotak Lapor | `kotak-lapor` | `fulltext_link` | – | – | Teks Kaya, Tombol CTA (link kotak lapor) |
| 8.C | Ruang Layanan dan Buku Tamu | `ruang-layanan-buku-tamu` | `fulltext_foto_link` | – | – | Teks Kaya, Objek Gambar, Tombol CTA (link buku tamu) |
| 8.D | Papan Informasi dan Kehadiran Pejabat | `papan-informasi` | `fulltext_foto` | – | – | Teks Kaya dan Objek Gambar |
| 8.E | Media Informasi Offline | `media-informasi-offline` | `fulltext_foto` | – | – | Teks Kaya dan Objek Gambar |

## 11.5 Arahan isi seed per halaman

Semua isi seed adalah contoh awal yang fleksibel dan bertanda `is_mockup = 1` (lihat 12 dan 07). Pengantar disimpan di `halaman.ringkasan` dan tampil di bawah judul. Isi netral; tidak mengklaim fakta/angka/dasar hukum yang belum diverifikasi. Baris dokumen berada dalam Datatable, bukan pada objek File Dokumen tersendiri.

| Kode | Arahan isi |
|---|---|
| 1 | Hero: sambutan singkat PPID MTsN 4 Jombang. Statistik SAPA dan grid WP tampil dari integrasi (kosong/empty state jika belum sinkron). Tombol akses SAPA dari Setting. |
| 2.A | Pengertian singkat PPID di madrasah dan peran PPID (tanpa menyebut pasal/angka spesifik). |
| 2.B | Profil Kepala Madrasah dan Kepala TU dari `struktur_organisasi` (flag `tampil_profil`). |
| 2.C | Visi dari file 01. Misi dan moto: teks placeholder relevan, wajib diverifikasi. |
| 2.D | Tugas dan fungsi PPID secara umum (layanan informasi, dokumentasi, pengelolaan daftar informasi). |
| 2.E | Gambar bagan resmi diunggah pengelola. Jangan menggambar atau mengarang bagan; sementara tampilkan pesan konten belum tersedia. Data profil pejabat tetap dikelola di `struktur_organisasi` dan tidak menggantikan gambar bagan. |
| 2.F | Teks pengantar SK Tim Pengelola; file Drive diisi admin. |
| 3.A | Pengantar: klasifikasi informasi berdasarkan sifat keterbukaan (Berkala, Serta Merta, Setiap Saat, Dikecualikan). |
| 3.B | Pengantar: informasi yang dikecualikan beserta dasar pengecualian (jika diisi). |
| 4.A | Pengantar jenis informasi berkala: profil madrasah, program dan kegiatan, program strategis, ringkasan kegiatan, ringkasan laporan keuangan. |
| 4.B | Pengantar: pengumuman penting yang mendesak (bencana, wabah, gangguan layanan), **bukan** berita kegiatan rutin. |
| 4.C | Pengantar informasi yang tersedia setiap saat. |
| 4.D | Pengantar: Renstra, DIPA, Rencana Kerja tahunan, anggaran pengelolaan informasi publik. |
| 4.E | Pengantar: laporan kinerja, keuangan, LHKPN, BMN, laporan tahunan PPID, laporan layanan informasi per semester, Monev, LPJ kegiatan, rekap pelanggaran disiplin. |
| 4.F | Pengantar: kalender kegiatan/kerja madrasah tahun berjalan. |
| 4.G | Pengantar "Madrasah dalam Angka" dan slot Number Card Content/Grafik yang diisi manual. Nilai contoh tetap mockup sampai sumber angka diverifikasi; data SAPA tidak dipakai di halaman ini. |
| 4.H | Pengantar pengadaan. Halaman dibuat tetapi nonaktif sampai pengelola mengonfirmasi. |
| 5 | Pengantar produk hukum dan MOU: UU, PMA, KMA, edaran, keputusan, juknis. |
| 6.A | Langkah permohonan informasi publik (daftar bernomor), plus tombol formulir permohonan online (link eksternal). |
| 6.B | Langkah pengajuan keberatan, termasuk alasan pengajuan keberatan. |
| 6.C | Langkah permohonan penyelesaian sengketa informasi. |
| 6.D | Dua tab: SOP layanan informasi publik; SOP layanan unit lain di madrasah. |
| 6.E | Langkah pengaduan masyarakat dan whistleblowing. |
| 6.F | Akses layanan bagi penyandang disabilitas dan kelompok rentan, offline dan online. |
| 7.A | Pengantar maklumat; file Drive diisi admin. |
| 7.B | Tabel hari, jam, dan waktu layanan (isi tabel contoh, wajib diverifikasi). |
| 7.C | Informasi biaya layanan; **tulis tegas jika gratis** (hanya setelah diverifikasi pengelola). |
| 7.D | Pengantar; file standar pelayanan diisi admin. |
| 7.E | Arah kebijakan layanan madrasah (umum, tanpa klaim spesifik). |
| 7.F | Placeholder: "Halaman ini sedang disiapkan." |
| 8.A | WhatsApp/SMS, email, media sosial (Instagram, YouTube, X, dll.), dan alamat madrasah dari Setting. |
| 8.B | Penjelasan kotak lapor (saran, pengaduan) + tombol link. |
| 8.C | Penjelasan ruang layanan, SK pengelola layanan, buku tamu elektronik (link) + galeri foto. |
| 8.D | Penjelasan papan informasi dan papan kehadiran pejabat + galeri. |
| 8.E | Buku pedoman/panduan, banner, pamflet, layar TV dinding + galeri. |

## 11.6 Pemetaan link eksternal (Setting grup `link`)

| Kunci Setting | Dipakai di |
|---|---|
| `link_sapa` | 1 (CTA Beranda) |
| `link_permohonan` | 6.A |
| `link_keberatan` | 6.B |
| `link_pengaduan` | 6.E |
| `link_kotak_lapor` | 8.B |
| `link_buku_tamu` | 8.C |

Tombol CTA **disembunyikan** jika URL Setting kosong. Validasi: hanya `http/https`.

## 11.7 Catatan penting

1. **Tidak ada halaman Berita** (OQ-03 diputuskan: tidak dibuat). Berita hanya tampil sebagai grid di Beranda dengan tautan ke portal WordPress.
2. Kolom "Keterangan" Excel yang berisi catatan revisi lama ("menggantikan 4.E lama", "digabung dari 6.F lama") diabaikan; tidak perlu diseed.
3. Excel menulis Beranda berisi "mirror artikel" Portal Berita; yang berlaku adalah keputusan K13: **live + cache**, bukan mirror.
4. Urutan tampil seed mengikuti urutan baris di tabel 11.4.
