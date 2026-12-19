# ARSIP HISTORIS — BUKAN ACUAN IMPLEMENTASI

Dokumen ini adalah Master CMS v3.0 tanggal 18 Desember 2026 dan telah **digantikan sepenuhnya** oleh [MASTER-CMS.md](../MASTER-CMS.md) v3.1 tanggal 19 Desember 2026. Simpan hanya untuk riwayat/rekonsiliasi. Jangan gunakan untuk mengambil keputusan, menyusun schema, membuat seeder, atau mengimplementasikan fitur.

---

# MASTER DOKUMEN CMS PPID MTsN 4 Jombang
## Spesifikasi Sistem v3.0 — 18 Desember 2026

> **Acuan normatif utama proyek.** Jika dokumen v2.4 bertentangan, dokumen ini yang berlaku. Dokumen ini mengatur sistem CMS, bukan naskah/isi final setiap halaman website.

## 1. Tujuan dan prinsip

Website PPID terdiri dari CMA (aplikasi administrasi/CMS) dan CDA (website publik). CMS harus memungkinkan Super Admin dan Operator menyusun, mengelola, mempratinjau, dan menerbitkan halaman tanpa mengubah kode.

Prinsip:
1. Konten yang dapat dikelola disimpan sebagai data, bukan hardcode di view.
2. Editor halaman terpadu berbasis blok, dengan pengalaman terinspirasi WordPress Gutenberg.
3. Setiap halaman dinamis baru otomatis memiliki editor/konten dasar **Teks Kaya**.
4. Gambar dapat disisipkan langsung di dalam alur Teks Kaya.
5. Komponen khusus dapat dibuat baru atau dipakai ulang dari Library.
6. Konten, struktur, presentasi, dan media dipisahkan.
7. Data dummy hanya untuk pengembangan/pengujian dan wajib ditandai.
8. Tidak boleh mengarang data resmi, angka statistik, nama pejabat, dasar hukum, atau informasi kelembagaan.
9. Pengerjaan linier; tahap berikutnya menunggu acceptance tahap sebelumnya.
10. Kode dan database lama adalah objek audit, bukan sumber penentu kebutuhan baru.

## 2. Pembagian pekerjaan

### 2.1 Pekerjaan CMS
Termasuk autentikasi/role, dashboard, Page Editor, Library Objek, media, integrasi, navigasi, template frontend, Landing Page, preview, publikasi, pencarian, SEO, keamanan, dan pengujian.

### 2.2 Rancangan isi website — tanggung jawab pemilik proyek
Pemilik proyek menyusun sendiri dokumen terpisah berisi daftar halaman default, hierarki/navigasi, tujuan halaman, naskah lengkap, data/tabel/angka, tautan, dokumen, foto, serta objek yang digunakan pada setiap halaman.

Master CMS hanya menentukan kemampuan sistem. AI tidak boleh mengambil alih atau mengarang isi final website. Dokumen lama `11-struktur-menu-halaman.md` adalah rancangan seed v2.4 dan tidak boleh digunakan sebagai sumber konten/seed baru.

## 3. Dua fase besar

### Fase 1 — Membangun fondasi CMS
Fokus pada kemampuan sistem. Gunakan data dummy yang realistis dan diberi penanda untuk menguji modul, renderer, integrasi, dan tampilan.

Fase 1 **termasuk pembangunan template Landing Page**. Landing Page diuji dengan dummy agar layout, komponen, responsivitas, empty state, dan alur data dapat diuji. Ketika pengerjaan Landing Page membutuhkan data nyata, AI wajib meminta data tersebut kepada pemilik proyek. AI tidak boleh mengarangnya.

### Fase 2 — Mengisi website
Dilakukan setelah CMS diterima. Isi halaman dibuat berdasarkan dokumen rancangan konten pemilik proyek, lalu dimasukkan melalui CMS, ditautkan ke navigasi, dan diperiksa sebelum publikasi.

### 3.1 Reset data konten lama
Data konten yang ada akan disusun ulang dari awal. Cakupan audit: halaman, blok/Objek, referensi, item konten, kategori/tahun terkait, menu/sub-menu, seed/mockup, dan metadata media.

Reset tidak dilakukan pada tahap dokumentasi. Setelah audit dump SQL, Plan Refactoring harus menyebutkan tabel/record yang dihapus, dipertahankan, atau dibuat ulang. Akun administrator, autentikasi, kredensial, dan konfigurasi sistem diperlakukan terpisah dari reset konten; jangan menghapusnya tanpa keputusan eksplisit dan rencana pemulihan.

