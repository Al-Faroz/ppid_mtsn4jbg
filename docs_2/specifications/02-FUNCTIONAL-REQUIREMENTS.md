# 02 — Functional Requirements

**Versi:** 0.2.0-draft | **Status:** Baseline Tahap 2; menunggu persetujuan pemilik.

## 1. Konvensi
MUST = kebutuhan baseline dari keputusan/tujuan tercatat; SHOULD = kebutuhan pendukung yang perlu ditinjau; TBD = belum diputuskan. Prioritas P0 = inti, P1 = penting, P2 = lanjutan. Seluruh requirement berstatus Draft sampai disetujui. Persetujuan arah fitur tidak otomatis menyetujui seluruh rincian requirement.

## 2. Akses pengelola
| ID | Requirement | Prioritas |
|---|---|---:|
| FR-001 | Sistem menyediakan area pengelola terpisah dari halaman publik dan membatasi akses kepada pengguna terautentikasi serta berhak. | P0 |
| FR-002 | Backend memeriksa permission pada setiap operasi terlindungi; menyembunyikan kontrol UI tidak cukup. | P0 |
| FR-003 | Sistem menyediakan pengelolaan akun dan role/permission oleh aktor berwenang. Aktivasi, pemulihan, dan kebijakan sesi TBD. | P1 |
| FR-004 | Akses langsung ke URL/request ditolak saat pengguna tidak berhak, termasuk manipulasi identifier resource. | P0 |
| FR-005 | Sistem memberi umpan balik berhasil/gagal tanpa membocorkan secret atau detail internal. | P0 |

## 3. Navigation Manager
| ID | Requirement | Prioritas |
|---|---|---:|
| FR-010 | Navigation Manager menampilkan Menu dan Submenu dalam satu tampilan tree. | P0 |
| FR-011 | Pengelola berhak dapat CRUD, mengaktifkan, dan menonaktifkan Menu. | P0 |
| FR-012 | Pengelola berhak dapat CRUD, mengaktifkan, dan menonaktifkan Submenu. | P0 |
| FR-013 | Menu dan Submenu dapat diurutkan dengan drag-and-drop. | P0 |
| FR-014 | Submenu dapat dipindahkan ke Menu induk lain dengan drag-and-drop. | P0 |
| FR-015 | Operasi reorder/move memiliki alternatif non-drag-and-drop, misalnya aksi naik/turun dan pemilih parent. | P0 |
| FR-016 | Menu dan Submenu dapat memiliki target Page, internal URL, atau external URL; hanya Menu parent yang boleh tanpa target. Page target dipilih dari Page Manager, internal URL berupa path relatif origin situs, dan external URL wajib HTTPS. | P0 |
| FR-017 | Pengelola dapat memulai pembuatan halaman dari konteks Navigation Manager bila tujuan belum tersedia. | P1 |
| FR-018 | Struktur navigasi dapat ditinjau sebelum disimpan. | P0 |
| FR-019 | Backend memvalidasi parent-child, tujuan halaman, urutan, dan permission sebelum menyimpan. | P0 |

## 4. Page Manager
| ID | Requirement | Prioritas |
|---|---|---:|
| FR-020 | Page Manager terpisah dari Navigation Manager. | P0 |
| FR-021 | Daftar halaman menampilkan minimal judul, slug, status publikasi, dan indikator penggunaan di navigasi. | P0 |
| FR-022 | Pengelola berhak dapat membuat halaman dan mengubah metadata. | P0 |
| FR-023 | Page Manager menyediakan akses ke Page Editor. | P0 |
| FR-024 | Preview Page hanya merender Draft yang sudah tersimpan; jika ada perubahan lokal belum tersimpan, sistem meminta pengguna menyimpan atau membatalkan preview. | P0 |
| FR-025 | Halaman dapat dikelola meskipun tidak ditempatkan pada Menu/Submenu. | P0 |
| FR-026 | Slug dibuat otomatis dari judul saat Page dibuat, dapat diedit manual, dan format/keunikan divalidasi server-side. Perubahan judul berikutnya tidak mengubah slug yang sudah ada. | P0 |
| FR-027 | Halaman Draft/Trash tidak dapat dibaca pengunjung umum; preview memerlukan izin dan hanya menampilkan Draft tersimpan. | P0 |

