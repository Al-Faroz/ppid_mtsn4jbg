# DESAIN MODEL DATA — PPID CMS v3.1
## 19 Desember 2026

Dokumen turunan dari MASTER-CMS.md. Skema fisik kanonis adalah database/schema.sql; migrasi database lama adalah database/patches/003_retire_legacy_page_and_category_schema.sql. Jika narasi dokumen ini berbeda dari skema aktual, Master CMS dan skema kanonis menjadi acuan.

## 1. Prinsip model

1. Halaman, konten, media, objek reusable, navigasi, dan sumber integrasi dipisahkan.
2. halaman_blok adalah satu-satunya mekanisme penempatan konten dan objek pada halaman.
3. Teks Kaya adalah konten native halaman. Gambar dapat disisipkan di dalam Teks Kaya dan direlasikan melalui halaman_blok_media.
4. Objek reusable hanya untuk komponen yang memiliki konfigurasi/perilaku mandiri: CTA, Datatable, Grafik, Statistik, Kalender, Album Foto Drive, dan Embed Internal.
5. item_konten menyimpan baris data yang dipakai objek tertentu, bukan konten halaman bebas.
6. Navigasi disimpan sebagai data dan menunjuk halaman melalui foreign key.
7. Data dummy diberi penanda is_mockup; data contoh tidak boleh diperlakukan sebagai fakta resmi.
8. Akun, autentikasi, Settings, audit, dan secret bukan bagian dari reset konten website.

## 2. Kelompok tabel aplikasi

Skema aplikasi v3.1 berisi 18 tabel:

| Kelompok | Tabel | Fungsi |
|---|---|---|
| Halaman/editor | halaman | Identitas halaman, slug, regime/template, status, metadata SEO, penanda mockup |
| Halaman/editor | halaman_blok | Urutan blok Teks Kaya dan referensi objek pada halaman |
| Halaman/editor | halaman_blok_media | Relasi media yang digunakan blok halaman |
| Navigasi | menu | Menu tingkat atas, urutan, status, dan halaman tujuan |
| Navigasi | sub_menu | Parent menu, urutan, status, dan halaman tujuan |
| Library Objek | jenis_objek | Registry tipe objek, skema field, dan konfigurasi default |
| Library Objek | objek | Instance objek reusable, payload, konfigurasi, status, dan penanda mockup |
| Data objek | item_konten | Baris data untuk objek seperti Datatable dan Kalender |
| Data objek | tahun | Referensi tahun yang dikelola operator |
| Media | file | Metadata file/media yang dikelola aplikasi |
| Organisasi | struktur_organisasi | Data struktur organisasi |
| URL | redirect | Pemetaan alamat lama ke alamat halaman baru |
| Audit | log_audit | Riwayat tindakan administratif |
| Pencarian | indeks_pencarian | Indeks turunan untuk pencarian |
| Integrasi | wp_cache_post | Cache artikel WordPress/Matsafour |
| Integrasi | wp_log_sinkron | Catatan sinkronisasi sumber WordPress |
| Integrasi | sapa_metrik | Data metrik integrasi SAPA |
| Integrasi | sapa_log_sinkron | Catatan sinkronisasi SAPA |

Tabel autentikasi Shield dan Settings berasal dari skema paket yang dikelola terpisah melalui database/vendor-shield.sql dan migrasi paket. Jangan menggandakan definisi tabel paket pada skema aplikasi.

## 3. Relasi inti

### 3.1 Halaman dan blok

- Satu halaman memiliki banyak halaman_blok.
- halaman_blok.jenis_blok membedakan blok konten native (Teks Kaya) dan blok referensi objek.
- Blok objek memiliki objek_id; blok Teks Kaya menyimpan konten pada kolom konten.
- halaman_blok_media menghubungkan blok dengan file/media yang digunakan inline.
- Urutan blok ditentukan oleh urutan; status aktif dan soft-delete mengatur visibilitas.

### 3.2 Objek dan item data

