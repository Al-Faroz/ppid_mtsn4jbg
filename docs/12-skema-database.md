> **ARSIP SPESIFIKASI v2.4:** Dokumen ini dipertahankan untuk riwayat dan bahan audit. Jika berbeda dengan [MASTER-CMS-v3.0.md](MASTER-CMS-v3.0.md), Master v3.0 yang berlaku. Jangan implementasikan ketentuan di sini tanpa rekonsiliasi terhadap v3.0.

# 12 — Skema Database

> **Status:** v2.4 — skema konseptual diselaraskan dengan editor CMS. Perubahan aktual tetap memerlukan revisi `database/schema.sql`/patch sesuai §12.7; dokumen ini sendiri tidak mengubah database.
> Istilah mengikuti Master Dokumen (Bahasa Indonesia). Pengecualian: kolom standar CI4 (`created_at`, `updated_at`, `deleted_at`) dan tabel milik Shield/Settings.

## 12.1 Konvensi

- Engine **InnoDB**, charset **utf8mb4**, collation `utf8mb4_unicode_ci`.
- Versi minimal: **MariaDB 10.4+ / MySQL 5.7+**. Kolom berisi JSON memakai tipe **LONGTEXT** (bukan tipe `JSON`), di-cast di Model CI4 (`json-array`/`json`); isinya tidak pernah difilter lewat SQL.
- Primary key: `id INT UNSIGNED AUTO_INCREMENT`. Foreign key: `ON DELETE RESTRICT`.
- **Soft delete** (`deleted_at DATETIME NULL`) hanya pada tabel bertanda ✂. Hapus permanen hanya Super Admin.
- Timezone aplikasi `Asia/Jakarta`, locale `id`.
- Kolom `dibuat_oleh` / `diubah_oleh` = `users.id` (Shield), boleh NULL.

## 12.2 Diagram relasi (teks)

```
jenis_konten (metadata legacy; bukan aturan runtime) ── halaman ──< halaman_objek >── objek >── jenis_objek
                    │                              │
                    │                              └──< item_konten >── kategori_data
                    │                                        │    └─── tahun
                    │                                        └─── file
menu ──< sub_menu >── halaman          (menu.halaman_id hanya untuk menu tanpa sub-menu)
struktur_organisasi ──> file (foto)
users (Shield) ──< log_audit
redirect, indeks_pencarian, wp_cache_post, sapa_metrik, *_log_sinkron  (berdiri sendiri)
```

## 12.3 Keputusan penyimpanan objek

- Isi objek disimpan di kolom **LONGTEXT (berisi JSON)** `objek.data`; konfigurasi default di `objek.konfigurasi`; override per halaman di `halaman_objek.konfigurasi_override`.
- Hanya **Datatable** dan **Kalender** menjadi jenis kontainer yang menyimpan baris pada `item_konten`; “Daftar Pengumuman” adalah nama/konteks kumpulan Datatable. File Dokumen bukan kontainer dan tersimpan sebagai lampiran opsional `item_konten.file_id`.
- Profil Datatable `dengan_dokumen` mewajibkan file pada setiap item yang dipublish; `tanpa_dokumen` tidak menampilkan input file. Aturan wajib ini divalidasi di aplikasi, bukan constraint skema.
- Filter kategori/tahun, profil lampiran, mode aksi, dan opsi tampilan disimpan di konfigurasi Objek; file 11 memberi nilai awal yang bisa diubah.
- Pencarian memakai tabel terpisah **`indeks_pencarian`** (bukan LIKE ke JSON atau file cache).

## 12.4 Tabel

### Registry (di-seed, diubah developer)

`jenis_konten` dan `halaman.jenis_konten_id` tetap dipertahankan sementara sebagai metadata pemetaan/kompatibilitas lama. Nilai `objek_diizinkan`, `butuh_file`, dan kolom sejenis tidak boleh menjadi pembatas editor atau validasi runtime. Penghapusan tabel/kolom hanya dilakukan pada perubahan skema terencana yang memeriksa dependensi dan data, memperbarui `schema.sql`, serta menyediakan patch SQL; tidak dilakukan sebagai bagian dari pembaruan dokumen ini.