## Keputusan pemilik proyek — klasifikasi kategori data

Kategori informasi **Berkala, Serta Merta, Setiap Saat, dan Dikecualikan tidak diperlukan** dalam CMS PPID ini. Keempatnya bukan kategori bawaan, bukan data seed, dan tidak boleh dibuat otomatis pada instalasi/reset database.

Tabel `kategori_data` yang masih ada pada skema dipertahankan sementara untuk kompatibilitas relasi `item_konten` dan kemungkinan pengelompokan data generik yang kelak benar-benar dibutuhkan. Keberadaan tabel tersebut tidak mewajibkan kategori bawaan atau modul klasifikasi empat kategori. Kebutuhan kategori generik harus diputuskan pada desain Tahap 4C; sampai ada keputusan, jangan mengisi record kategori dan jangan mengarang klasifikasi.

## 4. Konsep CMS

- **Halaman:** wadah konten yang diterbitkan pada URL publik.
- **Blok:** satu unit konten/komponen dalam alur halaman.
- **Blok dasar:** Teks Kaya dan gambar inline.
- **Objek khusus:** CTA, Datatable, Grafik, Statistik, Kalender, Album Foto, dan Embed Internal.
- **Instance Objek:** konfigurasi/data dari suatu jenis objek.
- **Library Objek:** kumpulan instance yang dapat dipakai ulang.
- **Media Library:** aset lokal yang dapat dipilih dan disisipkan.
- **Renderer:** komponen frontend yang menampilkan blok/objek.

Pada saat Master disusun, model tabel dan relasi blok belum diputuskan. Keputusan teknis hasil Tahap 3B kini ditetapkan dalam [DESAIN-MODEL-DATA-v3.0.md](DESAIN-MODEL-DATA-v3.0.md): `halaman_blok` menjadi sumber kebenaran blok halaman, `halaman_blok_media` mencatat referensi media inline, Teks Kaya menjadi blok native, dan `halaman_objek` dipertahankan hanya selama transisi. Detail implementasi wajib tetap mengikuti desain tersebut selama tidak bertentangan dengan Master.

## 5. Page Editor

### 5.1 Pengalaman editor
Mengacu pada pola Gutenberg, tidak harus menyalin seluruh fitur WordPress. Minimal: canvas halaman, inserter, toolbar blok, panel pengaturan blok, pengaturan halaman, susun ulang blok, preview, simpan draft, dan publish sesuai hak akses. Alur normal tidak meminta operator menulis JSON, HTML mentah, atau JavaScript.

### 5.2 Teks Kaya otomatis
Setiap halaman dinamis baru langsung memiliki area/editor Teks Kaya. Operator tidak harus membuat instance Objek Teks Kaya dari Library agar dapat mulai menulis.

Teks Kaya mendukung paragraf, heading, bold/italic/underline, tautan, daftar bernomor/bullet, kutipan, alignment dasar, pemisah, paste teks dengan sanitasi, serta simpan/buka ulang/preview secara konsisten.

Konten Teks Kaya dasar adalah konten milik halaman. Reusable content block dapat dipertimbangkan jika dibutuhkan, tetapi tidak boleh menghilangkan perilaku default halaman.

### 5.3 Gambar inline
Operator dapat menyisipkan gambar pada posisi kursor di Teks Kaya: pilih dari Media Library atau unggah, sisipkan, atur alt text/caption/alignment/ukuran, lalu preview dan simpan. Gambar inline adalah media yang direferensikan oleh konten, bukan keharusan membuat Objek Gambar terpisah. Media yang masih dipakai tidak boleh dihapus diam-diam.

### 5.4 Jenis blok/objek khusus
| Jenis | Fungsi |
|---|---|
| Button CTA | Tombol aksi/tautan |
| Datatable | Kumpulan data berbentuk tabel |
| Grafik | Visualisasi data manual (batang, garis, pie) |
| Statistik | Angka utama/number card |
| Kalender | Agenda berbasis tanggal |
| Album Foto Google Drive | Galeri dari folder Drive internal tepercaya |
| Embed Internal | Tampilan halaman/aplikasi dari subdomain madrasah di halaman PPID |

Teks Kaya dan gambar inline adalah kemampuan dasar editor, bukan objek khusus yang wajib dibuat lewat Library.

