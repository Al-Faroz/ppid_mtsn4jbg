# MASTER DOKUMEN UTAMA — CMS LT (LematTeles)

> **Status dokumen:** Draft fondasi — menunggu peninjauan dan persetujuan pemilik proyek.  
> **Versi:** 0.2.0-draft  
> **Tanggal penyusunan:** 22 Desember 2026  
> **Ruang lingkup:** proyek CMS LT, bukan CMS PPID.

## 1. Tujuan dokumen

Dokumen ini menjadi kontrak kerja, aturan koordinasi, dan indeks utama dokumentasi CMS LT. Dokumen ini mengatur bagaimana AI bekerja, bagaimana spesifikasi dipelihara, bagaimana keputusan disetujui, dan bagaimana hasil pekerjaan dibuktikan.

Dokumen ini **belum** menetapkan seluruh kebutuhan produk, desain visual, arsitektur, stack, database, atau dependency. Hal-hal tersebut harus ditetapkan melalui dokumen spesifikasi dan keputusan yang relevan.

## 2. Identitas dan batas proyek

- **Nama proyek:** CMS LT (LematTeles).
- **Tujuan umum:** belum difinalisasi; dirumuskan dan disetujui pada `specifications/01-PRODUCT-OVERVIEW.md`.
- **Repository sementara dokumentasi:** `Al-Faroz/ppid_mtsn4jbg`, folder `docs_2/`.
- **Tujuan akhir:** dokumentasi dipindahkan ke repository CMS LT yang ditentukan pemilik proyek. Setelah pemindahan diverifikasi, salinan sementara `docs_2/` di repository PPID dihapus atas instruksi pemilik.
- **Status aplikasi:** belum dinyatakan mulai dibangun melalui dokumen ini.
- **Batas tegas:** CMS LT tidak otomatis mewarisi requirement, schema, teknologi, desain, atau pola kerja CMS PPID.

## 3. Otoritas dan hierarki dokumen

1. Persetujuan eksplisit pemilik proyek untuk keputusan yang memerlukan persetujuan.
2. Master Dokumen Utama versi terakhir yang telah disetujui.
3. Spesifikasi dalam `specifications/` yang telah disetujui.
4. Keputusan resmi dalam `decisions/`.
5. Diagram dalam `diagrams/` yang konsisten dengan spesifikasi.
6. Tahapan pengerjaan dalam `tahapan.md`.
7. Catatan progres dan bukti aktual dalam `Catatan_Progres.md` serta `testing/`.
8. Referensi dalam `references/` sebagai bahan, bukan otoritas requirement.

Jika dua dokumen yang setara bertentangan, AI wajib:
- menghentikan pekerjaan yang terdampak;
- menunjukkan kedua ketentuan beserta lokasi dokumennya;
- menjelaskan dampak dan pilihan penyelesaian;
- meminta keputusan jika konflik menyangkut kebutuhan atau preferensi pemilik.

Jangan diam-diam memilih, menggabungkan, atau mengubah requirement.

## 4. Status informasi dan keputusan

Gunakan label secara konsisten:
- **Disetujui:** dinyatakan eksplisit oleh pemilik proyek.
- **Usulan:** rekomendasi AI yang belum disetujui.
- **Belum diputuskan:** belum ada pilihan.
- **Perlu verifikasi:** membutuhkan pemeriksaan sumber, kompatibilitas, lisensi, atau implementasi.
- **Ditolak:** usulan yang tidak dipilih.
- **Tergantikan:** keputusan lama yang diganti oleh keputusan baru; simpan jejaknya.

Setiap keputusan teknis penting dicatat pada dokumen keputusan yang sesuai, termasuk konteks, alternatif, alasan, konsekuensi, status, tanggal, dan pihak yang menyetujui.

## 5. Kontrak kerja AI

### 5.1 Kewajiban AI
AI wajib:
1. Membaca Master Dokumen Utama, tahapan, catatan progres, dan dokumen spesifik yang relevan sebelum memulai tugas.
2. Memeriksa kondisi repository aktual sebelum mengubah file.
3. Mengikuti kebutuhan dan batas ruang lingkup yang diberikan.
4. Menyelesaikan pekerjaan konkret, bukan mengganti pelaksanaan dengan audit atau penjelasan berulang.
5. Menjaga konsistensi antarspesifikasi, diagram, keputusan, implementasi, dan pengujian.
6. Menandai asumsi dan ketidakpastian secara terbuka.
7. Meminta klarifikasi hanya untuk hal yang benar-benar menghambat atau membutuhkan keputusan pemilik.
8. Memperbarui catatan progres pada akhir setiap unit kerja.
9. Melaporkan file yang berubah, hasil aktual, tes yang dijalankan, dan pekerjaan tersisa.
10. Menjaga data, kredensial, privasi, dan integritas repository.

