# Analisa Lengkap Repository dan Audit Koding PPID MTsN 4 Jombang

**Tanggal audit:** 20 Desember 2026  
**Branch:** `main`  
**Commit basis audit:** `db237a9f9203208fb75b5bc18449a0a8ad9850c1` (perlu diperbarui ke HEAD setelah dokumen ini di-commit)  
**Metode:** inventaris seluruh Git tree, pembacaan kode pada jalur aplikasi utama, konfigurasi, schema/patch, seeder, dokumentasi normatif, tes, dan workflow CI. Audit ini bersifat static code review; bukan pengganti PHPUnit/CI maupun pengujian browser lokal.

---

## 1. Ringkasan eksekutif

Repository memiliki fondasi CMS yang sudah cukup luas: autentikasi, dashboard, Page Editor berbasis blok, Library Objek, Media Library, renderer publik, SEO dasar, audit log, integrasi WordPress, SAPA, Google Drive, dan Embed Internal.

Inventaris branch `main` saat audit menemukan **339 file terlacak**, termasuk 10 controller, 8 service, 41 view, 47 file konfigurasi, dan 36 file PHP tes. Aset Sneat, dokumentasi, SQL, skrip PowerShell, dan dependensi Composer juga berada di repository. Folder `vendor/` dijaga dengan aturan web-access; dependensi dikunci oleh `composer.lock`.

**Kesimpulan:** aplikasi bukan lagi CMS kosong/prototipe, tetapi belum layak disebut selesai produksi. Area yang paling membutuhkan perhatian bukan sekadar tampilan, melainkan konsistensi dokumentasi, penerapan database, cakupan pengujian alur bisnis, observabilitas integrasi, dan acceptance browser/role.

### Status risiko keseluruhan

| Area | Penilaian | Catatan |
|---|---|---|
| Fondasi framework dan dependensi | Baik | CI4 4.7, PHP 8.2+, Shield, Settings, HTMLPurifier |
| Autentikasi dan pembatasan route | Baik, perlu uji role menyeluruh | Session filter, group, timeout, throttle, Super Admin |
| Model halaman dan blok | Baik | `halaman_blok` menjadi penempatan konten |
| Library Objek | Baik, acceptance belum lengkap | Tujuh tipe aktif |
| Media Library | Baik | Upload dibatasi, penyimpanan di luar webroot, delivery memvalidasi file |
| Integrasi eksternal | Cukup baik | Allowlist dan cache lokal, perlu uji kegagalan nyata |
| Landing Page | Sedang berkembang | Visual dan konten perlu acceptance desktop/mobile |
| Database dan upgrade | Perlu verifikasi lokal | Schema SQL + patch, bukan migration aplikasi |
| Dokumentasi | **Perlu dibereskan** | Versi Master, README, AGENTS, STATUS tidak seragam |
| Pengujian | Belum cukup untuk klaim produksi | CI terbaru masih berjalan; browser test manual belum tercatat |

---

## 2. Peta struktur repository

### Aplikasi
- `app/Config`: route, database, filter, security, CSP, session, settings, service, validation.
- `app/Controllers`: Home, PublicPage, Dashboard, Halaman, Objek, ItemKonten, Media, Master, Preview.
- `app/Services`: PageBlockService, PageRendererService, IntegrationDatasetService, WordPress/SAPA/Drive sync, Google Drive API/token.
- `app/Libraries`: AuditLogger, AdminSessionPolicy, LoginAttemptPolicy, TrustedSourceRegistry.
- `app/Filters`: AdminSessionTimeout, LoginAttemptThrottle, SuperAdminOnly.
- `app/Views`: Auth, manager, public, komponen objek, error.
- `app/Database/Seeds`: registry, taxonomy, admin, settings, organisasi, halaman, navigasi, kanal resmi.

