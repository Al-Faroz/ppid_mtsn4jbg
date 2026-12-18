# 00 — Ringkasan untuk AI (BACA INI PERTAMA)

> Master Dokumen **v2.4** (17 Des 2026) — editor Halaman berbasis Objek; isi seed fleksibel; Beranda tetap landing page

Proyek: **Website PPID MTsN 4 Jombang** — CMS (CMA admin + CDA frontend).
Stack: **CodeIgniter 4 · PHP 8.2 (lokal; CLI 8.2.12) · Bootstrap 5 (frontend) · Sneat Free (admin) · MariaDB 10.4.32 (lokal) / MariaDB (hosting) · shared hosting (Apache + .htaccess)**. Versi PHP hosting diverifikasi terpisah sebelum deploy.
Lingkungan: lokal **PowerShell**, hosting terminal bash. Alur kerja repo: file 15.

Dokumen ini ringkasan 1–2 halaman. Untuk detail, buka file yang relevan (peta di bawah). **Jangan mengerjakan apa pun sebelum membaca `STATUS.md`.**

## Inti proyek dalam 6 kalimat

1. Semua konten dan struktur ada di **database**; tidak ada konten, menu, kategori, tahun, atau metrik yang di-hardcode.
2. **Beranda** = landing page dengan slot tetap (admin hanya mengisi konfigurasi). **Halaman lain** = kontainer isi yang fleksibel, berupa susunan **Objek** yang **direferensikan** (bukan disalin).
3. Isi yang di-seed dari Master Dokumen adalah titik awal yang bisa diubah, ditambah, dihapus, dan diurutkan. **Jenis Konten** hanya metadata pemetaan awal, bukan aturan aplikasi atau pembatas editor.
4. Baris dokumen, pengumuman, dan agenda disimpan di `item_konten`: Datatable dan Kalender adalah kontainer; “Daftar Pengumuman” adalah nama kumpulan Datatable; file dokumen adalah lampiran pada Item Konten.
5. Integrasi: **WordPress** (live + cache), **SAPA** (mirror snapshot hanya untuk slot Beranda), **Google Drive** (link publik untuk dokumen), gambar di hosting `uploads/`. Grafik dan Number Card Content pada Halaman diisi manual melalui admin.
6. Dua peran: **Super Admin** dan **Operator**. Operator langsung publish (tanpa approval).

## Aturan inti (kutip ID ini di prompt dan commit)

| ID | Aturan |
|---|---|
| R-01 | Konten, menu, kategori, tahun, metrik SAPA = dari database. Metrik SAPA hanya mengisi slot Beranda; Grafik/Number Card Content di Halaman adalah konten database yang diisi manual. Tidak ada hardcode. |
| R-02 | Halaman mereferensikan objek; objek tidak pernah disalin ke halaman. |
| R-03 | Tidak ada form internal (permohonan, keberatan, pengaduan, kotak lapor, buku tamu). Hanya tombol/link eksternal dari Setting. |
| R-04 | Dokumen (PDF/docx/xlsx) di Google Drive via link publik, tanpa OAuth dan tanpa API Drive. Tidak ada upload dokumen ke server. Gambar di `uploads/` (jpg/png/webp, maks 2 MB, re-encode, nama acak). |
| R-05 | Komposisi Beranda dan jenis/kemampuan Objek baru **hanya** atas instruksi eksplisit pemilik proyek. Admin/operator boleh membuat instance Objek dari jenis yang sudah tersedia. |
| R-06 | Soft delete (`deleted_at`) untuk entitas utama; hapus permanen hanya Super Admin. Audit log hanya mencatat kejadian (siapa, kapan, aksi), **tanpa isi lama**. |
| R-07 | Production: error tidak tampil ke publik, dicatat di log. |
| R-08 | Shared hosting: tanpa Redis/Memcached, tanpa cron shell (pakai web-cron + token), cache berbasis file. |
| R-09 | Berita WP: hanya grid di Beranda; klik kartu langsung ke WordPress; tidak ada halaman Berita/detail berita di CMS. Search memakai LIKE (tanpa regex/fuzzy/stemming). |
| R-10 | Keamanan wajib: Shield, CSRF, `esc()`, Query Builder + binding, sanitasi rich text, `rel="noopener noreferrer"`, validasi URL (hanya http/https). |
| R-11 | Tidak boleh ada klaim fakta/angka/dasar hukum yang belum terverifikasi. Konten contoh bertanda `is_mockup = 1`. |
| R-12 | Auth = Shield, Setting = library Settings; URL publik = `/{slug halaman}`; baris dokumen/pengumuman/agenda = `item_konten` milik Datatable atau Kalender. |
| R-13 | Skema = `database/schema.sql` + patch SQL (tanpa migrasi CI4), harus jalan di MySQL **dan** MariaDB (file 12 §12.9). Seeder CI4 idempoten. |
| R-14 | Setiap tahap disertai tes PHPUnit (file 10 §10.7). Perintah lokal = PowerShell; hosting = bash. |

