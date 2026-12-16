# 15 — Alur Kerja Repo, Lingkungan, dan Deploy

> Versi 2.3 · Pola kerja: lokal pasang CI4 → push ke GitHub → AI mengerjakan di repo → lokal pull, uji, push (K47).
> Perintah **lokal = PowerShell**; perintah **hosting = bash**. Jika sebuah perintah berbeda antar-sisi, tulis dua-duanya.

## 15.1 Pembagian peran

| Pelaku | Tugas |
|---|---|
| AI (di repo) | Menulis kode, `schema.sql`/patch, seeder, tes; memperbarui `STATUS.md`; bekerja di branch tahap |
| Kamu (lokal) | Pull, jalankan `db-reset` dan tes, cek manual di browser, merge ke `main`, deploy ke hosting |

## 15.2 Struktur repo

```
ppid/                      (akar CI4; di hosting = isi public_html, lihat file 06 §6.3)
├── AGENTS.md              (instruksi untuk AI; salin sebagai CLAUDE.md jika perlu)
├── STATUS.md
├── docs/                  (Master Dokumen 00–15, OPEN-QUESTIONS, CHANGELOG)
├── database/
│   ├── schema.sql
│   ├── vendor-shield.sql
│   └── patches/           (NNN_deskripsi.sql, setelah ada data di hosting)
├── scripts/
│   ├── update-dependencies.ps1
│   ├── export-vendor-schema.ps1
│   └── db-reset.ps1
├── app/  tests/  public/ ...
├── .env.example           (di-commit; salinan aman tanpa rahasia)
└── .env                   (TIDAK di-commit)
```

`.gitignore` minimal: `.env`, `vendor/`, `writable/*` (kecuali `.gitkeep`), `uploads/*` (kecuali `.gitkeep`), `*.log`, `/backup/`. Repo **private**.

Catatan: CI4 bawaan memakai folder `public/`; hosting hanya `public_html` (file 06 §6.3). AI memutuskan di Tahap 1 cara penyesuaiannya (mis. skrip `scripts/prepare-hosting.ps1` yang menyusun `index.php`/`.htaccess` produksi), dengan `.htaccess.local` dan `.htaccess.production` terpisah.

## 15.3 `AGENTS.md` (isi yang disarankan)

```
Proyek: CMS PPID MTsN 4 Jombang (CodeIgniter 4, PHP 8.2 untuk lokal; versi hosting diverifikasi terpisah).
Sebelum bekerja baca: docs/00-ringkasan-ai.md, STATUS.md, lalu file docs yang relevan.
Patuhi larangan di docs/09-*.md dan aturan R-01…R-14.
Skema = database/schema.sql + database/patches/*.sql. DILARANG membuat migrasi CI4.
SQL harus jalan di MySQL (lokal) dan MariaDB (hosting): ikuti docs/12 §12.9.
Perintah lokal = PowerShell; perintah hosting = bash.
Bekerja di branch tahap (mis. tahap-1-fondasi), jangan commit ke main.
Setiap perubahan disertai tes PHPUnit; jalankan vendor\bin\phpunit bila punya terminal.
Akhiri dengan: ringkasan perubahan, langkah uji manual, dan STATUS.md yang diperbarui.
Jangan commit .env, vendor/, writable/, uploads/. Jangan menyimpan rahasia di repo.
Jika ada hal tidak jelas: pakai keputusan di docs/08; jika tidak ada, pakai default paling sederhana
yang tidak melanggar larangan, dan catat di STATUS.md. Bertanya hanya untuk data yang tidak mungkin diketahui AI.
```

## 15.4 Tahap 0 — Cek lingkungan

**Lokal (PowerShell):**

```powershell
php -v
composer -V
git --version
mysql --version        # jika tidak dikenali: & "C:\path\ke\mysql\bin\mysql.exe" --version
php -m | Select-String -Pattern "intl|mbstring|curl|gd|mysqli|openssl|fileinfo|zip"
```

**Hosting (terminal bash):**

```bash
php -v
composer -V
git --version
mysql --version
php -m | grep -Ei "intl|mbstring|curl|gd|mysqli|openssl|fileinfo|zip"
```

