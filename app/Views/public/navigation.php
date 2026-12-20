<?php
$navigation = is_array($navigation ?? null) ? $navigation : [];
?>
<style>
.site-nav{background:#fff;border-bottom:1px solid #e5ebe7}
.site-nav-inner{width:min(1120px,calc(100% - 2rem));margin:auto}
.site-nav ul{list-style:none;margin:0;padding:0}
.site-nav>.site-nav-inner>ul{display:flex;flex-wrap:wrap;gap:.2rem .8rem;align-items:center;padding:.55rem 0}
.site-nav li{display:flex;align-items:center;gap:.2rem;position:relative}
.site-nav a,.site-nav summary{display:inline-flex;align-items:center;justify-content:center;padding:.45rem .2rem;color:#244d40;text-decoration:none;font-size:.94rem;font-weight:600;cursor:pointer}
.site-nav a:hover,.site-nav summary:hover{text-decoration:underline}
.site-nav .nav-group-label{display:inline-block;padding:.45rem .2rem;color:#244d40;font-size:.94rem;font-weight:600}
.site-nav details{position:relative}
.site-nav details>summary{list-style:none;width:1.8rem;height:1.8rem;border-radius:.35rem;color:#47685c}
.site-nav details>summary::-webkit-details-marker{display:none}
.site-nav details>summary::before{content:"";width:.45rem;height:.45rem;border-right:2px solid currentColor;border-bottom:2px solid currentColor;transform:rotate(45deg);margin-top:-.2rem}
.site-nav .visually-hidden{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0}
.site-nav details>ul{position:absolute;z-index:20;top:100%;left:0;min-width:220px;padding:.45rem;background:#fff;border:1px solid #e1e9e4;border-radius:.55rem;box-shadow:0 8px 24px #17212b18}
.site-nav details>ul li{display:block}
.site-nav details>ul a{display:block;padding:.45rem .6rem;white-space:normal}
@media(max-width:700px){.site-nav>.site-nav-inner>ul{align-items:flex-start}.site-nav li{flex-wrap:wrap}.site-nav details>ul{position:static;flex-basis:100%;box-shadow:none;margin-left:.6rem}}
</style>
<nav class="site-nav" aria-label="Navigasi utama">
<div class="site-nav-inner">
<ul>
<?php foreach ($navigation as $item): ?>
<li>
    <?php if (!empty($item['url'])): ?><a href="<?= esc($item['url'], 'attr') ?>"><?= esc($item['nama']) ?></a><?php else: ?><span class="nav-group-label"><?= esc($item['nama']) ?></span><?php endif ?>
    <?php if (!empty($item['children'])): ?>
    <details><summary><span class="visually-hidden">Buka submenu <?= esc($item['nama']) ?></span></summary><ul>
        <?php foreach ($item['children'] as $child): ?><li><a href="<?= esc($child['url'], 'attr') ?>"><?= esc($child['nama']) ?></a></li><?php endforeach ?>
    </ul></details>
    <?php endif ?>
</li>
<?php endforeach ?>
</ul>
</div>
</nav>