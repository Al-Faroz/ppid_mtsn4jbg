# Standar UX Library Objek v3.0
## Pedoman pengalaman operator untuk pembuatan dan pengelolaan Objek

**Status:** Standar UX pendamping Master CMS v3.0  
**Tanggal:** 19 Desember 2026  
**Acuan normatif:** `docs/MASTER-CMS-v3.0.md`, `docs/PLAN-REFACTORING-v3.0.md`, dan `docs/DESAIN-MODEL-DATA-v3.0.md`.

> Dokumen ini menerjemahkan kebutuhan CMS v3.0 menjadi perilaku form yang mudah dipahami operator. Jika ada perbedaan, Master CMS tetap menjadi acuan normatif. Dokumen ini tidak mengizinkan perubahan skema atau reset database.

---

## 1. Tujuan dan prinsip yang tidak boleh ditawar

Library Objek digunakan oleh tenaga administrasi madrasah, bukan pengembang. Setiap form harus memenuhi tiga prinsip:

1. **Usable — benar-benar dibutuhkan.** Hanya tampilkan isian yang memiliki kegunaan nyata pada hasil objek. Jangan menambah opsi hanya karena secara teknis bisa dibuat.
2. **Simple dan dinamis.** Operator dapat menambah, mengubah, menghapus, dan mengurutkan data dengan tindakan yang jelas. Hindari meminta operator mengetik struktur data panjang secara manual.
3. **Tidak membingungkan.** Gunakan bahasa sehari-hari, urutan pengisian yang logis, contoh yang relevan, dan pisahkan konten dari pengaturan tampilan.

Ukuran keberhasilan bukan banyaknya fitur, melainkan operator dapat menyelesaikan pekerjaan dengan benar tanpa bantuan teknis.

### 1.1 Prinsip desain

- Form mengikuti tujuan objek, bukan mengikuti struktur tabel/database.
- Field wajib sesedikit mungkin; field opsional tidak boleh tampak seolah wajib.
- Satu istilah memiliki satu arti. Label yang sama tidak boleh dipakai untuk makna berbeda.
- Pengisian data berulang menggunakan tabel/baris dinamis atau form item, bukan textarea multiline sebagai cara utama.
- Pengaturan yang jarang dipakai diletakkan di bagian **Pengaturan lanjutan** atau memakai nilai otomatis yang masuk akal.
- Jangan meminta operator mengisi JSON, HTML, CSS, JavaScript, kode sumber, ID database, atau URL teknis yang seharusnya dipilih dari daftar tepercaya.
- Preview hanya ditambahkan jika membantu operator memahami hasil. Preview harus memakai data yang sedang diedit dan tidak boleh mengarang data resmi.
- Tampilkan pesan kesalahan dekat field terkait, pertahankan input yang sudah diisi, dan jelaskan cara memperbaikinya.
- Form harus nyaman digunakan dengan keyboard, layar desktop, tablet, dan layar kecil.
- Status mockup/dummy harus jelas dan tidak dapat disalahartikan sebagai data resmi.

### 1.2 Hal yang bukan tujuan

- Meniru seluruh fitur WordPress atau aplikasi spreadsheet.
- Menyediakan banyak pilihan warna, ikon, animasi, ukuran, atau efek yang tidak dibutuhkan.
- Membuat setiap jenis objek memiliki sistem data sendiri jika sudah ada modul data yang tepat.
- Memaksa operator mengatur detail teknis renderer, cache, integrasi, atau database.
- Menambahkan field hanya untuk mengantisipasi kebutuhan yang belum disetujui.

---

## 2. Model mental operator

Operator cukup memahami tiga hal:

1. **Library Objek:** tempat membuat dan merawat komponen yang dapat dipakai ulang.
2. **Konten/data:** informasi yang akan ditampilkan kepada pengunjung atau data yang dikelola untuk komponen.
3. **Pengaturan tampilan:** cara informasi tersebut disajikan.

Ketiganya harus terlihat berbeda dalam UI.

### 2.1 Struktur form standar

