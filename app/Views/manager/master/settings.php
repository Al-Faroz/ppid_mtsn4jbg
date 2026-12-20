<?= $this->extend('manager/layout') ?>
<?= $this->section('title') ?>Pengaturan <?= esc($group) ?><?= $this->endSection() ?>
<?= $this->section('content') ?>
<?php $canEdit = (bool) ($canEdit ?? false); $locked = $canEdit ? '' : 'disabled'; ?>
<h4 class="fw-bold mb-4">Pengaturan <?= esc(strtoupper($group)) ?></h4>
<?php if (session('message')): ?><div class="alert alert-success"><?= esc(session('message')) ?></div><?php endif ?>
<?php if (session('error')): ?><div class="alert alert-danger"><?= esc(session('error')) ?></div><?php endif ?>

<?php if (in_array($group, ['wp', 'sapa'], true)): ?>
<?php $latestSync = $syncStatus['latest'] ?? null; $lastSuccess = $syncStatus['success'] ?? null; ?>
<div class="card mb-3"><div class="card-body d-flex flex-wrap align-items-center justify-content-between gap-3">
    <div><h6 class="mb-2">Status sinkronisasi terakhir</h6>
        <div class="small text-muted">Berhasil terakhir: <?= esc($lastSuccess['created_at'] ?? 'Belum pernah') ?></div>
        <?php if ($latestSync): ?><div class="small mt-1">Percobaan terbaru: <?= esc($latestSync['created_at'] ?? '-') ?> · <span class="<?= ($latestSync['status'] ?? '') === 'sukses' ? 'text-success' : 'text-danger' ?> fw-semibold"><?= esc(strtoupper((string) $latestSync['status'])) ?></span></div>
            <?php if (($latestSync['status'] ?? '') === 'gagal' && !empty($latestSync['pesan'])): ?><div class="small text-danger mt-1"><?= esc($latestSync['pesan']) ?></div><?php endif ?>
        <?php else: ?><div class="small mt-1">Belum ada riwayat sinkronisasi.</div><?php endif ?>
    </div>
    <div class="small text-muted">Data publik hanya dibaca dari snapshot lokal.</div>
</div></div>
<div class="card mb-4"><div class="card-body d-flex flex-wrap align-items-center justify-content-between gap-3">
    <div><h5 class="mb-1">Sinkronisasi <?= $group === 'wp' ? 'WordPress Matsafour' : 'SAPA' ?></h5>
    <p class="text-muted mb-0">Ambil data terbaru dan perbarui snapshot lokal yang dibaca Landing Page.</p></div>
    <form method="post" action="<?= site_url('manager/master/sync/' . $group) ?>"><?= csrf_field() ?><button class="btn btn-primary" type="submit">Sinkronkan Sekarang</button></form>
</div></div>
<?php endif ?>

<form method="post" class="card">
<div class="card-body row g-3">
<?= csrf_field() ?>
<?php foreach ($keys as $key): ?>
<div class="col-md-6">
<label class="form-label" for="<?= esc($key) ?>"><?= esc(ucwords(str_replace('_', ' ', $key))) ?></label>
<?php if (in_array($key, ['drive_album_sources', 'embed_internal_sources'], true)): ?>
<textarea class="form-control font-monospace" id="<?= esc($key) ?>" name="<?= esc($key) ?>" rows="6" <?= $locked ?>><?= esc((string) $values[$key]) ?></textarea>
<div class="form-text"><?php if ($key === 'drive_album_sources'): ?>Satu folder per baris: kode|nama|folder_id. Super Admin dan Operator dapat mengelola sumber. Folder harus dibagikan kepada siapa saja yang memiliki link dengan izin Viewer (anyone: reader); foto publik tersedia setelah sinkronisasi.<?php else: ?>Satu sumber per baris: kode|nama|https://subdomain.example|/path-awalan. Hanya origin HTTPS dan path yang diizinkan.<?php endif ?></div>
<?php elseif ($key === 'sapa_url_sumber'): ?>
<input class="form-control" type="url" id="<?= esc($key) ?>" name="<?= esc($key) ?>" value="<?= esc((string) $values[$key]) ?>" placeholder="Kosongkan untuk memakai endpoint SAPA bawaan" <?= $locked ?>>
<div class="form-text">Endpoint HTTPS Google Apps Script. Hanya data publik SAPA yang disinkronkan.</div>
<?php elseif (str_contains($key, 'teks') || str_contains($key, 'deskripsi') || $key === 'alamat'): ?>
<textarea class="form-control" id="<?= esc($key) ?>" name="<?= esc($key) ?>" rows="3" <?= $locked ?>><?= esc((string) $values[$key]) ?></textarea>
<?php elseif (str_starts_with($key, 'tampil_') || str_ends_with($key, '_aktif') || in_array($key, ['cari_aktif', 'cari_cakupan_wp'], true)): ?>
<select class="form-select" id="<?= esc($key) ?>" name="<?= esc($key) ?>" <?= $locked ?>><option value="1" <?= $values[$key] ? 'selected' : '' ?>>Ya</option><option value="0" <?= ! $values[$key] ? 'selected' : '' ?>>Tidak</option></select>
<?php if ($key === 'sapa_jadwal_aktif'): ?><div class="form-text">Jika diaktifkan, perintah CLI sapa:sync dapat dijadwalkan di server atau Windows Task Scheduler.</div><?php endif ?>
<?php elseif (in_array($key, ['wp_ttl', 'wp_timeout', 'wp_jumlah_beranda', 'sapa_timeout', 'sapa_ttl'], true)): ?>
<input class="form-control" type="number" id="<?= esc($key) ?>" name="<?= esc($key) ?>" value="<?= esc((string) $values[$key]) ?>" min="<?= in_array($key, ['wp_ttl', 'sapa_ttl'], true) ? 0 : 1 ?>" max="<?= in_array($key, ['wp_ttl', 'sapa_ttl'], true) ? 86400 : ($key === 'wp_jumlah_beranda' ? 24 : 60) ?>" required <?= $locked ?>>
<?php elseif ($key === 'wp_base_url'): ?>
<input class="form-control" type="url" id="<?= esc($key) ?>" name="<?= esc($key) ?>" value="<?= esc((string) $values[$key]) ?>" placeholder="Kosongkan untuk https://matsafour.mtsn4jombang.sch.id" <?= $locked ?>>
<div class="form-text">Artikel publik Matsafour. Jumlah posting di Landing Page mengikuti pengaturan di atas; seluruh kategori disertakan.</div>
<?php else: ?>
<input class="form-control" id="<?= esc($key) ?>" name="<?= esc($key) ?>" value="<?= esc((string) $values[$key]) ?>" <?= str_contains($key, 'url') ? 'type="url"' : 'type="text"' ?> <?= $locked ?>>
<?php endif ?>
</div>
<?php endforeach ?>
<?php if ($canEdit): ?><div class="col-12"><button class="btn btn-primary" type="submit">Simpan Pengaturan</button></div>
<?php else: ?><div class="col-12"><p class="text-muted mb-0">Pengaturan sumber hanya dapat diubah Super Admin. Operator dapat menjalankan sinkronisasi menggunakan tombol di atas.</p></div><?php endif ?>
</div>
</form>
<?= $this->endSection() ?>