<?= $this->extend('Auth/layout') ?>
<?= $this->section('title') ?>Masuk<?= $this->endSection() ?>
<?= $this->section('main') ?>
<div class="container-xxl">
    <div class="authentication-wrapper authentication-basic container-p-y">
        <div class="authentication-inner">
            <div class="card">
                <div class="card-body">
                    <div class="app-brand justify-content-center mb-4">
                        <a href="<?= url_to('login') ?>" class="app-brand-link gap-2">
                            <span class="app-brand-logo demo"><span class="ppid-brand-mark">P</span></span>
                            <span class="app-brand-text demo text-body fw-bold">PPID MTsN 4 Jombang</span>
                        </a>
                    </div>
                    <h4 class="mb-1">Selamat datang 👋</h4>
                    <p class="mb-4">Masuk untuk mengelola informasi publik madrasah.</p>

                    <?php if (session('error') !== null) : ?>
                        <div class="alert alert-danger" role="alert"><?= esc(session('error')) ?></div>
                    <?php endif ?>
                    <?php if (session('errors') !== null) : ?>
                        <div class="alert alert-danger" role="alert">
                            <?php foreach ((array) session('errors') as $error) : ?><div><?= esc($error) ?></div><?php endforeach ?>
                        </div>
                    <?php endif ?>
                    <?php if (session('message') !== null) : ?>
                        <div class="alert alert-success" role="status"><?= esc(session('message')) ?></div>
                    <?php endif ?>

                    <form id="formAuthentication" class="mb-3" action="<?= url_to('login') ?>" method="post">
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input id="email" class="form-control" type="email" name="email" value="<?= esc(old('email') ?? '') ?>" placeholder="Masukkan email" autocomplete="username" inputmode="email" required autofocus>
                        </div>
                        <div class="mb-3 form-password-toggle">
                            <label class="form-label" for="password">Kata sandi</label>
                            <div class="input-group input-group-merge">
                                <input id="password" class="form-control" type="password" name="password" placeholder="••••••••••••" autocomplete="current-password" required>
                            </div>
                        </div>
                        <button class="btn btn-primary d-grid w-100" type="submit">Masuk ke Dashboard</button>
                    </form>
                    <p class="text-center mb-0"><small class="text-muted">Akses hanya untuk akun Super Admin dan Operator yang terdaftar.</small></p>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
