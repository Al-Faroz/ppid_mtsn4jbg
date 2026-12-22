# 06 — Workflow Specification

**Versi:** 0.3.0-draft | **Status:** Alur kerja V1 dirumuskan dari Functional Requirements dan keputusan Tahap 2. Workflow editorial hanya Draft/Terbit, tanpa approval.

## 1. Aturan umum workflow

- Pengguna harus terautentikasi dan memiliki permission backend.
- Semua operasi perubahan memvalidasi ulang data, relasi, status, dan permission di server.
- Operasi multi-entitas disimpan atomik.
- UI mempertahankan input saat validasi/request gagal.
- Penghapusan dan perubahan reusable menampilkan dampak sebelum konfirmasi.
- Setiap perubahan status publikasi dan tindakan sensitif dicatat sesuai audit policy.
- Status publikasi konten baseline: Draft dan Terbit. Tidak ada Review/Approval/Pending.
- Status aktif/nonaktif pada Navigation/Object adalah atribut terpisah dari status publikasi Page.

## 2. Register workflow

| ID | Workflow | Aktor | Modul |
|---|---|---|---|
| WF-001 | Login dan logout | Admin/Pengelola | Identity |
| WF-002 | Membuat dan mengedit Page | Admin/Pengelola | Page Manager |
| WF-003 | Menyusun Page dengan blok | Admin/Pengelola | Page Editor |
| WF-004 | Preview Page Draft | Admin/Pengelola | Preview |
| WF-005 | Publish dan unpublish Page | Admin/Pengelola | Publication |
| WF-006 | Membuat/mengubah Navigation | Admin/Pengelola | Navigation |
| WF-007 | Reorder/memindahkan Navigation | Admin/Pengelola | Navigation |
| WF-008 | Membuat Object dari Library | Admin/Pengelola | Object Manager |
| WF-009 | Memasang Object ke Page | Admin/Pengelola | Page Editor |
| WF-010 | Mengubah Object reusable | Admin/Pengelola | Object Manager |
| WF-011 | Melepas placement dan menghapus Object | Admin/Pengelola | Page/Object |
| WF-012 | Mengunggah dan menghapus Media | Admin/Pengelola | Media |
| WF-013 | Mengelola akun/role | Administrator | Identity |
| WF-014 | Mengelola integrasi | Administrator | Settings/Integration |
| WF-015 | Membaca halaman publik | Pengunjung | Public Site |

## 3. WF-001 — Login/logout

**Prasyarat:** akun aktif.  
**Alur:** buka login → masukkan kredensial → server validasi → autentikasi sukses → regenerasi session ID → redirect ke dashboard sesuai permission.  
**Gagal:** kredensial salah/nonaktif/rate limit → pesan generik yang tidak membocorkan keberadaan akun; tidak membuat session terautentikasi.  
**Logout:** POST terlindungi CSRF → invalidasi session → kembali ke login.  
**Postcondition:** session aktif hanya setelah autentikasi; session berakhir setelah logout.

## 4. WF-002/003 — Membuat Page dan menyusun blok

1. Pengelola membuka Page Manager dan memilih Buat Halaman.
2. Mengisi judul, slug, dan metadata minimum.
3. Server memvalidasi slug/reserved route dan permission.
4. Page dibuat dalam status Draft.
5. Pengelola membuka Page Editor.
6. Menambahkan blok Teks Kaya atau memilih/membuat referensi Objek.
7. Mengubah isi/urutan blok; UI menandai perubahan belum tersimpan.
8. Pengelola memilih Simpan.
9. Server memvalidasi payload, jenis blok, referensi, urutan, dan permission; menyimpan seluruh perubahan atomik.
10. UI menampilkan status tersimpan dan waktu perubahan.

**Alternatif/gagal:** slug duplikat → field error; payload tidak valid → blok terkait ditandai; timeout/konflik → perubahan lokal dipertahankan, retry/reload comparison tersedia. Page tetap Draft sampai diterbitkan.

## 5. WF-004 — Preview Draft

1. Pengelola memilih Preview.
2. Server memeriksa autentikasi, permission preview, dan identitas Page.
3. Renderer membaca versi tersimpan; bila preview perubahan belum disimpan diperlukan, sistem harus menyimpan draft sementara/preview payload secara aman tanpa mengubah status publik.
4. Preview ditampilkan dengan banner pratinjau.
5. Link preview memiliki token/session terlindungi, expiry, dan tidak dapat diindeks.
6. Pengunjung publik tanpa izin ditolak.

## 6. WF-005 — Publish/unpublish

**Publish:** Page Draft → klik Terbitkan → server memeriksa permission dan kelengkapan wajib → konfirmasi → transaksi mengubah status menjadi Terbit dan mencatat published_at/by → cache publik diinvalidasi → UI memberi sukses.  
**Unpublish:** Page Terbit → klik Tarik dari publik → konfirmasi dampak → transaksi mengubah status menjadi Draft → cache publik diinvalidasi → UI memberi sukses.  
Tidak ada approval. Kegagalan transaksi mempertahankan status lama.

## 7. WF-006/007 — Navigation CRUD dan reorder

- Buat Menu/Submenu → isi label, status, parent, tujuan Page → server validasi parent/tujuan/keunikan → simpan.
- Reorder/move pada tree → UI menampilkan posisi baru → pengelola meninjau → Simpan → server validasi seluruh tree, circular reference, parent, tujuan, dan permission → simpan atomik.
- Alternatif non-drag: Move up/down dan pilih parent.
- Bila konflik/reject, urutan server terakhir ditampilkan dan perubahan lokal tidak hilang sebelum pengguna memilih reload/retry.