Urutan standar form:

1. **Identitas Objek**
   - Nama internal.
   - Jenis Objek (hanya saat membuat; terkunci saat mengedit).
2. **Konten / Data**
   - Field yang khusus untuk jenis objek tersebut.
3. **Tampilan**
   - Hanya pengaturan yang memang relevan dan dibutuhkan.
4. **Pengaturan lanjutan** (opsional)
   - Hanya opsi jarang dipakai atau teknis yang aman untuk operator.
5. **Status**
   - Aktif.
   - Penanda mockup/belum diverifikasi jika memang diperlukan.
6. **Aksi**
   - Simpan.
   - Batal.

Jangan membuat seluruh form menjadi satu daftar panjang tanpa kelompok. Jangan pula membuat banyak tab jika isi form masih sedikit.

### 2.2 Identitas dan nama

- **Nama internal** wajib, maksimal mengikuti batas sistem, dan diberi contoh: “Tombol Pendaftaran SPMB”, “Grafik Jumlah Siswa”.
- Beri keterangan: nama ini hanya untuk mengenali objek di Library, bukan judul yang tampil di website.
- Jenis Objek dipilih saat pembuatan dan tidak dapat diganti saat edit. Jika salah jenis, operator membuat objek baru; sistem harus memberi penjelasan, bukan mengganti tipe diam-diam.

### 2.3 Label, bantuan, dan validasi

- Gunakan label yang menjelaskan hasil, misalnya **Teks Tombol**, **Label Data**, **Folder Foto**, **Tanggal Mulai**.
- Field wajib diberi penanda “Wajib”; jangan mengandalkan warna saja.
- Placeholder adalah contoh singkat, bukan satu-satunya petunjuk.
- Bantuan maksimal satu atau dua kalimat dan diletakkan dekat field.
- Gunakan istilah Indonesia. Istilah teknis boleh ada dalam dokumentasi pengembang, bukan sebagai label operator.
- Saat validasi gagal, sebutkan field dan tindakan perbaikannya.
- Jangan menghapus input pengguna setelah validasi gagal.

---

## 3. Standar interaksi data dinamis

### 3.1 Pola tambah data

Untuk kumpulan data berulang, gunakan tombol dengan aksi jelas:
- **Tambah Baris**
- **Tambah Agenda**
- **Tambah Data**
- **Hapus** (dengan konfirmasi bila tindakan berisiko)
- **Simpan**

Setiap baris memiliki identitas/urutan yang stabil. Menghapus atau mengurutkan satu baris tidak boleh mengubah pasangan data lain secara tidak sengaja.

### 3.2 Input tabel lebih baik daripada textarea

Textarea multiline tidak menjadi cara utama untuk mengisi data yang memiliki pasangan atau atribut per baris. Contohnya:
- Grafik: label dan nilai adalah satu pasangan.
- Datatable: setiap baris memiliki beberapa kolom.
- Kalender: setiap agenda memiliki tanggal, judul, dan informasi kegiatan.

Textarea boleh digunakan untuk teks panjang seperti deskripsi, bukan sebagai pengganti editor data terstruktur.

### 3.3 Penyimpanan dan perubahan

- Tombol Simpan menyimpan seluruh perubahan form secara konsisten.
- Bila ada banyak item, operator dapat mengubah beberapa item lalu menyimpan sekali; jangan memaksa satu request per karakter.
- Jika diperlukan aksi simpan per item, label dan perilakunya harus eksplisit.
- Penghapusan item harus berbeda dari penghapusan instance Objek.
- Jika objek reusable sedang dipakai beberapa halaman, tampilkan dampak perubahan dan minta konfirmasi sesuai Master.
- Jangan menghapus instance Library ketika operator hanya melepas referensinya dari halaman.

---

## 4. Standar per jenis Objek

## 4.1 Button CTA

**Tujuan operator:** membuat satu tombol yang mengarahkan pengunjung ke halaman atau layanan.

### Isian utama

