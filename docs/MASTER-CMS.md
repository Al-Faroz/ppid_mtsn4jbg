

### Pemilih gambar Social Preview
Pengaturan `seo_og_default` wajib menyediakan pemilih visual Media Library beserta pratinjau agar admin tidak perlu mengetahui ID media. Format internal `/media/ID` tetap dipertahankan dan divalidasi terhadap media lokal aktif bertipe gambar.
# MASTER DOKUMEN CMS PPID MTsN 4 Jombang
## Spesifikasi Sistem v3.7 — 21 Desember 2026

> **DOKUMEN NORMATIF TUNGGAL.** Dokumen ini menggantikan menyeluruh spesifikasi CMS sebelumnya. Dokumen v2.4/v3.0/v3.4, keputusan rapat, catatan status, dan rancangan teknis lama hanya bahan rekonsiliasi historis. Ketentuan lama yang tidak disalin secara eksplisit ke dokumen ini tidak berlaku sebagai requirement aktif.

## Invarian konsistensi transaksi dan referensi

1. Penyimpanan satu grup Settings (termasuk beberapa key sekaligus) dan pencatatan Audit Log wajib berada dalam satu transaksi database. Gunakan operasi bulk `setMany()`; kegagalan satu key atau Audit Log harus membatalkan seluruh grup.
2. Penghapusan atau penurunan peran Super Admin aktif wajib mengunci roster Super Admin aktif di dalam transaksi (`SELECT ... FOR UPDATE`) sebelum memutuskan apakah akun tersebut merupakan Super Admin terakhir. Pemeriksaan di luar transaksi tidak cukup untuk mencegah dua permintaan bersamaan.
3. Pemasangan referensi Objek ke Halaman dan penghapusan Objek wajib mengunci baris induk Objek yang sama dalam transaksi. Pemeriksaan jumlah referensi dilakukan setelah lock diperoleh; blok nonaktif/terhapus dan item konten yang masih tersimpan tetap dihitung sebagai referensi.
4. Setiap perubahan yang memiliki efek samping pada lebih dari satu tabel wajib menyertakan Audit Log dalam transaksi yang sama bila operasi tersebut diaudit. Kegagalan audit membatalkan mutasi data.
5. Renderer Objek wajib menerima konteks Halaman (termasuk rezim Landing Page/dinamis) agar perilaku judul dan presentasi sesuai konteks. Tautan item Datatable hanya boleh berupa path internal atau URL HTTPS; validasi harus dilakukan saat penyimpanan dan kembali saat render.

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
7. Konten dummy/simulasi tidak digunakan sebagai konten aplikasi. Pengujian memakai fixture terisolasi pada database tes, bukan konten seed yang dapat terbit.
8. Tidak boleh mengarang data resmi, angka statistik, nama pejabat, dasar hukum, atau informasi kelembagaan.
9. Pengerjaan linier; tahap berikutnya menunggu acceptance tahap sebelumnya.
10. Kode dan database lama adalah objek audit, bukan sumber penentu kebutuhan baru.

## 2. Pembagian pekerjaan

### 2.1 Pekerjaan CMS
Termasuk autentikasi/role, dashboard, Page Editor, Library Objek, media, integrasi, navigasi, template frontend, Landing Page, preview, publikasi, pencarian, SEO, keamanan, dan pengujian.

### 2.2 Rancangan isi website dan dokumen data
Pemilik proyek telah memberikan struktur menu, submenu, inventaris halaman, bentuk konten, dan keterangan kebutuhan website. Struktur tersebut dicatat dalam dokumen turunan normatif [DATA-MENU-HALAMAN-SEED.md](DATA-MENU-HALAMAN-SEED.md).

Dokumen data tersebut menjadi acuan aktif untuk navigasi, halaman default, slug, dan struktur halaman. Seeder hanya menyiapkan kerangka halaman kosong serta integrasi yang membaca sumber nyata; tidak membuat contoh naskah, angka, berita, agenda, prestasi, CTA, atau record konten simulasi.

Master CMS tetap menentukan kemampuan sistem dan arsitektur. AI/implementer tidak boleh mengarang fakta resmi, angka, nama pejabat, dokumen legal, kontak, kredensial, atau isi final yang belum diberikan. Data resmi dan sumber eksternal yang belum tersedia dilengkapi pada fase pengisian website. Dokumen menu/halaman lama yang tidak secara eksplisit diadopsi dalam dokumen data baru tetap merupakan arsip historis.

## 3. Dua fase besar

### Fase 1 — Membangun fondasi CMS
Fokus pada kemampuan sistem. Gunakan fixture sintetis hanya di database tes yang terisolasi; jangan memasukkan konten simulasi ke database aplikasi atau seed yang berpotensi dipublikasikan.

Fase 1 **termasuk pembangunan template Landing Page**. Landing Page diuji dengan empty state dan fixture pada database tes terisolasi, bukan konten dummy di database aplikasi. Ketika membutuhkan data nyata, AI meminta data tersebut kepada pemilik proyek. AI tidak boleh mengarangnya.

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
Mengacu pada pola WordPress Gutenberg, tidak harus menyalin seluruh fitur WordPress. Minimal: canvas halaman, inserter/pemilih blok, toolbar sesuai blok terpilih, panel pengaturan blok, pengaturan halaman, susun ulang blok, preview, simpan draft, dan publish sesuai hak akses. Alur normal tidak meminta operator menulis JSON, HTML mentah, atau JavaScript.

Page Editor menyediakan dua jalur pemasangan Objek: memilih instance aktif dari Library melalui modal pencarian, atau membuat instance baru langsung dari konteks halaman. Pembuatan dari konteks halaman harus sekaligus memasang instance sebagai blok pada halaman tujuan dalam satu transaksi; instance tetap tersimpan di Library dan reusable. Pembuatan dari menu Library tanpa konteks halaman hanya membuat instance reusable dan tidak otomatis memasang ke halaman.

Modal pemilih Library harus mendukung pencarian nama/jenis, pemilihan satu instance, empty state, pembatalan, dan konfirmasi penambahan. Jenis Objek nonaktif tidak ditawarkan. Jenis `embed_html` termasuk jenis yang dapat dipilih jika registry, instance, dan status aktif memenuhi syarat. Menghapus blok dari halaman tidak menghapus instance Library.

### 5.2 Teks Kaya otomatis
Setiap halaman dinamis baru langsung memiliki area/editor Teks Kaya. Operator tidak harus membuat instance Objek Teks Kaya dari Library agar dapat mulai menulis.

Teks Kaya adalah editor konten native per halaman, bukan instance Objek Library. Konten disimpan pada blok `halaman_blok` jenis `teks_kaya`; media inline direlasikan melalui `halaman_blok_media`. Setiap perubahan harus mempertahankan referensi media, sanitasi server-side, dan kompatibilitas konten lama.

**Kondisi implementasi yang telah ada (baseline):** paragraf, Bold, Italic, Underline, H2/H3, bullet list, numbered list, blockquote, alignment kiri/tengah/kanan/justify, separator, hyperlink, paste teks polos, Media Library inline, upload gambar dari editor, alt text, caption, lebar/alignment gambar, text wrap/shape class, pencatatan referensi media, serta sanitasi HTML melalui HTMLPurifier. Ini adalah inventaris kondisi kode yang harus tetap berfungsi; bukan batas akhir produk.

Target pengembangan Teks Kaya V2 ditetapkan pada §5.6. Toolbar tidak boleh menampilkan kemampuan yang tidak dapat disimpan, dibuka ulang, disanitasi, dan dirender konsisten.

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
| Embed HTML | Menampilkan satu berkas HTML terisolasi melalui iframe sandbox dengan kebijakan keamanan dan batas ukuran sesuai §6.8 |

Teks Kaya dan gambar inline adalah kemampuan dasar editor, bukan objek khusus yang wajib dibuat lewat Library.

### 5.5 Library dan reuse
Operator dapat membuat instance baru dari editor atau memilih instance yang sudah ada. Pemakaian instance sama dilakukan melalui referensi. Tampilkan jenis, nama, status, dan jumlah halaman pemakai. Sebelum mengubah instance reusable, tampilkan dampak ke seluruh halaman pemakai dan minta konfirmasi. Melepas blok dari halaman tidak sama dengan menghapus instance dari Library. Instance yang masih dipakai tidak boleh terhapus diam-diam. Form tiap jenis harus terstruktur dan divalidasi.

Kontrak penyimpanan dan relasi ditetapkan pada bagian 4 Master ini dan desain data turunannya. Plan hanya merinci urutan implementasi, bukan menunda keputusan arsitektur.

### 5.6 Target Teks Kaya V2 — Gutenberg-inspired
Teks Kaya V2 meningkatkan editor dasar menjadi pengalaman menulis profesional. Target dibagi bertahap; implementasi wajib menjaga konten lama dan tidak boleh mengaktifkan kontrol sebelum seluruh jalur simpan → buka ulang → preview → render publik lulus.

**A. Pemformatan teks**
- Heading H1–H6, paragraf, blockquote, bold, italic, underline, strikethrough.
- Subscript, superscript, inline code, tautan, pengaturan tautan internal/eksternal.
- Warna teks dan highlight dari palet terkurasi; ukuran teks dan pilihan tipografi dibatasi pada token desain situs.
- Alignment paragraf, indentasi/outdentasi, bullet list, numbered list, dan daftar bertingkat.
- Undo/redo untuk operasi editor, dengan perilaku yang tidak menghapus perubahan tersimpan tanpa konfirmasi.

