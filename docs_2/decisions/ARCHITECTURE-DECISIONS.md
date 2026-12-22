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
