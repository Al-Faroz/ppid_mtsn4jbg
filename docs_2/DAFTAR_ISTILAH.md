# Daftar Istilah — CMS LT (LematTeles)

**Versi:** 1.0.0-draft | **Tanggal:** 22 Desember 2026  
**Tujuan:** menyamakan makna istilah produk, teknis, keamanan, dan pengujian di seluruh dokumentasi CMS LT.

| Istilah | Definisi dalam CMS LT |
|---|---|
| Acceptance Criteria (AC) | Kondisi terukur yang harus dipenuhi agar requirement dapat diterima; bukan bukti tes sudah lulus. |
| Adapter | Komponen yang menerjemahkan kontrak internal ke layanan eksternal atau media storage tanpa membuat domain bergantung pada provider. |
| Administrator Sistem | Role internal untuk akun, role/permission, konfigurasi, integrasi, audit, dan fungsi konten. |
| Audit Event | Catatan append-only tentang tindakan penting, aktor, resource, waktu, hasil, dan correlation ID; tidak menyimpan secret. |
| Backend | Bagian server yang menjalankan aturan bisnis, autentikasi, otorisasi, validasi, transaksi, dan rendering. |
| Block / Page Block | Unit konten yang ditempatkan dan diurutkan di dalam Page; V1 mendukung Rich Text dan referensi Object. |
| Block Builder | Antarmuka penyusun halaman berbasis blok; CMS LT menggunakan Editor.js sebagai arah produk. |
| Bootstrap | Framework UI/CSS untuk komponen visual dan layout; bukan pengganti aturan domain. |
| cPanel | Panel pengelolaan hosting; target deployment CMS LT adalah cPanel 138.0.46 dengan Apache/LiteSpeed sesuai konfigurasi provider. |
| CKEditor 5 | Rich Text editor di dalam blok Teks Kaya. Jalur lisensi GPL/commercial harus dipastikan sebelum distribusi/produksi. |
| CMS LT / LematTeles | Proyek Content Management System dalam dokumentasi ini; terpisah dari CMS PPID. |
| Content Security Policy (CSP) | HTTP response policy untuk membatasi sumber script, style, frame, dan resource browser. |
| CRUD | Create, Read, Update, Delete; operasi dasar pengelolaan data. |
| CSRF | Cross-Site Request Forgery; serangan yang memanfaatkan sesi browser untuk mengirim aksi tanpa kehendak pengguna. |
| Datatable | Jenis Object untuk menampilkan data tabular dengan kolom dan baris yang dikelola. |
| Dependency | Library, framework, API, atau komponen eksternal/internal yang dibutuhkan aplikasi. |
| Draft | Status Page yang belum tersedia untuk pengunjung umum; hanya dapat dilihat melalui preview berizin. Preview hanya memakai Draft tersimpan. |
| Draft Object | Status Object Instance sebelum diaktifkan; tidak dapat dipasang pada Page atau dirender publik. |
| Embed HTML | Jenis Object yang menampilkan konten HTML melalui mekanisme terisolasi dan kebijakan sanitasi/keamanan. |
| Embed Internal | Jenis Object untuk menampilkan sumber internal yang telah divalidasi dan diizinkan. |
| Empty State | Tampilan jujur saat belum ada data; bukan data dummy yang tampak seperti data resmi. |
| Entity / Entitas | Konsep data yang memiliki identitas dan aturan lifecycle, misalnya Page, Object Instance, atau Media Asset. |
| ERD | Entity Relationship Diagram; gambaran entitas dan relasi. ERD CMS LT adalah model rancangan, bukan schema database live. |
| E2E Test | End-to-End test yang memvalidasi alur lengkap dari sudut pandang pengguna. |
| Editor.js | Library block editor yang menjadi arah Page Builder CMS LT; mengelola lifecycle dan urutan blok. |
| External Source | Referensi ke provider/sumber luar, misalnya folder Google Drive atau video YouTube; credential tidak disimpan pada konten. |
| FAQ | Frequently Asked Questions; jenis Object Tanya Jawab. |
| Functional Requirement (FR) | Pernyataan perilaku/kapabilitas sistem yang dapat ditelusuri dan diuji. |
| Google Drive API | API eksternal untuk Album Foto Google Drive sesuai izin, quota, dan kebijakan Google. |
| HTML Sanitization | Proses membersihkan/menolak markup, atribut, atau protokol HTML yang tidak diizinkan. |
| Open Graph (OG) | Metadata sosial untuk judul, deskripsi, dan gambar saat URL dibagikan. Pada CMS LT V1, OG Title/Description mengikuti SEO metadata dan OG Image dipilih manual. |
| IDOR | Insecure Direct Object Reference; kelemahan otorisasi akibat akses resource hanya berdasarkan identifier yang dapat ditebak/diubah. |
| Integration Test | Pengujian interaksi beberapa komponen, misalnya use case, repository, database, dan storage adapter. |
| InnoDB | Storage engine MySQL yang mendukung transaksi dan foreign key; baseline database CMS LT. |
| Instance / Object Instance | Data/config nyata dari suatu Object Type; dapat digunakan ulang oleh beberapa Page. |
| Item / Object Item | Entri koleksi milik Object Instance, misalnya FAQ, kartu, event, atau dokumen. |
| Least Privilege | Prinsip pemberian izin minimum yang diperlukan untuk tugas role. |
| Media Asset | Metadata dan referensi file yang dikelola Media module; binary disimpan pada storage persisten. |
| Modular Monolith | Satu aplikasi deployable yang dibagi ke modul domain dengan tanggung jawab dan kontrak jelas. |
| Navigation Manager | Modul pengelola Menu/Submenu dan tree navigasi; terpisah dari Page Manager. |
| Object | Komponen konten bertipe yang dikelola sebagai instance dan dipasang ke Page melalui Page Block. |
| Object Library / Object Manager | Area untuk membuat, melihat, mengubah, preview, dan mengelola Object Instance reusable. |
| Object Placement | Penempatan/referensi Object Instance pada Page; pada V1 direpresentasikan oleh Page Block bertipe Object. |
| Object Type | Definisi jenis/kategori Object dalam registry, termasuk validator, form, schema, dan renderer. |
| Pengelola Konten | Role internal untuk Page, Navigation, Page Block, Object, dan Media; dapat publish/unpublish/delete sesuai permission. |
| Pengunjung Publik | Aktor tanpa akun CMS yang membaca konten dipublikasikan; bukan role internal. |
| Page | Halaman situs yang memiliki metadata, slug, status publikasi, dan urutan Page Block. |
| Page Manager | Modul untuk mengelola semua Page; keberadaan Page tidak bergantung pada Navigation. |
| Page Renderer | Komponen server-side yang menyusun HTML publik/preview dari metadata, Page Block, dan renderer Object. |
| Permission | Izin aksi pada resource tertentu, misalnya page.publish atau media.delete; wajib diperiksa server. |
| Preview | Pratinjau Page/Object sebelum dipublikasikan; Page preview hanya menampilkan Draft tersimpan, memerlukan autentikasi/permission, dan tidak masuk cache publik. |
| Public Site | Bagian situs untuk Pengunjung Publik. Hanya konten Terbit yang dapat tampil. |
| RBAC | Role-Based Access Control; model otorisasi akun-role-permission. Rekomendasi implementasi V1. |
| SEO Description | Meta description Page; otomatis dari Summary lalu excerpt teks bersih bila Summary kosong, dengan override manual. |
| RPO | Recovery Point Objective; batas maksimum kehilangan data yang dapat diterima. Nilai CMS LT menunggu persetujuan. |
| RTO | Recovery Time Objective; target waktu pemulihan layanan. Nilai CMS LT menunggu persetujuan. |
| Rich Text / Teks Kaya | Blok konten teks berformat yang disunting menggunakan CKEditor 5. |
| SSR | Server-Side Rendering; HTML halaman dirender server sebelum dikirim ke browser. |
| Single-site | Satu instalasi CMS mengelola satu website; keputusan produk yang telah disetujui. |
| Soft Delete | Menandai entitas sebagai terhapus tanpa menghapus row fisik; memungkinkan Trash dan restore. |
| SortableJS | Library drag-and-drop untuk Navigation tree dan item umum; bukan pengendali urutan blok Editor.js. |
| Storage Adapter | Abstraksi simpan/baca/hapus media; baseline V1 filesystem lokal persisten. |
| Terbit / Published | Status Page yang tersedia untuk pengunjung publik. |
| Trash | Area item yang dihapus secara soft-delete; item dapat dipulihkan sebelum permanent purge. |
| Permanent Purge | Penghapusan fisik item dari Trash setelah permission, konfirmasi, dan pemeriksaan relasi; Audit Event historis tetap dipertahankan. |
| Cache Invalidation Outbox | Tabel/job transaksional untuk mencatat invalidasi cache dalam transaksi mutasi, lalu memprosesnya setelah commit. |
| Canonical URL | URL kanonis Page yang dihitung otomatis dari base URL situs dan slug pada SEO V1. |
| SEO Title | Judul SEO Page; otomatis mengikuti judul Page dan dapat dioverride manual. |
| Threat Model | Identifikasi aset, trust boundary, ancaman, dampak, mitigasi, dan test keamanan. |
| Transaction | Unit operasi database yang berhasil seluruhnya atau dibatalkan seluruhnya untuk menjaga konsistensi. |
| Vite | Build tool frontend; dijalankan workstation/CI, bukan runtime wajib hosting PHP. |
| XSS | Cross-Site Scripting; injeksi script pada halaman yang dilihat pengguna lain. |

## Aturan penggunaan istilah

1. Gunakan istilah dan kapitalisasi di atas secara konsisten pada spesifikasi, diagram, UI, dan test.
2. Page, Navigation, Object Instance, Object Type, Object Item, dan Page Block adalah konsep berbeda.
3. Object Instance reusable berbeda dari Object Placement. Melepas placement tidak menghapus instance.
4. Pengunjung Publik adalah aktor, bukan role internal.
5. Draft/Terbit adalah status publikasi Page; tidak berarti workflow approval. Trash adalah lifecycle penghapusan yang terpisah.
6. Status Object Draft/Aktif/Nonaktif berbeda dari status publikasi Page.
7. Preview Page hanya menggunakan Draft yang sudah tersimpan, bukan perubahan lokal yang belum disimpan.
8. SEO metadata otomatis kecuali override SEO Title/Description dan pemilihan OG Image manual.
6. Status rekomendasi teknis tidak boleh disebut keputusan pemilik sampai disetujui secara eksplisit.