**B. Media dan konten terstruktur**
- Gambar tunggal dengan Media Library, upload, alt text, caption, ukuran, alignment, dan text wrap.
- Galeri gambar berbasis Media Library; tabel visual dengan tambah/hapus baris dan kolom, header, caption, serta responsif.
- Video/audio hanya melalui sumber dan format yang disetujui; jangan menerima embed bebas atau URL arbitrer.
- Link/button, separator, spacer, dan elemen konten sederhana yang memiliki renderer publik teruji.

**C. Layout**
- Group/container dan kolom 2/3/4 dengan aturan responsive yang terdefinisi.
- Accordion/details bila dibutuhkan, dengan aksesibilitas keyboard dan semantik yang benar.
- Pengaturan blok disajikan melalui panel yang kontekstual; tidak memaksa operator mengisi HTML/CSS/JS.

**D. Interaksi dan alur kerja**
- Toolbar kontekstual, block inserter/pencarian, list view/outline, duplikasi, pemindahan, dan transformasi blok yang didukung.
- Paste rich text harus disanitasi dan dinormalisasi; sumber berbahaya, event handler, script, style berbahaya, iframe bebas, dan atribut tidak diizinkan harus dibuang.
- Drag/drop file hanya boleh menjadi jalur upload Media Library yang tervalidasi; jangan menerima HTML/file drop sebagai bypass sanitizer.
- Autosave hanya boleh diterapkan jika status draft, konflik edit, dan pemulihan kegagalan sudah dirancang. Sebelum itu, gunakan simpan eksplisit dan beri umpan balik status yang jelas.

**E. Kontrak teknis dan keamanan**
1. Audit lebih dahulu apakah editor native saat ini layak dikembangkan atau perlu diganti dengan editor berbasis schema (misalnya Tiptap/ProseMirror atau editor sekelasnya). Pilihan library harus diverifikasi kompatibilitas CodeIgniter, lisensi, bundling lokal, keamanan, ukuran, dan pemeliharaan; jangan memuat library runtime dari CDN secara tidak terkontrol.
2. Definisikan schema/allowlist konten, sanitizer, migrasi konten lama, renderer publik, dan CSS bersama sebelum menambah toolbar. Sanitizer harus mengizinkan hanya elemen/atribut yang diperlukan dan aman; jangan sekadar memperluas allowlist tanpa model ancaman.
3. Konten tersimpan harus stabil lintas browser, responsif, aksesibel, dan tidak bergantung pada inline style yang bertentangan dengan CSP situs.
4. Media wajib berasal dari Media Library lokal dengan referensi database yang dapat diaudit. Penghapusan media yang masih dipakai harus ditolak.
5. Teks Kaya tetap terpisah dari Objek khusus. Grafik, Statistik, Datatable, Kalender, Album Foto, Embed Internal, dan Embed HTML tetap dikelola sebagai instance Objek/Library.

**F. Tahapan implementasi dan acceptance**
- Tahap 1: audit baseline, pilih/validasi fondasi editor, schema konten, toolbar lengkap, paste sanitasi, undo/redo, dan uji backward compatibility.
- Tahap 2: tabel, galeri, daftar bertingkat, kontrol media dan caption.
- Tahap 3: group, columns, spacer, accordion, dan block settings.
- Tahap 4: list view, duplikasi/transformasi, drag/drop terkontrol, serta peningkatan workflow.
- Acceptance setiap tahap: unit/feature tests untuk sanitizer dan persistensi; fixture lama tetap utuh; tes simpan-buka ulang-preview-publik; tes keamanan XSS/URL; keyboard/accessibility; screenshot desktop/tablet/mobile; dan CI pada MySQL 5.7 serta MariaDB 10.4. Jangan menyatakan selesai hanya karena toolbar terlihat.

## 6. Spesifikasi objek khusus

### 6.1 Button CTA
Field: label, tujuan (URL/rute internal yang diizinkan), gaya visual terkurasi, opsi tab baru, dan teks aksesibilitas. Validasi URL; tolak `javascript:`, `data:`, `vbscript:`, dan skema berbahaya. Link tab baru menggunakan `noopener noreferrer`.

### 6.2 Datatable
Menampilkan data dalam tabel; mendukung judul/pengantar, kolom, urutan, pencarian/filter/paginasi sesuai kebutuhan. Data baris dikelola melalui form terstruktur. Untuk Datatable dokumen, seluruh berkas dokumen bersumber dari Google Drive; website hanya menyimpan metadata baris dan URL/ID referensi Drive pada kolom tautan, tidak mengunggah, menyalin, atau menyimpan berkas dokumen di Media Library maupun penyimpanan lokal website. Form menyediakan input tautan Google Drive dan validasi URL/ID; renderer membuka dokumen Drive dengan tautan aman. Profil dokumen tidak menggunakan `file_id` Media Library. Datatable non-dokumen tetap dapat memakai kolom dan aturan masing-masing. Tampilan mobile tetap dapat digunakan.

### 6.3 Grafik
Data diinput melalui form terstruktur, bukan JSON mentah. Jenis minimal batang, garis, pie; field judul, label, nilai, legenda, palet. Validasi konsistensi label/nilai. Grafik halaman manual kecuali sumber lain disetujui; jangan otomatis mengambil data SAPA.

### 6.4 Statistik
Komponen angka utama/number card dengan label, nilai, satuan/keterangan, dan gaya warna terkurasi. Nilai hanya berasal dari sumber nyata yang dapat diverifikasi; bila tidak tersedia, tampilkan empty state.

### 6.5 Kalender
Agenda dengan judul, tanggal mulai/selesai, deskripsi, dan lokasi bila diperlukan. Desktop dapat memakai kalender; mobile menyediakan daftar kronologis.

### 6.6 Album Foto Google Drive
Tujuan: menampilkan dokumentasi foto dari folder Google Drive internal madrasah yang ditetapkan sebagai sumber tepercaya.
1. Super Admin dan Operator dapat menambah, mengubah, dan mengelola daftar folder Google Drive tepercaya melalui pengaturan khusus sumber Drive.
2. Kedua peran dapat memilih sumber yang terdaftar ketika membuat atau mengubah Objek Album Foto, serta menjalankan sinkronisasi manual.
3. Setiap sumber disimpan dengan kode unik, label, dan folder ID yang tervalidasi. Penghapusan atau pengalihan folder yang masih direferensikan oleh Objek aktif maupun terhapus ditolak.
4. Foto dalam folder sumber yang memiliki izin berbagi publik `anyone: reader` otomatis memenuhi syarat tampil setelah sinkronisasi. Tidak ada persetujuan foto satu per satu atau persetujuan berlapis dari Admin.
5. Foto dan metadata disinkronkan melalui integrasi Google Drive yang aman; penambahan, perubahan, penghapusan, pemindahan, atau pencabutan izin publik tercermin setelah sinkronisasi.
6. Album menampilkan grid/gallery dan tampilan foto besar (lightbox/detail).
7. Simpan identitas file Drive dan metadata agar tidak mengunduh ulang seluruh foto tanpa kebutuhan.
8. Jika Drive gagal, gunakan hasil/cache terakhir atau empty/error state yang ramah.
9. Kredensial disimpan sebagai rahasia di luar repository.
10. Embed Internal dan pengaturan integrasi sistem lain tetap mengikuti batas kewenangan Super Admin; hak kelola sumber Drive tidak memperluas hak Operator pada pengaturan sistem lainnya.

Sinkronisasi manual tersedia pada form Album Foto; command `php spark drive:sync-albums` memproses seluruh sumber tepercaya dan dapat dijadwalkan melalui cron/Windows Task Scheduler (panduan `docs/INTEGRASI-GOOGLE-DRIVE.md`). Metode autentikasi dan scope menggunakan Service Account read-only; cache/proxy gambar, sinkronisasi incremental, serta kuota tetap dievaluasi berdasarkan batasan hosting. Kontrak lama yang hanya menerima URL file publik tanpa Drive API tidak memenuhi kebutuhan album.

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

### 6.8 Embed HTML (satu file HTML mandiri)

Tujuan: menampilkan satu dokumen HTML statis yang disediakan madrasah (misalnya bagan organisasi atau tampilan formulir layanan) sebagai bagian halaman publik. Embed HTML adalah jenis Objek tersendiri dan tidak mengubah kontrak Embed Internal.

