# PLAN REFACTORING CMS PPID MTsN 4 Jombang

> **ARSIP HISTORIS — BUKAN PLAN AKTIF.** Dokumen ini disusun untuk Master v3.0/v3.1 dan memuat keputusan, baseline dump, serta arsitektur yang sudah kedaluwarsa. Acuan tunggal saat ini adalah `docs/MASTER-CMS.md` v3.2. Jangan menjalankan tahapan, asumsi schema, angka dump, atau instruksi dalam isi dokumen ini tanpa audit ulang terhadap repository dan dump SQL terkini. Perubahan dashboard/sidebar Desember 2026 dicatat pada `docs/STATUS.md` dan `docs/CHANGELOG.md`.
## Plan Refactoring — Revisi wajib mengikuti Master v3.1 (19 Desember 2026)

> **Status: DOKUMEN TURUNAN — WAJIB DIREKONSILIASI DENGAN MASTER-CMS.md v3.1 SEBELUM DIPAKAI.**
> Acuan normatif tunggal: `docs/MASTER-CMS.md` v3.1. Ketentuan plan lama yang bertentangan (terutama larangan reset/izin reset, baseline dump, atau mekanisme legacy) tidak berlaku dan harus ditulis ulang sebelum implementasi. Dokumen ini adalah plan lama yang belum direkonsiliasi. **DILARANG MENJALANKAN PLAN INI.** Plan baru wajib ditulis ulang setelah audit aktual repository dan dump SQL berdasarkan Master v3.1.
>
> **Batas penting:** penyusunan plan ini tidak mengubah kode aplikasi, skema, seeder, maupun database. Mandat Master v3.1 mengizinkan rebuild/reset database yang diperlukan. Operasi destruktif wajib memakai backup, target terverifikasi, skrip eksplisit, dan prosedur restore; tidak perlu meminta izin ulang atas keputusan teknis yang tercakup mandat.

---

## 1. Tujuan

Mengubah implementasi CMS lama yang berorientasi pada Halaman–Objek v2.4 menjadi CMS v3.0 dengan:

1. Halaman dinamis yang langsung memiliki konten dasar Teks Kaya.
2. Page Editor berbasis blok dengan urutan yang dapat diubah.
3. Gambar inline di dalam Teks Kaya melalui Media Library.
4. Objek khusus yang sesuai Master v3.0 dan dapat digunakan ulang melalui Library.
5. Renderer publik, preview, navigasi, dan Landing Page yang bekerja dari data CMS.
6. Album Foto Google Drive dengan folder sumber tepercaya dan sinkronisasi otomatis.
7. Embed Internal dengan allowlist origin/subdomain dan iframe yang aman.
8. Penataan ulang data mockup tanpa mengganggu akun, autentikasi, dan konfigurasi sistem.
9. Pengujian otomatis dan penerimaan browser secara bertahap.

Pengerjaan dilakukan linier. Satu unit harus memenuhi acceptance sebelum unit berikutnya dimulai.

## 2. Dasar audit dan baseline repository

### 2.1 Baseline Git

Audit repository dilakukan pada branch `main`, commit:

`4ad8bdb3adf94d536bec51d12366240e1c15ffb3` (baseline audit repository 18 Desember 2026; verifikasi ulang head sebelum implementasi berikutnya)

Tidak ditemukan commit lebih baru pada pemeriksaan saat penyusunan dokumen. Baseline ini harus diperiksa ulang sebelum implementasi pertama.

### 2.2 Dokumen normatif yang diperiksa

- `docs/MASTER-CMS.md`
- `docs/08-daftar-keputusan-final.md` (terutama K60–K70)
- `docs/10-panduan-kerja-ai.md`
- `docs/15-alur-kerja-repo.md`
- `docs/00-ringkasan-ai.md`
- `docs/STATUS.md`
- `docs/CHANGELOG.md`
- `docs/12-skema-database.md` sebagai arsip teknis v2.4, hanya untuk memeriksa keputusan skema historis yang masih berlaku dan tidak bertentangan dengan Master v3.0.
- `README.md`, `composer.json`, dan `database/schema.sql`.

### 2.3 Area kode yang diperiksa

