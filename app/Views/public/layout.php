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
        .stat-value{font-size:2rem;font-weight:750;color:#145b49}.stat-value.stat-color-forest{color:#145b49}.stat-value.stat-color-emerald{color:#16845d}.stat-value.stat-color-teal{color:#168c91}.stat-value.stat-color-mint{color:#69a98d}.stat-value.stat-color-gold{color:#c18b2b}.stat-value.stat-color-white{color:#64748b}.muted{color:#65727d}.responsive-table{overflow-x:auto}
        table{border-collapse:collapse;width:100%;min-width:480px}th,td{text-align:left;padding:.7rem;border-bottom:1px solid #e5e9ed;vertical-align:top}
        .agenda-item{padding:.8rem 0;border-bottom:1px solid #e5e9ed}.agenda-date{font-weight:700;color:#145b49}
        .chart-scroll{max-width:100%;overflow-x:auto}.chart-svg{display:block;max-width:100%}.chart-pie{display:block;max-width:100%;height:auto;margin:1rem auto}.chart-legend{display:flex;flex-wrap:wrap;gap:.6rem 1rem;list-style:none;padding:0;margin:1rem 0}.chart-legend li{display:flex;align-items:center;gap:.4rem}.chart-legend-swatch{display:inline-block;width:.75rem;height:.75rem;border-radius:2px;flex:0 0 auto}.chart-swatch-0{background:#145b49}.chart-swatch-1{background:#16845d}.chart-swatch-2{background:#168c91}.chart-swatch-3{background:#69a98d}.chart-swatch-4{background:#c18b2b}.chart-swatch-5{background:#64748b}.chart-swatch-6{background:#7c5cbf}.chart-swatch-7{background:#c05b75}.chart-swatch-8{background:#3d78a8}.chart-swatch-9{background:#9a7048}.chart-list{display:grid;gap:.8rem}.chart-row{display:grid;grid-template-columns:minmax(90px,1fr) 3fr auto;gap:.7rem;align-items:center}
        .chart-track{height:12px;background:linear-gradient(to right,transparent 49.7%,#9aa9a2 49.7%,#9aa9a2 50.3%,transparent 50.3%),#edf1ef;border-radius:99px;overflow:hidden;position:relative}.chart-bar{height:100%;position:absolute;top:0;border-radius:99px}
        .mockup-note{font-size:.8rem;color:#8a5b16;background:#fff8e8;padding:.25rem .5rem;border-radius:.3rem}
        footer{padding:2rem 0;color:#65727d;font-size:.9rem}.preview-banner{background:#fff3cd;color:#664d03;padding:.75rem 1rem;margin-bottom:1rem;border-radius:.5rem}
        article figure.shape-left,article figure.shape-right{max-width:48%;margin:.25rem 1.25rem .8rem 0;shape-margin:12px}
        article figure.shape-left{float:left}article figure.shape-right{float:right;margin:.25rem 0 .8rem 1.25rem}
        article figure.shape-left img,article figure.shape-right img{max-width:100%;height:auto}
        @media(max-width:640px){article figure.shape-left,article figure.shape-right{float:none;max-width:100%;margin:1rem auto;text-align:center;shape-outside:none!important}}
        @media(max-width:640px){header{padding-top:1.2rem}.chart-row{grid-template-columns:1fr auto}.chart-track{grid-column:1/-1;grid-row:2}.chart-row strong{grid-column:2;grid-row:1}}

:root{font-family:Inter,ui-sans-serif,system-ui,-apple-system,'Segoe UI',sans-serif;color:#1c2b25;background:#f4f7f5}
body{background:#f4f7f5;color:#24332c}
.site-header{background:linear-gradient(110deg,#103d30,#1e5b43);color:#fff}
.site-header-inner{width:min(1200px,calc(100% - 2rem));min-height:82px;margin:auto;display:flex;align-items:center;justify-content:space-between;gap:1.5rem;padding:1rem 0}
.site-brand{display:inline-flex;align-items:center;gap:.8rem;color:#fff;text-decoration:none}
.site-brand-mark{display:grid;place-items:center;overflow:hidden;width:2.8rem;height:2.8rem;border:1px solid #ffffff55;border-radius:.85rem;background:#ffffff16;font-size:1.05rem;font-weight:800}
.site-brand-mark img{display:block;width:100%;height:100%;object-fit:contain;background:#fff;padding:.2rem;border-radius:.65rem}.site-brand-copy{display:grid;line-height:1.3}.site-brand-copy strong{font-size:1.04rem}.site-brand-copy small{margin-top:.2rem;color:#d2e6dc;font-size:.78rem}
.site-header-note{color:#d2e6dc;font-size:.86rem;text-align:right}
main{width:min(1120px,calc(100% - 2rem));margin:2rem auto 3rem;padding:clamp(1.35rem,4vw,3.2rem);border:1px solid #e7ede9;border-radius:1.15rem;background:#fff;box-shadow:0 14px 42px rgba(23,51,38,.055);min-height:50vh}
.page-heading{max-width:78ch;margin:0 0 2.25rem;padding-bottom:1.5rem;border-bottom:1px solid #edf1ee}
h1{font-size:clamp(2rem,4.4vw,3.1rem);line-height:1.13;letter-spacing:-.035em;color:#183f31;margin:.25rem 0 .85rem}
h2,h3,h4{line-height:1.3;letter-spacing:-.015em;color:#244b3b}
.page-summary{max-width:68ch;color:#64746c;font-size:1.08rem;margin:0}
.page-content{display:grid;gap:1.4rem;min-width:0}.page-block-wrap{min-width:0}.page-block{margin:0;min-width:0}
.rich-content{color:#34443c;font-size:1rem;overflow-wrap:anywhere}
.rich-content>*:first-child{margin-top:0}.rich-content>*:last-child{margin-bottom:0}
.rich-content h2,.rich-content h3{margin:1.7rem 0 .7rem}.rich-content p{margin:.75rem 0}
.rich-content ul,.rich-content ol{padding-left:1.45rem}.rich-content li{margin:.3rem 0}
.rich-content blockquote{margin:1.25rem 0;padding:.8rem 1.15rem;border-left:4px solid #8ab9a0;background:#f3f8f5;color:#52645a;border-radius:0 .65rem .65rem 0}
.rich-content hr{border:0;border-top:1px solid #e5ece7;margin:1.5rem 0}
.rich-content img{max-width:100%;height:auto;border-radius:.7rem}.rich-content figure{margin:1.25rem 0}
.rich-content figcaption{color:#718078;font-size:.88rem;margin-top:.4rem}
.object-card{padding:clamp(1rem,2.5vw,1.5rem);border:1px solid #e4ece7;border-radius:.9rem;background:#fff;box-shadow:0 7px 22px rgba(22,54,39,.035)}
.object-card h2{margin:.1rem 0 .85rem}
.responsive-table{max-width:100%;overflow-x:auto;border:1px solid #e7ede9;border-radius:.65rem}
th,td{padding:.75rem .85rem;border-bottom:1px solid #e8eeea}th{background:#f3f7f4;color:#355344;font-size:.87rem;font-weight:700}
.agenda-item{padding:.9rem 0;border-bottom:1px solid #e8eeea}.agenda-item:last-child{border-bottom:0}
.layout-article main{width:min(850px,calc(100% - 2rem))}.layout-wide main{width:min(1360px,calc(100% - 2rem))}
.layout-landing{background:#edf4f0}.layout-landing .site-header-inner{min-height:90px}
.layout-landing main{width:min(1200px,calc(100% - 2rem));margin:1.4rem auto 2.5rem;padding:clamp(1.25rem,4vw,3rem);border:1px solid #e0ebe3;border-radius:1.3rem;background:linear-gradient(145deg,#fff 0%,#f8fbf8 100%);box-shadow:0 18px 48px rgba(17,66,45,.075)}
.layout-landing .page-heading{max-width:100%;padding:clamp(1.2rem,4vw,2.4rem);margin:0 0 1.4rem;border:0;border-radius:1rem;background:linear-gradient(120deg,#123f32,#276b51);color:#fff}
.layout-landing .page-heading h1{font-size:clamp(2.5rem,6vw,4.4rem);max-width:15ch;color:#fff;margin:0 0 .8rem}
.layout-landing .page-summary{max-width:66ch;color:#e1eee8;font-size:clamp(1.05rem,2vw,1.2rem)}
.layout-landing .page-content{gap:1.2rem}
.layout-landing .page-content>.page-block-wrap:first-child .rich-content{padding:clamp(1.2rem,3vw,2rem);border:1px solid #dcebe1;border-radius:1rem;background:#f4f9f5;color:#345044;font-size:1.08rem}
.layout-landing .page-content>.page-block-wrap:first-child .rich-content p{max-width:75ch}
.layout-landing .page-content>.page-block-wrap>.object-card{border-radius:1rem}
footer{width:min(1200px,calc(100% - 2rem));margin:0 auto;padding:1.5rem 0 2.5rem;color:#738178;font-size:.88rem}
@media(max-width:700px){
body.layout-landing main,body.layout-article main,body.layout-wide main{width:calc(100% - 1rem);margin:1rem auto 1.5rem;padding:1rem;border-radius:.85rem}
.site-header-inner{align-items:flex-start;flex-direction:column;gap:.55rem;padding:1rem 0}.site-header-note{text-align:left}
main,.layout-article main,.layout-wide main,.layout-landing main{width:calc(100% - 1rem);margin:1rem auto 1.5rem;padding:1rem;border-radius:.85rem}
.layout-landing .page-heading{padding:1.35rem}.layout-landing .page-heading h1{font-size:clamp(2.2rem,11vw,3.3rem)}
article figure.shape-left,article figure.shape-right{float:none;max-width:100%;margin:1rem auto;text-align:center;shape-outside:none!important}
.chart-row{grid-template-columns:1fr auto}.chart-track{grid-column:1/-1;grid-row:2}.chart-row strong{grid-column:2;grid-row:1}
footer{padding:1rem 0 2rem}
}


body>header.site-header{width:100%;margin:0;padding:0}
body.layout-landing>header.site-header{width:100%;padding:0}
body.layout-article main{width:min(850px,calc(100% - 2rem))}
body.layout-landing main{width:min(1200px,calc(100% - 2rem));margin:1.4rem auto 2.5rem;padding:clamp(1.25rem,4vw,3rem);border:1px solid #e0ebe3;border-radius:1.3rem;background:linear-gradient(145deg,#fff 0%,#f8fbf8 100%);box-shadow:0 18px 48px rgba(17,66,45,.075)}


.public-cta-button{display:inline-flex;align-items:center;justify-content:center;gap:.45rem;min-height:2.75rem;margin:.2rem .45rem .2rem 0;padding:.7rem 1.05rem;border:1px solid #17634c;border-radius:.65rem;background:#17634c;color:#fff!important;text-decoration:none;font-size:.94rem;font-weight:700;line-height:1.25;box-shadow:0 5px 14px rgba(23,99,76,.13);transition:transform .15s ease,background .15s ease,box-shadow .15s ease}
.public-cta-button:hover{background:#104d3a;color:#fff!important;transform:translateY(-1px);box-shadow:0 8px 18px rgba(23,99,76,.18)}
.public-cta-button--outline{background:#fff;color:#17634c!important;box-shadow:none}
.public-cta-button--outline:hover{background:#edf6f0;color:#104d3a!important}
.datatable-search{display:flex;flex-wrap:wrap;align-items:end;gap:.55rem;margin:1rem 0}
.datatable-search label{flex:0 0 100%;font-size:.88rem;font-weight:650;color:#40574b}
.datatable-search input{flex:1 1 14rem;min-width:0;min-height:2.65rem;padding:.55rem .7rem;border:1px solid #cbd8d0;border-radius:.55rem;font:inherit}
.datatable-search button,.album-lightbox-header button{min-height:2.65rem;padding:.55rem .9rem;border:1px solid #17634c;border-radius:.55rem;background:#17634c;color:#fff;font:inherit;font-weight:650;cursor:pointer}
.datatable-search a{padding:.55rem}
.datatable-pagination{display:flex;flex-wrap:wrap;align-items:center;gap:.45rem;margin-top:1rem}
.datatable-pagination a{display:inline-grid;place-items:center;min-width:2.2rem;min-height:2.2rem;padding:.3rem .55rem;border:1px solid #d7e3db;border-radius:.5rem;text-decoration:none}
.datatable-pagination a[aria-current=page]{background:#17634c;color:#fff;border-color:#17634c}
.album-photo-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:1rem}.album-photo-grid.album-columns-2{grid-template-columns:repeat(2,minmax(0,1fr))}.album-photo-grid.album-columns-3{grid-template-columns:repeat(3,minmax(0,1fr))}.album-photo-grid.album-columns-4{grid-template-columns:repeat(4,minmax(0,1fr))}.album-photo-grid.album-columns-5{grid-template-columns:repeat(5,minmax(0,1fr))}.album-photo-grid.album-columns-6{grid-template-columns:repeat(6,minmax(0,1fr))}
.album-photo-item{min-width:0}
.album-photo-trigger{display:block;width:100%;padding:0;border:0;border-radius:.75rem;background:#edf3ef;overflow:hidden;cursor:zoom-in}
.album-photo-trigger:focus-visible{outline:3px solid #78b895;outline-offset:3px}
.album-photo-image{display:block;width:100%;aspect-ratio:4/3;object-fit:cover;transition:transform .2s ease}
.album-photo-trigger:hover .album-photo-image{transform:scale(1.035)}
.album-photo-caption{margin:.45rem 0 0;font-size:.88rem;color:#53645a}
.album-photo-link{margin:.35rem 0 0;font-size:.82rem}
.album-lightbox{width:min(96vw,1100px);max-width:96vw;max-height:94vh;padding:1rem;border:0;border-radius:.9rem;box-shadow:0 25px 80px rgba(0,0,0,.3)}
.album-lightbox::backdrop{background:rgba(8,24,17,.78);backdrop-filter:blur(3px)}
.album-lightbox-header{display:flex;align-items:center;justify-content:space-between;gap:1rem;margin-bottom:.75rem}
.album-lightbox-header p{margin:0;font-weight:650;color:#284738}
.album-lightbox-header button{min-height:2.3rem}
.album-lightbox>img{display:block;max-width:100%;max-height:78vh;width:auto;height:auto;margin:auto}
@media(max-width:850px){.album-photo-grid[class*='album-columns-']{grid-template-columns:repeat(3,minmax(0,1fr))}}
@media(max-width:600px){.album-photo-grid[class*='album-columns-']{grid-template-columns:repeat(2,minmax(0,1fr));gap:.7rem}.public-cta-button{width:100%;margin:.25rem 0}.datatable-search button{width:100%}}
@media(prefers-reduced-motion:reduce){.public-cta-button,.album-photo-image{transition:none}}

    
.sapa-dashboard{padding:clamp(1.15rem,2.5vw,1.8rem);background:linear-gradient(145deg,#fff 0%,#f5faf7 100%);border-color:#dcebe2}
.sapa-heading{display:flex;align-items:flex-start;justify-content:space-between;gap:1rem;margin-bottom:1.25rem}
.sapa-heading h2{margin:.1rem 0 .35rem;font-size:clamp(1.35rem,2.5vw,1.8rem)}
.sapa-heading p{margin:.25rem 0}.sapa-eyebrow{color:#087653;font-size:.76rem;font-weight:800;letter-spacing:.1em;text-transform:uppercase}
.sapa-source{flex:0 0 auto;padding:.4rem .7rem;border:1px solid #cce6d8;border-radius:999px;background:#eaf7ef;color:#176348;font-size:.78rem;font-weight:750}
.sapa-kpis{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:.8rem;margin:1rem 0}
.sapa-kpi{padding:1rem 1.1rem;border:1px solid #e1ece5;border-radius:.8rem;background:#fff}
.sapa-kpi>span,.sapa-kpi>small{display:block;color:#64756b;font-size:.82rem}.sapa-kpi>strong{display:block;margin:.2rem 0;color:#123f32;font-size:clamp(1.8rem,4vw,2.55rem);line-height:1.15;font-weight:850;font-variant-numeric:tabular-nums}
.sapa-kpi>strong small{font-size:.95rem;color:#64756b}.sapa-detail-grid{display:grid;grid-template-columns:1fr 1fr;gap:1rem}
.sapa-panel{min-width:0;padding:1rem;border:1px solid #e3ece6;border-radius:.8rem;background:#fff}
.sapa-panel h3{margin:0 0 .65rem;font-size:.82rem;line-height:1.3}
.sapa-distribution-row{display:grid;grid-template-columns:4.6rem minmax(2rem,1fr) 2.4rem;align-items:center;gap:.55rem;margin:.68rem 0;font-size:.82rem;color:#53665b}
.sapa-distribution-row strong{text-align:right;color:#284a39;font-variant-numeric:tabular-nums}
.sapa-bar{appearance:none;-webkit-appearance:none;display:block;width:100%;height:.52rem;border:0;border-radius:99px;overflow:hidden;background:#edf2ee}.sapa-bar::-webkit-progress-bar{background:#edf2ee;border-radius:99px}.sapa-bar::-webkit-progress-value{background:linear-gradient(90deg,#0b7655,#58b98a);border-radius:99px}.sapa-bar::-moz-progress-bar{background:linear-gradient(90deg,#0b7655,#58b98a);border-radius:99px}
.sapa-service-row{display:flex;align-items:center;justify-content:space-between;gap:.75rem;padding:.62rem 0;border-bottom:1px solid #edf1ee}
.sapa-service-row:last-child{border-bottom:0}.sapa-service-row>div{min-width:0}.sapa-service-row strong,.sapa-service-row small{display:block}.sapa-service-row strong{font-size:.74rem;line-height:1.3;color:#294b3b}.sapa-service-row small{margin-top:.1rem;color:#7b8980;font-size:.64rem}.sapa-service-row>span{flex:0 0 auto;color:#0b7655;font-size:.76rem;font-weight:850;font-variant-numeric:tabular-nums}.sapa-service-row>span small{display:inline;color:#75847b;font-weight:500}
.sapa-more-note{margin:.6rem 0 0;color:#7b8980;font-size:.78rem}.sapa-footnote{margin:1rem 0 0}
.sapa-recent-reviews{margin-top:1rem}.sapa-review{padding:.85rem 0;border-bottom:1px solid #edf1ee}.sapa-review:last-child{border-bottom:0;padding-bottom:0}.sapa-review header{display:flex;align-items:center;justify-content:space-between;gap:1rem}.sapa-review header strong{color:#294b3b}.sapa-review header span{flex:0 0 auto;color:#c18b2b;letter-spacing:.08em}.sapa-review>p{margin:.2rem 0 .5rem}.sapa-review blockquote{margin:.45rem 0 0;padding:.65rem .85rem;border-left:3px solid #b8d8c4;border-radius:0 .5rem .5rem 0;background:#f5f9f6;color:#485c50;white-space:normal;overflow-wrap:anywhere}
@media(max-width:720px){.sapa-detail-grid{grid-template-columns:1fr}.sapa-heading{flex-direction:column}.sapa-source{align-self:flex-start}}
@media(max-width:460px){.sapa-kpis{grid-template-columns:1fr}.sapa-distribution-row{grid-template-columns:4.2rem minmax(2rem,1fr) 2rem;gap:.4rem}}



/* Landing Page Opsi B: hero narrative and reusable SAPA dataset panel share one responsive grid. */
.layout-landing .page-content{display:grid;grid-template-columns:minmax(0,1.12fr) minmax(300px,.88fr);align-items:start;column-gap:1.35rem;row-gap:1.1rem}
.layout-landing .page-content>.page-block-wrap:first-child{display:contents}
.layout-landing .page-content>.page-block-wrap:first-child .rich-content{display:contents}
.layout-landing .page-content>.page-block-wrap:first-child .rich-content>section:first-child{grid-column:1;align-self:stretch;padding:clamp(1.25rem,3vw,2rem);border:1px solid #dcebe1;border-radius:1rem;background:linear-gradient(145deg,#f7fbf8,#edf6f0);color:#294b3b}
.layout-landing .page-content>.page-block-wrap:first-child .rich-content>section:first-child h2{margin-top:0;color:#123f32;font-size:clamp(1.35rem,2.5vw,1.8rem)}
.layout-landing .page-content>.page-block-wrap:first-child .rich-content>section:not(:first-child){grid-column:1/-1;padding:1.1rem 0;border-bottom:1px solid #e4ece6}
.layout-landing .page-content>.page-block-wrap:nth-child(2){grid-column:2;grid-row:1}
.layout-landing .page-content>.page-block-wrap:nth-child(n+3){grid-column:1/-1}
.layout-landing .sapa-dashboard{height:100%;padding:clamp(1rem,2vw,1.35rem);border:1px solid #d8e9de;border-radius:1rem;background:linear-gradient(160deg,#fff 0%,#f1f8f3 100%);box-shadow:0 12px 30px rgba(16,63,44,.07)}
.layout-landing .sapa-heading{display:block;margin-bottom:.8rem}
.layout-landing .sapa-heading h2{font-size:1.25rem}
.layout-landing .sapa-source{display:inline-flex;margin-top:.35rem}
.layout-landing .sapa-kpis{grid-template-columns:1fr 1fr;gap:.55rem;margin:.75rem 0}
.layout-landing .sapa-kpi{padding:.75rem;border-radius:.7rem}
.layout-landing .sapa-kpi>strong{font-size:clamp(1.55rem,3vw,2rem)}
.layout-landing .sapa-detail-grid{grid-template-columns:1fr;gap:.65rem}
.layout-landing .sapa-panel{padding:.8rem;border-radius:.7rem}
.layout-landing .sapa-recent-reviews{max-height:18rem;overflow:auto}
.news-card-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:1rem}
.news-card{display:flex;min-width:0;flex-direction:column;overflow:hidden;border:1px solid #e2ebe5;border-radius:.9rem;background:#fff;box-shadow:0 8px 24px rgba(22,54,39,.045)}
.news-card-image-link{display:block;overflow:hidden;background:#edf3ef}
.news-card-image{display:block;width:100%;aspect-ratio:16/9;object-fit:cover}
.news-card-image--empty{display:grid;place-items:center;color:#668073;font-size:.85rem;background:linear-gradient(135deg,#eaf3ed,#dcebe1)}
.news-card-body{display:flex;flex:1;flex-direction:column;align-items:flex-start;padding:1rem}
.news-card-date{color:#718078;font-size:.78rem}
.news-card h3{margin:.45rem 0 .55rem;font-size:1.05rem;line-height:1.35}
.news-card h3 a{color:#214b39;text-decoration:none}
.news-card h3 a:hover{text-decoration:underline}
.news-card-body p{display:-webkit-box;overflow:hidden;-webkit-box-orient:vertical;-webkit-line-clamp:3;margin:.1rem 0 .9rem;color:#617168;font-size:.9rem}
.news-card-readmore{margin-top:auto;padding-top:.4rem;color:#087653;font-weight:750;text-decoration:none}
@media(max-width:820px){.layout-landing .page-content{grid-template-columns:minmax(0,1fr)}.layout-landing .page-content>.page-block-wrap:nth-child(2){grid-column:1;grid-row:auto}.layout-landing .page-content>.page-block-wrap:first-child .rich-content>section:first-child,.layout-landing .page-content>.page-block-wrap:first-child .rich-content>section:not(:first-child){grid-column:1}.layout-landing .sapa-detail-grid{grid-template-columns:1fr 1fr}.news-card-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:560px){.layout-landing .sapa-detail-grid{grid-template-columns:1fr}.news-card-grid{grid-template-columns:1fr}}


/* Landing Opsi B refinement: place the page identity and SAPA snapshot side by side. */
.layout-landing article{display:grid;grid-template-columns:minmax(0,1.08fr) minmax(290px,.92fr);align-items:start;column-gap:1.35rem;row-gap:1.15rem}
.layout-landing .page-heading{grid-column:1;grid-row:1;margin:0;padding:clamp(1.35rem,3vw,2.2rem);min-height:100%;display:flex;flex-direction:column;justify-content:center}
.layout-landing .page-heading h1{max-width:13ch}
.layout-landing .page-content{display:contents}
.layout-landing .page-content>.page-block-wrap:first-child{display:contents}
.layout-landing .page-content>.page-block-wrap:first-child .rich-content{display:contents}
.layout-landing .page-content>.page-block-wrap:first-child .rich-content>section:first-child{grid-column:1;grid-row:2}
.layout-landing .page-content>.page-block-wrap:first-child .rich-content>section:not(:first-child){grid-column:1/-1}
.layout-landing .page-content>.page-block-wrap:nth-child(2){grid-column:2;grid-row:1 / span 2}
.layout-landing .page-content>.page-block-wrap:nth-child(n+3){grid-column:1/-1}
.layout-landing .page-content>.page-block-wrap:nth-child(2) .sapa-dashboard{height:100%}
.layout-landing .rich-content figure{max-width:100%;margin:1.1rem 0}
.layout-landing .rich-content figure img{display:block;width:100%;max-height:460px;object-fit:cover;border-radius:1rem}
.layout-landing .news-card{transition:transform .18s ease,box-shadow .18s ease}
.layout-landing .news-card:hover{transform:translateY(-3px);box-shadow:0 14px 30px rgba(16,63,44,.1)}
.layout-landing .news-card-image--empty{min-height:150px;aspect-ratio:16/9}
@media(max-width:820px){
 .layout-landing article{grid-template-columns:minmax(0,1fr);row-gap:1rem}
 .layout-landing .page-heading,.layout-landing .page-content>.page-block-wrap:first-child .rich-content>section:first-child,.layout-landing .page-content>.page-block-wrap:first-child .rich-content>section:not(:first-child),.layout-landing .page-content>.page-block-wrap:nth-child(2),.layout-landing .page-content>.page-block-wrap:nth-child(n+3){grid-column:1;grid-row:auto}
 .layout-landing .page-content>.page-block-wrap:nth-child(2) .sapa-dashboard{height:auto}
}
@media(prefers-reduced-motion:reduce){.layout-landing .news-card{transition:none}.layout-landing .news-card:hover{transform:none}}

/* Disable archived positional Opsi B grid rules; block order is semantic content order. */
.layout-landing .page-content>.page-block-wrap:nth-child(n){display:block;grid-column:1/-1;grid-row:auto}
.layout-landing .page-content>.page-block-wrap:first-child,.layout-landing .page-content>.page-block-wrap:first-child .rich-content{display:block}
/* Landing Page v3.3 semantic hero */
.layout-landing .page-heading{display:none}.layout-landing article{display:block}
.layout-landing .page-content{display:grid;grid-template-columns:minmax(0,1fr);gap:1.5rem}
.layout-landing .page-content>.page-block-wrap{grid-column:1/-1;min-width:0}
.layout-landing .page-content{grid-template-columns:repeat(12,minmax(0,1fr))}
.layout-landing .page-content>.page-block-wrap.is-cta{grid-column:span 4}
.layout-landing .page-content>.page-block-wrap.is-statistic{grid-column:span 3}
.layout-landing .page-content>.page-block-wrap.is-news,.layout-landing .page-content>.page-block-wrap.is-gallery,.layout-landing .page-content>.page-block-wrap.is-datatable{grid-column:1/-1}
.layout-landing .page-content>.page-block-wrap.is-cta .object-card{height:100%;display:flex;align-items:center;justify-content:center;text-align:center;padding:1rem}
.layout-landing .page-content>.page-block-wrap.is-cta .public-cta-button{width:100%;margin:0;min-height:3.2rem}
.layout-landing .page-content>.page-block-wrap.is-statistic .object-card{height:100%;padding:1rem}

.layout-landing .landing-hero{width:min(1200px,calc(100% - 2rem));margin:1.5rem auto 2.25rem;display:grid;grid-template-columns:minmax(0,1.08fr) minmax(320px,.92fr);gap:1.25rem;align-items:stretch;padding:clamp(1.25rem,3vw,2.2rem);border-radius:1.35rem;background-color:#123f32;background-image:linear-gradient(120deg,#123f32,#176b52);background-size:cover;background-position:center;box-shadow:0 18px 48px rgba(17,66,45,.16);color:#fff;min-height:390px}
.layout-landing .landing-hero-copy{display:flex;flex-direction:column;justify-content:center;min-width:0;padding:clamp(.25rem,2vw,1.2rem)}
.layout-landing .landing-simulation{align-self:flex-start;padding:.25rem .6rem;border-radius:99px;background:#fff2d8;color:#775116;font-size:.76rem;font-weight:700;margin-bottom:1rem}
.layout-landing .landing-slide[hidden]{display:none!important}.layout-landing .landing-slide h1{font-size:clamp(2.1rem,4.6vw,3.65rem);line-height:1.08;letter-spacing:-.04em;color:#fff;max-width:15ch;margin:0 0 1rem}
.layout-landing .landing-slide p{max-width:58ch;color:#e1eee8;font-size:clamp(1rem,1.5vw,1.14rem);margin:0 0 1.6rem}
.layout-landing .landing-hero-actions{display:flex;flex-wrap:wrap;gap:.7rem}.layout-landing .landing-btn{display:inline-flex;align-items:center;justify-content:center;min-height:46px;padding:.7rem 1.15rem;border-radius:.65rem;text-decoration:none;font-weight:700}
.layout-landing .landing-btn-primary{background:#fff;color:#123f32}.layout-landing .landing-btn-secondary{border:1px solid #ffffff9c;color:#fff;background:#ffffff12}
.layout-landing .landing-slider-controls{display:flex;align-items:center;gap:.65rem;margin-top:2rem}.layout-landing .landing-slider-controls button{width:36px;height:36px;border:1px solid #ffffff75;border-radius:50%;background:#ffffff12;color:#fff;font-size:1.3rem;cursor:pointer}
.layout-landing .landing-slide-dots{display:flex;gap:.4rem}.layout-landing .landing-slide-dots button{width:9px;height:9px;min-width:9px;min-height:9px;padding:0;border:0;background:#ffffff70}.layout-landing .landing-slide-dots button[aria-current=true]{width:24px;border-radius:99px;background:#fff}
.layout-landing .landing-hero-sapa{min-width:0;align-self:stretch}.layout-landing .landing-hero-sapa>.page-content{display:block}.layout-landing .landing-hero-sapa .page-block-wrap{margin:0}
.layout-landing .landing-hero-sapa .sapa-dashboard{height:100%;background:#fff;border:1px solid #d8e9de;border-radius:1rem;padding:clamp(1rem,2vw,1.35rem);box-shadow:0 12px 30px rgba(16,63,44,.12)}.layout-landing .landing-hero-sapa .sapa-dashboard h2{color:#123f32}
.layout-landing .landing-hero-sapa .sapa-kpis,.layout-landing .landing-hero-sapa .sapa-detail-grid{grid-template-columns:1fr 1fr}.layout-landing .landing-hero-sapa .sapa-recent-reviews{max-height:13rem;overflow:auto}
@media(max-width:860px){.layout-landing .landing-hero{grid-template-columns:minmax(0,1fr);min-height:0}}
@media(max-width:860px){.layout-landing .page-content>.page-block-wrap.is-cta{grid-column:span 6}.layout-landing .page-content>.page-block-wrap.is-statistic{grid-column:span 6}}
@media(max-width:560px){.layout-landing .page-content>.page-block-wrap.is-cta,.layout-landing .page-content>.page-block-wrap.is-statistic{grid-column:1/-1}}
@media(max-width:560px){.layout-landing .landing-hero{width:calc(100% - 1rem);margin:1rem auto 1.5rem;padding:1.1rem;gap:1rem;border-radius:1rem}.layout-landing .landing-slide h1{font-size:clamp(2rem,10vw,2.8rem)}.layout-landing .landing-hero-actions{display:grid;grid-template-columns:1fr}.layout-landing .landing-hero-sapa .sapa-detail-grid{grid-template-columns:1fr}}
@media(prefers-reduced-motion:reduce){.layout-landing .landing-slide,.layout-landing .landing-btn{transition:none!important}}

.site-footer{display:grid;gap:1rem}.site-footer p{margin:0}
.site-footer-channels{display:flex;flex-wrap:wrap;gap:.55rem .8rem;padding:0;margin:0;list-style:none}
.site-footer-channels a{display:inline-flex;align-items:center;min-height:2.25rem;padding:.35rem .65rem;border:1px solid #dce8e0;border-radius:999px;background:#fff;color:#245440;text-decoration:none;font-size:.88rem;font-weight:650}
.landing-contact{display:grid;grid-template-columns:minmax(0,.8fr) minmax(0,1.2fr);gap:1.5rem;margin:2rem 0 0;padding:clamp(1.2rem,3vw,2rem);border:1px solid #dce9e0;border-radius:1rem;background:linear-gradient(135deg,#f2f8f3,#fff)}
.landing-contact-eyebrow{margin:0 0 .35rem;color:#16704f;font-size:.76rem;font-weight:800;letter-spacing:.09em;text-transform:uppercase}
.landing-contact h2{margin:0 0 .55rem;color:#174b3a;font-size:clamp(1.35rem,2.5vw,1.8rem)}
.landing-contact-copy>p:last-child{margin:.3rem 0;color:#64746c}
.landing-contact-details{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:.75rem}
.landing-contact-item{display:grid;align-content:start;gap:.25rem;min-width:0;padding:.85rem;border:1px solid #e1ebe4;border-radius:.7rem;background:#fff}
.landing-contact-item strong{color:#456052;font-size:.78rem}
.landing-contact-item span,.landing-contact-item a{color:#244b3b;overflow-wrap:anywhere;text-decoration:none}
.landing-contact-item a:hover{text-decoration:underline}
@media(max-width:700px){.landing-contact{grid-template-columns:1fr;gap:1rem}.landing-contact-details{grid-template-columns:1fr}}
@media(max-width:860px){.layout-landing .landing-hero{grid-template-columns:minmax(0,1fr);min-height:0}.layout-landing .page-content>.page-block-wrap.is-cta,.layout-landing .page-content>.page-block-wrap.is-statistic{grid-column:span 6}}
@media(max-width:700px){.layout-landing .page-content>.page-block-wrap.is-news .news-card-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:560px){.layout-landing .landing-hero{width:calc(100% - 1rem);margin:1rem auto 1.25rem;padding:1rem}.layout-landing .landing-hero-sapa .sapa-detail-grid{grid-template-columns:1fr}.layout-landing .page-content>.page-block-wrap.is-cta,.layout-landing .page-content>.page-block-wrap.is-statistic{grid-column:1/-1}.layout-landing .page-content>.page-block-wrap.is-news .news-card-grid{grid-template-columns:1fr}.site-footer-channels{display:grid;grid-template-columns:repeat(2,minmax(0,1fr))}.site-footer-channels a{justify-content:center;text-align:center}}

    

        /* Landing page public-content cleanup and layout balance */
        .layout-landing .page-content{width:min(100%,1200px);margin-inline:auto;grid-template-columns:repeat(12,minmax(0,1fr));gap:clamp(1rem,2vw,1.5rem)}
        .layout-landing .page-content>.page-block-wrap{grid-column:1/-1;min-width:0}
        .layout-landing .page-content>.page-block-wrap.is-cta{grid-column:span 4}
        .layout-landing .page-content>.page-block-wrap.is-news{grid-column:1/-1}
        .layout-landing .page-content>.page-block-wrap.is-statistic{grid-column:span 3}
        .layout-landing .page-content>.page-block-wrap.is-gallery{grid-column:1/-1}
        .layout-landing .landing-hero{width:min(1200px,calc(100% - 3rem));grid-template-columns:minmax(0,1.12fr) minmax(360px,.88fr);min-height:420px}
        .layout-landing .landing-hero-sapa .sapa-dashboard{padding:1rem}
        .layout-landing .news-card-grid{grid-template-columns:repeat(3,minmax(0,1fr))}
        .layout-landing .news-card-image--empty{display:none}
        @media(max-width:860px){
         .layout-landing .landing-hero{grid-template-columns:minmax(0,1fr);width:calc(100% - 2rem);min-height:0}
         .layout-landing .page-content>.page-block-wrap.is-cta{grid-column:span 6}
         .layout-landing .page-content>.page-block-wrap.is-statistic{grid-column:span 6}
        }
        @media(max-width:560px){
         .layout-landing .page-content>.page-block-wrap.is-cta,.layout-landing .page-content>.page-block-wrap.is-statistic{grid-column:1/-1}
         .layout-landing .news-card-grid{grid-template-columns:1fr}
        }
    
/* Final landing refinement: desktop hierarchy, SAPA width, portal carousel and footer */
.layout-landing .landing-hero{
  width:min(1280px,calc(100% - 3rem));
  grid-template-columns:minmax(0,1fr) minmax(460px,1.12fr);
  min-height:420px;
  gap:clamp(1.25rem,2.4vw,2.25rem);
}
.layout-landing .landing-slide h1{font-size:clamp(1.85rem,3.1vw,2.8rem);max-width:17ch;line-height:1.12}
.layout-landing .landing-slide p{font-size:clamp(.92rem,1.15vw,1.04rem);max-width:52ch}
.layout-landing .landing-hero-sapa .sapa-dashboard{padding:clamp(1.25rem,2vw,1.8rem)}
.layout-landing .landing-hero-sapa .sapa-heading .sapa-eyebrow{font-size:clamp(.82rem,1vw,.95rem);letter-spacing:.08em}
.layout-landing .portal-services-slider{grid-column:1/-1;min-width:0;position:relative;padding:0 2.6rem}
.layout-landing .portal-services-track{display:flex;gap:1rem;overflow-x:auto;scroll-snap-type:x mandatory;scroll-behavior:smooth;scrollbar-width:none;padding:.35rem .1rem .8rem}
.layout-landing .portal-services-track::-webkit-scrollbar{display:none}
.layout-landing .portal-services-track>.page-block-wrap{flex:0 0 calc((100% - 2rem)/3);min-width:0;scroll-snap-align:start}
.layout-landing .portal-services-track>.page-block-wrap .page-block{height:100%;margin:0}
.layout-landing .portal-services-track>.page-block-wrap .public-cta-button{width:100%;min-height:3.4rem;margin:0}
.layout-landing .portal-services-controls{display:flex;justify-content:space-between;align-items:center;position:absolute;inset:50% 0 auto;transform:translateY(-50%);pointer-events:none}
.layout-landing .portal-services-controls button{pointer-events:auto;display:grid;place-items:center;width:2.25rem;height:2.25rem;border:1px solid #cbded2;border-radius:50%;background:#fff;color:#145b49;font-size:1.35rem;box-shadow:0 3px 12px #163d2b14;cursor:pointer}
.layout-landing .portal-services-controls button:disabled{opacity:.35;cursor:default}
.layout-landing .site-footer{width:100%;max-width:none;margin:2.5rem 0 0;padding:0;background:#103d30;color:#e7f2eb}
.layout-landing .site-footer-inner{width:min(1280px,calc(100% - 3rem));margin:auto;padding:2.5rem 0 1.25rem;display:grid;grid-template-columns:minmax(220px,.8fr) minmax(0,1.5fr);gap:2rem}
.layout-landing .site-footer-identity strong{display:block;color:#fff;font-size:1.15rem}
.layout-landing .site-footer-identity p{max-width:34ch;margin:.55rem 0;color:#c8ded1;font-size:.92rem}
.layout-landing .site-footer-links h2{margin:0 0 .8rem;color:#fff;font-size:.95rem}
.layout-landing .site-footer-channels{gap:.55rem;padding:0;margin:0;list-style:none}
.layout-landing .site-footer-channels a{min-height:2.3rem;padding:.4rem .8rem;border:1px solid #ffffff3b;border-radius:999px;background:#ffffff0d;color:#fff;font-size:.84rem}
.layout-landing .site-footer-channels a:hover{background:#ffffff20}
.layout-landing .site-footer-bottom{grid-column:1/-1;display:flex;justify-content:space-between;gap:1rem;padding-top:1rem;border-top:1px solid #ffffff2b;color:#b8d0c2;font-size:.78rem}
@media(max-width:980px){
 .layout-landing .landing-hero{grid-template-columns:minmax(0,1fr) minmax(380px,1fr)}
 .layout-landing .portal-services-track>.page-block-wrap{flex-basis:calc((100% - 1rem)/2)}
}
@media(max-width:860px){
 .layout-landing .landing-hero{grid-template-columns:minmax(0,1fr);width:calc(100% - 2rem);min-height:0}
 .layout-landing .landing-hero-sapa{max-width:none}
}
@media(max-width:560px){
 .layout-landing .landing-slide h1{font-size:clamp(1.8rem,8vw,2.35rem)}
 .layout-landing .portal-services-slider{padding:0 2rem}
 .layout-landing .portal-services-track>.page-block-wrap{flex-basis:100%}
 .layout-landing .site-footer-inner{width:calc(100% - 2rem);grid-template-columns:1fr;gap:1.4rem;padding:1.8rem 0 1rem}
 .layout-landing .site-footer-bottom{flex-direction:column;gap:.35rem}
 .layout-landing .site-footer-channels{display:flex;flex-wrap:wrap}
}


        /* Compact SAPA dashboard height on desktop */
        .layout-landing .landing-hero-sapa .sapa-dashboard{
            padding:.85rem 1rem!important;
            height:auto!important;
            min-height:0!important;
        }
        .layout-landing .landing-hero-sapa .sapa-heading{margin:0 0 .35rem!important}
        .layout-landing .landing-hero-sapa .sapa-heading .sapa-eyebrow{
            margin:0!important;font-size:.72rem!important;line-height:1.25!important;letter-spacing:.06em!important
        }
        .layout-landing .landing-hero-sapa .sapa-kpis{
            gap:.4rem!important;margin:.4rem 0!important
        }
        .layout-landing .landing-hero-sapa .sapa-kpi{
            padding:.42rem .55rem!important;border-radius:.55rem!important
        }
        .layout-landing .landing-hero-sapa .sapa-kpi>span,
        .layout-landing .landing-hero-sapa .sapa-kpi>small{font-size:.66rem!important;line-height:1.2!important}
        .layout-landing .landing-hero-sapa .sapa-kpi>strong{font-size:1.45rem!important;line-height:1.05!important}
        .layout-landing .landing-hero-sapa .sapa-detail-grid{
            grid-template-columns:minmax(0,.9fr) minmax(0,1.1fr)!important;gap:.45rem!important
        }
        .layout-landing .landing-hero-sapa .sapa-panel{
            padding:.5rem .55rem!important;border-radius:.55rem!important
        }
        .layout-landing .landing-hero-sapa .sapa-panel h3{
            margin:0 0 .3rem!important;font-size:.68rem!important;line-height:1.2!important
        }
        .layout-landing .landing-hero-sapa .sapa-distribution-row{
            gap:.3rem!important;margin:.22rem 0!important;font-size:.62rem!important
        }
        .layout-landing .landing-hero-sapa .sapa-bar{height:.3rem!important}
        .layout-landing .landing-hero-sapa .sapa-distribution-row strong{font-size:.62rem!important}
        .layout-landing .landing-hero-sapa .sapa-service-row{
            gap:.35rem!important;padding:.28rem 0!important;line-height:1.15!important
        }
        .layout-landing .landing-hero-sapa .sapa-service-row strong{font-size:.62rem!important;line-height:1.15!important}
        .layout-landing .landing-hero-sapa .sapa-service-row small{font-size:.54rem!important;margin-top:0!important}
        .layout-landing .landing-hero-sapa .sapa-service-row>span{font-size:.64rem!important}
        .layout-landing .landing-hero-sapa .sapa-more-note{font-size:.58rem!important;margin:.25rem 0 0!important}
        .layout-landing .landing-hero-sapa .sapa-recent-reviews{display:none!important}
        @media(max-width:860px){
            .layout-landing .landing-hero-sapa .sapa-dashboard{max-width:100%}
            .layout-landing .landing-hero-sapa .sapa-detail-grid{grid-template-columns:minmax(0,1fr) minmax(0,1fr)!important}
        }
        @media(max-width:560px){
            .layout-landing .landing-hero-sapa .sapa-detail-grid{grid-template-columns:1fr!important}
        }


        /* Final desktop polish: balanced hero and refined SAPA card */
        @media(min-width:861px){
            .layout-landing .landing-hero{
                min-height:390px!important;
                grid-template-columns:minmax(0,1fr) minmax(500px,1.02fr)!important;
                align-items:center!important;
                gap:clamp(1.5rem,3vw,3rem)!important;
                padding:clamp(1.6rem,3.2vw,2.8rem)!important;
                border-radius:1.35rem!important;
            }
            .layout-landing .landing-hero-copy{
                align-self:stretch!important;
                justify-content:center!important;
                padding:clamp(.5rem,1.2vw,1rem)!important;
            }
            .layout-landing .landing-slide h1{
                max-width:14ch!important;
                font-size:clamp(2rem,3.15vw,2.85rem)!important;
                line-height:1.08!important;
                letter-spacing:-.045em!important;
                margin-bottom:.85rem!important;
            }
            .layout-landing .landing-slide p{
                max-width:48ch!important;
                font-size:1rem!important;
                line-height:1.65!important;
                margin-bottom:1.25rem!important;
            }
            .layout-landing .landing-hero-sapa{
                align-self:center!important;
                min-width:0!important;
            }
            .layout-landing .landing-hero-sapa .sapa-dashboard{
                width:100%!important;
                max-width:100%!important;
                padding:1rem 1.1rem!important;
                border:1px solid rgba(19,91,67,.12)!important;
                border-radius:1rem!important;
                box-shadow:0 14px 34px rgba(12,54,39,.10)!important;
            }
            .layout-landing .landing-hero-sapa .sapa-heading{
                margin-bottom:.65rem!important;
            }
            .layout-landing .landing-hero-sapa .sapa-heading .sapa-eyebrow{
                color:#176b50!important;
                font-size:.78rem!important;
                font-weight:850!important;
                letter-spacing:.075em!important;
            }
            .layout-landing .landing-hero-sapa .sapa-kpis{
                margin:.55rem 0!important;
                gap:.55rem!important;
            }
            .layout-landing .landing-hero-sapa .sapa-kpi{
                min-height:4.15rem!important;
                padding:.55rem .7rem!important;
                border:1px solid #e7eee9!important;
                background:linear-gradient(180deg,#fff,#fbfdfb)!important;
            }
            .layout-landing .landing-hero-sapa .sapa-kpi>strong{
                font-size:1.65rem!important;
                line-height:1.08!important;
            }
            .layout-landing .landing-hero-sapa .sapa-detail-grid{
                grid-template-columns:minmax(0,.92fr) minmax(0,1.08fr)!important;
                gap:.55rem!important;
            }
            .layout-landing .landing-hero-sapa .sapa-panel{
                padding:.65rem .7rem!important;
                border:1px solid #e8efea!important;
                background:#fff!important;
            }
            .layout-landing .landing-hero-sapa .sapa-panel h3{
                margin-bottom:.45rem!important;
                color:#294b3b!important;
                font-size:.72rem!important;
                font-weight:800!important;
            }
            .layout-landing .landing-hero-sapa .sapa-distribution-row{
                grid-template-columns:3.8rem minmax(2rem,1fr) 1.25rem!important;
                gap:.45rem!important;
                margin:.3rem 0!important;
                color:#65756c!important;
                font-size:.67rem!important;
            }
            .layout-landing .landing-hero-sapa .sapa-bar{height:.34rem!important}
            .layout-landing .landing-hero-sapa .sapa-service-row{
                padding:.36rem 0!important;
                gap:.5rem!important;
            }
            .layout-landing .landing-hero-sapa .sapa-service-row strong{
                font-size:.68rem!important;
                line-height:1.25!important;
            }
            .layout-landing .landing-hero-sapa .sapa-service-row small{
                font-size:.59rem!important;
            }
            .layout-landing .landing-hero-sapa .sapa-service-row>span{
                font-size:.69rem!important;
                white-space:nowrap!important;
            }
            .layout-landing .landing-hero-sapa .sapa-more-note{
                font-size:.62rem!important;
            }
        }
        @media(min-width:861px) and (max-width:1100px){
            .layout-landing .landing-hero{grid-template-columns:minmax(0,.85fr) minmax(430px,1.15fr)!important}
        }


        /* Portal carousel: reliable track sizing and polished controls */
        .layout-landing .portal-services-slider{display:block!important;width:100%;box-sizing:border-box;padding:0 2.8rem!important;margin:.25rem 0 1rem!important}
        .layout-landing .portal-services-track{display:flex!important;flex-wrap:nowrap!important;align-items:stretch!important;gap:1rem!important;width:100%;overflow-x:auto!important;overflow-y:hidden!important;scroll-snap-type:x mandatory!important;scroll-behavior:smooth!important;overscroll-behavior-inline:contain;padding:.4rem .15rem .9rem!important}
        .layout-landing .portal-services-track>.page-block-wrap{display:block!important;flex:0 0 calc((100% - 2rem)/3)!important;width:calc((100% - 2rem)/3)!important;min-width:0!important;max-width:none!important;grid-column:auto!important;scroll-snap-align:start!important}
        .layout-landing .portal-services-track>.page-block-wrap .page-block{height:100%!important;min-height:3.5rem!important;display:flex!important;align-items:center!important;justify-content:center!important;padding:.7rem!important;margin:0!important;border:1px solid #dce9e1!important;border-radius:.8rem!important;background:#fff!important;box-shadow:0 5px 16px rgba(19,66,47,.045)!important}
        .layout-landing .portal-services-track .public-cta-button{width:100%!important;min-height:2.7rem!important;margin:0!important;border-radius:.65rem!important}
        .layout-landing .portal-services-controls{inset:50% 0 auto!important}
        .layout-landing .portal-services-controls button{width:2.35rem!important;height:2.35rem!important;font-size:1.45rem!important;transition:background .18s ease,box-shadow .18s ease,transform .18s ease}
        .layout-landing .portal-services-controls button:not(:disabled):hover{background:#eaf4ee!important;box-shadow:0 5px 16px rgba(19,66,47,.12)!important;transform:scale(1.04)}
        .layout-landing .portal-services-slider:not(.is-overflowing) .portal-services-controls{display:none!important}
        .layout-landing .news-card-image--empty{display:none!important}
        .layout-landing .news-card-body{padding:1rem!important}
        .layout-landing .news-card h3{line-height:1.4!important}
        .layout-landing .page-content{row-gap:1.15rem!important}
        .layout-landing .page-content>.page-block-wrap{margin-block:0!important}
        @media(max-width:900px){.layout-landing .portal-services-track>.page-block-wrap{flex-basis:calc((100% - 1rem)/2)!important;width:calc((100% - 1rem)/2)!important}}
        @media(max-width:560px){.layout-landing .portal-services-slider{padding:0 2.2rem!important}.layout-landing .portal-services-track>.page-block-wrap{flex-basis:100%!important;width:100%!important}}


/* Rich-text tables imported from Word must retain their grid structure. */
.rich-content table{width:100%;border-collapse:collapse;margin:1rem 0;font-size:.92rem;line-height:1.5}
.rich-content thead th{background:#edf4ef;color:#204b39;font-weight:700;text-align:left}
.rich-content th,.rich-content td{padding:.65rem .75rem;border:1px solid #d9e4dc;vertical-align:top}
.rich-content tbody tr:nth-child(even){background:#f8faf8}
.rich-content th:first-child,.rich-content td:first-child{text-align:center}
@media(max-width:700px){.rich-content table{display:block;max-width:100%;overflow-x:auto;-webkit-overflow-scrolling:touch;white-space:normal}.rich-content th,.rich-content td{min-width:7rem}}

/* Hero media is an image element because CSP blocks inline style attributes. */
.layout-landing .landing-hero{position:relative;isolation:isolate;overflow:hidden;background-image:linear-gradient(120deg,#123f32,#176b52)!important}
.layout-landing .landing-hero::before{content:"";position:absolute;inset:0;z-index:-1;background:linear-gradient(90deg,rgba(8,39,29,.78),rgba(8,39,29,.48))}
.layout-landing .landing-hero>.landing-hero-background{position:absolute;inset:0;z-index:-2;display:block;width:100%;height:100%;object-fit:cover;object-position:center;border-radius:inherit}
.layout-landing .landing-hero>.landing-hero-copy,.layout-landing .landing-hero>.landing-hero-sapa{position:relative;z-index:1}



/* Jumper-inspired editorial layout: full-width rhythm, deliberate grids, no carousel clones. */
.layout-landing main{width:min(1320px,calc(100% - 4rem));padding:2.4rem 0 3.4rem}
.layout-landing main article{width:100%;max-width:none}
.layout-landing .page-content{display:grid!important;grid-template-columns:repeat(12,minmax(0,1fr));column-gap:1.35rem;row-gap:2rem;align-items:start}
.layout-landing .page-content>.page-block-wrap{grid-column:1/-1;min-width:0;margin:0!important}
.layout-landing .page-content>.page-block-wrap.is-cta{grid-column:span 4;align-self:stretch}
.layout-landing .page-content>.page-block-wrap.is-cta .page-block{height:100%;min-height:5rem;display:flex;align-items:center;justify-content:center;padding:1rem 1.1rem;border:1px solid #e5ebe5;border-radius:.25rem;background:#fff;box-shadow:0 4px 18px rgba(14,48,33,.035);transition:border-color .2s ease,transform .2s ease,box-shadow .2s ease}
.layout-landing .page-content>.page-block-wrap.is-cta .page-block:hover{transform:translateY(-3px);border-color:#b9cbbb;box-shadow:0 12px 28px rgba(14,48,33,.09)}
.layout-landing .page-content>.page-block-wrap.is-cta .public-cta-button{width:100%;min-height:3rem;border-radius:.2rem;letter-spacing:.06em;text-transform:uppercase;font-size:.76rem}
.layout-landing .page-content>.page-block-wrap.is-news{grid-column:1/-1}
.layout-landing .page-content>.page-block-wrap.is-statistic{grid-column:span 4}
.layout-landing .page-content>.page-block-wrap.is-news .page-block{margin:0}
.layout-landing .page-content>.page-block-wrap.is-news .news-card-grid{grid-template-columns:repeat(3,minmax(0,1fr));gap:1.25rem}
.layout-landing .page-content>.page-block-wrap.is-news .news-card{height:100%;border-radius:.25rem;box-shadow:0 4px 18px rgba(14,48,33,.04)}
.layout-landing .page-content>.page-block-wrap.is-news .news-card-image{aspect-ratio:16/9;object-fit:cover}
.layout-landing .page-content>.page-block-wrap.is-news .news-card-body{padding:1.15rem}
.layout-landing .page-content>.page-block-wrap.is-news .news-card h3{font-size:1rem;line-height:1.45}
.layout-landing .page-content>.page-block-wrap.is-news .news-card p{font-size:.88rem;line-height:1.65}
.layout-landing .page-content>.page-block-wrap.is-statistic .page-block{height:100%;border-radius:.25rem}
.layout-landing .page-content>.page-block-wrap.is-cta:first-of-type{margin-top:.25rem}
.layout-landing .landing-contact{margin:2.5rem auto 0;width:min(1320px,calc(100% - 4rem));border:1px solid #e3eae3;border-radius:.25rem;box-shadow:none}
.layout-landing .site-footer{margin-top:0}
.layout-landing .site-footer-inner{display:grid;grid-template-columns:1fr 1fr;gap:2rem}
.layout-landing .site-footer-bottom{grid-column:1/-1}
@media(max-width:900px){
 .layout-landing main{width:calc(100% - 2rem)}
 .layout-landing .page-content>.page-block-wrap.is-cta{grid-column:span 6}
 .layout-landing .page-content>.page-block-wrap.is-news .news-card-grid{grid-template-columns:repeat(2,minmax(0,1fr))}
 .layout-landing .landing-contact{width:calc(100% - 2rem)}
}
@media(max-width:600px){
 .layout-landing main{width:calc(100% - 1.25rem);padding:1.3rem 0 2rem}
 .layout-landing .page-content{row-gap:1.1rem;column-gap:.65rem}
 .layout-landing .page-content>.page-block-wrap.is-cta{grid-column:span 6}
 .layout-landing .page-content>.page-block-wrap.is-cta .page-block{min-height:4.1rem;padding:.55rem}
 .layout-landing .page-content>.page-block-wrap.is-cta .public-cta-button{font-size:.68rem}
 .layout-landing .page-content>.page-block-wrap.is-news .news-card-grid{grid-template-columns:1fr}
 .layout-landing .page-content>.page-block-wrap.is-statistic{grid-column:1/-1}
 .layout-landing .landing-contact{width:calc(100% - 1.25rem)}
 .layout-landing .site-footer-inner{grid-template-columns:1fr}
 .layout-landing .site-footer-bottom{grid-column:auto}
}


/* Final structural overrides: desktop hero and one clean service heading. */
.layout-landing .landing-hero{
 display:grid!important;
 grid-template-columns:minmax(0,1fr) minmax(0,1fr)!important;
 align-items:center!important;
 gap:clamp(1.5rem,3vw,3rem)!important;
 min-height:430px!important;
 width:min(1280px,calc(100% - 3rem))!important;
 padding:clamp(2rem,4vw,3.5rem)!important;
 background-color:#103d30!important;
 background-image:linear-gradient(105deg,rgba(7,39,29,.92),rgba(13,73,51,.68))!important;
}
.layout-landing .landing-hero-copy{display:flex!important;min-width:0!important;position:relative!important;z-index:2!important}
.layout-landing .landing-hero-copy .landing-slide{display:block}
.layout-landing .landing-slide h1{color:#fff!important;font-size:clamp(2.4rem,4.2vw,4rem)!important;max-width:12ch!important}
.layout-landing .landing-slide p{color:#e5efe8!important;max-width:48ch!important}
.layout-landing .landing-hero-sapa{display:block!important;width:100%!important;max-width:none!important;min-width:0!important;position:relative!important;z-index:2!important}
.layout-landing .landing-hero-sapa>.page-content{display:block!important;width:100%!important;max-width:none!important;margin:0!important}
.layout-landing .landing-hero-sapa .page-block-wrap{display:block!important;width:100%!important;max-width:none!important;margin:0!important}
.layout-landing .landing-hero-sapa .sapa-dashboard{display:block!important;width:100%!important;max-width:none!important;min-width:0!important;height:auto!important;min-height:0!important;padding:clamp(1rem,2vw,1.5rem)!important;border-radius:.35rem!important}
.layout-landing .landing-hero-sapa .sapa-detail-grid{display:grid!important;grid-template-columns:repeat(2,minmax(0,1fr))!important}
.layout-landing .page-content>.page-block-wrap.is-cta{grid-column:span 4!important}
.layout-landing .page-content>.page-block-wrap.is-news{grid-column:1/-1!important}
.layout-landing .page-content>.page-block-wrap.is-news .news-card-grid{display:grid!important;grid-template-columns:repeat(3,minmax(0,1fr))!important}
.layout-landing .page-content>.page-block-wrap.is-news .news-card{min-width:0!important}
.layout-landing .page-content>.page-block-wrap.is-news .news-card-image{width:100%!important;aspect-ratio:16/9!important;object-fit:cover!important}
.layout-landing .page-content>.page-block-wrap.is-cta .page-block{min-height:4.5rem!important;border-radius:.25rem!important}
.layout-landing .landing-contact{display:grid!important;grid-template-columns:minmax(0,.8fr) minmax(0,1.2fr)!important;width:min(1280px,calc(100% - 4rem))!important;margin:2rem auto 3rem!important}
.layout-landing .site-footer{position:relative!important;display:block!important;clear:both!important;margin:0!important}
.layout-landing .site-footer-inner{width:min(1280px,calc(100% - 3rem))!important;margin:0 auto!important}
@media(max-width:900px){
 .layout-landing .landing-hero{grid-template-columns:1fr!important;min-height:0!important}
 .layout-landing .landing-hero-sapa{width:100%!important}
 .layout-landing .page-content>.page-block-wrap.is-cta{grid-column:span 6!important}
 .layout-landing .page-content>.page-block-wrap.is-news .news-card-grid{grid-template-columns:repeat(2,minmax(0,1fr))!important}
 .layout-landing .landing-contact{width:calc(100% - 2rem)!important}
}
@media(max-width:600px){
 .layout-landing .landing-hero{width:calc(100% - 1rem)!important;padding:1.25rem!important}
 .layout-landing .landing-hero-sapa .sapa-detail-grid{grid-template-columns:1fr!important}
 .layout-landing .page-content>.page-block-wrap.is-cta{grid-column:span 6!important}
 .layout-landing .page-content>.page-block-wrap.is-news .news-card-grid{grid-template-columns:1fr!important}
 .layout-landing .landing-contact{grid-template-columns:1fr!important;width:calc(100% - 1rem)!important}
}


/* Stable hero stacking: image, scrim and content occupy explicit layers. */
.layout-landing .landing-hero{position:relative!important;isolation:isolate!important;overflow:hidden!important}
.layout-landing .landing-hero>.landing-hero-background{z-index:0!important;inset:0!important;width:100%!important;height:100%!important;object-fit:cover!important;object-position:center 48%!important}
.layout-landing .landing-hero::before{z-index:1!important;inset:0!important;background:linear-gradient(90deg,rgba(5,35,26,.88) 0%,rgba(5,45,32,.72) 48%,rgba(5,45,32,.5) 100%)!important}
.layout-landing .landing-hero>.landing-hero-copy,.layout-landing .landing-hero>.landing-hero-sapa{z-index:2!important;position:relative!important}
.layout-landing .landing-hero-sapa .sapa-dashboard{color:#26382f!important}
.layout-landing .landing-hero-sapa .sapa-panel{min-width:0!important}
.layout-landing .page-content>.page-block-wrap.is-cta .page-block{overflow:hidden}
.layout-landing .page-content>.page-block-wrap.is-cta .public-cta-button{white-space:normal;text-align:center}
.layout-landing .page-content>.page-block-wrap.is-news .news-card{display:flex;flex-direction:column}
.layout-landing .page-content>.page-block-wrap.is-news .news-card-body{display:flex;flex:1;flex-direction:column}
.layout-landing .page-content>.page-block-wrap.is-news .news-card-body>a:last-child{margin-top:auto}
.layout-landing .page-content>.page-block-wrap.is-news .news-card h3{overflow-wrap:anywhere}
.layout-landing .page-content>.page-block-wrap.is-news .news-card p{overflow-wrap:anywhere}
.layout-landing .site-nav{position:sticky;top:0;z-index:100}
.layout-landing .site-nav>.site-nav-inner>ul{justify-content:flex-start;gap:.35rem}
.layout-landing .site-nav a,.layout-landing .site-nav summary{transition:background-color .18s ease,color .18s ease}
.layout-landing .site-nav a[aria-current=page]{background:#e7efe8;color:#103d30}
.layout-landing .landing-contact-copy>p:not(.landing-contact-eyebrow){display:none}
@media(min-width:1100px){
 .layout-landing .site-nav>.site-nav-inner>ul{flex-wrap:nowrap}
 .layout-landing .page-content>.page-block-wrap.is-cta{grid-column:span 4!important}
}


/* Contact block: prevent inherited heading effects from colliding with the text. */
.layout-landing .landing-contact{align-items:center!important;min-width:0!important;overflow:hidden!important}
.layout-landing .landing-contact-copy{display:block!important;min-width:0!important;max-width:100%!important;overflow:visible!important}
.layout-landing .landing-contact-copy .landing-contact-eyebrow{display:block!important;margin:0 0 .55rem!important;font-size:.7rem!important;line-height:1.4!important;letter-spacing:.12em!important}
.layout-landing .landing-contact-copy h2,
.layout-landing .landing-contact h2#landing-contact-title{
 display:block!important;position:static!important;inset:auto!important;
 width:auto!important;height:auto!important;max-width:22ch!important;
 margin:0!important;padding:0!important;
 font-family:inherit!important;font-size:clamp(1.35rem,2vw,1.85rem)!important;
 font-weight:750!important;line-height:1.22!important;letter-spacing:-.025em!important;
 color:#174b3a!important;text-align:left!important;text-transform:none!important;
 text-shadow:none!important;transform:none!important;filter:none!important;
 white-space:normal!important;overflow:visible!important;overflow-wrap:normal!important;
 animation:none!important;
}
.layout-landing .landing-contact-copy h2::before,
.layout-landing .landing-contact-copy h2::after{content:none!important;display:none!important}
.layout-landing .landing-contact-details{align-self:stretch!important;align-content:center!important;min-width:0!important}
.layout-landing .landing-contact-item{min-width:0!important;overflow-wrap:anywhere!important}
.layout-landing .landing-hero-sapa>.page-content .sapa-dashboard>p:last-child{margin:.65rem 0 0!important;padding-top:.55rem!important;border-top:1px solid #edf1ed!important;font-size:.68rem!important;line-height:1.4!important;color:#718078!important}
@media(max-width:700px){
 .layout-landing .landing-contact{grid-template-columns:1fr!important}
 .layout-landing .landing-contact-copy h2{max-width:26ch!important}
}

/* PPID visual identity — editorial, restrained, consistent across public pages. */
:root{--ppid-forest:#123f32;--ppid-forest-deep:#0a2d24;--ppid-leaf:#34785a;--ppid-gold:#b99a5c;--ppid-paper:#f5f5ef;--ppid-ink:#26382f;--ppid-muted:#68786e;--ppid-line:#e2e8e1}
html{scroll-behavior:smooth;scroll-padding-top:6rem}
body{font-family:Inter,"Segoe UI",Arial,sans-serif;color:var(--ppid-ink);background:var(--ppid-paper);letter-spacing:-.012em}
body>header.site-header{background:var(--ppid-forest-deep);border-bottom:1px solid rgba(255,255,255,.12)}
.site-header-inner{width:min(1280px,calc(100% - 3rem));min-height:78px;padding:.85rem 0}
.site-brand{gap:.9rem}.site-brand-mark{width:3rem;height:3rem;border-radius:.7rem;border-color:rgba(255,255,255,.28);background:rgba(255,255,255,.1)}
.site-brand-copy strong{font-size:1rem;letter-spacing:.015em}.site-brand-copy small{font-size:.74rem;letter-spacing:.08em;text-transform:uppercase;color:#c5d9cd}
.site-header-note{font-size:.72rem;letter-spacing:.14em;text-transform:uppercase;color:#d3e2d8}
.site-nav{background:rgba(250,251,247,.97);border-bottom:1px solid #dfe7df;box-shadow:0 7px 24px rgba(14,46,32,.055)}
.site-nav-inner{width:min(1280px,calc(100% - 3rem))}
.site-nav>.site-nav-inner>ul{gap:.25rem .3rem;padding:.55rem 0}
.site-nav li{gap:0}
.site-nav a,.site-nav summary,.site-nav .nav-group-label{min-height:2.65rem;padding:.55rem .78rem;border-radius:.45rem;color:#29483a;font-size:.86rem;font-weight:650;letter-spacing:.005em}
.site-nav a:hover,.site-nav summary:hover{background:#eaf1eb;color:var(--ppid-forest)}
.site-nav details>summary{width:1.9rem;color:#718477}
.site-nav details>ul{top:calc(100% + .6rem);padding:.45rem;border:1px solid #dfe7df;border-radius:.55rem;box-shadow:0 18px 42px rgba(10,45,31,.15)}
.site-nav details>ul a{min-height:2.5rem;border-radius:.35rem;font-size:.85rem}
main{width:min(1160px,calc(100% - 3rem));margin:2rem auto 3rem;padding:clamp(1.5rem,4vw,3.4rem);border:1px solid var(--ppid-line);border-radius:.55rem;box-shadow:0 16px 44px rgba(19,51,36,.045)}
.layout-article main{width:min(860px,calc(100% - 3rem))}
.layout-wide main{width:min(1360px,calc(100% - 3rem))}
.page-heading{margin-bottom:2rem;padding-bottom:1.25rem;border-color:var(--ppid-line)}
h1,h2,h3,h4{font-family:Inter,"Segoe UI",Arial,sans-serif;color:var(--ppid-forest);letter-spacing:-.035em}
h1{font-size:clamp(2rem,4vw,3.15rem);font-weight:760}
h2{font-size:clamp(1.35rem,2.4vw,1.85rem);font-weight:720}
.page-summary{color:var(--ppid-muted);font-size:1.02rem}
.rich-content{color:#35463c;line-height:1.82}
.rich-content h2{margin-top:2rem;padding-bottom:.55rem;border-bottom:1px solid var(--ppid-line)}
.rich-content h3{margin-top:1.5rem}
.rich-content a{color:#176348;text-decoration-thickness:1px;text-underline-offset:3px}
.rich-content a:hover{color:#0b3026}
.object-card{border-color:var(--ppid-line);border-radius:.55rem;box-shadow:0 8px 22px rgba(17,54,36,.035)}
.public-cta-button{border-radius:.4rem;background:var(--ppid-forest);border-color:var(--ppid-forest);box-shadow:none}
.public-cta-button:hover{background:#0a3025;transform:translateY(-1px);box-shadow:0 8px 18px rgba(13,58,39,.12)}
.public-cta-button--outline{color:var(--ppid-forest)!important;background:transparent;border-color:#a9bdb0}
.layout-landing{background:var(--ppid-paper)}
.layout-landing .landing-hero{width:min(1280px,calc(100% - 3rem));min-height:410px;margin:1.5rem auto 2rem;padding:clamp(1.6rem,4vw,3.2rem);border:1px solid rgba(255,255,255,.1);border-radius:.65rem;background-color:var(--ppid-forest-deep);box-shadow:0 18px 46px rgba(10,45,34,.13)}
.layout-landing .landing-hero::before{background:linear-gradient(90deg,rgba(7,35,26,.86),rgba(9,49,35,.58) 58%,rgba(9,49,35,.3))}
.layout-landing .landing-slide h1{font-size:clamp(2.25rem,4.1vw,3.65rem);max-width:13ch;line-height:1.04;letter-spacing:-.055em}
.layout-landing .landing-slide p{max-width:48ch;font-size:1.02rem;line-height:1.7;color:#e4eee7}
.layout-landing .landing-btn{border-radius:.35rem;min-height:2.9rem;padding:.75rem 1.1rem;font-size:.88rem}
.layout-landing .landing-btn-primary{background:#f4f1e7;color:var(--ppid-forest)}
.layout-landing .landing-btn-secondary{border-color:rgba(255,255,255,.55);background:rgba(255,255,255,.08)}
.layout-landing .landing-slider-controls button{border-radius:.35rem}
.layout-landing main{width:min(1280px,calc(100% - 3rem));margin:0 auto 2rem;padding:clamp(1rem,2vw,1.6rem);border:0;border-radius:0;background:transparent;box-shadow:none}
.layout-landing .page-content{gap:clamp(1.2rem,2.4vw,2rem)}
.layout-landing .page-content>.page-block-wrap:not(.is-cta){min-width:0}
.layout-landing .page-content>.page-block-wrap.is-cta .page-block{border-radius:.45rem;background:#fff;border-color:#e0e8e0;box-shadow:0 8px 24px rgba(16,55,37,.045)}
.layout-landing .page-content>.page-block-wrap.is-cta .public-cta-button{min-height:3.15rem;font-size:.88rem;letter-spacing:.005em}
.layout-landing .sapa-dashboard{border:1px solid #e0e8df!important;border-radius:.55rem!important;box-shadow:0 12px 30px rgba(14,49,33,.06)!important}
.layout-landing .news-card{border-radius:.45rem;border-color:#e2e8e1;box-shadow:0 8px 24px rgba(16,48,34,.04)}
.layout-landing .news-card h3{font-size:1rem;letter-spacing:-.02em}
.layout-landing .news-card h3 a{color:#214b39}
.layout-landing .site-footer{background:var(--ppid-forest-deep)}
.layout-landing .site-footer-inner{width:min(1280px,calc(100% - 3rem));padding:2.7rem 0 1.35rem}
.layout-landing .site-footer-identity strong{font-size:1.08rem;letter-spacing:.01em}
.layout-landing .site-footer-links h2{font-size:.82rem;letter-spacing:.09em;text-transform:uppercase;color:#d5e3d9}
.layout-landing .site-footer-channels a{border-radius:.35rem;border-color:#ffffff35;background:transparent}
.layout-landing .site-footer-bottom{font-size:.76rem}
.layout-article .rich-content,.layout-default .rich-content,.layout-wide .rich-content{max-width:100%}
footer{color:#6d7c72}
@media(max-width:760px){
 .site-header-inner{width:calc(100% - 2rem);min-height:70px;flex-direction:row;align-items:center}
 .site-header-note{display:none}
 .site-nav{position:relative}
 .site-nav-inner{width:calc(100% - 1.5rem)}
 .site-nav>.site-nav-inner>ul{grid-template-columns:repeat(2,minmax(0,1fr));gap:.35rem}
 .site-nav li{border:1px solid #e5ebe5;border-radius:.4rem;background:#fff}
 .site-nav li>a,.site-nav li>.nav-group-label{font-size:.82rem}
 .site-nav details>ul{background:#fbfcf9}
 main,.layout-article main,.layout-wide main{width:calc(100% - 1rem);margin:1rem auto 1.5rem;padding:1.15rem;border-radius:.45rem}
 .layout-landing .landing-hero{width:calc(100% - 1rem);margin:.75rem auto 1.25rem;padding:1.35rem;min-height:0}
 .layout-landing main{width:calc(100% - 1rem);padding:.25rem}
 .layout-landing .landing-slide h1{font-size:clamp(2.1rem,10vw,3rem)}
 .layout-landing .site-footer-inner{width:calc(100% - 2rem)}
}
@media(prefers-reduced-motion:reduce){html{scroll-behavior:auto}}

</style>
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
<header class="site-header"><div class="site-header-inner"><a class="site-brand" href="<?= site_url('/') ?>"><span class="site-brand-mark" aria-hidden="true"><?php if ($publicLogoPath !== ''): ?><img src="<?= esc(site_url(ltrim($publicLogoPath, '/')), 'attr') ?>" alt=""><?php else: ?><?= esc(mb_substr($publicSiteName, 0, 1)) ?><?php endif ?></span><span class="site-brand-copy"><strong><?= esc($publicSiteName) ?></strong><small><?= esc($publicSchoolName) ?></small></span></a><span class="site-header-note">PPID</span></div></header>
<?= view('public/navigation', ['navigation' => $navigation ?? []]) ?>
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
document.querySelectorAll('article figure.shape-left,article figure.shape-right').forEach(function(figure){
    const image=figure.querySelector('img');
    if(!image)return;
    const applyShape=function(){if(image.naturalWidth>0)figure.style.shapeOutside='url("'+image.currentSrc.replace(/["\\]/g,'')+'")';};
    if(image.complete)applyShape();else image.addEventListener('load',applyShape,{once:true});
});
</script>

</body>
</html>