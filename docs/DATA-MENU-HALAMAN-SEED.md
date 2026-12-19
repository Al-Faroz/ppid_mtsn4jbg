# DATA MENU, SUBMENU, HALAMAN, DAN SEED KONTEN
## Website PPID MTsN 4 Jombang — v1.0
## 19 Desember 2026

> **Status:** Dokumen turunan normatif dari [MASTER-CMS.md](MASTER-CMS.md). Dokumen ini menjadi acuan struktur navigasi, inventaris halaman, komposisi blok, dan data awal website.
>
> **Penting:** Naskah di bawah adalah contoh sederhana untuk seed dan pengujian. Ini bukan pernyataan resmi madrasah. Placeholder dan data simulasi tidak boleh dipublikasikan sebagai fakta final sebelum diverifikasi.

---

## 1. Tujuan dan batas

Dokumen ini menerjemahkan daftar menu dari pemilik proyek menjadi struktur data yang dapat diisikan ke database: menu, submenu, hierarki, kode, urutan, halaman, slug, komposisi blok, contoh naskah, kebutuhan objek, dan aturan seed.

Prinsip CMS tetap berlaku:
- Teks dan gambar inline merupakan konten halaman, bukan otomatis objek reusable.
- CTA, Datatable, Grafik, Statistik, Kalender, Album Foto, dan Embed adalah komponen/objek sesuai fungsi.
- Penempatan konten halaman menggunakan satu mekanisme blok halaman sesuai Master CMS.
- Data dummy wajib diberi penanda dan dipisahkan dari konten resmi.

## 2. Normalisasi dan keputusan struktur

1. Ejaan dinormalisasi menjadi **Sambutan Kepala Madrasah**, **Standar Layanan**, dan **Galeri**.
2. Kode kosong pada kelompok Program Madrasah dilengkapi menjadi 6_A sampai 6_E.
3. Menu induk yang hanya mengelompokkan submenu tidak otomatis menjadi halaman.
4. Tentang Kami adalah grup navigasi; tidak dibuat halaman indeks karena sumber tidak meminta narasi halaman induk.
5. PPID, Layanan, Info Publikasi, Program Madrasah, dan Kontak memiliki halaman indeks berisi narasi singkat dan tombol submenu.
6. Beranda bertipe LandingPage.
7. Kode adalah identitas dokumen; slug adalah usulan URL unik.
8. Label CONTOH—GANTI berarti konten dummy. MENUNGGU DATA EKSTERNAL berarti integrasi belum boleh diaktifkan.
9. Text diterjemahkan menjadi blok Teks Kaya; Image menjadi media dalam konten; Button menjadi CTA; Datatable menjadi komponen tabel; Embed HTML menjadi Embed yang dibatasi allowlist.
10. Jangan membuat objek reusable untuk setiap paragraf atau gambar.

## 3. Struktur navigasi dan inventaris halaman

Urutan berikut merupakan urutan awal yang disarankan. Menu induk tanpa halaman tidak memiliki URL.