1. Super Admin dan Operator yang memiliki akses Library Objek dapat mengunggah tepat satu file berekstensi `.html` melalui form Objek. ZIP, arsip, direktori, dan unggahan multi-file tidak diterima.
2. Ukuran file maksimal 5 MB. Simpan file di luar `public/`, misalnya `writable/uploads/html-embeds/{object-id}/{version}.html`. Database hanya menyimpan metadata file: nama versi, ukuran, checksum SHA-256, waktu unggah, dan status.
3. File yang diunggah tetap satu dokumen .html mandiri; CSS/JavaScript inline dan data URI didukung. Untuk kompatibilitas HTML sumber yang menggunakan library umum, stylesheet/script/font dari CDN HTTPS hanya boleh dimuat melalui allowlist host tepercaya yang dikelola kode dan ditinjau keamanannya. URL eksternal arbitrer tidak otomatis diizinkan. Koneksi jaringan langsung dari dokumen (connect-src), form submission, popup, navigasi top-level, object/embed, dan akses parent tetap diblokir. Kebutuhan baca data internal hanya boleh melalui jembatan postMessage terkontrol yang disediakan shell PPID. Aset relatif/file pendamping tidak didukung karena kontrak unggahan tetap satu file.
4. Sajikan dokumen hanya melalui controller publik yang memetakan ID Objek aktif ke file aktif tervalidasi. Jangan expose direktori writable, jangan menerima filesystem path dari request, dan jangan izinkan directory listing. Kirim `Content-Type: text/html`, `X-Content-Type-Options: nosniff`, cache policy, dan CSP pembatas.
5. HTML dirender dalam iframe sandbox dengan `allow-scripts` tanpa `allow-same-origin`, `allow-forms`, `allow-top-navigation`, atau akses parent. Respons dokumen juga menerapkan CSP sandbox. Script inline boleh berjalan dalam batas origin opaque.
6. Koneksi jaringan langsung (connect-src), pengiriman form, navigasi top-level, popup, object/embed, dan akses parent tetap diblokir. Iframe tetap sandbox tanpa allow-same-origin, allow-forms, allow-top-navigation, atau akses DOM parent. Untuk kebutuhan baca data WordPress, shell PPID menyediakan jembatan postMessage yang hanya menerima request dari iframe Embed HTML PPID yang terdaftar, lalu membaca endpoint publik PPID `/api/public/wordpress-news` pada origin sendiri. Endpoint hanya membaca snapshot cache `wp_cache_post`, membatasi pencarian/paginasi, dan tidak menerima URL upstream atau parameter bebas. Jembatan tidak membuka fetch lintas-domain dari iframe; CDN HTTPS hanya dari allowlist terkurasi. Formulir PTSP/Pengaduan tetap hanya tampilan dan tidak dapat mengirim data.
7. File dianggap konten tidak tepercaya. Validasi ekstensi, MIME/isi, ukuran, dan struktur HTML; tolak file server-side/executable. Upload dicatat pada Audit Log dan perubahan metadata harus transaksional. File versi aktif sebelumnya dipertahankan sampai versi baru berhasil diaktifkan.
8. Preview tersedia untuk Operator sebelum publish. Empty state menyatakan file belum diunggah; jangan menampilkan konten contoh/dummy.
9. Backup database saja tidak cukup: backup juga harus mencakup `writable/uploads/html-embeds`. Prosedur restore memverifikasi checksum dan kecocokan metadata.
10. Objek seed yang dipetakan ke Embed HTML: `SEED:2_E:Struktur Organisasi — Embed`, `SEED:4_A:PTSP — Formulir`, dan `SEED:4_B:Pengaduan — Formulir`. Migrasi hanya mengubah tiga instance tersebut; instance Embed Internal lainnya tidak ikut dikonversi.

HTML bebas hanya dapat ditambahkan melalui satu file HTML mandiri sesuai batas sandbox di atas; tidak ada mekanisme ZIP/paket multi-file pada V1.

## 7. Media dan integrasi

### 7.1 Media Library lokal
Menyediakan daftar, pencarian, preview, metadata, alt text, dan penggunaan ulang. Upload divalidasi dari MIME dan isi file, bukan ekstensi saja. Nama file aman; direktori upload tidak boleh mengeksekusi script. Batas ukuran/format/dimensi/optimasi ditetapkan setelah audit.

### 7.2 Google Drive
Pisahkan kebutuhan dokumen PPID dari Album Foto:
- Dokumen (PDF/DOCX/XLSX) dapat memakai mekanisme link/preview sesuai izin dan hasil audit.
- Album Foto memerlukan akses folder dan sinkronisasi metadata/foto.
Jangan menganggap kontrak link dokumen lama memenuhi album. Kredensial Drive tidak boleh masuk Git.

### 7.3 WordPress dan SAPA
Kontrak aktual endpoint, autentikasi, format respons, dan batasan akses harus diverifikasi. Integrasi eksternal tidak boleh merusak website ketika gagal; gunakan cache/empty state. SAPA dapat menjadi sumber dataset metrik. WordPress menjadi sumber dataset artikel dan media. Keduanya bukan jenis Objek presentasi dan tidak boleh ditanam sebagai jalur khusus di controller Landing Page.

### 7.4 Lapisan integrasi, dataset, dan cache
1. **Pemisahan tanggung jawab:** koneksi/API, autentikasi, sinkronisasi, normalisasi, cache, dan status sumber berada pada lapisan Integrasi. Objek Library adalah komponen presentasi yang mengonsumsi data lokal atau dataset integrasi. Koneksi API bukan Objek presentasi.
2. **Dataset reusable:** satu sumber integrasi dapat menghasilkan satu atau lebih dataset yang dapat digunakan oleh beberapa blok/Objek. Kontrak dataset menentukan skema field, tipe data, validasi, pemetaan, dan batas akses. Objek presentasi tidak boleh mengakses endpoint eksternal secara langsung.
3. **SAPA:** adapter mengambil dan memvalidasi metrik, menyimpan snapshot terakhir yang berhasil, waktu sinkronisasi, status, dan log. Dataset metrik agregat SAPA dapat dipilih pada Objek Statistik melalui kode dataset terdaftar; data manual tetap menjadi mode default/fallback. Dataset SAPA dapat dipetakan ke Statistik, Grafik, atau Datatable melalui konfigurasi sumber yang tervalidasi. Objek manual tetap terpisah dan tidak otomatis berubah menjadi data SAPA.
4. **WordPress:** adapter mengambil artikel publik beserta media unggulan yang valid, menormalisasi judul/ringkasan/tautan/tanggal/gambar, lalu menyimpan snapshot. Dataset artikel dapat dipakai pada blok berita/komponen presentasi tanpa controller khusus Landing Page. Dataset `wordpress.berita` dapat dipilih pada Objek Datatable; field yang tersedia mencakup judul, ringkasan, tanggal, dan tautan artikel HTTPS Matsafour. Datatable lokal menyimpan tautan item pada kolom `item_konten.tautan`; nilai hanya boleh berupa path internal atau URL HTTPS dan renderer memvalidasi ulang sebelum membuat `href`. Pilihan gambar pengganti per artikel dikelola Admin/Operator melalui Pengaturan WP dari Media Library; `wp_cache_post.gambar_path_lokal` menyimpan referensi `/media/{id}` aktif (bukan path fisik/URL `uploads`). Pilihan lokal mengungguli gambar unggulan WordPress dan harus tetap dipertahankan saat sinkronisasi. File Media Library yang masih direferensikan artikel tidak boleh dihapus. Validasi referensi, perubahan cache, dan Audit Log dilakukan secara transaksional; sinkronisasi dan perubahan editorial harus terserialisasi pada baris artikel.
5. **Google Drive:** adapter menyinkronkan identitas file dan metadata folder/foto yang diizinkan. Cache/proxy media mengikuti strategi keamanan, hak publikasi, kuota, dan batasan hosting.
6. **Cache:** cache berada pada batas sumber/dataset eksternal, bukan pada semua jenis Objek. Setiap dataset menetapkan TTL/masa berlaku, last-success, last-attempt, status, invalidasi, dan kebijakan stale-if-error. Kegagalan sinkronisasi mempertahankan snapshot sukses terakhir dan dicatat; tampilan harus menandai atau menangani data kedaluwarsa secara tepat.
7. **Objek lokal:** CTA, Grafik manual, Statistik manual, Datatable lokal, dan Kalender lokal tidak membutuhkan cache integrasi secara default. Cache performa hanya ditambahkan setelah ada bukti beban/biaya query dan harus memiliki invalidasi.
8. **Embed Internal:** bukan dataset API dan bukan cache HTML. Browser memuat iframe dari origin allowlist; CMS menyimpan konfigurasi sumber/path/atribut aman serta fallback. Cache HTML iframe tidak menjadi tanggung jawab CMS.
9. **Penyegaran otomatis cache (WordPress dan SAPA):** request publik dan refresh browser selalu membaca snapshot lokal; jangan melakukan HTTP request ke WordPress/SAPA secara sinkron dari controller, renderer, atau view publik. Sinkronisasi latar belakang dijalankan oleh Windows Task Scheduler/cron setiap 5 menit. Interval scheduler bukan interval pemanggilan API: command memeriksa TTL lebih dahulu dan hanya mengambil sumber ketika snapshot sudah kedaluwarsa. TTL bawaan WordPress 900 detik (15 menit), SAPA 1.800 detik (30 menit). SAPA hanya disinkronkan otomatis jika `sapa_jadwal_aktif` diaktifkan. TTL 0 berarti mencoba setiap pemanggilan scheduler dan tidak direkomendasikan untuk produksi. Setiap sumber memiliki lock sendiri agar tidak ada sinkronisasi bersamaan; jika proses masih berjalan, pemanggilan berikutnya dilewati dan scheduler mencoba lagi pada putaran berikutnya.
10. **Stale-if-error dan kesegaran data:** snapshot sukses terakhir tetap disajikan ketika sumber gagal, disertai status/waktu pembaruan yang akurat. Kegagalan tidak boleh menghapus cache atau memperpanjang waktu sukses terakhir. Batas kesegaran normal adalah TTL ditambah jeda scheduler (maksimal sekitar 5 menit, di luar durasi proses dan gangguan layanan). Jika scheduler belum dipasang/berjalan, data tidak otomatis diperbarui meskipun pengunjung merefresh halaman; dokumentasi deployment wajib menjelaskan pemasangannya.
11. **Kegagalan sumber:** website publik tidak boleh menunggu endpoint eksternal pada setiap request halaman. Rendering membaca snapshot/cache lokal; sinkronisasi berjalan melalui aksi terkontrol atau scheduler yang tersedia. Jika belum ada snapshot, tampilkan empty state yang aman.
12. **Keamanan:** rahasia koneksi tidak disimpan pada konfigurasi objek atau data halaman. Endpoint, redirect, host, skema, timeout, ukuran respons, dan format payload divalidasi oleh adapter. Kredensial tidak masuk Git atau log.
13. **Keputusan schema:** implementer memilih tabel generik atau tabel adapter khusus berdasarkan audit kebutuhan dan integritas data. Hindari duplikasi metadata/cache, tetapi jangan memaksakan satu tabel generik yang membuat payload dan query tidak tervalidasi. Keputusan harus konsisten dengan schema kanonik, dump, dan test.

