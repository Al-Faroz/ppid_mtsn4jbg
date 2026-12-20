# 10 — Panduan Kerja dan Acceptance

> Prosedur turunan. Seluruh keputusan produk dan acceptance wajib mengikuti [MASTER-CMS.md](MASTER-CMS.md) v3.4.

## Siklus kerja wajib
1. Baca `AGENTS.md`, [00-ringkasan-ai.md](00-ringkasan-ai.md), [MASTER-CMS.md](MASTER-CMS.md), dan entri paling atas [STATUS.md](STATUS.md).
2. Periksa HEAD `main`, perubahan sejak commit terakhir, serta catatan pekerjaan yang belum selesai. Jangan mengulang pemeriksaan yang sudah memiliki bukti.
3. Pilih satu kelompok masalah yang konkret. Telusuri data → controller/service → renderer/view → CSS → tes. Perbaiki akar masalah, bukan menutupi gejala.
4. Pertahankan bagian yang sudah diterima. Perubahan visual harus terbatas pada komponen yang bermasalah dan diuji dampaknya.
5. Tambahkan/perbarui regression test yang relevan. Jalankan pemeriksaan yang benar-benar tersedia; PHPUnit wajib memakai database tes terpisah `ppid_test`, tidak pernah database aplikasi `ppid`.
6. Periksa diff, file yang berubah, potensi secret/data sensitif, dan konsistensi terhadap Master.
7. Commit langsung ke `main`; jangan force push atau rewrite history.
8. Perbarui [STATUS.md](STATUS.md) dan [CHANGELOG.md](CHANGELOG.md) dalam rangkaian perubahan yang sama. Status harus membedakan selesai, belum diuji, gagal, dan menunggu acceptance.
9. Sampaikan SHA, file berubah, ringkasan hasil, bukti tes, batas verifikasi, serta perintah pull/test kepada pemilik proyek.
10. Lanjutkan dari pekerjaan tersisa pada STATUS. Jangan kembali ke tahap audit atau meminta keputusan yang sudah ditetapkan Master.

## Format catatan STATUS
Setiap entri terbaru harus mencatat:
- **Tujuan dan gejala:** masalah yang hendak diselesaikan.
- **Akar masalah:** bukti kode/data/tes, atau tulis belum diketahui jika belum terbukti.
- **Perubahan:** daftar file dan perilaku yang berubah.
- **Commit:** SHA lengkap.
- **Verifikasi:** perintah/CI yang dijalankan dan hasil aktual.
- **Belum diverifikasi:** browser lokal, integrasi eksternal, atau acceptance yang belum dilakukan.
- **Berikutnya:** satu tindakan teknis paling konkret.

## Larangan pencatatan dan klaim
- Jangan menulis “selesai”, “lulus”, “sudah dicoba lokal”, atau “acceptance” tanpa bukti.
- Jangan menyalin status lama sebagai status terbaru; beri tanggal dan SHA yang tepat.
- Jangan membuat dokumen audit/plan baru jika cukup memperbarui STATUS dan CHANGELOG.
- Jangan mengubah bagian yang sudah baik tanpa alasan teknis dan regression check.
- Jangan jalankan seeder/migrasi/reset pada database aplikasi lokal tanpa prosedur Master.

## Acceptance Page Editor
- Halaman baru otomatis memiliki Teks Kaya.
- Teks dapat diformat, disimpan, dibuka ulang, dan dirender konsisten.
- Gambar dapat disisipkan di posisi kursor dengan alt/caption.
- Blok khusus dapat ditambah, diatur, disusun ulang, disimpan, dan dirender.
- Objek reusable dapat dipilih dari Library; dampak perubahan lintas halaman terlihat dan dikonfirmasi.
- Alur normal tidak memerlukan JSON/HTML/JavaScript mentah.
- Draft tidak tampil publik; hak publish benar.
- Blok yang dilepas/dipindah tidak menyebabkan kehilangan konten.

## Acceptance Album Foto
- Hanya folder Drive yang disetujui yang dapat digunakan.
- Daftar foto tersinkron; perubahan folder tercermin.
- Foto privat tidak terekspos tanpa izin.
- Kegagalan Drive memakai cache/empty state yang benar.
- Kredensial tidak ada di repository.

## Acceptance Embed Internal
- Sumber hanya dari allowlist.
- URL/skema berbahaya ditolak.
- Iframe responsif, memiliki title, dan fallback link.
- CSP/frame-ancestors dan autentikasi subdomain diuji.
- Tidak ada bypass login atau paparan data terbatas.

## Acceptance Landing Page
- Hero dan berita yang telah diterima tidak berubah tanpa kebutuhan.
- Seluruh section dinamis bersumber dari data/setting/Objek yang benar.
- Tidak ada konten, angka, tautan, CTA, atau kontak rekaan.
- Portal layanan menampilkan label dan tujuan yang valid.
- Program Madrasah hanya menampilkan CTA jika sumber halaman Program valid dan dipublikasikan.
- Statistik memiliki data valid atau empty state yang jelas; tidak menampilkan section kosong.
- Kontak tidak terduplikasi dan hanya berasal dari Settings.
- Tampilan responsif dan empty/error state diuji di browser.

## Verifikasi
PHP lint, PHPUnit pada database tes terpisah, route/config check, schema/seeder/CI bila DB disentuh, diff/secret scan, serta browser/responsive/security acceptance sesuai dampak perubahan.
