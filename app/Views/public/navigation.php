<?php
$navigation = is_array($navigation ?? null) ? $navigation : [];
?>
<style>
.site-nav{position:sticky;top:0;z-index:100;background:rgba(248,249,244,.98);border-bottom:1px solid #dfe7df;box-shadow:0 7px 24px rgba(14,46,32,.055);backdrop-filter:blur(14px)}
.site-nav-inner{width:min(1280px,calc(100% - 3rem));margin:auto}
.site-nav ul{list-style:none;margin:0;padding:0}
.site-nav>.site-nav-inner>ul{display:flex;flex-wrap:wrap;gap:.2rem .3rem;align-items:center;padding:.5rem 0}
.site-nav li{display:flex;flex:0 0 auto;align-items:center;gap:0;position:relative;min-width:0;white-space:nowrap}
.site-nav a,.site-nav summary{display:inline-flex;align-items:center;justify-content:center;min-height:2.6rem;padding:.55rem .78rem;border-radius:.4rem;color:#29483a;text-decoration:none;font-size:.86rem;font-weight:650;letter-spacing:.005em;cursor:pointer;transition:background .16s ease,color .16s ease}
.site-nav a:hover,.site-nav summary:hover{background:#eaf1eb;color:#123f32;text-decoration:none}
.site-nav a:focus-visible,.site-nav summary:focus-visible{outline:3px solid #8ac6a8;outline-offset:2px}
.site-nav .nav-group-label{display:inline-flex;align-items:center;min-height:2.6rem;padding:.55rem .78rem;color:#29483a;font-size:.86rem;font-weight:650}
.site-nav details{position:relative;flex:0 0 auto}
.site-nav details>summary{width:1.9rem;padding:.4rem;color:#718477;list-style:none}
.site-nav details>summary::-webkit-details-marker{display:none}
.site-nav details>summary::before{content:"";width:.45rem;height:.45rem;border-right:1.7px solid currentColor;border-bottom:1.7px solid currentColor;transform:rotate(45deg);margin-top:-.22rem;transition:transform .16s ease}
.site-nav details[open]>summary::before{transform:rotate(225deg);margin-top:.22rem}
.site-nav details>ul{display:none;position:absolute;top:calc(100% + .55rem);left:0;z-index:120;width:max-content;min-width:15rem;max-width:min(22rem,calc(100vw - 2rem));max-height:min(70vh,34rem);overflow:auto;padding:.45rem;background:#fbfcf9;border:1px solid #dfe7df;border-radius:.5rem;box-shadow:0 18px 42px rgba(10,45,31,.15)}
.site-nav details[open]>ul{display:block}
.site-nav details>ul li{display:block;width:100%}
.site-nav details>ul a{display:flex;justify-content:flex-start;width:100%;min-height:2.45rem;padding:.55rem .7rem;white-space:normal;line-height:1.35;font-size:.84rem;font-weight:550}
.site-nav li:nth-last-child(-n+2) details>ul{left:auto;right:0}
.site-nav .visually-hidden{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0}
@media(max-width:760px){
 .site-nav{position:relative}
 .site-nav>.site-nav-inner>ul{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:.35rem;padding:.55rem 0}
 .site-nav li{display:flex;flex-wrap:wrap;align-content:flex-start;border:1px solid #e5ebe5;border-radius:.4rem;background:#fff}
 .site-nav li>a,.site-nav li>.nav-group-label{flex:1;justify-content:flex-start;min-width:0}
 .site-nav li>details{margin-left:auto}
 .site-nav details>ul,.site-nav li:nth-last-child(-n+2) details>ul{position:static;flex:0 0 100%;width:100%;min-width:0;max-width:none;max-height:55vh;margin:0;border:0;border-top:1px solid #edf1ee;border-radius:0 0 .4rem .4rem;box-shadow:none}
 .site-nav details[open]>ul{display:block}
}
@media(max-width:420px){.site-nav>.site-nav-inner>ul{grid-template-columns:1fr}}
@media(prefers-reduced-motion:reduce){.site-nav details>summary::before,.site-nav a,.site-nav summary{transition:none}}
</style>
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
