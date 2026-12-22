# Catatan Progres CMS LT

## 2026-12-22 — Penyesuaian baseline PHP 8.2 dan cPanel

### Keputusan/konteks dari pemilik
- Pengembangan lokal memakai XAMPP 3.3.0.
- Runtime lokal PHP 8.2; CMS LT harus kompatibel dengan PHP 8.2.
- Hosting menggunakan cPanel dan pengelolaannya ditangani user sendiri.
- Pemilihan provider, paket hosting, kapasitas, domain, dan pengaturan server bukan blocker rancangan CMS LT.

### Perubahan dokumen
- Technology Decisions: PHP 8.2 sebagai minimum kompatibilitas; cPanel Apache/LiteSpeed sebagai deployment target.
- Technical Standards: aturan PHP 8.2, struktur public directory, deployment tanpa kewajiban SSH/cron/Node runtime.
- Dependency Register: runtime PHP diperbarui menjadi 8.2 minimum.
- System Architecture dan System Context: boundary deployment diperbarui ke cPanel.
- Master, README, roadmap, dan Changelog diselaraskan.

### Batas
Tidak ada source aplikasi, package, database, atau runtime CMS LT yang dibuat/diubah. Tidak ada tes runtime yang dapat dijalankan karena aplikasi CMS LT belum tersedia.

---

# Catatan Progres CMS LT

## 2026-12-22 — Koreksi dan penyelesaian rancangan Tahap 3

### Target
Menyelesaikan delapan keluaran Tahap 3 dengan keputusan baseline konkret, bukan membiarkan pilihan teknologi yang dapat direkomendasikan tetap berupa daftar TBD.

### Pekerjaan aktual
1. Membuka ulang Master Dokumen Utama CMS LT, Product Overview, Reference Inventory, Catatan_siANJING.md, dan Catatan_siANJING_ke-2.md. Memastikan CMS LT tetap proyek terpisah; catatan PPID digunakan sebagai bukti dan bahan evaluasi, bukan menyalin schema PPID.
2. Menetapkan rekomendasi baseline awal untuk CMS LT: CodeIgniter 4.7.7, MySQL 8.4 LTS/InnoDB/utf8mb4, Vite 8.x, server-side rendering, local persistent media storage melalui adapter. Catatan baseline tersebut kemudian disesuaikan dengan keputusan pemilik: PHP 8.2 lokal dan deployment cPanel.
3. Memperbarui Technology Decisions dengan alasan pemilihan, alternatif yang tidak dijadikan baseline, sumber resmi, dan batas keputusan yang tetap membutuhkan informasi pemilik.
4. Memperbarui Architecture Decisions dengan 16 ADR, termasuk modular monolith, satu backend, Object Registry, adapter, transaksi/audit atomik, preview terproteksi, SSR, storage abstraction, lifecycle, dan single-role V1.
5. Memperbarui Dependency Register dengan versi baseline yang berhasil diperiksa, lisensi/ketentuan, 14 mapping Objek, dan license gate CKEditor 5.
6. Memperbarui Technical Standards, System Context, System Architecture, Module & Component, serta ERD dengan model tabel fisik V1, PK/FK, constraint, dan index.
7. Memperbarui README, roadmap, dan Changelog agar status dokumen konsisten.

### File yang diperbarui
- specifications/08-DEPENDENCY-REGISTER.md
- specifications/09-TECHNICAL-STANDARDS.md
- decisions/ARCHITECTURE-DECISIONS.md
- decisions/TECHNOLOGY-DECISIONS.md
- diagrams/01-SYSTEM-CONTEXT.md
- diagrams/02-SYSTEM-ARCHITECTURE.md
- diagrams/03-MODULE-COMPONENT.md
- diagrams/04-ENTITY-RELATIONSHIP.md
- README.md
- tahapan.md
- CHANGELOG.md
- Master_Dokumen_Utama.md
- Catatan_Progres.md

### Verifikasi dan batas
- Sumber resmi yang diperiksa: CodeIgniter 4.7.7 requirements/release, MySQL 8.4 lifecycle, Vite 8 requirements/releases, Editor.js package metadata, dan CKEditor 5 licensing.
- Tidak ada source aplikasi CMS LT, migration, package manifest, lockfile, database, atau runtime yang dibuat/diubah.
- Tidak menjalankan PoC, PHPUnit, CI, browser test, deployment, atau audit dependency lockfile karena aplikasi CMS LT belum tersedia.
- Versi patch dependency frontend selain Editor.js/CKEditor dicatat sebagai major/minor baseline dan wajib dipin exact saat scaffold. CKEditor 5 tetap license gate sebelum distribusi/produksi.

