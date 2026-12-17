<?= $this->extend('manager/layout') ?>
<?= $this->section('title') ?><?= esc(ucfirst($resource)) ?><?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
 <div><h4 class="fw-bold mb-1"><?= $resource==='activity'?'Activity Log':esc(ucfirst($resource)) ?></h4><p class="text-muted mb-0"><?= $resource==='activity'?'Riwayat aktivitas disimpan selama satu tahun. Penghapusan hanya berlaku untuk catatan yang lebih lama dari satu tahun.':'Kelola data master PPID.' ?></p><?php if($resource==='menu'): ?><a class="btn btn-sm btn-outline-primary mt-2" href="<?= site_url('manager/master/submenu') ?>">Kelola Sub-menu</a><?php endif ?></div>
 <?php if($resource==='activity'): ?><form method="post" action="<?= site_url('manager/master/activity/purge') ?>" onsubmit="return confirm('Hapus permanen seluruh catatan Activity Log yang berusia lebih dari satu tahun?')"><?= csrf_field() ?><button class="btn btn-outline-danger">Hapus Log di Atas 1 Tahun</button></form><?php endif ?>
 <?php if (!in_array($resource,['activity'],true)): ?><a class="btn btn-primary" href="<?= site_url('manager/master/'.$resource.'/new') ?>">Tambah Data</a><?php endif ?>
</div>
<?php if(session('message')): ?><div class="alert alert-success"><?= esc(session('message')) ?></div><?php endif ?>
<?php if(session('error')): ?><div class="alert alert-danger"><?= esc(session('error')) ?></div><?php endif ?>
<div class="card"><div class="table-responsive"><table class="table table-hover mb-0"><thead><tr>
<?php if($resource==='users'): ?><th>ID</th><th>Username</th><th>Email</th><th>Status</th><th>Aksi</th>
<?php elseif($resource==='activity'): ?><th>Waktu</th><th>Pengguna</th><th>Aksi</th><th>Entitas</th><th>Ringkasan</th>
<?php else: ?><th>Nama</th><th>Slug / Tahun</th><th>Status</th><th>Urutan</th><th>Aksi</th><?php endif ?>
</tr></thead><tbody>
<?php foreach($rows as $row): ?><tr>
<?php if($resource==='users'): ?><td><?= esc((string)$row->id) ?></td><td><?= esc((string)$row->username) ?></td><td><?= esc((string)$row->email) ?></td><td><?= !empty($row->deleted_at)?'Terhapus':($row->isActivated()?'Aktif':'Belum aktif') ?></td><td class="text-nowrap">
<?php if(empty($row->deleted_at)): ?><a class="btn btn-sm btn-outline-primary" href="<?= site_url('manager/master/users/'.$row->id.'/edit') ?>">Ubah</a><form class="d-inline" method="post" action="<?= site_url('manager/master/users/'.$row->id.'/delete') ?>"><?= csrf_field() ?><button class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus akun pengguna?')">Hapus</button></form>
<?php else: ?><form method="post" action="<?= site_url('manager/master/users/'.$row->id.'/restore') ?>"><?= csrf_field() ?><button class="btn btn-sm btn-outline-success">Pulihkan</button></form><?php endif ?>
</td>
<?php elseif($resource==='activity'): ?><td><?= esc($row['created_at']) ?></td><td><?= esc($row['username']) ?></td><td><?= esc($row['aksi']) ?></td><td><?= esc($row['entitas']) ?></td><td><?= esc($row['ringkasan']) ?></td>
<?php else: ?><td><?= esc($row['nama'] ?? $row['tahun'] ?? '') ?></td><td><?= esc($row['slug'] ?? $row['kode'] ?? $row['tahun'] ?? '') ?></td><td><?= !empty($row['deleted_at'])?'Terhapus':(!empty($row['aktif'])?'Aktif':'Nonaktif') ?></td><td><?= esc((string)($row['urutan'] ?? '—')) ?></td><td class="text-nowrap">
<?php if(empty($row['deleted_at'])): ?><a class="btn btn-sm btn-outline-primary" href="<?= site_url('manager/master/'.$resource.'/'.$row['id'].'/edit') ?>">Ubah</a><form class="d-inline" method="post" action="<?= site_url('manager/master/'.$resource.'/'.$row['id'].'/delete') ?>"><?= csrf_field() ?><button class="btn btn-sm btn-outline-danger" onclick="return confirm('Pindahkan data ke daftar terhapus?')">Hapus</button></form>
<?php else: ?><form method="post" action="<?= site_url('manager/master/'.$resource.'/'.$row['id'].'/restore') ?>"><?= csrf_field() ?><button class="btn btn-sm btn-outline-success">Pulihkan</button></form><?php endif ?>
</td><?php endif ?>
</tr><?php endforeach ?>
<?php if(!$rows): ?><tr><td colspan="6" class="text-center text-muted py-4">Belum ada data.</td></tr><?php endif ?>
</tbody></table></div></div>
<?= $this->endSection() ?>
