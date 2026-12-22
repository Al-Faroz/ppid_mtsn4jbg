# Test Case Register — CMS LT

**Versi:** 0.3.0-draft | **Status:** Register skenario V1; semua test Not Ready sampai implementasi tersedia.  
P0 = blocker release; P1 = high; P2 = medium. Hasil aktual dan bukti hanya diisi setelah eksekusi.

## 1. Register

| Test ID | Requirement / AC | Modul | Skenario dan hasil yang diharapkan | Tipe | Prioritas | Status |
|---|---|---|---|---|---|---|
| TC-AUTH-001 | FR-001, AC-001 | Identity | Login valid membuat session dan dashboard sesuai permission | Integration/E2E | P0 | Not Ready |
| TC-AUTH-002 | FR-001, AC-001 | Identity | Kredensial salah/nonaktif ditolak generik; tidak ada session | Security | P0 | Not Ready |
| TC-AUTH-003 | TH-01 | Identity | Login berulang dibatasi; event tercatat tanpa password | Security | P1 | Not Ready |
| TC-AUTH-004 | TH-02 | Identity | Session ID berubah setelah login dan privilege change | Security | P0 | Not Ready |
| TC-AUTH-005 | TH-02 | Identity | Logout menginvalidasi session lama | Security/E2E | P0 | Not Ready |
| TC-AUTH-006 | TH-03 | Identity | Mutasi tanpa CSRF token valid ditolak | Security | P0 | Not Ready |
| TC-AUTH-007 | AC-002, AC-003 | Identity | Pengelola Konten tidak dapat mengelola akun, role, permission, settings | Authorization | P0 | Not Ready |
| TC-AUTH-008 | TH-04 | Identity | Endpoint langsung tanpa permission memberi 403; data tidak berubah | Authorization | P0 | Not Ready |
| TC-AUTH-009 | TH-04 | Identity | Manipulasi resource ID tidak membuka Page/Object/Media tanpa izin | IDOR/Security | P0 | Not Ready |
| TC-AUTH-010 | TH-11 | Preview | Draft preview hanya untuk user berizin; response no-store/noindex | Security/E2E | P0 | Not Ready |
| TC-PAGE-001 | FR-022, AC-022 | Pages | Page valid dibuat dalam status Draft | Integration | P0 | Not Ready |
| TC-PAGE-002 | FR-026, AC-022 | Pages | Slug duplikat/reserved/invalid ditolak tanpa overwrite | Unit/Integration | P0 | Not Ready |
| TC-PAGE-003 | FR-025, AC-021 | Pages | Page tanpa Menu/Submenu tetap ada di Page Manager | Integration | P1 | Not Ready |
| TC-PAGE-004 | FR-021, AC-020 | Pages | Daftar menampilkan judul, slug, status, waktu, indikator navigasi | UI/E2E | P1 | Not Ready |
| TC-PAGE-005 | FR-027, AC-023 | Public | Draft tidak dapat dibaca melalui URL publik | Security/E2E | P0 | Not Ready |
| TC-PAGE-006 | FR-038, AC-034 | Page Editor | Save gagal tidak mengubah konten lama; input lokal dipertahankan | Integration/E2E | P0 | Not Ready |
| TC-PAGE-007 | FR-037 | Page Editor | Payload block type/reference/order/schema invalid ditolak server | Unit/Integration | P0 | Not Ready |
| TC-PAGE-008 | FR-039 | Page Editor | Unsaved changes memunculkan warning saat meninggalkan editor | UI/E2E | P1 | Not Ready |
| TC-PAGE-009 | FR-030–036, AC-030–033 | Page Editor | Rich Text dan Object blocks dimuat, diedit, diurutkan, disimpan, konsisten setelah reload | E2E | P0 | Not Ready |
| TC-PAGE-010 | FR-024, AC-064 | Preview | Preview hanya memakai Draft tersimpan; perubahan lokal memicu pilihan Save/Cancel | Integration/Security/E2E | P0 | Not Ready |
| TC-PUB-001 | FR-070–074, AC-053–054 | Public Site | Hanya Page Terbit dirender; urutan dan empty state sesuai data | E2E | P0 | Not Ready |
| TC-PUB-002 | FR-073 | Public Navigation | Hanya Menu/Submenu aktif dengan tujuan valid ditampilkan | Integration/E2E | P1 | Not Ready |
| TC-PUB-003 | FR-070 | Public Renderer | Error Object memberi fallback aman tanpa stack trace/secret | Integration/Security | P1 | Not Ready |
| TC-PUB-004 | FR-072 | Public Cache | Draft/preview tidak masuk cache publik dan tidak terindeks | Security | P0 | Not Ready |
| TC-PUB-005 | NFR-001, AC-NFR-001, TH-14 | Public Site | 404/403/500 tidak membocorkan path, SQL, stack trace, konfigurasi | Security | P1 | Not Ready |
| TC-NAV-001 | FR-010–012, AC-010–011 | Navigation | CRUD Menu/Submenu mempertahankan parent-child dan status | Integration | P0 | Not Ready |
| TC-NAV-002 | FR-013, AC-012 | Navigation | Drag reorder tersimpan dan bertahan setelah reload | E2E | P1 | Not Ready |
| TC-NAV-003 | FR-015, AC-013 | Navigation | Move up/down dan pemilih parent bekerja tanpa drag | Accessibility/E2E | P0 | Not Ready |
| TC-NAV-004 | FR-014–019, AC-014–016 | Navigation | Move submenu validasi parent, tujuan, urutan, circular reference, atomisitas | Integration | P0 | Not Ready |
| TC-NAV-005 | FR-019 | Navigation | Permission denial pada reorder/move tidak mengubah tree | Security | P0 | Not Ready |
| TC-OBJ-001 | FR-040, AC-040 | Objects | Katalog menampilkan tepat 14 jenis dengan label benar | UI/Integration | P1 | Not Ready |
| TC-OBJ-002 | FR-041, FR-046, AC-045 | Objects | Instance dari Library tidak otomatis menjadi Page placement | Integration | P0 | Not Ready |
| TC-OBJ-003 | FR-042, AC-041 | Objects | Satu instance dipakai beberapa Page tanpa duplikasi | Integration | P0 | Not Ready |
| TC-OBJ-004 | FR-043, AC-042 | Objects | Daftar Page terdampak tampil sebelum update reusable instance | E2E | P1 | Not Ready |
| TC-OBJ-005 | FR-045, AC-043 | Objects | Create-from-page menyimpan instance + placement secara atomik | Integration | P0 | Not Ready |
| TC-OBJ-006 | FR-047, AC-044 | Objects | Lepas placement tidak menghapus instance/placement halaman lain | Integration | P0 | Not Ready |
| TC-OBJ-007 | FR-048, AC-050 | Objects | Validator 14 jenis menerima data valid dan menolak invalid | Unit/Contract | P0 | Not Ready |
| TC-OBJ-008 | FR-049, AC-046 | Objects | Preview Object tidak mempublikasikan Page/instance otomatis | E2E | P1 | Not Ready |
| TC-OBJ-009 | FR-090, FR-094, AC-066 | Objects | Object yang masih dipakai diblokir dari Trash/purge dan menampilkan Page pemakai | Integration | P0 | Not Ready |
| TC-MEDIA-001 | FR-059, AC-067 | Media | Upload file valid menyimpan binary dan metadata konsisten | Integration | P0 | Not Ready |
| TC-MEDIA-002 | TH-07 | Media | MIME palsu, ekstensi berbahaya, ukuran berlebih, signature mismatch ditolak | Security | P0 | Not Ready |
| TC-MEDIA-003 | TH-07 | Media | Path traversal/nama file tidak dapat overwrite atau keluar storage root | Security | P0 | Not Ready |
| TC-MEDIA-004 | FR-090, FR-094, AC-066 | Media | Media yang direferensikan tidak dapat dipindah ke Trash/purge sebelum relasi dilepas | Integration | P0 | Not Ready |
| TC-MEDIA-005 | TH-07 | Media Delivery | File privat ditolak tanpa permission; file publik content type aman | Security | P0 | Not Ready |
| TC-MEDIA-006 | ADR-009 | Media | DB gagal setelah binary tersimpan memicu compensation; metadata yatim tidak ada | Integration | P1 | Not Ready |
| TC-SEC-001 | TH-05 | Rich Text/Embed | Script, event handler, javascript URL, markup berbahaya disanitasi/ditolak | XSS/Security | P0 | Not Ready |
| TC-SEC-002 | TH-06 | Data Access | Payload SQL injection tidak mengubah query/mengungkap data | Security | P0 | Not Ready |
| TC-SEC-003 | TH-08 | Integrations | localhost/private/link-local/metadata endpoint dan redirect terlarang ditolak | SSRF/Security | P0 | Not Ready |
| TC-SEC-004 | TH-09 | Integrations | Credential tidak muncul di HTML, JS, response, audit, atau log | Security | P0 | Not Ready |
| TC-SEC-005 | TH-13 | Dependencies | Lockfile, dependency audit, license review dapat direproduksi; temuan critical/high ditangani | Supply chain | P1 | Not Ready |
| TC-SEC-006 | TH-14 | Deployment | Request ke .env, app, vendor, writable, backup, source file ditolak | Security/Deployment | P0 | Not Ready |
| TC-SEC-007 | TH-12 | Backup | Backup DB+media dipulihkan di environment terisolasi dan smoke test lulus | Operational | P0 | Not Ready |
| TC-SEC-008 | TH-10 | Data Integrity | Concurrent delete/update Object/Media tidak meninggalkan orphan/race corruption | Integration | P1 | Not Ready |
| TC-OPS-001 | NFR-013, AC-NFR-010 | Build | Production build dari lockfile menghasilkan manifest; hosting tidak perlu Node | Build/CI | P1 | Not Ready |
| TC-OPS-002 | NFR-003, AC-NFR-002 | Migration | Fresh install dan upgrade berjalan pada database target yang didukung tanpa data parsial | Migration | P0 | Not Ready |
| TC-OPS-003 | NFR-008, TH-14 | Release | Deploy cPanel 138.0.46 mengikuti checklist; source/private storage tidak terekspos | Manual/Operational | P0 | Not Ready |
| TC-OPS-004 | NFR-010, AC-NFR-007, TH-12 | Rollback | Rollback kode dan pemulihan data diuji; tidak mengasumsikan migration reversible | Operational | P1 | Not Ready |
| TC-OPS-005 | NFR-006, TH-09 | Logging | Log tidak menyimpan password, token, session ID, atau payload pribadi | Security | P1 | Not Ready |
| TC-UI-001 | NFR-004, AC-NFR-003 | UI | Alur utama keyboard operable; fokus terlihat dan urutan logis | Accessibility | P1 | Not Ready |
| TC-UI-002 | NFR-008, AC-NFR-005 | UI | Viewport 360, 390, 768, 1024, 1366, 1920 diuji tanpa overflow utama | Responsive | P1 | Not Ready |
| TC-UI-003 | NFR-004, AC-NFR-003 | UI | Modal/drawer memiliki focus management dan status/error announcement | Accessibility | P1 | Not Ready |
| TC-UI-004 | FR-054, FR-071, AC-053, AC-NFR-005 | Object Renderer | Grafik punya ringkasan data; kalender agenda mobile; tabel/galeri responsif | Responsive/E2E | P2 | Not Ready |


