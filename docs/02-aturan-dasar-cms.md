# 02 — Aturan Dasar CMS

> Versi 2.0 · Daftar larangan hanya ada di file 09 (tidak diulang di sini).

## 2.1 PPID sebagai CMS

- **CMA (Content Management Application):** panel admin Sneat Free.
- **CDA (Content Delivery Application):** frontend Bootstrap 5.

## 2.2 Prinsip Dasar

1. **Content is data, not code** — semua dari database.
2. **Pisahkan** konten, struktur, dan presentasi.
3. **Reusable** — objek dipakai ulang lewat referensi, bukan disalin.
4. **Extensible by configuration** — perubahan struktur lewat admin.
5. **Single source of truth** — satu data, banyak tampilan (contoh: DIP menampilkan item dari semua kontainer).
6. **Role-based governance** — kewenangan per peran.
7. **Auditability** — perubahan tercatat (kejadian saja).

## 2.3 Aturan Wajib

1. Konten = data di database; tidak ada konten hardcode di view/kode.
2. Kategori Data = taxonomy dinamis (bukan enum).
3. Tahun = taxonomy dinamis (bukan enum).
4. Jenis konten = registry; jenis baru = pekerjaan developer.
5. Objek = content part reusable; objek baru = pekerjaan developer.
6. Halaman = susunan objek via **referensi** (tabel `halaman_objek`).
7. Beranda = landing page: slot tetap, admin hanya mengisi konfigurasi.
8. Halaman lain = dinamis: admin bebas menambah/mengurangi/mengurutkan objek yang diizinkan jenis kontennya.
9. Menu = entitas CMS yang mereferensikan halaman.
10. Kategori dan Tahun menempel pada **item konten** dan menentukan tampil serta filter.
11. URL publik = `/{slug halaman}` (menu tidak punya slug).
12. Baris dokumen/pengumuman/agenda = **item konten** milik objek kontainer.

## 2.4 Rezim Halaman

| Rezim | Halaman | Komposisi | Yang diubah admin | Di manajemen halaman |
|---|---|---|---|---|
| Landing | Beranda | Tetap (slot) | Konfigurasi data/teks via menu "Pengaturan Beranda" | Tampil **read-only** dengan penanda "Landing" |
| Dinamis | 34 halaman lain | Bebas (susunan objek) | Objek: tambah, kurangi, urutkan, aktifkan, override konfigurasi | Dapat diedit penuh |

## 2.5 Hubungan Antar Entitas

- **Halaman** ↔ **Objek**: many-to-many via referensi (`halaman_objek`: urutan, aktif, override).
- **Objek kontainer** → **Item Konten**: one-to-many.
- **Item Konten** → **Kategori Data**: many-to-one. → **Tahun**: many-to-one, opsional. → **File**: many-to-one, opsional.
- **Menu** → **Sub Menu** → **Halaman**; menu tanpa sub-menu menunjuk langsung ke **Halaman**.
- **Objek** → **File** (Drive atau lokal).

Skema lengkap: file 12.
