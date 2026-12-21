# Kontrak Konten Teks Kaya dan Fixture Legacy — v1

Tanggal: 21 Desember 2026  
Branch: main  
Acuan normatif: `docs/MASTER-CMS.md` §5.2 dan §5.6  
Status: kontrak baseline untuk kompatibilitas; bukan schema Teks Kaya V2.

## 1. Tujuan dan batas

Dokumen ini mengunci perilaku baseline Teks Kaya sebelum pemilihan/migrasi editor. Kontrak dibuat dari pembacaan `PageBlockService`, Page Editor, dan regression test yang ada. Dokumen ini tidak mengubah data produksi, tidak menambah fitur toolbar, dan tidak menganggap HTML legacy sebagai schema V2.

Semua fixture sintetis hanya boleh berada di database tes terisolasi. Jangan menyalin fixture ke seeder aplikasi atau halaman publik.

## 2. Model penyimpanan saat ini

- Satu blok native memakai `halaman_blok.jenis_blok = teks_kaya`.
- Konten disimpan sebagai fragmen HTML pada `halaman_blok.konten`.
- Referensi gambar inline dicatat pada `halaman_blok_media` sebagai satu baris per kemunculan gambar. Gambar yang sama dipakai dua kali menghasilkan dua junction.
- Saat update, transaksi mengganti konten dan seluruh junction blok secara atomik.
- Baris halaman, blok, dan file media dikunci dalam urutan yang ditetapkan service sebelum relasi ditulis.
- HTML disanitasi saat simpan dan kembali pada batas render publik.

## 3. Elemen HTML yang saat ini diizinkan

Allowlist aktual pada `PageBlockService::sanitizeRichText()`:

| Kelompok | Tag/atribut yang diizinkan |
|---|---|
| Paragraf dan pemisah | `p[align]`, `br`, `hr` |
| Format inline | `strong`, `b`, `em`, `i`, `u`, `s`, `del`, `sub`, `sup`, `code` |
| Heading | `h1[align]`, `h2[align]`, `h3[align]`, `h4[align]`, `h5[align]`, `h6[align]` |
| Struktur | `ul`, `ol`, `li`, `blockquote` |
| Tautan | `a[href|title]` |
| Tabel | `table[summary]`, `caption`, `thead`, `tbody`, `tfoot`, `tr`, `th[colspan|rowspan|scope]`, `td[colspan|rowspan]`, `colgroup`, `col[span|width]` |
| Gambar | `figure[class]`, `figcaption`, `img[src|alt|title|width|height]` |

Kelas `figure` dinormalisasi oleh service ke token terkurasi: `align-left`, `align-center`, `align-right`, `wrap-left`, `wrap-right`, `shape-left`, dan `shape-right`. Atribut style/event handler tidak termasuk kontrak.

Heading H1–H6, strike/del, sub/superscript, dan inline code kini diizinkan oleh sanitizer server dan tersedia pada toolbar native. Warna/highlight, token tipografi, schema dokumen, serta round-trip lintas browser belum tersedia; jangan menampilkan kontrolnya sebelum seluruh jalur tersambung.

## 4. Kebijakan tautan

Pra-sanitasi server menerima URL absolut HTTP/HTTPS, `mailto:`, path internal yang diawali satu slash (bukan `//`), dan fragment `#`. Skema aktif seperti `javascript:`, `data:`, `vbscript:`, protocol-relative URL, dan skema lain harus kehilangan atribut `href`. HTMLPurifier tetap menjadi lapisan sanitasi berikutnya.

Tautan relatif tanpa slash awal bukan bagian dari kontrak baseline. Jika dibutuhkan kelak, definisikan normalisasi URL internal secara eksplisit dan uji sebelum mengubah kebijakan.

## 5. Kebijakan gambar inline

- Hanya file Media Library lokal aktif dengan MIME `image/jpeg`, `image/png`, `image/gif`, atau `image/webp` yang dapat disisipkan.
- Sumber remote, data URL, file non-gambar, file terhapus, atau ID yang tidak valid dihapus dari fragmen.
- URL gambar dinormalisasi ke endpoint lokal `/media/{id}`.
- Lebar dibatasi maksimum 1080; tinggi ditentukan proporsional oleh renderer/browser dan atribut height dibuang.
- Alt text, title, caption, dan kelas alignment/wrap yang terkurasi dipertahankan sesuai allowlist.
- ID media diekstrak dari URL lokal untuk membangun junction. Junction mempertahankan jumlah kemunculan, sedangkan row lock menggunakan ID unik.
- Media yang masih direferensikan tidak boleh dihapus.

## 6. Fixture legacy minimum

Fixture regression harus mencakup sekurang-kurangnya:

1. Heading H2/H3/H4 dengan alignment sah.
2. Paragraf berisi strong, em, dan u.
3. Blockquote, unordered/ordered list, dan separator.
4. Tabel dengan thead/tbody, th scope, colspan/rowspan, caption.
5. Tautan internal path dan fragment; HTTP/HTTPS/mailto.
6. Figure berisi gambar Media Library, alt, caption, width, alignment, dan text-wrap.
7. Gambar Media Library yang sama muncul berulang; jumlah junction harus sama dengan jumlah kemunculan.
8. Sumber gambar remote/data/ID tidak valid; seluruhnya tidak boleh tampil dan tidak boleh membuat junction.
9. Payload berbahaya: script, iframe bebas, event handler, style, javascript/data/vbscript URL, protocol-relative URL.
10. HTML aman yang sudah disanitasi diproses ulang; hasil harus idempoten.
11. Konten disimpan, dibaca kembali, dipreview, lalu dirender publik tanpa kehilangan struktur yang diizinkan.

Fixture harus memakai data uji unik dan cleanup terarah; tidak boleh menghapus record yang bukan milik test.

## 7. Acceptance gate Tahap A

Tahap A dinyatakan lulus hanya bila:

- Fixture legacy di atas memiliki test yang eksplisit dan terisolasi.
- Markup sah dipertahankan dan payload aktif dibuang.
- Sanitizer idempoten.
- Relasi gambar konsisten per kemunculan, media terkunci saat dipakai, dan update tanpa gambar membersihkan junction lama.
- CI MySQL 5.7 dan MariaDB 10.4 lulus.
- Tidak ada perubahan pada data aplikasi/produksi.

Test saat ini telah menambahkan pemeriksaan round-trip sanitasi legacy (heading, format, kutipan, tabel, tautan internal), penolakan script/iframe/event/style/skema javascript, dan idempotensi. Fixture list yang belum tercakup penuh tetap menjadi backlog, bukan dianggap selesai.

## 8. Aturan transisi ke schema V2

1. Jangan mengganti HTML legacy secara massal.
2. Definisikan schema dokumen versi eksplisit dan adapter dua arah: HTML legacy → schema, schema → HTML publik.
3. Adapter wajib mempertahankan fallback HTML sumber bila node tidak dapat dipetakan tanpa kehilangan data.
4. Migrasi harus idempoten, dapat diuji pada salinan database, dan tidak menghapus konten lama.
5. Renderer publik tetap menerima konten legacy selama periode transisi.
6. Editor baru hanya boleh diaktifkan setelah save → reopen → preview → public, sanitasi, media, aksesibilitas, dan browser acceptance lulus.
7. Vendor aset editor secara lokal; jangan memuat runtime editor dari CDN.

## 9. Batas verifikasi

Kontrak ini berasal dari source code dan regression test repository. Browser acceptance, audit visual, inventaris sampel konten produksi, dan round-trip lintas browser belum dilakukan. Jangan menyatakan hal-hal tersebut lulus tanpa bukti terpisah.
