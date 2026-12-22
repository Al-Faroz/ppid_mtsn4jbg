# 04 — Entity Relationship Diagram (ERD)

**Versi:** 0.3.0-draft  
**Status:** ERD konseptual/logis awal CMS LT single-site. Bukan schema SQL final dan bukan salinan ERD CMS PPID.

## 1. Prinsip model
- Diturunkan dari Product Overview, FR, dan Data & Content Rules.
- Relasi inti memakai relational FK/constraint.
- Konfigurasi per jenis Objek fleksibel tetapi divalidasi menurut Object Type.
- Satu Page memiliki banyak Page Block; satu Object Instance dapat dipakai banyak Page Block.
- Page dan Navigation terpisah.
- Lifecycle publikasi baseline Draft/Terbit.
- Tabel fisik, tipe ID, engine, JSON type, index, dan migration menunggu keputusan teknologi.

## 2. ERD konseptual

~~~mermaid
erDiagram
  USER ||--o{ USER_ROLE : has
  ROLE ||--o{ USER_ROLE : assigned
  ROLE ||--o{ ROLE_PERMISSION : grants
  PERMISSION ||--o{ ROLE_PERMISSION : included
  PAGE ||--o{ PAGE_BLOCK : contains
  PAGE ||--o{ NAVIGATION_SUBMENU : destination
  NAVIGATION_MENU ||--o{ NAVIGATION_SUBMENU : groups
  OBJECT_TYPE ||--o{ OBJECT_INSTANCE : classifies
  OBJECT_INSTANCE ||--o{ OBJECT_ITEM : contains
  OBJECT_INSTANCE ||--o{ PAGE_BLOCK : placed_as
  OBJECT_INSTANCE ||--o{ EXTERNAL_SOURCE : connects
  MEDIA_ASSET ||--o{ MEDIA_USAGE : referenced_by
  USER ||--o{ MEDIA_ASSET : uploads
  USER ||--o{ AUDIT_EVENT : performs
  USER ||--o{ PAGE : creates
  USER ||--o{ PAGE : publishes
  USER ||--o{ OBJECT_INSTANCE : manages
  USER ||--o{ SITE_SETTING : updates
~~~

## 3. Entitas dan atribut utama

| Entitas | Atribut konseptual | Constraint/aturan |
|---|---|---|
| User | id, username/email, password_hash, status, timestamps | credential tidak plaintext; unique identifier |
| Role | id, code, name | code unik; administrator_system, content_manager |
| Permission | id, code, resource, action | code unik |
| User_Role | user_id, role_id | unique pair; multi-role per akun TBD |
| Role_Permission | role_id, permission_id | unique pair |
| Page | id, title, slug, status, metadata, created_by, updated_by, published_by, published_at, timestamps | slug unique single-site; status Draft/Terbit |
| Navigation_Menu | id, title, position, is_active, timestamps | tidak memiliki Page |
| Navigation_Submenu | id, menu_id, page_id, title, position, is_active, timestamps | FK ke Menu dan Page |
| Page_Block | id, page_id, block_type, object_instance_id nullable, position, payload, timestamps | object block wajib instance; rich text payload tervalidasi |
| Object_Type | id, code, name, renderer_key, schema_version, is_active | registry 14 jenis; code unik |
| Object_Instance | id, object_type_id, name, status, config, config_version, created_by, updated_by, timestamps | config tervalidasi per type |
| Object_Item | id, object_instance_id, position, item_data, is_active, timestamps | hanya untuk jenis yang memerlukan koleksi |
| External_Source | id, object_instance_id, provider, external_ref, source_url, sync_status, last_synced_at | opsional untuk Drive/provider; credential tidak disimpan di sini |
| Media_Asset | id, storage_key, original_name, mime_type, size_bytes, checksum, visibility, uploaded_by, timestamps | MIME/size diverifikasi |
| Media_Usage | id, media_asset_id, owner_type, owner_id, usage_role | referensi pemakaian diperiksa sebelum delete |
| Site_Setting | id, key, value, updated_by, updated_at | key unik; bukan konten Page |
| Audit_Event | id, actor_user_id, action, entity_type, entity_id, before_data, after_data, request_id, created_at | append-only; retensi TBD |

## 4. Kardinalitas dan constraint
1. User–Role dan Role–Permission many-to-many melalui tabel penghubung.
2. Page–Page Block one-to-many; urutan block unik dalam konteks Page.
3. Navigation Menu–Submenu one-to-many; setiap Submenu menunjuk satu Page. Apakah Page boleh muncul pada banyak Submenu masih TBD.
4. Object Type–Object Instance one-to-many.
5. Object Instance–Object Item one-to-many; item tidak wajib untuk jenis yang hanya memiliki config.
6. Object Instance–External Source one-to-many/optional; menyimpan referensi provider dan status sinkronisasi, bukan secret.
7. Object Instance–Page Block one-to-many; penghapusan instance ditolak selama direferensikan.
8. Media Usage mencatat pemakaian file lintas modul; model polymorphic perlu dievaluasi karena tidak memiliki FK target kuat.
9. Audit Event menyimpan referensi historis; penghapusan user tidak boleh menghilangkan jejak audit.

## 5. Isu model terbuka
- Engine database dan tipe ID.
- Satu Page boleh muncul pada lebih dari satu Submenu atau tidak.
- Multi-role per akun.
- Object Item generik JSON atau tabel khusus berdasarkan kebutuhan query/constraint nyata.
- Media Usage dengan FK kuat.
- Metadata SEO dan field final.
- Retensi Audit Event dan anonimisasi akun.
- Revision history/rollback tidak termasuk baseline.
- Batas config JSON, schema versioning, indexing, soft delete/restore.

## 6. Batas ERD
Ini model konseptual/logis untuk review. Jangan membuat migration/schema fisik hanya dari dokumen ini sebelum Technology Decision dan isu constraint diselesaikan.

## 7. Sumber
Product Overview; FR-001–075; Role & Permission Matrix; Data & Content Rules; ADR-001, ADR-004–ADR-009; Catatan_siANJING_ke-2.md §§13–15.
