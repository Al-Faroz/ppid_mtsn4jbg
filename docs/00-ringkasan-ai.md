# 00 — Ringkasan dan Peta Master Dokumen

> Master CMS v3.7 — 21 Desember 2026. Acuan normatif tunggal: MASTER-CMS.md.

## Sumber kebenaran
- Kebutuhan, arsitektur, aturan data, dan acceptance: MASTER-CMS.md v3.7.
- Status pekerjaan, commit, file yang berubah, bukti tes, dan pekerjaan tersisa: STATUS.md.
- Riwayat perubahan kronologis: CHANGELOG.md.
- Prosedur kerja dan acceptance operasional: 10-panduan-kerja-ai.md.
- Struktur data: DESAIN-MODEL-DATA.md.
- Struktur menu/halaman: DATA-MENU-HALAMAN-SEED.md.
- Data eksternal/kredensial yang harus diminta: OPEN-QUESTIONS.md.

## Keputusan aktif
1. CMS dan seluruh frontend publik mengikuti Master CMS v3.7.
2. halaman_blok tetap menjadi satu-satunya sumber susunan konten dan Objek pada halaman dinamis.
3. Konten dummy/simulasi tidak boleh menjadi konten publik.
4. Landing Page dan halaman dinamis memakai satu shell publik, satu navigasi, satu sistem komponen, dan satu stylesheet global; perbedaan hanya pada komposisi konten.
5. Semua perubahan frontend harus diuji pada desktop, tablet, dan mobile; jangan menambah override CSS historis sebagai tambalan.

## Kondisi kerja terakhir
- Koreksi Green Glass Master v3.5 §18 telah diterapkan setelah audit menemukan permukaan SAPA sebelumnya terlalu opak. Token glass kini mengikuti rgba(5,47,39,.54) dan rgba(255,255,255,.18), dengan blur/saturate, highlight, emerald glow, dan fallback. Bahasa visual meluas ke navigasi, CTA, kartu section, statistik, dan latar area publik; Hero background image tetap.
- Renderer Landing Page mengurutkan kelompok presentasi tanpa mengubah urutan data halaman_blok. Regression test unit dan feature ditambahkan untuk kontrak visual serta urutan section.
- CI belum melaporkan workflow/status untuk HEAD terakhir dan browser visual acceptance belum dilakukan. Jangan menyatakan FIX sebelum pemeriksaan screenshot desktop, tablet, dan mobile.
- File utama: assets/css/public-site.css, assets/css/landing-page.css, app/Views/public/page.php, layout.php, objects/statistik.php, dan tes Landing Page.
- Lihat STATUS.md untuk commit, hasil CI, batasan verifikasi browser, dan langkah sinkronisasi.


## Penyempurnaan screenshot desktop terakhir
- SAPA glass diperbaiki dengan selector spesifik karena generic object-card sebelumnya menimpa latar glass panel. Kontras teks/KPI/panel diperkuat.
- CTA Program diringkas mengikuti isi aktual; berita tanpa foto memakai placeholder jujur, bukan gambar dummy.
- Cache versi: 20261221-master-v35-glass-5. Periksa STATUS.md untuk commit dan status CI/acceptance.


## Perubahan normatif v3.7 — Page Editor dan Teks Kaya
- Page Editor memakai modal pencarian Library; Embed HTML termasuk jenis yang dapat dipilih.
- Membuat instance dari Page Editor harus langsung memasangnya ke halaman dalam transaksi yang sama; membuat dari Library hanya menyimpan instance reusable.
- Inventaris baseline Teks Kaya dan target Teks Kaya V2 tercantum pada MASTER-CMS.md §5.2 dan §5.6.
- Penyajian Embed HTML dan batas CDN tepercaya tercantum pada §6.8 dan §19.3.
- STATUS.md mencatat commit, status verifikasi, risiko, dan urutan pekerjaan selanjutnya. Teks Kaya V2 belum diimplementasikan.

## Pekerjaan terbaru
- Preview Embed HTML di Library kini menggunakan route manager terproteksi; endpoint publik tetap hanya untuk instance aktif. Lihat STATUS.md untuk commit dan status CI.
- Empty state pemilih Objek di Page Editor diringkas. Pembuatan instance langsung dan Teks Kaya V2 tetap perlu acceptance/implementasi bertahap sesuai Master CMS v3.7.
