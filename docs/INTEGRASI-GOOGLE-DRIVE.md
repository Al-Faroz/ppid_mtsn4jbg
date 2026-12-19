# Integrasi Album Foto Google Drive

## Cara kerja

- Super Admin dan Operator mengelola daftar sumber folder pada **Manager → Sumber Folder Drive**.
- Satu sumber ditulis per baris dengan format `kode|nama|folder_id`.
- Folder harus dibagikan kepada **Siapa saja yang memiliki link — Viewer** (`anyone: reader`). Foto dengan izin tersebut otomatis memenuhi syarat tampil setelah sinkronisasi.
- Objek Album Foto memilih sumber berdasarkan kode; pengguna tidak memasukkan folder ID bebas pada Objek.
- Sinkronisasi manual tersedia pada form edit Objek Album Foto.
- Sinkronisasi terjadwal menjalankan seluruh sumber terdaftar melalui perintah `php spark drive:sync-albums`.
- Kegagalan API tidak menghapus snapshot terakhir. Foto yang sudah dipindah/dihapus atau kehilangan izin publik akan dikeluarkan dari album setelah snapshot sinkronisasi berhasil.

## Menjadwalkan sinkronisasi

Jadwalkan perintah berikut setiap 30 menit pada server atau Windows Task Scheduler:

```powershell
php spark drive:sync-albums
```

Gunakan working directory repository aplikasi agar CodeIgniter memuat konfigurasi dan file `.env` yang benar. Jalankan dengan akun OS khusus aplikasi yang memiliki izin membaca file kredensial Service Account.

## Kredensial

Set environment variable `PPID_GOOGLE_DRIVE_SERVICE_ACCOUNT_FILE` ke path absolut file JSON Service Account yang disimpan di luar repository dan di luar web root. Jangan menaruh file kredensial di `app`, `public`, `writable`, folder Git, atau lampiran publik.

Service Account harus diberi akses Viewer pada folder Drive yang diperlukan. Scope API tetap read-only. Jangan menyalin private key ke Settings CMS, database, log, atau Git.

## Catatan operasional

- Perintah mengembalikan exit code gagal bila setidaknya satu sumber gagal; ini memungkinkan Task Scheduler/monitoring mendeteksi masalah.
- Status setiap sumber dicatat pada `drive_album_sync_log`.
- Foto publik ditampilkan langsung dari URL thumbnail dan URL tampilan yang dinormalisasi dari API Drive.
- CI menguji alur menggunakan transport mock. Pengujian koneksi Drive sungguhan, kredensial aktual, dan browser production tetap merupakan acceptance lingkungan.
