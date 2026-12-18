# START POINT — PPID CMS v3.0

> **Tanggal:** 18 Desember 2026, 16:35 WIB  
> **Repository:** `Al-Faroz/ppid_mtsn4jbg`  
> **Branch:** `main`  
> **Baseline audit:** `4ad8bdb3adf94d536bec51d12366240e1c15ffb3`  
> **Master normatif:** `docs/MASTER-CMS-v3.0.md`  
> **Plan:** `docs/PLAN-REFACTORING-v3.0.md`

Dokumen ini menjadi titik awal operasional setelah audit repository dan dump SQL. Tujuannya mencegah pengulangan reset, pengujian, dan pekerjaan lama yang tidak lagi sesuai kondisi aktual.

## 1. Baseline yang telah diverifikasi

### Repository dan tes
- Repository `main` pada commit `4ad8bdb3adf94d536bec51d12366240e1c15ffb3`.
- Tree Git memuat 272 file terlacak.
- CI push #428: PASS pada MySQL 5.7 dan MariaDB 10.4.
- PHPUnit lokal terakhir yang dilaporkan pemilik proyek: 87 tests / 324 assertions PASS.
- Pemilik proyek telah melakukan pengujian browser Super Admin dan Operator sebelumnya. Jangan meminta pengujian browser yang sama diulang. Detail skenario yang tidak tersimpan sebagai bukti tidak boleh diklaim lulus secara spesifik.

### Dump database
Dump `ppid (4).sql` berisi 30 tabel. Sembilan tabel memiliki data:

| Tabel | Jumlah |
|---|---:|
| users | 3 |
| auth_groups_users | 3 |
| auth_identities | 3 |
| auth_logins | 21 |
| settings | 51 |
| jenis_objek | 7 |
| jenis_konten | 13 |
| log_audit | 39 |
| migrations | 4 |

Tabel konten utama kosong, termasuk `halaman`, `halaman_blok`, `halaman_blok_media`, `halaman_objek`, `objek`, `item_konten`, `file`, `menu`, `sub_menu`, `kategori_data`, `tahun`, `struktur_organisasi`, `redirect`, dan `indeks_pencarian`.

**Kesimpulan database:** tidak perlu mengulang penghapusan konten berdasarkan dump terbaru ini. Jangan memakai inventaris dump lama yang pernah mencatat 38 halaman, 49 objek, 48 relasi, 8/33 navigasi, dan 33 indeks pencarian. Data `jenis_konten` (13 record) tetap diperlakukan sebagai metadata legacy sampai dependensi ditinjau.

## 2. Data yang wajib dilindungi

Jangan hapus atau reset:
- Seluruh tabel Shield/authentication dan akun pengguna.
- Tabel Settings.
- `log_audit`.
- Konfigurasi environment, kredensial, dan secret.
- `database/vendor-shield.sql`.

Tidak ada reset database aplikasi `ppid` sebagai bagian dari penetapan titik awal ini.

## 3. Arsitektur dan keputusan v3.0

- Master CMS v3.0 adalah sumber kebenaran; dokumen v2.4 yang belum direkonsiliasi hanya arsip.
- `halaman_blok` adalah sumber kebenaran susunan blok Page Editor.
- `halaman_blok_media` adalah relasi media inline; implementasinya belum lengkap.
- `halaman_objek` dipertahankan sebagai legacy/adapter transisi, bukan arsitektur editor aktif kedua.
- Halaman dinamis baru memperoleh satu blok Rich Text kosong secara atomik.
- Landing Page adalah rezim khusus, bukan halaman dinamis biasa.
- Registry aktif memiliki tepat tujuh jenis Objek khusus: Button CTA, Datatable, Grafik, Statistik, Kalender, Album Foto Google Drive, dan Embed Internal.
- Rich Text dan gambar inline adalah kemampuan native editor, bukan jenis Objek Library.
- Kategori klasifikasi PPID Berkala, Serta Merta, Setiap Saat, dan Dikecualikan tidak diperlukan dan tidak boleh di-seed. Tabel kategori/FK dipertahankan sementara untuk kompatibilitas.
- Tahun tidak di-seed statis.
- Tidak ada seed konten, navigasi, atau organisasi mockup yang belum disetujui.

## 4. Implementasi yang tersedia

- Autentikasi Shield, role Super Admin/Operator, session controls, login throttling, dashboard, Settings, dan audit log.
- Fondasi Halaman dan blok.
- Page Editor berbasis `halaman_blok`.
- Library tujuh jenis Objek khusus.
- Operasi edit Rich Text, attach objek reusable, reorder, aktif/nonaktif, soft-delete, dan restore.
- Pembuatan instance dari konteks editor tidak otomatis memasang instance ke halaman; pemasangan dilakukan melalui aksi attach terpisah.

## 5. Status Tahap 4C dan gap yang masih harus dikerjakan

