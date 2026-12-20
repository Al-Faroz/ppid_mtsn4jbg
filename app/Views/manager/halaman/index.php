<?= $this->extend('manager/layout') ?>
<?= $this->section('title') ?>Halaman<?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Halaman</h4>
        <p class="text-muted mb-0">Kelola Halaman lalu susun isinya dengan Teks, Gambar, Tombol, atau Objek khusus.</p>
    </div>
    <a class="btn btn-primary" href="<?= site_url('manager/halaman/new') ?>">Tambah Halaman</a>
</div>
<?php if (session('message')): ?><div class="alert alert-success"><?= esc(session('message')) ?></div><?php endif ?>
<?php if (session('error')): ?><div class="alert alert-danger"><?= esc(session('error')) ?></div><?php endif ?>
<?php if (!$showDeleted): ?>
<form method="get" action="<?= site_url('manager/halaman') ?>" class="card card-body mb-3">
    <div class="row g-2 align-items-end">
        <div class="col-md-7"><label class="form-label" for="page-search">Cari halaman</label><input id="page-search" class="form-control" type="search" name="q" value="<?= esc($query ?? '') ?>" placeholder="Judul atau slug halaman"></div>
        <div class="col-md-3"><label class="form-label" for="page-status">Status</label><select id="page-status" class="form-select" name="status"><option value="">Semua status</option><option value="draft" <?= ($selectedStatus ?? '') === 'draft' ? 'selected' : '' ?>>Draft</option><option value="publish" <?= ($selectedStatus ?? '') === 'publish' ? 'selected' : '' ?>>Terbit</option></select></div>
        <div class="col-md-2 d-flex gap-2"><button class="btn btn-outline-primary flex-grow-1">Filter</button><a class="btn btn-outline-secondary" href="<?= site_url('manager/halaman') ?>">Reset</a></div>
    </div>
</form>
<?php endif ?>
<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <strong><?= $showDeleted ? 'Halaman terhapus' : 'Daftar Halaman aktif' ?></strong>
        <a class="btn btn-sm btn-outline-secondary" href="<?= site_url('manager/halaman' . ($showDeleted ? '' : '?terhapus=1')) ?>"><?= $showDeleted ? 'Lihat Halaman aktif' : 'Tampilkan yang terhapus' ?></a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Judul</th><th>Slug</th><th>Status</th><th>Mockup</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php foreach ($rows as $row): ?>
                <tr>
                    <td><strong><?= esc($row['judul']) ?></strong><?php if ($row['rezim'] === 'landing'): ?><span class="badge bg-label-info ms-1">Landing</span><?php endif ?></td>
                    <td><code>/<?= esc($row['slug']) ?></code></td>
                    <td><?php if ($row['deleted_at']): ?>Terhapus<?php elseif ($row['status'] === 'publish'): ?><span class="badge bg-label-success">Terbit</span><?php else: ?><span class="badge bg-label-warning">Draft</span><?php endif ?></td>
                    <td><?= $row['is_mockup'] ? 'Ya' : 'Tidak' ?></td>
                    <td class="text-nowrap">
                    <?php if ($row['deleted_at']): ?>
                        <form method="post" action="<?= site_url('manager/halaman/' . $row['id'] . '/restore') ?>" class="d-inline"><?= csrf_field() ?><button class="btn btn-sm btn-outline-success">Pulihkan sebagai Draft</button></form>
                    <?php else: ?>
                        <a class="btn btn-sm btn-outline-primary" href="<?= site_url('manager/halaman/' . $row['id'] . '/editor') ?>">Edit isi</a>
                        <a class="btn btn-sm btn-outline-secondary" href="<?= site_url('manager/halaman/' . $row['id'] . '/edit') ?>">Pengaturan</a>
                        <?php if ($row['rezim'] !== 'landing'): ?>
                        <form method="post" action="<?= site_url('manager/halaman/' . $row['id'] . '/delete') ?>" class="d-inline" onsubmit="return confirm('Pindahkan Halaman ini ke daftar terhapus?')"><?= csrf_field() ?><button class="btn btn-sm btn-outline-danger">Hapus</button></form>
                        <?php endif ?>
                    <?php endif ?>
                    </td>
                </tr>
            <?php endforeach ?>
            <?php if (! $rows): ?><tr><td colspan="6" class="text-center text-muted py-4">Belum ada Halaman pada daftar ini.</td></tr><?php endif ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
