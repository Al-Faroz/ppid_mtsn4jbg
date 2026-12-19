<?php
$data = $object['data']; $labels = $data['label'] ?? []; $values = $data['nilai'] ?? [];
$max = max(1, ...array_map(static fn ($v) => max(0, (float) $v), $values));
?>
<section class="page-block object-card">
    <h2><?= esc($data['judul'] ?? $object['nama']) ?></h2>
    <?php if (!empty($data['legenda'])): ?><p class="muted"><?= esc($data['legenda']) ?></p><?php endif ?>
    <?php if (($data['jenis'] ?? '') === 'pie'): ?>
        <div class="chart-list"><?php foreach ($labels as $i => $label): ?><div class="chart-row"><span><?= esc($label) ?></span><div class="chart-track"><div class="chart-bar" style="width:<?= $max > 0 ? max(0,min(100,((float)($values[$i] ?? 0)/$max)*100)) : 0 ?>%"></div></div><strong><?= esc((string)($values[$i] ?? 0)) ?></strong></div><?php endforeach ?></div>
        <p class="muted">Distribusi ditampilkan sebagai ringkasan nilai.</p>
    <?php else: ?>
        <div class="chart-list"><?php foreach ($labels as $i => $label): ?><div class="chart-row"><span><?= esc($label) ?></span><div class="chart-track"><div class="chart-bar" style="width:<?= $max > 0 ? max(0,min(100,((float)($values[$i] ?? 0)/$max)*100)) : 0 ?>%"></div></div><strong><?= esc((string)($values[$i] ?? 0)) ?></strong></div><?php endforeach ?></div>
    <?php endif ?>
    <?php if (!empty($object['is_mockup'])): ?><span class="mockup-note">Data simulasi</span><?php endif ?>
</section>