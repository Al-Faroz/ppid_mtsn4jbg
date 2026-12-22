# 12 — Acceptance Criteria

**Versi:** 0.2.1-draft | **Status:** Kriteria diselaraskan dengan keputusan pemilik Tahap 2; pengujian menunggu implementasi.  
Kriteria ini untuk diuji saat implementasi. Bukan klaim fitur tersedia atau sudah lulus.

## 1. Status
- Not Ready: requirement/prasyarat belum siap.
- Ready for Test: implementasi dan data uji siap.
- Passed: lulus dengan bukti.
- Failed: tidak memenuhi hasil yang diharapkan.
- Blocked: terhalang dependency/prasyarat.
- Accepted with Exception: diterima dengan pengecualian, dampak, mitigasi, dan persetujuan tertulis.

Test pass tidak otomatis berarti acceptance pemilik. Catat requirement ID, role, data/prasyarat, hasil aktual, bukti, tanggal, versi build, dan status.

## 2. Area pengelola dan akses
**AC-001 — Akses area pengelola (FR-001, FR-002)**  
Given pengguna belum login, when membuka route pengelola, then akses ditolak dan konten pengelola tidak bocor.

**AC-002 — Penolakan permission (FR-002, FR-004)**  
Given pengguna login tanpa permission, when memanggil aksi melalui UI atau request langsung, then server menolak dan data tidak berubah.

**AC-003 — Batas administrasi (FR-003)**  
Given akun Pengelola Konten, when mencoba mengubah akun, role, atau konfigurasi sistem, then operasi ditolak.

**AC-004 — Dua role internal (FR-003)**  
Given pengguna CMS memiliki role Administrator Sistem atau Pengelola Konten, when mengakses area pengelola sesuai kewenangannya, then akses diberikan; Pengunjung Publik tidak memperoleh akses pengelola.

## 3. Navigation Manager
**AC-010 — Tree Menu/Submenu (FR-010)**  
Given terdapat Menu dan Submenu, when Navigation Manager dibuka, then relasi parent-child terlihat pada satu tampilan tree.

**AC-011 — CRUD node (FR-011, FR-012)**  
Given pengelola memiliki izin, when membuat/mengubah/mengaktifkan/menonaktifkan/menghapus node, then perubahan tersimpan dan relasi tetap valid.

**AC-012 — Reorder drag-and-drop (FR-013)**  
Given terdapat beberapa node, when pengelola mengubah urutan dan menyimpan, then urutan baru bertahan setelah reload.

**AC-013 — Reorder alternatif (FR-015)**  
Given drag-and-drop tidak digunakan, when pengelola memakai keyboard/tombol naik-turun atau pemilih parent, then hasil urutan/parent sama dan tersimpan.

**AC-014 — Pindah Submenu (FR-014, FR-019)**  
Given Submenu berada di Menu A, when dipindah ke Menu B, then parent dan urutan baru tersimpan tanpa duplikasi/orphan.

**AC-015 — Tujuan halaman (FR-016, FR-019)**  
Given pengelola memilih halaman tujuan, when menyimpan navigasi, then relasi valid; target tidak valid ditolak.

**AC-016 — Review sebelum simpan (FR-018)**  
Given tree telah diubah, when pengelola meninjau, then hasil perubahan terlihat dan belum permanen sebelum konfirmasi.

## 4. Page Manager
**AC-020 — Daftar halaman (FR-020, FR-021)**  
Given beberapa halaman tersedia, when Page Manager dibuka, then judul, slug, status publikasi, dan indikator penggunaan navigasi tampil.

**AC-021 — Halaman tanpa navigasi (FR-025)**  
Given halaman dibuat tanpa Menu/Submenu, when disimpan, then halaman tetap ada di Page Manager dan tidak otomatis muncul pada navigasi.

**AC-022 — Metadata dan slug (FR-022, FR-026)**  
Given metadata/slug dimasukkan, when disimpan, then format dan keunikan divalidasi server-side; konflik tidak menimpa halaman lain.

**AC-023 — Halaman non-publik (FR-027)**  
Given halaman non-publik, when pengunjung umum membuka URL, then konten tidak ditampilkan; pengguna berhak dapat preview sesuai izin.

**AC-024 — Publikasi langsung dan penghapusan oleh Pengelola Konten (FR-022, FR-027)**  
Given Pengelola Konten memiliki izin dan halaman berstatus Draft, when memilih Terbit, then halaman dipublikasikan tanpa approval berjenjang. Given halaman atau konten akan dihapus, when Pengelola Konten mengonfirmasi tindakan, then sistem memeriksa relasi/pemakaian, menjalankan penghapusan yang diizinkan, dan mencatat tindakan; data yang masih direferensikan tidak dihapus diam-diam.

## 5. Page Editor
**AC-030 — Muat susunan tersimpan (FR-030, FR-031, FR-036)**  
Given halaman memiliki blok Teks Kaya dan Objek, when editor dibuka, then isi, referensi, dan urutan dimuat konsisten.

**AC-031 — Edit Teks Kaya (FR-032)**  
Given blok Teks Kaya dibuka, when isi diedit dengan CKEditor 5 dan disimpan, then format yang diizinkan tersimpan dan dirender konsisten setelah dibuka ulang.

**AC-032 — Tambah dan urutkan blok (FR-033, FR-034)**  
Given halaman sedang diedit, when blok ditambah dan dipindah, then susunan tersimpan dan tetap sama setelah reload.

