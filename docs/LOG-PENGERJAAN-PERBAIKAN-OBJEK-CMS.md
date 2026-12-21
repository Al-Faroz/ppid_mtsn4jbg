# Log Pengerjaan Perbaikan Objek CMS

Dokumen ini adalah catatan kerja berurutan untuk perbaikan modul Objek CMS. Catatan diperbarui setelah setiap objek selesai diperiksa.

## Aturan eksekusi

1. Kerjakan **satu jenis objek dalam satu siklus**.
2. Selesaikan perubahan kode untuk objek tersebut; jangan berpindah ke objek lain sebelum pemeriksaan selesai.
3. Jalankan pemeriksaan yang relevan: tes otomatis, pemeriksaan keamanan/kontrak, dan verifikasi alur yang tersedia.
4. Catat hasil pemeriksaan secara eksplisit: **LULUS**, **GAGAL**, atau **TERHALANG**, beserta bukti dan masalah yang ditemukan.
5. Jika **LULUS**, tandai objek selesai dan lanjut ke objek berikutnya tanpa mengulang pekerjaan yang sudah lulus.
6. Jika **GAGAL** atau ditemukan bug, perbaiki hanya bagian yang gagal, lalu ulangi pemeriksaan untuk objek yang sama sampai lulus.
7. Setiap siklus yang selesai harus di-commit ke branch `main`. Jangan menandai pemeriksaan lulus jika tes/verifikasi belum benar-benar dijalankan.
8. Pertahankan data, relasi, dan perilaku objek yang sudah ada. Jangan membuat konten dummy, menghapus data, atau melakukan reset database.
9. Audit dan dokumentasi bukan pengganti implementasi kode.

## Urutan objek

Urutan mengikuti tahapan perbaikan di `docs/TAHAPAN-PERBAIKAN-OBJEK-CMS.md`. Sinkronisasi kontrak/registry yang menjadi prasyarat dicatat terpisah; setelah itu setiap objek dikerjakan dan diperiksa satu per satu.

## Catatan siklus

