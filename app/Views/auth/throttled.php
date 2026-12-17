<?= $this->extend('Auth/layout') ?>
<?= $this->section('title') ?>Akses sementara dibatasi<?= $this->endSection() ?>
<?= $this->section('main') ?>
<main class="auth-shell"><section class="auth-card" role="alert">
<div class="auth-brand"><span class="brand-mark" aria-hidden="true">P</span><div><strong>PPID</strong><span>MTsN 4 Jombang</span></div></div>
<p class="eyebrow">PERLINDUNGAN AKUN</p><h1>Login sementara dibatasi</h1>
<p class="auth-intro">Terlalu banyak percobaan masuk yang gagal dari jaringan ini. Coba kembali setelah <?= esc((string) $retryMinutes) ?> menit.</p>
<a class="button button-primary button-full" href="<?= url_to('login') ?>">Kembali ke halaman masuk</a>
</section><footer class="auth-footer">PPID MTsN 4 Jombang</footer></main>
<?= $this->endSection() ?>