## 8. Landing Page
Landing Page adalah halaman khusus secara fungsi/URL, bukan aplikasi mini dengan penyimpanan konten, slot, controller, atau renderer yang terpisah. Landing Page menggunakan model halaman, Page Editor, `halaman_blok`, Library Objek, preview, publikasi, dan renderer yang sama dengan halaman lain. Perbedaan tampilan ditangani melalui template/varian presentasi yang terkurasi, bukan jalur penyimpanan konten kedua.

### 8.1 Acuan desain yang disepakati
Landing Page menggabungkan acuan komposisi, identitas madrasah, dan pola interaksi dari sumber yang diberikan pemilik proyek:
1. **Opsi B — Hero split + panel statistik** (arsip `Opsi B — Hero split + panel statistik-html.zip`) menjadi acuan utama komposisi/layout.
2. **mtsn4jombang-portal** (arsip `mtsn4jombang-portal.rar`) menjadi acuan bahasa visual/identitas: hijau tua dan emerald, aksen emas secukupnya, logo resmi, ikon outline, tipografi modern, kartu dengan radius moderat, bayangan halus, dan karakter institusional yang bersih serta ramah.
3. **Website BPJS Ketenagakerjaan karya Vodjo** (source HTML yang diberikan pemilik proyek) menjadi referensi implementasi pola portal: navigasi global yang ringkas, hero/banner lebar dengan konten responsif, akses layanan cepat berbentuk action card, kelompok informasi dalam kartu, dan carousel konten yang terkontrol. Gunakan pola dan hierarki interaksinya, bukan identitas, warna merek, logo, teks, foto, maupun data BPJS.
4. **Vodjo Works dan aset wave hero Vodjo** menjadi referensi pendukung untuk transisi visual hero bergelombang, komposisi editorial, ritme ruang, dan pemisahan section. Website PPID Kemendagri yang ditautkan pada halaman Works tidak menjadi sumber inspeksi langsung ketika situsnya tidak dapat diakses; jangan mengarang detail tampilannya.
5. Layout Opsi B tetap menjadi kerangka utama; pola portal BPJS/Vodjo hanya memperkaya navigasi, akses cepat, kartu, dan transisi section. Visual portal lama diterapkan konsisten. Jangan menyalin pola orbit/lingkaran portal lama atau menjadikan website publik menyerupai dashboard admin.
6. Detail warna, tipografi, ukuran, jarak, border, radius, dan shadow direalisasikan melalui sistem token/CSS aplikasi, bukan dengan menyalin markup ekspor mentah.

### 8.2 Komposisi Hero split
1. Hero memiliki dua kolom pada desktop: kolom kiri untuk pesan dan aksi; kolom kanan untuk panel **Statistik Layanan Publik** yang bersumber dari dataset SAPA.
2. Panel SAPA tetap statis saat konten hero berganti. Statistik hanya memakai snapshot sumber SAPA yang nyata beserta metadata sinkronisasi; bila snapshot tidak tersedia, tampilkan empty state tanpa angka contoh.
3. **Background hero adalah satu gambar tetap** untuk seluruh slide. Gambar dipilih/diubah melalui Media Library dan pengaturan Landing Page, tidak di-hardcode.
4. Hero memakai content slider, bukan image slider. Pergantian slide hanya mengganti satu paket konten: pesan (judul dan deskripsi), tombol **Portal Utama**, dan tombol **Manajemen**. Background, panel SAPA, dan elemen identitas tidak ikut bergeser.
5. Setiap slide dapat dikelola di backend: urutan, aktif/nonaktif, judul, deskripsi, label/URL Portal Utama, label/URL Manajemen, dan status tampil. Admin/Operator mengelola konten sesuai kewenangan CMS; tidak perlu approval berlapis.
6. Slider menyediakan navigasi manual dan indikator posisi. Autoplay dapat dinonaktifkan/dihentikan saat interaksi, menghormati `prefers-reduced-motion`, dan tidak boleh menyebabkan layout shift. Durasi awal 6–7 detik adalah default teknis yang dapat disetel; aksesibilitas dan kenyamanan lebih utama.
7. Pada layar kecil hero berubah menjadi satu kolom dengan urutan pesan/aksi lalu panel statistik; tombol tetap mudah disentuh dan teks tidak tertutup gambar. Gambar memakai overlay/kontras yang cukup agar teks terbaca.
8. Background tunggal tidak diganti otomatis. Jika gambar gagal dimuat, gunakan fallback warna/gradient identitas.

### 8.3 Struktur section default
Urutan default mengikuti `docs/GUIDELINE-LANDING-PAGE-DAN-TEMPLATING.md`:
1. Header dan navigasi global.
2. Hero split (content slider di kiri, panel Statistik Layanan Publik SAPA di kanan).
3. Akses Layanan / quick links.
4. Pengumuman dan informasi terbaru.
5. Program Madrasah.
6. Kabar dan Berita (dataset WordPress/Matsafour).
7. Statistik Madrasah (terpisah dari statistik SAPA).
8. Galeri dan dokumentasi.
9. Kontak dan footer.

Dashboard harus memungkinkan pengelola mengatur section yang didukung, urutan, status tampil, dan kontennya. Section tanpa konten valid dapat disembunyikan atau menampilkan empty state sesuai desain; jangan menampilkan kartu kosong. Jangan membuat section Statistik SAPA kedua di bawah hero.

### 8.4 Portal dan tombol layanan dari portal lama
Seluruh tombol/tautan yang tersedia pada website `mtsn4jombang-portal` wajib tetap dapat ditemukan dan digunakan pada Landing Page baru. Inventaris yang terbaca dari `index.html` arsip:

| Kelompok | Tombol/tautan | URL arsip |
|---|---|---|
| Portal Utama | MATSAFOUR | `https://matsafour.mtsn4jombang.sch.id/` |
| Portal Utama | SLA-SKS | `https://sla-sks.mtsn4jombang.sch.id/` |
| Portal Utama | SAPA | `https://sapa.mtsn4jombang.sch.id/` |
| Portal Utama | PENGUMUMAN | `https://pengumuman.mtsn4jombang.sch.id/` |
| Portal Utama | CBT | `https://cbt.mtsn4jombang.sch.id/` |
| Manajemen | SISFOUR | `https://sisfour.mtsn4jombang.sch.id/` |
| Manajemen | PROGURU | `https://proguru.mtsn4jombang.sch.id/` |
| Manajemen | SARPRAS | `https://sarpras.mtsn4jombang.sch.id/` |
| Manajemen | KANTIN | `https://kantin.mtsn4jombang.sch.id/` |
| Manajemen | RDM | `https://rdm.mtsn4jombang.sch.id/` |
| Manajemen | KMP-RDM | `https://kmp-rdm.mtsn4jombang.sch.id/` |

Tombol pergantian tampilan **Manajemen** pada portal lama juga harus dipertahankan sebagai akses ke kelompok layanan Manajemen. Tempatkan semua 11 tujuan dalam kelompok **Portal Layanan Digital Madrasah** yang dapat dikelola melalui CMS; CTA Portal Utama dan Manajemen juga tersedia pada setiap slide Hero sesuai konfigurasi. Label, URL, ikon, urutan, dan status tampil tidak boleh hardcode. URL di atas berasal dari arsip; tetap lakukan verifikasi konektivitas sebelum publikasi. Jangan menebak atau mengganti URL tanpa konfirmasi. Jika ada tujuan yang belum aktif, tampilkan status belum tersedia atau URL dummy yang jelas ditandai hanya pada lingkungan pengembangan.
 