| Urutan | Objek / pekerjaan | Perubahan kode | Pemeriksaan | Status | Commit |
|---:|---|---|---|---|---|
| 0 | Log proses dan aturan siklus | Membuat dokumen log ini | Dokumen tersimpan di branch main | LULUS | `28c06126a9ea2dea8fb571170b71328066c0fbc3` |
| 1 | Sinkronisasi kontrak, registry, tes, dan navigasi Objek | Master §5.4 ditambah Embed HTML; label tab Embed HTML dibuat eksplisit; komentar versi registry diperbarui; kontrak tes mencakup delapan tipe dan renderer Embed HTML diperiksa untuk sandbox/referrer policy | CI PHPUnit dan PHP syntax lulus pada MySQL 5.7 dan MariaDB 10.4 | LULUS | `79e5446e66a5034eb3606c5506e7f401692f47d8`, `16d10d7e5a386d6d5418e0f95a79489dbed4f477`, `10c6026ee929b98042dc962a166cd85c6b84b896`, `6b2f716ad6de2b87bcaf3dc1051bc1743975723d`; CI `50760670658` |
| 2 | Datatable | Aksi Kelola Data dari Library; metadata sumber/mode/kolom; sumber WordPress read-only; baris manager dirender berdasarkan kolom konfigurasi; tes feature dan kontrak rendering diperbarui | CI run `50788441407` pada HEAD `a2be1c1cedf3aaa1a4809fc11baac3eede25cc72` **SUCCESS**. Browser acceptance Operator masih belum tercatat | IMPLEMENTASI + CI LULUS; BROWSER ACCEPTANCE BELUM DIVERIFIKASI | `0795668ce3706e50fbad71143963b96b88afd1b6`, `723e5577b4827e1d67761045460586a9aaa3f617`, `9ebd673bbf3026999c95c9ac3aa43c43639166b6`, `57978790e41539a2ef93fb38d75ba085787715e5`, `3149f7e12234941a79177aa2fabfabff9522b918`, `a2be1c1cedf3aaa1a4809fc11baac3eede25cc72` |
| 2a | Perbaikan slug item Datatable | Slug yang diisi dengan teks biasa kini dinormalisasi menjadi format URL (`Susunan Personil Madrasah` → `susunan-personil-madrasah`) sebelum validasi; ditambahkan tes feature | CI belum dijalankan untuk perubahan ini | MENUNGGU CI | `6f935a4540b2c5c53f794f23dbbac18ea6fa4896`, `0f262600286700d7cff09f67929c3df0917425b1`, `41080a4adf2624d4da825ce48d64ceb30894a275` |
| 3 | Kalender | Library Kelola Agenda; form agenda lengkap termasuk tautan/ringkasan; renderer tautan aman; publikasi kronologis; tampilan desktop bulan dan mobile agenda kronologis; CRUD, soft delete/restore, dan isolasi lintas-Objek | CI #2163 (`50794035893`) **SUCCESS** untuk responsive/CRUD; CI #2164 (`50795220348`) **SUCCESS** untuk isolasi lintas-Objek pada MariaDB 10.4 dan MySQL 5.7; browser acceptance Operator desktop/mobile belum diverifikasi | IMPLEMENTASI + CI OTOMATIS LULUS; BROWSER ACCEPTANCE BELUM DIVERIFIKASI | `ad29474ccb5f5dc6a645122862b274923526ceae`, `e13bf8a5f1278e6f2e8c546795ae285c67846b08`, `904cfb816cd38370ebca086f4d54a330fe997cbc`, `d7c9cf7f90d7bd039a940601088b1ec82cbb04d0`, `d9288a46e7d0636202e75e2c886517cd292248fb`, `bed2636c571758bf2b99fd92ba361432c292434e`, `480087f14aee4aa050e1172a4b628e7cb2f8e99d`, `c2a505e46091e22c709b1025114d64f7246fef6c`, `7abe10b1d33070527a885130208661bb9d78d459` |
| 4 | Grafik dan Statistik | Form terstruktur, validasi pasangan label/nilai dan konfigurasi; sumber SAPA otoritatif dengan empty state; renderer Grafik menangani label kosong/panjang dan pasangan tidak seimbang | CI #2176 dan #2179 **SUCCESS**; PHPUnit MySQL 5.7 dan MariaDB 10.4 lulus. Browser acceptance dan kesamaan alur preview→render masih perlu diverifikasi | IMPLEMENTASI + CI OTOMATIS LULUS; ACCEPTANCE BROWSER BELUM DIVERIFIKASI | `ef4d336599b1e28fba1156386724d25151579725`, `1b86ef5d5c1b752a1798c75736e532f9b37bbaac`, `89c2875554372d4818f0f0c9b23f898cd87a9772`, `95ef5a2e33b9d2b321f1af049a3619e0c9c3d269`, `dad17696a6b46fd24767a17be7b13d2e3235aaaf`, `e9d622e91075ae66675f3276c7ef9446550ce568`, `74ad0e73ba94c9dbab91fcf45a80c6bce12f4329`, `8fe494d6f48c58d5d2ddf5ab34916efcc1d7d127` |
| 5 | Album Foto Google Drive | Belum dikerjakan | Belum dijalankan | MENUNGGU | — |
| 6 | Embed Internal | Belum dikerjakan | Belum dijalankan | MENUNGGU | — |
| 7 | Embed HTML | Belum dikerjakan | Belum dijalankan | MENUNGGU | — |
| 8 | Tombol CTA | Belum dikerjakan | Belum dijalankan | MENUNGGU | — |
| 9 | Uji penerimaan lintas-objek | Belum dikerjakan | Belum dijalankan | MENUNGGU | — |

| 2b | Perbaikan penyimpanan item dan urutan otomatis | Diagnostik exception ditampilkan hanya pada environment development; urutan item baru dihitung server-side sebagai nilai maksimum aktif + 1 saat objek terkunci; form tambah menampilkan nilai berikutnya dan form edit tetap dapat mengubah urutan; tes feature ditambahkan | CI belum selesai untuk perubahan ini | MENUNGGU CI | `34406c1a291a9e60816cc028d1b8c559e69fcee6`, `591c1d06923251add2078229a70788c83eca746c`, `311f19bbe79f1a03ceb17a4ffa6fce174acdee1c` |

## Format pembaruan

Untuk setiap siklus, catat:
- berkas yang diubah;
- perilaku/bug yang diperbaiki;
- tes atau perintah yang benar-benar dijalankan;
- hasil dan bukti pemeriksaan;
- bug yang ditemukan dan perbaikan ulang (jika ada);
- SHA commit di `main`.

Status akhir hanya boleh **LULUS** setelah pemeriksaan benar-benar berhasil. Jika lingkungan tidak menyediakan runtime/browser yang dibutuhkan, tulis **TERHALANG** dan jelaskan verifikasi yang belum dapat dilakukan.


## Siklus pemeliharaan data konten — Informasi Berkala