## 5. Page Editor dan blok
| ID | Requirement | Prioritas |
|---|---|---:|
| FR-030 | Page Editor menggunakan Editor.js sebagai arah builder berbasis blok yang disetujui. | P0 |
| FR-031 | Halaman mendukung blok Teks Kaya dan blok referensi Objek. | P0 |
| FR-032 | Isi blok Teks Kaya disunting menggunakan CKEditor 5. | P0 |
| FR-033 | Pengelola dapat menambahkan blok dari panel/toolbox ke area kerja. | P0 |
| FR-034 | Blok dapat diurutkan dengan drag-and-drop dan kontrol alternatif. | P0 |
| FR-035 | Pengelola dapat memilih, mengedit, menonaktifkan, dan melepas/menghapus blok sesuai jenisnya. | P0 |
| FR-036 | Editor memuat ulang isi, referensi Objek, dan urutan blok tersimpan secara konsisten. | P0 |
| FR-037 | Backend memvalidasi payload, jenis blok, referensi Objek, scope, urutan, dan permission. | P0 |
| FR-038 | Kegagalan simpan tidak menghilangkan konten lama atau meninggalkan perubahan parsial. | P0 |
| FR-039 | Editor menampilkan perubahan belum tersimpan dan memperingatkan saat pengguna meninggalkan editor. | P1 |

## 6. Object Library / Object Manager
| ID | Requirement | Prioritas |
|---|---|---:|
| FR-040 | Object Library menyediakan katalog 14 jenis Objek yang disetujui. | P0 |
| FR-041 | Object Manager mendukung pembuatan, pembacaan, perubahan konfigurasi, preview, dan lifecycle Draft → Aktif → Nonaktif. | P0 |
| FR-042 | Instance Objek reusable dapat dipakai pada lebih dari satu halaman. | P0 |
| FR-043 | Sebelum perubahan instance reusable disimpan, sistem memperlihatkan halaman yang menggunakannya dan dampak perubahan. | P0 |
| FR-044 | Page Editor hanya menyediakan pemilih Object Instance berstatus Aktif; Object Draft/Nonaktif tidak dapat dipasang pada Page baru. | P0 |
| FR-045 | Page Editor dapat membuat instance dari konteks halaman dan memasang referensinya secara konsisten dalam satu operasi. | P1 |
| FR-046 | Instance yang dibuat dari Object Manager tanpa konteks halaman tidak otomatis dipasang ke halaman. | P0 |
| FR-047 | Menghapus blok Objek dari halaman hanya melepas placement, bukan menghapus instance Library. | P0 |
| FR-048 | Pengelolaan item/data/sumber mengikuti karakteristik tiap jenis, bukan satu form generik. | P0 |
| FR-049 | Sistem menyediakan preview Objek sebelum dipakai di halaman. | P1 |

