# STATUS — PPID CMS MTsN 4 Jombang

> **Diperbarui:** 19 Desember 2026  
> **Acuan normatif:** `docs/MASTER-CMS.md` v3.1  
 > **Plan:** plan v3.0 dinyatakan tidak berlaku untuk implementasi; Plan Refactoring baru disusun setelah audit aktual sesuai Master v3.1.  
> **Pola Git:** main-only; tidak membuat branch/PR paralel dan tidak melakukan force push.

### Pengelolaan Agenda Kalender melalui Item Konten
- Modul Item Konten kini menerima instance Datatable dan Kalender.
- Kalender menggunakan item_konten sebagai sumber agenda; tanggal mulai wajib, tanggal selesai/lokasi/deskripsi opsional.
- Daftar dan form menyesuaikan istilah operator: Tambah Agenda, Nama Kegiatan, Tanggal Mulai, Lokasi Kegiatan.
- Tidak ada tabel atau kolom database baru. Uji CI terbaru menunggu; uji browser lokal belum dilakukan.

### Penerapan UX Library Objek — perbaikan form Statistik/Kalender
- Statistik: menghapus pengaturan warna yang tidak dibutuhkan dari form utama; memperjelas label menjadi Nama Statistik, Nilai Statistik, Satuan opsional, dan Keterangan opsional.
- Kalender: menyederhanakan konfigurasi menjadi Tampilan awal (Bulan/Agenda); menghilangkan bulan awal, kategori, dan tahun yang membingungkan serta tidak diperlukan untuk membuat kalender.
- Form umum: nama internal diberi penjelasan bahwa nama hanya untuk identifikasi Library, bukan judul publik.
- Grafik dan Datatable: input pasangan data serta daftar kolom dinamis telah diterapkan pada view; validasi server Grafik dan payload tes diselaraskan.
- Belum mengubah skema atau database. Status acceptance menunggu CI terbaru dan uji browser lokal.

### Standar UX Library Objek v3.0
- Dokumen `docs/STANDAR-UX-LIBRARY-OBJEK-v3.0.md` dibuat sebagai pedoman UX operator berdasarkan Master CMS v3.1.
- Prinsip: hanya field yang dibutuhkan, input data dinamis yang mudah, bahasa operator, pemisahan identitas/konten/tampilan, serta pengaturan lanjutan yang tidak mengganggu.
- Menetapkan pola interaksi khusus untuk CTA, Datatable, Grafik, Statistik, Kalender, Album Foto Drive, dan Embed Internal.
- Dokumentasi saja; belum mengubah kode, skema, seeder, atau database. Penerapan dilakukan sesuai urutan dan acceptance Plan Refactoring.

### Tahap 4D.3 — Grafik (implementasi)
- Menambahkan field legenda opsional pada data Grafik dan menyelaraskan kontrak form serta registry seeder.
- Validasi data manual: maksimal 30 pasangan, label maksimal 80 karakter, nilai harus numerik finite, jumlah label/nilai harus sama, dan pie menolak nilai negatif atau total nol.
- Renderer/preview tetap menunggu Tahap 4E.

### Tahap 4D.2 — Datatable (implementasi)
- Ditambahkan modul Item Konten untuk memilih instance Datatable dan mengelola baris `item_konten` melalui form terstruktur.
- Konfigurasi Datatable mencakup judul/pengantar, kolom terkurasi, profil lampiran, pencarian, dan jumlah baris; filter kategori/tahun statis tidak digunakan.
- Lampiran hanya tersedia pada profil `dengan_dokumen` dan wajib ketika item diterbitkan; profil tanpa dokumen menolak lampiran.
- CRUD item dibatasi pada instance Datatable pemilik, memakai validasi, transaksi, audit log, soft delete/pulihkan, dan paginasi.
- Renderer preview/publik, filter lanjutan, dan pengujian browser tetap bagian 4E/acceptance tahap berikutnya.