```
jenis_konten
  id, kode VARCHAR(30) UNIQUE, nama VARCHAR(100), template_render VARCHAR(100),
  objek_diizinkan LONGTEXT            -- array legacy; tidak membatasi editor
  butuh_file TINYINT(1), butuh_kategori TINYINT(1), butuh_tahun TINYINT(1),
  sumber_data VARCHAR(30)         -- internal|wp_api|sapa|drive|link_eksternal
  aktif TINYINT(1) DEFAULT 1, created_at, updated_at

jenis_objek
  id, kode VARCHAR(30) UNIQUE, nama VARCHAR(100), template_render VARCHAR(100),
  skema_field LONGTEXT, konfigurasi_default LONGTEXT,
  kontainer TINYINT(1) DEFAULT 0  -- 1 = hanya Datatable/Kalender menampung item_konten
  aktif TINYINT(1) DEFAULT 1, created_at, updated_at
```

### Konten

```
halaman ✂
  id, kode VARCHAR(10) NULL       -- kode Excel, mis. 4.A
  judul VARCHAR(200), slug VARCHAR(200) UNIQUE,
  jenis_konten_id FK,               -- metadata pemetaan legacy; bukan aturan runtime
  template VARCHAR(50) DEFAULT 'default',
  ringkasan TEXT NULL,            -- pengantar halaman, tampil di bawah judul; juga bahan SEO default
  status ENUM('draft','publish') DEFAULT 'draft',
  is_mockup TINYINT(1) DEFAULT 0,
  meta_title VARCHAR(200), meta_description VARCHAR(300), meta_keywords VARCHAR(300),
  og_file_id FK NULL, canonical_url VARCHAR(255), robots VARCHAR(50),
  dibuat_oleh, diubah_oleh, created_at, updated_at, deleted_at
  INDEX (status, deleted_at)

objek ✂
  id, jenis_objek_id FK, nama VARCHAR(150),   -- label internal admin
  data LONGTEXT, konfigurasi LONGTEXT NULL,   -- keduanya berisi JSON
  aktif TINYINT(1) DEFAULT 1, is_mockup TINYINT(1) DEFAULT 0,
  dibuat_oleh, diubah_oleh, created_at, updated_at, deleted_at

halaman_objek                      -- referensi halaman–objek (BUKAN salinan)
  id, halaman_id FK, objek_id FK, urutan SMALLINT, aktif TINYINT(1) DEFAULT 1,
  konfigurasi_override LONGTEXT NULL,   -- JSON untuk override tampilan per Halaman
  created_at, updated_at
  UNIQUE (halaman_id, objek_id), INDEX (halaman_id, urutan)

item_konten ✂                      -- baris dokumen / pengumuman / agenda
  id, objek_id FK,                 -- objek kontainer pemilik
  kategori_id FK NULL, tahun_id FK NULL,
  judul VARCHAR(255), slug VARCHAR(255) UNIQUE,
  ringkasan TEXT NULL, isi MEDIUMTEXT NULL,      -- isi = rich text (halaman detail)
  file_id FK NULL,
  tanggal DATE NULL, tanggal_selesai DATE NULL, lokasi VARCHAR(255) NULL,  -- agenda
  dasar_pengecualian TEXT NULL,                  -- DIK, opsional (K21, OQ-12)
  urutan INT DEFAULT 0,
  status ENUM('draft','publish') DEFAULT 'draft',
  dibuat_oleh, diubah_oleh, created_at, updated_at, deleted_at
  INDEX (objek_id, status, deleted_at), INDEX (kategori_id), INDEX (tahun_id), INDEX (judul)
```

### Taxonomy & File

```
kategori_data ✂
  id, nama VARCHAR(100), slug VARCHAR(100) UNIQUE, urutan INT, aktif TINYINT(1),
  created_at, updated_at, deleted_at
  -- seed: Berkala, Serta Merta, Setiap Saat, Dikecualikan

tahun ✂
  id, tahun SMALLINT UNIQUE, aktif TINYINT(1), created_at, updated_at, deleted_at
  -- seed: 2026

file ✂
  id, jenis ENUM('drive','lokal'), judul VARCHAR(200),
  drive_file_id VARCHAR(100) NULL, drive_url VARCHAR(500) NULL,
  view_url VARCHAR(500) NULL, download_url VARCHAR(500) NULL, mime_type VARCHAR(100) NULL,
  path_lokal VARCHAR(255) NULL, lebar INT NULL, tinggi INT NULL, ukuran_byte INT NULL,
  teks_alt VARCHAR(255) NULL,
  status_link ENUM('belum_dicek','ok','mati') DEFAULT 'belum_dicek', dicek_pada DATETIME NULL,
  dibuat_oleh, created_at, updated_at, deleted_at
```

