<?php
$data = $object['data'];
$labels = $data['label'] ?? [];
$values = $data['nilai'] ?? [];
$kind = $data['jenis'] ?? 'bar';
$numericValues = array_map('floatval', $values);
$minValue = min(0, ...$numericValues);
$maxValue = max(0, ...$numericValues);
if ($minValue === $maxValue) $maxValue = $minValue + 1;
$valueRange = $maxValue - $minValue;
$absoluteMax = max(1, ...array_map(static fn ($v) => abs((float) $v), $numericValues));
$palette = ['forest' => '#145b49', 'emerald' => '#16845d', 'teal' => '#168c91', 'mint' => '#69a98d', 'gold' => '#c18b2b', 'white' => '#64748b'];
$color = $palette[$object['config']['warna'] ?? 'forest'] ?? $palette['forest'];
$total = array_sum(array_map('floatval', $values));
$pieColors = ['#145b49', '#16845d', '#168c91', '#69a98d', '#c18b2b', '#64748b', '#7c5cbf', '#c05b75', '#3d78a8', '#9a7048'];
$segments = []; $cursor = 0;
foreach ($values as $index => $value) {
    $next = $cursor + ($total > 0 ? max(0, (float) $value) / $total * 100 : 0);
    $segmentColor = $pieColors[$index % count($pieColors)];
    $segments[] = $segmentColor . ' ' . $cursor . '% ' . $next . '%';
    $cursor = $next;
}
$points = [];
$count = count($values);
foreach ($values as $index => $value) {
    $x = $count > 1 ? 20 + ($index * 560 / ($count - 1)) : 300;
    $y = 20 + (($maxValue - (float) $value) / $valueRange * 180);
    $points[] = round($x, 2) . ',' . round($y, 2);
}
$zeroY = 20 + ($maxValue / $valueRange * 180);
?>
<section class="page-block object-card">
    <h2><?= esc($data['judul'] ?? $object['nama']) ?></h2>
    <?php if (!empty($data['legenda'])): ?><p class="muted"><?= esc($data['legenda']) ?></p><?php endif ?>
    <?php if ($kind === 'pie' && $total > 0): ?>
        <div style="width:min(260px,100%);aspect-ratio:1;border-radius:50%;margin:1rem auto;background:conic-gradient(<?= implode(',', $segments) ?>)"></div>
        <ul class="chart-legend"><?php foreach ($labels as $i => $label): ?><li><span aria-hidden="true" style="display:inline-block;width:.75rem;height:.75rem;border-radius:2px;background:<?= esc($pieColors[$i % count($pieColors)], 'attr') ?>;margin-right:.4rem"></span><?= esc($label) ?>: <?= esc((string)($values[$i] ?? 0)) ?></li><?php endforeach ?></ul>
    <?php elseif ($kind === 'line'): ?>
        <div style="overflow-x:auto"><svg viewBox="0 0 600 240" role="img" aria-label="<?= esc($data['judul'] ?? 'Grafik garis', 'attr') ?>" style="width:100%;min-width:320px;height:auto">
            <line x1="20" y1="<?= esc((string) round($zeroY, 2), 'attr') ?>" x2="580" y2="<?= esc((string) round($zeroY, 2), 'attr') ?>" stroke="#cbd5d1" stroke-width="2"/>
            <polyline points="<?= esc(implode(' ', $points), 'attr') ?>" fill="none" stroke="<?= esc($color, 'attr') ?>" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
            <?php foreach ($points as $point): [$x,$y] = array_map('floatval', explode(',', $point)); ?><circle cx="<?= esc((string)$x, 'attr') ?>" cy="<?= esc((string)$y, 'attr') ?>" r="5" fill="<?= esc($color, 'attr') ?>"/><?php endforeach ?>
        </svg></div>
        <ul><?php foreach ($labels as $i => $label): ?><li><?= esc($label) ?>: <?= esc((string)($values[$i] ?? 0)) ?></li><?php endforeach ?></ul>
    <?php else: ?>
        <div class="chart-list"><?php foreach ($labels as $i => $label): ?><?php $barValue = (float) ($values[$i] ?? 0); $barWidth = abs($barValue) / $absoluteMax * 50; $barLeft = $barValue < 0 ? 50 - $barWidth : 50; ?><div class="chart-row"><span><?= esc($label) ?></span><div class="chart-track"><div class="chart-bar" style="left:<?= esc((string) $barLeft, 'attr') ?>%;width:<?= esc((string) $barWidth, 'attr') ?>%;background:<?= esc($color, 'attr') ?>"></div></div><strong><?= esc((string)($values[$i] ?? 0)) ?></strong></div><?php endforeach ?></div>
    <?php endif ?>
    <?php if (!empty($object['is_mockup'])): ?><span class="mockup-note">Data simulasi</span><?php endif ?>
</section>
