# DESAIN MODEL DATA DAN STRATEGI MIGRASI CMS PPID v3.0
## Desain Model Data — Dokumen Turunan Master CMS v3.1
**Tanggal:** 18 Desember 2026  
**Baseline:** `main` `738057daa34ecae6fa25b756c274ff53f112f6ce`  
**Acuan normatif tunggal:** `docs/MASTER-CMS.md` v3.1. Dokumen ini harus direvisi bila bertentangan. Acuan historis lainnya: `docs/PLAN-REFACTORING-v3.0.md`, dan `docs/REPORT-AUDIT-TEKNIS-v3.0.md`.

 > **ARSIP DESAIN TURUNAN LAMA — BUKAN INSTRUKSI IMPLEMENTASI.** Dokumen ini harus direkonsiliasi dan ditulis ulang berdasarkan Master v3.1 serta audit aktual sebelum DDL/patch dijalankan.

## 1. Keputusan desain

| ID | Keputusan | Alasan |
|---|---|---|
| D3B-01 | `halaman_blok` menjadi sumber kebenaran susunan blok halaman dinamis. | Identitas blok dipisahkan dari instance Library dan relasi legacy. |
| D3B-02 | Setiap blok memiliki ID sendiri, halaman pemilik, tipe, urutan, status, payload/referensi, dan lifecycle soft delete. | Satu instance dapat dipakai berkali-kali, termasuk lebih dari sekali pada halaman yang sama. |
| D3B-03 | Tipe blok dasar `teks_kaya`; tipe instance Library `objek`. | Teks Kaya adalah konten milik halaman; objek khusus tetap reusable. |
| D3B-04 | Payload Teks Kaya disimpan sebagai HTML ter-sanitasi di `konten LONGTEXT`. | Mendukung format teks dan gambar inline. |
| D3B-05 | Blok Objek menyimpan `objek_id` dan `konfigurasi_override`; data utama tetap di `objek.data`/`objek.konfigurasi`. | Halaman mereferensikan instance, tidak menyalin kontennya. |
| D3B-06 | `halaman_blok_media` mencatat setiap pemakaian file lokal oleh Teks Kaya. | FK mencegah media yang masih dipakai dihapus; pemakaian berulang diizinkan. |
| D3B-07 | Registry `jenis_konten` dan kolom `halaman.jenis_konten_id` bukan bagian dari target; hapus setelah dependensi runtime dipetakan. | Jenis Konten bukan field wajib atau pengatur runtime (K51). |
| D3B-08 | `halaman_objek` adalah legacy; hapus setelah data yang diperlukan dimigrasikan. Tidak boleh menjadi sumber aktif. | Menghindari dua arsitektur aktif. |
| D3B-09 | `item_konten` tetap menyimpan baris Datatable/Kalender dan lampiran. | Konsisten dengan K55–K56. |
| D3B-10 | Landing Page tetap rezim khusus dan tidak memperoleh blok Teks Kaya otomatis. | Landing memakai template/slot khusus. |
| D3B-11 | Tidak membuat migrasi CI4 aplikasi; perubahan skema melalui `schema.sql` dan patch SQL bernomor. | K43. |
| D3B-12 | Reset/rebuild dilakukan bila diperlukan berdasarkan audit, dengan backup, target terverifikasi, dan prosedur restore; tidak perlu persetujuan ulang atas mandat yang sudah diberikan. | Persetujuan Plan bukan izin reset. |

## 2. Model relasi

```mermaid
erDiagram
    HALAMAN ||--o{ HALAMAN_BLOK : memiliki
    OBJEK o|--o{ HALAMAN_BLOK : direferensikan
    HALAMAN_BLOK ||--o{ HALAMAN_BLOK_MEDIA : memakai
    FILE ||--o{ HALAMAN_BLOK_MEDIA : dilindungi
    JENIS_OBJEK ||--o{ OBJEK : mendefinisikan
    OBJEK ||--o{ ITEM_KONTEN : menampung
    KATEGORI_DATA o|--o{ ITEM_KONTEN : opsional_legacy
    TAHUN o|--o{ ITEM_KONTEN : menandai
    FILE o|--o{ ITEM_KONTEN : melampirkan
```

