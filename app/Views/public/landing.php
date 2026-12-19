<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<?php
$seoTitle = trim((string) ($page['meta_title'] ?? '')) ?: (trim((string) ($seo['title'] ?? '')) ?: $settings['nama_situs']);
$seoDescription = trim((string) ($page['meta_description'] ?? '')) ?: trim((string) ($seo['description'] ?? ''));
$seoRobots = !empty($page['is_mockup']) ? 'noindex,nofollow' : (trim((string) ($seo['robots'] ?? 'index,follow')) ?: 'index,follow');
$seoImage = trim((string) ($seo['image'] ?? ''));
if (!filter_var($seoImage, FILTER_VALIDATE_URL) || !in_array(strtolower((string) parse_url($seoImage, PHP_URL_SCHEME)), ['http', 'https'], true)) {
    $seoImage = '';
}
$canonicalUrl = site_url('/');
?>
<title><?= esc($seoTitle) ?></title>
<?php if ($seoDescription !== ''): ?><meta name="description" content="<?= esc($seoDescription, 'attr') ?>"><?php endif ?>
<meta name="robots" content="<?= esc($seoRobots, 'attr') ?>">
<link rel="canonical" href="<?= esc($canonicalUrl, 'attr') ?>">
<meta property="og:type" content="website">
<meta property="og:title" content="<?= esc($seoTitle, 'attr') ?>">
<?php if ($seoDescription !== ''): ?><meta property="og:description" content="<?= esc($seoDescription, 'attr') ?>"><?php endif ?>
<meta property="og:url" content="<?= esc($canonicalUrl, 'attr') ?>">
<?php if ($seoImage !== ''): ?><meta property="og:image" content="<?= esc($seoImage, 'attr') ?>"><?php endif ?>
<meta name="twitter:card" content="<?= $seoImage !== '' ? 'summary_large_image' : 'summary' ?>">
<meta name="twitter:title" content="<?= esc($seoTitle, 'attr') ?>">
<?php if ($seoDescription !== ''): ?><meta name="twitter:description" content="<?= esc($seoDescription, 'attr') ?>"><?php endif ?>
<style>
:root{font-family:system-ui,-apple-system,"Segoe UI",sans-serif;color:#17212b;background:#f4f7f6;font-synthesis:none}*{box-sizing:border-box}body{margin:0;line-height:1.65}a{color:#12634d}.container{width:min(1120px,calc(100% - 2rem));margin:auto}.site-header{background:#fff;border-bottom:1px solid #e3eae6}.header-inner{display:flex;align-items:center;justify-content:space-between;gap:1rem;padding:1rem 0}.brand{font-weight:750;text-decoration:none;color:#173d32}.hero{margin:2rem auto;background:linear-gradient(135deg,#123f32,#276b51);color:#fff;padding:clamp(2rem,6vw,5rem);border-radius:1.25rem}.hero h1{font-size:clamp(2rem,5vw,3.6rem);line-height:1.12;max-width:18ch;margin:0 0 1rem}.hero p{max-width:65ch;color:#e1eee8}.actions{display:flex;flex-wrap:wrap;gap:.75rem;margin-top:1.5rem}.button{display:inline-block;padding:.75rem 1rem;border-radius:.55rem;background:#fff;color:#174b3a;text-decoration:none;font-weight:650}.button.secondary{background:transparent;color:#fff;border:1px solid #b8d5c8}.section{padding:1.5rem 0 2rem}.section h2{font-size:1.5rem;margin:0 0 1rem}.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,230px),1fr));gap:1rem}.card{background:#fff;border:1px solid #e3eae6;border-radius:.8rem;padding:1.1rem}.card h3{margin:.1rem 0 .5rem}.muted{color:#64746d}.metric-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(190px,1fr));gap:1rem}.metric-card{background:#fff;border:1px solid #e3eae6;border-radius:.8rem;padding:1.1rem}.metric-card small{display:block;color:#64746d}.metric-card strong{display:block;font-size:2rem;color:#145b49}.rating-bars{display:grid;gap:.55rem;margin-top:1rem}.rating-row{display:grid;grid-template-columns:55px minmax(80px,1fr) 42px;gap:.7rem;align-items:center}.rating-track{height:10px;background:#edf1ef;border-radius:99px;overflow:hidden}.rating-fill{height:100%;background:#27765b}.notice{background:#fff8e8;border:1px solid #f0dfb7;color:#72551b;padding:.8rem 1rem;border-radius:.6rem}.site-footer{background:#173d32;color:#e5eee9;margin-top:2rem;padding:2rem 0}.site-footer a{color:#fff}@media(max-width:600px){.header-inner{align-items:flex-start;flex-direction:column}.hero{margin:1rem auto}}
</style>
</head>
<body>
<header class="site-header"><div class="container header-inner"><a class="brand" href="<?= site_url('/') ?>"><?= esc($settings['nama_situs']) ?></a><span><?= esc($settings['nama_madrasah']) ?></span></div></header>
<?= view('public/navigation', ['navigation' => $navigation ?? []]) ?>
<?php $resolveUrl = static fn (string $url): string => str_starts_with($url, '/') && ! str_starts_with($url, '//') ? site_url(ltrim($url, '/')) : $url; ?>
<main class="container">
<?php if (!empty($page['is_mockup'])): ?><p class="notice">Konten simulasi untuk pengembangan dan pengujian — bukan informasi resmi untuk publikasi.</p><?php endif ?>
<?php foreach ($slots as $slot): ?>
<?php if ($slot === 'hero'): ?>
<section class="hero"><h1><?= esc($settings['hero_judul'] ?: $page['judul']) ?></h1><?php if ($settings['hero_teks'] !== ''): ?><p><?= esc($settings['hero_teks']) ?></p><?php endif ?><div class="actions"><?php foreach ([1,2] as $n): $label=$settings['hero_tombol'.$n.'_label']; $url=$settings['hero_tombol'.$n.'_url']; if ($label !== '' && $url !== ''): ?><a class="button <?= $n===2?'secondary':'' ?>" href="<?= esc($resolveUrl((string) $url), 'attr') ?>"><?= esc($label) ?></a><?php endif; endforeach ?></div></section>
<?php elseif ($slot === 'layanan'): ?>
<section class="section"><h2>Akses Layanan</h2><div class="grid"><?php foreach (['link_sapa'=>'SAPA','link_permohonan'=>'Permohonan Informasi','link_keberatan'=>'Pengajuan Keberatan','link_pengaduan'=>'Pengaduan'] as $key=>$label): if ($settings[$key] !== ''): ?><div class="card"><h3><?= esc($label) ?></h3><a href="<?= esc($resolveUrl((string) $settings[$key]), 'attr') ?>">Buka layanan</a></div><?php endif; endforeach ?></div><?php if (count(array_filter(['link_sapa','link_permohonan','link_keberatan','link_pengaduan'], static fn($key)=>$settings[$key] !== ''))===0): ?><p class="muted">Layanan belum dikonfigurasi.</p><?php endif ?></section>
<?php elseif ($slot === 'berita'): ?>
<section class="section"><h2>Informasi dan Berita</h2>
<?php $posts = $wp_posts ?? []; ?>
<?php if ($posts !== []): ?>
<div class="grid">
<?php foreach ($posts as $post): ?>
<article class="card">
<?php if (!empty($post['tanggal_terbit'])): ?><p class="muted"><?= esc(date('d M Y', strtotime($post['tanggal_terbit']))) ?></p><?php endif ?>
<h3><?= esc($post['judul']) ?></h3>
<?php if (!empty($post['ringkasan'])): ?><p><?= esc($post['ringkasan']) ?></p><?php endif ?>
<a href="<?= esc($post['tautan'], 'attr') ?>" target="_blank" rel="noopener noreferrer">Baca selengkapnya</a>
</article>
<?php endforeach ?>
</div>
<p class="muted"><?= esc($wp_attribution ?? 'Sumber: Portal Berita Madrasah') ?></p>
<?php else: ?>
<p class="notice">Berita belum tersedia dari portal Matsafour. Artikel akan tampil setelah sinkronisasi WordPress berhasil.</p>
<?php endif ?>
</section>
<?php elseif ($slot === 'statistik'): ?>
<section class="section">
<h2>Statistik Layanan SAPA</h2>
<?php $stats = $sapa_metrics ?? []; ?>
<?php if (isset($stats['jumlah_ulasan'], $stats['rata_ulasan'])): ?>
<div class="metric-grid">
<div class="metric-card"><small>Total ulasan masyarakat</small><strong><?= esc(number_format((float) $stats['jumlah_ulasan']['value'], 0, ',', '.')) ?></strong></div>
<div class="metric-card"><small>Rata-rata penilaian</small><strong><?= esc(number_format((float) $stats['rata_ulasan']['value'], 2, ',', '.')) ?> <small>/ 5</small></strong></div>
</div>
<div class="card" style="margin-top:1rem"><h3>Sebaran Penilaian</h3><div class="rating-bars">
<?php for ($star = 5; $star >= 1; $star--): $metric = $stats['ulasan_bintang_' . $star] ?? null; $value = $metric ? (int) $metric['value'] : 0; $total = max(1, (int) $stats['jumlah_ulasan']['value']); ?>
<div class="rating-row"><span><?= $star ?> bintang</span><div class="rating-track"><div class="rating-fill" style="width:<?= esc((string) min(100, ($value / $total) * 100)) ?>%"></div></div><strong><?= esc(number_format($value, 0, ',', '.')) ?></strong></div>
<?php endfor ?>
</div></div>
<p class="muted">Sumber: SAPA MTsN 4 Jombang. Pembaruan terakhir: <?= esc($sapa_last_synced ?: 'belum tercatat') ?>.</p>
<?php else: ?>
<p class="notice">Statistik SAPA belum tersedia. Data akan ditampilkan setelah sinkronisasi pertama berhasil.</p>
<?php endif ?>
</section>
<?php elseif ($slot === 'kontak'): ?>
<section class="section"><h2>Kontak PPID</h2><div class="card"><?php if ($settings['alamat'] !== ''): ?><p><?= esc($settings['alamat']) ?></p><?php endif ?><?php if ($settings['email'] !== ''): ?><p>Email: <a href="mailto:<?= esc($settings['email'], 'attr') ?>"><?= esc($settings['email']) ?></a></p><?php endif ?><?php if ($settings['telepon'] !== ''): ?><p>Telepon: <?= esc($settings['telepon']) ?></p><?php endif ?><p><?php foreach (['instagram'=>'Instagram','youtube'=>'YouTube','facebook'=>'Facebook','x'=>'X','whatsapp'=>'WhatsApp'] as $key=>$label): if ($settings[$key] !== ''): ?><span><?= esc($label) ?>: <?= esc($settings[$key]) ?></span> · <?php endif; endforeach ?></p></div></section>
<?php endif ?>
<?php endforeach ?>
<?php if (!empty($blocks)): ?>
<?= view('public/page', ['blocks' => $blocks]) ?>
<?php endif ?>
</main>
<footer class="site-footer"><div class="container"><?= esc($settings['footer_teks'] ?: $settings['nama_madrasah']) ?></div></footer>
</body></html>
