# STATUS — PPID CMS MTsN 4 Jombang

> **Diperbarui:** 18 Desember 2026, 16:35 WIB  
> **Acuan normatif:** `docs/MASTER-CMS-v3.0.md`  
> **Plan:** `docs/PLAN-REFACTORING-v3.0.md` (disetujui)  
> **Pola Git:** main-only; tidak membuat branch/PR paralel dan tidak melakukan force push.

## Titik awal resmi pengerjaan

Dokumen `docs/START-POINT-PPID-CMS-v3.0.md` adalah catatan operasional titik awal setelah audit repository dan dump SQL. Jika ada catatan historis di bawah atau pada dokumen lama yang bertentangan dengan baseline ini, gunakan baseline titik awal tersebut dan Master v3.0 sebagai acuan.

## Kondisi repository

- Branch: `main`.
- HEAD saat audit: `4ad8bdb3adf94d536bec51d12366240e1c15ffb3`.
- Tree repository berisi 272 file terlacak pada saat audit.
- CI terbaru setelah Media Library archive/restore: run #491, MySQL 5.7 dan MariaDB 10.4 **PASS** (95 tests / 371 assertions pada masing-masing DB). Baseline audit awal run #428 juga PASS.
- Hasil PHPUnit lokal terakhir yang dilaporkan pemilik proyek: **87 tests / 324 assertions PASS**.
- Penerimaan browser Super Admin/Operator telah dilakukan pemilik proyek sebelumnya. Tidak diminta mengulang pengujian browser; hasil detail yang tidak tercatat di repository tidak boleh diasumsikan atau direkayasa.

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

## Kondisi implementasi yang sudah tersedia

- Fondasi autentikasi Shield, role Super Admin/Operator, dashboard, pembatasan akses, throttling, session timeout, Settings, dan audit log.
- Fondasi Halaman dan blok melalui `halaman_blok`; pembuatan halaman dinamis membuat blok Rich Text awal secara transaksional.
- Page Editor menggunakan `halaman_blok` sebagai sumber kebenaran; `halaman_objek` tidak boleh dihidupkan kembali sebagai arsitektur editor kedua.
- Library memiliki tujuh jenis Objek khusus v3.0.
- Operasi blok dasar mencakup edit Rich Text, attach reusable object, reorder, aktif/nonaktif, soft-delete, dan restore.

## Status implementasi Tahap 4C — sedang dikerjakan

- Toolbar Rich Text telah dipindahkan dari `document.execCommand` ke operasi DOM Range untuk format inline, heading, daftar, tautan, kutipan, perataan paragraf, dan garis pemisah.
- Media Library lokal memiliki layar pengelolaan, upload JPG/PNG/GIF/WebP maksimum 5 MB dan pembatasan dimensi 6000 × 6000 / 20 megapiksel, metadata judul/alt, soft delete yang menolak media yang masih direferensikan, serta arsip/pemulihan media terhapus.
- File disimpan di `writable/uploads/media` (di luar webroot) dan disajikan melalui endpoint media yang hanya melayani record lokal aktif dengan MIME gambar yang diizinkan.
- Editor dapat menyisipkan gambar Media Library dengan alt text, caption, perataan, dan lebar. Sanitizer hanya mempertahankan gambar yang menunjuk record Media Library aktif; URL gambar eksternal/data dihapus.
- Penyimpanan HTML dan sinkronisasi setiap pemakaian pada `halaman_blok_media` dilakukan dalam satu transaksi.
- Tes feature/unit untuk sanitasi, referensi berulang, caption, alignment, ukuran, dan akses Media Library telah ditambahkan. CI run #491 sudah **PASS** pada MySQL 5.7 dan MariaDB 10.4; masing-masing menjalankan 95 tests / 371 assertions.

## Gap implementasi yang belum ditutup

1. Tahap 4C belum diterima: upload nyata, metadata, media tidak terpakai/terpakai, dan perilaku editor perlu diverifikasi melalui CI dan acceptance browser setelah pemilik proyek dapat membuka laptop.
2. Editor masih menggunakan elemen `contenteditable` native dengan operasi DOM Range buatan sendiri; belum memakai library editor pihak ketiga. Kompleksitas paste lintas aplikasi dan perilaku selection multi-paragraf perlu diuji.
3. Preview belum tersedia sebagai alur editor; akan diselesaikan pada tahap renderer/preview sesuai Plan.
3. Renderer publik belum membaca blok `halaman_blok`; `Home::index()` masih placeholder dan routing slug dinamis belum selesai.
4. Landing Page belum menjadi renderer/slot CMS yang selesai.
5. Drive dan Embed Internal baru memiliki fondasi sumber tepercaya; integrasi runtime/renderer belum selesai.
6. Kategori/tahun masih memiliki sisa controller/form/validasi yang perlu direkonsiliasi dengan keputusan kategori PPID tidak diperlukan dan taxonomy generik ditunda.
7. Navigasi belum dikonfigurasi sebagai struktur final; slug, URL, kode resmi submenu Program Madrasah, dan sebagian identitas halaman belum diberikan sehingga tidak boleh ditebak.
8. Alur membuat instance Library dari editor tidak otomatis menempatkan instance ke halaman; pemasangan dilakukan melalui aksi attach terpisah. Pertahankan perilaku eksplisit ini kecuali Master/keputusan pemilik proyek diubah.

## Keamanan database dan reset

- Database aplikasi `ppid` tidak diubah selama audit dan penyusunan titik awal ini.
- Script reset lama berisiko menghapus semua tabel, termasuk autentikasi, Settings, dan audit log. Script tersebut sedang diamankan agar hanya dapat menargetkan `ppid_test`, tanpa menjalankan seeder aplikasi.
- Tidak ada reset database aplikasi yang diizinkan oleh dokumen ini.
- Setiap operasi database aplikasi di masa depan wajib melalui inventaris terbaru, backup terverifikasi, simulasi, daftar dampak, dan persetujuan eksplisit.

## Urutan kerja dari titik awal

1. Tutup rekonsiliasi dokumentasi dan pengamanan script reset.
2. Pertahankan hasil penerimaan browser yang sudah dilakukan; jangan meminta pengujian yang sama diulang tanpa alasan spesifik.
3. Tetapkan gerbang 4B berdasarkan bukti yang sudah ada (87/324 lokal, CI #428 PASS, serta penerimaan browser sebelumnya). Jika ada bukti browser yang belum terdokumentasi, catat sebagai bukti yang dilaporkan pemilik proyek, bukan klaim hasil pengujian baru.
4. Setelah 4B ditutup, lanjutkan Tahap 4C: editor Rich Text dan Media Library. Audit semua file terkait sebelum perubahan kode.
5. Setelah 4C diterima, lanjutkan 4D, 4E, 4F, 4G, 4H, 4I, dan 4J berurutan sesuai acceptance pada Plan.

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