## Titik awal resmi pengerjaan

Dokumen `docs/START-POINT-PPID-CMS-v3.0.md` adalah catatan operasional titik awal setelah audit repository dan dump SQL. Jika ada catatan historis di bawah atau pada dokumen lama yang bertentangan dengan baseline ini, gunakan baseline titik awal tersebut dan Master v3.0 sebagai acuan.

## Kondisi repository

- Branch: `main`.
- Head kode yang diverifikasi sebelum rekonsiliasi status: `5e2faf1fef2654e873aa6ee4f9fb4c88e879fd50`.
- CI run #535 pada head dokumentasi `5e2faf1` **PASS** pada MySQL 5.7 dan MariaDB 10.4: masing-masing **107 tests / 435 assertions**. PHP syntax check, Composer validation/install, schema test database, dan seeder idempotency juga lulus. Bukti run #532 pada commit kode `5898687` juga tetap PASS.
- CI #508 sebelumnya PASS: 99 tests / 408 assertions per DB.
- CI run #500 sebelumnya **PASS** pada kedua DB: 96 tests / 383 assertions.
- Hasil PHPUnit lokal terakhir yang dilaporkan pemilik proyek sebelum rangkaian perubahan ini: 87 tests / 324 assertions PASS.
- **Tahap 4C: FIX / DITERIMA untuk melanjutkan pekerjaan.** Pemilik proyek menginstruksikan agar status 4C ditetapkan FIX berdasarkan rangkaian implementasi dan pengujian yang telah dilakukan sebelumnya. Tidak perlu mengulang pengujian browser yang sudah pernah dilakukan. Jika kelak ditemukan kendala atau bug, catat sebagai temuan/regresi dan perbaiki pada saat ditemukan; status 4C tidak dibuka kembali hanya karena checklist lama belum diperbarui.
- **Head dokumentasi terbaru:** `4d39ae2ff10daaa805393de97b945d2216dfc2fb` (pembaruan keputusan status 4C). CI run #542 sedang berjalan saat catatan ini diperbarui.

## Kondisi dump database terakhir yang diperiksa

Dump `ppid (4).sql` berisi 30 tabel. Sembilan tabel berisi record:

| Tabel | Record |
|---|---:|
| users | 3 |
| auth_groups_users | 3 |
| auth_identities | 3 |
| auth_logins | 21 |
| settings | 51 |
| jenis_objek | 7 |
| jenis_konten | 13 |
| log_audit | 39 |
| migrations | 4 |

Tabel konten utama pada dump tersebut kosong, termasuk `halaman`, `halaman_blok`, `halaman_blok_media`, `halaman_objek`, `objek`, `item_konten`, `file`, `menu`, `sub_menu`, `kategori_data`, `tahun`, `struktur_organisasi`, `redirect`, dan `indeks_pencarian`.

Implikasi: **tidak ada konten lama pada dump terakhir yang perlu dihapus ulang**. Jangan mengulang reset konten hanya untuk mengejar baseline lama. Record `jenis_konten` berjumlah 13 adalah metadata legacy; pertahankan sampai dependensi kode/skema ditinjau. Akun, tabel Shield, Settings, dan `log_audit` adalah data terlindungi.

## Verifikasi operasional tambahan — 19 Desember 2026

- Head `main` diverifikasi langsung dari GitHub: `5e2faf1fef2654e873aa6ee4f9fb4c88e879fd50`.
- CI run #535 pada head tersebut selesai sukses untuk kedua engine. Masing-masing menjalankan 107 tes dan 435 assertion; reset skema hanya pada `ppid_test`, seeder idempotency, PHP syntax check, Composer validation/install, dan PHPUnit.
- `scripts/db-reset.ps1` diperiksa statis. Guard `-Test` dan target literal `ppid_test` aktif; tidak ada eksekusi script atau perubahan database aplikasi selama pemeriksaan ini.
- Status Tahap 4C kemudian ditetapkan **FIX** atas instruksi pemilik proyek pada 19 Desember 2026. Lihat keputusan status 4C di bagian terbaru dokumen ini.

