# 09 — Deployment & Infrastructure

**Versi:** 0.3.0-draft | **Tahap:** 5 — Infrastruktur, keamanan, dan pengujian  
**Status:** Rancangan operasional V1 untuk XAMPP lokal dan target cPanel 138.0.46 Apache/LiteSpeed. Bukan bukti deployment aktual.  
**Batas:** Hosting, domain, provider, paket, dan konfigurasi akun dikelola pemilik. CMS LT tidak mensyaratkan VPS, root, Nginx, SSH, cron, atau Node.js di server produksi.

## 1. Sasaran deployment

- Runtime: PHP 8.2 compatibility floor untuk XAMPP lokal; PHP 8.4.1+ direkomendasikan pada production (PHP 8.5 preferred bila tersedia). CI4 4.7.7 membutuhkan PHP 8.2+; PHP 8.2 upstream security support berakhir 31 Desember 2026.
- Database rancangan: MySQL 8.4 LTS, InnoDB, utf8mb4. Versi hosting wajib diperiksa; jika berbeda, jalankan compatibility test sebelum migration.
- Web server: Apache atau LiteSpeed melalui cPanel.
- HTTPS wajib.
- Frontend: Vite dibangun pada workstation/CI; server hanya menyajikan asset hasil build.
- Media: filesystem persisten melalui Storage Adapter; file privat tidak berada di public webroot.
- Embed HTML disajikan dari origin/subdomain terpisah dengan TLS, sandbox, dan CSP; bila origin terisolasi belum tersedia, Embed HTML tidak diaktifkan di production.
- Satu modular monolith; management dan public dipisahkan pada route, filter, layout, session, cache, dan policy.

## 2. Diagram konteks deployment

~~~mermaid
flowchart TB
  subgraph CLIENT["Client / Internet"]
    B["Browser Pengelola"]
    V["Browser Pengunjung"]
  end
  subgraph HOST["Akun Hosting cPanel 138.0.46 — dikelola pemilik"]
    TLS["DNS + TLS / HTTPS"]
    WEB["Apache / LiteSpeed"]
    PUB["Document Root: public/"]
    PHP["PHP 8.2+ + CI4 Application"]
    DB[("MySQL Database")]
    FS[("Persistent Media Storage")]
    LOG["Application / Web Error Logs"]
  end
  EXT["External Providers: Google Drive / YouTube"]
  EMBED["Isolated Embed HTML Origin / Subdomain + TLS"]
  BUILD["Workstation / CI Build: Composer + Vite"]
  BACKUP["Backup Destination terpisah"]
  B --> TLS
  V --> TLS
  TLS --> WEB
  WEB --> PUB
  PUB --> PHP
  PHP --> DB
  PHP --> FS
  PHP --> EXT
  PHP --> EMBED
  PHP --> LOG
  BUILD -->|"release artifact"| PUB
  DB -->|"backup"| BACKUP
  FS -->|"coordinated media backup"| BACKUP
~~~

## 3. Batas direktori dan web exposure

Struktur konseptual:

~~~text
account-home/
├── app/                 # source aplikasi, tidak public
├── vendor/              # dependency PHP, tidak public
├── writable/            # cache, session, logs, temp
├── storage/media/       # media privat/persisten
├── .env                 # secret/config, tidak public
└── public_html/         # hanya isi folder public CI4
    ├── index.php
    ├── .htaccess
    └── assets/build/    # hasil build Vite
~~~

Jika cPanel mengizinkan custom document root, arahkan domain ke folder public CI4. Jika tidak, letakkan source, .env, vendor, writable, dan storage di luar public_html; salin hanya isi folder public ke document root dan sesuaikan bootstrap path secara terkontrol. Jangan meletakkan seluruh project di public_html lalu mengandalkan deny rules sebagai satu-satunya perlindungan.

## 4. Environment

| Environment | Tujuan | Data | Akses |
|---|---|---|---|
| Local development | Implementasi/debugging | Fixture sintetis | Developer |
| Automated test | Unit/integration/DB test | Database test terisolasi | CI/developer |
| Staging (bila tersedia) | Release rehearsal/acceptance | Sintetis atau tersanitasi | Penguji terbatas |
| Production | Website aktif | Data resmi | Pengelola berwenang |

Environment memiliki database, secret, base URL, dan storage terpisah. Test destruktif tidak boleh menyentuh production. Production tidak memuat test fixture atau konten dummy. Jika staging tidak tersedia, lakukan rehearsal lokal dengan versi PHP/database yang mendekati target dan catat gap.

## 5. Build dan release artifact

1. Pastikan branch/commit rilis telah ditinjau.
2. Install dependency dari lockfile; jangan update spontan saat release.
3. Jalankan lint, static checks, automated tests, dan production build.
4. Jalankan Composer install production dengan no-dev dan optimize-autoloader pada lingkungan build yang memenuhi PHP platform requirement aplikasi; target local compatibility PHP 8.2 dan production PHP 8.4.1+ direkomendasikan. Jika Composer tersedia di hosting, instalasi dapat dilakukan di sana; jika tidak, unggah vendor hasil build kompatibel.
5. Jalankan npm ci dan npm run build di workstation/CI; upload output Vite saja, bukan Node runtime.
6. Catat commit SHA, versi PHP, lockfile, migration version, dan checksum artifact.
7. Jangan masukkan .env, secret, dump database, atau data pribadi ke artifact/repository.

Perintah tersebut adalah rancangan pipeline; script aktual disesuaikan dengan manifest dan konfigurasi aplikasi saat implementasi.

