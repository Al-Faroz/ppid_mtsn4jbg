# Tahapan Perbaikan Objek CMS

- **Tanggal:** 21 Desember 2026
- **Repository:** `Al-Faroz/ppid_mtsn4jbg`
- **Target branch:** `main`
- **Acuan normatif:** `docs/MASTER-CMS.md`, khususnya §5.1–§6.8 dan §7
- **Baseline inventaris:** `docs/CATATAN-INVENTARIS-OBJEK-CMS-2026-12-21.md`

## Prinsip eksekusi

1. Ini adalah urutan penyelesaian implementasi, bukan program audit berulang.
2. Satu tahap menghasilkan perubahan kode yang dapat digunakan, tes yang relevan, dan commit pada `main`. Membaca kode atau menulis laporan saja tidak dihitung sebagai tahap selesai.
3. Kerjakan tahap secara berurutan. Jangan membuka tahap berikutnya sebelum kriteria keluar tahap saat ini terpenuhi.
4. Jika ditemukan bug lintas tahap, perbaiki pada tahap berjalan bila aman; jika tidak, catat sebagai blocker spesifik dan tetap tuntaskan pekerjaan yang tidak bergantung padanya.
5. Jangan membuat data dummy pada konten aplikasi/produksi. Fixture sintetis hanya boleh berada di database tes terisolasi.
6. Pertahankan semua Objek, halaman, item konten, media, dan relasi yang sudah ada. Tidak ada reset atau migrasi massal tanpa prosedur terpisah yang disetujui.
7. Jangan membangun ulang modul yang sudah ada. Sambungkan dan perbaiki implementasi saat ini terlebih dahulu.
8. Tidak boleh menyatakan Objek selesai hanya karena form konfigurasi tersedia. Alur minimum adalah buat/konfigurasi → isi konten (bila ada) → simpan → buka ulang/edit → preview → render publik.

## Urutan tahap

### Tahap 1 — Sinkronisasi kontrak Objek dan navigasi Library

**Tujuan:** menyamakan daftar jenis resmi, registry, kontrak tes, dan navigasi agar seluruh delapan jenis dapat ditemukan dan diuji.

**Perubahan yang wajib dikerjakan:**
- Perbarui Master CMS §5.4 agar memasukkan Embed HTML sebagai jenis kedelapan, konsisten dengan §5.1 dan §6.8. Jangan mengubah spesifikasi teknis §6.8.
- Perbarui `ObjekV3RegistryContractTest`: nama dan cakupan tes harus memeriksa delapan jenis; tambahkan pemeriksaan renderer Embed HTML dan dukungan Page Editor yang sesuai.
- Lengkapi label/filter jenis Embed HTML pada Library Objek.
- Selaraskan komentar registry seeder yang masih menyebut versi lama.
- Pastikan daftar jenis aktif yang diberikan ke UI berasal dari registry, bukan daftar hardcode yang saling berbeda.

**Kriteria keluar:**
- Delapan jenis tampil konsisten pada Library dan pilihan Objek Page Editor.
- Tes kontrak memverifikasi delapan jenis dan tidak lagi menyebut “AllSeven”.
- Tidak ada perubahan data instance hanya karena pembaruan dokumentasi/kontrak.

### Tahap 2 — Datatable: pengelolaan data baris sampai tuntas

**Prioritas pertama fungsional.**

**Perubahan yang wajib dikerjakan:**
- Tambahkan aksi kontekstual **Kelola Data** dari baris Library Datatable menuju daftar Item Konten untuk Objek tersebut.
- Pada halaman pengelolaan Datatable, tampilkan identitas Objek, sumber dataset, mode tampilan, dan kolom aktif agar Operator tahu tabel yang sedang dikelola.
- Untuk Datatable lokal, pastikan tambah, edit, hapus (soft delete), pulihkan, ubah urutan, status draft/publish, validasi slug, dan lampiran sesuai profil dokumen dapat dilakukan.
- Pastikan aksi dan query selalu terikat pada ID Objek yang benar; pengguna tidak boleh mengelola item milik Objek lain dengan mengganti parameter URL.
- Untuk sumber WordPress, tampilkan dengan jelas bahwa data berasal dari snapshot integrasi dan bukan baris lokal yang dapat diedit. Jangan menyediakan aksi edit yang memberi kesan dapat mengubah sumber WordPress.
- Periksa konsistensi konfigurasi kolom dengan field sumber. Field yang tidak tersedia harus ditolak atau ditangani dengan empty state yang jelas, bukan menghasilkan kolom kosong tanpa penjelasan.
- Pastikan pencarian, urutan, paginasi, tampilan tabel/kartu, dan tampilan mobile bekerja setelah data dikelola.
- Jangan menghapus atau mengubah data baris yang sudah ada.

