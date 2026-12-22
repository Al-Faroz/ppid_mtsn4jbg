# Architecture Decisions — CMS LT

**Versi:** 0.4.0-draft | **Tanggal:** 22 Desember 2026  
**Status:** keputusan domain yang telah disetujui dipisahkan dari baseline arsitektur yang direkomendasikan. Proposal teknis di bawah menjadi rancangan kerja Tahap 3; tidak diklaim sebagai persetujuan eksplisit pemilik.

## ADR-001 — Single-site boundary
- Status: **Disetujui pemilik**
- Satu instalasi CMS mengelola satu website. Tidak ada tenant selector atau tenant_id lintas tabel.
- Slug Page unik dalam website.

## ADR-002 — Modular monolith
- Status: **Rekomendasi baseline**
- Pilihan: modular monolith, microservices, serverless composition.
- Keputusan rancangan: satu aplikasi CI4 yang dapat di-deploy sebagai satu unit, dibagi ke modul domain dengan kontrak dan kepemilikan data yang jelas.
- Alasan: Page, Navigation, Block, Object, Media, Auth, dan Audit memerlukan transaksi dan konsistensi lintas domain; skala/tim belum memberi alasan untuk microservices.
- Konsekuensi: batas modul harus dijaga; komunikasi antarmodul melalui application service/contract, bukan akses tabel silang sembarang.
- Microservices ditolak sebagai baseline V1 karena menambah deployment, observability, jaringan, dan distributed transaction tanpa kebutuhan terukur.

## ADR-003 — Satu backend untuk management dan public site
- Status: **Rekomendasi baseline**
- CI4 melayani area management dan public site pada satu deployment.
- Route group, layout, autentikasi, permission, cache, dan error boundary dipisahkan.
- Public renderer tidak memuat session manager jika tidak diperlukan; halaman publik dapat di-cache terpisah.
- Headless API + frontend terpisah bukan baseline V1 karena tidak ada kebutuhan multi-client yang disetujui.

## ADR-004 — Page dan Navigation terpisah
- Status: **Disetujui pemilik**
- Page Manager mengelola seluruh halaman. Navigation Manager mengelola Menu/Submenu dalam tree.
- Menghapus/menonaktifkan node navigasi tidak menghapus Page.

## ADR-005 — Object Instance reusable dan placement terpisah
- Status: **Disetujui pemilik**
- Object Type adalah katalog/registry; Object Instance adalah data/config yang reusable; Page Block adalah placement pada halaman.
- Melepas placement tidak menghapus instance. Perubahan instance reusable harus menunjukkan seluruh halaman pemakai sebelum disimpan.

## ADR-006 — Draft/Terbit tanpa approval berjenjang
- Status: **Disetujui pemilik**
- Lifecycle publikasi V1: Draft dan Terbit. Pengelola Konten yang memiliki izin dapat publish/unpublish dan menghapus langsung. Tidak ada approval queue.

## ADR-007 — Object registry + konfigurasi tervalidasi
- Status: **Rekomendasi baseline**
- Gunakan Object Type Registry, Object Instance, Object Item, dan JSON config tervalidasi per jenis.
- Relasi inti tetap relational/FK; JSON tidak menggantikan Page, placement, media, user, atau audit relation.
- Setiap jenis memiliki schema_version/config_version, validator, form, dan renderer.
- Tabel khusus per jenis hanya ditambahkan bila query, constraint, atau volume nyata menuntutnya.

## ADR-008 — Adapter untuk provider eksternal dan storage
- Status: **Rekomendasi baseline**
- Domain berkomunikasi dengan kontrak internal; adapter menangani Google Drive, YouTube, filesystem, dan kelak S3-compatible storage.
- Adapter mengelola kredensial, quota, timeout, retry terbatas, validasi URL/host, dan pemetaan error provider.
- Provider outage tidak boleh disamarkan sebagai data kosong.

## ADR-009 — Transaksi dan audit atomik
- Status: **Rekomendasi baseline**
- Setiap operasi multi-entitas memiliki application use case dan transaksi DB yang eksplisit.
- Mutasi yang wajib diaudit menulis Audit Event dalam transaksi yang sama; jika audit gagal, mutasi dibatalkan.
- Reorder Navigation, simpan Page layout, create-from-page, publish/unpublish, dan delete Object menggunakan transaksi.
- Gunakan lock pada baris induk saat memeriksa referensi Object/Media untuk mencegah race condition.

## ADR-010 — Preview draft terproteksi
- Status: **Rekomendasi baseline**
- Preview memakai PageRenderer yang sama dengan public site, tetapi mengambil draft dan melewati cache publik.
- Akses memakai session terautentikasi + permission preview; token bertanda tangan/expiry hanya jika preview lintas sesi diperlukan.
- Preview tidak mengubah status publikasi.

## ADR-011 — Media storage abstraction
- Status: **Rekomendasi baseline**
- Storage Adapter dengan provider V1 filesystem lokal persisten di luar webroot.
- Database menyimpan metadata dan storage key. Akses file melewati Media Delivery yang memeriksa visibility.
- Adapter dapat ditambah S3-compatible tanpa mengubah domain.

## ADR-012 — Page Block sebagai sumber tunggal susunan halaman
- Status: **Rekomendasi baseline**
- Satu Page memiliki urutan Page Block. Blok Teks Kaya menyimpan konten native; blok Object hanya menyimpan FK Object Instance.
- Tidak ada tabel placement kedua atau duplikasi urutan pada Object Instance.
- Penyimpanan seluruh susunan halaman atomik.