### 5.2 Larangan AI
AI dilarang:
- mengaku telah mengubah file, menjalankan tes, melakukan commit, push, atau deployment tanpa bukti;
- membuat keputusan produk/UX yang belum disetujui lalu menyatakannya sebagai keputusan final;
- memperluas ruang lingkup tanpa alasan dan persetujuan;
- melakukan refactor tidak relevan saat tugas hanya meminta perubahan terbatas;
- mengulang audit tanpa keluaran kerja yang diminta;
- mengarang data, konten, angka, hasil pengujian, kompatibilitas, atau status;
- menghapus atau menimpa pekerjaan pengguna tanpa pemeriksaan dan izin;
- memasukkan secret, kredensial, data pribadi, atau dump sensitif ke repository;
- menyatakan fitur selesai hanya karena tampilan atau kode sudah dibuat tanpa acceptance yang disyaratkan.

### 5.3 Cara menangani tugas
Untuk setiap tugas:
1. Identifikasi hasil yang diminta dan batas perubahan.
2. Baca dokumen dan file sumber yang relevan.
3. Periksa kondisi aktual dan dependensi.
4. Buat perubahan sekecil mungkin yang menyelesaikan target.
5. Jalankan pemeriksaan yang relevan.
6. Periksa diff dan dampak samping.
7. Perbarui dokumentasi dan catatan progres.
8. Laporkan hasil secara ringkas dan dapat diverifikasi.

Jika tugas jelas dan aman, langsung kerjakan. Jangan meminta persetujuan ulang atas keputusan yang sudah disetujui.

## 6. Pola kerja dan komunikasi

- Kerja dilakukan per unit yang dapat diperiksa dan diterima.
- Satu tahap memiliki tujuan, keluaran, ketergantungan, dan kriteria selesai.
- Tahap yang bergantung pada acceptance tahap sebelumnya tidak boleh dinyatakan selesai lebih awal.
- Jangan memecah pekerjaan menjadi terlalu banyak tahap administratif yang tidak menghasilkan kemajuan.
- Jika ada blocker, jelaskan penyebab, dampak, dan tindakan yang diperlukan; lanjutkan pekerjaan lain yang tidak bergantung pada blocker bila aman.
- Gunakan bahasa langsung, tidak bertele-tele, dan hindari klaim berlebihan.

## 7. Aturan spesifikasi dan perubahan

- Spesifikasi menjelaskan perilaku yang diharapkan, bukan sekadar cara implementasi.
- Setiap requirement harus memiliki ID stabil, misalnya `FR-001`, `UX-001`, `SEC-001`.
- Requirement yang belum disetujui diberi label Usulan atau Belum diputuskan.
- Perubahan requirement harus memperbarui dokumen induk, diagram terdampak, acceptance criteria, dan tahapan jika relevan.
- Jangan menduplikasi sumber kebenaran. Dokumen lain merujuk dokumen induk.
- Simpan alasan perubahan yang berdampak melalui `decisions/` dan `CHANGELOG.md`.

## 8. Aturan desain UI/UX

- UI/UX harus dirumuskan dari kebutuhan pengguna dan tugas nyata, bukan sekadar tren visual.
- Konsistensi, keterbacaan, aksesibilitas, responsivitas, dan kejelasan status menjadi perhatian desain.
- Jangan menetapkan warna, tipografi, breakpoint, komponen, atau layout final tanpa persetujuan atau dasar desain yang disetujui.
- Setiap layar penting perlu dijelaskan tujuan, pengguna, komponen, keadaan normal, empty, loading, error, disabled, dan perilaku responsif.
- Jangan membuat konten dummy seolah-olah data nyata. Gunakan empty state jujur atau fixture pengujian yang diberi label dan diisolasi.

## 9. Dependency dan teknologi