## Kondisi implementasi yang sudah tersedia

- Fondasi autentikasi Shield, role Super Admin/Operator, dashboard, pembatasan akses, throttling, session timeout, Settings, dan audit log.
- Fondasi Halaman dan blok melalui `halaman_blok`; pembuatan halaman dinamis membuat blok Rich Text awal secara transaksional.
- Page Editor menggunakan `halaman_blok` sebagai sumber kebenaran; `halaman_objek` tidak boleh dihidupkan kembali sebagai arsitektur editor kedua.
- Library memiliki tujuh jenis Objek khusus v3.0.
- Operasi blok dasar mencakup edit Rich Text, attach reusable object, reorder, aktif/nonaktif, soft-delete, dan restore.

## Audit ulang dan remediasi Tahap 4A–4C — 19 Desember 2026

Laporan review dan status perbaikan tersedia di [REPORT-AUDIT-IMPLEMENTASI-4A-4C-v3.0.md](REPORT-AUDIT-IMPLEMENTASI-4A-4C-v3.0.md). AUD-01 sampai AUD-05 telah mendapat perubahan kode dan tes regresi pada `main`: delivery media memvalidasi ulang file fisik; konversi daftar memproses BR sebagai batas baris; lifecycle Halaman dan CRUD Master menyatukan mutasi dengan audit dalam transaksi; serta matriks Operator/Super Admin diuji.

CI #532 pada commit `5898687` **PASS** pada MySQL 5.7 dan MariaDB 10.4: masing-masing 107 tests / 435 assertions. Saat regresi lokal ditemukan dua masalah isolasi tes: pergantian Operator ke Super Admin tanpa logout, dan status transaksi strict CI4 yang tertinggal gagal setelah fault-injection trigger. Keduanya diperbaiki pada test suite; `HalamanController` juga diperbaiki agar memakai kelas `RuntimeException` yang benar. Tes rollback lifecycle Halaman dan CRUD Master kini lulus CI. AUD-06 tetap menunggu renderer publik Tahap 4E. Status 4C kemudian ditetapkan FIX oleh pemilik proyek pada 19 Desember 2026 sehingga 4D dapat dimulai. Database aplikasi tidak diubah.

## Status implementasi Tahap 4C — implementasi kode siap untuk acceptance browser

- Toolbar Rich Text menggunakan DOM Range, bukan `document.execCommand`, untuk format inline, heading, daftar, tautan, kutipan, alignment, dan pemisah.
- Seleksi daftar dapat melintasi beberapa paragraf. Seleksi format inline dan format blok tetap dibatasi untuk mencegah HTML blok bersarang yang rusak.
- Paste editor menerima teks biasa (`text/plain`) dan mempertahankan pergantian baris; HTML/file drag-and-drop eksternal diblokir agar tidak melewati kebijakan paste.
- Tautan divalidasi di browser dan server. Protokol relatif seperti `//host` ditolak; URL HTTP/HTTPS, mailto, path internal aman, dan anchor diizinkan.
- Media Library mendukung upload JPG/PNG/GIF/WebP maksimum 5 MB, dimensi maksimum 6000 × 6000 / 20 megapiksel, metadata judul/alt, soft delete dengan pemeriksaan referensi, serta arsip/pemulihan.
- Pemulihan media memeriksa file fisik, containment path di direktori media, isi gambar, dan kecocokan MIME. Arsip yang file-nya hilang/rusak tidak dapat diaktifkan kembali.
- Pemulihan media juga mengulang validasi batas upload: ukuran fisik maksimum 5 MB, dimensi maksimum 6000 × 6000, dan total maksimum 20 megapiksel; arsip yang berubah atau melampaui batas tidak dipulihkan.
- Media Library mempunyai pencarian nama/alt dan paginasi. Panel editor memakai pencarian asinkron serta tombol muat berikutnya; daftar tidak lagi dibatasi 60 gambar. Pencarian tidak memuat ulang editor.
- Penyisipan gambar mendukung posisi kursor, alt text yang dapat diedit saat penyisipan, caption, alignment, dan lebar.
- File disimpan di `writable/uploads/media` (di luar webroot) dan disajikan melalui endpoint media yang hanya melayani record lokal aktif; endpoint juga memvalidasi ulang ukuran fisik, isi gambar/MIME, serta batas dimensi sebelum membaca body.
- Sanitizer hanya mempertahankan gambar yang menunjuk record Media Library aktif; URL gambar eksternal/data dihapus. Link berbahaya dibuang server-side.
- Penyimpanan HTML dan sinkronisasi setiap pemakaian pada `halaman_blok_media` dilakukan dalam satu transaksi.
- CI #508 PASS pada MySQL 5.7 dan MariaDB 10.4: 99 tests / 408 assertions per DB.
- CI #532 PASS pada MySQL 5.7 dan MariaDB 10.4: 107 tests / 435 assertions per DB setelah tes fault-injection dan otorisasi diperbaiki.

