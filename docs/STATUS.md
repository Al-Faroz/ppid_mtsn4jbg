## 21 Desember 2026 — Pemilih visual gambar SEO Open Graph
- Pengaturan SEO OG Default kini memakai dropdown Media Library, thumbnail pratinjau, opsi URL eksternal, dan pilihan fallback bawaan. Admin tidak perlu mengetahui ID media.
- Nilai media tetap disimpan dalam format `/media/ID`; validasi server untuk media aktif bertipe gambar tetap digunakan. Deploy dan uji simpan di hosting masih diperlukan.


## 21 Desember 2026 — Social preview default (Open Graph)
- Public layout selalu menyediakan fallback `og:image` ke endpoint raster PNG `/seo/og-image.png` ketika pengaturan `seo_og_default` kosong; URL gambar dari pengaturan tetap menjadi prioritas.
- Menambahkan metadata `og:image:secure_url`, MIME type, dimensi 1200×630, dan `twitter:image` agar crawler WhatsApp/social mendapat petunjuk gambar yang eksplisit.
- Endpoint menghasilkan PNG 1200×630 dan dapat di-cache 24 jam. Memerlukan ekstensi PHP GD pada hosting.
- Preview belum diverifikasi pada WhatsApp Sharing Debugger; cache WhatsApp dapat mempertahankan hasil lama.

## 21 Desember 2026 — Jembatan data WordPress untuk Embed HTML\n- Menambahkan endpoint baca publik `/api/public/wordpress-news` yang mengambil data hanya dari snapshot lokal `wp_cache_post`; pencarian dibatasi 100 karakter, halaman 1–100, dan maksimal 24 artikel per halaman.\n- Menambahkan bridge postMessage pada shell publik PPID. Bridge hanya melayani pesan dari iframe Embed HTML PPID yang ditandai renderer, lalu mengambil endpoint same-origin dengan kredensial same-origin.\n- Iframe tetap sandbox `allow-scripts` tanpa `allow-same-origin`; `connect-src 'none'` tetap dipertahankan. Tidak ada akses browser langsung ke REST API WordPress.\n- File `berita-wordpress.html` perlu menggunakan protokol `ppid:wordpress-news:request`; versi yang disesuaikan disediakan terpisah. Perbaikan lanjutan: renderer iframe sebelumnya belum memasang class penanda yang dipakai bridge sehingga request dari iframe diabaikan; class `embed-html-frame` kini dipasang pada iframe publik. CI dan browser acceptance produksi belum dijalankan.\n\n## 21 Desember 2026 — Penyegaran Dashboard Administrasi R1
- Identitas sidebar disederhanakan dari “PPID MTsN 4” menjadi “MTsN 4”.
- Ikon navigasi sidebar diganti dengan Boxicons yang konsisten untuk Dashboard, Halaman, Hero, Objek, Media, integrasi, administrasi, dan pengaturan.
- Hierarki judul, jarak, kartu ringkasan, hover, header kartu, tabel aktivitas, dan breakpoint layar kecil dirapikan melalui stylesheet admin.
- Tidak mengubah data, rute, hak akses, atau alur modul.
- Browser visual acceptance belum dilakukan.

## 21 Desember 2026 — Paste berformat Word/Excel pada Teks Kaya
- Kebijakan paste yang sebelumnya memaksa semua clipboard menjadi `text/plain` diganti dengan pembacaan `text/html` terlebih dahulu dan fallback ke teks biasa.
- HTML clipboard dibangun ulang melalui allowlist semantik: paragraf, heading, format inline, daftar, tautan aman, serta struktur tabel (`table`, `thead`, `tbody`, `tfoot`, `tr`, `th`, `td`, `rowspan`, `colspan`). Ini mempertahankan tabel salinan Excel dan format dasar Word tanpa membawa style Office.
- Span Office hanya dipetakan ke strong/em/u berdasarkan properti tipografi aman; class, style, atribut event, elemen aktif, iframe, gambar/asset clipboard, dan URL berbahaya tidak diteruskan. Gambar tetap harus melalui Media Library.
- Menambahkan regression contract untuk memastikan jalur HTML clipboard, allowlist tabel/format, dan penolakan elemen aktif tersedia.
- Batas: belum menjanjikan konversi sempurna seluruh fitur khusus Office (mis. SmartArt, komentar, track changes, rumus/format angka Excel, dan gambar clipboard). Browser paste acceptance Word/Excel dan CI masih harus dijalankan.

## 21 Desember 2026 — Perbaikan responsif halaman publik R1
- Menghapus pembatas lebar 72ch yang membuat paragraf, daftar, dan kutipan halaman dinamis hanya memakai kolom sempit pada desktop.
- Konten Teks Kaya kini mengikuti lebar area halaman; tabel Teks Kaya dapat digeser horizontal tanpa memaksa seluruh halaman melebar.
- Tabel Datatable diberi lebar minimum terukur di dalam wrapper scroll; scrolling horizontal dioptimalkan untuk touch pada tablet dan ponsel.
- Penyesuaian jarak, ukuran teks, padding kartu, dan gutter diterapkan pada breakpoint tablet/mobile serta layar kecil.
- Cache-busting stylesheet publik diperbarui. Perubahan berlaku pada shell publik bersama, bukan satu halaman tertentu.
- Belum ada browser visual acceptance desktop/tablet/mobile atau hasil CI pada commit ini; jangan menyatakan tampilan final sebelum pemeriksaan aktual.

## 21 Desember 2026 — Penambahan fitur tabel pada Teks Kaya

- Toolbar Teks Kaya kini menyediakan aksi **＋ Tabel**.
- Operator dapat menentukan jumlah baris (1–20) dan kolom (1–10); editor menyisipkan tabel HTML semantik dengan baris header (`thead/th`) dan isi (`tbody/td`) pada posisi kursor.
- Kursor dipindahkan ke sel isi pertama agar pengetikan dapat langsung dilanjutkan. Perubahan masuk ke riwayat undo/redo dan tersimpan melalui alur Simpan Teks yang sudah ada.
- Batasan saat ini: pengaturan struktur tabel lanjutan (tambah/hapus baris/kolom, merge cell, dan styling per sel) belum disediakan. Browser acceptance dan CI belum dijalankan dalam sesi ini.

## 21 Desember 2026 — Audit fondasi Teks Kaya terhadap Master CMS v3.7

- CI commit `971b609fbc6bd0cc1d64b14a45de7198599c2d8a` lulus pada MariaDB 10.4 dan MySQL 5.7.
- Audit statis Page Editor, `PageBlockService`, `composer.json`, dan Master CMS §5.6 menunjukkan fondasi saat ini masih native `contenteditable` + DOM Range. Fitur dasar, simpan eksplisit, sanitasi server-side, dan relasi Media Library sudah ada.
- Gap V2 yang belum terpenuhi: H1/H4–H6 lengkap, strike/sub/sup/inline code, token tipografi, nested list, undo/redo, galeri, tabel visual, video/audio aman, group/columns/spacer/accordion, inserter/outline/duplicate/transform, rich paste tersanitasi, drag/drop terkontrol, dan acceptance aksesibilitas/browser.
- Keputusan: tidak menambah toolbar secara kosmetik dan tidak migrasi langsung. Pertahankan konten HTML lama; lakukan POC terisolasi Tiptap/ProseMirror dan Quill 2 dengan aset lokal, schema, adapter legacy, sanitizer, dan renderer sebagai kriteria pembanding.
- Audit lengkap: `docs/EDITOR-RICH-TEXT-AUDIT-v3.7.md`. Dokumen evaluasi v3.0 ditandai sebagai arsip historis.
- Batas: audit statis saja. Browser acceptance, uji visual desktop/tablet/mobile, dan pemeriksaan konten produksi belum dilakukan.
- Berikutnya: Tahap A kontrak konten + fixture legacy; setelah itu POC editor terisolasi. Jangan mengaktifkan editor baru di Page Editor sampai acceptance round-trip dan keamanan lulus.

## 21 Desember 2026 — Penyederhanaan Embed HTML menjadi satu file mandiri
- Keputusan produk: Embed HTML V1 menerima tepat satu file .html per Objek; ZIP, direktori, arsip, dan unggahan multi-file tidak digunakan.
- File disimpan di luar public pada writable/uploads/html-embeds/{object-id}/{version}.html. Metadata mencatat versi, nama file, ukuran, SHA-256, waktu unggah, dan status.
- Upload dibatasi 5 MB. CSS/JavaScript inline dan data URI diperbolehkan; dependensi eksternal, koneksi jaringan, form submission, popup, dan navigasi top-level diblokir melalui CSP serta iframe sandbox.
- Form Manager, controller upload, controller publik, renderer, route, dan Master CMS v3.6 diselaraskan dengan kontrak satu file. Handler ZIP lama dihapus.
- File versi lama dipertahankan agar pergantian dapat dipulihkan; backup wajib mencakup writable/uploads/html-embeds.
- Verifikasi PHPUnit, PHP lint, CI MySQL/MariaDB, dan browser preview masih menunggu. Jangan pull sebelum CI terbaru selesai.

## 21 Desember 2026 — Revisi identitas header publik dan tombol SPMB
- **Tujuan dan gejala:** Header publik masih menampilkan identitas lama "PPID MTsN 4 Jombang" / "MTsN 4 Jombang" dan penanda teks "PPID", sedangkan kebutuhan terbaru meminta identitas portal dan akses SPMB yang jelas.
- **Akar masalah:** `app/Views/public/layout.php` merender nama header dari Settings dan menampilkan `PPID` sebagai elemen non-interaktif; stylesheet hanya memberi gaya label transparan.
- **Perubahan:** Identitas header publik kini ditetapkan sementara sebagai **MTsN 4 JOMBANG** dan **Portal Informasi Terpadu**. Label PPID diganti tautan tombol **SPMB** ke `https://spmb.mtsn4jombang.org/`, dibuka pada tab baru dengan `rel="noopener noreferrer"`. Tombol memakai latar merah `#dc2626`, teks putih, hover/focus state, dan ukuran responsif. Cache-busting stylesheet diperbarui. Regression contract ditambahkan untuk teks, URL, atribut keamanan, dan warna tombol.
- **File berubah:** `app/Views/public/layout.php`, `assets/css/public-site.css`, `tests/unit/LandingPageContractTest.php`, `docs/STATUS.md`, `docs/CHANGELOG.md`.
- **Commit implementasi:** `c8d506068b082624f59c006181fc6a0f3f11dd30`.
- **Verifikasi:** Perubahan kode dan regression contract telah dikirim ke branch `main`. PHPUnit, PHP lint, CI, dan browser visual belum dijalankan/diverifikasi dalam sesi ini.
- **Belum diverifikasi:** Screenshot desktop/mobile pada browser aktual; hasil workflow CI setelah commit; navigasi SPMB pada perangkat nyata.
- **Berikutnya:** Sinkronkan `main`, jalankan tes sesuai `10-panduan-kerja-ai.md`, lalu periksa header pada desktop dan mobile sebelum menyatakan acceptance.

## 21 Desember 2026 — Rebuild menyeluruh frontend publik (CSS + PHP/HTML)
- Screenshot setelah patch CSS membuktikan override bertahap tidak dapat dipercaya: judul section, kartu, dan konten halaman saling menimpa. Penyebab sistemik adalah stylesheet publik 108 KB dengan banyak lapisan historis, struktur renderer yang menggabungkan blok secara implisit, dan navigasi dengan pola kontrol bawaan.
- Rebuild dilakukan pada sistem tampilan publik bersama, bukan Landing Page saja. assets/css/public-site.css ditulis ulang sebagai design system global; assets/css/landing-page.css ditulis ulang sebagai komposisi Landing Page saja. Seluruh halaman publik/dinamis kembali memakai satu shell header, menu, konten, dan footer.
- View yang ditulis ulang: layout.php, navigation.php, page.php, landing_hero.php, landing_contact.php, landing_empty.php, not_found.php, serta renderer Statistik, CTA, dan Embed Internal.
- page.php sekarang menggunakan grid section terisolasi untuk Landing Page dan alur satu kolom stabil untuk halaman dinamis. Wrapper objek memiliki konteks layout jelas; tidak bergantung pada selector warisan .page-content > .page-block-wrap.
- Navigasi publik diganti dengan kontrol submenu tombol semantik, state ARIA, desktop dropdown, mobile collapse, klik di luar, dan Escape. Struktur, nama, urutan, serta URL tetap bersumber dari Menu CMS.
- SAPA tetap menggunakan snapshot yang tersedia; KPI, sebaran, dan layanan ditata ulang. Metadata operasional snapshot tidak ditampilkan pada panel publik. Statistik Madrasah memakai angka dan satuan inline.
- Halaman dinamis memakai shell dan stylesheet yang sama, dengan H1/ringkasan dan objek dalam alur satu kolom. Tidak ada perubahan database, konten, URL, atau integrasi.
- Regression tests tampilan diselaraskan dengan kontrak baru. CI final masih perlu dipastikan; browser visual acceptance belum dapat dilakukan dari GitHub. Sinkronkan lalu kirim screenshot desktop dan mobile untuk validasi akhir.
- HEAD implementasi terbaru: akan diperbarui setelah commit format CSS dan tes akhir. Perbaikan lanjutan: sinkronisasi newline CSS, kompatibilitas kontrak SEO/preview, dan pembaruan regression test navigasi. PHP syntax check lulus; CI PHPUnit terakhir menemukan dua kontrak test lama yang telah diperbaiki. CI final pada HEAD terbaru harus dikonfirmasi sebelum acceptance.

## 21 Desember 2026 — Pembersihan panel section dan padding objek
- Screenshot terbaru menunjukkan panel hijau/mint besar berasal dari CSS wrapper `.landing-section`: background gradient, border, shadow, dan padding diterapkan ke kelompok heading + objek, sehingga menciptakan panel luar yang tidak diperlukan.
- CSS lama yang menargetkan `.page-content > .page-block-wrap` sudah tidak sesuai struktur HTML saat ini karena blok berada di dalam `.landing-section`. Aturan duplikat/bertentangan dibersihkan; styling section sekarang transparan tanpa panel, border, shadow, atau padding luar.
- Kartu layanan dan statistik mempertahankan permukaan putih masing-masing dengan padding internal terukur. Nilai dan satuan statistik dipisah menjadi elemen inline agar tidak terpecah pada lebar kartu normal.
- Menu responsif dipertahankan sebagai lapisan navigasi tersendiri. Cache stylesheet diperbarui; regression tests ditambahkan.
- Belum ada browser visual acceptance dari lingkungan lokal. CI perlu selesai dan halaman harus dicek ulang di desktop/mobile.
- Tidak ada perubahan database atau konten.

## 21 Desember 2026 — Isolasi grid Landing, perapian SAPA, dan navigasi publik
- Audit HEAD `9fc41087a1067ed00518b8cb9788d50de9ee2d8f` menemukan akar overlap: `page.php` membungkus beberapa blok dalam `.landing-section`, tetapi grid sebelumnya hanya diterapkan ke `.page-content`; wrapper section tidak memiliki grid sendiri sehingga aturan kolom CTA/Statistik tidak berlaku pada anaknya.
- `landing-page.css` juga memuat aturan navigasi lama yang menimpa perilaku navigasi bersama, termasuk submenu absolut pada breakpoint ponsel. Ditambahkan lapisan akhir untuk mengunci perilaku desktop/mobile pada struktur markup aktual.
- SAPA KPI kini memakai grid kolom terukur, ukuran angka responsif, label yang boleh membungkus, angka tabular, panel detail dengan kolom minimum, dan layout satu kolom pada layar sangat sempit. Kartu Statistik Madrasah diberi hierarki judul/nilai/keterangan dan tinggi minimum konsisten.
- Cache stylesheet diperbarui agar browser meminta CSS baru. Regression contract ditambah untuk grid section, navigasi mobile, dan tipografi SAPA.
- Commit implementasi utama: `57bfac566e63248e941201491b42813f2abc8089` (CSS), `59c20fba45079a224a475387cfa1fb81890f35f0` (cache), `a4d75365bfcb4eed2fc884e7e4918d83ff94f50c` (tes). HEAD dokumentasi terbaru: `4b78047b49dec0dd6b8ae108775bb107cc2b931e`.
- CI run `50723156174` untuk commit tes `a4d75365bfcb4eed2fc884e7e4918d83ff94f50c` sedang berjalan pada MySQL 5.7 dan MariaDB 10.4.
- Verifikasi browser visual dan PHPUnit/CI belum dijalankan pada sesi ini. Tidak mengklaim masalah visual selesai sebelum acceptance browser.
- Database aplikasi tidak disentuh.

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

