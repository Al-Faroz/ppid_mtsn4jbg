<div class="page-content">
<?php $ctaGroupOpen = false; ?>
<?php foreach ($blocks as $index => $block): ?>
    <?php
    $object = is_array($block['object'] ?? null) ? $block['object'] : [];
    $objectCode = (string) ($object['kode'] ?? '');
    $isCta = ($block['jenis_blok'] ?? '') === 'objek' && $objectCode === 'tombol_cta';
    if ($isCta && ! $ctaGroupOpen) {
        echo '<div class="landing-cta-grid" aria-label="Akses layanan">';
        $ctaGroupOpen = true;
    } elseif (! $isCta && $ctaGroupOpen) {
        echo '</div>';
        $ctaGroupOpen = false;
    }
    $blockClass = match ($objectCode) {
        'tombol_cta' => ' is-cta',
        'statistik' => ' is-statistic',
        'album_foto_drive' => ' is-gallery',
        'datatable' => (($object['config']['dataset_sumber'] ?? '') === 'wordpress.berita' ? ' is-news' : ' is-datatable'),
        default => '',
    };
    ?>
    <?php if (($block['jenis_blok'] ?? '') === 'teks_kaya' && trim((string) ($block['konten'] ?? '')) !== ''): ?>
        <div class="page-block-wrap<?= $index === 0 ? ' is-first-block' : '' ?>" data-block-type="teks_kaya">
            <section class="page-block rich-content"><?= $block['konten'] ?></section>
        </div>
    <?php elseif (($block['jenis_blok'] ?? '') === 'objek' && $object !== []): ?>
        <div class="page-block-wrap<?= $blockClass ?>" data-block-type="objek" data-object-type="<?= esc($objectCode, 'attr') ?>">
            <?= view('public/objects/' . $objectCode, ['page' => $page, 'object' => $object, 'items' => $block['items'] ?? [], 'pagination' => $block['pagination'] ?? []]) ?>
        </div>
    <?php endif ?>
<?php endforeach ?>
<?php if ($ctaGroupOpen) echo '</div>'; ?>
</div>
