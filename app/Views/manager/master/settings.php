<?= $this->extend('manager/layout') ?>
<?= $this->section('title') ?>Pengaturan <?= esc($group) ?><?= $this->endSection() ?>
<?= $this->section('content') ?>
<?php
$canEdit = (bool) ($canEdit ?? false);
$canEditDriveSources = (bool) ($canEditDriveSources ?? false);
$canEditEmbedSources = (bool) ($canEditEmbedSources ?? false);
$locked = $canEdit ? '' : 'disabled';
?>
<h4 class="fw-bold mb-4">Pengaturan <?= esc(strtoupper($group)) ?></h4>
<?php if (session('message')): ?><div class="alert alert-success"><?= esc(session('message')) ?></div><?php endif ?>
<?php if (session('error')): ?><div class="alert alert-danger"><?= esc(session('error')) ?></div><?php endif ?>

<?php if ($group === 'landing'): ?>
<?php
$slides = \App\Libraries\LandingHeroSlides::decode($values['landing_hero_slides'] ?? null);
$background = (string) ($values['landing_hero_background'] ?? '');
?>
<div class="alert alert-info">Kelola Hero Landing Page di sini. Background tetap dipakai semua slide; konten slide dan dua tombol dapat diubah tanpa mengedit kode. Jika konten belum tersedia, Hero menampilkan empty state. Tambahkan slide hanya setelah naskah dan tujuan tombol terverifikasi.</div>
<form method="post" class="card">
<div class="card-body">
<?= csrf_field() ?>
<div class="mb-4">
<label class="form-label" for="landing_hero_background">Background Hero — Media Library</label>
<select class="form-select" id="landing_hero_background" name="landing_hero_background">
<option value="">Gunakan latar warna/gradient bawaan</option>
<?php foreach (($mediaFiles ?? []) as $media): ?>
<option value="/media/<?= (int) $media['id'] ?>" <?= $background === '/media/'.(int)$media['id'] ? 'selected' : '' ?>><?= esc($media['judul']) ?><?= $media['teks_alt'] ? ' — '.esc($media['teks_alt']) : '' ?></option>
<?php endforeach ?>
</select>
<div class="form-text">Unggah foto terlebih dahulu di <a href="<?= site_url('manager/media') ?>" target="_blank" rel="noopener">Media Library</a>, lalu pilih di sini. Foto ini tetap sama saat slide berganti.</div>
</div>
<div class="mb-3">
<label class="form-label" for="landing_hero_autoplay">Interval pergantian otomatis</label>
<select class="form-select" id="landing_hero_autoplay" name="landing_hero_autoplay">
<?php foreach ([0=>'Nonaktif',5=>'5 detik',6=>'6 detik',7=>'7 detik',8=>'8 detik',10=>'10 detik',12=>'12 detik',15=>'15 detik',20=>'20 detik'] as $seconds=>$label): ?>
<option value="<?= $seconds ?>" <?= (int)($values['landing_hero_autoplay'] ?? 7)===$seconds?'selected':'' ?>><?= esc($label) ?></option>
<?php endforeach ?>
</select>
</div>
<div class="d-flex justify-content-between align-items-center mb-3"><h5 class="mb-0">Konten slide Hero</h5><button type="button" class="btn btn-sm btn-outline-primary" id="landing-add-slide">＋ Tambah slide</button></div>
<div id="landing-empty-slides" class="alert alert-secondary" <?= $slides !== [] ? 'hidden' : '' ?>>Belum ada konten Hero. Tambahkan slide setelah judul, deskripsi, dan tujuan tombol siap digunakan.</div>
<div id="landing-slides" class="d-grid gap-3">
<?php foreach ($slides as $i=>$slide): ?>
<div class="border rounded p-3 landing-slide">
<div class="d-flex justify-content-between align-items-center mb-3"><strong>Slide <?= (int)$i+1 ?></strong><button type="button" class="btn btn-sm btn-outline-danger landing-remove-slide">Hapus</button></div>
<div class="mb-2"><label class="form-label">Judul pesan</label><input class="form-control" name="slide_judul[]" maxlength="160" required value="<?= esc($slide['judul'] ?? '') ?>"></div>
<div class="mb-3"><label class="form-label">Deskripsi</label><textarea class="form-control" name="slide_deskripsi[]" rows="3" maxlength="500" required><?= esc($slide['deskripsi'] ?? '') ?></textarea></div>
<div class="row g-3">
<div class="col-md-6"><label class="form-label">Tombol Portal Utama — label</label><input class="form-control" name="slide_portal_label[]" maxlength="80" required value="<?= esc($slide['portal_label'] ?? '') ?>"></div>
<div class="col-md-6"><label class="form-label">Tombol Portal Utama — URL</label><input class="form-control" name="slide_portal_url[]" required value="<?= esc($slide['portal_url'] ?? '') ?>"></div>
<div class="col-md-6"><label class="form-label">Tombol Manajemen — label</label><input class="form-control" name="slide_manajemen_label[]" maxlength="80" required value="<?= esc($slide['manajemen_label'] ?? '') ?>"></div>
<div class="col-md-6"><label class="form-label">Tombol Manajemen — URL</label><input class="form-control" name="slide_manajemen_url[]" required value="<?= esc($slide['manajemen_url'] ?? '') ?>"></div>
</div>
</div>
<?php endforeach ?>
</div>
<div class="mt-4"><button class="btn btn-primary" type="submit">Simpan Pengaturan Hero</button></div>
</div></form>
<template id="landing-slide-template"><div class="border rounded p-3 landing-slide"><div class="d-flex justify-content-between align-items-center mb-3"><strong>Slide baru</strong><button type="button" class="btn btn-sm btn-outline-danger landing-remove-slide">Hapus</button></div><div class="mb-2"><label class="form-label">Judul pesan</label><input class="form-control" name="slide_judul[]" maxlength="160" required></div><div class="mb-3"><label class="form-label">Deskripsi</label><textarea class="form-control" name="slide_deskripsi[]" rows="3" maxlength="500" required></textarea></div><div class="row g-3"><div class="col-md-6"><label class="form-label">Tombol Portal Utama — label</label><input class="form-control" name="slide_portal_label[]" value="" required></div><div class="col-md-6"><label class="form-label">Tombol Portal Utama — URL</label><input class="form-control" name="slide_portal_url[]" value="" required></div><div class="col-md-6"><label class="form-label">Tombol Manajemen — label</label><input class="form-control" name="slide_manajemen_label[]" value="" required></div><div class="col-md-6"><label class="form-label">Tombol Manajemen — URL</label><input class="form-control" name="slide_manajemen_url[]" value="" required></div></div></div></template>
<script>
(function(){const list=document.getElementById('landing-slides');if(!list)return;const empty=document.getElementById('landing-empty-slides');const renumber=()=>{list.querySelectorAll('.landing-slide').forEach((el,i)=>{el.querySelector('strong').textContent='Slide '+(i+1);});if(empty)empty.hidden=list.children.length!==0;};document.getElementById('landing-add-slide').addEventListener('click',()=>{if(list.children.length>=8)return;list.appendChild(document.getElementById('landing-slide-template').content.cloneNode(true));renumber();});list.addEventListener('click',e=>{if(e.target.closest('.landing-remove-slide')){e.target.closest('.landing-slide').remove();renumber();}});renumber();})();
</script>
<?php else: ?>
<?php if (in_array($group, ['wp', 'sapa'], true)): ?>
<?php $latestSync = $syncStatus['latest'] ?? null; $lastSuccess = $syncStatus['success'] ?? null; ?>
<div class="card mb-3"><div class="card-body d-flex flex-wrap align-items-center justify-content-between gap-3">
    <div><h6 class="mb-2">Status sinkronisasi terakhir</h6>
        <div class="small text-muted">Berhasil terakhir: <?= esc($lastSuccess['created_at'] ?? 'Belum pernah') ?></div>
        <?php if ($latestSync): ?><div class="small mt-1">Percobaan terbaru: <?= esc($latestSync['created_at'] ?? '-') ?> · <span class="<?= ($latestSync['status'] ?? '') === 'sukses' ? 'text-success' : 'text-danger' ?> fw-semibold"><?= esc(strtoupper((string) $latestSync['status'])) ?></span></div>
            <?php if (($latestSync['status'] ?? '') === 'gagal' && !empty($latestSync['pesan'])): ?><div class="small text-danger mt-1"><?= esc($latestSync['pesan']) ?></div><?php endif ?>
        <?php else: ?><div class="small mt-1">Belum ada riwayat sinkronisasi.</div><?php endif ?>
    </div>
    <div class="small text-muted">Data publik hanya dibaca dari snapshot lokal.</div>
