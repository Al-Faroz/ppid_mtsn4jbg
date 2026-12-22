# 07 — Sequence Diagrams

**Versi:** 0.3.0-draft | **Status:** Urutan interaksi lintas komponen untuk alur berisiko dan lintas modul.

## SQ-001 — Save Page Editor

```mermaid
sequenceDiagram
  actor U as Pengelola Konten
  participant UI as Page Editor
  participant C as Page Controller
  participant A as SavePage Use Case
  participant P as Permission Policy
  participant V as Block/Object Validator
  participant R as Page Repository
  participant DB as MySQL
  participant AUD as Audit Writer
  participant OUT as Cache Invalidation Outbox
  participant Cache as Public Cache
  U->>UI: Klik Simpan
  UI->>C: PUT page + ordered blocks
  C->>A: Execute command
  A->>P: Check page.update
  P-->>A: Allowed / denied
  alt Denied
    A-->>C: Forbidden
    C-->>UI: 403
    UI-->>U: Tampilkan akses ditolak; draft lokal tetap
  else Allowed
    A->>V: Validate block types, payload, refs, order
    V-->>A: Valid / errors
    alt Invalid
      A-->>C: Validation errors
      C-->>UI: 422 + field/block errors
      UI-->>U: Pertahankan state editor
    else Valid
      A->>DB: BEGIN
      A->>R: Replace/update placements
      R->>DB: Persist rows + relations
      DB-->>R: OK
      A->>AUD: Insert page.layout.updated event
      AUD->>DB: INSERT audit_events
      A->>OUT: Enqueue affected page cache invalidation
      OUT->>DB: INSERT cache_invalidation_jobs
      A->>DB: COMMIT
      A->>Cache: Process invalidation after commit
      alt Cache invalidation fails
        Cache-->>A: Keep job pending; bypass affected cache until retry
      else Cache invalidation succeeds
        Cache-->>A: Invalidated
      end
      A-->>C: Saved version
      C-->>UI: 200 + saved timestamp/version
      UI-->>U: Status tersimpan
    end
  end
```

## SQ-002 — Publish Page

```mermaid
sequenceDiagram
  actor U as Pengelola Konten
  participant UI as Page Manager
  participant C as Publication Controller
  participant A as Publish Use Case
  participant P as Permission Policy
  participant DB as MySQL
  participant AUD as Audit Writer
  participant OUT as Cache Invalidation Outbox
  participant Cache as Public Cache
  U->>UI: Klik Terbitkan
  UI->>C: POST publish
  C->>A: Execute pageId
  A->>P: Check page.publish
  P-->>A: Result
  alt Denied
    A-->>C: Forbidden
    C-->>UI: 403
  else Allowed
    A->>DB: BEGIN + lock Page
    A->>DB: Validate Draft and publish requirements
    alt Validation failed
      A->>DB: ROLLBACK
      A-->>C: 422
    else Valid
      A->>DB: Update status, published_at/by
      A->>AUD: Insert page.published/page.unpublished event
      AUD->>DB: INSERT audit_events
      A->>OUT: Enqueue page + navigation cache invalidation
      OUT->>DB: INSERT cache_invalidation_jobs
      A->>DB: COMMIT
      A->>Cache: Process invalidation after commit
      alt Cache invalidation fails
        Cache-->>A: Keep job pending; bypass affected cache until retry
      else Cache invalidation succeeds
        Cache-->>A: Invalidated
      end
      A-->>C: Published
      C-->>UI: 200
    end
  end
```

## SQ-003 — Update reusable Object

```mermaid
sequenceDiagram
  actor U as Pengelola Konten
  participant UI as Object Manager
  participant C as Object Controller
  participant A as UpdateObject Use Case
  participant P as Permission Policy
  participant R as Object Repository
  participant DB as MySQL
  participant AUD as Audit Writer
  participant OUT as Cache Invalidation Outbox
  participant Cache as Page Cache
  U->>UI: Buka Object detail
  UI->>C: GET object + usage
  C->>A: Get detail and usage
  A->>R: Find Object and placements
  R->>DB: Query Object + Page usage
  DB-->>UI: Detail, usage list
  U->>UI: Simpan perubahan
  UI->>C: PUT config
  C->>A: Execute update
  A->>P: Check object.update
  A->>R: Validate type schema and references
  A->>DB: BEGIN
  A->>R: Update instance
  A->>AUD: Insert object.updated event
  AUD->>DB: INSERT audit_events
  A->>OUT: Enqueue invalidation for all affected Pages
  OUT->>DB: INSERT cache_invalidation_jobs
  A->>DB: COMMIT
  A->>Cache: Process invalidation after commit
  alt Cache invalidation fails
    Cache-->>A: Keep job pending; bypass affected cache until retry
  else Cache invalidation succeeds
    Cache-->>A: Invalidated
  end
  A-->>UI: Saved / validation error
```

## SQ-004 — Upload Media with compensation

