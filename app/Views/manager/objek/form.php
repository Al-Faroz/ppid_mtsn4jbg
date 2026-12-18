<?= $this->extend('manager/layout') ?>
<?= $this->section('title') ?><?= empty($row['id']) ? 'Tambah Objek' : 'Ubah Objek' ?><?= $this->endSection() ?>
<?= $this->section('content') ?>
<?php
$editing = isset($row['id']);
$typeId = (string) old('jenis_objek_id', $row['jenis_objek_id'] ?? ($types[0]['id'] ?? ''));
$selectedType = null;
foreach ($types as $type) if ((string) $type['id'] === $typeId) $selectedType = $type;
$savedData = json_decode((string) ($row['data'] ?? '{}'), true) ?: [];
$savedConfig = json_decode((string) ($row['konfigurasi'] ?? '{}'), true) ?: [];
$definition = $typeDefinitions[$selectedType['kode'] ?? ''] ?? ['data' => [], 'config' => []];
$typeLabels = ['teks_kaya'=>'Teks Kaya','gambar_tunggal'=>'Gambar','tombol_cta'=>'Tombol','datatable'=>'Datatable','grafik'=>'Grafik','statistik'=>'Number Card Content','kalender'=>'Kalender'];
$referenceMap = [];
foreach ($references as $reference) $referenceMap[(int) $reference['halaman_id']] = $reference;
$oldReferences = old('referencias');
?>
<div class="mb-4">
    <h4 class="fw-bold mb-1"><?= !$editing ? 'Tambah Objek' : 'Ubah Objek' ?></h4>
    <p class="text-muted mb-0">Isi dan pengaturan disesuaikan dengan jenis Objek. Pilih Halaman tempat Objek ini digunakan.</p>