### 5.5 Library dan reuse
Operator dapat membuat instance baru dari editor atau memilih instance yang sudah ada. Pemakaian instance sama dilakukan melalui referensi. Tampilkan jenis, nama, status, dan jumlah halaman pemakai. Sebelum mengubah instance reusable, tampilkan dampak ke seluruh halaman pemakai dan minta konfirmasi. Melepas blok dari halaman tidak sama dengan menghapus instance dari Library. Instance yang masih dipakai tidak boleh terhapus diam-diam. Form tiap jenis harus terstruktur dan divalidasi.

Penyimpanan, identitas blok, urutan, relasi, dan strategi reuse ditetapkan pada Plan Refactoring setelah audit.

## 6. Spesifikasi objek khusus

### 6.1 Button CTA
Field: label, tujuan (URL/rute internal yang diizinkan), gaya visual terkurasi, opsi tab baru, dan teks aksesibilitas. Validasi URL; tolak `javascript:`, `data:`, `vbscript:`, dan skema berbahaya. Link tab baru menggunakan `noopener noreferrer`.

### 6.2 Datatable
Menampilkan data dalam tabel; mendukung judul/pengantar, kolom, urutan, pencarian/filter/paginasi sesuai kebutuhan. Data baris dikelola melalui form terstruktur. Aturan lampiran ditetapkan per kebutuhan kumpulan; jangan mewajibkan file untuk semua tabel. Tampilan mobile tetap dapat digunakan.

### 6.3 Grafik
Data diinput melalui form terstruktur, bukan JSON mentah. Jenis minimal batang, garis, pie; field judul, label, nilai, legenda, palet. Validasi konsistensi label/nilai. Grafik halaman manual kecuali sumber lain disetujui; jangan otomatis mengambil data SAPA.

### 6.4 Statistik
Komponen angka utama/number card dengan label, nilai, satuan/keterangan, dan gaya warna terkurasi. Nilai dummy wajib ditandai dan tidak boleh dipresentasikan sebagai angka resmi.

### 6.5 Kalender
Agenda dengan judul, tanggal mulai/selesai, deskripsi, dan lokasi bila diperlukan. Desktop dapat memakai kalender; mobile menyediakan daftar kronologis.

### 6.6 Album Foto Google Drive
Tujuan: menampilkan dokumentasi foto dari folder Google Drive internal madrasah yang ditetapkan sebagai sumber tepercaya.
1. Super Admin menyetujui/menetapkan folder sumber tepercaya.
2. Operator hanya dapat memilih sumber yang sudah diizinkan.
3. CMS membaca daftar foto dari folder melalui integrasi Google Drive yang aman.
4. Foto dan metadata disinkronkan otomatis melalui mekanisme sesuai batasan hosting.
5. Album menampilkan grid/gallery dan tampilan foto besar (lightbox/detail).
6. Penambahan, perubahan, penghapusan, atau pemindahan foto tercermin setelah sinkronisasi.
7. Simpan identitas file Drive dan metadata agar tidak mengunduh ulang seluruh foto tanpa kebutuhan.
8. Jika Drive gagal, gunakan hasil/cache terakhir atau empty/error state yang ramah.
9. Kredensial disimpan sebagai rahasia di luar repository.
10. Hak akses sumber dan izin publikasi wajib diperiksa. Akses akun integrasi tidak otomatis berarti foto boleh ditampilkan publik.

Metode autentikasi, scope, cache/proxy gambar, sinkronisasi incremental, jadwal/web-cron, dan kuota ditetapkan setelah audit dan pemeriksaan hosting. Kontrak lama yang hanya menerima URL file publik tanpa Drive API tidak memenuhi kebutuhan album.

### 6.7 Embed Internal
Tujuan: menampilkan halaman/aplikasi dari subdomain milik/dikelola madrasah di dalam halaman PPID agar pengunjung tidak perlu membuka subdomain secara terpisah.
1. Label fitur: **Embed Internal**.
2. Sumber hanya dari allowlist origin/subdomain yang disetujui Super Admin.
3. Operator memilih sumber yang diizinkan dan hanya mengisi path/parameter yang diperbolehkan.
4. Bukan Custom HTML bebas; tidak ada eksekusi HTML/JavaScript arbitrer.
5. Render memakai iframe responsif, title aksesibilitas, tinggi terkonfigurasi, dan fallback tautan "Buka di tab baru".
6. Subdomain tujuan harus mengizinkan origin PPID melalui CSP `frame-ancestors`; kebijakan X-Frame-Options yang menolak framing harus ditangani.
7. Login, cookie lintas origin, session, dan hak akses aplikasi tujuan harus diuji. Login PPID tidak otomatis berlaku pada subdomain.
8. Aplikasi dengan data terbatas tidak boleh di-embed publik tanpa otorisasi sesuai.
9. Tolak mixed content, open redirect, dan sumber non-HTTPS di production.

