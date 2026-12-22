# REQUIREMENTS — CMS LT

**Versi 0.2.0 · Semua baris berikut berstatus Usulan kecuali dinyatakan lain.** Prioritas P0 = alur inti MVP; P1 = penguatan MVP/iterasi awal.

## Functional requirements

| ID | Area | Acceptance ringkas | Prioritas |
|---|---|---|---|
| FR-001 | Auth | Panel menolak akses tanpa sesi valid; logout mengakhiri sesi. | P0 |
| FR-002 | Akun/role | Administrator mengelola akun dan peran; akun nonaktif tidak dapat login. | P0 |
| FR-003 | Konten | Pengguna berwenang membuat/mengubah Halaman dan Artikel/Berita; data dapat dibuka kembali. | P0 |
| FR-004 | Editor | Editor mendukung paragraf, heading, daftar, tautan, gambar, format dasar yang disepakati. | P0 |
| FR-005 | Media | Unggah, daftar, cari/filter, metadata dan penggunaan ulang tersedia; tipe/ukuran divalidasi. | P0 |
| FR-006 | Status | Draf, Menunggu Tinjauan, Terjadwal, Terbit, Arsip; transisi ilegal ditolak. | P0 |
| FR-007 | Review | Penulis mengajukan; Editor menyetujui, mengembalikan dengan catatan, atau menjadwalkan. | P0 |
| FR-008 | Publish | Hanya konten Terbit dan sudah waktunya yang tampil pada situs publik. | P0 |
| FR-009 | Schedule | Editor menetapkan waktu; scheduler menerbitkan dan mencatat kegagalan. Perlu verifikasi cron/worker hosting. | P0 |
| FR-010 | Preview | Pengguna berwenang melihat preview tanpa mengekspos konten ke publik/indeks. | P1 |
| FR-011 | Revision | Sistem menyimpan revisi; pengguna berwenang melihat dan memulihkan versi. | P1 |
| FR-012 | Slug | Slug publik unik dalam scope yang ditentukan; konflik ditolak dengan pesan jelas. | P0 |
| FR-013 | URL lama | Perubahan slug menangani URL lama melalui redirect/mekanisme yang disetujui. | P1 |
| FR-014 | SEO | Meta title, description, dan gambar sosial dapat diatur serta dirender di halaman publik. | P0 |
| FR-015 | Listing | Daftar mendukung pencarian, filter jenis/status, pagination, tanggal dan penulis. | P1 |
| FR-016 | Audit | Login dan tindakan editorial penting mencatat aktor, waktu, aksi, dan target. | P1 |
| FR-017 | Arsip/hapus | Pengarsipan non-destruktif tersedia; penghapusan tidak memutus URL tanpa penanganan. | P1 |
| FR-018 | Public delivery | Draf/terjadwal tidak tampil melalui URL publik, API, cache, atau preview publik. | P0 |

## Non-functional requirements

| ID | Acceptance awal |
|---|---|
| NFR-001 | Setiap operasi sensitif memeriksa autentikasi dan otorisasi di server; proteksi CSRF diterapkan sesuai arsitektur. |
| NFR-002 | Input divalidasi server-side; output di-escape; rich text disanitasi dengan allowlist. |
| NFR-003 | Upload membatasi tipe, ukuran, nama/path; file tidak dapat mengeksekusi kode. |
| NFR-004 | Konten, status, revisi, dan slug konsisten; operasi kritis memakai transaksi. |
| NFR-005 | Backup dan restore diuji sebelum produksi; target RPO/RTO menunggu profil hosting. |
| NFR-006 | Daftar konten memakai pagination; target respons ditetapkan setelah beban/hosting diketahui. |
| NFR-007 | Alur inti dapat digunakan dengan keyboard; label dan pesan validasi jelas. |
| NFR-008 | Browser dan viewport target ditetapkan berdasarkan perangkat pengguna nyata. |
| NFR-009 | Schema memakai migration; secret tidak disimpan di repository. |
| NFR-010 | Kegagalan scheduler dan error penting tercatat tanpa membocorkan secret/data sensitif. |

## UX requirements

| ID | Acceptance awal |
|---|---|
| UX-001 | Daftar konten menampilkan jenis, judul, status, penulis, dan tanggal secara konsisten. |
| UX-002 | Simpan, gagal simpan, validasi, review, jadwal, dan publikasi memberi umpan balik yang jelas. |
| UX-003 | Editor memperingatkan pengguna saat meninggalkan halaman dengan perubahan belum tersimpan. |
| UX-004 | Preview dibedakan dari halaman publik dan tidak dapat diindeks. |
| UX-005 | Empty state jujur; tidak menampilkan data dummy seolah data produksi. |

## Security requirements

| ID | Acceptance awal |
|---|---|
| SEC-001 | Setiap resource/action diperiksa di server; menyembunyikan tombol UI bukan kontrol akses. |
| SEC-002 | Cookie/sesi memakai atribut aman sesuai HTTPS; logout mengakhiri sesi. |
| SEC-003 | Validasi dan output encoding mencegah injection/XSS sesuai konteks. |
| SEC-004 | Upload mencegah path traversal, eksekusi file, dan tipe file yang tidak diizinkan. |
| SEC-005 | Secret hanya melalui environment/secret store dan tidak masuk log/repository. |
| SEC-006 | Perubahan role, publikasi, restore revisi, dan penghapusan tercatat. |

## Acceptance test register

| Test ID | Cakupan | Given / When | Then | Status |
|---|---|---|---|---|
| AT-001 | FR-001/SEC-001 | Pengunjung tanpa login membuka panel | Akses ditolak/diarahkan ke login | Belum dijalankan |
| AT-002 | FR-003/004 | Penulis menyimpan konten dengan heading, paragraf, tautan | Konten tersimpan dan struktur tetap utuh | Belum dijalankan |
| AT-003 | FR-005/SEC-004 | Pengguna unggah file diizinkan dan file terlarang | File valid diterima; file terlarang ditolak | Belum dijalankan |
| AT-004 | FR-006/007 | Penulis mengajukan draf | Status berubah; Editor dapat review dan memberi keputusan | Belum dijalankan |
| AT-005 | FR-008/018 | Draf diminta lewat URL publik | Konten tidak tampil | Belum dijalankan |
| AT-006 | FR-008 | Editor menerbitkan konten | Konten tampil pada URL publik | Belum dijalankan |
| AT-007 | FR-009 | Konten dijadwalkan | Tidak tampil sebelum waktu; terbit setelah scheduler berjalan | Belum dijalankan |
| AT-008 | FR-011 | Editor memulihkan revisi lama | Versi terpilih aktif dan tindakan tercatat | Belum dijalankan |
| AT-009 | FR-012/013 | Slug duplikat atau slug terbit diubah | Duplikat ditolak; URL lama ditangani | Belum dijalankan |
| AT-010 | FR-014 | Editor menyimpan metadata SEO | Metadata sesuai tampil pada HTML publik | Belum dijalankan |
| AT-011 | SEC-001 | Penulis memanggil endpoint publikasi langsung | Server menolak bila role tidak berhak | Belum dijalankan |
| AT-012 | UX-005 | Instalasi belum berisi konten | Empty state tampil, bukan konten contoh | Belum dijalankan |

**Aturan status:** Disetujui, Usulan, Belum diputuskan, Perlu verifikasi, Ditolak, Tergantikan. Status tes: Belum dijalankan, Passed, Failed, Blocked. Status acceptance pemilik dicatat terpisah; test Passed bukan otomatis Accepted.
