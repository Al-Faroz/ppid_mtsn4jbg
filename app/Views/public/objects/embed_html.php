<?php
$data = is_array($object['data'] ?? null) ? $object['data'] : [];
$title = trim((string) ($data['judul'] ?? '')) ?: (string) ($object['nama'] ?? 'Konten HTML');
$url = $object['embed_html_url'] ?? null;
$height = max(200, min(2000, (int) ($object['embed_height'] ?? 720)));
?>
<section class="page-block object-card embed-html">
    <h2><?= esc($title) ?></h2>
    <?php if (is_string($url) && $url !== ''): ?>
        <div class="embed-frame">
            <iframe class="embed-html-frame" src="<?= esc($url, 'attr') ?>" title="<?= esc($title, 'attr') ?>" width="100%" height="<?= $height ?>" loading="lazy" referrerpolicy="no-referrer" sandbox="allow-scripts"></iframe>
        </div>
    <?php else: ?>
        <p class="muted" role="status">Konten HTML belum tersedia saat ini.</p>
    <?php endif ?>
</section>