- Sumber pemeriksaan: dump database PPID yang tersedia di percakapan (21 Desember 2026).
- Objek target terverifikasi: ID 81, `SEED:5_A:Informasi Berkala — Tabel Dokumen`, sudah terpasang pada halaman ID 60. Dua dokumen nyata yang sudah tersimpan (Susunan Personil dan Peta Jabatan) dipertahankan.
- Data yang disiapkan: 38 dokumen sesuai daftar pemilik proyek; 36 baris baru dimasukkan secara idempoten, dua baris lama tidak ditimpa.
- Pembersihan terarah: placeholder object ID 75–80 dan 82–84 beserta placement/item simulasi dihapus; enam blok Teks Kaya yang secara eksplisit berisi copy simulasi/contoh juga dibersihkan, sedangkan pengantar 5_A diganti dengan teks netral. Objek target 81, tombol CTA berisi tujuan nyata (ID 50–73 dan 85–98), integrasi WordPress/SAPA (99–100), statistik nyata (101–104), Embed HTML aktif (74, 105, 106), halaman, menu, akun, Settings, dan media dipertahankan. Flag mockup CTA yang salah dikoreksi tanpa menghapus tombol.
- Runner: `scripts/db-populate-informasi-berkala.ps1`; SQL: `database/patches/009_cleanup_mockups_and_seed_informasi_berkala.sql`. Runner membuat backup penuh, memverifikasi target, tidak menjalankan seeder, dan memverifikasi 38 baris aktif serta penghapusan placeholder.
- Status: **TERHALANG — menunggu eksekusi pada database lokal pemilik proyek**. Tidak ada perubahan database lokal yang dilakukan dari GitHub.
- Commits: `5e3e0e2f4d5b9557031ea504e6fb5dc8e84ba7f2`, `c960987910740162be6fce7131fea5fb07d1b11d`, `5d1780910b6d916086ef33ac0cc52583b2392aaf`, `8a2bf273fe42262d5b12163e854de55b785ef216`, `577f04bd05bd8b794134095e352ac4e28b831ee2`.


## Temuan dan perbaikan lanjutan — Datatable profil dokumen

- Ditemukan celah alur operator: ketika konfigurasi Datatable memakai `profil_dokumen=dengan_dokumen` tetapi kolom `file_id` tidak dicantumkan sebagai kolom tampilan, backend sebenarnya menerima lampiran sistem, namun form tidak menyediakan pemilih lampiran dan hanya menampilkan peringatan untuk mengubah konfigurasi.
- Perbaikan: form kini menyediakan field Lampiran Dokumen tersendiri untuk profil dokumen, tanpa memaksa `file_id` menjadi kolom tabel. Draft boleh tanpa lampiran; status publish tetap wajib memiliki dokumen terverifikasi.
- Tes feature ditambahkan untuk memeriksa selector dan alur simpan item publish dengan lampiran, ketika `file_id` tidak menjadi kolom tampilan.
- Status verifikasi: MENUNGGU CI; browser acceptance tetap belum dijalankan. Tidak mengubah data produksi.


## Koreksi kontrak Datatable — Google Drive sebagai sumber dokumen

- Master §6.2 dan §7.2 ditegaskan: dokumen Datatable bersumber dari Google Drive; website hanya menyimpan metadata dan URL/ID referensi Drive. Tidak boleh mengunggah/menyalin dokumen ke Media Library atau penyimpanan lokal website.
- Selector `file_id` Media Library pada siklus sebelumnya dibatalkan. Form Datatable profil dokumen menggunakan kolom tautan Google Drive; validasi URL HTTPS tetap dilakukan.
- Controller tidak lagi membaca atau mengunci tabel `file` untuk item Datatable; tautan dokumen disimpan pada `item_konten.tautan`, sedangkan `file_id` tetap NULL.
- Tes feature diganti untuk membuktikan form tidak menawarkan `file_id`, tautan Google Drive tersimpan, dan dokumen publish tidak memerlukan unggahan lokal.
- Status: MENUNGGU CI. Tidak ada perubahan pada berkas fisik atau data produksi.


## Pembaruan status Datatable — 21 Desember 2026

- Koreksi atas status tabel siklus: pekerjaan Datatable tidak lagi berstatus menunggu CI. Implementasi Library → Kelola Data, metadata konfigurasi, perlakuan sumber WordPress hanya-baca, dan rendering baris menurut kolom konfigurasi telah masuk ke `main`.
- Commit lanjutan yang melengkapi alur: `9ebd673bbf3026999c95c9ac3aa43c43639166b6`, `57978790e41539a2ef93fb38d75ba085787715e5`, `3149f7e12234941a79177aa2fabfabff9522b918`, `a2be1c1cedf3aaa1a4809fc11baac3eede25cc72`.
- CI run `50788441407` untuk HEAD `a2be1c1cedf3aaa1a4809fc11baac3eede25cc72`: **SUCCESS**.
- Batas yang masih harus dinyatakan jujur: acceptance browser Operator belum tercatat. Ini bukan alasan untuk mengulang implementasi Datatable; hanya verifikasi browser yang belum terbukti dalam log.
- Instruksi kerja berikutnya: jangan membuka ulang Tahap 2 atau mengaudit Datatable dari awal. Lanjutkan ke objek berikutnya sesuai urutan dokumen tahapan.