| Kode | Menu induk | Submenu/label halaman | Slug usulan | Status | Bentuk |
|---|---|---|---|---|---|
| 1 | Beranda | Beranda | / | Halaman | LandingPage |
| 2 | Tentang Kami | — | — | Grup | — |
| 2_A | Tentang Kami | Sambutan Kepala Madrasah | /tentang-kami/sambutan-kepala-madrasah | Halaman | Text & Image |
| 2_B | Tentang Kami | Sejarah Singkat | /tentang-kami/sejarah-madrasah | Halaman | Text & Image |
| 2_C | Tentang Kami | Visi, Misi & Moto | /tentang-kami/visi-misi-moto | Halaman | Text & Image |
| 2_D | Tentang Kami | Inovasi Unggulan & Agen Perubahan ZI | /tentang-kami/inovasi-zi | Halaman | Text & Image |
| 2_E | Tentang Kami | Struktur Organisasi | /tentang-kami/struktur-organisasi | Halaman | Text & Embed HTML |
| 3 | PPID | PPID | /ppid | Indeks | Text & Button |
| 3_A | PPID | Standar Layanan | /ppid/standar-layanan | Halaman | Text & Image |
| 3_B | PPID | Profil PPID | /ppid/profil | Halaman | Text & Image |
| 3_C | PPID | Struktur PPID | /ppid/struktur | Halaman | Text & Image |
| 3_D | PPID | Visi, Misi & Moto PPID | /ppid/visi-misi-moto | Halaman | Text & Image |
| 3_E | PPID | Tugas & Fungsi PPID | /ppid/tugas-fungsi | Halaman | Text & Image |
| 3_F | PPID | SK PPID | /ppid/sk-ppid | Halaman | Text & Image |
| 4 | Layanan | Layanan | /layanan | Indeks | Text & Button |
| 4_A | Layanan | PTSP | /layanan/ptsp | Halaman | Text & Embed HTML |
| 4_B | Layanan | Pengaduan | /layanan/pengaduan | Halaman | Text & Embed HTML |
| 4_C | Layanan | Tata Cara Layanan | /layanan/tata-cara | Halaman | Text, Image & Datatable |
| 4_D | Layanan | Maklumat Pelayanan | /layanan/maklumat-pelayanan | Halaman | Text & Image |
| 5 | Info Publikasi | Info Publikasi | /info-publikasi | Indeks | Text & Button |
| 5_A | Info Publikasi | Informasi Berkala | /info-publikasi/berkala | Halaman | Text & Datatable |
| 5_B | Info Publikasi | Informasi Serta Merta | /info-publikasi/serta-merta | Halaman | Text & Datatable |
| 5_C | Info Publikasi | Kabar Madrasah | /info-publikasi/kabar-madrasah | Halaman | Text & Embed HTML |
| 5_D | Info Publikasi | Galeri | /info-publikasi/galeri | Halaman | Album Foto |
| 5_E | Info Publikasi | PMB/PPDB | /info-publikasi/pmb-ppdb | Halaman | Text, Image & Button |
| 5_F | Info Publikasi | Pengadaan Barang & Jasa | /info-publikasi/pengadaan | Halaman | Text & Embed HTML |
| 5_G | Info Publikasi | Prestasi | /info-publikasi/prestasi | Halaman | Text & Datatable |
| 6 | Program Madrasah | Program Madrasah | /program-madrasah | Indeks | Text & Button |
| 6_A | Program Madrasah | Program Madrasah | /program-madrasah/program-madrasah | Halaman | Text & Image |
| 6_B | Program Madrasah | Program Kelas Unggulan | /program-madrasah/kelas-unggulan | Halaman | Text & Image |
| 6_C | Program Madrasah | Program SRA | /program-madrasah/sra | Halaman | Text & Image |
| 6_D | Program Madrasah | Program Adiwiyata | /program-madrasah/adiwiyata | Halaman | Text & Image |
| 6_E | Program Madrasah | Program OMAT | /program-madrasah/omat | Halaman | Text & Image |
| 7 | Kontak | Kontak | /kontak | Indeks | Text & Image |
| 7_A | Kontak | Kontak | /kontak/informasi | Halaman | Text & Button |
| 7_B | Kontak | Kanal Layanan | /kontak/kanal-layanan | Halaman | Text & Button |

**Catatan Kontak:** kode 7 adalah halaman indeks /kontak; kode 7_A adalah halaman detail /kontak/informasi; dan kode 7_B adalah halaman /kontak/kanal-layanan. Dengan demikian tidak ada dua halaman dengan slug sama.

**Jumlah:** 34 halaman/entri halaman termasuk Beranda; 7_A adalah section, bukan halaman terpisah. Tentang Kami adalah grup navigasi, bukan halaman indeks.

## 4. Contoh isi halaman dan susunan blok

Seluruh naskah berikut adalah contoh singkat. Nama, tanggal, nomor keputusan, angka, alamat, dan fakta yang belum diberikan sengaja tidak diisi.

### 4.1 Beranda — 1
**Tujuan:** pintu masuk informasi publik dan layanan madrasah.

**Blok:** Hero; pengantar; kartu tautan cepat; pengumuman terbaru; program madrasah; kabar terbaru; kontak ringkas.

**Contoh teks hero:**  
“Selamat Datang di Website PPID MTsN 4 Jombang. Temukan informasi madrasah, layanan publik, publikasi, program, dan kanal komunikasi melalui website ini.”

**Contoh pengantar:**  
“Website ini dikembangkan sebagai sarana informasi, komunikasi, dan keterbukaan layanan bagi masyarakat. Informasi ditampilkan untuk membantu pengunjung menemukan layanan dan dokumen yang dibutuhkan.”

**Seed uji:** tiga pengumuman simulasi, tiga kartu program, dan tiga artikel dummy dengan label SIMULASI.