</div>
<?php if (session('error')): ?><div class="alert alert-danger"><?= esc(session('error')) ?></div><?php endif ?>
<?php if ($usageCount > 0): ?><div class="alert alert-warning">Objek ini dipakai di <?= $usageCount ?> Halaman. Perubahan isi dan konfigurasi akan berdampak ke semua halaman tersebut.</div><?php endif ?>
<form method="post" action="<?= site_url(!$editing ? 'manager/objek' : 'manager/objek/' . $row['id']) ?>" <?= $usageCount > 1 ? 'onsubmit="return confirm(\'Objek ini dipakai di beberapa Halaman. Simpan perubahan untuk semua Halaman?\')"' : '' ?>>
    <?= csrf_field() ?>
    <?php if (!$editing && !empty($returnPageId)): ?><input type="hidden" name="halaman_id" value="<?= (int) $returnPageId ?>"><?php endif ?>
    <div class="card mb-4"><div class="card-body">
        <div class="mb-3"><label for="nama" class="form-label">Nama internal</label><input id="nama" name="nama" class="form-control" maxlength="150" required value="<?= esc(old('nama', $row['nama'] ?? '')) ?>"></div>
        <div class="mb-3"><label for="jenis_objek_id" class="form-label">Jenis Objek</label><select id="jenis_objek_id" name="jenis_objek_id" class="form-select" required <?= !$editing ? '' : 'disabled' ?>>
            <?php foreach ($types as $type): ?><option value="<?= (int) $type['id'] ?>" <?= (string) $type['id'] === $typeId ? 'selected' : '' ?>><?= esc($typeLabels[$type['kode']] ?? $type['nama']) ?></option><?php endforeach ?>
        </select><?php if ($editing): ?><input type="hidden" name="jenis_objek_id" value="<?= (int) $row['jenis_objek_id'] ?>"><?php endif ?><small class="text-muted">Jenis Objek ditetapkan saat objek dibuat agar template dan field tetap konsisten.</small></div>
        <h5 class="mb-3">Konten Objek</h5>
        <?php foreach ($definition['data'] as $key => $kind): $value = old('konten.' . $key, $savedData[$key] ?? ''); $isList = in_array($kind, ['lines','numbers'], true); $value = $isList && is_array($value) ? implode("\n", $value) : $value; ?>
            <div class="mb-3"><label class="form-label" for="konten-<?= esc($key) ?>"><?= esc(ucfirst(str_replace('_',' ',$key))) ?></label>
            <?php if ($kind==='image_file'): ?><select id="konten-<?= esc($key) ?>" class="form-select" name="konten[<?= esc($key) ?>]" required><option value="">Pilih gambar yang sudah tersedia</option><?php foreach ($images as $image): ?><option value="<?= (int)$image['id'] ?>" <?= (string)$value===(string)$image['id']?'selected':'' ?>><?= esc($image['judul']) ?><?= !empty($image['teks_alt'])?' — '.esc($image['teks_alt']):'' ?></option><?php endforeach ?></select><?php if (!$images): ?><small class="text-muted">Belum ada gambar yang diunggah. Unggah gambar melalui pengelolaan media saat Tahap 4D tersedia.</small><?php endif ?>
            <?php elseif (str_starts_with($kind, 'select:')): ?><select id="konten-<?= esc($key) ?>" class="form-select" name="konten[<?= esc($key) ?>]"><?php foreach (explode(',', substr($kind,7)) as $option): ?><option value="<?= esc($option) ?>" <?= (string)$value===$option?'selected':'' ?>><?= esc($option==='bar'?'Batang':($option==='line'?'Garis':($option==='pie'?'Pie':ucfirst($option)))) ?></option><?php endforeach ?></select>
            <?php elseif ($kind==='rich'): ?><textarea id="konten-<?= esc($key) ?>" class="form-control" rows="8" name="konten[<?= esc($key) ?>]" required><?= esc($value) ?></textarea>
            <?php elseif ($isList): ?><textarea id="konten-<?= esc($key) ?>" class="form-control" rows="5" name="konten[<?= esc($key) ?>]" placeholder="Satu nilai per baris" required><?= esc($value) ?></textarea>
            <?php else: ?><input id="konten-<?= esc($key) ?>" class="form-control" type="<?= $kind==='number'?'number':($kind==='url'?'url':'text') ?>" name="konten[<?= esc($key) ?>]" value="<?= esc($value) ?>" <?= in_array($key,['judul','isi','label','url'],true)||($key==='nilai'&&$kind==='number')?'required':'' ?>><?php endif ?></div>
        <?php endforeach ?>
        <h5 class="mb-3">Tampilan & Warna</h5>
        <?php foreach ($definition['config'] as $key => $kind): $value = old('opsi.' . $key, $savedConfig[$key] ?? ''); ?>
            <div class="mb-3"><label class="form-label" for="opsi-<?= esc($key) ?>"><?= esc(ucfirst(str_replace('_',' ',$key))) ?></label>
            <?php if ($kind==='palette'): ?><select id="opsi-<?= esc($key) ?>" class="form-select" name="opsi[<?= esc($key) ?>]"><option value="">Default</option><?php foreach (['forest'=>'Forest Green','emerald'=>'Emerald','teal'=>'Teal','mint'=>'Mint','gold'=>'Gold (aksen)','white'=>'Putih'] as $palette=>$label): ?><option value="<?= $palette ?>" <?= $value===$palette?'selected':'' ?>><?= esc($label) ?></option><?php endforeach ?></select>
            <?php elseif (str_starts_with($kind,'select:')): ?><select id="opsi-<?= esc($key) ?>" class="form-select" name="opsi[<?= esc($key) ?>]"><?php foreach (explode(',',substr($kind,7)) as $option): ?><option value="<?= esc($option) ?>" <?= (string)$value===$option?'selected':'' ?>><?= esc(ucfirst($option)) ?></option><?php endforeach ?></select>
            <?php elseif ($kind==='category'): ?><select id="opsi-<?= esc($key) ?>" class="form-select" name="opsi[<?= esc($key) ?>]"><option value="">Semua Kategori</option><?php foreach ($categories as $category): ?><option value="<?= (int)$category['id'] ?>" <?= (string)$value===(string)$category['id']?'selected':'' ?>><?= esc($category['nama']) ?></option><?php endforeach ?></select>
            <?php elseif ($kind==='year'): ?><select id="opsi-<?= esc($key) ?>" class="form-select" name="opsi[<?= esc($key) ?>]"><option value="">Semua Tahun</option><?php foreach ($years as $year): ?><option value="<?= (int)$year['id'] ?>" <?= (string)$value===(string)$year['id']?'selected':'' ?>><?= (int)$year['tahun'] ?></option><?php endforeach ?></select>
            <?php elseif ($kind==='check'): ?><input type="hidden" name="opsi[<?= esc($key) ?>]" value="0"><div class="form-check"><input id="opsi-<?= esc($key) ?>" class="form-check-input" type="checkbox" name="opsi[<?= esc($key) ?>]" value="1" <?= $value?'checked':'' ?>></div>
            <?php else: ?><input id="opsi-<?= esc($key) ?>" class="form-control" type="<?= $kind==='number'?'number':'text' ?>" name="opsi[<?= esc($key) ?>]" value="<?= esc($value) ?>"><?php endif ?></div>
        <?php endforeach ?>
        <hr>
        <h5>Referensi Halaman</h5>
        <p class="text-muted">Pilih Halaman yang memakai Objek ini. Jenis Konten tidak membatasi pilihan. Urutan diatur pada setiap Halaman.</p>
        <?php if (! $pages): ?><div class="alert alert-light mb-0">Belum ada Halaman dinamis.</div><?php endif ?>
        <div id="reference-pages">
        <?php foreach ($pages as $page): $pageId = (int) $page['id']; $reference = $referenceMap[$pageId] ?? []; $oldRef = is_array($oldReferences) ? ($oldReferences[$pageId] ?? []) : []; $selected = array_key_exists('pilih', $oldRef) ? $oldRef['pilih'] === '1' : isset($reference['id']); ?>
            <div class="reference-page border rounded p-3 mb-3">
                <div class="form-check mb-3"><input class="form-check-input" type="checkbox" value="1" name="referencias[<?= $pageId ?>][pilih]" id="page-<?= $pageId ?>" <?= $selected ? 'checked' : '' ?>><label class="form-check-label fw-semibold" for="page-<?= $pageId ?>"><?= esc($page['judul']) ?> <small class="text-muted">(<?= esc($page['slug']) ?><?= $page['deleted_at'] ? ' · Terhapus' : '' ?>)</small></label></div>
                <div class="row g-3">
                    <div class="col-md-3"><label class="form-label" for="order-<?= $pageId ?>">Urutan</label><input id="order-<?= $pageId ?>" class="form-control" type="number" min="0" max="65535" name="referencias[<?= $pageId ?>][urutan]" value="<?= esc($oldRef['urutan'] ?? $reference['urutan'] ?? 0) ?>"></div>
                    <div class="col-md-3 d-flex align-items-end"><div class="form-check mb-2"><input class="form-check-input" type="checkbox" value="1" name="referencias[<?= $pageId ?>][aktif]" id="reference-active-<?= $pageId ?>" <?= (array_key_exists('aktif', $oldRef) ? $oldRef['aktif'] === '1' : ($reference['aktif'] ?? 1)) ? 'checked' : '' ?>><label class="form-check-label" for="reference-active-<?= $pageId ?>">Referensi aktif</label></div></div>
                    <?php $referenceConfig = json_decode((string) ($reference['konfigurasi_override'] ?? '{}'), true) ?: []; ?>
                    <div class="col-12"><label class="form-label" for="override-<?= $pageId ?>">Label bagian (opsional)</label><input id="override-<?= $pageId ?>" class="form-control" name="referencias[<?= $pageId ?>][label]" value="<?= esc(old('referencias.' . $pageId . '.label', $referenceConfig['label'] ?? '')) ?>" placeholder="Judul bagian di halaman"></div>
                </div>
            </div>
        <?php endforeach ?>
        </div>
        <div class="form-check mb-2"><input class="form-check-input" type="checkbox" value="1" name="aktif" id="aktif" <?= old('aktif', $row['aktif'] ?? 1) ? 'checked' : '' ?>><label class="form-check-label" for="aktif">Aktif</label></div>
        <div class="form-check"><input class="form-check-input" type="checkbox" value="1" name="is_mockup" id="is_mockup" <?= old('is_mockup', $row['is_mockup'] ?? 0) ? 'checked' : '' ?>><label class="form-check-label" for="is_mockup">Belum diverifikasi (mockup)</label></div>
    </div><div class="card-footer d-flex gap-2"><button class="btn btn-primary">Simpan</button><a class="btn btn-outline-secondary" href="<?= site_url('manager/objek') ?>">Batal</a></div></div>
</form>
<?= $this->endSection() ?>