## Siklus Kalender — akses pengelolaan dari Library

- Library Objek sebelumnya hanya menampilkan aksi Kelola Data untuk Datatable, meskipun controller dan form agenda Kalender sudah tersedia. Akibatnya operator tidak memiliki pintu masuk yang konsisten dari Library untuk mengelola agenda.
- Perbaikan pada `app/Views/manager/objek/index.php`: objek Kalender aktif kini menampilkan aksi **Kelola Agenda** yang menuju `manager/item-konten/{id}`. Aksi Datatable yang sudah ada tetap dipertahankan.
- Tes feature pada `tests/feature/ItemKontenManagementTest.php` memverifikasi tautan dan label untuk objek Kalender aktif.
- Commit implementasi: `ad29474ccb5f5dc6a645122862b274923526ceae`. Commit tes: `65222189233a256e1cff4fc9f368c0338f10a231`.
- CI run `50792010928` masih antre saat catatan ini ditulis. Belum menyatakan lulus sebelum hasil CI tersedia.


### Hasil CI Kalender — workflow #2147

- Run: `50792041236`, commit yang diuji: `da7fbea67a2b0c639271275862b274923526ceae`.
- Foundation CI MariaDB 10.4: **SUCCESS**.
- Foundation CI MySQL 5.7: **SUCCESS**.
- Kedua job menyelesaikan PHP syntax check dan PHPUnit dengan sukses.
- Workflow #2147 menguji commit pembaruan log setelah implementasi Kalender. Commit tes khusus `6522218` sebelumnya dibatalkan karena run berikutnya menggantikannya; tes feature tersebut tetap ada di branch dan ikut masuk pada checkout commit #2147.
- Status Kalender: implementasi dan CI lulus; browser acceptance masih belum diverifikasi.


### Lanjutan Kalender — tautan informasi agenda publik

- Celah: field tautan sudah tersedia di form dan tersimpan, tetapi renderer publik agenda belum menampilkannya.
- Perbaikan `app/Views/public/objects/kalender.php`: tautan informasi kini dirender untuk URL HTTPS yang valid atau path internal; URL eksternal memakai `target=_blank` dan `rel=noopener noreferrer`. Skema berbahaya seperti `javascript:` tidak ditampilkan sebagai tautan.
- Tes baru `testCalendarRendersSafeAgendaLinksAndSuppressesUnsafeSchemes` ditambahkan ke `tests/feature/PublicPageRenderingTest.php`.
- Commits: implementasi `e13bf8a5f1278e6f2e8c546795ae285c67846b08`; tes `52aa569e647dd037994e91f45dcf66c09cbacc96`.
- Menunggu hasil CI untuk perubahan ini. Belum menandai Kalender selesai.

### Lanjutan Kalender — kelengkapan editor dan ringkasan publik

- Celah ditemukan: controller sudah menerima field `tautan`, tetapi form Kalender belum menyediakan inputnya. Field `ringkasan` juga tersimpan tetapi belum ditampilkan pada agenda publik.
- Perbaikan: form agenda kini menyediakan input tautan informasi HTTPS; renderer agenda publik menampilkan ringkasan yang di-escape; tautan tetap melalui validasi renderer internal/HTTPS yang ditambahkan pada siklus sebelumnya.
- Tes baru: `testCalendarEditorExposesAgendaInformationLinkField`; tes publik tautan diperluas untuk memastikan ringkasan tampil.
- Commit: `904cfb816cd38370ebca086f4d54a330fe997cbc`, `d7c9cf7f90d7bd039a940601088b1ec82cbb04d0`, `8fea244420fb3ba05053bb2469e68d29e51a9c6f`, `49cba63d525ba7a91e243b021d6322b7d5f81746`.
- Status: menunggu CI; browser acceptance belum diverifikasi.

- Tes tambahan Kalender: `testCalendarPublishesOnlyActivePublishedAgendaInChronologicalOrder` memastikan agenda draft/terhapus tidak bocor ke publik dan urutan agenda kronologis.
- Commit tes: `a7bbfebb35dd01a3c8cc5f592936db271deacfa6`; menunggu CI terbaru.

### Kalender — responsivitas desktop/mobile

- CI #2158 pada HEAD `3d729418c1f50c9db4c4debb8d662745345b2810` **SUCCESS**.
- Celah yang diperbaiki: mode Kalender `bulan` masih menampilkan grid bulan pada layar kecil, padahal Master CMS §6.5 mensyaratkan daftar kronologis pada mobile.
- Perubahan: pada breakpoint 760px ke bawah, grid bulan disembunyikan dan daftar agenda kronologis ditampilkan. Desktop tetap memakai grid bulan; daftar agenda tetap menjadi fallback/konten pendamping.
- Tes baru: `testCalendarUsesMonthGridOnDesktopAndChronologicalAgendaOnMobile` memeriksa struktur render dan aturan breakpoint CSS.
- Commit implementasi: `d9288a46e7d0636202e75e2c886517cd292248fb`; commit tes: `bed2636c571758bf2b99fd92ba361432c292434e`.
- Status: menunggu CI perubahan responsif; browser acceptance manual belum diverifikasi.