### 4.2 Tentang Kami

**2_A — Sambutan Kepala Madrasah**  
Contoh: “Assalamu’alaikum warahmatullahi wabarakatuh. Selamat datang di website MTsN 4 Jombang. Kami berharap website ini menjadi sarana informasi dan komunikasi yang bermanfaat bagi masyarakat. Kami berkomitmen meningkatkan mutu pendidikan, tata kelola, dan pelayanan madrasah. Terima kasih atas dukungan seluruh pihak. Wassalamu’alaikum warahmatullahi wabarakatuh.”  
Blok: Teks Kaya, foto kepala madrasah (placeholder), nama/jabatan setelah diverifikasi.

**2_B — Sejarah Singkat**  
Contoh: “MTsN 4 Jombang menyelenggarakan pendidikan pada jenjang Madrasah Tsanawiyah. Perjalanan madrasah dibangun melalui kontribusi para pendiri, pimpinan, pendidik, tenaga kependidikan, peserta didik, alumni, dan masyarakat. Bagian ini memuat tonggak sejarah berdasarkan dokumen resmi.”  
Blok: Teks Kaya, foto gedung/arsip, timeline setelah tahun dan peristiwa diverifikasi.

**2_C — Visi, Misi & Moto**  
Contoh: “Visi, misi, dan moto menjadi arah bersama dalam penyelenggaraan pendidikan dan pengembangan budaya madrasah. Seluruh program diarahkan untuk membentuk peserta didik yang berkarakter, berpengetahuan, berprestasi, dan peduli.”  
Blok: pengantar, bagian Visi, daftar Misi, Moto, gambar pendukung. Rumusan resmi harus dimasukkan apa adanya.

**2_D — Inovasi Unggulan & Agen Perubahan ZI**  
Contoh: “Madrasah mengembangkan inovasi untuk meningkatkan kualitas pembelajaran, tata kelola, dan pelayanan. Agen Perubahan Zona Integritas mendorong budaya kerja yang berintegritas, profesional, transparan, dan berorientasi pada pelayanan.”  
Blok: Teks Kaya, daftar inovasi, profil agen perubahan, dokumentasi. Nama dan capaian menunggu verifikasi.

**2_E — Struktur Organisasi**  
Contoh: “Struktur organisasi menggambarkan pembagian tugas, koordinasi, dan tanggung jawab dalam penyelenggaraan MTsN 4 Jombang. Informasi diperbarui mengikuti keputusan dan penugasan resmi.”  
Blok: Teks Kaya, Embed HTML internal untuk bagan atau gambar/PDF fallback.

### 4.3 PPID

**3 — Indeks PPID**  
Contoh: “PPID MTsN 4 Jombang menyediakan layanan informasi publik dan mendukung keterbukaan informasi di lingkungan madrasah. Melalui halaman ini, masyarakat dapat mengenal profil, standar layanan, tugas dan fungsi, serta dokumen PPID.”  
Blok: Teks Kaya dan tombol ke 3_A–3_F.

**3_A — Standar Layanan**  
Contoh: “Standar layanan menjadi pedoman dalam menerima, memproses, dan memenuhi permohonan informasi publik dengan memperhatikan prosedur, jangka waktu, biaya, dan mekanisme keberatan.”  
Blok: Teks Kaya, infografik alur, tautan dokumen resmi.

**3_B — Profil PPID**  
Contoh: “PPID merupakan unsur pengelola layanan informasi publik di lingkungan MTsN 4 Jombang. Halaman ini menjelaskan kedudukan, ruang lingkup layanan, dan kanal komunikasi PPID.”  
Blok: Teks Kaya, foto/ilustrasi, data pejabat setelah diverifikasi.

**3_C — Struktur PPID**  
Contoh: “Struktur PPID menunjukkan unsur yang terlibat dalam pengelolaan informasi dan dokumentasi, pelayanan permohonan, serta penanganan keberatan.”  
Blok: Teks Kaya, bagan gambar atau Embed HTML internal, keterangan peran.

**3_D — Visi, Misi & Moto PPID**  
Contoh: “Visi, misi, dan moto PPID menjadi pedoman dalam memberikan layanan informasi yang terbuka, akurat, mudah diakses, dan bertanggung jawab.”  
Blok: Teks Kaya dengan bagian Visi, Misi, dan Moto; rumusan final menunggu penetapan resmi.

