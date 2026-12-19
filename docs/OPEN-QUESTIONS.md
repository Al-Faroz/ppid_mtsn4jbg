# OPEN-QUESTIONS — Data dan Keputusan Menunggu (v3.0)

Acuan normatif tunggal: [MASTER-CMS.md](MASTER-CMS.md) v3.1. Dokumen ini hanya mencatat data eksternal yang belum tersedia; keputusan arsitektur dan refactoring adalah tanggung jawab implementer.

## A. Data eksternal yang diminta saat fitur terkait dikerjakan
| ID | Pertanyaan | Waktu |
|---|---|---|
| V3-OQ-01 | Tidak ada — kontrak blok ditetapkan di Master v3.1 dan desain data turunannya | Selesai |
| V3-OQ-02 | Cakupan reset/rebuild ditetapkan implementer berdasarkan audit aktual; mandat pemilik proyek telah diberikan | Bukan pertanyaan pemilik proyek |
| V3-OQ-03 | Penentuan komponen legacy adalah tanggung jawab implementer berdasarkan Master | Bukan pertanyaan pemilik proyek |
| V3-OQ-04 | Metode autentikasi Google Drive, scope, cache/proxy foto, sinkronisasi incremental dan jadwal | Sebelum Album Foto |
| V3-OQ-05 | Folder Drive tepercaya dan aturan foto yang boleh dipublikasikan | Saat Album Foto |
| V3-OQ-06 | Daftar origin/subdomain Embed Internal, path yang diizinkan, perilaku login/session | Sebelum Embed Internal |
| V3-OQ-07 | Kesiapan CSP frame-ancestors dan dukungan embed pada subdomain tujuan | Sebelum uji Embed |
| V3-OQ-08 | Kontrak aktual WordPress/SAPA (endpoint, autentikasi, contoh respons) | Sebelum integrasi |
| V3-OQ-09 | Versi aktual PHP, DB, ekstensi, library, dan batasan hosting | Tahap audit/deploy |

## B. Data Landing Page yang wajib diminta saat mulai dikerjakan
Identitas dan naskah resmi, teks hero, label/URL CTA, statistik beserta sumber dan tanggal, logo/favikon, foto, tautan sosial/layanan, sumber berita, kontak, dan footer. Data diminta bertahap sesuai kebutuhan. Dummy tetap dipakai untuk bagian yang belum memiliki data nyata.

## C. Rancangan isi website
Pemilik proyek menyusun dokumen terpisah berisi halaman default, hierarki, navigasi, naskah, data, media, dan objek tiap halaman. AI tidak menggantikan pemilik proyek dalam menyusun isi final.

## D. Arsip v2.4
Pertanyaan dan keputusan OQ-01 sampai OQ-25 dari Master v2.4 merupakan riwayat. Keputusan teknis lama tidak berlaku jika tidak tercantum dalam Master v3.1. Khusus Google Drive tanpa API tidak memenuhi kebutuhan Album Foto.