# STATUS TERKINI — 20 Desember 2026 (penyegaran tampilan publik)

**Acuan normatif:** [MASTER-CMS.md](MASTER-CMS.md) v3.4 · **Branch:** `main` · **Commit tampilan:** `d8c1f899fd5819e3a32177aa92bfcd3e978c107c`, `5cfc5527d10c87d90a361726bb347f2b34874786`, `ef287aaf0e58a8fdec5040b35e57fb9ac2930f38`.

## Perubahan
- `app/Views/public/layout.php`: penyegaran identitas visual publik dengan palet hijau hutan, ivory, dan aksen emas lembut; tipografi, jarak, kartu, tombol, Hero, SAPA, berita, footer, dan responsivitas diselaraskan.
- `app/Views/public/navigation.php`: dropdown desktop dan navigasi mobile dirapikan; hierarki menu dan submenu tetap berasal dari data navigasi CMS.
- Menghapus fallback kalimat generik pada header/footer. Teks footer hanya tampil bila memang diisi pada Settings.
- Tidak mengubah isi halaman, susunan `halaman_blok`, sumber data berita/SAPA, tautan layanan, maupun mekanisme publikasi.
- Foto gedung yang dikirim menjadi referensi visual. Tidak mengganti aset Hero yang sudah tersimpan di Media Library.

## Verifikasi
- Workflow CI untuk HEAD `ef287aaf0e58a8fdec5040b35e57fb9ac2930f38` terdeteksi queued saat pencatatan; hasil belum diklaim.
- Browser acceptance dan pemeriksaan visual di localhost belum dilakukan. Belum mengklaim tampilan final diterima.
- Database aplikasi tidak disentuh.

## Langkah penerapan
`git pull --ff-only origin main`, lalu buka Beranda dan beberapa halaman isi pada desktop serta ponsel. Periksa menu bertingkat, Hero, Portal Layanan, SAPA, berita, dan footer.

---

# STATUS TERKINI — 20 Desember 2026 (perbaikan renderer Landing Page)

**Acuan normatif:** [MASTER-CMS.md](MASTER-CMS.md) v3.4 · **Branch:** `main` · **Commit kode/tes:** `af0b07df105ddbdaa727fcfd5ce76aca0f664bf3`, `2a1add4fd82b560cefb9b9b2b3724041209d3e48`, `4e7a0eb6ccd7d6b134436c7c9edebcb80e7acffa`.

## Perbaikan kode
- `PageRendererService.php`: Landing Page tidak lagi menampilkan heading Program Madrasah jika halaman tujuan belum publish dan bukan mockup.
- `PageRendererService.php`: Statistik Madrasah hanya mempertahankan kartu bernilai dan berketerangan non-simulasi; heading dihilangkan bila tidak ada kartu valid.
- `PageRendererService.php`: heading/konten kontak lama di blok Rich Text dibuang agar tidak terduplikasi dengan section kontak resmi dari Settings.
- `app/Views/public/objects/tombol_cta.php`: wrapper CTA diberi kelas `object-card` yang ditargetkan stylesheet. Sebelumnya selector CSS mengharapkan kelas tersebut, tetapi markup CTA tidak memilikinya.
- `tests/feature/PublicPageRenderingTest.php`: assertion memastikan wrapper kartu CTA sesuai.

## Verifikasi
- Kode dan regression assertion telah dikirim ke `main`.
- PHPUnit/CI dan browser lokal **belum diverifikasi** untuk rangkaian ini. Tampilan belum boleh dianggap lulus acceptance.
- Database, seeder, dan sinkronisasi eksternal tidak disentuh.

## Berikutnya
Periksa CI untuk commit terakhir, lalu verifikasi Landing Page di browser. Jika Portal Layanan masih tanpa label, periksa DOM dan data CTA dari database lokal. Hero dan berita yang sudah baik tidak boleh diubah.

---

# STATUS TERKINI — 20 Desember 2026 (pemulihan disiplin pencatatan dan fokus Landing Page)

**Acuan normatif:** [MASTER-CMS.md](MASTER-CMS.md) v3.4 · **Branch:** `main` · **HEAD sebelum pembaruan catatan:** `b892721e6a05b2c044aa1fb25b11b2f525fb1699`.

## Masalah proses yang dikoreksi
- Ringkasan AI masih menunjuk Master v3.1, sedangkan Master aktif v3.4.
- Panduan kerja masih memuat urutan fase lama sehingga mendorong pengulangan audit dan tidak cukup menekankan pencatatan perubahan.
- Riwayat STATUS berisi catatan tersebar, beberapa entri memakai acuan Master v3.3, dan status pengujian tidak selalu jelas terhadap HEAD terbaru.
- Keluhan pemilik proyek: pekerjaan berputar, perubahan/perbaikan tidak tercatat dengan baik, dan masalah Landing Page yang sama terus dibahas.

## Perubahan dokumentasi yang dilakukan pada rangkaian ini
- `docs/00-ringkasan-ai.md`: diselaraskan ke Master v3.4; diperbarui kondisi kerja terakhir, daftar isu Landing Page yang belum diterima, dan kewajiban mencatat commit/file/tes.
- `docs/10-panduan-kerja-ai.md`: prosedur lama diganti dengan siklus implementasi langsung, penelusuran akar masalah, perlindungan bagian UI yang sudah baik, verifikasi, dan pembaruan STATUS + CHANGELOG dalam rangkaian yang sama.
- `docs/STATUS.md`: entri ini menjadi titik mulai operasional terbaru. Catatan historis di bawahnya dipertahankan sebagai arsip; acuan versi lama pada entri historis tidak diubah karena merekam konteks saat itu.

## Status kode dan acceptance
- Rangkaian ini **baru memperbaiki dokumentasi proses**, belum memperbaiki komponen Landing Page.
- Isu visual yang harus ditangani berikutnya: Portal Layanan Digital; CTA Program Madrasah; konten/empty state Statistik Madrasah; konsistensi bagian Hubungi Kami.
- Hero dan berita WordPress yang telah dinilai baik harus dipertahankan.
- Belum ada PHPUnit, CI, atau browser acceptance yang dijalankan untuk rangkaian dokumentasi ini.
- Database lokal tidak disentuh.

## Commit dokumentasi
- `d4f1421253542a422bf29519e0ee6bef54606fb3` — selaraskan ringkasan AI ke Master v3.4.
- `fddf04572184e8685920c70638df3fbdb32727da` — perbarui prosedur kerja dan disiplin pencatatan.
- Commit pembaruan STATUS dan CHANGELOG akan dicatat setelah penulisan selesai.

## Berikutnya
Telusuri dan perbaiki sumber data serta renderer empat section Landing Page yang bermasalah; jangan mengubah Hero/berita. Setiap perbaikan kode wajib disertai regression test, commit SHA, dan catatan STATUS/CHANGELOG pada rangkaian yang sama.

---

# STATUS TERKINI — 20 Desember 2026 (penghentian konten simulasi)

**Acuan normatif:** [MASTER-CMS.md](MASTER-CMS.md) v3.4 · **Branch:** `main`.

## Keputusan
Pemilik proyek menetapkan bahwa aplikasi tidak lagi membutuhkan konten simulasi. Seeder tidak boleh membuat naskah placeholder, CTA demo, tabel contoh, agenda contoh, prestasi contoh, atau angka statistik rekaan. Pengujian memakai fixture sintetis yang hanya berada di database tes.

## Implementasi
- `PpidPagesSeeder` kini menyiapkan kerangka halaman kosong dan tidak lagi memanggil seeder CTA demo, objek contoh, metrik contoh, teks pengantar placeholder, atau pengaturan Hero default.
- Integrasi data nyata WordPress dan SAPA tetap disiapkan sebagai Objek berbasis sumber; hasil kosong ditampilkan sebagai empty state.
- Renderer publik menolak halaman dan Objek dengan `is_mockup=1`, serta menyembunyikan blok Rich Text seed `page.*` dan `landing.*`. Preview tetap dapat meninjau konten lama.
- Navigasi publik tidak menampilkan halaman mockup.
- Saat operator menyimpan metadata atau secara eksplisit menerbitkan halaman seed, halaman dikonversi menjadi konten operator (`is_mockup=0`). Konten placeholder seed yang lama tetap disembunyikan; operator dapat menyusun konten baru.
- Data lama tidak dihapus dari database. Tidak ada perubahan database lokal.

## Perubahan kode
- `PageRendererService.php`: filter halaman, Objek, Rich Text seed, dan navigasi.
- `PpidPagesSeeder.php`: hentikan pembuatan konten demo.
- `HalamanController.php`: konversi halaman seed saat disimpan/diterbitkan.
- `PublicPageRenderingTest.php`: tes regresi untuk halaman/Objek mockup dan Rich Text placeholder.

**Status CI:** menunggu hasil workflow untuk rangkaian commit ini. Jangan jalankan seeder pada database lokal sebelum hasil CI dan instruksi penerapan ditinjau.

---

# STATUS TERKINI — 20 Desember 2026 (integrasi SAPA dan WordPress)

**Acuan normatif:** [MASTER-CMS.md](MASTER-CMS.md) v3.3 · **Branch:** `main`.

## Pemeriksaan dan perbaikan integrasi

- SAPA: snapshot metrik/ulasan, log sukses, waktu sinkronisasi terakhir, dan Audit Log kini ditulis dalam transaksi yang sama. Kegagalan audit membatalkan publikasi snapshot.
- WordPress: cache artikel, penghapusan artikel stale, log sukses, dan Audit Log kini satu transaksi. Kegagalan audit membatalkan seluruh perubahan cache.
- SAPA dan WordPress: ditambahkan MySQL advisory lock terpisah agar sinkronisasi manual/terjadwal yang tumpang tindih tidak saling menimpa snapshot dengan hasil respons yang lebih lama.
- Dataset WordPress sebelumnya mempertahankan `gambar_path_lokal` saat refresh, tetapi tidak pernah menggunakannya ketika menyusun dataset untuk renderer. Dataset sekarang memprioritaskan override lokal yang tervalidasi di bawah `uploads/`, lalu fallback ke gambar HTTPS Matsafour. Kontrak field gambar diperjelas menjadi `url|null`.
- Ditambahkan regression test untuk validasi jalur gambar lokal. Tes yang sudah ada tetap mencakup pembatasan host WordPress, validasi respons JSON, dan lima layanan SAPA teratas.
- SAPA tetap membatasi daftar layanan publik menjadi lima peringkat teratas; snapshot lengkap tidak dipotong saat penyimpanan. Ulasan terbaru tetap dibatasi sesuai parameter dataset.

## Status verifikasi

- Perubahan kode berada di `main`; tidak ada permintaan HTTP eksternal, sinkronisasi, atau mutasi database lokal yang dilakukan dalam pemeriksaan ini.
- PHPUnit dan CI untuk commit terbaru **belum dijalankan/dikonfirmasi**. Regression test sudah ditambahkan tetapi perlu dieksekusi pada lingkungan lokal.
- Kontrak endpoint WordPress Matsafour dan SAPA tetap memerlukan verifikasi koneksi aktual dari lingkungan aplikasi; dokumentasi WordPress sebelumnya sudah mencatat batasan tersebut.

---

# STATUS TERKINI — 20 Desember 2026 (atomisitas audit sinkronisasi Google Drive)

**Acuan normatif:** [MASTER-CMS.md](MASTER-CMS.md) v3.3 · **Branch:** `main` · **Commit kode:** `abfd088038e30c6b627ee5ebec665b72a4028bc7`, `9767581f2251c7d8d15452a56abf8cd5051a5615`.

- Audit menemukan snapshot `drive_album_file` dan `drive_album_sync_log` sudah ditulis dalam satu transaksi, tetapi Audit Log manual ditulis controller setelah transaksi snapshot selesai. Kegagalan Audit Log dapat meninggalkan snapshot yang sudah berubah tanpa peristiwa audit.
- Pencatatan Audit Log dipindahkan ke dalam transaksi snapshot di `GoogleDriveAlbumSyncService`. Kegagalan audit kini menggagalkan dan me-rollback publikasi snapshot beserta log sukses.
- Event audit kini juga tercatat untuk sinkronisasi otomatis yang memanggil service tanpa melalui controller. Pencatatan audit lama di controller dihapus agar tidak terjadi duplikasi.
- Kegagalan sinkronisasi tetap dicatat sebagai log gagal terpisah setelah rollback; tidak dibuat event audit sukses.
- **Pengujian PHPUnit/CI belum dijalankan atau dikonfirmasi untuk commit ini.** Tidak ada sinkronisasi eksternal maupun perubahan database lokal yang dijalankan.

---

# STATUS TERKINI — 20 Desember 2026 (validasi tautan kartu berita WordPress)

**Acuan normatif:** [MASTER-CMS.md](MASTER-CMS.md) v3.3 · **Branch:** `main` · **Commit kode:** `63e8beb112b40da54ba0bf74c12b6dc22763e301`.

- Audit renderer menemukan jalur kartu berita WordPress pada Datatable menggunakan nilai `tautan` langsung untuk gambar, judul, dan tombol baca. Escape atribut saja tidak menolak skema URL aktif seperti `javascript:`.
- Renderer kini menggunakan validator URL yang sama dengan tabel Datatable: hanya path internal yang aman atau URL HTTPS. Jika tautan tidak valid, judul tetap ditampilkan sebagai teks dan elemen tautan tidak dibuat.
- Validasi saat render tetap menjadi pertahanan kedua terhadap data lama atau perubahan data yang melewati validasi form.
- **Pengujian PHPUnit/CI belum dijalankan atau dikonfirmasi untuk commit ini.** Database lokal tidak disentuh.

---

# STATUS TERKINI — 20 Desember 2026 (integritas pemulihan navigasi dan idempotensi seeder)

**Acuan normatif:** [MASTER-CMS.md](MASTER-CMS.md) v3.3 · **Branch:** `main` · **Commit kode:** `4278adfa8c45dff9a257e92908a54a9a084d608a` (seeder), `ad746a1f56c2d4e172848266f7a5d365581d9c09` (pemulihan Menu).

- Audit ulang `MasterController::restore()` terhadap invarian Master v3.3 menemukan pemulihan Menu belum mengunci Halaman tujuan semua Sub-menu sebelum mengunci baris anak. Perbaikan menerapkan urutan lock deterministik Menu → Halaman (ID naik) → Sub-menu; hanya anak cascade yang tujuan halamannya masih aktif dan ber-rezim dinamis yang dipulihkan.
- Audit `PpidNavigationSeeder` menemukan pencarian record hanya mengecualikan record soft-deleted. Menjalankan seeder setelah Menu/Sub-menu dihapus dapat membuat record baru dengan kode sama dan menghidupkan navigasi secara tidak langsung. Seeder kini mencocokkan kode termasuk record terhapus dan mempertahankan penghapusan tersebut, tanpa membuat duplikat baru.
- Tidak ada perubahan skema, patch SQL, atau database lokal. Tidak ada sinkronisasi SAPA/Drive/WordPress yang dijalankan.
- **CI/PHPUnit belum terkonfirmasi** untuk dua commit ini; workflow push belum mengembalikan run/status. Jangan menganggap perubahan lulus pengujian sampai tes dijalankan di lokal/CI.
- Acceptance berikutnya: uji restore Menu dengan kombinasi halaman aktif/terhapus, submenu mandiri vs cascade, urutan lock; jalankan `db:seed` berulang setelah penghapusan manual dan pastikan tidak ada duplikasi atau pemulihan tak disengaja.

---

# STATUS TERKINI — 20 Desember 2026 (tautan Datatable, validasi akun, dan perbaikan CI)

**Acuan normatif:** [MASTER-CMS.md](MASTER-CMS.md) v3.3 · **Branch:** `main` · **Commit terakhir yang diverifikasi:** menunggu CI setelah rangkaian perbaikan ini.

