## 2026-12-21 — Visual picker SEO OG Default
- Ganti input ID/URL manual dengan pemilih gambar Media Library, pratinjau, URL eksternal opsional, dan fallback bawaan.


## 2026-12-21 — Default WhatsApp/social link preview
- Tambahkan endpoint gambar sosial PNG 1200×630 sebagai fallback Open Graph, metadata gambar lengkap, dan `twitter:image`; gambar khusus dari pengaturan SEO tetap diprioritaskan.
- Endpoint memerlukan PHP GD; validasi crawler/WhatsApp di hosting masih perlu dilakukan.
## 2026-12-21 — Bridge berita WordPress pada Embed HTML\n- Tambahkan endpoint JSON baca-saja dari cache WordPress lokal, bridge postMessage yang dibatasi ke iframe Embed HTML, dan integrasi script pada shell publik.\n- Pertahankan sandbox iframe serta `connect-src 'none'`; pencarian/paginasi tetap didukung melalui cache PPID.\n- Sediakan pembaruan file berita Embed HTML agar memakai bridge, bukan REST API WordPress lintas-origin.\n- CI dan uji browser live belum diverifikasi.\n\n## 2026-12-21 — Penyegaran Dashboard Administrasi R1
- Mengganti label brand sidebar menjadi “MTsN 4”.
- Mengganti karakter Unicode campuran pada ikon menu dengan Boxicons.
- Merapikan tampilan Dashboard, kartu, tabel aktivitas, dan responsivitas layar kecil.
- Browser visual acceptance belum diverifikasi.

## 2026-12-21 — Paste berformat Word/Excel pada Teks Kaya
- Editor kini memprioritaskan clipboard HTML tersanitasi; teks biasa tetap menjadi fallback.
- Mempertahankan struktur tabel Excel dan format semantik dasar Word, sambil membuang markup Office dan konten aktif yang tidak aman.
- Menambahkan regression contract untuk kebijakan paste.
- Browser acceptance dan CI belum diverifikasi.

## 2026-12-21 — Perbaikan responsif halaman publik R1
- Menghilangkan batas 72ch yang menyempitkan isi halaman dinamis pada desktop.
- Menjaga tabel Teks Kaya dan Datatable tetap berada dalam viewport dengan scroll horizontal pada layar sempit.
- Menyetel ulang gutter, tipografi, dan padding komponen pada breakpoint tablet/mobile.
- Memperbarui cache-busting stylesheet. Browser acceptance dan CI masih perlu diverifikasi.

## 21 Desember 2026 — Penambahan fitur tabel pada Teks Kaya

- Toolbar Teks Kaya kini menyediakan aksi **＋ Tabel**.
- Operator dapat menentukan jumlah baris (1–20) dan kolom (1–10); editor menyisipkan tabel HTML semantik dengan baris header (`thead/th`) dan isi (`tbody/td`) pada posisi kursor.
- Kursor dipindahkan ke sel isi pertama agar pengetikan dapat langsung dilanjutkan. Perubahan masuk ke riwayat undo/redo dan tersimpan melalui alur Simpan Teks yang sudah ada.
- Batasan saat ini: pengaturan struktur tabel lanjutan (tambah/hapus baris/kolom, merge cell, dan styling per sel) belum disediakan. Browser acceptance dan CI belum dijalankan dalam sesi ini.

## 2026-12-21 — Master CMS v3.7: Page Editor, Embed HTML, dan Teks Kaya V2
- Memperbarui MASTER-CMS.md sebagai satu-satunya acuan normatif v3.7.
- Mendokumentasikan baseline kemampuan Teks Kaya yang benar-benar ditemukan pada kode dan menetapkan target Teks Kaya V2 bergaya Gutenberg secara bertahap, termasuk pemformatan, media/tabel, layout, interaksi, sanitizer, keamanan, aksesibilitas, dan acceptance.
- Menetapkan modal pencarian Library di Page Editor, dukungan jenis embed_html, serta dua jalur pembuatan instance: reusable dari Library dan create-and-attach langsung dari konteks halaman dalam satu transaksi.
- Menyelaraskan kontrak Embed HTML: file tetap satu HTML utuh, rendering iframe sandbox, CDN HTTPS allowlist terkurasi, API/form/navigation tetap diblokir, no-store/checksum, pemeriksaan file fisik, dan preview operator terotorisasi.
- STATUS.md memisahkan implementasi yang sudah dikirim dari acceptance yang belum terverifikasi; Teks Kaya V2 tetap pekerjaan mendatang.
- Ringkasan AI diperbarui ke Master CMS v3.7.
- Pembaruan dokumentasi saja; tidak mengubah kode aplikasi, database, konten, atau kredensial.

## 2026-12-21 — Revisi header publik dan tautan SPMB
- Ganti identitas header menjadi "MTsN 4 JOMBANG" dan "Portal Informasi Terpadu".
- Ganti label PPID di kanan header dengan tombol merah "SPMB" yang membuka https://spmb.mtsn4jombang.org/ pada tab baru.
- Tambahkan styling tombol responsif, hover/focus, dan cache-busting stylesheet.
- Tambahkan regression contract untuk branding dan tautan SPMB.
- Commit implementasi: c8d506068b082624f59c006181fc6a0f3f11dd30.
- PHPUnit, PHP lint, CI, dan browser visual acceptance belum dijalankan pada sesi perubahan ini.

## 2026-12-21 — Finalisasi kontrak frontend
- Perbaiki literal newline pada CSS yang membuat aturan tambahan tidak terbaca browser.
- Pulihkan kontrak SEO noindex, preview/mockup, URL Hero Media Library, markup page-content, dan wrapper CTA tanpa mengubah perilaku data.
- Perbarui pengujian navigasi publik agar menguji submenu tombol/ARIA baru, bukan implementasi details/summary lama.

## 2026-12-21 — Rebuild frontend publik
- Tulis ulang stylesheet publik global dan stylesheet komposisi Landing Page dari nol; hapus ketergantungan pada cascade/override historis.
- Tulis ulang shell publik, navigasi, renderer blok halaman, Hero, kontak, empty state, not-found, dan renderer Statistik/CTA/Embed Internal.
- Samakan header, navigasi, area konten, dan footer pada Landing Page serta halaman dinamis.
- Terapkan section grid terisolasi untuk Landing Page dan alur satu kolom untuk halaman dinamis agar judul/kartu tidak overlap.
- Ganti navigasi details/summary dengan kontrol submenu tombol semantik dan state ARIA responsif.
- Tambah cache-busting stylesheet dan sesuaikan regression contract tests.
- Tidak ada perubahan database, data, URL, atau sumber integrasi.

## 2026-12-21
- Hapus panel latar hijau/mint, border, shadow, dan padding berlebih pada wrapper section Landing Page.
- Bersihkan aturan CSS lama yang menargetkan struktur page-content langsung dan bertentangan dengan struktur section baru.
- Kartu Portal Layanan disederhanakan; kartu Statistik memakai padding terukur dan angka-satuan inline.
- Cache-busting stylesheet publik; regression tests untuk section dan satuan statistik.

## 2026-12-21
- Perbaikan Landing Page: grid mandiri untuk section yang membungkus blok, mencegah item Statistik/CTA kehilangan konteks grid dan saling bertumpuk.
- Perapian navigasi responsif: satu state hamburger untuk layar kecil, dropdown relatif pada desktop, submenu mengalir di bawah item pada mobile.
- Perapian SAPA KPI dan kartu Statistik: ukuran tipografi responsif, angka tabular, label wrap, panel detail tidak memaksa lebar minimum, dan breakpoint layar sempit.
- Cache-busting stylesheet publik.

## 20 Desember 2026 — Penyatuan tampilan publik Landing Page dan halaman dinamis
- Menambahkan stylesheet publik bersama yang memoles identitas situs, navigasi, Hero, konten teks kaya, kartu objek, tabel/pencarian/paginasi, berita, SAPA, grafik, kalender, album foto, kontak, dan footer dengan tata letak responsif desktop/tablet/ponsel.
- Seluruh aturan CSS lama dari layout dan navigasi dipindahkan keluar dari PHP view ke `assets/css/public-site.css`; view publik tidak lagi menyisipkan blok `<style>`. CSS komponen Kalender juga berada di stylesheet yang sama.
- Layout publik menyediakan skip navigation dan pembungkus area konten yang konsisten. Header/footer full-width termasuk pada template Landing dan Wide; halaman Landing kosong memakai empty state dengan identitas visual yang sama.
- Tampilan agenda otomatis digunakan pada layar kecil. Skrip yang mengubah inline style gambar saat runtime dihapus; aturan Hero dirapikan tanpa deklarasi properti berulang.
- Regression contract mengunci pemuatan stylesheet, tidak adanya CSS inline di layout/navigasi/Kalender, skip navigation, breakpoint responsif, dan empty state. Pengujian render lama diselaraskan agar memeriksa stylesheet eksternal, bukan mengharuskan CSS tertanam di HTML.
- CI run 50636863129 lulus sebelum pemindahan akhir CSS: MySQL 5.7 dan MariaDB 10.4 masing-masing 294 tes / 1.630 assertions. CI untuk pemindahan CSS dan penyelarasan tes sedang berjalan. Tidak ada konten dummy atau data aplikasi yang ditambahkan/diubah.
## 20 Desember 2026 — Pembatasan kewenangan sumber tepercaya
- Pengaturan integrasi kini membedakan kewenangan sesuai Master CMS v3.4: Super Admin dan Operator dapat mengelola sumber folder Google Drive; hanya Super Admin yang dapat mengubah allowlist origin/path Embed Internal.
- Form menampilkan field Drive yang dapat diedit Operator dan field Embed Internal dalam mode terkunci. Permintaan Operator yang mencoba mengirim field Embed ditolak; penyimpanan Drive tidak menimpa konfigurasi Embed yang sudah ada.
- Memperbarui tes kontrak agar mengunci perbedaan hak akses tersebut.
- CI untuk commit ini menunggu; belum mengklaim lulus. Database aplikasi tidak disentuh.

## 20 Desember 2026 — Validasi tipe field ulasan SAPA
- Audit menemukan field teks ulasan nama, layanan, komentar, dan waktu langsung di-cast menjadi string. Payload array/objek dapat berubah menjadi teks generik dan lolos sebagian validasi.
- Sinkronisasi kini menolak tipe non-string untuk field teks wajib dan opsional yang dikirim. Snapshot lama tetap dilindungi oleh alur validasi sebelum transaksi.
- Regression test mencakup keempat field. CI run 50633606692 lulus pada MySQL 5.7 dan MariaDB 10.4: masing-masing 293 tes / 1.612 assertions; pemeriksaan sintaks PHP dan seed assertions juga lulus. Database aplikasi tidak disentuh.

## 20 Desember 2026 — Penghapusan konten contoh bawaan Hero Landing Page
- Audit menemukan contoh slide Hero masih dibuat oleh Settings Seeder, fallback Controller, fallback Renderer, dan fallback view publik; form juga memaksa minimal satu slide dan mengisi label/URL tombol contoh.
- Semua fallback konten contoh dihapus. Hero tanpa konfigurasi kini menampilkan empty state; form dapat menyimpan nol slide dan slide baru dimulai dengan field kosong.
- Helper normalisasi menekan hanya dua slide simulasi legacy yang identitas judul/deskripsinya cocok dengan data contoh lama, tanpa menghapus atau menimpa konfigurasi Settings yang tersimpan. Slide operator lain dipertahankan.
- Regression test menutup empty/malformed config, data simulasi legacy, dan preservasi slide operator. CI run 50633277415 lulus pada MySQL 5.7 dan MariaDB 10.4: masing-masing 292 tes / 1.604 assertions. Database aplikasi tidak diubah.

## 20 Desember 2026 — Rekonsiliasi kontrak skema snapshot ulasan SAPA
- Audit membandingkan `database/schema.sql` dengan `FoundationSchemaTest` dan menemukan tabel `sapa_ulasan` sudah menjadi bagian skema, tetapi belum tercantum dalam daftar tabel wajib pada tes fondasi.
- Menambahkan `sapa_ulasan` ke kontrak skema agar penghapusan/ketidakhadiran tabel snapshot ulasan terdeteksi pada CI database bersih.
- Perubahan hanya memperketat pengujian; tidak mengubah skema atau database aplikasi. CI untuk commit ini menunggu.

## 20 Desember 2026 — Validasi struktur artikel WordPress sebelum publikasi snapshot
- Audit menemukan normalisasi artikel masih meng-cast beberapa field API ke string tanpa memastikan tipe JSON aslinya. Respons dengan field title.rendered, excerpt.rendered, content.rendered, atau date berbentuk objek/array dapat menghasilkan teks rusak atau warning, tetapi tetap berpotensi lolos sebagai artikel valid.
- Sinkronisasi kini memvalidasi tipe field yang dikonsumsi sebelum normalisasi. Artikel malformed membuat snapshot nonkosong ditolak sehingga cache sukses sebelumnya tetap dipertahankan.
- ID artikel duplikat pada satu respons juga ditolak agar satu snapshot tidak meng-upsert record yang sama berulang dengan data ambigu.
- Regression test mencakup field malformed dan ID duplikat. CI run 50632366745 lulus pada MySQL 5.7 dan MariaDB 10.4: masing-masing 288 tes / 1.584 assertions; PHP syntax check juga lulus. Database aplikasi tidak disentuh.

