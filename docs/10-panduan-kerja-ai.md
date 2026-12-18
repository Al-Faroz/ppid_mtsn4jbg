# 10 — Panduan Kerja AI

> Versi 2.4 · Ringkasan cepat: file 00. File ini = urutan tahap, kriteria selesai, rencana pengujian.

## 10.1 Cara Memakai Master Dokumen

Master Dokumen adalah **source of truth**. Awal setiap sesi: baca `00-ringkasan-ai.md` dan `STATUS.md`, lalu file yang relevan.

| Jika mengerjakan… | Baca |
|---|---|
| Ringkasan, aturan inti R-01…R-11 | 00 |
| Identitas, ruang lingkup, data madrasah | 01 |
| Aturan dasar CMS, rezim halaman, prinsip | 02 |
| Entitas, registry, pustaka objek, kontainer | 03 |
| Aturan per area (menu, Drive, WP, SAPA, search, SEO, responsif, keamanan) | 04 |
| Hak akses | 05 |
| Environment, pustaka, struktur folder, cache, backup | 06 |
| Seed mockup dan daftar periksa go-live | 07 |
| Keputusan final dan prosedur perubahan | 08 |
| Larangan | 09 |
| Daftar menu/halaman (seed) | 11 |
| Skema database, Setting, indeks pencarian | 12 |
| Kontrak WP, SAPA, Drive | 13 |
| Desain dan UI | 14 |
| Keputusan terbuka + default | OPEN-QUESTIONS |
| Progres | STATUS |

Prioritas jika bertentangan: **09 > 11/12 > file lain > Excel lama**. Keputusan yang sudah dijawab dicatat di OPEN-QUESTIONS.

## 10.2 Prinsip Kerja

1. **Baca dulu** `00`, `STATUS`, dan file relevan.
2. **Ikuti aturan** 02, 04, 09.
3. **Tidak jelas → pakai default** di OPEN-QUESTIONS, catat di STATUS; bertanya hanya untuk item **Blokir** pada tahap berjalan atau jika perintah melanggar larangan.
4. **Konsisten** dengan istilah Master Dokumen.
5. **Dokumentasikan** keputusan teknis baru di STATUS ("Keputusan/asumsi baru").
6. **Uji** setiap tahap dengan kriteria selesai sebelum lanjut.
7. **Jangan hardcode**: semua yang bisa dinamis harus dinamis.
8. Skema = `database/schema.sql` + patch SQL (file 12 §12.7); tanpa migrasi CI4. Perintah lokal = PowerShell, hosting = bash.

## 10.3 Definisi Selesai (berlaku untuk semua tahap)

- Berjalan tanpa error pada PHP 8.2 di lingkungan lokal; DB kosong → `schema.sql` + seeder sukses di MariaDB lokal. Kompatibilitas SQL lintas MySQL/MariaDB dibuktikan melalui CI. Verifikasi versi PHP/DB dan impor skema pada hosting dilakukan pada Tahap 12 (Deploy), bukan sebagai syarat penerimaan tahap pengembangan lokal.
- Ada tes PHPUnit untuk logika baru dan seluruh tes hijau (§10.7).
- Tidak melanggar larangan di file 09.
- Aksi admin tercatat di audit log (jika menyangkut data).
- Input tervalidasi; output di-escape; form ber-CSRF.
- `STATUS.md` diperbarui; ada cara uji manual yang tertulis.

## 10.4 Tahap Pengembangan