**3_E — Tugas & Fungsi PPID**  
Contoh: “PPID mengoordinasikan pengumpulan, pengelolaan, penyimpanan, pendokumentasian, penyediaan, dan pelayanan informasi publik sesuai kewenangan serta ketentuan yang berlaku.”  
Blok: Teks Kaya, daftar tugas/fungsi, tautan regulasi/SOP terverifikasi.

**3_F — SK PPID**  
Contoh: “Halaman ini menyediakan dokumen keputusan tentang penetapan PPID dan/atau struktur pengelola layanan informasi publik MTsN 4 Jombang.”  
Blok: Teks Kaya dan daftar dokumen: nama, nomor, tanggal, ringkasan, file. Nomor/tanggal SK tidak boleh direka.

### 4.4 Layanan

**4 — Indeks Layanan**  
Contoh: “MTsN 4 Jombang menyediakan kanal layanan untuk membantu masyarakat memperoleh informasi, menyampaikan permohonan, dan menyampaikan pengaduan. Pilih jenis layanan yang sesuai.”  
Blok: Teks Kaya dan tombol ke PTSP, Pengaduan, Tata Cara Layanan, Maklumat Pelayanan.

**4_A — PTSP**  
Contoh: “Pelayanan Terpadu Satu Pintu menjadi kanal pelayanan administrasi bagi masyarakat dan pemangku kepentingan. Sampaikan kebutuhan layanan melalui formulir yang disediakan dan pastikan data yang dikirim benar.”  
Blok: Teks Kaya, Embed HTML formulir dari domain tepercaya, tautan/kontak bantuan. Endpoint contoh tidak boleh menerima data.

**4_B — Pengaduan**  
Contoh: “Saluran pengaduan menerima masukan, keluhan, dan laporan terkait pelayanan maupun kegiatan madrasah. Sampaikan informasi secara jelas dan sertakan bukti pendukung bila tersedia. Hindari mencantumkan data pribadi yang tidak diperlukan.”  
Blok: Teks Kaya, Embed HTML formulir, informasi privasi dan tindak lanjut setelah kebijakan tersedia.

**4_C — Tata Cara Layanan**  
Contoh: “Halaman ini menjelaskan prosedur agar masyarakat memahami tahapan, persyaratan, waktu, dan kanal layanan. Informasi diperbarui apabila terdapat perubahan kebijakan.”  
Topik: permohonan informasi; pengajuan keberatan; sengketa informasi; SOP layanan; pengaduan masyarakat dan whistleblowing; layanan ramah disabilitas/kelompok rentan; maklumat; jadwal; biaya/tarif; strategi dan metode PPEM.  
Blok: Teks Kaya, infografik, Datatable daftar prosedur/dokumen. Kolom yang disarankan: nomor, nama prosedur, persyaratan, waktu, biaya, dokumen. Nilai waktu/biaya yang belum resmi diisi “Contoh—perlu verifikasi”, bukan angka rekaan.

**4_D — Maklumat Pelayanan**  
Contoh: “Maklumat pelayanan merupakan pernyataan kesanggupan penyelenggara untuk memberikan pelayanan sesuai standar yang ditetapkan serta kesiapan menerima konsekuensi apabila pelayanan tidak sesuai ketentuan.”  
Blok: Teks Kaya dan gambar/scan maklumat resmi; tanggal dan penandatangan menunggu verifikasi.

### 4.5 Info Publikasi

**5 — Indeks Info Publikasi**  
Contoh: “Bagian ini memuat informasi dan dokumentasi yang dapat diakses masyarakat, termasuk informasi berkala, informasi serta-merta, kabar madrasah, galeri, PMB/PPDB, pengadaan barang dan jasa, serta prestasi.”  
Blok: Teks Kaya, tombol ke 5_A–5_G, publikasi terbaru.

**5_A — Informasi Berkala**  
Contoh: “Informasi berkala menyajikan dokumen dan informasi yang diperbarui secara rutin sesuai ketentuan dan siklus pelaporan madrasah.”  
Kategori: program/kegiatan madrasah; program kerja Waka; Kelas Unggulan; SRA; Adiwiyata; OMAT; laporan tahunan.  
Blok: Teks Kaya dan Datatable. Kolom: judul, kategori, tahun, tanggal publikasi, ringkasan, file. Seed 2–3 record per kategori berjudul [DUMMY].

