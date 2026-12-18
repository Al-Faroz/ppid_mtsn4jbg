# Agent Instructions — PPID MTsN 4 Jombang

1. Baca `docs/00-ringkasan-ai.md`, `docs/MASTER-CMS-v3.0.md`, dan `docs/STATUS.md` sebelum bekerja.
2. Master CMS v3.0 adalah sumber kebenaran normatif. Dokumen v2.4 yang belum direkonsiliasi adalah arsip/referensi.
3. Ikuti urutan: Master Dokumen → audit repository dan dump SQL → Plan Refactoring → implementasi CMS → pengisian konten website.
4. Tahap 1: dokumentasi saja; tidak mengubah kode/database. Tahap 2: audit saja; tidak refactor/reset. Implementasi setelah Plan disetujui.
5. Setiap halaman dinamis baru wajib memiliki Teks Kaya; gambar dapat disisipkan inline. Objek khusus: CTA, Datatable, Grafik, Statistik, Kalender, Album Foto Google Drive, Embed Internal.
6. Album Foto hanya memakai folder Drive tepercaya; Embed Internal hanya memakai origin/subdomain allowlist. Rahasia tidak boleh masuk Git.
7. Data dummy hanya untuk pengembangan. Jangan mengarang data resmi. Saat Landing Page mulai membutuhkan data nyata, minta kepada pemilik proyek.
8. Pemilik proyek menyusun rancangan isi website dan naskah tiap halaman secara terpisah.
9. Pola Git standar main-only: periksa head, edit, test yang tersedia, commit/push, beri SHA dan instruksi pull/test. Pemilik proyek pull, test, dan kirim hasil. Perbaiki di main jika gagal. Dilarang force push/rewrite history.
10. Jangan mulai tahap berikutnya sebelum acceptance tahap berjalan disetujui.
11. PHPUnit memakai database tes terpisah, bukan database aplikasi. Jangan reset database aplikasi tanpa rencana dan instruksi eksplisit.
12. Jangan commit .env, token, password, service-account key, dump SQL produksi, data pengguna, vendor, atau data runtime.
13. Jangan mengklaim tes/CI/browser acceptance lulus jika tidak benar-benar dijalankan.
14. Perbarui STATUS dan CHANGELOG sesuai perubahan.