**AC-033 — Alternatif drag-and-drop (FR-034)**  
Given drag-and-drop tidak digunakan, when kontrol keyboard/tombol dipakai, then blok tetap dapat ditambah/diurutkan.

**AC-034 — Gagal simpan (FR-037, FR-038)**  
Given payload tidak valid atau penyimpanan gagal, when pengguna menyimpan, then server menolak secara aman, konten lama tetap utuh, dan error ditampilkan.

## 6. Object Library / Object Manager
**AC-040 — Katalog 14 jenis (FR-040)**  
Given Object Library dibuka, when katalog dimuat, then 14 jenis Objek yang disetujui ditampilkan dengan nama benar.

**AC-041 — Instance reusable (FR-042, FR-044)**  
Given satu instance dipasang pada dua halaman, when kedua halaman disimpan, then keduanya merujuk instance yang sama, bukan duplikasi tak sengaja.

**AC-042 — Dampak perubahan instance (FR-043)**  
Given instance digunakan beberapa halaman, when pengelola akan mengubahnya, then daftar halaman terdampak tampil sebelum konfirmasi simpan.

**AC-043 — Create-from-page (FR-045)**  
Given instance baru dibuat dari Page Editor, when disimpan, then instance dan placement terhubung konsisten; kegagalan tidak meninggalkan data parsial.

**AC-044 — Lepas placement (FR-047)**  
Given instance dipakai beberapa halaman, when blok dihapus dari satu halaman, then hanya placement halaman itu yang dilepas; instance dan halaman lain tetap utuh.

**AC-045 — Buat dari Library (FR-046)**  
Given instance dibuat dari Object Manager tanpa konteks halaman, when disimpan, then instance tersedia di Library dan tidak otomatis dipasang.

**AC-046 — Preview Objek (FR-049)**  
Given konfigurasi Objek diisi, when preview diminta, then hasil sesuai konfigurasi dan tidak memublikasikan konten otomatis.

## 7. Jenis Objek dan halaman publik
**AC-050 — Validasi per jenis (FR-050–FR-063)**  
Given setiap jenis Objek diuji dengan data valid dan tidak valid, when disimpan, then aturan spesifik jenis diterapkan dan data invalid ditolak dengan pesan yang dapat ditindaklanjuti.

**AC-051 — Integrasi eksternal (FR-055–FR-057, FR-060)**  
Given URL/folder/provider eksternal diberikan, when sistem memvalidasi dan memuatnya, then hanya sumber diizinkan diproses; kegagalan tidak membocorkan credential.

**AC-052 — Sanitasi konten (FR-032, FR-057, NFR-002)**  
Given Rich Text/HTML berisi markup terlarang, when disimpan/dirender, then markup berbahaya dihapus/ditolak dan konten aman tetap tersedia.

**AC-053 — Render halaman publik (FR-070–FR-073)**  
Given halaman published memiliki blok dan navigasi valid, when pengunjung membukanya, then halaman, urutan blok, Objek, dan navigasi sesuai data tersimpan.

**AC-054 — Empty state tanpa data rekaan (FR-074)**  
Given Objek belum memiliki item/data, when preview/halaman publik ditampilkan, then empty state jujur tampil; tidak ada data simulasi seolah nyata.

## 8. Acceptance nonfungsional minimum
| ID | Area | Kriteria |
|---|---|---|
| AC-NFR-001 | Otorisasi | Uji positif/negatif membuktikan endpoint sensitif memeriksa permission server-side. |
| AC-NFR-002 | Integritas | Uji transaksi membuktikan operasi multi-entitas tidak meninggalkan data parsial. |
| AC-NFR-003 | Aksesibilitas | Operasi drag-and-drop utama memiliki alternatif keyboard/tombol. |
| AC-NFR-004 | Keamanan konten | Uji HTML/URL/file berbahaya membuktikan sanitasi dan validasi. |
| AC-NFR-005 | Responsivitas | Layar diuji pada viewport 360, 390, 768, 1024, 1366, dan 1920 px sebagaimana matriks baseline Test Strategy; tidak ada overflow yang menghalangi tugas utama. Matriks adalah baseline uji, bukan klaim dukungan semua perangkat. |
| AC-NFR-006 | Performa | Dataset dan target respons ditentukan sebelum performance test; saat ini TBD. |
| AC-NFR-007 | Pemulihan | Backup/restore diuji setelah RPO/RTO ditetapkan. |

## 9. Keputusan pemilik yang menjadi dasar acceptance
- Satu website (single-site).
- Dua role internal: Administrator Sistem dan Pengelola Konten.
- Pengelola Konten dapat menerbitkan dan menghapus secara langsung, dengan validasi dan kontrol keamanan.
- Workflow publikasi Draft dan Terbit tanpa approval berjenjang.

## 10. Gerbang penerimaan Tahap 2
1. Product Overview menjelaskan tujuan, aktor, kapabilitas, scope, dan di luar scope.
2. Functional Requirements memiliki ID, prioritas, perilaku, sumber, dan status.
3. Data & Content Rules menjelaskan entitas konseptual, reuse, validasi, integritas, privasi, dan konten.
4. Role & Permission Matrix menyatakan keputusan role dan hak yang disetujui serta detail teknis yang masih terbuka.
5. Acceptance Criteria dapat ditautkan ke FR dan dapat diuji.
6. Tidak ada usulan yang disamarkan sebagai keputusan pengguna.

## 11. Status pengujian
Semua skenario saat ini **Not Ready** karena belum ada implementasi CMS LT dan data uji. Dokumen acceptance bukan bukti aplikasi telah dibangun atau diuji.