- Tes siklus CRUD khusus Kalender ditambahkan: `testCalendarAgendaCanBeEditedSoftDeletedAndRestoredWithinItsObject`, mencakup create/edit, perubahan status draft→publish, ringkasan, tautan, agenda lintas hari, soft delete, dan restore dengan data tetap utuh.
- Commit tes CRUD: `480087f14aee4aa050e1172a4b628e7cb2f8e99d`; menunggu CI gabungan terbaru.

### Kalender — pengujian isolasi lintas-Objek

- Ditambahkan `testCalendarAgendaCannotBeMutatedThroughAnotherObjectId` pada `tests/feature/ItemKontenManagementTest.php`.
- Tes membuat dua Objek Kalender terisolasi pada database tes, lalu memastikan update, soft delete, dan restore melalui ID Objek yang salah ditolak (404), sementara agenda pada Objek asal tidak berubah dan tetap aktif.
- CI #2164 (`50795220348`) untuk commit `7abe10b1d33070527a885130208661bb9d78d459`: MariaDB 10.4 **SUCCESS**, MySQL 5.7 **SUCCESS**. Tes isolasi lulus pada kedua engine.
- Status Kalender: seluruh pemeriksaan otomatis yang tercakup roadmap lulus; browser acceptance Operator desktop/mobile masih belum diverifikasi, sehingga tahap belum diberi status selesai penuh.
- Commit tes: `7abe10b1d33070527a885130208661bb9d78d459`.

### Tahap 4 — Grafik/Statistik: sumber SAPA harus otoritatif

- Ditemukan ketidaksesuaian: ketika `dataset_kode` SAPA dipilih tetapi snapshot metrik tidak ditemukan, renderer membiarkan nilai manual tersimpan tetap terlihat. Itu dapat menyajikan angka lama seolah-olah berasal dari SAPA.
- `PageRendererService` kini menandai hasil metrik SAPA secara eksplisit. Bila metrik tidak tersedia, renderer publik menampilkan empty state “Data SAPA belum tersedia” dan tidak memakai nilai manual lama. Mode manual (dataset kosong) tetap memakai nilai manual sebagaimana sebelumnya.
- Keterangan form Statistik diperjelas agar Operator memahami perbedaan mode manual dan snapshot SAPA otoritatif.
- Tes feature ditambahkan untuk membuktikan nilai manual lama tidak bocor saat dataset SAPA tidak tersedia; tes editor memeriksa petunjuk mode manual/SAPA.
- Commits implementasi/tes: `ef4d336599b1e28fba1156386724d25151579725`, `1b86ef5d5c1b752a1798c75736e532f9b37bbaac`, `89c2875554372d4818f0f0c9b23f898cd87a9772`, `95ef5a2e33b9d2b321f1af049a3619e0c9c3d269`, `dad17696a6b46fd24767a17be7b13d2e3235aaaf`.
- CI untuk Tahap 4 masih berjalan; belum menyatakan lulus sampai kedua engine selesai.

### Perbaikan antrean CI

- Workflow ` .github/workflows/ci.yml ` sebelumnya memakai `cancel-in-progress: true`, sehingga setiap commit dokumentasi/perbaikan yang masuk berurutan dapat membatalkan validasi commit sebelumnya sebelum job MySQL selesai. Ini membuat bukti CI sulit dibaca.
- Diubah menjadi antrean tanpa membatalkan proses validasi aktif (`cancel-in-progress: false`) dan group diberi nama workflow agar tidak berbenturan dengan workflow lain.
- Tujuan: setiap commit yang masuk `main` memperoleh hasil CI yang utuh untuk kedua engine database; tidak mengubah source aplikasi atau data.
- Commit: `217c00ac8a9b86c9374bd922e21a1d1342b7ef55`.


### Koreksi Tahap 4 — empty state Statistik SAPA dan hasil CI #2176