## 8. WF-008/009 — Membuat dan memasang Object

- Dari Object Library: pilih jenis → form spesifik → isi data → validasi → simpan instance → preview. Instance belum terpasang ke Page.
- Dari Page Editor: pilih jenis/instance → bila membuat baru, form muncul dalam konteks → simpan Object Instance dan Page Block placement dalam satu transaksi → blok tampil di canvas.
- Jika transaksi gagal, tidak boleh ada instance yatim atau placement tanpa target.

## 9. WF-010 — Mengubah Object reusable

1. Buka detail Object.
2. Sistem menampilkan daftar Page yang menggunakan instance.
3. Pilih Edit; UI menegaskan perubahan berdampak pada semua placement.
4. Ubah konfigurasi dan preview.
5. Simpan → server validasi jenis/schema/referensi/permission.
6. Transaksi menyimpan perubahan; cache halaman terdampak diinvalidasi.
7. Jika gagal, konfigurasi lama tetap aktif.

## 10. WF-011 — Melepas placement dan menghapus Object

- Lepas blok dari Page: konfirmasi bila diperlukan → hapus relasi Page Block saja → instance tetap di Library.
- Hapus Object Instance: sistem memeriksa semua placement. Jika masih digunakan, tampilkan daftar pemakai dan tolak penghapusan sampai semua placement dilepas atau dipindah. Tidak ada cascade delete diam-diam.
- Penghapusan berhasil dicatat sesuai audit.

## 11. WF-012 — Media

Upload: pilih file → validasi client awal → upload → server memeriksa MIME aktual, ukuran, ekstensi, nama acak, checksum, izin dan storage → simpan metadata → tampilkan hasil.  
Delete: buka detail → lihat penggunaan → bila masih direferensikan, blokir delete atau minta pelepasan eksplisit → konfirmasi → hapus metadata/binary dengan transaksi/kompensasi yang aman.  
Kegagalan upload tidak boleh meninggalkan metadata yang menunjuk file tidak ada.

## 12. WF-013/014 — Administrasi

- Account/role hanya Administrator Sistem.
- Perubahan role membutuhkan konfirmasi, validasi least privilege, invalidasi/penyegaran permission cache/session sesuai kebijakan, dan audit.
- Integrasi: Administrator mengisi konfigurasi tanpa menampilkan secret; test connection; status sukses/gagal dan waktu pemeriksaan ditampilkan. Credential tidak dikirim ke browser.

## 13. WF-015 — Public read

- Pengunjung membuka URL Page.
- Server resolve slug dan status.
- Jika Terbit: render blok dan Object aktif sesuai policy.
- Jika tidak ditemukan: 404; jika Draft/non-publik: 404/403 sesuai kebijakan keamanan, tanpa bocorkan judul/konten.
- Integrasi gagal: komponen menampilkan fallback aman; kegagalan provider tidak boleh membuat seluruh halaman gagal bila tidak diperlukan.

## 14. Audit dan feedback

Audit minimal untuk login/security, perubahan role, publish/unpublish, delete, perubahan Object reusable, dan konfigurasi integrasi. UI menunjukkan hasil aksi, bukan detail secret. Retensi dan hak akses audit mengikuti keputusan operasional.

## 15. Acceptance workflow

Setiap WF memiliki test untuk jalur sukses, permission denied, validasi gagal, kegagalan persistence, dan concurrency bila relevan. Status implementasi tetap Not Ready sebelum kode dan tes tersedia.


## Keputusan workflow tambahan (22 Desember 2026)

### Navigation target
- Menu dan Submenu dapat ditautkan ke Page, internal URL, atau external URL.
- Menu parent boleh tidak memiliki target.
- Internal URL berupa path relatif origin situs; external URL wajib HTTPS; Page target harus Terbit untuk tampil publik.

### Object lifecycle
- Object dibuat sebagai Draft.
- Setelah konfigurasi tervalidasi, Object dapat diaktifkan.
- Object Aktif dapat dipasang pada Page; Object Nonaktif tidak dapat dipasang atau dirender publik.
- Object yang digunakan pada Page Terbit tidak dapat dinonaktifkan sebelum placement diselesaikan.

### Trash
- Delete biasa memindahkan item ke Trash, bukan menghapus fisik.
- Menu dipindahkan bersama Submenu dalam satu transaksi.
- Page yang masih menjadi target navigasi, Object yang masih dipakai, dan Media yang masih direferensikan diblokir dari Trash.
- Restore memeriksa konflik; permanent purge adalah aksi terpisah yang memerlukan permission, konfirmasi, pemeriksaan relasi, dan audit.
- Audit Event tidak dihapus saat permanent purge.

### SEO V1
- SEO Title otomatis dari judul Page, dapat di-override.
- Meta Description otomatis dari Summary, lalu excerpt teks bersih bila Summary kosong; dapat di-override.
- Slug otomatis saat Page dibuat, editable, tidak berubah otomatis saat title berubah.
- Canonical otomatis dari base URL + slug; robots otomatis berdasarkan status.
- Open Graph Title/Description mengikuti SEO metadata; OG Image dipilih manual; X Card mengikuti Open Graph.