### 8.5 Pengelolaan konten dan data
1. Konfigurasi presentasi Hero disimpan melalui CodeIgniter Settings pada namespace `Ppid`, bukan tabel konten baru: `landing_hero_background` menyimpan path Media Library; `landing_hero_slides` menyimpan array terstruktur judul, deskripsi, label/URL Portal Utama, dan label/URL Manajemen; `landing_hero_autoplay` menyimpan interval atau 0 untuk nonaktif.
2. Pengaturan Hero memiliki editor terstruktur di Dashboard yang dapat digunakan Super Admin dan Operator. URL eksternal wajib HTTPS; background harus menunjuk file gambar lokal yang aktif di Media Library. Maksimal delapan slide.
3. Konfigurasi presentasi ini tidak menjadi mekanisme penempatan konten: seluruh section di bawah Hero tetap memakai `halaman_blok` dan Library Objek yang sama.
4. Tidak ada judul, deskripsi, tombol, URL, foto, logo, urutan section, statistik manual, kartu berita, kontak, sosial media, maupun isi footer yang boleh dikunci sebagai konten hardcode di view/controller.
5. Konten section disimpan melalui halaman/blok, instance Library, Media Library, pengaturan tampilan yang terstruktur, atau dataset integrasi yang sudah ditetapkan. `halaman_blok` tetap satu-satunya mekanisme penempatan konten dan objek pada halaman.
6. Data yang belum tersedia tidak boleh diganti dummy. Halaman dan Objek mockup tidak dirender publik; teks seed placeholder disembunyikan. Gunakan empty state. Fixture sintetis hanya boleh dibuat pada database tes yang terisolasi.
7. Semua link eksternal divalidasi; gambar memiliki alt text; statistik menampilkan sumber dan tanggal; integrasi gagal memakai cache/empty/error state yang ramah.

### 8.6 Responsive dan acceptance Landing Page
- Desktop: dua kolom hero; statistik berada di kanan dan tidak ikut slider.
- Tablet/mobile: satu kolom; urutan baca logis; tidak ada overflow horizontal.
- Tombol memiliki target sentuh minimal 44px; navigasi keyboard dan fokus terlihat.
- Slider dapat digunakan manual, berhenti saat interaksi, dan tidak memaksa animasi bagi pengguna yang meminta reduced motion.
- Seluruh tombol portal lama tetap tersedia dan URL-nya tervalidasi.
- Background hero tetap sama pada seluruh slide; hanya pesan dan dua tombol yang berubah.
- Operator dapat mengubah seluruh konten dinamis, gambar, link, urutan dan visibilitas melalui backend tanpa mengubah kode.
- Uji empty state, gambar gagal, dataset SAPA kosong/gagal, viewport ponsel, keyboard, serta role Admin dan Operator.

Landing Page dibangun pada Fase 1 dan diuji menggunakan empty state serta fixture terisolasi pada database tes. Konten simulasi tidak boleh dibuat atau ditampilkan di database aplikasi. Data nyata yang belum tersedia tidak menghambat template dan CMS: tampilkan empty state dan minta data/kredensial hanya ketika benar-benar dibutuhkan untuk integrasi atau publikasi.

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

Pemeliharaan isi database aktif memakai patch data SQL bernomor dan runner khusus yang memverifikasi target database, membuat backup penuh sebelum perubahan, serta memverifikasi hasil. Runner data tidak boleh memanggil seeder umum atau reset database. Pembersihan hanya boleh menghapus objek placeholder yang telah diidentifikasi secara spesifik; jangan menghapus semua `is_mockup=1` secara membabi buta karena tombol CTA yang berfungsi dapat memiliki flag legacy yang salah. Referensi halaman dan item konten wajib diperiksa; objek yang dipakai dan konten nyata dipertahankan. Import massal harus idempoten, mempertahankan record nyata yang sudah ada, dan tidak mengubah akun, autentikasi, Settings, media, atau integrasi nyata.

Schema target harus mencerminkan arsitektur Master ini: tidak ada relasi aktif `halaman_objek`, tidak ada ketergantungan runtime `jenis_konten`, dan tidak ada taxonomy kategori PPID lama. Tabel/kolom/model/route/controller/view/seeder yang hanya melayani arsitektur lama harus dihapus, bukan dibiarkan sebagai jalur alternatif. Pertahankan tabel hanya jika ada fungsi aktif yang dinyatakan dalam Master.

Database harus kompatibel MySQL 5.7 dan MariaDB 10.4: InnoDB, utf8mb4, LONGTEXT untuk payload JSON, FK/index bernama eksplisit, tanpa fitur khusus satu engine. Query aplikasi menggunakan Query Builder/binding. PHPUnit hanya menggunakan database tes terpisah (misalnya `ppid_test`), tidak pernah database aplikasi.

Setiap reset/rebuild wajib memiliki backup yang dapat dibaca; verifikasi host dan nama database; inventaris akun/config yang dilindungi; schema target; skrip reset/import yang dapat ditinjau; seed registry dan admin; tes import, FK, seeder idempotensi, serta alur aplikasi; dan prosedur restore. Jangan mengklaim berhasil sebelum hasil perintah/tes tersedia.

## 12. Urutan kerja wajib
1. **Audit dan rekonsiliasi:** baca repository aktual per file, dump SQL terakhir, schema kanonik, patch/fixture, dokumen normatif, dan seluruh test. Inventaris dependensi, perilaku, data, gap, serta dampak refactoring. Audit dilakukan bertahap dan hasilnya langsung menjadi dasar keputusan; tidak boleh menjadi alasan menunda perbaikan yang sudah terbukti.
2. **Master dan desain target:** revisi Master dan schema target berdasarkan bukti audit. Dokumen turunan diselaraskan; tidak boleh ada spesifikasi paralel yang bertentangan.
3. **Implementasi langsung:** pemilik proyek dapat memberi mandat eksplisit untuk memulai refactoring tanpa menunggu persetujuan plan terpisah. Implementer wajib bekerja pada `main` secara terarah, dalam perubahan yang konsisten, dan memperbarui Master/desain saat keputusan teknis final terbukti.
4. **Database:** reset/rebuild boleh dilakukan setelah backup, verifikasi target, inventaris data yang dipertahankan, schema final, skrip eksplisit, seed idempoten, tes, dan prosedur restore tersedia. Jangan menghapus auth/Settings/secret secara tidak sengaja.
5. **Verifikasi:** jalankan PHPUnit, lint, route/config checks, tes schema/FK, seeder idempotensi, dan uji browser/alur sesuai dampak. Catat hasil aktual; jangan mengklaim tes yang belum dijalankan.
6. **Pengiriman:** main-only: AI edit `main` → commit/push → pemilik proyek pull → test → evaluasi/perbaikan. Selesaikan dan terima satu irisan perubahan sebelum melanjutkan perubahan berisiko berikutnya.
7. **Pengisian konten:** setelah fondasi CMS diterima, gunakan rancangan isi pemilik proyek, masukkan melalui CMS, atur navigasi, dan periksa publikasi.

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

## 16. Identitas visual, logo, dan favicon

1. Logo madrasah dan favicon dikelola melalui **Dashboard → Pengaturan → Umum**, bukan path hardcode pada view.
2. Aset dipilih dari Media Library yang aktif; nilai Settings menyimpan referensi internal `/media/{id}`, bukan URL eksternal.
3. Logo yang dipilih digunakan pada header website publik dan identitas sidebar dashboard. Jika belum dipilih, tampilkan monogram nama situs sebagai fallback.
4. Favicon yang dipilih digunakan pada website publik dan dashboard. Untuk jalur Media Library saat ini, format yang didukung adalah PNG; rekomendasi 32×32 atau 48×48 piksel. Jika kosong, gunakan favicon bawaan aplikasi.
5. Pengubahan identitas sistem mengikuti hak akses Pengaturan Umum (Super Admin). Operator tetap dapat mengelola media/konten sesuai haknya, tetapi tidak mengubah identitas sistem.
6. Validasi server wajib memastikan record media aktif, jenis lokal, MIME yang didukung, dan ID valid. Soft delete media yang sedang dipakai sebagai logo/favicon harus dicegah atau ditangani dengan fallback aman.
7. Tidak diperlukan tabel atau kolom baru; konfigurasi menggunakan CodeIgniter Settings dan tabel Media Library yang sudah tersedia.

## Riwayat versi

### v3.4 — 20 Desember 2026
Menetapkan penghentian konten simulasi pada aplikasi: seeder hanya menyiapkan kerangka halaman kosong dan integrasi sumber nyata; halaman/Objek mockup serta Rich Text placeholder tidak dirender publik; fixture sintetis hanya berada di database tes. Halaman seed menjadi halaman operator saat metadata disimpan atau saat diterbitkan.

### v3.3 — 20 Desember 2026
Menetapkan pengelolaan logo madrasah dan favicon melalui Settings/Media Library; mengunci rancangan Landing Page hasil penggabungan mockup Opsi B dan identitas visual portal lama; menetapkan content slider Hero dengan background tetap, panel SAPA statis, dua CTA per slide, inventaris tombol portal lama, pengelolaan penuh melalui backend, dan acceptance responsif.

### v3.2 — 19 Desember 2026
Memisahkan lapisan Integrasi/Dataset dari Objek presentasi; menetapkan cache pada batas sumber eksternal; menghilangkan ketergantungan Landing Page pada slot/controller/renderer khusus; dan memberi mandat implementasi refactoring langsung berdasarkan audit bertahap tanpa gerbang persetujuan plan yang menghambat mandat pemilik proyek.

### v3.1 — 19 Desember 2026 (arsip historis)
Penggantian menyeluruh Master v3.0. Menetapkan satu sumber normatif; mengunci `halaman_blok` sebagai satu-satunya mekanisme penempatan; menghapus `halaman_objek` dan registry `jenis_konten` sebagai arsitektur aktif; menghapus klasifikasi kategori PPID lama; memberi mandat refactoring/rebuild database terkontrol; dan mewajibkan implementasi nyata tanpa pertanyaan berulang atas keputusan yang sudah ditetapkan.