**Keputusan dependency editor:** untuk V1 dipertahankan editor native `contenteditable` + DOM Range tanpa dependency JavaScript eksternal. Evaluasi Quill dan Tiptap, alasan pemilihan, batasan, dan fallback tercatat pada `docs/EDITOR-RICH-TEXT-EVALUATION-v3.0.md`. Jika setelah status FIX ditemukan perilaku selection/paste yang tidak stabil, tangani sebagai bug/regresi berdasarkan temuan nyata.

**Status penerimaan:** 4C ditetapkan **FIX / DITERIMA** atas instruksi eksplisit pemilik proyek pada 19 Desember 2026. Pengujian browser yang telah dilakukan sebelumnya tidak diminta untuk diulang. Kendala atau bug yang ditemukan kemudian ditangani sebagai perbaikan lanjutan/regresi.

## Gap implementasi yang belum ditutup

1. Potensi kendala/regresi 4C yang ditemukan setelah status FIX: tangani berdasarkan laporan nyata; jangan meminta pemilik proyek mengulang skenario yang sudah pernah diuji tanpa bukti spesifik bahwa pengujian itu perlu diulang.
2. Preview konsisten dengan renderer publik belum tersedia; akan diselesaikan pada tahap renderer/preview sesuai Plan.
3. Renderer publik belum membaca blok `halaman_blok`; `Home::index()` masih placeholder dan routing slug dinamis belum selesai.
4. Landing Page belum menjadi renderer/slot CMS yang selesai.
5. Drive dan Embed Internal baru memiliki fondasi sumber tepercaya; integrasi runtime/renderer belum selesai.
6. Kategori/tahun masih memiliki sisa controller/form/validasi yang perlu direkonsiliasi dengan keputusan kategori PPID tidak diperlukan dan taxonomy generik ditunda.
7. Navigasi belum dikonfigurasi sebagai struktur final; slug, URL, kode resmi submenu Program Madrasah, dan sebagian identitas halaman belum diberikan sehingga tidak boleh ditebak.
8. Alur membuat instance Library dari editor tidak otomatis menempatkan instance ke halaman; pemasangan dilakukan melalui aksi attach terpisah. Pertahankan perilaku eksplisit ini kecuali Master/keputusan pemilik proyek diubah.

## Keamanan database dan reset

