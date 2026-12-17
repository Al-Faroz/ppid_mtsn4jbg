<?= $this->extend('manager/layout') ?>
<?= $this->section('title') ?>Form <?= esc($resource) ?><?= $this->endSection() ?>
<?= $this->section('content') ?>
<?php $editing=!empty($row); $rowId=$resource==='users' ? ($row->id ?? null) : ($row['id'] ?? null); $action=$editing?site_url('manager/master/'.$resource.'/'.$rowId):site_url('manager/master/'.$resource); ?>
<h4 class="fw-bold mb-4"><?= $editing?'Ubah':'Tambah' ?> <?= esc($resource) ?></h4>
<?php if(session('error')): ?><div class="alert alert-danger"><?= esc(session('error')) ?></div><?php endif ?>
<form method="post" action="<?= $action ?>" class="card"><div class="card-body row g-3"><?= csrf_field() ?>
<?php if($resource==='users'): ?>
<div class="col-md-6"><label class="form-label">Username</label><input class="form-control" name="username" required value="<?= esc((string)($row->username??'')) ?>"></div>
<div class="col-md-6"><label class="form-label">Email</label><input class="form-control" type="email" name="email" required value="<?= esc((string)($row->email??'')) ?>"></div>
<div class="col-md-6"><label class="form-label">Password <?= $editing?'(kosongkan jika tidak diubah)':'(minimal 12 karakter)' ?></label><input class="form-control" type="password" name="password" <?= $editing?'':'required' ?> minlength="12"></div>
<div class="col-md-6"><label class="form-label">Peran</label><select class="form-select" name="group"><option value="operator">Operator</option><option value="superadmin" <?= $editing && $row->inGroup('superadmin')?'selected':'' ?>>Super Admin</option></select></div>
<?php else: ?>
<?php if($resource==='kategori'): ?><div class="col-md-6"><label class="form-label">Nama Kategori</label><input class="form-control" name="nama" required maxlength="100" value="<?= esc($row['nama']??'') ?>"></div><div class="col-md-6"><label class="form-label">Slug</label><input class="form-control" name="slug" required value="<?= esc($row['slug']??'') ?>"></div>
<?php elseif($resource==='tahun'): ?><div class="col-md-6"><label class="form-label">Tahun</label><input class="form-control" type="number" name="tahun" min="1991" max="2199" required value="<?= esc((string)($row['tahun']??date('Y'))) ?>"></div>
<?php elseif($resource==='menu'): ?><div class="col-md-6"><label class="form-label">Nama Menu</label><input class="form-control" name="nama" required value="<?= esc($row['nama']??'') ?>"></div><div class="col-md-6"><label class="form-label">Halaman langsung (opsional)</label><select class="form-select" name="halaman_id"><option value="">Tidak ada</option><?php foreach($pages as $page): ?><option value="<?= $page['id'] ?>" <?= (string)($row['halaman_id']??'')===(string)$page['id']?'selected':'' ?>><?= esc($page['judul']) ?></option><?php endforeach ?></select></div>
<?php elseif($resource==='submenu'): ?><div class="col-md-6"><label class="form-label">Menu Induk</label><select class="form-select" name="menu_id" required><?php foreach($menus as $menu): ?><option value="<?= $menu['id'] ?>" <?= (string)($row['menu_id']??'')===(string)$menu['id']?'selected':'' ?>><?= esc($menu['nama']) ?></option><?php endforeach ?></select></div><div class="col-md-6"><label class="form-label">Halaman</label><select class="form-select" name="halaman_id" required><?php foreach($pages as $page): ?><option value="<?= $page['id'] ?>" <?= (string)($row['halaman_id']??'')===(string)$page['id']?'selected':'' ?>><?= esc($page['judul']) ?></option><?php endforeach ?></select></div><div class="col-md-6"><label class="form-label">Nama Sub-menu</label><input class="form-control" name="nama" required value="<?= esc($row['nama']??'') ?>"></div>
<?php endif ?>
<?php if(in_array($resource,['kategori','menu','submenu'],true)): ?><div class="col-md-3"><label class="form-label">Urutan</label><input class="form-control" type="number" name="urutan" value="<?= esc((string)($row['urutan']??0)) ?>"></div><?php endif ?>
<?php if($resource!=='tahun'): ?><div class="col-md-3"><label class="form-label">Status</label><select class="form-select" name="aktif"><option value="1" <?= (string)($row['aktif']??1)==='1'?'selected':'' ?>>Aktif</option><option value="0" <?= (string)($row['aktif']??1)==='0'?'selected':'' ?>>Nonaktif</option></select></div><?php else: ?><div class="col-md-3"><label class="form-label">Status</label><select class="form-select" name="aktif"><option value="1">Aktif</option><option value="0" <?= empty($row['aktif'])?'selected':'' ?>>Nonaktif</option></select></div><?php endif ?>
<?php endif ?>
<div class="col-12 d-flex gap-2"><button class="btn btn-primary">Simpan</button><a class="btn btn-outline-secondary" href="<?= site_url('manager/master/'.$resource) ?>">Batal</a></div>
</div></form>
<?= $this->endSection() ?>