| Field | Wajib | Pedoman |
|---|---:|---|
| Nama internal | Ya | Contoh: Tombol Pendaftaran SPMB. |
| Teks Tombol | Ya | Teks yang terlihat oleh pengunjung, contoh: Daftar Sekarang. |
| Tujuan Tombol | Ya | URL HTTP/HTTPS atau rute internal yang diizinkan. |
| Teks aksesibilitas | Kondisional | Isi jika teks tombol belum cukup menjelaskan tujuan; berikan contoh. |
| Gaya tombol | Ya, default otomatis | Pilihan ringkas: Utama dan Garis. |

### Pengaturan yang disarankan

- **Buka di tab baru**: opsional, default tidak aktif. Beri penjelasan singkat.
- Jangan menambahkan pilihan ikon, ukuran, animasi, posisi, dan perataan sebelum ada kebutuhan desain yang disetujui. Posisi/layout sebaiknya diatur pada pemakaian blok di Page Editor, bukan pada instance reusable.

### Perilaku

- Tampilkan preview tombol sederhana setelah teks dan gaya terisi.
- Validasi tujuan di server. Tolak skema berbahaya dan tujuan yang tidak diizinkan.
- Teks aksesibilitas tidak boleh dipaksakan jika teks tombol sudah deskriptif.
- Label form harus **Teks Tombol**, bukan “Label” generik.

**Hindari:** field HTML/CSS, warna bebas, ikon wajib, atau pengaturan layout yang menjadi tanggung jawab Page Editor.

---

## 4.2 Datatable

**Tujuan operator:** menyusun kumpulan informasi berbentuk tabel, misalnya daftar dokumen, pengumuman, atau data publikasi.

Datatable memiliki dua bagian yang harus mudah ditemukan:
1. **Pengaturan Tabel** di Library Objek.
2. **Data Baris** di menu Item Konten yang terhubung ke instance Datatable.

Jangan membuat operator mengisi seluruh baris tabel dalam JSON atau satu textarea besar.

### A. Pengaturan Tabel

| Field | Wajib | Pedoman |
|---|---:|---|
| Nama internal | Ya | Nama untuk Library. |
| Judul tabel | Tidak | Kosong berarti tidak menampilkan judul tambahan. |
| Pengantar | Tidak | Satu penjelasan singkat di atas tabel. |
| Kolom | Ya | Pilih field yang tersedia, atur label kolom, dan urutan tampil. |
| Pencarian | Ya, default aktif | Checkbox “Tampilkan pencarian”. |
| Jumlah baris per halaman | Ya, default wajar | Gunakan pilihan sederhana, misalnya 10, 25, 50; jangan meminta angka teknis bebas. |
| Tampilan dokumen | Kondisional | Pilih “Dengan dokumen” atau “Tanpa dokumen” hanya bila kumpulan memang memerlukan lampiran. |

Kolom disajikan sebagai daftar yang dapat ditambah, dihapus, dan diurutkan. Label kolom boleh diubah; field sumber dipilih dari daftar nama manusiawi, bukan nama kolom database.

### B. Pengelolaan Data Baris

Di Item Konten, operator harus dapat:
- Menambahkan baris melalui tombol **Tambah Data**.
- Mengisi field sesuai kolom/jenis data yang tersedia.
- Menyimpan sebagai draft atau menerbitkan sesuai workflow status yang sudah ditetapkan sistem.
- Mengedit, mengarsipkan/menghapus lunak, dan memulihkan sesuai kemampuan modul.
- Mencari dan memfilter daftar item saat jumlah data banyak.
- Melihat status dan lampiran tanpa membuka setiap item.

Form tambah/edit baris harus mengikuti jenis kolom. Contoh:
- Judul → input teks.
- Ringkasan → textarea singkat.
- Tanggal → date picker.
- Lokasi → input teks.
- Isi informasi → editor teks yang sesuai.
- Dokumen → pemilih Media/berkas, hanya jika profil dokumen mengizinkan.

### C. Pengaturan tambahan

