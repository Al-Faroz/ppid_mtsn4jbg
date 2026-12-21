# GUIDELINE TAMPILAN LANDING PAGE DAN HALAMAN
## PPID MTsN 4 Jombang

**Status:** Dokumen turunan Master CMS v3.5  
**Tanggal:** 20 Desember 2026  
**Cakupan:** Arah visual, struktur Landing Page, template halaman publik, pengelolaan tampilan melalui Dashboard, kebutuhan data, dan kriteria penerimaan.

> **Pembaruan 21 Desember 2026:** referensi warna, glassmorphism SAPA, tombol CTA, section mandiri, shell halaman global, navigasi, dan animasi mengikuti bagian 18 Master CMS v3.5. Ketentuan visual lama di bawah yang berbeda telah digantikan oleh Master v3.5.\n>\n> Dokumen ini mengikuti `docs/MASTER-CMS.md` sebagai sumber kebenaran tunggal. Jika ada perbedaan, Master CMS versi terbaru yang berlaku (saat ini v3.5). Dokumen ini adalah pedoman tampilan dan perilaku editor, bukan spesifikasi arsitektur atau sumber data resmi yang berdiri sendiri.

---

## 1. Tujuan

Menyediakan pedoman yang konsisten untuk:
1. Landing Page PPID MTsN 4 Jombang.
2. Halaman informasi dinamis yang dibuat melalui CMS.
3. Pengaturan tampilan dan konten yang dikelola dari Dashboard.
4. Penggunaan blok, Objek, dan Media Library tanpa membuat mekanisme konten paralel.
5. Pengisian data nyata secara bertahap. Data yang belum tersedia akan diminta kepada pemilik proyek pada saat pengisian atau ketika bagian terkait mulai dikerjakan.

Prinsip utama: **tampilan harus dapat dikelola melalui Dashboard, sedangkan kode hanya menyediakan sistem, komponen, dan batas desainnya.** Konten yang dapat berubah tidak boleh ditanam permanen di view.

## 2. Acuan visual

### 2.1 Opsi B — Hero split + panel statistik

Opsi B dari arsip `Opsi B — Hero split + panel statistik-html.zip` adalah acuan komposisi utama: dua kolom, konten hero di kiri, panel statistik SAPA di kanan, dan section lanjutan di bawahnya. Pada layar kecil komposisi menjadi satu kolom dengan urutan baca logis.

**Keputusan tambahan yang disetujui pemilik proyek:** kolom kiri menggunakan *content slider*, bukan image slider. Hanya paket pesan (judul/deskripsi) dan dua tombol (Portal Utama serta Manajemen) yang berganti. Background hero adalah satu foto tetap untuk semua slide. Panel Statistik Layanan Publik SAPA di kanan tetap statis dan tidak ikut bergeser. Background dipilih melalui Media Library/backend dan memiliki fallback.

Kontrol slider manual dan indikator posisi tersedia. Autoplay default 6–7 detik, dapat dihentikan saat interaksi, dan menghormati `prefers-reduced-motion`. Pada mobile, slider ditampilkan lebih dahulu, panel SAPA sesudahnya; tombol tetap mudah disentuh. Teks harus terbaca dengan overlay/kontras yang cukup.

Opsi B adalah acuan komposisi, bukan alasan untuk menyalin hardcode dari mockup. Semua teks, tautan, gambar, pilihan section, slide, dan data harus bersumber dari pengaturan CMS, halaman/blok, Objek, Media Library, atau integrasi yang ditetapkan.

### 2.2 Identitas visual portal MTsN 4 Jombang

Gunakan identitas portal lama sebagai referensi visual:
- Nuansa hijau tua/emerald sebagai warna identitas utama.
- Warna mint atau hijau muda sebagai aksen dan bidang pendukung.
- Latar terang dan ruang kosong yang cukup agar konten mudah dibaca.
- Ikon outline sederhana dan ilustrasi/foto yang relevan.
- Logo resmi madrasah/PPID ditempatkan secara proporsional.
- Gaya modern, bersih, institusional, ramah, dan tidak terasa seperti dashboard admin.

Jangan menyalin pola menu orbit/lingkaran dari portal lama. Hindari dekorasi berlebihan, gradient yang mengurangi keterbacaan, animasi berat, dan penggunaan terlalu banyak warna aksen.

### 2.3 Token desain awal

