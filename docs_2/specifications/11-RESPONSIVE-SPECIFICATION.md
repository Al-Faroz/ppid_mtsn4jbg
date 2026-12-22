# 11 — Responsive Specification

**Status:** Kerangka; breakpoint dan perilaku layout belum ditetapkan.

## 1. Prinsip
Responsif bukan sekadar mengecilkan desktop. Prioritaskan tugas, konten, dan kontrol penting pada tiap ukuran layar.

## 2. Viewport target
Ukuran perangkat dan browser target belum diputuskan. Tentukan berdasarkan data pengguna dan lingkungan operasional, bukan angka breakpoint populer semata.

## 3. Perilaku komponen
Untuk setiap komponen penting tentukan:
- kapan layout berubah;
- urutan konten;
- elemen yang disembunyikan atau dipindahkan;
- overflow dan scroll;
- navigasi alternatif;
- ukuran target sentuh;
- perilaku tabel/form/editor;
- batas minimum fungsi yang harus tetap tersedia.

## 4. Pengujian
Uji pada viewport sempit, menengah, dan lebar; orientasi bila relevan; zoom; keyboard; touch; konten panjang; dan data kosong/padat.

## 5. Acceptance
Tidak boleh ada horizontal overflow yang tidak disengaja, kontrol utama terpotong, teks tak terbaca, atau fungsi penting yang hanya tersedia pada desktop tanpa alasan yang disetujui.
