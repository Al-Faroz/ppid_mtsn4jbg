<div class="page-content">
<?php foreach ($blocks as $index => $block): ?>
    <?php if ($block['jenis_blok'] === 'teks_kaya' && trim((string) ($block['konten'] ?? '')) !== ''): ?>
        <div class="page-block-wrap<?= $index === 0 ? ' is-first-block' : '' ?>" data-block-type="teks_kaya">
            <section class="page-block rich-content"><?= $block['konten'] ?></section>
        </div>
    <?php elseif ($block['jenis_blok'] === 'objek' && is_array($block['object'])): ?>
        <div class="page-block-wrap<?= $index === 0 ? ' is-first-block' : '' ?>" data-block-type="objek">
            <?= view('public/objects/' . $block['object']['kode'], ['object' => $block['object'], 'items' => $block['items'] ?? [], 'pagination' => $block['pagination'] ?? []]) ?>
        </div>
    <?php endif ?>
<?php endforeach ?>
</div>
