# 08 — Dependency Register

**Versi:** 0.3.0-draft | **Tanggal:** 22 Desember 2026  
**Status:** Register kandidat berdasarkan arah produk. Tidak menyatakan package telah dipasang. Versi, lisensi, maintenance, kompatibilitas, dan security advisory perlu diverifikasi sebelum lock produksi.

## 1. Status
- **Disetujui sebagai arah/kandidat:** nama dan fungsi dipilih pada diskusi produk; detail teknis belum final.
- **Kandidat:** perlu evaluasi.
- **Internal:** dibangun sebagai bagian aplikasi, bukan package pihak ketiga.
- **TBD:** belum dipilih.

## 2. Register

| ID | Dependency/layanan | Fungsi | Kategori | Versi | Lisensi/risiko | Status |
|---|---|---|---|---|---|---|
| DEP-001 | Editor.js | Page Builder berbasis blok | Frontend editor | TBD | Verifikasi lisensi tiap tool | Arah disetujui |
| DEP-002 | CKEditor 5 | Rich Text dalam blok Teks Kaya | Frontend editor | TBD | Gate lisensi GPL/commercial dan plugin; risiko tinggi | Arah disetujui |
| DEP-003 | Bootstrap 5 | UI dasar, accordion, layout komponen | Frontend UI | TBD | Verifikasi lisensi dan asset | Kandidat disetujui |
| DEP-004 | SortableJS | Reorder Navigation dan item umum | Frontend interaction | TBD | Verifikasi lisensi/maintenance | Arah disetujui |
| DEP-005 | Tabulator | Datatable dan daftar dokumen | Frontend data UI | TBD | Verifikasi edisi/fitur berlisensi | Kandidat disetujui |
| DEP-006 | Chart.js | Grafik | Frontend visualization | TBD | Verifikasi lisensi/adapter data | Kandidat disetujui |
| DEP-007 | CountUp.js | Animasi angka Statistik | Frontend visualization | TBD | Reduced-motion dan lisensi | Kandidat disetujui |
| DEP-008 | FullCalendar | Tampilan Kalender | Frontend calendar | TBD | Verifikasi core vs plugin premium | Kandidat disetujui |
| DEP-009 | Google API Client for PHP | Google Drive API server-side | Backend integration | TBD | API terms, quota, OAuth/service account | Kandidat disetujui |
| DEP-010 | PhotoSwipe | Galeri foto | Frontend gallery | TBD | Verifikasi lisensi/versi | Kandidat disetujui |
| DEP-011 | iFrame Resizer | Ukuran iframe Embed Internal | Frontend integration | TBD | Bukan kontrol SSRF; origin validation wajib | Kandidat disetujui |
| DEP-012 | HTMLPurifier | Sanitasi HTML server-side | Backend security | TBD | Verifikasi maintenance/config allowlist | Kandidat disetujui |
| DEP-013 | Embed HTML Bridge | Adapter internal penyajian Embed HTML | Internal | N/A | Threat model dan isolasi wajib | Internal |
| DEP-014 | PDF.js | Preview PDF | Frontend document | TBD | Verifikasi worker/build/batas file | Kandidat disetujui |
| DEP-015 | GLightbox | Presentasi media Video Gallery | Frontend media | TBD | Verifikasi lisensi/aksesibilitas | Kandidat disetujui |
| DEP-016 | YouTube IFrame Player API | Pemutar YouTube | External API | API version | YouTube API Terms dan privacy policy | Kandidat disetujui |
| DEP-017 | Swiper.js | Slider Testimoni/Card Collection | Frontend interaction | TBD | Bundle size/reduced motion | Kandidat disetujui |
| DEP-018 | Editor.js tools | Tools blok yang dibutuhkan | Frontend editor | TBD | Verifikasi tiap tool terpisah | Kandidat |
| DEP-019 | Backend framework | Routing, auth, validation, persistence | Runtime | TBD | Menunggu TDR | TBD |
| DEP-020 | Relational database | Data inti dan transaksi | Database | TBD | Menunggu TDR | TBD |
| DEP-021 | Frontend build tool | Build asset/editor | Build | TBD | Menunggu TDR | TBD |
| DEP-022 | Test/static-analysis toolchain | Test, lint, static analysis | Quality | TBD | Menunggu stack | TBD |
| DEP-023 | Storage provider/adapter | Penyimpanan media | Infrastructure | TBD | Menunggu hosting/biaya/backup | TBD |

## 3. Pemetaan 14 jenis Objek

| Jenis Objek | Dependency |
|---|---|
| CTA Button | Bootstrap 5 |
| Datatable | Tabulator |
| Grafik | Chart.js |
| Statistik | CountUp.js |
| Kalender | FullCalendar |
| Album Foto Google Drive | Google API Client for PHP + PhotoSwipe |
| Embed Internal | iFrame Resizer + URL allowlist internal |
| Embed HTML | HTMLPurifier + Embed HTML Bridge internal |
| FAQ / Tanya Jawab | Bootstrap 5 Accordion |
| Document Library | Tabulator + PDF.js |
| Video / Video Gallery | GLightbox + YouTube IFrame Player API |
| Pengumuman | Bootstrap 5 |
| Testimoni / Ulasan | Swiper.js |
| Card Collection | Bootstrap 5 + Swiper.js |

## 4. Kebijakan verifikasi
1. Catat URL sumber resmi, tanggal pemeriksaan, versi stabil, lisensi, advisories, dan status maintenance.
2. Pin versi dan commit lockfile; jangan menggunakan versi dari ingatan.
3. Periksa package transitive dan jalankan dependency audit.
4. Self-host asset hasil build bila lisensi mengizinkan; CDN tidak boleh menjadi runtime wajib tanpa evaluasi.
5. Lazy-load dependency per halaman/jenis Objek jika memungkinkan.
6. CKEditor 5 tidak boleh dipasang/dirilis sebelum model lisensi dan plugin yang dibutuhkan dipastikan.
7. Editor.js mengelola blok; SortableJS mengelola tree/item terpisah. Tidak ada dua library mengendalikan elemen yang sama.

## 5. Sumber dan batas
Pemetaan DEP-001–DEP-018 berasal dari Catatan_siANJING_ke-2.md §§2, 10–15 dan persetujuan arah dependency pada 22 Desember 2026. Versi, lisensi, maintenance, kompatibilitas, pemasangan, dan pengujian belum diverifikasi. Teknologi PPID tidak otomatis diwariskan.