- SAPA: Landing Page menampilkan maksimal lima layanan teratas setelah pengurutan rating rata-rata dan jumlah ulasan. Snapshot tetap menyimpan seluruh data layanan valid.
- Activity Log: purge catatan berusia lebih dari satu tahun dan pencatatan peristiwa retensi dilakukan dalam satu transaksi; kegagalan audit membatalkan purge.
- Hak akses: Operator ditolak dari Activity Log penuh dan aksi purge.
- Koreksi penting: `countSuperAdmins()` sebelumnya memakai join ke tabel/kolom `auth_groups` dan `group_id`, padahal skema Shield proyek menyimpan nama grup langsung di `auth_groups_users.group`. Query kini memakai struktur aktual, dan hanya menghitung akun Super Admin yang aktif serta tidak soft-deleted.
- Tes hitung Super Admin kini memakai baseline hasil seeder, dan tes akses Operator menyertakan token CSRF agar request mencapai pemeriksaan otorisasi.
- Password akun baru maupun reset password akun lama wajib minimal 12 karakter.
- Audit menemukan renderer Datatable mendukung field `tautan`, tetapi skema `item_konten` belum memilikinya. Kolom `tautan` kini ditambahkan ke schema, form, validasi controller, dan patch upgrade idempoten `006_item_konten_tautan.sql`.
- CI run sebelumnya mengungkap 1 failure dan 2 errors; akar penyebab ditangani pada rangkaian perubahan ini. CI baru masih menunggu hasil.
- Database lokal `ppid` tidak disentuh; patch upgrade hanya ditambahkan ke skrip, belum dijalankan.
- Settings: seluruh nilai dalam satu grup kini disimpan melalui `setMany()` di dalam transaksi yang sama dengan Audit Log; kegagalan salah satu tahap membatalkan seluruh perubahan.
- Akun: penghapusan/penurunan peran Super Admin aktif kini mengunci roster dengan `SELECT ... FOR UPDATE` di dalam transaksi, mencegah dua permintaan bersamaan menghapus Super Admin terakhir.
- Objek: pemasangan Objek ke Halaman dan soft-delete Objek kini mengunci baris Objek yang sama; pemeriksaan referensi dilakukan setelah lock sehingga tidak ada race attach-versus-delete.
- Renderer: konteks Halaman kini diteruskan ke renderer Objek; tautan Datatable eksternal yang tersimpan hanya dirender jika menggunakan HTTPS. Validasi URL Hero juga tidak dapat dilewati dengan variasi huruf pada skema `HTTP://`.
- CI sebelumnya berhenti pada PHP Parse Error di tes akses akun; namespace sudah diperbaiki. CI pascaperbaikan masih harus diverifikasi.

**Acuan normatif:** [MASTER-CMS.md](MASTER-CMS.md) v3.3 · **Branch:** `main` · **Commit terbaru:** `14d70402f63117fc63dd910cf91c54b94bf96bad`.

- SAPA: Landing Page menampilkan maksimal lima layanan teratas setelah pengurutan rating rata-rata dan jumlah ulasan. Snapshot tetap menyimpan seluruh data layanan valid; pembatasan hanya berlaku pada presentasi.
- Activity Log: proses purge catatan berusia lebih dari satu tahun kini transaksional. Penghapusan dan pencatatan peristiwa retensi memakai koneksi/transaksi yang sama; kegagalan audit membatalkan purge.
- Akses Operator: tes fitur menegaskan Operator tidak dapat membuka Activity Log penuh maupun menjalankan purge; pembatasan Super Admin tetap ditegakkan di controller.
- Tes kontrak SAPA dan tes akses Activity Log diperbarui.
- CI/PHPUnit untuk commit terbaru belum terkonfirmasi. Tidak ada perubahan schema, migration, SQL patch, seeder, atau database lokal `ppid`.

**Acuan normatif:** [MASTER-CMS.md](MASTER-CMS.md) v3.3 · **Branch:** `main` · **Commit kode/tes terbaru:** `973379af992568e808ab83709b3326329561c84e` (kode SAPA lima teratas: `30237c8a8376852670f3fe48d652c673f8cce84a`).

- Google Drive: metadata file malformed membatalkan snapshot; tipe gambar dibatasi ke JPEG, PNG, GIF, WebP, dan AVIF; SVG/non-image tidak ditampilkan. Tes regresi metadata rusak ditambahkan.
- SAPA/Dataset: snapshot tetap menyimpan data layanan yang valid; Landing Page hanya menampilkan maksimal lima layanan teratas setelah pengurutan berdasarkan rating rata-rata dan jumlah ulasan.
- SAPA: bentuk kontainer JSON untuk daftar ulasan terbaru kini diperiksa sebelum associative decoding. Objek kosong `{}` tidak lagi dapat disalahartikan sebagai daftar kosong `[]` yang berpotensi menghapus cache ulasan terakhir.
- Tes regresi ditambahkan untuk metadata Drive malformed, SVG, dataset layanan SAPA lengkap, dan bentuk JSON daftar ulasan SAPA.
- Perubahan kode dan tes sudah dikirim ke `main`. **CI/PHPUnit untuk rangkaian ini belum terkonfirmasi.**
- Tidak ada perubahan schema, migration, patch SQL, seeder, atau database lokal `ppid`. Tidak ada pemanggilan layanan eksternal aktual.

---

# STATUS TERKINI — 20 Desember 2026 (kelengkapan SAPA dan snapshot Drive)

**Acuan normatif:** [MASTER-CMS.md](MASTER-CMS.md) v3.3 · **Branch:** `main` · **Commit kode/tes:** `172206f294fec960e822764de7432ae1280f5a40`.

- Google Drive: metadata file malformed membatalkan snapshot; tipe gambar dibatasi ke JPEG, PNG, GIF, WebP, dan AVIF; tes regresi metadata rusak dan SVG ditambahkan.
- SAPA/Dataset: audit menemukan `IntegrationDatasetService::sapaOverview()` masih memotong rincian layanan menjadi enam, bertentangan dengan kebutuhan menampilkan seluruh layanan yang diterima dari SAPA. Pemotongan dihapus; pengurutan rating/jumlah tetap dipertahankan.
- Tes kontrak ditambahkan agar overview tidak kembali dibatasi enam layanan.
- Perubahan kode dan tes dikirim ke `main`. CI/PHPUnit untuk rangkaian perubahan ini belum terkonfirmasi.
- Tidak ada perubahan schema, migration, patch SQL, seeder, atau database lokal `ppid`. Tidak ada koneksi eksternal SAPA/Drive yang dijalankan.

---

# STATUS TERKINI — 20 Desember 2026 (hardening snapshot Google Drive)

**Acuan normatif:** [MASTER-CMS.md](MASTER-CMS.md) v3.3 · **Branch:** `main` · **Commit kode/tes:** `2a4a5d8733365a3617c4f439e3fa71c610ba92de`.

- Audit menemukan bahwa GoogleDriveApiClient sebelumnya melewati metadata file yang tidak valid dengan `continue`. Sinkronisasi kemudian dapat menganggap daftar hasil sebagai snapshot lengkap dan menandai file cache lama tidak tersedia.
- Metadata file yang tidak lengkap/salah format sekarang menggagalkan pembacaan snapshot sebelum transaksi database dimulai.
- Jenis gambar album dibatasi ke JPEG, PNG, GIF, WebP, dan AVIF. File non-image dan SVG tidak dimasukkan; metadata rusak tidak diperlakukan sebagai file yang boleh dilewati.
- Tes regresi menambahkan SVG ke fixture untuk memastikan tidak masuk daftar foto, dan metadata identifier rusak untuk memastikan seluruh snapshot ditolak.
- Perubahan kode dan tes sudah dikirim ke `main`. CI/PHPUnit untuk commit ini belum terkonfirmasi.
- Tidak ada perubahan schema, migration, patch SQL, seeder, atau database lokal `ppid`. Tidak ada pemanggilan Google Drive aktual.

---

# STATUS TERKINI — 20 Desember 2026 (validasi bentuk root snapshot WordPress)

**Acuan normatif:** [MASTER-CMS.md](MASTER-CMS.md) v3.3 · **Branch:** `main` · **Commit kode:** `53f058ba1314401fc71ba618096f24df0e04dd18`.

- Audit sinkronisasi WordPress menemukan bahwa associative `json_decode()` menyamakan JSON object kosong `{}` dengan array PHP kosong `[]`. Respons `{}` sebelumnya dapat lolos sebagai daftar kosong dan menghapus snapshot artikel terakhir.
- Service kini memvalidasi tipe root JSON sebelum associative decoding. Hanya JSON list yang diterima; `[]` tetap valid, sedangkan `{}` ditolak dan cache lama dipertahankan.
- Unit test regresi mencakup daftar kosong, daftar artikel valid, dan objek JSON kosong yang tidak valid.
- Perubahan kode dan tes sudah dikirim ke `main`; pemeriksaan akhir juga merapikan namespace exception JSON agar valid pada PHP.
- **CI untuk commit ini belum terkonfirmasi**; workflow run belum tersedia pada pemeriksaan terakhir. Jangan menyatakan PHP lint/PHPUnit lulus sebelum workflow dijalankan.
- Tidak ada perubahan schema, migration, patch SQL, seeder, atau database lokal `ppid`. Tidak ada sinkronisasi eksternal yang dijalankan.
- Acceptance koneksi WordPress nyata dan browser tetap memerlukan lingkungan lokal.

---

# STATUS TERKINI — 20 Desember 2026 (penguatan validasi origin WordPress)

**Acuan normatif:** [MASTER-CMS.md](MASTER-CMS.md) v3.3 · **Branch:** `main` · **Head kode:** `493324b8bdadb5424904e90243bac486f97535dd`.

- Audit integrasi menemukan validasi URL dasar WordPress menerima port khusus dan path tambahan pada pengaturan, sementara service hanya membatasi host dan path tetapi belum menolak port.
- Validasi pada `MasterController::saveSettings()` dan `WordPressNewsSyncService::assertBaseUrl()` kini konsisten: hanya origin HTTPS `matsafour.mtsn4jombang.sch.id` tanpa kredensial, port eksplisit, query, fragment, atau path tambahan yang diterima.
- Tes regresi mencakup host asing, port khusus, path tambahan, query, dan fragment; tes konfigurasi memastikan aturan yang sama ada di controller.
- **CI #1368 PASS** pada MariaDB 10.4 dan MySQL 5.7, termasuk PHP syntax check dan PHPUnit.
- Tidak ada perubahan tabel/kolom, model data, atau isi database. Database aplikasi lokal `ppid` tidak disentuh.
- Uji koneksi WordPress nyata dan acceptance browser tetap menunggu lingkungan lokal/hosting.

---

# STATUS TERKINI — 20 Desember 2026 (verifikasi CI #1361 dan audit akses Operator)

**Acuan normatif:** [MASTER-CMS.md](MASTER-CMS.md) v3.3 · **Branch:** `main` · **Head kode:** `7a4705f29d5419c9ce1b25106a18c8988982d393`.

- **CI #1361 PASS** pada MariaDB 10.4 dan MySQL 5.7. Kedua job menyelesaikan PHP syntax check dan PHPUnit; workflow juga berhasil menjalankan fixture migrasi dan seed pada database uji terisolasi.
- Sinkronisasi Google Drive diperkuat: pemeriksaan izin `anyone: reader` melakukan pagination; token halaman berulang ditolak; snapshot hanya diganti setelah seluruh daftar file dan izin berhasil dibaca.
- Tes integrasi memastikan izin publik yang ditemukan di halaman API berikutnya menghasilkan foto publik, sedangkan kegagalan API izin mempertahankan snapshot sebelumnya secara utuh.
- Audit akses Operator pada kode aktif: route `manager/master` dan `manager/objek` membatasi sesi ke grup `superadmin,operator`; halaman Pengaturan Integrasi dapat diedit oleh kedua role; aksi sinkronisasi album menggunakan POST; tombol sinkronisasi tampil pada form Album; sumber yang tidak terdaftar ditolak.
- Operator tetap dibatasi dari pengelolaan akun, Menu/Sub-menu, Activity Log penuh, dashboard sistem, dan pengaturan endpoint WordPress/SAPA. Ini sesuai pemisahan kewenangan saat ini; tidak ada approval berlapis untuk sumber Drive/Embed.
- Tidak ditemukan kebutuhan perubahan tabel/kolom atau perubahan model data dalam pemeriksaan ini. Database aplikasi lokal `ppid` tidak disentuh; tidak ada reset, upgrade, restore, atau seeder lokal.
- **Belum acceptance runtime:** belum ada kredensial Service Account aktual, koneksi Google Drive nyata, konfigurasi jadwal pada host, atau pemeriksaan browser lokal desktop/mobile. CI tidak menggantikan pengujian tersebut.

**Langkah berikutnya:** lanjutkan audit dan penguatan alur sinkronisasi/konfigurasi integrasi yang sudah ada; setelah itu lakukan acceptance lokal dengan kredensial dan browser pada lingkungan pemilik proyek.

---

# STATUS TERKINI — 20 Desember 2026 (perbaikan audit CI, Embed CSP, dan prosedur upgrade)

**Branch:** `main` · **Head perubahan:** `7c23f716d0b804e5e759643af2af6686b352321a`.

- Perbaikan dari audit: Album Foto memiliki empty state aman; tes Hero mengikuti elemen gambar CSP-safe; Embed Internal menggunakan atribut ukuran iframe tanpa inline style; validasi slug dibatasi maksimal empat segmen sesuai route publik.
- Tes feature Embed Internal diselaraskan dengan kontrak baru: tinggi iframe dinyatakan melalui atribut `height`, bukan inline CSS. CI #1348 sebelumnya gagal hanya karena tes lama masih mengharapkan teks `height: 760px`; pemeriksaan PHP syntax, validasi PowerShell, reset database tes, fixture migration, dan seeder pada kedua engine berhasil.
- Prosedur patch v3.1 didokumentasikan pada `docs/PROSEDUR-UPGRADE-DATABASE-v3.1.md`. Dokumen menegaskan DDL MySQL/MariaDB tidak atomik dan menjelaskan langkah pencegahan serta pemulihan.
- Script `scripts/db-upgrade-v3.1.ps1` diperkuat dengan pemeriksaan error setiap query preflight, pemeriksaan postflight struktur legacy, dan pemeriksaan jumlah akun/Settings harus tetap sama.
- File patch `003_retire_legacy_page_and_category_schema.sql` dipertahankan tanpa perubahan karena patch yang sudah dipakai lingkungan bersama tidak boleh diedit.
- Tidak ada reset, upgrade, restore, atau seeder yang dijalankan terhadap database aplikasi lokal. Tidak ada tabel/kolom aplikasi baru.
- CI untuk head terbaru masih menunggu hasil. Belum ada klaim PHPUnit/CI lulus untuk commit ini. Browser acceptance dan verifikasi database lokal tetap belum dilakukan.

---

# STATUS TERKINI — 20 Desember 2026 (perbaikan hero background CSP)

- Akar masalah background Hero: website memakai CSP `style-src-attr 'self'`, sehingga browser memblokir atribut `style="background-image:..."` yang dibuat oleh view. URL/path media bukan penyebab utamanya.
- Hero kini merender background sebagai elemen `<img>` internal dengan lapisan overlay CSS. Tidak lagi memakai inline style attribute.
- CSS menjaga gambar memenuhi hero dengan `object-fit: cover`, sementara teks dan panel SAPA berada di atas gambar.
- Ditambahkan regression test untuk memastikan Hero menggunakan elemen gambar dan tidak menghasilkan inline style attribute.
- Perubahan ini masuk ke `main`; CI belum diverifikasi selesai. Browser lokal tetap perlu hard refresh setelah pull.
- Database `ppid` tidak disentuh.

---

# STATUS TERKINI — 20 Desember 2026 (branding dashboard dan audit repository)

**Master:** CMS v3.3 · **Branch:** `main` · **CI:** pending untuk perbaikan logo dan background Hero.

