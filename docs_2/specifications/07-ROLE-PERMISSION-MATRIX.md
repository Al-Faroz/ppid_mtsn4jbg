# 07 — Role & Permission Matrix

**Versi:** 0.2.0-draft | **Status:** Usulan baseline; menunggu persetujuan pemilik.  
**Penting:** Super Admin/Operator adalah role CMS PPID lama, bukan keputusan role CMS LT.

## 1. Prinsip
- Role mengikuti tanggung jawab nyata dan least privilege.
- Permission memetakan aksi terhadap resource; scope data ditentukan terpisah.
- Otorisasi wajib dilakukan backend pada setiap request/aksi sensitif.
- Menyembunyikan tombol di UI bukan kontrol keamanan.
- Drag-and-drop, AJAX, bulk action, upload, preview, dan akses URL langsung tunduk pada permission yang sama.
- Perubahan role dan tindakan administratif dicatat sesuai kebijakan audit.
- Pengunjung publik tidak dapat membuka area pengelola atau konten non-publik.

## 2. Model permission usulan
RBAC diusulkan sebagai baseline: akun memperoleh role; role memuat permission; permission memetakan aksi dan resource. Jika diperlukan pembatasan per unit/halaman, tambahkan scope/condition.

**Status RBAC: Usulan, belum diputuskan.** Belum ada dasar yang mewajibkan ABAC atau multi-tenant.

| Aksi | Makna |
|---|---|
| view | Melihat resource |
| create | Membuat resource |
| update | Mengubah resource |
| delete | Menghapus resource |
| reorder | Mengubah urutan/parent |
| preview | Melihat pratinjau |
| publish | Membuat konten tersedia untuk publik |
| manage | Mengelola konfigurasi/akses administratif |
| assign | Menetapkan role/permission atau relasi terbatas |

## 3. Role usulan
| Role | Tanggung jawab | Status |
|---|---|---|
| Administrator Sistem | Mengelola akun, role/permission, konfigurasi sistem, dan fungsi administratif CMS | Usulan |
| Pengelola Konten | Mengelola halaman, navigasi, blok, media, dan instance Objek; tanpa administrasi akun/keamanan | Usulan |
| Pengunjung Publik | Mengakses halaman dan konten yang dipublikasikan | Aktor publik, bukan akun pengelola |

Role Penulis, Editor/Reviewer, atau Administrator Unit tidak dimasukkan karena approval workflow dan delegasi belum disepakati.

## 4. Matriks permission usulan
A = diizinkan pada baseline usulan; — = tidak diizinkan; TBD = menunggu keputusan. Scope data tetap harus ditetapkan.

| Resource/aksi | Administrator Sistem | Pengelola Konten | Pengunjung Publik |
|---|:---:|:---:|:---:|
| Area pengelola | A | A | — |
| Akun: view/create/update/disable | A | — | — |
| Role/permission: view/assign/manage | A | — | — |
| Konfigurasi sistem/integrasi | A | — | — |
| Page: view/create/update | A | A | — |
| Page: delete | A | A* | — |
| Page: preview | A | A | — |
| Page: publish/unpublish | A | A* | — |
| Navigation Menu/Submenu: CRUD | A | A | — |
| Navigation: reorder/move | A | A | — |
| Page Block: CRUD/reorder | A | A | — |
| Object Library/Manager: CRUD/configure | A | A | — |
| Lihat dampak penggunaan Objek | A | A | — |
| Media/dokumen: upload/update/delete | A | A* | — |
| Audit log: view | A | — | — |
| Halaman published | A | A | A |
| Preview halaman non-publik | A | A | — |

*Akses Pengelola Konten untuk delete dan publish adalah usulan, belum disetujui. Hak tersebut dapat dibatasi kepada Administrator Sistem atau memakai approval workflow.

## 5. Detail yang wajib ditentukan
Setiap permission final mencatat ID, resource, aksi, role, scope (global/site/unit/page/object), kondisi status resource, enforcement backend, dampak UI, dan test case.

Belum diputuskan:
- satu akun boleh memiliki banyak role atau tidak;
- pembatasan per unit/halaman;
- hak publish/delete Pengelola Konten;
- pemisahan create/edit/review/publish;
- role yang dapat membaca audit log dan mengelola integrasi;
- dampak perubahan permission terhadap sesi aktif.

## 6. Skenario keamanan minimum
1. Pengunjung publik ditolak pada area pengelola.
2. Pengguna tanpa login ditolak pada route terlindungi.
3. Pengguna login tanpa permission ditolak meski URL dipanggil langsung.
4. Manipulasi identifier tidak membuka resource di luar scope.
5. Pengelola Konten tidak dapat mengubah akun, role, atau konfigurasi keamanan.
6. Perubahan role tidak memberikan akses lebih luas tanpa pemeriksaan server.
7. Endpoint reorder, bulk, upload, preview, dan publish memeriksa permission.
8. Preview non-publik tidak bocor ke pengunjung umum.

## 7. Keputusan yang dibutuhkan dari pemilik
1. Apakah dua role pengelola (Administrator Sistem dan Pengelola Konten) cukup untuk V1?
2. Apakah Pengelola Konten boleh menghapus dan memublikasikan langsung?
3. Apakah perlu Penulis/Editor/Reviewer dan approval workflow?
4. Apakah akses dibatasi per unit, halaman, atau seluruh situs?
5. Siapa yang boleh membaca audit log dan mengelola integrasi?

## 8. Sumber dan batas
Catatan_siANJING_ke-2.md §§13–15 tidak menetapkan role CMS LT. AGENTS.md dan app/Config/AuthGroups.php pada snapshot PPID hanya menjelaskan role PPID lama. Prinsip otorisasi mengacu Master_Dokumen_Utama.md §§4–5, 10–13.
