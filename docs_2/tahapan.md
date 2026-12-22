# Tahapan Pengerjaan CMS LT

> **Status:** Draft rencana rinci. Urutan ini mengatur pekerjaan dokumentasi dan pembangunan produk; tanggal dan estimasi durasi belum ditetapkan. Tahap tidak otomatis disetujui hanya karena tercantum di sini.

## Aturan pelaksanaan

- Tahap dikerjakan berurutan pada ketergantungan kritis.
- AI tidak boleh menandai tahap selesai tanpa keluaran dan bukti yang ditentukan.
- Persetujuan desain/requirement dilakukan sebelum implementasi yang bergantung padanya.
- Temuan baru boleh mengubah urutan jika alasan, dampak, dan persetujuannya dicatat.
- Status: **Belum dimulai**, **Berjalan**, **Terhambat**, **Menunggu persetujuan**, **Selesai**.
- Setiap tahap memiliki review keluaran dan pembaruan Catatan Progres.

## Ringkasan fase

| Fase | Fokus | Gerbang hasil |
|---|---|---|
| 0 | Orientasi, sumber, dan batas proyek | Ruang lingkup dan sumber terinventarisasi |
| 1 | Product definition dan requirement | Tujuan, pengguna, fitur, batasan disetujui |
| 2 | UX, IA, layout, design system | Rancangan pengalaman pengguna disetujui |
| 3 | Workflow, role, data, dan diagram | Perilaku dan struktur sistem konsisten |
| 4 | Arsitektur teknis dan dependency | Stack dan desain teknis terverifikasi/disetujui |
| 5 | Rencana implementasi dan acceptance | Backlog dan Definition of Done siap |
| 6 | Implementasi bertahap | Fitur terbangun dan lolos tes |
| 7 | Validasi, hardening, dan penerimaan | Acceptance keseluruhan terpenuhi |
| 8 | Pemindahan dokumentasi dan penutupan | Dokumentasi berada di repo CMS LT; salinan sementara dibersihkan |

---

## Fase 0 — Orientasi dan inventarisasi

**Tujuan:** memahami konteks CMS LT tanpa mencampuradukkan proyek lain.

### Pekerjaan
- [ ] Tetapkan repository tujuan CMS LT dan identitas proyek.
- [ ] Inventarisasi seluruh sumber yang diberikan pengguna.
- [ ] Inventarisasi dokumen lama, mockup, screenshot, contoh aplikasi, dan catatan keputusan.
- [ ] Klasifikasikan sumber: normatif, referensi, historis, usulan, atau tidak berlaku.
- [ ] Catat informasi yang diketahui, belum diketahui, dan saling bertentangan.
- [ ] Susun glosarium awal.
- [ ] Pastikan batas CMS LT terhadap proyek PPID dan sistem eksternal.

**Dokumen:** Product Overview awal, Reference Inventory, Daftar Istilah, Catatan Progres.

**Gerbang selesai:** sumber dan batas proyek tercatat; tidak ada asumsi penting yang disamarkan sebagai fakta.

## Fase 1 — Definisi produk dan kebutuhan

**Tujuan:** menetapkan apa yang dibangun dan masalah pengguna yang diselesaikan.

### Pekerjaan
- [ ] Rumuskan tujuan dan manfaat produk.
- [ ] Identifikasi pengguna, konteks, dan tugas utama.
- [ ] Tetapkan ruang lingkup termasuk dan tidak termasuk.
- [ ] Susun modul dan fitur dalam daftar terstruktur.
- [ ] Definisikan kebutuhan fungsional dengan ID unik.
- [ ] Definisikan kebutuhan nonfungsional: keamanan, performa, reliabilitas, aksesibilitas, maintainability, dan operasional.
- [ ] Catat constraint bisnis dan teknis yang benar-benar diketahui.
- [ ] Susun prioritas: wajib, penting, dan opsional.
- [ ] Review duplikasi, konflik, dan fitur yang belum jelas.
- [ ] Minta persetujuan pemilik untuk baseline requirement.

**Dokumen:** 01 Product Overview, 02 Functional Requirements, bagian relevan 09 Technical Standards.

**Gerbang selesai:** tujuan, ruang lingkup, aktor, requirement, prioritas, dan batasan disetujui.