| # | Tahap | Isi | Kriteria selesai (tambahan) | Blokir |
|---|---|---|---|---|
| 0 | **Cek lingkungan** | Jalankan perintah cek di file 15 §15.4; catat versi PHP, MySQL/MariaDB, Composer, Git lokal dan hosting di `STATUS.md` | Versi dan ekstensi PHP lokal tercatat; lingkungan hosting diverifikasi sebelum deploy | – |
| 1 | **Fondasi** | Setup CI4, struktur folder (06), `.env`, koneksi DB, `database/schema.sql` (12) + `scripts\db-reset.ps1`, seeder: jenis_objek, jenis_konten, kategori, tahun, setting, struktur organisasi, menu/halaman/objek (11), indeks pencarian | Setelah `scripts\db-reset.ps1` (schema + seed) di MariaDB lokal: 8 menu, 33 sub-menu, 35 halaman, 4 kategori, 1 tahun, 13 jenis_konten, 24 jenis_objek. CI membuktikan kompatibilitas MySQL/MariaDB. Akses `/.env`, `/app`, `/writable` = 403/404. Impor dan verifikasi hosting dilakukan pada Tahap 12 (Deploy), bukan blocker Tahap 1. –
| 2 | **Admin: Auth & layout** | Shield (grup superadmin/operator), filter, throttling, expiry session, layout Sneat Free, dashboard | Operator ke route Super Admin = 403; tanpa login → redirect; login salah 5× → diblokir 15 menit; session idle 30 menit habis; CSRF aktif – |
| 3 | **Modul master** | CRUD menu, sub-menu, kategori, tahun, user, Setting (umum, sosial, link, wp, sapa, seo, beranda), soft delete/pulihkan, audit log | Hapus kategori/tahun terpakai ditolak; menu nonaktif tidak tampil; log tercatat tanpa isi lama; Operator tidak melihat menu Super Admin – |
| 4A | **Metadata Halaman** | CRUD judul, slug, ringkasan, status, SEO; redirect slug | Redirect 301 tanpa rantai; Beranda terlindungi; tidak ada field Jenis Konten di UI | Selesai/merged |
| 4B | **Editor Halaman & Pustaka Objek** | Editor ala WordPress: konten Teks Kaya + tambah/pilih instance Objek, susun/urutkan, edit, lepas; tab pustaka per jenis; form terstruktur, bukan JSON; peringatan dampak perubahan reusable; objek Teks Kaya, Tombol, Grafik manual (bar/line/pie + warna), Number Card Content (nilai + warna), dan referensi Datatable/Kalender | Tidak ada pembatas `objek_diizinkan`; seed bisa diubah; invalidasi/validasi per field; perubahan reusable menampilkan jumlah halaman; kontrol warna terbatas pada palet desain file 14; tes setiap alur dan peran | Tahap aktif; implementasi lama perlu diselaraskan |
| 4C | **Item Konten** | CRUD baris Datatable dan Kalender; kategori/tahun; status, slug/detail, pencarian admin; file wajib per item pada Datatable “dengan dokumen”, tanpa field file pada “tanpa dokumen”; indeks pencarian, audit, soft delete/pulihkan/hapus permanen | Validasi aturan file per profil; mode tabel konsisten; filter/paginasi benar; Operator tidak bisa hapus permanen | Setelah 4B selesai/merged |
| 4D | **Gambar & Google Drive** | Upload gambar lokal, validasi/re-encode, alt/caption; metadata Drive, parser URL dan Cek Link; integrasi ke Objek Gambar serta lampiran Item Konten | Upload non-gambar ditolak; URL Drive tervalidasi; tidak mengubah data produksi; manual verifikasi link | Setelah 4C selesai/merged |
| 5 | **Frontend** | Layout, navigasi dari DB, routing `/{slug}`, render jenis aktif, Beranda (slot; data dummy bila integrasi belum ada), detail item, halaman sistem | 35 halaman termuat tanpa error; halaman draft/nonaktif/terhapus = 404; empty state informatif; tanpa hardcode menu | Logo mandiri dapat diganti setelah tersedia |
| 6 | **Integrasi WP** | Client, cache, fallback, grid Beranda, cache gambar, tombol sinkron, log | API dimatikan → tampil cache lama; tanpa cache → empty state; timeout 10 detik; atribusi tampil; kartu menuju WP | OQ-22 |
| 7 | **Integrasi SAPA** | Adapter, mirror `sapa_metrik`, sinkron manual + web-cron bertoken, grafik Beranda | Token salah → 404; gagal sinkron → data lama tetap; tanggal sinkron terakhir tampil; metrik dinamis dari admin | OQ-22 |
| 8 | **Search, SEO, redirect** | `/search`, indeks, meta/OG/canonical, `sitemap.xml`, `robots.txt` | Pencarian multi-kata AND, urutan judul>ringkasan>isi; kata kurang dari minimal ditolak; sitemap hanya halaman publish | – |
| 9 | **Responsif** | Sesuai file 04 §4.13 | Lolos checklist di 360, 768, 1024, 1366 px; tanpa scroll horizontal pada body | – |
| 10 | **Keamanan** | Sesuai file 04 §4.14 | Lolos T-30…T-38 (di bawah) | – |
| 11 | **Pengujian** | Jalankan seluruh rencana pengujian | Semua T-xx lulus atau tercatat sebagai masalah diketahui | – |
| 12 | **Deploy** | Deploy ke hosting, set `.env` production, HTTPS, uji akses file sensitif, ganti akun awal, daftar periksa go-live (file 07 §7.5) | Situs live; tidak ada error tampil; backup manual berhasil sekali | OQ-21 |

