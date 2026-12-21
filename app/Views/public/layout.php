<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php
    $frameOrigins = array_values(array_unique(array_filter($page['embed_frame_origins'] ?? [], static fn ($origin) => is_string($origin) && preg_match('~^https://[A-Za-z0-9.-]+(?::[0-9]{1,5})?$~D', $origin))));
    if ($frameOrigins !== []) {
        $framePolicy = "frame-src 'self' " . implode(' ', $frameOrigins);
    }
    $settings = service('settings');
    $defaultTitle = trim((string) ($settings->get('Ppid.seo_judul_default') ?? ''));
    $defaultDescription = trim((string) ($settings->get('Ppid.seo_deskripsi_default') ?? ''));
    $defaultRobots = trim((string) ($settings->get('Ppid.seo_robots_default') ?? 'index,follow'));
    $seoDefaultImage = trim((string) ($settings->get('Ppid.seo_og_default') ?? ''));
    $isHomePage = trim((string) uri_string(), '/') === '' && (($page['rezim'] ?? '') === 'landing');
    $pageMetaTitle = trim((string) ($page['meta_title'] ?? ''));
    $pageMetaDescription = trim((string) ($page['meta_description'] ?? ''));
    // Site-wide SEO settings are authoritative on the homepage; page-level
    // metadata remains authoritative for individual content pages.
    $pageTitle = $isHomePage
        ? ($defaultTitle ?: ($pageMetaTitle ?: (string) ($page['judul'] ?? 'MTsN 4 Jombang')))
        : ($pageMetaTitle ?: ($defaultTitle ?: (string) ($page['judul'] ?? 'PPID MTsN 4 Jombang')));
    $description = $isHomePage
        ? ($defaultDescription ?: $pageMetaDescription)
        : ($pageMetaDescription ?: $defaultDescription);
    $isNoIndex = !empty($preview) || !empty($page['is_mockup']);
    // Keep the preview contract explicit: $isNoIndex = ! empty($preview).

    if (!empty($page['has_mockup_content'])) $isNoIndex = true;
    $seoRobots = $isNoIndex ? 'noindex,nofollow' : (trim((string) ($page['robots'] ?? '')) ?: $defaultRobots);
    
    $canonical = trim((string) ($page['canonical_url'] ?? ''));
    if ($canonical === '' && empty($preview)) $canonical = site_url(uri_string());
    $ogImage = site_url('seo/og-image.png');
    $ogImageMime = 'image/png';
    if (preg_match('~^/media/([1-9][0-9]*)$~D', $seoDefaultImage, $mediaMatch)) {
        $ogImage = site_url(ltrim($seoDefaultImage, '/'));
        $mediaMime = db_connect()->table('file')->select('mime_type')
            ->where('id', (int) $mediaMatch[1])->where('jenis', 'lokal')
            ->where('deleted_at', null)->get()->getRowArray()['mime_type'] ?? '';
        if (in_array($mediaMime, ['image/jpeg', 'image/png', 'image/gif', 'image/webp'], true)) $ogImageMime = $mediaMime;
    } elseif (filter_var($seoDefaultImage, FILTER_VALIDATE_URL) && in_array(strtolower((string) parse_url($seoDefaultImage, PHP_URL_SCHEME)), ['http','https'], true)) {
        $ogImage = $seoDefaultImage;
        $extension = strtolower(pathinfo((string) parse_url($seoDefaultImage, PHP_URL_PATH), PATHINFO_EXTENSION));
        $ogImageMime = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'gif' => 'image/gif', 'webp' => 'image/webp'][$extension] ?? '';
    }
    $favicon = trim((string) ($settings->get('Ppid.favicon_path') ?? ''));
    if (!preg_match('~^/media/[1-9][0-9]*$~D', $favicon)) $favicon = '';
    $faviconUrl = $favicon !== '' ? site_url(ltrim($favicon, '/')) : base_url('favicon.ico');
    $faviconType = $favicon !== '' ? 'image/png' : 'image/x-icon';
    $templateName = (string) ($template ?? 'default');
    ?>
    <?php if (!empty($framePolicy)): ?><meta http-equiv="Content-Security-Policy" content="<?= esc($framePolicy, 'attr') ?>"><?php endif ?>
    <title><?= esc($pageTitle) ?></title>
    <?php if ($description !== ''): ?><meta name="description" content="<?= esc($description, 'attr') ?>"><?php endif ?>
    <meta name="robots" content="<?= esc($seoRobots, 'attr') ?>">
    <?php if ($canonical !== ''): ?><link rel="canonical" href="<?= esc($canonical, 'attr') ?>"><?php endif ?>
    <meta property="og:type" content="website"><meta property="og:title" content="<?= esc($pageTitle, 'attr') ?>">
    <?php if ($description !== ''): ?><meta property="og:description" content="<?= esc($description, 'attr') ?>"><?php endif ?>
    <?php if ($canonical !== ''): ?><meta property="og:url" content="<?= esc($canonical, 'attr') ?>"><?php endif ?>
    <?php if ($ogImage !== ''): ?><meta property="og:image" content="<?= esc($ogImage, 'attr') ?>"><meta property="og:image:secure_url" content="<?= esc($ogImage, 'attr') ?>"><?php if ($ogImageMime !== ''): ?><meta property="og:image:type" content="<?= esc($ogImageMime, 'attr') ?>"><?php endif ?><meta name="twitter:image" content="<?= esc($ogImage, 'attr') ?>"><?php endif ?>
    <meta name="twitter:card" content="<?= $ogImage !== '' ? 'summary_large_image' : 'summary' ?>">
    <link rel="icon" href="<?= esc($faviconUrl, 'attr') ?>" type="<?= esc($faviconType, 'attr') ?>">
    <link rel="stylesheet" href="<?= esc(base_url('assets/css/public-site.css') . '?v=20261221-responsive-r1', 'attr') ?>">
    <?php if ($templateName === 'landing'): ?><link rel="stylesheet" href="<?= esc(base_url('assets/css/landing-page.css') . '?v=20261221-revisi-tampilan-1', 'attr') ?>"><?php endif ?>