### v3.0 — 18 Desember 2026 (arsip historis)
Versi pendahulu yang digantikan oleh v3.1.


### Penguncian referensi Halaman saat memasang Objek

Pemasangan Objek ke Halaman harus mengunci baris Halaman dengan `SELECT ... FOR UPDATE` di dalam transaksi sebelum mengunci baris Objek. Penghapusan Halaman memperbarui baris induk yang sama di dalam transaksi. Dengan demikian, jika penghapusan Halaman lebih dahulu memperoleh lock, pemasangan Objek akan membaca status terhapus dan dibatalkan; jika pemasangan lebih dahulu, penghapusan menunggu transaksi pemasangan selesai. Tujuannya mencegah blok baru tertaut ke Halaman yang sudah dihapus akibat race condition.


Page Editor wajib mengunci baris induk Halaman dengan `SELECT ... FOR UPDATE` di dalam transaksi sebelum menjalankan aksi apa pun (buat/perbarui/nonaktifkan/hapus/pulihkan/urutkan blok). Penghapusan Halaman memperbarui baris induk yang sama di dalam transaksi. Lock ini mencegah operasi editor yang berjalan bersamaan membuat atau mengubah blok setelah Halaman dinyatakan terhapus.


### Invarian pemulihan Menu, Sub-menu, dan Objek

- Penghapusan Menu menandai Sub-menu yang ikut terhapus dengan `deleted_with_menu=1`; Sub-menu yang sebelumnya dihapus secara mandiri tetap memiliki penanda 0. Pemulihan Menu hanya memulihkan anak yang ditandai sebagai bagian dari penghapusan induk, sehingga kesamaan timestamp tidak menyebabkan Sub-menu mandiri ikut aktif.
- Pemulihan Menu/Sub-menu mengunci baris induk dan Halaman tujuan, serta memvalidasi bahwa tujuan masih aktif dan sesuai rezim. Sub-menu yang tujuan Halamannya belum aktif tetap terhapus dan dilaporkan.
- Mutasi Menu/Sub-menu mengunci referensi induk dan Halaman tujuan dalam transaksi. Penghapusan Halaman ditolak selama masih direferensikan oleh Menu atau Sub-menu, termasuk referensi arsip yang masih dapat dipulihkan.
- Pemulihan Objek mengunci baris Objek, memvalidasi JSON, jenis Objek yang didukung, dan sumber Google Drive/Embed Internal. Objek dari jenis registry yang nonaktif hanya dapat dipulihkan dalam keadaan nonaktif.
- Patch database `007_submenu_restore_ownership.sql` menambahkan penanda secara idempotent; patch dipanggil oleh skrip upgrade. Database lokal tidak otomatis dimigrasikan oleh perubahan kode ini.


Urutan row lock navigasi harus konsisten: Menu induk (termasuk baris Menu yang sedang diubah/dihapus/dipulihkan), Halaman tujuan, lalu Sub-menu. Perubahan Menu wajib mengunci baris Menu sebelum Halaman tujuan; perubahan/penghapusan/pemulihan Sub-menu wajib mengunci Menu induk, Halaman tujuan, lalu baris Sub-menu. Penghapusan Menu mengunci seluruh Halaman tujuan dalam urutan ID sebelum seluruh baris Sub-menu anak. Urutan yang sama wajib dipakai semua jalur mutasi agar tidak membentuk deadlock. Skrip upgrade harus menormalkan path Windows menjadi slash tunggal sebelum menjalankan perintah `source` MySQL.


Catatan kompatibilitas data lama: Sub-menu yang sudah terhapus sebelum kolom `deleted_with_menu` tersedia akan memperoleh nilai default 0. Sistem sengaja tidak menebak kepemilikan cascade berdasarkan kesamaan timestamp karena berisiko memulihkan Sub-menu yang dahulu dihapus mandiri. Setelah Menu lama dipulihkan, Sub-menu lama yang tetap terhapus dapat dipulihkan satu per satu setelah Menu induk dan Halaman tujuannya aktif.


### Konsistensi sumber integrasi dan referensi Objek

- Perubahan allowlist Drive/Embed dan mutasi Objek memakai baris jenis_objek sebagai mutex bersama. Perubahan allowlist mengunci jenis Objek sebelum memeriksa seluruh referensi, termasuk Objek yang diarsipkan.
- Pembuatan dan perubahan Objek mengunci baris jenis Objek sebelum membaca allowlist dan memvalidasi sumber_kode/path. Dengan demikian, perubahan sumber dan perubahan referensi berjalan berurutan, bukan saling mendahului.
- Pemeriksaan dampak perubahan sumber dilakukan di dalam transaksi yang sama dengan penyimpanan Settings dan Audit Log. Jika sumber masih direferensikan dan identitas target berubah/dihapus, transaksi dibatalkan.
- Kunci bersama menggunakan jenis album_foto_drive dan embed_internal; label sumber boleh diubah tanpa mengubah identitas folder/origin/path-prefix.


### Konsistensi sinkronisasi Album Foto Google Drive

- Sinkronisasi manual dan terjadwal menggunakan advisory lock per kode sumber agar dua proses untuk album yang sama tidak menerbitkan snapshot secara tumpang tindih.
- Setelah seluruh pembacaan API selesai, sinkronisasi mengunci baris jenis Objek `album_foto_drive`, membaca ulang allowlist Drive dari tabel Settings, dan memastikan folder ID masih sama sebelum menulis snapshot. Jika sumber dihapus atau dialihkan selama proses API, snapshot ditolak dan snapshot sebelumnya dipertahankan.
- Perubahan allowlist menggunakan lock jenis Objek yang sama; pemulihan Objek juga mengunci jenis sebelum mengunci Objek dan memvalidasi sumber. Ini menyatukan urutan serialisasi konfigurasi, restore, dan publikasi snapshot.
- Advisory lock dilepas pada blok `finally`, termasuk saat API, validasi, atau transaksi gagal.


### Konsistensi status Master Jenis Objek dan pemulihan blok

- `jenis_objek.aktif` menjadi gerbang global: instance dari jenis nonaktif tidak dapat dipasang ke halaman, tidak dirender pada halaman publik, dan tidak dapat diaktifkan kembali melalui form edit.
- Page Editor memulihkan blok Objek dengan urutan lock halaman → jenis Objek → instance Objek → blok. Jenis dan instance harus tetap aktif sampai transaksi pemulihan selesai. Restore blok berjalan dalam transaksi, termasuk saat dipanggil dari transaksi Page Editor yang lebih besar.
- Riwayat sinkronisasi Album Foto kini menyimpan `folder_id`, bukan hanya `source_key`. Panel operator membatasi jumlah foto dan riwayat sinkronisasi pada folder yang saat ini terdaftar. Riwayat lama bermigrasi dengan `folder_id = NULL` karena identitas folder historis tidak dapat dipastikan.
- Patch database `008_drive_sync_log_folder_identity.sql` menambahkan kolom dan indeks secara idempotent dan terdaftar pada skrip upgrade.


### Penyelarasan konfigurasi Jenis Objek dengan renderer

- Datatable kini menyediakan pilihan `tampilan` tabel/kartu. Mode kartu hanya berlaku untuk dataset berita WordPress; mode tabel tetap menjadi bawaan. Konfigurasi registry lama yang tidak dikonsumsi (`mode_aksi`, `sumber`) tidak lagi ditawarkan. `profil_dokumen` tetap dipertahankan karena menjadi aturan lampiran pada modul Item Konten.
- Album Foto menggunakan `kolom` untuk jumlah kolom grid desktop dan `tampilkan_caption` untuk caption. Opsi `cache_menit` dihapus dari editor karena belum ada mekanisme cache per-Objek yang menggunakannya.
- Grafik menggunakan `tinggi` untuk tinggi area visual; Embed Internal menggunakan `tinggi` untuk iframe dan `tampilkan_tautan` untuk menampilkan/menyembunyikan tautan pembuka.
- Setiap opsi editor yang ditampilkan harus memiliki perilaku yang dapat ditelusuri pada renderer; opsi tanpa perilaku tidak boleh dipertahankan hanya sebagai metadata.


### Konsistensi Item Konten dan Media Library

- Modul Item Konten hanya menampilkan/mengelola instance Datatable atau Kalender yang aktif dan memiliki jenis Objek aktif.
- Mutasi Item Konten mengunci jenis Objek → instance Objek → baris Item. Pembuatan, perubahan, dan pemulihan Item yang memakai lampiran juga mengunci baris file yang masih aktif dan berstatus tautan valid.
- Penghapusan Objek dan pembuatan Item kini terserialisasi melalui lock instance Objek; penghapusan tidak dapat lolos di antara validasi dan insert Item.
- Penghapusan Media Library mengunci baris file sebelum memeriksa seluruh referensi. Rich Text mengunci gambar Media Library sebelum menulis junction `halaman_blok_media`; pengaturan logo/favicon mengunci file sebelum Settings disimpan.
- `profil_dokumen` tetap menjadi konfigurasi aktif: `dengan_dokumen` mewajibkan lampiran saat item dipublikasikan, sedangkan `tanpa_dokumen` menolak lampiran.