Nilai berikut adalah baseline visual yang dapat disempurnakan saat implementasi; bukan warna resmi yang menggantikan pedoman identitas resmi bila kelak diberikan.

| Token | Nilai awal | Penggunaan |
|---|---|---|
| Hijau utama | `#123F32` | Header, hero, footer, judul penting |
| Emerald | `#176B52` | Tombol utama, tautan aktif, aksen |
| Mint | `#DDF2E8` | Panel pendukung, highlight ringan |
| Latar | `#F5F8F6` | Latar halaman |
| Putih | `#FFFFFF` | Kartu dan area konten |
| Teks utama | `#17212B` | Isi dan judul |
| Teks sekunder | `#617168` | Keterangan dan metadata |
| Garis/border | `#E1EAE5` | Pemisah dan batas kartu |

Gunakan sistem tipografi sans-serif yang tersedia luas, skala heading konsisten, ukuran teks isi yang nyaman, kontras memadai, radius kartu moderat, dan bayangan halus seperlunya.

---

## 3. Struktur Landing Page

Urutan berikut adalah susunan default yang direkomendasikan. Dashboard harus memungkinkan pengelola mengatur section yang didukung, urutan, status tampil, dan kontennya. Section yang tidak memiliki konten valid dapat disembunyikan atau menampilkan empty state sesuai keputusan desain; jangan menampilkan kartu kosong.

### 3.1 Header dan navigasi

Elemen:
- Logo resmi/identitas PPID dan nama madrasah.
- Navigasi utama dan submenu yang berasal dari modul Menu.
- Akses pencarian bila fitur pencarian publik sudah tersedia.
- Tombol/tautan layanan penting bila ditetapkan.
- Navigasi mobile yang dapat dioperasikan dengan keyboard dan sentuhan.

Nama menu dan URL tidak boleh ditulis statis di view. Gunakan data navigasi CMS. Header harus konsisten pada Landing Page dan halaman dinamis.

### 3.2 Hero split

**Kolom kiri — content slider dengan background tetap**
- Satu foto background yang sama untuk seluruh slide; dikelola melalui Media Library.
- Setiap slide mengganti judul/pesan, deskripsi, tombol Portal Utama, dan tombol Manajemen sebagai satu paket.
- Tidak ada pergantian foto antar-slide.
- Label, URL, urutan, dan status slide dikelola dari backend.
- Navigasi manual, indikator posisi, autoplay yang dapat dihentikan, dan dukungan reduced motion.

**Kolom kanan**
- Panel ringkasan Statistik Layanan SAPA.
- Tampilkan angka agregat yang tersedia, misalnya total ulasan, rata-rata penilaian, dan distribusi bintang.
- Tampilkan keterangan sumber dan waktu pembaruan.
- Jika sinkronisasi belum tersedia, tampilkan status yang jelas dan tidak mengarang angka.

Hero harus menjaga keseimbangan visual; panel SAPA tidak boleh mengambil seluruh ruang sehingga pesan utama kehilangan fokus.

### 3.3 Akses layanan / tautan cepat

Kumpulan kartu atau tautan ringkas ke layanan yang paling sering digunakan, misalnya:
- SAPA.
- Permohonan informasi.
- Pengajuan keberatan.
- Pengaduan.
- Tautan lain yang disetujui pemilik proyek.

Label, URL, urutan, ikon, dan status tampil dikelola melalui Dashboard. Hindari daftar tautan statis yang tidak dapat diubah operator.

### 3.4 Pengumuman dan informasi terbaru

Menampilkan informasi penting yang perlu mendapat perhatian. Jika sumber datanya belum ditetapkan atau belum ada konten, section dapat disembunyikan. Jangan mencampur pengumuman manual dengan berita WordPress tanpa label sumber yang jelas.

### 3.5 Program madrasah

Area ringkas untuk program/layanan madrasah yang relevan dengan konteks PPID. Konten dapat berupa kartu atau blok yang ditata dari editor. Nama program, ringkasan, gambar, dan tautan harus bersumber dari data yang diberikan pemilik proyek.

### 3.6 Kabar dan berita