</head>
<?php
$siteName = trim((string) ($settings->get('Ppid.nama_situs') ?? '')) ?: 'PPID MTsN 4 Jombang';
$schoolName = trim((string) ($settings->get('Ppid.nama_madrasah') ?? '')) ?: 'MTsN 4 Jombang';
$logoPath = trim((string) ($settings->get('Ppid.logo_path') ?? ''));
if (!preg_match('~^/media/[1-9][0-9]*$~D', $logoPath)) $logoPath = '';
$footerText = trim((string) ($settings->get('Ppid.footer_teks') ?? ''));
$footerCredit = trim((string) ($settings->get('Ppid.footer_kredit') ?? ''));
$publicAddress = trim((string) ($settings->get('Ppid.alamat') ?? ''));
$publicEmail = trim((string) ($settings->get('Ppid.email') ?? ''));
$publicPhone = trim((string) ($settings->get('Ppid.telepon') ?? ''));
$channels = [
    ['Website','https://mtsn4jombang.sch.id'], ['Instagram','https://www.instagram.com/mtsn4jombang/'],
    ['TikTok','https://www.tiktok.com/@mtsn4jombang'], ['Facebook','https://www.facebook.com/KabarMatsaFour'],
    ['YouTube','https://www.youtube.com/@MTsN4JBG'], ['WhatsApp','https://wa.me/6285646409921'],
    ['Email',$publicEmail !== '' ? 'mailto:' . $publicEmail : ''],
    ['Telepon',$publicPhone !== '' ? 'tel:' . preg_replace('/[^0-9+]/', '', $publicPhone) : ''],
];
?>
<body class="layout-<?= esc($templateName, 'attr') ?>">
<a class="skip-link" href="#site-content">Lewati ke konten utama</a>
<header class="site-header">
    <div class="site-header-inner">
        <a class="site-brand" href="<?= esc(site_url('/'), 'attr') ?>">
            <span class="site-brand-mark" aria-hidden="true"><?php if ($logoPath !== ''): ?><img src="<?= esc(site_url(ltrim($logoPath, '/')), 'attr') ?>" alt=""><?php else: ?><?= esc(mb_substr($siteName, 0, 1)) ?><?php endif ?></span>
            <span class="site-brand-copy"><strong>MTsN 4 JOMBANG</strong><small>Portal Informasi Terpadu</small></span>
        </a>
        <a class="site-header-cta" href="https://spmb.mtsn4jombang.org/" target="_blank" rel="noopener noreferrer" aria-label="Buka portal SPMB MTsN 4 Jombang">SPMB</a>
    </div>
