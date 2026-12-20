<!doctype html>
<html lang="id" class="light-style layout-menu-fixed" dir="ltr" data-theme="theme-default" data-assets-path="<?= base_url('assets/sneat/') ?>" data-template="vertical-menu-template">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title><?= esc($this->renderSection('title') ?: 'Dashboard') ?> · PPID MTsN 4 Jombang</title>
<?php
$managerSettings = service('settings');
$managerFaviconPath = trim((string) ($managerSettings->get('Ppid.favicon_path') ?? ''));
if (!preg_match('~^/media/[1-9][0-9]*$~D', $managerFaviconPath)) $managerFaviconPath = '';
$managerFaviconMime = '';
if ($managerFaviconPath !== '') {
    $managerFaviconId = (int) substr($managerFaviconPath, strlen('/media/'));
    $managerFaviconMime = (string) (db_connect()->table('file')->select('mime_type')->where('id', $managerFaviconId)->where('deleted_at', null)->get()->getRow('mime_type') ?? '');
}
$managerFaviconType = in_array($managerFaviconMime, ['image/png','image/svg+xml'], true) ? $managerFaviconMime : 'image/x-icon';
$managerFaviconUrl = $managerFaviconPath !== '' ? site_url(ltrim($managerFaviconPath, '/')) : base_url('assets/sneat/img/favicon/favicon.ico');
?>
<link rel="icon" href="<?= esc($managerFaviconUrl, 'attr') ?>" type="<?= esc($managerFaviconType, 'attr') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/sneat/vendor/fonts/iconify-icons.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/sneat/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/sneat/vendor/css/core.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/sneat/css/demo.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/ppid-admin.css') ?>">
</head>
<body class="layout-menu-fixed">
<?php
$user = auth()->user();
$isSuperAdmin = $user !== null && $user->inGroup('superadmin');
$currentPath = trim(service('uri')->getPath(), '/');
?>
<div class="layout-wrapper layout-content-navbar">
    <div class="layout-container">
        <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
            <div class="app-brand demo">
                <a href="<?= url_to('manager') ?>" class="app-brand-link">
                    <?php $managerLogoPath = trim((string) ($managerSettings->get('Ppid.logo_path') ?? '')); if (!preg_match('~^/media/[1-9][0-9]*$~D', $managerLogoPath)) $managerLogoPath = ''; ?>
                    <span class="app-brand-logo demo"><span class="ppid-brand-mark"><?php if ($managerLogoPath !== ''): ?><img src="<?= esc(site_url(ltrim($managerLogoPath, '/')), 'attr') ?>" alt="Logo madrasah"><?php else: ?>P<?php endif ?></span></span>
                    <span class="app-brand-text demo menu-text fw-bold ms-2">PPID MTsN 4</span>
                </a>
                <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto" aria-label="Tutup navigasi">
                    <i class="icon-base bx bx-chevron-left d-block d-xl-none align-middle"></i>
                </a>
            </div>
            <div class="menu-inner-shadow"></div>
            <ul class="menu-inner py-1">
                <li class="menu-header small text-uppercase"><span class="menu-header-text">Menu Utama</span></li>
                <li class="menu-item <?= $currentPath === 'manager' ? 'active' : '' ?>">
                    <a href="<?= url_to('manager') ?>" class="menu-link">
                        <i class="menu-icon tf-icons">▦</i><div>Dashboard</div>
                    </a>
                </li>
                <li class="menu-header small text-uppercase"><span class="menu-header-text">Pengelolaan</span></li>
                <li class="menu-item <?= str_starts_with($currentPath, 'manager/halaman') ? 'active' : '' ?>"><a href="<?= site_url('manager/halaman') ?>" class="menu-link"><i class="menu-icon tf-icons">▤</i><div>Halaman</div></a></li>
                <li class="menu-item <?= str_starts_with($currentPath, 'manager/master/setting/landing') ? 'active' : '' ?>"><a href="<?= site_url('manager/master/setting/landing') ?>" class="menu-link"><i class="menu-icon tf-icons">▰</i><div>Hero Landing Page</div></a></li>
                <li class="menu-item <?= str_starts_with($currentPath, 'manager/objek') ? 'active' : '' ?>"><a href="<?= site_url('manager/objek') ?>" class="menu-link"><i class="menu-icon tf-icons">▣</i><div>Objek</div></a></li>
                <li class="menu-item <?= str_starts_with($currentPath, 'manager/media') ? 'active' : '' ?>"><a href="<?= site_url('manager/media') ?>" class="menu-link"><i class="menu-icon tf-icons">▧</i><div>Media Library</div></a></li>
                <li class="menu-item <?= str_starts_with($currentPath, 'manager/master/setting/integrasi') ? 'active' : '' ?>"><a href="<?= site_url('manager/master/setting/integrasi') ?>" class="menu-link"><i class="menu-icon tf-icons">☁</i><div>Sumber Tepercaya</div></a></li>
                <li class="menu-header small text-uppercase"><span class="menu-header-text">Integrasi &amp; Sinkronisasi</span></li>
                <li class="menu-item <?= str_starts_with($currentPath, 'manager/master/setting/wp') ? 'active' : '' ?>"><a href="<?= site_url('manager/master/setting/wp') ?>" class="menu-link"><i class="menu-icon tf-icons">W</i><div>WordPress</div></a></li>
                <li class="menu-item <?= str_starts_with($currentPath, 'manager/master/setting/sapa') ? 'active' : '' ?>"><a href="<?= site_url('manager/master/setting/sapa') ?>" class="menu-link"><i class="menu-icon tf-icons">S</i><div>SAPA</div></a></li>
                <?php if ($isSuperAdmin) : ?>
                    <li class="menu-header small text-uppercase"><span class="menu-header-text">Administrasi Sistem</span></li>
                    <li class="menu-item"><a href="<?= site_url('manager/master/menu') ?>" class="menu-link"><i class="menu-icon tf-icons">☷</i><div>Menu &amp; Sub-menu</div></a></li>
                    <li class="menu-item <?= $currentPath === 'manager/system' ? 'active' : '' ?>">
                        <a href="<?= url_to('manager-system') ?>" class="menu-link"><i class="menu-icon tf-icons">⚙</i><div>Area Super Admin</div></a>
                    </li>
                    <li class="menu-item"><a href="<?= site_url('manager/master/users') ?>" class="menu-link"><i class="menu-icon tf-icons">♙</i><div>Pengguna</div></a></li>
                    <li class="menu-item"><a href="<?= site_url('manager/master/activity') ?>" class="menu-link"><i class="menu-icon tf-icons">☷</i><div>Activity Log</div></a></li>
                    <li class="menu-header small text-uppercase"><span class="menu-header-text">Pengaturan</span></li>
                    <?php foreach (['umum'=>'Umum','sosial'=>'Sosial Media','link'=>'Link Eksternal','seo'=>'SEO'] as $key=>$label): ?>
                    <li class="menu-item"><a href="<?= site_url('manager/master/setting/'.$key) ?>" class="menu-link"><i class="menu-icon tf-icons">⚙</i><div><?= esc($label) ?></div></a></li>
                    <?php endforeach ?>
                <?php endif ?>
            </ul>
            <div class="ppid-menu-note"><span class="ppid-status-dot"></span><span>Lingkungan lokal</span></div>
        </aside>

        <div class="layout-page">
            <nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme" id="layout-navbar">
                <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
                    <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)" aria-label="Buka navigasi">☰</a>
                </div>
                <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
                    <div class="navbar-nav align-items-center">
                        <div class="nav-item d-flex align-items-center">
                            <span class="fw-semibold">Administrasi PPID</span>
                            <span class="text-muted ms-2 d-none d-sm-inline">· MTsN 4 Jombang</span>
                        </div>
                    </div>
                    <ul class="navbar-nav flex-row align-items-center ms-auto">
                        <li class="nav-item navbar-dropdown dropdown-user dropdown">
                            <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
                                <span class="ppid-user-avatar"><?= esc(strtoupper(substr((string) ($user->username ?? $user->email ?? 'A'), 0, 1))) ?></span>
                                <span class="d-none d-md-inline-block ms-2 text-start">
                                    <span class="d-block fw-semibold"><?= esc((string) ($user->username ?? $user->email ?? 'Administrator')) ?></span>
                                    <small class="text-muted"><?= $isSuperAdmin ? 'Super Admin' : 'Operator' ?></small>
                                </span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><span class="dropdown-item-text small text-muted"><?= $isSuperAdmin ? 'Super Admin' : 'Operator' ?></span></li>
                                <li><div class="dropdown-divider"></div></li>
                                <li>
                                    <form action="<?= url_to('logout') ?>" method="post" class="px-3 py-1">
                                        <?= csrf_field() ?>
                                        <button class="btn btn-sm btn-outline-danger w-100" type="submit">Keluar</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </nav>

            <div class="content-wrapper">
                <div class="container-xxl flex-grow-1 container-p-y">
                    <?= $this->renderSection('content') ?>
                </div>
                <footer class="content-footer footer bg-footer-theme">
                    <div class="container-xxl d-flex flex-wrap justify-content-between py-2 flex-md-row flex-column">
                        <div class="mb-2 mb-md-0">© <?= date('Y') ?> PPID MTsN 4 Jombang · CMS Administrasi</div>
                        <div class="text-muted">Admin template by <a href="https://themeselection.com/" target="_blank" rel="noopener noreferrer">ThemeSelection</a></div>
                    </div>
                </footer>
                <div class="content-backdrop fade"></div>
            </div>
        </div>
    </div>
    <div class="layout-overlay layout-menu-toggle"></div>
</div>
<script src="<?= base_url('assets/sneat/vendor/libs/jquery/jquery.js') ?>"></script>
<script src="<?= base_url('assets/sneat/vendor/libs/popper/popper.js') ?>"></script>
<script src="<?= base_url('assets/sneat/vendor/js/bootstrap.js') ?>"></script>
<script src="<?= base_url('assets/sneat/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') ?>"></script>
<script src="<?= base_url('assets/sneat/vendor/js/helpers.js') ?>"></script>
<script src="<?= base_url('assets/sneat/js/config.js') ?>"></script>
<script src="<?= base_url('assets/sneat/vendor/js/menu.js') ?>"></script>
<script src="<?= base_url('assets/sneat/js/main.js') ?>"></script>
</body>
</html>
