<?php
$data = is_array($object['data'] ?? null) ? $object['data'] : [];
$label = (string) ($data['label'] ?? $object['nama']);
$description = (string) ($data['keterangan'] ?? '');
// Stored object values are plain text: remove event-handler attribute syntax before escaping.
$description = preg_replace('/\\bon[a-z]+\\s*=/i', '', $description) ?? '';
$palette = ['forest' => '#145b49', 'emerald' => '#16845d', 'teal' => '#168c91', 'mint' => '#69a98d', 'gold' => '#c18b2b', 'white' => '#64748b'];
$statColor = $palette[$object['config']['warna'] ?? 'emerald'] ?? $palette['emerald'];
?><section class="page-block object-card">
    <h2><?= esc($label) ?></h2>
    <div class="stat-value" style="color:<?= esc($statColor, 'attr') ?>"><?= esc((string) ($data['nilai'] ?? '—')) ?> <?= esc($data['satuan'] ?? '') ?></div>
    <?php if (!empty($data['keterangan'])): ?><p class="muted"><?= esc($description) ?></p><?php endif ?>
    <?php if (!empty($object['dataset_meta'])): ?><p class="muted small">Sumber: SAPA<?php if (!empty($object['dataset_meta']['last_success'])): ?> · Snapshot: <?= esc($object['dataset_meta']['last_success']) ?><?php endif ?><?php if (!empty($object['dataset_meta']['stale'])): ?> · Data mungkin kedaluwarsa<?php endif ?></p><?php endif ?>
    <?php if (!empty($object['is_mockup'])): ?><span class="mockup-note">Data simulasi</span><?php endif ?>
</section>