# Catatan Progres CMS LT

> Jurnal faktual pekerjaan. Catatan ini bukan daftar rencana dan bukan pengganti keputusan resmi.

## Status terakhir

- **Tanggal:** 22 Desember 2026
- **Tahap:** Tahap 2 — Rekonsiliasi keputusan pemilik
- **Status:** **Empat keputusan utama Tahap 2 telah diterapkan pada spesifikasi terkait; rincian lain tidak diubah.**
- **Repository sementara:** `Al-Faroz/ppid_mtsn4jbg`, folder `docs_2/`.
- **Commit pemulihan struktur:** `d9b1c4cbfae6f38ddf14bbbdfc7e9d890f1d646b`.
- **Hasil:** 34 file asli dipulihkan; inventaris sumber, batas pemakaian, snapshot repository, komponen kode inti, skema SQL, dependency, serta batas verifikasi dicatat di [REFERENCE-INVENTORY.md](references/REFERENCE-INVENTORY.md).
- **Status aplikasi CMS LT:** belum ada implementasi CMS LT yang diklaim.

## 2026-12-22 — Tahap 1 — Pemulihan struktur dan inventarisasi sumber

### Target
Memulihkan struktur 34 file asli dan membuat inventaris sumber yang dapat ditelusuri untuk perumusan CMS LT sebelum implementasi.

### Pekerjaan aktual
1. Memulihkan pohon `docs_2/` dari struktur awal yang tercatat pada commit `7b40de55337af501dbd75ffca53a1715e715d8de`. Pemulihan dilakukan sebagai commit baru, bukan rewrite history.
2. Memverifikasi ulang isi pohon `docs_2/`: 34 file, terdiri dari 6 file root, 12 spesifikasi, 10 diagram, 3 keputusan, 2 dokumen testing, dan 1 inventaris referensi.
3. Membaca `docs/Catatan_siANJING.md` sebagai catatan pembacaan/peta, bukan sebagai kesimpulan. Catatan berisi 2.948 baris dan menyatakan sendiri bahwa pembacaan file per file belum selesai pada saat peta dibuat.
4. Membaca `docs/Catatan_siANJING_ke-2.md` (343 baris), termasuk catatan Editor.js + CKEditor 5, 14 jenis Objek, dependency kandidat, Navigation Manager, Page Manager, SortableJS, dan Object Manager. Isi dicatat sebagai keputusan/diskusi sesuai status yang tertulis dan konteks percakapan; tidak disamakan dengan implementasi yang sudah ada.
5. Menelusuri konteks percakapan proyek yang tersedia. Batas penting yang dipertahankan: CMS LT adalah proyek tersendiri; 34 dokumen bertujuan merumuskan produk sebelum implementasi; repository CMS LT tidak menjadi prasyarat dokumentasi; catatan pembacaan bukan sumber kebenaran implementasi.
6. Membuka langsung file inti pada repository `Al-Faroz/ppid_mtsn4jbg` di snapshot commit `d9b1c4cbfae6f38ddf14bbbdfc7e9d890f1d646b`. Pemeriksaan mencakup routing, filter dan role, controller publik/manager, PageBlockService, PageRendererService, service integrasi, library keamanan/audit, seeder, konfigurasi Composer, skema SQL, konfigurasi PHPUnit, CI workflow, dan test fitur utama.
7. Menginventarisasi seluruh file melalui Git tree, bukan menghitung dari catatan lama. Snapshot repository berisi 417 file/blob dan 97 direktori; 34 file berada di `docs_2/`.
8. Membandingkan catatan ERD lama dengan skema SQL yang saat ini terlacak di repository. Perbedaan dicatat sebagai isu rekonsiliasi, bukan disatukan dengan asumsi.
9. Memperbarui inventaris referensi dan roadmap enam tahap yang telah disepakati.

### File dokumentasi yang diubah
- `docs_2/README.md`
- `docs_2/Catatan_Progres.md`
- `docs_2/tahapan.md`
- `docs_2/CHANGELOG.md`
- `docs_2/references/REFERENCE-INVENTORY.md`

### Fakta hasil pemeriksaan langsung
- `composer.json` mensyaratkan PHP `^8.2`, CodeIgniter Framework `^4.7`, Shield `^1.5`, Settings `^2.1`, dan HTMLPurifier `^4.19`. `composer.lock` mengunci antara lain CI4 4.7.7, Shield 1.5.0, Settings 2.4.0, HTMLPurifier 4.19.1, dan PHPUnit 10.5.67.
- Kode `ObjekController` dan `PageBlockService` mengenali delapan jenis Objek aktif pada implementasi snapshot, termasuk `embed_html`. Ini berbeda dari keterangan tujuh jenis pada `AGENTS.md` dan berbeda dari daftar 14 jenis dalam catatan diskusi yang merupakan arah pengembangan, bukan bukti implementasi 14 jenis.
- `database/schema.sql` memuat 21 definisi tabel aplikasi dan `database/vendor-shield.sql` memuat 9 definisi tabel autentikasi/settings/migration. Ini adalah struktur SQL yang terlacak di repository, bukan verifikasi database live.
- `app/Database/Migrations/` hanya berisi placeholder `.gitkeep`; struktur SQL berada di file schema dan patch database.
- Git tree memuat 9 patch SQL pada `database/patches/`.
- Workflow CI mendefinisikan matriks MariaDB 10.4 dan MySQL 5.7 dengan database uji `ppid_test`.

