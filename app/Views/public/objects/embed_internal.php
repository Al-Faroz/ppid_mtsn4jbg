<?php
$data = $object['data'] ?? [];
$embedUrl = $object['embed_url'] ?? null;
$height = max(200, min(2000, (int) ($object['embed_height'] ?? 640)));
$title = trim((string) ($data['judul'] ?? '')) ?: (string) ($object['nama'] ?? 'Konten internal');
?>
<section class="page-block object-card embed-internal">
    <h2><?= esc($title) ?></h2>
    <?php if (is_string($embedUrl) && $embedUrl !== ''): ?>
        <div class="embed-frame">
            <iframe
                src="<?= esc($embedUrl, 'attr') ?>"
                title="<?= esc($title . ' — Embed Internal', 'attr') ?>"
                width="100%"
                height="<?= $height ?>"
                loading="lazy"
                referrerpolicy="no-referrer"
                sandbox="allow-forms allow-scripts allow-same-origin"
                frameborder="0"
            ></iframe>
        </div>
        <?php if (!array_key_exists('tampilkan_tautan', $object['config']) || !empty($object['config']['tampilkan_tautan'])): ?><p class="muted"><a href="<?= esc($embedUrl, 'attr') ?>" target="_blank" rel="noopener noreferrer">Buka di tab baru</a></p><?php endif ?>
    <?php else: ?>
        <p class="muted">Konten internal belum dapat ditampilkan. Sumber belum disetujui atau path tidak termasuk jalur yang diizinkan.</p>
    <?php endif ?>
</section>
