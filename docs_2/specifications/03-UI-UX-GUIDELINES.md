# 03 — UI/UX Guidelines

**Status:** Draft prinsip; visual dan interaksi final belum disetujui.

## 1. Tujuan
Menetapkan prinsip untuk menghasilkan antarmuka yang konsisten, mudah dipahami, efisien, responsif, dan dapat diakses.

## 2. Prinsip yang diusulkan
- Berorientasi tugas: setiap layar mendukung tujuan pengguna yang jelas.
- Konsisten: istilah, pola navigasi, kontrol, dan umpan balik seragam.
- Terlihat statusnya: pengguna memahami sedang memuat, menyimpan, berhasil, gagal, atau tidak memiliki akses.
- Pencegahan kesalahan: validasi dekat dengan konteks dan konfirmasi untuk tindakan destruktif.
- Efisien: kurangi langkah yang tidak perlu, bukan menghilangkan informasi penting.
- Aksesibel: dukung keyboard, fokus terlihat, label jelas, semantik, dan kontras memadai.
- Responsif: fungsi inti tetap dapat digunakan pada ukuran layar target.
- Jujur: jangan menampilkan data contoh seolah-olah data nyata.

**Status:** prinsip usulan, menunggu persetujuan.

## 3. Standar interaksi per kontrol
Setiap komponen interaktif harus mendefinisikan:
- default, hover, focus, active, selected, disabled;
- loading dan feedback hasil;
- validasi dan pesan kesalahan;
- perilaku keyboard;
- perilaku sentuh;
- perilaku pada layar sempit.

## 4. Pola layar
Untuk setiap layar dokumentasikan:
1. tujuan dan aktor;
2. informasi utama;
3. aksi primer dan sekunder;
4. navigasi masuk/keluar;
5. state normal, empty, loading, error, success, dan forbidden;
6. aturan responsif;
7. acceptance.

## 5. Form
- Label tidak hanya mengandalkan placeholder.
- Tandai field wajib dan opsional.
- Validasi server tetap menjadi otoritas.
- Pesan error menyebut masalah dan cara memperbaikinya.
- Data tidak hilang diam-diam ketika validasi gagal.

## 6. Tabel dan daftar
Tentukan kebutuhan sorting, filter, pencarian, pagination, pemilihan baris, aksi massal, empty state, dan perilaku mobile berdasarkan skenario nyata.

## 7. Aksesibilitas
Target standar dan tingkat kepatuhan belum diputuskan. Usulan baseline: WCAG 2.2 AA untuk alur utama, diverifikasi pada tahap desain dan pengujian.

## 8. Hal yang belum diputuskan
Arah visual, bahasa, densitas UI, tema terang/gelap, pola sidebar, serta library komponen.