- Mengambil artikel dari integrasi WordPress sesuai kontrak integrasi.
- Menampilkan judul, tanggal, ringkasan, gambar unggulan bila tersedia, dan tautan sumber.
- Jumlah artikel dan atribusi sumber dapat diatur.
- Jika gambar unggulan gagal tersedia, gunakan fallback visual yang konsisten; jangan menampilkan broken image.
- Jika sinkronisasi gagal, pertahankan cache terakhir yang valid atau tampilkan empty/error state yang ramah.
- Berita eksternal harus diberi atribusi yang jelas.

Catatan audit implementasi saat dokumen dibuat: `WordPressNewsSyncService` meminta `_embed=wp:featuredmedia`, tetapi proses normalisasi yang diperiksa belum menyimpan gambar unggulan; kolom cache gambar tetap null. Dukungan gambar berita harus diselesaikan sebagai pekerjaan implementasi, bukan diasumsikan sudah aktif.

### 3.7 Statistik Layanan SAPA — khusus integrasi SAPA

Bagian ini khusus data layanan SAPA. Contoh indikator:
- Total ulasan masyarakat.
- Rata-rata penilaian.
- Jumlah/distribusi ulasan per bintang.

Aturan:
- Sumber hanya integrasi SAPA yang telah diverifikasi.
- Tampilkan waktu pembaruan.
- Tidak boleh mengisi dengan angka statistik madrasah.
- Tidak boleh menggandakan bagian Statistik Madrasah.
- Jika data SAPA belum tersedia, tampilkan status belum tersedia.

**Penempatan visual utama:** panel pada sisi kanan hero split. Bila dibutuhkan ringkasan SAPA tambahan di section lain, jangan menduplikasi metrik yang sama tanpa alasan informasi yang jelas.

### 3.8 Statistik Madrasah — terpisah dari SAPA

Section ini berisi profil angka dan capaian kelembagaan MTsN 4 Jombang, bukan metrik layanan PPID/SAPA.

Kelompok indikator yang dapat dipilih setelah data dan sumber diverifikasi:

1. **Peserta didik**
   - Total peserta didik aktif.
   - Jumlah peserta didik laki-laki dan perempuan.
   - Jumlah per tingkat VII, VIII, dan IX.
   - Tren per tahun pelajaran bila data historis tersedia.

2. **Pendidik dan tenaga kependidikan**
   - Jumlah guru.
   - Jumlah tenaga kependidikan.
   - Komposisi ASN/non-ASN bila tersedia dan layak dipublikasikan.
   - Kualifikasi pendidikan atau sertifikasi hanya bila datanya valid dan telah disetujui.

3. **Rombongan belajar**
   - Jumlah rombel keseluruhan.
   - Jumlah rombel per tingkat.
   - Rata-rata peserta didik per rombel bila perhitungannya dapat dipertanggungjawabkan.

4. **Sarana dan prasarana**
   - Ruang kelas, laboratorium, perpustakaan, ruang pendidik, ruang administrasi, sanitasi/WC, dan fasilitas relevan lainnya.
   - Kondisi sarana hanya ditampilkan bila ada data inventaris terverifikasi.

5. **Profil kelembagaan**
   - Tahun berdiri.
   - NSM/NPSN.
   - Status madrasah.
   - Akreditasi dan tahun penetapannya.
   - Luas lahan/bangunan hanya bila sumber resmi tersedia.

6. **Prestasi dan program**
   - Jumlah prestasi per periode/kategori bila rekapnya tersedia.
   - Program unggulan yang aktif dan telah dikonfirmasi.
   - Capaian program hanya bila memiliki bukti/sumber yang jelas.

**Tampilan ringkas Landing Page:** pilih sekitar 4–6 indikator utama yang paling bermakna, disertai periode data dan tautan menuju halaman statistik rinci jika halaman tersebut disediakan.

**Tampilan rinci:** dapat menggunakan kartu Statistik, Grafik, dan Datatable melalui mekanisme Objek yang sudah ditetapkan Master CMS. Grafik tren hanya boleh dibuat jika tersedia data lintas periode yang sebanding.

Setiap indikator wajib memiliki:
- Nama indikator.
- Nilai dan satuan.
- Periode/tahun pelajaran atau tanggal acuan.
- Sumber data.
- Tanggal pembaruan.
- Catatan/definisi bila istilah berpotensi ambigu.
- Status verifikasi sebelum publikasi.

Jangan menampilkan data personal guru/siswa. Jangan mengarang angka, tren, akreditasi, luas, atau prestasi. Bila data belum tersedia, minta kepada pemilik proyek ketika bagian ini mulai diisi.