</div></div>
<div class="card mb-4"><div class="card-body d-flex flex-wrap align-items-center justify-content-between gap-3">
    <div><h5 class="mb-1">Sinkronisasi <?= $group === 'wp' ? 'WordPress Matsafour' : 'SAPA' ?></h5>
    <p class="text-muted mb-0">Ambil data terbaru dan perbarui snapshot lokal yang dibaca Landing Page.</p></div>
    <form method="post" action="<?= site_url('manager/master/sync/' . $group) ?>"><?= csrf_field() ?><button class="btn btn-primary" type="submit">Sinkronkan Sekarang</button></form>
</div></div>
<?php if ($group === 'wp'): ?>
<div class="card mb-4">
    <div class="card-header"><strong>Gambar berita WordPress</strong></div>
    <div class="card-body">
        <p class="small text-muted">Pilih gambar pengganti dari Media Library untuk setiap artikel. Pilihan ini tetap tersimpan saat sinkronisasi berikutnya dan dapat dikembalikan ke gambar asli WordPress.</p>
        <?php if (empty($wpPosts)): ?><div class="text-muted">Belum ada artikel di cache. Jalankan sinkronisasi terlebih dahulu.</div><?php else: ?>
        <div class="table-responsive"><table class="table align-middle">
            <thead><tr><th>Artikel</th><th>Gambar saat ini</th><th>Gambar lokal</th><th>Aksi</th></tr></thead>
            <tbody><?php foreach ($wpPosts as $post): ?>
            <tr>
                <td style="min-width:220px"><strong><?= esc($post['judul']) ?></strong><div class="small text-muted"><?= esc($post['tanggal_terbit'] ?? '') ?></div></td>
                <td class="small"><?= !empty($post['gambar_path_lokal']) ? 'Media Library' : (!empty($post['gambar_url_asli']) ? 'WordPress' : 'Tidak ada') ?></td>
                <td style="min-width:240px">
                    <form method="post" action="<?= site_url('manager/master/wp-image/' . (int) $post['wp_id']) ?>" class="d-flex gap-2 align-items-center">
                        <?= csrf_field() ?>
                        <select class="form-select form-select-sm" name="gambar_path_lokal">
                            <option value="">Gunakan gambar asli WordPress</option>
                            <?php foreach ($mediaFiles as $media): ?>
                            <option value="/media/<?= (int) $media['id'] ?>" <?= ($post['gambar_path_lokal'] ?? '') === '/media/' . (int) $media['id'] ? 'selected' : '' ?>><?= esc($media['judul']) ?></option>
                            <?php endforeach ?>
                        </select>
                        <button class="btn btn-sm btn-primary" type="submit">Simpan</button>
                    </form>
                </td>
                <td><a class="btn btn-sm btn-outline-secondary" href="<?= site_url('manager/media') ?>" target="_blank" rel="noopener">Media Library</a></td>
            </tr>
            <?php endforeach ?></tbody>
        </table></div>
        <?php endif ?>
    </div>