### Navigasi

```
menu ✂
  id, kode VARCHAR(5), nama VARCHAR(100),
  halaman_id FK NULL,              -- hanya untuk menu TANPA sub-menu (Beranda, Regulasi)
  urutan INT, aktif TINYINT(1) DEFAULT 1, created_at, updated_at, deleted_at

sub_menu ✂
  id, menu_id FK, kode VARCHAR(5), nama VARCHAR(150), halaman_id FK,
  urutan INT, aktif TINYINT(1) DEFAULT 1, created_at, updated_at, deleted_at
```

Menu/sub-menu **tidak punya slug sendiri**. URL publik = `/{halaman.slug}` (OQ-02).

### Struktur organisasi

```
struktur_organisasi ✂
  id, parent_id FK(self) NULL, jabatan VARCHAR(150), nama VARCHAR(150),
  urutan INT, foto_file_id FK NULL,
  tampil_profil TINYINT(1) DEFAULT 0, ringkasan_profil TEXT NULL,
  aktif TINYINT(1) DEFAULT 1, is_mockup TINYINT(1) DEFAULT 0,
  created_at, updated_at, deleted_at
```

### Sistem

```
redirect
  id, dari_path VARCHAR(255) UNIQUE, ke_path VARCHAR(255), kode_http SMALLINT DEFAULT 301, created_at

indeks_pencarian
  id, tipe ENUM('halaman','item','wp'), entitas_id INT UNSIGNED,
  judul VARCHAR(255), ringkasan TEXT NULL, isi MEDIUMTEXT NULL,
  url_path VARCHAR(255), tanggal DATETIME NULL, aktif TINYINT(1) DEFAULT 1, updated_at
  UNIQUE (tipe, entitas_id), INDEX (aktif, tanggal)

log_audit
  id, user_id INT UNSIGNED NULL, username VARCHAR(100),
  aksi VARCHAR(30),                -- login, login_gagal, buat, ubah, hapus, pulihkan, hapus_permanen, sinkron, ...
  entitas VARCHAR(50), entitas_id INT UNSIGNED NULL,
  ringkasan VARCHAR(255),          -- kalimat singkat; TANPA nilai lama/isi
  ip VARCHAR(45), user_agent VARCHAR(255), created_at
  INDEX (created_at), INDEX (user_id), INDEX (entitas, entitas_id)
```

### Integrasi

```
wp_cache_post
  id, wp_id INT UNSIGNED UNIQUE, judul VARCHAR(255), ringkasan TEXT NULL,
  tautan VARCHAR(500), tanggal_terbit DATETIME,
  gambar_url_asli VARCHAR(500) NULL, gambar_path_lokal VARCHAR(255) NULL, diambil_pada DATETIME

wp_log_sinkron
  id, pemicu ENUM('manual','otomatis'), status ENUM('sukses','gagal'),
  jumlah_data INT DEFAULT 0, pesan VARCHAR(255) NULL, durasi_ms INT NULL,
  user_id INT UNSIGNED NULL, created_at

sapa_metrik ✂                      -- snapshot terkini, tanpa riwayat
  id, kode VARCHAR(50) UNIQUE, label VARCHAR(150), nilai DECIMAL(18,2) NULL, satuan VARCHAR(30) NULL,
  kunci_sumber VARCHAR(100) NULL,  -- kunci di data SAPA (menunggu file 13)
  tampil_beranda TINYINT(1) DEFAULT 0, urutan INT, aktif TINYINT(1) DEFAULT 1,
  disinkron_pada DATETIME NULL, created_at, updated_at, deleted_at

sapa_log_sinkron                   -- struktur sama dengan wp_log_sinkron
```

### Autentikasi dan Setting (bukan buatan sendiri)

- **Autentikasi:** `codeigniter4/shield` (tabel `users`, `auth_identities`, `auth_groups_users`, `auth_logins`, dst.). Dua grup: `superadmin`, `operator`.
- **Setting key-value:** pakai library `codeigniter4/settings` (dependensi Shield, tabel `settings`). **Jangan membuat tabel setting sendiri.** Kunci diawali kelas `Ppid`, mis. `Ppid.wp_ttl`.

