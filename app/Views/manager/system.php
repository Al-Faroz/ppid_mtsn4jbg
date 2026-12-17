<?= $this->extend('manager/layout') ?>
<?= $this->section('title') ?>Area Super Admin<?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="page-heading">
    <div>
        <p class="eyebrow">AKSES TERBATAS</p>
        <h1>Area Super Admin</h1>
        <p class="page-description">Halaman ini hanya dapat dibuka oleh akun dalam grup Super Admin.</p>
    </div>
    <span class="environment-pill">Super Admin</span>
</div>
<section class="panel-card">
    <h2>Kontrol administrasi sistem</h2>
    <p class="page-description">Ruang ini disiapkan untuk pengelolaan pengguna, pengaturan sistem, dan audit log pada tahap berikutnya. Operator tidak memiliki akses ke route ini.</p>
    <a class="button button-quiet" href="<?= url_to('manager') ?>">Kembali ke Dashboard</a>
</section>
<?= $this->endSection() ?>