- Dashboard Pengaturan Umum kini menyediakan pemilihan Logo Madrasah dan Favicon dari Media Library.
- Logo tampil pada header publik dan sidebar dashboard; monogram digunakan bila logo belum dipilih.
- Favicon tampil pada website publik dan dashboard; fallback menggunakan favicon bawaan. Upload Media Library saat ini mendukung PNG, sehingga favicon kustom menggunakan PNG persegi.
- Validasi menyimpan referensi `/media/{id}` dan memeriksa record media aktif. Tidak ada tabel/kolom baru.
- Ditambahkan `tests/unit/BrandingSettingsTest.php` untuk kontrak pengaturan dan pemakaian layout.
- Analisa repository dan audit koding disimpan di `docs/ANALISA-LENGKAP-REPO-KODING-2026-12-20.md`.
- Inventaris saat audit: 339 file terlacak, 10 controller, 8 service, 41 view, 47 config, 36 file tes PHP.
- Temuan dokumentasi: AGENTS/README/Master/STATUS sebelumnya menyebut versi Master berbeda; AGENTS dan README kini diselaraskan ke Master v3.3.
- Perbaikan lanjutan berdasarkan screenshot: CSS logo dashboard sebelumnya berisi literal `\\n` sehingga rule gambar invalid; aturan ukuran logo telah diperbaiki dan wrapper dashboard sekarang dikunci 40×40 px. URL background Hero sekarang dibangun dengan `site_url()` agar mengikuti baseURL aplikasi.
- Ditambahkan regression test untuk kontrak URL background Hero.
- Belum ada klaim CI/PHPUnit/browser lulus. CI untuk commit terakhir masih pending. Pengujian browser dan pemilihan aset logo/favicon tetap perlu dilakukan pada localhost.
- Database aplikasi `ppid` tidak disentuh.

---

# STATUS TERKINI — 20 Desember 2026 (implementasi awal Landing Page v3.3)

**Acuan:** Master CMS v3.3 · **Branch:** `main` · **Head:** `a031db133c43ffedab0d0a113ff70cb773b75b8e`.

- Hero Landing Page kini memakai template khusus dengan komposisi dua kolom: content slider di kiri dan panel Statistik SAPA di kanan. Blok SAPA diambil dari Library Objek dan tidak diduplikasi di alur section.
- Konfigurasi Hero disimpan di CodeIgniter Settings, bukan tabel/renderer konten paralel: background merujuk Media Library; daftar slide terstruktur; interval autoplay dapat dimatikan atau diatur 5–20 detik.
- Super Admin dan Operator mendapat menu **Hero Landing Page** dan editor terstruktur untuk background, judul, deskripsi, dua CTA, URL, dan interval. Background hanya menerima gambar lokal aktif dari Media Library; URL tombol eksternal wajib HTTPS.
- Hero menghormati `prefers-reduced-motion`, menyediakan navigasi manual, menghentikan autoplay saat interaksi/halaman tidak aktif, dan menumpuk panel SAPA pada layar kecil.
- Header dan footer publik mulai mengambil identitas dari Settings, bukan teks identitas yang dikunci di view.
- Seeder Beranda kini menyiapkan kelompok Portal Layanan Digital Madrasah dengan 11 tujuan portal lama, pengumuman simulasi, program, kabar WordPress, statistik madrasah simulasi, galeri Drive, dan kontak placeholder. Seed mempertahankan blok/konten yang telah ada; lima CTA lama yang dikenali sebagai seed saja dilepas dari penempatan Beranda.
- Angka statistik madrasah contoh diberi `is_mockup=1` dan keterangan SIMULASI. URL portal berasal dari arsip portal lama dan masih harus diuji konektivitasnya.
- Ditambahkan `LandingPageContractTest` untuk kontrak editor, validasi background, renderer, dan inventaris URL.
- **Belum acceptance:** CI #1230 masih pending saat catatan ini dibuat. PHPUnit lokal dan uji browser belum dijalankan pada perubahan ini. Jangan jalankan seeder pada database lokal sebelum backup serta verifikasi target. Database lokal `ppid` tidak disentuh.

## Rekonsiliasi database
- Dump `ppid (8).sql` bertanggal 20 Desember 2026 adalah bukti kondisi lokal, bukan schema target.
- Beranda id 41 tercatat publish/is_mockup tetapi tidak memiliki blok aktif pada dump. Seeder idempoten akan mengisi blok seed yang hilang; tidak ada reset database yang dilakukan.
- Akun Shield, tabel Settings, dan identitas akun harus dipertahankan saat reset/rebuild. Dump berisi identitas email dan hash password; jangan menyalin secret/hash ke laporan, commit, atau output publik.
- Patch Drive Album dan SAPA yang belum diterapkan pada dump tetap perlu direkonsiliasi sebelum acceptance database penuh.

---

# STATUS TERKINI — 20 Desember 2026 (integrasi SAPA dan enam kabar WordPress)

- Adapter SAPA kini memvalidasi dan menyimpan total ulasan, rata-rata, distribusi 1–5 bintang, serta rata-rata dan jumlah ulasan per layanan dari payload publik `ulasanPublik`.
- Dataset SAPA menyediakan satu ringkasan untuk renderer Statistik. Tampilan menampilkan dua metrik utama, distribusi bintang, dan maksimal enam layanan agar tetap ringkas; rincian selebihnya tetap tersimpan pada snapshot.
- Landing Page kini memiliki instance Statistik SAPA yang membaca snapshot lokal. Renderer publik tidak melakukan panggilan API eksternal.
- Kabar Terbaru dikonfigurasi untuk enam artikel dari cache WordPress Matsafour. Sinkronisasi mengambil minimal enam artikel dan tetap memvalidasi host/HTTPS.
- Seeder memperbarui konfigurasi instance seed Kabar Terbaru dan menambahkan instance SAPA; perubahan seed belum diterapkan pada database lokal.
- Belum dilakukan sinkronisasi eksternal, PHPUnit, CI, atau acceptance browser untuk perubahan ini. Database lokal `ppid` tidak disentuh.

---

# STATUS TERKINI — 20 Desember 2026 (penyusunan blok Beranda)

- Seeder Beranda memakai mekanisme bersama `halaman_blok` dan Library Objek: Teks Kaya untuk pengantar/kontak, lima CTA navigasi, tiga CTA program, Datatable pengumuman simulasi, dan Datatable kabar dari dataset `wordpress.berita`.
- Tiga pengumuman diberi penanda SIMULASI. Tidak ada pengumuman atau fakta resmi yang direka.
- Dataset WordPress dibaca melalui cache lokal; rendering publik tidak memanggil API eksternal. Jika snapshot belum tersedia, komponen menampilkan empty state.
- Seeder menjaga konten halaman yang sudah ada. Untuk halaman mockup yang ringkasannya masih kosong, seeder mengisi ringkasan awal; ringkasan yang sudah diisi tidak ditimpa.
- Perubahan kode terakhir: `6d55bdc`. CI untuk commit kode sebelumnya `c17ae91` sempat queued lalu dibatalkan akibat push lanjutan; belum ada hasil CI untuk kode akhir. PHPUnit lokal dan browser acceptance belum dilakukan.
- Database lokal `ppid` tidak disentuh; seeder belum dijalankan.
- `item_konten` belum dapat dipensiunkan karena masih menjadi sumber Datatable lokal dan Kalender pada `PageRendererService`, serta dipakai seed data tabel halaman detail. Penggantian model data dan migrasi aman masih diperlukan sebelum penghapusan.

---


# STATUS TERKINI — 20 Desember 2026 (rekonsiliasi dump database PPID)

- Dump lokal `ppid` bertanggal 20 Desember 2026 diperiksa terhadap `database/schema.sql` dan implementasi Google Drive Album.
- Ditemukan dua tabel snapshot Album Foto yang sudah digunakan oleh `GoogleDriveAlbumSyncService`, `ObjekController`, dan `PageRendererService`, tetapi belum ada pada dump/database lokal: `drive_album_file` dan `drive_album_sync_log`.
- Ditambahkan patch idempoten `database/patches/004_google_drive_album_snapshot.sql` untuk menyelaraskan database yang sudah ada. Patch hanya membuat tabel yang belum ada dan tidak mengubah akun, autentikasi, Settings, atau konten.
- Patch belum dijalankan pada database lokal. Database `ppid` tetap tidak disentuh; jalankan setelah backup terverifikasi dan saat sinkronisasi lokal dilakukan.
- Temuan lain dari dump: halaman Beranda (id 41) berstatus publish tetapi belum memiliki blok aktif; data menu/halaman dan item legacy masih ada. Belum dilakukan reset atau penghapusan data.
- Audit dan refactoring berikutnya tetap mengikuti `docs/MASTER-CMS.md` v3.2. Browser acceptance belum diklaim.

---

# STATUS TERKINI — 20 Desember 2026 (pembaruan dashboard admin)

**Acuan normatif:** `docs/MASTER-CMS.md` v3.2 · **Branch:** `main` · **Head implementasi:** `5f8d39030e46ea07b48e83d7dfb51bafa770052d`.

- CI #1117: PASS untuk perbaikan CSS/stylesheet sidebar.
- CI #1121: PASS untuk perbaikan handler scrollbar dan penyelarasan dashboard/menu.
- Sidebar: area menu dibatasi tinggi viewport desktop/mobile; stylesheet PerfectScrollbar dimuat; handler bayangan scrollbar aman jika thumb belum tersedia.
- Dashboard: metrik/kartu legacy `item_konten` dihapus; kartu ringkasan menjadi Halaman, Library Objek, dan Media Library.
- Navigasi: tautan Item Konten dan Tahun dihapus dari sidebar karena bukan modul aktif yang ditetapkan Master v3.2.
- Plan Refactoring v3.0 dan Laporan Audit Teknis v3.0 diberi penanda arsip historis, bukan instruksi aktif.
- **Belum acceptance:** uji browser desktop/mobile untuk Super Admin dan Operator. CI tidak menggantikan uji interaksi nyata, ukuran viewport, overlay, collapse, dan scroll.

## Batch pengembangan prioritas 1–7

Perubahan berikut sudah dikirim ke `main` sebagai implementasi awal dan harus diverifikasi sebelum dinyatakan diterima:

1. **Dashboard CMS:** ringkasan halaman/terbit/draft, Library Objek, Media Library, menu/submenu, data mockup, status sinkronisasi WordPress/SAPA, aktivitas terbaru, serta pintasan modul utama. Metrik/kartu Item Konten telah dihapus pada pembaruan 20 Desember karena tidak termasuk modul aktif Master v3.2.
2. **Page Editor dan workflow:** Page Editor yang sudah ada tetap menjadi pusat penyusunan blok; ditambahkan aksi eksplisit Terbitkan/Tarik Publikasi dari editor. Preview tetap privat, no-store, dan noindex.
3. **Media Library:** modul yang sudah tersedia menyediakan unggah tervalidasi, pencarian, preview, metadata, pagination, arsip/pemulihan, dan perlindungan referensi media.
4. **Library Objek:** modul yang sudah tersedia menyediakan filter tujuh tipe, pencarian, status, usage count, serta peringatan dampak perubahan instance reusable.
5. **Template halaman:** halaman dinamis kini dapat memilih varian presentasi `default` (Standar), `article` (kolom baca), atau `wide` (konten lebar). Landing Page tetap memakai varian khusus dan penyimpanan blok bersama.
6. **Manajemen navigasi:** CRUD Menu/Sub-menu tetap berada di bawah kewenangan Super Admin sesuai Master; tautan Kategori Data yang sudah dipensiunkan dan Pengaturan Beranda legacy dihapus dari sidebar.
7. **Daftar halaman:** pencarian judul/slug dan filter status Draft/Terbit ditambahkan.

## Status verifikasi batch

- CI GitHub Actions **#1096** pada commit `ee50a225e27a9514a318e1d464b5110d4eb60540`: **PASS MySQL 5.7 dan MariaDB 10.4**.
- Kedua mesin menjalankan **198 tests / 1.015 assertions, 0 failure, 0 error**. Termasuk pengujian seluruh template (`default`, `article`, `wide`) dan navigasi publik yang memastikan label submenu aktual dirender tanpa placeholder generik.
- PHPUnit lokal pada commit sebelumnya `72e529eb0c73bbee86c5a36989ed0b4dc3066744` lulus 197 tes / 1.001 assertions. Perubahan navigasi dan penguatan tes terakhir sudah lulus CI; pull lokal terbaru masih diperlukan.
- **Belum dinyatakan diterima:** acceptance browser desktop/mobile untuk Super Admin dan Operator.

## Langkah acceptance berikutnya

1. Pemilik proyek pull `main` dan menjalankan PHPUnit lokal untuk commit `ee50a22`.
2. Acceptance browser: Dashboard, buat/edit halaman, Teks Kaya, gambar inline, pemilihan template, preview draft, terbitkan/tarik publikasi, Media Library, seluruh tujuh tipe Library Objek, Menu/Sub-menu, dan tampilan publik pada desktop/mobile.
3. Catat bug hasil acceptance dan perbaiki sebelum menyatakan prioritas 1–7 selesai.

## Perlindungan lingkungan

Database aplikasi lokal `ppid` tidak disentuh. Tidak ada reset, upgrade, atau seeder terhadap database aplikasi. Pengujian database tetap memakai database tes terpisah.

---

# STATUS TERKINI — 19 Desember 2026

**Acuan normatif tunggal: Master CMS v3.2** (`docs/MASTER-CMS.md`). Branch kerja: `main`; perubahan dilakukan langsung pada main tanpa force push.

## Verifikasi CI terbaru

- CI run #1063 pada commit `26ecf85d1e6bf4d08d3819f84cd93568aea53f49`: **PASS** pada MySQL 5.7 dan MariaDB 10.4, masing-masing **190 tests / 959 assertions**. Mencakup hak kelola sumber Drive untuk Operator dan Super Admin, sinkronisasi manual, renderer album publik, command sinkronisasi terjadwal, dan regresi integrasi.
- CI #1040 sebelumnya gagal karena indeks Drive masih merujuk kolom `publication_approved`; indeks tersebut sudah diperbaiki dan skema terbaru lolos pada kedua engine.

- CI run #1036 pada commit `b8f2ee2373eaa981dc964503f232de05c24a2507`: **PASS** pada MySQL 5.7 dan MariaDB 10.4, masing-masing **179 tests / 911 assertions**; mencakup adapter Drive API dan provider OAuth service account berbasis file rahasia eksternal.
- CI run #1034 pada commit `31ba62cc395994646f6de48049e7c6e58e3ed285`: **PASS** pada MySQL 5.7 dan MariaDB 10.4, masing-masing **175 tests / 892 assertions**; mencakup adapter read-only Google Drive API dan kebijakan pemeriksaan izin publik.
- CI run #1031 pada commit `e580b09e7625a5bc88b7df3e23dd74f54330a5aa`: **PASS** pada MySQL 5.7 dan MariaDB 10.4, masing-masing **170 tests / 875 assertions**.
- CI run #1023 pada commit `0179c2a4cd059f2c7dbd40ee8de0e4c0b17e7a4d`: **PASS** pada MySQL 5.7 dan MariaDB 10.4.
- Masing-masing engine menjalankan PHP syntax check dan PHPUnit: **167 tests / 859 assertions**.
- CI run #1022 pada commit `7053281b6fc767ba7bbae5372d06bf207c98f809`: **PASS** pada kedua engine, masing-masing **166 tests / 853 assertions**.
- CI run #1027 pada commit `ba66d45148d716d5123f9f3fb55b91d7c5d5bde6`: **PASS** pada kedua engine, masing-masing **168 tests / 865 assertions**; mencakup validasi referensi Menu dan Sub-menu.
- CI #1022 mencakup renderer Embed Internal, CSP frame-src per origin, fallback sumber/path tidak valid, dan tes registry.
- CI #1023 mencakup preservasi override gambar lokal WordPress saat sinkronisasi serta penolakan snapshot nonkosong yang hanya lolos validasi sebagian.

## Perubahan fondasi terbaru

