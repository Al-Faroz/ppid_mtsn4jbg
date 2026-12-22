# 08 — Dependency Register

**Status:** Inventaris belum dimulai; tidak ada library CMS LT yang disetujui melalui dokumen ini.

## 1. Aturan pemilihan
Dependency hanya ditambahkan jika kebutuhan tidak layak dipenuhi dengan kemampuan platform atau kode sederhana yang dapat dipelihara.

## 2. Field register wajib
| Field | Keterangan |
|---|---|
| ID | DEP-### |
| Nama | Nama package/library/service |
| Fungsi | Kebutuhan yang dipenuhi |
| Kategori | Runtime, backend, frontend, build, test, service |
| Kandidat versi | Versi yang sedang dievaluasi |
| Versi dipilih | Versi final setelah verifikasi |
| Lisensi | Lisensi resmi dan kewajiban |
| Sumber | Repository/dokumentasi resmi |
| Maintenance | Aktivitas rilis dan dukungan |
| Kompatibilitas | Runtime, framework, browser, OS |
| Risiko | Keamanan, ukuran, lock-in, supply chain |
| Alternatif | Opsi lain |
| Status | Kandidat/terverifikasi/disetujui/dihapus |

## 3. Register
Belum ada dependency yang dinyatakan disetujui. Tambahkan entri setelah riset sumber resmi.

## 4. Verifikasi wajib
- cek dokumentasi dan release resmi;
- cek lisensi dan atribusi;
- cek kompatibilitas versi;
- cek advisori keamanan;
- cek status maintenance;
- cek ukuran dan dampak performa;
- catat tanggal verifikasi.

## 5. Aturan operasional
Jangan memakai CDN/runtime eksternal tanpa evaluasi keamanan, availability, privacy, dan strategi fallback. Lockfile harus dipelihara jika stack menggunakannya.
