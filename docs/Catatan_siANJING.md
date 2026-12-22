# Catatan Pembacaan Kode PPID — Peta dan Log

> Dokumen kerja untuk memahami implementasi repository sebelum merancang website CI4 baru.
> Basis pemetaan: branch `main`, tree SHA `1a82ecb4a6dd3f66c7ab3b260c1046580196eb15`.
> Status dokumen ini: **peta awal selesai; pembacaan file per file belum selesai**.

## 1. Batas pembacaan

1. **Tidak membaca seluruh source framework CodeIgniter 4.** Source framework berada pada dependency Composer, bukan kode aplikasi yang perlu dibedah satu per satu.
2. File bawaan/skeleton CI4 di dalam repository hanya dibaca jika berpengaruh pada konfigurasi atau perilaku aplikasi. Contoh utama: `app/Config/Routes.php`, lalu konfigurasi relevan seperti `Filters.php`, `Database.php`, `App.php`, `Autoload.php`, `Services.php`, `Security.php`, dan konfigurasi autentikasi/session yang benar-benar dipakai.
3. Fokus utama adalah **kode aplikasi PPID**: Controllers, Models, Services, Libraries, Filters, Commands, Helpers, Contracts, Views, migrations, seeders, scripts, tests, serta CSS/JS buatan aplikasi.
4. Folder `vendor/` bukan kode buatan proyek. Tidak dibaca file demi file; dependency dicatat dari `composer.json` dan dipelajari pada bagian yang dipakai aplikasi bila diperlukan.
5. File gambar/font/vendor asset tidak dibaca seperti source code. Dicatat sebagai aset dan ditelusuri pemakaiannya dari view/CSS/JS.
6. Setiap file yang benar-benar dibaca dicatat dengan path, kategori, fungsi, isi/implementasi aktual, relasi penting, dan status. **Tidak boleh ditandai selesai sebelum kontennya benar-benar dibaca.**

## 2. Peta repository

Hasil tree recursive branch `main`: **377 file**. Angka ini mencakup source, dokumentasi, aset, file runtime, dan file pendukung; bukan berarti 376 file harus dibaca sebagai kode aplikasi.

| Area | Jumlah file | Perlakuan |
|---|---:|---|
| Root repository | 16 | Baca file kendali proyek, dependency, konfigurasi, dan entry point yang relevan |
| `.github/workflows` | 1 | Baca workflow CI |
| `app/` seluruh subfolder | 150 | Area utama; pisahkan konfigurasi skeleton dari kode PPID |
| `assets/` | 83 | Baca CSS/JS aplikasi; inventaris aset statis dan library UI tanpa membedah file biner |
| `database/` | 12 | Baca fixture dan konfigurasi/berkas database yang ada |
| `database/patches/` | 9 | Baca patch SQL satu per satu dan catat dampaknya |
| `docs/` | 49 | Dokumen normatif dan petunjuk kerja; bukan pengganti pembacaan kode |
| `public/` | 1 | Baca entry/aturan publik yang ada |
| `scripts/` | 8 | Baca script operasional satu per satu |
| `tests/` seluruh subfolder | 47 | Baca test dan test support; hubungkan dengan fitur yang diuji |
| `uploads/` | 2 | Inventaris file; tidak menganggap data upload sebagai source code |
| `vendor/` | 1 | Dependency eksternal; tidak dibedah sebagai kode proyek |
| `writable/` | 7 | Runtime/generated; tidak dibaca sebagai source aplikasi |

### 2.1 Peta rinci folder aplikasi

| Folder | File | Fokus |
|---|---:|---|
| `app/Commands` | 3 | Perintah sinkronisasi/operasional |
| `app/Config` | 44 | Hanya konfigurasi relevan yang mengubah perilaku aplikasi; bukan semua default CI4 |
| `app/Config/Boot` | 3 | Periksa hanya bila ada modifikasi atau pengaruh terhadap runtime |
| `app/Contracts` | 1 | Kontrak integrasi |
| `app/Controllers` | 7 | Controller publik dan dasar |
| `app/Controllers/Manager` | 8 | Alur admin/operator dan otorisasi |
| `app/Database/Migrations` | 1 | Skema database melalui migration |
| `app/Database/Seeds` | 11 | Data awal dan aturan seed |
| `app/Filters` | 4 | Autentikasi, otorisasi, pembatasan akses |
| `app/Helpers` | 1 | Fungsi helper |
| `app/Language` | 2 | Resource bahasa |
| `app/Libraries` | 7 | Komponen/library aplikasi |
| `app/Models` | 1 | Akses dan aturan data |
| `app/Services` | 8 | Logika bisnis dan integrasi |
| `app/Views` | 44 | Template publik, manager, auth, komponen objek, dan error |
| `app/ThirdParty` | 1 | Inventaris; cek apakah kode lokal atau library pihak ketiga |

