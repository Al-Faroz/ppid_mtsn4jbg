# 00 — Ringkasan dan Peta Master Dokumen

> Master CMS v3.5 — 21 Desember 2026. Acuan normatif tunggal: MASTER-CMS.md.

## Sumber kebenaran
- Kebutuhan, arsitektur, aturan data, dan acceptance: MASTER-CMS.md v3.5.
- Status pekerjaan, commit, file yang berubah, bukti tes, dan pekerjaan tersisa: STATUS.md.
- Riwayat perubahan kronologis: CHANGELOG.md.
- Prosedur kerja dan acceptance operasional: 10-panduan-kerja-ai.md.
- Struktur data: DESAIN-MODEL-DATA.md.
- Struktur menu/halaman: DATA-MENU-HALAMAN-SEED.md.
- Data eksternal/kredensial yang harus diminta: OPEN-QUESTIONS.md.

## Keputusan aktif
1. CMS dan seluruh frontend publik mengikuti Master CMS v3.5.
2. halaman_blok tetap menjadi satu-satunya sumber susunan konten dan Objek pada halaman dinamis.
3. Konten dummy/simulasi tidak boleh menjadi konten publik.
4. Landing Page dan halaman dinamis memakai satu shell publik, satu navigasi, satu sistem komponen, dan satu stylesheet global; perbedaan hanya pada komposisi konten.
5. Semua perubahan frontend harus diuji pada desktop, tablet, dan mobile; jangan menambah override CSS historis sebagai tambalan.

## Kondisi kerja terakhir
- Frontend publik telah direbuild menyeluruh setelah ditemukan overlap struktural pada judul section, kartu objek, dan layout halaman. PHP syntax check telah lulus; CI PHPUnit final masih harus dikonfirmasi.
- File utama: assets/css/public-site.css, assets/css/landing-page.css, serta view publik layout, navigation, page, hero, kontak, empty state, not-found, dan renderer objek.
- Lihat STATUS.md untuk commit, hasil CI, batasan verifikasi browser, dan langkah sinkronisasi.
