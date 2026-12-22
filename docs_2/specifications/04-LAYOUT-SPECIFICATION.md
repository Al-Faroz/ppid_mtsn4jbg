# 04 — Layout Specification

**Versi:** 0.3.0-draft | **Status:** Struktur layout V1 dirumuskan; identitas visual final menunggu persetujuan pemilik.

## 1. Kerangka aplikasi

CMS LT menggunakan dua pengalaman yang berbeda:
1. **Management application** untuk Administrator Sistem dan Pengelola Konten.
2. **Public website** untuk pengunjung.

Keduanya dapat berbagi backend dan domain, tetapi shell, route, navigasi, session, dan permission harus dipisahkan.

## 2. Management shell

### Desktop
- Sidebar kiri tetap untuk navigasi modul; dapat collapse.
- Topbar horizontal berisi identitas CMS, breadcrumb/judul konteks, dan menu akun.
- Main content memakai container fleksibel dengan lebar maksimum yang sesuai tugas.
- Halaman daftar memakai lebar penuh area konten.
- Editor memakai layout tiga area: header aksi, canvas tengah, inspector/toolbox kontekstual.
- Sidebar tidak menutupi area kerja saat viewport cukup lebar.

### Tablet
- Sidebar menjadi drawer atau rail ringkas.
- Daftar dan form tetap satu kolom utama.
- Editor menyembunyikan inspector menjadi drawer/tab; canvas menjadi prioritas.
- Tree Navigation tetap menampilkan indentasi dan kontrol aksi.

### Mobile
- Navigasi utama menjadi drawer.
- Topbar ringkas dengan judul dan tombol aksi utama.
- Form satu kolom.
- Aksi sekunder masuk menu overflow, bukan dihilangkan.
- Editor menyediakan mode fokus: canvas penuh, inspector sebagai panel terpisah.
- Drag-and-drop bukan satu-satunya cara reorder.

## 3. Inventaris layar dan layout

| ID | Layar | Layout | Pengguna | Konten/aksi utama |
|---|---|---|---|---|
| LYT-01 | Login | Auth centered | Semua pengelola | Form login, error, pemulihan akses jika diaktifkan |
| LYT-02 | Dashboard | App shell + summary | Semua sesuai permission | Pintasan dan ringkasan nyata |
| LYT-03 | Page Manager | App shell + toolbar + table/list | Admin, Pengelola | Search, filter, create, edit, publish, delete |
| LYT-04 | Page Create/Edit metadata | App shell + form sections | Admin, Pengelola | Judul, slug, metadata dasar, status |
| LYT-05 | Page Editor | Editor workspace | Admin, Pengelola | Toolbox, canvas, inspector, save, preview |
| LYT-06 | Navigation Manager | App shell + tree workspace | Admin, Pengelola | Menu/Submenu, tujuan, reorder, move |
| LYT-07 | Object Library | App shell + type catalog + list | Admin, Pengelola | Katalog 14 jenis dan instance |
| LYT-08 | Object Editor | Form/detail workspace | Admin, Pengelola | Form spesifik jenis, preview, penggunaan |
| LYT-09 | Media Library | App shell + grid/list | Admin, Pengelola | Browse, upload, filter, inspect, delete |
| LYT-10 | Account Management | App shell + table/form | Administrator | Akun, aktivasi/nonaktif, role |
| LYT-11 | Role & Permission | App shell + permission matrix | Administrator | Role dan izin |
| LYT-12 | Integration Settings | App shell + configuration sections | Administrator | Provider, koneksi, status, test |
| LYT-13 | Site Settings | App shell + form sections | Administrator | Pengaturan situs |
| LYT-14 | Audit Log | App shell + filterable table | Administrator | Peristiwa, aktor, waktu, target |
| LYT-15 | Public page | Public header/nav + content + footer | Publik | Halaman Terbit |
| LYT-16 | Public 404/403/500 | Public error layout | Publik | Pesan aman dan jalur kembali |
| LYT-17 | Trash | App shell + filterable table/list | Admin, Pengelola | Item terhapus, restore, purge sesuai permission |

## 4. Detail layout utama

### LYT-03 Page Manager
- Header: judul “Halaman”, tombol primer “Buat Halaman”.
- Filter status Draft/Terbit, pencarian judul/slug.
- Daftar: judul, slug, status, terakhir diubah, indikator menu.
- Aksi per baris: Edit, Preview Draft tersimpan, Terbitkan/Tarik dari publik, Pindahkan ke Trash. Restore tersedia pada Trash; permanent purge hanya Administrator Sistem.
- Bulk action tidak menjadi baseline sampai kebutuhan dan konfirmasi ditetapkan.

