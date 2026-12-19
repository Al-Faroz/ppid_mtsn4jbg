<?= $this->extend('manager/layout') ?>
<?= $this->section('title') ?>Item Konten<?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="mb-4"><h4 class="fw-bold mb-1">Item Konten</h4><p class="text-muted mb-0">Pilih tabel atau kalender untuk mengelola data dan agenda.</p></div>
<div class="card"><div class="table-responsive"><table class="table table-hover mb-0"><thead><tr><th>Nama Objek</th><th>Jumlah item</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
<?php foreach ($objects as $object): ?><tr><td><strong><?= esc($object['nama']) ?></strong></td><td><?= (int)$object['jumlah_item'] ?></td><td><?= $object['aktif'] ? 'Aktif' : 'Nonaktif' ?><?= $object['is_mockup'] ? ' · Mockup' : '' ?></td><td><a class="btn btn-sm btn-primary" href="<?= site_url('manager/item-konten/'.(int)$object['id']) ?>">Kelola Data</a></td></tr><?php endforeach ?>
<?php if (!$objects): ?><tr><td colspan="4" class="text-center text-muted py-4">Belum ada Objek. Buat melalui menu Objek.</td></tr><?php endif ?>
</tbody></table></div></div>
<?= $this->endSection() ?>