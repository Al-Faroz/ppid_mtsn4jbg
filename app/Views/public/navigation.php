<?php
$navigation = is_array($navigation ?? null) ? $navigation : [];
?>

<nav class="site-nav" aria-label="Navigasi utama">
<div class="site-nav-inner">
<ul>
<?php foreach ($navigation as $item): ?>
<li>
    <?php if (!empty($item['url'])): ?><a href="<?= esc($item['url'], 'attr') ?>"><?= esc($item['nama']) ?></a><?php else: ?><span class="nav-group-label"><?= esc($item['nama']) ?></span><?php endif ?>
    <?php if (!empty($item['children'])): ?>
    <details>
        <summary aria-label="Buka submenu <?= esc($item['nama'], 'attr') ?>"><span class="visually-hidden">Buka submenu <?= esc($item['nama']) ?></span></summary>
        <ul>
            <?php foreach ($item['children'] as $child): ?><li><a href="<?= esc($child['url'], 'attr') ?>"><?= esc($child['nama']) ?></a></li><?php endforeach ?>
        </ul>
    </details>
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
    const menus = Array.from(nav.querySelectorAll('details'));
    menus.forEach((menu) => {
        menu.addEventListener('toggle', () => {
            if (!menu.open) return;
            menus.forEach((other) => {
                if (other !== menu) other.open = false;
            });
        });
    });
    document.addEventListener('click', (event) => {
        if (nav.contains(event.target)) return;
        menus.forEach((menu) => { menu.open = false; });
    });
    document.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape') return;
        const active = menus.find((menu) => menu.open);
        if (!active) return;
        active.open = false;
        active.querySelector('summary')?.focus();
    });
})();
</script>