- Urutan default data harus jelas, misalnya tanggal terbaru terlebih dahulu jika kolom tanggal tersedia.
- Filter kategori/tahun tidak boleh ditambahkan sebagai pilihan default tanpa kebutuhan nyata dan keputusan desain. Master tidak mewajibkan klasifikasi kategori PPID.
- Preview tabel menggunakan data aktual yang sudah diisi atau contoh simulasi yang diberi label.
- Pada layar kecil, tabel tetap dapat dibaca; gunakan scroll horizontal terkontrol atau tampilan daftar yang mempertahankan informasi penting.

**Hindari:** mengharuskan operator mengatur SQL, nama field database, jumlah kolom teknis, cache, atau filter yang tidak digunakan.

---

## 4.3 Grafik

**Tujuan operator:** membuat grafik manual untuk membandingkan kategori atau memperlihatkan perubahan nilai.

### Isian utama

| Field | Wajib | Pedoman |
|---|---:|---|
| Nama internal | Ya | Untuk Library. |
| Judul Grafik | Ya | Judul yang tampil di halaman. |
| Jenis Grafik | Ya | Batang, Garis, atau Pie. |
| Keterangan | Tidak | Penjelasan singkat konteks data. |
| Label Data | Ya | Nama kategori/titik data. |
| Nilai Data | Ya | Angka untuk setiap label. |
| Legenda | Kondisional | Nama seri bila membantu pembaca; jangan wajib untuk grafik satu seri. |
| Warna | Default otomatis | Palet terkurasi; gunakan default bila operator tidak perlu memilih. |

### Input data

Gunakan tabel dinamis dua kolom:

| Label Data | Nilai |
|---|---:|
| Kelas VII | 120 |
| Kelas VIII | 135 |

Aksi:
- **Tambah Baris**
- Hapus baris
- Ubah urutan bila urutan kategori memang bermakna

Label dan nilai berada dalam satu baris agar tidak mungkin tertukar pasangannya. Jangan menggunakan dua textarea terpisah sebagai pengalaman utama.

### Perilaku berdasarkan jenis

- **Batang:** cocok membandingkan kategori.
- **Garis:** cocok untuk data berurutan waktu.
- **Pie:** cocok untuk komposisi bagian dari keseluruhan; nilai harus nonnegatif dan total lebih dari nol.

Bantuan jenis grafik ditampilkan singkat dekat pilihan jenis. Preview diperbarui dari data yang sedang diisi. Jika label/nilai belum lengkap, tampilkan petunjuk, bukan grafik yang menyesatkan.

### Pengaturan lanjutan

Tinggi grafik boleh disembunyikan dalam Pengaturan lanjutan dengan nilai otomatis yang baik. Jangan tampilkan angka piksel sebagai field utama. Warna jangan menjadi pekerjaan wajib operator.

**Hindari:** label generik “Label tombol”, input data dalam textarea terpisah, JSON, pilihan warna bebas, dan istilah seri/dataset tanpa penjelasan.

---

## 4.4 Statistik

**Tujuan operator:** menampilkan satu angka penting dalam bentuk kartu/number card.

### Isian utama

| Field | Wajib | Pedoman |
|---|---:|---|
| Nama internal | Ya | Untuk Library. |
| Nama Statistik | Ya | Contoh: Peserta Didik. |
| Nilai | Ya | Angka yang akan ditampilkan. |
| Satuan | Tidak | Contoh: orang, dokumen, persen. |
| Keterangan | Tidak | Periode atau konteks singkat. |
| Warna | Default otomatis | Pilihan sederhana; bukan keharusan. |

### Tambahan yang berguna

- Periode/tanggal data dapat ditulis dalam Keterangan, kecuali kebutuhan lintas objek nantinya membenarkan field periode khusus.
- Sumber data dicatat sebagai keterangan/sumber yang jelas bila diperlukan untuk akuntabilitas; jangan membuat pilihan sumber otomatis yang menyiratkan integrasi SAPA.
- Preview satu kartu.
- Format angka mengikuti aturan lokal (pemisah ribuan). Persentase hanya dipakai bila operator memilih satuan/format yang memang sesuai.