### Batas pemeriksaan
- Tidak ada koneksi atau pemeriksaan langsung ke database produksi/live.
- Tidak menjalankan PHPUnit, CI, lint, browser acceptance, sinkronisasi eksternal, atau deployment pada tahap ini.
- Tidak mengubah source aplikasi, schema, database, data, konfigurasi runtime, atau dependency.
- Tidak semua 417 file dibaca baris demi baris. Tahap ini menginventarisasi keseluruhan tree dan memeriksa langsung file inti yang menjadi jalur arsitektur/data; file spesifik akan dibuka lagi ketika requirement atau rancangan yang memerlukannya disusun.
- `docs/MASTER-CMS.md` v3.7 dan `AGENTS.md` adalah dokumen proyek PPID. Keduanya bukan Master normatif CMS LT.

### Hasil
Sumber utama dan batas penggunaannya telah dicatat dalam Reference Inventory. Struktur 34 file asli telah kembali tersedia. Tahap 1 selesai untuk tujuan inventaris sumber; belum ada klaim bahwa seluruh spesifikasi CMS LT sudah dirumuskan.

### Sisa pekerjaan / langkah berikutnya
Mulai Tahap 2 — Perumusan Produk dan Kebutuhan, dengan mengolah sumber percakapan dan catatan keputusan, lalu memisahkan kebutuhan yang sudah disepakati dari analisis/proposal dan isu terbuka. Jangan meminta repository CMS LT sebagai prasyarat.

## 2026-12-22 — Rekonsiliasi keputusan pemilik Tahap 2

### Keputusan yang diterima
1. Cakupan website: single-site (satu website).
2. Pembagian role internal: Administrator Sistem dan Pengelola Konten.
3. Pengelola Konten dapat menerbitkan dan menghapus konten secara langsung.
4. Workflow publikasi sederhana: Draft dan Terbit, tanpa approval berjenjang.

### Dokumen yang diperbarui
- specifications/01-PRODUCT-OVERVIEW.md
- specifications/02-FUNCTIONAL-REQUIREMENTS.md
- specifications/07-ROLE-PERMISSION-MATRIX.md
- specifications/10-DATA-AND-CONTENT-RULES.md
- specifications/12-ACCEPTANCE-CRITERIA.md
- README.md, tahapan.md, CHANGELOG.md, dan Catatan_Progres.md

### Batas perubahan
Tidak mengubah keputusan lain yang belum disepakati. Detail seperti model teknis RBAC, multi-role per akun, hak audit/integrasi, jadwal publikasi, revisi/rollback, SEO, stack, database, hosting, dan storage tetap TBD. Tidak ada source aplikasi, database, dependency, atau data runtime yang diubah. Tidak ada test aplikasi yang dijalankan.

## Aturan pencatatan

1. Tambahkan entri terbaru di bagian paling atas setelah status terakhir.
2. Catat hanya tindakan yang benar-benar dilakukan.
3. Cantumkan path file yang berubah.
4. Pisahkan hasil pemeriksaan dari dugaan.
5. Jangan menandai pekerjaan selesai jika masih menunggu verifikasi atau acceptance.
6. Jangan menghapus riwayat; koreksi dilakukan melalui entri baru.


## 2026-12-22 — Tahap 2 — Perumusan Produk dan Kebutuhan

### Target
Menyusun baseline definisi produk dan kebutuhan CMS LT berdasarkan keputusan eksplisit dalam catatan diskusi, konteks proyek, dan aturan Master Dokumen Utama. Seluruh usulan yang belum disetujui tetap diberi status draft/usulan.

### Pekerjaan aktual
1. Membaca ulang dokumen Master dan lima spesifikasi sasaran sebelum perubahan.
2. Menelusuri Catatan_siANJING_ke-2.md, khususnya keputusan Editor.js + CKEditor 5, 14 jenis Objek, pemisahan Navigation Manager dan Page Manager, pola drag-and-drop, serta Object Library/Object Manager.
3. Menyusun Product Overview dengan batas produk, aktor, kapabilitas, katalog Objek, prinsip, dan isu terbuka.
4. Menyusun Functional Requirements dengan ID stabil, prioritas, dan pemisahan requirement inti dari hal yang belum diputuskan.
5. Menyusun Data & Content Rules pada tingkat konseptual tanpa mengklaim ERD/schema fisik final.
6. Menyusun Role & Permission Matrix sebagai usulan, karena sumber keputusan belum menetapkan role CMS LT.
7. Menyusun Acceptance Criteria yang tertaut ke FR dan menyatakan semua skenario Not Ready sampai implementasi tersedia.

### Dokumen yang diperbarui
- specifications/01-PRODUCT-OVERVIEW.md
- specifications/02-FUNCTIONAL-REQUIREMENTS.md
- specifications/07-ROLE-PERMISSION-MATRIX.md
- specifications/10-DATA-AND-CONTENT-RULES.md
- specifications/12-ACCEPTANCE-CRITERIA.md
- README.md, tahapan.md, CHANGELOG.md, dan catatan progres.

### Batas dan keputusan terbuka
- Lima spesifikasi adalah baseline draft, bukan persetujuan final pemilik.
- Role Administrator Sistem/Pengelola Konten dan hak publish/delete masih usulan.
- Single-site/multi-site, workflow approval, lifecycle publikasi, SEO CMS LT, stack, hosting, database, volume, target performa, serta granularitas scope akses belum diputuskan.
- Tidak ada source aplikasi, database, atau dependency yang diubah; tidak ada test aplikasi yang dijalankan.

### Status
Keluaran dokumenter Tahap 2 telah disusun dan perlu review/persetujuan pemilik sebelum menjadi baseline normatif.