## 7. Kebutuhan minimum per jenis Objek
| ID | Jenis | Perilaku minimum | Prioritas |
|---|---|---|---:|
| FR-050 | CTA Button | Kelola label, tujuan/tautan, tampilan; validasi URL. | P0 |
| FR-051 | Datatable | Kelola kolom dan item/baris; validasi struktur dan tipe nilai. | P0 |
| FR-052 | Grafik | Kelola dataset terstruktur dan opsi visualisasi. | P0 |
| FR-053 | Statistik | Kelola metrik/nilai dan format; nilai memiliki sumber/definisi. | P0 |
| FR-054 | Kalender | Kelola event dan tanggal/waktu; validasi rentang. | P0 |
| FR-055 | Album Foto Google Drive | Kelola referensi folder diizinkan, status integrasi/sinkronisasi, dan galeri. | P1 |
| FR-056 | Embed Internal | Kelola URL internal tervalidasi dan tampilkan secara aman. | P1 |
| FR-057 | Embed HTML | Kelola HTML dengan sanitasi dan mekanisme penyajian aman. | P1 |
| FR-058 | FAQ / Tanya Jawab | Kelola pertanyaan/jawaban dan urutannya. | P1 |
| FR-059 | Document Library | Kelola metadata dan file/tautan; validasi tipe, ukuran, dan akses. | P1 |
| FR-060 | Video / Video Gallery | Kelola referensi video/provider yang diizinkan dan susunan galeri. | P1 |
| FR-061 | Pengumuman | Kelola isi, metadata, status; lifecycle rinci TBD. | P1 |
| FR-062 | Testimoni / Ulasan | Kelola item dan penyajian; moderasi/izin identitas TBD. | P1 |
| FR-063 | Card Collection | Kelola kartu, konten, tautan, media opsional, dan urutan. | P1 |

## 8. Preview dan publikasi
| ID | Requirement | Prioritas |
|---|---|---:|
| FR-070 | Sistem merender halaman publik dari metadata, blok, dan urutan tersimpan sesuai status publikasi. | P0 |
| FR-071 | Renderer mendukung blok Teks Kaya dan 14 jenis Objek sesuai status implementasinya. | P0 |
| FR-072 | Preview tidak membuka konten non-publik kepada pengunjung umum. | P0 |
| FR-073 | Navigasi publik hanya menampilkan Menu/Submenu aktif dengan tujuan valid. | P0 |
| FR-074 | Jika data belum tersedia, sistem menampilkan empty state jujur; konten simulasi tidak tampil sebagai data produksi. | P0 |
| FR-075 | Kegagalan integrasi/sinkronisasi dicatat dan statusnya dapat dipahami pengelola. | P1 |
| FR-076 | Pengelola Konten berizin dapat menerbitkan Page Draft secara langsung setelah validasi; tidak ada approval berjenjang. | P0 |
| FR-077 | Pengelola Konten berizin dapat menarik Page Terbit kembali menjadi Draft secara langsung; tidak ada approval berjenjang. | P0 |

## 9. Kebutuhan nonfungsional awal
| ID | Area | Requirement | Status |
|---|---|---|---|
| NFR-001 | Keamanan | Validasi dan otorisasi server-side untuk operasi terlindungi. | Draft |
| NFR-002 | Konten | Sanitasi HTML; allowlist URL/embed; validasi upload. | Draft |
| NFR-003 | Integritas | Operasi multi-entitas atomik atau memiliki pemulihan konsisten. | Draft |
| NFR-004 | Aksesibilitas | Drag-and-drop memiliki alternatif tombol/keyboard. | Draft |
| NFR-005 | Usability | Status simpan, preview, error, dan perubahan belum tersimpan terlihat. | Draft |
| NFR-006 | Privasi | Minimisasi data pribadi; akses dan retensi sesuai tujuan. | Draft |
| NFR-007 | Pemeliharaan | Jenis Objek baru tidak membuat placement/penyimpanan paralel tanpa alasan. | Draft |
| NFR-008 | Kompatibilitas | Runtime baseline PHP 8.2; browser dan viewport mengikuti matriks pada Responsive Specification dan Test Strategy. Kompatibilitas database target diverifikasi sebelum deployment. | Baseline rancangan; uji implementasi belum dilakukan |
| NFR-009 | Performa | Target respons dan volume data ditetapkan setelah profil penggunaan tersedia. | TBD |
| NFR-010 | Operasional | SLA, backup, RPO/RTO, restore ditetapkan pada tahap operasional. | TBD |
| NFR-011 | Audit Integrity | Audit Event untuk mutasi sensitif ditulis dalam transaksi yang sama; kegagalan audit membatalkan mutasi. | Draft |
| NFR-012 | Cache Consistency | Cache invalidation job dibuat dalam transaksi mutasi dan diproses setelah commit; kegagalan membuat cache scope terdampak dilewati sampai retry. | Draft |
| NFR-013 | Build Reproducibility | Dependency dan frontend build dapat direproduksi dari lockfile dan versi toolchain yang dipin. | Draft |