Catat hasilnya di `STATUS.md` (Catatan lingkungan). Jika `composer` atau `git` tidak ada di hosting, deploy memakai unggah manual (§15.8, opsi B).

## 15.5 Pemasangan awal lokal (sekali)

```powershell
composer create-project codeigniter4/appstarter ppid
cd ppid
git init
git remote add origin <url-repo-github>
Copy-Item env .env          # lalu isi baseURL dan kredensial DB lokal
git add . ; git commit -m "CI4 awal" ; git push -u origin main
```

(Gunakan `;` bukan `&&` agar jalan di Windows PowerShell 5.1.) Setelah itu AI bekerja di repo.

## 15.6 Skrip fondasi database dan dependensi

Jalankan dari root repository. `.env` lokal tidak pernah ditimpa oleh skrip.

**Pertama kali setelah checkout Tahap 1:**

```powershell
.\scripts\update-dependencies.ps1
.\scripts\export-vendor-schema.ps1
.\scripts\db-reset.ps1
.\scripts\db-reset.ps1 -Test
```

- `update-dependencies.ps1` menyelaraskan `composer.lock` dengan `composer.json` untuk Shield, Settings, dan HTMLPurifier.
- `export-vendor-schema.ps1` menjalankan migrasi resmi Shield/Settings pada database lokal yang masih kosong, lalu mengekspor tabel paket menjadi `database/vendor-shield.sql`. Database harus kosong sebelum langkah ini.
- `db-reset.ps1` membangun ulang **hanya database yang disebutkan** dari `vendor-shield.sql` + `schema.sql`, lalu menjalankan `DatabaseSeeder`. Default target `ppid`; opsi `-Test` hanya menargetkan `ppid_test` dan tidak menjalankan seeder.
- Kredensial koneksi dibaca dari `.env`/variabel lingkungan. Password database dapat diberikan melalui `$env:MYSQL_PWD`; jangan menaruhnya di repository.

Skrip reset bersifat destruktif terhadap tabel di database target. Pastikan nama database benar sebelum menjalankannya.

## 15.7 Rutinitas lokal setiap kali pull

```powershell
git fetch ; git checkout tahap-N-nama ; git pull
composer install
.\scripts\db-reset.ps1
.\scripts\db-reset.ps1 -Test
vendor\bin\phpunit
php spark serve
```

Jika `composer.json` berubah, jalankan `scripts\update-dependencies.ps1` sebelum `composer install`. Jika file `vendor-shield.sql` belum ada pada instalasi awal, jalankan `scripts\export-vendor-schema.ps1` satu kali sebelum reset.

Lalu: (1) jalankan kriteria selesai tahap (file 10 §10.4) dan skenario manual §10.7; (2) lihat diff: cari hardcode menu/kategori/tahun, form internal, `.env`/rahasia ter-commit, SQL khusus satu server (file 09 nomor 1–7, 38–39); (3) lolos → merge ke `main`; gagal → tempel pesan error/tes gagal ke AI di branch yang sama.

Aturan branch: satu branch per tahap (Tahap 4 dipecah: halaman → objek → item konten → upload/Drive); jangan edit file yang sama di lokal saat AI sedang bekerja di branch itu.

## 15.8 Deploy ke hosting

**Opsi A — hosting punya Git dan Composer (bash):**

```bash
cd ~/public_html                      # sesuaikan
git pull origin main
composer install --no-dev -o
# hanya jika ada patch baru:
mysql -u USER -p NAMA_DB < database/patches/NNN_deskripsi.sql
```

Setup pertama: buat DB (MariaDB) → impor `database/vendor-shield.sql` dan `database/schema.sql` → `php spark db:seed DatabaseSeeder` (sekali) → siapkan `.env` production → uji akses file sensitif (file 06 §6.3 butir 5, termasuk `/.git/config`).

**Opsi B — tanpa Git/Composer di hosting:** di lokal jalankan `composer install --no-dev -o`, lalu unggah kode + `vendor/` (zip lewat File Manager). `.env` dan `.htaccess.production` diatur manual di hosting.

Aturan umum deploy: `.env` hosting tidak ikut repo; backup manual (file 06 §6.7) **sebelum** menjalankan patch; patch dijalankan satu kali dan tidak diedit lagi.
