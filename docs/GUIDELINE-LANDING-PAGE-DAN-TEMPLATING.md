# Guideline Landing Page dan Templating Halaman CMS

## Status Dokumen

- Jenis: dokumen turunan / guideline desain dan kebutuhan fungsional.
- Cakupan: Landing Page Beranda, pengelolaan konten melalui Dashboard, dan penggunaan sistem template pada halaman lain.
- Acuan normatif: `docs/MASTER-CMS.md` (Spesifikasi Sistem v3.1) dan `docs/DATA-MENU-HALAMAN-SEED.md`.
- Referensi visual: mockup **Opsi B — Hero split + panel statistik** dan arsip `mtsn4jombang-portal`.
- Dokumen ini tidak menggantikan Master CMS dan tidak menetapkan perubahan schema database. Jika ditemukan konflik, Master CMS tetap menjadi otoritas; konflik yang disebutkan di sini harus direkonsiliasi sebelum implementasi.

---

## 1. Latar Belakang dan Masalah

Landing Page yang sedang berjalan belum merepresentasikan rancangan visual yang dikehendaki dan belum menunjukkan pengalaman pengelolaan konten yang memadai untuk sebuah CMS.

Masalah yang harus diselesaikan:

1. **Tampilan belum mengikuti Opsi B.** Komposisi hero masih berupa satu bidang lebar, sedangkan acuan yang diminta adalah hero dua kolom: narasi/aksi di sisi kiri dan panel statistik SAPA di sisi kanan.
2. **Panel SAPA belum menyatu dengan hero.** Statistik saat ini ditampilkan sebagai bagian terpisah. Pada rancangan Opsi B, panel statistik merupakan pasangan visual hero.
3. **Identitas visual belum konsisten.** Logo, warna, tipografi, ikon, tombol, dan detail interaksi perlu mengacu pada identitas portal madrasah.
4. **Konten berpotensi terkunci di template.** Judul, deskripsi, tombol, tautan, gambar, urutan bagian, dan materi lain tidak boleh mengharuskan perubahan kode untuk setiap pembaruan redaksional.
5. **Belum ada batas yang tegas antara template dan konten.** Perubahan isi seharusnya dilakukan Operator/Super Admin dari Dashboard; perubahan struktur komponen atau kemampuan baru tetap merupakan pekerjaan developer.
6. **Kebutuhan halaman lain belum terhubung dengan sistem template.** Beranda adalah jenis halaman khusus, tetapi CMS juga harus menyediakan template yang dapat dipakai ulang untuk halaman dinamis lainnya.
7. **Integrasi eksternal harus memiliki fallback.** Kegagalan SAPA atau WordPress tidak boleh merusak tampilan keseluruhan halaman.
8. **Data contoh berisiko dianggap sebagai data resmi.** Seluruh data pengembangan harus memiliki penanda dummy/mockup dan tidak boleh dipublikasikan sebagai fakta final.

Dokumen ini menetapkan pemisahan tanggung jawab dan target perilaku sistem agar masalah tersebut tidak diselesaikan hanya dengan mempercantik file view.

## 2. Otoritas Referensi

### 2.1 Opsi B — acuan komposisi Landing Page

Opsi B adalah arah visual yang secara eksplisit diminta kembali oleh pemilik proyek. Struktur utamanya:

- Header identitas dan navigasi.
- Hero split: teks dan tombol aksi di kiri; panel statistik SAPA di kanan.
- Kartu/label kategori atau tautan cepat yang relevan.
- Bagian berita/kabar terbaru.
- CTA SAPA berbentuk ribbon/banner.
- Footer identitas, kontak, kanal media sosial, dan kredit.

Opsi B menjadi acuan komposisi dan hierarki visual. Mockup bukan kode produksi yang harus disalin mentah-mentah; implementasi harus mengikuti arsitektur, keamanan, aksesibilitas, dan mekanisme konten CMS.

### 2.2 `mtsn4jombang-portal` — acuan identitas visual

Portal lama menjadi guideline untuk kesinambungan identitas, bukan acuan untuk menyalin layout orbit/lingkaran layanan ke halaman PPID.

Hal yang perlu dipelajari dan dipertahankan secara konsisten:

- Logo resmi dan proporsi penggunaannya.
- Keluarga warna forest/deep green, emerald, mint, teal, dan gold sebagai aksen.
- Kontras teks dan latar yang jelas.
- Gaya ikon outline yang konsisten.
- Karakter tombol, border, radius, bayangan, dan gradasi yang tidak berlebihan.
- Responsivitas, fokus keyboard, hover/focus state, dan pengurangan animasi untuk pengguna yang memilih reduced motion.

Nilai warna final harus diinventarisasi dari aset/CSS portal dan disatukan menjadi design tokens. Jangan membuat beberapa palet yang saling bertentangan.

### 2.3 Master CMS dan dokumen data

- Master CMS mengatur arsitektur, Page Editor, blok, objek, keamanan, integrasi, dan aturan publikasi.
- DATA MENU, SUBMENU, HALAMAN, DAN SEED KONTEN mengatur struktur halaman dan contoh komposisi konten.
- Guideline ini menjelaskan penerapan visual dan pengalaman pengelolaan untuk Landing Page serta hubungan dengan template halaman lain.

**Catatan rekonsiliasi:** Master CMS v3.1 §8 menyebut Opsi B sebagai referensi historis untuk dievaluasi, sedangkan keputusan K49 menyatakan Opsi B sebagai keputusan final. Pemilik proyek kini kembali menegaskan Opsi B sebagai tampilan yang dikehendaki. Pada implementasi, gunakan Opsi B sebagai arah visual yang disetujui; revisi Master CMS pada tahap rekonsiliasi dokumentasi agar tidak ada dua pernyataan yang bertentangan. Selain itu, keputusan lama K3/K49/K50 dan P3 perlu dibaca bersama kebutuhan pengelolaan konten dinamis dalam Master v3.1.

---

## 3. Prinsip Arsitektur: Template, Konten, dan Blok

Ketiga konsep ini tidak boleh dicampur.

### 3.1 Template

Template adalah kerangka presentasi yang disediakan developer. Template menentukan:

- jenis layout dan struktur visual;
- slot/area yang dapat diisi;
- komponen renderer yang digunakan;
- aturan responsif;
- variasi tampilan yang diizinkan;
- perilaku fallback dan empty state.

Template bukan tempat menyimpan naskah, angka statistik, URL tombol, atau isi berita.

### 3.2 Konten

Konten adalah materi yang diubah melalui Dashboard tanpa mengubah kode, misalnya:

- judul dan deskripsi hero;
- label, URL, dan gaya tombol yang diizinkan;
- gambar/banner dan teks alternatif;
- judul serta pengantar bagian;
- label kartu, tautan, dan urutannya;
- konten Teks Kaya;
- data kontak dan tautan media sosial;
- pengaturan tampil/sembunyi untuk bagian yang memang disediakan template.

Konten harus disimpan sebagai data CMS dan tervalidasi di server.

### 3.3 Blok dan objek

Blok adalah unit yang ditempatkan dalam alur konten halaman. Teks Kaya dan gambar inline adalah kemampuan dasar editor. Objek khusus seperti CTA, Datatable, Grafik, Statistik, Kalender, Album Foto, dan Embed Internal mengikuti kontrak pada Master CMS.

Untuk halaman dinamis biasa, susunan konten menggunakan kontrak `halaman_blok` sebagai sumber kebenaran tunggal. Landing Page boleh memiliki slot khusus sesuai template, tetapi tidak boleh membuat mekanisme penyimpanan kedua yang bertentangan dengan arsitektur CMS. Hubungan slot Landing Page dengan model blok harus diputuskan dalam desain teknis sebelum implementasi.

### 3.4 Batas perubahan

| Perubahan | Dilakukan melalui |
|---|---|
| Mengganti judul, deskripsi, gambar, tombol, URL, teks, kontak | Dashboard CMS |
| Menambah/mengubah/menghapus konten dalam slot yang disediakan | Dashboard CMS |
| Mengubah urutan atau visibilitas bagian jika diizinkan template | Dashboard CMS |
| Memilih template yang tersedia untuk halaman | Dashboard CMS, sesuai hak akses dan kompatibilitas |
| Membuat jenis slot/komponen baru | Developer |
| Mengubah struktur markup, perilaku renderer, design system, atau aturan responsif | Developer |
| Menambah jenis Objek baru | Developer, mengikuti Master CMS |