**Hindari:** grafik mini, tren naik/turun, target, perbandingan periode, ikon, dan banyak varian kartu sebelum kebutuhan nyata disetujui. Statistik manual tidak boleh dianggap data SAPA.

---

## 4.5 Kalender

**Tujuan operator:** mengelola agenda kegiatan dan menampilkannya dalam kalender atau daftar kronologis.

Master menetapkan agenda dengan judul, tanggal mulai/selesai, deskripsi, dan lokasi bila diperlukan. Konfigurasi mode kalender bukan pengganti data agenda.

### A. Data Agenda

Agenda dikelola melalui Item Konten yang terhubung ke instance Kalender, konsisten dengan keputusan model data `item_konten`.

| Field | Wajib | Pedoman |
|---|---:|---|
| Nama kegiatan | Ya | Judul agenda yang jelas. |
| Tanggal mulai | Ya | Date picker. |
| Waktu mulai | Tidak | Hanya bila jam kegiatan diketahui. |
| Tanggal selesai | Tidak | Jika kosong, dianggap sama dengan tanggal mulai. |
| Waktu selesai | Tidak | Jika tidak diketahui, jangan dipaksakan. |
| Lokasi | Tidak | Tempat kegiatan. |
| Deskripsi | Tidak | Keterangan singkat kegiatan. |

Aksi **Tambah Agenda** membuka form yang ringkas. Daftar agenda menampilkan tanggal, nama kegiatan, lokasi, dan status; operator dapat mencari, mengedit, dan menghapus/memulihkan sesuai lifecycle Item Konten.

### B. Pengaturan Kalender

Pengaturan yang diperlukan cukup:
- Judul kalender (opsional).
- Tampilan awal: Bulan atau Agenda/Daftar, dengan default yang ditetapkan sistem.

Jangan meminta operator mengisi bulan awal, kategori, atau tahun sebagai syarat membuat kalender. Navigasi bulan/tahun dilakukan pengunjung pada kalender; filter tambahan hanya dibuat bila ada kebutuhan nyata.

### Perilaku tampilan

- Desktop: kalender bulanan dapat digunakan.
- Mobile: daftar kronologis harus menjadi tampilan yang mudah dibaca.
- Agenda multi-hari harus ditampilkan dengan rentang tanggal yang benar.
- Agenda tanpa lokasi atau jam tetap valid.
- Empty state menjelaskan bahwa belum ada agenda dan bagaimana operator menambahkannya.

**Hindari:** menggabungkan pengaturan tampilan dengan form data kegiatan, memaksa jam/lokasi, atau membuat kategori/tahun wajib.

---

## 4.6 Album Foto Google Drive

**Tujuan operator:** menampilkan galeri dari folder Google Drive internal yang telah disetujui Super Admin.

Tahap integrasi dan sinkronisasi mengikuti Master (Tahap 4F). Form operator tidak boleh meminta kredensial atau URL bebas.

### Isian operator

| Field | Wajib | Pedoman |
|---|---:|---|
| Nama internal | Ya | Untuk Library. |
| Judul Album | Ya | Judul yang tampil. |
| Deskripsi | Tidak | Keterangan singkat. |
| Folder Foto | Ya | Pilih dari daftar folder tepercaya yang disetujui Super Admin. |

### Tampilan

- Jumlah kolom: otomatis secara responsif; bila kontrol manual benar-benar dibutuhkan, sediakan pilihan ringkas di Pengaturan tampilan.
- Caption: tampilkan bila metadata/caption tersedia.
- Urutan foto: default terbaru; opsi lain hanya bila metadata mendukung dan diperlukan.
- Cache, metode sinkronisasi, ID folder, kredensial, dan detail API bukan isian operator.

### Informasi status yang perlu ditampilkan

- Nama folder yang dipilih.
- Waktu sinkronisasi terakhir.
- Jumlah foto yang ditemukan.
- Status berhasil/gagal.
- Pesan ramah jika folder kosong atau layanan tidak tersedia.