### 3.9 Kontak dan footer

Konten yang dapat dikelola:
- Alamat.
- Email dan telepon.
- Tautan media sosial.
- Tautan layanan/kanal resmi.
- Identitas PPID dan madrasah.
- Teks hak cipta/kredit.

Footer harus memiliki kontras yang baik, tidak berisi data dummy saat publikasi, dan konsisten di semua halaman.

---

## 4. Dua belas kelompok pengaturan Landing Page di Dashboard

Dashboard harus menyediakan pengelolaan yang jelas per kelompok, bukan satu textarea besar berisi kode slot. Setiap kelompok dapat memiliki pengaturan konten, media, urutan, dan status tampil sesuai kebutuhannya.

| No. | Kelompok pengaturan | Isi yang dikelola |
|---:|---|---|
| 01 | Identitas dan Header | Logo, nama situs, nama madrasah, tagline bila disetujui, navigasi, pencarian, CTA header |
| 02 | Hero Utama | Background tetap dari Media Library; daftar slide; pesan/judul/deskripsi; tombol Portal Utama dan Manajemen; urutan, status, autoplay, dan pengaturan komposisi |
| 03 | Statistik Layanan SAPA | Metrik SAPA dari integrasi, pilihan metrik tampil, urutan, atribusi, status |
| 04 | Akses Layanan / Tautan Cepat | Label, URL, ikon, urutan, status tampil |
| 05 | Pengumuman dan Informasi | Judul section, sumber konten, jumlah item, pilihan tampil, empty state |
| 06 | Program Madrasah | Kartu program, ringkasan, media, tautan, urutan, status |
| 07 | Kabar dan Berita | Sumber WordPress, jumlah artikel, atribusi, opsi gambar unggulan, status section |
| 08 | Pengantar / Profil Singkat | Judul, teks pengantar, gambar pendukung, tautan menuju halaman profil |
| 09 | Statistik Madrasah | Kelompok indikator, nilai, satuan, periode, sumber, tanggal pembaruan, catatan, tampilan kartu/grafik/tabel |
| 10 | Galeri / Dokumentasi | Sumber album yang disetujui, judul, deskripsi, jumlah/kolom, caption, status |
| 11 | Kontak dan Media Sosial | Alamat, email, telepon, tautan sosial, kanal layanan |
| 12 | Footer dan SEO | Teks footer, kredit, meta title/description, OG image, robots, canonical sesuai kebutuhan |

Catatan pengelompokan:
- Nomor 03 dan 09 adalah dua kelompok berbeda. Nomor 03 hanya SAPA; nomor 09 hanya statistik kelembagaan/madrasah.
- Kelompok 10 menggunakan Media Library atau sumber Album Foto Google Drive yang telah disetujui. Jangan membuat penyimpanan gambar kedua.
- Navigasi tetap dikelola melalui modul Menu; kelompok 01 mengatur bagaimana header menampilkan navigasi, bukan membuat daftar menu tandingan.
- Pengaturan 12 kelompok ini adalah rancangan UX Dashboard. Implementasi field dan penyimpanan wajib mengikuti audit serta model data Master CMS. Jangan membuat tabel baru sebelum memastikan apakah kebutuhan dapat dipenuhi melalui halaman/blok/Objek yang sudah ada.

---

### 4.1 Portal Layanan Digital Madrasah

Semua tombol/tautan yang ada pada portal lama wajib tetap tersedia pada Landing Page baru. Tampilkan dalam kelompok **Portal Layanan Digital Madrasah** yang dapat dikelola melalui backend (label, URL, ikon, urutan, status). Tombol Portal Utama dan Manajemen juga menjadi CTA per slide Hero. Inventaris nama/URL final harus direkonsiliasi dari arsip portal lama sebelum publikasi; URL yang belum diverifikasi tidak boleh ditebak. Data dummy hanya untuk pengembangan dan harus ditandai.

---

## 5. Pengelolaan Halaman dinamis

### 5.1 Template dasar halaman

Halaman dinamis menggunakan kerangka publik yang konsisten:
1. Header dan navigasi global.
2. Breadcrumb bila struktur URL/menu mendukung.
3. Judul halaman (H1).
4. Ringkasan/pengantar bila diisi.
5. Alur blok konten.
6. Footer global.

Halaman tidak boleh terasa seperti Landing Page mini. Prioritaskan keterbacaan, hierarki informasi, dan navigasi dokumen.

