# 11 — Responsive Specification

**Versi:** 0.3.0-draft | **Status:** Perilaku responsif V1 ditetapkan sebagai baseline desain; breakpoint mengikuti Bootstrap 5 dan perlu diuji saat implementasi.

## 1. Sasaran

Management application dioptimalkan untuk desktop/laptop karena Page Editor dan pengelolaan tree memiliki kepadatan interaksi tinggi. Mobile tetap mendukung tugas inti, terutama membaca daftar, mengedit metadata/form, memeriksa status, dan tindakan publikasi yang berhak. Public website wajib mobile-first.

## 2. Breakpoint baseline

| Nama | Rentang | Mode |
|---|---|---|
| xs | < 576 px | Mobile |
| sm | 576–767 px | Mobile besar |
| md | 768–991 px | Tablet |
| lg | 992–1199 px | Desktop compact |
| xl | ≥ 1200 px | Desktop |

Mengikuti titik breakpoint Bootstrap 5; breakpoint final boleh disesuaikan setelah pengujian konten dan perangkat nyata.

## 3. Management shell

- xs/sm: sidebar menjadi drawer; topbar ringkas; satu kolom; aksi primer tetap terlihat.
- md: sidebar rail/drawer; konten satu kolom; inspector menjadi drawer.
- lg: sidebar dapat dipertahankan/collapse; daftar memperoleh toolbar penuh.
- xl: shell penuh dengan sidebar dan ruang kerja tiga area bila dibutuhkan.
- Jangan mengunci lebar minimum yang memaksa horizontal scroll seluruh aplikasi.

## 4. Modul dan komponen

| Modul | Mobile | Tablet | Desktop |
|---|---|---|---|
| Dashboard | Summary bertumpuk; pintasan prioritas | Grid 2 kolom bila cukup | Grid fleksibel |
| Page Manager | Card list; filter drawer | Table ringkas/list | Table lengkap |
| Page metadata | Form satu kolom | Form satu kolom/dua kolom terbatas | Form section dua kolom bila logis |
| Page Editor | Canvas fokus; toolbox/inspector drawer; aksi sticky | Canvas + inspector drawer | Toolbox, canvas, inspector |
| Navigation | Tree indentasi dengan tombol aksi; move dialog | Tree + panel properti | Tree + inspector |
| Object Library | Katalog/list vertikal | Katalog grid | Katalog + daftar instance |
| Object Editor | Form satu kolom; preview tab | Form + preview terpisah | Form + preview side-by-side |
| Media Library | Grid responsif/list; detail drawer | Grid 2–3 kolom | Grid/list sesuai tipe |
| Account/Settings | Form satu kolom; tabel menjadi card | Table ringkas | Table penuh |
| Public site | Single column, nav drawer | Grid adaptif | Layout sesuai konten |

## 5. Page Editor pada layar kecil

- Canvas adalah area utama; jangan mengecilkan tiga panel desktop menjadi tiga kolom sempit.
- Toolbox dibuka sebagai sheet/drawer; setelah memilih blok kembali ke canvas.
- Inspector tampil sebagai panel penuh/slide-over dan memiliki tombol kembali yang jelas.
- Toolbar simpan/preview dapat sticky tetapi tidak menutupi konten atau keyboard virtual.
- CKEditor toolbar boleh overflow/menjadi menu; fungsi format penting tetap dapat dijangkau.
- Reorder menggunakan tombol Move up/down atau dialog posisi; drag touch hanya tambahan.
- Jika editor Rich Text tidak usable pada lebar sangat sempit, arahkan ke mode fokus editor penuh, bukan menghilangkan fungsi.

## 6. Navigation tree dan tabel

- Indentasi tree dibatasi agar label tetap terbaca; tampilkan parent melalui breadcrumb/label jika kedalaman bertambah.
- Aksi tree tersedia melalui menu tombol, tidak hanya hover.
- Tabel mobile menjadi card/list untuk entitas dengan beberapa field; tabel data yang benar-benar tabular memakai scroll horizontal pada kontainer lokal.
- Kolom identitas dan status diprioritaskan; aksi tidak boleh terpotong.

## 7. Form, modal, dan target sentuh

- Form satu kolom pada mobile.
- Dialog konfirmasi menggunakan lebar viewport dengan margin; isi scroll jika panjang.
- Target sentuh disarankan minimal 44×44 CSS px.
- Field tanggal/waktu dan select harus tetap dapat digunakan dengan keyboard virtual.
- Error tidak boleh hanya ditandai warna.

## 8. Public website

- Navigasi menjadi drawer/collapse dengan label yang jelas.
- Tipografi dan line length menyesuaikan viewport.
- Gambar responsif, tidak meluber; media embed memiliki rasio dan fallback.
- Datatable menyediakan tampilan adaptif; bila perlu, setiap row menjadi card atau tabel memiliki scroll lokal.
- Grafik memiliki ukuran responsif, legenda yang dapat dibaca, dan alternatif ringkasan data.
- Kalender menyediakan tampilan daftar/agenda pada mobile bila grid bulanan tidak terbaca.
- Card Collection dan galeri mengalir satu kolom atau grid sesuai lebar.

## 9. Zoom, orientasi, dan aksesibilitas

Uji zoom browser 200%, orientasi portrait/landscape, keyboard-only, touch, screen reader pada alur utama, konten panjang, data kosong, dan error. Tidak boleh ada fungsi inti yang hilang hanya karena orientasi.

## 10. Acceptance

- Tidak ada horizontal overflow pada shell utama pada viewport target.
- Kontrol utama tidak terpotong/tertutup.
- Page Editor tetap dapat menambah, mengubah, menyimpan, dan mengurutkan blok tanpa drag.
- Navigation tree tetap dapat dipindah/diurutkan tanpa drag.
- Form dan dialog dapat digunakan dengan keyboard virtual.
- Public content terbaca tanpa zoom horizontal.
