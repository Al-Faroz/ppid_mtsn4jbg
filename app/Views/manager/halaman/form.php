<?= $this->extend('manager/layout') ?>
<?= $this->section('title') ?><?= empty($row) ? 'Tambah' : 'Ubah' ?> Halaman<?= $this->endSection() ?>
<?= $this->section('content') ?>
<?php $editing = ! empty($row); $action = $editing ? site_url('manager/halaman/' . $row['id']) : site_url('manager/halaman'); ?>
<div class="mb-4"><h4 class="fw-bold mb-1"><?= $editing ? 'Ubah' : 'Tambah' ?> Halaman</h4><p class="text-muted mb-0">Halaman dinamis mengatur metadata dan jenis konten. Susunan Objek dikelola pada tahap berikutnya.</p></div>
<?php if (session('error')): ?><div class="alert alert-danger"><?= esc(session('error')) ?></div><?php endif ?>
<form method="post" action="<?= $action ?>" class="card"><div class="card-body row g-3"><?= csrf_field() ?>
    <div class="col-md-8"><label class="form-label" for="judul">Judul Halaman</label><input id="judul" class="form-control" name="judul" maxlength="200" required value="<?= esc(old('judul', $row['judul'] ?? '')) ?>"></div>
    <div class="col-md-4"><label class="form-label" for="kode">Kode (opsional)</label><input id="kode" class="form-control" value="<?= esc($row['kode'] ?? '') ?>" disabled><small class="text-muted">Kode seed tidak diubah pada Tahap 4A.</small></div>
    <div class="col-md-6"><label class="form-label" for="slug">Slug URL</label><div class="input-group"><span class="input-group-text">/</span><input id="slug" class="form-control" name="slug" maxlength="200" pattern="[A-Za-z0-9_-]+" required value="<?= esc(old('slug', $row['slug'] ?? '')) ?>"></div><small class="text-muted">Perubahan slug membentuk redirect 301 dari alamat lama.</small></div>
    <div class="col-md-6"><label class="form-label" for="jenis_konten_id">Jenis Konten</label><select id="jenis_konten_id" class="form-select" name="jenis_konten_id" required><?php foreach ($types as $type): ?><option value="<?= $type['id'] ?>" <?= (string) old('jenis_konten_id', $row['jenis_konten_id'] ?? '') === (string) $type['id'] ? 'selected' : '' ?>><?= esc($type['nama']) ?> (<?= esc($type['kode']) ?>)</option><?php endforeach ?></select></div>
    <div class="col-md-6"><label class="form-label" for="template">Template</label><input id="template" class="form-control" name="template" maxlength="50" required value="<?= esc(old('template', $row['template'] ?? 'default')) ?>"></div>
    <div class="col-md-6"><label class="form-label" for="status">Status</label><select id="status" class="form-select" name="status"><option value="draft" <?= old('status', $row['status'] ?? 'draft') === 'draft' ? 'selected' : '' ?>>Draft</option><option value="publish" <?= old('status', $row['status'] ?? '') === 'publish' ? 'selected' : '' ?>>Publish</option></select></div>
    <div class="col-12"><label class="form-label" for="ringkasan">Ringkasan / Pengantar</label><textarea id="ringkasan" class="form-control" name="ringkasan" rows="4"><?= esc(old('ringkasan', $row['ringkasan'] ?? '')) ?></textarea></div>
    <div class="col-12"><hr><h6 class="mb-0">Metadata SEO</h6></div>
    <div class="col-md-6"><label class="form-label" for="meta_title">Meta Title</label><input id="meta_title" class="form-control" name="meta_title" maxlength="200" value="<?= esc(old('meta_title', $row['meta_title'] ?? '')) ?>"></div>
    <div class="col-md-6"><label class="form-label" for="meta_description">Meta Description</label><input id="meta_description" class="form-control" name="meta_description" maxlength="300" value="<?= esc(old('meta_description', $row['meta_description'] ?? '')) ?>"></div>
    <div class="col-md-6"><label class="form-label" for="meta_keywords">Meta Keywords</label><input id="meta_keywords" class="form-control" name="meta_keywords" maxlength="300" value="<?= esc(old('meta_keywords', $row['meta_keywords'] ?? '')) ?>"></div>
    <div class="col-md-6"><label class="form-label" for="canonical_url">Canonical URL</label><input id="canonical_url" class="form-control" name="canonical_url" maxlength="255" value="<?= esc(old('canonical_url', $row['canonical_url'] ?? '')) ?>"></div>
    <div class="col-md-6"><label class="form-label" for="robots">Robots</label><input id="robots" class="form-control" name="robots" maxlength="50" placeholder="index,follow" value="<?= esc(old('robots', $row['robots'] ?? '')) ?>"></div>
    <div class="col-12 d-flex gap-2"><button class="btn btn-primary" type="submit">Simpan Halaman</button><a class="btn btn-outline-secondary" href="<?= site_url('manager/halaman') ?>">Batal</a></div>
</div></form>
<?= $this->endSection() ?>
