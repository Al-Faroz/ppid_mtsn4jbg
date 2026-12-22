# Catatan Progres CMS LT

> Jurnal faktual pekerjaan. Catatan ini bukan daftar rencana dan bukan pengganti keputusan resmi.

## Status terakhir

- **Tanggal:** 22 Desember 2026
- **Tahap:** DOC-00 — Paket dokumentasi awal
- **Status:** Struktur dan 34 file awal telah dibuat dan dapat dibaca di branch `main`.
- **Repository sementara:** `Al-Faroz/ppid_mtsn4jbg`, folder `docs_2/`.
- **Persetujuan:** Struktur dokumentasi disetujui pengguna. Isi merupakan draft awal dan belum seluruhnya menjadi baseline requirement final.
- **Status aplikasi:** Tidak ada implementasi aplikasi CMS LT yang diklaim.

## Aturan pencatatan

1. Tambahkan entri terbaru di bagian paling atas setelah status terakhir.
2. Catat hanya tindakan yang benar-benar dilakukan.
3. Cantumkan path file yang berubah.
4. Pisahkan hasil pemeriksaan dari dugaan.
5. Jangan menandai pekerjaan selesai jika masih menunggu verifikasi atau acceptance.
6. Jangan menghapus riwayat; koreksi dilakukan melalui entri baru.

## Format entri

### YYYY-MM-DD — [Tahap/Kode pekerjaan] — Judul
- **Target:**
- **Pekerjaan aktual:**
- **File dibuat/diubah:**
- **Keputusan:**
- **Pemeriksaan/pengujian:**
- **Hasil:**
- **Blocker/risiko:**
- **Sisa pekerjaan:**
- **Langkah berikutnya:**

---

## 2026-12-22 — DOC-00 — Paket dokumentasi awal dibuat

- **Target:** Menyiapkan struktur dokumentasi CMS LT di folder sementara `docs_2/` pada repository PPID sesuai instruksi pengguna.
- **Pekerjaan aktual:** Memeriksa metadata repository dan membaca README, AGENTS, Master CMS PPID v3.7, catatan pembacaan, lima diagram lama, serta aturan alur kerja repository sebagai konteks pembatas. Membuat dokumen kontrak kerja AI, jurnal progres, tahapan rinci, 12 spesifikasi, 10 dokumen diagram, 3 dokumen keputusan, 2 dokumen pengujian, inventaris referensi, glosarium, README, dan changelog.
- **File dibuat:** 34 file dalam `docs_2/`:
  - Root: `README.md`, `Master_Dokumen_Utama.md`, `Catatan_Progres.md`, `tahapan.md`, `DAFTAR_ISTILAH.md`, `CHANGELOG.md`.
  - `specifications/`: 12 dokumen bernomor 01–12.
  - `diagrams/`: 10 dokumen bernomor 01–10.
  - `decisions/`: `ARCHITECTURE-DECISIONS.md`, `TECHNOLOGY-DECISIONS.md`, `CHANGELOG-DECISIONS.md`.
  - `testing/`: `TEST-STRATEGY.md`, `TEST-CASE-REGISTER.md`.
  - `references/`: `REFERENCE-INVENTORY.md`.
- **Keputusan:** Pengguna mengizinkan penempatan sementara di `Al-Faroz/ppid_mtsn4jbg`; setelah pull, dokumentasi akan dipindahkan ke repository CMS LT dan folder sementara dihapus dari repository PPID. CMS LT diperlakukan sebagai proyek terpisah; dokumen PPID bukan requirement CMS LT.
- **Pemeriksaan/pengujian:** File utama, spesifikasi, dan diagram diperiksa dengan mengambil ulang isi dari branch `main`. Ini adalah verifikasi keberadaan/keterbacaan dokumentasi, bukan pengujian aplikasi. Tidak ada test suite aplikasi yang dijalankan.
- **Hasil:** Paket awal tersedia di commit terakhir `1f3b8c50538fcd6965dfd77be54f5c6a2e11c88a`. File-file merupakan kerangka/draft. Tujuan produk, requirement final, layout, role, model data, stack, dan dependency belum diputuskan.
- **Blocker/risiko:** Repository tujuan CMS LT belum dicantumkan. Sebagian dokumen masih berupa kerangka dan memerlukan pengisian berdasarkan kebutuhan nyata. Tautan direktori GitHub mungkin tidak tampil sebagai halaman folder langsung pada semua klien.
- **Sisa pekerjaan:** Review isi bersama pemilik; inventarisasi referensi CMS LT; tetapkan tujuan/ruang lingkup; lengkapi dokumen secara berurutan; setelah repository tujuan tersedia, pindahkan dan verifikasi paket lalu hapus salinan sementara sesuai instruksi.
- **Langkah berikutnya:** Mulai Fase 0 pada `tahapan.md` dengan menginventarisasi sumber dan kebutuhan CMS LT, bukan langsung memilih stack atau menulis kode.

