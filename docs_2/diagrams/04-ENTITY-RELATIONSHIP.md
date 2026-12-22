# 04 — Entity Relationship Diagram (ERD) — CMS LT

**Versi:** 0.4.0-draft | **Tanggal:** 22 Desember 2026  
**Status:** model logis dan rancangan tabel fisik V1 setelah keputusan pemilik 22-12-2026. Bukan migration yang sudah dijalankan.

## 1. Keputusan model
- Database baseline: MySQL 8.4 LTS, InnoDB, utf8mb4.
- PK: BIGINT UNSIGNED auto-increment; FK dengan tipe identik.
- Timestamp: DATETIME(3) disimpan UTC.
- Slug dan code menggunakan unique index; gunakan collation konsisten.
- Semua tabel transaksional InnoDB.
- Page dan Navigation terpisah.
- Page Block adalah satu-satunya placement konten/Objek pada Page.
- Object Instance reusable; Object Item hanya untuk jenis Objek berbasis koleksi.
- JSON dipakai hanya untuk config/payload terstruktur yang divalidasi.
- Tidak ada multi-tenant/site_id karena single-site.

## 2. ERD
~~~mermaid
erDiagram
  USERS ||--o{ USER_ROLES : assigned
  ROLES ||--o{ USER_ROLES : has
  ROLES ||--o{ ROLE_PERMISSIONS : grants
  PERMISSIONS ||--o{ ROLE_PERMISSIONS : includes
  USERS ||--o{ PAGES : creates
  USERS ||--o{ PAGES : publishes
  USERS ||--o{ PAGES : deletes
  USERS ||--o{ MEDIA_ASSETS : deletes
  PAGES ||--o{ PAGE_BLOCKS : contains
  PAGE_BLOCKS ||--o{ PAGE_BLOCK_MEDIA : references
  MEDIA_ASSETS ||--o{ PAGE_BLOCK_MEDIA : used_by
  NAVIGATION_MENUS ||--o{ NAVIGATION_SUBMENUS : contains
  USERS ||--o{ NAVIGATION_MENUS : deletes
  USERS ||--o{ NAVIGATION_SUBMENUS : deletes
  PAGES ||--o{ NAVIGATION_MENUS : target_page
  PAGES ||--o{ NAVIGATION_SUBMENUS : target_page
  MEDIA_ASSETS ||--o{ PAGES : seo_og_image
  USERS ||--o{ OBJECT_INSTANCES : deletes
  OBJECT_TYPES ||--o{ OBJECT_INSTANCES : classifies
  OBJECT_INSTANCES ||--o{ OBJECT_ITEMS : contains
  OBJECT_INSTANCES ||--o{ PAGE_BLOCKS : placed
  OBJECT_INSTANCES ||--o{ EXTERNAL_SOURCES : uses
  MEDIA_ASSETS ||--o{ OBJECT_ITEM_MEDIA : used_by
  OBJECT_ITEMS ||--o{ OBJECT_ITEM_MEDIA : references
  USERS ||--o{ MEDIA_ASSETS : uploads
  USERS ||--o{ AUDIT_EVENTS : performs
  USERS ||--o{ CACHE_INVALIDATION_JOBS : triggers
  USERS ||--o{ SITE_SETTINGS : updates
~~~

## 3. Tabel fisik yang direkomendasikan

### Identity
**users**
- id BIGINT UNSIGNED PK; username VARCHAR(80) UNIQUE; email VARCHAR(190) UNIQUE NULL.
- password_hash VARCHAR(255); display_name VARCHAR(160); is_active BOOLEAN.
- last_login_at DATETIME(3) NULL; created_at; updated_at.
- Index unique username/email dan active.

**roles**
- id PK; code VARCHAR(60) UNIQUE; name VARCHAR(120); description TEXT NULL; timestamps.

**permissions**
- id PK; code VARCHAR(100) UNIQUE; resource VARCHAR(80); action VARCHAR(60).

**user_roles**
- user_id FK users; role_id FK roles; assigned_by FK users NULL; created_at.
- PK komposit (user_id, role_id); V1 policy membatasi satu role aktif per akun melalui service.

**role_permissions**
- role_id FK roles; permission_id FK permissions; PK komposit.

### Pages and Navigation
**pages**
- id PK; title VARCHAR(200); slug VARCHAR(220) UNIQUE; summary TEXT NULL.
- status ENUM('draft','published'); template_key VARCHAR(80) DEFAULT 'default'; lock_version INT UNSIGNED DEFAULT 1.
- seo_title VARCHAR(200) NULL; seo_description VARCHAR(320) NULL; seo_og_image_media_id BIGINT UNSIGNED NULL FK media_assets ON DELETE SET NULL.
- deleted_at DATETIME(3) NULL; deleted_by BIGINT UNSIGNED NULL FK users ON DELETE SET NULL. Trash tidak mengubah status publikasi; slug tetap reserved selama berada di Trash.
- SEO Title fallback ke title; Description fallback ke summary lalu excerpt teks bersih; canonical dan robots dihitung oleh renderer.
- created_by FK users; updated_by FK users NULL; published_by FK users NULL; published_at DATETIME(3) NULL; timestamps.
- Index (status,published_at).

**navigation_menus**
- id PK; title VARCHAR(120); code VARCHAR(80) UNIQUE; position INT; is_active BOOLEAN.
- target_type ENUM('none','page','internal_url','external_url') DEFAULT 'none'; target_page_id FK pages NULL ON DELETE RESTRICT; target_url VARCHAR(1000) NULL.
- deleted_at DATETIME(3) NULL; deleted_by BIGINT UNSIGNED NULL FK users ON DELETE SET NULL; timestamps.
- Index (position,is_active), (target_page_id), (deleted_at).

**navigation_submenus**
- id PK; menu_id FK navigation_menus ON DELETE RESTRICT.
- title VARCHAR(160); position INT; is_active BOOLEAN.
- target_type ENUM('page','internal_url','external_url'); target_page_id FK pages NULL ON DELETE RESTRICT; target_url VARCHAR(1000) NULL.
- deleted_at DATETIME(3) NULL; deleted_by BIGINT UNSIGNED NULL FK users ON DELETE SET NULL.
- Index (menu_id,position), (target_page_id), (deleted_at). Satu Page boleh ditautkan dari beberapa Menu/Submenu.

### Page Builder
**page_blocks**
- id PK; page_id FK pages ON DELETE CASCADE; block_type ENUM('rich_text','object').
- object_instance_id FK object_instances ON DELETE RESTRICT NULL.
- content_json JSON NULL; position INT; is_enabled BOOLEAN DEFAULT true; timestamps.
- Index (page_id,position), (object_instance_id).
- Constraint aplikasi: rich_text => object_instance_id NULL; object => object_instance_id NOT NULL.

**page_block_media**
- page_block_id FK page_blocks ON DELETE CASCADE; media_asset_id FK media_assets ON DELETE RESTRICT.
- usage_role VARCHAR(40); position INT DEFAULT 0; composite PK + index media_asset_id.
- Mencatat referensi media inline pada Rich Text.

### Object Library
**object_types**
- id PK; code VARCHAR(80) UNIQUE; name VARCHAR(120); schema_version INT; is_active BOOLEAN; renderer_key VARCHAR(100).
- Registry untuk 14 jenis; renderer key hanya boleh berasal dari allowlist aplikasi.

**object_instances**
- id PK; object_type_id FK object_types; name VARCHAR(180); status ENUM('draft','active','inactive') DEFAULT 'draft'.
- deleted_at DATETIME(3) NULL; deleted_by BIGINT UNSIGNED NULL FK users ON DELETE SET NULL.
- config_json JSON; config_version INT; created_by FK users; updated_by FK users NULL; timestamps.
- Index (object_type_id,status), (name).

**object_items**
- id PK; object_instance_id FK object_instances ON DELETE CASCADE.
- position INT; item_data JSON; is_active BOOLEAN; timestamps.
- Index (object_instance_id,position), (object_instance_id,is_active).

**external_sources**
- id PK; object_instance_id FK object_instances ON DELETE CASCADE.
- provider VARCHAR(40); external_ref VARCHAR(500); source_url VARCHAR(1000) NULL.
- sync_status VARCHAR(30); last_synced_at DATETIME(3) NULL; last_error_code VARCHAR(80) NULL.
- Index (object_instance_id,provider). OAuth token/secret tidak disimpan di tabel.

### Media and settings
**media_assets**
- id PK; storage_disk VARCHAR(40); storage_key VARCHAR(500) UNIQUE.
- deleted_at DATETIME(3) NULL; deleted_by BIGINT UNSIGNED NULL FK users ON DELETE SET NULL.
- original_name VARCHAR(255); stored_name VARCHAR(180); mime_type VARCHAR(120); extension VARCHAR(16).
- size_bytes BIGINT UNSIGNED; checksum_sha256 CHAR(64); visibility ENUM('public','private').
- alt_text VARCHAR(255) NULL; caption TEXT NULL; uploaded_by FK users; timestamps.
- Index (mime_type), (uploaded_by,created_at).

**object_item_media**
- object_item_id FK object_items ON DELETE CASCADE; media_asset_id FK media_assets ON DELETE RESTRICT.
- usage_role VARCHAR(40); position INT DEFAULT 0; composite PK + index media_asset_id.

**site_settings**
- id PK; key VARCHAR(120) UNIQUE; value_json JSON; updated_by FK users NULL; updated_at DATETIME(3).

### Audit
**audit_events**
- id BIGINT UNSIGNED PK; actor_user_id BIGINT UNSIGNED NULL.
- action VARCHAR(100); entity_type VARCHAR(80); entity_id VARCHAR(80).
- before_json JSON NULL; after_json JSON NULL; request_id CHAR(36) NULL; ip_hash CHAR(64) NULL; created_at DATETIME(3).
- Actor FK uses ON DELETE SET NULL; audit row append-only.
- Index (entity_type,entity_id,created_at), (actor_user_id,created_at).

**cache_invalidation_jobs**
- id BIGINT UNSIGNED PK; actor_user_id BIGINT UNSIGNED NULL FK users ON DELETE SET NULL.
- entity_type VARCHAR(80); entity_id VARCHAR(80); cache_scope VARCHAR(80); created_at DATETIME(3).
- processed_at DATETIME(3) NULL; attempts SMALLINT UNSIGNED DEFAULT 0; last_error_code VARCHAR(80) NULL.
- Job dibuat dalam transaksi yang sama dengan mutasi dan Audit Event. Diproses setelah commit; job gagal tetap pending, dan renderer melewati cache untuk scope terdampak sampai retry berhasil.

**Trash and audit fields**
- Page, Navigation Menu/Submenu, Object Instance, dan Media Asset memiliki deleted_at/deleted_by untuk Trash; entitas tidak dihapus fisik saat aksi Delete biasa.
- Restore mengosongkan deleted_at/deleted_by setelah pemeriksaan konflik. Permanent purge adalah operasi terpisah dan dibatasi relasi.

**Target integrity rules**
- Untuk setiap Navigation node: target_type=none hanya untuk Menu parent dan target_page_id/target_url harus NULL; target_type=page mewajibkan target_page_id; target_type=internal_url/external_url mewajibkan target_url dan target_page_id NULL.
- Internal URL hanya path relatif pada origin situs; external URL wajib HTTPS. Validasi dilakukan server-side.
- Migration membuat users dan media_assets sebelum pages, atau menambahkan FK seo_og_image_media_id setelah media_assets tersedia.

## 4. Constraint dan aturan implementasi
1. Semua FK memakai InnoDB dan index pendukung.
2. page_blocks hanya memiliki object_instance_id untuk block_type object; validasi application layer dan CHECK constraint bila didukung.
3. Object Instance yang direferensikan Page Block tidak dapat dihapus.
4. Page yang dipakai Menu/Submenu tidak dapat dipindah ke Trash sampai target Navigation diubah/dilepas; FK RESTRICT.
5. Menu yang dipindah ke Trash membawa seluruh Submenu aktif di bawahnya ke Trash dalam satu transaksi; restore memulihkan parent-child setelah validasi.
6. Object Draft tidak dapat dipasang pada Page; hanya Object Aktif yang dapat dipilih. Object yang dipakai Page Terbit tidak dapat dinonaktifkan sebelum placement diselesaikan.
7. Media tidak dapat dipindah ke Trash bila masih direferensikan page_block_media, object_item_media, atau pages.seo_og_image_media_id.
8. Simpan layout mengunci/menyimpan versi layout secara konsisten; optimistic lock pages.lock_version digunakan untuk mencegah lost update.
9. Object Item JSON tervalidasi berdasarkan object_type; tabel khusus baru ditambah jika kebutuhan query/constraint nyata.
10. external_sources hanya menyimpan identifier/status; secret di environment/secret manager.
11. site_settings bukan konten Page; key harus allowlist.
12. Audit Event append-only dan ditulis satu transaksi dengan mutasi yang diaudit.
13. Cache invalidation job ditulis dalam transaksi mutasi; pemrosesan cache dilakukan setelah commit. Jika gagal, cache scope terkait harus dilewati sampai job berhasil diproses.

## 5. Indeks dan performa
Unique: users.username, users.email, roles.code, permissions.code, pages.slug, navigation_menus.code, object_types.code, media_assets.storage_key, site_settings.key.
Composite: page_blocks(page_id,position), navigation_submenus(menu_id,position), object_items(object_instance_id,position), audit_events(entity_type,entity_id,created_at).
Hindari index berlebihan pada JSON; gunakan generated column hanya setelah query nyata terukur. Pagination wajib pada daftar Page, Object, Media, User, Audit.

## 6. Hal yang perlu diputuskan sebelum migration
- Apakah email wajib atau username cukup.
- Kebijakan penghapusan akun dan retensi Audit.
- Kebijakan private media dan siapa yang boleh mengakses.
- Batas ukuran file dan jumlah item tiap jenis Objek.
- Detail indeks/collation yang mengikuti versi MySQL yang tersedia pada hosting.
- Nama dan tipe internal URL allowlist; validasi URL wajib dipastikan saat implementasi.

Keputusan pemilik yang sudah diterapkan: Menu/Submenu dapat menargetkan Page/internal URL/external URL; Object lifecycle Draft/Aktif/Nonaktif; Trash/restore/purge; SEO V1 otomatis dengan OG image manual; preview hanya Draft tersimpan.