## 6. Prosedur deployment cPanel
Target versi control panel yang ditetapkan pemilik adalah **cPanel 138.0.46**. Versi panel tidak menjamin PHP, MySQL/MariaDB, extension, atau fitur akun tertentu; ketersediaan paket ditentukan provider/administrator hosting. CMS LT tidak mengambil alih pengelolaan hosting.

### Preflight
- Pastikan PHP web dan CLI (jika tersedia) memenuhi compatibility floor PHP 8.2 dan extension yang diperlukan; production direkomendasikan PHP 8.4.1+ karena PHP 8.2 berakhir security support 31 Desember 2026.
- Periksa versi MySQL, InnoDB, charset/collation, ukuran database, disk quota, dan izin direktori.
- Pastikan HTTPS aktif dan domain mengarah ke document root yang benar.
- Siapkan origin/subdomain khusus Embed HTML dengan TLS terpisah; jika tidak tersedia, nonaktifkan jenis Embed HTML di production.
- Buat backup database dan media yang konsisten; pastikan backup dapat dibaca.
- Tinjau migration dan backward compatibility.

### Release
- Unggah artifact ke direktori release baru atau siapkan salinan release saat ini.
- Pertahankan .env dan storage persisten di luar artifact.
- Jalankan migration melalui CLI yang tersedia atau prosedur SQL terkontrol; jangan menjalankan migration otomatis pada setiap request.
- Aktifkan release melalui mekanisme yang didukung hosting.
- Bersihkan cache setelah perubahan konfigurasi/migration yang relevan.
- Verifikasi halaman publik, login admin, akses media, dan error log.

### Post-release
- Jalankan smoke test pada Test Case Register.
- Pantau error log dan kegagalan integrasi.
- Catat commit, waktu, migration, operator, dan hasil smoke test.
- Jika smoke test kritis gagal, rollback aplikasi. Restore data hanya setelah mempertimbangkan kompatibilitas schema/data.

## 7. Migration dan rollback

- Migration memiliki ID berurutan, up/down bila aman, dan diuji pada database test.
- Hindari destructive migration bersamaan dengan perubahan kode yang belum kompatibel.
- Gunakan pola expand → migrate data → switch code → contract untuk perubahan besar.
- Backup database sebelum migration destructive.
- Rollback kode tidak otomatis berarti rollback database aman.
- Untuk migration irreversible, siapkan restore teruji atau forward-fix.

## 8. Backup dan restore

Komponen wajib: database, media persisten, konfigurasi/secret secara aman, metadata release dan migration.

**Rekomendasi awal untuk persetujuan:** backup database harian dan backup media harian/incremental sesuai kemampuan hosting; salinan disimpan terpisah dari akun hosting. RPO 24 jam dan RTO 8 jam adalah usulan awal, bukan SLA yang disetujui.

Restore drill membuktikan database dapat dipulihkan ke environment terisolasi, media dan relasi konsisten, aplikasi membaca hasil restore, login/public/media smoke test lulus, dan waktu pemulihan dicatat.

## 9. Monitoring dan operasional

- Log mencatat timestamp, level, correlation/request ID, modul, outcome; jangan catat password, token, session ID, atau isi sensitif.
- Error publik aman; detail teknis hanya di log private.
- Pantau disk quota, ukuran DB, error rate, kegagalan integrasi, dan hasil backup.
- Rotasi log agar tidak memenuhi quota.
- Health check tidak membocorkan versi, path, secret, atau konfigurasi.
- Fitur inti tidak bergantung cron. Scheduled task di masa depan harus memiliki fallback atau dicatat sebagai perubahan kebutuhan hosting.

## 10. Risiko deployment

| Risiko | Kontrol |
|---|---|
| Source/.env terekspos | Document root hanya public; uji URL sensitif menghasilkan 403/404 |
| PHP web/CLI berbeda | Catat versi; build/deploy pada platform PHP 8.2 |
| DB hosting tidak sesuai | Compatibility test sebelum migration |
| Upload hilang saat release | Storage persisten di luar release directory |
| Backup tidak lengkap | Backup DB + media dan restore drill |
| Quota penuh | Monitoring disk/database dan batas upload |
| Migration gagal | Backup, preflight, rollback plan |
| Asset hilang | Build manifest dan smoke test asset |
| Provider outage | Timeout, retry terbatas, fallback, status error eksplisit |

## 11. Checklist go-live

- [ ] HTTPS aktif dan HTTP diarahkan ke HTTPS.
- [ ] Document root hanya mengekspos public/.
- [ ] .env, vendor, app, writable, dan media privat tidak dapat diakses web.
- [ ] PHP 8.2 dan extension sesuai.
- [ ] Versi DB, engine, charset terverifikasi.
- [ ] Dependency dan asset build berasal dari lockfile/commit tercatat.
- [ ] Debug toolbar, profiler, display_errors, dan test route nonaktif.
- [ ] Admin bootstrap aman; tidak ada password default.
- [ ] Backup database + media berhasil dan restore pernah diuji.
- [ ] Smoke test publik, auth, permission, editor, media, integrasi lulus.
- [ ] Prosedur incident dan rollback tersedia.

## 12. Batas bukti

Target control panel yang ditetapkan adalah cPanel 138.0.46; belum ada akun hosting aktual yang diperiksa, DNS/TLS yang dikonfigurasi, deployment, backup, restore drill, atau monitoring aktual yang dijalankan.
