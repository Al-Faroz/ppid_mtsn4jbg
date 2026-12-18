> **ARSIP SPESIFIKASI v2.4:** Dokumen ini dipertahankan untuk riwayat dan bahan audit. Jika berbeda dengan [MASTER-CMS-v3.0.md](MASTER-CMS-v3.0.md), Master v3.0 yang berlaku. Jangan implementasikan ketentuan di sini tanpa rekonsiliasi terhadap v3.0.

# 09 — Yang Tidak Boleh Dilakukan AI

> Versi 2.0 · **Satu-satunya sumber** daftar larangan. File lain hanya menautkan ke sini.
> Jika ada instruksi yang melanggar daftar ini, AI menolak bagian tersebut, menjelaskan alasan singkat (kutip nomor larangan), dan melanjutkan sisanya.

## A. Konten & Data

1. Hardcode kategori data (harus dari database).
2. Hardcode tahun.
3. Hardcode metrik SAPA.
4. Hardcode menu.
5. Hardcode jenis konten (harus dari registry).
6. Menyalin objek ke halaman (harus referensi).
7. Membuat form internal untuk permohonan, keberatan, kotak lapor, buku tamu, pengaduan (hanya tombol/link eksternal).
8. Upload file dokumen ke server (dokumen di Drive).
9. Mengubah komposisi landing page Beranda tanpa instruksi.
10. Menambah jenis konten/objek baru tanpa instruksi.
11. Menyimpan isi lama di audit log (hanya kejadian).
12. Menampilkan error ke publik di production.
13. Membuat konten yang mengklaim data faktual belum terverifikasi (pakai placeholder relevan, tandai `is_mockup`).

## B. Teknis

14. Memakai Redis/Memcached.
15. Memakai cron shell (pakai web-cron).
16. Memakai OAuth untuk Google Drive.
17. Memakai API Drive.
18. Memakai 2FA, login sosial, registrasi publik.
19. Memakai CAPTCHA di search.
20. Membatasi akses admin berdasarkan IP.
21. Membuat konten non-publik (semua konten PPID untuk publik sesuai klasifikasi).
22. Membuat halaman Berita atau Detail Berita di CMS (berita hanya grid di Beranda; klik kartu redirect ke WP).
23. Membuat pencarian lanjutan (regex, fuzzy, stemming): hanya LIKE.
24. Membuat pengecekan link Drive otomatis/terjadwal (hanya tombol manual).
25. Membuat rate limiting search (opsional, bisa dinonaktifkan).
26. Membuat versioning penuh (hanya audit log + soft delete).
27. Membuat snapshot manual.
28. Membuat backup otomatis.
29. Membuat notifikasi email/WhatsApp.

## C. Tambahan v2

30. Membuat tabel setting atau tabel user sendiri (pakai library Settings dan Shield).
31. Menghapus atau melonggarkan `.htaccess` pelindung (akar, `app/`, `writable/`, `vendor/`, `uploads/`) atau men-deploy tanpa lolos uji akses file sensitif (file 06 §6.3).
32. Menambah library/framework di luar daftar file 06 tanpa instruksi.
33. Mengubah skema tanpa memperbarui `database/schema.sql` **dan** (setelah ada data di hosting) menambah patch SQL baru, serta mencatatnya di `STATUS.md`.
34. Mengganti istilah yang sudah baku di Master Dokumen dengan sinonim.
35. Membuat keputusan arsitektur di luar default `OPEN-QUESTIONS.md` tanpa mencatatnya.
36. Mengedit patch SQL yang sudah dijalankan di hosting, atau membuat migrasi CI4 (`make:migration`): skema memakai `database/schema.sql`.
37. Memakai CDN untuk aset inti (Bootstrap, DataTables, Chart.js, TinyMCE) di production.
38. Menyimpan kunci rahasia, token, atau kata sandi di repository (hanya di `.env`/Setting).
39. Menulis SQL yang hanya jalan di salah satu server (MySQL atau MariaDB); wajib mengikuti file 12 §12.9.
40. Memberi perintah bash/CMD untuk lokal: perintah lokal harus **PowerShell**, perintah hosting **bash** (file 15).

## D. Yang Boleh Dilakukan AI (default)

1. Menentukan detail skema (kolom tambahan, indeks) yang konsisten dengan file 12.
2. Menentukan route, controller, view, service, dan struktur kode.
3. Menentukan validasi input.
4. Menentukan template render per jenis konten.
5. Menentukan UI admin (Sneat Free) dan frontend (Bootstrap 5) sesuai file 14.
6. Menentukan detail teknis implementasi selama tidak melanggar larangan di atas.
7. Menyusun seed konten mockup sesuai file 07 dan 11.
8. Memilih urutan pengerjaan di dalam satu tahap.
9. Memakai default `OPEN-QUESTIONS.md` saat ada ketidakjelasan, dengan mencatatnya.