| TC-PAGE-011 | FR-076, FR-077, AC-024, AC-025 | Publication | Pengelola Konten berizin dapat publish/unpublish langsung tanpa approval; audit atomik | Integration/E2E | P0 | Not Ready |
| TC-PAGE-012 | FR-090, FR-094, FR-095, AC-065 | Pages/Trash | Page Terbit wajib di-unpublish; Page yang menjadi target Navigation diblokir dari Trash; setelah prasyarat terpenuhi, Page dapat dipulihkan atau dipurge sesuai izin | Integration | P0 | Not Ready |
| TC-NAV-006 | FR-016, FR-019, AC-062 | Navigation | Menu/Submenu mendukung target Page, internal URL, external HTTPS; Menu parent boleh tanpa target | Integration/E2E | P0 | Not Ready |
| TC-OBJ-010 | FR-041, FR-044, AC-063 | Objects | Lifecycle Draft→Aktif→Nonaktif; hanya Aktif dapat dipasang; nonaktif diblokir bila masih dipakai Page Terbit | Integration | P0 | Not Ready |
| TC-OBJ-011 | FR-090, FR-094, AC-066 | Objects/Trash | Object dengan placement aktif tidak dapat masuk Trash; setelah dilepas dapat Trash/restore/purge | Integration | P0 | Not Ready |
| TC-MEDIA-007 | FR-090–FR-094, AC-066 | Media/Trash | Media yang masih dipakai tidak dapat masuk Trash; restore/purge memeriksa relasi dan mencatat audit | Integration | P0 | Not Ready |
| TC-SEO-001 | FR-026, FR-080–FR-083, AC-060 | SEO | Slug otomatis saat create, editable dan stabil; SEO Title/Description otomatis memakai fallback yang benar | Integration | P1 | Not Ready |
| TC-SEO-002 | FR-080, FR-081, AC-060 | SEO | Override manual SEO Title/Description diprioritaskan dan bertahan setelah reload | Integration/E2E | P1 | Not Ready |
| TC-SEO-003 | FR-083–FR-086, AC-060, AC-061 | SEO/Public Renderer | Canonical, robots, OG Title/Description, X Card dirender sesuai status dan metadata Page | Integration/E2E | P1 | Not Ready |
| TC-SEO-004 | FR-085, AC-061 | SEO/Media | OG Image hanya berasal dari pilihan manual Media Library; tidak memilih gambar otomatis | Integration/E2E | P1 | Not Ready |
| TC-TRASH-001 | FR-091–FR-093, AC-065, AC-066 | Trash | Restore menolak konflik slug/code/parent; permanent purge memerlukan permission/konfirmasi dan tidak menghapus audit history | Integration/Security | P0 | Not Ready |