### 5.2 Konten default dan editor

Setiap halaman dinamis baru harus langsung memiliki blok native **Teks Kaya** sehingga operator dapat mulai menulis tanpa membuat Objek terlebih dahulu.

Teks Kaya mendukung paragraf, heading, penekanan, tautan, daftar, kutipan, alignment dasar, pemisah, dan gambar inline. Gambar inline dipilih/diunggah melalui Media Library, dengan alt text, caption, alignment, dan ukuran yang sesuai.

Blok Objek khusus ditambahkan jika dibutuhkan:
- Button CTA.
- Datatable.
- Grafik.
- Statistik.
- Kalender.
- Album Foto Google Drive.
- Embed Internal.

Teks Kaya dan gambar inline bukan Objek Library. Jangan mengubahnya menjadi objek reusable wajib. Jangan menempatkan semua jenis konten sebagai objek mandiri.

### 5.3 Aturan pemakaian Objek

- Objek reusable dipilih dari Library dan direferensikan oleh blok halaman.
- Perubahan instance reusable harus memperlihatkan halaman yang terdampak.
- Menghapus blok dari halaman tidak sama dengan menghapus instance Library.
- Jangan membuat mekanisme penyusunan halaman kedua selain `halaman_blok`.
- Grafik/Statistik manual tidak otomatis mengambil SAPA.
- Kalender menampilkan agenda dalam format kalender/daftar sesuai perangkat.
- Embed Internal hanya memakai sumber allowlist; bukan HTML/JavaScript bebas.

### 5.4 Template sebagai presentasi

Metadata template halaman tidak boleh menjadi alasan membuat jalur konten paralel. Template hanya menentukan presentasi/kerangka visual; konten tetap berasal dari halaman dan `halaman_blok`.

Pemilihan template harus dikelola melalui Dashboard bila lebih dari satu template disediakan. Template yang dipilih harus menggunakan renderer yang terdaftar/diizinkan, bukan nama view bebas dari input operator.

---

## 6. Responsivitas dan aksesibilitas

### Desktop
- Hero dua kolom dengan proporsi seimbang.
- Grid kartu menyesuaikan lebar konten.
- Navigasi horizontal dan submenu jelas.
- Tabel dapat digulir horizontal bila lebar kolom tidak cukup.

### Tablet
- Kurangi jumlah kolom tanpa mengecilkan teks berlebihan.
- Panel hero boleh menjadi dua baris bila ruang sempit.
- Navigasi tetap dapat diakses.

### Mobile
- Hero menjadi satu kolom; pesan utama mendahului panel SAPA.
- Kartu menjadi satu kolom atau carousel hanya bila benar-benar meningkatkan pengalaman.
- Tombol memiliki area sentuh memadai.
- Tabel memiliki pembungkus horizontal atau representasi daftar yang sesuai.
- Tidak boleh ada overflow horizontal seluruh halaman.
- Menu mobile dapat dibuka/ditutup dengan keyboard dan pembaca layar.

### Aksesibilitas
- Struktur heading berurutan.
- Kontras teks dan tombol memadai.
- Semua gambar bermakna memiliki alt text.
- Ikon dekoratif tidak menjadi satu-satunya label.
- Fokus keyboard terlihat.
- Link dan tombol memiliki nama yang jelas.
- Grafik menyediakan ringkasan tekstual atau tabel data.
- Iframe Embed Internal memiliki title dan fallback tautan.

---

## 7. Aturan media dan gambar

1. Media gambar dikelola terpusat melalui Media Library.
2. Gunakan gambar dengan izin publikasi yang jelas.
3. Foto hero/berita/galeri harus relevan dan berkualitas; hindari gambar stok generik yang tidak merepresentasikan madrasah.
4. Simpan alt text yang menjelaskan fungsi/isi gambar.
5. Pertahankan rasio gambar sesuai konteks: berita unggulan 16:9; foto dokumentasi dapat memakai rasio asli dalam grid yang konsisten.
6. Gambar tidak boleh meregang atau terpotong secara tidak wajar.
7. Jika gambar tidak tersedia, gunakan fallback yang didesain; jangan broken image.
8. Penghapusan media yang masih digunakan harus dicegah atau memerlukan tindakan yang aman dan eksplisit.
9. Album Google Drive menggunakan sumber tepercaya yang disetujui Super Admin dan harus menghormati izin publikasi.
10. Gambar statistik/infografik tidak boleh menggantikan data tekstual yang dapat dibaca.

