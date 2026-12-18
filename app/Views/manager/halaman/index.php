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
                    <td><?= $row['deleted_at'] ? 'Terhapus' : esc(ucfirst($row['status'])) ?></td>
                    <td><?= $row['is_mockup'] ? 'Ya' : 'Tidak' ?></td>
                    <td class="text-nowrap">
                    <?php if ($row['deleted_at']): ?>
                        <form method="post" action="<?= site_url('manager/halaman/' . $row['id'] . '/restore') ?>" class="d-inline-flex align-items-center gap-1"><?= csrf_field() ?><label class="visually-hidden" for="restore-status-<?= (int) $row['id'] ?>">Status setelah dipulihkan</label><select id="restore-status-<?= (int) $row['id'] ?>" class="form-select form-select-sm" name="status" aria-label="Status setelah dipulihkan"><option value="draft" selected>Draft</option><option value="publish">Publish</option></select><button class="btn btn-sm btn-outline-success">Pulihkan</button></form>
                    <?php elseif ($row['rezim'] !== 'landing'): ?>
                        <a class="btn btn-sm btn-outline-primary" href="<?= site_url('manager/halaman/' . $row['id'] . '/editor') ?>">Edit isi</a>
                        <a class="btn btn-sm btn-outline-secondary" href="<?= site_url('manager/halaman/' . $row['id'] . '/edit') ?>">Pengaturan</a>
                        <form method="post" action="<?= site_url('manager/halaman/' . $row['id'] . '/delete') ?>" class="d-inline" onsubmit="return confirm('Pindahkan Halaman ini ke daftar terhapus?')"><?= csrf_field() ?><button class="btn btn-sm btn-outline-danger">Hapus</button></form>
                    <?php else: ?>
                        <span class="text-muted small">Diatur melalui Beranda</span>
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
