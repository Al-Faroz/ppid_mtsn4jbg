# 07 — Role & Permission Matrix

**Versi:** 0.2.1-draft | **Status:** Keputusan role dan kewenangan Tahap 2 disetujui pemilik; rincian teknis yang belum diputuskan tetap TBD.  
**Penting:** Super Admin/Operator adalah role CMS PPID lama, bukan keputusan role CMS LT.

## 1. Prinsip
- Role mengikuti tanggung jawab nyata dan least privilege.
- Permission memetakan aksi terhadap resource; scope data ditentukan terpisah.
- Otorisasi wajib dilakukan backend pada setiap request/aksi sensitif.
- Menyembunyikan tombol di UI bukan kontrol keamanan.
- Drag-and-drop, AJAX, bulk action, upload, preview, dan akses URL langsung tunduk pada permission yang sama.
- Perubahan role dan tindakan administratif dicatat sesuai kebijakan audit.
- Pengunjung publik tidak dapat membuka area pengelola atau konten non-publik.

## 2. Model permission
**Keputusan produk:** dua role internal adalah Administrator Sistem dan Pengelola Konten.

**Rekomendasi implementasi:** RBAC server-side; akun memiliki role, role memuat permission, dan permission memetakan aksi-resource. Detail scope/condition per resource masih perlu ditentukan. Pilihan RBAC adalah rekomendasi teknis, bukan keputusan eksplisit pemilik.

| Aksi | Makna |
|---|---|
| view | Melihat resource |
| create | Membuat resource |
| update | Mengubah resource |
| delete | Memindahkan resource ke Trash setelah pemeriksaan relasi |
| reorder | Mengubah urutan/parent |
| preview | Melihat pratinjau |
| publish | Membuat konten tersedia untuk publik |
| manage | Mengelola konfigurasi/akses administratif |
| assign | Menetapkan role/permission atau relasi terbatas |
| restore | Memulihkan resource dari Trash |
| purge | Menghapus permanen resource dari Trash setelah pemeriksaan relasi |

## 3. Role yang disetujui
| Role | Tanggung jawab | Status |
|---|---|---|
| Administrator Sistem | Mengelola akun, role/permission, konfigurasi sistem, dan fungsi administratif CMS | Disetujui |
| Pengelola Konten | Mengelola halaman, navigasi, blok, media, dan instance Objek; dapat menerbitkan dan menghapus konten secara langsung | Disetujui |
| Pengunjung Publik | Mengakses halaman dan konten yang dipublikasikan | Aktor publik, bukan akun pengelola |

Tidak ada role Penulis, Editor/Reviewer, atau Administrator Unit terpisah pada baseline Tahap 2.

## 4. Matriks permission baseline
A = diizinkan pada baseline kewenangan yang disetujui; — = tidak diizinkan. Granularitas scope dan enforcement detail ditetapkan pada implementasi. Cakupan data adalah satu website.

| Resource/aksi | Administrator Sistem | Pengelola Konten | Pengunjung Publik |
|---|:---:|:---:|:---:|
| Area pengelola | A | A | — |
| Akun: view/create/update/disable | A | — | — |
| Role/permission: view/assign/manage | A | — | — |
| Konfigurasi sistem/integrasi | A | — | — |
| Page: view/create/update | A | A | — |
| Page: move to Trash | A | A | — |
| Page: restore | A | A | — |
| Page: permanent purge | A | — | — |
| Page: preview | A | A | — |
| Page: publish/unpublish | A | A | — |
| Navigation Menu/Submenu: CRUD/move to Trash/restore | A | A | — |
| Navigation: permanent purge | A | — | — |
| Navigation: reorder/move | A | A | — |
| Page Block: CRUD/reorder | A | A | — |
| Object Library/Manager: CRUD/configure/move to Trash/restore | A | A | — |
| Object: permanent purge | A | — | — |
| Lihat dampak penggunaan Objek | A | A | — |
| Media/dokumen: upload/update/move to Trash/restore | A | A | — |
| Media/dokumen: permanent purge | A | — | — |
| Audit log: view | A | — | — |
| Halaman published | A | A | A |
| Preview halaman non-publik | A | A | — |

Pengelola Konten dapat menjalankan publish/unpublish dan memindahkan konten ke Trash secara langsung tanpa approval. Restore diizinkan untuk Pengelola Konten. Permanent purge dibatasi ke Administrator Sistem sebagai kontrol irreversibel. Semua operasi tetap melalui validasi, permission server-side, konfirmasi, pemeriksaan relasi, dan Audit Event.

## 5. Detail yang wajib ditentukan
Setiap permission final mencatat ID, resource, aksi, role, scope (global/site/unit/page/object), kondisi status resource, enforcement backend, dampak UI, dan test case.

Belum diputuskan:
- apakah satu akun boleh memiliki lebih dari satu role;
- granularitas permission di dalam satu website;
- siapa selain Administrator Sistem yang dapat membaca audit log atau mengelola integrasi;
- dampak perubahan permission terhadap sesi aktif.

Workflow editorial berjenjang dan role Penulis/Reviewer/Publisher tidak termasuk baseline sederhana Tahap 2.

## 6. Skenario keamanan minimum
1. Pengunjung publik ditolak pada area pengelola.
2. Pengguna tanpa login ditolak pada route terlindungi.
3. Pengguna login tanpa permission ditolak meski URL dipanggil langsung.
4. Manipulasi identifier tidak membuka resource di luar scope.
5. Pengelola Konten tidak dapat mengubah akun, role, atau konfigurasi keamanan.
6. Perubahan role tidak memberikan akses lebih luas tanpa pemeriksaan server.
7. Endpoint reorder, bulk, upload, preview, publish, Trash, restore, dan purge memeriksa permission.
8. Preview non-publik tidak bocor ke pengunjung umum.

## 7. Keputusan pemilik yang telah dicatat
1. Dua role internal: Administrator Sistem dan Pengelola Konten.
2. Pengelola Konten boleh menerbitkan dan menghapus konten secara langsung.
3. Workflow sederhana tanpa approval berjenjang.
4. Cakupan produk satu website.

Hak audit log, pengelolaan integrasi, multi-role per akun, dan granularitas permission internal masih TBD. Pembatasan permanent purge ke Administrator Sistem adalah rekomendasi kontrol keamanan V1.

## 8. Sumber dan batas
Catatan_siANJING_ke-2.md §§13–15 tidak menetapkan role CMS LT. AGENTS.md dan app/Config/AuthGroups.php pada snapshot PPID hanya menjelaskan role PPID lama. Prinsip otorisasi mengacu Master_Dokumen_Utama.md §§4–5, 10–13.
