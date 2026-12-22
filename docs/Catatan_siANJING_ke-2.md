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

## 13. Rancangan alur UI/UX Menu, Submenu, dan Halaman

Pada 22 Desember 2026, pengguna menyetujui arah UI/UX yang memisahkan pengelolaan navigasi dari pengelolaan halaman:

1. **Navigation Manager** untuk mengelola Menu dan Submenu dalam satu tampilan pohon/tree.
2. **Page Manager** untuk mengelola seluruh Halaman secara terpisah.
3. **Page Editor** untuk menyusun isi halaman menggunakan Editor.js dan CKEditor 5 sesuai keputusan sebelumnya.

Rancangan ini merupakan keputusan UI/UX. Implementasi antarmuka dan perubahan source belum dilakukan.

### 13.1 Navigation Manager

Navigation Manager menggunakan satu tampilan tree yang memperlihatkan hubungan Menu dan Submenu.

Interaksi utama:
- Menu dapat ditambah, diubah, dihapus, diaktifkan, dan dinonaktifkan.
- Submenu dapat ditambah di bawah Menu, diubah, dihapus, diaktifkan, dan dinonaktifkan.
- Menu dan Submenu dapat dipindahkan urutannya dengan drag-and-drop.
- Submenu dapat dipindahkan ke Menu induk lain melalui drag-and-drop.
- Menu dapat diurutkan ulang melalui drag-and-drop.
- Tujuan Menu/Submenu dapat dipilih dari Halaman yang sudah tersedia.
- Pengguna dapat membuat Halaman baru dari alur pengelolaan navigasi apabila halaman tujuan belum tersedia.
- Perubahan struktur navigasi dapat ditinjau sebelum disimpan.

Drag-and-drop harus memiliki kontrol alternatif (misalnya tombol pindah ke atas/bawah atau pilihan Menu induk) agar seluruh operasi tetap dapat dilakukan tanpa drag-and-drop.

### 13.2 Page Manager

Page Manager tetap terpisah dari Navigation Manager karena halaman tidak harus selalu ditampilkan pada navigasi.

Daftar halaman setidaknya menampilkan judul, slug, status publikasi, dan informasi apakah halaman digunakan pada navigasi. Aksi utama meliputi membuat halaman, mengubah metadata, membuka Page Editor, preview, serta mengelola status halaman.

Page Manager dapat menyediakan pengurutan daftar, tetapi drag-and-drop pada daftar halaman tidak otomatis mengubah struktur navigasi. Penempatan halaman ke Menu/Submenu dilakukan melalui Navigation Manager atau aksi kontekstual yang mengarah ke pengelolaan navigasi.

### 13.3 Page Editor

Page Editor menggunakan pola builder berbasis blok:
- Blok Teks Kaya dan Objek dapat ditambahkan dari panel/toolbox ke area kerja dengan drag-and-drop.
- Blok yang sudah berada di halaman dapat diurutkan ulang dengan drag-and-drop.
- Blok dapat dipilih untuk diedit, dikonfigurasi, dinonaktifkan, atau dihapus.
- Objek dipilih dari Object Library PPID yang berisi 14 jenis Objek yang telah disepakati.
- Pengeditan isi Teks Kaya dilakukan menggunakan CKEditor 5 di dalam blok terkait.

Operasi penting seperti tambah, pindah, ubah urutan, dan hapus tetap harus memiliki kontrol alternatif yang dapat diakses melalui keyboard/tombol, bukan bergantung pada drag-and-drop saja.

### 13.4 Batas penerapan drag-and-drop

Drag-and-drop menjadi pola interaksi utama untuk operasi yang secara alami menyangkut **susunan, urutan, dan pemindahan posisi**:
- Menu dan Submenu pada Navigation Manager.
- Blok konten pada Page Editor.
- Penempatan blok dari panel ke area kerja.

Drag-and-drop bukan kewajiban untuk setiap aksi CRUD atau setiap field. Pengisian teks, pengaturan properti, pemilihan halaman tujuan, pengaturan SEO, status publikasi, dan konfirmasi penghapusan tetap menggunakan kontrol form yang sesuai.

### 13.5 Riwayat keputusan

| Tanggal | Kesepakatan / pembaruan | Status |
|---|---|---|
| 22 Desember 2026 | Memisahkan Navigation Manager (Menu/Submenu dalam satu tree) dan Page Manager (daftar halaman terpisah), dengan Page Editor sebagai alur penyusunan konten. | Disetujui pengguna |
| 22 Desember 2026 | Menggunakan drag-and-drop sebagai interaksi utama untuk menyusun/memindahkan Menu dan Submenu serta menambah/mengurutkan blok pada Page Editor; aksi penting wajib memiliki alternatif non-drag-and-drop. | Disetujui pengguna |

## 14. Dependency standar drag-and-drop CMS

Pada 22 Desember 2026, pengguna menyetujui **SortableJS** sebagai dependency standar untuk kebutuhan drag-and-drop umum pada CMS.

Penerapan yang direncanakan:
- Navigation Manager: mengurutkan Menu, mengurutkan Submenu, dan memindahkan Submenu antar-Menu.
- Komponen UI lain yang membutuhkan pengurutan atau pemindahan item, termasuk daftar item objek bila sesuai.
- Page Editor tetap menggunakan mekanisme blok Editor.js untuk menambah dan mengurutkan blok. SortableJS tidak dipasang sebagai pengganti mekanisme internal Editor.js.