### Referensi Media Library pada Settings situs

- Media yang dipakai sebagai logo, favicon, background Hero Landing Page, atau gambar Open Graph/SEO tidak dapat dihapus selama masih direferensikan.
- `seo_og_default` menerima URL HTTP(S) atau path Media Library `/media/ID`; renderer mengubah path lokal menjadi URL absolut untuk metadata Open Graph.
- Perubahan Settings yang menambahkan referensi media mengunci baris file dalam transaksi. Penghapusan Media Library mengambil lock baris yang sama sebelum memeriksa Settings dan seluruh tabel referensi.
- Media picker, validasi logo, renderer, dan endpoint media dibatasi pada MIME JPEG, PNG, GIF, dan WebP yang benar-benar dapat disajikan. Favicon dibatasi PNG.


### Status Master Jenis Objek pada seluruh alur editor

- Renderer publik, Item Konten, dan daftar pilihan Objek pada Page Editor hanya menerima jenis Objek aktif. Page Editor tetap menampilkan blok lama yang mereferensikan jenis nonaktif, dengan peringatan bahwa blok tidak tampil di publik sampai jenis diaktifkan kembali.
- Daftar Objek menampilkan status efektif: instance dengan jenis Master nonaktif ditandai Nonaktif meskipun flag instance lama masih bernilai aktif.
- `PageBlockService::listForPage()` menyertakan nama instance dan status jenis untuk penjelasan di editor; filter soft-delete tetap dikualifikasi ke tabel blok setelah join.

### Kebijakan CSP untuk visualisasi Objek

- Seluruh renderer publik tujuh jenis Objek tidak menggunakan atribut inline `style`. Grafik memakai SVG geometry/presentation attributes, Statistik memakai kelas warna dan progress element, dan Album Foto memakai kelas kolom CSS.
- Page Editor memakai kelas CSS untuk pratinjau Media Library; tidak mengubah `element.style` dari JavaScript. Bentuk text-wrap gambar menggunakan kelas CSS.
- Tinggi Grafik diterapkan lewat atribut SVG; tinggi Embed lewat atribut iframe. Opsi tampilan yang dikonfigurasi tetap memiliki efek tanpa melonggarkan CSP.
- Referensi gambar berulang dalam satu Rich Text tetap dicatat sebagai beberapa junction, sementara penguncian file dilakukan sekali per ID unik.


## Koreksi komposisi Landing Page — 20 Desember 2026

Landing Page menggunakan susunan terkurasi, bukan salinan penuh isi halaman lain:
- Hero split dengan panel statistik layanan SAPA.
- Akses cepat/CTA portal lama tetap dipertahankan.
- Pengumuman dan berita terbaru dari sumber yang tersinkron.
- Program Madrasah hanya pengantar ringkas dan satu CTA menuju halaman Program Madrasah setelah halaman tujuan berstatus publish dan bukan mockup; daftar dan uraian program tetap berada di halaman tersebut. Jangan membuat CTA menuju halaman yang masih ditandai mockup karena rute publik akan menolaknya.
- Statistik Madrasah menggunakan objek statistik terverifikasi yang sudah dikelola; tidak memakai angka contoh atau statistik SAPA sebagai pengganti.
- Landing Page menampilkan ringkasan kontak (alamat, telepon, email) langsung dari Pengaturan Umum; field kosong tidak dibuat-buat dan email hanya ditautkan jika formatnya valid. Kanal resmi tetap mengikuti konfigurasi yang tersedia.
- Galeri tidak menjadi section Landing Page; galeri tetap pada halaman khusus.

Flag `is_mockup` pada halaman lama tidak boleh otomatis menghilangkan seluruh halaman/konten operator. Renderer publik menyaring placeholder eksplisit dan objek simulasi, tetapi mempertahankan naskah operator yang nyata. Tidak ada perubahan database atau reset data dalam koreksi ini.

---

## 18. Revisi visual publik dan pengalaman halaman — 21 Desember 2026

**Status: DISEPAKATI PEMILIK PROYEK. Ketentuan bagian ini merupakan revisi normatif Master CMS v3.5 dan mengikat implementasi.** Bagian ini mengoreksi/menambahkan aturan visual yang lebih lama bila berbeda. Arsitektur konten, model data, hak akses, sumber data, dan aturan keamanan pada bagian sebelumnya tetap berlaku.

### 18.1 Referensi visual utama

File `mtsn4jombang-portal.zip` yang diberikan pemilik proyek menjadi referensi visual utama untuk warna, tombol, ikon, efek permukaan, dan karakter interaksi. Adaptasikan ke sistem CMS PPID; jangan menyalin struktur portal statis secara mentah dan jangan membuat identitas visual baru yang menyimpang.

Token warna referensi:
- Deep green: `#042f27`
- Green: `#075d48`
- Emerald: `#10b981`
- Mint: `#a7f3d0`
- Text on dark: `#f4fff9`
- Muted on dark: `#bdd4cc`
- Glass surface: `rgba(5,47,39,.54)`
- Border glass: `rgba(255,255,255,.18)`

Karakter visual: gradasi radial hijau yang terkendali, panel glass/translucent dengan blur, border tipis, soft glow, rounded/pill controls, outline icon konsisten, tipografi sistem/Public Sans bila sudah tersedia secara lokal, dan ruang kosong yang cukup. Pada area terang gunakan turunan tint mint/ivory dari palet yang sama, bukan palet identitas lain. Pastikan kontras WCAG AA; jangan memakai teks mint tipis di permukaan terang.

### 18.2 SAPA dashboard (A)

- Panel/dashboard SAPA menggunakan karakter glassmorphism yang merujuk pada panel kaca portal: permukaan translucent hijau, `backdrop-filter` blur dengan fallback solid/translucent tanpa blur, border halus, highlight tipis, dan shadow lembut.
- Data, agregat, distribusi, daftar layanan, dan ulasan tetap bersumber dari snapshot integrasi SAPA yang valid. Jangan mengubah data atau batas jumlah layanan karena revisi visual.
- Hilangkan dari tampilan publik kalimat “Menampilkan 5 layanan dengan peringkat tertinggi dari 11 layanan.” dan seluruh baris metadata sumber/snapshot/stale seperti “Sumber: SAPA · Snapshot: ... · Data mungkin kedaluwarsa.”
- Penghilangan metadata hanya pada presentasi publik; status, timestamp, dan log sinkronisasi tetap disimpan dan dapat diperiksa di dashboard admin/log integrasi.
- Jangan menyembunyikan peringatan internal dari operator/admin bila diperlukan untuk operasional.

### 18.3 Tombol CTA (B)

- Semua CTA publik memakai sistem tombol yang konsisten dengan referensi: bentuk pill/rounded yang tidak kaku, padding seimbang, bobot tipografi tegas, ikon outline opsional, gradient emerald/green untuk primary, dan permukaan translucent/outline untuk secondary.
- Hover/focus/active memiliki transisi singkat, perubahan elevasi/warna dan focus ring yang jelas; jangan memakai animasi berlebihan.
- Target sentuh minimal 44px, label tetap jelas, kontras memenuhi WCAG AA, tautan eksternal tetap aman (`noopener noreferrer`).
- Terapkan konsisten pada Hero, CTA Object, tombol section, tautan berita, navigasi, dan halaman dinamis tanpa mengubah tujuan/URL atau perilaku tombol yang telah ada.

### 18.4 Section Landing Page (C)

- Setiap section utama adalah region visual mandiri, bukan seluruh konten dibungkus sebagai satu panel/kartu besar.
- Section yang didukung: Portal Layanan Digital Madrasah, Program Unggulan Madrasah, Kabar Terbaru, Statistik Madrasah, SAPA (di panel Hero sesuai komposisi Opsi B), dan Kontak. Urutan yang telah disepakati tetap: Hero; Portal Layanan Digital; Kabar Terbaru; Program Unggulan; Statistik Madrasah; Kontak; Footer. SAPA tetap berada pada kolom panel Hero, tidak dibuat duplikat.
- Masing-masing section boleh memiliki background, tone, atau komposisi berbeda (deep green, emerald gradient, light mint/ivory, atau transparan) selama tetap dalam palet referensi dan menjaga kesinambungan visual.
- Jangan menggandakan Statistik Madrasah, panel SAPA, atau Kontak. Setiap section ditampilkan satu kali melalui sumber blok/setting yang sah.
- Section tanpa konten valid mengikuti empty state/hide rule Master; tidak boleh diisi dummy.

### 18.5 Kerangka halaman publik (D)

- Seluruh halaman publik/dinamis memakai satu shell global yang sama dengan Landing Page: header identitas, navigasi/menu, area konten, dan footer.
- Header, menu, submenu, logo, ukuran/spacing, CTA global, warna, interaksi, dan footer tidak boleh memiliki versi terpisah untuk Landing Page dan halaman internal.
- Perbedaan Landing Page dan halaman dinamis hanya pada komposisi konten di area utama: Hero dan section Landing Page khusus hanya untuk Landing Page; halaman dinamis menampilkan breadcrumb (jika tersedia), H1, ringkasan, dan blok konten.
- Data navigasi tetap berasal dari modul Menu CMS. Jangan hardcode daftar menu atau membuat sumber navigasi kedua.

### 18.6 Navigasi/menu (E)

