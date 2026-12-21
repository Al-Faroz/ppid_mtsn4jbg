# Keputusan Teknis POC Editor Teks Kaya V2

Tanggal: 21 Desember 2026  
Acuan: Master CMS v3.7 §5.6 dan §19.5  
Status: keputusan arsitektur awal; belum merupakan acceptance browser atau aktivasi editor produksi.

## 1. Kondisi repository

- Aplikasi menggunakan CodeIgniter 4, PHP 8.2, dan view PHP.
- Page Editor saat ini memakai `contenteditable`, DOM Range, dan JavaScript native.
- Repository belum memiliki `package.json`, lockfile npm, atau pipeline bundling frontend.
- Penyimpanan aktif adalah HTML legacy di `halaman_blok.konten`; relasi gambar inline berada di `halaman_blok_media`.
- Karena Master melarang runtime editor dari CDN, editor baru tidak boleh diaktifkan sebelum tersedia proses build yang menghasilkan aset lokal yang terkunci versinya.

## 2. Perbandingan kandidat

| Kriteria | Tiptap / ProseMirror | Quill 2 |
|---|---|---|
| Model konten | Schema node/mark ProseMirror; cocok untuk dokumen terstruktur dan custom node | Delta/Parchment; model format dan embed |
| Integrasi tanpa React/Vue | Vanilla JavaScript didukung; dokumentasi merekomendasikan ES module dan bundler | Vanilla JavaScript; paket siap pakai |
| Ekstensi | Modular, custom node/mark/extension | Module, format, blot, dan Parchment |
| Fitur yang relevan | Heading, list bertingkat, tabel, custom image/media, block node, group/columns custom | Format inline/block, list, table dan embed; kebutuhan layout blok perlu custom blot/module |
| Lisensi inti | MIT | BSD-3-Clause |
| Aset lokal | Bisa dibundel melalui Vite/Rollup/Webpack; tidak boleh CDN runtime | Bisa disalin/bundel lokal; tidak boleh CDN runtime |
| Risiko utama | Perlu mendefinisikan schema, toolbar, UI, adapter HTML, dan build pipeline sendiri | Delta bukan HTML; round-trip HTML legacy dan layout kompleks perlu adapter yang ketat |

Sumber primer:
- Tiptap overview dan modular extension: https://tiptap.dev/docs/editor/getting-started/overview dan https://tiptap.dev/docs/editor/core-concepts/extensions
- Tiptap vanilla JS/build tooling: https://tiptap.dev/docs/editor/getting-started/install/vanilla-javascript
- Quill 2 docs, formats, modules: https://v2.quilljs.com/docs/ dan https://quilljs.com/docs/modules
- Lisensi: Tiptap OSS MIT (https://tiptap.dev/open-source-to-platform); Quill BSD-3-Clause (https://github.com/slab/quill)

## 3. Rekomendasi

Gunakan **Tiptap/ProseMirror sebagai kandidat utama POC**, bukan langsung sebagai editor produksi.

Alasan:
1. Master CMS membutuhkan struktur yang lebih luas daripada format teks: galeri, tabel, group, columns, accordion, spacer, serta custom media nodes.
2. Schema ProseMirror memberi batas eksplisit untuk node/mark yang boleh disimpan; ini membantu menyelaraskan toolbar, serializer, sanitizer, dan renderer.
3. Tiptap dapat digunakan dengan vanilla JavaScript sehingga tidak mewajibkan migrasi UI aplikasi ke React/Vue.
4. MIT core dan ekstensi OSS memberi jalur self-hosted tanpa layanan cloud.
5. Quill 2 tetap menjadi pembanding POC untuk mengukur ukuran aset, ergonomi implementasi, kualitas paste, history, tabel, dan kompatibilitas HTML.

Rekomendasi ini belum menutup POC. Kandidat hanya boleh dipilih final setelah prototipe yang sama diuji pada fixture legacy, save/reopen, preview, public render, keyboard, browser, dan ukuran bundle lokal.

## 4. Rancangan schema dokumen awal

Schema harus versioned dan tidak mengganti konten HTML legacy secara massal. Dokumen baru menggunakan struktur konseptual berikut:

- Root: `doc`
- Block text: `paragraph`, `heading(level 1..6)`, `blockquote`, `bulletList`, `orderedList`, `listItem`, `horizontalRule`, `codeBlock`
- Inline: `text` dengan marks `bold`, `italic`, `underline`, `strike`, `subscript`, `superscript`, `code`, `link`, `textColor`, `highlight`
- Media: `image` dengan atribut media ID, alt, title, caption, width, alignment, dan wrap token; semua media harus merujuk Media Library lokal.
- Structured: `table`, `tableRow`, `tableHeader`, `tableCell`, `gallery`
- Layout: `group`, `columns`, `column`, `spacer`, `accordion`, `accordionItem`
- Fallback: `legacyHtml` menyimpan fragmen HTML sumber yang tidak dapat dipetakan tanpa kehilangan informasi.

Atribut style bebas, event handler, script, iframe bebas, URL aktif, dan sumber gambar remote tidak menjadi bagian schema.

## 5. Aturan adapter dan penyimpanan

1. Konten legacy tetap dapat dibaca dan dirender melalui jalur yang ada.
2. Parser legacy hanya mengubah node yang dapat dipetakan secara lossless; sisanya masuk fallback `legacyHtml`.
3. Serializer publik mengeluarkan HTML dari schema melalui allowlist yang sama ketatnya dengan sanitizer server.
4. Validasi server tetap otoritatif. Validasi browser hanya untuk UX.
5. Referensi media diekstrak dari node image dan disimpan ke junction dalam transaksi yang sama; jumlah junction mengikuti jumlah kemunculan, lock file unik.
6. Dokumen baru diberi versi schema eksplisit. Update konten dan relasi media harus atomik.
7. Tidak ada konversi massal pada data produksi dalam POC.

## 6. Gerbang sebelum implementasi produksi

- POC Tiptap dan Quill berjalan dari aset lokal, tanpa CDN.
- Build reproducible dengan lockfile dan versi Node yang dipatok.
- Lisensi seluruh dependency transitif diinventarisasi.
- Fixture legacy seluruhnya lulus parser/serializer atau dipertahankan melalui fallback.
- XSS, URL, media ID, upload, paste, dan drag/drop diuji server-side.
- Save → reopen → preview → public render lulus.
- Keyboard/accessibility serta desktop/tablet/mobile diperiksa.
- CI membangun aset frontend dan menjalankan test PHP/JS.
- Ukuran bundle dan dampak performa dicatat.

## 7. Status pekerjaan

- Tahap A kontrak legacy: baseline dan sebagian fixture telah dibuat; test tambahan nested list, complex table, dan URL policy sedang menunggu CI.
- Tahap 1 V2: keputusan kandidat utama dan rancangan schema awal dicatat; POC dan build lokal belum dibuat.
- Tahap 2–4: belum diimplementasikan.
- Tidak ada perubahan schema database, konten, atau data produksi pada dokumen ini.
