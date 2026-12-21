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

Untuk pembaruan otomatis, jadwalkan command setiap **5 menit** melalui Windows Task Scheduler:
- Program: `E:\xampp\php\php.exe`
- Arguments: `E:\xampp\htdocs\ppid\spark wordpress:sync`
- Start in: `E:\xampp\htdocs\ppid`
- Trigger: setiap 5 menit.

Pada hosting Linux:

```cron
*/5 * * * * cd /path/to/ppid && php spark wordpress:sync
```

**Penting:** interval 5 menit adalah frekuensi pemeriksaan cache, bukan frekuensi pasti pemanggilan WordPress. Command membaca `wp_ttl` (default 900 detik/15 menit) dan melewati API jika snapshot masih berlaku. Request publik/refresh browser hanya membaca database lokal. TTL 0 membuat setiap pemeriksaan mencoba API dan tidak disarankan untuk produksi. Lock sinkronisasi mencegah proses WordPress berjalan bersamaan.

Jika task scheduler belum dipasang atau tidak berjalan, refresh halaman tidak memicu sinkronisasi; cache hanya berubah melalui sinkronisasi manual atau scheduler yang aktif.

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
\n\n## Embed HTML: pembacaan berita melalui PPID\n\nEmbed HTML tidak dapat melakukan `fetch()` langsung ke WordPress karena iframe tetap diisolasi (`connect-src 'none'`). Untuk berita, gunakan bridge postMessage yang dipasang pada shell publik PPID. Bridge membaca endpoint same-origin `/api/public/wordpress-news`, yang hanya mengeluarkan snapshot dari `wp_cache_post`; endpoint tidak melakukan request upstream saat pengunjung membuka halaman.\n\nKontrak request dari iframe: `postMessage({type: 'ppid:wordpress-news:request', requestId, params: {page, per_page, search}}, '*')`. Balasan menggunakan `type: 'ppid:wordpress-news:response'`, `requestId`, dan `payload`. `per_page` maksimum 24; `search` maksimum 100 karakter. HTML harus tetap berjalan di iframe sandbox tanpa `allow-same-origin`.\n