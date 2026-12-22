# 02 — System Architecture Diagram

**Versi:** 0.3.0-draft  
**Status:** Target architecture proposal; framework, database, dan deployment belum dipilih. Bukan diagram implementasi aktual.

## 1. Arsitektur target
Usulan modular monolith: satu aplikasi deployable, batas modul domain jelas, relational persistence, public server-side rendering, dan adapter integrasi.

~~~mermaid
flowchart TB
  subgraph CLIENT["Client / Browser"]
    ADMINUI["Management UI"]
    EDITOR["Editor.js + CKEditor 5"]
    PUBLICUI["Public Website"]
    WIDGETS["Object renderers"]
  end
  subgraph APP["CMS LT Application Boundary"]
    WEB["HTTP Router / Middleware"]
    AUTH["Authentication + Authorization"]
    USECASE["Application Use Cases"]
    DOMAIN["Domain Modules: Page, Navigation, Object, Media"]
    RENDER["Page & Object Renderer"]
    ADAPTER["Integration Adapters: Drive, YouTube, Storage"]
    AUDIT["Audit / Logging"]
  end
  DB[("Relational Database")]
  FILES[("Media Storage")]
  DRIVE["Google Drive API"]
  YT["YouTube IFrame Player API"]
  ADMINUI --> WEB
  EDITOR --> WEB
  PUBLICUI --> WEB
  WEB --> AUTH
  AUTH --> USECASE
  USECASE --> DOMAIN
  DOMAIN --> DB
  DOMAIN --> RENDER
  RENDER --> WIDGETS
  DOMAIN --> ADAPTER
  ADAPTER <--> DRIVE
  ADAPTER <--> FILES
  PUBLICUI --> YT
  USECASE --> AUDIT
  DOMAIN --> AUDIT
~~~

## 2. Layer responsibility
1. Presentation: management UI, public templates, editor integration, object client renderers.
2. HTTP/interface: routing, middleware, request parsing, CSRF, response.
3. Application: Create Page, Save Page Layout, Attach Object, Publish Page, Reorder Navigation, Delete Object, Preview.
4. Domain: Page, Navigation, Page Block, Object Type/Instance/Item, Media Asset, Publication rules.
5. Infrastructure: repositories, relational DB, file storage, Google Drive/YouTube adapters.
6. Cross-cutting: auth/permission, validation, audit, logging, cache, error mapping.

Dependency direction: Presentation → Application → Domain. Infrastructure implements ports required by Application/Domain; Domain tidak mengimpor framework atau provider SDK.

## 3. Principal flows
- Management write: Browser → Auth/Permission → validation → use case → domain rules → transaction/repository → audit → response.
- Public read: request → Page by slug → require Terbit → resolve blocks/objects → HTML response.
- Preview: authenticated/authorized request → draft data → same renderer in protected mode; no publication/cache mutation.
- Drive album: application → Drive adapter server-side → API → normalized result; provider error bukan empty dataset.
- YouTube: page emits safe embed config; browser loads official player API.

## 4. Transaction boundaries
- Save Page metadata and block layout atomically.
- Create Object from Page Editor and attach placement atomically.
- Reorder Navigation: validate full target tree, then one transaction.
- Publish/unpublish: status + publication metadata + audit event in one transaction.
- Delete Object: reference check and deletion under consistent lock/transaction; reject while referenced.
- Upload file: stage/validate/store, persist metadata, compensate orphan file if DB write fails.

## 5. Constraints
Framework, database engine, cache, queue, storage provider, web server, hosting, and topology TBD. Microservices, headless API, multi-site, real-time collaboration, and editorial approval workflow are not V1 baseline.