**Kriteria keluar:**
- Operator dapat membuka pengelolaan dari Library dalam satu alur yang jelas.
- CRUD lokal lulus tes feature termasuk otorisasi, isolasi ID Objek, validasi, soft delete/restore, dan lampiran.
- Dataset WordPress hanya-baca dan jelas sumber/status snapshot-nya.
- Buat → simpan → buka ulang → edit → preview → render publik berhasil pada fixture tes lokal.
- Tidak ada klaim selesai sebelum tes browser pada alur Operator dilakukan.

### Tahap 3 — Kalender: pengelolaan agenda dan tampilan responsif

**Perubahan yang wajib dikerjakan:**
- Tambahkan aksi **Kelola Agenda** dari Library Kalender menuju Item Konten dengan ID Objek terikat.
- Bedakan dengan jelas field agenda dari field baris Datatable; gunakan label dan bantuan kontekstual Kalender.
- Pastikan tambah, edit, hapus, pulihkan, draft/publish, urutan, tanggal mulai/selesai, waktu, lokasi, deskripsi, dan tautan berjalan.
- Validasi rentang tanggal dan waktu, termasuk agenda lintas hari.
- Pastikan tampilan bulan desktop dan daftar kronologis mobile menunjukkan data yang sama dan hanya agenda publish.
- Pertahankan agenda yang sudah ada.

**Kriteria keluar:**
- Pengelolaan agenda dapat dibuka langsung dari Library.
- Tes validasi tanggal/waktu, status publikasi, isolasi Objek, dan soft delete/restore lulus.
- Agenda yang disimpan tampil benar pada kalender desktop dan daftar mobile.

### Tahap 4 — Grafik dan Statistik: konfigurasi dan data terstruktur

**Perubahan yang wajib dikerjakan:**
- Periksa serta perbaiki form Grafik: label/nilai berpasangan, angka valid, judul, legenda, jenis grafik, palet, dan tinggi.
- Pastikan editor data terstruktur mudah digunakan; Operator tidak perlu memasukkan JSON.
- Periksa form Statistik untuk mode manual dan pilihan dataset SAPA.
- Ketika dataset SAPA dipilih, sumber data harus benar-benar berasal dari snapshot tervalidasi; jangan menampilkan nilai manual lama seolah-olah berasal dari SAPA.
- Terapkan empty state yang jujur bila data sumber belum tersedia.
- Pastikan preview dan renderer publik menggunakan kontrak data yang sama.

**Kriteria keluar:**
- Grafik bar, line, dan pie lulus kasus data normal dan batas (nilai nol/negatif, label kosong, jumlah label/nilai berbeda).
- Statistik manual dan SAPA lulus alur simpan, buka ulang, preview, dan render.
- Tidak ada angka contoh/dummy pada tampilan publik.

### Tahap 5 — Album Foto Google Drive: sumber, sinkronisasi, dan galeri

**Perubahan yang wajib dikerjakan:**
- Uji pengelolaan sumber tepercaya untuk peran yang diizinkan dan penolakan penghapusan sumber yang masih direferensikan.
- Perbaiki pemilihan sumber, sinkronisasi manual, status sinkronisasi, snapshot terakhir yang berhasil, dan pesan kegagalan.
- Pastikan perubahan izin publik, file dihapus/dipindah, dan folder kosong tercermin setelah sinkronisasi.
- Pastikan identitas file dan metadata dipakai ulang; hindari unduh ulang yang tidak perlu.
- Uji grid, jumlah kolom, caption, lightbox, aksesibilitas, dan tampilan mobile.
- Jangan mengganti snapshot sukses dengan hasil sinkronisasi gagal.

**Kriteria keluar:**
- Tes integrasi/sinkronisasi memverifikasi tambah, ubah, hapus, pencabutan izin, empty state, dan stale-if-error.
- Operator dapat memilih sumber yang diizinkan dan menjalankan sinkronisasi.
- Galeri publik hanya menampilkan foto yang memenuhi ketentuan Master CMS.

### Tahap 6 — Embed Internal: allowlist dan framing yang aman

**Perubahan yang wajib dikerjakan:**
- Pastikan sumber hanya dapat dikelola Super Admin sesuai Master CMS.
- Operator hanya memilih sumber yang diizinkan dan mengisi path/parameter yang diperbolehkan.
- Validasi HTTPS, origin, path, redirect, mixed content, dan parameter.
- Pastikan iframe memiliki title aksesibilitas, tinggi responsif, dan fallback tautan.
- Uji CSP `frame-ancestors` dan X-Frame-Options pada aplikasi tujuan; dokumentasikan jika aplikasi tujuan menolak framing.
- Pastikan halaman dengan data terbatas tidak menjadi publik tanpa otorisasi yang benar.

