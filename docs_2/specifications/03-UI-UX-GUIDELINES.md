# 03 — UI/UX Guidelines

**Versi:** 0.3.0-draft | **Tahap:** 4 — Perancangan UI/UX dan alur kerja  
**Status:** Pedoman interaksi lengkap untuk baseline V1; keputusan visual yang memerlukan identitas brand tetap berstatus usulan.  
**Batas:** CMS LT single-site; bukan turunan antarmuka CMS PPID.

## 1. Tujuan dan prinsip

Antarmuka CMS LT harus membuat pengelola dapat menemukan fungsi, mengubah konten, memahami dampak, menyimpan, preview, dan menerbitkan tanpa kehilangan data.

1. **Task-first:** layar disusun berdasarkan pekerjaan, bukan sekadar daftar tabel.
2. **Pisahkan domain:** Page Manager, Navigation Manager, dan Object Manager adalah area terpisah dengan hubungan yang jelas.
3. **Progressive disclosure:** opsi lanjutan ditampilkan saat relevan; jangan memenuhi layar dengan seluruh konfigurasi sekaligus.
4. **Safe by default:** operasi destruktif dikonfirmasi; penggunaan ulang Objek menampilkan dampak halaman.
5. **Visible system status:** status Draft/Terbit, perubahan belum tersimpan, loading, error, dan hasil aksi selalu jelas.
6. **No silent data loss:** validasi gagal, konflik, atau request gagal tidak menghapus input pengguna.
7. **Honest content:** data kosong ditampilkan sebagai empty state; tidak ada angka, dokumen, atau konten simulasi sebagai data produksi.
8. **Accessible interaction:** semua fungsi drag-and-drop memiliki alternatif tombol dan keyboard.
9. **Responsive by task:** tugas inti tetap dapat dilakukan pada layar kecil; kompleksitas editor boleh memakai layout adaptif.
10. **Server authority:** UI membantu, tetapi validasi dan permission selalu ditegakkan server.

## 2. Aktor dan kebutuhan antarmuka

| Aktor | Kebutuhan utama | Area |
|---|---|---|
| Administrator Sistem | Mengelola akun, role, konfigurasi, integrasi, audit | Admin & Settings |
| Pengelola Konten | Mengelola Page, Navigation, Object, media, preview, publikasi | Content Workspace |
| Pengunjung publik | Menemukan dan membaca konten Terbit | Public Website |

Tidak ada role editorial berjenjang. Pengelola Konten dapat publish/unpublish dan delete sesuai permission.

## 3. Shell aplikasi pengelola

- **Topbar:** identitas CMS, judul konteks, indikator status koneksi bila relevan, menu akun.
- **Sidebar utama:** Dashboard, Pages, Navigation, Objects, Media, Settings (Settings hanya tampil bagi Administrator Sistem).
- **Breadcrumb:** lokasi hierarkis untuk area bertingkat; tidak menggantikan judul halaman.
- **Main content:** judul, deskripsi singkat bila perlu, aksi primer, filter, dan isi.
- **Context panel:** detail/inspector untuk editor atau konfigurasi kompleks; dapat ditutup.
- **Feedback layer:** inline validation, toast untuk hasil singkat, dialog untuk konfirmasi penting.
- Sidebar tidak menjadi sumber permission. URL langsung tetap diperiksa backend.

## 4. Navigasi dan pola aksi

- Satu aksi primer per layar, misalnya **Buat Halaman**, **Simpan Navigasi**, atau **Simpan Objek**.
- Aksi sekunder diletakkan dekat konteks; aksi destruktif dipisahkan secara visual dari aksi aman.
- Gunakan kata kerja yang eksplisit: Simpan, Preview, Terbitkan, Tarik dari publik, Lepas dari halaman, Hapus.
- Jangan menggunakan ikon saja untuk aksi yang berisiko atau tidak umum.
- Navigasi aktif, tab aktif, filter aktif, dan jumlah hasil harus terbaca.
- Setelah aksi sukses, pertahankan konteks daftar/halaman dan tampilkan hasil yang relevan.

## 5. Pola per modul

### 5.1 Dashboard
Menampilkan pintasan tugas dan ringkasan operasional yang berasal dari data nyata. Jika belum ada data, tampilkan empty state dan tautan tindakan; jangan membuat statistik contoh.

