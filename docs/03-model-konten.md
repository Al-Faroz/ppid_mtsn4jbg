> **ARSIP SPESIFIKASI v2.4:** Dokumen ini dipertahankan untuk riwayat dan bahan audit. Jika berbeda dengan [MASTER-CMS-v3.0.md](MASTER-CMS-v3.0.md), Master v3.0 yang berlaku. Jangan implementasikan ketentuan di sini tanpa rekonsiliasi terhadap v3.0.

# 03 — Model Konten & Struktur Data

> Versi 2.4 · Skema kolom lengkap: file 12. Daftar menu/halaman: file 11.

## 3.1 Entitas Inti

| Entitas | Tabel (file 12) | Fungsi |
|---|---|---|
| Halaman | `halaman` | Wadah: judul, slug, metadata lama Jenis Konten, status, SEO, pengantar (`ringkasan`) |
| Objek | `objek` | Content part: jenis objek, data, konfigurasi, aktif |
| Referensi Halaman–Objek | `halaman_objek` | Halaman X memakai objek Y: urutan, aktif, override konfigurasi |
| Item Konten | `item_konten` | Baris dokumen/pengumuman/agenda milik objek **kontainer** |
| Kategori Data | `kategori_data` | Taxonomy dinamis (seed: Berkala, Serta Merta, Setiap Saat, Dikecualikan) |
| Tahun | `tahun` | Taxonomy dinamis (seed: 2026) |
| File | `file` | Metadata file: Drive (dokumen) atau lokal (gambar) |
| Menu / Sub Menu | `menu`, `sub_menu` | Navigasi; mereferensikan halaman |
| Struktur Organisasi | `struktur_organisasi` | Pohon jabatan + profil pejabat |
| Registry | `jenis_konten`, `jenis_objek` | Daftar jenis konten dan pustaka objek |
| User | `users` (Shield) | Super Admin, Operator |
| Setting | `settings` (library Settings) | Konfigurasi key-value |
| Log | `log_audit`, `wp_log_sinkron`, `sapa_log_sinkron` | Audit dan log sinkronisasi |
| Pendukung | `redirect`, `indeks_pencarian`, `wp_cache_post`, `sapa_metrik` | Redirect slug, search, cache WP, metrik SAPA |

## 3.2 Relasi

```
Halaman ──< Referensi >── Objek
Objek (kontainer) ──< Item Konten >── Kategori (many-to-one)
                                   ── Tahun (many-to-one, opsional)
                                   ── File (many-to-one, opsional)
Menu ──< Sub Menu >── Halaman      (menu tanpa sub-menu → langsung ke Halaman)
Objek ──> File (Drive/lokal)
User ──< Log
```

## 3.3 Jenis Objek dan Kontainer

Registry `jenis_objek` adalah kemampuan/jenis komponen yang disediakan developer; admin/operator membuat instance Objek dari jenis tersebut. Daftar halaman dan isi awal di file 11 adalah contoh seed yang dapat diubah, bukan template yang membatasi editor. Jenis Konten di file 11 hanya label pemetaan awal; tidak menentukan jenis Objek yang boleh dipasang.

Hanya ada dua jenis kontainer yang memiliki baris `item_konten`: **Datatable** dan **Kalender**. “Daftar Pengumuman” adalah nama/konteks sebuah kumpulan Datatable, bukan jenis kontainer. Dokumen adalah lampiran opsional atau wajib sesuai profil Datatable, bukan kontainer File Dokumen tersendiri.

| Konfigurasi kontainer | Arti |
|---|---|
| `kategori_id` | Kunci kategori (null = semua kategori) |
| `sumber` | `sendiri` (item milik objek ini) atau `semua` (agregasi seluruh item publish, dipakai DIP 3.A) |
| `mode_aksi` (Datatable) | `file` (klik item → buka/unduh Drive) atau `detail` (klik item → `/informasi/{slug}`) |
| `profil_dokumen` (Datatable) | `dengan_dokumen` (setiap item publish wajib memiliki file) atau `tanpa_dokumen` (form item tidak meminta file) |
| `filter_tahun`, `filter_kategori`, `search`, `jumlah_baris` | Kontrol di frontend |

## 3.4 Metadata Jenis Konten (legacy)

Tabel `jenis_konten` dan pemetaan Excel historis dipertahankan sementara untuk kompatibilitas/migrasi data. Metadata ini **bukan** syarat membuat Halaman, tidak membatasi Objek, dan tidak menentukan render. Jangan membangun validasi/runtime editor berdasarkan `objek_diizinkan`, `butuh_file`, atau kolom sejenis. Penghapusan kolom/tabel ditunda sampai rencana perubahan skema dan data terpisah disetujui.

| Kode | Nama | Objek diizinkan | File | Kat. | Thn. | Sumber |
|---|---|---|---|---|---|---|
| `fulltext` | Full Text | `teks_kaya`, `profil_pejabat` | Tidak | Tidak | Tidak | internal |
| `fulltext_file` | Full Text + File | `teks_kaya`, `file_dokumen` | Ya | Tidak | Ya | internal |
| `fulltext_foto` | Full Text + Foto | `teks_kaya`, `galeri` | Ya | Tidak | Tidak | internal |
| `fulltext_link` | Full Text + Link | `teks_kaya`, `tombol_cta` | Tidak | Tidak | Tidak | internal |
| `fulltext_foto_link` | Full Text + Foto + Link | `teks_kaya`, `galeri`, `tombol_cta` | Ya | Tidak | Tidak | internal |
| `fulltext_tabel` | Full Text + Tabel | `teks_kaya`, `tabel_statis` | Tidak | Tidak | Tidak | internal |
| `tree` | Tree Diagram | `tree` | Tidak | Tidak | Tidak | internal (legacy; jangan gunakan di runtime) |
| `datatable` | Datatable | `datatable` (boleh lebih dari satu) | profil per instance | Ya | Ya | drive/internal |
| `post` | Post / Pengumuman | `daftar_pengumuman` | Tidak | Ya | Ya | internal (legacy; pakai Datatable) |
| `kalender` | Kalender | `kalender` | Tidak | Ya | Ya | internal |
| `file_pdf` | File PDF/Gambar | `file_dokumen` | Ya | Tidak | Tidak | drive (legacy; seed dialihkan ke Datatable dengan dokumen) |
| `placeholder` | Placeholder | `placeholder` | Tidak | Tidak | Tidak | internal |
| `landing` | Landing Page | (slot tetap, tanpa objek) | Tidak | Tidak | Tidak | campuran |

