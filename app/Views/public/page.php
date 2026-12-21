<?php
$isLanding = ($page['rezim'] ?? '') === 'landing';
$activeSection = null;
$sectionTypes = [
    'portal layanan digital' => 'services',
    'kabar terbaru' => 'news',
    'program unggulan' => 'program',
    'statistik madrasah' => 'statistics',
];
$objectClasses = [
    'tombol_cta' => 'is-cta',
    'statistik' => 'is-statistic',
    'album_foto_drive' => 'is-gallery',
    'datatable' => 'is-datatable',
    'grafik' => 'is-chart',
    'kalender' => 'is-calendar',
    'embed_internal' => 'is-embed',
    'embed_html' => 'is-embed-html',
];
$allowedObjects = array_keys($objectClasses);
$renderBlocks = array_values($blocks ?? []);

/* Sort presentation groups only; never mutate the saved halaman_blok order. */
if ($isLanding && $renderBlocks !== []) {
    $groups = [];
    $currentGroup = null;
    $currentType = null;
    foreach ($renderBlocks as $block) {
        $detectedType = null;
        if (($block['jenis_blok'] ?? '') === 'teks_kaya') {
            $rich = trim((string) ($block['konten'] ?? ''));
            if ($rich !== '') {
                $plain = mb_strtolower(trim(preg_replace('/\s+/u', ' ', strip_tags($rich)) ?? ''));
                foreach ($sectionTypes as $needle => $type) {
                    if (str_contains($plain, $needle)) { $detectedType = $type; break; }
                }
            }
        }
        if ($detectedType !== null && $detectedType !== $currentType) {
            $groups[] = ['type' => $detectedType, 'blocks' => []];
            $currentGroup = array_key_last($groups);
            $currentType = $detectedType;
        }
        if ($currentGroup === null) {
            $groups[] = ['type' => null, 'blocks' => []];
            $currentGroup = array_key_last($groups);
        }
        $groups[$currentGroup]['blocks'][] = $block;
    }
    $priority = ['services' => 10, 'news' => 20, 'program' => 30, 'statistics' => 40];
    foreach ($groups as $index => &$group) {
        $group['source_order'] = $index;
        $group['priority'] = $group['type'] === null ? 0 : ($priority[$group['type']] ?? 50);
    }
    unset($group);
    usort($groups, static fn (array $a, array $b): int => ($a['priority'] <=> $b['priority']) ?: ($a['source_order'] <=> $b['source_order']));
    $renderBlocks = [];
    foreach ($groups as $group) foreach ($group['blocks'] as $block) $renderBlocks[] = $block;
}
?>
<div class="page-content">
<?php foreach ($renderBlocks as $index => $block): ?>
    <?php
    $blockType = (string) ($block['jenis_blok'] ?? '');
    $object = is_array($block['object'] ?? null) ? $block['object'] : [];
    $objectCode = (string) ($object['kode'] ?? '');
    $richText = trim((string) ($block['konten'] ?? ''));
    $sectionType = null;
    if ($isLanding && $blockType === 'teks_kaya' && $richText !== '') {
        $plainText = mb_strtolower(trim(preg_replace('/\s+/u', ' ', strip_tags($richText)) ?? ''));
        foreach ($sectionTypes as $needle => $type) {
            if (str_contains($plainText, $needle)) { $sectionType = $type; break; }
        }
    }
    if ($isLanding && $sectionType !== null && $sectionType !== $activeSection) {
        if ($activeSection !== null): ?></section><?php endif ?>
        <?php $activeSection = $sectionType; ?>
        <section class="landing-section landing-section--<?= esc($activeSection, 'attr') ?> is-section-<?= esc($activeSection, 'attr') ?>" aria-label="<?= esc(ucfirst($activeSection), 'attr') ?>" data-reveal="<?= $activeSection === 'news' ? 'stagger' : ($activeSection === 'program' ? 'soft' : 'up') ?>">
    <?php } ?>
    <?php if ($blockType === 'teks_kaya' && $richText !== ''): ?>
        <div class="page-block-wrap page-block-wrap--rich<?= $index === 0 ? ' is-first-block' : '' ?>" data-block-type="teks_kaya">
            <div class="page-block rich-content"><?= $richText ?></div>
        </div>
    <?php elseif ($blockType === 'objek' && $object !== [] && in_array($objectCode, $allowedObjects, true)): ?>
        <?php
        $objectClass = $objectClasses[$objectCode] ?? 'is-object';
        $isNews = $objectCode === 'datatable' && ($object['config']['dataset_sumber'] ?? '') === 'wordpress.berita';
        if ($isNews) $objectClass .= ' is-news';
        ?>
        <div class="page-block-wrap page-block-wrap--object <?= esc($objectClass, 'attr') ?>" data-block-type="objek" data-object-type="<?= esc($objectCode, 'attr') ?>" data-reveal="<?= $objectCode === 'datatable' ? 'stagger' : 'up' ?>">
            <?= view('public/objects/' . $objectCode, [
                'page' => $page,
                'object' => $object,
                'items' => $block['items'] ?? [],
                'pagination' => $block['pagination'] ?? [],
            ]) ?>
        </div>
    <?php endif ?>
<?php endforeach ?>
<?php if ($activeSection !== null): ?></section><?php endif ?>
</div>