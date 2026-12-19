# MASTER DOKUMEN CMS PPID MTsN 4 Jombang
## Spesifikasi Sistem v3.1 — 19 Desember 2026

> **DOKUMEN NORMATIF TUNGGAL.** Dokumen ini menggantikan menyeluruh spesifikasi CMS sebelumnya. Dokumen v2.4/v3.0, keputusan rapat, catatan status, dan rancangan teknis lama hanya bahan rekonsiliasi historis. Ketentuan lama yang tidak disalin secara eksplisit ke dokumen ini tidak berlaku sebagai requirement aktif.

## 0. Otoritas, istilah, dan aturan perubahan

1. Dokumen ini adalah satu-satunya sumber kebenaran kebutuhan produk, arsitektur konseptual, aturan data, dan acceptance CMS PPID MTsN 4 Jombang.
2. Plan Refactoring, desain data, standar UX, panduan kerja, STATUS, dan CHANGELOG adalah dokumen turunan. Semuanya wajib mengikuti Master ini dan tidak boleh menjadi sumber keputusan paralel.
3. Jika dokumen turunan bertentangan, implementer wajib memperbaiki dokumen turunan dan implementasi agar sesuai Master. Jangan meminta pemilik proyek mengulang keputusan yang sudah ditetapkan.
4. Pemilik proyek telah memberi mandat untuk mengganti, merombak, atau menghapus bagian aplikasi dan database yang tidak sesuai. Implementer wajib memilih solusi teknis yang memenuhi Master, melaksanakan perubahan, menguji, dan mencatat hasilnya.
5. Reset/rebuild database diperbolehkan dan wajib dilakukan bila audit menunjukkan struktur/data lama menghambat target. Wajib ada backup, verifikasi nama database target, inventaris data yang dipertahankan, schema final, skrip reset eksplisit, seeder idempoten, tes, dan prosedur restore.
6. Akun, autentikasi, Settings, konfigurasi sistem, dan secret bukan konten website. Pertahankan atau pulihkan secara terencana; jangan ikut terhapus karena reset konten.
7. Tidak boleh ada dua mekanisme aktif untuk fungsi yang sama. Struktur legacy hanya boleh hidup selama cutover yang memiliki batas akhir dan acceptance penghapusan.
8. Kode, schema, dump, dan hasil tes lama adalah bukti kondisi, bukan penentu kebutuhan. Kebutuhan ditentukan oleh Master ini.
9. Detail teknis yang tidak disebutkan diputuskan implementer dengan default aman dan dicatat. Bertanya hanya untuk data, kredensial, atau izin eksternal yang memang hanya pemilik proyek dapat berikan.
10. Perubahan requirement di masa depan dilakukan melalui revisi Master ini. Jangan membuat daftar keputusan paralel yang menjadi sumber kebenaran kedua.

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

### 2.2 Rancangan isi website dan dokumen data
Pemilik proyek telah memberikan struktur menu, submenu, inventaris halaman, bentuk konten, dan keterangan kebutuhan website. Struktur tersebut dicatat dalam dokumen turunan normatif [DATA-MENU-HALAMAN-SEED.md](DATA-MENU-HALAMAN-SEED.md).

Dokumen data tersebut menjadi acuan aktif untuk navigasi, halaman default, slug, komposisi blok, contoh naskah sederhana, objek, dan seed konten. Contoh naskah hanya untuk pengembangan/pengujian dan wajib ditandai dummy; bukan fakta atau konten resmi untuk dipublikasikan.

Master CMS tetap menentukan kemampuan sistem dan arsitektur. AI/implementer tidak boleh mengarang fakta resmi, angka, nama pejabat, dokumen legal, kontak, kredensial, atau isi final yang belum diberikan. Data resmi dan sumber eksternal yang belum tersedia dilengkapi pada fase pengisian website. Dokumen menu/halaman lama yang tidak secara eksplisit diadopsi dalam dokumen data baru tetap merupakan arsip historis.

## 3. Dua fase besar

### Fase 1 — Membangun fondasi CMS
Fokus pada kemampuan sistem. Gunakan data dummy yang realistis dan diberi penanda untuk menguji modul, renderer, integrasi, dan tampilan.

Fase 1 **termasuk pembangunan template Landing Page**. Landing Page diuji dengan dummy agar layout, komponen, responsivitas, empty state, dan alur data dapat diuji. Ketika pengerjaan Landing Page membutuhkan data nyata, AI wajib meminta data tersebut kepada pemilik proyek. AI tidak boleh mengarangnya.

### Fase 2 — Mengisi website
Dilakukan setelah CMS diterima. Isi halaman dibuat berdasarkan dokumen rancangan konten pemilik proyek, lalu dimasukkan melalui CMS, ditautkan ke navigasi, dan diperiksa sebelum publikasi.

### 3.1 Reset data konten lama
Data konten yang ada akan disusun ulang dari awal. Cakupan audit: halaman, blok/Objek, referensi, item konten, kategori/tahun terkait, menu/sub-menu, seed/mockup, dan metadata media.

Database boleh di-reset atau dibangun ulang bila diperlukan. Setelah audit repository dan dump SQL, implementer wajib menentukan cakupan reset, menyiapkan backup/restore, membangun schema target, membersihkan seluruh data/struktur legacy yang tidak dipakai, lalu menjalankan seeder yang diperlukan. Mandat refactoring total sudah diberikan; tidak perlu meminta persetujuan ulang untuk keputusan teknis ini. Akun administrator, autentikasi, Settings, konfigurasi sistem, dan secret dilindungi dan dipulihkan secara terencana.

## Keputusan pemilik proyek — klasifikasi kategori data

