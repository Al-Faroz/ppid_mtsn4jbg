# 10 — Data & Content Rules

**Versi:** 0.2.1-draft | **Status:** Baseline data V1 setelah keputusan pemilik 22-12-2026: Navigation target, Object lifecycle, saved preview, Trash, dan SEO.  
Dokumen ini bukan ERD atau schema fisik final.

## 1. Prinsip data
1. Setiap data memiliki tujuan, pemilik, scope akses, dan lifecycle.
2. Validasi otoritatif dilakukan di server.
3. Placement blok halaman berbeda dari instance Objek.
4. Instance reusable tidak diduplikasi diam-diam saat dipakai halaman lain.
5. Data eksternal dibedakan dari salinan/cache lokal.
6. Data kosong ditampilkan sebagai empty state, bukan data simulasi.
7. Penghapusan mempertimbangkan relasi, pemakaian, retensi, dan audit.

## 2. Entitas konseptual
| Entitas | Tujuan | Status |
|---|---|---|
| User/Account | Identitas pengelola | Diperlukan; mekanisme akun TBD |
| Role/Permission | Kewenangan tindakan | Diperlukan; model final TBD |
| Page | Metadata, slug, status, isi halaman | Baseline |
| Navigation Menu | Node navigasi tingkat atas; target none/Page/internal URL/external URL | Baseline disetujui |
| Navigation Submenu | Node anak; target Page/internal URL/external URL | Baseline disetujui |
| Page Block / Placement | Jenis blok, urutan, referensi/payload pada halaman | Baseline konseptual |
| Rich Text Content | Isi blok Teks Kaya | Baseline |
| Object Type Registry | Daftar 14 jenis Objek | Baseline |
| Object Instance | Konfigurasi Objek reusable | Baseline |
| Object Item / Dataset | Item/data terstruktur untuk jenis yang memerlukannya | Bergantung jenis |
| Media Asset | File/gambar/dokumen yang dikelola | Perlu detail |
| External Source | Referensi Drive, video, atau embed | Bergantung jenis |
| Audit Event | Jejak tindakan penting, termasuk Trash/restore/purge | Baseline keamanan; retensi detail TBD |

Nama tabel, kolom, tipe data, relasi fisik, dan teknologi database dirinci pada ERD; migration belum dibuat.

## 3. Page dan slug
- Setiap Page memiliki identifier stabil yang tidak bergantung pada judul.
- Slug menjadi bagian alamat publik dan unik dalam satu website (single-site).
- Slug dibuat otomatis dari judul saat Page dibuat, dapat diedit manual, dan perubahan judul selanjutnya tidak mengubah slug.
- Slug divalidasi dan dinormalisasi di server; karakter, panjang, reserved route, dan transliterasi TBD.
- Page dapat ada tanpa Menu/Submenu.
- Page non-publik tidak dapat diakses pengunjung umum; preview memerlukan hak.
- Status publikasi baseline adalah Draft dan Terbit.
- Perubahan ke status Terbit dilakukan langsung oleh Pengelola Konten yang berhak; tidak ada tahap persetujuan berjenjang.
- Preview hanya memakai Draft tersimpan. Perubahan lokal belum tersimpan harus disimpan atau dibatalkan sebelum preview.
- Page Draft/Terbit adalah status publikasi; Trash adalah lifecycle penghapusan terpisah.
- Page Terbit harus di-unpublish sebelum masuk Trash.

## 4. Navigation
- Menu/Submenu adalah struktur navigasi, bukan pemilik konten Page.
- Menu dan Submenu dapat memiliki target none (khusus Menu parent), Page, internal URL, atau external URL.
- Page target memakai relasi Page; internal URL berupa path relatif pada origin situs; external URL wajib HTTPS.
- Target Page harus tersedia/published untuk link publik.
- Urutan disimpan eksplisit dan divalidasi server-side.
- Pemindahan Submenu menjaga relasi parent-child dan urutan.
- Menonaktifkan node navigasi tidak menghapus Page atau Objek tujuan.
- Kedalaman baseline adalah Menu > Submenu; tautan eksternal dan internal URL termasuk baseline.

