<div class="page-content">
<?php
$isLanding = ($page['rezim'] ?? '') === 'landing';
$activeSection = null;
$sectionLabels = [
    'services' => 'Portal Layanan Digital Madrasah',
    'program' => 'Program Unggulan Madrasah',
    'news' => 'Kabar Terbaru',
    'statistics' => 'Statistik Madrasah',
];
?>
<?php foreach ($blocks as $index => $block): ?>
    <?php
    $object = is_array($block['object'] ?? null) ? $block['object'] : [];
    $objectCode = (string) ($object['kode'] ?? '');
    $plainText = mb_strtolower(strip_tags((string) ($block['konten'] ?? '')));
    $sectionType = null;
    if ($isLanding && ($block['jenis_blok'] ?? '') === 'teks_kaya') {
        $sectionType = match (true) {
            str_contains($plainText, 'portal layanan digital') => 'services',
            str_contains($plainText, 'program unggulan') => 'program',
            str_contains($plainText, 'kabar terbaru') => 'news',
            str_contains($plainText, 'statistik madrasah') => 'statistics',
            default => null,
        };
    }
    if ($sectionType !== null && $sectionType !== $activeSection):
        if ($activeSection !== null): ?></section><?php endif ?>
        <?php $activeSection = $sectionType; ?>
        <section class="landing-section is-section-<?= esc($activeSection, 'attr') ?>" aria-label="<?= esc($sectionLabels[$activeSection]) ?>" data-reveal="<?= $activeSection === 'news' ? 'slide' : ($activeSection === 'program' ? 'soft' : 'up') ?>">
    <?php endif ?>
    <?php
    $blockClass = match ($objectCode) {
        'tombol_cta' => ' is-cta',
        'statistik' => ' is-statistic',
        'album_foto_drive' => ' is-gallery',
        'datatable' => (($object['config']['dataset_sumber'] ?? '') === 'wordpress.berita' ? ' is-news' : ' is-datatable'),
        default => '',
    };
    $reveal = match ($objectCode) {
        'tombol_cta' => 'soft',
        'datatable' => 'slide',
        'statistik' => 'soft',
        default => 'up',
    };
    ?>
    <?php if (($block['jenis_blok'] ?? '') === 'teks_kaya' && trim((string) ($block['konten'] ?? '')) !== ''): ?>
        <div class="page-block-wrap<?= $index === 0 ? ' is-first-block' : '' ?>" data-block-type="teks_kaya" data-reveal="up">
            <section class="page-block rich-content"><?= $block['konten'] ?></section>
        </div>
    <?php elseif (($block['jenis_blok'] ?? '') === 'objek' && $object !== []): ?>
        <div class="page-block-wrap<?= $blockClass ?>" data-block-type="objek" data-object-type="<?= esc($objectCode, 'attr') ?>" data-reveal="<?= esc($reveal, 'attr') ?>">
            <?= view('public/objects/' . $objectCode, ['page' => $page, 'object' => $object, 'items' => $block['items'] ?? [], 'pagination' => $block['pagination'] ?? []]) ?>
        </div>
    <?php endif ?>
<?php endforeach ?>
<?php if ($activeSection !== null): ?></section><?php endif ?>
</div>
