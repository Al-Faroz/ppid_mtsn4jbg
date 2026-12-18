> **ARSIP SPESIFIKASI v2.4:** Dokumen ini dipertahankan untuk riwayat dan bahan audit. Jika berbeda dengan [MASTER-CMS-v3.0.md](MASTER-CMS-v3.0.md), Master v3.0 yang berlaku. Jangan implementasikan ketentuan di sini tanpa rekonsiliasi terhadap v3.0.

# 07 — Konten Awal (Mockup)

> Versi 2.0 · Daftar halaman, slug, jenis, dan arahan isi: **file 11**. File ini hanya mengatur prinsip dan verifikasi.

## 7.1 Prinsip

Saat instalasi CMS **langsung berisi konten mockup** (bukan kosong) supaya pengembangan dan demo lebih cepat. Konten bisa diedit setelahnya dan **tidak mengunci admin**.

## 7.2 Yang di-seed

| Item | Sumber |
|---|---|
| 8 menu, 33 sub-menu, 35 halaman beserta objeknya | File 11 |
| Kategori Data: Berkala, Serta Merta, Setiap Saat, Dikecualikan | – |
| Tahun: 2026 | – |
| Struktur organisasi (8 jabatan) + Profil Pejabat (Kepala Madrasah, Kepala TU) | File 01 §1.4 |
| Visi | File 01 §1.3 |
| Misi dan Moto | Teks placeholder relevan, netral, `is_mockup` |
| Sejarah singkat | File 01 §1.5, di halaman 2.A |
| Setting identitas madrasah, kontak, sosial media, `footer_kredit` = `By : LemahTeles @2026` | File 01 §1.2 |
| Akun Super Admin awal | Kredensial dari `.env`/prompt saat instalasi; wajib ganti password |

Status halaman seed: `publish`, **kecuali** 4.H dan 7.F (nonaktif, OQ-09/OQ-10).

## 7.3 Yang tidak di-seed

| Item | Alasan |
|---|---|
| Artikel WP | Dari WP API |
| Statistik/metrik SAPA | Dari sinkronisasi SAPA |
| Item konten (baris dokumen, pengumuman, agenda) dan file Drive | Admin mengisi URL; tabel menampilkan empty state yang informatif |
| Gambar/foto | Admin upload |
| Data pengadaan (4.H) | Hanya jika madrasah mengumumkan pengadaan |

## 7.4 Aturan Konten Mockup

- Relevan dengan konteks PPID MTsN 4 Jombang; bukan "Lorem ipsum" atau "Konten ini akan diisi".
- Judul = nama sub-menu di file 11.
- **Tidak mengklaim fakta yang belum terverifikasi**: tanpa angka, tanggal, nomor regulasi, tarif, jam layanan, atau dasar hukum yang dikarang. Untuk bagian yang butuh data pasti (jam layanan 7.B, biaya 7.C), tulis contoh yang jelas bertanda contoh dan netral.
- Semua konten seed `is_mockup = 1`. Admin melihatnya di daftar **"Belum diverifikasi"** dan menekan **"Tandai terverifikasi"** setelah memeriksa.

## 7.5 Daftar Periksa Go-Live (verifikasi)

- [ ] Daftar "Belum diverifikasi" kosong, atau sisanya sengaja dibiarkan.
- [ ] Nama dan jabatan pada struktur organisasi sesuai kondisi terkini (OQ-21).
- [ ] Misi dan moto diganti dengan teks resmi.
- [ ] Jam layanan (7.B) dan biaya (7.C) sesuai kebijakan madrasah.
- [ ] URL link eksternal (permohonan, keberatan, pengaduan, kotak lapor, buku tamu, SAPA) terisi dan teruji.
- [ ] Akun contoh/awal diganti atau dihapus.
- [ ] Halaman 4.H dan 7.F diputuskan (aktifkan, ganti, atau hapus).
