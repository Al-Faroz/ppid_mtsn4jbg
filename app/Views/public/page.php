<div class="page-content">
<?php foreach ($blocks as $index => $block): ?>
    <?php
    $object = is_array($block['object'] ?? null) ? $block['object'] : [];
    $objectCode = (string) ($object['kode'] ?? '');
    $blockClass = match ($objectCode) {
        'tombol_cta' => ' is-cta',
        'statistik' => ' is-statistic',
        'album_foto_drive' => ' is-gallery',
        'datatable' => (($object['config']['dataset_sumber'] ?? '') === 'wordpress.berita' ? ' is-news' : ' is-datatable'),
        default => '',
    };
    $plainText = mb_strtolower(strip_tags((string) ($block['konten'] ?? '')));
    $sectionClass = match (true) {
        str_contains($plainText, 'portal layanan digital') => ' is-section-services',
        str_contains($plainText, 'program unggulan') => ' is-section-program',
        str_contains($plainText, 'kabar terbaru') => ' is-section-news',
        str_contains($plainText, 'statistik madrasah') => ' is-section-statistics',
        default => '',
    };
    $reveal = match ($objectCode) {
        'tombol_cta' => 'soft',
        'datatable' => 'slide',
        'statistik' => 'soft',
        default => 'up',
    };
    ?>
    <?php if ($block['jenis_blok'] === 'teks_kaya' && trim((string) ($block['konten'] ?? '')) !== ''): ?>
        <div class="page-block-wrap<?= ($index === 0 ? ' is-first-block' : '') . $sectionClass ?>" data-block-type="teks_kaya" data-reveal="up">
            <section class="page-block rich-content"><?= $block['konten'] ?></section>
        </div>
    <?php elseif ($block['jenis_blok'] === 'objek' && $object !== []): ?>
        <div class="page-block-wrap<?= $blockClass ?>" data-block-type="objek" data-object-type="<?= esc($objectCode, 'attr') ?>" data-reveal="<?= esc($reveal, 'attr') ?>">
            <?= view('public/objects/' . $objectCode, ['page' => $page, 'object' => $object, 'items' => $block['items'] ?? [], 'pagination' => $block['pagination'] ?? []]) ?>
        </div>
    <?php endif ?>
<?php endforeach ?>
</div>
