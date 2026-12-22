# Technology Decisions

**Versi:** 0.3.0-draft — 22 Desember 2026  
Stack backend/database belum ditetapkan. Proposed adalah rekomendasi rancangan, bukan persetujuan pemilik atau bukti package terpasang.

## TDR-001 — Editor blok dan Rich Text
- Status: **Accepted as product direction**
- Keputusan: Editor.js untuk Page Builder; CKEditor 5 untuk Rich Text di blok Teks Kaya.
- Versi dan compatibility: TBD; belum diuji pada CMS LT.
- Lisensi: CKEditor 5 wajib gate pemeriksaan GPL/commercial terms dan lisensi tiap plugin.
- Sumber: Catatan_siANJING_ke-2.md §2 dan persetujuan pemilik.

## TDR-002 — Drag-and-drop
- Status: **Accepted as product direction**
- Keputusan: SortableJS untuk tree/item ordering umum; Editor.js tetap mengelola bloknya sendiri.
- Versi/lisensi/compatibility: TBD.
- Sumber: Catatan_siANJING_ke-2.md §14 dan persetujuan pemilik.

## TDR-003 — Mapping dependency 14 Objek
- Status: **Accepted as candidate mapping; verification pending**
- Keputusan: gunakan mapping pada Dependency Register sebagai baseline kandidat.
- Batas: bukan persetujuan versi final, lisensi, instalasi, atau fitur premium.
- Sumber: persetujuan arah dependency pada 22 Desember 2026.

## TDR-004 — Backend framework
- Status: **Proposed**
- Kandidat: CodeIgniter 4, Laravel, framework PHP lain.
- Rekomendasi: evaluasi CI4 dan Laravel dengan PoC yang sama: auth/permission dua role, Page + Page Block transaction, upload/storage adapter, Editor.js integration, dan public renderer.
- Jangan memilih CI4 hanya karena CMS PPID menggunakannya; CMS LT proyek terpisah.
- Versi, lisensi, support window, security advisory, dan compatibility perlu diverifikasi pada saat PoC.
- Keputusan final: **Belum diputuskan pemilik**.

## TDR-005 — Database relasional
- Status: **Proposed**
- Kandidat: PostgreSQL; MySQL 8.x/MariaDB LTS.
- Kriteria: FK, transaksi, unique constraint, JSON, indexing, backup/restore, hosting, dan kompetensi operasional.
- Rekomendasi awal: evaluasi PostgreSQL dan MySQL/MariaDB melalui migration/transaction/JSON/backup PoC; jangan memilih berdasarkan fitur JSON saja.
- Versi dan engine final TBD.
- Keputusan final: **Belum diputuskan pemilik**.

## TDR-006 — Frontend build
- Status: **Proposed**
- Rekomendasi: JavaScript/TypeScript modular dengan Vite atau bundler yang didukung framework; asset dibangun lokal. Tidak perlu SPA penuh untuk website publik.
- Versi/lisensi/compatibility TBD.

## TDR-007 — Public rendering
- Status: **Proposed**
- Rekomendasi: server-side rendering dari Page/Block/Object domain; JavaScript hanya enhancement untuk Objek interaktif. Preview memakai renderer sama dalam mode draft terproteksi.
- Alasan: SEO, aksesibilitas, dan konten dasar tetap tersedia tanpa JS.

## TDR-008 — Media storage
- Status: **Proposed**
- Kandidat: local persistent storage; S3-compatible object storage.
- Rekomendasi: Storage Adapter; pilih provider berdasarkan hosting, biaya, backup, akses publik/private.
- Provider final TBD.

## TDR-009 — Hosting dan web server
- Status: **TBD**
- Kandidat: VM, shared hosting yang memenuhi kebutuhan, container, atau platform managed.
- Keputusan menunggu informasi hosting, domain, akses, budget, backup, dan operasional.

## Gerbang verifikasi
Sebelum TDR berubah menjadi Verified/Accepted: sumber resmi dan tanggal dicatat; support/security/license diperiksa; PoC auth, transaction, media, editor, renderer, migration dijalankan; biaya dan risiko dicatat; keputusan framework/database/hosting dimintakan persetujuan pemilik.
