# Dokumentasi CMS LT (LematTeles)

> **Status:** Tahap 1 selesai; keputusan utama Tahap 2 telah direkonsiliasi; keluaran rancangan Tahap 3 tersedia sebagai draft dan menunggu review pemilik. Stack backend/database/hosting serta verifikasi versi dan lisensi dependency belum final. Paket ini masih berada sementara di repository PPID dan belum dipindahkan ke repository CMS LT.

## Tujuan

Paket 34 dokumen ini merumuskan CMS LT sebelum implementasi dibangun. Repository implementasi CMS LT bukan prasyarat untuk menyusun spesifikasi. Spesifikasi dirumuskan dari keputusan dan kebutuhan pemilik, catatan sumber, pemeriksaan CMS lama, serta analisis/perancangan yang ditandai statusnya secara jelas.

## Status pekerjaan

- **Tahap 1:** selesai — struktur 34 file dipulihkan dan sumber utama telah diinventarisasi.
- **Tahap 2:** keputusan utama pemilik telah dicatat: single-site, dua role internal, Pengelola Konten dapat publish/delete langsung, dan workflow Draft/Terbit.
- **Tahap 3:** draft Technical Standards, Dependency Register, Architecture Decisions, Technology Decisions, System Context, System Architecture, Module & Component, dan ERD telah disusun. Framework, database, hosting, versi/lisensi dependency, dan beberapa detail model tetap menunggu verifikasi/keputusan.
- **Sumber utama:** percakapan proyek, `docs/Catatan_siANJING.md` (catatan pembacaan saja), `docs/Catatan_siANJING_ke-2.md` (catatan diskusi/keputusan), serta pemeriksaan langsung repository CMS lama.
- **Inventaris sumber dan batas pemakaiannya:** [REFERENCE-INVENTORY.md](references/REFERENCE-INVENTORY.md).

## Aturan penting

- CMS LT (LematTeles) adalah proyek tersendiri. Master CMS PPID v3.7, konfigurasi, skema, role, dan implementasi PPID tidak otomatis menjadi requirement CMS LT.
- `Catatan_siANJING.md` hanya catatan pembacaan/peta. Catatan itu bukan kesimpulan dan bukan pengganti file asli. Klaim tentang kondisi CMS lama harus diverifikasi dengan membuka file yang dirujuk di repository.
- `Catatan_siANJING_ke-2.md` adalah bahan keputusan/diskusi yang harus dibaca bersama konteks percakapan. Status dan ruang lingkup setiap keputusan tidak boleh diperluas diam-diam.
- Bedakan **Fakta Terverifikasi**, **Keputusan Disetujui**, **Requirement**, **Analisis**, **Usulan**, dan **Isu Terbuka**.
- Jangan mengubah usulan menjadi keputusan tanpa persetujuan pemilik proyek.
- Jangan mengisi kekosongan dengan asumsi yang disajikan sebagai fakta.
- Jangan mengklaim aplikasi CMS LT telah dibangun atau diuji.

## Navigasi

- [Master Dokumen Utama](Master_Dokumen_Utama.md)
- [Catatan Progres](Catatan_Progres.md)
- [Tahapan Pengerjaan](tahapan.md)
- [Spesifikasi](specifications/)
- [Diagram](diagrams/)
- [Keputusan](decisions/)
- [Pengujian](testing/)
- [Referensi dan Inventaris Sumber](references/REFERENCE-INVENTORY.md)
- [Daftar Istilah](DAFTAR_ISTILAH.md)
- [Changelog](CHANGELOG.md)