## 20 Desember 2026 — Penyelarasan urutan lock update Menu
- Audit lintas jalur menemukan update Menu mengunci Halaman tujuan sebelum baris Menu, sedangkan delete/restore mengunci Menu sebelum Halaman. Dua transaksi bersamaan dapat membentuk deadlock.
- Update Menu kini mengunci baris Menu terlebih dahulu, lalu Halaman tujuan. Update Sub-menu tetap mengikuti Menu induk → Halaman tujuan → baris Sub-menu.
- Master CMS v3.4 memperjelas urutan lock wajib untuk seluruh jalur mutasi navigasi.
- Regression contract memeriksa urutan update Menu dan Sub-menu. CI pada HEAD terbaru belum selesai; tidak ada klaim kelulusan.

## 20 Desember 2026 — Penguncian penghapusan Menu dan Sub-menu
- Audit silang terhadap invarian navigasi Master CMS v3.4 menemukan penghapusan Sub-menu belum mengunci Menu induk dan Halaman tujuan sebelum mengubah baris Sub-menu. Penghapusan Menu juga melakukan cascade tanpa mengunci seluruh Halaman tujuan dan baris anak terlebih dahulu.
- Penghapusan Sub-menu kini mengikuti urutan Menu induk → Halaman dinamis tujuan → baris Sub-menu, lalu memeriksa ulang referensi sebelum soft delete.
- Penghapusan Menu kini mengunci Menu → seluruh Halaman tujuan (urut ID) → seluruh Sub-menu aktif sebelum cascade. Penanda `deleted_with_menu` tetap hanya diberikan kepada anak yang ikut terhapus oleh cascade.
- Menambahkan regression contract yang memeriksa urutan lock kedua jalur. CI untuk HEAD terbaru masih menunggu; belum mengklaim lulus.

## 20 Desember 2026 — Penguncian pemulihan Halaman
- Audit lanjutan menemukan jalur restore Halaman belum mengambil lock baris terhapus secara eksplisit; dua permintaan restore dapat sama-sama mencatat audit meski hanya satu transisi yang valid.
- Restore kini mengunci baris Halaman yang masih terhapus dengan `SELECT ... FOR UPDATE`, lalu memperbarui hanya jika status terhapus masih berlaku. Audit Log tetap satu transaksi dengan perubahan.
- Regression contract ditambah untuk mengunci persyaratan tersebut. CI final menunggu hasil pada MySQL 5.7 dan MariaDB 10.4.

## 20 Desember 2026 — Finalisasi serialisasi publikasi Halaman
- Menghapus pemeriksaan status publikasi yang sebelumnya berjalan sebelum transaksi. Pemeriksaan status yang menentukan no-op kini hanya dilakukan setelah lock baris Halaman aktif diperoleh, sehingga permintaan publish/unpublish yang menunggu operasi lain tidak memakai status basi.
- Menambahkan assertion urutan untuk memastikan pemeriksaan status terjadi setelah `SELECT ... FOR UPDATE`.
- Hasil tes final menunggu CI pada HEAD terbaru; tidak mengklaim lulus sebelum workflow selesai.

## 20 Desember 2026 — Penguncian transaksi metadata dan publikasi Halaman
- Audit terhadap Master CMS v3.4 menemukan bahwa Page Editor dan penghapusan Halaman telah mengunci baris induk, tetapi perubahan metadata/slug dan perubahan status publikasi belum secara eksplisit mengambil lock baris Halaman aktif.
- Menambahkan `SELECT ... FOR UPDATE` di dalam transaksi untuk kedua jalur tersebut. Setelah lock diperoleh, status terhapus diperiksa ulang; publikasi juga memeriksa ulang status terkini agar dua permintaan berurutan tidak membuat audit/mutasi redundan.
- Perubahan slug dan redirect dihitung dari baris terkunci, dan pemeriksaan slug diulang di dalam transaksi. Unique index `uq_halaman_slug` tetap menjadi perlindungan terakhir terhadap benturan slug antar-Halaman.
- Menambahkan kontrak tes untuk memastikan kedua jalur mengambil lock pada Halaman aktif.
- Verifikasi kode menunggu CI pada MySQL 5.7 dan MariaDB 10.4. Database aplikasi tidak disentuh.

## 20 Desember 2026 — Koreksi assertion CI Landing Page
- CI pada HEAD `47100071f4648a391d0835e1a6794f40298b5f56` berhasil melewati pemeriksaan sintaks, tetapi PHPUnit menemukan satu kegagalan dari 285 tes (1.552 assertion) pada `PublicPageRenderingTest`.
- Akar masalah: tes memeriksa ketiadaan teks `portal-services-slider` di seluruh dokumen HTML, sehingga definisi CSS yang masih valid ikut dianggap sebagai markup slider.
- Assertion diperketat agar hanya gagal bila elemen HTML memiliki token kelas `portal-services-slider`; tidak menghapus CSS responsif atau mengubah renderer/data halaman.
- Hasil CI setelah koreksi masih menunggu workflow baru. Browser acceptance visual belum dilakukan; database aplikasi tidak disentuh.

## 20 Desember 2026 — Koreksi visual Landing Page berdasarkan screenshot desktop
- Memperbaiki heading panel kontak agar tidak bertumpuk: reset efek heading turunan, pseudo-element, transform, shadow, dan line-height; grid detail kontak tetap responsif.
- Merapikan keterangan snapshot SAPA menjadi catatan kecil di dalam panel.
- Menghapus paragraf pengisi generik dari panel kontak; isi kontak resmi tetap diambil dari Settings.
- Hero tetap memakai foto gedung, overlay, copy, dan panel SAPA; tidak menambah gambar dekoratif.
- Menyederhanakan assertion test agar menguji output yang stabil, bukan mengunci detail string CSS.
- CI terbaru sedang berjalan pada commit `45e95df70c491d8c9aed4b7eae715467baefd645`; hasil PHPUnit dan browser belum dinyatakan lulus.

## 20 Desember 2026 — Perbaikan lanjutan Landing Page
- Renderer menghapus blok Rich Text identik yang tersisa akibat revisi seed lama; konten unik tetap dipertahankan dalam urutan aslinya.
- Hero dikembalikan ke komposisi dua kolom desktop dengan area copy dan panel SAPA yang sama-sama memiliki lebar terukur; panel SAPA dipaksa mengikuti lebar kolom, bukan menyusut mengikuti konten.
- Grid layanan, berita, kontak, dan footer diberi aturan layout final yang konsisten untuk desktop, tablet, dan ponsel.
- Menambahkan regression test untuk Rich Text duplikat, jumlah panel kontak/footer, dan komposisi Hero.
- Screenshot pemilik proyek memperlihatkan footer/kontak ganda dan panel Hero yang terdistorsi. Perbaikan dilakukan pada renderer dan CSS, tetapi belum ada browser acceptance setelah commit ini.
- CI HEAD `3ccac37e9596db8b9c0c143a6e8424d0bfdc2fa6` perlu ditunggu; belum mengklaim lulus.

## 20 Desember 2026 — Koreksi struktur Landing Page
- Mengganti deretan CTA berbasis slider JavaScript yang rapuh menjadi grid responsif berbasis CSS: 3 kolom desktop, 2 kolom tablet/ponsel.
- Renderer Landing Page menghilangkan kartu CTA duplikat berdasarkan kombinasi tujuan dan label, tanpa mengubah data sumber.
- Judul Statistik Madrasah yang tidak memiliki data statistik valid tidak ditampilkan.
- Blok teks kontak lama yang menduplikasi panel kontak Settings tidak ditampilkan; panel kontak resmi tetap dirender satu kali.
- Grid berita WordPress diselaraskan dengan class aktual `news-card-grid`.
- Menambahkan regression test untuk duplikasi CTA, judul statistik/kontak yatim, panel kontak, footer, dan grid.
- Acuan estetika: Jumper (ThemeWagon), diadaptasi untuk identitas PPID madrasah; bukan menyalin template.
- CI HEAD `9da045a35836e01d58a9cf53b34270e36cd89fe7` masih berjalan saat pencatatan; hasil belum dinyatakan lulus. Browser acceptance lokal belum dilakukan.

## 20 Desember 2026 — Penyegaran visual website publik
- Menata ulang bahasa visual menjadi hijau hutan, ivory, dan aksen emas yang tenang; tipografi, ruang, kartu, tombol, Hero, SAPA, berita, serta footer diselaraskan.
- Merapikan navigasi desktop dan mobile tanpa mengubah sumber menu/submenu dari CMS.
- Menghapus kalimat fallback generik pada header/footer; teks footer opsional mengikuti Settings.
- Isi halaman, tautan, integrasi, serta susunan blok tidak diubah. Foto gedung pemilik proyek dipakai sebagai referensi, tanpa mengganti aset Hero Media Library.
- CI untuk HEAD terbaru masih queued saat pencatatan; browser acceptance lokal belum dilakukan.

## 20 Desember 2026 — Konsistensi konteks renderer dan URL publik

- Meneruskan data Halaman ke renderer Objek agar template Datatable dapat membedakan Landing Page dan halaman dinamis dengan benar.
- Memperketat validasi ulang URL Datatable pada batas render: path internal atau HTTPS saja; URL HTTP tidak dirender.
- Memperbaiki pemeriksaan URL Hero agar skema HTTP ditolak tanpa bergantung pada kapitalisasi.
- Menambahkan tes kontrak untuk konteks renderer dan kebijakan HTTPS.


## 20 Desember 2026 — Konsistensi transaksi Settings, akun, dan referensi Objek

- Mengganti penulisan Settings satu per satu dengan `setMany()` dalam satu transaksi yang juga mencakup Audit Log, termasuk Hero Landing Page.
- Mengunci seluruh akun Super Admin aktif dengan `SELECT ... FOR UPDATE` sebelum penghapusan atau penurunan peran; validasi roster dilakukan di dalam transaksi.
- Mengunci baris Objek pada proses attach ke Halaman dan soft-delete Objek. Pemeriksaan referensi kini berada di dalam transaksi yang sama untuk mencegah race condition.
- Memperbaiki namespace ganda pada tes AdminAccess yang sebelumnya menghentikan pemeriksaan sintaks CI.
- Menambahkan tes kontrak untuk transaksi Settings, row-lock Super Admin, dan serialisasi attach/delete Objek.
- CI pascaperbaikan menunggu hasil; database lokal tidak disentuh.


## 20 Desember 2026 — Perbaikan audit akun dan konsistensi tautan Datatable

- Memperbaiki tes hitung Super Admin agar membandingkan jumlah tambahan terhadap baseline seeder, bukan mengasumsikan database kosong.
- Menambahkan token CSRF pada tes akses Operator untuk memastikan pemeriksaan otorisasi controller benar-benar diuji.
- Menerapkan batas minimal 12 karakter untuk password baru dan reset password akun lama.
- Menutup gap skema Datatable: menambahkan kolom `item_konten.tautan`, input form, validasi path internal/HTTPS, serta patch upgrade idempoten.
- Memperbarui tes keamanan renderer untuk tautan lokal agar berjalan pada skema yang benar.
- CI baru menunggu hasil; database lokal tidak disentuh.


## 20 Desember 2026 — Validasi bentuk snapshot ulasan SAPA

- Memeriksa tipe kontainer JSON sebelum associative decoding; field `terbaru` wajib berupa JSON list.
- Respons `terbaru: {}` kini ditolak sebelum transaksi sehingga snapshot ulasan terakhir tidak terhapus akibat respons berbentuk object.
- Menambahkan tes regresi untuk daftar kosong valid dan object kosong yang tidak valid.
- CI dan koneksi SAPA aktual menunggu verifikasi; database lokal tidak disentuh.

## 20 Desember 2026 — Kelengkapan dataset layanan SAPA

- Menghapus batas enam layanan pada dataset `sapa.overview`; seluruh layanan valid dari snapshot SAPA kini diteruskan ke renderer.
- Urutan peringkat rating dan jumlah ulasan tetap dipertahankan.
- Menambahkan tes kontrak agar pemotongan enam layanan tidak kembali.
- CI dan acceptance browser menunggu verifikasi; database lokal tidak disentuh.

## 20 Desember 2026 — Penguatan snapshot Album Foto Google Drive

- Metadata file Google Drive yang malformed kini membatalkan pembacaan snapshot; service tidak boleh menganggap hasil parsial sebagai daftar lengkap dan menonaktifkan cache lama.
- Album hanya menerima JPEG, PNG, GIF, WebP, dan AVIF. SVG dan file non-image tidak ditampilkan.
- Menambahkan tes regresi untuk metadata rusak dan filter SVG.
- CI dan uji koneksi Drive aktual menunggu verifikasi; database lokal tidak disentuh.

