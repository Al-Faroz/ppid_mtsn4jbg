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
    $label = trim((string) $label);
    // Stored legacy/config data must meet the same visible-label contract as
    // the structured editor; blank or oversized labels are not chart categories.
    if ($label === '' || mb_strlen($label) > 80) continue;
    $validPairs[] = ['label' => $label, 'value' => (float) $value];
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
$piePaths = []; $angleStart = -90.0;
if ($total > 0) {
    foreach ($values as $index => $value) {
        $weight = $pieWeights[$index] ?? 0.0;
        if ($weight <= 0) continue;
        $angle = ($weight / $total) * 360;
        $colorForSlice = $pieColors[$index % count($pieColors)];
        if ($angle >= 359.999) {
            $piePaths = [['full' => true, 'color' => $colorForSlice]];
            break;
        }
        $angleEnd = $angleStart + $angle;
        $startX = 150 + (120 * cos(deg2rad($angleStart)));
        $startY = 150 + (120 * sin(deg2rad($angleStart)));
        $endX = 150 + (120 * cos(deg2rad($angleEnd)));
        $endY = 150 + (120 * sin(deg2rad($angleEnd)));
        $largeArc = $angle > 180 ? 1 : 0;
        $pathData = sprintf('M 150 150 L %.3f %.3f A 120 120 0 %d 1 %.3f %.3f Z', $startX, $startY, $largeArc, $endX, $endY);
        $piePaths[] = ['full' => false, 'path' => $pathData, 'color' => $colorForSlice];
        $angleStart = $angleEnd;
    }
}
$pieSize = min(500, $chartHeight);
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
<section class="page-block object-card">
    <h2><?= esc($data['judul'] ?? $object['nama']) ?></h2>
    <?php if (!empty($data['legenda'])): ?><p class="muted"><?= esc($data['legenda']) ?></p><?php endif ?>
    <?php if ($validPairs === []): ?>
        <p class="muted" role="status">Data grafik belum tersedia.</p>
    <?php elseif ($kind === 'pie'): ?>
        <?php if ($total > 0 && ! $pieHasNegative): ?>
            <svg class="chart-pie" width="<?= $pieSize ?>" height="<?= $pieSize ?>" viewBox="0 0 300 300" role="img" aria-label="<?= esc('Diagram pie: ' . implode('; ', array_map(static fn ($label, $value) => $label . ' ' . $value, $labels, $values)), 'attr') ?>">
                <?php foreach ($piePaths as $slice): ?>
                    <?php if ($slice['full']): ?><circle cx="150" cy="150" r="120" fill="<?= esc($slice['color'], 'attr') ?>"/>
                    <?php else: ?><path d="<?= esc($slice['path'], 'attr') ?>" fill="<?= esc($slice['color'], 'attr') ?>"/><?php endif ?>
                <?php endforeach ?>
            </svg>
            <ul class="chart-legend"><?php foreach ($labels as $i => $label): ?><li><span class="chart-legend-swatch chart-swatch-<?= $i % count($pieColors) ?>" aria-hidden="true"></span><?= esc($label) ?>: <?= esc((string) $values[$i]) ?></li><?php endforeach ?></ul>
        <?php else: ?>
            <p class="muted" role="status"><?= $pieHasNegative ? 'Diagram pie tidak dapat menampilkan nilai negatif.' : 'Diagram pie belum dapat ditampilkan karena total nilai harus lebih dari nol.' ?></p>
            <ul class="chart-legend"><?php foreach ($labels as $i => $label): ?><li><?= esc($label) ?>: <?= esc((string) $values[$i]) ?></li><?php endforeach ?></ul>
        <?php endif ?>
    <?php elseif ($kind === 'line'): ?>
        <div class="chart-scroll"><svg class="chart-svg chart-line" width="100%" height="<?= $chartHeight ?>" viewBox="0 0 600 240" preserveAspectRatio="none" role="img" aria-label="<?= esc($data['judul'] ?? 'Grafik garis', 'attr') ?>">
            <line x1="20" y1="<?= esc((string) round($zeroY, 2), 'attr') ?>" x2="580" y2="<?= esc((string) round($zeroY, 2), 'attr') ?>" stroke="#cbd5d1" stroke-width="2"/>
            <polyline points="<?= esc(implode(' ', $points), 'attr') ?>" fill="none" stroke="<?= esc($color, 'attr') ?>" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
            <?php foreach ($points as $point): [$x,$y] = array_map('floatval', explode(',', $point)); ?><circle cx="<?= esc((string)$x, 'attr') ?>" cy="<?= esc((string)$y, 'attr') ?>" r="5" fill="<?= esc($color, 'attr') ?>"/><?php endforeach ?>
        </svg></div>
        <ul><?php foreach ($labels as $i => $label): ?><li><?= esc($label) ?>: <?= esc((string) $values[$i]) ?></li><?php endforeach ?></ul>
    <?php else: ?>
        <?php $rowCount = max(1, count($values)); $rowHeight = $chartHeight / $rowCount; $barHeight = max(3, min(20, $rowHeight * .55)); ?>
        <div class="chart-scroll"><svg class="chart-svg chart-bars" width="100%" height="<?= $chartHeight ?>" viewBox="0 0 600 <?= $chartHeight ?>" role="img" aria-label="<?= esc($data['judul'] ?? 'Grafik batang', 'attr') ?>">
            <line x1="400" y1="0" x2="400" y2="<?= $chartHeight ?>" stroke="#cbd5d1" stroke-width="2"/>
            <?php foreach ($values as $i => $barValue): $barWidth = abs((float) $barValue) / $absoluteMax * 180; $barLeft = $barValue < 0 ? 400 - $barWidth : 400; $barY = ($i * $rowHeight) + (($rowHeight - $barHeight) / 2); ?>
                <text x="8" y="<?= esc((string) ($barY + $barHeight), 'attr') ?>" font-size="11" fill="#34443c"><?= esc(mb_substr($labels[$i], 0, 26)) ?></text>
                <rect x="<?= esc((string) $barLeft, 'attr') ?>" y="<?= esc((string) $barY, 'attr') ?>" width="<?= esc((string) $barWidth, 'attr') ?>" height="<?= esc((string) $barHeight, 'attr') ?>" rx="4" fill="<?= esc($color, 'attr') ?>"/>
                <text x="592" y="<?= esc((string) ($barY + $barHeight), 'attr') ?>" text-anchor="end" font-size="11" fill="#34443c"><?= esc((string) $barValue) ?></text>
            <?php endforeach ?>
        </svg></div>
        <ul class="chart-category-list" aria-label="Kategori dan nilai grafik">
            <?php foreach ($labels as $i => $label): ?>
                <li><span><?= esc($label) ?></span>: <strong><?= esc((string) $values[$i]) ?></strong></li>
            <?php endforeach ?>
        </ul>
    <?php endif ?>
    <?php if (!empty($object['is_mockup'])): ?><span class="mockup-note">Data simulasi</span><?php endif ?>
</section>