## ADR-013 — Rendering server-side
- Status: **Rekomendasi baseline**
- HTML dasar halaman dan metadata dihasilkan server-side.
- JS hanya mengaktifkan interaksi komponen yang memerlukannya.
- Semua jenis Objek memiliki renderer terdaftar dan fallback error yang tidak membocorkan detail internal.

## ADR-014 — Penghapusan dan lifecycle data
- Status: **Rekomendasi baseline**
- Page yang terbit tidak dihapus diam-diam; aksi delete meminta konfirmasi dan memeriksa referensi Navigation.
- Object Instance yang direferensikan Page Block tidak dapat dihapus.
- Media yang masih digunakan tidak dapat dihapus.
- Audit Event append-only; akun yang dihapus dinonaktifkan/anonymized sesuai kebijakan, bukan menghapus jejak historis.

## ADR-015 — Single-role V1 dengan skema extensible
- Status: **Rekomendasi baseline**
- Setiap akun memiliki satu role utama pada V1 (Administrator Sistem atau Pengelola Konten).
- Skema user_roles tetap disiapkan agar evolusi multi-role tidak memerlukan redesign, tetapi unique constraint satu user aktif satu role diterapkan pada service sampai kebutuhan berubah.

## ADR-016 — Tidak ada konten dummy produksi
- Status: **Aturan proyek**
- Seed produksi hanya membuat data sistem minimum yang diperlukan (role, permission, settings default kosong).
- Fixture sintetis hanya pada database test terisolasi. Website baru menampilkan empty state sampai konten resmi dimasukkan.

## Aturan perubahan
Keputusan yang telah disetujui pemilik tidak diubah diam-diam. Rekomendasi baseline yang belum disetujui tetap diberi status rekomendasi; persetujuan dapat dicatat kemudian tanpa menulis ulang riwayat. CMS LT tidak mewarisi schema atau requirement PPID secara otomatis.


## ADR-017 — Navigation target types
- Status: **Disetujui pemilik (22-12-2026)**
- Menu maupun Submenu dapat menjadi tujuan ke Page, internal URL, atau external URL. Menu tanpa target diperbolehkan sebagai parent/grouping node.
- Model target eksplisit: `none`, `page`, `internal_url`, `external_url`; hanya field yang sesuai dengan target_type boleh terisi.
- Page target memakai FK; internal URL harus berupa path relatif pada origin situs; external URL wajib HTTPS dan melewati validasi URL.
- Target Page yang Draft/di Trash tidak ditampilkan sebagai tautan publik aktif.

## ADR-018 — Object lifecycle
- Status: **Disetujui pemilik (22-12-2026)**
- Object Instance memiliki status Draft → Aktif → Nonaktif.
- Hanya Object Aktif yang dapat dipasang pada Page baru dan dirender pada halaman publik.
- Object Draft tidak tersedia untuk pengunjung publik. Preview Object hanya untuk pengelola berizin.
- Object yang digunakan pada Page Terbit tidak dapat dinonaktifkan sebelum placement pada Page Terbit diselesaikan/dilepas; UI wajib menampilkan daftar pemakai.

## ADR-019 — Saved-draft preview
- Status: **Disetujui pemilik (22-12-2026)**
- Preview Page hanya merender snapshot Draft yang sudah tersimpan.
- Jika editor memiliki perubahan belum tersimpan, pengguna harus menyimpan terlebih dahulu atau membatalkan preview; preview tidak mengambil state lokal browser.
- Preview terproteksi, noindex/no-store, tidak mengubah status publikasi.

## ADR-020 — Trash, restore, and permanent purge
- Status: **Disetujui pemilik (22-12-2026)**
- Delete melalui Trash terlebih dahulu; item dapat dipulihkan sebelum permanent purge.
- Trash bukan status publikasi/lifecycle aktif; implementasi menggunakan soft-delete metadata pada entitas yang mendukung Trash.
- Page yang masih menjadi target Navigation, Object yang masih ditempatkan, dan Media yang masih direferensikan tidak dapat dipindah ke Trash sebelum relasi diselesaikan.
- Menu yang dipindah ke Trash membawa Submenu di bawahnya ke Trash dalam satu transaksi.
- Restore memeriksa konflik slug/code/parent/position dan tidak menimpa data aktif. Permanent purge memerlukan permission, konfirmasi, pemeriksaan relasi, dan audit; audit event tidak ikut dihapus.

## ADR-021 — SEO V1 sederhana dan otomatis
- Status: **Disetujui pemilik (22-12-2026)**
- SEO metadata Page dihasilkan otomatis dengan opsi override sederhana.
- SEO Title default dari judul Page; Meta Description default dari Summary, lalu teks awal konten bersih bila Summary kosong.
- Slug dibuat otomatis dari judul saat pembuatan dan tetap dapat diedit; perubahan judul berikutnya tidak mengubah slug otomatis.
- Canonical URL dihitung dari URL kanonis situs + slug; tidak ada editor canonical manual pada V1.
- Page Terbit default `index,follow`; Draft/Trash/preview selalu `noindex` dan preview memakai `no-store`.
- Open Graph Title/Description mengikuti SEO Title/Description; Open Graph Image dipilih manual dari Media Library.
- Twitter/X Card menggunakan metadata Open Graph. Sitemap otomatis termasuk perilaku teknis public renderer bila diimplementasikan; bukan panel konfigurasi SEO terpisah.
