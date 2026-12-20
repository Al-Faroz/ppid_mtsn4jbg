# Prosedur Upgrade Database CMS v3.1

## Tujuan dan batas

Dokumen ini menjelaskan penggunaan patch satu kali `database/patches/003_retire_legacy_page_and_category_schema.sql` melalui `scripts/db-upgrade-v3.1.ps1`.

**Peringatan:** patch mengandung `ALTER TABLE` dan `DROP TABLE`. Pada MySQL 5.7 dan MariaDB 10.4, DDL dapat melakukan implicit commit. Dengan demikian patch **tidak atomik**: jika gagal di tengah, sebagian perubahan mungkin sudah permanen. `START TRANSACTION` pada file SQL tidak menjamin rollback penuh.

Jangan jalankan patch secara manual dari phpMyAdmin atau terminal. Jangan jalankan ulang jika status skema sudah parsial.

## Prasyarat

1. Hentikan sementara aktivitas tulis CMS dan scheduler sinkronisasi.
2. Pastikan `.env` menunjuk ke database target yang benar.
3. Pastikan tidak ada proses upgrade/backup lain yang berjalan.
4. Pastikan tersedia ruang disk cukup untuk dump penuh.
5. Pastikan folder `backups/` berada di luar commit Git dan backup disimpan aman.
6. Jika backup belum pernah diuji restore, lakukan uji restore ke database terisolasi terlebih dahulu. Jangan menguji restore pada database aplikasi.

## Menjalankan (Windows/XAMPP)

Dari root repository PowerShell:

```powershell
$env:MYSQL_BIN = 'E:\xampp\mysql\bin\mysql.exe'
$env:MYSQLDUMP_BIN = 'E:\xampp\mysql\bin\mysqldump.exe'
.\scripts\db-upgrade-v3.1.ps1 -DatabaseName ppid
```

Script akan:
- memastikan nama database pada `.env` sama dengan target `ppid`;
- membuat dump penuh sebelum perubahan dan membatalkan proses bila dump gagal;
- mencatat jumlah akun dan Settings sebelum upgrade;
- menerima hanya kondisi legacy lengkap (3 tabel + 2 kolom) atau kondisi tanpa struktur legacy;
- menolak kondisi parsial sebelum patch dijalankan;
- menjalankan patch satu kali dan seeder idempoten;
- memeriksa struktur legacy sudah hilang serta jumlah akun dan Settings tetap sama.

Simpan output terminal dan nama file backup. Jangan menutup terminal selama proses.

## Jika patch gagal atau skema parsial

1. Hentikan aplikasi dan scheduler. Jangan jalankan ulang patch atau seeder.
2. Jangan mencoba memperbaiki kondisi parsial dengan SQL manual.
3. Catat error dan identifikasi backup dari eksekusi tersebut.
4. Verifikasi host, port, user, dan nama database target sebelum tindakan restore.
5. Restore berarti mengganti seluruh database target dengan isi backup sebelum upgrade. Tindakan ini destruktif dan hanya boleh dilakukan setelah target dipastikan benar serta backup telah diuji pada database terisolasi.
6. Gunakan prosedur restore MySQL/MariaDB yang berlaku pada lingkungan tersebut. Jangan mengimprovisasi perintah `DROP DATABASE` pada sesi yang belum diverifikasi. Jika ragu, biarkan aplikasi berhenti dan lakukan pemulihan terkontrol dari backup.

## Verifikasi sesudah upgrade

- Script harus menyatakan upgrade selesai.
- Tiga tabel legacy (`halaman_objek`, `jenis_konten`, `kategori_data`) dan dua kolom legacy (`halaman.jenis_konten_id`, `item_konten.kategori_id`) tidak boleh tersisa.
- Jumlah akun dan Settings sebelum/sesudah harus sama.
- Jalankan PHPUnit pada database tes terpisah, bukan database aplikasi.
- Uji login Super Admin/Operator, Pengaturan, Page Editor, Library Objek, navigasi, dan halaman publik.
- Periksa hasil migrasi penempatan blok dan ringkasan kategori arsip.

## Ketentuan

- Patch yang sudah diterapkan pada lingkungan bersama tidak boleh diedit atau dijalankan ulang.
- Jangan menghapus backup sampai acceptance database selesai.
- Prosedur ini tidak menambah tabel/kolom aplikasi dan tidak mengubah model data.
- Tidak ada upgrade, restore, atau seeder database aplikasi yang dijalankan sebagai bagian dari perubahan kode ini.