- CI #2174 dan #2175 gagal pada tes `testSapaDatasetDoesNotFallBackToStaleManualStatisticValue`: renderer masih menampilkan nilai manual lama walaupun `dataset_kode` SAPA dipilih dan metrik tidak tersedia.
- Akar penyebab: kondisi view memakai `isset($object['sapa_metric'])` untuk membedakan metrik `null`. Dalam PHP, `isset()` mengembalikan false untuk key yang ada tetapi bernilai null, sehingga alur jatuh ke renderer Statistik manual.
- Perbaikan: `app/Views/public/objects/statistik.php` memakai `array_key_exists('sapa_metric', $object)` agar null eksplisit tetap diperlakukan sebagai snapshot SAPA yang belum tersedia.
- Commit koreksi: `e9d622e91075ae66675f3276c7ef9446550ce568`.
- CI #2176 untuk commit tersebut: Foundation CI MariaDB 10.4 **SUCCESS** dan MySQL 5.7 **SUCCESS**; langkah PHPUnit pada kedua job **SUCCESS**. Run: `50797694705`.
- Status bug fallback nilai manual: **LULUS — otomatis pada dua engine database**. Browser acceptance Operator untuk Tahap 4 masih perlu diverifikasi; lanjutkan pemeriksaan Grafik/Statistik sesuai kriteria Tahap 4, tanpa mengulang pekerjaan yang sudah lulus.


### Grafik — kontrak label renderer dan hasil CI #2179

- Pemeriksaan renderer publik menemukan bahwa data lama/tersimpan dapat memuat label kategori kosong, whitespace, atau melebihi batas 80 karakter meskipun editor baru sudah memvalidasi input. Renderer kini menerapkan kontrak yang sama sebelum membentuk pasangan label/nilai; nilai dari pasangan dengan label tidak valid tidak ikut ditampilkan.
- Jika seluruh label tidak valid, Grafik menampilkan empty state “Data grafik belum tersedia” dan tidak membentuk SVG grafik kosong.
- Tes regresi ditambahkan untuk label kosong, label 81 karakter, pasangan label/nilai yang tidak seimbang, serta empty state saat semua label kosong.
- Berkas kode: `app/Views/public/objects/grafik.php`; tes: `tests/feature/PublicPageRenderingTest.php`.
- CI #2179, run `50798169944`, commit `8fe494d6f48c58d5d2ddf5ab34916efcc1d7d127`: Foundation CI MySQL 5.7 **SUCCESS** dan MariaDB 10.4 **SUCCESS**; langkah PHPUnit kedua job **SUCCESS**.
- Status: validasi otomatis renderer Grafik **LULUS**. Tahap 4 belum dinyatakan selesai penuh: browser acceptance Operator serta verifikasi alur preview dan render dengan kontrak data yang sama masih harus dibuktikan.


### Koreksi tes kontrak preview Grafik — CI #2181

- CI #2181 (run `50799086621`, commit `5c73cd5d6ca788725b93d23030a94c8bc0e90aa4`) **GAGAL pada PHP syntax check** di kedua matriks database. PHPUnit tidak dijalankan.
- Akar masalah berada pada tes baru `testGrafikPreviewUsesSameValidatedLabelValuePairsAsPublicRenderer()`: nama kelas `PageRendererService` ditulis dengan backslash namespace terduplikasi pada baris 309 `tests/feature/PublicPageRenderingTest.php`.
- Ini kesalahan penulisan tes, bukan kegagalan renderer Grafik. Tes tersebut belum boleh dihitung sebagai bukti perilaku sampai CI berikutnya menjalankan PHPUnit.
- Koreksi namespace dilakukan pada commit `4fc97f26586c229212ea8aa40fcbaa446841bf95`; CI #2182 (run `50799717293`) sedang antre.
- Status sementara: CI #2179 tetap lulus untuk renderer Grafik. Tes tambahan preview–publik menunggu hasil #2182; tidak ada klaim lulus sebelum PHP syntax check dan PHPUnit keduanya berhasil.


### Koreksi tes kontrak preview Grafik — hasil CI #2182 dan #2183

- Koreksi namespace pada tes preview Grafik sudah masuk ke CI dan terbukti lulus. CI #2182 (run `50799717293`, commit `4fc97f26586c229212ea8aa40fcbaa446841bf95`) menyelesaikan PHP syntax check dan PHPUnit dengan **SUCCESS** pada MySQL 5.7 serta MariaDB 10.4.
- CI #2183 (run `50799751039`, commit `bfd085efcb470e6f9f2f7a371eaa512786458414`) juga menyelesaikan PHP syntax check dan PHPUnit dengan **SUCCESS** pada kedua engine.
- Dengan demikian, kegagalan sintaks #2181 telah dikoreksi dan tes regresi `testGrafikPreviewUsesSameValidatedLabelValuePairsAsPublicRenderer()` telah dijalankan oleh PHPUnit pada kedua engine. Ini membuktikan kontrak render preview melalui `PageRendererService` dan render publik untuk fixture tes yang dicakup, bukan acceptance browser.
- Status Tahap 4 tetap **BELUM SELESAI** sampai alur Grafik/Statistik melalui browser Operator dan acceptance visual/responsif diperiksa. Tidak ada perubahan data produksi.