**5_B — Informasi Serta Merta**  
Contoh: “Informasi serta-merta menyampaikan informasi penting yang perlu diketahui masyarakat dengan segera. Setiap informasi mencantumkan tanggal publikasi, masa berlaku bila ada, dan sumber penerbit.”  
Kategori: pengumuman kegiatan dan pengumuman penting/mendesak.  
Blok: Teks Kaya dan Datatable. Kolom: judul, tanggal, prioritas, masa berlaku, ringkasan, lampiran, status. Data uji wajib berlabel SIMULASI.

**5_C — Kabar Madrasah**  
Contoh: “Halaman Kabar Madrasah menampilkan artikel dan berita kegiatan MTsN 4 Jombang. Konten direncanakan terhubung atau ditampilkan sebagai mirror dari https://matsafour.mtsn4jombang.sch.id/.”  
Blok: Teks Kaya dan Embed/integrasi setelah audit metode, izin, keamanan iframe, dan fallback. Seed cukup kartu artikel simulasi; jangan menyalin berita nyata sebagai dummy.

**5_D — Galeri**  
Contoh: “Galeri mendokumentasikan kegiatan dan suasana MTsN 4 Jombang melalui koleksi foto yang dikelompokkan berdasarkan kegiatan atau periode.”  
Blok: Teks Kaya singkat dan objek Album Foto dari folder Google Drive. Konfigurasi: judul, deskripsi, folder ID, status, urutan. Folder ID dan izin akses menunggu pemilik proyek. Pengujian memakai fixture foto lokal berizin.

**5_E — PMB/PPDB**  
Contoh: “Halaman Penerimaan Murid Baru menyajikan jadwal, persyaratan, tahapan pendaftaran, jalur penerimaan, dan kanal bantuan. Informasi tahun berjalan diperbarui oleh panitia sesuai pengumuman resmi.”  
Blok: Teks Kaya, banner, tombol informasi pendaftaran dan kanal bantuan. Jadwal, kuota, biaya, persyaratan, dan formulir menunggu data resmi.

**5_F — Pengadaan Barang & Jasa**  
Contoh: “Halaman ini menyajikan informasi publik terkait pengadaan barang dan jasa sesuai kewajiban publikasi dan dokumen yang dapat diumumkan.”  
Blok: Teks Kaya dan Embed/daftar dokumen resmi. Mirror situs Matsafour menunggu audit sumber, metode, izin, dan fallback. Seed hanya data simulasi.

**5_G — Prestasi**  
Contoh: “Halaman Prestasi memuat capaian peserta didik, pendidik, tenaga kependidikan, dan madrasah dalam bidang akademik maupun nonakademik.”  
Blok: Teks Kaya dan Datatable. Kolom: nama prestasi, bidang, peraih/tim, tingkat, tahun, penyelenggara, dokumentasi. Seed memakai nama fiktif dan label [DUMMY].

### 4.6 Program Madrasah

**6 — Indeks Program Madrasah**  
Contoh: “Program madrasah mendukung pembelajaran, pengembangan karakter, bakat, kepedulian lingkungan, dan budaya positif. Pilih program untuk melihat tujuan, kegiatan, dan dokumentasinya.”  
Blok: Teks Kaya, tombol ke 6_A–6_E, kartu ringkas program.

**6_A — Program Madrasah**  
Contoh: “Program madrasah merupakan rangkaian kegiatan terencana untuk mendukung tujuan pendidikan dan peningkatan mutu layanan. Rincian program, sasaran, jadwal, dan evaluasi dikelola penanggung jawab masing-masing.”  
Blok: Teks Kaya dan foto kegiatan.

**6_B — Program Kelas Unggulan**  
Contoh: “Program Kelas Unggulan memberikan penguatan pembelajaran dan pengembangan potensi peserta didik melalui kegiatan sesuai kebutuhan dan karakteristik program.”  
Blok: Teks Kaya, foto, daftar fokus dan aktivitas. Nama kelas dan capaian menunggu data resmi.

**6_C — Program SRA**  
Contoh: “Program Sekolah Ramah Anak mendorong lingkungan pendidikan yang aman, nyaman, inklusif, sehat, dan menghargai hak anak melalui keterlibatan warga madrasah.”  
Blok: Teks Kaya, gambar, daftar kegiatan dan dokumentasi terverifikasi.

**6_D — Program Adiwiyata**  
Contoh: “Program Adiwiyata menumbuhkan kepedulian dan perilaku ramah lingkungan melalui pembiasaan, pembelajaran, pengelolaan lingkungan, dan partisipasi warga madrasah.”  
Blok: Teks Kaya dan foto kegiatan; capaian hanya berdasarkan bukti.