### Status
Delapan keluaran rancangan Tahap 3 telah direvisi menjadi baseline teknis yang koheren. Rekomendasi stack/arsitektur menunggu persetujuan pemilik; implementasi, tes runtime, dan acceptance belum dilakukan.

---


> Jurnal faktual pekerjaan. Catatan ini bukan daftar rencana dan bukan pengganti keputusan resmi.

## Status terakhir

- **Pembaruan terbaru:** PHP 8.2 untuk lokal dan cPanel untuk deployment; hosting dikelola user sendiri.

- **Tanggal:** 22 Desember 2026
- **Tahap:** Tahap 3 — Perancangan sistem dan arsitektur
- **Status:** **Delapan keluaran rancangan Tahap 3 telah ditulis dan disimpan; masih draft, menunggu review dan keputusan teknologi final.**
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

## 2026-12-22 — Tahap 3 — Perancangan Sistem dan Arsitektur

### Target
Menyusun delapan keluaran rancangan teknis CMS LT berdasarkan keputusan Tahap 2 dan catatan diskusi yang relevan, tanpa mewarisi stack/schema CMS PPID secara otomatis.

### Pekerjaan aktual
1. Membaca Master Dokumen Utama CMS LT, Product Overview, Functional Requirements, Role & Permission Matrix, Data & Content Rules, Acceptance Criteria, Reference Inventory, dan Catatan_siANJING_ke-2.md.
2. Memisahkan keputusan produk yang telah disetujui (single-site, dua role internal, direct publish/delete, Draft/Terbit, Editor.js + CKEditor 5, SortableJS, dan mapping kandidat dependency Objek) dari proposal arsitektur/teknologi.
3. Menyusun Technical Standards untuk domain, API, security, transaksi, editor, media, testing, dan operasi.
4. Menyusun Dependency Register untuk 14 jenis Objek dan dependency lintas fitur. Versi, lisensi, maintenance, compatibility, dan security advisory diberi status perlu verifikasi; tidak ada klaim package terpasang.
5. Menyusun ADR-001–ADR-011 dan TDR-001–TDR-009. Keputusan langsung dari pemilik diberi status Accepted; usulan teknis tetap Proposed/TBD.
6. Menggambar System Context dan System Architecture dengan aktor dan integrasi yang didukung sumber; modular monolith dan server-side rendering ditandai proposal.
7. Menyusun Module & Component dengan ownership domain, kontrak antarmodul, use case, dan batas transaksi.
8. Menyusun ERD konseptual/logis awal; tidak membuat schema fisik dan tidak menyalin ERD/database PPID.
9. Memperbarui README, roadmap, Master index, Changelog, dan jurnal progres.

### Dokumen yang diperbarui
- specifications/08-DEPENDENCY-REGISTER.md
- specifications/09-TECHNICAL-STANDARDS.md
- decisions/ARCHITECTURE-DECISIONS.md
- decisions/TECHNOLOGY-DECISIONS.md
- decisions/CHANGELOG-DECISIONS.md
- diagrams/01-SYSTEM-CONTEXT.md
- diagrams/02-SYSTEM-ARCHITECTURE.md
- diagrams/03-MODULE-COMPONENT.md
- diagrams/04-ENTITY-RELATIONSHIP.md
- README.md, Master_Dokumen_Utama.md, tahapan.md, CHANGELOG.md, Catatan_Progres.md

### Keputusan dan isu terbuka
- Accepted: single-site; Page terpisah dari Navigation; Object Instance reusable terpisah dari placement; Draft/Terbit tanpa approval; arah Editor.js + CKEditor 5; SortableJS; mapping kandidat dependency 14 Objek.
- Proposed: modular monolith; satu backend untuk management/public; registry + JSON config tervalidasi; provider adapter; transaksi kritis; protected preview; storage abstraction.
- Belum diputuskan: framework, database, frontend build tool, storage provider, hosting/web server, tipe ID, detail relasi Navigation, multi-role akun, strategi Media Usage/FK, retensi audit, SEO field, revision/rollback.
- Perlu verifikasi: versi, lisensi, maintenance, compatibility, advisories, dan biaya semua dependency; terutama lisensi CKEditor 5 serta fitur/plugin.
- Tidak ada source aplikasi, database, dependency, atau konfigurasi runtime yang diubah. Tidak ada migration, PoC, PHPUnit, CI, browser test, deployment, atau uji lisensi yang dijalankan.

### Status
Delapan dokumen rancangan Tahap 3 tersedia sebagai draft untuk review. Tahap 3 belum dapat dinyatakan final/accepted sampai proposal arsitektur dan keputusan teknologi yang memerlukan pemilik diselesaikan serta dependency diverifikasi.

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