Catatan: `profil_pejabat` di `fulltext` adalah perubahan data registry (OQ-04), bukan jenis/objek baru. Tidak ada jenis konten untuk halaman Berita (OQ-03: tidak dibuat; berita hanya grid di Beranda).

## 3.5 Pustaka Objek (`jenis_objek`)

Registry di bawah memuat kode yang sudah ada/legacy agar data dan skema lama dapat ditelusuri. Keberadaan baris registry tidak otomatis berarti jenis itu tersedia di editor. Hanya jenis yang disebut pada paragraf “Jenis Objek aktif” setelah tabel yang ditawarkan. Objek lama seperti Galeri, Tabel Statis, Tree, Feed WP, dan Profil Pejabat tidak boleh ditawarkan sebagai jenis terpisah pada editor baru; fungsinya dipenuhi oleh Gambar, Teks Kaya, atau integrasi/slot yang telah ditetapkan.

| Kode | Objek | Field kunci | Konfigurasi | Kontainer |
|---|---|---|---|---|
| `teks_kaya` | Teks Kaya | judul, isi | lebar, perataan | – |
| `gambar_tunggal` | Gambar Tunggal | file, caption, alt | ukuran, posisi | – |
| `galeri` | Galeri Gambar | daftar gambar | kolom, mode | – |
| `file_dokumen` | File Dokumen | metadata berkas pada `file`; terhubung ke item | pratinjau/unduh, label tombol | Tidak |
| `tabel_statis` | Tabel Statis | header, baris, caption | striped, bordered, responsif | – |
| `callout` | Kutipan/Callout | teks, tipe, sumber | ikon | – |
| `datatable` | Datatable | (item_konten) | profil dokumen, kolom, filter tahun/kategori, pencarian, paginasi, mode aksi, kategori, sumber | **Ya** |
| `daftar_pengumuman` | Daftar Pengumuman | — | Istilah/nama kumpulan Datatable, bukan jenis Objek aktif | Tidak |
| `kalender` | Kalender | (item_konten) | mode, bulan_awal, kategori_id | **Ya** |
| `statistik` | Number Card Content | label, nilai, satuan, keterangan | ukuran dan palet warna | – |
| `grafik` | Grafik | judul, label kategori, nilai yang diinput manual | batang/garis/pie, palet warna, tinggi | – |
| `tombol_cta` | Tombol CTA | label, url (atau kunci Setting) | gaya, buka_tab_baru, disclaimer_keluar | – |
| `kartu_tautan` | Kartu Tautan | judul, deskripsi, ikon, url | warna, buka_tab_baru | – |
| `daftar_tautan` | Daftar Tautan | label, url | tampilan, ikon | – |
| `tree` | Tree/Bagan | — | Tidak didukung sebagai Objek; Struktur Organisasi ditampilkan sebagai gambar | – |
| `accordion` | Accordion/Tab | judul, isi | mode, default_buka | – |
| `langkah` | Langkah-langkah | daftar langkah | mode, bernomor | – |
| `feed_wp` | Feed WordPress | sumber: WP API | jumlah_item, tampilkan_gambar, mode | – |
| `embed_drive` | Embed Drive | drive_url | mode | – |
| `profil_pejabat` | Profil Pejabat | sumber: `struktur_organisasi.tampil_profil` | tampilan, ukuran_foto | – |
| `maklumat` | Maklumat Pelayanan | file, judul | mode | – |
| `placeholder` | Placeholder | judul, pesan | tampilkan_tombol_kembali | – |
| `breadcrumb` | Breadcrumb | (otomatis, sistem) | – | – |
| `hasil_pencarian` | Halaman Hasil Pencarian | (sistem) | – | – |

Jenis Objek aktif untuk editor Halaman yang disepakati: Teks Kaya, Gambar, Tombol, Datatable, Grafik, Number Card Content, dan Kalender. Slot Beranda tetap khusus: statistik SAPA, grid WordPress, hero, CTA. Berkas resmi Struktur Organisasi adalah gambar; sistem tidak membuat bagan dari `struktur_organisasi`. Registry lama yang tidak masuk daftar kemampuan aktif tidak ditawarkan di editor sampai ada keputusan dan implementasi terpisah.

## 3.6 Aturan Umum Pustaka Objek

1. Setiap jenis Objek aktif punya form dengan field, validasi, konfigurasi, dan template render khusus; form bukan input JSON mentah.
2. Objek reusable: direferensikan halaman, tidak disalin.
3. Objek punya atribut `aktif`: bisa dinonaktifkan tanpa dihapus.
4. Urutan diatur per halaman (di referensi).
5. Objek baru = tambah `jenis_objek` + template render (developer).
6. Konten selalu dari database atau sumber eksternal via konfigurasi.
7. Konfigurasi default di objek; override per halaman di referensi.
8. Sebelum menyimpan perubahan objek yang dipakai di lebih dari satu halaman, admin diperingatkan: "Objek ini dipakai di N halaman."