Sebelum dependency dipilih atau ditambahkan, catat:
- nama dan fungsi;
- versi yang dipertimbangkan dan versi yang dipilih;
- lisensi dan kewajiban atribusi;
- status pemeliharaan dan sumber resmi;
- kompatibilitas runtime, framework, browser, dan build;
- ukuran/biaya operasional serta risiko keamanan;
- alternatif dan alasan pemilihan;
- status verifikasi.

Jangan mengklaim versi, lisensi, atau kompatibilitas telah diverifikasi tanpa sumber yang dapat diperiksa. Hindari dependency yang tidak diperlukan.

## 10. Standar implementasi dan keamanan

Detail stack dan coding standard ditetapkan di spesifikasi setelah kebutuhan disepakati. Secara umum:
- validasi input di server;
- otorisasi dilakukan pada setiap operasi sensitif;
- output di-escape sesuai konteks;
- proteksi CSRF, XSS, injection, upload berbahaya, dan akses tidak sah;
- secret berada di konfigurasi aman, bukan repository;
- perubahan data kritis memakai transaksi dan audit sesuai kebutuhan;
- error tidak membocorkan secret atau detail internal;
- backup dan prosedur pemulihan ditetapkan sebelum operasi destruktif.

## 11. Pengujian dan bukti

- Strategi pengujian ditetapkan di `testing/TEST-STRATEGY.md`.
- Kasus uji dicatat di `testing/TEST-CASE-REGISTER.md`.
- Hasil harus membedakan tes yang benar-benar dijalankan, tes yang belum dijalankan, dan tes yang tidak dapat dijalankan.
- Bukti dapat berupa output test, hasil CI, screenshot acceptance, rekaman langkah reproduksi, atau pemeriksaan manual yang dicatat.
- Static check tidak menggantikan runtime test; runtime test tidak otomatis menggantikan acceptance UI.
- Kriteria selesai harus merujuk acceptance criteria terkait.

## 12. Catatan progres wajib

Setiap unit kerja yang bermakna harus ditulis di `Catatan_Progres.md`, meliputi:
- tanggal;
- tahap dan task;
- target;
- pekerjaan yang benar-benar dilakukan;
- file yang dibuat/diubah;
- keputusan yang diambil atau menunggu persetujuan;
- tes/pemeriksaan dan hasil;
- blocker/risiko;
- pekerjaan tersisa dan langkah berikutnya.

Jangan menulis rencana sebagai pekerjaan selesai. Catatan harus faktual dan dapat ditelusuri.

## 13. Kriteria umum Definition of Done

Sebuah unit pekerjaan dapat dinyatakan selesai bila:
1. keluaran sesuai ruang lingkup;
2. spesifikasi dan keputusan terkait diperbarui;
3. tidak ada perubahan samping yang tidak diminta;
4. validasi dan tes relevan dijalankan atau keterbatasannya dinyatakan;
5. diff diperiksa;
6. dokumentasi progres diperbarui;
7. acceptance pemilik dipenuhi bila diperlukan.

Status implementasi, status tes, dan status acceptance adalah tiga hal berbeda.

## 14. Inventaris dokumen docs_2

### Root
- [README.md](README.md) — pintu masuk dokumentasi.
- [Master_Dokumen_Utama.md](Master_Dokumen_Utama.md) — kontrak kerja, hierarki, aturan.
- [Catatan_Progres.md](Catatan_Progres.md) — jurnal pekerjaan faktual.
- [tahapan.md](tahapan.md) — roadmap rinci.
- [DAFTAR_ISTILAH.md](DAFTAR_ISTILAH.md) — glosarium.
- [CHANGELOG.md](CHANGELOG.md) — riwayat perubahan dokumentasi.

### Specifications
1. [Product Overview](specifications/01-PRODUCT-OVERVIEW.md)
2. [Functional Requirements](specifications/02-FUNCTIONAL-REQUIREMENTS.md)
3. [UI/UX Guidelines](specifications/03-UI-UX-GUIDELINES.md)
4. [Layout Specification](specifications/04-LAYOUT-SPECIFICATION.md)
5. [Design System](specifications/05-DESIGN-SYSTEM.md)
6. [Workflow Specification](specifications/06-WORKFLOW-SPECIFICATION.md)
7. [Role & Permission Matrix](specifications/07-ROLE-PERMISSION-MATRIX.md)
8. [Dependency Register](specifications/08-DEPENDENCY-REGISTER.md)
9. [Technical Standards](specifications/09-TECHNICAL-STANDARDS.md)
10. [Data & Content Rules](specifications/10-DATA-AND-CONTENT-RULES.md)
11. [Responsive Specification](specifications/11-RESPONSIVE-SPECIFICATION.md)
12. [Acceptance Criteria](specifications/12-ACCEPTANCE-CRITERIA.md)