**Kriteria keluar:**
- URL di luar allowlist, skema non-HTTPS production, open redirect, dan path terlarang ditolak.
- Embed yang diizinkan tampil responsif; sumber yang menolak framing memberi fallback yang jelas.
- Hak akses aplikasi sumber tidak dianggap otomatis diwariskan dari login PPID.

### Tahap 7 — Embed HTML: upload, versi, preview, sandbox, dan publikasi

**Perubahan yang wajib dikerjakan:**
- Verifikasi upload satu file HTML maksimal 5 MB, validasi ekstensi/MIME/isi/struktur, dan penolakan arsip atau file server-side.
- Pastikan file disimpan di luar `public/`; database hanya menyimpan metadata sesuai Master.
- Pastikan versi aktif lama tetap tersedia sampai versi baru berhasil divalidasi dan diaktifkan.
- Pastikan preview Operator menggunakan jalur penyajian yang sama amannya dengan publikasi.
- Periksa controller penyaji file, pemetaan ID Objek aktif, checksum, header, CSP, iframe sandbox, dan allowlist CDN.
- Pastikan tidak ada akses parent, form submission, popup, top navigation, API/connect-src, atau resource arbitrer.
- Pastikan backup/restore mencakup file Embed HTML dan verifikasi checksum.
- Jangan mengonversi Embed Internal lain; migrasi hanya mengikuti tiga instance yang secara eksplisit ditentukan §6.8.

**Kriteria keluar:**
- Tes upload, versi, aktivasi, rollback, otorisasi, checksum, CSP, sandbox, dan file hilang lulus.
- Preview dan render publik aman serta tidak mengekspos direktori penyimpanan.
- Backup/restore file dan metadata terbukti cocok.

### Tahap 8 — Button CTA dan konsistensi pemakaian ulang

**Perubahan yang wajib dikerjakan:**
- Periksa validasi tujuan internal/HTTPS dan penolakan skema berbahaya.
- Pastikan gaya, tab baru, teks aksesibilitas, dan renderer bersama konsisten pada preview serta publik.
- Periksa dampak perubahan instance reusable terhadap semua halaman pemakai dan konfirmasi sebelum menyimpan perubahan.
- Pastikan Objek yang masih dipakai tidak dapat dihapus diam-diam.

**Kriteria keluar:**
- Tes URL berbahaya, link internal/eksternal, target blank, aksesibilitas, preview, dan renderer lulus.
- Perubahan instance reusable memperlihatkan dampak ke halaman pemakai.
- Penghapusan mengikuti perlindungan relasi yang ditetapkan Master.

### Tahap 9 — Acceptance lintas Objek dan penutupan

**Perubahan/tes yang wajib dikerjakan:**
- Jalankan matriks alur Admin/Operator untuk delapan jenis Objek.
- Uji penempatan Objek ke halaman, perubahan urutan, pelepasan blok, pemakaian ulang, dan dampak perubahan instance.
- Uji halaman preview dan publik untuk desktop, tablet, dan mobile.
- Uji akses tanpa izin, CSRF, validasi server, XSS/URL, integritas referensi, dan perilaku saat sumber integrasi gagal.
- Jalankan seluruh suite PHPUnit dan CI pada MySQL 5.7 serta MariaDB 10.4.
- Perbaiki bug yang ditemukan; jangan menutup tahap dengan hanya memindahkan temuan ke daftar audit.
- Perbarui catatan inventaris dengan status faktual dan tautan commit.

**Kriteria keluar akhir:**
- Seluruh delapan Objek lulus siklus penggunaan sesuai jenisnya.
- Tidak ada blocker kritis/tinggi yang belum ditangani.
- Tes lokal dan CI lulus.
- Catatan penutupan mencantumkan commit, tes, dan keterbatasan yang benar-benar tersisa.

## Urutan kerja yang tidak boleh diubah

`Tahap 1 → Tahap 2 Datatable → Tahap 3 Kalender → Tahap 4 Grafik/Statistik → Tahap 5 Album Foto → Tahap 6 Embed Internal → Tahap 7 Embed HTML → Tahap 8 Button CTA → Tahap 9 Acceptance`

Tahap 2 adalah pekerjaan fungsional pertama setelah kontrak dan navigasi diselaraskan. Rich Text V2, SAPA dashboard, Landing Page, dan modul lain berada di luar ruang lingkup dokumen ini.

## Definisi selesai

Tahap hanya berstatus **SELESAI** jika:
- perubahan kode benar-benar ada di `main`;
- tes relevan ditambahkan/diperbarui dan dijalankan;
- alur browser yang menjadi tujuan tahap telah diperiksa;
- tidak merusak data/relasi lama;
- commit SHA dicatat.

Status selain itu harus ditulis sebagai **BELUM SELESAI** atau **TERBLOKIR** beserta hambatan spesifik. Audit, rencana, atau laporan tidak dihitung sebagai implementasi.
