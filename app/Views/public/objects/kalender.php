<?php
$formatDate = static function (?string $value): string {
    if (!$value) return '';
    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
    return $date ? $date->format('d M Y') : '';
};
?>
<section class="page-block object-card">
    <h2><?= esc($object['nama']) ?></h2>
    <?php if (!$items): ?><p class="muted">Belum ada agenda yang dipublikasikan.</p><?php else: ?>
        <?php foreach ($items as $item): ?>
            <?php $startDate = $formatDate($item['tanggal'] ?? null); $endDate = $formatDate($item['tanggal_selesai'] ?? null); ?>
            <div class="agenda-item">
                <div class="agenda-date"><?= esc($startDate) ?><?php if ($endDate !== '' && $endDate !== $startDate): ?> – <?= esc($endDate) ?><?php endif ?><?php if (!empty($item['waktu_mulai'])): ?> · <?= esc(substr($item['waktu_mulai'], 0, 5)) ?><?php if (!empty($item['waktu_selesai'])): ?>–<?= esc(substr($item['waktu_selesai'], 0, 5)) ?><?php endif ?><?php endif ?></div>
                <strong><?= esc($item['judul']) ?></strong>
                <?php if (!empty($item['lokasi'])): ?><div class="muted"><?= esc($item['lokasi']) ?></div><?php endif ?>
                <?php if (!empty($item['isi'])): ?><p><?= esc(strip_tags($item['isi'])) ?></p><?php endif ?>
            </div>
        <?php endforeach ?>
    <?php endif ?>
</section>