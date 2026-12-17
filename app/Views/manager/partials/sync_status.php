<?php if ($sync === null) : ?>
    <span class="badge bg-label-secondary">Belum pernah</span>
<?php else : ?>
    <span class="text-end">
        <span class="badge <?= ($sync['status'] ?? '') === 'sukses' ? 'bg-label-success' : 'bg-label-danger' ?>"><?= esc(ucfirst((string) ($sync['status'] ?? 'Tidak diketahui'))) ?></span>
        <small class="d-block text-muted mt-1"><?= esc((string) ($sync['created_at'] ?? '')) ?></small>
    </span>
<?php endif ?>