## 20 Desember 2026 — Validasi bentuk root snapshot WordPress

- Menolak respons JSON berbentuk object (termasuk `{}`) yang sebelumnya dapat terbaca sebagai daftar kosong setelah associative decoding.
- Mempertahankan perilaku daftar kosong yang valid (`[]`) dan menambahkan tes regresi untuk kedua bentuk respons.
- Respons dengan struktur salah kini gagal sebelum transaksi penggantian snapshot, sehingga cache artikel sukses terakhir tetap utuh.
- CI untuk perubahan ini menunggu hasil; database aplikasi lokal tidak disentuh.

## 20 Desember 2026 — Fix background Hero yang diblokir CSP

- Akar masalah ditemukan pada CSP: `style-src-attr` memblokir inline `background-image` pada elemen Hero.
- Background sekarang dirender sebagai elemen gambar HTML, dengan overlay dan layering melalui stylesheet.
- Menambahkan regression test untuk mencegah penggunaan inline style attribute pada Hero.
- CI dan visual acceptance lokal belum diklaim lulus.

## 20 Desember 2026 — Perbaikan logo dashboard dan background Hero

- Memperbaiki CSS logo dashboard yang sebelumnya memiliki karakter newline literal sehingga browser mengabaikan aturan ukuran gambar.
- Mengganti wrapper logo dashboard dengan wadah berukuran tetap 40×40 px dan membatasi gambar agar tidak dapat meluber ke area konten.
- URL background Hero kini di-resolve melalui `site_url()`, sehingga mendukung aplikasi yang dipasang pada subfolder/baseURL non-root.
- Menambahkan regression test untuk URL media background Hero.
- CI dan verifikasi browser masih menunggu; database aplikasi tidak disentuh.

## 20 Desember 2026 — Logo madrasah, favicon, dan audit repository

- Menambahkan pilihan Logo Madrasah dan Favicon pada Dashboard → Pengaturan → Umum.
- Logo digunakan pada header publik dan sidebar dashboard; favicon digunakan pada tab browser publik dan dashboard.
- Aset dipilih dari Media Library; favicon kustom menggunakan PNG sesuai format upload yang didukung.
- Menambahkan kontrak test branding dan laporan analisa repository/koding.
- Menyelaraskan AGENTS, README, dan header Master ke CMS v3.3.
- CI masih berjalan saat perubahan dikirim; PHPUnit lokal dan acceptance browser belum dilakukan.
- Database aplikasi tidak disentuh.

# Changelog

## 20 Desember 2026 — Landing Page v3.3
- Menambahkan editor Hero terstruktur di backend untuk background Media Library, konten slide, dua CTA per slide, dan interval autoplay.
- Menambahkan renderer Hero split responsif dengan panel SAPA statis; SAPA diambil dari instance Library Objek yang sama.
- Mengganti penempatan Hero dari CSS berbasis posisi blok menjadi markup Hero semantik tersendiri.
- Menambahkan inventaris dan seed 11 portal layanan lama, program, statistik madrasah dummy, galeri, dan kontak placeholder.
- Header/footer publik membaca identitas dasar dari Settings.
- Menambahkan pengujian kontrak Landing Page; acceptance CI/browser masih menunggu.

## 20 Desember 2026 — Integrasi SAPA lengkap dan enam kabar WordPress

- Menyelaraskan adapter SAPA dengan kontrak payload publik `ulasanPublik`: total, rata-rata, distribusi bintang, dan rincian per layanan.
- Snapshot per layanan disimpan pada tabel metrik SAPA yang sudah ada; layanan yang tidak lagi muncul pada sinkronisasi berikutnya dinonaktifkan tanpa menghapus histori baris.
- Menambahkan dataset `sapa.overview` dan renderer Statistik yang menampilkan ringkasan, grafik distribusi bintang, serta maksimal enam layanan dengan nilai terbaik.
- Landing Page menambahkan instance Statistik SAPA dan menampilkan enam artikel terbaru WordPress dari cache lokal.
- Sinkronisasi WordPress disetel mengambil minimal enam artikel; sumber tetap dibatasi pada domain HTTPS Matsafour.
- Belum ada hasil PHPUnit/CI/browser untuk perubahan ini. Tidak ada perubahan database lokal.

## 20 Desember 2026 — Penguatan seed Beranda
- Menambahkan blok Datatable Pengumuman Terbaru berisi tiga baris simulasi, lima CTA navigasi, tiga CTA program, dan Datatable Kabar Terbaru berbasis dataset WordPress.
- Menambahkan bagian Pengantar serta Kontak placeholder pada Teks Kaya Beranda tanpa mengarang informasi resmi.
- Seeder mengisi ringkasan hanya jika halaman masih berstatus mockup dan ringkasannya kosong; konten yang telah diedit tidak ditimpa.
- CI untuk commit kode awal dibatalkan oleh push lanjutan; belum ada hasil CI untuk commit kode terakhir. PHPUnit lokal/browser belum dilakukan dan database lokal tidak disentuh.
- `item_konten` tetap menjadi dependensi runtime Datatable lokal/Kalender; belum dihapus.

## 20 Desember 2026 — Penyusunan blok Beranda melalui CMS bersama
- Memperluas `PpidPagesSeeder` agar Beranda memakai Page Editor, `halaman_blok`, Library Objek, dan renderer publik yang sama dengan halaman lain.
- Menambahkan Datatable Pengumuman Terbaru dengan tiga baris simulasi yang diberi penanda SIMULASI.
- Menambahkan lima CTA navigasi utama dan tiga CTA program madrasah sebagai instance Library reusable.
- Menambahkan Datatable Kabar Terbaru yang membaca dataset `wordpress.berita` dari lapisan integrasi/cache, tanpa request eksternal pada pengunjung.
- Memperluas Teks Kaya Beranda dengan bagian pengantar dan kontak placeholder; tidak mengarang nomor, alamat, atau akun resmi.
- Seeder hanya membuat instance/blok seed yang belum ada dan tidak menimpa konten halaman yang sudah dibuat operator.
- CI #1133 masih queued saat pencatatan; belum mengklaim PHPUnit lokal atau browser acceptance. Database lokal tidak disentuh.

## 20 Desember 2026 — Rekonsiliasi skema Album Foto Google Drive
- Membandingkan dump database lokal `ppid` dengan `database/schema.sql` dan pemakaian tabel oleh service sinkronisasi, controller Library Objek, serta renderer publik.
- Menemukan bahwa `drive_album_file` dan `drive_album_sync_log` diperlukan runtime tetapi belum ada pada dump lokal.
- Menambahkan `database/patches/004_google_drive_album_snapshot.sql` dengan `CREATE TABLE IF NOT EXISTS`, mengikuti definisi skema utama.
- Patch belum dieksekusi; database lokal tidak diubah. Perlu backup terverifikasi sebelum patch diterapkan.

## 20 Desember 2026 — Audit dan perbaikan Dashboard Admin serta Sidebar
- Memperbaiki batas tinggi sidebar desktop/mobile agar area `.menu-inner` dapat di-scroll di dalam viewport.
- Memuat stylesheet PerfectScrollbar yang sebelumnya belum disertakan pada layout admin.
- Mengamankan handler bayangan scrollbar ketika elemen thumb belum tersedia.
- Menghapus metrik/kartu `item_konten` dan tautan menu Item Konten/Tahun dari dashboard/sidebar agar tidak menampilkan jalur legacy yang tidak menjadi modul aktif Master CMS v3.2.
- Menandai Plan Refactoring v3.0 dan Laporan Audit Teknis v3.0 sebagai arsip historis, bukan instruksi aktif.
- CI #1117 dan #1121 lulus. Uji browser desktop/mobile masih menunggu acceptance lokal.

## 20 Desember 2026 — Perbaikan navigasi publik dan penguatan acceptance template
- Tombol pembuka submenu publik tidak lagi menampilkan label placeholder `Submenu`; diganti indikator panah dengan nama aksesibel yang menyebut menu induk.
- Penyesuaian struktur CSS dropdown untuk desktop dan mobile; nama submenu aktual tetap dirender dari data anak menu.
- Tes template halaman diperluas untuk memeriksa `default`, `article`, dan `wide` sekaligus.
- Tes integrasi navigasi memastikan nama menu induk dan nama submenu aktual muncul, serta placeholder lama tidak dirender.
- Koreksi assertion test menggunakan pemeriksaan HTML mentah setelah DOMParser CodeIgniter melempar error pada assertion awal.
- CI #1097 lulus pada MySQL 5.7 dan MariaDB 10.4: masing-masing 198 tes / 1.015 assertions.

## 20 Desember 2026 — Verifikasi Dashboard dan perlindungan Media Library
- Dashboard menghitung hanya Objek, Menu, dan Sub-menu yang berstatus aktif; halaman, media, dan item tetap menghitung record yang tidak terhapus.
- Tes feature memastikan Operator dapat membuka Dashboard dan melihat ringkasan ruang kerja CMS.
- Media Library kini mencegah soft-delete gambar yang masih direferensikan sebagai foto Struktur Organisasi, selain referensi Teks Kaya, OG image, dan lampiran Item Konten.
- Tes regresi baru memastikan gambar profil Struktur Organisasi tidak dapat dihapus saat masih direferensikan.
- CI #1088 lulus pada MySQL 5.7 dan MariaDB 10.4: 197 tes / 1.001 assertions per engine.

## 20 Desember 2026 — Penguatan Dashboard, Page Editor, Template, dan Publikasi
- Dashboard CMA menampilkan ringkasan halaman, status publikasi, objek, media, item konten, struktur navigasi, data mockup, status sinkronisasi WordPress/SAPA, aktivitas terbaru, dan pintasan modul.
- Sidebar admin menghapus tautan Kategori Data yang sudah dipensiunkan serta Pengaturan Beranda legacy yang kini dialihkan ke Page Editor.
- Halaman dinamis mendukung varian presentasi Standar, Artikel (kolom baca), dan Lebar; konten tetap menggunakan `halaman_blok` dan renderer bersama. Landing Page tetap memakai varian presentasi khusus.
- Page Editor menyediakan aksi Terbitkan dan Tarik Publikasi dengan pencatatan Activity Log. Preview tetap privat dan noindex.
- Daftar halaman menyediakan pencarian judul/slug dan filter status Draft/Terbit.
- Tes feature ditambahkan untuk alur publikasi Operator dan penerapan template. CI #1088 kemudian lulus pada MySQL 5.7 dan MariaDB 10.4 (197 tes / 1.001 assertions per engine); acceptance browser tetap diperlukan.

## 19 Desember 2026 — Integrasi berita WordPress dan statistik agregat SAPA
- Menambahkan service sinkronisasi berita WordPress Matsafour melalui REST API publik, cache lokal, log sinkronisasi, validasi host HTTPS, dan sanitasi teks.
- Menambahkan service sinkronisasi statistik SAPA yang hanya menyimpan total ulasan, rata-rata, dan sebaran bintang 1–5; data ulasan individual tidak disimpan.
- Menambahkan perintah CLI `wordpress:sync` dan `sapa:sync` untuk sinkronisasi berkala, dengan cache/fallback agar kegagalan sumber tidak merusak halaman publik.
- Landing Page kini membaca cache berita WordPress dan statistik SAPA serta menerapkan metadata SEO global.
- Menambahkan tes kontrak unit dan panduan penjadwalan Windows Task Scheduler/cron.
- Implementasi telah dikomit ke main, tetapi belum dinyatakan lulus: CI, koneksi endpoint aktual, PHPUnit lokal, dan uji browser masih harus diverifikasi.

## 19 Desember 2026 — Perbaikan renderer Grafik Pie, Kalender, dan validasi Statistik
- Grafik Pie kini menggunakan warna berbeda untuk tiap segmen dan legenda berpenanda warna agar proporsi kategori dapat dibaca.
- Renderer Kalender kini menghormati konfigurasi mode: tampilan kalender bulanan pada layar lebar dan daftar agenda kronologis sebagai fallback mobile; mode agenda tetap menampilkan daftar.
- Validasi nilai Statistik menolak angka non-finite (INF) sebelum serialisasi JSON.
- Menambahkan tes kontrak renderer dan tes fitur untuk nilai Statistik non-finite.
- Belum diuji PHPUnit lokal atau acceptance browser; menunggu verifikasi setelah pull.

# CHANGELOG — Master Dokumen PPID MTsN 4 Jombang

## 19 Desember 2026 — Pengelolaan Agenda Kalender
- Item Konten diperluas untuk mengelola Datatable dan Kalender.
- Form Kalender memakai istilah agenda dan mewajibkan tanggal mulai; tanggal selesai, lokasi, ringkasan, dan deskripsi tetap opsional.
- Daftar objek dan daftar item membedakan aksi Tambah Data dan Tambah Agenda.
- Penyimpanan tetap menggunakan item_konten; tidak ada perubahan skema database.

