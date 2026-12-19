<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= esc($page['meta_title'] ?: $settings['nama_situs']) ?></title>
<?php if (!empty($page['meta_description'])): ?><meta name="description" content="<?= esc($page['meta_description'], 'attr') ?>"><?php endif ?>
<style>
:root{font-family:system-ui,-apple-system,"Segoe UI",sans-serif;color:#17212b;background:#f4f7f6;font-synthesis:none}*{box-sizing:border-box}body{margin:0;line-height:1.65}a{color:#12634d}.container{width:min(1120px,calc(100% - 2rem));margin:auto}.site-header{background:#fff;border-bottom:1px solid #e3eae6}.header-inner{display:flex;align-items:center;justify-content:space-between;gap:1rem;padding:1rem 0}.brand{font-weight:750;text-decoration:none;color:#173d32}.hero{margin:2rem auto;background:linear-gradient(135deg,#123f32,#276b51);color:#fff;padding:clamp(2rem,6vw,5rem);border-radius:1.25rem}.hero h1{font-size:clamp(2rem,5vw,3.6rem);line-height:1.12;max-width:18ch;margin:0 0 1rem}.hero p{max-width:65ch;color:#e1eee8}.actions{display:flex;flex-wrap:wrap;gap:.75rem;margin-top:1.5rem}.button{display:inline-block;padding:.75rem 1rem;border-radius:.55rem;background:#fff;color:#174b3a;text-decoration:none;font-weight:650}.button.secondary{background:transparent;color:#fff;border:1px solid #b8d5c8}.section{padding:1.5rem 0 2rem}.section h2{font-size:1.5rem;margin:0 0 1rem}.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,230px),1fr));gap:1rem}.card{background:#fff;border:1px solid #e3eae6;border-radius:.8rem;padding:1.1rem}.card h3{margin:.1rem 0 .5rem}.muted{color:#64746d}.notice{background:#fff8e8;border:1px solid #f0dfb7;color:#72551b;padding:.8rem 1rem;border-radius:.6rem}.site-footer{background:#173d32;color:#e5eee9;margin-top:2rem;padding:2rem 0}.site-footer a{color:#fff}@media(max-width:600px){.header-inner{align-items:flex-start;flex-direction:column}.hero{margin:1rem auto}}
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
<section class="section"><h2>Informasi dan Berita</h2><p class="notice">Slot berita siap digunakan. Integrasi sumber berita akan diaktifkan pada Tahap 4I setelah kontrak WordPress diverifikasi.</p></section>
<?php elseif ($slot === 'statistik'): ?>
<section class="section"><h2>Statistik Layanan</h2><p class="notice">Slot statistik siap digunakan. Data belum ditampilkan sebelum sumber SAPA dan periode datanya diverifikasi.</p></section>
<?php elseif ($slot === 'kontak'): ?>
<section class="section"><h2>Kontak PPID</h2><div class="card"><?php if ($settings['alamat'] !== ''): ?><p><?= esc($settings['alamat']) ?></p><?php endif ?><?php if ($settings['email'] !== ''): ?><p>Email: <a href="mailto:<?= esc($settings['email'], 'attr') ?>"><?= esc($settings['email']) ?></a></p><?php endif ?><?php if ($settings['telepon'] !== ''): ?><p>Telepon: <?= esc($settings['telepon']) ?></p><?php endif ?><p><?php foreach (['instagram'=>'Instagram','youtube'=>'YouTube','facebook'=>'Facebook','x'=>'X','whatsapp'=>'WhatsApp'] as $key=>$label): if ($settings[$key] !== ''): ?><span><?= esc($label) ?>: <?= esc($settings[$key]) ?></span> · <?php endif; endforeach ?></p></div></section>
<?php endif ?>
<?php endforeach ?>
</main>
<footer class="site-footer"><div class="container"><?= esc($settings['footer_teks'] ?: $settings['nama_madrasah']) ?></div></footer>
</body></html>