```mermaid
sequenceDiagram
  actor U as Pengelola Konten
  participant UI as Media Library
  participant C as Media Controller
  participant A as UploadMedia Use Case
  participant P as Permission Policy
  participant S as Storage Adapter
  participant DB as MySQL
  participant AUD as Audit Writer
  participant OUT as Cache Invalidation Outbox
  U->>UI: Pilih dan upload file
  UI->>C: Multipart upload
  C->>A: Execute upload
  A->>P: Check media.create
  P-->>A: Allowed / denied
  A->>A: Validate MIME, size, extension, checksum
  alt Invalid or denied
    A-->>C: Reject
    C-->>UI: Error per file
  else Valid
    A->>S: Store binary (temporary key)
    S-->>A: Storage key
    A->>DB: BEGIN
    A->>DB: Insert media_assets metadata
    A->>AUD: Insert media.uploaded event
    AUD->>DB: INSERT audit_events
    A->>DB: COMMIT
      A-->>C: Asset metadata
      C-->>UI: 201 Created
    else DB failure
      A->>DB: ROLLBACK
      A->>S: Delete temporary binary (compensation)
      A-->>C: Error
      C-->>UI: Retry available
    end
  end
```

## SQ-005 — Public page request

```mermaid
sequenceDiagram
  actor V as Pengunjung
  participant W as Browser
  participant R as Public Route/Controller
  participant P as Page Resolver
  participant DB as MySQL
  participant PR as Page Renderer
  participant OR as Object Renderer
  V->>W: Request /slug
  W->>R: GET
  R->>P: Resolve slug
  P->>DB: Find Page
  DB-->>P: Page + publication state
  alt Not found or not published
    P-->>R: Not available
    R-->>W: 404
  else Published
    P->>DB: Load ordered placements and object configs
    DB-->>P: Content model
    P->>PR: Render server-side
    PR->>OR: Render each Object placement
    OR-->>PR: Safe HTML / fallback
    PR-->>R: HTML response
    R-->>W: 200 HTML
  end
```

## SQ-006 — Preview Draft

```mermaid
sequenceDiagram
  actor U as Pengelola Konten
  participant UI as Preview Action
  participant C as Preview Controller
  participant P as Permission Policy
  participant DB as MySQL
  participant R as Preview Renderer
  U->>UI: Klik Preview
  UI->>C: GET protected preview
  C->>P: Check preview permission
  P-->>C: Allowed / denied
  alt Denied
    C-->>UI: 403
  else Allowed
    C->>DB: Load authorized, already-saved Draft snapshot (never browser unsaved state)
    DB-->>C: Page + blocks + objects
    C->>R: Render in preview mode
    R-->>C: HTML + noindex/no-store headers
    C-->>UI: Protected preview response
  end
```

## Catatan

Sequence diagram adalah kontrak rancangan. Nama controller/use case bersifat konseptual sampai scaffold. Implementasi harus mempertahankan pemeriksaan permission, transaksi, validasi, dan kompensasi storage.

## SQ-007 — Trash, restore, and permanent purge

```mermaid
sequenceDiagram
  actor U as Pengelola Konten
  participant UI as Manager / Trash
  participant C as Controller
  participant A as Trash Use Case
  participant P as Permission Policy
  participant R as Reference Checker
  participant DB as MySQL
  participant AUD as Audit Writer
  participant OUT as Cache Invalidation Outbox
  U->>UI: Pilih Delete
  UI->>C: POST move-to-trash
  C->>A: Execute entity + id
  A->>P: Check entity.delete
  A->>R: Check blocking references
  alt References remain
    R-->>A: Block with usage list
    A-->>UI: 409; no mutation
  else No blocking references
    A->>DB: BEGIN + lock entity
    A->>DB: Set deleted_at/deleted_by (Menu includes Submenu)
    A->>AUD: Insert entity.trashed event
    A->>OUT: Enqueue affected public cache invalidation
    OUT->>DB: INSERT cache_invalidation_jobs
    A->>DB: COMMIT
    A-->>UI: Item appears in Trash
  end
  U->>UI: Restore or permanent purge
  UI->>C: POST restore/purge
  C->>A: Execute action
  A->>P: Check restore/purge permission
  A->>R: Recheck slug/code/parent/references
  alt Restore conflict or references block
    A-->>UI: Conflict; preserve Trash item
  else Restore
    A->>DB: BEGIN; clear deleted_at/deleted_by
    A->>AUD: Insert entity.restored event
    A->>OUT: Enqueue affected cache invalidation
    OUT->>DB: INSERT cache_invalidation_jobs
    A->>DB: COMMIT
    A->>OUT: Process invalidation after commit
    A-->>UI: Restored
  else Permanent purge permitted
    A->>DB: BEGIN; hard delete entity rows
    A->>AUD: Insert entity.purged event
    A->>OUT: Enqueue affected cache invalidation
    OUT->>DB: INSERT cache_invalidation_jobs
    A->>DB: COMMIT; audit row retained
    A->>OUT: Process invalidation after commit
    A-->>UI: Permanently deleted
  end
```
