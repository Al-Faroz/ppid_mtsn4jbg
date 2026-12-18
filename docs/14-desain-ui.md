> **ARSIP SPESIFIKASI v2.4:** Dokumen ini dipertahankan untuk riwayat dan bahan audit. Jika berbeda dengan [MASTER-CMS-v3.0.md](MASTER-CMS-v3.0.md), Master v3.0 yang berlaku. Jangan implementasikan ketentuan di sini tanpa rekonsiliasi terhadap v3.0.

# 14 — Desain & UI

> Versi 2.4 · Palet mengikuti referensi screenshot portal yang diberikan pemilik. Logo/favikon mandiri masih menunggu (OQ-23); warna dikelola melalui token/swatches agar mudah disesuaikan.

## 14.1 Prinsip

- Terpercaya, bersih, mudah dibaca: situs layanan informasi publik, bukan situs promosi.
- Konten dulu: teks, tabel, dan dokumen mudah ditemukan; hiasan seminimal mungkin.
- Mobile-first; kontras minimal WCAG AA; touch target ≥ 44 px.

## 14.2 Token Desain (CSS variables)

```css
:root {
  --ppid-primary: #1B6B4A;      /* kontras ≥ 6,4:1 di atas putih */
  --ppid-primary-dark: #0F4A33;
  --ppid-primary-soft: #E6F2EC;
  --ppid-accent: #C9A227;       /* hanya dekorasi; bukan warna teks di atas putih */
  --ppid-text: #1F2933;
  --ppid-muted: #52606D;
  --ppid-bg: #F6F8F7;
  --ppid-surface: #FFFFFF;
  --ppid-border: #D9E2DC;
  --ppid-radius: .75rem;
  --ppid-shadow: 0 1px 3px rgba(15,74,51,.08), 0 4px 12px rgba(15,74,51,.06);
  --bs-primary: var(--ppid-primary);      /* sambungkan ke Bootstrap 5 */
  --bs-link-color: var(--ppid-primary);
}
```

Tipografi: font sistem (`system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif`), body 16 px, line-height 1.6; judul halaman `h1` 1.75–2.25 rem, bagian `h2` 1.375 rem. Font kustom (jika diinginkan) dihosting lokal (`assets/fonts/`), bukan CDN. Dukung tema gelap tidak diperlukan pada v1.

## 14.3 Kerangka Frontend

```
┌───────────────────────────────────────────────────────────────┐
│ Header: [Logo] MTsN 4 Jombang · PPID            [ Cari…   🔍 ]│
├───────────────────────────────────────────────────────────────┤
│ Navbar: Beranda | Profil ▾ | Daftar Informasi ▾ | Informasi   │
│         Publik ▾ | Regulasi | Layanan Informasi ▾ | Standar   │
│         Layanan ▾ | Kontak dan Fasilitas ▾   (hamburger di HP)│
├───────────────────────────────────────────────────────────────┤
│ Breadcrumb  ›  Judul Halaman                                  │
│ Pengantar (halaman.ringkasan)                                 │
│ [objek 1] [objek 2] …  (urutan dari referensi)                │
├───────────────────────────────────────────────────────────────┤
│ Footer: alamat · telepon · email · sosial media               │
│ Baris kredit: "By : LemahTeles @2026" (Setting footer_kredit) │
└───────────────────────────────────────────────────────────────┘
```

### Beranda (slot tetap) — **Opsi B dipilih** (16 Des 2026)

```
┌ HERO (latar gradasi hijau muda + titik dekor) ──────────────────────────┐
│ [badge] Informasi Publik Madrasah        ┌ Panel statistik SAPA ──────┐ │
│ H1 (Setting hero_judul)                  │ Statistik Madrasah · SAPA  │ │
│ Teks hero (Setting hero_teks)            │ bar gradasi + nilai ×4     │ │
│ [Tombol 1 primer] [Tombol 2 outline]     └─ (kartu hijau tua di       │ │
│ Telusuri berdasarkan sifat informasi:       belakang) ── chip "Data   │ │
│ (chip dari kategori_data aktif)             per {tanggal sinkron}" ───┘ │
├ BERITA TERBARU (WP) — latar putih→abu: grid 1/2/3 kolom; kartu: gambar  │
│   + chip tanggal, judul, ringkasan, "Baca di portal ↗"; kanan atas      │
│   "Lihat semua berita di portal ↗"; keterangan "Sumber: Portal Berita   │
│   Madrasah"                                                             │
├ CTA SAPA — pita gradasi hijau tua + ikon + tombol putih                 │
└ FOOTER — gradasi hijau tua, garis emas atas, baris kredit               ┘
```