### Data dan deployment
- `database/schema.sql`: schema instalasi fresh.
- `database/patches/001–005`: perubahan schema bertahap untuk blok, kalender, penghapusan legacy, Drive, dan SAPA.
- `database/fixtures`: fixture migrasi legacy.
- `scripts`: upgrade, reset database tes, seed tes, update dependencies, export schema.
- `.github/workflows/ci.yml`: CI PHP 8.2 dengan MariaDB 10.4 dan MySQL 5.7.
- `tests`: 36 file PHP tes pada inventaris saat audit.

### Stack terverifikasi dari source
- PHP `^8.2`
- CodeIgniter Framework `^4.7`
- CodeIgniter Shield `^1.5`
- CodeIgniter Settings `^2.1`
- HTMLPurifier `^4.19`
- PHPUnit `^10.5.16`
- Bootstrap/Sneat untuk dashboard.
- MySQL 5.7 dan MariaDB 10.4 menjadi target kompatibilitas CI.

---

## 3. Arsitektur dan alur aplikasi

### 3.1 Alur publik
1. `Home::index` mencari Landing Page publish melalui `PageRendererService`.
2. Renderer membaca konfigurasi Hero dan dataset SAPA.
3. Konten section diambil dari `halaman_blok`.
4. Blok teks kaya disanitasi; blok objek dirender oleh template berdasarkan registry.
5. Dataset WordPress/SAPA dibaca dari snapshot lokal, bukan meminta API eksternal setiap pengunjung.
6. `PublicPageController` menangani slug bertingkat dan redirect satu-hop menuju halaman publish.

**Keputusan arsitektur tepat:** rendering publik tidak bergantung pada ketersediaan API eksternal secara langsung. Cache/snapshot mengurangi latensi dan kegagalan berantai.

### 3.2 Alur pengelolaan
- Route `manager/*` dilindungi session, `ppidSession`, dan group Super Admin/Operator.
- Dashboard membaca ringkasan halaman, objek, media, menu, mockup, sinkronisasi, dan activity log.
- Page Editor mengelola teks kaya, pemasangan objek, urutan, status aktif, soft delete, dan restore.
- Library Objek mengelola instance reusable.
- Item Konten mengelola baris Datatable/Kalender.
- Media Library menangani upload, pencarian, metadata, soft delete, restore, dan delivery publik.
- MasterController mengelola konfigurasi sistem, user, navigasi, sumber integrasi, dan sinkronisasi.

### 3.3 Tujuh jenis objek aktif
1. CTA Button
2. Datatable
3. Grafik
4. Statistik
5. Kalender
6. Album Foto Google Drive
7. Embed Internal

Pemeriksaan `PageBlockService`, `ObjekController`, registry, dan view menunjukkan pola renderer terpisah untuk jenis objek. Pertahankan satu sumber penempatan: `halaman_blok`; jangan menghidupkan kembali relasi paralel.

---

## 4. Database dan integritas data

1. Schema aplikasi berada di `database/schema.sql`; tidak ditemukan migration aplikasi aktif pada `app/Database/Migrations`. Migrasi Shield/Settings berasal dari paket.
2. Patch bernomor merupakan perubahan schema yang harus diterapkan berurutan sesuai prosedur upgrade.
3. Payload konfigurasi dan data objek memakai LONGTEXT agar kompatibel dengan MySQL 5.7/MariaDB 10.4.
4. Seeder harus idempoten dan tidak boleh menimpa konten operator yang sudah diedit.
5. Database tes dikonfigurasi terpisah dari database aplikasi. `phpunit.dist.xml` menunjuk `ppid_test`; `Config/Database.php` memakai group tes pada environment testing atau override khusus.
6. Database lokal `ppid` tidak diperiksa langsung melalui koneksi pada audit ini. Kondisi tabel/record lokal harus diverifikasi oleh pemilik proyek dari mesin lokal; jangan menyimpulkan data lokal sama dengan dump historis.
7. Jangan menjalankan reset, patch manual, truncate, atau seeder massal terhadap `ppid` tanpa backup dan instruksi eksplisit.

