# Diagram Arsitektur — PPID CMS

> Pemetaan komponen berikut mengikuti pembacaan file aktual yang dicatat dalam `docs/Catatan_siANJING.md`. Diagram hanya menunjukkan hubungan yang tercatat; tidak dimaksudkan sebagai diagram deployment fisik.

## Arsitektur aplikasi

```mermaid
flowchart TB
    Browser["Browser pengunjung / Manager"]

    subgraph HTTP["CodeIgniter 4 — Routes dan Filters"]
        Routes["app/Config/Routes.php"]
        Filters["app/Config/Filters.php<br/>CSRF · Shield session/group<br/>AdminSessionTimeout · LoginAttemptThrottle<br/>SuperAdminOnly"]
    end

    subgraph Controllers["Controllers"]
        Public["Controller publik<br/>Home · PublicPageController<br/>SitemapController · PublicWordPressNewsController<br/>PublicSocialImageController · EmbedHtmlAssetController"]
        Manager["Controller Manager<br/>Dashboard · Media · Halaman · Preview<br/>Objek · EmbedHtml · ItemKonten · Master"]
    end

    subgraph Services["Services dan Libraries aplikasi"]
        Renderer["PageRendererService"]
        Blocks["PageBlockService"]
        Dataset["IntegrationDatasetService"]
        WP["WordPressNewsSyncService"]
        SAPA["SapaStatisticsSyncService"]
        Drive["GoogleDriveAlbumSyncService"]
        DriveClient["GoogleDriveApiClient"]
        Trusted["TrustedSourceRegistry"]
        EmbedFile["EmbedHtmlFile"]
        Audit["AuditLogger"]
        Slides["LandingHeroSlides"]
    end

    subgraph Persistence["Database ppid"]
        CMS[("Halaman · Blok · Objek<br/>Item Konten · File · Navigasi")]
        Integration[("Cache WordPress · Metrik SAPA<br/>Log sinkronisasi")]
        Auth[("Users · Auth Shield · Settings<br/>Log Audit · Redirect · Indeks")]
    end

    subgraph Views["Views dan assets"]
        PublicViews["Views public<br/>layout · page · landing · objects"]
        ManagerViews["Views manager<br/>layout · dashboard · editor · forms"]
        Assets["assets/css · assets/js"]
    end

    subgraph External["Sumber eksternal yang tercatat"]
        WPAPI["WordPress REST API<br/>Matsafour"]
        SAPAAPI["Google Apps Script<br/>SAPA"]
        DriveAPI["Google Drive API v3"]
    end

    Browser --> Routes
    Routes --> Filters
    Filters --> Public
    Filters --> Manager

    Public --> Renderer
    Public --> Dataset
    Public --> EmbedFile
    Manager --> Blocks
    Manager --> Renderer
    Manager --> WP
    Manager --> SAPA
    Manager --> Drive
    Manager --> Audit
    Manager --> Trusted
    Manager --> Slides

    Renderer --> Blocks
    Renderer --> Dataset
    Renderer --> Trusted
    Renderer --> EmbedFile
    WP --> Dataset
    SAPA --> Dataset
    Drive --> DriveClient

    Renderer --> CMS
    Renderer --> Integration
    Blocks --> CMS
    Manager --> CMS
    Manager --> Auth
    WP --> Integration
    SAPA --> Integration
    Drive --> Integration
    Audit --> Auth

    Public --> PublicViews
    Manager --> ManagerViews
    PublicViews --> Assets
    ManagerViews --> Assets

    WP --> WPAPI
    SAPA --> SAPAAPI
    DriveClient --> DriveAPI
```

## Batas tanggung jawab yang tercatat

- **Routes dan Filters:** memetakan endpoint; area Manager memakai session, filter `ppidSession`, dan group filter. CSRF berlaku global. Otorisasi juga diperiksa di method controller.
- **Controller publik:** beranda, halaman berdasarkan slug, sitemap, endpoint dataset berita WordPress, social image, dan penyajian Embed HTML.
- **Controller Manager:** mengelola halaman/editor, preview, objek, upload Embed HTML, item konten, media, dashboard, master, settings, serta sinkronisasi manual.
- **PageBlockService:** satu-satunya service penempatan blok; mengelola Teks Kaya, referensi objek, urutan, media inline, sanitasi, soft delete, dan restore.
- **PageRendererService:** pusat pengambilan halaman dan blok untuk publik/preview; menerapkan aturan visibilitas, memuat dataset integrasi, membangun navigasi, lalu merender view.
- **IntegrationDatasetService:** menyediakan snapshot WordPress dan SAPA secara read-only. Snapshot dipersiapkan oleh service sinkronisasi.
- **Service sinkronisasi:** WordPress dan SAPA memperbarui snapshot lokal; Google Drive mengambil metadata/permission dan memperbarui snapshot album.
- **Views:** menerima data dari controller/service. View tidak menjadi sumber dataset bisnis.
- **Database:** nama tabel yang ditampilkan secara kelompok mengikuti Bagian 71 Catatan. Service integrasi juga menyebut tabel snapshot album Drive dalam catatan implementasi; tabel itu tidak dimasukkan ke ERD dump 27 tabel karena tidak tercantum di dump yang dianalisis.

## Rujukan pembacaan

- Routes, Filters, Auth dan role: Bagian 7–10.
- Controller publik dan Manager: Bagian 14–22.
- PageBlockService dan PageRendererService: Bagian 24.
- Dataset dan service integrasi: Bagian 26.
- View publik, Manager, dan asset: Bagian 32–37 dan 46.
- Skema dump: Bagian 71.
