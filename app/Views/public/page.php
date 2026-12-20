<div class="page-content">
<?php foreach ($blocks as $index => $block): ?>
    <div class="page-block-wrap<?= $index === 0 ? ' is-first-block' : '' ?>" data-block-type="<?= esc($block['jenis_blok'] ?? 'unknown', 'attr') ?>">
    <?php if ($block['jenis_blok'] === 'teks_kaya'): ?>
        <?php if (trim((string) $block['konten']) !== ''): ?><section class="page-block rich-content"><?= $block['konten'] ?></section><?php endif ?>
    <?php elseif ($block['jenis_blok'] === 'objek' && is_array($block['object'])): ?>
        <?= view('public/objects/' . $block['object']['kode'], ['object' => $block['object'], 'items' => $block['items'] ?? [], 'pagination' => $block['pagination'] ?? []]) ?>
    <?php endif ?>
    </div>
<?php endforeach ?>
</div>