Relasi legacy `halaman_objek` tidak menjadi relasi aktif target. Selama transisi, tabel hanya dipertahankan sampai mapping selesai; setelah itu dihapus dan tidak menjadi sumber aktif.

## 3. Struktur tabel target

### 3.1 `halaman_blok`

| Kolom | Tipe | Null | Keterangan |
|---|---|---:|---|
| id | INT UNSIGNED PK AI | Tidak | Identitas unik blok |
| halaman_id | INT UNSIGNED FK | Tidak | Halaman dinamis pemilik |
| jenis_blok | VARCHAR(30) | Tidak | `teks_kaya` atau `objek` |
| objek_id | INT UNSIGNED FK | Ya | Wajib untuk tipe objek; NULL untuk Teks Kaya |
| konten | LONGTEXT | Ya | HTML Teks Kaya tersanitasi; string kosong diizinkan |
| konfigurasi_override | LONGTEXT | Ya | JSON override per pemakaian objek |
| urutan | INT UNSIGNED | Tidak | Posisi, dimulai 1 |
| aktif | TINYINT(1) | Tidak | 1 tampil, 0 disembunyikan |
| created_at / updated_at | DATETIME | Ya | Timestamp |
| deleted_at | DATETIME | Ya | Soft delete |

Aturan aplikasi:
- `teks_kaya`: `objek_id IS NULL`; konten boleh kosong; override NULL.
- `objek`: `objek_id IS NOT NULL`; konten NULL; objek harus ada, belum soft-delete, aktif untuk pemakaian baru, dan jenisnya termasuk tujuh objek khusus.
- Tidak ada unique key `(halaman_id, objek_id)`; satu instance dapat dipakai berulang di halaman yang sama.
- Tidak ada unique key `(halaman_id, urutan)`; reorder berjalan dalam transaksi. Pembacaan deterministik: `urutan ASC, id ASC`.
- Hanya halaman `rezim=dinamis` yang memiliki blok. Landing tidak menggunakan tabel ini.
- Soft delete blok tidak menghapus instance Library. Penghapusan permanen objek ditolak bila masih direferensikan oleh blok atau `item_konten`.

### 3.2 `halaman_blok_media`

| Kolom | Tipe | Null | Keterangan |
|---|---|---:|---|
| id | INT UNSIGNED PK AI | Tidak | Identitas satu pemakaian media |
| halaman_blok_id | INT UNSIGNED FK | Tidak | Blok Teks Kaya pemilik |
| file_id | INT UNSIGNED FK | Tidak | Record Media Library lokal |
| created_at | DATETIME | Ya | Timestamp |

- File boleh dipakai berkali-kali; tidak ada unique key pasangan.
- `file_id` harus menunjuk `file.jenis='lokal'`, belum dihapus, dan MIME gambar yang didukung.
- FK file memakai RESTRICT. Media tidak dapat dihapus selama masih direferensikan.
- FK blok memakai CASCADE hanya pada penghapusan permanen blok; soft delete blok mempertahankan referensi.
- Saat HTML disimpan, server men-sanitasi markup, mengekstrak ID media yang sah, lalu menyinkronkan relasi ini dalam transaksi yang sama.
- Markup menyimpan ID media, bukan path arbitrer. URL gambar dibuat aplikasi dari record Media Library. Alt text, caption, alignment, dan ukuran menjadi atribut markup terkontrol.

## 4. DDL target untuk implementasi 4A

Sintaks kompatibel MySQL 5.7/MariaDB 10.4: InnoDB, LONGTEXT, tanpa tipe JSON, CHECK, generated column, atau DEFAULT ekspresi.

### 4.1 Metadata legacy dibuat opsional

```sql
ALTER TABLE halaman
    MODIFY jenis_konten_id INT UNSIGNED NULL;
```

Index `idx_halaman_jenis_konten` dan FK `fk_halaman_jenis_konten` tetap dipertahankan. Record lama tidak diubah. Halaman dinamis baru menyimpan NULL; form/controller/runtime tidak lagi menjadikan jenis konten sebagai syarat atau pembatas.

### 4.2 Tabel blok