- `app/Config/Routes.php`, `app/Config/Filters.php`, `app/Config/Database.php`
- `app/Controllers/Manager/HalamanController.php`
- `app/Controllers/Manager/ObjekController.php`
- `app/Controllers/Manager/DashboardController.php`
- `app/Controllers/Home.php`
- `app/Views/manager/halaman/form.php`
- `app/Views/manager/halaman/editor.php`
- `app/Views/manager/objek/form.php`
- `app/Database/Seeds/DatabaseSeeder.php`
- `app/Database/Seeds/PpidPagesSeeder.php`
- `app/Database/Seeds/PpidRegistrySeeder.php`
- `app/Database/Seeds/PpidNavigationSeeder.php`
- `app/Database/Seeds/PpidOrganizationSeeder.php`
- `app/Database/Seeds/PpidTaxonomySeeder.php`
- `database/schema.sql`
- `database/vendor-shield.sql)
- `docs/STATUS.md` untuk riwayat implementasi, tes, dan batas penerimaan lama.

Daftar ini adalah bukti file yang telah diperiksa. Sebelum mengubah setiap modul, implementer wajib membaca ulang seluruh file terkait beserta route, view, helper/library, konfigurasi, dan tes yang dipanggilnya. Daftar ini bukan pengganti code review per tahap.

### 2.4 Kondisi implementasi yang ditemukan

| Area | Kondisi pada baseline | Implikasi refactoring |
|---|---|---|
| Pembuatan Halaman | `HalamanController::store()` menyimpan metadata halaman; tidak membuat blok Teks Kaya default | Alur create harus menjadi transaksi yang juga membuat konten awal |
| Editor Halaman | `editor()` dan `saveEditor()` membaca/menyimpan pilihan dan urutan melalui `halaman_objek` | Perlu model blok halaman; relasi lama tidak boleh dianggap otomatis memenuhi kontrak blok |
| Teks Kaya | Field Objek menggunakan textarea dan HTMLPurifier pada jalur Objek | Perlu editor rich text terstruktur, sanitasi allowlist, serta penyimpanan konten halaman |
| Gambar | Form Objek hanya memilih file gambar lokal yang sudah tercatat | Perlu Media Library/upload dan integrasi gambar inline |
| Registry Objek | Controller/form memiliki definisi field dan jenis yang didukung; registry lama memuat jenis historis | Registry dan form harus direkonsiliasi ke tujuh objek khusus Master v3.0 |
| Renderer publik | `Home::index()` mengembalikan `welcome_message`; route publik yang terlihat pada pemeriksaan awal hanya root | Perlu audit lanjutan seluruh route/view publik lalu membangun CDA dan renderer dinamis |
| Landing Page | Seeder menandai halaman Beranda sebagai rezim `landing`; controller halaman melarang edit melalui modul Halaman | Landing Page perlu modul/slot pengaturan dan template tersendiri, bukan dipaksa menjadi halaman dinamis |
| Seeder | DatabaseSeeder memanggil Registry, Taxonomy, Admin, Settings, Organization, Pages, dan Navigation seeder | Seeder lama harus direvisi agar aman, idempoten, dan tidak menanam struktur/konten v2.4 yang tidak lagi menjadi acuan |
| Navigasi | Menu/sub-menu disimpan dalam tabel tersendiri dan diisi seeder lama | Pertahankan pengelolaan CMS; data navigasi lama dievaluasi terpisah dari rancangan isi baru pemilik proyek |
| Integrasi | Tabel/log/cache lama tersedia; keberadaan tabel tidak membuktikan konektor aktif | Verifikasi kontrak dan runtime dilakukan pada tahap integrasi masing-masing |

### 2.5 Kondisi skema dan dump SQL

Dump terbaru yang diperiksa untuk titik awal adalah `ppid (4).sql`, berisi **30 tabel**. Sembilan tabel berisi record: `users` (3), `auth_groups_users` (3), `auth_identities` (3), `auth_logins` (21), `settings` (51), `jenis_objek` (7), `jenis_konten` (13), `log_audit` (39), dan `migrations` (4). Tabel konten utama pada dump tersebut kosong, termasuk `halaman`, `halaman_blok`, `halaman_blok_media`, `halaman_objek`, `objek`, `item_konten`, `file`, `menu`, `sub_menu`, `kategori_data`, `tahun`, `struktur_organisasi`, `redirect`, dan `indeks_pencarian`.

Data dump lama yang pernah mencatat 38 halaman, 49 objek, 48 relasi, 8/33 menu, 8 struktur organisasi, 4 kategori, 2 tahun, dan 33 indeks pencarian **bukan baseline dump terbaru**. Jangan gunakan angka historis tersebut untuk merencanakan reset saat ini. Berdasarkan dump terbaru, tidak ada konten lama pada tabel-tabel utama tersebut yang perlu dihapus ulang. `jenis_konten` (13 record) merupakan metadata legacy yang dipertahankan sampai dependensi ditinjau. Data autentikasi, Settings, dan audit log dilindungi.

### 2.6 Aturan skema yang wajib dipatuhi

- Skema aplikasi tetap bersumber dari `database/schema.sql`.
- Skema Shield/Settings tetap dikelola melalui artefak vendor `database/vendor-shield.sql`; jangan membuat ulang tabel autentikasi atau Settings.
- Keputusan K43 pada daftar keputusan final menetapkan **tanpa migrasi CI4 buatan sendiri**. Perubahan skema dilakukan dengan memperbarui `schema.sql`; bila skema sudah dipakai pada hosting, tambahkan patch SQL baru dan jangan mengubah patch lama.
- Gunakan InnoDB, utf8mb4, collation `utf8mb4_unicode_ci`, dan LONGTEXT untuk payload JSON.
- Kompatibilitas target tetap MySQL 5.7+ dan MariaDB 10.4+ sampai keputusan hosting diperbarui.
- PHPUnit wajib menggunakan database terpisah `ppid_test`; jangan menjalankan reset skema pada database aplikasi saat tes.

### 2.8 Struktur menu awal website — keputusan pemilik proyek

Pemilik proyek menetapkan nama dan hierarki menu/submenu awal secara final melalui tabel 18 Desember 2026. Daftar lengkap dicatat dalam `docs/STRUKTUR-MENU-AWAL-WEBSITE.md`.

- Nama dan hierarki item tersebut final untuk konfigurasi awal; implementer tidak boleh mengubah, menambah, menghapus, atau memindahkan item atas asumsi sendiri.
- Bentuk halaman yang dicantumkan hanya acuan kebutuhan, bukan batas komposisi blok.
- Slug, URL, dan atribut teknis yang belum diberikan ditandai BELUM DITETAPKAN; jangan mengarang atau menetapkannya diam-diam.
- Struktur tersebut adalah konfigurasi awal, bukan batas kemampuan CMS. Navigasi setelah website berjalan tetap dinamis dan dapat dikelola melalui CMS.
- Menu dan Halaman CMS merupakan entitas berbeda yang dihubungkan melalui relasi. Halaman dapat ada tanpa menu; melepas menu tidak menghapus halaman; satu halaman dapat ditautkan oleh beberapa item jika valid.
- PPID, Layanan, Info Publikasi, dan Program Madrasah memiliki halaman induk sesuai keterangan pemilik proyek. Tentang Kami adalah grup navigasi; halaman induknya tidak ditetapkan.
- Beranda menunjuk Landing Page khusus. Dokumen ini bukan naskah konten; materi resmi tetap disediakan pemilik proyek.

### 2.7 Batas audit

Audit ini memeriksa dokumen dan file repository yang disebut di atas serta dump SQL. Tidak mengklaim telah menjalankan aplikasi lokal, seluruh suite PHPUnit, seluruh route, atau browser pada sesi penyusunan plan. Pemeriksaan file lanjutan, dependency tracing, dan pengujian aktual tetap wajib sebelum setiap perubahan implementasi. Tidak ada kredensial atau nilai autentikasi dari dump yang dimasukkan ke dokumen ini.

---

## 3. Prinsip keputusan refactoring

1. **Master v3.0 adalah kontrak fitur.** Fitur/struktur v2.4 yang tidak sesuai tidak boleh dipertahankan hanya karena sudah ada di kode.
2. **Audit sebelum edit.** Baca controller, model/query, route/filter, view, seeder, skema, library, dan tes yang saling terhubung sebelum menyentuh modul.
3. **Tidak ada dua arsitektur aktif untuk fitur yang sama.** Migrasi dari model lama ke model baru harus memiliki batas dan rencana pemutusan yang jelas.
4. **Data konten dan data sistem dipisahkan.** Reset konten tidak boleh menghapus akun, grup, autentikasi, Settings, atau konfigurasi sistem.
5. **Tidak ada data resmi rekaan.** Seed hanya data dummy yang diberi penanda dan tidak dipakai sebagai isi final website.
6. **Tidak ada reset sebelum backup, verifikasi target, dan instruksi eksplisit.**
7. **Satu tahap, satu acceptance gate.** Tidak mengerjakan integrasi atau frontend secara paralel dengan fondasi editor.
8. **Main-only.** Ikuti `docs/15-alur-kerja-repo.md`; jangan membuat branch/PR per tahap kecuali diminta atau risiko khusus mengharuskannya.

## 4. Target arsitektur yang akan diwujudkan

### 4.1 Halaman dan blok

- Halaman dinamis menjadi wadah blok dengan identitas dan urutan yang eksplisit.
- Saat halaman dinamis dibuat, sistem otomatis membuat satu blok Teks Kaya kosong sebagai konten awal.
- Blok dapat ditambah, dihapus dari halaman, disusun ulang, diedit, disimpan, dan dipratinjau.
- Teks Kaya adalah konten milik halaman, bukan kewajiban membuat Objek Teks Kaya dari Library.
- Gambar inline disimpan sebagai referensi Media Library dalam konten Teks Kaya, disertai alt text dan caption bila digunakan.

**Arah desain data yang direkomendasikan untuk tahap desain skema:** gunakan tabel relasi blok halaman yang menyimpan halaman, jenis blok, urutan, payload/konfigurasi, dan referensi instance reusable bila diperlukan. Tabel `objek` dapat dipertahankan sebagai Library instance reusable selama hasil audit dependensi membuktikan masih layak. Jangan memaksakan `halaman_objek` sebagai satu-satunya penyimpanan semua blok. Nama tabel, kolom, foreign key, strategi versi konten, dan aturan reuse baru ditetapkan setelah desain skema rinci dan uji migrasi disetujui.

### 4.2 Registry dan tujuh objek khusus

Registry aktif v3.0 harus menyediakan tepat kemampuan berikut sesuai Master:

1. Button CTA
2. Datatable
3. Grafik
4. Statistik
5. Kalender
6. Album Foto Google Drive
7. Embed Internal

Teks Kaya dan gambar inline adalah kemampuan dasar editor, bukan objek khusus Library. Jenis historis seperti `gambar_tunggal`, `teks_kaya`, `galeri`, `profil_pejabat`, `tree`, `daftar_pengumuman`, `tabel_statis`, `file_dokumen`, dan `placeholder` harus dipetakan satu per satu: dikonversi jika memiliki padanan, dipertahankan sementara sebagai data arsip bila diperlukan, atau dipensiunkan setelah tidak ada dependensi. Jangan menghapus registry lama sebelum semua referensi dan renderer diperiksa.

### 4.3 Media Library dan gambar inline

- Audit folder publik, aturan akses, upload handler, dan tabel `file` sebelum menentukan perubahan.
- Media lokal harus divalidasi berdasarkan MIME dan isi file, ukuran, nama aman, serta lokasi penyimpanan.
- Direktori upload tidak boleh mengeksekusi PHP/script.
- Gambar inline merujuk ID media, bukan menyimpan path arbitrer.
- Hapus media ditolak atau diperingatkan bila masih direferensikan.
- Kontrak dokumen Google Drive lama tidak dianggap cukup untuk album foto Drive.

### 4.4 Album Foto Google Drive

- Super Admin mengelola allowlist folder Drive tepercaya.
- Operator hanya memilih sumber yang sudah disetujui.
- Integrasi menyimpan identitas file Drive dan metadata sinkronisasi.
- Sinkronisasi incremental, cache/proxy, jadwal, kuota, dan fallback ditetapkan setelah pemeriksaan hosting serta pilihan autentikasi.
- Izin baca oleh akun integrasi tidak otomatis berarti foto boleh dipublikasikan.
- Kredensial berada di environment/secret store, tidak di Git, database dump, atau log.
- Jika Drive gagal, tampilkan cache terakhir atau empty/error state yang aman.

### 4.5 Embed Internal

- Super Admin menetapkan allowlist origin/subdomain HTTPS.
- Operator memilih sumber yang telah disetujui dan mengisi path/parameter terbatas.
- Renderer memakai iframe responsif, title aksesibilitas, tinggi terkontrol, dan fallback tautan.
- Uji CSP `frame-ancestors`, X-Frame-Options, cookie lintas origin, login, session, dan otorisasi aplikasi tujuan.
- Tolak URL arbitrer, mixed content, skema berbahaya, open redirect, dan sumber yang tidak ada di allowlist.
- Tidak ada HTML/JavaScript bebas dalam fitur ini.

### 4.6 Landing Page dan CDA

- Landing Page adalah rezim khusus dengan template/slot yang dikelola CMS.
- Fase 1 harus menyelesaikan template dengan data dummy berlabel.
- Statistik SAPA hanya pada slot Landing Page jika kontrak dan data sumber dikonfirmasi; Grafik/Statistik pada halaman dinamis tetap manual.
- Renderer halaman dinamis membaca blok yang tersimpan, bukan daftar hardcode pada view.
- Preview dan halaman publik harus memakai renderer yang konsisten.
- Isi nyata, angka, foto, pejabat, naskah, dan tautan resmi diminta kepada pemilik proyek ketika dibutuhkan.

---

## 5. Strategi data: dipertahankan, ditata ulang, dan dilindungi

### 5.1 Data sistem yang dilindungi

Secara default tidak masuk reset konten:

- `users`, `auth_identities`, `auth_groups_users`, `auth_permissions_users`, `auth_logins`, `auth_remember_tokens`, `auth_token_logins`, dan tabel Shield lain yang terpasang.
- Tabel Settings dari paket `codeigniter4/settings`.
- `log_audit` sebagai catatan sistem, kecuali ada keputusan retensi/pembersihan terpisah.
- Konfigurasi environment, akun awal, dan rahasia integrasi.
- Artefak `database/vendor-shield.sql`.

Tidak boleh menampilkan atau menyalin nilai credential/hash dari dump ke dokumen, fixture, atau laporan.

### 5.2 Data konten yang masuk inventaris reset

Record berikut menjadi kandidat penataan ulang, bukan instruksi hapus otomatis:

| Tabel/entitas | Perlakuan yang direncanakan |
|---|---|
| `halaman` | Inventaris; halaman seed/mockup dan halaman uji diganti dengan struktur dummy v3.0 setelah backup dan persetujuan reset |
| `halaman_objek` | Relasi lama dipetakan ke model blok baru bila kontennya dipertahankan; relasi mockup lama dibersihkan pada reset terkontrol |
| `objek` | Seluruh instance ditinjau berdasarkan jenis, penggunaan, dan penanda mockup; instance lama tidak otomatis menjadi Library v3.0 |
| `jenis_objek` | Registry diselaraskan ke tujuh objek khusus v3.0; kode lama dipetakan/dipensiunkan setelah dependensi dibuktikan nol |
| `jenis_konten` | Dipertahankan sementara sebagai metadata legacy sampai tidak ada ketergantungan FK/kode; bukan pengatur editor atau runtime v3.0 |
| `item_konten` | Saat ini kosong pada dump; struktur tetap perlu diaudit dan disesuaikan dengan Datatable/Kalender v3.0 |
| `file` | Saat ini kosong pada dump; metadata/media lama jika muncul pada pemeriksaan ulang harus ditelusuri sebelum reset |
| `menu`, `sub_menu` | Data seed lama tidak dijadikan rancangan isi final; navigasi baru menunggu rancangan pemilik proyek |
| `struktur_organisasi` | Data mockup tidak dianggap resmi; kosongkan/seed dummy hanya setelah keputusan dan data resmi pemilik proyek |
| `kategori_data` | Empat kategori klasifikasi PPID tidak diperlukan dan tidak boleh di-seed. Tabel/FK dipertahankan sementara untuk kompatibilitas; kebutuhan kategori generik ditinjau pada Tahap 4C. |
| `tahun` | Jangan seed tahun statis; pertahankan tabel/FK dan isi hanya bila kebutuhan nyata disetujui. |
| `redirect` | Inventaris rute lama; bersihkan hanya redirect yang terkait konten yang di-reset dan setelah dampaknya disetujui |
| `indeks_pencarian` | Dibangun ulang dari halaman/blok/item yang benar-benar aktif setelah reset dan migrasi |
| `wp_cache_post`, `sapa_metrik`, log sinkron | Bukan konten halaman; pertahankan struktur dan evaluasi cache/snapshot berdasarkan tahap integrasi |

### 5.3 Prosedur reset yang diwajibkan

1. Tampilkan daftar tabel dan jumlah record terbaru dari database target.
2. Cocokkan dengan dump yang menjadi baseline; jika berbeda, audit ulang dan revisi daftar dampak.
3. Buat backup SQL baru dan verifikasi file backup dapat dibaca.
4. Pastikan nama database target secara eksplisit. PHPUnit hanya boleh menyentuh `ppid_test`.
5. Susun tabel pemetaan record lama → data baru/arsip/hapus permanen.
6. Jalankan simulasi pada database uji/clone terlebih dahulu.
7. Periksa foreign key, unique slug, relasi objek, indeks pencarian, role, Settings, dan kemampuan login setelah simulasi.
8. Minta persetujuan eksplisit pemilik proyek sebelum reset pada database aplikasi `ppid`.
9. Jalankan reset sesuai instruksi tahap, lalu verifikasi jumlah record dan login.
10. Jangan menghapus backup sampai penerimaan tahap data selesai.

**Tidak ada perintah `DROP DATABASE`, `TRUNCATE`, reset script, atau seeder destruktif yang dijalankan sebagai bagian dari penyusunan plan ini. Dump terbaru yang diperiksa pada 18 Desember 2026 menunjukkan tabel konten utama kosong; tidak ada alasan untuk mengulang reset konten berdasarkan baseline lama.**

---

## 6. Urutan implementasi linier dan acceptance gate

### Tahap 3A — Penutupan audit teknis sebelum perubahan

**Pekerjaan**
- Periksa ulang tree repository aktual dan seluruh file yang terkait modul yang akan disentuh.
- Inventaris seluruh route, controller, model/query, view, library, helper, filter, seeder, skema, file upload, dan tes.
- Catat kontrak halaman publik yang saat ini belum terimplementasi.
- Cocokkan struktur database aktual dengan dump dan `schema.sql`.
- Buat matriks dependensi jenis objek lama dan titik pemakaiannya.

**Output:** checklist audit teknis lengkap, daftar file terdampak, peta dependensi, dan daftar blocker.

**Acceptance:** tidak ada perubahan kode/database; setiap kesimpulan penting memiliki bukti path/struktur; selisih repository–dump dijelaskan.

### Tahap 3B — Desain model data dan strategi migrasi

**Status: SELESAI pada 18 Desember 2026.** Detail desain: [DESAIN-MODEL-DATA-v3.0.md](DESAIN-MODEL-DATA-v3.0.md).

**Keputusan utama:** tabel `halaman_blok` menjadi sumber kebenaran blok; `halaman_blok_media` melindungi referensi media inline; Teks Kaya menjadi konten native; blok Objek mereferensikan Library; `jenis_konten_id` nullable tetapi FK/tabel legacy dipertahankan; `halaman_objek` hanya transisi; Landing Page terpisah; `item_konten` tetap untuk Datatable/Kalender.

**Output:** desain tabel/relasi final, DDL target, mapping registry, urutan patch, rencana backup/rollback, dan 25 skenario tes.

**Acceptance:** sesuai Master v3.0, tanpa migrasi CI4 aplikasi, kompatibel MySQL 5.7/MariaDB 10.4, data sistem dilindungi. SQL belum dieksekusi dan database belum diubah.

### Tahap 4A — Fondasi Halaman dan blok

**Prasyarat:** Tahap 3B diterima untuk dilanjutkan pada 18 Desember 2026. Kontrak data/DDL ada di `docs/DESAIN-MODEL-DATA-v3.0.md`.

**Pekerjaan**
- Refactor pembuatan/edit halaman dinamis.
- Pembuatan halaman dan blok Teks Kaya awal dilakukan dalam satu transaksi.
- Simpan urutan blok dan status tampil secara konsisten.
- Pisahkan rezim Landing Page dari halaman dinamis.
- Pertahankan slug, redirect, status, soft delete, audit log, dan otorisasi yang telah benar.

**Acceptance**
- Halaman baru selalu memiliki satu blok Teks Kaya kosong.
- Kegagalan membuat blok membatalkan pembuatan halaman.
- Halaman lama dapat dibuka melalui jalur migrasi yang disetujui.
- Draft tidak tampil publik.
- Uji role Super Admin dan Operator lulus.

### Tahap 4B — Page Editor (rekonsiliasi implementasi awal)

**Pekerjaan**
- Audit ulang implementasi awal commit `86ad1d7` terhadap Master v3.0 dan desain data 3B; implementasi tersebut belum dianggap memenuhi acceptance.
- `halaman_blok` menjadi satu-satunya sumber kebenaran susunan blok editor. `halaman_objek` tidak boleh menjadi arsitektur aktif kedua untuk alur editor v3.0.
- Library mengelola pembuatan dan perubahan instance reusable; Page Editor memasang instance sebagai blok referensi melalui `halaman_blok`, bukan menulis relasi aktif baru ke `halaman_objek`.
- Data legacy dipertahankan; jangan migrasikan atau menghapus relasi lama diam-diam. Jika diperlukan, tentukan adapter/jalur transisi secara eksplisit.
- Canvas, inserter, toolbar, panel pengaturan, reorder, lepas/hapus, status aktif, simpan draft, dan preview menggunakan kontrak yang konsisten.
- Form terstruktur; operator tidak mengisi JSON/HTML/JavaScript mentah. Rich Text disanitasi server-side.
- Tampilkan status blok dan dampak pemakaian instance. Melepas blok tidak menghapus instance Library; perubahan instance reusable memberi tahu halaman terdampak dan meminta konfirmasi.
- Operasi konten, urutan, relasi, dan audit yang harus konsisten dilakukan secara atomik sesuai service.
- Perbaiki/tambah tes kontrak dan feature berdasarkan perilaku v3.0; jangan sekadar mengubah assertion lama agar suite hijau.
- Pengelolaan navigasi bukan bagian 4B; dikerjakan pada Tahap 4H.

**Acceptance**
- Menambah Teks Kaya dan memasang instance Library menghasilkan record `halaman_blok` yang benar; tidak membuat relasi aktif baru di `halaman_objek`.
- Edit, simpan, buka ulang, reorder, aktif/nonaktif, lepas, dan preview mempertahankan konten serta urutan.
- Melepas satu referensi tidak menghapus instance reusable yang mungkin dipakai halaman lain.
- Perubahan instance reusable menampilkan daftar halaman terdampak dan meminta konfirmasi.
- Objek nonaktif/terhapus ditolak untuk referensi baru; referensi lama ditangani eksplisit.
- Validasi/proses simpan gagal tidak merusak konten/urutan sebelumnya.
- Tes kontrak/feature, CI MySQL 5.7/MariaDB 10.4, serta uji browser Super Admin dan Operator lulus.
- Tidak ada perubahan database pada 4B kecuali audit membuktikan skema perlu diubah; jika perlu, revisi desain 3B dan ajukan patch terpisah terlebih dahulu.

### Tahap 4C — Rich Text dan Media Library

**Pekerjaan**
- Pilih editor rich text yang kompatibel dengan stack dan lisensi proyek setelah evaluasi dependency.
- Terapkan toolbar minimal sesuai Master v3.0.
- Implementasikan upload/pilih media, penyisipan pada posisi kursor, alt text, caption, alignment, ukuran, dan preview.
- Sanitasi HTML dengan allowlist yang eksplisit; jangan menerima script/event handler/URL berbahaya.
- Terapkan pemeriksaan referensi sebelum media dihapus.

**Acceptance**
- Format teks tersimpan dan tampil konsisten.
- Gambar tersisip di posisi kursor, bukan sebagai blok gambar wajib terpisah.
- Alt text/caption tersimpan.
- File invalid ditolak; file upload tidak dapat dieksekusi.
- Konten yang disimpan aman saat dirender.

### Tahap 4D — Registry dan objek khusus

Implementasikan satu jenis per sub-tahap dengan pola yang sama: registry, form, validasi, renderer, tes, dan dokumentasi.

Urutan:
1. Button CTA.
2. Datatable.
3. Grafik.
4. Statistik.
5. Kalender.

Album Foto Google Drive dan Embed Internal dikerjakan pada tahap integrasi tersendiri setelah mekanisme registry/renderer stabil.

**Acceptance umum**
- Field form sesuai spesifikasi Master.
- Validasi server-side menolak payload tidak valid.
- Renderer publik dan preview konsisten.
- Empty/error state tersedia.
- Reuse instance tidak menyebabkan kehilangan data atau perubahan diam-diam pada halaman lain.
- Grafik/Statistik manual tidak mengambil angka SAPA.

### Tahap 4E — Renderer CDA dan Landing Page

**Pekerjaan**
- Audit dan ganti entry point publik placeholder secara terencana.
- Routing halaman dinamis berdasarkan slug dan status publish.
- Renderer blok dengan mapping jenis yang eksplisit dan aman.
- Template Landing Page dengan slot yang dapat dikonfigurasi.
- Preview menggunakan renderer yang sama dengan halaman publik.
- Dummy diberi label dan tidak disamarkan sebagai informasi resmi.

**Acceptance**
- Root menampilkan Landing Page, bukan welcome placeholder.
- Halaman dinamis publish tampil sesuai blok dan urutan.
- Draft/soft-deleted tidak dapat diakses publik.
- Slug tidak ditemukan memberi 404; redirect lama bekerja tanpa loop.
- Layout responsif dan aksesibilitas dasar diperiksa.

### Tahap 4F — Album Foto Google Drive

**Pekerjaan**
- Tetapkan mekanisme OAuth/service account berdasarkan akun dan kebijakan folder yang disediakan pemilik proyek.
- Implementasikan konfigurasi folder tepercaya khusus Super Admin.
- Implementasikan sinkronisasi incremental, metadata, cache/proxy atau strategi akses foto yang disetujui, logging, timeout, dan fallback.
- Buat UI pemilihan album bagi Operator.

**Acceptance**
- Folder di luar allowlist tidak dapat dipakai.
- Perubahan foto di Drive tercermin setelah sinkronisasi.
- Sinkronisasi tidak mengunduh ulang seluruh aset tanpa alasan.
- Foto tanpa izin publik tidak terekspos.
- Kegagalan API tidak merusak halaman.
- Tidak ada kredensial di repository/log.

### Tahap 4G — Embed Internal

**Pekerjaan**
- Konfigurasi allowlist origin/subdomain oleh Super Admin.
- Form Operator hanya memilih sumber yang disetujui dan mengisi path/parameter yang dibatasi.
- Renderer iframe responsif dengan title, tinggi, dan fallback.
- Koordinasikan CSP `frame-ancestors` dan X-Frame-Options pada aplikasi tujuan.

**Acceptance**
- Origin/path yang tidak diizinkan ditolak di server.
- HTTPS wajib pada production.
- Uji login, session, cookie lintas origin, dan otorisasi aplikasi tujuan.
- Tidak ada akses tidak sah terhadap data aplikasi yang di-embed.

### Tahap 4H — Navigasi, pencarian, SEO, redirect, dan lifecycle

**Pekerjaan**
- Navigasi dikelola sebagai data CMS dinamis; hierarki dan jumlah item tidak dibatasi hardcode.
- Pisahkan item navigasi dari Halaman CMS. Item internal memiliki relasi halaman; halaman tidak wajib tampil di navigasi; satu halaman dapat ditautkan beberapa item sesuai validasi.
- Dukung grup tanpa halaman serta menu induk yang sekaligus menunjuk halaman induk/landing.
- Kelola label, parent, urutan, status aktif, jenis tujuan (halaman internal/URL eksternal/aksi yang diizinkan), target tautan, dan slug/URL secara tervalidasi.
- Beranda menunjuk Landing Page khusus. Draft/halaman terhapus/nonaktif tidak boleh menjadi tujuan publik.
- Setelah modul navigasi diterima, masukkan struktur awal final dari `docs/STRUKTUR-MENU-AWAL-WEBSITE.md`: Beranda, Tentang Kami, PPID, Layanan, Info Publikasi, Program Madrasah, dan Kontak beserta seluruh submenu yang tercantum.
- Kode submenu Program Madrasah dan slug/URL yang belum diberikan tidak boleh ditebak; catat sebagai atribut yang menunggu penetapan pemilik proyek.
- Kebutuhan mirror Kabar Madrasah dan Pengadaan Barang & Jasa harus mengikuti kontrak integrasi WordPress yang ditetapkan pada tahap integrasi; jangan mengasumsikan embed arbitrary HTML.
- Indeks pencarian, SEO, canonical, robots, sitemap, redirect, lifecycle, dan audit log direkonsiliasi dengan routing baru.

**Acceptance**
- Operator/Super Admin dapat menambah, mengubah, mengurutkan, mengaktifkan/menonaktifkan, menghapus/memulihkan navigasi sesuai role tanpa perubahan kode.
- Menu tidak menampilkan halaman draft/terhapus/nonaktif atau tujuan internal tidak valid.
- Relasi menu dapat dibuat/diubah/dilepas tanpa menghapus halaman CMS.
- Grup navigasi tanpa halaman dan menu induk yang menunjuk halaman sama-sama berjalan.
- Seluruh struktur awal pemilik proyek dapat dimasukkan tanpa mengubah label/hierarki dan tanpa mengarang kode resmi, slug, atau URL.
- Pencarian tidak mengindeks draft; perubahan slug tidak membentuk rantai/loop; penghapusan ditolak bila referensi dilindungi.
### Tahap 4I — Integrasi WordPress dan SAPA

**Pekerjaan**
- Audit kontrak endpoint, autentikasi, respons, cache, timeout, dan error.
- Integrasikan sesuai Master: WordPress untuk berita/tautan dan SAPA untuk slot statistik Landing Page.
- Jangan membuat halaman Berita CMS.
- Grafik/Statistik pada halaman dinamis tetap manual.

**Acceptance**
- Integrasi gagal tidak membuat website publik error.
- Cache dan log sinkron sesuai kontrak.
- Nilai dan sumber statistik dapat ditelusuri.
- Tidak ada data eksternal yang disajikan sebagai data resmi tanpa validasi sumber.

### Tahap 4J — Hardening dan penerimaan CMS

**Pekerjaan**
- Uji keamanan, role, CSRF, XSS, upload, URL, iframe, session, dan akses langsung.
- Jalankan PHPUnit penuh, PHP lint, route check, schema import, seeder idempotency, CI MySQL/MariaDB, dan browser acceptance.
- Uji desktop admin serta mobile publik.
- Perbarui STATUS, CHANGELOG, dan panduan kerja.

**Acceptance akhir Fase 1**
- Seluruh kemampuan CMS Master v3.0 tersedia.
- Landing Page dummy berjalan.
- Halaman dinamis dan seluruh blok lolos CRUD/render/preview.
- Album Drive dan Embed Internal lulus uji keamanan/integrasi.
- Tidak ada blocker kritis; pemilik proyek menyetujui hasil.
- Tidak ada pengisian naskah final atau data resmi tanpa rancangan/data pemilik proyek.

### Tahap 5 — Pengisian konten website

Tahap ini baru dimulai setelah CMS diterima. Pemilik proyek menyerahkan rancangan isi, hierarki, naskah, data, dokumen, foto, tautan, dan objek per halaman. AI membantu memasukkan/menata konten sesuai instruksi; AI tidak membuat naskah atau data resmi sendiri.

---

## 7. Pola kerja setiap unit implementasi

Untuk setiap unit, urutan wajib:

1. Fetch dan periksa head `main`; pastikan tidak ada perubahan baru yang belum dievaluasi.
2. Baca ulang semua file terkait dan tes yang relevan.
3. Nyatakan lingkup, file yang akan berubah, risiko, dan acceptance sebelum edit.
4. Implementasikan satu unit kecil yang dapat diuji.
5. Jalankan pemeriksaan lokal yang tersedia: PHP lint, route check, PHPUnit terpilih, PHPUnit penuh bila relevan, `git diff --check`, dan pemeriksaan secret.
6. Untuk SQL: import pada MySQL dan MariaDB target; uji foreign key, seeder dua kali, serta database tes.
7. Commit/push langsung ke `main`; jangan force push atau rewrite history.
8. Laporkan SHA, daftar file, tes yang benar-benar dijalankan, hasil, dan instruksi PowerShell.
9. Pemilik proyek pull dengan `git pull --ff-only origin main`, menjalankan tes/browser acceptance, lalu mengirim hasil.
10. Perbaiki kegagalan sebelum acceptance. Jangan memulai unit berikutnya sebelum tahap saat ini diterima.

Jangan menyatakan CI, browser, atau PHPUnit lulus bila hasilnya belum tersedia.

## 8. Rencana pengujian lintas tahap

| Area | Bukti uji wajib |
|---|---|
| Pembuatan Halaman | Transaksi halaman + blok default; rollback bila blok gagal |
| Editor blok | Create/edit/reorder/detach/save/reopen/preview; urutan stabil |
| Rich Text | Format, link, list, paste sanitization, inline image, alt/caption |
| Media | MIME/content validation, batas ukuran, nama aman, blokir eksekusi, referensi |
| Objek reusable | Pemakai lintas halaman, konfirmasi dampak, detach vs delete |
| Objek khusus | Validasi setiap jenis dan render preview/publik |
| Role | Super Admin dan Operator; direct URL dan POST tanpa izin |
| Publikasi | Draft/publish/soft delete/restore, slug, redirect |
| Landing Page | Slot, dummy label, empty/error, responsive |
| Drive | Allowlist, izin, incremental sync, cache, API failure, secret handling |
| Embed | Allowlist, CSP, HTTPS, session/auth, fallback, blocked origin |
| Database | Import schema, FK, seeder dua kali, MySQL 5.7/MariaDB 10.4 |
| Integrasi | Timeout, cache, log, fallback, data source traceability |
| Security | CSRF, XSS, SQL binding, URL scheme/host, upload, iframe, session |
| Regression | Seluruh PHPUnit dan CI pada head akhir tahap |

Semua tes memakai database `ppid_test` atau lingkungan uji yang disetujui. Jangan menggunakan database aplikasi untuk fixture atau tes otomatis.

## 9. Risiko utama dan mitigasi

| Risiko | Mitigasi |
|---|---|
| Data lama kehilangan konteks saat reset | Backup, inventaris record, mapping, simulasi, persetujuan eksplisit |
| Seeder lama menanam kembali struktur v2.4 | Refactor seeder sebelum reset; pisahkan seed sistem, registry, dummy, dan konten |
| Dua model blok berjalan bersamaan | Tentukan satu model target; adapter sementara hanya bila dibutuhkan dan diberi batas waktu |
| Reusable object mengubah banyak halaman | Tampilkan daftar pemakai, konfirmasi, transaksi, tes regresi |
| Upload/inline image menjadi XSS atau eksekusi file | Sanitasi allowlist, validasi isi file, non-executable upload directory |
| Drive foto privat tampil publik | Allowlist folder, pemeriksaan izin publikasi, proxy/cache sesuai keputusan |
| Embed membuka akses internal | Allowlist origin/path, HTTPS, CSP, autentikasi tujuan, uji direct access |
| Schema tidak kompatibel dua engine | SQL sederhana, LONGTEXT, uji MySQL 5.7 dan MariaDB 10.4 |
| Status dokumen lama menyesatkan | Tandai riwayat v2.4 sebagai arsip dan perbarui status aktif ke v3.0 |
| Implementasi paralel membuat konflik | Main-only, urutan linier, acceptance gate |

## 10. Hal yang harus disediakan pemilik proyek pada saat dibutuhkan

Tidak diperlukan untuk menyelesaikan dokumen plan. Sebelum tahap terkait dimulai, minta secara spesifik:

- Konfirmasi/backup database target sebelum reset.
- Data akun integrasi Google Drive dan folder sumber tepercaya, dengan kredensial dikirim melalui kanal aman, bukan Git/chat publik.
- Daftar subdomain/aplikasi yang boleh di-embed, path yang diizinkan, dan penanggung jawab konfigurasi CSP.
- Contoh respons/akses WordPress dan SAPA bila kontrak belum tersedia di repository.
- Rancangan isi website dan data resmi saat pengisian Landing Page/halaman dimulai.
- Versi dan batasan hosting menjelang deploy, bukan sebagai blocker refactoring lokal.

Jika informasi tersebut belum dibutuhkan pada unit berjalan, jangan menunda fondasi yang tidak bergantung padanya dan jangan membuat nilai contoh tampak resmi.

## 11. Keputusan yang dikunci oleh plan ini

1. Master CMS v3.0 adalah kontrak fitur; Tahap 4B lama tidak otomatis diteruskan.
2. Setiap halaman dinamis baru wajib memiliki blok Teks Kaya awal.
3. Editor menggunakan model blok; `halaman_objek` lama harus dinilai sebagai struktur transisi/referensi, bukan dianggap sudah memenuhi model blok.
4. Tujuh objek khusus mengikuti Master v3.0; Teks Kaya dan gambar inline bukan objek Library wajib.
5. Landing Page dibangun pada Fase 1 menggunakan dummy yang diberi label.
6. Data konten lama masuk rencana reset terkontrol; akun, autentikasi, Settings, dan konfigurasi sistem dilindungi.
7. Skema aplikasi menggunakan `database/schema.sql`; tidak membuat migrasi CI4 buatan sendiri.
8. Pengembangan dilakukan satu tahap pada satu waktu di `main`, dengan tes dan acceptance pemilik proyek.
9. Tidak ada data/naskah final website yang dibuat AI tanpa sumber dari pemilik proyek.

## 12. Gerbang persetujuan sebelum implementasi

Plan ini telah disetujui pemilik proyek pada 18 Desember 2026. Persetujuan membuka pekerjaan non-destruktif sesuai urutan dan acceptance tiap tahap. Sebelum reset database aplikasi, tetap wajib menyampaikan target database, backup, tabel/record yang akan berubah, simulasi, dan meminta persetujuan eksplisit.

**Status persetujuan:** Plan Refactoring v3.0 disetujui pemilik proyek pada 18 Desember 2026. Tahap 3A audit teknis kemudian diselesaikan dan dicatat pada `docs/REPORT-AUDIT-TEKNIS-v3.0.md`. Tahap 3B desain model data selesai dan dicatat di `docs/DESAIN-MODEL-DATA-v3.0.md`. Tahap 4A menjadi gerbang berikutnya. Belum ada perubahan kode, skema, seeder, atau database pada Tahap 3A/3B.

---

## Riwayat

- **Koreksi 18 Desember 2026:** struktur menu awal diperbarui berdasarkan tabel lengkap pemilik proyek: menambahkan lima submenu Program Madrasah dan menu Kontak beserta dua submenu. Daftar sebelumnya yang belum lengkap digantikan. Kode lima submenu Program Madrasah serta slug/URL yang belum diberikan tetap belum ditetapkan. Tahap 4H diperbarui. Dokumentasi saja; tidak mengubah kode, skema, seeder, atau database.

- **Revisi 18 Desember 2026:** menambahkan struktur menu awal final; menegaskan atribut teknis yang belum diberikan tetap belum ditetapkan; memisahkan navigasi dari Halaman CMS; memperbarui acceptance 4B agar tidak mempertahankan dua arsitektur aktif; dan menetapkan konfigurasi awal menu pada Tahap 4H. Dokumentasi saja; tidak mengubah kode, skema, seeder, atau database.

- **v3.0 — 18 Desember 2026:** Plan Refactoring disusun berdasarkan Master CMS v3.0, repository `main` commit `341c410ed1efc1c4c72c90e3fad678e30ec73fab`, dan dump SQL yang diperiksa pada Tahap 2.
- **Persetujuan — 18 Desember 2026:** Pemilik proyek menyetujui Plan Refactoring v3.0; Tahap 3A dilaksanakan pada `main` commit `bd51d71614a145f16a45c8043d1030ec8023660d`.
- **Tahap 3B — 18 Desember 2026:** Desain model data dan strategi migrasi ditetapkan dalam `docs/DESAIN-MODEL-DATA-v3.0.md`; SQL belum dieksekusi.


## Addendum baseline operasional — 18 Desember 2026

Dokumen ini awalnya memuat baseline dump dan status penerimaan yang kini sudah kedaluwarsa. Untuk mencegah penggunaan angka lama:

- Baseline repository hasil audit terbaru: `main` commit `4ad8bdb3adf94d536bec51d12366240e1c15ffb3`.
- Dump terbaru yang diaudit: `ppid (4).sql`, 30 tabel; rincian dan implikasi tercantum pada `docs/START-POINT-PPID-CMS-v3.0.md`.
- Hasil PHPUnit lokal terakhir yang dilaporkan pemilik proyek: 87/324 PASS; CI #428 PASS pada MySQL 5.7 dan MariaDB 10.4.
- Penerimaan browser telah dilakukan pemilik proyek sebelumnya; jangan meminta pengulangan tanpa alasan spesifik.
- Tahap 4B tidak boleh dinilai dari catatan historis 73/74 atau 76 tes. Gunakan bukti terbaru di atas dan catat status penerimaan secara jujur.
- Tahap 4C menjadi tahap implementasi berikutnya setelah gerbang 4B ditutup.
- Kategori klasifikasi PPID tidak diperlukan dan tidak di-seed. Tabel kategori/FK hanya dipertahankan sementara untuk kompatibilitas.
- Script `scripts/db-reset.ps1` dibatasi hanya untuk `ppid_test`, memerlukan `-Test`, dan tidak menjalankan seeder aplikasi. Database `ppid` tidak boleh menjadi target script ini.

Jika addendum ini bertentangan dengan paragraf atau tabel historis sebelumnya, addendum ini dan Master CMS v3.0 yang berlaku.


## Addendum implementasi Tahap 4C — 18 Desember 2026

Implementasi awal telah dimulai langsung pada `main`:
- Rich Text toolbar memakai DOM Range, bukan `document.execCommand`, dengan kontrol format inline, heading, daftar, tautan, kutipan, perataan paragraf, dan garis pemisah.
- Media Library lokal mendukung upload JPG/PNG/GIF/WebP maksimal 5 MB dan 20 megapiksel, metadata judul/alt, soft delete dengan arsip/pemulihan, dan proteksi jika file masih direferensikan.
- File disimpan di `writable/uploads/media`, di luar webroot; endpoint publik mengirim hanya record lokal aktif dengan MIME yang diizinkan dan path terverifikasi.
- Inline image memakai ID Media Library, dengan caption, alignment, width, dan alt text.
- Sanitizer menormalisasi gambar yang sah dan menghapus sumber eksternal/data; relasi `halaman_blok_media` disinkronkan dalam transaksi bersama konten.
- Tes feature/unit telah ditambahkan untuk sanitasi, pemakaian berulang, caption, alignment, ukuran, larangan menghapus media terpakai, path traversal, penyajian byte gambar, edit metadata, soft delete, dan akses media.

**Status:** implementasi awal, belum acceptance. CI run #491 PASS pada MySQL 5.7 dan MariaDB 10.4 (95 tests / 371 assertions per engine). Browser acceptance (upload, insert, save/reopen, edit metadata, delete saat dipakai/tidak dipakai, dan role Operator/Super Admin) menunggu pemilik proyek dapat kembali mengakses laptop. Paste dari aplikasi lain dan selection lintas paragraf perlu diuji. Jangan mulai 4D sebelum 4C diterima.
