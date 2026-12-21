<?php
$navigation = is_array($navigation ?? null) ? $navigation : [];
$currentPath = '/' . trim((string) uri_string(), '/');
?>
<nav class="site-nav" aria-label="Navigasi utama">
    <div class="site-nav-inner">
        <button class="site-nav-toggle" type="button" aria-expanded="false" aria-controls="public-primary-menu">
            <span class="site-nav-toggle-icon" aria-hidden="true">☰</span><span>Menu</span>
        </button>
        <ul class="site-nav-list" id="public-primary-menu">
            <?php foreach ($navigation as $index => $item): ?>
            <?php
                $children = is_array($item['children'] ?? null) ? $item['children'] : [];
                $itemUrl = trim((string) ($item['url'] ?? ''));
                $hasChildren = $children !== [];
                $menuId = 'public-submenu-' . (int) $index;
                $isCurrent = $itemUrl !== '' && rtrim((string) parse_url($itemUrl, PHP_URL_PATH), '/') === rtrim($currentPath, '/');
            ?>
            <li class="site-nav-item<?= $hasChildren ? ' has-children' : '' ?>">
                <?php if ($itemUrl !== ''): ?>
                    <a class="site-nav-link" href="<?= esc($itemUrl, 'attr') ?>"<?= $isCurrent ? ' aria-current="page"' : '' ?>><?= esc($item['nama'] ?? '') ?></a>
                <?php else: ?>
                    <span class="nav-group-label"><?= esc($item['nama'] ?? '') ?></span>
                <?php endif ?>
                <?php if ($hasChildren): ?>
                    <button class="site-nav-parent" type="button" aria-expanded="false" aria-controls="<?= esc($menuId, 'attr') ?>" aria-label="<?= esc('Buka submenu ' . ($item['nama'] ?? ''), 'attr') ?>"></button>
                    <ul class="site-nav-submenu" id="<?= esc($menuId, 'attr') ?>" hidden>
                        <?php if ($itemUrl !== ''): ?><li><a href="<?= esc($itemUrl, 'attr') ?>">Semua <?= esc($item['nama'] ?? '') ?></a></li><?php endif ?>
                        <?php foreach ($children as $child): ?>
                        <?php $childUrl = trim((string) ($child['url'] ?? '')); if ($childUrl === '') continue; ?>
                        <li><a href="<?= esc($childUrl, 'attr') ?>"><?= esc($child['nama'] ?? '') ?></a></li>
                        <?php endforeach ?>
                    </ul>
                <?php endif ?>
            </li>
            <?php endforeach ?>
        </ul>
    </div>
</nav>
<script>
(() => {
    const nav = document.querySelector('.site-nav');
    if (!nav) return;
    const toggle = nav.querySelector('.site-nav-toggle');
    const items = Array.from(nav.querySelectorAll('.site-nav-item.has-children'));
    const closeItem = (item) => {
        const button = item.querySelector('.site-nav-parent');
        const submenu = button ? document.getElementById(button.getAttribute('aria-controls')) : null;
        button?.setAttribute('aria-expanded', 'false');
        submenu?.setAttribute('hidden', '');
        item.classList.remove('is-open');
    };
    const closeAll = (except = null) => items.forEach((item) => { if (item !== except) closeItem(item); });
    const closeMobile = (focus = false) => {
        nav.classList.remove('is-open');
        toggle?.setAttribute('aria-expanded', 'false');
        closeAll();
        if (focus) toggle?.focus();
    };
    toggle?.addEventListener('click', () => {
        const open = toggle.getAttribute('aria-expanded') !== 'true';
        toggle.setAttribute('aria-expanded', String(open));
        nav.classList.toggle('is-open', open);
        if (!open) closeAll();
    });
    items.forEach((item) => {
        const button = item.querySelector('.site-nav-parent');
        const submenu = button ? document.getElementById(button.getAttribute('aria-controls')) : null;
        button?.addEventListener('click', () => {
            const open = button.getAttribute('aria-expanded') !== 'true';
            closeAll(item);
            button.setAttribute('aria-expanded', String(open));
            submenu?.toggleAttribute('hidden', !open);
            item.classList.toggle('is-open', open);
        });
        item.addEventListener('mouseenter', () => {
            if (window.matchMedia('(min-width: 761px)').matches) {
                closeAll(item);
                button?.setAttribute('aria-expanded', 'true');
                submenu?.removeAttribute('hidden');
                item.classList.add('is-open');
            }
        });
        item.addEventListener('mouseleave', () => {
            if (window.matchMedia('(min-width: 761px)').matches && !item.contains(document.activeElement)) closeItem(item);
        });
    });
    document.addEventListener('click', (event) => {
        if (!nav.contains(event.target)) {
            closeAll();
            if (window.matchMedia('(max-width: 760px)').matches) closeMobile();
        }
    });
    document.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape') return;
        const opened = items.find((item) => item.classList.contains('is-open'));
        if (opened) { closeItem(opened); opened.querySelector('.site-nav-parent')?.focus(); return; }
        if (nav.classList.contains('is-open')) closeMobile(true);
    });
    window.addEventListener('resize', () => {
        if (window.matchMedia('(min-width: 761px)').matches) closeMobile();
    }, { passive: true });
})();
</script>