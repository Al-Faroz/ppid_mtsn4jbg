# Arsip Evaluasi Editor Rich Text — CMS PPID v3.0

> Tanggal evaluasi: 19 Desember 2026  
 > Arsip historis. Acuan aktif saat ini adalah `docs/MASTER-CMS.md` v3.7; gunakan audit terbaru `docs/EDITOR-RICH-TEXT-AUDIT-v3.7.md`.  
 > Status: keputusan V1 historis; bukan keputusan final untuk target Teks Kaya V2.

## 1. Kondisi repository yang relevan

- Aplikasi menggunakan CodeIgniter 4, PHP, Bootstrap/Sneat, dan HTMLPurifier.
- `composer.json` hanya mengelola dependency PHP. Repository tidak memiliki `package.json`, bundler frontend, atau library rich-text editor yang sudah dipakai.
- Konten Teks Kaya disimpan sebagai HTML yang disanitasi server-side.
- Kebutuhan V1 yang wajib: paragraf, heading, bold/italic/underline, tautan, daftar, kutipan, alignment dasar, pemisah, paste teks yang aman, serta gambar inline yang mereferensikan ID Media Library dengan alt/caption/alignment/ukuran.

## 2. Kandidat

| Kandidat | Lisensi / integrasi | Kesesuaian dan konsekuensi |
|---|---|---|
| Native `contenteditable` + DOM Range | Tidak menambah dependency pihak ketiga atau kewajiban lisensi tambahan; langsung menggunakan browser API | Paling ringan untuk stack saat ini dan dapat menyimpan HTML yang langsung diproses HTMLPurifier. Risiko utamanya adalah kompleksitas selection lintas blok, paste, dan konsistensi antar-browser; harus dibuktikan melalui acceptance browser. |
| Quill 2.0.3 | BSD-3-Clause; mendukung clipboard module dan matcher untuk mengendalikan interpretasi konten paste. Referensi: [Quill 2.0.3](https://github.com/slab/quill/tree/v2.0.3), [Clipboard API](https://quilljs.com/docs/modules/clipboard/) | Kandidat fallback paling praktis jika native editor gagal acceptance. Memerlukan asset JS/CSS yang di-vendor dan custom blot untuk mempertahankan ID media serta struktur figure/caption. Jangan memuat dari CDN eksternal pada runtime produksi. |
| Tiptap Editor | MIT; headless dan framework-agnostic. Referensi: [Tiptap repository](https://github.com/ueberdosis/tiptap), [Tiptap overview](https://tiptap.dev/docs/editor/getting-started/overview) | Sangat extensible, tetapi UI harus dibangun sendiri dan paket ESM perlu proses bundling. Tidak sejalan dengan repository saat ini yang belum memiliki pipeline Node/frontend. |

## 3. Keputusan V1

Pertahankan editor native `contenteditable` + DOM Range untuk V1, tanpa dependency editor eksternal. Alasannya:
1. Kebutuhan V1 masih terbatas pada format dasar yang telah ditentukan Master.
2. Tidak memperkenalkan runtime CDN, proses build frontend, atau dependency JavaScript tambahan.
3. Output HTML tetap melewati sanitizer server-side dan model relasi media yang sudah ada.
4. Risiko selection/paste ditangani secara eksplisit: format lintas blok dibatasi bila berpotensi merusak struktur; daftar dapat mengonversi beberapa paragraf; paste menerima `text/plain`; drag-and-drop HTML/file eksternal diblokir.

Keputusan ini **bersyarat**, bukan pengesahan final kualitas editor. Jika acceptance browser menemukan kehilangan selection, konten, atau hasil format yang tidak konsisten, hentikan penerimaan 4C dan evaluasi migrasi ke Quill 2.0.3 sebelum melanjutkan ke Tahap 4D.

## 4. Acceptance browser khusus editor

- Format inline, heading, alignment, kutipan, daftar, dan pemisah tersimpan serta konsisten setelah halaman dibuka ulang.
- Seleksi beberapa paragraf dapat diubah menjadi daftar tanpa kehilangan teks atau inline formatting.
- Paste dari aplikasi lain memasukkan teks biasa dan baris baru; HTML/event handler eksternal tidak ikut masuk.
- Gambar dapat disisipkan pada posisi kursor setelah pencarian Media Library; pencarian tidak menghilangkan konten yang belum disimpan.
- Alt text, caption, alignment, dan lebar tersimpan serta konsisten setelah dibuka ulang.
- Konten yang disimpan tetap melewati sanitizer server-side; gambar hanya dapat memakai media aktif yang terdaftar.
- Uji pada role Operator dan Super Admin.

Acceptance browser tetap menjadi tanggung jawab pengujian lokal pemilik proyek; CI otomatis tidak menggantikannya.