HTML bebas hanya dapat ditambahkan melalui keputusan terpisah beserta threat model dan sanitasi.

## 7. Media dan integrasi

### 7.1 Media Library lokal
Menyediakan daftar, pencarian, preview, metadata, alt text, dan penggunaan ulang. Upload divalidasi dari MIME dan isi file, bukan ekstensi saja. Nama file aman; direktori upload tidak boleh mengeksekusi script. Batas ukuran/format/dimensi/optimasi ditetapkan setelah audit.

### 7.2 Google Drive
Pisahkan kebutuhan dokumen PPID dari Album Foto:
- Dokumen (PDF/DOCX/XLSX) dapat memakai mekanisme link/preview sesuai izin dan hasil audit.
- Album Foto memerlukan akses folder dan sinkronisasi metadata/foto.
Jangan menganggap kontrak link dokumen lama memenuhi album. Kredensial Drive tidak boleh masuk Git.

### 7.3 WordPress dan SAPA
Kontrak aktual endpoint, autentikasi, format respons, dan batasan akses harus diverifikasi. Integrasi eksternal tidak boleh merusak website ketika gagal; gunakan cache/empty state. SAPA boleh mengisi slot statistik Landing Page bila dikonfirmasi; Grafik/Statistik manual pada halaman tidak otomatis terhubung ke SAPA.

## 8. Landing Page
Landing Page dibangun pada Fase 1 dan diuji menggunakan data dummy. Template harus responsif; data yang dapat dikelola tidak di-hardcode; dummy diberi penanda; empty/error state ditangani. Saat data nyata diperlukan, AI meminta data kepada pemilik proyek (teks hero, CTA/URL, identitas, statistik/sumber/tanggal, logo/foto, sosial media, berita, kontak/footer). Pemilik proyek menentukan isi dan data resmi, AI mengimplementasikan sistem dan tampilannya. Rancangan visual Opsi B pada v2.4 adalah referensi historis untuk dievaluasi, bukan spesifikasi yang tidak boleh diubah.

## 9. Navigasi, publikasi, dan governance
Navigasi berasal dari CMS, bukan hardcode. Halaman memiliki judul, slug, status, dan metadata. Draft tidak tampil publik. Publikasi mengikuti hak akses. Perubahan slug harus memiliki redirect tanpa loop. Soft delete/pulihkan harus aman; hapus permanen dibatasi Super Admin. Audit log mencatat siapa/kapan/aksi/entitas tanpa password, token, atau isi sensitif. Konten yang masih direferensikan tidak boleh hilang diam-diam. Preview harus sedekat mungkin dengan renderer publik.

Role dasar:
- **Super Admin:** seluruh konfigurasi, user/role, navigasi, sumber Drive dan Embed tepercaya, integrasi, serta konten.
- **Operator:** membuat/mengelola konten dan menggunakan sumber tepercaya yang sudah disetujui; tidak mengubah kredensial, allowlist origin, atau daftar folder tepercaya.
Matriks rinci ditinjau pada audit. Otorisasi dicek di route dan server/controller, bukan hanya menyembunyikan tombol.

## 10. Keamanan dan non-fungsional
Validasi server-side; output di-escape; Rich Text disanitasi dengan allowlist; CSRF pada aksi perubahan; SQL memakai Query Builder/binding; URL divalidasi skema dan host; iframe hanya dari sumber diizinkan; kredensial tidak masuk repository/log; upload tidak dapat mengeksekusi file; role diuji terpisah; error teknis tidak tampil di production; sinkronisasi memiliki timeout/log/fallback; responsif dan keyboard accessible; gambar bermakna memiliki alt text dan iframe memiliki title. Keamanan Drive dan Embed Internal dinilai khusus.

## 11. Teknologi dan keputusan yang ditangguhkan
Kondisi awal yang pernah dilaporkan: CodeIgniter 4, PHP 8.2 lokal, MariaDB/MySQL, Shield, Settings, Bootstrap/Sneat, PHPUnit. Semuanya harus diverifikasi pada audit; spesifikasi teknis v2.4 tidak otomatis final.