## 19 Desember 2026 — Penerapan UX Library Objek
- Form Grafik memakai input pasangan Label/Nilai per baris dengan tambah/hapus baris; validasi server menerima pasangan terstruktur dan membatasi maksimal 30 baris.
- Form Datatable menyediakan tambah/hapus kolom secara dinamis hingga delapan kolom.
- Form Statistik disederhanakan menjadi nama statistik, nilai, satuan opsional, dan keterangan opsional; pilihan warna dihilangkan dari pengaturan utama.
- Form Kalender hanya menampilkan pilihan tampilan awal Bulan/Agenda; pengaturan bulan awal, kategori, dan tahun yang tidak diperlukan dihilangkan.
- Label nama internal diberi penjelasan, dan tes feature ditambah untuk kontrak form Statistik.
- Tidak ada perubahan skema atau database. Penerimaan akhir menunggu CI dan uji browser lokal.

## 19 Desember 2026 — Standar UX Library Objek v3.0
- Menambahkan `docs/STANDAR-UX-LIBRARY-OBJEK-v3.0.md` sebagai pedoman UX operator untuk tujuh jenis Objek.
- Menetapkan prinsip field minimal yang benar-benar dibutuhkan, pengisian data dinamis, istilah nonteknis, pemisahan konten dan tampilan, serta pengaturan lanjutan.
- Merinci pola input Datatable, pasangan label/nilai Grafik, agenda Kalender melalui Item Konten, dan kebutuhan form CTA, Statistik, Album Foto Drive, serta Embed Internal.
- Menetapkan acceptance UX berbasis tugas operator; dokumentasi saja, tidak mengubah kode, skema, seeder, atau database.

## 19 Desember 2026 — Tahap 4D.3 Grafik
- Menambahkan legenda opsional pada kontrak data Grafik dan form Library.
- Memperketat validasi data grafik manual: batas jumlah pasangan, panjang label, angka finite, kesamaan jumlah label/nilai, serta aturan nilai pie non-negatif dengan total positif.
- Menambahkan feature test untuk penyimpanan legenda/data dan penolakan pasangan tidak seimbang serta nilai pie negatif.
- Renderer dan preview tetap dikerjakan terpadu pada Tahap 4E.

## 19 Desember 2026 — Verifikasi Tahap 4D.1 Button CTA

- Memperbaiki ekspektasi unit test agar sesuai escaping atribut HTML bawaan CodeIgniter.
- CI run #557 pada commit `d330c12b577ea0d3f03935ad2d5809cd6e8f0934` sukses pada MySQL 5.7 dan MariaDB 10.4.
- Kedua environment lulus PHP syntax check dan PHPUnit: 112 tes, 468 assertion, tanpa kegagalan.
- Verifikasi otomatis 4D.1 selesai. Integrasi partial ke preview editor dan renderer publik tetap dikerjakan terpadu pada Tahap 4E; uji visual/browser menunggu integrasi tersebut.

## 19 Desember 2026 — Tahap 4D.1 Button CTA

- Menambahkan teks aksesibilitas pada data CTA.
- Validasi tujuan membatasi tautan ke HTTP/HTTPS atau rute internal root-relative; skema berbahaya, URL protocol-relative, kredensial URL, karakter kontrol, backslash, dan path traversal ditolak.
- Form CTA menampilkan petunjuk tujuan dan field aksesibilitas.
- Menyelaraskan default registry CTA tanpa mengubah database atau menjalankan seeder.
- Menambahkan partial renderer bersama dengan escaping output dan `noopener noreferrer` untuk tab baru.
- Menambahkan feature tests validasi tujuan dan unit tests renderer.
- CI run #550 pada commit `d9e54c3` sedang berjalan saat catatan ini dibuat; hasil belum diklaim.
- Integrasi ke renderer publik/preview halaman tetap pada Tahap 4E; database aplikasi `ppid` tidak diubah.

## 19 Desember 2026 — Keputusan status Tahap 4C FIX dan pembukaan Tahap 4D

- Atas instruksi eksplisit pemilik proyek, status Tahap 4C ditetapkan **FIX / DITERIMA** agar pekerjaan dapat berlanjut; pengujian browser yang sudah dilakukan sebelumnya tidak diminta untuk diulang.
- Jika kendala, bug, atau regresi Rich Text/Media Library ditemukan kemudian, perbaiki saat ditemukan dan catat sebagai tindak lanjut; status 4C tidak otomatis dibuka kembali.
- Penetapan ini merupakan keputusan status operasional pemilik proyek, bukan klaim bahwa seluruh skenario browser baru saja diuji ulang pada sesi ini.
- Tahap 4D dibuka dengan urutan 4D.1 Button CTA. Database aplikasi `ppid` tidak diubah.

## 19 Desember 2026 — Audit persiapan Tahap 4D
- Menambahkan `docs/REPORT-PERSIAPAN-4D-v3.0.md` berdasarkan Master CMS v3.0, Plan Refactoring, dan pemeriksaan source `main`.
- Mencatat gap per objek: CTA, Datatable, Grafik, Statistik, dan Kalender; termasuk CRUD item konten, kontrak kolom/legenda/aksesibilitas, ketidaksesuaian default mode Kalender, konsistensi registry, taxonomy legacy, dan dependensi renderer 4E.
- Head yang diperiksa sebelum laporan: `fdff945524a89ea173094490c373230b7fd21ed6`; CI run #537 berstatus success.
- Audit ini bersifat dokumenter. Tidak ada kode aplikasi, skema, seeder, atau database yang diubah. Acceptance browser 4C tetap pending dan implementasi 4D belum dimulai.

## 18 Desember 2026 — Arsip/pemulihan Media Library dan CI
- Menambahkan arsip media terhapus dan aksi pemulihan dengan audit log.
- Memastikan file yang masih dipakai blok tidak dapat dihapus; file yang sudah soft-delete tidak disajikan ke publik sampai dipulihkan.
- CI run #491 pada commit `e709c7cc6c7da3514e0381361dd4d9443bdc4fc6` **PASS** untuk MySQL 5.7 dan MariaDB 10.4.
- Masing-masing engine menyelesaikan PHP syntax check dan PHPUnit: **95 tests / 371 assertions PASS**.
- Penerimaan browser upload dan pemakaian editor tetap menunggu pemilik proyek dapat kembali mengakses laptop.

## 18 Desember 2026 — Verifikasi Media Library CI dan pengujian delivery
- Menambahkan tes feature untuk menyajikan byte gambar lokal yang valid, memperbarui metadata media, dan soft delete media yang tidak digunakan.
- CI run #481 pada commit `1027938da2979a40954dd07ad5b3088f7b86b087` **PASS** untuk MySQL 5.7 dan MariaDB 10.4.
- Masing-masing engine menyelesaikan PHP syntax check dan PHPUnit: **95 tests / 366 assertions PASS**.
- Pengujian upload melalui browser belum dilakukan; penerimaan browser tetap menunggu pemilik proyek dapat kembali mengakses laptop.

## 18 Desember 2026 — Verifikasi CI Rich Text/Media Library dan kontrol alignment
- Menambahkan kontrol perataan paragraf dan garis pemisah pada toolbar Rich Text; sanitizer membatasi atribut perataan pada elemen blok yang didukung.
- CI run #476 pada commit `095c4bc1d8771af0c7ac444ea88b86b6beeb63bc` **PASS** untuk MySQL 5.7 dan MariaDB 10.4.
- Masing-masing engine menyelesaikan PHP syntax check dan PHPUnit: **93 tests / 354 assertions PASS**.
- Acceptance browser tetap menunggu pemilik proyek dapat kembali mengakses laptop.

## 18 Desember 2026 — Verifikasi CI Tahap 4C awal
- CI run #466 pada commit `6f02bafc27dd29999c2d422c44da9ce69b425cf7` **PASS** untuk MySQL 5.7 dan MariaDB 10.4.
- Masing-masing engine menyelesaikan PHP syntax check dan PHPUnit: **93 tests / 350 assertions PASS**.
- Reset CI hanya menargetkan `ppid_test`; database aplikasi `ppid` tidak disentuh.
- Acceptance browser belum dilakukan pada sesi ini dan tetap menunggu pemilik proyek dapat membuka laptop.

## 18 Desember 2026 — Implementasi awal Tahap 4C Rich Text dan Media Library
- Mengganti penggunaan `document.execCommand` pada toolbar dengan operasi DOM Range untuk format inline, heading, daftar, tautan, dan kutipan.
- Menambahkan Media Library untuk upload gambar lokal JPG/PNG/GIF/WebP maksimal 5 MB, metadata judul/teks alternatif, dan soft delete yang memeriksa relasi konten.
- Menyimpan file di `writable/uploads/media`, di luar webroot; endpoint publik hanya menyajikan record lokal aktif dengan MIME gambar yang diizinkan dan path terverifikasi.
- Menambahkan penyisipan gambar pada Page Editor dengan alt text, caption, perataan, dan lebar.
- Memperluas sanitizer secara fail-closed: gambar eksternal/data ditolak; hanya ID Media Library lokal aktif yang dinormalisasi ke URL media aplikasi.
- Menyinkronkan setiap pemakaian media pada `halaman_blok_media` dalam transaksi yang sama dengan penyimpanan Teks Kaya.
- Menambahkan tes feature/unit untuk sanitasi, penggunaan berulang, caption/alignment/ukuran, larangan menghapus media terpakai, path traversal, dan akses Media Library. CI terbaru masih menunggu; acceptance 4C belum dinyatakan selesai.

## 18 Desember 2026 — Penetapan titik awal pengerjaan ulang
- Audit baseline repository `main` pada `4ad8bdb3adf94d536bec51d12366240e1c15ffb3`; tree berisi 272 file terlacak.
- Baseline validasi terbaru: PHPUnit lokal 87 tests / 324 assertions PASS (dilaporkan pemilik proyek); CI run #428 PASS pada MySQL 5.7 dan MariaDB 10.4.
- Dump `ppid (4).sql`: 30 tabel; tabel konten utama kosong. Tidak ada reset konten ulang yang diperlukan berdasarkan dump tersebut.
- Menetapkan `docs/START-POINT-PPID-CMS-v3.0.md` sebagai catatan operasional baseline dan merekonsiliasi `docs/STATUS.md`.
- Mengamankan `scripts/db-reset.ps1`: hanya dapat mereset `ppid_test` dengan sakelar `-Test`; tidak menjalankan seeder aplikasi dan tidak dapat menargetkan database aplikasi.
- Database aplikasi `ppid` tidak diubah.

## 18 Desember 2026 — Koreksi kategori (arsip, digantikan)
- Catatan ini sebelumnya menyebut empat kategori klasifikasi tetap tersedia. Keputusan pemilik proyek yang berlaku: kategori Berkala, Serta Merta, Setiap Saat, dan Dikecualikan tidak diperlukan; tidak boleh di-seed.
- Tabel kategori/FK dipertahankan sementara untuk kompatibilitas sampai desain generic taxonomy diputuskan.

## 18 Desember 2026 — Rekonstruksi baseline seeder CMS v3.0
- Mengoreksi assertion CI dari 24 menjadi tujuh jenis Objek aktif sesuai kontrak Master v3.0.
- Menghentikan penanaman 13 Jenis Konten legacy pada instalasi baru; tabel dan FK tetap tersedia untuk kompatibilitas historis.
- Menghentikan seed 35 halaman dan navigasi mockup v2.4; identitas halaman/slug baru belum lengkap dan navigasi awal menunggu penerimaan modul.
- Menghentikan seed data struktur organisasi mockup yang belum diverifikasi.
- Menghapus tahun statis 2026 dari taxonomy; kategori klasifikasi PPID tidak diperlukan dan tidak di-seed.
- CI #414 PASS pada MySQL 5.7 dan MariaDB 10.4; 85 tes / 314 assertions PASS pada masing-masing engine.
- Tidak menjalankan reset pada database aplikasi dan tidak menghapus data lama.

## 18 Desember 2026 — Koreksi struktur menu awal
- Mengganti daftar menu awal sebelumnya dengan tabel lengkap terbaru dari pemilik proyek.
- Menambahkan lima submenu Program Madrasah: Program Madrasah, Program Kelas Unggulan, Program SRA, Program Adiwiyata, Program Omat.
- Menambahkan menu utama Kontak dengan submenu Kontak dan Kanal Layanan.
- Mempertahankan kode submenu Program Madrasah sebagai belum diberikan; tidak mengarang kode, slug, URL, atau identitas halaman.
- Memperbarui ringkasan status dan acceptance Tahap 4H.
- Dokumentasi saja; tidak mengubah kode, skema SQL, seeder, atau database.

