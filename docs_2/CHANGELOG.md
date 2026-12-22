# Changelog Dokumentasi CMS LT

## [0.4.0-draft] — 2026-12-22
- Menyusun delapan keluaran Tahap 3: Technical Standards, Dependency Register, Architecture Decisions, Technology Decisions, System Context, System Architecture, Module & Component, dan ERD.
- Mencatat ADR accepted untuk keputusan produk yang telah disetujui; proposal arsitektur/teknologi lain tetap Proposed/TBD.
- Mencatat dependency editor dan 14 jenis Objek sebagai arah/kandidat; versi, lisensi, compatibility, maintenance, dan advisories belum diverifikasi.
- Memperbarui Master index, README, roadmap, dan Catatan Progres.
- Tidak mengubah source aplikasi, database, dependency, atau runtime; tidak menjalankan PoC maupun test aplikasi.

## [0.3.1-draft] — 2026-12-22
- Mencatat keputusan pemilik Tahap 2: cakupan single-site, dua role internal (Administrator Sistem dan Pengelola Konten), hak publish/delete langsung bagi Pengelola Konten, dan workflow Draft/Terbit tanpa approval berjenjang.
- Menyelaraskan lima spesifikasi serta README, Catatan Progres, dan roadmap dengan keputusan tersebut.
- Tidak mengubah isu teknis lain yang belum disepakati; seluruhnya tetap TBD.

## [0.3.0-draft] — 2026-12-22
- Menyusun baseline Tahap 2 pada lima spesifikasi: Product Overview, Functional Requirements, Role & Permission Matrix, Data & Content Rules, dan Acceptance Criteria.
- Menurunkan kebutuhan dari keputusan yang tercatat untuk Editor.js + CKEditor 5, 14 jenis Objek, Navigation Manager, Page Manager, drag-and-drop dengan alternatif aksesibel, serta Object Library/Object Manager.
- Memisahkan keputusan yang telah tercatat dari usulan role, kebijakan publikasi, scope situs, dan constraint teknis yang belum diputuskan.
- Menandai seluruh acceptance sebagai Not Ready sampai implementasi CMS LT tersedia dan diuji.
- Memperbarui README, roadmap, dan Catatan Progres. Draft menunggu review/persetujuan pemilik.


Semua perubahan bermakna pada paket dokumentasi dicatat di sini. Catatan ini tidak menggantikan keputusan resmi.

## [0.2.0-draft] — 2026-12-22
- Memulihkan struktur asli 34 file `docs_2/` dari Git melalui commit baru; riwayat commit sebelumnya tidak ditulis ulang.
- Menyelesaikan inventaris sumber Tahap 1 pada `references/REFERENCE-INVENTORY.md`.
- Memperjelas bahwa `Catatan_siANJING.md` adalah catatan pembacaan/peta, bukan kesimpulan atau sumber kebenaran implementasi.
- Menambahkan aturan verifikasi langsung terhadap file repository CMS lama sebelum menyatakan kondisi implementasi.
- Mencatat snapshot repository PPID, struktur kode, skema SQL, dependency terkunci, test/CI, serta perbedaan antara catatan lama dan snapshot terkini.
- Memperbarui roadmap menjadi enam tahap sesuai urutan kerja yang disepakati.
- Menandai Tahap 1 selesai untuk keluaran inventaris sumber; belum mengklaim audit seluruh file atau verifikasi database live.

## [0.1.0-draft] — 2026-12-22
- Membuat kerangka dokumentasi CMS LT di folder sementara `docs_2/`.
- Menambahkan Master Dokumen Utama, Catatan Progres, tahapan, 12 spesifikasi, 10 dokumen diagram, 3 dokumen keputusan, 2 dokumen testing, inventaris referensi, dan glosarium.
- Menetapkan bahwa dokumen PPID tidak otomatis menjadi requirement CMS LT.
- Menandai requirement produk, stack, layout final, dependency, role, dan model data sebagai hal yang masih perlu ditentukan.
- Menambahkan rencana pemindahan dokumentasi ke repository CMS LT dan penghapusan salinan sementara dari repository PPID setelah verifikasi.