Tujuannya: perubahan redaksional dan pembaruan informasi sehari-hari tidak membutuhkan developer, tetapi CMS juga tidak berubah menjadi page builder bebas yang dapat merusak struktur dan keamanan.

---

## 4. Guideline Tampilan Landing Page

### 4.1 Header

Komponen:
- Logo resmi.
- Nama/identitas MTsN 4 Jombang.
- Navigasi utama dari data menu CMS.
- Akses pencarian.
- Menu mobile yang dapat diakses dengan keyboard dan pembaca layar.

Konten/konfigurasi:
- Logo dan nama berasal dari pengaturan identitas situs.
- Navigasi berasal dari modul menu, bukan ditulis statis di view.
- Label dan tujuan pencarian mengikuti fitur pencarian CMS yang tersedia.

### 4.2 Hero split

**Kolom kiri — identitas dan ajakan:**
- Badge/keterangan singkat bila diaktifkan.
- Judul utama.
- Deskripsi/pengantar.
- Tombol aksi utama dan sekunder.
- Chip/kategori/tautan cepat bila disediakan pada konfigurasi template.

**Kolom kanan — panel statistik SAPA:**
- Judul panel.
- Ringkasan metrik yang diizinkan.
- Visualisasi distribusi sesuai kontrak data SAPA.
- Tanggal/waktu sinkronisasi terakhir.
- Status data yang jelas ketika belum tersedia atau sinkronisasi gagal.

Ketentuan:
- Panel SAPA adalah bagian dari komposisi hero, bukan section statistik terpisah.
- Hanya data agregat yang boleh ditampilkan sesuai kontrak integrasi; jangan menampilkan data ulasan individual.
- Jangan membuat angka contoh terlihat sebagai statistik nyata.
- Jika SAPA gagal, tampilkan fallback/empty state di dalam panel. Hero, navigasi, dan bagian lain tetap berfungsi.
- Pada layar sempit, konten hero dan panel disusun vertikal dengan urutan yang masuk akal.

### 4.3 Tautan cepat/kategori

- Berisi tautan menuju layanan atau halaman penting yang ditetapkan melalui CMS.
- Label, ikon dari daftar yang diizinkan, URL internal/eksternal, urutan, dan status aktif dikelola melalui Dashboard.
- Jangan membuat chip yang tidak memiliki tujuan navigasi.
- Jika tidak ada item aktif, bagian dapat disembunyikan sesuai aturan template.

### 4.4 Kabar/berita terbaru

- Sumber berita mengikuti integrasi WordPress yang telah diverifikasi.
- Kartu minimal menampilkan gambar unggulan, tanggal, judul, ringkasan, dan tautan menuju artikel sumber.
- Gambar unggulan harus memakai mekanisme cache/media yang disepakati; jangan mengarang URL gambar.
- Jika sumber tidak tersedia, tampilkan empty/error state yang tetap menjaga layout.
- Jumlah kartu dan perilaku tampilan ditentukan template; konten aktual berasal dari hasil sinkronisasi.

### 4.5 CTA SAPA

- Ribbon/banner CTA berada sebagai section tersendiri setelah konten utama yang relevan.
- Judul, deskripsi, label tombol, dan tujuan tombol dikelola dari Dashboard.
- Tujuan tombol hanya boleh berupa rute internal atau URL dengan skema/host yang diizinkan.
- CTA tidak boleh menampilkan tautan dummy pada website produksi.

### 4.6 Bagian lain sesuai rancangan data website

DATA MENU, SUBMENU, HALAMAN, DAN SEED KONTEN mencantumkan kebutuhan Beranda seperti pengantar, kartu tautan cepat, pengumuman terbaru, program madrasah, kabar terbaru, dan kontak ringkas.

Bagian-bagian tersebut harus direkonsiliasi terhadap susunan Opsi B sebelum kode dibuat. Jangan menghilangkan kebutuhan konten dari dokumen data hanya karena mockup visual tidak menampilkan semua bagian secara eksplisit. Setiap bagian harus memiliki keputusan: menjadi section Landing Page, menjadi tautan menuju halaman lain, atau tidak ditampilkan pada Beranda.

