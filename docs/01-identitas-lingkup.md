> **ARSIP SPESIFIKASI v2.4:** Dokumen ini dipertahankan untuk riwayat dan bahan audit. Jika berbeda dengan [MASTER-CMS-v3.0.md](MASTER-CMS-v3.0.md), Master v3.0 yang berlaku. Jangan implementasikan ketentuan di sini tanpa rekonsiliasi terhadap v3.0.

# 01 — Identitas & Ruang Lingkup

> Versi 2.0 · Prinsip dasar proyek ada di file 02. Aturan "tidak boleh" ada di file 09.

## 1.1 Identitas Proyek

| Field | Nilai |
|---|---|
| Nama Proyek | Website PPID MTsN 4 Jombang |
| Jenis | CMS (Content Management System): CMA (admin) + CDA (frontend) |
| Stack | CodeIgniter 4, Bootstrap 5 (frontend), Sneat Free (admin), MariaDB/MySQL |
| Hosting | Shared hosting, Apache + `.htaccess` (struktur folder: file 06) |
| Sumber acuan awal | `Draft_Final_PPID.xlsx` → sudah dikonversi ke **file 11** (file 11 yang berlaku) |
| Status | Master Dokumen v2.0 — siap dikerjakan; item terbuka di `OPEN-QUESTIONS.md` |

## 1.2 Identitas Madrasah (seed awal)

| Field | Data |
|---|---|
| Nama | MTsN 4 Jombang (MTsN Denanyar) |
| Alamat | Jl. KH. Bisri Syansuri No. 77, Denanyar, Jombang, Jawa Timur |
| SK Negeri | SK Menag RI No. 24 Tahun 1969, 4 Maret 1969 |
| Akreditasi | A — SK BAN-SM No. 599/BAN-SM/SK/2019 |
| Naungan | Kementerian Agama RI dan Yayasan Mamba'ul Ma'arif Denanyar |
| Website | https://mtsn4jombang.sch.id |
| Email | mtsnegeri4jombang@gmail.com |
| Telepon | (0321) 862263 |
| Instagram | @mtsn4jombang |

Semua data di atas masuk Setting (grup `umum`/`sosial`), bukan hardcode di view.

## 1.3 Visi (seed)

"Mewujudkan generasi yang beriman dan bertaqwa, berilmu, beramal, berakhlaqul karimah, berbudaya lingkungan, serta berwawasan global"

## 1.4 Struktur Organisasi (seed — referensi 2021 + Kepala Madrasah 2026)

> Perlu diverifikasi sebelum go-live (OQ-21). Seed bertanda `is_mockup`.

| Jabatan | Nama |
|---|---|
| Kepala Madrasah | Dr. Aziz Ja'far, S.Th.I., M.Pd.I. |
| Kepala TU | Abdul Ghofar, S.Pd. |
| Wakil Kepala Bid. Kurikulum | Anik Mu'izzah, S.E. |
| Wakil Kepala Bid. Kesiswaan | H. M. Yazid, S.Ag., M.Pd.I. |
| Wakil Kepala Bid. Sarana Prasarana | Zainul Mutaqin, S.S. |
| Wakil Kepala Bid. Humas | M. Musonifin, S.Pd. |
| Bendahara DIPA | Mei Fanti, S.Pd. |
| Bendahara BOSDA | Lilik Khoriyah, S.Pd. |

(Sumber lama menulis "Humasy"; dikoreksi menjadi "Humas".)

## 1.5 Sejarah Singkat (seed)

- Berakar dari Pondok Pesantren Mamba'ul Ma'arif Denanyar, didirikan 1923 oleh KH. M. Bisri Syansuri.
- Awalnya madrasah salafiyah (non-formal), lalu menjadi Madrasah Tsanawiyah Denanyar.
- Status negeri melalui SK Menag RI No. 24 Tahun 1969.
- Nama berganti menjadi MTsN 4 Jombang pada 2017.

Penempatan: bagian "Tentang Madrasah" di halaman 2.A Profil PPID (OQ-25).

## 1.6 Ruang Lingkup

### Termasuk
- CMS dengan CMA (admin) dan CDA (frontend).
- **35 halaman**: 8 grup menu, 33 sub-menu, 2 menu langsung ke halaman (Beranda, Regulasi) — rincian di file 11.
- Beranda = landing page; halaman lain dinamis.
- Integrasi: WordPress API (live + cache), SAPA (mirror snapshot), Google Drive (dokumen, link publik), hosting (gambar).
- Search global, SEO, responsif, keamanan, audit log, soft delete.

### Tidak termasuk
- Form permohonan, keberatan, kotak lapor, buku tamu internal: hanya tombol/link eksternal.
- Multi-madrasah / multi-tenant; aplikasi mobile native.
- Versioning penuh (hanya audit log + soft delete).
- Backup otomatis, notifikasi, 2FA, CAPTCHA, login sosial, registrasi publik.
- Upload file dokumen ke server (dokumen di Drive).

## 1.7 Peran

| Peran | Ringkas |
|---|---|
| Super Admin | Akses penuh, termasuk menu, user, setting, hapus permanen, log, backup |
| Operator | Konten, kategori, tahun, soft delete, pulihkan; tanpa menu/user/setting |

Matriks lengkap: file 05.