### LYT-05 Page Editor
- **Editor header:** kembali ke Page Manager, judul, indikator unsaved/saved, Preview, Simpan, Terbitkan/Tarik dari publik.
- **Toolbox:** tambah Teks Kaya dan pilih/buat Objek.
- **Canvas:** urutan blok; tiap blok memiliki handle, menu aksi, dan state terpilih.
- **Inspector:** konfigurasi blok terpilih; tertutup bila tidak relevan.
- **Responsive:** desktop tiga area; tablet inspector drawer; mobile canvas fokus dengan panel toolbox/inspector terpisah.
- Konfirmasi sebelum meninggalkan editor jika perubahan belum disimpan. Preview selalu membaca Draft tersimpan; perubahan lokal harus disimpan atau dibatalkan.

### LYT-06 Navigation Manager
- Header dengan tombol Simpan Perubahan.
- Tree area menampilkan Menu dan anak Submenu.
- Panel properti untuk label, status aktif, tipe tujuan (Page/internal URL/external URL/none untuk Menu parent), URL/halaman target, dan parent.
- Tombol Add Menu/Add Submenu; kontrol reorder non-drag.
- Perubahan belum tersimpan ditandai; validasi tree ditampilkan sebelum commit.

### LYT-07/08 Object Library dan Editor
- Katalog jenis sebagai filter/entry point.
- Daftar instance terpisah dari katalog jenis.
- Detail instance menampilkan konfigurasi, preview, status, dan daftar halaman pemakai.
- Form per jenis dibagi menjadi section: konten/data, tampilan, sumber/integrasi, status Draft/Aktif/Nonaktif.
- Perubahan reusable memperlihatkan peringatan dampak pada semua placement.

### LYT-09 Media Library
- Toolbar upload, pencarian, filter tipe.
- Grid untuk visual image; list/table untuk dokumen dan metadata.
- Drawer detail aset berisi metadata, preview, dan referensi penggunaan.
- Pindahkan ke Trash ditolak bila relasi masih aktif, kecuali relasi diselesaikan. Restore dan permanent purge tersedia dari Trash sesuai permission.

### LYT-04A SEO panel pada metadata Page
- SEO Title dan Meta Description tampil dengan nilai otomatis dan opsi override manual.
- Canonical URL dan robots ditampilkan read-only sebagai metadata otomatis.
- OG Image dipilih manual dari Media Library; OG Title/Description dan X Card mengikuti SEO metadata.

### LYT-17 Trash
- Filter berdasarkan tipe entitas dan tanggal/penghapus.
- Setiap baris menunjukkan alasan restore/purge diblokir bila ada relasi.
- Restore dan permanent purge adalah aksi terpisah; purge hanya Administrator Sistem dan memerlukan konfirmasi.

## 5. Public layout

- Header: logo/identitas situs dan navigasi aktif.
- Main: judul halaman, konten blok berurutan, objek sesuai renderer.
- Footer: informasi situs dan tautan yang benar-benar dikonfigurasi.
- Layout konten mendukung lebar penuh untuk objek tertentu dan lebar baca untuk teks.
- Tidak ada elemen placeholder atau statistik fiktif jika data belum tersedia.
- Preview menggunakan layout publik yang sama, dengan penanda “Pratinjau — belum dipublikasikan” hanya untuk pengguna berhak.

## 6. Pola overlay

| Pola | Penggunaan |
|---|---|
| Modal | Konfirmasi delete, publish/unpublish, dampak update reusable |
| Drawer | Inspector, detail media, navigasi mobile |
| Popover | Aksi ringan atau bantuan singkat |
| Toast | Hasil sukses/gagal non-kritis |
| Inline alert | Error validasi, konflik, status integrasi |
| Full page | Form panjang, editor, halaman pengaturan |

## 7. Aturan scroll dan lebar

- Shell menghindari nested scrolling; hanya panel yang memang membutuhkan scroll internal yang boleh memilikinya.
- Page list dan settings memakai vertical page scroll.
- Editor canvas dapat scroll independen hanya bila menjaga toolbar tetap tersedia dan tidak mengunci keyboard.
- Tabel lebar menggunakan responsive card/list atau horizontal scroll terkontrol.
- Dialog tidak boleh lebih tinggi dari viewport; konten dialog dapat scroll.

## 8. Template spesifikasi layar

Setiap layar implementasi harus melengkapi tujuan, role, route, entry/exit, komponen, aksi, state, permission, breakpoint behavior, keyboard, dan acceptance ID. Inventaris di atas adalah cakupan desain V1; detail field spesifik tiap jenis Objek dirujuk ke FR dan Data & Content Rules.