| TC-OPS-006 | NFR-011, AC-NFR-008 | Audit/Transactions | Kegagalan Audit Event menyebabkan mutasi sensitif rollback; tidak ada perubahan data parsial | Integration | P0 | Not Ready |
| TC-OPS-007 | NFR-012, AC-NFR-009 | Cache/Operations | Kegagalan cache invalidation meninggalkan job pending; renderer bypass cache scope terdampak dan retry berhasil | Integration/Operational | P0 | Not Ready |

## 2. Template detail eksekusi

- **Test ID / Build SHA:**
- **Requirement / AC / SEC:**
- **Tanggal dan environment:**
- **Versi PHP / DB / browser:**
- **Prasyarat dan role:**
- **Fixture/data:**
- **Langkah reproduksi:**
- **Expected result:**
- **Actual result:**
- **Status:** Not Ready / Not Run / Pass / Fail / Blocked / Not Applicable
- **Evidence:** log, screenshot, trace, output command, atau tautan CI
- **Defect ID / catatan:**

## 3. Aturan status

- **Not Ready:** aplikasi/fitur/environment belum tersedia.
- **Not Run:** prasyarat tersedia tetapi test belum dijalankan.
- **Pass:** seluruh expected result terpenuhi dan bukti tersedia.
- **Fail:** hasil aktual tidak sesuai.
- **Blocked:** tidak dapat dijalankan karena dependency/prasyarat.
- **Not Applicable:** disertai alasan dan persetujuan relevan.

Seluruh baris register berstatus Not Ready saat dokumen dibuat. Tidak ada hasil Pass yang diklaim.
