# Agent Instructions — PPID MTsN 4 Jombang

1. Baca `docs/00-ringkasan-ai.md`, `docs/MASTER-CMS.md`, dan `docs/STATUS.md` sebelum bekerja. `docs/MASTER-CMS.md` adalah satu-satunya Master normatif aktif.
2. Plan, desain data, standar UX, panduan kerja, STATUS, dan CHANGELOG adalah dokumen turunan; selaraskan bila bertentangan dengan Master.
3. Ikuti pola main-only: periksa HEAD, edit seperlunya, jalankan tes yang tersedia, commit/push, lalu beri SHA dan instruksi pull/test. Jangan force push atau rewrite history.
4. Sumber penempatan konten/objek halaman adalah `halaman_blok`. Jangan membuat jalur penempatan konten paralel.
5. Teks Kaya adalah konten native. Jenis Objek aktif: CTA, Datatable, Grafik, Statistik, Kalender, Album Foto Google Drive, Embed Internal.
6. Album Drive dan Embed Internal hanya boleh memakai sumber tepercaya/allowlist. Rahasia tidak boleh masuk Git, log, laporan, atau output.
7. Data dummy hanya untuk pengembangan dan harus diberi penanda. Jangan mengarang data resmi.
8. Super Admin dan Operator memiliki kewenangan berbeda. Otorisasi harus diperiksa di route/controller, bukan hanya menyembunyikan tombol.
9. PHPUnit harus memakai database tes terpisah (`ppid_test`), tidak pernah database aplikasi `ppid`. Jangan reset atau patch database aplikasi tanpa backup, verifikasi target, dan rencana restore.
10. Jangan commit `.env`, password, token, service-account key, dump database produksi, data pengguna, `vendor/`, atau data runtime.
11. Jangan mengklaim CI, PHPUnit, lint, browser acceptance, atau integrasi lulus kecuali hasilnya benar-benar tersedia.
12. Setelah perubahan, perbarui Master bila keputusan normatif berubah; selalu perbarui STATUS dan CHANGELOG.