Catatan implementasi:
- Chip "Telusuri…" **tidak di-hardcode**: dibuat dari `kategori_data` aktif (R-01), tautan ke halaman terkait.
- Tombol hero 1 dan 2: label dan URL dari Pengaturan Beranda (`hero_tombol1_*`, `hero_tombol2_*`); tombol 1 default memfokuskan kotak pencarian, tombol 2 default ke halaman 6.A.
- Panel statistik: metrik `tampil_beranda` (maks 4–5), bar mengikuti nilai relatif; teks "Data per …" dari `sapa_metrik.disinkron_pada`.
- Referensi visual: kanvas desain Beranda (artboard "Opsi B"): https://claude.ai/artifact/BrD9XVt9Zv4r1hdQCQwhjz

## 14.4 Komponen

| Komponen | Aturan tampilan |
|---|---|
| Datatable | Header lengket, zebra halus, filter tahun + kategori di atas, scroll horizontal di mobile; tombol "Unduh"/"Lihat" 44 px |
| Kartu post | Gambar 16:9 (placeholder bila kosong), judul 2 baris maks, tanggal, tautan ke WP |
| Tombol CTA | Primary solid; ikon "keluar" bila link eksternal |
| Tab/Accordion | Tab di desktop, accordion di mobile |
| Kalender | FullCalendar di desktop; daftar kronologis di mobile |
| Struktur Organisasi | Gambar resmi dengan alt text; bila belum tersedia, empty state. Tidak ada bagan otomatis/tree |
| Grafik | Pilihan batang/garis/pie, label dan nilai dimasukkan manual; pilihan warna dari palet desain; legenda dan label tetap terbaca |
| Number Card Content | Label, nilai, satuan/keterangan, ikon opsional dan warna kartu dari palet desain |
| Footer | Latar hijau tua; baris bawah terpusat berisi kredit persis: **By : LemahTeles @2026** (dari Setting `footer_kredit`, tampil di semua halaman) |
| Empty state | Ikon + kalimat informatif ("Belum ada dokumen untuk tahun ini") |
| Error link Drive | Kartu ramah: "Dokumen sementara tidak dapat dibuka" + hubungi admin |
| Halaman 403/404/500 | Bertema situs, tombol kembali ke beranda |

## 14.5 Struktur Menu Admin (Sneat Free)

| Grup | Isi | Peran |
|---|---|---|
| Dashboard | Ringkasan jumlah halaman, item, draft, "Belum diverifikasi", status sinkron WP/SAPA | Semua |
| Konten | Halaman · Objek · Item Konten · Struktur Organisasi · Belum Diverifikasi | Semua |
| Taxonomy | Kategori Data · Tahun | Semua |
| Beranda | Pengaturan Beranda | Semua |
| Integrasi | WordPress (sinkron + log) · SAPA (metrik, sinkron, log) | Semua; metrik SAPA: Super Admin |
| Navigasi | Menu & Sub Menu · Redirect | Super Admin |
| Pengaturan | Umum · Sosial Media · Link Eksternal · WordPress · SAPA · SEO | Super Admin |
| Sistem | User · Activity Log · Backup | Super Admin |

Pola halaman admin: judul + tombol aksi di kanan atas; tabel server-side dengan filter "Tampilkan yang terhapus"; form dua kolom di desktop, satu kolom di mobile; konfirmasi untuk hapus; toast untuk hasil aksi.

### Editor Halaman dan Pustaka Objek