- Landing Page tetap menggunakan model halaman, Page Editor, `halaman_blok`, Library Objek, renderer, dan public layout bersama; variasi tampilan hanya berupa varian presentasi.
- Lapisan `IntegrationDatasetService` menyediakan dataset lokal reusable `wordpress.berita` dan tujuh metrik agregat SAPA beserta metadata last-attempt/last-success dan indikator stale. Datatable dapat memakai snapshot artikel WordPress; Statistik dapat mengikat satu metrik SAPA. Renderer hanya membaca cache lokal dan tidak memanggil API pada request pengunjung. Mode manual/lokal tetap menjadi default.
- Penghapusan instance Objek tetap ditolak selama masih direferensikan, termasuk blok nonaktif/terhapus yang dapat dipulihkan.
- Sinkronisasi WordPress merekonsiliasi cache terhadap snapshot artikel publik terbaru, membatasi redirect ke host HTTPS Matsafour, mempertahankan gambar lokal yang dikelola CMS, dan tidak menerapkan snapshot parsial yang berisiko menghapus cache valid.
- Validasi server-side menu/submenu kini memeriksa keberadaan halaman yang belum dihapus, membatasi halaman submenu ke rezim dinamis, dan menolak menu induk yang sudah dihapus; validasi urutan/status juga dibatasi.
- Perubahan allowlist Google Drive dan Embed Internal kini ditolak jika menghapus atau mengalihkan target yang masih direferensikan oleh instance Objek, termasuk instance yang soft-deleted. Label sumber boleh diperbarui tanpa mengubah target.
- Embed Internal kini merender iframe hanya dari sumber HTTPS yang terdaftar dan path yang lolos allowlist; iframe memiliki sandbox, title aksesibilitas, lazy loading, tinggi terbatasi, tautan fallback, dan CSP frame-src yang hanya mengizinkan origin terkait.
- Album Foto Drive kini menyediakan lightbox native berbasis `<dialog>` yang dapat dibuka dengan tombol keyboard-accessible, menampilkan pratinjau gambar besar, mendukung tutup/klik backdrop/Escape, dan tetap menyediakan tautan terpisah ke file Google Drive.
- Tabel cache metadata `drive_album_file` dan log `drive_album_sync_log` serta layanan snapshot Google Drive kini tersedia. Sinkronisasi membaca seluruh halaman dan izin sebelum transaksi DB. Semua foto pada folder tepercaya yang memiliki izin `anyone: reader` otomatis tersedia bagi album; tidak ada persetujuan foto satu per satu. File yang hilang atau kehilangan izin publik tidak ditampilkan. Kegagalan API mempertahankan snapshot terakhir. Metadata URL thumbnail dan tautan Drive disimpan untuk renderer.
- Adapter read-only Google Drive API v3 kini tersedia dengan token provider yang diinjeksi, daftar metadata foto per folder, pagination, normalisasi metadata, dan pemeriksaan izin `anyone: reader`. Provider OAuth service account opsional menandatangani JWT RS256, mengambil token Bearer, menyimpan token hanya di memori proses, dan membaca file kredensial dari luar repository melalui `PPID_GOOGLE_DRIVE_SERVICE_ACCOUNT_FILE`. Renderer publik kini mengambil metadata foto dari snapshot Drive hanya untuk folder tepercaya yang tepat, memfilter `available=1` dan `public_readable=1`, membatasi 100 foto, serta memvalidasi host HTTPS URL thumbnail/tautan sebelum ditampilkan. Command `drive:sync-albums` tersedia untuk sinkronisasi seluruh sumber tepercaya melalui cron/Windows Task Scheduler. Kontrol sinkronisasi manual tersedia bagi Super Admin dan Operator. Kredensial aktual, jadwal pada lingkungan hosting, dan uji browser album masih terbuka.

- CI #1065 pada commit `6991732e14cd133133565b208e5c0ff81b822099`: PASS; lightbox Album Foto Drive dan regresi renderer lulus.

## Batas acceptance yang masih terbuka

1. Browser acceptance desktop/mobile untuk Super Admin dan Operator: Page Editor, Library Objek, Media Library, preview, publikasi, navigasi, dan seluruh renderer.
2. Uji Embed Internal dengan subdomain target sebenarnya: CSP frame-ancestors, X-Frame-Options, cookie/session lintas origin, login, dan otorisasi. Jangan embed data terbatas tanpa persetujuan.
3. Uji sinkronisasi WordPress dan SAPA dari lingkungan lokal/hosting; verifikasi binding dataset WordPress ke Datatable dan metrik SAPA ke Statistik, termasuk indikator snapshot kedaluwarsa.
4. Konfigurasikan file kredensial Service Account aktual di luar repository dan berikan akses Viewer hanya ke folder yang diperlukan; lalu uji koneksi Google Drive dari lingkungan lokal/hosting.
5. Proxy/cache media lokal dan uji browser album masih terbuka. Penjadwalan tersedia sebagai command CLI; konfigurasi cron/Task Scheduler di lingkungan target masih perlu dilakukan. UI persetujuan operator tidak diperlukan: kelayakan tampil ditentukan oleh izin publik `anyone: reader` pada Google Drive. Provider kredensial belum dikonfigurasi dan belum ada koneksi Drive nyata.
6. Acceptance menyeluruh sebelum fase pengisian konten. Konten institusi resmi tetap menunggu data dari pemilik proyek.

## Perlindungan database dan lingkungan

- Database aplikasi lokal `ppid` tidak disentuh oleh perubahan ini.
- CI memakai database uji terisolasi untuk MySQL 5.7 dan MariaDB 10.4.
- Jangan menjalankan reset, upgrade, atau seeder terhadap database `ppid` lokal. Hosting tetap ditunda sampai acceptance lokal.


# STATUS TERKINI — 19 Desember 2026, 22:07 WIB

**Acuan normatif aktif: Master CMS v3.2** (`docs/MASTER-CMS.md`). Catatan status dan plan v3.1 di bawah merupakan riwayat/baseline yang harus dibaca tunduk pada Master v3.2.

- Refactoring Landing Page diteruskan pada branch `main`: Home dan halaman dinamis memakai `PageRendererService`/layout publik yang sama; susunan konten bersumber dari `halaman_blok`.
- Pengaturan Beranda legacy dialihkan ke Page Editor; validasi slot legacy dan default seeder hero/slot sudah dipensiunkan. Nilai legacy di database lama tidak dihapus secara destruktif.
- CI run #1000 gagal pada PHP syntax check karena deklarasi namespace/import di `app/Controllers/Home.php` berisi separator namespace ganda. Penyebab telah dikonfirmasi dari log.
- Perbaikan namespace telah di-commit ke `main` pada commit `7a62d17`. CI run #1001 untuk MySQL 5.7 dan MariaDB 10.4 sedang berjalan; PHPUnit belum boleh dinyatakan lulus sampai kedua matriks selesai.
- Database aplikasi `ppid` dan dump `ppid (7).sql` tidak diubah oleh pekerjaan ini. Tidak ada reset database pada tahap ini.

---

## Update integrasi eksternal — 19 Desember 2026
- WordPress Matsafour: konektor REST API publik, cache berita, log sinkronisasi, dan command `wordpress:sync` telah ditambahkan. Endpoint situs belum berhasil diverifikasi dari lingkungan ini; uji koneksi lokal diperlukan.
- SAPA: konektor action `ulasanPublik`, penyimpanan agregat saja (jumlah, rata-rata, sebaran bintang 1–5), log sinkronisasi, dan command `sapa:sync` telah ditambahkan. Array ulasan individual sengaja tidak disimpan.
- Landing Page membaca cache lokal untuk slot berita dan statistik. Kegagalan API mempertahankan cache sebelumnya.
- Penjadwalan disediakan melalui CLI setiap 30 menit; pengaturan SAPA harus diaktifkan. Panduan: [INTEGRASI-SAPA.md](INTEGRASI-SAPA.md) dan [INTEGRASI-WORDPRESS.md](INTEGRASI-WORDPRESS.md).
- Perubahan SEO sebelumnya juga diperbaiki untuk mempertahankan kontrak noindex mockup.
- **Belum acceptance:** jangan anggap integrasi aktif sebelum CI lulus, perintah sinkronisasi diuji di lokal, dan hasil Landing Page diperiksa di browser. Belum ada perubahan skema database.

# STATUS — PPID CMS MTsN 4 Jombang
## Verifikasi terbaru — 19 Desember 2026 (setelah commit 677fa54)

- Pemilik proyek menjalankan `powershell.exe -NoProfile -ExecutionPolicy Bypass -File .\\scripts\\db-seed-test.ps1`; seeder `ppid_test` berhasil dua kali dan idempotensi terverifikasi.
- Jumlah data tes setelah seeding: 35 halaman, 7 menu, 29 submenu, 34 objek, dan 21 item.
- PHPUnit lokal pada commit `677fa5450f8d944495a72cffd793f8687026faf6`: **151 tes, 769 assertions, 0 failure, 0 error**. Satu runner warning Xdebug hanya terkait konfigurasi coverage.
- GitHub Actions run #919 untuk commit yang sama: **PASS**, termasuk matriks MySQL 5.7 dan MariaDB 10.4.
- Dengan bukti ini, pemeriksaan otomatis kontrak registry tujuh Objek dan fallback renderer Album Foto Drive/Embed Internal lulus. Acceptance browser desktop/mobile, alur editor/operator, dan security review tetap belum dilakukan; jangan menyatakan Tahap D–E diterima penuh sebelum pemeriksaan tersebut.
- Database aplikasi `ppid` tidak disentuh dalam proses ini; seeding hanya menargetkan `ppid_test`.

## Diperbarui 19 Desember 2026

**Acuan sistem:** [MASTER-CMS.md](MASTER-CMS.md) v3.1.  
**Acuan struktur website dan seed konten:** [DATA-MENU-HALAMAN-SEED.md](DATA-MENU-HALAMAN-SEED.md) v1.0.  
**Branch kerja:** main. Pola kerja main-only; tidak menggunakan force push.

## Kondisi aktif

**Tahap D–E — penguatan kontrak dan fallback renderer:** tes kontrak tujuh tipe Objek dan tes fallback Album Foto Drive/Embed Internal telah lulus pada PHPUnit lokal (151 tes/769 assertions) dan CI MySQL 5.7/MariaDB 10.4. Pemeriksaan browser desktop/mobile dan acceptance fungsional masih menunggu.


**Tahap C — unggah media langsung dari Page Editor:** panel Media Library pada editor kini menyediakan form unggah gambar (JPG/PNG/GIF/WebP, batas dan validasi mengikuti Media Library). Endpoint unggah yang sama mengembalikan metadata gambar dalam format JSON untuk permintaan editor, lalu gambar dimasukkan ke alur penyisipan inline. Teks alternatif wajib diisi. Tes feature ditambahkan untuk memastikan kontrol unggah dan pencarian tersedia. Perubahan ini menunggu PHPUnit lokal dan pemeriksaan browser; belum dinyatakan lulus.

**Tahap C — penyempurnaan alur pembuatan halaman:** halaman dinamis sudah dibuat bersama blok Teks Kaya awal secara atomik. Alur setelah penyimpanan kini diarahkan langsung ke Page Editor agar operator dapat segera mulai menulis, menyisipkan gambar, dan menambahkan Objek. Verifikasi browser tetap dijadwalkan bersama pemilik proyek; belum dinyatakan lulus.

**Verifikasi PHPUnit lokal terakhir yang dilaporkan pemilik proyek:** commit `bfea62b6b316f8432fa0f21af854ec9ff34fc4b7`, 148 tes dan 706 assertions lulus; satu warning Xdebug hanya terkait konfigurasi coverage. Perubahan setelah commit tersebut harus diuji ulang.

**Penyempurnaan renderer Grafik dan Statistik (menunggu PHPUnit lokal):** Grafik Pie kini menolak payload dengan nilai negatif pada saat render publik dan menampilkan pesan yang menjelaskan masalah, sehingga tidak menghasilkan rentang `conic-gradient` yang tidak valid. Validasi form Grafik Pie juga sudah menolak nilai negatif. Statistik kini memiliki pilihan warna terkurasi dari palet registry dan renderer menerapkan warna yang dipilih; warna default `emerald`. Tes regresi ditambahkan untuk kedua perilaku ini.


**Renderer Grafik dan Statistik:** Grafik menangani payload tersimpan yang tidak valid dengan empty state, menghitung rentang numerik dengan aman saat pasangan nilai kosong, mempertahankan visualisasi batang/garis, dan tidak mengubah pie bernilai total nol menjadi grafik batang. Pie memiliki deskripsi aksesibel dan legenda nilai. Tes feature mencakup batang dengan nilai negatif, garis, pie, pie kosong, payload rusak, serta escaping dan penanda dummy Statistik. Perbaikan renderer publik dan tes regresi sudah diterapkan di main; menunggu verifikasi PHPUnit lokal.

**Renderer Datatable:** pengujian feature memeriksa status lampiran. Hanya file yang ditemukan melalui join (belum dihapus) dan berstatus `ok` yang ditampilkan tersedia; file belum diverifikasi atau sudah dihapus ditampilkan tidak tersedia. URL dokumen tidak dirender ke publik sampai izin akses dipastikan. Menunggu verifikasi PHPUnit lokal.

**Keamanan renderer CTA:** tujuan tautan kini divalidasi ulang saat render publik, bukan hanya saat penyimpanan. Skema selain HTTP/HTTPS dan rute internal root-relative yang tidak aman ditolak; tautan tab baru tetap memakai `noopener noreferrer`. Tes feature mencakup data tersimpan berisi `javascript:` serta atribut aksesibilitas dan keamanan tautan eksternal. Menunggu verifikasi PHPUnit lokal.

**Pembaruan Tahap E:** Renderer Kalender mode bulanan kini menampilkan agenda multi-hari pada setiap tanggal yang dicakup, termasuk ketika rentang agenda melewati pergantian bulan. Pengujian feature ditambahkan untuk rentang 30 Desember 2026–2 Januari 2027. Perubahan ini belum dinyatakan diterima sampai PHPUnit lokal dijalankan.

**Pembaruan Tahap D–E:** validasi angka Statistik menolak nilai non-finite; Grafik Pie memiliki warna segmen dan legenda yang berbeda; Kalender mengikuti mode bulanan/agenda dengan fallback agenda pada layar mobile. Lampiran Datatable hanya menerima PDF/DOCX/XLSX dengan status tautan terverifikasi (`ok`); renderer memeriksa ulang status dan penghapusan file sebelum menampilkan ketersediaannya. Validasi konfigurasi Datatable juga menolak lebih dari 8 kolom yang dikirim melalui request. Filter Library Objek kini mencakup seluruh tujuh tipe objek. URL/akses dokumen publik belum diaktifkan sebelum izin akses dipastikan. Album Foto Drive dan Embed Internal tetap menunggu sumber dan izin Tahap F.

Pengerjaan berada pada penyelesaian audit fungsional Tahap D–E berdasarkan Master v3.1 dan source repository.\n\n**Verifikasi lokal terbaru (19 Desember 2026):** pemilik proyek menjalankan PHPUnit pada commit `fd9278b4c1f024b2e8fde0b32aea2ef734ebaec1`; hasil 144 tes dan 679 assertions lulus tanpa kegagalan. Satu PHPUnit runner warning meminta `XDEBUG_MODE=coverage` atau `xdebug.mode=coverage`; ini hanya memengaruhi pengumpulan coverage, bukan kelulusan tes.\n\n**Temuan audit Library Objek:** label field Teks Aksesibilitas CTA sebelumnya menyebut opsional, padahal validasi server mewajibkan nilainya; label telah diselaraskan. Placeholder Album Foto Drive dan Embed Internal kini sama-sama merujuk Tahap F sesuai urutan Master v3.1. Integrasi tetap nonaktif/placeholder sampai sumber dan izin tersedia.

### Sudah diterapkan pada repository

1. **Seed website**
   - 35 halaman: 1 Landing Page dan 34 halaman dinamis.
   - 7 menu utama dan 29 submenu.
   - 34 objek awal: 24 CTA, 4 Datatable, 5 Embed Internal, dan 1 Album Foto Drive.
   - 21 baris item konten simulasi.
   - 68 blok halaman: 34 blok Teks Kaya dan 34 blok Objek.
   - Seeder idempoten; konten yang sudah diedit operator tidak ditimpa saat seed dijalankan ulang.
   - Seluruh data contoh diberi is_mockup; pada environment production halaman dan item contoh dibuat draft.

2. **Navigasi dan halaman publik**
   - Navigasi dibaca dari tabel menu dan sub_menu.
   - Halaman dengan slug bertingkat, misalnya /ppid/profil, didukung oleh route publik.
   - Editor Halaman menerima slug bertingkat yang tervalidasi.
   - Beranda dan halaman dinamis menampilkan penanda konten simulasi.
   - Menu lama yang tidak termasuk struktur baru dinonaktifkan oleh seeder navigasi; record lama tidak dihapus secara serampangan.

3. **Penyelarasan model data**
   - halaman_blok menjadi satu-satunya mekanisme penempatan konten/objek.
   - Skema fresh v3.1 tidak lagi membuat halaman_objek, jenis_konten, kategori_data, halaman.jenis_konten_id, atau item_konten.kategori_id.
   - Controller Halaman, Master, dan Objek diselaraskan agar tidak memakai dependensi tersebut.
   - Master kategori PPID dihapus; tabel tahun tetap tersedia untuk kebutuhan tahun yang dikelola operator.

