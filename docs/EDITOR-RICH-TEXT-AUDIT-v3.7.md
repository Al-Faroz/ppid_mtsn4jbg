# Audit Fondasi Teks Kaya — Master CMS v3.7

Tanggal: 21 Desember 2026  
Branch: main  
Acuan normatif: docs/MASTER-CMS.md §5.1–5.6  
Status: audit statis; browser acceptance belum dilakukan.

## 1. Kesimpulan

Fondasi Teks Kaya belum memenuhi target V2. Implementasi saat ini adalah contenteditable native dengan DOM Range/Selection manual. Fitur dasar dan sanitasi server-side sudah tersedia, tetapi target v3.7 membutuhkan schema dokumen yang lebih kaya, history, tabel/galeri/layout, workflow blok, paste rich text aman, aksesibilitas, dan round-trip lintas browser.

Keputusan aman: jangan menambah tombol toolbar atau migrasi langsung. Pertahankan HTML lama. Lakukan proof-of-concept editor berbasis schema secara terisolasi sebelum memilih fondasi baru.

## 2. Baseline yang diperiksa

### UI — app/Views/manager/halaman/editor.php
- contenteditable dengan window.getSelection() dan DOM Range.
- Toolbar: bold, italic, underline, unordered/ordered list, H2/H3, blockquote, alignment kiri/tengah/kanan/justify, separator, tautan.
- Paste hanya text/plain; newline dinormalisasi menjadi text node dan br.
- Dragover/drop dicegah.
- Gambar inline melalui Media Library atau upload; tersedia alt text, caption, alignment, lebar, dan text-wrap.
- Simpan eksplisit melalui tombol Simpan Teks; autosave tidak ditemukan pada baseline ini.

### Service — app/Services/PageBlockService.php
- HTML disimpan pada halaman_blok.konten dengan jenis blok teks_kaya.
- Create/update menyimpan relasi halaman_blok_media dalam transaksi.
- Update mengunci halaman dan blok, lalu mengunci file media yang dirujuk.
- Sanitasi berjalan saat simpan dan kembali pada batas renderer publik.
- Gambar dinormalisasi agar hanya merujuk Media Library lokal.
- URL tautan diperiksa di server.
- HTMLPurifier mengizinkan tag format, tabel, figure/figcaption dan atribut terbatas; allowlist ini belum merupakan schema dokumen V2.

### Dependency/build
- composer.json memuat CodeIgniter 4 dan HTMLPurifier, tanpa dependency editor JS.
- Tidak ditemukan package.json atau bundler frontend di root repository.
- Dokumen evaluasi v3.0 sebelumnya menyebut Quill 2.0.3 dan Tiptap/ProseMirror, tetapi belum membuktikan bundling lokal, ukuran aset, atau pemeliharaan di repository ini.

## 3. Gap terhadap Master CMS v3.7 §5.6

| Target | Baseline | Gap |
|---|---|---|
| H1–H6 | H2/H3 pada toolbar; sanitizer mengenal H4 | H1/H5/H6 belum terbukti di editor |
| Format teks | Bold, italic, underline | Strike, sub/superscript, inline code belum tersedia |
| Tipografi | Tidak ada kontrol palet/token | Butuh token terkurasi; hindari inline style bebas |
| Paragraf/list | Alignment dan list dasar | Indent/outdent dan nested list belum terbukti |
| Undo/redo | Tidak ada kontrak history yang terlihat | History dan perlindungan perubahan tersimpan belum ada |
| Media | Gambar inline lokal | Galeri, tabel visual, video/audio aman belum tersedia |
| Layout | Tidak ada group/columns/spacer/accordion native | Butuh schema struktur dan renderer responsif |
| Workflow | Simpan per blok | Inserter/search, outline, duplicate/transform belum lengkap |
| Paste | Plain text | Aman sebagai baseline, belum rich paste tersanitasi |
| Drag/drop | Diblokir | Belum drag/drop terkontrol; jangan dibuka sebelum upload tervalidasi |
| Aksesibilitas | role=textbox dan aria-multiline | Keyboard, focus, toolbar state, screen reader belum dibuktikan |
| Browser | Belum ada bukti acceptance aktual | Risiko selection/Range lintas browser belum tertutup |

