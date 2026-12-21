<?php
$navigation = is_array($navigation ?? null) ? $navigation : [];
?>
<nav class="site-nav" aria-label="Navigasi utama">
    <div class="site-nav-inner">
        <button class="site-nav-toggle" type="button" aria-expanded="false" aria-controls="public-primary-menu">
            <span>Menu</span>
        </button>
        <ul id="public-primary-menu">
            <?php foreach ($navigation as $item): ?>
            <li>
                <?php if (!empty($item['children'])): ?>
                    <details>
                        <summary><?= esc($item['nama']) ?></summary>
                        <ul>
                            <?php if (!empty($item['url'])): ?>
                                <li><a href="<?= esc($item['url'], 'attr') ?>"><?= esc('Semua ' . $item['nama']) ?></a></li>
                            <?php endif ?>
                            <?php foreach ($item['children'] as $child): ?>
                                <li><a href="<?= esc($child['url'], 'attr') ?>"><?= esc($child['nama']) ?></a></li>
                            <?php endforeach ?>
                        </ul>
                    </details>
                <?php elseif (!empty($item['url'])): ?>
                    <a href="<?= esc($item['url'], 'attr') ?>"><?= esc($item['nama']) ?></a>
                <?php else: ?>
                    <span class="nav-group-label"><?= esc($item['nama']) ?></span>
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
    const menus = Array.from(nav.querySelectorAll('details'));
    const closeMenus = () => menus.forEach((menu) => { menu.open = false; });
    const closeMobile = (returnFocus = false) => {
        nav.classList.remove('is-open');
        toggle?.setAttribute('aria-expanded', 'false');
        closeMenus();
        if (returnFocus) toggle?.focus();
    };
    toggle?.addEventListener('click', () => {
        const open = toggle.getAttribute('aria-expanded') !== 'true';
        toggle.setAttribute('aria-expanded', String(open));
        nav.classList.toggle('is-open', open);
        if (!open) closeMenus();
    });
    menus.forEach((menu) => menu.addEventListener('toggle', () => {
        if (menu.open) menus.forEach((other) => { if (other !== menu) other.open = false; });
    }));
    document.addEventListener('click', (event) => {
        if (!nav.contains(event.target)) {
            closeMenus();
            if (window.matchMedia('(max-width: 800px)').matches) closeMobile();
        }
    });
    document.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape') return;
        const openMenu = menus.find((menu) => menu.open);
        if (openMenu) { openMenu.open = false; openMenu.querySelector('summary')?.focus(); return; }
        if (nav.classList.contains('is-open')) closeMobile(true);
    });
    window.addEventListener('resize', () => {
        if (!window.matchMedia('(max-width: 800px)').matches) closeMobile();
    }, { passive: true });
})();
</script>