- Halaman adalah kontainer seperti Page/Post WordPress. Editor menyajikan judul/pengantar dan susunan blok; Jenis Konten lama tidak diminta dan tidak membatasi pilihan.
- Konten Teks Kaya menjadi cara dasar mengisi halaman. Tombol **Tambah Objek** memberi dua tindakan: buat instance baru atau pilih instance reusable yang sudah ada. Objek dapat diurutkan, diedit, dilepas dari Halaman, diaktifkan/nonaktifkan, dan dikonfigurasi lewat field khusus.
- Pustaka `/manager/objek` memiliki tab per jenis: Datatable, Grafik, Number Card Content, Kalender, Teks/Gambar/Tombol. Tiap tab menyediakan cari, tambah, edit dan indikator jumlah Halaman pemakai. Tampilkan peringatan sebelum menyimpan edit yang mengubah instance reusable.
- Datatable memakai form koleksi: nama (mis. “Daftar Pengumuman”), profil **dengan dokumen**/**tanpa dokumen**, kategori/tahun, aksi baris, pencarian dan kolom. Profil dengan dokumen mewajibkan satu file pada setiap item publish; profil tanpa dokumen menyembunyikan isian file. Tampilan tetap tabel, tanpa pilihan tabel/daftar.
- Grafik mempunyai field manual sesuai jenis grafik (batang/garis/pie), label kategori, nilai, judul, dan palet warna. Number Card Content mempunyai label, nilai, satuan/keterangan dan pilihan palet warna. SAPA tidak menjadi sumber data untuk blok halaman.
- Warna dipilih dari swatch bernama, selaras dengan referensi visual portal madrasah: forest/emerald green, teal, mint, gold, dan putih. Gold hanya aksen; antarmuka tidak meminta kode HEX bebas. Grafik boleh memakai palet multiwarna, sementara Number Card memilih warna latar/kartu. Kontras teks dijaga. Nilai awal palet: forest `#064F43`, emerald `#0B815C`, teal `#1D8678`, mint `#B7E6CF`, gold `#F3C431`, putih `#F8FCFA`; sesuaikan saat implementasi visual.
- Gambar Struktur Organisasi adalah aset resmi yang diunggah; bila belum ada, tampilkan empty state dan jangan mengarang isi.

## 14.6 Aksesibilitas Minimal

- `alt` pada semua gambar bermakna; `aria-label` pada tombol ikon.
- Fokus keyboard terlihat; urutan tab logis; navigasi dropdown dapat dioperasikan keyboard.
- Tabel memakai `<th scope>`; iframe Drive diberi `title`.
- Tidak mengandalkan warna saja untuk status.

## 14.7 Aset yang Masih Dibutuhkan (OQ-23)

- [ ] Logo (PNG/SVG) dan favicon.
- [x] Referensi warna dan arah visual: screenshot portal madrasah yang diberikan pemilik.
- [ ] Logo/favikon mandiri berkualitas tinggi untuk header dan metadata browser.
- [x] Font sistem; font kustom tidak diperlukan.
- [ ] Apakah ingin font kustom (dihosting lokal)?

## 14.8 Kedalaman Visual (agar tidak tampak flat)

| Elemen | Aturan |
|---|---|
| Bayangan kartu | Dua lapis: `0 1px 2px rgba(15,74,51,.06), 0 10px 28px rgba(15,74,51,.10)` + border tipis `#D9E2DC` |
| Radius | Kartu 16 px, tombol 10 px, pita CTA 20 px |
| Latar hero | Gradasi radial hijau (kanan atas) + emas lembut (kiri bawah) di atas dasar `#EEF6F1 → #F6F8F7`; pola titik dan lingkaran dekoratif (`aria-hidden`) |
| Tombol primer | Gradasi `#23805A → #1B6B4A`, bayangan berwarna, highlight tipis di tepi atas |
| Aksen emas `#C9A227` | Hanya dekorasi (garis atas header/footer, penanda judul bagian, titik badge); bukan warna teks |
| Header | Garis gradasi 4 px di paling atas + bayangan halus; menu aktif berlatar pil hijau muda |
| Gambar berita | Gradasi hijau muda + ikon; chip tanggal putih di sudut |
| Ikon | SVG garis (stroke 2), dekoratif diberi `aria-hidden` |
| Aksesibilitas | Semua teks tetap ≥ 4,5:1; dekorasi tidak membawa informasi |
