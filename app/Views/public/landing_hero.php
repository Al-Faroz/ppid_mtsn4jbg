<?php
$slides = array_values(array_filter($slides ?? [], static fn ($slide) => is_array($slide) && trim((string) ($slide['judul'] ?? '')) !== ''));
$seenSlides = [];
$slides = array_values(array_filter($slides, static function (array $slide) use (&$seenSlides): bool {
    $fingerprint = hash('sha256', json_encode([
        trim((string) ($slide['judul'] ?? '')),
        trim((string) ($slide['deskripsi'] ?? '')),
        trim((string) ($slide['portal_url'] ?? '')),
        trim((string) ($slide['manajemen_url'] ?? '')),
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    if (isset($seenSlides[$fingerprint])) return false;
    $seenSlides[$fingerprint] = true;
    return true;
}));
$backgroundUrl = '';
if (is_string($background ?? null) && preg_match('~^/media/[1-9][0-9]*$~D', $background)) {
    $backgroundUrl = site_url(ltrim($background, '/'));
}
$resolveLink = static function ($value): string {
    $url = trim((string) $value);
    if ($url === '' || preg_match('/[\x00-\x20\x7f\\\\]/', $url)) return '';
    if (str_starts_with($url, '/') && !str_starts_with($url, '//')) return site_url(ltrim($url, '/'));
    if (filter_var($url, FILTER_VALIDATE_URL) && strtolower((string) parse_url($url, PHP_URL_SCHEME)) === 'https') return $url;
    return '';
};
?>
<section class="landing-hero" aria-label="Informasi utama PPID">
    <?php if ($backgroundUrl !== ''): ?><img class="landing-hero-background" src="<?= esc($backgroundUrl, 'attr') ?>" alt="" aria-hidden="true" fetchpriority="high" decoding="async"><?php endif ?>
    <div class="landing-hero-copy">
        <?php if ($isMockup ?? false): ?><span class="mockup-note">Konten simulasi</span><?php endif ?>
        <?php if ($slides === []): ?>
            <div class="landing-hero-empty" role="status"><h1>Informasi Publik MTsN 4 Jombang</h1><p>Konten Hero belum tersedia.</p></div>
        <?php else: ?>
        <div class="landing-slides" data-autoplay="<?= max(0, (int) ($autoplay ?? 0)) ?>">
            <?php foreach ($slides as $index => $slide): ?>
                <?php
                $portalUrl = $resolveLink($slide['portal_url'] ?? '');
                $managementUrl = $resolveLink($slide['manajemen_url'] ?? '');
                $portalLabel = trim((string) ($slide['portal_label'] ?? ''));
                $managementLabel = trim((string) ($slide['manajemen_label'] ?? ''));
                ?>
                <div class="landing-slide<?= $index === 0 ? ' is-active' : '' ?>" data-slide="<?= (int) $index ?>"<?= $index === 0 ? '' : ' hidden' ?>>
                    <h1><?= esc($slide['judul']) ?></h1>
                    <?php if (trim((string) ($slide['deskripsi'] ?? '')) !== ''): ?><p><?= esc($slide['deskripsi']) ?></p><?php endif ?>
                    <?php if (($portalUrl !== '' && $portalLabel !== '') || ($managementUrl !== '' && $managementLabel !== '')): ?>
                    <div class="landing-hero-actions">
                        <?php if ($portalUrl !== '' && $portalLabel !== ''): ?><a class="landing-btn landing-btn-primary" href="<?= esc($portalUrl, 'attr') ?>"<?= str_starts_with($portalUrl, 'https://') ? ' target="_blank" rel="noopener noreferrer"' : '' ?>><?= esc($portalLabel) ?></a><?php endif ?>
                        <?php if ($managementUrl !== '' && $managementLabel !== ''): ?><a class="landing-btn landing-btn-secondary" href="<?= esc($managementUrl, 'attr') ?>"<?= str_starts_with($managementUrl, 'https://') ? ' target="_blank" rel="noopener noreferrer"' : '' ?>><?= esc($managementLabel) ?></a><?php endif ?>
                    </div>
                    <?php endif ?>
                </div>
            <?php endforeach ?>
            <?php if (count($slides) > 1): ?>
            <div class="landing-slider-controls" aria-label="Navigasi slide">
                <button type="button" class="landing-slide-prev" aria-label="Slide sebelumnya">‹</button>
                <div class="landing-slide-dots"><?php foreach ($slides as $index => $slide): ?><button type="button" data-go-slide="<?= (int) $index ?>" aria-label="Tampilkan slide <?= (int) $index + 1 ?>" aria-current="<?= $index === 0 ? 'true' : 'false' ?>"></button><?php endforeach ?></div>
                <button type="button" class="landing-slide-next" aria-label="Slide berikutnya">›</button>
            </div>
            <?php endif ?>
        </div>
        <?php endif ?>
    </div>
    <aside class="landing-hero-sapa" aria-label="Statistik Layanan Publik SAPA">
        <?= $sapaContent !== '' ? $sapaContent : '<section class="object-card sapa-dashboard"><h2>Statistik Layanan Publik</h2><p class="muted">Data SAPA belum tersedia. Sinkronkan sumber SAPA melalui Dashboard.</p></section>' ?>
    </aside>
</section>
<script>
(() => {
    const root = document.querySelector('.landing-slides');
    if (!root) return;
    const slides = Array.from(root.querySelectorAll('[data-slide]'));
    if (slides.length < 2) return;
    const dots = Array.from(root.querySelectorAll('[data-go-slide]'));
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    let current = 0;
    let timer = null;
    const show = (index) => {
        current = (index + slides.length) % slides.length;
        slides.forEach((slide, i) => {
            slide.hidden = i !== current;
            slide.classList.toggle('is-active', i === current);
        });
        dots.forEach((dot, i) => dot.setAttribute('aria-current', i === current ? 'true' : 'false'));
    };
    const stop = () => { if (timer !== null) { window.clearInterval(timer); timer = null; } };
    const start = () => {
        stop();
        const seconds = Number(root.dataset.autoplay || 0);
        if (!reducedMotion && seconds >= 5) timer = window.setInterval(() => show(current + 1), seconds * 1000);
    };
    root.querySelector('.landing-slide-prev')?.addEventListener('click', () => { show(current - 1); start(); });
    root.querySelector('.landing-slide-next')?.addEventListener('click', () => { show(current + 1); start(); });
    dots.forEach((dot) => dot.addEventListener('click', () => { show(Number(dot.dataset.goSlide)); start(); }));
    root.addEventListener('mouseenter', stop);
    root.addEventListener('mouseleave', start);
    root.addEventListener('focusin', stop);
    root.addEventListener('focusout', start);
    document.addEventListener('visibilitychange', () => document.hidden ? stop() : start());
    start();
})();
</script>