**Pekerjaan database berikutnya:** verifikasi patch 001–005 terhadap kondisi aktual database `ppid`, pastikan versi patch tercatat, cek FK/index, lalu jalankan skenario upgrade pada salinan database sebelum produksi.

---

## 5. Keamanan dan kontrol akses

### Yang sudah tersedia
- Shield sebagai autentikasi.
- Login rate limit dan throttle percobaan login.
- Session timeout khusus admin.
- Filter Super Admin.
- Logout hanya POST.
- CSRF global.
- Secure Headers.
- Sanitasi rich text dengan HTMLPurifier.
- URL WordPress, Drive, dan Embed dibatasi melalui validasi/allowlist.
- Upload gambar dibatasi MIME, ukuran, dimensi, nama acak, dan lokasi penyimpanan di luar webroot.
- Media delivery memeriksa record aktif, path containment, ukuran, dan MIME fisik.
- Audit log mencatat aksi pengelolaan.

### Hal yang tetap harus diuji
- Matriks akses setiap route dan aksi untuk Super Admin vs Operator.
- Percobaan akses ID objek/halaman milik record yang tidak boleh diubah.
- Upload file yang MIME-nya dipalsukan, file terlalu besar, file rusak, serta path traversal.
- XSS pada judul, ringkasan, metadata, rich text, alt text, dan hasil integrasi.
- Redirect eksternal dan SSRF pada seluruh integrasi.
- Kebocoran detail exception pada production.
- Header CSP untuk semua jenis Embed yang sah.

Tidak ada klaim bahwa audit penetrasi eksternal telah dilakukan.

---

## 6. Integrasi dan sinkronisasi

### WordPress Matsafour
- Membaca REST API publik.
- Memvalidasi host HTTPS.
- Menormalisasi judul/ringkasan.
- Menyimpan cache pada `wp_cache_post`.
- Memiliki log sinkronisasi.
- Ekstraksi gambar kini diperluas: featured media lebih dahulu, lalu gambar inline pada konten artikel (`src`, lazy attributes, dan `srcset`).
- Cache lama dipertahankan jika respons parsial/tidak valid.

**Risiko operasional:** perlu sinkronisasi paksa setelah deploy agar kolom gambar pada snapshot lama yang NULL diperbarui. Pastikan URL gambar benar-benar dapat diakses browser dan tidak diblokir hotlink/CSP.

### SAPA
- Menyimpan ringkasan, distribusi rating, dan data per layanan pada snapshot lokal.
- Renderer menampilkan ringkasan pada panel Hero.
- Perlu acceptance terhadap data kosong, data stale, timeout, respons rusak, dan perubahan format sumber.

### Google Drive
- Sumber folder memakai registry tepercaya.
- Sinkronisasi menyimpan snapshot file album.
- URL thumbnail dan web-view divalidasi sebelum dipakai.
- Uji izin folder, file yang dihapus, thumbnail kadaluarsa, dan kegagalan kredensial tetap diperlukan.

### Embed Internal
- Origin dan prefix path memakai allowlist HTTPS.
- URL hasil resolver dibatasi pada sumber yang telah terdaftar.
- Perlu uji CSP dan responsive iframe pada tiap origin yang disetujui.

---

## 7. Temuan audit prioritas

### AUD-01 — Dokumen instruksi repository saling bertentangan
**Prioritas: Tinggi | Status: belum dibereskan pada saat audit**

- `AGENTS.md` masih menunjuk `docs/MASTER-CMS-v3.0.md` yang tidak ada dalam tree dan menyatakan Master v3.0 sebagai normatif.
- `README.md` menyebut Master v3.1.
- `docs/MASTER-CMS.md` pada branch saat audit memiliki header v3.2.
- `docs/STATUS.md` menyatakan implementasi v3.3 dan head lama.
- `docs/CHANGELOG.md` sudah memuat pekerjaan v3.3.