</div>
<?php endif ?>
<?php endif ?>

<form method="post" class="card">
<div class="card-body row g-3">
<?= csrf_field() ?>
<?php foreach ($keys as $key): ?>
<div class="col-md-6">
<label class="form-label" for="<?= esc($key) ?>"><?= esc(ucwords(str_replace('_', ' ', $key))) ?></label>
<?php if (in_array($key, ['logo_path', 'favicon_path'], true)): ?>
<?php
$isFavicon = $key === 'favicon_path';
$currentAsset = (string) ($values[$key] ?? '');
?>
<div class="d-flex align-items-center gap-3 mb-2">
    <div class="border rounded bg-light d-flex align-items-center justify-content-center p-2" style="width:<?= $isFavicon ? '56px' : '88px' ?>;height:<?= $isFavicon ? '56px' : '64px' ?>;flex:0 0 auto">
        <?php if ($currentAsset !== ''): ?><img src="<?= esc(site_url(ltrim($currentAsset, '/')), 'attr') ?>" alt="Pratinjau <?= $isFavicon ? 'favicon' : 'logo' ?>" style="max-width:100%;max-height:100%;object-fit:contain"><?php else: ?><span class="text-muted small"><?= $isFavicon ? 'ICO' : 'Logo' ?></span><?php endif ?>
    </div>
    <div class="small text-muted"><?= $isFavicon ? 'Ikon tab browser dan bookmark.' : 'Identitas madrasah pada header website dan dashboard.' ?></div>
