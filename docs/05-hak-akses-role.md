> **ARSIP SPESIFIKASI v2.4:** Dokumen ini dipertahankan untuk riwayat dan bahan audit. Jika berbeda dengan [MASTER-CMS-v3.0.md](MASTER-CMS-v3.0.md), Master v3.0 yang berlaku. Jangan implementasikan ketentuan di sini tanpa rekonsiliasi terhadap v3.0.

# 05 — Hak Akses & Role

> Versi 2.0 · Baris bertanda † adalah penambahan v2 (default, menunggu konfirmasi di OQ-24).

## 5.1 Peran

| Peran | Keterangan |
|---|---|
| Super Admin | Akses penuh: konten, menu, user, setting, hapus permanen, hapus log, backup |
| Operator | Konten, kategori, tahun, struktur organisasi, soft delete, pulihkan; tanpa menu/user/setting |

## 5.2 Matriks Kewenangan

| Aksi | Super Admin | Operator |
|---|---|---|
| Lihat dashboard | ✅ | ✅ |
| CRUD halaman, objek, referensi, item konten | ✅ | ✅ |
| Publish konten | ✅ | ✅ |
| Soft delete / pulihkan konten | ✅ | ✅ |
| Hapus permanen | ✅ | ❌ |
| CRUD kategori data | ✅ | ✅ |
| CRUD tahun | ✅ | ✅ |
| CRUD struktur organisasi | ✅ | ✅ |
| Ubah slug halaman (redirect 301 otomatis) | ✅ | ✅ |
| CRUD menu & sub-menu | ✅ | ❌ |
| Aktif/nonaktif menu & sub-menu | ✅ | ❌ |
| Aktif/nonaktif jenis konten | ✅ | ❌ |
| Pengaturan Beranda † | ✅ | ✅ |
| Tandai konten "terverifikasi" † | ✅ | ✅ |
| Cek Link Drive † | ✅ | ✅ |
| CRUD metrik SAPA † | ✅ | ❌ |
| Lihat/hapus redirect † | ✅ | ❌ |
| CRUD user | ✅ | ❌ |
| Pengaturan umum | ✅ | ❌ |
| Pengaturan WordPress | ✅ | ❌ |
| Pengaturan SAPA | ✅ | ❌ |
| Pengaturan link eksternal | ✅ | ❌ |
| Pengaturan sosial media | ✅ | ❌ |
| Pengaturan SEO global † | ✅ | ❌ |
| Backup manual † | ✅ | ❌ |
| Lihat activity log | ✅ | ❌ |
| Hapus activity log | ✅ | ❌ |
| Lihat WP sync log / SAPA sync log | ✅ | ✅ |
| Sinkronisasi WP manual / SAPA manual | ✅ | ✅ |

## 5.3 Aturan

- Hak akses di level **jenis konten + peran**, bukan per objek individual. Semua peran mengelola semua jenis konten; hanya Super Admin yang mengaktif/nonaktifkan jenis konten (OQ-19).
- Route admin dilindungi `authAdmin`; route Super Admin dilindungi `roleSuperAdmin` (alias filter Shield, file 04 §4.14).
- Peran **dicek ulang di controller** untuk aksi sensitif (hapus permanen, menu, user, setting, log, backup).
- Operator mengakses route Super Admin → 403. Tanpa login → redirect ke login.
- Baris "Ubah slug menu/sub-menu" dihapus: menu tidak punya slug (OQ-02).
