<?= $this->extend('public/layout') ?>
<?= $this->section('content') ?>
<?php if (!empty($page['is_mockup'])): ?><p class="notice">Konten simulasi untuk pengembangan dan pengujian — bukan informasi resmi untuk publikasi.</p><?php endif ?>
<?php foreach ($blocks as $block): ?>
    <?php if ($block['jenis_blok'] === 'teks_kaya'): ?>
        <?php if (trim((string) $block['konten']) !== ''): ?><section class="page-block rich-content"><?= $block['konten'] ?></section><?php endif ?>
    <?php elseif ($block['jenis_blok'] === 'objek' && is_array($block['object'])): ?>
        <?= view('public/objects/' . $block['object']['kode'], ['object' => $block['object'], 'items' => $block['items'] ?? [], 'pagination' => $block['pagination'] ?? []]) ?>
    <?php endif ?>
<?php endforeach ?>
<?= $this->endSection() ?>
