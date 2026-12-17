<?= $this->extend('manager/layout') ?>
<?= $this->section('title') ?>Pengaturan <?= esc($group) ?><?= $this->endSection() ?>
<?= $this->section('content') ?>
<h4 class="fw-bold mb-4">Pengaturan <?= esc(ucfirst($group)) ?></h4>
<?php if(session('message')): ?><div class="alert alert-success"><?= esc(session('message')) ?></div><?php endif ?>
<?php if(session('error')): ?><div class="alert alert-danger"><?= esc(session('error')) ?></div><?php endif ?>
<form method="post" class="card"><div class="card-body row g-3"><?= csrf_field() ?>
<?php foreach($keys as $key): ?><div class="col-md-6"><label class="form-label" for="<?= esc($key) ?>"><?= esc(ucwords(str_replace('_',' ',$key))) ?></label>
<?php if(str_contains($key,'teks') || str_contains($key,'deskripsi') || $key==='alamat'): ?><textarea class="form-control" id="<?= esc($key) ?>" name="<?= esc($key) ?>" rows="3"><?= esc((string)$values[$key]) ?></textarea>
<?php elseif(str_starts_with($key,'tampil_') || str_ends_with($key,'_aktif') || in_array($key,['cari_aktif','cari_cakupan_wp'],true)): ?><select class="form-select" id="<?= esc($key) ?>" name="<?= esc($key) ?>"><option value="1" <?= $values[$key]?'selected':'' ?>>Ya</option><option value="0" <?= !$values[$key]?'selected':'' ?>>Tidak</option></select>
<?php else: ?><input class="form-control" id="<?= esc($key) ?>" name="<?= esc($key) ?>" value="<?= esc((string)$values[$key]) ?>" <?= str_contains($key,'url')||str_contains($key,'endpoint')?'type="url"':'type="text"' ?>><?php endif ?>
</div><?php endforeach ?>
<div class="col-12"><button class="btn btn-primary">Simpan Pengaturan</button></div></div></form>
<?= $this->endSection() ?>