Kategori informasi **Berkala, Serta Merta, Setiap Saat, dan Dikecualikan tidak diperlukan** dalam CMS PPID ini. Keempatnya bukan kategori bawaan, bukan data seed, dan tidak boleh dibuat otomatis pada instalasi/reset database.

Tabel `kategori_data` dan relasi kategori dari rancangan lama bukan kebutuhan produk. Empat klasifikasi PPID (Berkala, Serta Merta, Setiap Saat, Dikecualikan) tidak digunakan dan tidak boleh dibuat sebagai seed, filter, atau workflow. Hapus tabel/kolom/FK/model/controller/form/seeder kategori saat refactoring setelah dependensinya dipetakan. Jangan mempertahankan struktur hanya demi kompatibilitas lama. Field tahun hanya dipertahankan jika benar-benar dibutuhkan fitur aktif.

## 4. Konsep CMS

- **Halaman:** wadah konten yang diterbitkan pada URL publik.
- **Blok:** satu unit konten/komponen dalam alur halaman.
- **Blok dasar:** Teks Kaya dan gambar inline.
- **Objek khusus:** CTA, Datatable, Grafik, Statistik, Kalender, Album Foto, dan Embed Internal.
- **Instance Objek:** konfigurasi/data dari suatu jenis objek.
- **Library Objek:** kumpulan instance yang dapat dipakai ulang.
- **Media Library:** aset lokal yang dapat dipilih dan disisipkan.
- **Renderer:** komponen frontend yang menampilkan blok/objek.

Kontrak model data final: `halaman_blok` adalah satu-satunya sumber kebenaran susunan konten dan Objek pada halaman dinamis; `halaman_blok_media` mencatat media inline; Teks Kaya adalah blok native milik halaman; blok Objek hanya mereferensikan instance Library. `halaman_objek` dan seluruh mekanisme paralelnya adalah legacy dan harus dihapus setelah mapping data yang diperlukan selesai. Tabel itu tidak boleh menjadi jalur editor, penyimpanan, atau renderer aktif.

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

Kontrak penyimpanan dan relasi ditetapkan pada bagian 4 Master ini dan desain data turunannya. Plan hanya merinci urutan implementasi, bukan menunda keputusan arsitektur.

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

## 11. Teknologi, schema, dan aturan database

Stack aplikasi mengikuti repository yang diverifikasi: CodeIgniter 4, PHP 8.2 sebagai baseline lokal, MariaDB 10.4/MySQL 5.7 untuk kompatibilitas, Shield untuk autentikasi, Settings untuk konfigurasi, Bootstrap/Sneat untuk admin, dan PHPUnit dengan database tes terpisah.

`database/schema.sql` adalah sumber kebenaran schema aplikasi untuk instalasi baru. Schema Shield/Settings berasal dari migrasi resmi paket dan disimpan pada artefak vendor proyek. Tidak ada migration CI4 buatan sendiri; perubahan schema memakai schema kanonik dan patch SQL bernomor. Patch yang sudah diterapkan pada lingkungan bersama tidak boleh diedit. Seeder wajib idempoten.

Schema target harus mencerminkan arsitektur Master ini: tidak ada relasi aktif `halaman_objek`, tidak ada ketergantungan runtime `jenis_konten`, dan tidak ada taxonomy kategori PPID lama. Tabel/kolom/model/route/controller/view/seeder yang hanya melayani arsitektur lama harus dihapus, bukan dibiarkan sebagai jalur alternatif. Pertahankan tabel hanya jika ada fungsi aktif yang dinyatakan dalam Master.

Database harus kompatibel MySQL 5.7 dan MariaDB 10.4: InnoDB, utf8mb4, LONGTEXT untuk payload JSON, FK/index bernama eksplisit, tanpa fitur khusus satu engine. Query aplikasi menggunakan Query Builder/binding. PHPUnit hanya menggunakan database tes terpisah (misalnya `ppid_test`), tidak pernah database aplikasi.

Setiap reset/rebuild wajib memiliki backup yang dapat dibaca; verifikasi host dan nama database; inventaris akun/config yang dilindungi; schema target; skrip reset/import yang dapat ditinjau; seed registry dan admin; tes import, FK, seeder idempotensi, serta alur aplikasi; dan prosedur restore. Jangan mengklaim berhasil sebelum hasil perintah/tes tersedia.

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

## 15. Input eksternal yang benar-benar menunggu pemilik proyek

Hanya informasi yang berada di luar kendali implementer yang diminta saat fitur terkait dikerjakan: folder Drive tepercaya dan izin publikasi foto; origin/subdomain/path yang boleh di-embed; kredensial serta endpoint WordPress/SAPA melalui kanal aman; naskah, identitas, angka resmi beserta sumbernya, foto, tautan, dan materi final website; serta informasi hosting saat persiapan deployment. Kekosongan data tersebut tidak boleh menunda refactoring fondasi, schema, Page Editor, Library, renderer, atau penghapusan struktur legacy.

## Riwayat versi

### v3.1 — 19 Desember 2026
Penggantian menyeluruh Master v3.0. Menetapkan satu sumber normatif; mengunci `halaman_blok` sebagai satu-satunya mekanisme penempatan; menghapus `halaman_objek` dan registry `jenis_konten` sebagai arsitektur aktif; menghapus klasifikasi kategori PPID lama; memberi mandat refactoring/rebuild database terkontrol; dan mewajibkan implementasi nyata tanpa pertanyaan berulang atas keputusan yang sudah ditetapkan.

### v3.0 — 18 Desember 2026 (arsip historis)
Versi pendahulu yang digantikan oleh v3.1.
