# 03 — Model Konten & Struktur Data

> Versi 2.0 · Skema kolom lengkap: file 12. Daftar menu/halaman: file 11.

## 3.1 Entitas Inti

| Entitas | Tabel (file 12) | Fungsi |
|---|---|---|
| Halaman | `halaman` | Wadah: judul, slug, jenis konten, status, SEO, pengantar (`ringkasan`) |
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

## 3.3 Objek Kontainer

Objek kontainer **tidak** menyimpan barisnya di JSON; barisnya adalah `item_konten`. Ada empat: **Datatable**, **Daftar Pengumuman**, **Kalender**, **File Dokumen**.

| Konfigurasi kontainer | Arti |
|---|---|
| `kategori_id` | Kunci kategori (null = semua kategori) |
| `sumber` | `sendiri` (item milik objek ini) atau `semua` (agregasi seluruh item publish, dipakai DIP 3.A) |
| `mode_aksi` (Datatable) | `file` (klik baris → buka/unduh Drive) atau `detail` (klik baris → `/informasi/{slug}`) |
| `filter_tahun`, `filter_kategori`, `search`, `jumlah_baris` | Kontrol di frontend |

## 3.4 Registry Jenis Konten

Kolom registry (`jenis_konten`): `kode`, `nama`, `template_render`, `objek_diizinkan`, `butuh_file`, `butuh_kategori`, `butuh_tahun`, `sumber_data`, `aktif`.

| Kode | Nama | Objek diizinkan | File | Kat. | Thn. | Sumber |
|---|---|---|---|---|---|---|
| `fulltext` | Full Text | `teks_kaya`, `profil_pejabat` | Tidak | Tidak | Tidak | internal |
| `fulltext_file` | Full Text + File | `teks_kaya`, `file_dokumen` | Ya | Tidak | Ya | internal |
| `fulltext_foto` | Full Text + Foto | `teks_kaya`, `galeri` | Ya | Tidak | Tidak | internal |
| `fulltext_link` | Full Text + Link | `teks_kaya`, `tombol_cta` | Tidak | Tidak | Tidak | internal |
| `fulltext_foto_link` | Full Text + Foto + Link | `teks_kaya`, `galeri`, `tombol_cta` | Ya | Tidak | Tidak | internal |
| `fulltext_tabel` | Full Text + Tabel | `teks_kaya`, `tabel_statis` | Tidak | Tidak | Tidak | internal |
| `tree` | Tree Diagram | `tree` | Tidak | Tidak | Tidak | internal |
| `datatable` | Datatable | `datatable` (boleh lebih dari satu) | Ya | Ya | Ya | drive/internal |
| `post` | Post / Pengumuman | `daftar_pengumuman` | Tidak | Ya | Ya | internal |
| `kalender` | Kalender | `kalender` | Tidak | Ya | Ya | internal |
| `file_pdf` | File PDF/Gambar | `file_dokumen` | Ya | Tidak | Tidak | drive |
| `placeholder` | Placeholder | `placeholder` | Tidak | Tidak | Tidak | internal |
| `landing` | Landing Page | (slot tetap, tanpa objek) | Tidak | Tidak | Tidak | campuran |

Catatan: `profil_pejabat` di `fulltext` adalah perubahan data registry (OQ-04), bukan jenis/objek baru. Tidak ada jenis konten untuk halaman Berita (OQ-03: tidak dibuat; berita hanya grid di Beranda).

## 3.5 Pustaka Objek (`jenis_objek`)

| Kode | Objek | Field kunci | Konfigurasi | Kontainer |
|---|---|---|---|---|
| `teks_kaya` | Teks Kaya | judul, isi | lebar, perataan | – |
| `gambar_tunggal` | Gambar Tunggal | file, caption, alt | ukuran, posisi | – |
| `galeri` | Galeri Gambar | daftar gambar | kolom, mode | – |
| `file_dokumen` | File Dokumen | judul, drive_url, mime_type | mode tampil (pratinjau/unduh), label tombol | **Ya** |
| `tabel_statis` | Tabel Statis | header, baris, caption | striped, bordered, responsif | – |
| `callout` | Kutipan/Callout | teks, tipe, sumber | ikon | – |
| `datatable` | Datatable | (item_konten) | kolom, filter_tahun, filter_kategori, search, jumlah_baris, mode_aksi, kategori_id, sumber | **Ya** |
| `daftar_pengumuman` | Daftar Pengumuman | (item_konten) | jumlah_item, tampilkan_tanggal, urut, kategori_id | **Ya** |
| `kalender` | Kalender | (item_konten) | mode, bulan_awal, kategori_id | **Ya** |
| `statistik` | Statistik/Angka | label, nilai, satuan | ukuran, warna, ikon | – |
| `grafik` | Grafik | sumber: metrik SAPA | jenis, metrik, judul, tinggi | – |
| `tombol_cta` | Tombol CTA | label, url (atau kunci Setting) | gaya, buka_tab_baru, disclaimer_keluar | – |
| `kartu_tautan` | Kartu Tautan | judul, deskripsi, ikon, url | warna, buka_tab_baru | – |
| `daftar_tautan` | Daftar Tautan | label, url | tampilan, ikon | – |
| `tree` | Tree/Bagan | sumber: `struktur_organisasi` | mode, tampilkan_foto | – |
| `accordion` | Accordion/Tab | judul, isi | mode, default_buka | – |
| `langkah` | Langkah-langkah | daftar langkah | mode, bernomor | – |
| `feed_wp` | Feed WordPress | sumber: WP API | jumlah_item, tampilkan_gambar, mode | – |
| `embed_drive` | Embed Drive | drive_url | mode | – |
| `profil_pejabat` | Profil Pejabat | sumber: `struktur_organisasi.tampil_profil` | tampilan, ukuran_foto | – |
| `maklumat` | Maklumat Pelayanan | file, judul | mode | – |
| `placeholder` | Placeholder | judul, pesan | tampilkan_tombol_kembali | – |
| `breadcrumb` | Breadcrumb | (otomatis, sistem) | – | – |
| `hasil_pencarian` | Halaman Hasil Pencarian | (sistem) | – | – |

Objek yang belum dipakai jenis konten mana pun saat seed (`gambar_tunggal`, `callout`, `statistik`, `grafik`, `kartu_tautan`, `daftar_tautan`, `accordion`, `langkah`, `embed_drive`, `maklumat`) tetap tersedia di pustaka; `statistik`/`grafik` dipakai slot Beranda.

## 3.6 Aturan Umum Pustaka Objek

1. Setiap objek punya field, konfigurasi, dan template render.
2. Objek reusable: direferensikan halaman, tidak disalin.
3. Objek punya atribut `aktif`: bisa dinonaktifkan tanpa dihapus.
4. Urutan diatur per halaman (di referensi).
5. Objek baru = tambah `jenis_objek` + template render (developer).
6. Konten selalu dari database atau sumber eksternal via konfigurasi.
7. Konfigurasi default di objek; override per halaman di referensi.
8. Sebelum menyimpan perubahan objek yang dipakai di lebih dari satu halaman, admin diperingatkan: "Objek ini dipakai di N halaman."