### Grafik — acceptance otomatis melalui route Preview Operator

- Kesenjangan tes sebelumnya: kontrak pasangan label/nilai telah dibandingkan dengan memanggil `PageRendererService::renderPage(..., true)` langsung, tetapi belum melewati route preview aktual yang dipakai tombol Pratinjau Page Editor.
- Ditambahkan `testGrafikPreviewRouteMatchesPublishedPageOutputForValidatedPairs()` pada `tests/feature/ObjekManagementTest.php`. Tes menjalankan create Objek Grafik → pasang ke Halaman → publish fixture → GET route `/manager/halaman/{id}/preview` sebagai Operator → GET halaman publik.
- Tes memverifikasi kedua output hanya menampilkan pasangan label/nilai valid, satu polyline, serta route preview mengirim `Cache-Control: private, no-store` dan `X-Robots-Tag: noindex, nofollow`.
- Commit implementasi tes: `4c2d7023d7816ca465473ed07cc17ce28b92d745`. Hasil eksekusi PHPUnit dan CI dua database masih menunggu; tes belum dinyatakan lulus sebelum workflow selesai.


### Koreksi CI #2185 dan #2186 — namespace tes route Preview Grafik

- CI #2185 (run `50800866401`) dan #2186 (run `50800891945`) gagal pada langkah PHP syntax check di kedua database; PHPUnit dilewati. Log menunjukkan parse error `unexpected token "\\"` pada `tests/feature/ObjekManagementTest.php:427`.
- Akar masalah: pemanggilan constructor `PageBlockService` pada tes route preview Grafik ditulis dengan backslash namespace terduplikasi. Kesalahan ada pada tes baru, bukan pada kode aplikasi.
- Diperbaiki menjadi namespace PHP valid `new \\App\\Services\\PageBlockService(...)` (satu backslash pada source code). File diperiksa ulang pada rentang baris 425–430 setelah commit; hasil fetch menunjukkan sintaks namespace tunggal.
- Commit koreksi: `914ce63a46278c2183c6d70d8b76f20ac64487d7`. CI #2187 (run `50801536078`) dipicu untuk memvalidasi koreksi; belum dinyatakan lulus sampai syntax check dan PHPUnit selesai pada MySQL 5.7 serta MariaDB 10.4.


### Grafik — koreksi fixture tes route Preview dan hasil CI #2189

- CI #2187 (run `50801536078`) telah melewati PHP syntax check, tetapi PHPUnit gagal pada `ObjekManagementTest::testGrafikPreviewRouteMatchesPublishedPageOutputForValidatedPairs` (baris 422). Akar masalah berada pada fixture tes: tes mencoba membuat Grafik melalui form Operator dengan label kosong dan label 81 karakter, padahal jalur simpan yang benar memang menolak input tersebut.
- CI #2188 (run `50801580489`) menguji commit log sebelum koreksi fixture diterapkan; karena itu hasil gagal tersebut bukan verifikasi atas koreksi terbaru.
- Koreksi pada `tests/feature/ObjekManagementTest.php`: tes sekarang membuat Grafik dengan label valid melalui jalur form/controller normal, kemudian mengubah data tersimpan langsung pada database fixture untuk mensimulasikan data lama/rusak. Setelah itu tes memasang Objek ke Halaman dan membandingkan route Preview Operator dengan halaman publik, termasuk penyaringan label tidak valid, pasangan nilai, serta header privasi preview.
- Commit koreksi fixture: `222063de9313021eadb5e11d179abb47568fa5dc`.
- CI #2189 (run `50802082591`, commit tersebut): PHP syntax check **SUCCESS** dan PHPUnit **SUCCESS** pada Foundation CI MySQL 5.7 serta MariaDB 10.4. Kedua job selesai dengan status **SUCCESS**.
- Status verifikasi otomatis tes route Preview Grafik: **LULUS pada kedua engine database**. Ini bukan pengganti browser acceptance Operator; acceptance visual/responsif Grafik dan Statistik masih belum tercatat. Tahap 4 belum dinyatakan selesai penuh.

### Grafik — perlindungan input baris non-scalar dan hasil CI #2191/#2192

