# Tahapan Pengerjaan Dokumentasi CMS LT

> Roadmap enam tahap ini mengikuti urutan kerja yang disepakati dalam percakapan proyek. Fokus paket ini adalah merumuskan CMS LT sebelum implementasi; repository implementasi CMS LT bukan prasyarat.

## Aturan pelaksanaan

- Kerjakan bertahap dan hasilkan perubahan dokumen nyata pada setiap tahap.
- Jangan mengganti pekerjaan dengan audit atau penjelasan tanpa keluaran.
- Jangan mengisi dokumen dengan placeholder untuk mengejar jumlah file.
- Jangan menyatakan fakta tanpa sumber yang dapat ditelusuri.
- Bedakan fakta terverifikasi, keputusan disetujui, requirement, analisis, usulan, dan isu terbuka.
- Jangan mengubah keputusan pengguna tanpa persetujuan.
- File yang belum memiliki dasar tidak boleh diisi dengan asumsi seolah-olah final.
- Setelah setiap tahap, perbarui Catatan Progres, Changelog, dan status dokumen yang terdampak.

## Ringkasan enam tahap

| Tahap | Fokus | Keluaran utama | Status |
|---|---|---|---|
| 1 | Pemulihan struktur dan pengumpulan sumber | Struktur 34 file pulih; sumber dan batas pemakaian terinventarisasi serta dapat ditelusuri | **Selesai** |
| 2 | Perumusan produk dan kebutuhan | Product Overview, Functional Requirements, Data & Content Rules, Role & Permission Matrix, Acceptance Criteria | Keputusan utama pemilik direkonsiliasi; rincian lain TBD |
| 3 | Perancangan sistem dan arsitektur | Technical Standards, Dependency Register, Architecture Decisions, Technology Decisions, System Context, System Architecture, Module & Component, ERD | Draft rancangan tersedia; menunggu review dan keputusan teknologi final |
| 4 | Perancangan UI/UX dan alur kerja | IA, layar, layout, design system, workflow, state lifecycle, sequence/activity diagram | Belum dimulai |
| 5 | Infrastruktur, keamanan, dan pengujian | Deployment, security/access control, strategi tes, test case, acceptance | Belum dimulai |
| 6 | Integrasi dan finalisasi dokumentasi | Rekonsiliasi seluruh 34 file, traceability, konsistensi diagram, keputusan, dan kesiapan pedoman implementasi | Belum dimulai |

---

## Tahap 1 — Pemulihan struktur dan pengumpulan sumber

**Status: Selesai untuk keluaran inventaris sumber.**

- [x] Pulihkan struktur asli 34 file dari Git tanpa rewrite history.
- [x] Baca `Catatan_siANJING.md` dengan perlakuan sebagai catatan pembacaan, bukan kesimpulan.
- [x] Baca `Catatan_siANJING_ke-2.md` dan catat keputusan/diskusi sesuai konteks.
- [x] Telusuri konteks percakapan proyek yang tersedia.
- [x] Buka langsung file inti pada repository CMS lama untuk memeriksa implementasi aktual.
- [x] Inventarisasi kode, konfigurasi, skema/patch database, dependency, test, CI, dan aset.
- [x] Catat perbedaan antara catatan lama dan snapshot repository saat ini.
- [x] Buat Reference Inventory yang berisi lokasi sumber, snapshot, cakupan, status, dan batas pemakaian.

**Batas hasil:** ini bukan audit menyeluruh seluruh file dan bukan verifikasi database live. File tertentu tetap harus diperiksa langsung ketika digunakan untuk merumuskan requirement atau rancangan.

## Tahap 2 — Perumusan produk dan kebutuhan

**Status: Keputusan utama pemilik diterima dan direkonsiliasi; rincian teknis lain tetap TBD.**