### 5.2 Page Manager
- Tabel/list: judul, slug, Draft/Terbit, terakhir diubah, indikator penempatan Navigation.
- Aksi: buat, edit, preview Draft tersimpan, publish/unpublish langsung, move to Trash, restore; permanent purge hanya Administrator Sistem.
- Search dan filter status; sorting/pagination bila volume memerlukan.
- Page tanpa Navigation tetap terlihat dan dapat dikelola.

### 5.3 Page Editor
- Header editor: judul halaman, status simpan, status Draft/Terbit, Preview, Simpan, dan aksi publikasi sesuai permission.
- Canvas utama berisi urutan blok.
- Toolbox menambahkan blok Teks Kaya atau referensi Objek.
- Inspector mengedit pengaturan blok terpilih.
- CKEditor 5 berada di dalam blok Teks Kaya; jangan tampilkan dua editor bersamaan untuk satu konten.
- Editor.js mengelola lifecycle/urutan blok. SortableJS tidak mengendalikan canvas Editor.js.
- Perubahan lokal ditandai belum tersimpan. Preview hanya membaca Draft tersimpan; jika ada perubahan lokal, pengguna diminta Simpan atau Batal. Navigasi keluar memunculkan peringatan jika ada perubahan.
- Save gagal mempertahankan state editor dan memberi cara mencoba lagi.

### 5.4 Navigation Manager
- Tree Menu/Submenu dengan status aktif, tipe tujuan (Page/internal URL/external URL/none untuk Menu parent), dan urutan.
- Drag handle jelas; tombol naik/turun dan pemilih parent tersedia.
- Perubahan tree dapat ditinjau sebelum simpan.
- Move/reorder yang gagal mengembalikan tampilan ke urutan server terakhir atau menyediakan retry tanpa kehilangan perubahan lokal.

### 5.5 Object Library / Manager
- Katalog 14 jenis Objek dengan nama dan deskripsi, bukan kartu dummy.
- Daftar instance menampilkan jenis, nama, status Draft/Aktif/Nonaktif, dan jumlah/daftar penggunaan bila tersedia.
- Form mengikuti jenis Objek; jangan memaksakan satu form generik.
- Preview menggunakan data instance aktual.
- Sebelum mengubah instance reusable, tampilkan halaman terdampak dan jelaskan bahwa perubahan memengaruhi semua placement.
- Penghapusan instance yang masih dipakai ditolak atau memerlukan pelepasan relasi terlebih dahulu; jangan cascade delete diam-diam.

### 5.6 Media Library
- Daftar/grid aset dengan preview, nama, tipe, ukuran, tanggal, dan status akses.
- Filter tipe dan pencarian; upload menampilkan progress dan error per file.
- Aksi Hapus memindahkan aset ke Trash setelah pemeriksaan referensi. Restore tersedia; permanent purge hanya Administrator Sistem.
- File privat tidak memperoleh URL publik hanya karena terlihat di Library.

### 5.7 Trash
- Trash menampilkan item Page, Navigation, Object, dan Media yang dihapus, dengan tipe, judul, penghapus, dan waktu.
- Aksi Restore memeriksa konflik sebelum memulihkan; aksi permanent purge hanya tersedia bagi Administrator Sistem dan meminta konfirmasi eksplisit.
- Item yang masih memiliki referensi ditampilkan dengan alasan pemblokiran dan daftar pemakai.

### 5.8 Settings dan akses
- Hanya Administrator Sistem.
- Kelompokkan akun/role, integrasi, dan konfigurasi situs.
- Perubahan sensitif meminta konfirmasi dan menampilkan konsekuensi.
- Jangan tampilkan secret utuh setelah disimpan.

### 5.9 Public website
- Navigasi hanya memuat Menu/Submenu aktif dengan tujuan valid.
- Halaman non-publik tidak dapat ditemukan melalui URL publik.
- Konten responsif, semantik heading benar, tautan jelas, media memiliki alternatif teks.
- Error 404/403/500 tidak menampilkan stack trace atau data internal.

## 6. Form, tabel, dialog, dan feedback

### Form
- Label permanen; placeholder hanya contoh format.
- Tandai wajib/opsional dan batas karakter/ukuran.
- Validasi format dekat field; error server diringkas di bagian atas dan ditautkan ke field terkait.
- Simpan input yang valid ketika field lain gagal.
- Field berkelompok sesuai konsep; jangan membuat form sangat panjang tanpa section.