Untuk setiap section yang dipakai, judul, pengantar, data/kartu, gambar, tautan, visibilitas, dan urutan dikelola sesuai kemampuan Dashboard yang ditetapkan.

### 4.7 Footer

- Identitas dan logo madrasah.
- Alamat/kontak resmi yang sudah diverifikasi.
- Tautan media sosial resmi.
- Navigasi atau tautan penting.
- Kredit desain: **By : LemahTeles @2026** sesuai keputusan K49.

Data kontak dan sosial media diambil dari Settings/konten yang dikelola, bukan hardcode di view.

---

## 5. Pengelolaan Landing Page dari Dashboard

Dashboard harus menyediakan area pengelolaan Beranda yang mudah dipahami Operator. Nama menu dapat disesuaikan dengan struktur admin, tetapi fungsi berikut wajib tersedia.

### 5.1 Pengaturan umum Beranda

- Memilih template Landing Page yang tersedia (jika lebih dari satu).
- Mengatur status publikasi/draft sesuai workflow.
- Preview sebelum publikasi.
- Menampilkan penanda konten dummy.
- Menyimpan perubahan dan menerbitkan sesuai hak akses.
- Menampilkan validasi untuk field wajib, URL, gambar, dan sumber data.

### 5.2 Editor section/slot

Dashboard menampilkan daftar section sesuai slot yang didukung template, misalnya:

1. Hero.
2. Tautan cepat/kategori.
3. Pengantar atau section konten tambahan yang telah disetujui.
4. Pengumuman/program bila digunakan pada Beranda.
5. Kabar terbaru.
6. CTA SAPA.
7. Kontak ringkas.

Untuk tiap section, Dashboard menyediakan:
- aktif/nonaktif;
- judul dan pengantar;
- konfigurasi konten spesifik section;
- urutan tampil, jika urutan section boleh diubah;
- preview section;
- validasi dan status kelengkapan.

**Batasan:** Operator hanya dapat menyusun section yang didukung template. Operator tidak mengubah markup, CSS, JavaScript, query, atau jenis komponen melalui editor konten.

### 5.3 Editor Hero

Field minimum:
- badge/eyebrow (opsional);
- judul;
- deskripsi;
- tombol utama: label, tujuan, gaya terkurasi;
- tombol sekunder: label, tujuan, gaya terkurasi;
- daftar chip/tautan cepat jika dipakai;
- status tampil.

Panel statistik SAPA dikonfigurasi terpisah dari teks hero:
- aktif/nonaktif;
- judul panel;
- sumber data tetap SAPA;
- jenis metrik yang ditampilkan dari kontrak integrasi;
- format tanggal sinkronisasi.

Operator tidak boleh memasukkan angka SAPA manual melalui editor hero. Nilai panel berasal dari layanan sinkronisasi, dengan fallback jika belum ada data.

### 5.4 Editor section dan kartu

Field umum:
- judul section;
- deskripsi/pengantar;
- status aktif;
- urutan;
- sumber konten;
- batas jumlah item bila relevan.

Field tiap kartu:
- judul/label;
- ringkasan;
- gambar/media;
- alt text;
- URL tujuan;
- tanggal atau metadata yang memang tersedia;
- status tampil.

Jangan memaksa semua section memakai satu form generik jika kebutuhan datanya berbeda. Gunakan form terstruktur sesuai jenis section.

### 5.5 Preview dan publikasi

- Preview harus memakai renderer yang sama atau sedekat mungkin dengan halaman publik.
- Perubahan draft tidak boleh bocor ke pengunjung.
- Validasi dilakukan sebelum publish.
- Kegagalan integrasi eksternal tidak boleh menghapus konten lokal atau menghalangi seluruh halaman.
- Audit log mencatat perubahan konfigurasi/konten sesuai ketentuan Master CMS.

---

## 6. Sistem Template untuk Halaman Lain

Landing Page merupakan satu template khusus, bukan satu-satunya template dalam CMS. Sistem harus memungkinkan halaman lain menggunakan template yang telah disediakan developer.