## 10.5 Rencana Pengujian

| ID | Rezim/area | Skenario | Hasil yang diharapkan |
|---|---|---|---|
| T-01 | Landing | Buka `/` tanpa data WP/SAPA | Empty state, bukan error |
| T-02 | Landing | Ubah teks hero di Pengaturan Beranda | Tampil di `/` |
| T-03 | Dinamis | Tambah objek Teks Kaya ke halaman, urutkan, nonaktifkan | Mengikuti urutan; nonaktif tidak tampil |
| T-04 | Dinamis | Ubah objek yang dipakai 2 halaman | Peringatan N halaman; kedua halaman ikut berubah |
| T-05 | Editor Halaman | Pasang Objek dari jenis yang didukung tanpa melihat Jenis Konten | Diizinkan; metadata lama tidak membatasi editor; jenis yang belum didukung tidak ditawarkan |
| T-06 | Menu | Nonaktifkan sub-menu | Hilang dari navigasi; halaman tetap |
| T-07 | Menu | Hapus menu | Sub-menu ikut soft delete; halaman tetap |
| T-08 | Slug | Ubah slug halaman | `/slug-lama` → 301 → `/slug-baru`; tidak ada loop |
| T-09 | Kategori/Tahun | Hapus yang dipakai item | Ditolak |
| T-10 | Kategori/Tahun | Nonaktifkan | Tidak muncul di form baru; item lama tampil |
| T-11 | Datatable | Filter tahun + kategori, search, paginasi | Hasil benar; default tahun terbaru |
| T-12 | Datatable | Mode `detail` dan `file`, profil dengan/tanpa dokumen | Detail `/informasi/{slug}` / buka Drive; file wajib hanya pada profil dengan dokumen |
| T-39 | Editor Halaman | Tambah Teks Kaya/Tombol dan urutkan blok | Urutan tersimpan dan sama pada pratinjau |
| T-40 | Grafik | Input data manual, pilih batang/garis/pie dan warna | Grafik sesuai tipe/palet; tidak mengambil metrik SAPA |
| T-41 | Number Card Content | Isi label, nilai, satuan/keterangan, warna | Kartu tampil sesuai input dan palet dengan kontras terbaca |
| T-42 | Reusable | Edit Objek yang dipakai di beberapa halaman | Jumlah pemakai terlihat; perubahan dampak bersama dikonfirmasi |
| T-43 | Struktur Organisasi | Buka halaman Struktur Organisasi tanpa gambar resmi | Empty state; aplikasi tidak mengarang/merender tree |
| T-13 | DIP | Item di beberapa kontainer | Semua item publish muncul di 3.A |
| T-14 | Drive | Tempel URL variasi (file/d, open?id, uc?id) | ID terekstrak; URL ngawur ditolak |
| T-15 | Drive | Cek Link pada link mati | `status_link = mati`; frontend tampil state ramah |
| T-16 | Workflow | Operator publish langsung; soft delete; pulihkan | Sesuai; audit log tercatat |
| T-17 | Workflow | Operator hapus permanen | Ditolak (403) |
| T-18 | WP | API down dengan cache | Cache lama tampil |
| T-19 | WP | API down tanpa cache | Empty state |
| T-20 | WP | Tombol Sinkronkan Sekarang | Cache diganti; log tercatat |
| T-21 | SAPA | Sinkron manual dan web-cron bertoken | Metrik terbarui; token salah 404 |
| T-22 | SAPA | Sumber gagal | Data lama tetap; tanggal sinkron lama |
| T-23 | Search | `/search?q=` multi-kata, huruf besar/kecil | AND, case-insensitive, urutan benar |
| T-24 | Search | Cakupan WP aktif/nonaktif | Mengikuti Setting |
| T-25 | SEO | Meta, OG, canonical, sitemap, robots | Terisi; default dari judul + ringkasan |
| T-26 | Link eksternal | URL kosong; `javascript:`; valid | Tombol hilang; ditolak; tampil dengan noopener |
| T-27 | Seed | `is_mockup` | Muncul di "Belum diverifikasi"; hilang setelah ditandai |
| T-28 | Responsif | 360/768/1024/1366 px, semua jenis halaman | Sesuai §4.13 |
| T-29 | Hak akses | Operator ke menu/user/setting/log/backup | 403 |
| T-30 | Keamanan | Login salah 5× | Diblokir 15 menit |
| T-31 | Keamanan | Session idle 30 menit / absolut 8 jam | Logout otomatis |
| T-32 | Keamanan | Payload `<script>` di rich text | Disanitasi |
| T-33 | Keamanan | Upload `.php` / file bukan gambar | Ditolak; tidak bisa dieksekusi |
| T-34 | Keamanan | `' OR 1=1` pada search dan filter | Tidak berpengaruh |
| T-35 | Keamanan | POST tanpa token CSRF | Ditolak |
| T-36 | Keamanan | Akses `/.env`, `/app/`, `/writable/` | 403/404 |
| T-37 | Keamanan | Paksa error di production | Tidak ada detail ke publik; ada di log |
| T-38 | Keamanan | Header HTTP | nosniff, X-Frame-Options, Referrer-Policy ada |

