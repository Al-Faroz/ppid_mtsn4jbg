# STATUS — Progres Pengerjaan CMS PPID MTsN 4 Jombang

> Tempel file ini di awal setiap sesi AI. Akhiri sesi dengan meminta AI menulis ulang file ini versi terbaru.
> Terakhir diperbarui: 16 Des 2026 · Versi Master Dokumen: **v2.3** (penyesuaian lingkungan lokal PHP 8.2 dan verifikasi database)

## Posisi saat ini

- **Tahap aktif:** Tahap 0 — Cek lingkungan (verifikasi lokal selesai; hosting belum diverifikasi)
- **Terakhir selesai:** penyusunan Master Dokumen dan verifikasi dasar lingkungan lokal
- **Berikutnya:** mulai **Tahap 1 — Fondasi** di lingkungan lokal. Verifikasi lingkungan hosting dilakukan menjelang **Tahap 12 — Deploy**, tidak menghambat pengembangan lokal. Database lokal `ppid` sudah tersedia dan kosong (0 tabel).

## Tahap (file 10)

| # | Tahap | Status | Catatan |
|---|---|---|---|
| 0 | Cek lingkungan (versi PHP/DB/Composer/Git lokal + hosting) | ◐ | Lingkungan lokal terverifikasi; hosting belum diverifikasi |
| 1 | Fondasi (setup CI4, hosting, `schema.sql`, seeder) | ☐ | |
| 2 | Admin: Auth, layout Sneat, dashboard | ☐ | |
| 3 | Modul master (menu, sub-menu, kategori, tahun, user, setting) | ☐ | |
| 4 | Modul konten (CRUD multi-jenis, upload gambar, struktur organisasi, datatable server-side) | ☐ | |
| 5 | Frontend (layout, render semua jenis, routing dinamis, Beranda, Berita) | ☐ | Desain: OQ-23 (boleh default) |
| 6 | Integrasi WP | ☐ | Butuh OQ-22 |
| 7 | Integrasi SAPA | ☐ | Butuh OQ-22 |
| 8 | Search, SEO, redirect | ☐ | |
| 9 | Responsif | ☐ | |
| 10 | Keamanan | ☐ | |
| 11 | Pengujian | ☐ | |
| 12 | Deploy | ☐ | |

Legenda: ☐ belum · ◐ berjalan · ☑ selesai dan teruji

## Keputusan / asumsi baru (dari sesi AI atau jawaban OQ)

| Tanggal | Keputusan | Sumber (OQ/sesi) |
|---|---|---|
| 16 Des 2026 | PHP lokal tetap 8.2.12 sesuai lingkungan XAMPP yang ada; versi hosting dicatat dan diverifikasi terpisah. Database lokal `ppid` kosong (0 tabel). | Instruksi pemilik proyek + pemeriksaan lokal |

## File kode yang sudah ada

| Path | Fungsi | Tahap |
|---|---|---|
| | | |

## Masalah yang diketahui

- (kosong)

## Catatan lingkungan

- PHP CLI lokal: 8.2.12 (`E:\\xampp\\php\\php.exe`) · Ekstensi: curl, fileinfo, gd, intl, json, mbstring, mysqli, openssl, zip tersedia · DB lokal: MariaDB 10.4.32, database `ppid` tersedia (0 tabel) · Composer: 2.11.1 · Git: 2.56.0.windows.4 · Base URL: `http://localhost/ppid/` · PHP/DB hosting: belum diverifikasi.
- Cara menjalankan lokal: …
