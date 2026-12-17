<?= $this->extend('manager/layout') ?>
<?= $this->section('title') ?>Dashboard<?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="row">
    <div class="col-12 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
            <div>
                <h4 class="fw-bold mb-1">Dashboard</h4>
                <p class="text-muted mb-0">Pantau data dan kesiapan layanan informasi publik madrasah.</p>
            </div>
            <span class="badge bg-label-success"><span class="ppid-status-dot me-1"></span>Lokal · Development</span>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-sm-6 col-xl-3 mb-4">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-start justify-content-between">
                    <span class="badge bg-label-primary rounded p-2">▤</span>
                    <span class="text-muted small">Data CMS</span>
                </div>
                <h3 class="card-title mb-1 mt-3"><?= number_format($summary['pages'], 0, ',', '.') ?></h3>
                <span class="fw-medium">Halaman</span>
                <p class="text-muted small mb-0 mt-2">Halaman aktif dan tersimpan</p>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3 mb-4">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-start justify-content-between">
                    <span class="badge bg-label-info rounded p-2">▧</span>
                    <span class="text-muted small">Data CMS</span>
                </div>
                <h3 class="card-title mb-1 mt-3"><?= number_format($summary['items'], 0, ',', '.') ?></h3>
                <span class="fw-medium">Item Konten</span>
                <p class="text-muted small mb-0 mt-2">Item dalam seluruh kontainer</p>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3 mb-4">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-start justify-content-between">
                    <span class="badge bg-label-warning rounded p-2">◷</span>
                    <span class="text-muted small">Status konten</span>
                </div>
                <h3 class="card-title mb-1 mt-3"><?= number_format($summary['drafts'], 0, ',', '.') ?></h3>
                <span class="fw-medium">Draft</span>
                <p class="text-muted small mb-0 mt-2">Halaman dan item berstatus draft</p>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3 mb-4">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-start justify-content-between">
                    <span class="badge bg-label-danger rounded p-2">✓</span>
                    <span class="text-muted small">Verifikasi</span>
                </div>
                <h3 class="card-title mb-1 mt-3"><?= number_format($summary['unverified'], 0, ',', '.') ?></h3>
                <span class="fw-medium">Belum Diverifikasi</span>
                <p class="text-muted small mb-0 mt-2">Data contoh bertanda mockup</p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12 col-xl-7 mb-4">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <div><h5 class="mb-1">Status sinkronisasi</h5><small class="text-muted">Integrasi layanan eksternal</small></div>
                <span class="badge bg-label-primary">Integrasi</span>
            </div>
            <div class="card-body">
                <div class="d-flex flex-wrap justify-content-between align-items-center py-3 border-bottom">
                    <div><h6 class="mb-1">WordPress</h6><small class="text-muted">Sinkronisasi berita portal</small></div>
                    <?= $this->include('manager/partials/sync_status', ['sync' => $wpSync]) ?>
                </div>
                <div class="d-flex flex-wrap justify-content-between align-items-center py-3">
                    <div><h6 class="mb-1">SAPA</h6><small class="text-muted">Snapshot statistik madrasah</small></div>
                    <?= $this->include('manager/partials/sync_status', ['sync' => $sapaSync]) ?>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-xl-5 mb-4">
        <div class="card h-100">
            <div class="card-body">
                <span class="badge bg-label-success mb-3">Tahap pengembangan</span>
                <h5 class="card-title">Fondasi administrasi siap</h5>
                <p class="text-muted">Autentikasi, pembatasan akses, dan sesi administrasi aktif. Modul pengelolaan berikutnya akan dibuka bertahap sesuai Master Dokumen.</p>
                <div class="progress mb-2" style="height:8px"><div class="progress-bar" role="progressbar" style="width:16.67%" aria-valuenow="16.67" aria-valuemin="0" aria-valuemax="100"></div></div>
                <small class="text-muted">Tahap 2 dari 12 · Pengembangan lokal</small>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