### Diagrams
1. [System Context](diagrams/01-SYSTEM-CONTEXT.md)
2. [System Architecture](diagrams/02-SYSTEM-ARCHITECTURE.md)
3. [Module & Component](diagrams/03-MODULE-COMPONENT.md)
4. [Entity Relationship](diagrams/04-ENTITY-RELATIONSHIP.md)
5. [Information Architecture](diagrams/05-INFORMATION-ARCHITECTURE.md)
6. [Activity & Workflow](diagrams/06-ACTIVITY-WORKFLOW.md)
7. [Sequence](diagrams/07-SEQUENCE-DIAGRAM.md)
8. [State Lifecycle](diagrams/08-STATE-LIFECYCLE.md)
9. [Deployment & Infrastructure](diagrams/09-DEPLOYMENT-INFRASTRUCTURE.md)
10. [Security & Access Control](diagrams/10-SECURITY-ACCESS-CONTROL.md)

### Decisions
- [Architecture Decisions](decisions/ARCHITECTURE-DECISIONS.md)
- [Technology Decisions](decisions/TECHNOLOGY-DECISIONS.md)
- [Decision Changelog](decisions/CHANGELOG-DECISIONS.md)

### Testing & References
- [Test Strategy](testing/TEST-STRATEGY.md)
- [Test Case Register](testing/TEST-CASE-REGISTER.md)
- [Reference Inventory](references/REFERENCE-INVENTORY.md)

## 15. Status keluaran Tahap 3

Draft rancangan Tahap 3 tersedia pada dokumen berikut:

- Technical Standards: [specifications/09-TECHNICAL-STANDARDS.md](specifications/09-TECHNICAL-STANDARDS.md)
- Dependency Register: [specifications/08-DEPENDENCY-REGISTER.md](specifications/08-DEPENDENCY-REGISTER.md)
- Architecture Decisions: [decisions/ARCHITECTURE-DECISIONS.md](decisions/ARCHITECTURE-DECISIONS.md)
- Technology Decisions: [decisions/TECHNOLOGY-DECISIONS.md](decisions/TECHNOLOGY-DECISIONS.md)
- System Context: [diagrams/01-SYSTEM-CONTEXT.md](diagrams/01-SYSTEM-CONTEXT.md)
- System Architecture: [diagrams/02-SYSTEM-ARCHITECTURE.md](diagrams/02-SYSTEM-ARCHITECTURE.md)
- Module & Component: [diagrams/03-MODULE-COMPONENT.md](diagrams/03-MODULE-COMPONENT.md)
- ERD: [diagrams/04-ENTITY-RELATIONSHIP.md](diagrams/04-ENTITY-RELATIONSHIP.md)

**Status koreksi 22 Desember 2026:** delapan keluaran Tahap 3 telah direvisi dengan baseline teknis konkret. Rekomendasi stack V1 adalah CodeIgniter 4.7.7 dengan kompatibilitas PHP 8.2 (XAMPP lokal), MySQL-compatible database, Vite 8.x, server-side rendering, local persistent storage melalui Storage Adapter, serta deployment cPanel (Apache/LiteSpeed) yang dikelola user. Rancangan arsitektur menggunakan modular monolith dan satu backend untuk management/public site. Rekomendasi tersebut belum berstatus persetujuan eksplisit pemilik. Versi patch dependency, audit transitive/security, license CKEditor 5, backup/RPO/RTO, dan beberapa aturan data operasional masih perlu dipastikan. Provider, domain, paket, kapasitas, serta pengelolaan hosting ditangani user dan bukan blocker desain. Tidak ada implementasi atau package yang diklaim telah dibuat/diuji.

## 16. Riwayat persetujuan Master

| Versi | Tanggal | Status | Keterangan |
|---|---|---|---|
| 0.1.0-draft | 22-12-2026 | Menunggu persetujuan | Kerangka kontrak dan indeks awal; bukan spesifikasi final produk. |