## Fase 2 — Arsitektur informasi dan pengalaman pengguna

**Tujuan:** merancang cara pengguna memahami dan mengoperasikan aplikasi.

### Pekerjaan
- [ ] Susun Information Architecture dan navigasi.
- [ ] Petakan modul ke menu dan halaman.
- [ ] Tentukan pola navigasi global dan lokal.
- [ ] Inventarisasi layar per peran.
- [ ] Tentukan tugas utama pada setiap layar.
- [ ] Susun prinsip UI/UX dan standar interaksi.
- [ ] Rancang layout dashboard, halaman daftar, detail, form, editor, dan dialog sesuai kebutuhan nyata.
- [ ] Definisikan komponen UI dan state: normal, hover, focus, active, disabled, loading, empty, success, error.
- [ ] Tentukan token desain setelah arah visual disetujui.
- [ ] Tentukan aturan responsif desktop/tablet/mobile.
- [ ] Periksa aksesibilitas keyboard, fokus, label, kontras, dan semantik.
- [ ] Review rancangan bersama pemilik sebelum menjadi baseline.

**Dokumen:** 03 UI/UX Guidelines, 04 Layout Specification, 05 Design System, 11 Responsive Specification, Diagram 05.

**Gerbang selesai:** struktur navigasi, layar utama, pola interaksi, dan bahasa visual disetujui.

## Fase 3 — Workflow, akses, data, dan diagram sistem

**Tujuan:** memastikan perilaku operasional dan struktur konseptual konsisten.

### Pekerjaan
- [ ] Petakan workflow end-to-end untuk setiap modul prioritas.
- [ ] Identifikasi aktor, trigger, input, proses, output, dan exception.
- [ ] Susun role-permission matrix berdasarkan tanggung jawab.
- [ ] Definisikan aturan data, validasi, relasi, retensi, dan penghapusan.
- [ ] Identifikasi entitas dan hubungan sebelum menggambar ERD.
- [ ] Susun System Context dan Architecture Diagram.
- [ ] Susun Module & Component Diagram.
- [ ] Susun ERD dari model data yang disepakati.
- [ ] Susun Activity/Workflow dan Sequence Diagram untuk alur penting.
- [ ] Susun State Lifecycle untuk entitas yang memiliki status/transisi.
- [ ] Susun Security & Access Control Diagram.
- [ ] Tandai bagian yang masih usulan dan jangan mengisi celah dengan asumsi.

**Dokumen:** 06 Workflow, 07 Role Permission, 10 Data & Content Rules, diagrams 01–08 dan 10.

**Gerbang selesai:** workflow, role, aturan data, dan diagram saling konsisten serta disetujui.

## Fase 4 — Arsitektur teknis dan pemilihan teknologi

**Tujuan:** memilih solusi teknis berdasarkan requirement, bukan preferensi library semata.

### Pekerjaan
- [ ] Tetapkan constraint hosting, runtime, bahasa, database, dan lingkungan deployment.
- [ ] Bandingkan opsi arsitektur yang relevan.
- [ ] Tentukan struktur aplikasi dan batas modul.
- [ ] Tentukan strategi autentikasi, session, otorisasi, dan audit.
- [ ] Tentukan pendekatan data access, transaksi, migration, dan seeding.
- [ ] Inventarisasi dependency kandidat.
- [ ] Verifikasi versi, lisensi, maintenance, kompatibilitas, ukuran, dan risiko.
- [ ] Tentukan strategi asset/build dan penggunaan CDN atau bundling lokal.
- [ ] Rancang logging, backup, restore, monitoring, dan deployment.
- [ ] Buat ADR untuk keputusan arsitektur dan teknologi.
- [ ] Finalisasi technical standards dan deployment diagram.

