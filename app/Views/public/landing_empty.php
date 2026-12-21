<?php
$settings = service('settings');
$seoTitle = trim((string) ($settings->get('Ppid.seo_judul_default') ?? ''));
if ($seoTitle === '') {
    $seoTitle = 'Beranda — PPID MTsN 4 Jombang';
}
$seoDescription = trim((string) ($settings->get('Ppid.seo_deskripsi_default') ?? ''));
$seoRobots = trim((string) ($settings->get('Ppid.seo_robots_default') ?? 'index,follow'));
if ($seoRobots === '') {
    $seoRobots = 'index,follow';
}

$canonicalUrl = site_url('/');
$ogImage = site_url('seo/og-image.png');
$ogImageMime = 'image/png';
$seoOgDefault = trim((string) ($settings->get('Ppid.seo_og_default') ?? ''));

if (preg_match('~^/media/([1-9][0-9]*)$~D', $seoOgDefault, $mediaMatch)) {
    $ogImage = site_url(ltrim($seoOgDefault, '/'));
    $mediaMime = db_connect()->table('file')->select('mime_type')
        ->where('id', (int) $mediaMatch[1])
        ->where('jenis', 'lokal')
        ->where('deleted_at', null)
        ->get()->getRowArray()['mime_type'] ?? '';
    if (in_array($mediaMime, ['image/jpeg', 'image/png', 'image/gif', 'image/webp'], true)) {
        $ogImageMime = $mediaMime;
    }
} elseif (
    filter_var($seoOgDefault, FILTER_VALIDATE_URL)
    && in_array(strtolower((string) parse_url($seoOgDefault, PHP_URL_SCHEME)), ['http', 'https'], true)
) {
    $ogImage = $seoOgDefault;
    $extension = strtolower(pathinfo((string) parse_url($seoOgDefault, PHP_URL_PATH), PATHINFO_EXTENSION));
    $ogImageMime = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'gif' => 'image/gif', 'webp' => 'image/webp'][$extension] ?? '';
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($seoTitle) ?></title>
    <?php if ($seoDescription !== ''): ?>
    <meta name="description" content="<?= esc($seoDescription, 'attr') ?>">
    <?php endif ?>
    <meta name="robots" content="<?= esc($seoRobots, 'attr') ?>">
    <link rel="canonical" href="<?= esc($canonicalUrl, 'attr') ?>">
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= esc($seoTitle, 'attr') ?>">
    <?php if ($seoDescription !== ''): ?>
    <meta property="og:description" content="<?= esc($seoDescription, 'attr') ?>">
    <?php endif ?>
    <meta property="og:url" content="<?= esc($canonicalUrl, 'attr') ?>">
    <meta property="og:image" content="<?= esc($ogImage, 'attr') ?>">
    <meta property="og:image:secure_url" content="<?= esc($ogImage, 'attr') ?>">
    <?php if ($ogImageMime !== ''): ?>
    <meta property="og:image:type" content="<?= esc($ogImageMime, 'attr') ?>">
    <?php endif ?>
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= esc($seoTitle, 'attr') ?>">
    <?php if ($seoDescription !== ''): ?>
    <meta name="twitter:description" content="<?= esc($seoDescription, 'attr') ?>">
    <?php endif ?>
    <meta name="twitter:image" content="<?= esc($ogImage, 'attr') ?>">
    <link rel="stylesheet" href="<?= esc(base_url('assets/css/public-site.css') . '?v=20261221-public-rebuild-1', 'attr') ?>">
</head>
<body class="layout-landing">
    <main class="landing-unavailable">
        <section class="landing-unavailable-card" aria-labelledby="landing-unavailable-title">
            <h1 id="landing-unavailable-title">Beranda sedang disiapkan</h1>
            <p>Landing Page belum dikonfigurasi. Silakan kembali lagi nanti.</p>
            <a href="<?= esc(site_url('/'), 'attr') ?>">Muat ulang Beranda</a>
        </section>
    </main>
</body>
</html>
