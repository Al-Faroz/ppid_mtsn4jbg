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
        $ogImage = filter_var($seoDefaultImage, FILTER_VALIDATE_URL) && in_array(strtolower((string) parse_url($seoDefaultImage, PHP_URL_SCHEME)), ['http', 'https'], true)
            ? $seoDefaultImage
            : '';
    ?>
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
    <style>
        :root{font-family:system-ui,-apple-system,"Segoe UI",sans-serif;color:#17212b;background:#f7f8fa;font-synthesis:none}
        body.layout-landing{background:#edf4f0}
        body.layout-article main{width:min(780px,calc(100% - 2rem));}
        body.layout-article .page-summary{max-width:62ch}
        body.layout-wide header,body.layout-wide main,body.layout-wide footer{width:min(1320px,calc(100% - 2rem));}
        body.layout-landing header{width:min(1200px,calc(100% - 2rem));padding:1.25rem 0}
        body.layout-landing main{width:min(1200px,calc(100% - 2rem));background:transparent;padding:clamp(1rem,3vw,2rem) 0;border-radius:0;box-shadow:none;min-height:0}
        body.layout-landing article>h1{font-size:clamp(2.2rem,5vw,3.8rem);line-height:1.08;color:#174b3a;max-width:18ch;margin:.5rem 0 1rem}
        body.layout-landing article>.page-summary{max-width:68ch;font-size:1.1rem}
        body.layout-landing .page-block{margin:1.25rem 0}
        *{box-sizing:border-box}body{margin:0;line-height:1.65}a{color:#145b49}header,main,footer{width:min(1100px,calc(100% - 2rem));margin-inline:auto}
        header{padding:2rem 0 1rem}header a{text-decoration:none;font-weight:700;color:inherit}
        main{background:#fff;padding:clamp(1.2rem,4vw,3rem);border-radius:1rem;min-height:55vh;box-shadow:0 8px 30px #14202b0b}
        h1{font-size:clamp(1.8rem,4vw,2.6rem);line-height:1.2;margin:.25rem 0 1rem}h2,h3{line-height:1.3}
        .page-summary{color:#52616b;font-size:1.08rem;margin-bottom:2rem}.page-block{margin:1.5rem 0}
        .rich-content img{max-width:100%;height:auto}.rich-content figure{margin:1rem 0}.rich-content figcaption{color:#65727d;font-size:.9rem}
        .object-card{border:1px solid #e4e9ed;border-radius:.8rem;padding:1rem;margin:1rem 0}.object-card h2{margin-top:0}.embed-frame{width:100%;overflow:hidden;border:1px solid #e4e9ed;border-radius:.5rem;background:#fff}.embed-frame iframe{display:block;max-width:100%}
        .stat-value{font-size:2rem;font-weight:750;color:#145b49}.muted{color:#65727d}.responsive-table{overflow-x:auto}
        table{border-collapse:collapse;width:100%;min-width:480px}th,td{text-align:left;padding:.7rem;border-bottom:1px solid #e5e9ed;vertical-align:top}
        .agenda-item{padding:.8rem 0;border-bottom:1px solid #e5e9ed}.agenda-date{font-weight:700;color:#145b49}
        .chart-list{display:grid;gap:.8rem}.chart-row{display:grid;grid-template-columns:minmax(90px,1fr) 3fr auto;gap:.7rem;align-items:center}
        .chart-track{height:12px;background:linear-gradient(to right,transparent 49.7%,#9aa9a2 49.7%,#9aa9a2 50.3%,transparent 50.3%),#edf1ef;border-radius:99px;overflow:hidden;position:relative}.chart-bar{height:100%;position:absolute;top:0;border-radius:99px}
        .mockup-note{font-size:.8rem;color:#8a5b16;background:#fff8e8;padding:.25rem .5rem;border-radius:.3rem}
        footer{padding:2rem 0;color:#65727d;font-size:.9rem}.preview-banner{background:#fff3cd;color:#664d03;padding:.75rem 1rem;margin-bottom:1rem;border-radius:.5rem}
        article figure.shape-left,article figure.shape-right{max-width:48%;margin:.25rem 1.25rem .8rem 0;shape-margin:12px}
        article figure.shape-left{float:left}article figure.shape-right{float:right;margin:.25rem 0 .8rem 1.25rem}
        article figure.shape-left img,article figure.shape-right img{max-width:100%;height:auto}
        @media(max-width:640px){article figure.shape-left,article figure.shape-right{float:none;max-width:100%;margin:1rem auto;text-align:center;shape-outside:none!important}}
        @media(max-width:640px){header{padding-top:1.2rem}.chart-row{grid-template-columns:1fr auto}.chart-track{grid-column:1/-1;grid-row:2}.chart-row strong{grid-column:2;grid-row:1}}
    </style>
</head>
<body class="layout-<?= esc(($template ?? 'default'), 'attr') ?>">
<header><a href="<?= site_url('/') ?>">PPID MTsN 4 Jombang</a></header>
<?= view('public/navigation', ['navigation' => $navigation ?? []]) ?>
<main>
    <?php if (!empty($preview)): ?><div class="preview-banner">Mode pratinjau — konten ini belum tentu tampil untuk pengunjung publik.</div><?php endif ?>
    <article>
        <?php if (!empty($page['is_mockup'])): ?><p><span class="mockup-note">Konten simulasi</span></p><?php endif ?>
        <h1><?= esc($page['judul']) ?></h1>
        <?php if (!empty($page['ringkasan'])): ?><p class="page-summary"><?= esc($page['ringkasan']) ?></p><?php endif ?>
        <?= $content ?? '' ?>
    </article>
</main>
<footer>PPID MTsN 4 Jombang</footer>
<script>
document.querySelectorAll('article figure.shape-left,article figure.shape-right').forEach(function(figure){
    const image=figure.querySelector('img');
    if(!image)return;
    const applyShape=function(){if(image.naturalWidth>0)figure.style.shapeOutside='url("'+image.currentSrc.replace(/["\\]/g,'')+'")';};
    if(image.complete)applyShape();else image.addEventListener('load',applyShape,{once:true});
});
</script>
</body>
</html>
