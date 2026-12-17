<!doctype html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow"><title><?= esc($this->renderSection('title') ?: 'Dashboard') ?> · PPID MTsN 4 Jombang</title><link rel="stylesheet" href="<?= base_url('assets/css/admin.css') ?>"></head>
<body class="admin-page">
<?php $user = auth()->user(); ?>
<div class="admin-shell"><aside class="admin-sidebar">
<a class="sidebar-brand" href="<?= url_to('manager') ?>"><span class="brand-mark" aria-hidden="true">P</span><span><strong>PPID</strong><small>MTsN 4 Jombang</small></span></a>
<div class="sidebar-caption">MENU UTAMA</div><nav class="sidebar-nav" aria-label="Navigasi administrasi">
<a class="nav-link active" href="<?= url_to('manager') ?>"><span class="nav-icon" aria-hidden="true">▦</span>Dashboard</a>
<div class="nav-section">PENGELOLAAN</div><span class="nav-link nav-disabled">Konten <small>Tahap 4</small></span><span class="nav-link nav-disabled">Kategori Data &amp; Tahun <small>Tahap 3</small></span><span class="nav-link nav-disabled">Pengaturan Beranda <small>Tahap 3</small></span>
<?php if ($user !== null && $user->inGroup('superadmin')) : ?><div class="nav-section">ADMINISTRASI SISTEM</div><span class="nav-link nav-disabled">Navigasi <small>Tahap 3</small></span><a class="nav-link" href="<?= url_to('manager-system') ?>">Area Super Admin</a><span class="nav-link nav-disabled">Pengguna &amp; Activity Log <small>Tahap 3</small></span><?php endif ?>
</nav><div class="sidebar-bottom"><span class="status-dot"></span><span>Lingkungan lokal</span></div></aside>
<div class="admin-main"><header class="admin-topbar"><div><span class="topbar-kicker">CONTENT MANAGEMENT</span><strong>Administrasi PPID</strong></div>
<div class="topbar-user"><span class="avatar"><?= esc(strtoupper(substr((string) ($user->username ?? $user->email ?? 'A'), 0, 1))) ?></span><span class="user-meta"><strong><?= esc((string) ($user->username ?? $user->email ?? 'Administrator')) ?></strong><small><?= $user !== null && $user->inGroup('superadmin') ? 'Super Admin' : 'Operator' ?></small></span>
<form action="<?= url_to('logout') ?>" method="post"><?= csrf_field() ?><button class="button button-quiet" type="submit">Keluar</button></form></div></header>
<main class="admin-content"><?= $this->renderSection('content') ?></main><footer class="admin-footer">PPID MTsN 4 Jombang <span>·</span> CMS Administrasi</footer></div></div>
</body></html>
