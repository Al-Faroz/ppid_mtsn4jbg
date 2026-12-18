<?= $this->extend('manager/layout') ?>
<?= $this->section('title') ?>Area Super Admin<?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <span class="badge bg-label-primary mb-2">Administrasi Sistem</span>
        <h4 class="fw-bold mb-1">Area Super Admin</h4>
        <p class="text-muted mb-0">Pusat pengelolaan akun, struktur navigasi, pengaturan, dan pencatatan aktivitas PPID.</p>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-6 col-xl-4"><div class="card h-100"><div class="card-body">
        <span class="badge bg-label-primary mb-3">Akun & Hak Akses</span>
        <h5 class="card-title">Pengguna</h5>
        <p class="text-muted">Buat dan ubah akun, serta nonaktifkan atau pulihkan pengguna.</p>
        <a class="btn btn-outline-primary" href="<?= site_url('manager/master/users') ?>">Kelola Pengguna</a>
    </div></div></div>
    <div class="col-md-6 col-xl-4"><div class="card h-100"><div class="card-body">
        <span class="badge bg-label-info mb-3">Navigasi</span>
        <h5 class="card-title">Menu & Sub-menu</h5>
        <p class="text-muted">Atur susunan menu administrasi dan tautan halaman publik.</p>
        <a class="btn btn-outline-primary" href="<?= site_url('manager/master/menu') ?>">Kelola Menu</a>
    </div></div></div>
    <div class="col-md-6 col-xl-4"><div class="card h-100"><div class="card-body">
        <span class="badge bg-label-warning mb-3">Jejak Aktivitas</span>
        <h5 class="card-title">Activity Log</h5>
        <p class="text-muted">Tinjau catatan aktivitas administrasi tanpa menampilkan isi lama data.</p>
        <a class="btn btn-outline-primary" href="<?= site_url('manager/master/activity') ?>">Lihat Activity Log</a>
    </div></div></div>
    <?php foreach ([
        'umum' => ['Umum', 'Identitas dan konfigurasi umum PPID.'],
        'sosial' => ['Sosial Media', 'Tautan akun media sosial resmi.'],
        'link' => ['Link Eksternal', 'Tautan layanan dan kanal eksternal.'],
        'wp' => ['WordPress', 'Konfigurasi integrasi portal berita.'],
        'sapa' => ['SAPA', 'Konfigurasi integrasi data SAPA.'],
        'seo' => ['SEO', 'Pengaturan metadata dan optimasi mesin pencari.'],
        'integrasi' => ['Sumber Tepercaya', 'Kelola folder Google Drive dan origin Embed Internal yang diizinkan.'],
    ] as $key => [$label, $description]) : ?>
    <div class="col-md-6 col-xl-4"><div class="card h-100"><div class="card-body">
        <span class="badge bg-label-secondary mb-3">Pengaturan</span>
        <h5 class="card-title"><?= esc($label) ?></h5>
        <p class="text-muted"><?= esc($description) ?></p>
        <a class="btn btn-outline-primary" href="<?= site_url('manager/master/setting/'.$key) ?>">Buka Pengaturan</a>
    </div></div></div>
    <?php endforeach ?>
</div>
<?= $this->endSection() ?>
