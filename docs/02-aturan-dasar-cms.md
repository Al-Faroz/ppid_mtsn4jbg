> **ARSIP SPESIFIKASI v2.4:** Dokumen ini dipertahankan untuk riwayat dan bahan audit. Jika berbeda dengan [MASTER-CMS-v3.0.md](MASTER-CMS-v3.0.md), Master v3.0 yang berlaku. Jangan implementasikan ketentuan di sini tanpa rekonsiliasi terhadap v3.0.

# 02 — Aturan Dasar CMS

> Versi 2.4 · Daftar larangan hanya ada di file 09 (tidak diulang di sini).

## 2.1 PPID sebagai CMS

- **CMA (Content Management Application):** panel admin Sneat Free.
- **CDA (Content Delivery Application):** frontend Bootstrap 5.

## 2.2 Prinsip Dasar

1. **Content is data, not code** — semua dari database.
2. **Pisahkan** konten, struktur, dan presentasi.
3. **Reusable** — objek dipakai ulang lewat referensi, bukan disalin.
4. **Extensible by configuration** — admin/operator menyusun isi Halaman dari Objek yang sudah disediakan; jenis/kemampuan Objek baru tetap pekerjaan developer.
5. **Single source of truth** — satu data, banyak tampilan (contoh: DIP menampilkan item dari semua kontainer).
6. **Role-based governance** — kewenangan per peran.
7. **Auditability** — perubahan tercatat (kejadian saja).

## 2.3 Aturan Wajib

1. Konten = data di database; tidak ada konten hardcode di view/kode.
2. Kategori Data = taxonomy dinamis (bukan enum).
3. Tahun = taxonomy dinamis (bukan enum).
4. Jenis Konten di Master Dokumen adalah label pemetaan awal isi PPID. Di aplikasi label ini bukan syarat membuat Halaman, bukan pembatas Objek, dan bukan penentu template render. Metadata lama di database dipertahankan sementara untuk kompatibilitas dan tidak dipakai sebagai aturan runtime.
5. Jenis Objek = registry developer; instance Objek adalah bagian konten reusable yang dapat dibuat admin/operator dari jenis yang sudah tersedia. Penambahan jenis/kemampuan Objek baru = pekerjaan developer.
6. Halaman = susunan objek via **referensi** (tabel `halaman_objek`).
7. Beranda = landing page: slot tetap, admin hanya mengisi konfigurasi.
8. Halaman lain = dinamis: admin/operator bebas menambah, mengubah, menghapus, mengurutkan, mengaktifkan, dan mengatur Objek; tidak dibatasi oleh metadata Jenis Konten.
9. Menu = entitas CMS yang mereferensikan halaman.
10. Kategori dan Tahun menempel pada **item konten** dan menentukan tampil serta filter.
11. URL publik = `/{slug halaman}` (menu tidak punya slug).
12. Baris dokumen/pengumuman/agenda = **item konten** milik objek kontainer.

## 2.4 Rezim Halaman

| Rezim | Halaman | Komposisi | Yang diubah admin | Di manajemen halaman |
|---|---|---|---|---|
| Landing | Beranda | Tetap (slot) | Konfigurasi data/teks via menu "Pengaturan Beranda" | Tampil **read-only** dengan penanda "Landing" |
| Dinamis | 34 halaman lain (jumlah dapat bertambah) | Kontainer isi dengan susunan Referensi Objek | Editor bergaya blok: tambah bagian, pilih Objek baru atau dari pustaka, ubah, hapus, urutkan, aktifkan, atur konfigurasi | Dapat diedit penuh |

## 2.5 Hubungan Antar Entitas

- **Halaman** ↔ **Objek**: many-to-many via referensi (`halaman_objek`: urutan, aktif, override). Isi di seed adalah awal yang fleksibel; halaman dinamis bukan layout terkunci.
- **Objek kontainer** → **Item Konten**: one-to-many.
- **Item Konten** → **Kategori Data**: many-to-one. → **Tahun**: many-to-one, opsional. → **File**: many-to-one, opsional.
- **Menu** → **Sub Menu** → **Halaman**; menu tanpa sub-menu menunjuk langsung ke **Halaman**.
- **Objek** → **File** (Drive atau lokal).

Skema lengkap: file 12.
