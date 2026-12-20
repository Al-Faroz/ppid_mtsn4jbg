<?php
$data = is_array($object['data'] ?? null) ? $object['data'] : [];
$config = is_array($object['config'] ?? null) ? $object['config'] : [];
$labels = is_array($data['label'] ?? null) ? array_values($data['label']) : [];
$values = is_array($data['nilai'] ?? null) ? array_values($data['nilai']) : [];
$pairCount = min(count($labels), count($values), 30);
$labels = array_slice($labels, 0, $pairCount);
$values = array_slice($values, 0, $pairCount);
$validPairs = [];
foreach ($labels as $index => $label) {
    $value = $values[$index] ?? null;
    if (! is_scalar($label) || ! is_numeric($value) || ! is_finite((float) $value)) continue;
    $validPairs[] = ['label' => (string) $label, 'value' => (float) $value];
}
$labels = array_column($validPairs, 'label');
$values = array_column($validPairs, 'value');
$kind = in_array($data['jenis'] ?? '', ['bar', 'line', 'pie'], true) ? $data['jenis'] : 'bar';
$chartHeight = max(200, min(2000, (int) ($config['tinggi'] ?? 300)));
// Normalize finite inputs before geometry and pie calculations. Two individually
// finite floats can still overflow when subtracted or summed (for example ±1.7e308).
$absoluteMax = max(array_merge([1.0], array_map(static fn ($v) => abs((float) $v), $values)));
$scaledValues = array_map(static fn ($value): float => (float) $value / $absoluteMax, $values);
$minValue = $scaledValues === [] ? 0.0 : min(array_merge([0.0], $scaledValues));
$maxValue = $scaledValues === [] ? 1.0 : max(array_merge([0.0], $scaledValues));
if ($minValue === $maxValue) $maxValue = $minValue + 1.0;
$valueRange = $maxValue - $minValue;
$palette = ['forest' => '#145b49', 'emerald' => '#16845d', 'teal' => '#168c91', 'mint' => '#69a98d', 'gold' => '#c18b2b', 'white' => '#64748b'];
$color = $palette[$config['warna'] ?? 'forest'] ?? $palette['forest'];
$pieWeights = array_map(static fn ($value): float => max(0.0, (float) $value) / $absoluteMax, $values);
$total = array_sum($pieWeights);
$pieHasNegative = $kind === 'pie' && count(array_filter($values, static fn ($value): bool => $value < 0)) > 0;
$pieColors = ['#145b49', '#16845d', '#168c91', '#69a98d', '#c18b2b', '#64748b', '#7c5cbf', '#c05b75', '#3d78a8', '#9a7048'];
$segments = []; $cursor = 0;
foreach ($values as $index => $value) {
    $next = $cursor + ($total > 0 ? $pieWeights[$index] / $total * 100 : 0);
    $segmentColor = $pieColors[$index % count($pieColors)];
    $segments[] = $segmentColor . ' ' . $cursor . '% ' . $next . '%';
    $cursor = $next;
}
$points = [];
$count = count($values);
foreach ($values as $index => $value) {
    $x = $count > 1 ? 20 + ($index * 560 / ($count - 1)) : 300;
    $scaledValue = (float) $value / $absoluteMax;
    $y = 20 + (($maxValue - $scaledValue) / $valueRange * 180);
    $points[] = round($x, 2) . ',' . round($y, 2);
}
$zeroY = 20 + ($maxValue / $valueRange * 180);
?>
<section class="page-block object-card" style="--chart-height: <?= $chartHeight ?>px">
    <h2><?= esc($data['judul'] ?? $object['nama']) ?></h2>
    <?php if (!empty($data['legenda'])): ?><p class="muted"><?= esc($data['legenda']) ?></p><?php endif ?>
    <?php if ($validPairs === []): ?>
        <p class="muted" role="status">Data grafik belum tersedia.</p>
    <?php elseif ($kind === 'pie'): ?>
        <?php if ($total > 0 && ! $pieHasNegative): ?>
            <div role="img" aria-label="<?= esc('Diagram pie: ' . implode('; ', array_map(static fn ($label, $value) => $label . ' ' . $value, $labels, $values)), 'attr') ?>" style="width:min(<?= $chartHeight ?>px,100%);aspect-ratio:1;border-radius:50%;margin:1rem auto;background:conic-gradient(<?= esc(implode(',', $segments), 'attr') ?>)"></div>
            <ul class="chart-legend"><?php foreach ($labels as $i => $label): ?><li><span aria-hidden="true" style="display:inline-block;width:.75rem;height:.75rem;border-radius:2px;background:<?= esc($pieColors[$i % count($pieColors)], 'attr') ?>;margin-right:.4rem"></span><?= esc($label) ?>: <?= esc((string) $values[$i]) ?></li><?php endforeach ?></ul>
        <?php else: ?>
            <p class="muted" role="status"><?= $pieHasNegative ? 'Diagram pie tidak dapat menampilkan nilai negatif.' : 'Diagram pie belum dapat ditampilkan karena total nilai harus lebih dari nol.' ?></p>
            <ul class="chart-legend"><?php foreach ($labels as $i => $label): ?><li><?= esc($label) ?>: <?= esc((string) $values[$i]) ?></li><?php endforeach ?></ul>
        <?php endif ?>
    <?php elseif ($kind === 'line'): ?>
        <div style="overflow-x:auto"><svg height="<?= $chartHeight ?>" viewBox="0 0 600 240" role="img" aria-label="<?= esc($data['judul'] ?? 'Grafik garis', 'attr') ?>" style="width:100%;min-width:320px;height:<?= $chartHeight ?>px">
            <line x1="20" y1="<?= esc((string) round($zeroY, 2), 'attr') ?>" x2="580" y2="<?= esc((string) round($zeroY, 2), 'attr') ?>" stroke="#cbd5d1" stroke-width="2"/>
            <polyline points="<?= esc(implode(' ', $points), 'attr') ?>" fill="none" stroke="<?= esc($color, 'attr') ?>" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
            <?php foreach ($points as $point): [$x,$y] = array_map('floatval', explode(',', $point)); ?><circle cx="<?= esc((string)$x, 'attr') ?>" cy="<?= esc((string)$y, 'attr') ?>" r="5" fill="<?= esc($color, 'attr') ?>"/><?php endforeach ?>
        </svg></div>
        <ul><?php foreach ($labels as $i => $label): ?><li><?= esc($label) ?>: <?= esc((string) $values[$i]) ?></li><?php endforeach ?></ul>
    <?php else: ?>
        <div class="chart-list" style="min-height:<?= $chartHeight ?>px"><?php foreach ($labels as $i => $label): ?><?php $barValue = $values[$i]; $barWidth = abs((float) $barValue) / $absoluteMax * 50; $barLeft = $barValue < 0 ? 50 - $barWidth : 50; ?><div class="chart-row"><span><?= esc($label) ?></span><div class="chart-track"><div class="chart-bar" style="left:<?= esc((string) $barLeft, 'attr') ?>%;width:<?= esc((string) $barWidth, 'attr') ?>%;background:<?= esc($color, 'attr') ?>"></div></div><strong><?= esc((string) $barValue) ?></strong></div><?php endforeach ?></div>
    <?php endif ?>
    <?php if (!empty($object['is_mockup'])): ?><span class="mockup-note">Data simulasi</span><?php endif ?>
</section>