> Jumlah di tabel rinci adalah jumlah file yang tercatat di masing-masing folder pada tree, bukan perkiraan.

## 3. Urutan pembacaan

Urutan ini sengaja mengikuti alur sistem agar pembacaan tidak lompat-lompat.

### Tahap 0 — Pegangan dan konfigurasi aplikasi
- `AGENTS.md`, `composer.json`, `README.md` (untuk konteks, bukan norma utama).
- Dokumen aktif: `docs/MASTER-CMS.md`, `docs/00-ringkasan-ai.md`, `docs/STATUS.md`.
- Konfigurasi yang benar-benar berpengaruh: Routes, Filters, Database, App, Autoload, Services, Security, Auth/AuthGroups, Session, Migrations, dan konfigurasi spesifik PPID lain yang terbukti dipakai.
- Catat batas CI4 skeleton vs modifikasi PPID.

### Tahap 1 — Pintu masuk dan akses
- Routes → Filters → BaseController → controller autentikasi/manager.
- Telusuri role Super Admin dan Operator dari route sampai pemeriksaan di controller/service.

### Tahap 2 — Model data
- Migration → Models → Seeds → fixtures/patch SQL.
- Cocokkan tabel, relasi, constraint, dan transaksi dengan Master CMS v3.7.

### Tahap 3 — Logika bisnis dan integrasi
- Services, Libraries, Contracts, Commands, Helpers.
- Kelompokkan per domain: halaman/blok, objek, item konten, media, embed, Drive Album, SAPA, WordPress, SEO, audit, dan pengaturan.

### Tahap 4 — Controller per domain
- Controller dibaca satu per satu, lalu hubungkan method, route, service, model, view, dan aturan akses.
- Dahulukan alur CRUD dan alur publik yang dipakai pengunjung.

### Tahap 5 — Tampilan dan frontend
- Views per domain, layout, partial, komponen objek, halaman publik dan manager.
- CSS/JS aplikasi dibaca satu per satu; aset Sneat/library pihak ketiga dicatat sebagai dependency UI, bukan dianggap kode bisnis PPID.

### Tahap 6 — Pengujian dan otomasi
- Tests unit/feature/session/database dan support.
- Scripts dan workflow CI.
- Catat perilaku yang diuji dan celah yang belum diuji; jangan mengklaim tes lulus tanpa menjalankannya.

### Tahap 7 — Rekonsiliasi pemahaman
- Telusuri silang seluruh catatan dan Master CMS v3.7.
- Susun gambaran arsitektur aktual, alur data, dependensi, fitur yang bisa dipertahankan, dan masalah yang perlu diperbaiki.
- Baru setelah itu susun rancangan website CI4 baru.

## 4. Status pembacaan

| Tahap | Status | Catatan |
|---|---|---|
| Pemetaan tree repository | **Selesai** | 376 file terinventarisasi dari tree branch main |
| Dokumen pegangan | Berjalan | Master CMS v3.7 dan sebagian aturan repository sudah diperiksa |
| Konfigurasi relevan | Belum selesai | Beberapa file sudah pernah dibaca pada konteks sebelumnya; akan diverifikasi dan dicatat ulang secara terstruktur |
| Kode aplikasi PPID | Belum selesai | Belum ada klaim bahwa seluruh file sudah dibaca |
| Database dan integrasi | Belum selesai | Menunggu pembacaan per file |
| Views dan frontend | Belum selesai | Menunggu pembacaan per file |
| Tests, scripts, CI | Belum selesai | Menunggu pembacaan per file |

## 5. Format catatan setiap file

Untuk setiap file yang dibaca, gunakan format berikut:

### `path/ke/file`
- **Kategori:** CI4 skeleton / konfigurasi PPID / kode aplikasi PPID / test / script / aset / dependency.
- **Fungsi:** tanggung jawab file.
- **Isi aktual:** class, method, aturan, query, validasi, proses, atau struktur penting yang benar-benar ada di file.
- **Relasi:** route, controller, service, model, view, tabel, file, atau integrasi yang berhubungan.
- **Catatan:** perilaku penting, batasan, dan hal yang harus dipertahankan/diperiksa.
- **Status:** selesai dibaca / belum dibaca.

## 6. Aturan kerja

- Kerjakan di branch `main`, sesuai `AGENTS.md`.
- Jangan mengubah kode aplikasi selama tahap inventaris/pembacaan kecuali ada instruksi terpisah.
- Catatan harus bertambah berdasarkan file yang sungguh-sungguh dibaca, bukan hasil menebak dari nama file.
- Jangan mengulang audit umum jika pekerjaan yang diminta adalah membaca implementasi.
- Jangan mengarang konten resmi atau data produksi.
- Jangan mengubah database produksi, menghapus data, atau menjalankan patch database tanpa kebutuhan dan prosedur aman.
