# Catatan Diskusi CMS — Editor.js dan CKEditor 5

> Dokumen catatan keputusan hasil diskusi pengembangan Page Editor PPID CMS.
> Dokumen ini mencatat kesepakatan yang telah disetujui dan hal-hal yang masih harus diverifikasi.
> **Status awal: arah teknologi disepakati; implementasi belum dimulai.**

## 1. Tujuan

Mengkaji pendekatan Page Editor dengan mengambil konsep Gutenberg WordPress: halaman tersusun dari blok, blok dapat ditambahkan dan diatur, serta konten teks memiliki editor Rich Text yang memadai.

Pembahasan ini harus tetap mempertahankan arsitektur dan aturan CMS yang telah dipetakan dalam dokumen utama proyek.

## 2. Keputusan yang disepakati

Pada 22 Desember 2026, disepakati menggunakan kombinasi:

- **Editor.js** sebagai editor/page builder berbasis blok.
- **CKEditor 5** sebagai Rich Text Editor di dalam blok Teks Kaya.

Kombinasi ini merupakan **arah rancangan yang disetujui**, bukan pernyataan bahwa library sudah dipasang atau Page Editor sudah dimigrasikan.

### 2.1 Pembagian tanggung jawab

| Komponen | Tanggung jawab |
|---|---|
| Editor.js | Antarmuka penyusunan halaman berbasis blok; menambah, mengedit, dan mengatur susunan blok |
| CKEditor 5 | Mengedit isi Rich Text pada blok Teks Kaya |
| Object Library PPID | Menyediakan objek CMS yang dapat dipilih/ditempatkan ke halaman |
| CodeIgniter 4 | Menangani request, validasi, otorisasi, sanitasi, transaksi, penyimpanan, dan audit |
| PageRendererService | Menyajikan hasil halaman untuk preview dan pengunjung publik |

Editor.js dan CKEditor 5 berjalan di sisi frontend JavaScript. Keduanya tidak menggantikan backend CodeIgniter 4.

### 2.2 Gambaran integrasi

```mermaid
flowchart TD
    A["Editor.js — Page Builder"] --> B{"Jenis blok"}
    B --> C["Teks Kaya"]
    B --> D["Objek"]
    C --> E["CKEditor 5 — Rich Text"]
    D --> F["Object Library PPID"]
    E --> G["Adapter / pemetaan data editor"]
    F --> G
    G --> H["HalamanController + PageBlockService"]
    H --> I["Database: halaman_blok"]
    I --> J["PageRendererService"]
    J --> K["Preview dan halaman publik"]
```

Diagram ini menunjukkan rancangan konseptual. Detail adapter dan pemetaan data belum ditetapkan.

## 3. Prinsip integrasi dengan CMS yang ada

Keputusan penggunaan library tidak otomatis menjadi alasan untuk mengubah struktur backend.

Prinsip yang harus dipertahankan:

1. `halaman_blok` tetap menjadi sumber tunggal penempatan dan susunan konten halaman.
2. `PageBlockService` tetap menjadi pengendali operasi blok, termasuk validasi, sanitasi, media inline, urutan, soft delete, dan restore.
3. `PageRendererService` tetap menjadi pusat rendering halaman publik dan preview.
4. Objek tetap berasal dari Object Library PPID; editor tidak membuat ulang sistem objek secara terpisah.
5. Otorisasi, transaksi, dan audit tetap ditangani backend.
6. Jangan mengubah skema database atau kontrak service hanya untuk menyesuaikan library sebelum kebutuhan dan dampaknya disepakati.

## 4. Kebutuhan yang harus diverifikasi sebelum implementasi

### 4.1 Editor.js

- Dapat mengelola blok Teks Kaya dan referensi Objek sesuai model PPID.
- Dapat mengatur urutan blok dan mempertahankan urutan yang tersimpan.
- Dapat memuat data halaman yang sudah ada.
- Dapat mengirim perubahan melalui kontrak aksi backend yang aman.
- Tidak membuat model penyimpanan paralel yang bertentangan dengan `halaman_blok`.

### 4.2 CKEditor 5