- jenis_objek mendefinisikan tipe komponen yang tersedia.
- objek.jenis_objek_id menghubungkan instance ke registry.
- objek.data menyimpan payload konten objek; objek.konfigurasi menyimpan pengaturan instance.
- item_konten.objek_id menghubungkan baris data ke objek pemiliknya.
- item_konten.tahun_id bersifat opsional dan menunjuk ke tahun.
- Penggunaan objek pada halaman hanya dicatat melalui halaman_blok; tidak ada relasi penempatan paralel.

### 3.3 Navigasi

- menu dan sub_menu menunjuk halaman melalui halaman_id.
- Menu induk dapat menjadi grup tanpa halaman tujuan.
- Slug halaman bersifat unik dan dapat bertingkat, misalnya ppid/profil.
- Link internal dibangun melalui helper URL aplikasi agar tetap benar ketika aplikasi berada di subfolder.

### 3.4 Media

- File disimpan sebagai metadata pada tabel file.
- Hubungan media inline ke konten halaman disimpan di halaman_blok_media.
- File fisik, metadata, teks alternatif, dan penggunaan media harus konsisten.
- Jangan menyimpan secret atau token integrasi di metadata media atau konten HTML.

## 4. Struktur yang dipensiunkan

Struktur berikut tidak boleh muncul pada skema target v3.1 atau dipakai oleh controller, editor, renderer, dan seeder aktif:

| Struktur lama | Pengganti/penanganan |
|---|---|
| halaman_objek | Penempatan objek melalui halaman_blok; patch 003 memindahkan relasi lama sebelum menghapus tabel |
| halaman.jenis_konten_id | Regime/template halaman dan komposisi blok; halaman dinamis mendapat Teks Kaya |
| jenis_konten | Tidak lagi menjadi registry halaman |
| kategori_data | Klasifikasi PPID lama tidak dipakai; label lama pada item dipertahankan sebagai teks ringkasan saat migrasi |
| item_konten.kategori_id | Tidak ada relasi kategori; tahun_id tetap tersedia |

Jangan menghidupkan kembali struktur tersebut sebagai fallback. Jangan membuat dua mekanisme aktif untuk fungsi yang sama.

## 5. Kebijakan migrasi

1. Backup penuh database sebelum patch.
2. Pastikan target adalah database aplikasi yang benar.
3. Patch 003 memindahkan relasi dari halaman_objek ke halaman_blok, mengarsipkan nama kategori lama sebagai teks ringkasan, lalu menghapus tabel/kolom legacy.
4. Migrasi tidak menghapus tabel pengguna, autentikasi Shield, Settings, konfigurasi, secret, atau audit.
5. Setelah migrasi, jalankan DatabaseSeeder secara idempoten.
6. Database pengujian harus dibangun terpisah dan tidak boleh menggunakan database aplikasi.
7. Verifikasi skema, foreign key, jumlah akun/Settings, jumlah seed, serta rendering halaman.

## 6. Baseline seed website

Seed awal dari DATA-MENU-HALAMAN-SEED.md:
- 35 halaman: 1 Landing Page dan 34 halaman dinamis.
- 7 menu utama dan 29 submenu.
- 34 objek awal yang digunakan pada halaman.
- 21 item konten simulasi untuk tabel layanan, informasi berkala, informasi serta-merta, dan prestasi.
- 68 blok halaman: 34 Teks Kaya dan 34 blok objek.

Semua konten contoh diberi penanda mockup. Pada environment production, halaman dan item simulasi dibuat draft.

## 7. Acceptance model data

- [ ] Tidak ada tabel/kolom legacy pada skema fresh.
- [ ] Semua relasi foreign key sesuai skema.
- [ ] Satu-satunya penempatan objek pada halaman melalui halaman_blok.
- [ ] Semua tautan menu menunjuk halaman yang valid.
- [ ] Slug bertingkat dapat disimpan dan diakses.
- [ ] Seeder idempoten dan tidak menggandakan halaman, menu, blok, objek, atau item.
- [ ] Patch migrasi mempertahankan penempatan objek lama dan label kategori sebagai teks.
- [ ] Akun, autentikasi, Settings, secret, dan audit tetap terjaga.
- [ ] Data simulasi tidak dipublikasikan sebagai konten resmi.