Dampak: AI/developer/operator dapat mengikuti dokumen yang berbeda dan melakukan pekerjaan yang salah.  
Tindakan: satukan semua rujukan ke satu Master CMS aktif, selaraskan nomor versi, dan update STATUS dengan HEAD/CI terkini.

### AUD-02 — Acceptance browser dan role belum menjadi bukti yang konsisten
**Prioritas: Tinggi | Status: perlu dilakukan**

Tes otomatis menguji kontrak, route, service, dan sebagian alur feature. Namun screenshot lokal menunjukkan masih ada cacat visual/duplikasi section pada Landing Page. CI tidak memeriksa kualitas visual, browser cache, ukuran logo/favicons, atau pengalaman operator.

Tindakan: checklist browser desktop/tablet/mobile, keyboard, image loading, empty state, dan uji role harus menjadi acceptance terpisah yang tercatat.

### AUD-03 — Konsistensi schema, patch, dan database lokal harus dibuktikan
**Prioritas: Tinggi | Status: menunggu verifikasi lokal**

Repository mempunyai schema fresh, patch SQL, fixture legacy, dan script upgrade. Audit source tidak membuktikan patch sudah diterapkan pada database lokal `ppid`.  
Tindakan: jalankan pemeriksaan versi patch, tabel, FK, index, jumlah akun, dan Settings setelah backup. Tidak perlu reset database jika tidak ada gap yang mengharuskannya.

### AUD-04 — Lapisan controller masih menampung banyak tanggung jawab
**Prioritas: Sedang | Status: rekomendasi refactor bertahap**

`MasterController` mengelola CRUD master, user, settings, validasi integrasi, dan sync. `ObjekController` mengelola CRUD dan definisi form beberapa tipe objek. Ini masih dapat dipelihara pada ukuran sekarang, tetapi rawan tumbuh menjadi controller monolitik.

Tindakan: ekstrak service validasi/setting dan use-case hanya saat perubahan fitur menyentuh area tersebut; jangan refactor massal tanpa tes karakterisasi.

### AUD-05 — Penggunaan Query Builder langsung tersebar di controller
**Prioritas: Sedang | Status: diterima sementara**

Belum ada lapisan Model domain yang konsisten. Banyak controller langsung melakukan query, transaksi, audit, dan mapping data. Hal ini tidak otomatis salah, namun membuat aturan integritas tersebar.

Tindakan: prioritaskan service domain untuk operasi lintas tabel/transaksi (halaman/blok, objek, media, sinkronisasi); jangan membuat abstraksi repository generik yang tidak memberi manfaat.

### AUD-06 — Media Library membatasi format gambar
**Prioritas: Rendah | Status: diketahui**

Media upload mendukung JPG, PNG, GIF, WebP. Favicon kustom yang baru disiapkan menggunakan PNG agar sesuai format yang benar-benar diterima Media Library. ICO/SVG belum didukung sebagai upload media.

Tindakan: gunakan PNG transparan persegi 32×32 atau 48×48. Bila nanti butuh ICO multi-size/SVG, buat alur upload khusus dengan validasi sanitasi yang terpisah. Penghapusan media yang sedang dipakai logo/favicon sudah diblokir pada controller.

### AUD-07 — Metadata dan dokumentasi status tidak selalu diperbarui bersama implementasi
**Prioritas: Sedang | Status: sedang diperbaiki**

Beberapa laporan audit historis sudah menandai dirinya arsip, tetapi dokumen petunjuk aktif belum konsisten. Setiap perubahan main harus memperbarui CHANGELOG/STATUS dan tidak menulis hasil tes yang belum dijalankan.

---

## 8. Pekerjaan yang baru disiapkan pada audit ini: Logo dan favicon

Pengaturan branding ditambahkan pada **Dashboard → Pengaturan → Umum**.

