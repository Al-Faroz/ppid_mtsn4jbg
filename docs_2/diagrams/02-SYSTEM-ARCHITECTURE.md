# 02 — System Architecture — CMS LT

**Versi:** 0.4.0-draft | **Status:** baseline rancangan modular monolith CI4.

## 1. Arsitektur logis
~~~mermaid
flowchart TB
  Browser["Browser Admin / Pengunjung"]
  subgraph Web["cPanel hosting — Apache / LiteSpeed"]
    subgraph CI["CodeIgniter 4 Application"]
      Routes["Routes / Middleware / Filters"]
      Controllers["Controllers<br/>Admin + Public"]
      Application["Application Use Cases"]
      Domain["Domain Modules"]
      Persistence["Repositories / Query Services"]
      Render["PageRenderer + Object Renderer Registry"]
      Adapters["Infrastructure Adapters"]
    end
  end
  DB[("MySQL-compatible DB / InnoDB")]
  Media[("Persistent Media Storage")]
  Drive["Google Drive API"]
  YT["YouTube IFrame API"]
  Vite["Vite-built JS/CSS assets"]
  Browser --> Routes
  Routes --> Controllers
  Controllers --> Application
  Application --> Domain
  Domain --> Persistence
  Persistence <--> DB
  Application --> Render
  Render --> Adapters
  Adapters <--> Media
  Adapters <--> Drive
  Browser --> YT
  Browser --> Vite
~~~

## 2. Layer dan tanggung jawab
1. **Presentation:** server-rendered views, admin UI, public templates, Editor.js/CKEditor adapters, object UI.
2. **HTTP:** routes, filters, request parsing, CSRF, session, rate limit, response.
3. **Application:** use case dan transaksi; contoh SavePageLayout, ReorderNavigation, CreateObjectFromPage, PublishPage, DeleteObject.
4. **Domain:** aturan Page, Navigation, PageBlock, Object, Media, Identity, SiteSettings, Audit.
5. **Infrastructure:** MySQL repositories, filesystem storage, Google Drive client, YouTube embed metadata, cache, mail.
6. **Rendering:** PageRenderer dan ObjectRendererRegistry; HTML dasar dirender di server.

## 3. Modul domain
- Identity & Access
- Page Management
- Navigation Management
- Page Builder
- Object Library & Manager
- Media Library
- External Integrations
- Site Settings
- Audit
- Public Site & Rendering

## 4. Aturan dependency
- Presentation memanggil Application; tidak menulis DB langsung.
- Application mengorkestrasi domain dan transaksi.
- Domain tidak bergantung pada CI4 controller/view atau vendor frontend.
- Infrastructure mengimplementasikan kontrak repository/provider.
- Object renderer menerima PageContext dan ObjectInstance; tidak mengakses request global.
- Modul lain tidak mengubah tabel modul lain secara langsung; gunakan use case/contract.

## 5. Alur kritis
- **Save page:** validate page + blocks → authorize → transaction → replace/reorder blocks → persist media references → audit → commit.
- **Create object from page:** validate type/config → transaction → create ObjectInstance + PageBlock → audit → commit.
- **Reorder navigation:** validate full tree/no cycle/parent constraints → transaction → update positions/parent → audit → commit.
- **Publish:** authorize → validate publishability → transaction → set status/actor/time → invalidate cache → audit → commit.
- **Delete object:** lock instance → check PageBlock references → reject if referenced → transaction delete/deactivate → audit.
- **Preview:** authorize preview → same renderer, draft context, no public cache/write.

## 6. Rendering
- Public HTML, page title, canonical metadata, and object markup are server-rendered.
- JS assets are loaded only for interactive object types on that page.
- Empty collection/object displays truthful empty state or is omitted according to object visibility setting; never fabricate sample data.
- Provider error is distinct from no records.
- Preview uses identical renderer with draft access guard.

## 7. Deployment target
cPanel hosting dengan Apache/LiteSpeed, PHP 8.2 minimum, dan database MySQL-compatible yang disediakan hosting. Hosting dikelola user; CMS LT tidak mensyaratkan akses root atau konfigurasi VPS. Document root mengekspos folder CI4 `public`. Jika custom document root tidak tersedia, source, `.env`, `vendor`, dan media privat diletakkan di luar `public_html`; hanya entry point dan aset publik yang diekspos. Vite assets dibangun sebelum upload.
