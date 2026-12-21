# Catatan Inventaris Jenis Objek CMS

- **Tanggal:** 21 Desember 2026
- **Repository:** `Al-Faroz/ppid_mtsn4jbg`
- **Branch pemeriksaan:** `main`
- **Acuan normatif:** `docs/MASTER-CMS.md` (versi yang berlaku pada saat pemeriksaan)
- **Ruang lingkup:** inventaris jenis Objek, konfigurasi, pengelolaan konten, dan renderer. Catatan ini bukan pernyataan bahwa seluruh fitur telah lulus acceptance.

## 1. Registry aktif yang ditemukan

`ObjekController::ACTIVE_TYPES` dan `PpidRegistrySeeder` mendaftarkan delapan jenis:

| Kode | Nama | Bentuk data/pengelolaan yang ditemukan |
|---|---|---|
| `tombol_cta` | Button CTA | Label, tujuan, teks aksesibilitas; gaya dan opsi tab baru |
| `datatable` | Datatable | Konfigurasi sumber, tampilan tabel/kartu, kolom, pencarian, paginasi, pengurutan; baris melalui Item Konten |
| `grafik` | Grafik | Judul, jenis bar/line/pie, legenda, label, nilai; palet dan tinggi |
| `statistik` | Statistik | Label, nilai, satuan, keterangan; dapat memilih dataset SAPA |
| `kalender` | Kalender | Mode bulan/agenda; agenda dikelola melalui Item Konten |
| `album_foto_drive` | Album Foto Google Drive | Judul, deskripsi, sumber Drive tepercaya; kolom dan caption |
| `embed_internal` | Embed Internal | Judul, sumber tepercaya, path; tinggi dan tautan fallback |
| `embed_html` | Embed HTML | Judul; tinggi dan tautan fallback; file HTML diunggah melalui endpoint khusus |

Teks Kaya dan gambar inline **bukan** jenis Objek Library; keduanya merupakan kemampuan native Page Editor.

## 2. Ketidaksinkronan dokumentasi dan kontrak

1. `docs/MASTER-CMS.md` §5.4 hanya mencantumkan tujuh jenis dan belum mencantumkan Embed HTML. Namun §5.1 menyebut `embed_html` sebagai jenis yang dapat dipilih, dan §6.8 menjelaskan spesifikasinya.
2. `tests/unit/ObjekV3RegistryContractTest.php` masih bernama `testAllSevenMasterObjectTypes...` dan daftar pemeriksaannya hanya memuat tujuh jenis. Pemeriksaan renderer publiknya juga belum memasukkan `embed_html`.
3. Tab filter pada `app/Views/manager/objek/index.php` belum memiliki label eksplisit untuk `embed_html`. Fallback nama jenis mungkin tetap menampilkan label, tetapi konsistensi navigasinya perlu diperbaiki.
4. Komentar pada `app/Database/Seeds/PpidRegistrySeeder.php` masih menyebut registry CMS v3.1; komentar ini perlu diselaraskan dengan dokumen normatif yang berlaku.

## 3. Pengelolaan Datatable dan Kalender

`ItemKontenController` menyediakan daftar, tambah, ubah, soft delete, dan pemulihan item. Pengelolaan ini dibatasi pada kode jenis `datatable` dan `kalender`. Validasi agenda mencakup tanggal/waktu dan validasi tautan; lampiran dokumen mengikuti profil Datatable.

Temuan UX: halaman Library Objek belum menampilkan aksi langsung yang jelas untuk membuka pengelolaan baris Datatable atau agenda Kalender. Daftar awal Item Konten juga hanya menampilkan objek Datatable dan Kalender. Backend yang tersedia jangan dibuat ulang sebelum alur yang ada diperiksa dan disambungkan.

## 4. Pemetaan file utama

- Registry dan konfigurasi jenis: `app/Controllers/Manager/ObjekController.php`, `app/Database/Seeds/PpidRegistrySeeder.php`.
- Library Objek: `app/Views/manager/objek/index.php`, `app/Views/manager/objek/form.php`.
- Item Datatable/Kalender: `app/Controllers/Manager/ItemKontenController.php`, `app/Views/manager/item_konten/`.
- Routing: `app/Config/Routes.php`.
- Renderer publik: `app/Views/public/objects/`.
- Button CTA bersama: `app/Views/components/objects/button_cta.php`.

## 5. Urutan tindak lanjut

1. Sinkronkan daftar jenis Objek di Master CMS §5.4 dengan registry delapan jenis dan spesifikasi §6.
2. Perbaiki kontrak tes agar mencakup delapan jenis, termasuk konfigurasi, dukungan Page Editor, renderer, dan keamanan Embed HTML.
3. Lengkapi navigasi/filter Library untuk Embed HTML dan sediakan akses langsung yang kontekstual ke pengelolaan item Datatable/Kalender.
4. Uji siklus konfigurasi dan konten Grafik serta Statistik: buat, simpan, buka ulang, preview, dan render publik.
5. Uji sumber tepercaya, sinkronisasi, snapshot, dan fallback Album Foto Google Drive.
6. Uji allowlist sumber, path, iframe, dan fallback Embed Internal.
7. Uji siklus upload, versi file, preview, sandbox, CSP, dan render publik Embed HTML.
8. Uji Button CTA pada seluruh konteks pemakaian dan validasi tujuan tautannya.

## 6. Aturan pengerjaan dan status

- Jangan membuat konten dummy atau mengarang data resmi.
- Jangan menghapus atau menimpa instance/konten yang sudah ada.
- Jangan mengulang modul yang sudah tersedia tanpa bukti gap.
- Setiap jenis baru dinyatakan selesai hanya setelah alur kelola → simpan → buka ulang → preview → render publik dan pemeriksaan keamanan yang relevan lulus.
- Inventaris ini adalah baseline temuan kode; belum merupakan hasil browser acceptance atau verifikasi data produksi.

---