### 6.1 Template yang disediakan

Tahap awal minimal:
1. **Landing Page** — komposisi khusus Beranda Opsi B.
2. **Default Page / Article** — halaman konten umum dengan Teks Kaya sebagai konten dasar.
3. **Index Page** — halaman pengantar yang dapat berisi Teks Kaya, tautan/kartu menuju subhalaman, dan blok/objek lain.
4. **Directory/List Page** — halaman yang menampilkan kumpulan data/konten melalui objek kontainer yang sesuai, bila dibutuhkan oleh rancangan website.

Template tambahan tidak boleh dibuat sebagai duplikasi view per halaman. Template harus menggunakan komponen renderer dan design tokens bersama.

### 6.2 Pemilihan template per halaman

Pada form halaman:
- pilih salah satu template yang tersedia dan kompatibel;
- tampilkan deskripsi singkat fungsi template;
- tampilkan preview/contoh struktur;
- pertahankan konten halaman ketika template diganti, selama bloknya kompatibel;
- beri peringatan jika ada blok/konfigurasi yang tidak dapat ditampilkan oleh template tujuan;
- jangan menghapus atau mengonversi konten secara diam-diam.

Template Landing Page hanya dapat dipakai pada halaman bertipe Beranda/LandingPage yang ditetapkan CMS. Halaman dinamis lain memakai template halaman umum yang sesuai.

### 6.3 Konten halaman umum

Setiap halaman dinamis baru:
- otomatis memiliki editor/konten dasar Teks Kaya;
- dapat menyisipkan gambar inline melalui Media Library;
- dapat menambah blok/Objek khusus melalui inserter;
- dapat mengurutkan blok;
- dapat preview, menyimpan draft, dan publish sesuai hak akses.

Ketentuan ini mengikuti Master CMS §5. Halaman tidak boleh diwajibkan membuat Objek Teks Kaya dari Library hanya untuk mulai menulis.

### 6.4 Reuse template dan objek

- Template adalah definisi tampilan dari developer.
- Instance Objek adalah data/konfigurasi yang dapat dipakai ulang.
- Halaman menyimpan referensi blok/instance sesuai kontrak Master.
- Perubahan pada template dapat memengaruhi semua halaman yang memakai template tersebut; perubahan harus diuji lintas halaman.
- Perubahan instance Objek reusable harus menampilkan daftar halaman pemakai dan dampaknya.
- Menghapus blok dari halaman tidak otomatis menghapus instance dari Library.

### 6.5 Bukan page builder bebas

CMS tidak ditargetkan menjadi editor drag-and-drop bebas tanpa batas. Pengguna memilih template, mengisi section/slot yang disediakan, dan menyusun blok yang diizinkan. Developer bertanggung jawab menambah kemampuan layout atau jenis komponen baru. Ini menjaga konsistensi desain, aksesibilitas, keamanan, dan kemudahan pemeliharaan.

---

## 7. Data dan Sumber Konten

| Bagian | Sumber data yang diharapkan | Pengelola |
|---|---|---|
| Identitas/logo | Settings dan Media Library | Super Admin |
| Navigasi | Modul menu CMS | Super Admin/Operator sesuai hak akses |
| Hero | Konten/configuration Landing Page | Operator |
| Tombol/tautan | Konfigurasi Landing Page dengan validasi URL | Operator |
| Panel statistik | Cache hasil sinkronisasi SAPA | Sistem; pengaturan tampilan oleh admin |
| Tautan cepat | Data tautan/section CMS | Operator |
| Pengumuman/program | Konten/objek CMS yang dipilih untuk slot Beranda | Operator |
| Kabar terbaru | Cache integrasi WordPress dan media unggulan | Sistem; konfigurasi sumber oleh admin |
| CTA SAPA | Konten/configuration Landing Page | Operator |
| Kontak/sosial media | Settings/konten identitas | Super Admin |
| Footer credit | Konfigurasi template sesuai keputusan desain | Developer/Super Admin sesuai kebijakan |

Sumber dan kontrak integrasi SAPA/WordPress harus diverifikasi dari kode serta respons aktual. Guideline ini tidak menganggap integrasi yang belum diuji sebagai sudah berfungsi.