- Rancang ulang tampilan menu publik secara menyeluruh agar modern, elegan, ringan, dan mengikuti identitas ZIP.
- Desktop: menu horizontal yang jelas, active state berbentuk pill/soft glass, dropdown/submenu berlapis yang mudah dibaca, jarak item memadai, hover dan focus state konsisten.
- Mobile: tombol menu yang jelas, panel/drawer responsif, submenu dapat dibuka dengan sentuhan/keyboard, Escape menutup panel, klik di luar menutup bila sesuai, dan fokus keyboard tidak terperangkap secara keliru.
- Nama, urutan, URL, relasi parent-child, status, dan target menu tetap bersumber dari database CMS; perubahan visual tidak boleh mengubah struktur atau menghilangkan item.
- Hindari menu default browser `details/summary` yang tampil sebagai kontrol terpisah/kaku; kontrol tetap semantik dan aksesibel.

### 18.7 Animasi ringan per section (F)

- Setiap section dapat memiliki variasi reveal yang halus dan berbeda: fade-up/stagger untuk layanan, soft reveal untuk program, staggered card reveal untuk berita, count-up singkat untuk angka statistik (hanya bila nilai sudah tersedia; angka final harus tetap terbaca tanpa JS), dan fade/soft-glow untuk SAPA/kontak.
- Animasi harus ringan, berbasis CSS/IntersectionObserver tanpa library besar, berjalan sekali ketika section masuk viewport, tidak menahan konten dari pembaca/SEO jika JavaScript gagal, dan tidak memicu layout shift.
- Hormati `prefers-reduced-motion: reduce`: matikan gerak, autoplay, dan counter; konten tetap langsung terlihat.
- Jangan menganimasikan semua elemen terus-menerus atau menggunakan parallax/scroll hijacking.

### 18.8 Prinsip implementasi dan acceptance

1. Implementasi harus mengubah komponen reusable dan stylesheet global, bukan menambahkan CSS override acak yang saling bertentangan.
2. Jangan mengubah schema/database, isi konten, angka, URL, atau struktur menu hanya demi styling.
3. Periksa Landing Page dan sedikitnya dua halaman dinamis yang berbeda jenis kontennya untuk memastikan shell global sama.
4. Uji desktop lebar, tablet, dan mobile; menu keyboard/touch; CTA; dropdown; SAPA empty/error/cache state; reduced motion; tanpa JavaScript; serta overflow horizontal.
5. Verifikasi section tidak ganda dan data publik tidak berubah.
6. Jalankan test suite yang relevan, PHP syntax check untuk view/controller yang disentuh, dan pemeriksaan diff.
7. Catat file yang berubah, hasil tes, keterbatasan lingkungan, dan langkah verifikasi lokal dalam laporan pengerjaan.


## 19. Revisi Page Editor, Library Objek, Embed HTML, dan Teks Kaya V2 — 21 Desember 2026

Bagian ini memperbarui pengalaman Page Editor dan menetapkan target pengembangan Teks Kaya. Jika ketentuan lama bertentangan dengan bagian ini, bagian ini yang berlaku.

### 19.1 Pemilih Objek pada Page Editor
- Dropdown panjang diganti modal pemilih Library dengan pencarian nama dan jenis, daftar yang dapat digulir, pemilihan satu instance, empty state, batal/tutup, dan tombol Tambahkan Objek yang aktif setelah pilihan dibuat.
- Daftar hanya berisi instance aktif dengan jenis Master aktif dan didukung PageBlockService. `embed_html` harus ikut tersedia setelah status registry/instance lolos validasi.
- Menghapus penempatan blok hanya melepas referensi halaman; tidak menghapus instance Library.

### 19.2 Pembuatan instance dari konteks halaman
- Dari menu Library, Buat Instance Objek hanya membuat instance reusable; penempatan dilakukan kemudian melalui Page Editor.
- Dari Page Editor, Buat instance Objek baru membawa identitas halaman tujuan. Setelah formulir disimpan, instance otomatis dipasang menjadi blok halaman yang sedang diedit dan tetap terdaftar di Library.
- Insert instance dan `halaman_blok` wajib satu transaksi database dengan Audit Log. Jika salah satu operasi gagal, seluruh perubahan dibatalkan. Halaman tujuan harus halaman dinamis yang valid; jenis dan instance harus aktif.
- Setelah berhasil, pengguna kembali ke Page Editor dengan pesan yang menjelaskan instance telah dibuat dan dipasang. Tombol batal kembali ke halaman editor asal.

### 19.3 Embed HTML — penyajian dan dependensi
- File HTML disimpan utuh di `writable/uploads/html-embeds`; database menyimpan metadata. Mekanisme penyimpanan ini tidak diganti oleh revisi rendering.
- Controller asset membaca file tervalidasi dan mengirim sebagai `text/html` ke iframe sandbox. Renderer harus memeriksa file fisik sebelum membuat URL iframe.
- URL asset diberi identitas versi/checksum dan response menggunakan kebijakan no-store agar unggahan baru tidak tertahan cache lama.
- CSS/JS inline tetap didukung. CDN HTTPS yang masuk allowlist (misalnya jsDelivr, cdnjs, unpkg, Bootstrap CDN, Tailwind CDN, Google Fonts/font host terkait) dapat dimuat. Host selain allowlist tetap diblokir; `connect-src` tetap none. Data internal hanya melalui bridge postMessage pada shell PPID dan endpoint baca cache yang ditetapkan, bukan fetch langsung dari iframe.
- Preview operator dan rendering publik harus dipisahkan secara otorisasi: file publik hanya dapat disajikan untuk instance/jenis aktif; preview operator memerlukan autentikasi/otorisasi dan tidak boleh membuka objek nonaktif ke publik.
- Acceptance: upload → simpan metadata → preview operator → render halaman publik; CSS/JS inline; dependensi CDN yang diizinkan; CDN yang tidak diizinkan diblokir; URL relatif/asset pendamping ditandai tidak didukung; reupload menghasilkan konten versi baru; file hilang menghasilkan empty/error state, bukan iframe rusak diam-diam. Sandbox dan pembatasan API/form/navigation tetap aktif.

### 19.4 Acceptance dan batas status
- Implementasi fitur yang sudah dikirim ke `main` tidak otomatis dianggap lulus acceptance. CI, PHP lint, tes integrasi, dan pemeriksaan browser tetap dicatat berdasarkan hasil nyata.
- Jangan mengklaim Teks Kaya V2 telah diimplementasikan. Bagian 5.6 adalah target spesifikasi; baseline yang sudah ada tercantum pada §5.2.
- Tidak boleh menambahkan konten dummy/simulasi pada halaman publik atau seed untuk menguji fitur; gunakan fixture pada database tes terisolasi.

### 19.5 Kontrak legacy Teks Kaya dan Tahap A
- Kontrak baseline HTML legacy dan fixture minimum dicatat pada `docs/TEKS-KAYA-CONTENT-CONTRACT-v1.md`. Dokumen tersebut adalah inventaris perilaku aktual, bukan schema V2 dan tidak mengubah ketentuan §5.6.
- Tahap A wajib mengunci markup yang dipertahankan, payload aktif yang dibuang, kebijakan tautan, gambar Media Library, relasi junction per kemunculan, serta idempotensi sanitizer.
- Test regresi awal memeriksa heading H2, format strong, blockquote, tabel, tautan internal, penolakan script/iframe/event/style/skema javascript, dan idempotensi sanitasi. CI dua database harus lulus sebelum cakupan Tahap A diperluas.
- Daftar fixture minimum pada kontrak harus diselesaikan bertahap. Bagian yang belum memiliki test eksplisit tidak boleh dianggap lulus.
- Migrasi editor/schema tidak boleh mengubah HTML lama secara massal. Adapter harus mempertahankan fallback sumber untuk markup yang belum dapat dipetakan tanpa kehilangan data.
- Browser acceptance, inventaris sampel konten produksi, dan uji round-trip lintas browser tetap merupakan pekerjaan terpisah; audit statis atau CI tidak menggantikannya.


### Sitemap dan pengindeksan

- Endpoint publik `/sitemap.xml` wajib menghasilkan sitemap XML absolut HTTPS dari Landing Page kanonis dan halaman dinamis yang berstatus publish, aktif, tidak terhapus, serta bukan mockup.
- `robots.txt` wajib mengizinkan crawling halaman publik dan menunjuk sitemap pada domain kanonis `https://mtsn4jombang.sch.id/sitemap.xml`.
- Draft, halaman terhapus, halaman mockup, endpoint administrasi, preview, dan URL yang tidak dapat diakses publik tidak boleh masuk sitemap.
- Sitemap diperbarui dari data CMS saat diminta; tidak boleh memasukkan URL lama WordPress secara otomatis tanpa pemetaan yang tervalidasi.

### Social sharing metadata
- Semua halaman publik harus mengeluarkan `og:image` raster absolut HTTPS. Jika `Ppid.seo_og_default` belum diisi, gunakan endpoint internal `/seo/og-image.png` sebagai fallback. Jika pengaturan berisi path Media Library atau URL HTTPS valid, gunakan gambar konfigurasi tersebut.
- Sertakan `og:image:secure_url`, `og:image:type`, dimensi gambar, dan `twitter:image`. Target default 1200×630. Uji akses endpoint tanpa autentikasi dan preview melalui crawler sosial sebelum menyatakan selesai.