Model blok, schema, relasi media inline, dan strategi patch telah ditetapkan melalui Tahap 3B setelah audit dan dicatat dalam `docs/DESAIN-MODEL-DATA-v3.0.md`. Library Rich Text, batas upload, autentikasi/sinkronisasi Drive, Embed Internal, serta detail hosting tetap ditetapkan pada tahap masing-masing. Setiap keputusan teknis harus mencantumkan alasan, dampak, alternatif bila relevan, dan rencana uji. Tidak ada perubahan kode/database pada tahap dokumentasi.

## 12. Urutan kerja wajib
1. **Tahap 1 — Master Dokumen:** finalisasi spesifikasi sistem, pemisahan dokumen isi website, editor/media/integrasi, tahapan, dan acceptance. Tidak ada perubahan kode/database.
2. **Tahap 2 — Audit:** setelah Tahap 1 disetujui, baca repository aktual (`app/`, `public/`, `tests/`, konfigurasi, seeder, database) dan dump SQL dari pemilik proyek. Catat kondisi, gap, dependensi, dan dampak reset. Tidak refactor/reset.
3. **Tahap 3 — Plan Refactoring:** susun urutan linier, komponen yang dipertahankan/diperbaiki/dibangun ulang/dihapus, strategi reset, schema, migrasi/seed, tes, dan acceptance. Implementasi belum dimulai sebelum plan disetujui.
4. **Tahap 4 — Implementasi CMS:** satu tahap pada satu waktu melalui main-only: AI edit `main` → commit/push → pemilik proyek pull → test → evaluasi/perbaikan → acceptance → tahap berikutnya.
5. **Tahap 5 — Pengisian konten:** gunakan rancangan isi pemilik proyek, masukkan melalui CMS, atur navigasi, dan periksa publikasi.

## 13. Pola Git — main-only
Pola standar: langsung bekerja pada branch `main`, tanpa branch/PR per tahap.
1. AI memastikan head `main` terbaru.
2. AI mengedit dan menjalankan pemeriksaan yang tersedia.
3. AI commit/push ke `main`, lalu memberi SHA, ringkasan, file berubah, dan instruksi uji.
4. Pemilik proyek menjalankan `git checkout main` dan `git pull --ff-only origin main`.
5. Pemilik proyek menjalankan PHPUnit/pemeriksaan browser atau lainnya sesuai tahap.
6. Hasil dikirim kembali. Jika gagal, AI memperbaiki di `main`, push, pemilik proyek pull dan tes ulang.
7. Tahap selesai hanya setelah acceptance disetujui.

Dilarang force push, rewrite history, menghapus commit untuk menyembunyikan kegagalan, dan memulai tahap berikutnya sebelum tahap berjalan diterima. Branch/PR hanya dipakai atas permintaan eksplisit atau kebutuhan risiko khusus.

## 14. Acceptance umum
Tahap implementasi diterima bila spesifikasi terpenuhi; PHPUnit terkait lulus; lint/route/config check relevan lulus; CI dan kompatibilitas DB lulus bila menyentuh SQL; uji browser alur admin/frontend terdampak; role Super Admin dan Operator diuji; responsif, empty state, dan error state diperiksa; tidak ada perubahan data tak diminta; STATUS/CHANGELOG diperbarui; pemilik proyek menyetujui hasil.

## 15. Hal yang menunggu audit/data
Detail implementasi dan uji model blok sesuai `docs/DESAIN-MODEL-DATA-v3.0.md`; tabel/record yang direset atau dipertahankan berdasarkan verifikasi dump terbaru; metode autentikasi/izin/folder Drive tepercaya/foto publik; daftar origin/subdomain/path Embed dan autentikasi; kontrak WordPress/SAPA; data nyata Landing Page (diminta saat pengerjaan); versi dan batasan hosting aktual.

## Riwayat versi
### v3.0 — 18 Desember 2026
Master normatif baru; pemisahan CMS dan konten website; Page Editor blok dengan Teks Kaya otomatis dan gambar inline; objek CTA/Datatable/Grafik/Statistik/Kalender/Album Foto Drive/Embed Internal; Landing Page dummy di Fase 1; reset data setelah audit dan plan; alur Master → Audit → Plan → Implementasi → Isi website; main-only workflow.