- Logo madrasah dipilih dari Media Library.
- Favicon dipilih dari Media Library dengan format PNG.
- Pratinjau logo dan favicon ditampilkan pada halaman pengaturan.
- Logo digunakan pada header publik dan sidebar dashboard; bila kosong, sistem memakai monogram.
- Favicon digunakan pada website publik dan dashboard; bila kosong, memakai ikon bawaan.
- Path hanya menerima format internal `/media/{id}`; controller memeriksa record file aktif sebelum menyimpan.
- Tidak memerlukan kolom/tabel baru; memakai CodeIgniter Settings dan tabel Media Library yang sudah ada.
- Hak pengubahan mengikuti Pengaturan Umum (Super Admin); Operator tetap dapat mengelola konten/media sesuai kewenangannya, tetapi tidak mengubah pengaturan identitas sistem.

### Cara konfigurasi
1. Login sebagai Super Admin.
2. Buka **Media Library** dan unggah logo PNG transparan serta favicon PNG persegi.
3. Buka **Pengaturan → Umum**.
4. Pilih aset pada **Logo Path** dan **Favicon Path**.
5. Simpan, lalu periksa website publik dan dashboard dengan hard refresh.

Rekomendasi aset:
- Logo horizontal/versi simbol: PNG transparan, resolusi cukup, proporsi sesuai identitas resmi.
- Favicon: PNG 32×32 atau 48×48, sederhana, kontras tinggi.
- Jangan menggunakan gambar hasil screenshot yang buram untuk identitas resmi.

---

## 9. Rencana penutupan temuan

| Urutan | Tindakan | Syarat selesai |
|---|---|---|
| 1 | Selaraskan Master, README, AGENTS, STATUS | Satu versi normatif dan HEAD benar |
| 2 | Verifikasi CI untuk commit branding | Matrix MySQL 5.7 dan MariaDB 10.4 lulus |
| 3 | Pemilik proyek pull dan uji Pengaturan Umum | Logo/favicon tersimpan dan tampil pada dua layout |
| 4 | Sinkronisasi WordPress paksa | Cache artikel memiliki URL gambar valid |
| 5 | Uji Landing Page desktop/mobile | Tidak ada overflow, duplikasi, gambar gagal, atau section kosong |
| 6 | Verifikasi database lokal | Patch/schema/FK/Settings cocok, tanpa kehilangan data |
| 7 | Regression role dan integrasi | Operator dan Super Admin hanya dapat melakukan aksi yang sesuai |

---

## 10. Temuan tambahan setelah audit — background Hero

Akar bug background Hero yang tetap berupa gradient adalah kebijakan CSP pada konfigurasi aplikasi: atribut style inline diblokir oleh `style-src-attr`. View sebelumnya menyisipkan `background-image` melalui atribut `style`, sehingga browser mengabaikannya. Perbaikan yang diterapkan adalah merender gambar sebagai elemen `img` biasa (same-origin melalui route Media Library), lalu memakai CSS stylesheet untuk overlay, posisi, dan layering. Dengan demikian tidak perlu melonggarkan CSP.

## 11. Batas audit dan hal yang belum diklaim

- Audit ini memeriksa tree repository dan jalur kode inti, bukan menjalankan aplikasi lokal milik pemilik proyek.
- Tidak ada koneksi langsung ke database lokal `ppid` pada proses audit ini.
- PHPUnit lokal tidak dijalankan dari mesin pemilik proyek.
- Workflow CI untuk commit branding masih berjalan ketika laporan disusun.
- Browser acceptance, Lighthouse, accessibility audit, dan penetration test eksternal belum dilakukan.
- Laporan audit lama tetap berguna sebagai sejarah, tetapi temuan yang sudah diperbaiki harus diverifikasi terhadap HEAD sebelum dianggap aktif.

**Kesimpulan akhir:** fondasi CMS dan pola integrasinya sudah terbentuk. Prioritas selanjutnya adalah menyamakan dokumen normatif, menutup acceptance visual/role, dan membuktikan kondisi database lokal. Hindari refactor massal atau reset database sebelum bukti menunjukkan kebutuhan nyata.
