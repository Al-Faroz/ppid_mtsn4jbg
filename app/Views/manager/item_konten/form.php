<?= $this->extend('manager/layout') ?>
<?= $this->section('title') ?><?= empty($row['id']) ? 'Tambah Baris' : 'Ubah Baris' ?><?= $this->endSection() ?>
<?= $this->section('content') ?>
<?php $editing=isset($row['id']); $config=json_decode((string)($object['konfigurasi'] ?? '{}'),true) ?: []; $withDocument=($config['profil_dokumen'] ?? 'tanpa_dokumen')==='dengan_dokumen'; $isCalendar=($object['jenis_kode'] ?? '')==='kalender'; $itemName=$isCalendar?'Agenda':'Data'; ?>
<div class="mb-4"><h4 class="fw-bold mb-1"><?= $editing ? 'Ubah '.$itemName : 'Tambah '.$itemName ?></h4><p class="text-muted mb-0"><?= $isCalendar ? 'Kalender' : 'Datatable' ?>: <?= esc($object['nama']) ?></p></div>
<?php if (session('error')): ?><div class="alert alert-danger"><?= esc(session('error')) ?></div><?php endif ?>
<form method="post" action="<?= site_url('manager/item-konten/'.(int)$object['id'].($editing ? '/'.(int)$row['id'] : '')) ?>"><?= csrf_field() ?><div class="card"><div class="card-body">
<?php if ($isCalendar): ?>
<div class="mb-3"><label class="form-label" for="judul">Nama Kegiatan</label><input id="judul" class="form-control" name="judul" maxlength="255" required value="<?= esc(old('judul',$row['judul'] ?? '')) ?>"></div>
<div class="mb-3"><label class="form-label" for="ringkasan">Ringkasan (opsional)</label><textarea id="ringkasan" class="form-control" name="ringkasan" rows="2" maxlength="2000"><?= esc(old('ringkasan',$row['ringkasan'] ?? '')) ?></textarea></div>
<div class="mb-3"><label class="form-label" for="isi">Deskripsi Kegiatan (opsional)</label><textarea id="isi" class="form-control" name="isi" rows="6" maxlength="60000"><?= esc(old('isi',$row['isi'] ?? '')) ?></textarea></div>
<div class="row"><div class="col-md-6 mb-3"><label class="form-label" for="tanggal">Tanggal Mulai (wajib)</label><input id="tanggal" class="form-control" type="date" name="tanggal" required value="<?= esc(old('tanggal',$row['tanggal'] ?? '')) ?>"></div><div class="col-md-6 mb-3"><label class="form-label" for="waktu_mulai">Waktu Mulai (opsional)</label><input id="waktu_mulai" class="form-control" type="time" name="waktu_mulai" value="<?= esc(old('waktu_mulai',$row['waktu_mulai'] ?? '')) ?>"></div></div>
<div class="row"><div class="col-md-6 mb-3"><label class="form-label" for="tanggal_selesai">Tanggal Selesai (opsional)</label><input id="tanggal_selesai" class="form-control" type="date" name="tanggal_selesai" value="<?= esc(old('tanggal_selesai',$row['tanggal_selesai'] ?? '')) ?>"></div><div class="col-md-6 mb-3"><label class="form-label" for="waktu_selesai">Waktu Selesai (opsional)</label><input id="waktu_selesai" class="form-control" type="time" name="waktu_selesai" value="<?= esc(old('waktu_selesai',$row['waktu_selesai'] ?? '')) ?>"></div></div>
<div class="mb-3"><label class="form-label" for="lokasi">Lokasi Kegiatan (opsional)</label><input id="lokasi" class="form-control" name="lokasi" maxlength="255" value="<?= esc(old('lokasi',$row['lokasi'] ?? '')) ?>"></div>
<?php else: ?>
<?php $columns = is_array($config['kolom'] ?? null) && $config['kolom'] !== [] ? $config['kolom'] : [['field'=>'judul','label'=>'Judul']]; ?>
<p class="text-muted small mb-3">Isian mengikuti kolom yang ditentukan pada konfigurasi Objek Datatable.</p>
<?php foreach ($columns as $column): $field=(string)($column['field'] ?? ''); $label=trim((string)($column['label'] ?? $field)); if (!in_array($field,['judul','ringkasan','tautan','isi','tanggal','tanggal_selesai','lokasi','file_id'],true)) continue; $value=old($field,$row[$field] ?? ''); ?>
<div class="mb-3">
<label class="form-label" for="<?= esc($field,'attr') ?>"><?= esc($label) ?><?= $field==='judul' ? ' (wajib)' : '' ?></label>
<?php if ($field==='ringkasan'): ?><textarea id="ringkasan" class="form-control" name="ringkasan" rows="2" maxlength="2000"><?= esc($value) ?></textarea>
<?php elseif ($field==='isi'): ?><textarea id="isi" class="form-control" name="isi" rows="5" maxlength="60000"><?= esc($value) ?></textarea>
<?php elseif ($field==='tanggal' || $field==='tanggal_selesai'): ?><input id="<?= esc($field,'attr') ?>" class="form-control" type="date" name="<?= esc($field,'attr') ?>" value="<?= esc($value) ?>">
<?php elseif ($field==='file_id'): ?><select id="file_id" class="form-select" name="file_id"><option value="">— Pilih dokumen —</option><?php foreach ($files as $file): ?><option value="<?= (int)$file['id'] ?>" <?= (string)$value===(string)$file['id']?'selected':'' ?>><?= esc($file['judul']) ?> (<?= esc($file['mime_type']) ?>)</option><?php endforeach ?></select><?php if (!$files): ?><div class="form-text text-warning">Belum ada dokumen terverifikasi di Media Library.</div><?php endif ?>
<?php else: ?><input id="<?= esc($field,'attr') ?>" class="form-control" name="<?= esc($field,'attr') ?>" maxlength="<?= $field==='tautan' ? '2048' : ($field==='judul' ? '255' : '255') ?>" <?= $field==='judul' ? 'required' : '' ?> value="<?= esc($value) ?>" <?= $field==='tautan' ? 'placeholder="https://… atau /rute-internal"' : '' ?>><?php if ($field==='tautan'): ?><div class="form-text">Gunakan URL HTTPS atau path internal website.</div><?php endif ?><?php endif ?>
</div>
<?php endforeach ?>
<?php if ($withDocument && !in_array('file_id',array_column($columns,'field'),true)): ?>
<div class="mb-3">
<label class="form-label" for="file_id">Lampiran Dokumen<?= old('status',$row['status'] ?? 'draft')==='publish' ? ' (wajib untuk terbit)' : ' (opsional untuk draft)' ?></label>
<select id="file_id" class="form-select" name="file_id"><option value="">— Pilih dokumen —</option><?php foreach ($files as $file): ?><option value="<?= (int)$file['id'] ?>" <?= (string)old('file_id',$row['file_id'] ?? '')===(string)$file['id']?'selected':'' ?>><?= esc($file['judul']) ?> (<?= esc($file['mime_type']) ?>)</option><?php endforeach ?></select>
<?php if (!$files): ?><div class="form-text text-warning">Belum ada dokumen terverifikasi di Media Library.</div><?php else: ?><div class="form-text">Pilih dokumen Media Library yang sudah terverifikasi. Lampiran wajib dipilih sebelum status diterbitkan.</div><?php endif ?>
</div>
<?php endif ?>
<?php endif ?>
<div class="mb-3"><label class="form-label" for="slug">Slug (opsional)</label><input id="slug" class="form-control" name="slug" maxlength="255" value="<?= esc(old('slug',$row['slug'] ?? '')) ?>"><div class="form-text">Kosongkan untuk membentuk slug dari judul.</div></div>
<div class="row"><div class="col-md-6 mb-3"><label class="form-label" for="urutan">Urutan Tampil</label><div class="form-text mb-1">Angka lebih kecil tampil lebih dahulu.</div><input id="urutan" class="form-control" type="number" min="0" name="urutan" value="<?= esc(old('urutan',$row['urutan'] ?? 0)) ?>"></div><div class="col-md-6 mb-3"><label class="form-label" for="status">Status</label><select id="status" class="form-select" name="status"><option value="draft" <?= old('status',$row['status'] ?? 'draft')==='draft'?'selected':'' ?>>Draft</option><option value="publish" <?= old('status',$row['status'] ?? 'draft')==='publish'?'selected':'' ?>>Terbit</option></select></div></div>
</div><div class="card-footer d-flex gap-2"><button class="btn btn-primary">Simpan</button><a class="btn btn-outline-secondary" href="<?= site_url('manager/item-konten/'.(int)$object['id']) ?>">Batal</a></div></div></form>
<?= $this->endSection() ?>