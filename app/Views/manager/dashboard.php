<?= $this->extend('manager/layout') ?>
<?= $this->section('title') ?>Dashboard<?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Dashboard</h4>
        <p class="text-muted mb-0">Ringkasan pekerjaan pengelolaan konten dan kesiapan layanan informasi publik.</p>
    </div>
    <span class="badge bg-label-success">Area Administrasi CMS</span>
</div>

<div class="row g-3 mb-4">
    <?php foreach ([
        ['label' => 'Halaman', 'value' => $summary['pages'], 'detail' => number_format($summary['publishedPages'], 0, ',', '.') . ' terbit · ' . number_format($summary['draftPages'], 0, ',', '.') . ' draft', 'url' => 'manager/halaman', 'tone' => 'primary', 'icon' => '▤'],
        ['label' => 'Library Objek', 'value' => $summary['objects'], 'detail' => 'Instance objek aktif', 'url' => 'manager/objek', 'tone' => 'info', 'icon' => '▣'],
        ['label' => 'Media Library', 'value' => $summary['media'], 'detail' => 'Aset media tersimpan', 'url' => 'manager/media', 'tone' => 'success', 'icon' => '▧'],
        ['label' => 'Item Konten', 'value' => $summary['items'], 'detail' => number_format($summary['draftItems'], 0, ',', '.') . ' item draft', 'url' => 'manager/item-konten', 'tone' => 'warning', 'icon' => '▦'],
    ] as $card): ?>
    <div class="col-sm-6 col-xl-3">
        <a class="text-reset text-decoration-none" href="<?= site_url($card['url']) ?>">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="badge bg-label-<?= esc($card['tone']) ?> rounded p-2"><?= esc($card['icon']) ?></span>
                        <span class="text-muted small">Kelola</span>
                    </div>
                    <h3 class="card-title mt-3 mb-1"><?= number_format($card['value'], 0, ',', '.') ?></h3>
                    <div class="fw-semibold"><?= esc($card['label']) ?></div>
                    <p class="text-muted small mb-0 mt-2"><?= esc($card['detail']) ?></p>
                </div>
            </div>
        </a>
    </div>
    <?php endforeach ?>
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-xl-7">
        <div class="card h-100">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div><h5 class="mb-1">Pintasan pekerjaan</h5><small class="text-muted">Akses langsung ke modul CMS utama</small></div>
                <span class="badge bg-label-primary">CMS</span>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-sm-6"><a class="btn btn-outline-primary w-100 text-start" href="<?= site_url('manager/halaman/new') ?>">＋ Buat halaman baru</a></div>
                    <div class="col-sm-6"><a class="btn btn-outline-primary w-100 text-start" href="<?= site_url('manager/halaman') ?>">▤ Kelola halaman</a></div>
                    <div class="col-sm-6"><a class="btn btn-outline-primary w-100 text-start" href="<?= site_url('manager/objek/new') ?>">＋ Buat objek baru</a></div>
                    <div class="col-sm-6"><a class="btn btn-outline-primary w-100 text-start" href="<?= site_url('manager/objek') ?>">▣ Buka Library Objek</a></div>
                    <div class="col-sm-6"><a class="btn btn-outline-primary w-100 text-start" href="<?= site_url('manager/media') ?>">▧ Kelola Media Library</a></div>
                    <?php if (auth()->user()?->inGroup('superadmin')): ?>
                    <div class="col-sm-6"><a class="btn btn-outline-primary w-100 text-start" href="<?= site_url('manager/master/menu') ?>">☷ Kelola navigasi</a></div>
                    <?php endif ?>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-xl-5">
        <div class="card h-100">
            <div class="card-header"><h5 class="mb-1">Struktur website</h5><small class="text-muted">Navigasi yang dikelola melalui CMS</small></div>
            <div class="card-body">
                <div class="d-flex justify-content-between py-2 border-bottom"><span>Menu utama aktif</span><strong><?= number_format($summary['menus'], 0, ',', '.') ?></strong></div>
                <div class="d-flex justify-content-between py-2 border-bottom"><span>Sub-menu aktif</span><strong><?= number_format($summary['submenus'], 0, ',', '.') ?></strong></div>
                <div class="d-flex justify-content-between py-2"><span>Data contoh / mockup</span><strong><?= number_format($summary['unverified'], 0, ',', '.') ?></strong></div>
                <p class="text-muted small mb-0 mt-3">Data mockup perlu diganti dengan informasi resmi sebelum halaman diterbitkan.</p>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-12 col-xl-5">
        <div class="card h-100">
            <div class="card-header"><h5 class="mb-1">Status sinkronisasi</h5><small class="text-muted">Snapshot integrasi eksternal</small></div>
            <div class="card-body">
                <div class="d-flex flex-wrap justify-content-between align-items-center py-3 border-bottom">
                    <div><h6 class="mb-1">WordPress</h6><small class="text-muted">Dataset berita portal</small></div>
                    <?= view('manager/partials/sync_status', ['sync' => $wpSync]) ?>
                </div>
                <div class="d-flex flex-wrap justify-content-between align-items-center py-3">
                    <div><h6 class="mb-1">SAPA</h6><small class="text-muted">Dataset metrik agregat</small></div>
                    <?= view('manager/partials/sync_status', ['sync' => $sapaSync]) ?>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-xl-7">
        <div class="card h-100">
            <div class="card-header"><h5 class="mb-1">Aktivitas terbaru</h5><small class="text-muted">Delapan perubahan terakhir di CMS</small></div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead><tr><th>Waktu</th><th>Pengguna</th><th>Aktivitas</th></tr></thead>
                    <tbody>
                    <?php foreach ($recentActivity as $activity): ?>
                        <tr>
                            <td class="text-nowrap small"><?= esc($activity['created_at']) ?></td>
                            <td><?= esc($activity['username']) ?></td>
                            <td><span class="fw-medium"><?= esc($activity['aksi']) ?></span><div class="small text-muted"><?= esc($activity['ringkasan']) ?></div></td>
                        </tr>
                    <?php endforeach ?>
                    <?php if (!$recentActivity): ?><tr><td colspan="3" class="text-center text-muted py-4">Belum ada aktivitas tercatat.</td></tr><?php endif ?>
                    </tbody>
                </table>
            </div>
            <?php if (auth()->user()?->inGroup('superadmin')): ?>
            <div class="card-footer text-end"><a href="<?= site_url('manager/master/activity') ?>">Lihat seluruh Activity Log</a></div>
            <?php endif ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