**6_E — Program OMAT**  
Contoh: “Halaman ini menyajikan tujuan, sasaran, kegiatan, dan dokumentasi Program OMAT berdasarkan informasi resmi pengelola.”  
Blok: Teks Kaya dan gambar. Kepanjangan OMAT tidak ditebak; gunakan istilah resmi setelah dikonfirmasi.

### 4.7 Kontak

**7 — Kontak (indeks)**  
Contoh: “Hubungi MTsN 4 Jombang melalui alamat dan kanal komunikasi resmi yang tercantum. Untuk kebutuhan layanan, pilih kanal layanan publik atau internal sesuai keperluan.”  
Blok: Teks Kaya, ringkasan alamat/kontak placeholder, tombol ke Kanal Layanan, tautan media sosial terverifikasi.

**7_A — Bagian Kontak pada halaman /kontak**  
Isi: alamat madrasah, nomor WhatsApp publik, alamat media sosial.  
Contoh: “Untuk informasi umum, silakan menghubungi kanal komunikasi resmi madrasah. Pastikan menggunakan nomor dan akun yang tercantum pada halaman ini.”  
Blok: Teks Kaya dan CTA WhatsApp/media sosial. Peta hanya setelah alamat dan koordinat diverifikasi.

**7_B — Kanal Layanan**  
Contoh: “Halaman ini merangkum kanal layanan agar masyarakat dan warga madrasah dapat memilih jalur komunikasi yang tepat. Setiap kanal dilengkapi keterangan pengguna, tujuan, dan cara mengakses.”  
Blok: Teks Kaya dan dua kelompok CTA: Layanan Publik (permohonan informasi, PTSP, pengaduan) dan Layanan Internal (hanya untuk pengguna berwenang; jangan tampilkan tautan privat atau kredensial kepada publik).

## 5. Kebutuhan objek dan sumber data

| Kebutuhan | Halaman | Implementasi | Data/config minimum |
|---|---|---|---|
| Tombol navigasi | Indeks PPID/Layanan/Publikasi/Program/Kontak | CTA | label, URL internal, urutan, status |
| Tabel dokumen | 4_C, 5_A, 5_B, 5_G | Datatable | kolom, baris, sumber, filter, pagination |
| Embed struktur | 2_E, 3_C | Embed internal atau media | URL allowlist, tinggi, judul aksesibel, fallback |
| Form PTSP | 4_A | Embed internal | origin tepercaya, fallback, kebijakan data |
| Form Pengaduan | 4_B | Embed internal | origin tepercaya, peringatan privasi, fallback |
| Mirror berita | 5_C | Embed/integrasi | sumber, metode, cache, sanitasi, fallback |
| Mirror pengadaan | 5_F | Embed/integrasi | sumber, metode, cache, sanitasi, fallback |
| Album foto | 5_D | Album Foto Drive | folder ID terverifikasi, izin, cache, urutan |
| Hero/kartu | 1 | blok konten/CTA | judul, deskripsi, media, tautan |
| Kontak/kanal | 1, 7, 7_A, 7_B | teks dan CTA | label, nomor/URL resmi, visibilitas |

Aturan keamanan:
- Embed tidak menerima sembarang URL. Terapkan allowlist domain/origin, sanitasi, CSP/frame-src, dan fallback.
- API key, token Drive, password, dan secret tidak boleh berada pada HTML/konten publik.
- Folder Drive dan izinnya harus berasal dari pemilik proyek.
- Mirror eksternal harus memakai metode sah, cache terukur, sanitasi, dan fallback.
- Form harus menjelaskan tujuan pengiriman, data yang diminta, dan informasi privasi.

## 6. Aturan seed database

### 6.1 Kelompok seed
1. Navigasi: menu, submenu, urutan, parent-child, label, slug, target halaman, status.
2. Halaman: record hanya untuk item yang benar-benar memiliki URL.
3. Blok: konten contoh sesuai Bagian 4; halaman dinamis memiliki blok Teks Kaya awal sesuai Master.
4. CTA: tautan internal menuju halaman yang benar-benar ada.
5. Datatable: definisi kolom dan baris simulasi bertanda [DUMMY]/SIMULASI.
6. Integrasi: konfigurasi placeholder nonaktif sampai URL/folder/izin diverifikasi.
7. Media: fixture gambar/PDF berizin dengan metadata fixture.
8. Landing Page: hero, kartu navigasi, pengumuman, program, berita simulasi, kontak placeholder.

