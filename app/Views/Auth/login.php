<?= $this->extend('Auth/layout') ?>
<?= $this->section('title') ?>Masuk<?= $this->endSection() ?>
<?= $this->section('main') ?>
<main class="auth-shell"><section class="auth-card" aria-labelledby="login-title">
<div class="auth-brand"><span class="brand-mark" aria-hidden="true">P</span><div><strong>PPID</strong><span>MTsN 4 Jombang</span></div></div>
<p class="eyebrow">AREA ADMINISTRASI</p><h1 id="login-title">Selamat datang</h1><p class="auth-intro">Masuk untuk mengelola informasi publik madrasah.</p>
<?php if (session('error') !== null) : ?><div class="alert alert-danger" role="alert"><?= esc(session('error')) ?></div><?php endif ?>
<?php if (session('errors') !== null) : ?><div class="alert alert-danger" role="alert"><?php foreach ((array) session('errors') as $error) : ?><div><?= esc($error) ?></div><?php endforeach ?></div><?php endif ?>
<?php if (session('message') !== null) : ?><div class="alert alert-success" role="status"><?= esc(session('message')) ?></div><?php endif ?>
<form action="<?= url_to('login') ?>" method="post" class="auth-form"><?= csrf_field() ?>
<label for="email">Email</label><input id="email" type="email" name="email" value="<?= esc(old('email') ?? '') ?>" autocomplete="username" inputmode="email" required autofocus>
<label for="password">Kata sandi</label><input id="password" type="password" name="password" autocomplete="current-password" required>
<button type="submit" class="button button-primary button-full">Masuk ke Dashboard</button></form>
<p class="auth-footnote">Akses hanya untuk akun Super Admin dan Operator yang terdaftar.</p>
</section><footer class="auth-footer">PPID MTsN 4 Jombang</footer></main>
<?= $this->endSection() ?>
