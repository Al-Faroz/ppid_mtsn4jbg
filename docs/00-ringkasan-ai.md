# 00 — Ringkasan dan Peta Master Dokumen

> **Master CMS v3.5 — 21 Desember 2026.** Acuan normatif tunggal: [MASTER-CMS.md](MASTER-CMS.md).

## Sumber kebenaran
- Kebutuhan, arsitektur, aturan data, dan acceptance: [MASTER-CMS.md](MASTER-CMS.md) v3.4. Dokumen ini mengalahkan semua catatan turunan.
- Status pekerjaan, commit, file yang berubah, bukti tes, dan pekerjaan tersisa: [STATUS.md](STATUS.md).
- Riwayat perubahan kronologis: [CHANGELOG.md](CHANGELOG.md).
- Prosedur kerja dan acceptance operasional: [10-panduan-kerja-ai.md](10-panduan-kerja-ai.md).
- Struktur data: [DESAIN-MODEL-DATA.md](DESAIN-MODEL-DATA.md).
- Struktur menu/halaman: [DATA-MENU-HALAMAN-SEED.md](DATA-MENU-HALAMAN-SEED.md).
- Data eksternal/kredensial yang harus diminta: [OPEN-QUESTIONS.md](OPEN-QUESTIONS.md).

## Keputusan aktif
1. CMS dibangun sesuai Master v3.5; jangan memakai versi Master lama sebagai acuan implementasi.
2. `halaman_blok` adalah satu-satunya sumber penempatan konten/Objek halaman dinamis.
3. Teks Kaya adalah konten native halaman; objek khusus aktif: CTA, Datatable, Grafik, Statistik, Kalender, Album Foto Google Drive, dan Embed Internal.
4. Tidak ada konten simulasi pada seed/database aplikasi. Fixture sintetis hanya untuk database tes terisolasi.
5. Landing Page dan halaman publik harus memakai data yang benar-benar tersedia; empty state lebih baik daripada angka, CTA, kontak, atau konten rekaan.
6. SAPA pada Landing Page menampilkan maksimal lima layanan teratas sesuai kontrak Master; pembatasan tampilan tidak memangkas snapshot sumber.
7. Database aplikasi lokal `ppid` tidak boleh dipakai untuk PHPUnit dan tidak boleh di-reset/diubah tanpa prosedur backup/restore yang diwajibkan Master.
8. Pola Git: periksa `main` terbaru → implementasi langsung pada `main` → verifikasi → commit/push → catat hasil → pemilik proyek pull dan acceptance.

## Kondisi kerja terakhir yang tercatat
- Perbaikan layout Landing/SAPA/menu terbaru telah dikirim ke `main`; lihat STATUS paling atas. CI run `50723156174` masih queued pada saat pencatatan.
- Akar masalah overlap telah diisolasi pada grid wrapper `.landing-section`; navigasi Landing sebelumnya menimpa aturan navigasi bersama.
- Branch kerja: `main`.
- HEAD yang diperiksa saat pembaruan ringkasan ini: `a4d75365bfcb4eed2fc884e7e4918d83ff94f50c`.
- Fokus yang belum diterima secara visual: perbaikan Landing Page yang tampak pada screenshot pemilik proyek. Hero dan berita WordPress yang sudah baik harus dipertahankan; jangan mengacak bagian tersebut.
- Keluhan tampilan yang masih perlu dibereskan dan diverifikasi: Portal Layanan Digital, CTA Program Madrasah, isi Statistik Madrasah, serta konsistensi/duplikasi bagian Hubungi Kami.
- Status tersebut bukan klaim bahwa masalah sudah diperbaiki. Lihat entri paling atas [STATUS.md](STATUS.md) untuk perubahan dan bukti terbaru.

## Aturan pencatatan
Setiap rangkaian perubahan harus dicatat pada [STATUS.md](STATUS.md) dan [CHANGELOG.md](CHANGELOG.md), minimal berisi:
- tanggal, tujuan, gejala/akar masalah;
- commit SHA dan daftar file yang benar-benar berubah;
- perilaku sebelum/sesudah;
- tes yang benar-benar dijalankan beserta hasilnya;
- pemeriksaan yang belum bisa dilakukan dan alasan spesifik;
- langkah berikutnya yang konkret.

Jangan menulis rencana sebagai pekerjaan selesai. Jangan mengulang audit yang sudah memiliki bukti; lanjutkan dari status dan commit terakhir.