| Grup | Kunci |
|---|---|
| umum | `nama_situs`, `nama_madrasah`, `alamat`, `email`, `telepon`, `logo_path`, `favicon_path`, `footer_teks`, `footer_kredit` (default: `By : LemahTeles @2026`) |
| sosial | `instagram`, `youtube`, `x`, `facebook`, `whatsapp` |
| link | `link_sapa`, `link_permohonan`, `link_keberatan`, `link_pengaduan`, `link_kotak_lapor`, `link_buku_tamu`, `tampil_disclaimer_keluar` |
| wp | `wp_base_url`, `wp_endpoint`, `wp_ttl` (900), `wp_timeout` (10), `wp_jumlah_beranda`, `wp_atribusi_teks`, `wp_atribusi_url` |
| sapa | `sapa_url_sumber`, `sapa_timeout` (10), `sapa_jadwal_aktif`, `sapa_token_cron`, `sapa_terakhir_sinkron` |
| beranda | `hero_judul`, `hero_teks`, `hero_tombol1_label`, `hero_tombol1_url`, `hero_tombol2_label`, `hero_tombol2_url` |
| pencarian | `cari_aktif`, `cari_per_halaman` (10), `cari_cakupan_wp`, `cari_min_karakter` |
| seo | `seo_judul_default`, `seo_deskripsi_default`, `seo_og_default`, `seo_robots_default` |
| sistem | `audit_retensi_hari` (365), `sitemap_ttl` |

## 12.5 Aturan data

1. **Slug halaman unik global.** Halaman yang di-soft-delete **tetap mencadangkan slug**-nya; slug baru dibebaskan hanya saat hapus permanen.
2. **Ubah slug** → buat baris `redirect` (301). Pencegahan loop: jika slug baru sama dengan `dari_path` redirect lama, hapus redirect itu. Redirect lama yang menunjuk slug sebelumnya diperbarui langsung ke slug terbaru (tanpa rantai).
3. **Kategori/Tahun:** hapus ditolak jika masih dipakai `item_konten` atau konfigurasi objek; jika tidak dipakai → soft delete. Nonaktif = tidak muncul di form baru, data lama tetap.
4. **Hapus menu** = soft delete menu + sub-menu (cascade logis); halaman tetap. Sub-menu yang halamannya di-soft-delete tidak tampil.
5. **`indeks_pencarian` dibangun ulang** lewat model event: simpan/hapus/pulihkan `halaman`, `item_konten`, `objek` (semua halaman yang mereferensikannya), serta setiap sinkron WP. Teks diratakan (tanpa tag HTML).
6. **Urutan tampil pencarian:** cocok di `judul` > `ringkasan` > `isi`, lalu `tanggal` terbaru.
7. **`log_audit`** hanya mencatat kejadian; dilarang menyimpan isi/nilai lama. Retensi default 365 hari, penghapusan manual oleh Super Admin.
8. **`is_mockup`**: seeder menandai semua konten contoh `1`. Admin punya daftar "Belum diverifikasi" dan tombol "Tandai terverifikasi" (set `0`).
9. **Detail item:** rute publik `/informasi/{item.slug}` untuk item pada kontainer mode `detail` dan pada `post`.

## 12.6 Folder `uploads/`

```
uploads/
├── .htaccess          (blokir eksekusi PHP)
├── gambar/YYYY/MM/    (gambar konten, nama acak, re-encode)
├── branding/          (logo, favicon)
└── wp-cache/          (featured image WP, maks 800px)
```

## 12.7 Skema, patch, dan seeder (tanpa migrasi CI4)