Ketentuan:
1. Jangan membuat dua mekanisme drag-and-drop yang saling mengendalikan elemen yang sama.
2. Operasi penting harus menyediakan alternatif non-drag-and-drop, termasuk kontrol keyboard/tombol.
3. Hasil drag-and-drop hanya mengubah state antarmuka sampai pengguna menyimpan; backend tetap memvalidasi otorisasi, relasi, urutan, dan konsistensi data.
4. Versi dan konfigurasi SortableJS ditetapkan saat persiapan implementasi dan diuji terhadap struktur UI aktual.

| Tanggal | Kesepakatan / pembaruan | Status |
|---|---|---|
| 22 Desember 2026 | Menetapkan SortableJS sebagai dependency standar drag-and-drop umum CMS; Editor.js tetap menangani mekanisme blok Page Editor. | Disetujui pengguna |

## 15. Kesepakatan pola dan flow Object Manager

Pada 22 Desember 2026, pengguna menyetujui rancangan Object Manager terpusat untuk 14 jenis Objek.

### 15.1 Struktur konseptual

1. **Object Library** menampilkan katalog jenis Objek yang tersedia.
2. **Object Manager** mengelola instance Objek: identitas, konfigurasi, sumber data, item konten bila diperlukan, tampilan, status, dan preview.
3. **Page Editor** memilih instance aktif dari Library atau membuat instance baru dari konteks halaman.
4. **PageBlockService** mengelola pemasangan/referensi instance pada halaman melalui halaman_blok.
5. **PageRendererService** merender Objek berdasarkan jenisnya dengan konteks halaman.

Satu instance Objek dapat digunakan ulang pada beberapa halaman. Perubahan instance reusable berdampak pada seluruh halaman yang menggunakannya; UI wajib menampilkan daftar/dampak penggunaan sebelum perubahan disimpan.

### 15.2 Pola pengelolaan berdasarkan karakteristik

Form dan workflow tidak diseragamkan secara paksa untuk seluruh jenis:
- **Komponen konfigurasi sederhana:** CTA Button; form identitas, tujuan, dan tampilan.
- **Komponen berbasis data/item:** Datatable, Kalender, FAQ, Document Library, Video Gallery, Pengumuman, Testimoni, Card Collection; menyediakan pengelolaan item yang sesuai dan pengurutan item bila relevan.
- **Komponen visualisasi:** Grafik dan Statistik; form data/metric terstruktur serta konfigurasi visual.
- **Komponen integrasi/berkas eksternal:** Album Foto Google Drive, Embed Internal, Embed HTML; pengelolaan sumber, validasi, status integrasi, dan preview mengikuti batas keamanan masing-masing.

Klasifikasi ini adalah pola UX/arsitektur untuk membedakan workflow; bukan penambahan tabel atau perubahan schema yang telah diputuskan.

### 15.3 Flow Object Manager

Object Library → pilih jenis → buat instance → isi konfigurasi → kelola data/item atau sumber sesuai jenis → preview → simpan → instance tersedia di Library.

Dari Page Editor tersedia dua jalur:
- Pilih instance aktif dari Library melalui picker.
- Buat instance baru dari konteks halaman dan pasang instance tersebut ke halaman tujuan dalam satu transaksi.

Pembuatan dari menu Library tanpa konteks halaman hanya membuat instance reusable; tidak otomatis memasangnya ke halaman. Menghapus blok dari halaman hanya melepas referensi, bukan menghapus instance Library.

### 15.4 Penggunaan drag-and-drop

- Editor.js tetap mengendalikan penyusunan dan urutan blok halaman.
- SortableJS menjadi dependency drag-and-drop umum untuk urutan/pemindahan item dalam Object Manager bila jenis Objek memerlukan urutan.
- Tidak boleh ada dua library yang mengendalikan elemen yang sama.
- Pengurutan item wajib memiliki alternatif kontrol non-drag-and-drop.
- Perubahan urutan disimpan melalui backend yang memvalidasi otorisasi dan konsistensi data.

### 15.5 Prinsip backend dan penyimpanan

- Pertahankan jenis_objek sebagai registry jenis, objek sebagai instance/configuration, item_konten untuk item yang sesuai dengan model tersebut, dan halaman_blok sebagai satu-satunya placement.
- Jangan membuat tabel khusus per jenis secara otomatis. Evaluasi kebutuhan berdasarkan bentuk data dan perilaku tiap jenis; perubahan schema memerlukan desain dan keputusan tersendiri.
- Pertahankan validasi server-side, otorisasi, transaksi, audit, dan renderer terpusat.
- Renderer menerima konteks Halaman, termasuk perbedaan Landing Page dan halaman dinamis.
- Satu jenis Objek dapat memiliki konfigurasi form dan renderer tersendiri tanpa membuat sistem penyimpanan/placement paralel.

| Tanggal | Kesepakatan / pembaruan | Status |
|---|---|---|
| 22 Desember 2026 | Menetapkan Object Library dan Object Manager terpusat untuk 14 jenis Objek; instance reusable; form/workflow menyesuaikan karakteristik jenis; Page Editor menyediakan picker dan create-from-page yang sekaligus attach dalam satu transaksi. | Disetujui pengguna |

