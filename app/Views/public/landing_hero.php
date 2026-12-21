<?php
$slides = array_values(array_filter($slides ?? [], static fn ($slide) => is_array($slide) && trim((string) ($slide['judul'] ?? '')) !== ''));
$uniqueSlides = [];
$seenSlides = [];
foreach ($slides as $slide) {
    $fingerprint = hash('sha256', json_encode([
        trim((string) ($slide['judul'] ?? '')),
        trim((string) ($slide['deskripsi'] ?? '')),
        trim((string) ($slide['portal_url'] ?? '')),
        trim((string) ($slide['manajemen_url'] ?? '')),
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    if (isset($seenSlides[$fingerprint])) continue;
    $seenSlides[$fingerprint] = true;
    $uniqueSlides[] = $slide;
}
$slides = $uniqueSlides;

$backgroundUrl = $background !== '' ? site_url(ltrim($background, '/')) : '';
// Render the hero photograph as an <img>, not an inline style attribute.
// The site's CSP intentionally blocks style-src-attr, so inline background-image is discarded by browsers.
$resolveHeroUrl = static function (string $url): string {
    $url = trim($url);
    if (str_starts_with($url, '/') && !str_starts_with($url, '//') && !preg_match('/[\\x00-\\x20\\\\]/', $url)) return site_url(ltrim($url, '/'));
    if (preg_match('~^https://~i', $url)) return $url;
    return '';
};
?>
<section class="landing-hero" aria-label="Informasi utama PPID">
    <?php if ($backgroundUrl !== ''): ?><img class="landing-hero-background" src="<?= esc($backgroundUrl, 'attr') ?>" alt="" aria-hidden="true" fetchpriority="high" decoding="async"><?php endif ?>
    <div class="landing-hero-copy">
        <?php if ($isMockup): ?><span class="landing-simulation">Konten simulasi</span><?php endif ?>
        <?php if ($slides === []): ?>
            <div class="landing-hero-empty" role="status">Konten Hero belum tersedia.</div>
        <?php else: ?>
        <div class="landing-slides" data-autoplay="<?= (int) $autoplay ?>">
            <?php foreach ($slides as $index => $slide): ?>
            <?php
            $portalUrl = $resolveHeroUrl((string) $slide['portal_url']);
            $managementUrl = $resolveHeroUrl((string) $slide['manajemen_url']);
            ?>
            <div class="landing-slide<?= $index === 0 ? ' is-active' : '' ?>" data-slide="<?= (int) $index ?>"<?= $index === 0 ? '' : ' hidden' ?>>
                <h1><?= esc((string) ($slide['judul'] ?? '')) ?></h1>
                <?php if (trim((string) ($slide['deskripsi'] ?? '')) !== ''): ?><p><?= esc((string) $slide['deskripsi']) ?></p><?php endif ?>
                <div class="landing-hero-actions">
                    <?php if ($portalUrl !== ''): ?><a class="landing-btn landing-btn-primary" href="<?= esc($portalUrl, 'attr') ?>"><?= esc($slide['portal_label']) ?></a><?php endif ?>
                    <?php if ($managementUrl !== ''): ?><a class="landing-btn landing-btn-secondary" href="<?= esc($managementUrl, 'attr') ?>"><?= esc($slide['manajemen_label']) ?></a><?php endif ?>
                </div>
            </div>
            <?php endforeach ?>
            <?php if (count($slides) > 1): ?>
            <div class="landing-slider-controls" aria-label="Navigasi slide">
                <button type="button" class="landing-slide-prev" aria-label="Slide sebelumnya">‹</button>
                <div class="landing-slide-dots">
                    <?php foreach ($slides as $index => $slide): ?><button type="button" data-go-slide="<?= (int) $index ?>" aria-label="Tampilkan slide <?= (int) $index + 1 ?>" aria-current="<?= $index === 0 ? 'true' : 'false' ?>"></button><?php endforeach ?>
                </div>
                <button type="button" class="landing-slide-next" aria-label="Slide berikutnya">›</button>
            </div>
            <?php endif ?>
        </div>
        <?php endif ?>
    </div>
    <aside class="landing-hero-sapa" aria-label="Statistik Layanan Publik SAPA" data-reveal="soft">
        <?= $sapaContent !== '' ? $sapaContent : '<div class="sapa-dashboard"><h2>Statistik Layanan Publik</h2><p class="muted">Data SAPA belum tersedia. Sinkronkan sumber SAPA melalui Dashboard.</p></div>' ?>
    </aside>
</section>
<script>
(function(){
 const root=document.querySelector('.landing-slides');if(!root)return;
 const slides=Array.from(root.querySelectorAll('[data-slide]'));if(slides.length<2)return;
 const dots=Array.from(root.querySelectorAll('[data-go-slide]'));let current=0,timer=null;
 const show=(index)=>{current=(index+slides.length)%slides.length;slides.forEach((el,i)=>{el.hidden=i!==current;el.classList.toggle('is-active',i===current)});dots.forEach((el,i)=>el.setAttribute('aria-current',i===current?'true':'false'));};
 const stop=()=>{if(timer!==null){window.clearInterval(timer);timer=null}};
 const start=()=>{stop();const seconds=Number(root.dataset.autoplay||0);if(seconds>=5&&!window.matchMedia('(prefers-reduced-motion: reduce)').matches)timer=window.setInterval(()=>show(current+1),seconds*1000)};
 root.querySelector('.landing-slide-prev')?.addEventListener('click',()=>{show(current-1);start()});
 root.querySelector('.landing-slide-next')?.addEventListener('click',()=>{show(current+1);start()});
 dots.forEach((dot)=>dot.addEventListener('click',()=>{show(Number(dot.dataset.goSlide));start()}));
 root.addEventListener('mouseenter',stop);root.addEventListener('mouseleave',start);root.addEventListener('focusin',stop);root.addEventListener('focusout',start);
 document.addEventListener('visibilitychange',()=>document.hidden?stop():start());start();
})();
</script>