## 10.6 Template Prompt per Tahap

```
Konteks: proyek CMS PPID MTsN 4 Jombang.
Terlampir: 00-ringkasan-ai.md, STATUS.md, [file relevan tahap ini].
Tugas: Tahap [n] — [nama] (file 10 §10.4).
Kriteria selesai: [salin dari tabel tahap + §10.3].
Patuhi: R-[..], larangan file 09. Jika tidak jelas, pakai default OPEN-QUESTIONS dan catat.
Keluaran: (1) kode lengkap per file dengan path, (2) perubahan schema.sql/patch SQL dan seeder bila perlu,
(3) langkah uji manual, (4) teks pembaruan STATUS.md siap tempel.
```

## 10.7 Pengujian Otomatis (PHPUnit CI4)

- Tes ada di `tests/`. DB tes **terpisah** (`ppid_test`), grup `tests` di konfigurasi. Karena tanpa migrasi, DB tes dibuat dengan `scripts\db-reset.ps1 -Test` (hanya schema, tanpa seeder; tiap tes mengisi data sendiri lewat seeder kecil/factory).
- Jalankan: `vendor\bin\phpunit` (PowerShell). Setiap tahap menambah tesnya sendiri; tahap dianggap selesai bila seluruh tes hijau.

| Cakupan | Skenario (§10.5) | Cara |
|---|---|---|
| Otomatis: Feature/Database/Unit test | T-01–T-14, T-16, T-17, T-23–T-27, T-29, T-32–T-35 | `FeatureTestTrait`, `DatabaseTestTrait`; unit test untuk parser URL Drive (T-14), sanitasi rich text (T-32), validasi upload (T-33), validasi URL link eksternal (T-26) |
| Otomatis dengan klien tiruan (fake) | T-18–T-22 (WP dan SAPA) | Antarmuka `WpClientInterface` / `SapaAdapterInterface` diganti kelas tiruan di tes |
| Manual | T-15 (jaringan Drive nyata), T-28 (responsif), T-30, T-31 (waktu session), T-36–T-38 (hosting production) | Dicek di browser/hosting; hasil dicatat di STATUS |

Catatan: tes otomatis hanya bernilai jika dijalankan. Jika alat AI di repo punya terminal, minta AI menjalankannya dan menempelkan hasilnya; jika tidak, kamu yang menjalankan `vendor\bin\phpunit` di lokal dan menempelkan kegagalannya ke AI.