</div>
<select class="form-select" id="<?= esc($key) ?>" name="<?= esc($key) ?>" <?= $locked ?>>
<option value=""> <?= $isFavicon ? 'Gunakan favicon bawaan' : 'Gunakan monogram nama situs' ?> </option>
<?php foreach (($mediaFiles ?? []) as $media): ?>
<?php if (!$isFavicon || ($media['mime_type'] ?? '') === 'image/png'): ?>
<option value="/media/<?= (int)$media['id'] ?>" <?= $currentAsset === '/media/'.(int)$media['id'] ? 'selected' : '' ?>><?= esc($media['judul']) ?> (<?= esc($media['mime_type'] ?? 'gambar') ?>)</option>
<?php endif ?>
<?php endforeach ?>
</select>
<div class="form-text">Unggah aset melalui <a href="<?= site_url('manager/media') ?>" target="_blank" rel="noopener">Media Library</a>, lalu pilih di sini. <?= $isFavicon ? 'Gunakan PNG persegi 32×32 atau 48×48.' : 'Logo mendukung JPEG, PNG, GIF, dan WebP. Favicon hanya PNG.' ?></div>
<?php elseif ($key === 'seo_og_default'): ?>
<?php
$currentOg = (string) ($values[$key] ?? '');
$currentOgIsMedia = preg_match('~^/media/[1-9][0-9]*$~D', $currentOg) === 1;
$currentOgPreview = $currentOg !== '' ? (str_starts_with($currentOg, '/media/') ? site_url(ltrim($currentOg, '/')) : $currentOg) : '';
?>
<div class="d-flex flex-wrap align-items-start gap-3 mb-2">
    <div class="border rounded bg-light d-flex align-items-center justify-content-center p-2" style="width:180px;height:100px;flex:0 0 auto">
        <img id="seo-og-preview" src="<?= esc($currentOgPreview, 'attr') ?>" alt="Pratinjau gambar social sharing" style="max-width:100%;max-height:100%;object-fit:contain;<?= $currentOgPreview === '' ? 'display:none;' : '' ?>">
        <span id="seo-og-empty" class="small text-muted" <?= $currentOgPreview !== '' ? 'hidden' : '' ?>>Belum memilih gambar</span>
    </div>
    <div class="flex-grow-1" style="min-width:260px">
        <label class="form-label" for="seo-og-default-picker">Pilih gambar dari Media Library</label>
        <select class="form-select" id="seo-og-default-picker" name="seo_og_media" <?= $locked ?>>
            <option value="">Gunakan gambar preview bawaan</option>
            <?php foreach (($mediaFiles ?? []) as $media): ?>
            <option value="/media/<?= (int) $media['id'] ?>" <?= $currentOg === '/media/'.(int)$media['id'] ? 'selected' : '' ?>><?= esc($media['judul']) ?> (<?= esc($media['mime_type'] ?? 'gambar') ?>)</option>
            <?php endforeach ?>
        </select>
        <div class="form-text">Pilih gambar yang akan tampil saat tautan dibagikan ke WhatsApp, Facebook, dan platform lain.</div>
        <div class="mt-2"><a class="btn btn-sm btn-outline-secondary" href="<?= site_url('manager/media') ?>" target="_blank" rel="noopener">Buka Media Library</a></div>
    </div>
</div>
<div class="mt-2">
    <label class="form-label" for="seo-og-external">Atau gunakan URL gambar eksternal (HTTP/HTTPS)</label>
    <input class="form-control" type="url" id="seo-og-external" name="seo_og_external" placeholder="https://contoh.sch.id/gambar-preview.jpg" value="<?= $currentOg !== '' && !$currentOgIsMedia ? esc($currentOg) : '' ?>" <?= $locked ?>>
    <div class="form-text">Gunakan gambar rasio 1200 × 630 agar preview social sharing tampil optimal. Pilihan Media Library tetap menjadi cara yang disarankan.</div>