- Ditemukan celah validasi pada `ObjekController::validatedTypedContent()`: nilai label/nilai Grafik berbentuk array bersarang atau tipe non-scalar dikonversi langsung ke string dan dapat memicu peringatan PHP sebelum validasi menolak input.
- Normalisasi input Grafik kini hanya menerima string atau angka scalar; tipe lain dinormalisasi menjadi string kosong sehingga ditolak oleh validasi yang sudah ada. Tidak ada baris Objek yang disimpan untuk input malformed tersebut.
- Tes regresi `testGrafikRejectsNestedArrayLabelsAndValuesWithoutWarningsOrPersistence` mencakup nested array pada label dan nilai, serta memastikan tidak ada record yang tersimpan.
- Commit implementasi: `b85fea8fa176909cb7a8672b4f2733f1210b61a3`. Commit tes: `5afd986203d5d07d007d260e7ed4714f8ed14716`.
- CI #2191 (run `50803570952`, commit implementasi) dan CI #2192 (run `50803582558`, commit tes) keduanya **SUCCESS**. PHP syntax check dan PHPUnit berhasil pada MySQL 5.7 serta MariaDB 10.4.
- Status: perlindungan input malformed Grafik **LULUS otomatis pada kedua engine**. Tahap 4 tetap **BELUM SELESAI** sampai acceptance browser Operator dan pemeriksaan visual/responsif Grafik serta Statistik dilakukan.

### Grafik — label kategori lengkap pada grafik batang

- Setelah perlindungan input Grafik lulus CI #2191 dan #2192 serta pencatatan CI #2193 selesai, ditemukan kekurangan presentasi yang spesifik: label batang pada SVG dipotong menjadi 26 karakter sehingga nama kategori panjang tidak terbaca utuh.
- Renderer publik grafik batang kini menambahkan daftar kategori/nilai lengkap di bawah visualisasi. Label SVG ringkas tetap dipertahankan agar tata letak batang tidak bertabrakan; daftar lengkap menjadi referensi yang terbaca dan dapat diakses.
- Tes feature baru `testGrafikBarShowsCompleteCategoryLabelsOutsideTheSvg` memeriksa bahwa label panjang dan nilai lengkap tampil pada halaman publik.
- Commit renderer: `470cf0123fc339dc71415a6478883ca2fdc373d6`. Commit tes: `69aa4c3838a24d3dde73563a50586d49e85e7175`.
- CI #2194 (run `50808870239`) **SUCCESS** pada MySQL 5.7 dan MariaDB 10.4; PHP syntax check dan PHPUnit lulus untuk commit renderer `470cf0123fc339dc71415a6478883ca2fdc373d6`. Commit tes `69aa4c3` sempat memicu run #2195 tetapi run tersebut **CANCELLED** sebelum pengujian. Karena itu #2194 belum membuktikan tes baru ikut dijalankan. Commit pembaruan log ini memicu validasi baru terhadap HEAD yang sudah memuat renderer dan tes. Browser acceptance Operator Grafik/Statistik masih belum diverifikasi; perubahan ini tidak menandai Tahap 4 selesai.


### Grafik dan Statistik SAPA — hasil CI #2198 dan #2199

- CI #2198 (run `50809130943`) memvalidasi penguatan tes label kategori lengkap Grafik: PHP syntax check dan PHPUnit **SUCCESS** pada MySQL 5.7 serta MariaDB 10.4.
- Perbaikan Statistik SAPA: opsi `sapa.overview` sebelumnya sudah didukung oleh `PageRendererService` dan `IntegrationDatasetService`, tetapi tidak tersedia pada pilihan `dataset_kode` di form Manager. Opsi tersebut kini ditambahkan ke registry pilihan dan label form sebagai **SAPA — Panel ringkasan layanan**.
- Tes feature `testStatistikSapaOverviewCanBeSelectedAndSaved` memverifikasi opsi tampil pada form, dapat dikirim Operator, dan tersimpan sebagai konfigurasi Statistik.
- Commit kode dan tes: `bd5a0bd185b464dccfe2126ad9a71be269729c5e`.
- CI #2199 (run `50809459036`) **SUCCESS**: PHP syntax check dan PHPUnit lulus pada Foundation CI MySQL 5.7 serta MariaDB 10.4.
- Status: dua perubahan Grafik/Statistik tersebut **LULUS verifikasi otomatis**. Ini tidak menggantikan acceptance visual melalui browser Operator; Tahap 4 belum dinyatakan selesai. Tidak ada perubahan database aplikasi atau konten produksi.


### Statistik SAPA — uji perilaku pemeringkatan dan batas lima layanan

- Tes unit `testSapaOverviewActuallyRanksAndLimitsServicesToFive` menjalankan `IntegrationDatasetService::sapaOverview()` terhadap fixture database tes terisolasi: tujuh layanan diberi nilai berbeda, lalu hasil diperiksa berdasarkan urutan nilai dan batas lima item. Fixture dibersihkan melalui rollback transaksi.
- CI #2201 (run `50810089037`, commit `a0db2a99d98c471608fbb07f8d70ca0b113ff002`) **SUCCESS** pada MySQL 5.7 dan MariaDB 10.4; syntax check dan PHPUnit selesai pada kedua engine.
- Status verifikasi otomatis: pemeringkatan dan pembatasan lima layanan **LULUS**. Tidak ada perubahan pada database aplikasi atau konten produksi.