Preview galeri harus menampilkan foto yang benar-benar dapat diakses sesuai izin publikasi. Jika belum ada folder tepercaya, tampilkan penjelasan “Belum ada folder yang disetujui” dan arahkan operator meminta Super Admin mengaturnya.

**Hindari:** meminta operator menyalin folder ID, URL foto, API key, token, atau mengatur cache menit.

---

## 4.7 Embed Internal

**Tujuan operator:** menampilkan halaman dari aplikasi/subdomain madrasah yang sudah diizinkan, bukan memasukkan HTML bebas.

Tahap implementasi dan keamanan mengikuti Master (Tahap 4G).

### Isian operator

| Field | Wajib | Pedoman |
|---|---:|---|
| Nama internal | Ya | Untuk Library. |
| Judul tampilan | Ya | Judul yang dapat dipahami pengunjung. |
| Aplikasi Sumber | Ya | Pilih dari daftar allowlist Super Admin. |
| Halaman yang ditampilkan | Ya | Pilih path yang diizinkan atau isi path relatif sesuai kebijakan sumber. |

### Tampilan

- Tinggi: otomatis sebagai default; opsi manual hanya jika benar-benar diperlukan.
- Tautan alternatif: aktif secara default atau tersedia sebagai fallback “Buka di tab baru”.
- Preview menampilkan hasil jika sumber mengizinkan framing.
- Jika gagal, tampilkan pesan yang menjelaskan bahwa aplikasi sumber tidak dapat ditampilkan dan berikan tautan alternatif jika diizinkan.

Sumber, origin, path, dan protokol harus divalidasi server-side. HTTPS wajib di production. Login PPID tidak boleh dianggap otomatis memberikan akses ke aplikasi tujuan.

**Hindari:** URL/domain bebas, HTML/JavaScript, atribut iframe mentah, pengaturan sandbox teknis oleh Operator, dan input kredensial aplikasi tujuan.

---

## 5. Standar preview

Preview bukan hiasan dan tidak wajib dipaksakan pada setiap tahap. Tambahkan jika membantu operator memeriksa hasil.

| Objek | Preview yang bermanfaat |
|---|---|
| Button CTA | Tombol dengan teks dan gaya aktual. |
| Datatable | Header kolom dan beberapa baris data aktual. |
| Grafik | Grafik berdasarkan pasangan label/nilai yang sedang diisi. |
| Statistik | Kartu angka aktual. |
| Kalender | Tampilan kalender/daftar dari agenda aktual. |
| Album Foto | Grid foto dari folder tepercaya yang benar-benar tersedia. |
| Embed Internal | Tampilan sumber yang diizinkan atau fallback error yang nyata. |

Ketentuan:
- Preview tidak menyimpan data secara otomatis.
- Preview harus membedakan data belum disimpan dan data tersimpan bila keduanya ditampilkan.
- Data simulasi harus diberi label **Contoh/Simulasi**.
- Preview tidak boleh menutupi atau menghalangi form.
- Bila integrasi belum tersedia, jangan menampilkan preview palsu.

---

## 6. Pengaturan umum dan yang harus disembunyikan

### 6.1 Tampilkan di form utama

Hanya informasi yang paling sering dibutuhkan operator untuk menyelesaikan tugas utama objek.

### 6.2 Pengaturan lanjutan

Tempatkan opsi jarang dipakai di bagian yang dapat dibuka/tutup, misalnya:
- Tinggi grafik/iframe jika manual memang dibutuhkan.
- Cache atau teknis integrasi (khusus Super Admin, bukan Operator).
- Opsi tampilan tambahan yang sudah disetujui.

### 6.3 Jangan tampilkan kepada Operator

- Nama kolom database atau kode internal.
- JSON, HTML, JavaScript, CSS.
- API key, token, kredensial.
- Folder ID atau ID objek mentah.
- URL integrasi yang seharusnya dipilih dari allowlist.
- Pengaturan cache/sinkronisasi tingkat sistem.
- Pilihan yang belum diimplementasikan atau belum aman digunakan.