## 10. SEO V1
| ID | Requirement | Prioritas |
|---|---|---:|
| FR-080 | SEO Title otomatis mengikuti judul Page; pengelola dapat mengisi override manual. | P1 |
| FR-081 | Meta Description otomatis memakai Summary; bila kosong, sistem mengambil teks awal konten yang sudah dibersihkan dari HTML. Override manual tersedia. | P1 |
| FR-082 | Slug dibuat otomatis dari judul saat Page dibuat, dapat diedit, dan tidak berubah otomatis saat judul Page diubah. | P0 |
| FR-083 | Canonical URL dihitung otomatis dari base URL situs dan slug; tidak ada field override canonical pada V1. | P1 |
| FR-084 | Open Graph Title/Description mengikuti SEO Title/Description; Twitter/X Card menggunakan metadata Open Graph. | P1 |
| FR-085 | Open Graph Image dipilih manual dari Media Library; tidak ada pemilihan gambar otomatis. | P1 |
| FR-086 | Page Terbit default menghasilkan robots index,follow; Draft, Trash, dan preview menghasilkan noindex. Preview juga no-store. | P0 |

## 11. Trash dan pemulihan
| ID | Requirement | Prioritas |
|---|---|---:|
| FR-090 | Delete Page, Navigation node, Object Instance, dan Media Asset yang memenuhi syarat memindahkan item ke Trash, bukan langsung menghapus fisik. | P0 |
| FR-091 | Pengguna berizin dapat melihat daftar Trash dan memulihkan item selama belum permanent purge. | P0 |
| FR-092 | Restore memvalidasi ulang slug/code, parent, posisi, target, dan relasi; konflik tidak menimpa data aktif. | P0 |
| FR-093 | Permanent purge memerlukan permission khusus, konfirmasi, pemeriksaan relasi, dan Audit Event; Audit Event historis tidak ikut dihapus. | P0 |
| FR-094 | Item yang masih direferensikan tidak dapat dipindah ke Trash/purge sebelum relasi diselesaikan; Menu beserta Submenu dipindahkan secara atomik. | P0 |
| FR-095 | Page berstatus Terbit harus di-unpublish menjadi Draft sebelum dipindahkan ke Trash. | P0 |

## 12. Keputusan pemilik tambahan
- Menu dan Submenu mendukung Page, internal URL, dan external URL.
- Object lifecycle Draft → Aktif → Nonaktif.
- Preview Page hanya dari Draft tersimpan.
- SEO V1 otomatis dengan override SEO Title/Description dan gambar OG manual.
- Delete menggunakan Trash, restore, lalu permanent purge.

## 13. Keputusan Tahap 2 yang telah disetujui
- Cakupan CMS LT: satu website (single-site).
- Role internal: Administrator Sistem dan Pengelola Konten; Pengunjung Publik adalah aktor tanpa akun pengelola.
- Pengelola Konten dapat menerbitkan dan menghapus konten secara langsung, sesuai permission backend.
- Workflow publikasi sederhana: Draft dan Terbit; tidak ada approval berjenjang pada baseline ini.

## 14. Belum ditetapkan
Jadwal publikasi; revision/rollback; Redirect manual/management, SEO analytics; impor/ekspor; notifikasi; dashboard/analitik; API/headless; granularitas akses per unit/halaman; kuota file/item; target performa numerik.

## 15. Sumber
Catatan_siANJING_ke-2.md §§2, 10–15; Master_Dokumen_Utama.md §§4–13; Product Overview 01. Kode PPID lama hanya referensi historis, bukan requirement otomatis.

## 16. Riwayat
| Versi | Tanggal | Status |
|---|---|---|
| 0.3.0-draft | 22-12-2026 | Keputusan tambahan Menu/Submenu, lifecycle Object, saved preview, Trash, dan SEO V1 direkonsiliasi |
