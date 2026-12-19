# 15 — Alur Kerja Repository

> Versi 3.0 — pola standar main-only, tanpa branch/PR per tahap kecuali diminta khusus.

## Pembagian peran
- AI: edit repository, pemeriksaan yang tersedia, commit/push ke main, update dokumentasi, instruksi pull/test.
- Pemilik proyek: pull main, menjalankan PHPUnit/pemeriksaan lokal dan browser, mengirim hasil, menyetujui acceptance.

## Siklus
1. Pastikan head `main` terbaru.
2. Jangan menimpa commit/perubahan baru yang belum dievaluasi.
3. Kerjakan satu unit perubahan terukur.
4. Jalankan lint/static/test yang tersedia.
5. Commit dan push langsung ke `main`.
6. Laporkan SHA, file berubah, ringkasan, hasil pemeriksaan yang benar-benar dijalankan, dan instruksi uji.
7. Pemilik proyek menjalankan:
```powershell
git checkout main
git pull --ff-only origin main
```
8. Pemilik proyek menjalankan tes dan mengirim hasil.
9. Jika gagal, perbaiki di main, push commit baru, lalu pull/test ulang.
10. Tahap selesai setelah acceptance. Jangan mulai tahap berikutnya sebelum itu.

## Pengamanan
- Dilarang force push/rewrite history.
- Setiap unit perubahan memiliki commit jelas.
- Tidak mengerjakan tahap yang saling bergantung secara paralel.
- Jika main berubah setelah pemeriksaan, fetch/evaluasi sebelum menulis.
- Branch/PR hanya jika diminta pemilik proyek atau ada risiko khusus yang tidak aman ditangani langsung di main.

## Lingkungan lokal
Kondisi historis: Windows/PowerShell, XAMPP, PHP CLI 8.2.12, MariaDB 10.4.32, CI4. Verifikasi ulang pada audit.
```powershell
php -v
composer -V
git --version
mysql --version
php -m | Select-String -Pattern "intl|mbstring|curl|gd|mysqli|openssl|fileinfo|zip"
```

## Database dan PHPUnit
- Database aplikasi lokal: `ppid`; database pengujian: `ppid_test`. PHPUnit tidak boleh menggunakan database aplikasi.
- Upgrade database aplikasi v3.1 dilakukan hanya melalui script yang membuat backup lebih dahulu:
  ```powershell
  .\scripts\db-upgrade-v3.1.ps1 -DatabaseName ppid
  ```
- Reset dan seed database pengujian:
  ```powershell
  .\scripts\db-reset.ps1 -Test
  .\scripts\db-seed-test.ps1
  vendor\bin\phpunit
  ```
- `db-reset.ps1 -Test` hanya menargetkan `ppid_test`. Jangan menjalankan reset pada database aplikasi.
- Patch SQL manual tidak boleh dijalankan tanpa backup terverifikasi. Script upgrade memeriksa target database dan memverifikasi jumlah akun/Settings sebelum dan sesudah migrasi.
- Perubahan schema diuji import, foreign key, seeder idempotent, serta kompatibilitas MySQL 5.7 dan MariaDB 10.4.

## Setiap push wajib disertai
Commit SHA; daftar file berubah; ringkasan; tes yang benar-benar dijalankan; perintah pull PowerShell; perintah PHPUnit/lint/browser; kriteria acceptance; dan permintaan hasil tes sebelum lanjut.

## Rahasia dan hosting
Jangan commit .env, password, token, service-account key, dump database produksi, data pengguna, vendor, atau data runtime. Deploy ditunda sampai CMS lokal diterima. Versi hosting, struktur folder, HTTPS, backup, patch, dan rollback diverifikasi menjelang deploy.