## 18 Desember 2026 — Rekonsiliasi struktur menu dan rencana perbaikan 4B
- Mencatat nama dan hierarki menu/submenu awal yang final dalam `docs/STRUKTUR-MENU-AWAL-WEBSITE.md`.
- Memisahkan struktur final dari atribut teknis yang belum diberikan (slug, URL, identitas sebagian halaman CMS, target tautan).
- Menegaskan navigasi dan Halaman CMS adalah entitas terpisah yang dihubungkan melalui relasi; navigasi tetap dinamis.
- Memperbarui Plan Refactoring: 4B direkonsiliasi pada `halaman_blok`/Library tanpa dua arsitektur aktif; navigasi dan konfigurasi awal masuk Tahap 4H.
- Implementasi 4B commit `86ad1d7` belum diterima; hasil PHPUnit lokal terakhir 73/74 tes dengan satu failure.
- Perubahan dokumentasi saja; tidak ada kode, skema SQL, seeder, atau database yang diubah.


## Tahap 3B — 18 Desember 2026
- Desain model data CMS v3.0 selesai di `docs/DESAIN-MODEL-DATA-v3.0.md`.
- Menetapkan `halaman_blok` dan `halaman_blok_media`, metadata legacy nullable, mapping registry lama, DDL target, urutan patch, backup/rollback, dan 25 skenario tes.
- Tidak ada kode, schema SQL, seeder, atau database yang diubah pada Tahap 3B.


## Tahap 3A — 18 Desember 2026
- Plan Refactoring CMS v3.0 disetujui pemilik proyek.
- Audit teknis repository `main` ditutup dan dicatat di `docs/REPORT-AUDIT-TEKNIS-v3.0.md`.
- Baseline lokal diverifikasi: PHPUnit 72 tests / 241 assertions PASS; database tes `ppid_test` terpisah.
- Tidak ada perubahan kode, skema, seeder, atau database pada Tahap 3A.
- Tahap berikutnya: desain model data dan strategi migrasi (Tahap 3B).


## v3.0 — 18 Desember 2026
- Master CMS v3.0 menjadi acuan normatif baru; dokumen v2.4 yang belum direkonsiliasi menjadi arsip.
- Memisahkan spesifikasi sistem dari rancangan isi website yang disusun pemilik proyek.
- Page Editor berbasis blok: Teks Kaya otomatis pada halaman baru dan gambar inline.
- Objek khusus: CTA, Datatable, Grafik, Statistik, Kalender, Album Foto Google Drive, dan Embed Internal.
- Album Foto memerlukan folder Drive tepercaya dan sinkronisasi otomatis; kontrak link publik lama tidak cukup.
- Embed Internal memakai allowlist origin/subdomain, iframe, CSP, dan pengujian autentikasi.
- Fase 1 mencakup template Landing Page dengan data dummy; data nyata diminta dari pemilik proyek saat Landing Page mulai dikerjakan.
- Reset konten dilakukan setelah audit repository/dump SQL dan Plan Refactoring disetujui.
- Urutan: Master Dokumen → Audit → Plan Refactoring → Implementasi CMS → Pengisian konten website.
- Pola Git standar berubah menjadi main-only.

## v2.4 — 17 Des 2026 (pola CMS, objek khusus, dan urutan Tahap 4)

- Halaman dinamis ditetapkan sebagai kontainer fleksibel ala Page/Post WordPress; isi seed Master Dokumen adalah titik awal yang dapat diedit. Beranda tetap memiliki komposisi slot khusus.
- Jenis Konten menjadi metadata pemetaan lama saja, bukan field wajib, batasan objek, atau penentu render. Skema lama dipertahankan untuk kompatibilitas sampai ada perubahan skema terencana.
- Pustaka Objek membedakan jenis/kemampuan komponen dari instance reusable; editor halaman memakai form terstruktur dan bisa membuat instance atau memilih instance yang ada.
- Jenis objek halaman: Datatable, Grafik, Number Card Content, Kalender; blok dasar: Teks Kaya, Gambar, Tombol. Tree/Bagan tidak didukung; Struktur Organisasi menggunakan gambar resmi.
- Datatable menjadi satu kontainer tabel; “Daftar Pengumuman” adalah nama kumpulan. Dokumen merupakan lampiran item. Profil “dengan dokumen” mewajibkan file tiap item publish; profil “tanpa dokumen” tidak menampilkan field file; tidak ada pilihan mode tabel/daftar.
- SAPA hanya dipakai pada slot Beranda. Grafik manual (batang/garis/pie) dan Number Card Content pada halaman memiliki pilihan warna palet yang mengikuti referensi portal madrasah.
- Tahap 4 dipecah menjadi 4A Metadata Halaman, 4B Editor Halaman & Pustaka Objek, 4C Item Konten, 4D Gambar & Google Drive. Implementasi 4B yang sudah berjalan perlu dinilai ulang terhadap kontrak baru.
- Tidak ada perubahan kode aplikasi, skema, atau data database pada revisi dokumen ini.

## v2.3 — 16 Des 2026 (tampilan Beranda dan lingkungan lokal)

- **Opsi B dipilih** untuk Beranda; file 14 §14.3 diperbarui + §14.8 (kedalaman visual); K49.
- Footer memuat kredit "By : LemahTeles @2026" (Setting `footer_kredit`, file 12/07/14).
- Setting Beranda: tombol hero 1 dan 2 (label + URL).
- PHP lokal ditetapkan 8.2.12 sesuai XAMPP; versi hosting diverifikasi terpisah sebelum deploy. MariaDB lokal 10.4.32.
- File 06/10/15 dan K45 diselaraskan dengan lingkungan lokal; DB lokal `ppid` tercatat kosong pada awal Tahap 1.

## v2.2 — 16 Des 2026 (lingkungan dan alur repo)

- **Tanpa migrasi CI4:** skema = `database/schema.sql` + patch SQL; seeder CI4 idempoten (K43, file 12 §12.7). Larangan 33 dan 36 (file 09) disesuaikan; kalimat "jangan ubah migrasi lama" diganti aturan patch SQL.
- **Kompatibilitas MySQL (lokal) ↔ MariaDB (hosting):** file 12 §12.9; kolom JSON → LONGTEXT (K44).
- **PHP 8.2** lokal dan verifikasi PHP hosting terpisah (K45 direvisi pada v2.3); **PHPUnit** dengan DB tes terpisah, pemetaan T-xx otomatis/manual (file 10 §10.7, K46).
- **PowerShell** lokal, bash di hosting; **file 15 baru** (alur repo, `AGENTS.md`, `db-reset.ps1`, cek lingkungan, deploy) (K47, K48); Tahap 0 ditambahkan.
- Uji akses `/.git/config` ditambahkan (file 06).

## v2.1 — 15 Des 2026 (keputusan pemilik proyek)

- **OQ-16:** hosting hanya `public_html` → file 06 §6.3 menjadi satu struktur (semua di `public_html`) + `.htaccess` berlapis + uji akses file sensitif wajib; larangan 31 (file 09) disesuaikan; K39 diperbarui.
- **OQ-03:** tidak ada halaman Berita → `berita_wp` dihapus dari registry (file 03); paginasi dan `wp_jumlah_berita` dihapus (04, 12, 13); wireframe 14 memakai tautan ke portal WP; K41.
- **Semua default lain disetujui:** K31–K42 berstatus Final; kolom "Blokir" di file 10 dibersihkan; jumlah `jenis_konten` seed = 13.
- OPEN-QUESTIONS diubah menjadi catatan keputusan; sisa 3 data: OQ-21, 22, 23.

## v2.0 — 15 Des 2026 (penyusunan ulang)

### File
| File | Perubahan |
|---|---|
| 00 | **Baru.** Ringkasan 1–2 halaman untuk AI: aturan inti R-01…R-12, peta file, cara kerja, template prompt |
| 01 | Jumlah halaman dipastikan (8 grup, 33 sub-menu, 2 menu langsung, 35 halaman); "Humasy" → "Humas"; DB; prinsip dipindah ke 02 |
| 02 | Larangan dipindah ke 09; prinsip dasar digabung; rezim halaman + hubungan entitas diperbarui (kontainer, URL) |
| 03 | Entitas, kontainer, `objek_diizinkan` per jenis konten, kode objek, `item_konten`; `profil_pejabat` di `fulltext`; `berita_wp` (usulan, nonaktif) |
| 04 | Beranda read-only di manajemen halaman; menu tanpa slug; Cek Link; indeks pencarian; Shield; HTMLPurifier wajib; tambah 4.15 (detail item) dan 4.16 (halaman sistem) |
| 05 | Baris slug menu dihapus; tambah aksi yang sebelumnya hilang (†); aturan K10 dioperasikan |
| 06 | MariaDB 10.4+/MySQL 5.7+; pustaka wajib/opsional; library frontend; struktur folder Varian A/B; `.env`; backup; web-cron |
| 07 | Merujuk file 11; aturan `is_mockup`; daftar periksa go-live; pengecualian 4.H dan 7.F |
| 08 | K1–K30 tetap; tambah K31–K40 (Usulan); tambah P11 |
| 09 | Satu-satunya sumber larangan; 29 butir asli + 9 butir tambahan |
| 10 | Tahap dengan kriteria selesai, 38 skenario uji (T-01…T-38), template prompt; prinsip "tanya" diganti "pakai default" |
| 11 | **Baru.** Konversi Excel: menu, 35 halaman, pemetaan jenis, arahan isi seed, link eksternal |
| 12 | **Baru.** Skema database lengkap, Setting, aturan data, urutan migrasi/seeder |
| 13 | **Baru.** Kontrak Drive (final), WP dan SAPA (asumsi + antarmuka tetap) |
| 14 | **Baru.** Token desain, kerangka UI, menu admin, aksesibilitas (draf default) |
| OPEN-QUESTIONS | **Baru.** 25 butir keputusan terbuka beserta default |
| STATUS | **Baru.** Template progres lintas sesi AI |

### Masalah v1 yang diselesaikan
Excel tidak ikut dokumen; tidak ada skema DB; entitas "Konten" menggantung; folder `.env` kontradiktif; kontrak SAPA/WP kosong; slug menu vs halaman; search di atas file cache; keputusan setengah jadi (Beranda, template, HTMLPurifier); versi DB tidak realistis; makna `data` di audit log; larangan tiga salinan; tidak ada kriteria selesai/rencana uji; prinsip "tanya" vs tujuan "cepat"; tidak ada konteks lintas sesi; desain belum ada; nama file 08 dan typo "Humasy".

### Belum final (butuh Anda)
Lihat `OPEN-QUESTIONS.md`: terutama OQ-03 (Berita), OQ-16 (folder hosting), OQ-21 (verifikasi pejabat), OQ-22 (contoh respons WP/SAPA), OQ-23 (logo/warna).

## v1.0
Master Dokumen asli (file 01–10).


## 18 Desember 2026 — CMS v3.0 Tahap 4A (fondasi awal)
- Menambahkan kontrak tabel `halaman_blok` dan `halaman_blok_media` pada schema serta patch SQL 001.
- Membuat `PageBlockService` untuk pembuatan halaman atomik, blok Teks Kaya/Objek, pengurutan, status aktif, soft delete, dan restore.
- Halaman dinamis baru dibuat dengan satu blok Teks Kaya kosong; metadata Jenis Konten menjadi nullable. Landing Page tidak memperoleh blok otomatis.
- Database aplikasi tidak diubah. Patch SQL belum dijalankan.

## 18 Desember 2026 — Perbaikan verifikasi Tahap 4A
- Memperbaiki pemeriksaan CI agar menghitung 30 tabel dan memverifikasi keberadaan tabel blok serta nullable metadata legacy.
- Mempertahankan nilai `jenis_konten_id = NULL` saat Halaman diperbarui; menambahkan tes regresi dan menyelaraskan tes kontrak.
- Menyelaraskan Master v3.0 dengan keputusan model data Tahap 3B.
- CI run #358 lulus pada MySQL 5.7 dan MariaDB 10.4: 74 tes / 249 assertions pada setiap DB.
- Database aplikasi `ppid` tidak disentuh; patch SQL belum dijalankan.


## 18 Desember 2026 — Tahap 4B (implementasi awal)
- Mengalihkan Page Editor ke `halaman_blok` sebagai sumber kebenaran; editor tidak lagi membaca/menulis `halaman_objek`.
- Menambahkan canvas blok, inserter Teks Kaya/Objek Library, pengeditan Rich Text tersanitasi, reorder, aktif/nonaktif, dan soft delete.
- Memperbaiki pemulihan blok agar status aktif kembali.
- AuditLogger dapat menggunakan koneksi DB yang diinjeksikan.
- Belum acceptance; tes lokal dan CI harus dijalankan sebelum digunakan.


## Tahap 4B — Perbaikan awal Page Editor dan Library
- Memutus penulisan relasi legacy `halaman_objek` dari alur Library baru; penempatan instance menggunakan `halaman_blok`.
- Melindungi objek dari penghapusan bila masih digunakan oleh blok, relasi legacy, atau item konten.
- Menampilkan dampak penggunaan ulang instance dan membatasi jenis Library pada form yang tersedia.
- Menyatukan audit dengan transaksi perubahan Objek dan operasi Page Editor.