- Database aplikasi `ppid` tidak diubah selama audit dan penyusunan titik awal ini.
- `scripts/db-reset.ps1` telah diaudit pada head ini: wajib memakai switch `-Test`, nama target dikunci literal ke `ppid_test`, hanya menghapus/membangun ulang tabel pada database tersebut, mengimpor `vendor-shield.sql` dan `schema.sql`, serta tidak menjalankan seeder aplikasi. Tidak ada jalur input nama database aplikasi sebagai target. Script tidak dijalankan terhadap database lokal dalam audit ini.
- Tidak ada reset database aplikasi yang diizinkan oleh dokumen ini.
- Setiap operasi database aplikasi di masa depan wajib melalui inventaris terbaru, backup terverifikasi, simulasi, daftar dampak, dan persetujuan eksplisit.

## Urutan kerja dari titik awal

1. Tutup rekonsiliasi dokumentasi dan pengamanan script reset.
2. Pertahankan hasil penerimaan browser yang sudah dilakukan; jangan meminta pengujian yang sama diulang tanpa alasan spesifik.
3. Tetapkan gerbang 4B berdasarkan bukti yang sudah ada (87/324 lokal, CI #428 PASS, serta penerimaan browser sebelumnya). Jika ada bukti browser yang belum terdokumentasi, catat sebagai bukti yang dilaporkan pemilik proyek, bukan klaim hasil pengujian baru.
4. Tahap 4C (Rich Text dan Media Library) berstatus FIX / DITERIMA atas instruksi pemilik proyek; temuan baru ditangani sebagai bug/regresi tanpa mengulang acceptance yang telah dilakukan.
5. Lanjutkan Tahap 4D, dimulai dari 4D.1 Button CTA. Tahap berikutnya tetap mengikuti urutan dan acceptance masing-masing pada Plan.

## Aturan yang tidak boleh dilanggar

- Master v3.0 mengalahkan dokumen v2.4 yang belum direkonsiliasi.
- Jangan menanam konten, halaman, menu, organisasi, kategori, atau tahun mockup sebagai data resmi.
- Tepat tujuh jenis Objek khusus pada registry aktif.
- Jangan menghapus `jenis_konten` atau tabel legacy tanpa audit dependensi dan patch yang disetujui.
- Jangan menghapus akun, Shield, Settings, `log_audit`, atau rahasia environment dalam reset konten.
- PHPUnit hanya memakai database tes terpisah.
- Jangan menjalankan `scripts/db-reset.ps1` tanpa parameter `-Test`; script dikunci untuk `ppid_test`.
- Main-only, commit fast-forward, tanpa force push.
- Laporkan SHA, file berubah, dan tes yang benar-benar dijalankan. Jangan mengklaim pengujian yang tidak dilakukan.

## Riwayat

Riwayat implementasi terperinci dan keputusan sebelumnya dipertahankan dalam `docs/CHANGELOG.md`. Catatan status sebelum baseline ini merupakan arsip progres, bukan gambaran kondisi terkini.

## Persiapan Tahap 4D — 19 Desember 2026

- Audit source awal Tahap 4D dicatat pada `docs/REPORT-PERSIAPAN-4D-v3.0.md`.
- Temuan utama: kontrak Button CTA belum mencakup tujuan internal dan teks aksesibilitas; Datatable belum memiliki form kolom/judul/pengantar dan CRUD `item_konten`; Grafik belum memiliki field legenda; Kalender belum memiliki CRUD agenda dan nilai default mode seeder tidak cocok dengan opsi form.
- Definisi registry/default config tersebar antara `PpidRegistrySeeder` dan `ObjekController::typeDefinitions()`; perlu satu kontrak yang konsisten sebelum perluasan.
- Renderer publik/preview belum tersedia dan tetap menjadi dependensi Tahap 4E. 4D harus menyiapkan kontrak data/template komponen tanpa mengambil alih lingkup CDA 4E.
- Sisa kategori/tahun pada form/controller tidak boleh dijadikan ketergantungan baru. Kategori PPID dan tahun statis tidak di-seed; taxonomy generik menunggu keputusan sesuai Master/Plan.
- **Status saat audit:** audit persiapan 4D selesai sebagai analisis dokumenter. Implementasi 4D.1 dimulai setelah pemilik proyek menetapkan 4C FIX pada 19 Desember 2026. Perubahan 4D.1 tidak mengubah skema atau database aplikasi.
- CI run #537 pada head yang diperiksa `fdff945524a89ea173094490c373230b7fd21ed6` berstatus success; CI tidak menggantikan acceptance browser 4C.


## Keputusan pemilik proyek — status Tahap 4C FIX (19 Desember 2026)

- Atas instruksi eksplisit pemilik proyek, status Tahap 4C ditetapkan **FIX / DITERIMA** agar pengerjaan dapat berlanjut ke Tahap 4D.
- Pengujian dan percobaan browser 4C yang telah dilakukan pada sesi-sesi sebelumnya dianggap sebagai bagian dari riwayat penerimaan; pemilik proyek tidak diminta mengulangnya hanya untuk melengkapi checklist administratif.
- Jika setelah ini ditemukan kendala, bug, atau regresi pada Rich Text maupun Media Library, temuan dicatat dan diperbaiki saat ditemukan. Perbaikan tersebut tidak otomatis membatalkan status FIX 4C.
- Keputusan ini adalah penetapan status operasional oleh pemilik proyek, bukan klaim bahwa seluruh skenario browser baru saja dijalankan ulang pada sesi ini. CI tetap menjadi bukti pengujian otomatis dan tidak disamakan dengan pengujian browser.
- **Tahap berikutnya: 4D.1 — Button CTA.** Status 4C tidak lagi menjadi blocker untuk memulai 4D.
- Database aplikasi `ppid` tidak diubah oleh keputusan status ini.


## Implementasi Tahap 4D.1 — Button CTA (19 Desember 2026)

- Menambahkan field teks aksesibilitas `teks_aksesibilitas` pada kontrak data CTA.
- Tujuan CTA menerima URL absolut HTTP/HTTPS tervalidasi atau rute internal root-relative; menolak skema berbahaya, protocol-relative URL, kredensial URL, karakter kontrol, backslash, dan path traversal.
- Form CTA menjelaskan format tujuan yang diterima dan menyediakan field aksesibilitas.
- Registry seeder diselaraskan dengan field CTA terbaru; tidak ada migrasi atau eksekusi seeder pada database aplikasi.
- Menambahkan partial renderer bersama `components/objects/button_cta`: output di-escape, gaya dibatasi pada palet CTA, label aksesibilitas diterapkan, dan tab baru selalu memakai `rel="noopener noreferrer"`.
- Menambahkan feature tests untuk rute internal, URL eksternal, dan tujuan berbahaya; unit tests untuk escaping dan atribut tab baru.
- **Status verifikasi otomatis:** selesai. CI run #557 pada commit `d330c12b577ea0d3f03935ad2d5809cd6e8f0934` sukses pada MySQL 5.7 dan MariaDB 10.4; masing-masing menjalankan PHP syntax check dan PHPUnit (112 tes, 468 assertion, tanpa kegagalan).
- **Batas tahap:** partial renderer CTA tersedia sebagai kontrak komponen; integrasi ke preview editor dan renderer halaman publik dilakukan terpadu pada Tahap 4E agar keduanya memakai renderer yang sama. Penerimaan visual/browser CTA menunggu integrasi 4E dan uji browser.
- Database aplikasi `ppid` tidak diubah.


### Kalender — waktu agenda opsional
- Form agenda mendukung waktu mulai dan waktu selesai secara opsional.
- Validasi menolak waktu selesai yang lebih awal pada agenda satu hari.
- Skema `item_konten` diperluas dengan `waktu_mulai` dan `waktu_selesai` (TIME NULL); patch `database/patches/002_item_konten_calendar_times.sql` disediakan untuk database yang sudah ada.
- Perubahan tidak dijalankan otomatis pada database aplikasi. CI memvalidasi kode dan skema fresh; patch lokal harus diterapkan setelah backup.


## 19 Desember 2026 — Tahap 4E: Landing Page berbasis slot konfigurabel
- Entry point Beranda kini membaca pengaturan CMS dan merender slot Landing Page berdasarkan urutan yang disimpan pada setting `Ppid.landing_slot_order`.
- Slot awal: Hero, Akses Layanan, Informasi/Berita, Statistik Layanan, dan Kontak. Urutan dan visibilitas dapat diatur melalui Pengaturan Beranda; hero diwajibkan tetap ada di posisi pertama.
- Validasi server membatasi kode slot pada allowlist, menolak duplikasi, dan menolak konfigurasi tanpa hero. Tidak ada tabel/kolom database baru.
- Berita dan Statistik menampilkan keterangan integrasi belum aktif; tidak menampilkan angka atau berita rekaan. Integrasi WordPress/SAPA tetap pada Tahap 4I.
- Nilai sosial ditampilkan sebagai teks sampai URL profil terverifikasi, bukan dijadikan tautan yang berpotensi salah/berbahaya.
- Seeder menambahkan default urutan slot secara idempoten; tidak menimpa setting yang sudah ada.
- CI untuk HEAD terbaru masih berjalan; acceptance browser belum dilakukan. Database aplikasi tidak diubah.


## 19 Desember 2026 — Tahap 4E: redirect slug dan hardening rute publik

- Memperbaiki `PublicPageController::show()` agar slug lama yang tersimpan pada tabel `redirect` diarahkan ke slug halaman dinamis yang saat ini berstatus terbit.
- Resolusi redirect dibatasi satu hop; tujuan harus berupa path lokal slug sederhana dan halaman terbit. Target eksternal/protocol-relative, self-loop, status HTTP di luar 301/302/307/308, serta tujuan draft/terhapus menghasilkan 404.
- Menambahkan tes regresi untuk redirect langsung, tujuan draft/terhapus, target invalid, dan self-loop.
- CI run #560 pada commit `45cf131674ddd56fd6daadf45817eb10f89e506c` **PASS** pada MySQL 5.7 dan MariaDB 10.4; masing-masing menjalankan PHP syntax check dan PHPUnit: **129 tests / 541 assertions PASS**.
- Perubahan ini tidak mengubah skema maupun database aplikasi `ppid`. Acceptance browser Tahap 4E masih diperlukan; Tahap 4E belum dinyatakan selesai.


## 19 Desember 2026 — Tahap 4E: renderer Datatable/Kalender dan CI terbaru

- Renderer Datatable publik kini menerapkan pencarian berdasarkan kolom terkonfigurasi, ukuran halaman, paginasi, dan pembatasan pada item terbit. Parameter pencarian/paginasi tiap instance dibuat terpisah.
- Tampilan Datatable menyediakan form pencarian, reset, status hasil kosong, dan navigasi halaman; metadata paginasi diteruskan dari renderer halaman ke view objek.
- Renderer Kalender menampilkan rentang tanggal agenda multi-hari serta rentang waktu jika tersedia.
- Menambahkan tes regresi Datatable (pencarian, paginasi, ukuran halaman, dan item draft tidak tampil) serta Kalender (tanggal mulai/selesai).
- CI run `50465281026` pada commit `406f1547d67c3d5c06e8547ac02e128f96f8d083` **PASS** pada MySQL 5.7 dan MariaDB 10.4. Masing-masing: PHP syntax check lulus dan PHPUnit **131 tests / 557 assertions PASS**.
- Perbaikan fixture tes menggunakan ulang jenis objek yang sudah disediakan seeder sehingga tidak menimbulkan duplikasi kode jenis objek.
- Tidak ada perubahan skema atau database aplikasi `ppid`. Acceptance browser lokal masih diperlukan; Tahap 4E belum dinyatakan selesai.
