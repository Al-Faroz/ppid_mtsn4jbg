> **ARSIP SPESIFIKASI v2.4:** Dokumen ini dipertahankan untuk riwayat dan bahan audit. Jika berbeda dengan [MASTER-CMS-v3.0.md](MASTER-CMS-v3.0.md), Master v3.0 yang berlaku. Jangan implementasikan ketentuan di sini tanpa rekonsiliasi terhadap v3.0.

# 06 — Aturan Teknis

> Versi 2.1 · Daftar larangan: file 09 (tidak diulang).

## 6.1 Environment

| Komponen | Persyaratan |
|---|---|
| PHP | **8.2** (lokal; XAMPP CLI 8.2.12). Versi hosting diverifikasi terpisah sebelum deploy. |
| Ekstensi PHP | intl, mbstring, json, curl, gd atau imagick, mysqli, openssl, fileinfo, zip |
| Database | Lokal **MariaDB 10.4.32**, hosting **MariaDB**; skema mengikuti kompatibilitas file 12 §12.9; minimal MariaDB 10.4+ / MySQL 5.7+, `utf8mb4` (OQ-18) |
| Web server | Apache + `.htaccess` (mod_rewrite) |
| Composer | 2.5+ |
| Terminal | Lokal: **PowerShell**; hosting: terminal bash (file 15) |
| HTTPS | Wajib (cookie `Secure`) |
| Timezone / locale | `Asia/Jakarta` / `id` |

## 6.2 Pustaka

### Composer

| Pustaka | Kegunaan | Wajib |
|---|---|---|
| `codeigniter4/shield` | Autentikasi + grup (RBAC) | Ya |
| `codeigniter4/settings` | Setting key-value (dependensi Shield) | Ya |
| `ezyang/htmlpurifier` | Sanitasi rich text | **Ya** |
| `symfony/dom-crawler` | Hanya jika SAPA tanpa API | Opsional |

Tidak dipakai: elFinder, captcha, simpleimage, sql2migration, Redis/Memcached.

### Frontend/Admin (OQ-17)

| Kebutuhan | Pilihan |
|---|---|
| Frontend | Bootstrap 5.3 + Bootstrap Icons |
| Admin | Sneat Free (Bootstrap 5) |
| Rich text | TinyMCE self-hosted (tanpa API key) |
| Tabel data | DataTables (BS5, server-side di admin; client/server di frontend sesuai jumlah data) |
| Grafik | Chart.js 4 |
| Kalender | FullCalendar 6 (desktop) + tampilan list (mobile) |

Aset diletakkan lokal di `assets/` (bukan CDN) agar tidak bergantung pihak ketiga.

## 6.3 Struktur Folder Shared Hosting (OQ-16: final — hanya `public_html`)

Hosting tidak menyediakan folder di luar `public_html`, sehingga **seluruh aplikasi berada di dalam `public_html/`** dan keamanannya dijaga berlapis lewat `.htaccess`.

```
public_html/
├── app/            (+ .htaccess: tolak semua akses)
├── writable/       (+ .htaccess: tolak semua akses)
├── vendor/         (+ .htaccess: tolak semua akses)
├── .env
├── index.php       (isi public/index.php, path disesuaikan)
├── assets/
├── uploads/        (dapat ditulis; .htaccess blokir eksekusi PHP)
└── .htaccess       (rewrite ke index.php + blokir file sensitif)
```

Lapisan perlindungan (semua **wajib**):

1. `.htaccess` di akar: blokir `.env`, `*.log`, `*.sql`, `composer.json`, `composer.lock`, `.git*`, dan semua file dotfile.
2. `.htaccess` di `app/`, `writable/`, `vendor/`: `Require all denied` (Apache 2.4) dengan fallback `Order allow,deny` / `Deny from all`.
3. `.htaccess` di `uploads/`: blokir eksekusi `*.php`, `*.phtml`, `*.phar`.
4. `.env`: izin file 600/640 bila hosting mengizinkan; berisi `CI_ENVIRONMENT=production`.
5. **Uji wajib** (Tahap 1 dan Tahap 12): akses langsung ke `/.env`, `/app/Config/App.php`, `/writable/logs/`, `/vendor/autoload.php`, `/composer.json`, `/.git/config` harus 403/404. Jika ada yang bisa dibuka, deploy dihentikan.
6. Backup disimpan di `writable/backup/` yang terkunci (bukan di `uploads/`).

## 6.4 Penyesuaian Shared Hosting

- `index.php`: ubah path `APPPATH`, `WRITEPATH`, `FCPATH`; `app/Config/Paths.php` sesuaikan `systemDirectory` dan `writableDirectory`.
- `.htaccess`: rewrite ke `index.php`, blokir file sensitif, blokir eksekusi PHP di `uploads/`.
- `.env` (contoh kunci): `CI_ENVIRONMENT=production`, `app.baseURL`, `app.forceGlobalSecureRequests=true`, `database.default.hostname/database/username/password/DBDriver=MySQLi/charset=utf8mb4`, `encryption.key`.

## 6.5 Cache

- WP API: file cache CI4, TTL Setting (default 900 detik).
- Gambar WP: `uploads/wp-cache/`, maks 800 px.
- Sitemap: cache dengan TTL.
- Tanpa Redis/Memcached.

## 6.6 Timeout & Error Handling

- WP API dan SAPA: timeout 10 detik.
- Error production: tidak tampil ke publik, dicatat di `writable/logs/`.
- API down: fallback ke cache lama → empty state.

## 6.7 Backup (manual)

- Super Admin klik **Backup**: ekspor SQL (via PHP) + arsip `uploads/` (zip).
- Jika `uploads/` besar dan batas waktu eksekusi hosting tidak cukup, backup file dipecah per folder; file hasil disimpan di `writable/backup/` (tidak bisa diakses web) lalu diunduh.
- Tidak ada backup otomatis, tidak ada notifikasi.

## 6.8 Web-cron

- Sinkronisasi SAPA terjadwal memakai URL: `/cron/sapa/{token}` yang dipanggil layanan web-cron.
- Token dari Setting (`sapa_token_cron`), dibandingkan dengan `hash_equals`; salah token → 404.
- Tanpa cron shell.