4. **Migrasi dan pengamanan database**
   - database/patches/003_retire_legacy_page_and_category_schema.sql memindahkan relasi objek lama ke halaman_blok, mempertahankan nama kategori lama sebagai teks ringkasan item, lalu menghapus struktur legacy.
   - scripts/db-upgrade-v3.1.ps1 memeriksa target database ppid, membuat backup penuh sebelum migrasi, menjalankan patch dan seeder, serta memverifikasi jumlah akun dan Settings.
   - scripts/db-seed-test.ps1 mengunci proses seeding pengujian ke ppid_test.
   - .gitignore mengecualikan folder backup lokal.

### Database lokal

**Database lokal ppid telah ditingkatkan ke skema CMS v3.1 dan seed awal telah diterapkan.** Jangan menjalankan reset atau upgrade ulang pada ppid tanpa temuan audit baru dan rencana backup/restore khusus. Database ppid_test tetap terisolasi untuk PHPUnit dan reset pengujian.

Akun, autentikasi Shield, Settings, konfigurasi, secret, dan audit log diperlakukan sebagai data terlindungi. Script migrasi tidak menghapusnya dan memverifikasi jumlah akun/Settings sebelum dan sesudah.

## Status pengujian

- **CI run #747: PASS** pada MySQL 5.7 dan MariaDB 10.4.
- Masing-masing matriks: 122 tes dan 535 assertions lulus.
- Import skema fresh, seed dua kali, hitungan menu/halaman/objek/item/blok, PHP syntax check, dan migrasi legacy dengan fixture berhasil.
- Pengujian browser lokal dan penerapan patch ke database lokal belum dilakukan.

## Langkah berikutnya

1. Tarik main dan jalankan PHPUnit terhadap database ppid_test; pastikan tes kontrak registry dan fallback renderer lulus.
2. Lakukan pemeriksaan browser untuk Library Objek, Page Editor, preview draft, seluruh renderer, empty/error state, dan tampilan mobile.
3. Tahap D–E baru dapat diterima setelah tes dan browser diverifikasi. Tahap F tetap menunggu sumber/izin integrasi eksternal; setelah itu Tahap G acceptance dan security.

## Aturan

- Jangan menjalankan reset terhadap ppid; script reset pengujian hanya untuk ppid_test.
- Jangan menjalankan patch SQL manual tanpa backup.
- Jangan mengaktifkan Embed/Drive/mirror sebelum sumber, izin, dan allowlist diverifikasi.
- Jangan mengganti placeholder dengan fakta resmi yang belum diberikan.
- Laporkan commit SHA dan hasil tes yang benar-benar dijalankan; jangan mengklaim tes lokal/browser yang belum dilakukan.


## Integrasi Landing Page — SAPA dan WordPress (20 Desember 2026)

- Batas berita Beranda dikunci pada **6 posting terbaru dari seluruh kategori** melalui pengaturan `wp_jumlah_beranda=6`; tidak ada filter kategori.
- Snapshot SAPA kini mencakup metrik agregat, sebaran bintang, statistik per layanan, dan maksimal 20 ulasan terbaru pada tabel `sapa_ulasan`. Landing Page menampilkan 6 ulasan terbaru dari snapshot lokal.
- Ulasan divalidasi sebelum disimpan; penggantian snapshot dilakukan di dalam transaksi yang sama dengan metrik. Renderer hanya membaca database lokal dan melakukan escaping pada seluruh teks ulasan.
- Skema fresh diperbarui dan patch aditif `database/patches/005_sapa_public_reviews_snapshot.sql` disediakan. Patch belum dijalankan pada database lokal; database aplikasi tidak disentuh.
- Sinkronisasi SAPA/WordPress dan acceptance browser tetap perlu diuji pada lingkungan lokal. Tidak ada klaim pengujian runtime pada commit ini.


## Integrasi dan Landing Page — lanjutan 20 Desember 2026

- Super Admin dan Operator kini memiliki akses ke halaman sinkronisasi WordPress Matsafour dan SAPA. Operator hanya dapat menjalankan sinkronisasi; pengaturan endpoint, timeout, TTL, dan jumlah berita tetap hanya dapat diubah Super Admin.
- Menu Sumber Tepercaya menggabungkan registry folder Google Drive dan Embed Internal. Super Admin maupun Operator dapat menambah/mengelola kedua jenis sumber melalui satu halaman; perlindungan referensi Objek tetap berlaku.
- Aksi sinkronisasi WordPress/SAPA memakai POST dengan autentikasi sesi, filter grup, CSRF global, dan pencatatan Activity Log.
- CI untuk perubahan sebelumnya sempat berjalan, tetapi hasil final belum terkonfirmasi. Perubahan lanjutan setelahnya belum memiliki hasil CI yang dapat dinyatakan lulus. Acceptance browser dan uji sinkronisasi ke layanan eksternal belum dilakukan.


### Penyempurnaan tampilan SAPA dan kompatibilitas patch

- Landing Page menampilkan seluruh statistik per layanan yang diterima dari API SAPA, bukan hanya enam layanan teratas. Kode layanan berbentuk slug diformat menjadi label yang mudah dibaca tanpa mengubah identitas sumber.
- Daftar enam ulasan terbaru ditampilkan dengan gaya visual tersendiri.
- Renderer memeriksa keberadaan tabel `sapa_ulasan` sebelum membaca snapshot, sehingga halaman publik tidak gagal hanya karena patch 005 belum diterapkan. Tombol sinkronisasi SAPA baru dapat berhasil setelah patch diterapkan.
- Database lokal tetap tidak disentuh. Patch 005 masih perlu diterapkan setelah backup dan verifikasi target database.


## Audit integrasi WordPress dan SAPA — 20 Desember 2026

- SAPA: validasi snapshot kini memastikan total ulasan sama dengan jumlah sebaran bintang dan akumulasi jumlah per layanan. Ketidaksesuaian membatalkan transaksi sehingga snapshot lama tetap dipakai.
- SAPA: kontrak ulasan publik terbaru diuji sesuai field `nama`, `layanan`, `bintang`, `komentar`, `waktu`, dan `urut`. Hanya field publik yang dipetakan ke tabel snapshot.
- WordPress: jumlah posting beranda kini benar-benar mengikuti pengaturan 1–24; sebelumnya service memaksa minimum enam meskipun form dan validasi menerima satu.
- Panel pengaturan WordPress/SAPA menampilkan percobaan terakhir, sinkronisasi sukses terakhir, dan pesan kegagalan terakhir.
- Unit test SAPA diperbarui untuk kontrak review publik dan konsistensi agregat; unit test WordPress menegaskan rentang jumlah posting.
- CI run #1179 berhasil melewati setup container, checkout, dan setup PHP, tetapi dibatalkan saat instalasi dependensi Composer. PHP lint dan PHPUnit belum berjalan; hasil tes belum dapat dinyatakan lulus.
- Database lokal tidak diubah. Patch `005_sapa_public_reviews_snapshot.sql` tetap harus diterapkan pada database target setelah backup dan verifikasi.

- Audit log CI #1187 menunjukkan reset dan migrasi berhasil pada MySQL 5.7 serta MariaDB 10.4, tetapi pemeriksaan seed gagal karena ekspektasi objek/blok belum menghitung seluruh spesifikasi. Rekonsiliasi dari `PpidPagesSeeder`: 24 CTA halaman indeks + 11 objek halaman layanan + 8 CTA/program Beranda + 2 objek integrasi WordPress/SAPA = **45 objek**. Ditambah 35 blok Teks Kaya menghasilkan **80 blok**. Ini bukan duplikasi seeder: workflow sebelumnya hanya memeriksa total akhir dan tidak membandingkan hasil seed pertama dengan kedua. Workflow kini membandingkan snapshot jumlah setelah seed pertama dan kedua, lalu memvalidasi total `7 29 0 7 35 45 80 0 0`. Commit `50a887e` memuat perbaikan; CI baru masih menunggu hasil. Database aplikasi lokal tidak disentuh.


## 20 Desember 2026 — Koreksi renderer Landing Page

Audit renderer publik menemukan bahwa filter Landing Page sebelumnya menghapus **semua Objek Statistik non-SAPA**, termasuk Statistik Madrasah manual yang valid. Filter yang sama juga diterapkan saat preview sehingga konten simulasi dan album kosong tidak dapat diperiksa editor. Ini bertentangan dengan pemisahan Statistik Layanan Publik SAPA dan Statistik Madrasah serta tujuan preview.

Perbaikan pada `PageRendererService`:
- Statistik Madrasah manual yang bukan mockup tetap dirender pada Landing Page.
- Statistik bertanda `is_mockup` tetap disembunyikan pada halaman publik.
- Preview mempertahankan objek mockup dan album kosong agar editor dapat meninjau tampilan/empty state; halaman preview tetap noindex dan no-store melalui controller.
- Filter tabel pengumuman simulasi tetap berlaku pada halaman publik, tanpa duplikasi filter.

Regresi ditambahkan pada `PublicPageRenderingTest` untuk memastikan statistik manual tampil, statistik mockup tersembunyi di publik, dan keduanya terlihat pada preview dengan penanda simulasi.

Tidak ada perubahan schema, tabel, kolom, migration, patch SQL, atau database lokal. Verifikasi CI untuk commit ini dicatat setelah workflow selesai.


## 20 Desember 2026 — Ketahanan perhitungan Grafik publik

Audit lanjutan menemukan bahwa nilai grafik yang masing-masing masih finite dapat menghasilkan overflow saat rentang dihitung dengan pengurangan atau total pie dihitung dengan penjumlahan langsung. Dampaknya koordinat SVG atau persentase diagram dapat menjadi `INF`/`NAN` dan grafik tidak valid.

Renderer Grafik kini menormalisasi nilai terhadap nilai absolut maksimum sebelum menghitung rentang koordinat dan bobot pie. Nilai asli tetap dipakai sebagai label yang ditampilkan. Tes regresi feature mencakup grafik garis dengan nilai ekstrem positif/negatif dan diagram pie dengan total yang melampaui rentang float biasa.

Tidak ada perubahan schema, migration, patch SQL, atau database lokal. Hasil CI dicatat setelah workflow selesai.


## 20 Desember 2026 — Pengamanan tautan Datatable publik

Pemeriksaan renderer Datatable menemukan bahwa kolom `tautan` pada item konten biasa langsung mencetak nilai tersimpan ke atribut `href`. HTML escaping tidak mencegah skema aktif seperti `javascript:` sehingga nilai lama atau data yang dimodifikasi di luar form dapat menjadi tautan berbahaya.

Renderer kini memvalidasi ulang tautan saat output: hanya URL absolut HTTP/HTTPS tanpa kredensial atau rute internal root-relative yang aman yang dijadikan tautan. Skema lain, path traversal, backslash, dan separator/control yang di-encode ditampilkan sebagai tanda kosong, bukan tautan. Tes feature mencakup URL javascript, URL HTTPS aman, dan rute internal.

Tidak ada perubahan schema, migration, patch SQL, atau database lokal. Verifikasi CI dicatat setelah workflow commit terbaru selesai.


### Catatan koreksi verifikasi grafik dan Datatable

CI #1377 (commit normalisasi grafik) gagal pada dua ekspektasi tes, bukan pada PHP syntax: tes feature memeriksa substring `INF` di seluruh HTML sehingga cocok dengan teks halaman/CSS yang tidak terkait geometri SVG; tes kontrak unit masih mengunci rumus lama sebelum normalisasi. Kedua tes diperbaiki agar memeriksa atribut geometri grafik saja dan kontrak mengikuti rumus normalisasi baru. Perbaikan keamanan tautan Datatable juga menambahkan validasi ulang URL tersimpan saat render. CI untuk rangkaian koreksi terbaru masih menunggu hasil.


### Audit konsistensi proses — 20 Desember 2026

- CI commit `d44b196` telah lulus pada MySQL 5.7 dan MariaDB 10.4 (PHP syntax check dan PHPUnit).
- Audit menemukan race condition antara pemasangan Objek dan penghapusan Halaman: pemeriksaan status Halaman sebelumnya tidak mengunci baris induk.
- `PageBlockService::attachObject()` kini mengunci baris Halaman dalam transaksi sebelum mengunci Objek. Tes kontrak ditambahkan untuk memastikan lock Halaman digunakan.
- Perubahan terbaru: commit `35ddd2d` (implementasi) dan `0ec0503` (tes). CI untuk rangkaian perubahan terbaru masih menunggu.
- Database lokal `ppid` tidak disentuh; belum ada acceptance browser.
- Penguncian diperluas ke seluruh aksi Page Editor: controller mengunci baris Halaman sebelum dispatch aksi blok. Tes kontrak memeriksa lock terjadi sebelum switch aksi. Implementasi commit `a48c0d4`, tes commit `81ac535`; CI untuk HEAD terbaru menunggu.


### Audit pemulihan navigasi dan referensi Objek — 20 Desember 2026

- Menu/Sub-menu: penanda `deleted_with_menu` membedakan cascade delete dari penghapusan mandiri, menghindari restore anak yang salah akibat timestamp sama.
- Restore Menu/Sub-menu mengunci parent dan target page serta memvalidasi status/rezim tujuan. Anak cascade yang target halamannya belum aktif tetap diarsipkan.
- Store/update navigasi mengunci referensi Menu dan Halaman. Soft-delete Halaman ditolak jika masih direferensikan Menu/Sub-menu.
- Objek: restore kini mengunci row, memvalidasi JSON dan source key/path Drive/Embed, serta memaksa status nonaktif jika jenis registry nonaktif.
- Skema menambah `sub_menu.deleted_with_menu`; patch idempotent `database/patches/007_submenu_restore_ownership.sql` ditambahkan ke `scripts/db-upgrade-v3.1.ps1`.
- Tes kontrak ditambahkan pada MasterModuleConfigurationTest dan ObjectRegistryContractTest. CI terbaru menunggu.
- Perubahan belum diterapkan ke database lokal `ppid`; acceptance lokal/browser tetap pending.
- Urutan lock diseragamkan menjadi Menu induk → Halaman tujuan → Sub-menu pada mutasi navigasi. Restore Sub-menu mengunci Menu dan Halaman sebelum row Sub-menu. Skrip upgrade juga diperbaiki agar normalisasi path Windows mengganti satu separator backslash, bukan dua.


### Audit konsistensi sumber integrasi — 20 Desember 2026

- CI run #1496 gagal pada PHP syntax check karena salah escape Throwable di MasterController.php; PHPUnit tidak sempat berjalan. Diperbaiki pada commit 070a6e4.
- Audit menemukan race condition pada perubahan allowlist Drive/Embed: pemeriksaan referensi sebelumnya berlangsung sebelum transaksi, sedangkan mutasi Objek juga membaca allowlist sebelum transaksi.
- Perubahan allowlist kini mengunci baris jenis Objek yang sesuai di dalam transaksi sebelum pemeriksaan referensi dan penyimpanan Settings.
- Pembuatan/perubahan Objek kini mengunci baris jenis Objek yang sama sebelum membaca allowlist dan menyimpan data. Kunci bersama menyerialisasi dua jalur perubahan.
- Tes kontrak ditambahkan untuk urutan penguncian dan perlindungan referensi.
- Validasi CI untuk rangkaian perbaikan ini masih berjalan; jangan anggap lulus sampai kedua matriks MySQL 5.7 dan MariaDB 10.4 selesai.
- Database lokal ppid tidak disentuh; acceptance browser tetap pending.


### Audit lanjutan Album Foto Google Drive — 20 Desember 2026

- Pemulihan Objek sebelumnya belum memakai mutex jenis Objek yang dipakai perubahan allowlist. Restore kini mengunci jenis Objek terlebih dahulu, kemudian row Objek, baru memvalidasi sumber tepercaya.
- Sinkronisasi Drive kini memakai advisory lock per source key untuk menolak sinkronisasi manual/terjadwal yang tumpang tindih.
- Setelah remote API selesai, proses mengunci jenis Objek album, membaca ulang allowlist dari tabel Settings, dan memastikan folder ID belum berubah sebelum menerbitkan snapshot. Snapshot ditolak jika identitas sumber berubah selama pengambilan data.
- Tes ditambahkan untuk source/folder mismatch, advisory lock, dan urutan lock restore.
- Validasi CI untuk rangkaian ini belum dikonfirmasi. Database lokal ppid dan pengujian browser tidak disentuh.