## 18 Desember 2026 — Tahap 4B, perbaikan lanjutan
- Menambahkan alur membuat instance Library langsung dari Page Editor dengan konteks halaman kembali yang divalidasi; pembuatan instance tidak otomatis memasang blok.
- Menampilkan daftar halaman yang terdampak ketika instance reusable diedit, termasuk halaman yang sudah soft-deleted.
- Menambah tes Page Editor untuk sanitasi Rich Text, audit ID blok, reorder, aktif/nonaktif, detach tanpa menghapus instance, serta aksi tidak valid.
- Acceptance belum selesai; hasil PHPUnit, CI MySQL/MariaDB, dan browser perlu diverifikasi setelah pull.

## 18 Desember 2026 — Penyelarasan tujuh jenis Objek CMS v3.0
- Menambahkan definisi form dan validasi sumber tepercaya untuk Album Foto Google Drive dan Embed Internal.
- Menambahkan pengaturan allowlist sumber pada Area Super Admin serta pemilih sumber pada form Operator.
- Membatasi Embed Internal pada origin HTTPS dan path prefix yang disetujui; menolak URL arbitrer dan path traversal.
- Memasukkan kedua jenis ke pemilih Objek Page Editor dan menambahkan tes kontrak.
- Sinkronisasi Drive API, renderer publik, iframe/CSP, dan konfigurasi kredensial/subdomain tetap pada tahap integrasi berikutnya.

## 19 Desember 2026 — Tahap 4C: hardening editor dan Media Library

- Menutup celah validasi tautan server-side, memperbaiki pembuatan daftar lintas paragraf, dan mencegah pemulihan arsip media tanpa file gambar fisik yang valid.
- Menambahkan pencarian berdasarkan judul/alt dan paginasi pada Media Library; panel editor memakai pencarian asinkron sehingga tidak memuat ulang konten yang sedang diedit.
- Penyisipan gambar kini memungkinkan pengaturan alt text, caption, alignment, dan lebar.
- Paste dibatasi ke teks biasa dengan pemeliharaan baris baru; drag-and-drop konten eksternal diblokir.
- Menambahkan tes pencarian/paginasi Media Library, pemulihan arsip dengan file hilang, dan kontrak editor.
- CI run #508 lulus pada MySQL 5.7 dan MariaDB 10.4: masing-masing 99 tests / 408 assertions.
- Hardening lanjutan: pemulihan arsip memvalidasi ulang ukuran fisik (maks. 5 MB), dimensi (maks. 6000 × 6000), dan total piksel (maks. 20 MP); tes regresi menolak gambar arsip yang melampaui batas dimensi.
- Commit implementasi terakhir pada saat pembaruan ini: `3e28585fd24db70f497197456d4f031ca7a6aa97`.
- Database aplikasi `ppid` tidak diubah. Tahap 4C belum diterima sampai acceptance browser Super Admin/Operator dilakukan.


## 19 Desember 2026 — Stabilitas regresi 4A–4C dan CI #532
- Memperbaiki fixture otorisasi Super Admin: sesi Operator di-logout sebelum login Super Admin dan memakai record user terpisah yang dibersihkan setelah tes.
- Memulihkan status transaksi strict CodeIgniter setelah dua tes fault-injection menjatuhkan trigger audit; `resetTransStatus()` dipanggil setelah trigger dibuang agar tes berikutnya tidak mewarisi status gagal pada koneksi bersama.
- Memperbaiki resolusi kelas `RuntimeException` pada `HalamanController`.
- CI #532 pada commit `5898687f310eb337e9fc6742389595b77fb9ee61` lulus pada MySQL 5.7 dan MariaDB 10.4: masing-masing 107 tests / 435 assertions.
- AUD-01 sampai AUD-05 lulus CI. Acceptance browser Tahap 4C tetap menunggu; Tahap 4D belum boleh dimulai.
- Database aplikasi `ppid` tidak diubah.


## 19 Desember 2026 — Tahap 4D.2 Datatable
- Menambahkan CRUD Item Konten untuk instance Datatable dengan isolasi `objek_id`, pencarian, paginasi, urutan, status draft/publish, soft delete/pulihkan, dan audit log.
- Menambahkan kontrak konfigurasi judul/pengantar, kolom terkurasi, profil lampiran, dan ukuran halaman. Tidak membuat kategori/tahun seed atau filter statis.
- Profil dokumen mewajibkan lampiran saat publish; profil tanpa dokumen menolak lampiran.
- Renderer bersama dan preview publik tetap dikerjakan pada Tahap 4E.


### Kalender — waktu agenda opsional
- Menambahkan field waktu mulai/selesai opsional pada agenda Kalender, validasi rentang waktu, tampilan daftar agenda, dan patch SQL `002_item_konten_calendar_times.sql`.

## 19 Desember 2026 — Landing Page slot konfigurabel
- Menambahkan urutan/visibilitas slot Beranda yang dikelola melalui Pengaturan Beranda CMS.
- Merender Hero, Akses Layanan, Berita, Statistik, dan Kontak berdasarkan setting; validasi server memakai allowlist dan menjaga Hero tetap pertama.
- Slot Berita/Statistik tetap menampilkan status integrasi yang belum aktif sampai kontrak WordPress/SAPA diverifikasi pada Tahap 4I.
- Tidak menambah atau mengubah skema database.


## 19 Desember 2026 — Tahap 4E: redirect slug dan hardening rute publik
- Public route kini memeriksa tabel `redirect` ketika slug tidak ditemukan sebagai halaman terbit.
- Redirect hanya mengarah satu hop ke slug lokal sederhana yang telah diverifikasi sebagai halaman dinamis berstatus terbit. Target eksternal/protocol-relative, self-loop, kode HTTP yang tidak diizinkan, dan tujuan draft/terhapus ditolak dengan 404.
- Menambahkan tes regresi untuk redirect ke halaman terbit, tujuan draft/terhapus, target invalid, dan self-loop.
- CI run #560 pada commit kode `45cf131674ddd56fd6daadf45817eb10f89e506c` **PASS** pada MySQL 5.7 dan MariaDB 10.4: PHP syntax check dan PHPUnit **129 tests / 541 assertions** pada masing-masing engine.
- Tidak ada perubahan skema atau database aplikasi.


## 19 Desember 2026 — Tahap 4E: renderer Datatable/Kalender dan CI terbaru

- Renderer Datatable publik kini menerapkan pencarian berdasarkan kolom terkonfigurasi, ukuran halaman, paginasi, dan pembatasan pada item terbit. Parameter pencarian/paginasi tiap instance dibuat terpisah.
- Tampilan Datatable menyediakan form pencarian, reset, status hasil kosong, dan navigasi halaman; metadata paginasi diteruskan dari renderer halaman ke view objek.
- Renderer Kalender menampilkan rentang tanggal agenda multi-hari serta rentang waktu jika tersedia.
- Menambahkan tes regresi Datatable (pencarian, paginasi, ukuran halaman, dan item draft tidak tampil) serta Kalender (tanggal mulai/selesai).
- CI run `50465281026` pada commit `406f1547d67c3d5c06e8547ac02e128f96f8d083` **PASS** pada MySQL 5.7 dan MariaDB 10.4. Masing-masing: PHP syntax check lulus dan PHPUnit **131 tests / 557 assertions PASS**.
- Perbaikan fixture tes menggunakan ulang jenis objek yang sudah disediakan seeder sehingga tidak menimbulkan duplikasi kode jenis objek.
- Tidak ada perubahan skema atau database aplikasi `ppid`. Acceptance browser lokal masih diperlukan; Tahap 4E belum dinyatakan selesai.


## 19 Desember 2026 — Perbaikan paste multiline Page Editor
- Memperbaiki pemisahan baris saat paste teks biasa ke Teks Kaya. Sebelumnya JavaScript memisahkan pada karakter literal `\\n`, bukan karakter newline, sehingga teks multiline dapat masuk sebagai satu baris dengan backslash-n.
- Menambahkan assertion kontrak pada `HalamanModuleContractTest` agar pemisah newline tetap benar.
- Perubahan kode: `29b497cc0a4574b0ab2bae0745196e6d966f8856`; tes kontrak: `e99dc5a32d04a8106aee576f0ef51a69ee4ef24e`.
- PHPUnit dan acceptance browser belum dijalankan pada perubahan ini.

## 19 Desember 2026 — Hardening indeksasi halaman simulasi
- Audit renderer menemukan halaman dengan `is_mockup=1` sudah diberi label “Konten simulasi”, tetapi meta robots masih mengikuti pengaturan halaman sehingga berpotensi terindeks mesin pencari.
- Layout publik kini memaksa `noindex,nofollow` untuk seluruh halaman simulasi, selain untuk mode preview. Pengaturan robots halaman tetap berlaku untuk halaman non-mockup.
- Menambahkan assertion kontrak untuk mencegah regresi.
- PHPUnit lokal dan acceptance browser belum dijalankan pada perubahan ini.

## 19 Desember 2026 — Noindex untuk objek simulasi
- Memperluas aturan indeksasi: halaman diberi `noindex,nofollow` jika salah satu objek aktif yang dirender ditandai sebagai simulasi, sekalipun metadata halaman sendiri bukan mockup.
- Mendeteksi status mockup dari objek yang benar-benar terpasang dan dirender; tidak mengubah data atau status publikasi.
- Menambahkan assertion kontrak renderer/layout.
- PHPUnit lokal dan acceptance browser belum dijalankan pada perubahan ini.

## 19 Desember 2026 — Skala Grafik untuk nilai negatif
- Memperbaiki renderer Grafik batang dan garis agar menerima serta memvisualisasikan nilai negatif sesuai validasi input yang memang mengizinkannya.
- Grafik garis memakai skala yang mencakup nol dan menempatkan garis dasar pada posisi nol yang benar.
- Grafik batang memakai sumbu nol di tengah sehingga nilai positif dan negatif terlihat berlawanan arah.
- Menambahkan assertion kontrak renderer untuk skala bertanda.
- Perubahan ini belum diuji PHPUnit lokal dan belum melalui acceptance browser.

## 19 Desember 2026 — Hitungan pemakaian Library Objek
- Menyelaraskan jumlah halaman pemakai dan rincian halaman pemakai agar hanya menghitung blok Objek yang aktif dan belum dihapus.
- Blok nonaktif atau terhapus tidak lagi membuat Library melaporkan pemakaian aktif.
- Menambahkan assertion kontrak untuk kedua query pemakaian.
- Perubahan belum diuji PHPUnit lokal dan belum melalui acceptance browser.

## 19 Desember 2026 — Pembatasan format lampiran Datatable
- Pemilih dan validasi lampiran Datatable kini hanya menerima PDF, DOCX, dan XLSX sesuai kontrak dokumen PPID.
- File gambar atau MIME lain tidak lagi dapat dipasang sebagai lampiran dokumen melalui manipulasi request.
- Menambahkan assertion kontrak untuk daftar MIME yang diizinkan.
- Belum diuji PHPUnit lokal dan belum melalui acceptance browser.

## 19 Desember 2026 — Perlindungan referensi blok nonaktif saat penghapusan Objek
- Memisahkan hitungan pemakaian halaman aktif dari pemeriksaan referensi untuk keamanan penghapusan.
- Penghapusan Objek kini ditolak jika masih ada blok halaman yang belum dihapus, termasuk blok nonaktif yang dapat dipulihkan.
- Referensi item konten tetap menjadi penghalang penghapusan, termasuk item yang diarsipkan agar relasi pemulihan tidak rusak.
- Menambahkan tes kontrak untuk memastikan blok nonaktif tetap melindungi instance reusable.
- PHPUnit lokal dan acceptance browser belum dijalankan pada perubahan ini.

## 19 Desember 2026 — Perbaikan tes referensi Objek nonaktif
- Memperbaiki tes kontrak penghapusan Objek agar memeriksa query di dalam metode `pageReferenceCount()` secara terpisah dan tidak bergantung pada format whitespace/baris kode.
- Assertion tetap memastikan referensi blok yang belum dihapus dihitung tanpa mensyaratkan blok tersebut aktif.
- Ini memperbaiki false negative pada tes; tidak mengubah perilaku aplikasi atau database.
- PHPUnit lokal dan acceptance browser menunggu verifikasi setelah pull.

## 19 Desember 2026 — Audit dampak Objek reusable dan referensi nonaktif
- Daftar halaman terdampak saat mengubah instance Objek kini mencakup seluruh blok yang masih tersimpan, bukan hanya blok aktif.
- Rincian per halaman membedakan jumlah blok aktif dan nonaktif; halaman terhapus tetap ditandai.
- Peringatan dan konfirmasi perubahan juga muncul bila Objek hanya memiliki referensi nonaktif yang masih dapat dipulihkan.
- Hitungan pemakaian aktif tetap hanya menghitung blok aktif sesuai Plan v3.1; pemeriksaan referensi tersimpan tetap menjadi jalur terpisah untuk keselamatan penghapusan dan perubahan.
- Menambahkan tes kontrak untuk dampak referensi nonaktif. PHPUnit lokal dan acceptance browser menunggu verifikasi setelah pull.


