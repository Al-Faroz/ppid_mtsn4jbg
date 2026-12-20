# Integrasi WordPress Matsafour

## Sumber dan batas akses

Sumber berita yang ditetapkan:
`https://matsafour.mtsn4jombang.sch.id/`

Konektor menggunakan endpoint baca publik WordPress REST API:
`/wp-json/wp/v2/posts`

Field yang diminta dibatasi pada ID, tanggal, judul, ringkasan, dan tautan. Konten HTML tidak dimasukkan ke halaman PPID; judul/ringkasan diubah menjadi teks biasa lalu di-escape saat ditampilkan. Tautan artikel harus HTTPS dan host harus tetap pada domain Matsafour.

## Cache dan pembaruan

Artikel disimpan ke `wp_cache_post`; riwayat percobaan disimpan ke `wp_log_sinkron`. Kegagalan endpoint tidak menghapus cache terakhir. Slot berita Landing Page hanya membaca cache lokal dan tidak menghubungi WordPress pada setiap kunjungan.

Pengaturan berada di **Manager → Master → Pengaturan WP**:
- `wp_base_url`: boleh dikosongkan untuk memakai alamat Matsafour bawaan.
- `wp_ttl`: masa berlaku cache dalam detik (default 900).
- `wp_timeout`: batas waktu permintaan (default 10 detik).
- `wp_jumlah_beranda`: jumlah artikel untuk Landing Page.

Jalankan sinkronisasi manual:

```powershell
E:\xampp\php\php.exe E:\xampp\htdocs\ppid\spark wordpress:sync --force
```

Untuk sinkronisasi berkala, jadwalkan perintah berikut setiap 30 menit melalui Windows Task Scheduler:
- Program: `E:\xampp\php\php.exe`
- Arguments: `E:\xampp\htdocs\ppid\spark wordpress:sync`
- Start in: `E:\xampp\htdocs\ppid`

Pada hosting Linux:

```cron
*/30 * * * * cd /path/to/ppid && php spark wordpress:sync
```

Perintah tanpa `--force` akan melewati sinkronisasi jika cache masih berada dalam masa berlaku `wp_ttl`.

## Batas verifikasi

Endpoint standar WordPress telah digunakan sebagai kontrak awal, tetapi akses API situs Matsafour belum dapat dikonfirmasi dari lingkungan pemeriksaan ini. Jalankan perintah manual setelah aplikasi ditarik ke lokal. Jika WordPress menonaktifkan REST API, memakai proteksi WAF, atau mengubah route, log sinkronisasi akan mencatat kegagalan dan berita lama tetap tampil.


## Gambar lokal per artikel

Admin dan Operator dapat mengganti gambar unggulan per artikel dari **Pengaturan WP → Gambar berita WordPress**. Pilih berkas gambar aktif dari Media Library, lalu simpan. Opsi kosong mengembalikan tampilan ke gambar unggulan asli dari Matsafour.

- Referensi disimpan pada `wp_cache_post.gambar_path_lokal` dalam format `/media/{id}`; file fisik tetap berada di `WRITEPATH/uploads/media` dan hanya disajikan melalui controller Media Library.
- Hanya file lokal aktif dengan MIME JPEG, PNG, GIF, atau WebP yang dapat dipilih.
- Gambar lokal mengungguli gambar WordPress pada dataset publik dan pilihan tersebut dipertahankan saat sinkronisasi metadata berikutnya.
- Penghapusan Media Library ditolak selama file masih dipakai artikel WordPress.
- Penyimpanan pilihan dan Audit Log berada dalam satu transaksi. Sinkronisasi mengunci baris artikel ketika membaca/mempertahankan pilihan gambar untuk menghindari race condition.
- Tidak ada path fisik atau URL upload yang diekspos ke publik.