### Audit konsistensi menyeluruh Objek — tambahan 20 Desember 2026

- Ditemukan dan diperbaiki ketidakselarasan status aktif Master Jenis Objek: renderer publik kini hanya memuat jenis aktif; Page Editor mengunci dan memeriksa jenis aktif saat attach; form edit tidak dapat mengaktifkan instance ketika jenisnya nonaktif.
- Restore blok Objek pada Page Editor kini transaksional dan mengunci referensi dalam urutan halaman → jenis → instance → blok. Restore ditolak bila jenis atau instance tidak aktif.
- Riwayat sinkronisasi Album Foto kini menyimpan folder ID. Panel operator hanya menghitung foto dan mengambil riwayat untuk folder yang saat ini dikonfigurasi, sehingga cache/log dari folder lama tidak disajikan sebagai status folder baru.
- Patch 008 idempotent ditambahkan ke skrip upgrade. CI untuk perubahan tambahan ini masih menunggu.


### Audit kontrak konfigurasi renderer — 20 Desember 2026

- Menemukan konfigurasi Datatable yang tersisa dari rancangan lama (`mode_aksi`, `sumber`) tanpa konsumen; keduanya dihapus dari default seeder. `profil_dokumen` tetap dipertahankan karena dipakai Item Konten untuk mengatur kewajiban lampiran.
- Menambahkan pilihan tampilan tabel/kartu untuk Datatable berita WordPress dan menyelaraskan default seeder.
- Album Foto kini benar-benar menerapkan jumlah kolom grid; opsi cache per-Objek yang belum memiliki implementasi dihapus.
- Grafik kini menerapkan konfigurasi tinggi untuk area visual, termasuk pie; Embed Internal mematuhi toggle tampilkan tautan.
- Tes feature dan kontrak ditambahkan untuk mencegah opsi editor tanpa perilaku renderer.


### Audit Item Konten dan Media Library — tambahan 20 Desember 2026

- Item Konten kini memeriksa status aktif jenis Objek, mengunci jenis dan instance sebelum mutasi, serta mengunci baris Item untuk update/delete/restore. Ini menutup race antara insert Item dan soft-delete Objek.
- Lampiran Item dikunci dan divalidasi ulang di dalam transaksi; restore Item juga menolak lampiran yang tidak lagi aktif/valid.
- Penghapusan Media Library kini mengunci file sebelum memeriksa referensi. Rich Text dan pengaturan logo/favicon mengunci file yang direferensikan sebelum menyimpan perubahan.
- `profil_dokumen` bukan konfigurasi mati: tetap dipertahankan dan diuji karena dipakai untuk mewajibkan/menolak lampiran pada Item Konten.
- CI untuk kumpulan perubahan terbaru masih menunggu.


### Penutupan audit referensi Media Library — 20 Desember 2026

- Audit menemukan referensi Settings lain selain logo/favicon: `landing_hero_background` dan `seo_og_default`. Keduanya kini diperiksa saat penghapusan media dan dikunci saat Settings menambahkan referensi.
- `seo_og_default` sekarang menerima URL HTTP(S) atau `/media/ID`; layout publik menghasilkan URL absolut untuk media lokal. Path internal sembarang ditolak.
- Media picker, validasi logo, pemilihan gambar Objek, dan pemulihan media diselaraskan pada MIME JPEG/PNG/GIF/WebP; favicon hanya PNG.
- Penguncian media mencakup Rich Text, Item Konten, logo, favicon, Hero, dan Open Graph.


### Audit konsistensi lanjutan — hasil validasi 20 Desember 2026

- Page Editor tidak lagi menawarkan instance dari jenis Objek nonaktif. Blok lama tetap terlihat di editor dengan peringatan; daftar Objek juga menampilkan status efektif jenis Master.
- Filter renderer publik untuk `jenis_objek.aktif` telah diverifikasi dan dipertahankan. Tidak diperlukan perubahan pada filter renderer tersebut.
- Rich Text create/update/restore mengunci file Media Library yang dirujuk. Penggunaan gambar yang sama berulang kali tetap menghasilkan seluruh junction reference, tetapi lock database dideduplikasi per file.
- Renderer Grafik, Statistik, dan Album Foto diselaraskan dengan CSP tanpa inline style attributes. Page Editor media picker juga tidak lagi memodifikasi `element.style`.
- Embed Internal mempertahankan tautan buka-tab secara default untuk konfigurasi legacy; opsi `tampilkan_tautan` tetap dapat mematikannya secara eksplisit.
- CI commit `3ff9801435202f904ca05849011c8209df7c18f7` lulus pada MySQL 5.7 dan MariaDB 10.4, termasuk PHP syntax check dan PHPUnit.


### Audit integrasi ke renderer publik — 20 Desember 2026

- Dataset SAPA kini mempertahankan jumlah layanan valid sebelum pemotongan lima peringkat teratas. Tampilan dapat menyebutkan dengan benar bahwa lima layanan teratas ditampilkan dari total layanan, tanpa mengubah batas lima data publik.
- Panel SAPA pada Beranda dan Datatable WordPress kini menampilkan sumber, waktu snapshot sukses, serta peringatan ketika sinkronisasi terakhir gagal atau snapshot mungkin kedaluwarsa. Snapshot sukses sebelumnya tetap dipakai saat percobaan sinkronisasi gagal.
- Pemeriksaan konteks halaman: `renderPage()` meneruskan array Halaman ke `public/page`, lalu setiap view Objek menerima `page` beserta `object`, `items`, dan `pagination`. Kontrak rezim Landing Page/dinamis sudah dipenuhi; tidak diperlukan perubahan jalur renderer.
- Unit test kontrak ditambahkan untuk total layanan SAPA dan indikator freshness pada tampilan publik.
- Commit: `7686347`, `40047bd`, `52776bb`, `6462b9b`. CI push #50616590164 sedang berjalan pada MySQL 5.7 dan MariaDB 10.4; syntax check dan PHPUnit belum selesai saat catatan ini dibuat.
- Database lokal dan sinkronisasi endpoint eksternal tidak disentuh.


### Audit status snapshot Album Foto Google Drive — 20 Desember 2026

- Renderer Album Foto kini membaca log sinkronisasi berdasarkan pasangan sumber dan folder aktif yang sama dengan snapshot foto. Metadata menampilkan waktu sinkronisasi sukses terakhir dan status percobaan terakhir.
- Halaman publik memberi tahu pengunjung ketika sinkronisasi terbaru gagal, sambil tetap menampilkan foto dari snapshot sukses sebelumnya. Pesan error teknis internal tidak diekspos ke publik.
- Tes feature ditambahkan untuk skenario sinkronisasi sukses diikuti kegagalan, memastikan foto lama tetap tampil dan statusnya dijelaskan.
- Commit: `8ad97e1`, `b4e3c60`, `00f51cb`. CI untuk rangkaian perubahan ini masih menunggu.
- Database lokal dan API Google Drive tidak disentuh.


### Tindak lanjut hasil CI — 20 Desember 2026

- CI MySQL 5.7 dan MariaDB 10.4 berhasil melewati setup, validasi PowerShell, Composer, reset database uji, migrasi legacy, idempotensi seeder, dan PHP syntax check. PHPUnit menemukan 3 assertion statis yang masih mengharapkan ekspresi lama: satu assertion gambar WordPress sebelum dukungan override lokal, dua assertion query pemulihan Sub-menu sebelum query lock dipisah dengan Query Builder.
- Assertion tes diperbarui agar menguji implementasi saat ini, bukan mengembalikan kode ke pola lama. Batas ulasan SAPA publik diseragamkan menjadi maksimum 5, sama dengan batas lima layanan teratas.
- Perubahan tes: `4a124a7`, `d2c3024`; batas SAPA: `527168b`; tes batas SAPA: `0182f35`.
- CI ulang berjalan setelah commit terakhir; hasil PHPUnit belum diklaim lulus sampai workflow selesai.


### Koreksi audit log sinkronisasi integrasi — 20 Desember 2026

- Ditemukan audit log ganda untuk sinkronisasi SAPA dan WordPress: service sudah mencatat audit dalam transaksi snapshot, tetapi controller juga menulis event kedua setelah transaksi selesai. Event controller dihapus; service menjadi satu-satunya pemilik event audit sehingga snapshot, log sinkronisasi, dan audit tetap atomik.
- Tes kontrak ditambahkan untuk memastikan controller tidak menulis audit duplikat dan kedua service tetap menulis audit transaksi.
- Tes CI yang gagal sebelumnya diperbaiki agar sesuai dengan ekspresi gambar lokal WordPress dan query pemulihan Menu/Sub-menu saat ini. SAPA kini membatasi ulasan terbaru maksimal lima selain lima layanan teratas.
- Commit: `9ab736a`, `fe8ae0f` (koreksi audit), `4a124a7`, `d2c3024`, `0182f35`, `527168b` (assertion dan batas SAPA), `b1b9b23` (uji batas query).
- Workflow ulang untuk commit terbaru sedang dijalankan; hasil PHPUnit belum terkonfirmasi.


### Integrasi gambar lokal berita WordPress — 20 Desember 2026

- Pengaturan WP kini memuat daftar artikel cache dan pemilih gambar pengganti dari Media Library; Admin dan Operator dapat menyimpan pilihan atau kembali ke gambar unggulan asli.
- Kontrak gambar diperbaiki: `gambar_path_lokal` menyimpan `/media/{id}`. Dataset memvalidasi record file lokal aktif dan mengeluarkan URL melalui controller `/media/{id}`, bukan `base_url(uploads/...)` yang tidak sesuai lokasi penyimpanan Media Library.
- Penghapusan file Media Library memeriksa referensi pada `wp_cache_post`; file yang masih dipakai tidak dapat dihapus. Penyimpanan pilihan gambar beserta Audit Log atomik, dan sinkronisasi mengunci baris artikel saat mempertahankan override.
- CI pertama mengungkap dua assertion kontrak usang. Tes diperbarui untuk menguji pemilih Media Library dan query row-lock aktual. CI final untuk commit `f282f74` lulus pada MySQL 5.7 dan MariaDB 10.4: **275 tests, 1509 assertions** pada masing-masing engine.
- Perubahan implementasi utama: `f17452a`, `69c6d0c`, `c482952`, `d1c3e60`, `4ad9a8b`, `631c39e`, `98561eb`, `220113a`, `4c07ecc`, `9ff31ce`, `7c38bc7`, `911e837`. Koreksi tes: `9aa28ec`, `f282f74`.
- Database lokal tidak diubah dan sinkronisasi ke endpoint eksternal belum dijalankan.


### Acceptance lintas referensi Media Library–WordPress — 20 Desember 2026

- Pengujian feature menelusuri alur Operator memilih gambar lokal untuk artikel WordPress, verifikasi nilai `/media/{id}`, penolakan penghapusan selama referensi masih aktif, pelepasan override, lalu soft-delete media setelah tidak lagi dipakai.
- Fixture dan Audit Log dibersihkan oleh teardown agar pengujian tidak meninggalkan data antar-run.
- CI setelah penambahan pengujian lulus pada kedua engine: MySQL 5.7 dan MariaDB 10.4, masing-masing **276 tests, 1521 assertions**. Workflow: `50618401507`; commit kode/tes: `94b86ee`.
- Audit jalur referensi juga memeriksa urutan lock pada Page Editor (Halaman → Jenis Objek/Objek → blok/media), pemasangan/penghapusan Objek, navigasi Menu/Sub-menu ke Halaman, dan penolakan penghapusan media yang masih direferensikan. Tidak ditemukan perubahan kode tambahan yang diperlukan pada jalur-jalur tersebut dalam pemeriksaan ini.
- Tidak ada reset atau mutasi database lokal dan tidak ada sinkronisasi endpoint eksternal.

---

# STATUS TERKINI — 20 Desember 2026 (perlindungan navigasi saat seeding)

**Acuan normatif:** [MASTER-CMS.md](MASTER-CMS.md) v3.3 · **Branch:** `main` · **Commit kode:** `fdcb3879dd2278d68ea857fbfd3a04359f2dce05`, `cefd07655c4b5b74fec5a41f01ee835580a8cc42`, `43260626c30686657977e7c2a306d597fbd3d339`.

- Audit skrip upgrade menemukan `DatabaseSeeder` menjalankan `PpidNavigationSeeder`, yang sebelumnya menonaktifkan semua Menu/Sub-menu di luar daftar seed dan mengaktifkan ulang record bawaan yang sengaja dinonaktifkan operator.
- Seeder kini hanya membuat record navigasi default yang belum ada. Record yang sudah ada tidak ditimpa (nama, tujuan halaman, urutan, status aktif), record soft-deleted tidak dihidupkan kembali, dan menu/sub-menu kustom tidak dinonaktifkan.
- Perubahan ini melindungi konfigurasi navigasi operator ketika seeder dijalankan pada upgrade. Tidak ada perubahan database lokal dan tidak ada data pengguna yang disentuh.
- CI untuk commit perbaikan ini belum terkonfirmasi; hasil CI sebelumnya tidak dianggap sebagai bukti kelulusan commit ini. Jalankan/konfirmasi workflow sebelum upgrade lokal.

- Audit lanjutan `PpidPagesSeeder`: penempatan blok yang sudah dihapus operator kini tetap dianggap ada (termasuk soft-deleted), sehingga tidak dibuat ulang; seeder juga tidak lagi menghapus penempatan CTA historis secara otomatis.
- Halaman yang sudah dikonversi dari mockup menjadi konten operator (`is_mockup=0`) kini tidak ditulis ulang rezim, template, status, kode, atau ringkasannya oleh seeder.
- Instance Objek seed yang sudah soft-deleted tidak dicari lagi hanya pada baris aktif; seeder tidak membuat duplikat baru dengan nama seed yang sama. Penempatan blok soft-deleted tetap dihormati.
- Perubahan lanjutan berada pada commit `59eba30c17d759ea378261f1b257088a689747e2`, `fb81749c1426c0257d91dcab71632012baf23f13`, dan `76f47e9966901e6c081c67c1093db2262d646b02`.
- CI untuk rangkaian commit terbaru belum berhasil dijalankan sampai selesai; satu run yang sempat dibuat dibatalkan ketika commit berikutnya masuk. Tidak ada klaim kelulusan tes untuk rangkaian ini.

 
## 21 Desember 2026 — Penyelarasan visual Master CMS v3.5
- SAPA dashboard diselaraskan ke green glassmorphism: translucent deep-green surface, blur dengan fallback, border/highlight tipis, KPI/panel internal transparan, dan kontras teks terang.
- CTA layanan dan program diberi hierarki visual konsisten; CTA berita menjadi tombol pill yang jelas. Section Program menggunakan feature surface yang tidak lagi tampak seperti kartu kosong setengah lebar.
- Urutan presentasi Landing Page kini dikelompokkan berdasarkan heading dan disusun Portal Layanan → Kabar Terbaru → Program Unggulan → Statistik Madrasah. Urutan record halaman_blok tidak diubah.
- Navigasi global memakai shell translucent, active pill, dan dropdown frosted surface. Kontak dan footer dipoles agar tetap satu identitas lintas halaman.
- Reveal section kini memiliki state CSS yang terhubung ke IntersectionObserver. Count-up angka Statistik Madrasah ditambahkan sebagai progressive enhancement; nilai server tetap tampil bila JavaScript/reduced motion tidak mengizinkan animasi.
- CSS Landing Page ditulis ulang sebagai komposisi section, sedangkan komponen shell global tetap di public-site.css. Cache stylesheet dinaikkan.
- Regression tests ditambahkan untuk urutan presentasi (tanpa mutasi urutan penyimpanan) dan kontrak visual/motion. CI dan browser acceptance masih harus dikonfirmasi; jangan menganggap visual FIX sebelum screenshot desktop, tablet, dan mobile diperiksa.

 
## 21 Desember 2026 — Koreksi visual Green Glass (Master v3.5 §18)
- Audit menemukan implementasi visual sebelumnya belum memenuhi token normatif: SAPA memakai green fill terlalu opak (rgba(...,.93)), sehingga blur tidak terbaca sebagai material glass.
- Koreksi memakai glass surface Master rgba(5,47,39,.54), border rgba(255,255,255,.18), blur/saturate lebih kuat, specular highlight, radial emerald bloom, dan shadow lembut.
- Bahasa visual diterapkan konsisten pada SAPA, navigasi, kartu layanan/berita/program, statistik, CTA, dan latar area publik; Hero background image tidak diganti.
- Fallback solid disediakan untuk browser tanpa backdrop-filter. Data dan struktur konten tidak diubah.
- Cache stylesheet dinaikkan ke 20261221-master-v35-glass-4; regression test kini mengunci token glass normatif.
- Verifikasi visual browser dan screenshot desktop/tablet/mobile tetap wajib sebelum acceptance final. Commit pekerjaan ini berada di main; cek CI setelah push.