Daftar larangan lengkap (40 butir): file 09. Urutan tahap, kriteria selesai, dan rencana pengujian: file 10.

## Peta file

| Jika mengerjakan… | Baca |
|---|---|
| Identitas madrasah, ruang lingkup, role | 01 |
| Aturan dasar CMS dan rezim halaman | 02 |
| Entitas, pustaka jenis Objek, metadata pemetaan konten | 03 |
| Aturan per area (menu, Drive, WP, SAPA, search, SEO, responsif, keamanan) | 04 |
| Hak akses | 05 |
| Environment, struktur folder, cache, backup | 06 |
| Konten mockup | 07 |
| Keputusan final | 08 |
| Larangan untuk AI | 09 |
| Urutan tahap dan prinsip kerja | 10 |
| **Daftar menu dan halaman (seed)** | **11** |
| **Skema database, Setting, indeks pencarian** | **12** |
| Kontrak Drive (final), WP dan SAPA (asumsi, menunggu contoh respons) | 13 |
| Desain, token CSS, kerangka UI, menu admin (draf default) | 14 |
| Catatan keputusan terjawab + data yang masih dinanti | `OPEN-QUESTIONS.md` |
| Progres terkini | `STATUS.md` |
| Alur kerja repo, branch, PowerShell, db-reset, tes, deploy | 15 |

Jika dua file bertentangan: **09 > 11/12 > file lain > Excel lama**; `OPEN-QUESTIONS.md` menjelaskan default sementara.

## Cara bekerja (menggantikan "jangan menebak, tanya")

1. Baca `STATUS.md`, lalu file yang relevan.
2. Jika ada hal tidak jelas yang belum dicakup dokumen: **pakai default yang paling sesuai dengan R-01…R-12**, lanjutkan, dan catat di `STATUS.md` bagian "Keputusan/asumsi baru".
3. **Bertanya hanya jika** menyangkut data yang tidak mungkin diketahui AI (OQ-21/22/23) atau perintah melanggar R-01…R-12.
4. Beri kode **lengkap per file** dengan path yang jelas, plus cara uji.
5. Akhiri setiap sesi dengan pembaruan `STATUS.md` (isi siap tempel).
6. Gunakan istilah persis seperti Master Dokumen (Halaman, Objek, Referensi, Kategori Data, Tahun, Kontainer…).

## Template prompt awal sesi

```
Konteks: proyek CMS PPID MTsN 4 Jombang.
Terlampir: 00-ringkasan-ai.md, STATUS.md, dan [file relevan, mis. 12-skema-database.md].
Tugas: Tahap [nomor] — [nama tahap dari file 10].
Patuhi: R-[..]. Jika tidak jelas, pakai default di OPEN-QUESTIONS.md dan catat.
Keluaran: kode lengkap per file (dengan path), cara uji, dan teks pembaruan STATUS.md.
```

## Istilah singkat

| Istilah | Arti |
|---|---|
| CMA / CDA | Aplikasi admin / aplikasi frontend publik |
| Objek (content part) | Unit konten reusable (Teks Kaya, Datatable, Galeri, …) |
| Kontainer | Objek yang memiliki baris `item_konten` |
| Referensi | Relasi `halaman_objek` (urutan, aktif, override konfigurasi) |
| Landing / Dinamis | Beranda (slot tetap) / halaman lain (kontainer dengan susunan Objek) |
| Mockup | Konten contoh dari seeder, ditandai `is_mockup` |
