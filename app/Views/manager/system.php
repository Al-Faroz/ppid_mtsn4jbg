<?= $this->extend('manager/layout') ?>
<?= $this->section('title') ?>Area Super Admin<?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="row">
    <div class="col-12 mb-4">
        <span class="badge bg-label-warning mb-2">Akses terbatas</span>
        <h4 class="fw-bold mb-1">Area Super Admin</h4>
        <p class="text-muted mb-0">Halaman ini hanya dapat dibuka oleh akun dalam grup Super Admin.</p>
    </div>
    <div class="col-12">
        <div class="card">
            <div class="card-header"><h5 class="mb-0">Kontrol administrasi sistem</h5></div>
            <div class="card-body">
                <p class="text-muted">Ruang ini disiapkan untuk pengelolaan pengguna, pengaturan sistem, dan audit log pada tahap berikutnya. Operator tidak memiliki akses ke route ini.</p>
                <a class="btn btn-outline-primary" href="<?= url_to('manager') ?>">Kembali ke Dashboard</a>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
