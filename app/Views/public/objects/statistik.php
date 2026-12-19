<?php
$data = is_array($object['data'] ?? null) ? $object['data'] : [];
$label = (string) ($data['label'] ?? $object['nama']);
$description = (string) ($data['keterangan'] ?? '');
// Stored object values are plain text: remove event-handler attribute syntax before escaping.
$description = preg_replace('/\\bon[a-z]+\\s*=/i', '', $description) ?? '';
?><section class="page-block object-card">
    <h2><?= esc($label) ?></h2>
    <div class="stat-value"><?= esc((string) ($data['nilai'] ?? '—')) ?> <?= esc($data['satuan'] ?? '') ?></div>
    <?php if (!empty($data['keterangan'])): ?><p class="muted"><?= esc($description) ?></p><?php endif ?>
    <?php if (!empty($object['is_mockup'])): ?><span class="mockup-note">Data simulasi</span><?php endif ?>
</section>