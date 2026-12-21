<?= $this->extend('manager/layout') ?>
<?= $this->section('title') ?>Objek<?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Objek</h4>
        <p class="text-muted mb-0">Kelola komponen yang dapat dipakai ulang pada Halaman.</p>
    </div>
    <?php if (! $showDeleted): ?><a class="btn btn-primary" href="<?= site_url('manager/objek/new' . ($selectedType !== '' ? '?jenis=' . rawurlencode($selectedType) : '')) ?>">Tambah Objek</a><?php endif ?>
</div>
<?php if (! $showDeleted): ?><ul class="nav nav-tabs mb-3 flex-wrap">
    <li class="nav-item"><a class="nav-link <?= $selectedType === '' ? 'active' : '' ?>" href="<?= site_url('manager/objek') ?>">Semua</a></li>
    <?php foreach ($types as $type): $typeLabel = ['tombol_cta'=>'Button CTA','datatable'=>'Datatable','grafik'=>'Grafik','statistik'=>'Statistik','kalender'=>'Kalender','album_foto_drive'=>'Album Foto Drive','embed_internal'=>'Embed Internal','embed_html'=>'Embed HTML'][$type['kode']] ?? $type['nama']; ?><li class="nav-item"><a class="nav-link <?= $selectedType === $type['kode'] ? 'active' : '' ?>" href="<?= site_url('manager/objek?jenis=' . rawurlencode($type['kode'])) ?>"><?= esc($typeLabel) ?></a></li><?php endforeach ?>
</ul><?php endif ?>
<?php if (session('message')): ?><div class="alert alert-success"><?= esc(session('message')) ?></div><?php endif ?>
<?php if (session('error')): ?><div class="alert alert-danger"><?= esc(session('error')) ?></div><?php endif ?>
<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <strong><?= $showDeleted ? 'Objek terhapus' : 'Daftar Objek' ?></strong>
        <div class="d-flex gap-2"><form method="get" action="<?= site_url('manager/objek') ?>"><input type="hidden" name="jenis" value="<?= esc($selectedType) ?>"><input class="form-control form-control-sm" name="q" value="<?= esc($search) ?>" placeholder="Cari Objek"></form><a class="btn btn-sm btn-outline-secondary" href="<?= site_url('manager/objek' . ($showDeleted ? '' : '?terhapus=1')) ?>"><?= $showDeleted ? 'Lihat Objek aktif' : 'Tampilkan yang terhapus' ?></a></div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Nama</th><th>Jenis Objek</th><th>Halaman pemakai</th><th>Status</th><th>Mockup</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php foreach ($rows as $row): ?>
                <tr>
                    <td><strong><?= esc($row['nama']) ?></strong></td>
                    <td>
                        <?= esc($row['jenis_objek_nama']) ?> <small class="text-muted">(<?= esc($row['jenis_objek_kode']) ?>)</small>
                        <?php if ($row['jenis_objek_kode'] === 'datatable'): ?>
                            <?php $datatableConfig = json_decode((string) ($row['konfigurasi'] ?? '{}'), true) ?: []; ?>
                            <?php $datasetSource = trim((string) ($datatableConfig['dataset_sumber'] ?? '')); ?>
                            <br><small class="text-muted">
                                <?= $datasetSource === 'wordpress.berita' ? 'Sumber: WordPress · snapshot baca-saja' : 'Sumber: Data lokal' ?>
                                · <?= ($datatableConfig['tampilan'] ?? 'tabel') === 'kartu' ? 'Tampilan kartu' : 'Tampilan tabel' ?>
                            </small>
                            <?php if (!empty($datatableConfig['kolom']) && is_array($datatableConfig['kolom'])): ?>
                                <?php $columnLabels = array_values(array_filter(array_map(static fn ($column) => is_array($column) ? trim((string) ($column['label'] ?? '')) : '', $datatableConfig['kolom']))); ?>
                                <?php if ($columnLabels !== []): ?><br><small class="text-muted">Kolom: <?= esc(implode(' · ', $columnLabels)) ?></small><?php endif ?>
                            <?php endif ?>
                        <?php endif ?>
                    </td>
                    <td><?= (int) $row['jumlah_halaman'] ?> Halaman<?php if ((int) ($row['jumlah_item'] ?? 0) > 0): ?><br><small class="text-muted"><?= (int) $row['jumlah_item'] ?> item konten</small><?php endif ?></td>
                    <td><?php if ($row['deleted_at']): ?>Terhapus<?php elseif ((int) $row['jenis_objek_aktif'] !== 1): ?>Nonaktif <small class="text-muted">(Jenis Objek dinonaktifkan)</small><?php else: ?><?= (int) $row['aktif'] === 1 ? 'Aktif' : 'Nonaktif' ?><?php endif ?></td>
                    <td><?= $row['is_mockup'] ? 'Ya' : 'Tidak' ?></td>
                    <td class="text-nowrap">
                    <?php if ($row['deleted_at']): ?>
                        <form method="post" action="<?= site_url('manager/objek/' . $row['id'] . '/restore') ?>" class="d-inline-flex align-items-center gap-1"><?= csrf_field() ?><label class="visually-hidden" for="restore-aktif-<?= (int) $row['id'] ?>">Status setelah dipulihkan</label><select id="restore-aktif-<?= (int) $row['id'] ?>" class="form-select form-select-sm" name="aktif"><option value="0" selected>Nonaktif</option><option value="1">Aktif</option></select><button class="btn btn-sm btn-outline-success">Pulihkan</button></form>
                    <?php else: ?>
                        <?php if (in_array($row['jenis_objek_kode'], ['datatable', 'kalender'], true) && (int) $row['aktif'] === 1 && (int) $row['jenis_objek_aktif'] === 1): ?>
                            <a class="btn btn-sm btn-outline-success" href="<?= site_url('manager/item-konten/' . (int) $row['id']) ?>"><?= $row['jenis_objek_kode'] === 'kalender' ? 'Kelola Agenda' : (($datatableConfig['dataset_sumber'] ?? '') === 'wordpress.berita' ? 'Status Sumber' : 'Kelola Data') ?></a>
                        <?php endif ?>
                        <a class="btn btn-sm btn-outline-primary" href="<?= site_url('manager/objek/' . $row['id'] . '/edit') ?>">Ubah</a>
                        <form method="post" action="<?= site_url('manager/objek/' . $row['id'] . '/delete') ?>" class="d-inline" onsubmit="return confirm('Pindahkan Objek ini ke daftar terhapus?')"><?= csrf_field() ?><button class="btn btn-sm btn-outline-danger">Hapus</button></form>
                    <?php endif ?>
                    </td>
                </tr>
            <?php endforeach ?>
            <?php if (! $rows): ?><tr><td colspan="6" class="text-center text-muted py-4">Belum ada Objek pada daftar ini.</td></tr><?php endif ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