---

## 8. Design System dan Responsivitas

### 8.1 Design tokens

Sebelum implementasi, buat satu sumber token desain untuk:
- warna brand, surface, background, text, muted, border, accent, success, warning, dan error;
- tipografi dan skala ukuran;
- spacing;
- radius;
- shadow;
- lebar konten dan breakpoint;
- gaya tombol, kartu, chip, badge, dan ikon.

Token diturunkan dari Opsi B dan aset portal lama. Nilai akhir harus ditinjau dari CSS/aset sumber, bukan ditebak atau disebar sebagai nilai berbeda di banyak view.

### 8.2 Perilaku responsive

- Desktop: hero dua kolom dengan proporsi seimbang; panel SAPA memiliki ruang cukup untuk angka dan visualisasi.
- Tablet: kolom dapat menyempit atau bertumpuk sesuai ruang.
- Mobile: hero menjadi satu kolom; panel statistik berada setelah narasi/tombol; kartu berita menjadi satu kolom atau pola yang tetap terbaca.
- Navigasi berubah menjadi menu mobile yang dapat dioperasikan keyboard.
- Tidak boleh ada horizontal overflow pada viewport kecil.
- Gambar menggunakan rasio yang konsisten dan tidak terdistorsi.
- Target sentuh cukup besar; teks tetap terbaca tanpa zoom.
- Animasi dekoratif menghormati `prefers-reduced-motion`.

### 8.3 Aksesibilitas

- Heading memiliki hierarki semantik.
- Gambar informatif memiliki alt text.
- Tombol/link memiliki nama yang jelas.
- Fokus keyboard terlihat.
- Kontras teks memenuhi standar aksesibilitas yang ditetapkan proyek.
- Status integrasi tidak hanya dibedakan dengan warna.
- Panel statistik memiliki ringkasan teks yang dapat dipahami tanpa mengandalkan visualisasi saja.

---

## 9. Masalah Implementasi yang Harus Diaudit

Sebelum perubahan kode, audit repository dan database untuk menjawab:

1. Bagaimana konfigurasi Landing Page saat ini disimpan? Apakah seluruh field yang tampil berasal dari Settings, tabel konten, atau hardcode?
2. Apakah editor Dashboard sudah memiliki modul khusus untuk mengelola section/slot Beranda?
3. Apakah `landing_slot_order` hanya mengatur urutan slot atau juga visibilitas dan konfigurasi tiap slot?
4. Bagaimana relasi Landing Page dengan kontrak `halaman_blok`? Pastikan tidak ada mekanisme penyimpanan paralel.
5. Apakah template halaman sudah merupakan entitas/registry yang dapat dipilih, atau masih berupa kondisi khusus pada controller/view?
6. Bagaimana data logo, kontak, sosial media, footer, CTA, dan gambar dikelola?
7. Apakah SAPA menampilkan data agregat yang benar, tanggal sinkronisasi, dan fallback?
8. Apakah integrasi WordPress menyimpan featured image sesuai keputusan K24 dan kontrak Master saat ini?
9. Apakah renderer preview sama dengan renderer publik?
10. Apakah role Super Admin dan Operator diuji untuk seluruh operasi pengelolaan konten?

Audit harus menghasilkan pemetaan: kondisi sekarang, kebutuhan target, gap, file terkait, dampak schema, dan tes yang diperlukan. Jangan langsung mengubah database sebelum audit membuktikan kebutuhan perubahan.

---

## 10. Kriteria Penerimaan

### A. Visual Landing Page
- [ ] Struktur visual mengikuti Opsi B: header, hero split, panel SAPA di sisi kanan, section konten, CTA ribbon, footer.
- [ ] Identitas visual selaras dengan portal madrasah.
- [ ] Panel SAPA menyatu dengan hero dan bukan section statistik terpisah.
- [ ] Berita/kabar menampilkan featured image yang valid atau fallback yang dirancang.
- [ ] Tidak ada data resmi atau tautan yang direka.

