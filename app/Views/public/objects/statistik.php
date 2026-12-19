<?php $data = $object['data']; ?><section class="page-block object-card">
    <h2><?= esc($data['label'] ?? $object['nama']) ?></h2>
    <div class="stat-value"><?= esc((string) ($data['nilai'] ?? '—')) ?> <?= esc($data['satuan'] ?? '') ?></div>
    <?php if (!empty($data['keterangan'])): ?><p class="muted"><?= esc($data['keterangan']) ?></p><?php endif ?>
    <?php if (!empty($object['is_mockup'])): ?><span class="mockup-note">Data simulasi</span><?php endif ?>
</section>