**Dokumen:** 08 Dependency Register, 09 Technical Standards, decisions/*, diagrams 02, 09, 10.

**Gerbang selesai:** arsitektur dan dependency kritis telah diverifikasi serta disetujui.

## Fase 5 — Perencanaan implementasi dan acceptance

**Tujuan:** mengubah spesifikasi menjadi pekerjaan yang dapat dieksekusi dan diuji.

### Pekerjaan
- [ ] Pecah requirement menjadi modul, epic, dan task.
- [ ] Tetapkan urutan berdasarkan dependensi.
- [ ] Tentukan Definition of Done per task.
- [ ] Susun acceptance criteria per fitur.
- [ ] Susun test strategy dan test case.
- [ ] Tentukan test environment dan data fixture.
- [ ] Tentukan pemeriksaan keamanan dan aksesibilitas.
- [ ] Buat traceability requirement → desain → implementasi → test.
- [ ] Review kesiapan sebelum coding.

**Dokumen:** 12 Acceptance Criteria, testing/*, tahapan.md versi implementasi.

**Gerbang selesai:** backlog awal, acceptance, dan strategi pengujian siap.

## Fase 6 — Implementasi bertahap

**Tujuan:** membangun aplikasi berdasarkan baseline yang disetujui.

### Siklus setiap modul
1. Baca requirement, diagram, workflow, dan acceptance terkait.
2. Periksa kondisi kode dan dependensi aktual.
3. Implementasikan satu unit yang terukur.
4. Jalankan lint/static/unit/feature tests yang relevan.
5. Periksa keamanan, otorisasi, dan regresi.
6. Periksa diff dan dokumentasi.
7. Catat progres dan bukti.
8. Minta acceptance bila tahap mensyaratkannya.

### Urutan modul
Urutan final belum ditetapkan; diturunkan dari requirement dan dependency pada Fase 5. Jangan mengarang urutan modul sebelum inventaris fitur selesai.

**Gerbang selesai:** seluruh modul dalam ruang lingkup selesai dan masing-masing memiliki bukti tes.

## Fase 7 — Integrasi, hardening, dan penerimaan

- [ ] Jalankan integration test dan end-to-end test.
- [ ] Jalankan regression test.
- [ ] Uji role dan permission lintas endpoint.
- [ ] Uji validasi, error handling, upload, dan keamanan.
- [ ] Uji responsivitas pada viewport target.
- [ ] Uji aksesibilitas alur utama.
- [ ] Uji performa dan beban yang relevan.
- [ ] Uji backup dan restore.
- [ ] Verifikasi deployment dan konfigurasi environment.
- [ ] Tutup defect blocker/high priority.
- [ ] Lakukan acceptance pemilik.
- [ ] Catat keterbatasan yang diterima secara eksplisit.

**Gerbang selesai:** acceptance pemilik dan kriteria rilis terpenuhi.

## Fase 8 — Pemindahan dan penutupan dokumentasi

**Tujuan:** memindahkan paket dokumentasi sementara ke repository CMS LT tanpa kehilangan riwayat.

- [ ] Pastikan repository tujuan telah ditentukan.
- [ ] Pastikan seluruh file dan tautan relatif valid.
- [ ] Pindahkan folder `docs_2/` utuh ke repository tujuan.
- [ ] Verifikasi file, struktur, encoding, dan link di repository tujuan.
- [ ] Catat commit sumber dan commit tujuan.
- [ ] Minta/ikuti instruksi pemilik untuk penghapusan folder sementara di repository PPID.
- [ ] Hapus hanya folder `docs_2/`, jangan menyentuh `docs/` atau file PPID lainnya.
- [ ] Verifikasi diff penghapusan dan commit.
- [ ] Pastikan dokumentasi CMS LT di repository tujuan tetap lengkap.

**Gerbang selesai:** dokumentasi tujuan terverifikasi dan salinan sementara dibersihkan sesuai instruksi.

---

## Register status tahap

| Fase | Status | Bukti/hasil |
|---|---|---|
| 0 — Orientasi | Berjalan | Pemeriksaan sumber awal |
| 1 — Produk | Belum dimulai | Menunggu inventarisasi dan persetujuan |
| 2 — UX/UI | Belum dimulai | Belum ada baseline desain |
| 3 — Workflow & model | Belum dimulai | Diagram belum disusun |
| 4 — Teknologi | Belum dimulai | Stack/dependency belum diputuskan |
| 5 — Acceptance | Belum dimulai | Strategi tes perlu disusun |
| 6 — Implementasi | Belum dimulai | Belum ada baseline implementasi |
| 7 — Penerimaan | Belum dimulai | Menunggu implementasi |
| 8 — Pemindahan | Belum dimulai | Menunggu repository tujuan |