---

## 8. Data yang akan diminta saat pengerjaan/pengisian

Pemilik proyek tidak perlu menyiapkan semua data sebelum implementasi dimulai. Minta data hanya saat komponen terkait benar-benar akan diisi atau diuji dengan konten nyata.

Contoh permintaan berdasarkan tahap:

| Bagian | Data yang diminta saat diperlukan |
|---|---|
| Identitas | Logo resmi, nama/identitas yang harus ditampilkan, tagline jika ada |
| Hero | Judul, pengantar, CTA dan URL |
| Akses layanan | URL resmi masing-masing layanan dan label yang disetujui |
| Program | Nama program, ringkasan, foto, tautan |
| Pengumuman/berita | Sumber konten dan kebijakan pemilihan |
| Statistik SAPA | Akses/kontrak sumber integrasi, definisi metrik dan verifikasi hasil |
| Statistik Madrasah | Rekap resmi peserta didik, GTK, rombel, sarpras, profil, periode, sumber |
| Galeri | Folder Drive/sumber dokumentasi yang diizinkan dan izin publikasi |
| Kontak | Alamat, email, telepon, media sosial/kanal resmi |
| Footer/SEO | Teks resmi, kredit, deskripsi situs, gambar OG |

Saat meminta data:
- Ajukan permintaan yang spesifik untuk satu bagian yang sedang dikerjakan.
- Jelaskan format dan periode data yang dibutuhkan.
- Jika data belum tersedia, tandai bagian sebagai belum diisi atau nonaktifkan section.
- Jangan meminta ulang informasi yang sudah ada di repository atau telah diberikan pemilik proyek.
- Data dummy hanya untuk pengembangan dan harus diberi label; jangan dipublikasikan.

---

## 9. Baseline implementasi saat guideline disusun (catatan historis)

Bagian ini adalah snapshot historis saat guideline pertama disusun, bukan status implementasi terkini. Perubahan setelah tanggal tersebut dicatat dalam `docs/REFACTORING-2.md`; audit ulang wajib dilakukan sebelum menjadikan temuan tabel ini sebagai fakta kondisi sekarang.

| Area | Kondisi yang ditemukan | Implikasi pekerjaan |
|---|---|---|
| Landing Page | `Home::index` memuat satu view Landing Page khusus. Slot saat ini terbatas pada hero, layanan, berita, statistik, kontak. | Perlu memperluas section dan pengelolaan visual; tidak cukup hanya menambah teks slot. |
| Hero | View saat ini berupa satu kartu hero lebar, belum split dengan panel SAPA di kanan. | Perlu implementasi komposisi Opsi B. |
| SAPA | Data SAPA sudah diambil melalui service cache dan ditampilkan sebagai statistik layanan. | Pertahankan sebagai sumber SAPA; pindahkan/komposisikan pada panel kanan hero sesuai rancangan. |
| Statistik Madrasah | Belum terlihat sumber data/model khusus untuk statistik kelembagaan. | Rancang setelah audit model data dan tentukan cara pengelolaan tanpa mengarang nilai atau menggandakan mekanisme. |
| Berita | Integrasi WordPress mengambil title/excerpt/link dan meminta featured media. Normalisasi yang diperiksa belum menyimpan featured image. | Lengkapi pemetaan media dan fallback sebelum menyatakan gambar berita aktif. |
| Header Landing Page | Saat ini hanya menampilkan nama situs dan nama madrasah; belum terlihat logo/pencarian di view Landing Page. | Lengkapi dengan identitas dan navigasi CMS. |
| Pengaturan Beranda | Settings saat ini memiliki field hero dan `landing_slot_order` berupa daftar slot. | Evolusikan ke editor section terstruktur; hindari menjadikan textarea slot sebagai antarmuka utama. |
| Halaman dinamis | Pembuatan halaman melalui `PageBlockService` otomatis membuat blok Teks Kaya awal. | Pertahankan perilaku default ini. |
| Editor | Page Editor sudah memiliki canvas, pengelolaan blok, Teks Kaya, dan penambahan Objek. | Tingkatkan pengalaman/preview; jangan mengganti model blok. |
| Media | Media Library lokal menyediakan upload dan pencarian gambar untuk editor; batas upload yang diperiksa 5 MB, JPG/PNG/GIF/WebP. | Gunakan picker yang sama untuk gambar inline dan kebutuhan media halaman; audit metadata/penggunaan sebelum perubahan. |
| Renderer halaman | Halaman dinamis dirender melalui `PageRendererService`, `public/page`, dan `public/layout`. | Template harus dikembangkan sebagai lapisan presentasi di atas konten blok yang sama. |
| Pemilihan template | Pada alur renderer yang diperiksa, view halaman dan layout dipanggil tetap; metadata template belum terlihat menentukan renderer. | Audit lanjutan diperlukan sebelum menambah pilihan template di Dashboard. |