## 5. Page Block
- Isi Page terdiri dari blok Teks Kaya dan blok referensi Objek.
- Placement memiliki relasi Page, jenis blok, posisi/urutan, serta payload atau referensi tervalidasi.
- Urutan tersimpan menjadi sumber kebenaran saat editor dibuka ulang dan halaman dirender.
- Drag-and-drop hanya mengubah state editor sampai pengguna menyimpan.
- Backend memvalidasi Page, jenis blok, referensi Objek, scope, permission, dan urutan.
- Gagal simpan tidak boleh menghapus konten lama atau menghasilkan susunan parsial.
- Melepas placement Objek tidak otomatis menghapus instance reusable.
- Preview tidak memuat state lokal yang belum disimpan.
- Soft delete/restore melalui Trash disetujui; revision history dan autosave tidak termasuk baseline.

## 6. Object Instance dan reuse
- Registry membatasi katalog pada 14 jenis Objek yang disetujui.
- Instance memiliki identitas stabil, jenis, konfigurasi, status Draft/Aktif/Nonaktif, dan metadata.
- Hanya status Aktif yang dapat dipasang pada Page baru dan dirender publik.
- Satu instance dapat direferensikan oleh banyak Page Block.
- Perubahan instance reusable menampilkan halaman terdampak sebelum konfirmasi.
- Instance yang dibuat dari Object Manager tanpa konteks halaman tidak otomatis dipasang.
- Create-from-page dapat membuat instance dan placement dalam satu operasi konsisten.
- Menghapus placement hanya melepas relasi. Memindahkan Object ke Trash diblokir selama masih ada PageBlock placement, baik Page Draft maupun Terbit; restore memeriksa konflik. Permanent purge memerlukan permission dan konfirmasi.
- Deaktivasi Object Aktif diblokir bila masih dipakai Page Terbit; Page Draft yang masih memakai Object Nonaktif tidak dapat diterbitkan sampai Object diaktifkan kembali atau placement dilepas.
- Format konfigurasi (JSON/kolom/tabel khusus) belum diputuskan. Jangan membuat tabel per jenis secara otomatis.

## 7. Aturan minimum per jenis Objek
| Jenis | Data minimum konseptual | Validasi/aturan |
|---|---|---|
| CTA Button | Label, URL/tujuan, tampilan | Label wajib; skema dan host URL dibatasi |
| Datatable | Definisi kolom, baris/item, urutan | Struktur kolom dan tipe nilai konsisten |
| Grafik | Dataset, label/kategori, tipe visualisasi | Seri/nilai tervalidasi; tidak membuat angka rekaan |
| Statistik | Nama metrik, nilai, satuan/label, format | Nilai memiliki sumber/definisi |
| Kalender | Judul event, mulai/selesai, zona waktu | Rentang waktu valid; recurrence TBD |
| Album Foto Google Drive | Referensi folder, identitas file, metadata | Sumber diizinkan; akses API aman |
| Embed Internal | URL/path internal, opsi tampilan | Host/path allowlist; cegah open redirect |
| Embed HTML | HTML dan konfigurasi penyajian | Sanitasi allowlist; larang script/event handler berbahaya |
| FAQ / Tanya Jawab | Pertanyaan, jawaban, urutan | Isi tervalidasi dan disanitasi |
| Document Library | Judul, deskripsi, file/URL, tipe, ukuran | MIME, ukuran, URL, akses tervalidasi |
| Video / Video Gallery | Provider, video ID/URL, judul, urutan | Provider dan URL allowlist |
| Pengumuman | Judul, isi, tanggal, status | Tanggal/status valid; jadwal TBD |
| Testimoni / Ulasan | Isi, atribusi jika diizinkan, urutan/status | Izin identitas dan moderasi TBD |
| Card Collection | Judul, deskripsi, gambar opsional, tautan, urutan | URL/media tervalidasi; batas item TBD |

