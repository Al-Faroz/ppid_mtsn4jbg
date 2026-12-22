# PROGRES — CMS LT

**Status:** dokumentasi produk awal direstrukturisasi; implementasi aplikasi belum dinyatakan dimulai.  
**Repo sementara:** `Al-Faroz/ppid_mtsn4jbg/docs_2/`.  
**Repo tujuan:** belum teridentifikasi pada daftar repo GitHub yang dapat diakses saat pekerjaan ini dilakukan.

## Status enam dokumen
- `AGENTS.md`: aturan kerja ringkas dan aturan Git.
- `PRODUK.md`: definisi kerja, pengguna/tipe konten usulan, MVP, workflow, constraint hosting.
- `REQUIREMENTS.md`: FR/NFR/UX/SEC dan acceptance test awal.
- `TEKNIS.md`: constraint, arsitektur logis, domain kandidat, verifikasi.
- `KEPUTUSAN.md`: keputusan terkonfirmasi dipisah dari usulan.
- `PROGRES.md`: jurnal.

## 2026-12-22 — DOC-01 — Restrukturisasi dan baseline produk
- **Target:** Menjawab evaluasi bahwa paket 34 file terlalu besar dan belum menjelaskan produk.
- **Pekerjaan:** Mengganti paket kerangka menjadi enam dokumen inti; menyusun definisi kerja CMS LT, pengguna dan konten kandidat, usulan MVP, alur editorial, requirement dengan ID FR/NFR/UX/SEC, acceptance test, constraint teknis, hierarki keputusan, dan aturan Git.
- **Batas fakta:** Nama CMS LT, pemisahan dari PPID, dan lokasi dokumentasi sementara adalah keputusan terkonfirmasi. Role, tipe konten, MVP, workflow, dan definisi CMS web lebih rinci ditandai Usulan karena belum ada persetujuan eksplisit atas detail tersebut.
- **Pemeriksaan:** File sumber dan branch `main` diperiksa sebelum perubahan. Tidak ada kode aplikasi diubah. Tidak ada test aplikasi dijalankan.
- **Pemindahan repo:** Belum dilakukan karena repo tujuan CMS LT belum teridentifikasi. Riwayat commit sumber tetap di repo PPID; subtree split/add harus menunggu target repo yang benar.
- **Sisa penting:** Konfirmasi situs/organisasi, pengguna nyata, tipe konten wajib, workflow, hosting, dan batas frontend publik.
- **Berikutnya:** Review baseline PRODUK; setelah target repo ditentukan, pindahkan dengan metode yang mempertahankan riwayat dan verifikasi sebelum menghapus salinan sementara.

## Roadmap ringkas
1. **Definisi:** validasi tujuan, situs/pengguna, konten, MVP, dan constraint hosting.
2. **Desain:** tetapkan workflow, role, model data, layar inti, dan pilihan teknis berbasis constraint.
3. **Bangun per modul:** implementasikan irisan MVP; setiap modul menyertakan tes dan acceptance.
4. **Rilis:** integrasi, hardening keamanan, backup/restore, deployment, dan acceptance pemilik.

Tidak ada fase dokumentasi 0–5 yang wajib diselesaikan sebelum coding. Setelah irisan MVP dan constraint yang memengaruhinya disetujui, implementasi modul fondasi dapat dimulai sementara detail non-MVP dilanjutkan secara iteratif.

## Catatan faktual
Jangan menandai acceptance Passed tanpa menjalankan tes. Jangan mengklaim implementasi, CI, deployment, atau penerimaan tanpa bukti. Usulan tidak otomatis menjadi keputusan.
