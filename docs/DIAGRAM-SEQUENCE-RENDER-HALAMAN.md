# Sequence Diagram — Render Halaman Publik

> Urutan berikut disusun dari alur `Home`, `PublicPageController`, `PageRendererService`, `PageBlockService`, dan view publik yang dicatat dalam `docs/Catatan_siANJING.md`.

## Permintaan halaman dinamis

```mermaid
sequenceDiagram
    autonumber
    actor Visitor as Pengunjung
    participant Routes as Routes.php
    participant Controller as PublicPageController
    participant Renderer as PageRendererService
    participant Blocks as PageBlockService
    participant DB as Database
    participant Dataset as IntegrationDatasetService
    participant View as public/page + public/layout

    Visitor->>Routes: GET /{slug bertingkat}
    Routes->>Controller: Catch-all route halaman CMS
    Controller->>Renderer: findPublishedBySlug(slug)
    Renderer->>DB: Cari halaman dinamis publish dan belum terhapus
    DB-->>Renderer: Record halaman / tidak ditemukan

    alt Halaman tidak ditemukan
        Renderer-->>Controller: null
        Controller->>DB: Cari redirect dari_path
        DB-->>Controller: Target redirect (jika ada)
        Note over Controller,DB: Target dibatasi ke path internal dan halaman dinamis publish; satu hop
        Controller-->>Visitor: Redirect valid atau 404
    else Halaman ditemukan
        Controller->>Renderer: renderPage(page, preview=false)
        Renderer->>DB: Ambil blok aktif dan belum terhapus sesuai urutan
        Renderer->>Blocks: Sanitasi ulang Teks Kaya pada batas render
        Blocks-->>Renderer: Konten Teks Kaya tersanitasi
        Renderer->>DB: Ambil objek/jenis aktif yang diizinkan dan data item terkait
        opt Objek menggunakan dataset SAPA atau WordPress
            Renderer->>Dataset: Ambil snapshot integrasi read-only
            Dataset->>DB: Baca snapshot lokal
            DB-->>Dataset: Metrik SAPA / cache berita WordPress
            Dataset-->>Renderer: Dataset dan metadata sinkronisasi
        end
        Renderer->>DB: Ambil navigasi yang memenuhi status publish/aktif
        DB-->>Renderer: Menu dan submenu yang valid
        Renderer->>View: Render public/page lalu public/layout
        View-->>Controller: HTML halaman
        Controller-->>Visitor: HTTP response
    end
```

## Cabang beranda

```mermaid
flowchart TD
    Request([GET /]) --> Home["Home::index()"]
    Home --> Find["PageRendererService::findLandingPage()"]
    Find --> Canonical{"Row landing canonical<br/>belum terhapus tersedia?"}
    Canonical -->|Ya| Render["Render landing dengan renderer yang sama"]
    Canonical -->|Tidak| Fallback{"Landing lain publish,<br/>non-mockup, belum terhapus?"}
    Fallback -->|Ya| Render
    Fallback -->|Tidak| Empty["Tampilkan public/landing_empty"]
    Render --> Response([HTML beranda])
    Empty --> Response
```

## Batas perilaku yang dicatat

- Halaman dinamis publik harus berstatus publish dan belum terhapus.
- Halaman landing canonical diperlakukan khusus; renderer dapat menemukannya walaupun status editorial draft selama row landing canonical belum terhapus.
- Blok publik harus aktif dan belum terhapus. Objek harus termasuk tipe allowlist aktif dan instance aktif; objek mockup disaring pada mode publik sesuai aturan renderer.
- Teks Kaya disanitasi kembali pada batas render.
- Dataset WordPress/SAPA dibaca dari snapshot lokal melalui IntegrationDatasetService, bukan dipanggil langsung oleh view.
- Preview memakai `PagePreviewController` dan renderer dengan mode preview; preview tidak diindeks dan memakai header no-cache.

**Rujukan:** Bagian 14–15, Bagian 24, Bagian 26, dan Bagian 32–33.
