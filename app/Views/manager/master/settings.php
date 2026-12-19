<?= $this->extend('manager/layout') ?>
<?= $this->section('title') ?>Pengaturan <?= esc($group) ?><?= $this->endSection() ?>
<?= $this->section('content') ?>
<h4 class="fw-bold mb-4">Pengaturan <?= esc(ucfirst($group)) ?></h4>
<?php if(session('message')): ?><div class="alert alert-success"><?= esc(session('message')) ?></div><?php endif ?>
<?php if(session('error')): ?><div class="alert alert-danger"><?= esc(session('error')) ?></div><?php endif ?>
<form method="post" class="card"><div class="card-body row g-3"><?= csrf_field() ?>
<?php foreach($keys as $key): ?><div class="col-md-6"><label class="form-label" for="<?= esc($key) ?>"><?= esc(ucwords(str_replace('_',' ',$key))) ?></label>
<?php if(in_array($key,['drive_album_sources','embed_internal_sources'],true)): ?>
<textarea class="form-control font-monospace" id="<?= esc($key) ?>" name="<?= esc($key) ?>" rows="6"><?= esc((string)$values[$key]) ?></textarea>
<div class="form-text"><?php if($key==='drive_album_sources'): ?>Satu folder per baris: kode|nama|folder_id. Contoh: album_utama|Album Utama|ID_FOLDER_DRIVE. Super Admin dan Operator dapat mengelola sumber. Pastikan folder dibagikan kepada siapa saja yang memiliki link dengan izin Viewer (anyone: reader); foto publik muncul otomatis setelah sinkronisasi.<?php else: ?>Satu sumber per baris: kode|nama|https://subdomain.example|/path-awalan. Hanya origin HTTPS dan path yang diizinkan; jangan masukkan URL halaman lengkap.<?php endif ?></div>
<?php elseif($key==='landing_slot_order'): ?>
<textarea class="form-control font-monospace" id="<?= esc($key) ?>" name="<?= esc($key) ?>" rows="6"><?= esc((string)$values[$key]) ?></textarea>
<div class="form-text">Satu kode slot per baris. Urutan baris menentukan urutan tampilan. Slot hero wajib berada di baris pertama. Kode yang tersedia: hero, layanan, berita, statistik, kontak. Hapus baris untuk menyembunyikan slot; jangan mengulang kode.</div>
<?php elseif($key==='sapa_url_sumber'): ?><input class="form-control" type="url" id="<?= esc($key) ?>" name="<?= esc($key) ?>" value="<?= esc((string)$values[$key]) ?>" placeholder="Kosongkan untuk memakai endpoint SAPA bawaan"><div class="form-text">Hanya endpoint HTTPS Google Apps Script yang digunakan. Statistik agregat saja yang diambil; isi ulasan individual tidak disimpan.</div>
<?php elseif(str_contains($key,'teks') || str_contains($key,'deskripsi') || $key==='alamat'): ?><textarea class="form-control" id="<?= esc($key) ?>" name="<?= esc($key) ?>" rows="3"><?= esc((string)$values[$key]) ?></textarea>
<?php elseif(str_starts_with($key,'tampil_') || str_ends_with($key,'_aktif') || in_array($key,['cari_aktif','cari_cakupan_wp'],true)): ?><select class="form-select" id="<?= esc($key) ?>" name="<?= esc($key) ?>"><option value="1" <?= $values[$key]?'selected':'' ?>>Ya</option><option value="0" <?= !$values[$key]?'selected':'' ?>>Tidak</option></select><?php if($key==='sapa_jadwal_aktif'): ?><div class="form-text">Aktifkan agar perintah terjadwal sapa:sync memperbarui cache. Jadwalkan perintah CLI setiap 30 menit di server atau Windows Task Scheduler.</div><?php endif ?>
<?php elseif(in_array($key,['wp_ttl','wp_timeout','wp_jumlah_beranda','sapa_timeout','sapa_ttl'],true)): ?><input class="form-control" type="number" id="<?= esc($key) ?>" name="<?= esc($key) ?>" value="<?= esc((string)$values[$key]) ?>" min="<?= in_array($key,['wp_ttl','sapa_ttl'],true)?0:1 ?>" max="<?= in_array($key,['wp_ttl','sapa_ttl'],true)?86400:($key==='wp_jumlah_beranda'?24:60) ?>" required>
<?php elseif($key==='wp_base_url'): ?><input class="form-control" type="url" id="<?= esc($key) ?>" name="<?= esc($key) ?>" value="<?= esc((string)$values[$key]) ?>" placeholder="Kosongkan untuk https://matsafour.mtsn4jombang.sch.id"><div class="form-text">Sumber berita publik Matsafour. CMS hanya mengambil artikel terbit melalui REST API dan menyimpan cache lokal.</div>
<?php else: ?><input class="form-control" id="<?= esc($key) ?>" name="<?= esc($key) ?>" value="<?= esc((string)$values[$key]) ?>" <?= str_contains($key,'url')?'type="url"':'type="text"' ?>><?php endif ?>
</div><?php endforeach ?>
<div class="col-12"><button class="btn btn-primary">Simpan Pengaturan</button></div></div></form>
<?= $this->endSection() ?>