### B. Pengelolaan Dashboard
- [ ] Operator dapat mengubah konten hero tanpa mengubah kode.
- [ ] Operator dapat mengubah label/URL tombol dengan validasi.
- [ ] Operator dapat mengubah konten section/kartu yang disediakan.
- [ ] Operator dapat mengatur section aktif/nonaktif dan urutan jika diizinkan.
- [ ] Operator dapat preview sebelum publish.
- [ ] Draft tidak tampil di publik.
- [ ] SAPA tetap mengambil nilai dari sumber sinkronisasi, bukan input angka manual.

### C. Template halaman lain
- [ ] Template Landing Page terpisah dari template halaman umum.
- [ ] Halaman dinamis baru otomatis menyediakan Teks Kaya.
- [ ] Halaman umum dapat menggunakan gambar inline dan blok/Objek khusus.
- [ ] Template dapat dipakai ulang tanpa menduplikasi view per halaman.
- [ ] Pergantian template tidak menghilangkan konten tanpa peringatan dan penanganan eksplisit.

### D. Ketahanan dan kualitas
- [ ] Layout responsif pada desktop, tablet, dan mobile.
- [ ] SAPA/WordPress gagal tidak merusak keseluruhan halaman.
- [ ] Empty state, error state, dan data dummy ditandai.
- [ ] Validasi server-side, escaping, sanitasi, otorisasi, dan audit log berfungsi.
- [ ] Tes otomatis mencakup penyimpanan, preview, publikasi, renderer, integrasi fallback, dan role.

---

## 11. Urutan Pekerjaan yang Disarankan

1. Rekonsiliasi guideline ini dengan Master CMS v3.1, khususnya §8, keputusan K49/K50/K67, serta ketentuan template dan blok.
2. Audit implementasi Landing Page, Settings, Page Editor, renderer, integrasi SAPA/WordPress, schema, dan data terkait.
3. Buat desain teknis: model konfigurasi section/slot, relasi dengan halaman dan `halaman_blok`, registry template, form Dashboard, serta renderer.
4. Buat prototipe visual frontend dengan data dummy bertanda.
5. Implementasikan pengelolaan konten Landing Page di Dashboard.
6. Integrasikan sumber data SAPA/WordPress dengan cache dan fallback yang telah diverifikasi.
7. Pastikan template halaman umum dan Landing Page berbagi design system serta komponen renderer yang tepat.
8. Jalankan tes otomatis dan uji manual lintas role/perangkat.
9. Minta acceptance pemilik proyek sebelum masuk ke pengisian konten resmi.

Tidak ada reset database atau perubahan schema yang otomatis diizinkan oleh dokumen guideline ini. Keputusan schema hanya dibuat setelah audit dan desain teknis, sesuai Master CMS.

---

## 12. Hal yang Belum Menjadi Keputusan Teknis

Hal berikut harus dijawab melalui audit atau desain teknis, bukan dengan menebak:

- Apakah konfigurasi section Landing Page disimpan sebagai entitas khusus, konfigurasi template, atau representasi blok halaman yang diperluas.
- Apakah urutan section dapat diubah bebas oleh Operator atau hanya dalam batas kelompok/slot yang ditentukan template.
- Apakah template halaman akan disimpan sebagai registry kode saja atau juga memiliki metadata yang dapat dikelola dari Dashboard.
- Bagaimana kompatibilitas blok ditangani saat template suatu halaman diganti.

Default desain: struktur dan jenis komponen tetap dikendalikan developer; konten, status tampil, dan urutan section yang diizinkan dikelola melalui Dashboard. Pendekatan ini memberi fleksibilitas tanpa menjadikan CMS page builder bebas.

## 13. Penegasan Akhir

Landing Page harus menjadi halaman yang dinamis dari sisi konten, bukan halaman hardcode. Dashboard menjadi tempat Operator mengelola isi dan konfigurasi section yang telah disediakan. Developer menyediakan template, design system, renderer, serta jenis komponen yang aman dan konsisten.

Template Landing Page Opsi B adalah salah satu template khusus dalam sistem CMS. Halaman-halaman lain menggunakan template umum atau template khusus lain yang disediakan developer, dengan Page Editor berbasis blok sesuai Master CMS. Dengan demikian, CMS memiliki satu fondasi templating dan rendering yang konsisten, bukan kumpulan halaman statis yang dibuat satu per satu.