## 19 Desember 2026 — Penyelarasan tes kontrak pemakaian Objek
- Memperbarui tes halaman edit Library agar memeriksa penjelasan dampak baru yang membedakan pemakaian aktif dan referensi tersimpan.
- Memperbaiki tes kontrak hitungan: hanya `pageUsageCount()` yang memfilter blok aktif; `pageReferenceCount()` harus tetap menghitung seluruh blok yang belum dihapus untuk keamanan penghapusan.
- Tidak mengubah perilaku aplikasi atau database. PHPUnit dan CI menunggu verifikasi setelah commit ditarik.


## 19 Desember 2026 — Verifikasi lampiran dokumen Datatable
- Pemilih dan validasi server-side lampiran kini hanya menerima PDF/DOCX/XLSX yang aktif dan memiliki `status_link=ok`; tautan yang belum diperiksa atau sudah mati ditolak.
- Menambahkan tes fitur untuk memastikan tautan belum diverifikasi ditolak dan tautan terverifikasi dapat direferensikan oleh item.
- Tidak membuka endpoint dokumen publik atau mengekspos URL Drive; kebijakan izin publikasi dokumen tetap harus dipastikan sebelum fitur tautan/preview publik diaktifkan.
- PHPUnit lokal menunggu verifikasi setelah pull.


## 19 Desember 2026 — Status lampiran pada renderer Datatable
- Renderer Datatable kini membaca status tautan dan status penghapusan file yang direlasikan pada item.
- Kolom lampiran tidak lagi menampilkan klaim umum “Dokumen tersedia” untuk file yang sudah mati, belum terverifikasi, atau dihapus; status ditampilkan sesuai kondisi file.
- URL dan akses dokumen tidak diekspos. Fitur tautan/preview publik tetap menunggu keputusan izin publikasi.
- Menambahkan tes kontrak untuk query dan label ketersediaan lampiran.
- PHPUnit lokal menunggu verifikasi setelah pull.


## 19 Desember 2026 — Batas kolom Datatable ditegakkan server-side
- Validasi konfigurasi Datatable kini menolak request dengan lebih dari 8 kolom, bukan diam-diam memotong kolom setelah batas.
- Menambahkan tes fitur yang mengirim 9 kolom melalui request dan memastikan Objek tidak tersimpan.
- PHPUnit lokal menunggu verifikasi setelah pull.


## 19 Desember 2026 — Filter Library Objek lengkap
- Navigasi filter Library Objek kini menampilkan label yang konsisten untuk seluruh tujuh tipe yang didukung: Button CTA, Datatable, Grafik, Statistik, Kalender, Album Foto Drive, dan Embed Internal.
- Menambahkan tes kontrak agar tipe baru tidak hilang dari navigasi filter Library.

### Perbaikan daftar item dan status lampiran
- Daftar item Manager kini membedakan lampiran terverifikasi, tautan yang belum terverifikasi, file yang dihapus, dan format yang tidak didukung.
- Informasi status berasal dari metadata file; URL file tidak ditampilkan dan tidak membuka akses publik.
- Tes kontrak ditambahkan untuk menjaga konsistensi query dan tampilan status lampiran.

### Penguatan keamanan pratinjau halaman
- Respons preview halaman menambahkan `Pragma: no-cache`, `Expires: 0`, dan `X-Robots-Tag: noindex, nofollow` selain `Cache-Control` privat tanpa penyimpanan.
- Tes fitur memastikan Operator dapat melihat halaman Draft melalui preview, status tetap Draft, dan URL publik tetap 404.


## 19 Desember 2026 — Uji publikasi ulang halaman setelah pemulihan
- Memperluas tes siklus hapus/pulihkan halaman: URL publik harus 404 saat halaman dihapus dan kembali menampilkan halaman setelah dipulihkan dengan status Publish.
- Memastikan status database, akses publik, dan audit log hapus/pulihkan konsisten dalam satu alur fitur.
- Perubahan hanya pada cakupan tes; tidak mengubah data atau perilaku database aplikasi.


## 19 Desember 2026 — Pemisahan pemulihan dan publikasi halaman

- Pemulihan halaman kini selalu mengembalikan halaman ke status Draft, mengabaikan input status dari klien.
- Form daftar Terhapus menampilkan aksi “Pulihkan sebagai Draft”; pemulihan tidak lagi menawarkan pilihan Publish.
- Publikasi ulang dilakukan secara terpisah melalui pengaturan halaman setelah halaman dipulihkan dan diperiksa.
- Tes feature diperbarui untuk memastikan halaman tetap tidak tersedia secara publik setelah pemulihan, lalu kembali tersedia hanya setelah tindakan publikasi terpisah.


## 19 Desember 2026 — Implementasi renderer Embed Internal

- Mengaktifkan renderer iframe responsif untuk Embed Internal hanya ketika kode sumber terdaftar pada allowlist Super Admin dan path lolos validasi registry.
- Menambahkan title aksesibilitas, lazy loading, referrer policy no-referrer, sandbox terbatas, tinggi yang dibatasi 200–2000 px, serta tautan fallback “Buka di tab baru”.
- Halaman publik menambahkan kebijakan CSP frame-src yang dibatasi pada origin HTTPS yang benar-benar dipakai oleh blok Embed Internal pada halaman tersebut.
- Sumber tidak terdaftar atau path di luar prefix tetap menghasilkan empty state tanpa membocorkan path tersimpan.
- Menambahkan tes fitur renderer aktif, kebijakan frame-src, dan validasi registry.
- Kompatibilitas frame-ancestors, X-Frame-Options, cookie/session lintas origin, dan otorisasi aplikasi tujuan tetap memerlukan pengujian pada subdomain target sebelum objek digunakan untuk data terbatas atau dipublikasikan.
- CI #1022 lulus pada MySQL 5.7 dan MariaDB 10.4: masing-masing 166 tests / 853 assertions; acceptance browser belum dilakukan.


## 19 Desember 2026 — Perbaikan preservasi cache lokal WordPress

- Sinkronisasi metadata artikel kini mempertahankan override gambar lokal (gambar yang dikelola CMS) saat metadata WordPress diperbarui; artikel baru tetap memulai tanpa override lokal.
- Snapshot WordPress nonkosong yang hanya lolos validasi sebagian kini ditolak dan cache terakhir dipertahankan. Ini mencegah satu respons parsial/malformed menghapus artikel lain dari cache.
- Validasi tetap membedakan snapshot kosong yang sah dari respons tidak valid.
- Menambahkan tes unit preservasi gambar lokal dan kontrak penolakan snapshot parsial.
- CI #1023 lulus pada MySQL 5.7 dan MariaDB 10.4: masing-masing 167 tests / 859 assertions.


## 19 Desember 2026 — Validasi referensi navigasi server-side

- Validasi menu kini menolak referensi halaman yang tidak ada, sudah dihapus, atau bukan halaman dinamis/Landing Page yang valid.
- Validasi sub-menu kini mewajibkan menu induk yang masih tersimpan dan halaman dinamis yang belum dihapus; halaman Landing Page tidak dapat dipakai sebagai tujuan sub-menu.
- Nilai urutan dibatasi ke bilangan bulat nonnegatif dan status aktif hanya menerima 0/1.
- Menambahkan tes kontrak untuk memastikan pemeriksaan referensi dilakukan server-side, bukan hanya melalui opsi pada form.
- CI #1027 lulus pada MySQL 5.7 dan MariaDB 10.4: masing-masing 168 tests / 865 assertions.


## 19 Desember 2026 — Perlindungan target allowlist integrasi

- Pengaturan Integrasi kini menolak penghapusan kode sumber atau perubahan folder ID Google Drive yang masih direferensikan instance Album Foto.
- Pengaturan Integrasi juga menolak penghapusan atau perubahan origin/path-prefix Embed Internal yang masih direferensikan instance Embed.
- Referensi pada instance Objek yang soft-deleted tetap diperhitungkan agar proses restore tidak mengubah tujuan tanpa sengaja.
- Label sumber tetap boleh diperbarui karena tidak mengubah identitas target.
- Menambahkan tes unit perubahan referensi registry dan kontrak controller.
- CI #1031 lulus pada MySQL 5.7 dan MariaDB 10.4: masing-masing 170 tests / 875 assertions.


## 19 Desember 2026 — Fondasi adapter read-only Google Drive API

- Menambahkan kontrak `DriveAccessTokenProviderInterface` agar metode autentikasi dapat dipilih dan diuji terpisah dari adapter API.
- Menambahkan `GoogleDriveApiClient` untuk membaca metadata gambar dari folder yang sudah lolos allowlist; mendukung pagination dan metadata terbatas.
- Adapter menolak ID folder/file yang tidak valid, respons API malformed/non-2xx, dan redirect HTTP; endpoint API tetap host Google yang ditetapkan.
- Pemeriksaan izin publik hanya meloloskan permission eksplisit `type=anyone, role=reader`. Akses domain atau commenter tidak dianggap izin publikasi.
- Transport dan token provider dapat diinjeksi untuk pengujian tanpa kredensial atau koneksi Google sungguhan.
- Belum ada token provider produksi, penyimpanan snapshot, proxy gambar, sinkronisasi terjadwal, atau renderer galeri. Placeholder publik tetap dipertahankan sampai seluruh kontrol tersebut tersedia.
- CI #1034 lulus pada MySQL 5.7 dan MariaDB 10.4: masing-masing 175 tests / 892 assertions.


## 19 Desember 2026 — Provider OAuth service account Google Drive

- Menambahkan implementasi opsional `GoogleServiceAccountTokenProvider` di balik kontrak token provider.
- Provider membuat JWT RS256 dengan scope read-only Drive, menukar assertion pada endpoint OAuth Google yang tetap, dan memakai token hanya di memori proses hingga mendekati kedaluwarsa.
- File JSON kredensial dibaca dari `PPID_GOOGLE_DRIVE_SERVICE_ACCOUNT_FILE`, harus berada di luar repository, dibatasi ukurannya, dan tidak pernah disalin ke database atau log.
- Pengujian menggunakan RSA key sementara dan transport palsu; tidak ada koneksi Google sungguhan atau secret yang digunakan dalam CI.
- Provider belum diaktifkan pada aplikasi dan bukan keputusan final metode autentikasi produksi. Folder sharing, izin publikasi, cache/proxy, dan hosting tetap harus diverifikasi.
- CI #1036 lulus pada MySQL 5.7 dan MariaDB 10.4: masing-masing 179 tests / 911 assertions.


## 20 Desember 2026 — Snapshot ulasan SAPA pada Landing Page

- Sinkronisasi SAPA memvalidasi dan menyimpan daftar `terbaru` ke tabel snapshot `sapa_ulasan` bersama metrik agregat dalam transaksi.
- Renderer statistik menampilkan 6 ulasan terbaru dari snapshot lokal, termasuk nama tampilan, layanan, rating, komentar, dan waktu; seluruh konten di-escape.
- Ditambahkan skema fresh dan patch aditif 005. Database lokal tidak diubah dan patch belum dijalankan.
- Konfigurasi berita WordPress tetap 6 posting terbaru dari semua kategori.
- PHPUnit/CI dan acceptance browser belum diverifikasi untuk perubahan ini.


## 20 Desember 2026 — Akses sinkronisasi untuk Operator dan pengelolaan sumber tepercaya

- Menambahkan aksi POST sinkronisasi manual WordPress Matsafour dan SAPA yang dapat dijalankan Super Admin maupun Operator.
- Halaman pengaturan WordPress/SAPA dapat dibuka Operator dalam mode baca-saja; tombol sinkronisasi tetap aktif. Perubahan endpoint dan parameter integrasi tetap dibatasi untuk Super Admin.
- Menggabungkan registry sumber Google Drive dan Embed Internal dalam halaman Sumber Tepercaya yang dapat dikelola Super Admin dan Operator.
- Menambahkan tautan navigasi sinkronisasi untuk Operator dan dokumentasi batas kewenangan.
- CI/acceptance browser belum dinyatakan lulus.


## 20 Desember 2026 — Penyempurnaan tampilan SAPA

- Menampilkan seluruh rincian layanan SAPA dan memformat slug sumber menjadi label yang mudah dibaca.
- Menambahkan styling daftar ulasan terbaru.
- Renderer tetap kompatibel ketika patch tabel snapshot ulasan belum diterapkan; daftar ulasan sementara kosong, sementara bagian halaman lainnya tetap dapat ditampilkan.


## 20 Desember 2026 — Audit dan penyempurnaan integrasi

- Validasi SAPA diperketat dengan rekonsiliasi total ulasan, sebaran bintang, dan jumlah per layanan sebelum snapshot diperbarui.
- Tes unit SAPA disesuaikan dengan kontrak ulasan publik terbaru dan memastikan hanya field publik yang disimpan.
- Sinkronisasi WordPress mengikuti nilai jumlah posting beranda 1–24 sebagaimana pengaturan CMS.
- Panel integrasi menampilkan status percobaan terakhir, waktu sinkronisasi sukses terakhir, serta pesan kegagalan.
- CI #1179 dibatalkan saat Composer install; lint dan PHPUnit belum dijalankan.