### Tabel/list
- Header kolom jelas; sorting hanya pada kolom yang benar-benar dapat diurutkan.
- Filter aktif dapat dihapus satu per satu dan Reset Filter tersedia.
- Empty karena belum ada data dibedakan dari empty karena filter tidak cocok.
- Aksi baris tidak bergantung hover saja.
- Pada mobile, ubah ke card/list atau horizontal scroll terkontrol; jangan memotong aksi penting.

### Dialog
- Dipakai untuk konfirmasi tindakan destruktif, dampak perubahan reusable, dan keputusan yang memerlukan fokus.
- Judul menyebut objek/tindakan; tombol primer menyebut konsekuensi (mis. Hapus Halaman).
- Escape menutup dialog non-kritis; fokus dikembalikan ke pemicu.
- Jangan memakai dialog untuk form panjang; gunakan halaman atau drawer.

### Feedback states
- Loading: indikator dekat area yang sedang diproses.
- Success: aksi dan objek yang berhasil disebutkan.
- Error: masalah, dampak, dan tindakan pemulihan; jangan hanya “Terjadi kesalahan”.
- Empty: jelaskan alasan dan aksi berikutnya.
- Forbidden: jelaskan akses tidak tersedia tanpa membocorkan detail.
- Offline/timeout: pertahankan draft lokal selama sesi dan sediakan retry.

## 7. Drag-and-drop dan keyboard

- Area drop dan handle harus dapat dikenali.
- Berikan tombol Move up, Move down, Move to… atau pemilih parent sesuai konteks.
- Keyboard: fokus ke item, gunakan tombol aksi eksplisit untuk memindah, umumkan posisi baru melalui live region.
- Setelah reorder, fokus tetap pada item yang dipindah.
- Backend memvalidasi ulang parent, urutan, circular reference, dan permission.
- Drag tidak langsung menyimpan sampai aksi simpan/konfirmasi sesuai modul.

## 8. Aksesibilitas

Target usulan: WCAG 2.2 AA untuk alur utama. Wajib:
- struktur heading berurutan dan landmark semantik;
- label programatik dan pesan error yang terhubung ke field;
- fokus keyboard terlihat dan tidak tertutup overlay;
- kontras teks/kontrol memadai;
- target sentuh nyaman (disarankan minimal 44×44 CSS px);
- status tidak dibedakan melalui warna saja;
- reduced motion dihormati;
- gambar informatif memiliki alt; dekoratif alt kosong;
- editor rich text diuji keyboard dan screen reader.

## 9. State wajib per layar

Setiap layar dan komponen data wajib mendefinisikan: initial/loading, populated, empty-first-use, empty-filtered, validation-error, server-error, forbidden, disabled, saving, saved, unsaved-changes, conflict, dan destructive-confirmation bila relevan.

## 10. Acceptance UI/UX

- Pengguna dapat menemukan Page, Navigation, Object, dan Media secara terpisah.
- Page tanpa menu tetap dapat dibuat dan diterbitkan.
- Reorder dapat dilakukan dengan drag maupun kontrol non-drag.
- Save gagal tidak menghilangkan perubahan.
- Dampak penggunaan Object reusable terlihat sebelum update/delete.
- Preview Draft hanya dapat dibuka pengguna berhak.
- Tidak ada konten dummy pada halaman kosong.
- Semua aksi sensitif ditolak backend bila permission tidak ada.
- Alur utama dapat digunakan dengan keyboard dan pada viewport mobile.

## 11. SEO panel pada Page Editor
- SEO Title dan Meta Description menampilkan nilai otomatis dengan penanda “Otomatis”; pengelola dapat mengaktifkan override manual.
- Canonical URL dan robots ditampilkan sebagai informasi otomatis/read-only pada V1.
- Open Graph Title/Description mengikuti SEO metadata; OG Image wajib dipilih manual dari Media Library bila ingin gambar sosial.
- X Card mengikuti Open Graph; tidak ada form metadata sosial terpisah.

## 12. Status keputusan visual

Struktur tugas, pemisahan modul, dan aturan interaksi diturunkan dari requirement Tahap 2. Palet brand, logo, font brand, ilustrasi, dan gaya visual final belum diberikan; token pada Design System adalah baseline netral usulan, bukan identitas brand yang telah disetujui.
