# 00 — Ringkasan dan Peta Master Dokumen

> **Master CMS v3.1 — 19 Desember 2026.** Acuan normatif: [MASTER-CMS.md](MASTER-CMS.md).

## Sumber kebenaran
- Satu-satunya acuan normatif: [MASTER-CMS.md](MASTER-CMS.md) v3.1.
- Progres aktif: [STATUS.md](STATUS.md).
- Struktur data: [DESAIN-MODEL-DATA.md](DESAIN-MODEL-DATA.md).
- Tahapan refactoring: [PLAN-REFACTORING-v3.1.md](PLAN-REFACTORING-v3.1.md).\n- Plan Refactoring baru akan disusun setelah audit aktual repository dan dump database. Plan v3.0 lama hanya bahan rekonsiliasi dan tidak boleh dijalankan.
- Data eksternal yang perlu diminta saat fitur terkait: [OPEN-QUESTIONS.md](OPEN-QUESTIONS.md).
- Riwayat: [CHANGELOG.md](CHANGELOG.md).
- Dokumen v2.4/v3.0 yang telah digantikan hanya arsip historis; jangan gunakan sebagai pedoman implementasi.
- Struktur menu, halaman, contoh naskah, dan rancangan seed aktif: [DATA-MENU-HALAMAN-SEED.md](DATA-MENU-HALAMAN-SEED.md). Naskah di dalamnya adalah contoh dummy, bukan konten resmi untuk publikasi.

## Keputusan inti
1. CMS dibangun lebih dahulu; konten website diisi setelah CMS diterima.
2. Setiap halaman dinamis baru otomatis memiliki editor Teks Kaya.
3. Gambar dapat disisipkan langsung di dalam Teks Kaya.
4. Editor berbasis blok; objek khusus: CTA, Datatable, Grafik, Statistik, Kalender, Album Foto Google Drive, Embed Internal.
5. Album Foto memakai folder Drive internal tepercaya dan sinkronisasi otomatis.
6. Embed Internal menampilkan subdomain/aplikasi madrasah melalui iframe yang dibatasi allowlist.
7. Fase 1 mencakup template Landing Page dengan data dummy. Saat data nyata diperlukan, minta kepada pemilik proyek.
8. Struktur menu dan rancangan seed mengikuti DATA-MENU-HALAMAN-SEED.md; data resmi yang belum tersedia dilengkapi saat fase pengisian website.
9. Data/schema lama boleh dirombak atau dibangun ulang sesuai mandat Master v3.1 setelah audit dan backup.
10. Pola Git: edit main → commit/push → pemilik proyek pull/test → evaluasi/perbaikan → acceptance.

## Urutan wajib
1. Penyusunan ulang Master Dokumen.
2. Audit repository aktual (`app/`, `public/`, `tests/`, konfigurasi, database, seeder) dan dump SQL.
3. Ikuti [Plan Refactoring v3.1](PLAN-REFACTORING-v3.1.md) untuk tahapan implementasi dan acceptance.
4. Implementasi CMS dan seed data v3.1 (sedang berjalan).
5. Pengisian konten resmi setelah CMS diterima.

**Master v3.1, dokumen data website, desain model data, dan Plan Refactoring v3.1 sudah tersedia. Baseline CI lulus pada MySQL 5.7 dan MariaDB 10.4. Tahap sekarang: penerapan upgrade aman pada database lokal, verifikasi browser, lalu penyelesaian Tahap C–G.**
