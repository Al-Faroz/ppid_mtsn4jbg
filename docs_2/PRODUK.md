# PRODUK — CMS LT (LematTeles)

**Versi 0.2.0 · Status: definisi kerja dan usulan MVP; belum seluruhnya disetujui.**

## 1. Produk ini untuk apa?
Definisi kerja: **CMS LT adalah aplikasi Content Management System mandiri untuk membuat, menyunting, mengatur, dan menerbitkan konten situs web tanpa mengharuskan pengelola konten mengubah kode aplikasi.**

Nama proyek dan kategorinya diketahui. Organisasi/situs sasaran, pengguna akhir, skala, serta kebutuhan khas LematTeles belum terkonfirmasi. CMS LT bukan modul atau turunan CMS PPID.

## 2. Masalah yang hendak diselesaikan
Hipotesis awal (Usulan): pengelola perlu memperbarui konten tanpa programmer; konten perlu alur editorial; media perlu dikelola terpusat; URL dan metadata SEO perlu dikendalikan bersama konten; perubahan perlu dapat ditelusuri dan dipulihkan. Hipotesis ini harus divalidasi dengan kebutuhan pengguna nyata.

## 3. Siapa yang memakai?
Kelompok kerja yang diusulkan:
- **Administrator:** akun, hak akses, konfigurasi, dan pengelolaan keseluruhan.
- **Editor:** meninjau, memperbaiki, menjadwalkan, dan menerbitkan.
- **Penulis:** membuat dan mengubah draf, lalu mengajukan tinjauan.
- **Pengunjung situs:** membaca konten publik; tidak masuk panel CMS.

Semua peran di atas selain nama proyek masih Usulan. Jabatan nyata, jumlah pengguna, delegasi, dan kemungkinan satu orang memiliki beberapa peran belum diputuskan.

## 4. Konten yang dikelola
Usulan tipe inti:
1. **Halaman** — informasi relatif tetap.
2. **Artikel/Berita** — konten bertanggal/berarsip.
3. **Media** — gambar, dokumen, dan aset pendukung yang dapat digunakan ulang.
4. **Metadata publikasi** — judul, slug, ringkasan, status, penulis, tanggal, dan metadata SEO.

Kategori/tag, galeri, agenda, formulir, data terstruktur, blok halaman, dan tipe khusus lainnya belum diputuskan. Contoh halaman bukan struktur situs yang telah disetujui.

## 5. Usulan MVP
Sasaran MVP: membuktikan satu siklus editorial yang lengkap, aman, dan bisa dipakai—bukan membangun seluruh fitur CMS besar.

**Masuk MVP (Usulan):**
- login panel, akun dan akses dasar;
- CRUD Halaman dan Artikel/Berita;
- editor konten format dasar dan penyisipan media;
- pustaka media: unggah, daftar, pencarian/filter dasar, metadata, penggunaan ulang;
- workflow Draf → Menunggu Tinjauan → Terjadwal/Terbit → Arsip;
- preview sebelum publikasi;
- publikasi langsung dan penjadwalan;
- revisi/riwayat perubahan dan pemulihan versi;
- slug unik dan penanganan URL lama ketika slug berubah;
- SEO dasar: meta title, meta description, gambar Open Graph;
- daftar konten, pencarian, filter status/jenis, pagination;
- audit untuk login dan tindakan editorial penting.

**Tidak masuk MVP (Usulan):** multi-site/tenant, workflow berlapis yang dapat dikonfigurasi, page builder drag-and-drop kompleks, aplikasi mobile native, integrasi yang belum terbukti wajib, analitik lanjutan, dan publikasi otomatis berbasis AI.

## 6. Alur editorial usulan
Penulis membuat draf → menyimpan → mengajukan tinjauan → Editor meninjau → mengembalikan untuk revisi atau menjadwalkan/menerbitkan → konten tampil publik. Pada rancangan awal Penulis tidak menerbitkan langsung. Matriks final harus disetujui.

## 7. Batas hosting dan operasional
Harus ditemukan sebelum requirement dikunci: shared hosting/VPS/cloud/on-premise; runtime dan versi; database; akses SSH/shell; Composer/package manager; Node/build; cron/scheduler/worker; storage dan batas upload; domain/HTTPS/email; backup/restore; browser/perangkat utama; jumlah situs, akun, konten, dan trafik. **Belum ada stack, vendor, database, atau batas kapasitas yang disetujui.**

## 8. Ukuran keberhasilan MVP (Usulan)
Pengguna berwenang mampu membuat, meninjau, menjadwalkan, menerbitkan dan memulihkan konten; media dapat dipakai ulang; URL publik stabil; metadata SEO dirender; endpoint menolak tindakan tanpa izin; draf tidak bocor ke publik; instalasi kosong tidak menampilkan konten dummy.

## 9. Konfirmasi pemilik yang memengaruhi desain
1. Organisasi/situs apa yang akan memakai LematTeles; satu situs atau banyak?
2. Siapa pengguna panel sebenarnya dan bagaimana pembagian tugasnya?
3. Apakah Halaman dan Artikel/Berita sudah mencakup tipe konten utama?
4. Apakah semua tulisan harus ditinjau Editor sebelum terbit?
5. Hosting/server apa yang tersedia?
6. Apakah CMS juga mengelola frontend publik atau hanya backend/API?
