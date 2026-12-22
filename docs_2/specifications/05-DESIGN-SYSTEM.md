# 05 — Design System

**Status:** Kerangka; token dan komponen visual belum ditetapkan.

## 1. Tujuan
Menjadi sumber tunggal token visual, komponen UI, dan aturan penggunaan.

## 2. Token yang perlu didefinisikan
- warna brand, semantic, surface, border, text, focus, overlay;
- tipografi: keluarga, ukuran, weight, line-height;
- spacing scale;
- radius;
- elevation/shadow;
- ukuran ikon;
- breakpoint dan container;
- motion/duration/easing;
- z-index layer.

Nilai token tidak boleh diisi berdasarkan tebakan atau preferensi AI tanpa review.

## 3. Komponen yang perlu diinventarisasi
Button, link, input, textarea, select, checkbox, radio, switch, date/time picker bila diperlukan, badge, alert, toast, card, table, pagination, tabs, breadcrumb, dropdown, modal, drawer, tooltip, empty state, skeleton, dan navigation.

Komponen final mengikuti requirement.

## 4. Kontrak komponen
Setiap komponen memiliki:
- tujuan dan kapan digunakan;
- varian dan ukuran;
- state;
- aturan konten;
- aksesibilitas;
- responsivitas;
- contoh penggunaan benar/salah;
- status implementasi dan acceptance.

## 5. Aturan
- Jangan membuat variasi visual baru jika token/komponen yang ada mencukupi.
- Jangan menggunakan warna semantik untuk dekorasi.
- Fokus keyboard harus terlihat.
- Kontras dan ukuran target sentuh harus diuji.
- Hindari animasi yang mengganggu; hormati reduced motion.

## 6. Keputusan tertunda
Brand palette, typography, icon set, framework komponen, tema, dan design reference belum ditetapkan.