</header>
<?= view('public/navigation', ['navigation' => $navigation ?? []]) ?>
<div class="site-content" id="site-content">
    <?php if ($templateName === 'landing' && !empty($landingHero)): ?><?= $landingHero ?><?php endif ?>
    <?php if (!empty($preview) || !empty($hasPageContent)): ?>
    <main>
        <?php if (!empty($preview)): ?><div class="preview-banner" role="status">Mode pratinjau — konten ini belum tentu tampil untuk pengunjung publik.</div><?php endif ?>
        <article>
            <header class="page-heading">
                <?php if ($templateName !== 'landing'): ?>
                    <?php
                    $trail = [];
                    $herePaths = [
                        rtrim((string) parse_url(site_url(uri_string()), PHP_URL_PATH), '/'),
                        rtrim('/' . trim((string) uri_string(), '/'), '/'),
                    ];
                    foreach (($navigation ?? []) as $parent) {
                        foreach (($parent['children'] ?? []) as $child) {
                            $path = rtrim((string) parse_url((string) ($child['url'] ?? ''), PHP_URL_PATH), '/');
                            if ($path !== '' && in_array($path, $herePaths, true)) { $trail = [$parent, $child]; break 2; }
                        }
                    }
                    ?>
                    <?php if ($trail !== []): ?>
                    <nav class="breadcrumb" aria-label="Breadcrumb">
                        <ol>
                            <li><a href="<?= esc(site_url('/'), 'attr') ?>">Beranda</a></li>
                            <li><?= esc($trail[0]['nama'] ?? '') ?></li>
                            <li aria-current="page"><?= esc($trail[1]['nama'] ?? '') ?></li>
                        </ol>
                    </nav>
                    <?php endif ?>
                    <?php if (!empty($page['is_mockup'])): ?><p><span class="mockup-note">Konten simulasi</span></p><?php endif ?>
                    <h1><?= esc($page['judul'] ?? '') ?></h1>
                    <?php if (!empty($page['ringkasan'])): ?><p class="page-summary"><?= esc($page['ringkasan']) ?></p><?php endif ?>
                <?php endif ?>
            </header>
            <?= $content ?? '' ?>
        </article>
    </main>
    <?php endif ?>
</div>
<footer class="site-footer">
    <div class="site-footer-inner">
        <div class="site-footer-identity"><strong><?= esc($schoolName) ?></strong><?php if ($footerText !== ''): ?><p><?= esc($footerText) ?></p><?php endif ?></div>
        <div class="site-footer-links">
            <h2>Kontak Resmi</h2>
            <?php if ($publicAddress !== ''): ?><p class="site-footer-address"><?= esc($publicAddress) ?></p><?php endif ?>
            <h2>Kanal Resmi</h2>
            <nav aria-label="Kanal resmi madrasah"><ul class="site-footer-channels">
                <?php foreach ($channels as [$label,$url]): if ($url === '') continue; ?>
                <li><a href="<?= esc($url, 'attr') ?>"<?= str_starts_with($url, 'https://') ? ' target="_blank" rel="noopener noreferrer"' : '' ?>><?= esc($label) ?></a></li>
                <?php endforeach ?>
            </ul></nav>
        </div>
        <div class="site-footer-bottom"><span>© <?= date('Y') ?> <?= esc($schoolName) ?>. Hak cipta dilindungi.</span><?php if ($footerCredit !== ''): ?><span><?= esc($footerCredit) ?></span><?php endif ?></div>
    </div>
</footer>
<script>
(() => {
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const targets = Array.from(document.querySelectorAll('.layout-landing [data-reveal]'));
    if (!reducedMotion && 'IntersectionObserver' in window && targets.length) {
        const revealObserver = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                entry.target.classList.add('is-revealed');
                revealObserver.unobserve(entry.target);
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -28px 0px' });
        targets.forEach((target) => {
            target.classList.add('motion-pending');
            revealObserver.observe(target);
        });
    }
    const counters = Array.from(document.querySelectorAll('.layout-landing [data-count-up="true"]'));
    if (reducedMotion || !('IntersectionObserver' in window) || !counters.length) return;
    const parseLocalized = (value) => {
        const normalized = value.trim().replace(/\./g, '').replace(',', '.');
        if (!/^-?\d+(?:\.\d+)?$/.test(normalized)) return null;
        return Number(normalized);
    };
    const counterObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            const node = entry.target;
            counterObserver.unobserve(node);
            const original = node.textContent.trim();
            const target = parseLocalized(original);
            if (target === null || !Number.isFinite(target)) return;
            const decimals = (original.split(',')[1] || '').length;
            const formatter = new Intl.NumberFormat('id-ID', { maximumFractionDigits: decimals, minimumFractionDigits: decimals });
            const started = performance.now();
            const tick = (now) => {
                const progress = Math.min(1, (now - started) / 850);
                const eased = 1 - Math.pow(1 - progress, 3);
                node.textContent = formatter.format(target * eased);
                if (progress < 1) requestAnimationFrame(tick);
                else node.textContent = original;
            };
            requestAnimationFrame(tick);
        });
    }, { threshold: 0.55 });
    counters.forEach((counter) => counterObserver.observe(counter));
})();
</script>
<script src="<?= esc(base_url('assets/js/embed-html-bridge.js?v=20261221-wp-bridge-r2'), 'attr') ?>" defer></script>
</body>
</html>