- **`database/schema.sql`** = sumber kebenaran skema, ditulis tangan, berisi seluruh `CREATE TABLE` (urutan di bawah) dengan charset/collation eksplisit. Tabel **Shield dan Settings tidak ditulis tangan**. Satu-satunya pengecualian migrasi CI4: sekali saja di lokal jalankan migrasi resmi paketnya (`php spark migrate -n CodeIgniter\Shield`, lalu `-n CodeIgniter\Settings`), ekspor hasilnya menjadi `database/vendor-shield.sql`, bersihkan sesuai §12.9 (terutama collation), dan simpan di repo. File inilah yang dipakai untuk hosting, DB tes, dan `db-reset.ps1`. Migrasi buatan sendiri tetap dilarang.
- **Sebelum deploy pertama ke hosting:** `schema.sql` boleh diedit bebas; DB lokal dibuat ulang dengan `scripts\db-reset.ps1`.
- **Setelah ada data di hosting:** setiap perubahan skema = file baru `database/patches/NNN_deskripsi.sql` (berisi `ALTER`/`CREATE` biasa, tanpa sintaks khusus salah satu server) **dan** `schema.sql` diperbarui agar instalasi baru sama hasilnya. Patch yang sudah dijalankan di hosting tidak boleh diedit.
- **Seeder** tetap memakai CI4 (`php spark db:seed`), harus **idempoten** (aman dijalankan ulang).

**Urutan tabel di `schema.sql`:** `jenis_objek` → `jenis_konten` → `kategori_data` → `tahun` → `file` → `halaman` → `objek` → `halaman_objek` → `item_konten` → `menu` → `sub_menu` → `struktur_organisasi` → `redirect` → `indeks_pencarian` → `log_audit` → `wp_cache_post` → `wp_log_sinkron` → `sapa_metrik` → `sapa_log_sinkron`.

**Seeder:** `jenis_objek` → `jenis_konten` → `kategori_data` → `tahun` → user Super Admin awal → Setting (identitas dari file 01) → `struktur_organisasi` → `halaman` + `objek` + `halaman_objek` (file 11.4/11.5) → `menu` + `sub_menu` (file 11.3/11.4) → bangun `indeks_pencarian`.

## 12.8 Akses (pemetaan nama di file 04/05)

| Nama di dokumen | Implementasi |
|---|---|
| `authAdmin` | Filter Shield `session` + `group:superadmin,operator` |
| `roleSuperAdmin` | Filter Shield `group:superadmin` |

Cek peran tetap diulang di controller untuk aksi sensitif (hapus permanen, menu, user, setting, log).

## 12.9 Kompatibilitas MySQL (lokal) ↔ MariaDB (hosting)

Perbedaan kecil di sini adalah sumber error impor yang paling sering. Aturan wajib untuk `schema.sql`, patch, dan semua SQL mentah:

1. Setiap tabel: `ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci`. **Dilarang** collation `utf8mb4_0900_ai_ci` (hanya MySQL 8) dan `utf8mb4_uca1400_ai_ci` (hanya MariaDB baru). Jangan memakai dump phpMyAdmin/`mysqldump` dari lokal sebagai `schema.sql`; kalau terpaksa, periksa dan bersihkan collation tersebut.
2. **Tanpa tipe `JSON`** (MySQL: tipe asli; MariaDB: alias LONGTEXT). Pakai `LONGTEXT`.
3. **Tanpa** `ADD COLUMN IF NOT EXISTS`, `CREATE INDEX IF NOT EXISTS`, `RETURNING`, `SEQUENCE` (hanya MariaDB), dan tanpa fungsi khusus salah satu server (`JSON_TABLE`, `REGEXP_*` lanjutan, window function untuk logika inti).
4. `DEFAULT` hanya konstanta atau `CURRENT_TIMESTAMP`; **tanpa** `DEFAULT (ekspresi)`, generated column, dan constraint `CHECK`. Untuk kolom `TEXT`/`BLOB`, jangan tulis klausa `DEFAULT` eksplisit (termasuk `DEFAULT NULL`); kolom nullable otomatis memiliki default `NULL` dan MySQL 5.7 menolak klausa tersebut.
5. Beri nama eksplisit pada index dan foreign key (`idx_…`, `uq_…`, `fk_…`).
6. Query harus patuh `ONLY_FULL_GROUP_BY` (aktif di MySQL 8): `GROUP BY` lengkap.
7. Semua query aplikasi lewat Query Builder CI4 dengan binding; SQL mentah hanya jika perlu dan wajib diuji di kedua server.
8. Setiap SQL yang baru ditulis AI diuji **import tanpa error di lokal dan di hosting** sebelum dianggap selesai. Versi server keduanya dicatat di `STATUS.md` (Catatan lingkungan) pada Tahap 0.
