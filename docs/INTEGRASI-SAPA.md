# Integrasi Statistik SAPA

## Cakupan data

CMS hanya mengambil dan menyimpan statistik agregat dari action publik `ulasanPublik`:
- jumlah ulasan;
- rata-rata penilaian;
- jumlah ulasan untuk bintang 1 sampai 5.

Array `terbaru` dan seluruh isi ulasan individual sengaja diabaikan. Tidak ada token/admin credential yang digunakan.

## Pengaturan

Buka **Manager → Master → Pengaturan SAPA**:
- URL sumber boleh dikosongkan untuk memakai endpoint publik SAPA yang telah diberikan pemilik proyek.
- Timeout default 10 detik.
- TTL cache default 1.800 detik (30 menit), dapat diubah melalui `sapa_ttl`.
- Aktifkan **sapa_jadwal_aktif** agar pemanggilan terjadwal diizinkan.

URL kustom dibatasi ke HTTPS Google Apps Script pada path `/macros/s/.../exec`.

## Menjalankan sinkronisasi

Jalankan sekali secara manual dari direktori aplikasi:

```powershell
E:\xampp\php\php.exe E:\xampp\htdocs\ppid\spark sapa:sync --force
```

Untuk pembaruan otomatis, aktifkan **sapa_jadwal_aktif** lalu buat task Windows:
- Program: `E:\xampp\php\php.exe`
- Arguments: `E:\xampp\htdocs\ppid\spark sapa:sync`
- Start in: `E:\xampp\htdocs\ppid`
- Trigger: setiap **5 menit**.

Pada hosting Linux:

```cron
*/5 * * * * cd /path/to/ppid && php spark sapa:sync
```

**Penting:** interval 5 menit adalah frekuensi pemeriksaan cache, bukan frekuensi pasti pemanggilan SAPA. Command memeriksa `sapa_ttl` (default 1.800 detik/30 menit) dan melewati API selama snapshot sukses terakhir masih berlaku. Request publik/refresh browser hanya membaca database lokal. SAPA tidak disinkronkan otomatis jika `sapa_jadwal_aktif` nonaktif. TTL `0` menyebabkan setiap pemeriksaan mencoba sinkronisasi dan tidak disarankan untuk produksi. Lock mencegah dua proses SAPA berjalan bersamaan. `--force` melewati pemeriksaan jadwal dan TTL untuk pengujian atau sinkronisasi manual.

Jika task scheduler belum dipasang atau tidak berjalan, refresh halaman tidak memicu sinkronisasi; cache hanya berubah melalui sinkronisasi manual atau scheduler yang aktif.

## Ketahanan dan privasi

Hasil disimpan di `sapa_metrik`; setiap percobaan dicatat di `sapa_log_sinkron`. Jika API gagal, cache terakhir tidak dihapus dan halaman publik tetap menampilkan data terakhir. Waktu pembaruan terakhir ditampilkan pada slot statistik Landing Page.

Sinkronisasi menggunakan HTTPS, timeout terkonfigurasi, validasi struktur payload, dan tidak menyimpan respons mentah. Tidak ada perubahan schema database yang diperlukan.


## Kebijakan TTL

TTL dihitung dari percobaan sinkronisasi **terakhir yang sukses**, bukan dari percobaan gagal. Dengan demikian, kegagalan endpoint tidak memperpanjang masa berlaku snapshot lama dan tidak menghapus cache. Pengelola dapat memaksa sinkronisasi kapan pun menggunakan `--force`.