Field di atas panduan konseptual, bukan schema final.

## 8. Media dan file
- Validasi tipe konten aktual, ekstensi, ukuran, dan kebijakan penyimpanan.
- Nama file asli bukan satu-satunya nama penyimpanan; cegah path traversal dan benturan nama.
- File upload tidak boleh mengeksekusi script pada origin aplikasi.
- Akses file privat memerlukan permission; file publik mengikuti kebijakan publikasi.
- Penghapusan media masuk Trash, bukan hard delete langsung. Media yang masih direferensikan oleh Rich Text, Object Item, atau OG Image tidak dapat masuk Trash. Permanent purge hanya setelah seluruh referensi hilang.
- Batas ukuran, format, transformasi gambar, storage provider, dan retensi TBD.

## 9. HTML, URL, dan sumber eksternal
- Rich Text dan HTML Embed disanitasi berdasarkan allowlist elemen, atribut, dan protokol.
- URL divalidasi di server; skema aktif seperti javascript: ditolak.
- Embed Internal menggunakan allowlist host/path, bukan sekadar pemeriksaan string.
- Google Drive dan provider video menggunakan integrasi yang disetujui; token/credential tidak disimpan di field konten.
- Status sinkronisasi, waktu sinkronisasi, dan error dibedakan dari data sumber.
- Cache eksternal tidak boleh disebut data terkini tanpa aturan freshness/indikator.

## 10. Integritas, concurrency, audit
- Perubahan multi-entitas Page Block/Object/relasi disimpan atomik.
- Audit Event untuk mutasi sensitif ditulis dalam transaksi yang sama; cache invalidation job juga di-enqueue dalam transaksi, diproses setelah commit.
- Jika invalidasi cache gagal, cache scope terdampak dilewati sampai retry berhasil.
- Pengurutan deterministik dan tidak kehilangan item akibat konflik.
- Sistem mencegah overwrite diam-diam; strategi teknis TBD.
- Perubahan role, Trash/restore/purge, publikasi, perubahan instance reusable, dan integrasi diaudit. Audit Event tidak ikut dihapus saat permanent purge.
- Audit fields, retensi log, dan hak akses audit TBD.

## 11. Privasi dan retensi
- Kumpulkan data pribadi hanya yang diperlukan.
- Jangan menampilkan identitas testimoni tanpa dasar penggunaan yang disetujui.
- Klasifikasi, tujuan, dasar pemrosesan, akses, retensi, dan penghapusan ditetapkan sebelum produksi.
- Retensi backup dan penghapusan dari backup TBD.

## 12. Data contoh, migrasi, penghapusan
- Fixture hanya untuk pengujian dan harus terisolasi.
- Dilarang menampilkan konten dummy, statistik simulasi, atau dokumen fiktif sebagai konten produksi/bawaan.
- Jika belum ada data, tampilkan empty state jujur.
- Migrasi CMS lama tidak otomatis dilakukan; mapping dan rekonsiliasi perlu keputusan tersendiri.
- Delete biasa memindahkan Page, Navigation, Object, atau Media yang memenuhi syarat ke Trash.
- Restore memvalidasi ulang slug/code, parent, posisi, dan relasi; konflik tidak menimpa data aktif.
- Permanent purge adalah aksi terpisah, memerlukan permission/konfirmasi dan pemeriksaan relasi; audit historis dipertahankan.

## 13. Isu terbuka
Payload Editor.js dan mapping CKEditor 5; konfigurasi per jenis Objek; batas file/item/dataset; storage dan retensi media; klasifikasi data pribadi; retensi audit; concurrency; provider dan freshness integrasi; durasi retensi Trash; aturan purge otomatis (tidak aktif pada V1); kebijakan redirect saat slug diubah (tidak otomatis pada V1).

## 14. Sumber
Catatan_siANJING_ke-2.md §§2–5, 10–15; Master_Dokumen_Utama.md §§8, 10–13; Product Overview 01 dan Functional Requirements 02. Kode CMS lama hanya referensi historis.