### 6.2 Data yang tidak boleh direka
Nama pejabat; nomor/tanggal SK dan regulasi; visi/misi/moto resmi; alamat, WhatsApp, koordinat, media sosial; tahun sejarah; prestasi; statistik; jadwal, biaya, kuota, persyaratan PMB; URL formulir; folder Drive; endpoint; kredensial.

Jika belum tersedia, simpan sebagai draft/placeholder dan jangan tampilkan sebagai informasi resmi publik.

### 6.3 Konsistensi dan idempotensi
- Seeder dapat dijalankan berulang tanpa duplikasi.
- Gunakan kode stabil atau key unik yang tersedia dalam schema.
- Parent dibuat sebelum child.
- Item navigasi yang menunjuk halaman harus memiliki referensi valid.
- Blok harus menunjuk halaman valid; blok objek harus menunjuk objek valid.
- Urutan navigasi dan blok deterministik.
- Fixture ditandai dan dapat dibersihkan terpisah dari data inti.
- Jangan menanam akun admin, password default, token, atau secret pada seeder konten.

## 7. Status data

| Status | Arti | Perlakuan |
|---|---|---|
| ready_seed | Struktur/label/relasi telah ditentukan | Boleh di-seed |
| sample_content | Naskah contoh untuk pengujian | Boleh di-seed dengan penanda dummy |
| needs_official_content | Memerlukan fakta/naskah resmi | Draft/placeholder; jangan publish |
| needs_asset | Memerlukan foto, scan, PDF, atau logo | Fixture berizin untuk test; tunggu aset resmi |
| needs_external_source | Memerlukan URL, Drive, endpoint, atau izin | Integrasi nonaktif sampai diverifikasi |

**Siap di-seed:** 35 halaman, 7 menu utama, 29 submenu, blok teks, CTA, objek khusus, dan baris tabel simulasi sesuai struktur Bagian 3–4.  
**Menunggu data resmi/eksternal:** fakta kelembagaan, dokumen legal, aset resmi, kontak, formulir, Drive, dan konfigurasi mirror.

## 8. Acceptance checklist

- [ ] Semua menu/submenu tersedia dengan urutan dan parent-child benar.
- [ ] Menu grup tidak berubah menjadi halaman kosong.
- [ ] Semua slug halaman unik.
- [ ] Kontak tidak menghasilkan dua halaman dengan slug /kontak.
- [ ] Semua tautan internal memiliki tujuan valid.
- [ ] Halaman memiliki judul, tujuan, status, dan susunan blok yang sesuai.
- [ ] Teks dan gambar tidak dipaksa menjadi objek reusable.
- [ ] Datatable, CTA, dan Embed digunakan sesuai fungsi.
- [ ] Konten dummy ditandai dan tidak disajikan sebagai fakta resmi.
- [ ] Integrasi memiliki fallback saat sumber tidak tersedia.
- [ ] Seeder idempoten pada database pengujian bersih.
- [ ] Tes mencakup indeks, detail, tabel, embed, galeri, tautan, empty state, dan error state.
- [ ] Tidak ada kredensial atau data pribadi sensitif dalam seed publik.

## 9. Data yang dilengkapi pada fase pengisian konten resmi

Daftar ini tidak menghambat pembangunan fondasi CMS:
1. Naskah resmi sambutan, sejarah, visi/misi/moto, dan profil.
2. Bagan organisasi madrasah dan PPID.
3. SK, SOP, maklumat, standar layanan, dan dokumen publikasi.
4. Definisi resmi Program OMAT dan materi program lainnya.
5. Alamat, WhatsApp publik, akun media sosial, dan kanal layanan.
6. URL/form PTSP dan pengaduan serta kebijakan privasi.
7. Folder Google Drive galeri dan izin akses.
8. Keputusan teknis/izin mirror Kabar Madrasah dan Pengadaan dari situs Matsafour.
9. Data PMB/PPDB tahun berjalan.
10. Data prestasi, pengumuman, dan dokumen berkala yang boleh dipublikasikan.

---

Dokumen ini menjadi baseline struktur dan seed konten website. Perubahan struktur menu/halaman harus disinkronkan dengan seeder, navigasi, pengujian, dan dokumentasi turunan lainnya.