## 21 Desember 2026 — Penyempurnaan visual desktop dari screenshot pemilik
- Screenshot desktop memperlihatkan akar masalah SAPA: selector generik object-card yang dideklarasikan setelah sapa-dashboard menimpa background glass khusus SAPA. Override terarah dengan specificity lebih tinggi mengembalikan deep-green translucent surface, memperkuat teks, KPI, panel, border, dan blur tanpa mengubah snapshot/data.
- Kartu Program Unggulan dipadatkan agar mengikuti ukuran CTA nyata; ruang kosong tidak lagi dipertahankan sebagai area konten yang belum ada.
- Berita WordPress yang tidak memiliki gambar kini menampilkan placeholder netral “Dokumentasi belum tersedia” dengan rasio media konsisten. Tidak membuat/mengarang gambar berita.
- Hero background, teks/tautan CTA, urutan section, data berita, statistik, dan SAPA tidak diubah.
- Cache CSS dinaikkan ke 20261221-master-v35-glass-5.
- Regression test ditambahkan untuk mencegah override SAPA, kartu Program yang terlalu kosong, dan placeholder berita hilang.
- Perubahan sudah didorong ke main; CI dan screenshot acceptance setelah hard refresh masih harus diverifikasi.


## 21 Desember 2026 — Revisi komposisi Hero dan Portal Layanan dari screenshot
- Judul Hero “Informasi Publik MTsN 4 Jombang” diperkecil khusus desktop agar tidak mendominasi komposisi dan tetap memiliki line-height yang rapat.
- Kolom Hero desktop diubah untuk memberi SAPA ruang horizontal lebih besar. Dashboard SAPA memakai layout landscape: heading melintang, KPI di kolom kiri, dan rincian layanan/distribusi di kolom kanan. Tablet/mobile dikembalikan ke susunan responsif agar tidak memaksa lebar minimum desktop.
- Portal Layanan desktop diubah menjadi empat kolom/kelompok yang terpusat, dengan kartu lebih pendek dan tombol lebih kecil. Tablet/mobile tetap memakai jumlah kolom responsif.
- Tidak ada perubahan pada data, jumlah/urutan CTA, URL, konten Hero, maupun gambar latar.
- Cache stylesheet diperbarui ke 20261221-master-v35-hero-landscape-1.
- Regression test ditambah untuk ukuran judul, proporsi panel SAPA, dan empat kolom layanan. CI dan screenshot acceptance setelah hard refresh tetap harus diverifikasi.


## 21 Desember 2026 — Penyelarasan pembaruan otomatis WordPress dan SAPA
- Audit memastikan halaman publik membaca snapshot lokal; tidak ada sinkronisasi API pada setiap refresh browser.
- TTL bawaan tetap: WordPress 900 detik (15 menit), SAPA 1.800 detik (30 menit). Frekuensi pemeriksaan scheduler diselaraskan menjadi setiap 5 menit; command hanya memanggil API ketika TTL telah kedaluwarsa.
- Dokumentasi Windows Task Scheduler dan Linux cron diperbarui untuk kedua sumber. SAPA tetap mensyaratkan `sapa_jadwal_aktif`; TTL 0 tidak direkomendasikan untuk produksi.
- Kebijakan stale-if-error dipertegas: pertahankan snapshot sukses terakhir, catat kegagalan, dan jangan menahan request publik menunggu endpoint eksternal.
- Batas operasional: perubahan dokumentasi tidak memasang task pada komputer/hosting. Pengelola server tetap harus mengaktifkan task scheduler/cron dan memverifikasi eksekusinya.
- Tidak ada perubahan schema database, isi data, endpoint, atau credential.

## 21 Desember 2026 — Implementasi tahap awal Embed HTML

- Dump acuan: `ppid (18).sql` (MariaDB 10.4.32, database `ppid`). Objek yang disetujui: ID 74, 75, 76. ID 77 dan 78 tidak dimigrasikan.
- Master CMS v3.6 menjadi acuan Embed HTML terisolasi. Registry dan ObjekController mengenali tipe `embed_html`.
- Ditambahkan `EmbedHtmlPackage`: ekstraksi ZIP ke `writable/uploads/html-packages/{object-id}/{version}`, validasi path traversal/path absolut, ekstensi allowlist, batas ZIP 20 MB, 300 file, 10 MB/file, 50 MB hasil ekstraksi, rasio kompresi, dan keharusan `index.html` di root. File disajikan melalui controller dengan MIME allowlist, nosniff, CSP sandbox dengan sumber aset dibatasi ke origin aplikasi, dan tanpa akses cookie/session PPID.
- Ditambahkan route upload terautentikasi, UI unggah/perbarui di Library Objek, pratinjau iframe sandbox tanpa `allow-same-origin`, dan empty state jujur jika paket belum ada.
- Seeder `PpidEmbedHtmlObjectsSeeder` didaftarkan setelah registry. Seeder hanya mengubah jenis untuk ID 74–76 jika tipe asal masih `embed_internal`; ID, nama, data JSON, status, dan seluruh referensi halaman dipertahankan. Seeder belum dijalankan pada database produksi/lokal pemilik; eksekusinya mengikuti proses seeding yang disetujui.
- Belum ada paket HTML resmi dalam dump/repository. Form PTSP/Pengaduan belum boleh dianggap operasional: CSP V1 memblokir `form-action` dan `connect-src` sampai endpoint HTTPS resmi didaftarkan serta diuji.
- Audit Log upload kini dicatat bersama perubahan metadata dalam transaksi database. Batas pekerjaan yang masih terbuka: rollback/retensi versi terkelola, hardening uji ZIP (termasuk arsip adversarial), preview melalui Page Preview, uji integrasi upload/render, verifikasi backup/restore, dan pengujian browser responsif.
- CI GitHub untuk commit terakhir sedang berjalan; status test belum boleh dinyatakan lulus sampai workflow selesai.


## 21 Desember 2026 — Rekonsiliasi Page Editor, pembuatan instance, Embed HTML, dan rencana Teks Kaya V2
- Audit baseline Teks Kaya pada `app/Views/manager/halaman/editor.php` dan `app/Services/PageBlockService.php`: Bold, Italic, Underline, H2/H3, bullet/numbered list, blockquote, alignment, separator, hyperlink, paste teks polos, Media Library inline, upload gambar, alt/caption/ukuran/alignment/text-wrap, sanitizer HTMLPurifier, dan referensi media transaksional telah tersedia. Fitur seperti H1–H6 penuh, warna/highlight, ukuran teks, tabel visual, galeri, kolom, accordion, undo/redo, rich paste, dan list view belum menjadi kemampuan lengkap.
- Page Editor diperbarui dengan modal pencarian Library untuk memilih satu instance berdasarkan nama/jenis. Jenis `embed_html` ditambahkan ke allowlist daftar Library dan PageBlockService. Perubahan terkait berada pada commit `6356aa2`, `565d7ae`, `cf7c227`, serta koreksi posisi modal `c25a239`.
- Form Objek membedakan pembuatan instance reusable dari Library dan pembuatan dari konteks Page Editor. Jika dibuat dari Page Editor, instance dimaksudkan langsung dipasang sebagai blok dan tetap disimpan di Library. Implementasi controller/form berada pada commit `fb9c182`, `c998f57`; perbaikan ParseError namespace ganda berada pada commit `586c46f`.
- **Penting: acceptance pembuatan langsung belum terverifikasi.** CI commit terakhir belum memberikan hasil. Uji lokal wajib memeriksa transaksi, redirect, relasi `halaman_blok`, Audit Log, dan skenario rollback. Periksa juga apakah field/route form menggunakan nama parameter yang sama dengan controller sebelum dinyatakan selesai.
- Embed HTML: file utuh disimpan di `writable/uploads/html-embeds`; revisi controller mengizinkan resource CDN HTTPS terpilih, mematikan cache asset, menambahkan checksum URL, dan renderer memeriksa file fisik. Commit terkait: `79ab3c4`, `8cf4642`, `d9805ce`. **Belum ada bukti browser bahwa HTML sumber tampil sempurna.** Sumber CDN yang tidak termasuk allowlist dan referensi aset relatif tetap perlu diidentifikasi dari file HTML nyata.
- Master CMS v3.7 §5.6 kini menetapkan Teks Kaya V2 yang terinspirasi Gutenberg dalam tahapan: pemformatan lengkap; media/tabel; layout; block workflow; sanitizer/schema dan acceptance. Ini adalah pekerjaan mendatang, bukan klaim fitur selesai.
- Prioritas berikutnya: (1) validasi/fix alur create-and-attach instance; (2) browser acceptance Embed HTML pada desktop/tablet/mobile dengan inspeksi dependency HTML sumber; (3) audit desain schema dan library editor sebelum implementasi Teks Kaya V2; (4) implementasi bertahap dengan tes sanitasi, backward compatibility, accessibility, dan CI MySQL/MariaDB.
- Tidak ada database lokal/produksi, konten resmi, atau kredensial yang diubah pada pembaruan dokumentasi ini.


## 21 Desember 2026 — Perbaikan preview operator Embed HTML dan Page Editor
- Preview HTML pada form Library tidak lagi diarahkan ke endpoint publik. Ditambahkan route `manager/objek/{id}/embed-html/preview` di dalam grup filter `session`, `ppidSession`, dan `group:superadmin,operator`.
- Endpoint publik tetap hanya menyajikan Objek dan jenis Master yang aktif. Endpoint preview operator terpisah dapat membaca file dari instance nonaktif yang belum dihapus, tanpa membuka akses publik.
- Kedua jalur memakai validasi metadata/file yang sama, CSP sandbox, nosniff, referrer-policy, dan cache no-store. Preview manager menambahkan noindex.
- Tombol Pratinjau HTML pada form Objek diarahkan ke endpoint manager. Regression contract ditambahkan untuk pemisahan akses, route guard, cache, dan kebijakan CSP.
- Page Editor: pesan empty state Library yang sebelumnya tampil ganda diringkas menjadi satu penjelasan dan arahan membuat instance baru.
- Commit kode: `a906f24` (controller), `872aff8` (route), `4da044f` (form preview), `a3c3c2f` (regression tests), `53a817a` (empty state).
- CI push untuk commit tes terakhir terpicu; status awal pending/queued. PHPUnit dan PHP lint belum dinyatakan lulus sampai workflow selesai.
- Belum dilakukan browser acceptance pada HTML sumber aktual. Khusus CDN, stylesheet/script eksternal, font, gambar, dan asset relatif perlu diperiksa terhadap CSP; asset relatif/multi-file tidak didukung kontrak satu-file.
- Berikutnya: verifikasi create-and-attach instance di UI dan tes transaksi/rollback; jalankan CI hingga selesai; lakukan browser acceptance Embed HTML; setelah itu mulai Tahap 1 Teks Kaya V2 (audit fondasi editor/schema/sanitizer sebelum menambah toolbar).


## 21 Desember 2026 — Verifikasi alur create-and-attach dan fallback Embed HTML
- Audit ulang form `manager/objek/form.php` dan `ObjekController::store()` mengonfirmasi nama field `halaman_id` konsisten. Pembuatan dari Page Editor mengunci halaman dinamis, memvalidasi jenis Objek aktif, membuat record Library, memasang `halaman_blok`, mencatat kedua Audit Log, dan commit dalam satu transaksi; kegagalan me-rollback seluruh operasi.
- Regression contract ditambahkan untuk menjaga kontrak field, transaksi, relasi, Audit Log, dan redirect kembali ke Page Editor. Pengujian runtime lintas MySQL/MariaDB tetap menunggu hasil CI; static contract bukan pengganti acceptance browser.
- Renderer Embed HTML sudah memeriksa file fisik melalui `EmbedHtmlFile::filePath()` sebelum membentuk URL iframe. Empty state publik diperjelas menjadi “Konten HTML belum tersedia saat ini” agar tidak menyatakan file belum diunggah ketika metadata aktif tetapi file fisik hilang/tidak terbaca.
- Commit: `eb5c4a6` (fallback publik), `c7975a4` (regression contract create-and-attach).
- CI untuk commit tes `c7975a4` terpicu dan masih queued saat catatan ini dibuat. Browser acceptance Embed HTML dan pengujian alur form sesungguhnya tetap belum dilakukan dari sesi ini.
- Tidak ada database, data konten, file upload, atau endpoint integrasi yang dimutasi.

## 21 Desember 2026 — Tahap A Teks Kaya: kontrak legacy dan regresi sanitasi
- Menambahkan `docs/TEKS-KAYA-CONTENT-CONTRACT-v1.md`: baseline HTML allowlist, URL policy, gambar Media Library, junction per kemunculan, fixture minimum, dan aturan transisi ke schema V2.
- Regression test pada `HalamanManagementTest` memastikan markup legacy sah (H2 alignment, strong, blockquote, tabel, tautan internal) tetap dipertahankan; script, iframe bebas, event handler, inline style, dan javascript URL dibuang.
- Test juga memastikan sanitizer idempoten. Perubahan test pertama diperbaiki pada commit `8c3c2b6`; penambahan idempotency assertion berada pada commit `db7d9a7`.
- CI untuk commit `8c3c2b6` selesai sukses pada MySQL 5.7 dan MariaDB 10.4. Commit idempotency assertion dan dokumen kontrak memerlukan CI baru; belum dinyatakan lulus.
- Master CMS §19.5 diperbarui agar kontrak, fixture yang belum lengkap, adapter non-destruktif, dan batas acceptance menjadi bagian proses normatif.
- Belum ada perubahan schema/database atau konten aplikasi. Belum ada browser acceptance atau pemeriksaan sampel konten produksi.

## 21 Desember 2026 — Revisi tampilan publik R01–R13

- Menyelesaikan penyesuaian panel ulasan SAPA, perilaku submenu, kontras Statistik Madrasah, ukuran teks SAPA, dan carousel ulasan pada layar kecil.
- Menyempurnakan kartu berita, pemusatan kartu layanan, format tanggal Indonesia, paginasi ringkas, lebar teks halaman dinamis, breadcrumb, dan header halaman 404.
- Memperbarui cache-busting stylesheet publik.
- Perubahan dibatasi pada CSS dan view publik sesuai instruksi revisi; tidak mengubah data SAPA, urutan section, identitas header, tombol SPMB, database, controller, service, route, atau tes.
- PHPUnit dan browser visual acceptance belum dijalankan pada sesi perubahan ini.

## 21 Desember 2026 — Fondasi sitemap dan koreksi metadata SEO

- Menambahkan endpoint publik `/sitemap.xml` yang menyusun URL Beranda kanonis dan halaman dinamis yang publish, aktif, tidak terhapus, serta bukan mockup; metadata `lastmod` memakai `updated_at`.
- Memperbarui `robots.txt` agar crawler diizinkan dan diarahkan ke sitemap kanonis `https://mtsn4jombang.sch.id/sitemap.xml`.
- Metadata SEO global kini diprioritaskan pada Beranda; metadata per halaman tetap diprioritaskan pada halaman dinamis.
- Metadata MIME gambar Open Graph mengikuti MIME Media Library atau ekstensi URL yang diketahui. Dimensi hardcoded 1200×630 dihapus agar crawler tidak menerima dimensi palsu untuk gambar pilihan.
- Menambahkan regression contract untuk route, robots, filter sitemap, prioritas metadata Beranda, dan MIME gambar.
- Commit implementasi terakhir: `10a7bcc61946c170352ec1f2823314c1613c645a`. PHPUnit, PHP lint, CI, serta crawler/Google Search Console belum dijalankan pada sesi ini. Redirect URL WordPress lama belum dipetakan karena daftar URL lama belum direkonsiliasi dengan data redirect CMS.