- Mendukung kebutuhan format teks yang diperlukan CMS.
- Mendukung tabel, tautan, heading, daftar, alignment, dan gambar sesuai kebutuhan yang disepakati.
- Perilaku paste dari Microsoft Word perlu diuji, khususnya struktur tabel, daftar, heading, tautan, dan format teks.
- Hasil HTML harus sesuai dengan kebijakan sanitasi dan renderer PPID.
- Periksa lisensi CKEditor 5 serta status lisensi setiap fitur/plugin yang diperlukan sebelum digunakan pada produksi. Jangan mengasumsikan seluruh fitur paste Office tersedia gratis.

### 4.3 Kompatibilitas dan migrasi

- Uji pemuatan dan penyuntingan konten lama.
- Uji simpan, buka ulang, preview, dan render publik.
- Uji media inline dan referensi objek.
- Pastikan tidak ada kehilangan konten atau perubahan format yang tidak diinginkan.
- Tentukan strategi kompatibilitas data sebelum migrasi apa pun.

## 5. Hal yang belum diputuskan

Hal-hal berikut belum menjadi kesepakatan final:

1. Versi Editor.js dan CKEditor 5 yang akan digunakan.
2. Daftar plugin/tool CKEditor 5.
3. Ketentuan lisensi final CKEditor 5 dan fitur premium yang mungkin diperlukan.
4. Format payload Editor.js dan pemetaan ke model `halaman_blok`.
5. Mekanisme integrasi CKEditor 5 di dalam blok Teks Kaya.
6. Strategi pemuatan konten lama dan migrasi data, jika memang diperlukan.
7. Rincian tampilan toolbar, panel pengaturan, dan pengalaman pengguna Page Editor.
8. Kriteria penerimaan dan hasil uji kompatibilitas.

Tidak boleh menganggap hal-hal tersebut telah disetujui hanya karena pilihan library utama sudah disepakati.

## 6. Batas keputusan saat ini

**Yang disetujui:** arah penggunaan Editor.js + CKEditor 5.

**Yang belum disetujui atau dilakukan:** implementasi, pemasangan dependency, perubahan source, perubahan database, migrasi konten, dan perubahan kontrak backend.

Dengan demikian, dokumen ini menjadi catatan keputusan awal untuk diskusi lanjutan, bukan instruksi untuk langsung mengerjakan migrasi.

## 7. Riwayat kesepakatan

| Tanggal | Kesepakatan / pembaruan | Status |
|---|---|---|
| 22 Desember 2026 | Menggunakan Editor.js sebagai editor berbasis blok dan CKEditor 5 sebagai Rich Text Editor di dalam blok Teks Kaya. | Disetujui pengguna |

## 8. Aturan pembaruan dokumen

- Perbarui dokumen ini ketika ada kesepakatan baru yang secara eksplisit disetujui pengguna.
- Catat tanggal, isi keputusan, dan statusnya pada bagian yang relevan serta riwayat kesepakatan.
- Bedakan keputusan yang disetujui, usulan, pertanyaan terbuka, dan hasil pengujian.
- Jangan mengubah usulan menjadi keputusan tanpa persetujuan pengguna.
- Jangan menghapus keputusan lama; jika keputusan direvisi, catat perubahan dan alasan/referensi persetujuannya.
- Dokumen ini melengkapi, bukan menggantikan, dokumen arsitektur dan catatan implementasi CMS yang sudah ada.

## 9. Dokumen terkait

- `docs/Catatan_siANJING.md` — peta dan catatan pembacaan implementasi.
- `docs/DIAGRAM-ARSITEKTUR.md` — pemetaan arsitektur aplikasi.
- `docs/DIAGRAM-ALUR-PAGE-EDITOR.md` — alur penyimpanan Page Editor.
- `docs/DIAGRAM-SEQUENCE-RENDER-HALAMAN.md` — urutan proses rendering halaman.
- `docs/DIAGRAM-STATE-LIFECYCLE.md` — siklus status entitas CMS.
- `docs/DIAGRAM-ERD.md` — relasi database.


## 10. Kesepakatan 14 jenis Objek CMS

Pada 22 Desember 2026, pengguna menyetujui arah pengembangan Object Library dengan total **14 jenis Objek**. Delapan jenis pertama merupakan jenis yang sudah tercatat pada Catatan implementasi; enam jenis berikutnya disetujui sebagai tambahan dalam diskusi.

