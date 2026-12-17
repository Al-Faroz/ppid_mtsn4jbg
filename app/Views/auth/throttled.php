<?= $this->extend('Auth/layout') ?>
<?= $this->section('title') ?>Akses sementara dibatasi<?= $this->endSection() ?>
<?= $this->section('main') ?>
<div class="container-xxl">
    <div class="authentication-wrapper authentication-basic container-p-y">
        <div class="authentication-inner">
            <div class="card">
                <div class="card-body text-center">
                    <div class="app-brand justify-content-center mb-4">
                        <a href="<?= url_to('login') ?>" class="app-brand-link gap-2">
                            <span class="app-brand-logo demo"><span class="ppid-brand-mark">P</span></span>
                            <span class="app-brand-text demo text-body fw-bold">PPID MTsN 4 Jombang</span>
                        </a>
                    </div>
                    <span class="badge bg-label-danger mb-3">Perlindungan akun</span>
                    <h4 class="mb-2">Login sementara dibatasi</h4>
                    <p class="mb-4">Terlalu banyak percobaan masuk yang gagal dari jaringan ini. Coba kembali setelah <?= esc((string) $retryMinutes) ?> menit.</p>
                    <a class="btn btn-primary d-grid w-100" href="<?= url_to('login') ?>">Kembali ke halaman masuk</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
