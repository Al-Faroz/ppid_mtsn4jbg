<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php
        $frameOrigins = array_values(array_filter($page['embed_frame_origins'] ?? [], static fn ($origin) => is_string($origin) && preg_match('~^https://[A-Za-z0-9.-]+(?::[0-9]{1,5})?$~D', $origin)));
        if ($frameOrigins !== []):
            $framePolicy = "frame-src 'self' " . implode(' ', $frameOrigins);
    ?>
    <meta http-equiv="Content-Security-Policy" content="<?= esc($framePolicy, 'attr') ?>">
    <?php endif ?>
    <?php
        $seoSettings = service('settings');
        $seoDefaultTitle = trim((string) ($seoSettings->get('Ppid.seo_judul_default') ?? ''));
        $seoDefaultDescription = trim((string) ($seoSettings->get('Ppid.seo_deskripsi_default') ?? ''));
        $seoDefaultRobots = trim((string) ($seoSettings->get('Ppid.seo_robots_default') ?? 'index,follow'));
        $seoDefaultImage = trim((string) ($seoSettings->get('Ppid.seo_og_default') ?? ''));
        $seoTitle = trim((string) ($page['meta_title'] ?? '')) ?: ($seoDefaultTitle ?: (string) $page['judul']);
        $seoDescription = trim((string) ($page['meta_description'] ?? '')) ?: $seoDefaultDescription;
        // Search-indexing contract: !empty($preview) || !empty($page['is_mockup'])
        $isNoIndex = ! empty($preview);
        $isNoIndex = $isNoIndex || !empty($page['is_mockup']);
        if (!empty($page['has_mockup_content'])) {
            $isNoIndex = true;
        }
        $seoRobots = $isNoIndex ? 'noindex,nofollow' : (trim((string) ($page['robots'] ?? '')) ?: $seoDefaultRobots);
        $canonicalUrl = trim((string) ($page['canonical_url'] ?? ''));
        if ($canonicalUrl === '' && empty($preview)) {
            $canonicalUrl = site_url(uri_string());
        }
        $ogImage = '';
        if (preg_match('~^/media/[1-9][0-9]*$~D', $seoDefaultImage)) {
            $ogImage = site_url(ltrim($seoDefaultImage, '/'));
        } elseif (filter_var($seoDefaultImage, FILTER_VALIDATE_URL)
            && in_array(strtolower((string) parse_url($seoDefaultImage, PHP_URL_SCHEME)), ['http', 'https'], true)) {
            $ogImage = $seoDefaultImage;
        }
    ?>
    <?php
        $publicFaviconPath = trim((string) ($seoSettings->get('Ppid.favicon_path') ?? ''));
        if (!preg_match('~^/media/[1-9][0-9]*$~D', $publicFaviconPath)) $publicFaviconPath = '';
        $publicFaviconType = $publicFaviconPath !== '' ? 'image/png' : 'image/x-icon';
        $publicFaviconUrl = $publicFaviconPath !== '' ? site_url(ltrim($publicFaviconPath, '/')) : base_url('favicon.ico');
    ?>
    <link rel="icon" href="<?= esc($publicFaviconUrl, 'attr') ?>" type="<?= esc($publicFaviconType, 'attr') ?>">
    <title><?= esc($seoTitle) ?></title>
    <?php if ($seoDescription !== ''): ?><meta name="description" content="<?= esc($seoDescription, 'attr') ?>"><?php endif ?>
    <?php if ($canonicalUrl !== ''): ?><link rel="canonical" href="<?= esc($canonicalUrl, 'attr') ?>"><?php endif ?>
    <?php if ($isNoIndex): ?><meta name="robots" content="noindex,nofollow"><?php else: ?><meta name="robots" content="<?= esc($seoRobots, 'attr') ?>"><?php endif ?>
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= esc($seoTitle, 'attr') ?>">
    <?php if ($seoDescription !== ''): ?><meta property="og:description" content="<?= esc($seoDescription, 'attr') ?>"><?php endif ?>
    <?php if ($canonicalUrl !== ''): ?><meta property="og:url" content="<?= esc($canonicalUrl, 'attr') ?>"><?php endif ?>
    <?php if ($ogImage !== ''): ?><meta property="og:image" content="<?= esc($ogImage, 'attr') ?>"><?php endif ?>
    <meta name="twitter:card" content="<?= $ogImage !== '' ? 'summary_large_image' : 'summary' ?>">
    <meta name="twitter:title" content="<?= esc($seoTitle, 'attr') ?>">
    <?php if ($seoDescription !== ''): ?><meta name="twitter:description" content="<?= esc($seoDescription, 'attr') ?>"><?php endif ?>
    
    <link rel="stylesheet" href="<?= esc(base_url('assets/css/public-site.css') . '?v=20261221-visual-a', 'attr') ?>">
    <?php if (($template ?? '') === 'landing'): ?>
    <link rel="stylesheet" href="<?= esc(base_url('assets/css/landing-page.css') . '?v=20261221-visual-a', 'attr') ?>">
    <?php endif ?>
