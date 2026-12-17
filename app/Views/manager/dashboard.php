<?= $this->extend('manager/layout') ?>
<?= $this->section('title') ?>Dashboard<?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="page-heading"><div><p class="eyebrow">RINGKASAN SISTEM</p><h1>Dashboard</h1><p class="page-description">Pantau data dan kesiapan layanan informasi publik madrasah.</p></div><span class="environment-pill"><span class="status-dot"></span>Lokal · Development</span></div>
<section class="stats-grid" aria-label="Ringkasan data">
<article class="stat-card"><div class="stat-top"><span class="stat-icon">▤</span><span class="stat-label">Halaman</span></div><strong class="stat-value"><?= number_format($summary['pages'],0,',','.') ?></strong><span class="stat-hint">Halaman aktif dan tersimpan</span></article>
<article class="stat-card"><div class="stat-top"><span class="stat-icon">▧</span><span class="stat-label">Item Konten</span></div><strong class="stat-value"><?= number_format($summary['items'],0,',','.') ?></strong><span class="stat-hint">Item dalam seluruh kontainer</span></article>
<article class="stat-card"><div class="stat-top"><span class="stat-icon">◷</span><span class="stat-label">Draft</span></div><strong class="stat-value"><?= number_format($summary['drafts'],0,',','.') ?></strong><span class="stat-hint">Halaman dan item berstatus draft</span></article>
<article class="stat-card"><div class="stat-top"><span class="stat-icon">✓</span><span class="stat-label">Belum Diverifikasi</span></div><strong class="stat-value"><?= number_format($summary['unverified'],0,',','.') ?></strong><span class="stat-hint">Data contoh bertanda mockup</span></article>
</section>
<section class="dashboard-grid"><article class="panel-card"><div class="panel-heading"><div><p class="eyebrow">INTEGRASI</p><h2>Status sinkronisasi</h2></div><span class="panel-mark">↻</span></div>
<div class="sync-row"><div><strong>WordPress</strong><small>Sinkronisasi berita portal</small></div><?= $this->include('manager/partials/sync_status',['sync'=>$wpSync]) ?></div>
<div class="sync-row"><div><strong>SAPA</strong><small>Snapshot statistik madrasah</small></div><?= $this->include('manager/partials/sync_status',['sync'=>$sapaSync]) ?></div></article>
<article class="panel-card welcome-panel"><p class="eyebrow">TAHAP PENGEMBANGAN</p><h2>Fondasi administrasi siap</h2><p>Autentikasi, pembatasan akses, dan sesi administrasi aktif. Modul pengelolaan berikutnya akan dibuka bertahap sesuai Master Dokumen.</p><div class="progress-track"><span style="width:16.67%"></span></div><small>Tahap 2 dari 12 · Pengembangan lokal</small></article></section>
<?= $this->endSection() ?>