## 4. Keamanan dan integritas

Kekuatan yang wajib dipertahankan:
1. Sanitasi server-side saat simpan dan render publik.
2. Referensi gambar hanya melalui Media Library lokal.
3. Transaksi dan penguncian record media saat relasi diperbarui.
4. Paste plain text dan pemblokiran drop HTML/file eksternal.
5. Simpan eksplisit; belum ada autosave yang berisiko konflik.

Verifikasi sebelum ekspansi:
- Kelas figure harus dinormalisasi ke daftar kelas terkurasi, bukan menerima class arbitrer.
- Kebijakan URL internal/eksternal/mailto harus konsisten; tolak skema berbahaya dan protocol-relative URL.
- Sanitasi tidak boleh menghapus konten lama sah tanpa fixture legacy dan uji round-trip.
- Tabel yang diizinkan sanitizer harus memiliki renderer/CSS responsif dan header semantik.
- Output tidak boleh bergantung pada inline style yang bertentangan dengan CSP atau design system.

Butir verifikasi di atas bukan klaim bahwa semua implementasi saat ini gagal; itu adalah acceptance gate.

## 5. Evaluasi fondasi

### Native contenteditable
Ringan dan tidak menambah dependency, tetapi selection/DOM Range, operasi lintas blok, nested list, history, rich paste, dan konsistensi browser makin kompleks. Layak untuk maintenance V1, belum terbukti cocok untuk ekspansi V2.

### Quill 2
Delta, clipboard module, dan history dapat mempercepat POC. Namun figure/caption dan ID media lokal memerlukan custom blot/adapter; layout kompleks mungkin butuh ekstensi besar. Aset wajib di-vendor lokal dan versi/lisensi dikunci.

### Tiptap / ProseMirror
Schema eksplisit, ekstensi, transaksi/history, dan model dokumen lebih sesuai untuk heading, list, table, image, group, dan columns. Konsekuensinya adalah bundling ESM, schema/renderer yang disiplin, serta adapter untuk HTML legacy.

### Rekomendasi
Buat POC terisolasi untuk Tiptap/ProseMirror dan Quill 2; jangan migrasi langsung. Bandingkan lisensi/dependency tree, ukuran aset terkompresi, browser target, schema, integrasi Media Library, paste sanitasi, undo/redo, nested list/table, aksesibilitas keyboard, dan round-trip HTML legacy. Pilih setelah hasil POC terdokumentasi.

## 6. Urutan implementasi

1. Kontrak konten dan fixture legacy: inventaris tag, atribut, kelas gambar, dan relasi media. Jangan mengubah record produksi.
2. POC editor pada route/view uji non-publik atau fixture test terisolasi; aset lokal saja.
3. Schema + adapter: versi schema, HTML lama ke schema, schema ke renderer, fallback non-destruktif, migrasi idempotent.
4. Sanitizer + renderer: allowlist berdasar schema; uji XSS, URL, atribut, gambar, tabel, output publik.
5. Fitur prioritas: format lengkap, history, nested list, tabel, galeri/media; berikutnya group/columns dan workflow.
6. Acceptance: simpan → buka ulang → preview → publik; fixture legacy, XSS/URL, keyboard/accessibility, desktop/tablet/mobile, Operator/Super Admin, CI MySQL 5.7 dan MariaDB 10.4.

## 7. Acceptance gate

Teks Kaya V2 belum selesai sebelum konten legacy tetap utuh; seluruh format round-trip konsisten; referensi media tetap valid dan media terpakai tidak dapat dihapus; sanitizer menolak script/event handler/URL berbahaya/iframe bebas/style berbahaya/atribut di luar schema; undo/redo aman; keyboard dan screen reader dapat mengoperasikan editor; screenshot browser desktop/tablet/mobile tersedia; serta CI kedua database lulus.

## 8. Batas audit

Audit ini bersumber dari pembacaan statis source pada main. Tidak dilakukan browser automation, visual test, lintas browser, atau pemeriksaan isi database produksi. Ini adalah audit arah teknis dan daftar gap, bukan acceptance final.