---

## 7. Navigasi Library dan pemilihan objek

Daftar Library harus membantu operator menemukan objek yang tepat.

Informasi minimum per instance:
- Nama internal.
- Jenis Objek.
- Status aktif/nonaktif.
- Jumlah halaman pemakai.
- Penanda mockup/belum diverifikasi jika berlaku.
- Aksi edit dan kelola sesuai role.

Pembuatan objek:
- Jenis objek dapat dipilih sebelum membuka form, atau dari pilihan jenis yang disertai deskripsi satu kalimat.
- Jangan menampilkan jenis yang belum siap dipakai sebagai fitur aktif. Jika jenis sudah terdaftar karena kebutuhan transisi, statusnya harus jelas dan tidak dapat dipilih untuk pembuatan baru.
- Jangan mengubah jenis objek saat edit.
- Sebelum mengubah instance yang dipakai, tampilkan dampak perubahan dan minta konfirmasi.
- Melepas objek dari halaman tidak menghapus instance dari Library.

---

## 8. Acceptance UX — wajib diuji dengan operator

Pengujian harus melibatkan alur nyata sebagai Super Admin dan Operator. Lulus PHPUnit saja tidak cukup untuk menyatakan UX diterima.

### 8.1 Kriteria umum

- [ ] Operator memahami perbedaan Nama Internal dan konten publik.
- [ ] Operator dapat membuat objek tanpa membaca dokumentasi teknis.
- [ ] Field wajib dan opsional mudah dibedakan.
- [ ] Istilah tidak ambigu dan konsisten.
- [ ] Tidak ada input JSON/HTML/ID teknis.
- [ ] Kesalahan validasi menjelaskan cara memperbaiki dan tidak menghilangkan input.
- [ ] Simpan, edit, buka ulang, dan perubahan data mempertahankan isi.
- [ ] Pengaturan lanjutan tidak mengganggu alur dasar.
- [ ] Tampilan desktop dan mobile/tablet dapat digunakan.
- [ ] Dampak perubahan instance reusable ditampilkan.
- [ ] Tidak ada objek yang belum siap tetapi tampak seolah siap dipakai.

### 8.2 Kriteria per objek

**Button CTA**
- [ ] Operator dapat membedakan teks tombol dan tujuan tombol.
- [ ] Tujuan tidak valid ditolak dengan pesan yang jelas.
- [ ] Preview menunjukkan teks/gaya yang akan tampil.

**Datatable**
- [ ] Operator dapat menambah beberapa baris tanpa mengetik struktur multiline.
- [ ] Field tiap baris sesuai kolom yang dipilih.
- [ ] Edit dan hapus satu baris tidak mengubah baris lain.
- [ ] Lampiran hanya muncul pada profil yang menggunakannya.
- [ ] Pencarian/paginasi dan tampilan mobile dapat digunakan.

**Grafik**
- [ ] Operator dapat menambah/menghapus pasangan label-nilai sebagai satu baris.
- [ ] Label tidak dapat tertukar dengan nilai baris lain.
- [ ] Jenis grafik dijelaskan dengan bahasa sederhana.
- [ ] Data tidak lengkap atau tidak valid ditolak.
- [ ] Preview sesuai data yang sedang diisi.

**Statistik**
- [ ] Operator memahami label, nilai, satuan, dan keterangan.
- [ ] Format angka mudah dibaca.
- [ ] Data dummy tidak disangka angka resmi.
- [ ] Preview kartu sesuai isian.

**Kalender**
- [ ] Operator dapat menambah agenda melalui form ringkas.
- [ ] Tanggal mulai wajib; tanggal selesai, waktu, lokasi, dan deskripsi mengikuti kebutuhan.
- [ ] Agenda satu hari dan multi-hari tampil benar.
- [ ] Tampilan mobile menyediakan daftar kronologis.
- [ ] Data agenda dikelola melalui Item Konten, bukan dicampur dengan konfigurasi kalender.

