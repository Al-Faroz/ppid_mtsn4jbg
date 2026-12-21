# Log Pengerjaan Perbaikan Objek CMS

Dokumen ini adalah catatan kerja berurutan untuk perbaikan modul Objek CMS. Catatan diperbarui setelah setiap objek selesai diperiksa.

## Aturan eksekusi

1. Kerjakan **satu jenis objek dalam satu siklus**.
2. Selesaikan perubahan kode untuk objek tersebut; jangan berpindah ke objek lain sebelum pemeriksaan selesai.
3. Jalankan pemeriksaan yang relevan: tes otomatis, pemeriksaan keamanan/kontrak, dan verifikasi alur yang tersedia.
4. Catat hasil pemeriksaan secara eksplisit: **LULUS**, **GAGAL**, atau **TERHALANG**, beserta bukti dan masalah yang ditemukan.
5. Jika **LULUS**, tandai objek selesai dan lanjut ke objek berikutnya tanpa mengulang pekerjaan yang sudah lulus.
6. Jika **GAGAL** atau ditemukan bug, perbaiki hanya bagian yang gagal, lalu ulangi pemeriksaan untuk objek yang sama sampai lulus.
7. Setiap siklus yang selesai harus di-commit ke branch `main`. Jangan menandai pemeriksaan lulus jika tes/verifikasi belum benar-benar dijalankan.
8. Pertahankan data, relasi, dan perilaku objek yang sudah ada. Jangan membuat konten dummy, menghapus data, atau melakukan reset database.
9. Audit dan dokumentasi bukan pengganti implementasi kode.

## Urutan objek

Urutan mengikuti tahapan perbaikan di `docs/TAHAPAN-PERBAIKAN-OBJEK-CMS.md`. Sinkronisasi kontrak/registry yang menjadi prasyarat dicatat terpisah; setelah itu setiap objek dikerjakan dan diperiksa satu per satu.

## Catatan siklus

| Urutan | Objek / pekerjaan | Perubahan kode | Pemeriksaan | Status | Commit |
|---:|---|---|---|---|---|
| 0 | Log proses dan aturan siklus | Membuat dokumen log ini | Pemeriksaan isi dokumen dan commit | DIBUAT | Diisi setelah commit |
| 1 | Sinkronisasi kontrak, registry, tes, dan navigasi Objek | Belum dikerjakan | Belum dijalankan | MENUNGGU | — |
| 2 | Datatable | Belum dikerjakan | Belum dijalankan | MENUNGGU | — |
| 3 | Kalender | Belum dikerjakan | Belum dijalankan | MENUNGGU | — |
| 4 | Grafik dan Statistik | Belum dikerjakan | Belum dijalankan | MENUNGGU | — |
| 5 | Album Foto Google Drive | Belum dikerjakan | Belum dijalankan | MENUNGGU | — |
| 6 | Embed Internal | Belum dikerjakan | Belum dijalankan | MENUNGGU | — |
| 7 | Embed HTML | Belum dikerjakan | Belum dijalankan | MENUNGGU | — |
| 8 | Tombol CTA | Belum dikerjakan | Belum dijalankan | MENUNGGU | — |
| 9 | Uji penerimaan lintas-objek | Belum dikerjakan | Belum dijalankan | MENUNGGU | — |

## Format pembaruan

Untuk setiap siklus, catat:
- berkas yang diubah;
- perilaku/bug yang diperbaiki;
- tes atau perintah yang benar-benar dijalankan;
- hasil dan bukti pemeriksaan;
- bug yang ditemukan dan perbaikan ulang (jika ada);
- SHA commit di `main`.

Status akhir hanya boleh **LULUS** setelah pemeriksaan benar-benar berhasil. Jika lingkungan tidak menyediakan runtime/browser yang dibutuhkan, tulis **TERHALANG** dan jelaskan verifikasi yang belum dapat dilakukan.