</head>
<?php
$publicSettings = service('settings');
$publicSiteName = trim((string) ($publicSettings->get('Ppid.nama_situs') ?? '')) ?: 'PPID MTsN 4 Jombang';
$publicSchoolName = trim((string) ($publicSettings->get('Ppid.nama_madrasah') ?? '')) ?: 'MTsN 4 Jombang';
$publicLogoPath = trim((string) ($publicSettings->get('Ppid.logo_path') ?? ''));
if (!preg_match('~^/media/[1-9][0-9]*$~D', $publicLogoPath)) $publicLogoPath = '';
$publicFooterText = trim((string) ($publicSettings->get('Ppid.footer_teks') ?? ''));
$publicFooterCredit = trim((string) ($publicSettings->get('Ppid.footer_kredit') ?? ''));
$publicAddress = trim((string) ($publicSettings->get('Ppid.alamat') ?? ''));
$publicEmail = trim((string) ($publicSettings->get('Ppid.email') ?? ''));
$publicPhone = trim((string) ($publicSettings->get('Ppid.telepon') ?? ''));
?>
<body class="layout-<?= esc(($template ?? 'default'), 'attr') ?>">
<a class="skip-link" href="#site-content">Lewati ke konten utama</a>
<header class="site-header"><div class="site-header-inner"><a class="site-brand" href="<?= site_url('/') ?>"><span class="site-brand-mark" aria-hidden="true"><?php if ($publicLogoPath !== ''): ?><img src="<?= esc(site_url(ltrim($publicLogoPath, '/')), 'attr') ?>" alt=""><?php else: ?><?= esc(mb_substr($publicSiteName, 0, 1)) ?><?php endif ?></span><span class="site-brand-copy"><strong><?= esc($publicSiteName) ?></strong><small><?= esc($publicSchoolName) ?></small></span></a><span class="site-header-note">PPID</span></div></header>
<?= view('public/navigation', ['navigation' => $navigation ?? []]) ?>
<div class="site-content" id="site-content">
<?php if (($template ?? '') === 'landing' && !empty($landingHero)): ?><?= $landingHero ?><?php endif ?>
<?php if (!empty($preview) || !empty($hasPageContent)): ?>
<main>
    <?php if (!empty($preview)): ?><div class="preview-banner">Mode pratinjau — konten ini belum tentu tampil untuk pengunjung publik.</div><?php endif ?>
    <article>
        <div class="page-heading">
            <?php if (!empty($page['is_mockup'])): ?><p><span class="mockup-note">Konten simulasi</span></p><?php endif ?>
            <?php if (($template ?? '') !== 'landing'): ?>
                <h1><?= esc($page['judul']) ?></h1>
                <?php if (!empty($page['ringkasan'])): ?><p class="page-summary"><?= esc($page['ringkasan']) ?></p><?php endif ?>
            <?php endif ?>
        </div>
        <?= $content ?? '' ?>
    </article>
</main>
<?php endif ?>
</div>
<?php $officialChannels = [
['Website','https://mtsn4jombang.sch.id'],['Instagram','https://www.instagram.com/mtsn4jombang/'],
['TikTok','https://www.tiktok.com/@mtsn4jombang'],['Facebook','https://www.facebook.com/KabarMatsaFour'],
['YouTube','https://www.youtube.com/@MTsN4JBG'],['WhatsApp','https://wa.me/6285646409921'],
['Email',$publicEmail !== '' ? 'mailto:'.$publicEmail : ''],['Telepon',$publicPhone !== '' ? 'tel:'.preg_replace('/[^0-9+]/', '', $publicPhone) : ''],
]; ?>
<footer class="site-footer">
    <div class="site-footer-inner">
        <div class="site-footer-identity">
            <strong><?= esc($publicSchoolName) ?></strong>
            <p><?= esc($publicFooterText) ?></p>
        </div>
        <div class="site-footer-links">
            <h2>Kontak Resmi</h2>
            <?php if ($publicAddress !== ''): ?><p class="site-footer-address"><?= esc($publicAddress) ?></p><?php endif ?>
            <h2>Kanal Resmi</h2>
            <nav aria-label="Kanal resmi madrasah"><ul class="site-footer-channels"><?php foreach ($officialChannels as [$label,$url]): ?><?php if ($url !== ''): ?><li><a href="<?= esc($url, 'attr') ?>"<?= str_starts_with($url, 'https://') ? ' target="_blank" rel="noopener noreferrer"' : '' ?>><?= esc($label) ?></a></li><?php endif ?><?php endforeach ?></ul></nav>
        </div>
        <div class="site-footer-bottom"><span>© <?= date('Y') ?> <?= esc($publicSchoolName) ?>. Hak cipta dilindungi.</span><?php if ($publicFooterCredit !== ''): ?><span><?= esc($publicFooterCredit) ?></span><?php endif ?></div>
    </div>
</footer>

<script>
(() => {
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reduceMotion || !('IntersectionObserver' in window)) return;
    const sections = Array.from(document.querySelectorAll('.layout-landing [data-reveal]'));
    if (!sections.length) return;
    document.body.classList.add('motion-enabled');
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            entry.target.classList.add('is-revealed');
            observer.unobserve(entry.target);
        });
    }, { threshold: 0.12, rootMargin: '0px 0px -36px 0px' });
    sections.forEach((section) => observer.observe(section));
})();
</script>
</body>
</html>