- [ ] Rumuskan tujuan, masalah yang diselesaikan, nilai produk, dan batas CMS LT.
- [ ] Identifikasi aktor/pengguna dari percakapan dan sumber yang benar-benar relevan.
- [ ] Inventarisasi kapabilitas dan modul yang dibutuhkan.
- [ ] Susun ruang lingkup termasuk dan tidak termasuk.
- [ ] Susun Functional Requirements dengan ID stabil, aktor, prasyarat, alur, aturan, pengecualian, dan acceptance.
- [ ] Susun kebutuhan nonfungsional dan constraint dengan dasar yang jelas.
- [ ] Tandai prioritas serta hal yang membutuhkan keputusan pemilik.
- [ ] Hubungkan setiap requirement ke sumbernya.
- [ ] Review konflik, duplikasi, dan gap tanpa mengarang jawaban.

**Dokumen utama:** `specifications/01-PRODUCT-OVERVIEW.md`, `specifications/02-FUNCTIONAL-REQUIREMENTS.md`, serta bagian terkait pada dokumen spesifikasi lain.

**Gerbang selesai:** tujuan, ruang lingkup, aktor, requirement, prioritas, dan constraint dapat ditelusuri serta siap ditinjau pemilik.

## Tahap 3 — Perancangan sistem dan arsitektur

**Status: Draft rancangan tersedia; menunggu review pemilik dan penyelesaian keputusan teknologi.**

- [x] Technical Standards: prinsip domain, API, keamanan, transaksi, frontend, testing, dan operasi.
- [x] Dependency Register: kandidat dependency 14 jenis Objek, editor, dan tool pendukung; versi/lisensi/compatibility belum diverifikasi.
- [x] Architecture Decisions: ADR accepted untuk keputusan produk yang sudah disetujui; ADR teknis lain berstatus Proposed.
- [x] Technology Decisions: arah editor/dependency dicatat; framework, database, frontend build, storage, hosting masih Proposed/TBD.
- [x] System Context: aktor, Google Drive, YouTube, trust boundary, dan aliran data.
- [x] System Architecture: modular monolith sebagai proposal, layer, aliran data, transaksi, preview, rendering.
- [x] Module & Component: ownership, tanggung jawab, dependency, use case, dan transaction owner.
- [x] ERD: model konseptual/logis awal, entitas, cardinality, constraint, dan isu terbuka.
- [ ] Review pemilik atas proposal modular monolith, batas public/management, dan model registry/config/item Objek.
- [ ] Putuskan framework, database, build tool, storage, hosting setelah verifikasi dan PoC.

**Dokumen utama:** specifications/08-DEPENDENCY-REGISTER.md, specifications/09-TECHNICAL-STANDARDS.md, decisions/ARCHITECTURE-DECISIONS.md, decisions/TECHNOLOGY-DECISIONS.md, diagrams/01–04.

**Gerbang selesai:** rancangan konsisten dengan requirement; proposal dan keputusan disetujui dibedakan; teknologi final memiliki bukti lisensi, dukungan, compatibility, dan PoC.

## Tahap 4 — Perancangan UI/UX dan alur kerja

**Status: Belum dimulai.**

- [ ] Susun Information Architecture dan navigasi.
- [ ] Petakan layar berdasarkan aktor dan tugas.
- [ ] Rancang workflow end-to-end beserta kondisi normal, alternatif, error, dan pembatalan.
- [ ] Rancang layout, komponen, state UI, dan responsivitas.
- [ ] Tetapkan design token hanya setelah arah visual memiliki dasar/persetujuan.
- [ ] Rancang state lifecycle untuk entitas yang memang memilikinya.
- [ ] Buat activity, sequence, dan diagram informasi yang sesuai dengan alur nyata.
- [ ] Pastikan aksesibilitas keyboard dan alternatif drag-and-drop bila digunakan.

**Dokumen utama:** spesifikasi UI/UX, layout, design system, workflow, responsive, Diagram 05–08.

**Gerbang selesai:** layar dan alur kerja utama dapat ditinjau, ditelusuri ke requirement, dan status persetujuannya jelas.