**Album Foto Google Drive**
- [ ] Operator hanya dapat memilih folder tepercaya.
- [ ] Status folder dan sinkronisasi mudah dipahami.
- [ ] Folder kosong/gagal menampilkan pesan yang membantu.
- [ ] Tidak ada kredensial/ID teknis yang diminta kepada Operator.

**Embed Internal**
- [ ] Operator hanya memilih sumber yang diizinkan.
- [ ] Path yang tidak diizinkan ditolak.
- [ ] Kegagalan embed memiliki fallback yang jelas.
- [ ] Tidak ada HTML/JavaScript atau URL bebas.

### 8.3 Uji tugas operator

Minta operator melakukan tugas tanpa diberi petunjuk langkah demi langkah:
1. Membuat CTA untuk pendaftaran.
2. Membuat Datatable dan menambahkan tiga baris data.
3. Membuat Grafik dengan tiga pasangan label-nilai.
4. Membuat Statistik angka sederhana.
5. Menambahkan satu agenda satu hari dan satu agenda multi-hari.
6. Memilih folder Album Foto yang sudah disetujui.
7. Memilih aplikasi Embed dan halaman yang diizinkan.

Catat bagian yang membuat operator berhenti, salah mengisi, bertanya, atau mengulang pekerjaan. Perbaiki penyebabnya, bukan sekadar menambah petunjuk.

---

## 9. Prioritas penerapan

Urutan penerapan mengikuti tahapan Master dan Plan; dokumen ini tidak mengubah urutan tahap implementasi.

| Prioritas UX | Objek/area | Perubahan utama |
|---|---|---|
| 1 | Standar form bersama | Identitas, konten/data, tampilan, status, validasi, istilah. |
| 2 | Grafik | Input pasangan label-nilai sebagai baris dinamis; label yang tepat; preview. |
| 3 | Datatable | Pengalaman tambah/edit baris yang sederhana dan jelas; kolom manusiawi. |
| 4 | Statistik | Form angka ringkas dan format angka mudah dibaca. |
| 5 | Kalender | Data agenda terstruktur di Item Konten; konfigurasi tampilan dipisah. |
| 6 | Button CTA | Teks tombol/tujuan yang jelas; preview; tanpa opsi dekoratif berlebihan. |
| 7 | Album Foto Drive | Pilih folder tepercaya; status sinkronisasi dan preview aktual. |
| 8 | Embed Internal | Pilih sumber/path tepercaya; preview dan fallback. |

Catatan: prioritas UX bukan izin untuk melompati dependency tahap. Implementasi tetap mengikuti urutan dan acceptance pada Plan Refactoring.

---

## 10. Batas perubahan terhadap Master dan model data

1. Master CMS v3.0 tetap menjadi spesifikasi normatif.
2. Dokumen ini tidak mengubah definisi jenis objek, role, integrasi, atau urutan tahapan.
3. Datatable dan Kalender tetap memakai `item_konten` untuk baris data sesuai desain model.
4. Grafik dan Statistik manual tetap bukan integrasi SAPA.
5. Album Foto Drive tetap menggunakan folder tepercaya dan integrasi Tahap 4F.
6. Embed Internal tetap menggunakan allowlist dan keamanan Tahap 4G.
7. Teks Kaya dan gambar inline tetap bagian Page Editor, bukan jenis Objek Library.
8. Tidak ada perubahan schema/database yang disetujui oleh dokumen UX ini.
9. Jika implementasi membutuhkan perubahan kontrak data, ajukan desain teknis dan dampaknya sebelum mengubah schema.
10. Jangan menambahkan field/fitur baru di luar kebutuhan yang dinyatakan tanpa keputusan pemilik proyek.

---

## 11. Riwayat

- **19 Desember 2026:** Standar UX Library Objek v3.0 disusun berdasarkan Master CMS v3.0, Plan Refactoring, desain model data, implementasi form yang ada, dan evaluasi dari sudut pandang operator. Dokumentasi saja; tidak mengubah kode, skema, seeder, atau database.