Implementasi awal Tahap 4C sudah masuk `main`:
- Toolbar Rich Text menggunakan DOM Range, bukan `document.execCommand`, termasuk perataan paragraf dan garis pemisah.
- Media Library mendukung upload gambar JPG/PNG/GIF/WebP maksimal 5 MB dan dimensi dibatasi 6000 × 6000 / 20 megapiksel, metadata judul/alt, soft delete dengan pemeriksaan referensi, serta arsip dan pemulihan.
- File disimpan di luar webroot (`writable/uploads/media`) dan disajikan melalui endpoint gambar terkontrol.
- Gambar dapat disisipkan dengan alt text, caption, perataan, dan lebar; sanitizer mengizinkan hanya record Media Library aktif.
- `halaman_blok_media` disinkronkan dalam transaksi yang sama dengan penyimpanan HTML.
- Tes feature/unit untuk sanitasi, pemakaian media berulang, caption/alignment/ukuran, larangan menghapus media terpakai, path traversal, penyajian byte gambar, edit metadata, soft delete, dan akses Media Library telah ditambahkan.

Tahap 4C **belum diterima**. CI run #491 telah lulus pada MySQL 5.7 dan MariaDB 10.4 (95 tests / 371 assertions pada masing-masing DB). Penerimaan browser tetap perlu dilakukan ketika pemilik proyek kembali dapat mengakses laptop. Editor masih berbasis `contenteditable` native; paste kompleks dan selection lintas paragraf perlu acceptance browser.
3. Renderer publik belum membaca `halaman_blok`; `Home::index()` masih placeholder dan route slug dinamis belum selesai.
4. Landing Page dan preview publik belum selesai.
5. Integrasi runtime Google Drive dan Embed Internal belum selesai.
6. Sisa kategori/tahun pada controller, form, dan validasi harus direkonsiliasi dengan keputusan taxonomy.
7. Navigasi belum dikonfigurasi; jangan mengarang slug, URL, kode resmi submenu Program Madrasah, atau identitas halaman yang belum diberikan.

## 6. Risiko reset database — tindakan pengamanan

Script lama `scripts/db-reset.ps1` dapat menghapus semua tabel dalam target dan menjalankan seeder aplikasi tanpa jaminan koneksi seeder mengarah ke database tes. Itu berisiko menghapus autentikasi, Settings, audit, atau bahkan menyentuh database yang salah.

Perbaikannya:
- Script hanya menerima sakelar `-Test`.
- Target dikunci ke `ppid_test`; nama database tidak dapat diganti.
- Script hanya membangun ulang skema test dari `database/vendor-shield.sql` dan `database/schema.sql`.
- Script tidak menjalankan `php spark db:seed`.
- Tanpa `-Test`, script berhenti sebelum melakukan operasi database.

Jalankan dari root repo:
```powershell
.\scripts\db-reset.ps1 -Test
```
Perintah ini bersifat destruktif hanya terhadap database uji `ppid_test`. Jangan jalankan sebelum memastikan database tersebut memang database tes yang boleh dibangun ulang. Seeder/test fixture harus dijalankan melalui mekanisme pengujian yang secara eksplisit memakai konfigurasi database tes.

## 7. Urutan pengerjaan berikutnya

1. Selesaikan rekonsiliasi dokumen dan pengamanan reset (pekerjaan titik awal ini).
2. Tutup acceptance 4B berdasarkan bukti yang telah tersedia: PHPUnit 87/324, CI #428, dan browser acceptance yang sudah dilakukan pemilik proyek. Jangan mengarang detail hasil browser yang tidak tercatat.
3. Selesaikan dan verifikasi implementasi Tahap 4C yang sedang berjalan. Jangan menandai 4C diterima sebelum CI dan acceptance browser.
4. Setelah 4C diterima, lanjutkan 4D–4J satu tahap per satu tahap mengikuti acceptance Plan.
5. Tahap pengisian konten resmi dilakukan setelah CMS diterima dan berdasarkan materi dari pemilik proyek.

## 8. Aturan eksekusi

- Selalu fetch ulang head `main` sebelum perubahan.
- Main-only; tidak branch/PR paralel; tidak force push.
- Satu tahap dan satu acceptance gate pada satu waktu.
- Jangan menyentuh database aplikasi tanpa backup terverifikasi, inventaris terkini, simulasi, daftar dampak, dan persetujuan eksplisit.
- Jangan meminta pengguna mengulang tes yang sudah dilakukan tanpa alasan spesifik.
- Jangan menyatakan tes/browser/CI lulus jika belum ada hasil nyata.
- Setiap laporan perubahan wajib menyebut commit SHA, file berubah, tes yang dijalankan, dan hasilnya.

## 9. Referensi operasional

- Status terkini: `docs/STATUS.md`
- Riwayat perubahan: `docs/CHANGELOG.md`
- Plan dan acceptance: `docs/PLAN-REFACTORING-v3.0.md`
- Master normatif: `docs/MASTER-CMS-v3.0.md`
- Desain data: `docs/DESAIN-MODEL-DATA-v3.0.md`
- Struktur menu: `docs/STRUKTUR-MENU-AWAL-WEBSITE.md`
