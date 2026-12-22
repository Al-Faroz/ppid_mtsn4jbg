# 05 — Information Architecture

**Versi:** 0.3.0-draft | **Status:** IA V1 dirumuskan berdasarkan 14 jenis Objek, role, dan pemisahan Page/Navigation.

## 1. Prinsip struktur

- Struktur navigasi CMS adalah struktur modul pengelola; jangan disamakan dengan Menu/Submenu website publik.
- Page Manager dan Navigation Manager terpisah.
- Object Library memiliki katalog jenis dan daftar instance.
- Menu/Submenu publik dapat menunjuk ke Page, internal URL, atau external URL; Menu parent boleh tanpa target. Page tidak wajib berada di menu.
- Menu pengelola ditampilkan sesuai permission, tetapi backend tetap menegakkan akses.

## 2. Sitemap management

```mermaid
flowchart TD
  A["Login"] --> B["Management Shell"]
  B --> C["Dashboard"]
  B --> D["Pages"]
  D --> D1["Page List"]
  D1 --> D2["Create / Edit Metadata"]
  D2 --> D3["Page Editor"]
  D3 --> D4["Preview — saved Draft only"]
  D --> D6["SEO Metadata"]
  D3 --> D5["Publish / Unpublish"]
  B --> E["Navigation"]
  E --> E1["Menu & Submenu Tree"]
  E1 --> E2["Node Properties / Destination"]
  B --> F["Objects"]
  F --> F1["Object Type Catalog"]
  F --> F2["Object Instance List"]
  F2 --> F3["Object Editor / Preview"]
  B --> G["Media"]
  G --> G1["Media List / Upload"]
  G1 --> G2["Media Detail / Usage"]
  B --> T["Trash"]
  T --> T1["Restore / Permanent Purge"]
  B --> H["Settings"]
  H --> H1["Accounts & Roles"]
  H --> H2["Integrations"]
  H --> H3["Site Settings"]
  H --> H4["Audit Log"]
```

**Permission:** Dashboard/Pages/Navigation/Objects/Media sesuai role; Settings dan seluruh subfitur administratif hanya Administrator Sistem pada baseline role matrix.

## 3. Katalog Object Library

1. CTA Button
2. Datatable
3. Grafik
4. Statistik
5. Kalender
6. Album Foto Google Drive
7. Embed Internal
8. Embed HTML
9. FAQ / Tanya Jawab
10. Document Library / Pustaka Dokumen
11. Video / Video Gallery
12. Pengumuman / Announcement
13. Testimoni / Ulasan
14. Card Collection / Kumpulan Kartu

Katalog jenis adalah entry point untuk membuat instance. Instance yang dibuat dari Library tidak otomatis ditempatkan ke Page.

## 4. Struktur navigasi publik

```mermaid
flowchart TD
  P["Public Website"] --> H["Header / Brand"]
  H --> N["Active Navigation"]
  N --> M["Menu"]
  M --> S["Submenu (optional)"]
  P --> C["Page Route / Slug"]
  C --> T["Page Title & Metadata"]
  T --> B["Ordered Page Blocks"]
  B --> R["Rich Text Block"]
  B --> O["Object Placement"]
  O --> OR["Object Renderer"]
  P --> F["Footer"]
  P --> E["404 / unavailable"]
```

Navigation hanya menampilkan node aktif yang memiliki tujuan valid; Menu parent boleh menjadi grouping node tanpa target. Page target harus Terbit. Page dapat dibuka melalui URL yang sah walaupun tidak berada pada menu.

## 5. Pola jalur pengguna

- **Create Page:** Dashboard → Pages → Page List → Create → Metadata → Editor.
- **Edit Page:** Pages → Page List → Editor → Save/Preview/Publish.
- **Navigation:** Dashboard → Navigation → Tree → Node Properties → Save.
- **Reusable Object:** Dashboard → Objects → Type Catalog → Instance List → Create/Edit → Preview.
- **Place Object:** Pages → Editor → Add Object → Select/Create Instance → Save.
- **Media:** Dashboard → Media → Upload/Select → Inspect Usage.
- **Admin:** Dashboard → Settings → Accounts/Roles/Integrations/Audit.

## 6. Search, breadcrumb, and cross-link

- Search Page mencari judul/slug; search Object mencari nama/jenis; search Media mencari nama/metadata.
- Cross-link dari Navigation ke Page membuka pemilih Page; dari Page Editor ke Object membuka picker Library.
- Object detail menautkan halaman pemakai; Media detail menautkan objek/page yang menggunakan.
- Breadcrumb hanya merepresentasikan lokasi di management app, bukan struktur URL publik.

## 7. Acceptance

Pengguna dapat membedakan Page, Navigation, Object Instance, Placement, dan Media; menemukan modul melalui shell; serta memahami hubungan reusable object dengan halaman tanpa menganggap menu sebagai parent konten.