| No. | Jenis Objek | Status |
|---:|---|---|
| 1 | CTA Button | Sudah ada |
| 2 | Datatable | Sudah ada |
| 3 | Grafik | Sudah ada |
| 4 | Statistik | Sudah ada |
| 5 | Kalender | Sudah ada |
| 6 | Album Foto Google Drive | Sudah ada |
| 7 | Embed Internal | Sudah ada |
| 8 | Embed HTML | Sudah ada |
| 9 | FAQ / Tanya Jawab | Tambahan disetujui |
| 10 | Document Library / Pustaka Dokumen | Tambahan disetujui |
| 11 | Video / Video Gallery | Tambahan disetujui |
| 12 | Pengumuman / Announcement | Tambahan disetujui |
| 13 | Testimoni / Ulasan | Tambahan disetujui |
| 14 | Card Collection / Kumpulan Kartu | Tambahan disetujui |

Persetujuan jumlah dan jenis Objek merupakan keputusan arah produk. Penambahan tersebut **belum berarti implementasi atau perubahan database sudah dilakukan**.

## 11. Dependency yang disetujui sebagai kandidat standar

Pengguna menyetujui pemetaan dependency berikut untuk mendukung 14 jenis Objek. Daftar ini menjadi baseline rancangan teknis; versi, konfigurasi, lisensi, dan kompatibilitas final tetap harus diperiksa sebelum pemasangan.

| No. | Jenis Objek | Dependency yang dipilih |
|---:|---|---|
| 1 | CTA Button | Bootstrap 5 |
| 2 | Datatable | Tabulator |
| 3 | Grafik | Chart.js |
| 4 | Statistik | CountUp.js |
| 5 | Kalender | FullCalendar |
| 6 | Album Foto Google Drive | Google API Client for PHP + PhotoSwipe |
| 7 | Embed Internal | IFrame Resizer + validasi URL internal |
| 8 | Embed HTML | HTMLPurifier + Embed HTML Bridge internal |
| 9 | FAQ / Tanya Jawab | Bootstrap 5 Accordion |
| 10 | Document Library / Pustaka Dokumen | Tabulator + PDF.js |
| 11 | Video / Video Gallery | GLightbox + YouTube IFrame API |
| 12 | Pengumuman / Announcement | Bootstrap 5 |
| 13 | Testimoni / Ulasan | Swiper.js |
| 14 | Card Collection / Kumpulan Kartu | Bootstrap 5 + Swiper.js |

### 11.1 Dependency lintas fitur/editor

Selain dependency per Objek di atas, kesepakatan editor yang dicatat pada Bagian 2 tetap berlaku:

- **Editor.js** — Page Builder berbasis blok.
- **CKEditor 5** — Rich Text Editor untuk blok Teks Kaya.

### 11.2 Catatan teknis dependency

1. Bootstrap 5 digunakan bersama untuk komponen UI yang diperlukan; bukan berarti setiap Objek membutuhkan paket Bootstrap terpisah.
2. Embed HTML Bridge adalah komponen internal PPID, bukan package pihak ketiga.
3. Validasi URL Embed Internal merupakan tanggung jawab aplikasi dan allowlist sumber tepercaya, bukan fungsi yang otomatis dijamin oleh IFrame Resizer.
4. HTMLPurifier sudah tercatat sebagai dependency proyek. Penggunaannya pada Embed HTML tetap harus mengikuti kebijakan sanitasi dan mekanisme penyajian aman yang berlaku.
5. Google API Client for PHP mendukung integrasi Google Drive pada sisi backend; PhotoSwipe menangani presentasi galeri di frontend.
6. YouTube IFrame API digunakan untuk integrasi pemutar YouTube; GLightbox untuk presentasi/lightbox.
7. Tabulator dipakai ulang untuk Datatable dan daftar dokumen; Swiper.js dipakai ulang untuk Testimoni dan Card Collection.
8. Daftar ini tidak menyatakan semua dependency sudah terpasang, sudah dikunci versinya, atau sudah lulus pengujian pada repository.

## 12. Riwayat kesepakatan tambahan

| Tanggal | Kesepakatan / pembaruan | Status |
|---|---|---|
| 22 Desember 2026 | Menetapkan arah 14 jenis Objek: 8 jenis yang sudah ada dan 6 jenis tambahan (FAQ, Document Library, Video Gallery, Pengumuman, Testimoni, Card Collection). | Disetujui pengguna |
| 22 Desember 2026 | Menyetujui pemetaan dependency untuk seluruh 14 jenis Objek sebagaimana Bagian 11. | Disetujui pengguna |

