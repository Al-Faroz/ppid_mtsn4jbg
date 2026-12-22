# 03 — Module & Component Diagram

**Versi:** 0.3.0-draft | **Status:** Batas modul logis; belum merupakan nama package/class implementasi.

## 1. Module map

~~~mermaid
flowchart TB
  subgraph MGMT["Management Modules"]
    ID["Identity & Access"]
    PAGE["Page Manager"]
    NAV["Navigation Manager"]
    EDIT["Page Editor"]
    OBJ["Object Library / Manager"]
    MEDIA["Media Manager"]
    SETTINGS["Site Settings"]
  end
  subgraph CORE["Application / Domain"]
    PUB["Publication Use Case"]
    BLOCK["Page Block Service"]
    REG["Object Type Registry"]
    RENDER["Page & Object Renderer"]
    AUDIT["Audit Service"]
  end
  subgraph INFRA["Infrastructure"]
    DB["Repository / Relational DB"]
    FS["Storage Adapter"]
    DRIVE["Google Drive Adapter"]
    YT["YouTube Embed Adapter"]
  end
  ID --> PAGE
  ID --> NAV
  ID --> EDIT
  ID --> OBJ
  PAGE --> PUB
  EDIT --> BLOCK
  EDIT --> OBJ
  NAV --> PAGE
  OBJ --> REG
  OBJ --> MEDIA
  PAGE --> DB
  NAV --> DB
  BLOCK --> DB
  OBJ --> DB
  MEDIA --> FS
  OBJ --> DRIVE
  RENDER --> REG
  RENDER --> DB
  RENDER --> DRIVE
  RENDER --> YT
  PUB --> AUDIT
  BLOCK --> AUDIT
  OBJ --> AUDIT
~~~

## 2. Module responsibility

| ID | Modul | Tanggung jawab | Data utama | Akses |
|---|---|---|---|---|
| MOD-01 | Identity & Access | Login/session, user, role, permission | User, Role, Permission | Administrator mengelola; kedua role internal login |
| MOD-02 | Page Manager | Metadata, slug, Draft/Terbit, preview entry | Page | Kedua role internal |
| MOD-03 | Navigation Manager | Menu/Submenu tree, target Page, aktif/urutan | Navigation | Kedua role internal |
| MOD-04 | Page Editor | Editor.js, CKEditor, unsaved state, layout save | Page Block | Kedua role internal |
| MOD-05 | Object Library/Manager | Registry, instance CRUD, config validation, reuse | Object Type/Instance/Item | Kedua role internal |
| MOD-06 | Media Manager | Upload, metadata, preview/delivery, usage check | Media Asset | Kedua role internal |
| MOD-07 | Public Renderer | Published page, navigation, object rendering | Page/Block/Object | Publik read; preview terlindungi |
| MOD-08 | Integration Adapters | Drive, YouTube, storage | External provider metadata | Server-controlled |
| MOD-09 | Site Settings | Identitas dan pengaturan satu website | Site Setting | Administrator Sistem |
| MOD-10 | Audit & Operations | Audit event dan log operasional | Audit Event | Administrator Sistem sesuai matrix |

## 3. Ownership dan kontrak
- Page Manager owns Page metadata/publication; Page Editor tidak mengelola lifecycle Page.
- Navigation Manager owns Menu/Submenu; hanya mereferensikan Page, tidak menghapusnya.
- Page Editor owns Page Block placement/order; tidak memiliki lifecycle Object Instance.
- Object Manager owns Object Instance/Item; Page Block menyimpan referensi reusable.
- Renderer hanya membaca domain data dan merender; tidak mengubah konten/status.
- Media Manager owns metadata/storage lifecycle; modul lain menggunakan referensi/usage yang tervalidasi.
- Adapter menormalisasi error provider dan tidak pernah mengekspos credential.
- Semua write melewati permission dan validasi domain. Tidak ada circular dependency.

## 4. Use case dan transaksi

| Use case | Orchestrator | Batas transaksi |
|---|---|---|
| Create Page | Page application service | Page + audit bila berlaku |
| Save Page layout | Page Block application service | perubahan block/order atomik |
| Create Object from Page | Object/Page application service | instance + placement atomik |
| Attach existing Object | Page Block service | placement + validasi instance |
| Update reusable Object | Object service | impact confirmation + update + audit |
| Publish Page | Publication service | status + metadata + audit |
| Reorder Navigation | Navigation service | validasi tree + reorder atomik |
| Delete Object | Object service | usage check + delete ter-lock |

## 5. Sumber
FR-001–075; Data & Content Rules; Role & Permission Matrix; Catatan_siANJING_ke-2.md §§13–15.
