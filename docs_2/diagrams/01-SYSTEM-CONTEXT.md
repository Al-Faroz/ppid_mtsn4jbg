# 01 — System Context Diagram

**Versi:** 0.3.0-draft | **Status:** Rancangan berdasarkan keputusan Tahap 2; bukan integrasi yang sudah berjalan.

## 1. Aktor dan sistem eksternal
- Administrator Sistem: akun, role/permission, konfigurasi sistem.
- Pengelola Konten: Page, Navigation, Page Block, Object Instance, Media; publish/delete langsung.
- Pengunjung Publik: membaca Page berstatus Terbit.
- Google Drive API: sumber eksternal Album Foto Google Drive; credential dikelola server.
- YouTube IFrame Player API: pemutar eksternal Video/Video Gallery di browser.

Email, analytics, payment, newsletter, dan identity provider eksternal tidak termasuk baseline.

## 2. Context diagram

~~~mermaid
flowchart LR
  SA["Administrator Sistem"]
  KC["Pengelola Konten"]
  PUB["Pengunjung Publik"]
  subgraph TRUST["Trust boundary — CMS LT"]
    CMS["CMS LT — single website"]
    AUTH["Management Area: Auth + Permission"]
    DOMAIN["Page / Navigation / Object Manager"]
    RENDER["Public Page Renderer"]
    DRIVEAD["Google Drive Adapter"]
    AUTH --> DOMAIN
    DOMAIN --> RENDER
    DOMAIN --> DRIVEAD
  end
  DRIVE["Google Drive API"]
  YT["YouTube IFrame Player API"]
  SA -->|"akun, role, konfigurasi"| AUTH
  KC -->|"konten, susunan, publikasi"| AUTH
  PUB -->|"HTTP(S) request"| RENDER
  RENDER -->|"HTML halaman Terbit"| PUB
  DRIVEAD <-->|"metadata dan foto sesuai izin"| DRIVE
  RENDER -->|"embed player"| YT
~~~

## 3. Data flow dan kontrol

| Alur | Data | Kontrol |
|---|---|---|
| Administrator → Management | akun, role, konfigurasi | session, CSRF, permission server-side |
| Pengelola → Management | metadata, blok, object config, media, publish/delete | validasi, permission, audit, transaksi |
| Pengunjung → Renderer | request path/slug | hanya Page Terbit; output encoding |
| CMS ↔ Drive | folder/file metadata dan foto | server-side API, secret aman, quota/error state |
| Browser → YouTube | video ID/embed | provider allowlist, privacy/embed policy |

## 4. Belum ditentukan
Hosting, domain, CDN, storage provider, SMTP, analytics, monitoring, dan identity provider. Jangan digambarkan seolah telah tersedia.

## 5. Sumber
Product Overview; FR-001–075; DEP-009 dan DEP-016; keputusan single-site dan role Tahap 2.