```sql
CREATE TABLE IF NOT EXISTS halaman_blok (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    halaman_id INT UNSIGNED NOT NULL,
    jenis_blok VARCHAR(30) NOT NULL,
    objek_id INT UNSIGNED NULL,
    konten LONGTEXT NULL,
    konfigurasi_override LONGTEXT NULL,
    urutan INT UNSIGNED NOT NULL DEFAULT 1,
    aktif TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NULL,
    updated_at DATETIME NULL,
    deleted_at DATETIME NULL,
    PRIMARY KEY (id),
    KEY idx_halaman_blok_urutan (halaman_id, aktif, deleted_at, urutan, id),
    KEY idx_halaman_blok_objek (objek_id, halaman_id, deleted_at),
    CONSTRAINT fk_halaman_blok_halaman
        FOREIGN KEY (halaman_id) REFERENCES halaman (id) ON DELETE RESTRICT,
    CONSTRAINT fk_halaman_blok_objek
        FOREIGN KEY (objek_id) REFERENCES objek (id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 4.3 Relasi media inline

```sql
CREATE TABLE IF NOT EXISTS halaman_blok_media (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    halaman_blok_id INT UNSIGNED NOT NULL,
    file_id INT UNSIGNED NOT NULL,
    created_at DATETIME NULL,
    PRIMARY KEY (id),
    KEY idx_halaman_blok_media_blok (halaman_blok_id),
    KEY idx_halaman_blok_media_file (file_id),
    CONSTRAINT fk_halaman_blok_media_blok
        FOREIGN KEY (halaman_blok_id) REFERENCES halaman_blok (id) ON DELETE CASCADE,
    CONSTRAINT fk_halaman_blok_media_file
        FOREIGN KEY (file_id) REFERENCES file (id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

Urutan patch: backup/verifikasi target → ALTER nullable → CREATE `halaman_blok` → CREATE `halaman_blok_media` → verifikasi FK/index/kolom → tes pada `ppid_test`. DDL belum dieksekusi pada 3B.

## 5. Registry dan payload objek

Registry aktif v3.0 menyediakan tujuh kemampuan:

| Kode target | Nama | Penyimpanan |
|---|---|---|
| `tombol_cta` | Button CTA | `objek.data` + `objek.konfigurasi` |
| `datatable` | Datatable | konfigurasi objek; baris di `item_konten` |
| `grafik` | Grafik | `objek.data` + `objek.konfigurasi` |
| `statistik` | Statistik | `objek.data` + `objek.konfigurasi` |
| `kalender` | Kalender | konfigurasi objek; agenda di `item_konten` |
| `album_foto_drive` | Album Foto Google Drive | objek menunjuk sumber folder tepercaya; detail sync pada 4F |
| `embed_internal` | Embed Internal | objek menunjuk sumber allowlist; detail keamanan pada 4G |

Catatan:
- `statistik` adalah Number Card Content sesuai Master.
- Registry lama tidak dihapus pada 3B; kode lama baru dipensiunkan setelah dependensi nol.
- `teks_kaya` dan `gambar_tunggal` bukan jenis Objek aktif v3.0.
- “Daftar Pengumuman” adalah konteks kumpulan Datatable, bukan jenis objek.
- Payload objek tetap JSON terstruktur di LONGTEXT; operator memakai form, bukan JSON mentah.
- `item_konten` tetap menyimpan baris Datatable/Kalender. Lampiran dokumen tetap di `item_konten.file_id`. Profil Datatable dengan dokumen memvalidasi lampiran pada setiap item publish; profil tanpa dokumen tidak menampilkan field file.
- Agenda Kalender menggunakan `tanggal` (wajib), `waktu_mulai` (opsional), `tanggal_selesai` (opsional), dan `waktu_selesai` (opsional) pada `item_konten`. Waktu disimpan sebagai TIME nullable; pada agenda satu hari, waktu selesai tidak boleh lebih awal dari waktu mulai. Patch skema tambahan `002_item_konten_calendar_times.sql` menambahkan dua kolom tanpa mengubah data lama.
- Grafik dan Statistik halaman bersifat manual; SAPA hanya mengisi slot Landing Page.

## 6. Perlakuan struktur lama

| Struktur | Perlakuan |
|---|---|
| `halaman` | Pertahankan metadata, slug, status, rezim, SEO, owner, soft delete. `jenis_konten_id` nullable. |
| `halaman_objek` | Legacy/adapter sementara; tidak dibaca/ditulis editor dan renderer baru setelah cutover. Tidak di-drop pada 4A. |
| `objek` | Pertahankan sebagai Library reusable; gunakan hanya jenis v3.0 yang lolos validasi. |
| `jenis_objek` | Pertahankan tabel; registry aktif diarahkan ke tujuh jenis. Kode lama dinonaktifkan setelah dependensi nol. |
| `jenis_konten` | Pertahankan sebagai metadata legacy; tidak menjadi syarat create/edit atau batas renderer. |
| `item_konten` | Pertahankan untuk baris Datatable/Kalender dan lampiran. |
| `file` | Pertahankan untuk Media Library/metadata Drive; hapus hanya setelah cek referensi. |
| `menu`, `sub_menu` | Struktur dipertahankan; record lama kandidat reset dan bukan sumber navigasi final. |
| `kategori_data` | Tabel/FK dipertahankan sementara untuk kompatibilitas `item_konten`; tidak ada kategori bawaan/seed. Kebutuhan pengelompokan generik diputuskan pada desain Tahap 4C. |
| `tahun` | Tabel/FK dipertahankan; record ditata ulang hanya jika kebutuhan nyata disetujui. |
| `struktur_organisasi` | Tabel dipertahankan; record mockup bukan data resmi. |
| `redirect` | Pertahankan; bersihkan hanya redirect terkait konten reset setelah audit. |
| `indeks_pencarian` | Bangun ulang dari halaman/blok/item aktif setelah cutover. |
| `log_audit`, Shield, Settings | Dilindungi; tidak masuk reset konten. |

### 6.1 Mapping kode Objek lama

| Kode lama | Keputusan |
|---|---|
| `teks_kaya` | Pindahkan konten ke blok native bila dipilih untuk migrasi; pensiunkan instance setelah verifikasi. |
| `gambar_tunggal` | Ubah menjadi media inline jika file lokal valid; selain itu arsipkan. |
| `tombol_cta` | Pertahankan sebagai CTA bila URL lolos validasi. |
| `datatable`, `grafik`, `statistik`, `kalender` | Pertahankan jika payload/item valid dan sesuai kontrak v3.0. |
| `galeri` | Tidak otomatis menjadi Album Foto Drive; perlu folder Drive tepercaya. Tanpa itu, arsipkan. |
| `tabel_statis` | Konversi ke Datatable hanya setelah mapping kolom/baris dan uji; selain itu arsipkan. |
| `daftar_pengumuman` | Petakan sebagai konteks/kumpulan Datatable bila item sesuai; bukan jenis objek. |
| `file_dokumen` | Bukan jenis objek; lampiran dipetakan ke `item_konten.file_id` bila relasi valid. |
| `tree` | Pensiunkan; Struktur Organisasi memakai gambar resmi dan empty state. |
| `profil_pejabat` | Tidak ada objek khusus padanan; arsipkan atau susun ulang oleh pemilik konten. |
| `callout`, `kartu_tautan`, `daftar_tautan`, `accordion`, `langkah` | Tidak ada padanan khusus Master; arsipkan, jangan menambah tipe tanpa keputusan baru. |
| `feed_wp` | Bukan objek halaman; berita hanya slot Landing Page/tautan ke WordPress. |
| `embed_drive` | Tidak sama dengan Embed Internal; pensiunkan dan evaluasi sumber secara terpisah. |
| `maklumat` | Dokumen resmi menjadi media/lampiran item; susunan halaman ditentukan pemilik konten. |
| `placeholder` | Tidak dibawa sebagai konten final; empty state ditangani renderer. |
| `breadcrumb`, `hasil_pencarian` | Komponen sistem/layout, bukan blok Library. |
| Kode historis lain | Arsipkan sampai pemakai, data, dan padanan dibuktikan. |

Mapping ini hanya aturan transformasi bila migrasi konten dipilih. Master menetapkan penyusunan ulang konten; mockup lama tidak wajib diimpor.

## 7. Strategi reset, backup, dan rollback

### 7.1 Data sistem yang dilindungi
`users`, semua tabel Shield/auth, grup/permission, identitas/login, Settings, `log_audit`, environment, akun awal, rahasia integrasi, dan `database/vendor-shield.sql`. Jangan menyalin hash/password/token dari dump ke dokumen atau fixture.

### 7.2 Kandidat reset
Record `halaman`, `halaman_objek`, `objek`, registry lama, `item_konten`, `file`, `menu`, `sub_menu`, `struktur_organisasi`, taxonomy, redirect tertentu, dan indeks pencarian harus dihitung ulang dari DB target. Dump lama hanya baseline, bukan jumlah aktual yang boleh diasumsikan.

### 7.3 Prosedur wajib
1. Pastikan branch/commit dan working tree bersih.
2. Verifikasi nama database target tanpa menampilkan kredensial.
3. Hitung record per tabel dan bandingkan dengan dump baseline.
4. Buat backup SQL baru di luar webroot dan repository.
5. Verifikasi backup dapat dibaca; catat ukuran/hash.
6. Simulasikan pada clone terpisah; jangan gunakan DB aplikasi `ppid` sebagai eksperimen.
7. Uji patch, FK, index, seed, mapping, login, role, Settings, audit, dan rollback.
8. Daftar eksplisit record: pertahankan, konversi, arsipkan, hapus.
9. Mandat reset/rebuild sudah diberikan. Jalankan setelah backup, verifikasi target, dan skrip restore siap.
10. Setelah pelaksanaan, verifikasi login, role, jumlah data, FK, route, dan tes. Simpan backup sampai acceptance data.

### 7.4 Rollback
- DDL MySQL/MariaDB dapat melakukan implicit commit; jangan menjanjikan rollback transaksi untuk DDL.
- Rollback skema memakai backup terverifikasi atau patch kompensasi yang diuji di clone.
- Rollback data memakai backup pra-migrasi; mapping mencatat ID asal/target.
- Jangan drop kolom/tabel setelah aplikasi menulis data v3.0 tanpa ekspor baru dan persetujuan.
- MySQL 5.7 tidak mendukung semua varian `IF NOT EXISTS` untuk ALTER/INDEX; keberadaan objek diperiksa pada prosedur rilis, bukan sintaks nonportable.

## 8. Urutan implementasi

### 8.1 Tahap 4A
1. Perbarui `database/schema.sql` dengan nullable legacy FK dan dua tabel baru.
2. Buat `database/patches/001_cms_v3_page_blocks.sql` untuk DB yang sudah ada.
3. Implementasikan model/service transaksi halaman dan blok.
4. Create halaman dinamis: insert metadata + satu blok Teks Kaya kosong + audit dalam satu transaksi.
5. Pisahkan Landing Page; tidak membuat blok default.
6. Implementasikan baca/tulis blok, urutan, aktif, soft delete, restore, validasi ownership.
7. Jangan reset konten dan jangan drop `halaman_objek`.
8. PHPUnit di `ppid_test`; patch diuji di clone; DB aplikasi disentuh setelah backup dan persetujuan pelaksanaan patch.

### 8.2 Tahap selanjutnya
- 4B: editor canvas/inserter/reorder dan Library Objek memakai `halaman_blok`.
- 4C: rich text editor/Media Library; sinkronisasi `halaman_blok_media`.
- 4D: CTA, Datatable, Grafik, Statistik, Kalender.
- 4E: renderer CDA dan Landing Page.
- 4F: Drive allowlist, sync, cache/proxy; detail tabel setelah auth/hosting diverifikasi.
- 4G: Embed Internal allowlist/CSP; detail sumber setelah subdomain/host disepakati.
- Tabel integrasi Drive/Embed tidak dibuat pada 3B karena kontrak autentikasi, folder, host, dan hosting belum diverifikasi.

## 9. Rencana fixture dan tes

Semua tes memakai `ppid_test`, tidak pernah `ppid`.

| ID | Skenario | Hasil wajib |
|---|---|---|
| DB-01 | Schema baru dari nol | Tabel, FK, index sesuai desain. |
| DB-02 | Patch pada schema lama | Kolom legacy nullable; tabel baru tersedia; data lama utuh. |
| DB-03 | Create halaman dinamis | Satu halaman + tepat satu blok Teks Kaya kosong. |
| DB-04 | Create Landing Page | Tidak ada blok `halaman_blok`. |
| DB-05 | Gagal insert blok | Insert halaman rollback. |
| DB-06 | `jenis_konten_id=NULL` | Create berhasil; FK legacy tetap valid untuk nilai lama. |
| DB-07 | Jenis blok tak dikenal | Ditolak aplikasi. |
| DB-08 | Teks Kaya dengan `objek_id` | Ditolak aplikasi. |
| DB-09 | Blok objek tanpa `objek_id` | Ditolak aplikasi. |
| DB-10 | Objek hilang/soft-deleted | Referensi baru ditolak. |
| DB-11 | Instance sama dua kali pada halaman | Dua identitas blok berbeda diterima. |
| DB-12 | Reorder beberapa blok | Urutan deterministik, tidak ada blok hilang. |
| DB-13 | Nomor urutan sementara sama | Tie-break ID; reorder merapikan urutan. |
| DB-14 | Soft delete blok objek | Blok tidak tampil; instance tetap ada. |
| DB-15 | Hapus objek yang direferensikan | Ditolak FK/layanan. |
| DB-16 | Media inline valid | Relasi media tercatat. |
| DB-17 | Hapus file yang dipakai | Ditolak FK/layanan. |
| DB-18 | Media sama dipakai dua kali | Dua referensi, satu record file. |
| DB-19 | Script/event handler/javascript URL | Sanitizer menolak/menghapus; tidak dirender. |
| DB-20 | Role Operator/Super Admin | Sesuai matriks; tidak ada bypass endpoint. |
| DB-21 | Draft/soft-deleted | Tidak tersedia di CDA publik. |
| DB-22 | Slug berubah | Redirect 301 tanpa loop. |
| DB-23 | Rollback simpan blok | Konten dan urutan lama tetap utuh. |
| DB-24 | Reset konten | Users, Shield, Settings, audit tidak terhapus. |
| DB-25 | MySQL 5.7/MariaDB 10.4 | DDL/query inti kompatibel. |

Fixture legacy harus sintetis; tidak boleh memuat kredensial/hash dari dump.

## 10. Keputusan ditangguhkan
- Library rich text dan lisensi: 4C.
- Batas MIME/ukuran/dimensi dan re-encode upload: 4C.
- Folder allowlist, autentikasi Google, cache, cursor sync: 4F.
- Origin/subdomain/path Embed, cookie, CSP, otorisasi tujuan: 4G.
- Slot Landing Page dan sumber dummy: 4E.
- Data/naskah/navigasi final website: pemilik proyek pada Fase 2.

## 11. Acceptance Tahap 3B
- [x] Identitas blok independen dan urutan eksplisit.
- [x] Teks Kaya native terpisah dari Library.
- [x] Reuse instance yang sama berkali-kali didukung.
- [x] Relasi media inline melindungi file.
- [x] Jenis Konten legacy opsional, bukan batas runtime.
- [x] Landing Page dipisahkan.
- [x] Item Konten dan lampiran sesuai K55–K56.
- [x] Mapping registry lama ditetapkan.
- [x] Data sistem dilindungi dan kandidat reset dipisahkan.
- [x] DDL/urutan patch ditetapkan, belum dieksekusi.
- [x] Backup, simulasi, rollback, dan 25 tes direncanakan.
- [x] Kompatibilitas MySQL 5.7/MariaDB 10.4 dipertimbangkan.
- [x] Tidak ada perubahan kode, skema, seeder, atau database.

**Tahap 3B: DESAIN SELESAI.** Implementasi 4A menjadi pekerjaan berikutnya setelah desain diterima. Mandat Master v3.1 mengotorisasi refactoring/rebuild database yang diperlukan dengan prosedur pengamanan yang ditetapkan.

## Riwayat
- 18 Desember 2026: desain disusun berdasarkan Master CMS v3.0, audit 3A, Plan Refactoring, dan K43/K51–K70.