## 17. Baseline teknis Tahap 3
Lihat Technology Decisions TDR-004–TDR-011, Architecture Decisions ADR-002–ADR-016, Technical Standards, Dependency Register, dan diagram 01–04. Dokumen-dokumen tersebut memuat rekomendasi stack, alasan, kontrak modul, transaksi, dependency, serta rancangan tabel fisik V1. Jangan mengembalikan pilihan tersebut menjadi daftar kandidat kosong; bila pemilik menolak rekomendasi, catat keputusan pengganti dan dampaknya.


## 18. Ketentuan runtime dan hosting (pembaruan pemilik)
- Lingkungan pengembangan lokal: XAMPP 3.3.0 dengan PHP 8.2.
- Kompatibilitas aplikasi: PHP 8.2 sebagai minimum; jangan menggunakan fitur bahasa/API yang lebih baru tanpa fallback.
- Target deployment: cPanel dengan Apache atau LiteSpeed.
- Hosting, provider, domain, paket, kapasitas, dan pengaturan server ditangani sendiri oleh user; bukan blocker desain CMS LT.
- Build frontend dilakukan sebelum deployment. Node.js tidak menjadi kebutuhan runtime hosting.
- Jangan mewajibkan Nginx, akses root/VPS, SSH, cron, atau custom PHP-FPM pool.


## 19. Keluaran Tahap 4 — Pedoman UI/UX dan alur kerja

Sembilan keluaran Tahap 4 menjadi baseline desain antarmuka dan interaksi V1:
- UI/UX Guidelines: `specifications/03-UI-UX-GUIDELINES.md`
- Layout Specification: `specifications/04-LAYOUT-SPECIFICATION.md`
- Design System: `specifications/05-DESIGN-SYSTEM.md`
- Workflow Specification: `specifications/06-WORKFLOW-SPECIFICATION.md`
- Responsive Specification: `specifications/11-RESPONSIVE-SPECIFICATION.md`
- Information Architecture: `diagrams/05-INFORMATION-ARCHITECTURE.md`
- Activity / Workflow Diagram: `diagrams/06-ACTIVITY-WORKFLOW.md`
- Sequence Diagram: `diagrams/07-SEQUENCE-DIAGRAM.md`
- State Lifecycle: `diagrams/08-STATE-LIFECYCLE.md`

Baseline interaksi mengikuti dua role internal, pemisahan Page/Navigation/Object, 14 jenis Objek, dan publikasi Draft/Terbit tanpa approval. Drag-and-drop selalu memiliki alternatif keyboard/tombol. UI harus mempertahankan input saat gagal, menampilkan dampak Object reusable, serta memakai empty state jujur tanpa data dummy.

Token warna dan tipografi dalam Design System adalah baseline netral yang diusulkan untuk prototyping, bukan keputusan identitas brand final. Status dokumen desain tidak berarti telah dilakukan usability test atau implementasi UI.

## 20. Keluaran Tahap 5 — Infrastruktur, keamanan, dan pengujian

Empat dokumen berikut menjadi baseline rancangan operasional dan quality assurance:
- Deployment & Infrastructure: diagrams/09-DEPLOYMENT-INFRASTRUCTURE.md
- Security & Access Control: diagrams/10-SECURITY-ACCESS-CONTROL.md
- Test Strategy: testing/TEST-STRATEGY.md
- Test Case Register: testing/TEST-CASE-REGISTER.md

Rancangan deployment mengikuti PHP 8.2 dan target cPanel Apache/LiteSpeed yang dikelola pemilik; source dan secret tidak diekspos melalui document root; Node/Vite hanya diperlukan saat build; media disimpan persisten di luar webroot; backup database dan media harus diuji pemulihannya.

Security baseline menggunakan dua role internal yang telah disetujui, enforcement permission server-side, session/CSRF protection, sanitasi konten, upload validation, SSRF controls, secret protection, dan audit event. Session lifetime, MFA, retensi, dan RPO/RTO masih rekomendasi/menunggu keputusan operasional.

Test Strategy menetapkan test pyramid, environment isolation, risk priorities, quality gates, regression, browser/responsive/accessibility/security, serta evidence. Test Case Register menautkan skenario ke FR, AC, dan threat IDs.

**Batas status:** seluruh test case berstatus Not Ready karena aplikasi belum diimplementasikan. Tidak ada klaim deployment, security audit runtime, backup/restore drill, atau test aplikasi telah dilakukan.