File yang diperiksa antara lain:
- `docs/MASTER-CMS.md`
- `docs/DATA-MENU-HALAMAN-SEED.md`
- `app/Controllers/Home.php`
- `app/Views/public/landing.php`
- `app/Views/public/layout.php`
- `app/Views/public/page.php`
- `app/Services/PageRendererService.php`
- `app/Services/PageBlockService.php`
- `app/Controllers/Manager/HalamanController.php`
- `app/Views/manager/halaman/editor.php`
- `app/Views/manager/halaman/form.php`
- `app/Controllers/Manager/MediaController.php`
- `app/Controllers/Manager/MasterController.php`
- `app/Views/manager/master/settings.php`
- `app/Services/WordPressNewsSyncService.php`
- `app/Config/Routes.php`
- `database/schema.sql`

---

## 10. Tahapan implementasi yang disarankan

Urutan kerja berikut menjaga perubahan tetap terukur dan dapat diuji.

### Tahap A — Audit lanjutan dan pemetaan
- Periksa seluruh view Landing Page, halaman, objek, navigasi, media, dan settings.
- Periksa tes yang berkaitan dan data seed.
- Petakan seluruh field Dashboard saat ini terhadap 12 kelompok pengaturan.
- Verifikasi apakah statistik madrasah dapat dikelola melalui mekanisme yang sudah ada atau membutuhkan model khusus.
- Pastikan kontrak WordPress/SAPA dan pemilihan template.

### Tahap B — Fondasi desain publik
- Tetapkan token desain dan komponen global.
- Samakan header, navigasi, footer, container, typography, button, card, dan breakpoint.
- Pastikan halaman dinamis dan Landing Page memiliki identitas visual yang konsisten.

### Tahap C — Landing Page Opsi B
- Implementasikan hero split.
- Tempatkan panel SAPA di sisi kanan.
- Implementasikan section layanan, pengumuman, program, berita, statistik madrasah, galeri, dan kontak sesuai konfigurasi.
- Pastikan section dapat diatur dari Dashboard dan tidak hardcode.

### Tahap D — Dashboard Landing Page
- Ganti pengaturan slot sederhana dengan antarmuka section terstruktur.
- Sediakan pengaturan tampil/nonaktif, urutan, judul, deskripsi, konten, media, dan opsi khusus setiap section.
- Pisahkan SAPA dan Statistik Madrasah.
- Validasi peran Operator/Super Admin sesuai Master.

### Tahap E — Template halaman dinamis
- Tetapkan template dasar dan variasi layout yang memang diperlukan.
- Hubungkan pilihan template dengan renderer terdaftar.
- Pastikan semua template merender sumber konten yang sama: metadata halaman dan `halaman_blok`.
- Pertahankan Teks Kaya default dan gambar inline.

### Tahap F — Integrasi, responsivitas, dan acceptance
- Lengkapi gambar unggulan WordPress.
- Uji fallback SAPA/WordPress/Drive.
- Uji desktop, tablet, mobile, keyboard, kontras, dan empty state.
- Uji preview dan halaman publish.
- Jalankan PHPUnit dan pemeriksaan regresi sebelum tahap diterima.

Urutan ini adalah rekomendasi pelaksanaan guideline; Plan Refactoring dan Master CMS tetap mengatur tahapan resmi proyek. Jangan melompati acceptance tahap yang diwajibkan Master.

---

## 11. Kriteria penerimaan

