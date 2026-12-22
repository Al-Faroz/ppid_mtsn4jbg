# 03 — Module & Component — CMS LT

**Versi:** 0.4.0-draft | **Status:** rancangan modul dan batas transaksi V1.

## 1. Peta modul
~~~mermaid
flowchart TB
  UI["Admin UI / Public UI"]
  ID["Identity & Access"]
  PAGE["Page Management"]
  NAV["Navigation Management"]
  BUILDER["Page Builder"]
  OBJ["Object Library & Manager"]
  MEDIA["Media Library"]
  INT["External Integrations"]
  SET["Site Settings"]
  AUDIT["Audit"]
  PUB["Public Site / Renderer"]
  UI --> ID
  UI --> PAGE
  UI --> NAV
  UI --> BUILDER
  UI --> OBJ
  UI --> MEDIA
  PAGE --> BUILDER
  BUILDER --> OBJ
  BUILDER --> MEDIA
  OBJ --> INT
  OBJ --> MEDIA
  PAGE --> AUDIT
  NAV --> AUDIT
  OBJ --> AUDIT
  MEDIA --> AUDIT
  PUB --> PAGE
  PUB --> BUILDER
  PUB --> OBJ
  PUB --> INT
  SET --> PUB
~~~

## 2. Kepemilikan modul
| Modul | Komponen | Tanggung jawab / data utama | Use case utama |
|---|---|---|---|
| Identity & Access | Auth, User, Role, Permission Policy | users, roles, permissions, user_roles | Login, manage users/roles, authorize |
| Page Management | PageRepository, PageService | pages | Create/update page metadata, slug, status |
| Navigation Management | NavigationTreeService, validator | navigation_menus, navigation_submenus | CRUD tree, reorder, move submenu |
| Page Builder | PageBlockService, EditorPayloadMapper | page_blocks, page_block_media | Save layout, reorder blocks, rich text persistence |
| Object Library | ObjectTypeRegistry, ObjectService, ObjectValidator | object_types, object_instances, object_items | Create/update/reuse/deactivate/delete object |
| Media Library | MediaService, StorageAdapter, MediaDelivery | media_assets, media usage link tables | Upload, select, deliver, prevent in-use deletion |
| External Integrations | DriveAdapter, YouTubeEmbedAdapter | external_sources, sync_runs | Fetch allowed source, sync status/quota |
| Site Settings | SettingService | site_settings | Read/update site-level configuration |
| Audit | AuditLogger, AuditQuery | audit_events | Append event and authorized review |
| Public Site | PageResolver, PageRenderer, ObjectRendererRegistry | read model/cache | Resolve slug, render published page, sitemap |

## 3. Kontrak komponen
- Controller hanya menerima request dan memanggil Application Use Case.
- Service/use case menerima DTO tervalidasi, menjalankan policy, transaksi, dan memanggil repository.
- Repository tidak memuat aturan UX atau rendering.
- Renderer menerima immutable context: PageContext, ObjectContext, locale, timezone.
- Provider Adapter mengembalikan DTO internal; exception provider dipetakan menjadi error yang dapat ditangani.
- Media Storage Adapter menyediakan put/get/delete/exists/checksum; tidak mengekspos path filesystem ke domain.

## 4. Batas transaksi wajib
| Use case | Entitas terdampak | Batas transaksi / aturan |
|---|---|---|
| Save Page metadata + layout | pages, page_blocks, page_block_media, audit_events | Satu transaksi; validasi semua block dan object reference sebelum mengganti layout |
| Create Object from Page | object_instances, object_items, page_blocks, audit_events | Satu transaksi; instance dan placement tidak boleh terpisah |
| Reorder Navigation | navigation_menus, navigation_submenus, audit_events | Validasi tree, parent, no-cycle dan posisi; satu transaksi |
| Reorder Page Blocks | page_blocks, audit_events | Simpan seluruh urutan atomik |
| Update reusable Object | object_instances, object_items, audit_events | Tampilkan impacted pages sebelum commit |
| Delete Object | object_instances, object_items, page_blocks, audit_events | Lock object; tolak bila masih direferensikan |
| Delete Media | media_assets, media usage link tables, audit_events | Tolak bila masih digunakan |
| Publish/Unpublish Page | pages, audit_events | Status, actor, timestamp, cache invalidation konsisten |
| Change role/user | users, user_roles, audit_events | Validasi tidak mengunci semua Administrator Sistem |

## 5. Katalog 14 Object Renderer
| Jenis | Form/manager | Renderer / dependency |
|---|---|---|
| CTA Button | CTA form | Bootstrap 5 |
| Datatable | Column/item manager | Tabulator |
| Grafik | Dataset + chart options | Chart.js |
| Statistik | Metric/value manager | CountUp.js |
| Kalender | Event manager | FullCalendar |
| Album Foto Google Drive | Drive folder/source manager | Google API Client + PhotoSwipe |
| Embed Internal | URL allowlist form | iFrame Resizer |
| Embed HTML | Upload HTML asset + policy | HTMLPurifier + isolated Embed Bridge |
| FAQ | FAQ item manager | Bootstrap Accordion |
| Document Library | Document item manager | Tabulator + PDF.js |
| Video Gallery | YouTube URL/video ID manager | GLightbox + YouTube IFrame API |
| Pengumuman | Announcement item manager | Bootstrap 5 |
| Testimoni | Testimonial item manager | Swiper.js |
| Card Collection | Card item manager | Bootstrap 5 + Swiper.js |

## 6. Komponen lintas modul
- **PermissionPolicy:** policy tunggal untuk semua operasi admin.
- **TransactionRunner:** transaksi use case; tidak ada transaksi tersembunyi di view.
- **AuditLogger:** append event dalam transaksi operasi.
- **PageContext:** konteks halaman untuk renderer (slug, title, status, template).
- **ObjectRendererRegistry:** mapping object_type.code ke renderer yang diizinkan; tidak menerima class name dari database tanpa allowlist.
- **StorageAdapter:** abstraksi local filesystem; provider dapat diganti.
- **ExternalSourcePolicy:** validasi provider, host, URL, quota, timeout.
- **CacheInvalidator:** invalidasi page/object cache setelah commit.