- Audit CI #1187 menemukan hitungan ekspektasi objek/blok belum mencakup seluruh spesifikasi seeder. Rekonsiliasi `PpidPagesSeeder` menghasilkan 45 objek dan 80 blok (35 Teks Kaya + 45 Objek). Workflow kini membandingkan jumlah baris setelah seed pertama dan kedua untuk membuktikan idempotensi, kemudian memeriksa hitungan final. Commit `50a887e`; hasil CI baru masih menunggu.

## 20 Desember 2026 — Batas tampilan SAPA lima layanan teratas

- Mengoreksi aturan tampilan Landing Page: rincian layanan SAPA diurutkan berdasarkan rating rata-rata tertinggi, lalu jumlah ulasan sebagai pemecah nilai seri, dan dibatasi maksimal lima layanan.
- Snapshot sumber tidak dipangkas; batas lima hanya diterapkan pada dataset presentasi publik.
- Tes kontrak diperbarui untuk memastikan pengurutan dilakukan sebelum `array_slice(..., 0, 5)` dan jumlah yang dilaporkan sesuai daftar yang ditampilkan.
- Perubahan ini membatalkan perubahan sebelumnya yang meneruskan seluruh layanan ke tampilan publik; keputusan tampilan mengikuti kebutuhan produk.
- CI/PHPUnit belum dikonfirmasi pada saat pencatatan.

## 20 Desember 2026 — Koreksi batas tampilan SAPA dan atomisitas retensi Activity Log

- Landing Page SAPA kembali dibatasi maksimal lima layanan teratas; urutan berdasarkan rating rata-rata lalu jumlah ulasan. Snapshot integrasi tetap menyimpan seluruh layanan valid.
- Purge Activity Log kini menghapus catatan lama dan mencatat peristiwa retensi dalam satu transaksi. Jika pencatatan audit gagal, penghapusan dibatalkan.
- Tes akses Operator memastikan Activity Log penuh dan aksi purge hanya dapat dilakukan Super Admin.
- CI/PHPUnit belum dikonfirmasi untuk rangkaian perubahan ini.

## 20 Desember 2026 — Koreksi penghitungan Super Admin

- Mengganti join penghitungan Super Admin agar sesuai skema CodeIgniter Shield yang dipakai proyek: `auth_groups_users.group`, bukan tabel `auth_groups`/kolom `group_id`.
- Hanya akun aktif dan belum soft-delete yang dihitung sebagai Super Admin aktif.
- Menambahkan tes regresi dengan akun aktif, nonaktif, dan soft-deleted.
- CI/PHPUnit belum dikonfirmasi untuk commit ini.


- 20 Desember 2026: mencegah race condition pemasangan Objek terhadap penghapusan Halaman dengan row lock pada Halaman dalam transaksi; tes kontrak ditambahkan. Menunggu CI terbaru.
- Page Editor kini mengunci baris induk Halaman sebelum menjalankan semua mutasi blok, sehingga operasi editor terserialisasi terhadap soft-delete Halaman; tes kontrak ditambahkan.


- 20 Desember 2026: memperketat pemulihan Menu/Sub-menu dengan penanda kepemilikan cascade, validasi dan row lock referensi navigasi; mencegah soft-delete Halaman yang masih dipakai navigasi; pemulihan Objek memvalidasi sumber Drive/Embed dan jenis registry.
- Audit lanjutan: menyeragamkan urutan row lock navigasi (Menu → Halaman → Sub-menu) dan memperbaiki normalisasi path Windows pada skrip upgrade SQL.


## 20 Desember 2026 — Serialisasi perubahan sumber integrasi dan Objek

- Memperbaiki kesalahan sintaks Throwable pada pemulihan Menu yang menghentikan PHP syntax check.
- Menambahkan row lock bersama pada jenis Objek Drive/Embed untuk menyerialisasi perubahan allowlist dengan pembuatan/perubahan Objek.
- Pemeriksaan apakah sumber masih direferensikan dipindahkan ke dalam transaksi penyimpanan Settings; Objek membaca allowlist setelah memperoleh lock jenisnya.
- Menambahkan tes kontrak untuk memastikan lock diperoleh sebelum validasi dan mutasi.
- CI untuk commit terakhir masih harus dikonfirmasi pada MySQL 5.7 dan MariaDB 10.4.


## 20 Desember 2026 — Konsistensi snapshot Album Foto Google Drive

- Menambahkan advisory lock per sumber untuk mencegah sinkronisasi album yang sama berjalan tumpang tindih.
- Snapshot hanya diterbitkan setelah lock jenis Objek diperoleh dan identitas folder dibaca ulang dari Settings; perubahan sumber selama remote read membatalkan snapshot.
- Restore Objek kini memperoleh lock jenis sebelum lock Objek dan validasi sumber Drive/Embed.
- Menambahkan tes untuk penolakan snapshot usang, lock sinkronisasi, dan urutan lock restore. CI masih menunggu.


## 20 Desember 2026 — Konsistensi status Jenis Objek dan riwayat Drive

- Menyamakan aturan `jenis_objek.aktif` pada attach, edit, restore blok, dan renderer publik.
- Restore blok Objek dibuat transaksional dengan lock halaman, jenis, instance, dan blok dalam urutan yang konsisten.
- Riwayat sinkronisasi Drive kini menyimpan `folder_id`; panel operator membatasi status foto dan riwayat pada folder aktif. Ditambahkan patch database idempotent 008 dan integrasi ke skrip upgrade.
- Tes kontrak dan feature ditambahkan untuk jenis nonaktif, restore blok, dan identitas folder sinkronisasi.


## 20 Desember 2026 — Penyelarasan konfigurasi Jenis Objek

- Datatable mendapat opsi tampilan tabel/kartu untuk berita WordPress; konfigurasi legacy `mode_aksi` dan `sumber` yang tidak dipakai dibersihkan dari default/editor; `profil_dokumen` dipertahankan karena dipakai modul Item Konten.
- Album Foto menerapkan jumlah kolom grid dan tidak lagi menampilkan opsi cache yang belum diimplementasikan.
- Grafik menerapkan tinggi visual; Embed Internal mematuhi opsi tampilkan tautan.
- Tes ditambahkan untuk konfigurasi Datatable dan kontrak editor-renderer.


## 20 Desember 2026 — Serialisasi Item Konten dan Media Library

- Item Konten mengunci jenis dan instance Objek sebelum mutasi; pengelolaan ditolak untuk jenis Objek nonaktif.
- Lampiran Item dikunci sebelum insert/update/restore, dan Item dikunci saat perubahan statusnya.
- Media Library mengunci file sebelum pemeriksaan referensi; Rich Text dan pengaturan logo/favicon memakai lock file yang sama saat menambah referensi.
- Mempertahankan `profil_dokumen` sebagai kontrak aktif Item Konten; hanya opsi Datatable yang benar-benar tidak digunakan yang dibersihkan.


## 20 Desember 2026 — Penutupan referensi Media Library

- Penghapusan media kini melindungi referensi Settings logo, favicon, background Hero Landing Page, dan Open Graph.
- Settings mengunci file ketika menambah referensi; SEO Open Graph mendukung URL HTTP(S) atau media lokal `/media/ID`.
- Menyamakan dukungan MIME pada picker, validasi, renderer, dan restore: JPEG, PNG, GIF, WebP; favicon PNG.


## 20 Desember 2026 — Konsistensi editor, media, dan CSP

- Page Editor memfilter pilihan Objek berdasarkan status aktif jenis Master dan menandai blok lama yang memakai jenis nonaktif.
- Daftar Objek menampilkan status efektif berdasarkan status instance dan jenis Master.
- Rich Text create/update/restore mengunci Media Library; referensi gambar duplikat tetap dicatat.
- Renderer Grafik, Statistik, Album Foto, dan Page Editor media picker diselaraskan dengan CSP tanpa inline style attributes.
- Embed Internal mempertahankan tautan buka-tab untuk konfigurasi legacy yang belum memiliki `tampilkan_tautan`.
- CI MySQL 5.7 dan MariaDB 10.4 lulus pada commit `3ff9801435202f904ca05849011c8209df7c18f7`.


## 20 Desember 2026 — Perbaikan section kosong dan kartu CTA Landing Page

- Renderer menghapus heading Program Madrasah jika halaman tujuan belum publish dan bukan mockup.
- Renderer menyaring kartu Statistik Madrasah tanpa nilai atau dengan keterangan simulasi/dummy/placeholder; heading ikut dihilangkan bila tidak ada kartu valid.
- Heading/konten kontak lama pada Rich Text tidak lagi diduplikasi dengan section kontak dari Settings.
- Wrapper CTA diberi kelas `object-card` agar selector stylesheet Landing Page cocok dengan markup.
- Regression assertion ditambahkan untuk kontrak wrapper CTA.
- File: `app/Services/PageRendererService.php`, `app/Views/public/objects/tombol_cta.php`, `tests/feature/PublicPageRenderingTest.php`.
- Commit: `af0b07df105ddbdaa727fcfd5ce76aca0f664bf3`, `2a1add4fd82b560cefb9b9b2b3724041209d3e48`, `4e7a0eb6ccd7d6b134436c7c9edebcb80e7acffa`.
- PHPUnit, CI, browser acceptance belum dikonfirmasi; database aplikasi tidak disentuh.

## 21 Desember 2026 — Revisi visual publik A–F (Master CMS v3.5)

- Master CMS v3.5 menetapkan ZIP `mtsn4jombang-portal.zip` sebagai acuan visual: deep green, green, emerald, mint, glass surface, border translucent, dan karakter pill/outline.
- SAPA publik memakai panel glassmorphism; metadata snapshot/stale dan catatan peringkat layanan tidak ditampilkan kepada pengunjung, sementara metadata sinkronisasi tetap tersedia secara internal.
- Tombol CTA diperhalus menjadi pill dengan gradient emerald, soft shadow, hover/focus yang jelas.
- Section Landing Page dipisah secara visual melalui wrapper, spacing, latar, dan komposisi responsif.
- Shell header, navigasi, dan footer publik diseragamkan untuk Landing Page dan halaman dinamis.
- Navigasi publik diperbarui dengan dropdown dan menu mobile yang dapat dioperasikan keyboard/touch.
- Animasi reveal ringan berbasis IntersectionObserver; menghormati `prefers-reduced-motion` dan konten tetap tampil tanpa JavaScript.
- Tidak ada perubahan schema database, data konten, angka statistik, atau URL layanan dalam revisi ini.

## 2026-12-21 — Preview operator Embed HTML dipisahkan dari endpoint publik
- Menambahkan endpoint preview khusus manager yang dilindungi filter session, PPID session, dan role Super Admin/Operator.
- Preview dapat menampilkan file HTML milik instance nonaktif yang belum dihapus; endpoint publik tetap mensyaratkan instance dan jenis aktif.
- Preview dan asset publik menggunakan validasi file yang sama, CSP sandbox, serta cache no-store; form Objek menggunakan route preview manager.
- Menambahkan regression contract untuk otorisasi, cache, dan CSP. Empty state Library Objek di Page Editor diringkas agar tidak berulang.
- Commit: a906f24, 872aff8, 4da044f, a3c3c2f, 53a817a.
- CI untuk regression test sedang menunggu hasil; browser acceptance belum dilakukan.

## 2026-12-21 — Revisi tampilan publik R01–R13

- Lebarkan panel ulasan terbaru SAPA, rapikan blockquote, dan perbaiki warna rating.
- Perbaiki aturan submenu agar dapat tertutup kembali setelah tombol diklik.
- Tingkatkan kontras section Statistik Madrasah dan ukuran teks panel SAPA; ulasan dapat digeser horizontal pada layar kecil.
- Hilangkan bingkai ganda kartu berita dan pusatkan kartu layanan pada baris yang tidak penuh.
- Format tanggal berita dalam bahasa Indonesia dan batasi nomor paginasi yang ditampilkan.
- Batasi lebar paragraf halaman dinamis, tambahkan breadcrumb berdasarkan navigasi CMS, dan tampilkan identitas header pada halaman 404.
- Perbarui cache-busting stylesheet. Tidak mengubah data SAPA, urutan section, header utama/SPMB, atau database.
- PHPUnit dan browser visual acceptance belum dijalankan pada sesi perubahan ini.

## 2026-12-21 — Sitemap dan koreksi SEO Beranda

- Menambahkan sitemap dinamis untuk Beranda dan halaman CMS yang benar-benar dapat diindeks, serta mengumumkannya melalui robots.txt.
- Memperbaiki prioritas judul/deskripsi SEO global untuk Beranda.
- Menyamakan MIME Open Graph dengan gambar pilihan dan menghapus metadata dimensi yang sebelumnya dipatok tanpa memeriksa gambar.
- Menambahkan regression contract untuk infrastruktur SEO.

