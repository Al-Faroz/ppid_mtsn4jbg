# 01 — System Context — CMS LT

**Versi:** 0.4.0-draft | **Status:** baseline arsitektur Tahap 3.

## Tujuan
Menunjukkan batas CMS LT, aktor, dan sistem eksternal. CMS LT mengelola satu website.

~~~mermaid
flowchart LR
  Admin["Administrator Sistem"]
  Content["Pengelola Konten"]
  Visitor["Pengunjung Publik"]
  CMS["CMS LT<br/>CI4 Modular Monolith<br/>PHP 8.2+"]
  DB[("MySQL 8.4")]
  FS[("Persistent Media Storage")]
  Drive["Google Drive API"]
  YouTube["YouTube IFrame Player API"]
  SMTP["Email / SMTP<br/>opsional untuk reset akun"]
  Admin -->|"Kelola akun, role, konfigurasi"| CMS
  Content -->|"Kelola Page, Navigation, Object, Media; publish/delete"| CMS
  Visitor -->|"Baca halaman Terbit"| CMS
  CMS <-->|"Query dan transaksi"| DB
  CMS <-->|"Simpan/ambil media melalui adapter"| FS
  CMS <-->|"Ambil metadata/foto album sesuai izin"| Drive
  Visitor -->|"Putar video embed"| YouTube
  CMS -.->|"Email transaksional bila diaktifkan"| SMTP
~~~

## Aktor
- **Administrator Sistem:** mengelola akun, role/permission, konfigurasi sistem.
- **Pengelola Konten:** mengelola Page, Navigation, Page Block, Object, media, preview, publish/unpublish, dan delete sesuai permission.
- **Pengunjung Publik:** hanya membaca Page berstatus Terbit yang boleh diakses publik.

## Sistem eksternal
- **Google Drive API:** sumber foto untuk Objek Album Foto; credential dan pemanggilan API berada di server.
- **YouTube IFrame Player API:** pemutaran video pada halaman publik; URL/video ID divalidasi.
- **SMTP:** opsional untuk reset password/notifikasi sistem; tidak menjadi dependensi fitur konten inti.

## Batas
- Satu deployment CMS LT melayani management dan public site melalui hosting cPanel (Apache/LiteSpeed); hosting dan akun server dikelola user.
- Browser tidak terhubung langsung ke database atau filesystem privat.
- Sistem eksternal tidak menjadi sumber kebenaran konten Page; kegagalan provider ditampilkan sebagai status integrasi.
- Google Drive dan YouTube hanya digunakan oleh jenis Objek yang memerlukannya.