</div>
<input type="hidden" id="seo_og_default" value="<?= esc($currentOg) ?>">
<script>
(function () {
    const picker = document.getElementById('seo-og-default-picker');
    const external = document.getElementById('seo-og-external');
    const hidden = document.getElementById('seo_og_default');
    const preview = document.getElementById('seo-og-preview');
    const empty = document.getElementById('seo-og-empty');
    if (!picker || !external || !hidden || !preview || !empty) return;
    const update = () => {
        const value = external.value.trim() || picker.value;
        hidden.value = value;
        if (!value) {
            preview.removeAttribute('src');
            preview.style.display = 'none';
            empty.hidden = false;
            return;
        }
        preview.src = value.startsWith('/media/') ? '<?= esc(rtrim(site_url(), '/'), 'js') ?>' + value : value;
        preview.style.display = '';
        empty.hidden = true;
    };
    picker.addEventListener('change', () => { if (picker.value) external.value = ''; update(); });
    external.addEventListener('input', () => { if (external.value.trim()) picker.value = ''; update(); });
    preview.addEventListener('error', () => { preview.style.display = 'none'; empty.hidden = false; });
    update();
})();
</script>
<?php elseif (in_array($key, ['drive_album_sources', 'embed_internal_sources'], true)): ?>
<?php $sourceLocked = $key === 'drive_album_sources' ? ($canEditDriveSources ? '' : 'disabled') : ($canEditEmbedSources ? '' : 'disabled'); ?>
<textarea class="form-control font-monospace" id="<?= esc($key) ?>" name="<?= esc($key) ?>" rows="6" <?= $sourceLocked ?>><?= esc((string) $values[$key]) ?></textarea>
<div class="form-text"><?php if ($key === 'drive_album_sources'): ?>Satu folder per baris: kode|nama|folder_id. Super Admin dan Operator dapat mengelola sumber. Folder harus dibagikan kepada siapa saja yang memiliki link dengan izin Viewer (anyone: reader); foto publik tersedia setelah sinkronisasi.<?php else: ?>Satu sumber per baris: kode|nama|https://subdomain.example|/path-awalan. Hanya origin HTTPS dan path yang diizinkan. <?php if (!$canEditEmbedSources): ?><strong>Hanya Super Admin yang dapat mengubah allowlist Embed Internal.</strong><?php endif ?><?php endif ?></div>
<?php elseif ($key === 'sapa_url_sumber'): ?>
<input class="form-control" type="url" id="<?= esc($key) ?>" name="<?= esc($key) ?>" value="<?= esc((string) $values[$key]) ?>" placeholder="Kosongkan untuk memakai endpoint SAPA bawaan" <?= $locked ?>>
<div class="form-text">Endpoint HTTPS Google Apps Script. Hanya data publik SAPA yang disinkronkan.</div>
<?php elseif (str_contains($key, 'teks') || str_contains($key, 'deskripsi') || $key === 'alamat'): ?>
<textarea class="form-control" id="<?= esc($key) ?>" name="<?= esc($key) ?>" rows="3" <?= $locked ?>><?= esc((string) $values[$key]) ?></textarea>
<?php elseif (str_starts_with($key, 'tampil_') || str_ends_with($key, '_aktif') || in_array($key, ['cari_aktif', 'cari_cakupan_wp'], true)): ?>
<select class="form-select" id="<?= esc($key) ?>" name="<?= esc($key) ?>" <?= $locked ?>><option value="1" <?= $values[$key] ? 'selected' : '' ?>>Ya</option><option value="0" <?= ! $values[$key] ? 'selected' : '' ?>>Tidak</option></select>
<?php if ($key === 'sapa_jadwal_aktif'): ?><div class="form-text">Jika diaktifkan, perintah CLI sapa:sync dapat dijadwalkan di server atau Windows Task Scheduler.</div><?php endif ?>
<?php elseif (in_array($key, ['wp_ttl', 'wp_timeout', 'wp_jumlah_beranda', 'sapa_timeout', 'sapa_ttl'], true)): ?>
<input class="form-control" type="number" id="<?= esc($key) ?>" name="<?= esc($key) ?>" value="<?= esc((string) $values[$key]) ?>" min="<?= in_array($key, ['wp_ttl', 'sapa_ttl'], true) ? 0 : 1 ?>" max="<?= in_array($key, ['wp_ttl', 'sapa_ttl'], true) ? 86400 : ($key === 'wp_jumlah_beranda' ? 24 : 60) ?>" required <?= $locked ?>>
<?php elseif ($key === 'wp_base_url'): ?>
<input class="form-control" type="url" id="<?= esc($key) ?>" name="<?= esc($key) ?>" value="<?= esc((string) $values[$key]) ?>" placeholder="Kosongkan untuk https://matsafour.mtsn4jombang.sch.id" <?= $locked ?>>
<div class="form-text">Artikel publik Matsafour. Jumlah posting di Landing Page mengikuti pengaturan di atas; seluruh kategori disertakan.</div>
<?php else: ?>
<input class="form-control" id="<?= esc($key) ?>" name="<?= esc($key) ?>" value="<?= esc((string) $values[$key]) ?>" <?= str_contains($key, 'url') ? 'type="url"' : 'type="text"' ?> <?= $locked ?>>
<?php endif ?>
</div>
<?php endforeach ?>
<?php if ($canEdit): ?><div class="col-12"><button class="btn btn-primary" type="submit">Simpan Pengaturan</button></div>
<?php else: ?><div class="col-12"><p class="text-muted mb-0">Pengaturan sumber hanya dapat diubah Super Admin. Operator dapat menjalankan sinkronisasi menggunakan tombol di atas.</p></div><?php endif ?>
</div>
</form>
<?php endif ?>
<?= $this->endSection() ?>