### Landing Page
- [ ] Hero tampil split pada desktop dan menjadi satu kolom pada mobile.
- [ ] Panel SAPA menampilkan hanya metrik SAPA, beserta sumber dan waktu pembaruan.
- [ ] Statistik Madrasah tampil terpisah dan setiap nilai memiliki periode serta sumber.
- [ ] Semua section dapat diatur dari Dashboard tanpa mengedit view.
- [ ] Urutan section dapat diubah dan section dapat dinonaktifkan.
- [ ] Header memakai identitas dan navigasi CMS.
- [ ] Tautan layanan berasal dari pengaturan CMS.
- [ ] Berita menampilkan gambar unggulan bila tersedia dan fallback bila tidak.
- [ ] Kontak, sosial media, dan footer berasal dari pengaturan.
- [ ] Tidak ada angka atau konten dummy yang tampil sebagai informasi resmi.

### Halaman dinamis
- [ ] Halaman baru otomatis memiliki Teks Kaya.
- [ ] Gambar inline dipilih dari Media Library dan tersimpan sebagai referensi media.
- [ ] Objek khusus dapat ditambahkan sebagai blok dan urutannya dapat diubah.
- [ ] Template hanya mengubah presentasi, bukan membuat penyimpanan konten kedua.
- [ ] Preview konsisten dengan halaman publik.
- [ ] Metadata SEO, status draft/publish, dan navigasi bekerja sesuai hak akses.

### Kualitas umum
- [ ] Tidak ada overflow horizontal di mobile.
- [ ] Semua gambar memiliki alt text sesuai fungsi.
- [ ] Kontras dan navigasi keyboard dapat digunakan.
- [ ] Empty/error state ditangani.
- [ ] Pengujian regresi lulus dan hasilnya dicatat.
- [ ] Data dummy diberi penanda noindex/tidak dipublikasikan.

---

## 12. Aturan perubahan dokumen

1. Master CMS v3.1 tetap menjadi sumber normatif tunggal.
2. Perubahan kebutuhan arsitektur harus dilakukan pada Master terlebih dahulu.
3. Perubahan visual dan field Dashboard dapat dicatat di guideline ini selama tidak bertentangan dengan Master.
4. Jangan menambahkan tabel, jenis blok, atau jalur konten baru hanya untuk memenuhi kebutuhan visual sebelum audit model data.
5. Data resmi selalu berasal dari pemilik proyek atau sumber resmi yang dapat diverifikasi.
6. Setiap perubahan implementasi harus disertai pengujian dan catatan hasil yang benar-benar dijalankan.

**Kesimpulan:** Landing Page menggunakan Opsi B sebagai komposisi utama dengan panel Statistik Layanan SAPA di sisi kanan hero. Statistik Madrasah menjadi section tersendiri. Halaman dinamis menggunakan template publik yang konsisten, dengan Teks Kaya dan gambar inline sebagai kemampuan dasar, sedangkan Objek khusus ditambahkan sesuai kebutuhan. Seluruh konten dan pengaturan tampilan dikelola melalui Dashboard, dan data yang belum tersedia diminta pada saat pengerjaan/pengisian bagian tersebut.


## 10. Ketentuan konsistensi setelah Master CMS v3.2

1. Landing Page bukan sistem konten tersendiri. Gunakan model halaman, `halaman_blok`, Page Editor, Library Objek, dan renderer publik yang sama dengan halaman dinamis.
2. Dua belas kelompok pengaturan pada Bagian 4 adalah pengelompokan kebutuhan UX Dashboard, bukan mandat membuat dua belas tabel atau slot konten. Konten disusun sebagai blok; pengaturan global hanya untuk konfigurasi situs yang benar-benar lintas halaman.
3. Data SAPA dan WordPress berasal dari lapisan Integrasi/Dataset. Komponen presentasi mengonsumsi dataset melalui kontrak; controller Landing Page tidak boleh memanggil service eksternal/cache khusus secara langsung.
4. Statistik Layanan SAPA dan Statistik Madrasah tetap dua domain data berbeda. Data kelembagaan memerlukan sumber resmi, periode, definisi, dan status verifikasi.
5. Seluruh temuan pada Bagian 9 harus direkonsiliasi terhadap kode aktual sebelum implementasi; jangan menyalin arsitektur legacy hanya karena tercantum dalam snapshot.


---

## Riwayat revisi

- **20 Desember 2026 — v3.3:** Menambahkan keputusan content slider Hero dengan satu background tetap, dua CTA yang berganti, panel SAPA statis, dan kewajiban mempertahankan seluruh tombol portal lama dalam kelompok Portal Layanan Digital Madrasah.