## Tahap 5 — Infrastruktur, keamanan, dan pengujian

**Status: Belum dimulai.**

- [ ] Inventarisasi constraint hosting, runtime, jaringan, storage, dan deployment yang tersedia.
- [ ] Rancang autentikasi, otorisasi, audit, perlindungan data, dan pengelolaan secret.
- [ ] Evaluasi teknologi/dependency berdasarkan kebutuhan, versi, lisensi, maintenance, dan kompatibilitas.
- [ ] Rancang backup, restore, logging, monitoring, dan pemulihan.
- [ ] Susun strategi test dan test case yang diturunkan dari requirement.
- [ ] Definisikan acceptance criteria dan bukti yang dibutuhkan.
- [ ] Tandai hal yang memerlukan data/izin pemilik.

**Dokumen utama:** Dependency Register, Technical Standards, Role & Permission Matrix, Acceptance Criteria, Deployment/Security Diagram, Testing.

**Gerbang selesai:** rancangan operasional, keamanan, dan pengujian dapat ditelusuri dan siap menjadi dasar implementasi.

## Tahap 6 — Integrasi dan finalisasi dokumentasi

**Status: Belum dimulai.**

- [ ] Lengkapi Master Dokumen Utama sebagai indeks dan kontrak dokumentasi.
- [ ] Pastikan 12 spesifikasi, 10 diagram, 3 keputusan, dan 2 dokumen testing saling konsisten.
- [ ] Lengkapi glosarium, changelog, tahapan, dan Reference Inventory.
- [ ] Lakukan pemeriksaan silang requirement → modul → data → workflow → UI → keamanan → test.
- [ ] Periksa semua tautan, ID requirement, istilah, status keputusan, dan referensi sumber.
- [ ] Pastikan tidak ada placeholder yang disamarkan sebagai isi final.
- [ ] Tandai secara eksplisit keputusan yang masih menunggu persetujuan.
- [ ] Siapkan paket dokumentasi untuk ditinjau sebagai pedoman pembangunan CMS LT.

**Gerbang selesai:** seluruh 34 file memiliki fungsi dan isi yang sesuai, konsisten, dapat ditelusuri, dan cukup matang untuk menjadi pedoman implementasi.

## Catatan pemindahan repository

Dokumentasi saat ini berada sementara di `Al-Faroz/ppid_mtsn4jbg/docs_2/`. Pemindahan ke repository CMS LT dan penghapusan salinan sementara hanya dilakukan setelah repository tujuan ditentukan serta hasil pemindahan diverifikasi. Hal ini tidak menghambat penyusunan dokumentasi.


## Tahap 2 — Perumusan produk dan kebutuhan

**Status: Keputusan utama pemilik diterima dan direkonsiliasi; rincian teknis yang belum disepakati tetap TBD.**

- [x] Product Overview: tujuan, aktor, kapabilitas inti, scope dan di luar scope.
- [x] Functional Requirements: ID stabil, prioritas, requirement fungsional dan nonfungsional awal.
- [x] Data & Content Rules: entitas konseptual, Page/Navigation/Block/Object, reuse, validasi, keamanan, privasi, dan isu terbuka.
- [x] Role & Permission Matrix: role usulan, permission, scope, skenario keamanan, keputusan yang memerlukan pemilik.
- [x] Acceptance Criteria: skenario Given/When/Then yang tertaut ke FR dan kriteria nonfungsional.
- [x] Traceability sumber dan status keputusan.
- [x] Catat keputusan pemilik: single-site, dua role internal, publish/delete langsung oleh Pengelola Konten, workflow Draft/Terbit.
- [x] Rekonsiliasi keputusan tersebut ke lima spesifikasi dan catatan pendukung.
- [ ] Tetapkan rincian teknis yang memang masih TBD pada tahap desain berikutnya.

**Gerbang selesai:** lima dokumen diterima pemilik; keputusan terbuka ditutup atau secara eksplisit disetujui sebagai TBD; Master dan catatan progres diperbarui.
