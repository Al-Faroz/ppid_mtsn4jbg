# 05 — Design System

**Versi:** 0.3.0-draft | **Status:** Baseline token dan komponen usulan untuk prototyping; identitas brand final belum ditetapkan.

## 1. Prinsip sistem desain

- Satu sumber token; jangan hardcode warna/spacing di komponen.
- Pisahkan token brand, semantic, dan component.
- Gunakan Bootstrap 5 sebagai fondasi grid/utilitas yang telah menjadi arah dependency; komponen khusus CMS LT mengikuti token ini.
- Hindari ketergantungan visual pada JavaScript; komponen dasar tetap berfungsi dengan HTML/CSS.
- Setiap komponen memiliki state, keyboard contract, dan responsive behavior.
- Jangan membuat data contoh produksi untuk mengisi komponen.

## 2. Token warna — baseline netral usulan

Nilai berikut adalah titik awal desain, bukan warna brand final. Warna brand dapat diganti tanpa mengubah nama semantic token.

| Token | Nilai awal | Penggunaan |
|---|---|---|
| color.brand.700 | #1D4ED8 | Aksi primer/brand |
| color.brand.800 | #1E40AF | Hover primer |
| color.brand.100 | #DBEAFE | Surface brand lembut |
| color.text.primary | #172033 | Teks utama |
| color.text.secondary | #526078 | Teks sekunder |
| color.surface.canvas | #F6F8FC | Latar aplikasi |
| color.surface.panel | #FFFFFF | Card/form/panel |
| color.border.default | #DCE2EA | Garis batas |
| color.focus | #2563EB | Focus ring |
| color.success | #15803D | Status sukses |
| color.warning | #A16207 | Peringatan |
| color.danger | #B91C1C | Aksi/status berbahaya |
| color.info | #0369A1 | Informasi |

Semua kombinasi teks/latar harus diuji kontras WCAG 2.2 AA; nilai token bukan bukti otomatis lolos kontras.

## 3. Tipografi

Baseline usulan: system font stack untuk performa dan fallback yang baik.
- Display/page title: 28–32 px desktop, 24–28 px mobile, weight 600–700.
- Heading section: 20–24 px, weight 600.
- Subheading: 16–18 px, weight 600.
- Body: 14–16 px, line-height 1.5.
- Helper/caption: minimum 12–13 px dengan kontras yang memadai.
- Monospace untuk slug, ID teknis, dan nilai kode.

Jangan memakai terlalu banyak ukuran/weight. Panjang baris teks baca publik disarankan 60–80 karakter.

## 4. Spacing, radius, elevation

| Token | Nilai |
|---|---:|
| space.1 | 4 px |
| space.2 | 8 px |
| space.3 | 12 px |
| space.4 | 16 px |
| space.5 | 20 px |
| space.6 | 24 px |
| space.8 | 32 px |
| space.10 | 40 px |
| radius.sm | 4 px |
| radius.md | 8 px |
| radius.lg | 12 px |
| radius.pill | 999 px |
| shadow.1 | 0 1px 2px rgba(16,24,40,.06) |
| shadow.2 | 0 4px 12px rgba(16,24,40,.08) |
| shadow.3 | 0 12px 28px rgba(16,24,40,.12) |

Gunakan border sebelum shadow; elevation hanya untuk hierarki interaksi.

## 5. Grid dan breakpoint usulan

| Token | Rentang viewport | Perilaku |
|---|---|---|
| bp.sm | < 576 px | Mobile, satu kolom |
| bp.md | 576–767 px | Mobile besar/small tablet |
| bp.lg | 768–991 px | Tablet, sidebar drawer/rail |
| bp.xl | 992–1199 px | Desktop compact |
| bp.2xl | ≥ 1200 px | Desktop luas |

Breakpoint mengikuti baseline Bootstrap 5 dan dapat disesuaikan setelah wireframe diuji. Jangan membuat desain hanya untuk satu lebar layar.

## 6. Komponen dan varian

| Komponen | Varian/state minimum | Aturan |
|---|---|---|
| Button | primary, secondary, outline, danger, ghost; default/hover/focus/disabled/loading | Satu primary per konteks |
| Icon button | default/hover/focus/disabled | Wajib accessible label/tooltip |
| Text input | default/focus/filled/error/disabled | Label permanen, helper/error |
| Select | default/open/selected/error/disabled | Keyboard operable |
| Checkbox/radio/switch | checked/unchecked/focus/disabled | Label dapat diklik |
| Badge | neutral, success, warning, danger, info | Status tidak hanya warna |
| Alert | info, success, warning, danger | Pesan dan tindakan bila perlu |
| Card | default/interactive/selected | Jangan seluruh card clickable bila ada nested action |
| Table/list | default/loading/empty/error/selected | Header dan aksi jelas |
| Tabs | default/active/disabled | Untuk panel setara, bukan navigasi utama |
| Breadcrumb | default/current | Item aktif tidak link |
| Modal/drawer | open/close/loading | Focus trap dan restore |
| Toast | success/error/info | Tidak menjadi satu-satunya error feedback |
| Empty state | first-use/filtered/error | Jujur, beri langkah berikutnya |
| Skeleton | loading | Bentuk mendekati konten, bukan animasi berlebihan |
| Tree item | selected/expanded/dragging/disabled | Alternatif keyboard/tombol |
| Editor block | idle/selected/invalid/saving | Fokus dan toolbar kontekstual |

## 7. Ikon dan ilustrasi

- Gunakan satu icon set konsisten; pilih ikon yang maknanya umum dan sertai label untuk aksi penting.
- Hindari emoji sebagai ikon antarmuka.
- Ilustrasi hanya bila membantu memahami empty/error state; tidak boleh menggantikan instruksi.
- Logo/brand asset menunggu file resmi pemilik.

## 8. Motion dan layer

- Durasi mikro-interaksi 120–200 ms; transisi panel 180–240 ms sebagai baseline.
- Hormati prefers-reduced-motion; nonaktifkan animasi non-esensial.
- Z-index berjenjang: base, sticky, dropdown, overlay, modal, toast. Nilai teknis ditetapkan satu token map.
- Jangan memakai animasi untuk menyamarkan loading atau perubahan status.

## 9. Dark mode

Dark mode tidak termasuk baseline V1 sampai ada keputusan kebutuhan. Token semantic harus dirancang agar tema tambahan kelak tidak memerlukan perubahan komponen.

## 10. Governance

Perubahan token/komponen harus memperbarui dokumen ini dan contoh pemakaian. Setiap komponen baru wajib menyatakan tujuan, varian, state, keyboard, responsive, dan acceptance. Nilai warna/font masih usulan; jangan mengklaim sebagai brand identity yang telah disetujui.
