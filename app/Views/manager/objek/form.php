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
$registryDefaults = json_decode((string) ($selectedType['konfigurasi_default'] ?? '{}'), true);
if (!is_array($registryDefaults)) $registryDefaults = [];
$savedConfig = array_replace($registryDefaults, $savedConfig);
$definition = $typeDefinitions[$selectedType['kode'] ?? ''] ?? ['data' => [], 'config' => []];
$datasetOptionLabels = ['wordpress.berita'=>'WordPress — Artikel publik Matsafour','sapa.overview'=>'SAPA — Panel ringkasan layanan','sapa.jumlah_ulasan'=>'SAPA — Total ulasan','sapa.rata_ulasan'=>'SAPA — Rata-rata penilaian','sapa.ulasan_bintang_1'=>'SAPA — Ulasan bintang 1','sapa.ulasan_bintang_2'=>'SAPA — Ulasan bintang 2','sapa.ulasan_bintang_3'=>'SAPA — Ulasan bintang 3','sapa.ulasan_bintang_4'=>'SAPA — Ulasan bintang 4','sapa.ulasan_bintang_5'=>'SAPA — Ulasan bintang 5'];
$fieldLabels = ['dataset_sumber'=>'Sumber data Datatable','dataset_kode'=>'Sumber data Statistik','legenda'=>'Keterangan seri (opsional)','url'=>'Tujuan tombol','teks_aksesibilitas'=>'Teks aksesibilitas','judul_tabel'=>'Judul tabel (opsional)','pengantar'=>'Pengantar tabel (opsional)','label'=>($selectedType['kode'] ?? '') === 'statistik' ? 'Nama Statistik' : 'Teks Tombol','nilai'=>'Nilai Statistik','satuan'=>'Satuan (opsional)','keterangan'=>'Keterangan (opsional)'];
$typeLabels = ['tombol_cta'=>'Button CTA','datatable'=>'Datatable','grafik'=>'Grafik','statistik'=>'Statistik','kalender'=>'Kalender','album_foto_drive'=>'Album Foto Google Drive','embed_internal'=>'Embed Internal','embed_html'=>'Embed HTML'];
$returnPageId = $returnPageId ?? null;
?>
<div class="mb-4">
    <div class="text-muted small mb-1"><?php if (!$editing && !empty($returnPageId)): ?><a href="<?= site_url('manager/halaman/' . (int) $returnPageId . '/editor') ?>">Page Editor</a> / Buat instance<?php else: ?><a href="<?= site_url('manager/objek') ?>">Library Objek</a> / <?= $editing ? 'Edit instance' : 'Buat instance' ?><?php endif ?></div>
    <h4 class="fw-bold mb-1"><?= !$editing ? (!empty($returnPageId) ? 'Buat dan Tambahkan Objek' : 'Buat Instance Objek') : 'Ubah Instance Objek' ?></h4>
    <?php if (!$editing && !empty($returnPageId)): ?><p class="text-muted mb-0">Instance yang disimpan langsung dipasang sebagai blok pada halaman tujuan dan tetap tersimpan di Library untuk digunakan kembali.</p><?php elseif (!$editing): ?><p class="text-muted mb-0">Buat instance reusable di Library. Penempatan ke halaman dilakukan melalui Page Editor.</p><?php else: ?><p class="text-muted mb-0">Perubahan instance reusable akan berlaku pada seluruh halaman yang menggunakannya.</p><?php endif ?>
</div>
<?php if (session('message')): ?><div class="alert alert-success"><?= esc(session('message')) ?></div><?php endif ?>
<?php if (session('error')): ?><div class="alert alert-danger"><?= esc(session('error')) ?></div><?php endif ?>
<?php if (($selectedType['kode'] ?? '') === 'album_foto_drive' && !empty($row['id'])): ?>
<?php $albumStatus = $albumStatus ?? ['last_sync' => null, 'photo_count' => 0]; $lastSync = $albumStatus['last_sync'] ?? null; ?>
<div class="card mb-4"><div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
<div><h5 class="mb-1">Sinkronisasi Google Drive</h5>
<p class="text-muted mb-1">Foto publik pada folder sumber ditampilkan otomatis tanpa persetujuan foto satu per satu.</p>
<div class="small">Foto tersedia: <strong><?= (int) ($albumStatus['photo_count'] ?? 0) ?></strong>
<?php if ($lastSync): ?> · Sinkronisasi terakhir: <strong><?= esc($lastSync['created_at']) ?></strong> · Status: <strong><?= esc($lastSync['status'] === 'sukses' ? 'Berhasil' : 'Gagal') ?></strong><?php else: ?> · Belum pernah disinkronkan<?php endif ?>
</div>
<?php if ($lastSync && $lastSync['status'] === 'gagal' && !empty($lastSync['pesan'])): ?><div class="small text-danger mt-1"><?= esc($lastSync['pesan']) ?></div><?php endif ?>
</div>
<form method="post" action="<?= site_url('manager/objek/' . (int) $row['id'] . '/sync-album') ?>"><?= csrf_field() ?><button type="submit" class="btn btn-outline-primary" onclick="return confirm('Sinkronkan ulang daftar foto dari folder Google Drive yang dipilih?')">Sinkronkan Sekarang</button></form>
</div></div>
<?php endif ?>
<?php $referenceCount = $referenceCount ?? 0; ?>
<?php if ($usageCount > 0 || $referenceCount > 0 || $itemUsageCount > 0): ?>
<div class="alert alert-warning">
    <strong>Dampak perubahan instance reusable</strong>
    <p class="mb-2">Objek ini digunakan aktif pada <?= (int) $usageCount ?> halaman, masih memiliki referensi tersimpan pada <?= (int) $referenceCount ?> halaman (termasuk blok nonaktif dan terhapus), dan direferensikan oleh <?= (int) $itemUsageCount ?> item konten. Perubahan isi/konfigurasi akan memengaruhi seluruh referensi tersebut saat aktif atau dipulihkan.</p>
    <?php if (!empty($affectedPages)): ?>
        <ul class="mb-0">
            <?php foreach ($affectedPages as $affectedPage): ?>
                <li>
                    <?= esc($affectedPage['judul']) ?>
                    <span class="text-muted">
                        (/<?= esc($affectedPage['slug']) ?><?= $affectedPage['deleted_at'] ? ' · halaman terhapus' : '' ?>;
                        <?= (int) $affectedPage['blok_aktif'] ?> blok aktif,
                        <?= (int) $affectedPage['blok_nonaktif'] ?> blok nonaktif,
                        <?= (int) $affectedPage['blok_terhapus'] ?> blok terhapus)
                    </span>
                </li>
            <?php endforeach ?>
        </ul>
    <?php endif ?>
</div>
<?php endif ?>
<?php if (($selectedType['kode'] ?? '') === 'embed_html' && !empty($row['id'])): ?>
<?php $htmlMeta = is_array($savedData['file_html'] ?? null) ? $savedData['file_html'] : []; ?>
<div class="card mb-4"><div class="card-body">
    <h5 class="mb-1">File HTML Mandiri</h5>
    <?php if (($htmlMeta['status'] ?? '') === 'active'): ?>
        <p class="text-muted mb-2">File aktif: <strong><?= esc($htmlMeta['filename'] ?? '-') ?></strong> · <?= number_format((int) ($htmlMeta['bytes'] ?? 0)) ?> byte · Diunggah <?= esc($htmlMeta['installed_at'] ?? '-') ?></p>
        <p class="small mb-3">Checksum SHA-256: <code><?= esc($htmlMeta['checksum'] ?? '-') ?></code></p>
        <a class="btn btn-sm btn-outline-secondary mb-3" href="<?= esc(site_url('manager/objek/' . (int) $row['id'] . '/embed-html/preview')) ?>" target="_blank" rel="noopener">Pratinjau HTML</a>
    <?php else: ?>
        <p class="text-muted">Belum ada file HTML. Objek tidak menampilkan konten contoh atau simulasi.</p>
    <?php endif ?>
    <form method="post" enctype="multipart/form-data" action="<?= site_url('manager/objek/' . (int) $row['id'] . '/embed-html') ?>">
        <?= csrf_field() ?>
        <label class="form-label" for="file_html">Unggah satu file HTML</label>
        <input class="form-control mb-2" type="file" id="file_html" name="file_html" accept=".html,text/html" required>
        <div class="form-text mb-3">Hanya satu file .html, maksimal 5 MB. CSS/JavaScript inline didukung. Library CDN tepercaya (jsDelivr, cdnjs, unpkg, Bootstrap, Tailwind, dan Google Fonts) dapat dimuat melalui HTTPS. API/koneksi jaringan, formulir, plugin, dan navigasi dari dokumen tetap diblokir.</div>
        <button class="btn btn-primary" type="submit" onclick="return confirm('Unggah dan aktifkan file HTML ini?')">Unggah / Perbarui HTML</button>
    </form>
</div></div>
<?php endif ?>
<form method="post" action="<?= site_url(!$editing ? 'manager/objek' : 'manager/objek/' . $row['id']) ?>" <?= ($usageCount > 0 || $referenceCount > 0 || $itemUsageCount > 0) ? 'onsubmit="return confirm(\'Perubahan akan berdampak pada seluruh pemakaian dan referensi tersimpan Objek. Lanjutkan?\')"' : '' ?>>
    <?= csrf_field() ?>
    <?php if (!$editing && !empty($returnPageId)): ?><input type="hidden" name="halaman_id" value="<?= (int) $returnPageId ?>"><?php endif ?>
    <div class="card mb-4"><div class="card-body">
        <div class="mb-3"><label for="nama" class="form-label">Nama internal</label><input id="nama" name="nama" class="form-control" maxlength="150" required value="<?= esc(old('nama', $row['nama'] ?? '')) ?>" placeholder="Contoh: Statistik Peserta Didik"><div class="form-text">Nama ini hanya untuk mengenali Objek di Library, bukan judul yang tampil di website.</div></div>
        <div class="mb-3"><label for="jenis_objek_id" class="form-label">Jenis Objek</label><select id="jenis_objek_id" name="jenis_objek_id" class="form-select" required <?= !$editing ? '' : 'disabled' ?>>
            <?php foreach ($types as $type): ?><option value="<?= (int) $type['id'] ?>" <?= (string) $type['id'] === $typeId ? 'selected' : '' ?>><?= esc($typeLabels[$type['kode']] ?? $type['nama']) ?></option><?php endforeach ?>
        </select><?php if ($editing): ?><input type="hidden" name="jenis_objek_id" value="<?= (int) $row['jenis_objek_id'] ?>"><?php endif ?><small class="text-muted">Jenis Objek ditetapkan saat objek dibuat agar template dan field tetap konsisten.</small></div>
        <h5 class="mb-3">Konten Objek</h5>
        <?php
$graphLabels = old('konten.label', $savedData['label'] ?? ['']);
$graphValues = old('konten.nilai', $savedData['nilai'] ?? ['']);
if (!is_array($graphLabels)) $graphLabels = [''];
if (!is_array($graphValues)) $graphValues = [''];
$graphRows = max(count($graphLabels), count($graphValues), 1);
foreach ($definition['data'] as $key => $kind):
if (($selectedType['kode'] ?? '') === 'grafik' && in_array($key, ['label', 'nilai'], true)) {
    if ($key === 'label') { ?>
    <div class="mb-3"><label class="form-label">Data Grafik</label>
      <div class="form-text mb-2">Isi kategori dan nilainya pada baris yang sama.</div>
      <div id="grafik-rows">
      <?php for ($i=0; $i<$graphRows; $i++): ?>
        <div class="row g-2 align-items-end mb-2 grafik-row">
          <div class="col-md-7"><label class="form-label">Label data</label><input class="form-control" name="konten[label][]" maxlength="80" value="<?= esc($graphLabels[$i] ?? '') ?>" placeholder="Contoh: Kelas VII"></div>
          <div class="col-md-4"><label class="form-label">Nilai</label><input class="form-control" type="number" step="any" name="konten[nilai][]" value="<?= esc($graphValues[$i] ?? '') ?>" placeholder="Contoh: 120"></div>
          <div class="col-md-1"><button type="button" class="btn btn-outline-danger w-100 grafik-remove" aria-label="Hapus baris">&times;</button></div>
        </div>
      <?php endfor ?>
      </div><button type="button" class="btn btn-sm btn-outline-primary" id="grafik-add">+ Tambah Baris</button>
    </div>
    <?php } continue;
}
$fieldLabel = $key === 'label' ? (($selectedType['kode'] ?? '') === 'grafik' ? 'Label data' : (($selectedType['kode'] ?? '') === 'statistik' ? 'Nama Statistik' : 'Teks Tombol')) : ($fieldLabels[$key] ?? ucfirst(str_replace('_',' ',$key))); $fallbackValue = $savedData[$key] ?? ($key === 'teks_aksesibilitas' ? ($savedData['label'] ?? '') : ''); $value = old('konten.' . $key, $fallbackValue); $isList = in_array($kind, ['lines','numbers'], true); $value = $isList && is_array($value) ? implode("\n", $value) : $value; ?>
            <div class="mb-3"><label class="form-label" for="konten-<?= esc($key) ?>"><?= esc($fieldLabel) ?></label>
            <?php if ($kind==='drive_source' || $kind==='embed_source'): $sourceOptions = $kind==='drive_source' ? ($driveSources ?? []) : ($embedSources ?? []); ?>
                <select id="konten-<?= esc($key) ?>" class="form-select" name="konten[<?= esc($key) ?>]" required><option value="">Pilih sumber tepercaya...</option><?php foreach ($sourceOptions as $source): ?><option value="<?= esc($source['key']) ?>" <?= (string)$value===(string)$source['key']?'selected':'' ?>><?= esc($source['label']) ?></option><?php endforeach ?></select>
                <?php if (!$sourceOptions): ?><div class="form-text text-warning">Belum ada sumber yang disetujui. Minta Super Admin mengaturnya di Pengaturan Integrasi.</div><?php endif ?>
            <?php elseif ($kind==='destination'): ?><input id="konten-<?= esc($key) ?>" class="form-control" type="text" inputmode="url" name="konten[<?= esc($key) ?>]" value="<?= esc($value) ?>" placeholder="https://contoh.go.id atau /layanan" required><div class="form-text">Gunakan URL HTTP/HTTPS atau rute internal yang diawali satu garis miring. Skema berbahaya dan URL protocol-relative ditolak.</div>
             <?php elseif ($kind==='path'): ?><input id="konten-<?= esc($key) ?>" class="form-control" type="text" name="konten[<?= esc($key) ?>]" value="<?= esc($value) ?>" placeholder="/path/halaman" required><div class="form-text">Path harus berada di bawah awalan yang diizinkan untuk sumber terpilih. URL dan domain tidak boleh dimasukkan.</div>
            <?php elseif ($kind==='image_file'): ?><select id="konten-<?= esc($key) ?>" class="form-select" name="konten[<?= esc($key) ?>]" required><option value="">Pilih gambar yang sudah tersedia</option><?php foreach ($images as $image): ?><option value="<?= (int)$image['id'] ?>" <?= (string)$value===(string)$image['id']?'selected':'' ?>><?= esc($image['judul']) ?><?= !empty($image['teks_alt'])?' — '.esc($image['teks_alt']):'' ?></option><?php endforeach ?></select><?php if (!$images): ?><small class="text-muted">Belum ada gambar yang diunggah. Unggah gambar melalui pengelolaan media saat Tahap 4D tersedia.</small><?php endif ?>
            <?php elseif (str_starts_with($kind, 'select:')): ?><select id="konten-<?= esc($key) ?>" class="form-select" name="konten[<?= esc($key) ?>]"><?php foreach (explode(',', substr($kind,7)) as $option): ?><option value="<?= esc($option) ?>" <?= (string)$value===$option?'selected':'' ?>><?= esc($option==='bar'?'Batang':($option==='line'?'Garis':($option==='pie'?'Pie':ucfirst($option)))) ?></option><?php endforeach ?></select>
            <?php elseif ($kind==='rich'): ?><textarea id="konten-<?= esc($key) ?>" class="form-control" rows="8" name="konten[<?= esc($key) ?>]" required><?= esc($value) ?></textarea>
            <?php elseif ($key==='legenda'): ?><input id="konten-<?= esc($key) ?>" class="form-control" type="text" maxlength="80" name="konten[<?= esc($key) ?>]" value="<?= esc($value) ?>" placeholder="Nama seri data (opsional)"><div class="form-text">Legenda opsional untuk menjelaskan seri data grafik.</div>
            <?php elseif ($isList): ?><textarea id="konten-<?= esc($key) ?>" class="form-control" rows="5" name="konten[<?= esc($key) ?>]" placeholder="Satu nilai per baris" required><?= esc($value) ?></textarea>
            <?php elseif ($key === 'keterangan'): ?><textarea id="konten-<?= esc($key) ?>" class="form-control" rows="2" maxlength="240" name="konten[<?= esc($key) ?>]" placeholder="Contoh: Data per Desember 2026"><?= esc($value) ?></textarea>
            <?php else: ?><input id="konten-<?= esc($key) ?>" class="form-control" type="<?= $kind==='number'?'number':'text' ?>" <?= $key==='nilai' && ($selectedType['kode'] ?? '') === 'statistik' ? 'step="any"' : '' ?> name="konten[<?= esc($key) ?>]" value="<?= esc($value) ?>" placeholder="<?= $key==='satuan'?'Contoh: orang, dokumen, persen':'' ?>" <?= $key==='label'?'maxlength="120"':($key==='teks_aksesibilitas'?'maxlength="160"':'') ?> <?= in_array($key,['judul','isi','label','url','teks_aksesibilitas'],true)||($key==='nilai'&&$kind==='number'&&trim((string)old('opsi.dataset_kode',$savedConfig['dataset_kode'] ?? ''))==='')?'required':'' ?>><?php endif ?>
            <?php if ($key==='dataset_sumber'): ?><div class="form-text">Jika dipilih, Datatable membaca snapshot artikel publik WordPress. Jika kosong, baris dikelola lokal melalui Item Konten.</div><?php elseif ($key==='dataset_kode'): ?><div class="form-text">Kosongkan untuk memakai nilai manual. Jika dataset SAPA dipilih, hanya snapshot SAPA tervalidasi yang ditampilkan; saat snapshot belum tersedia, halaman publik menampilkan keterangan data belum tersedia dan tidak memakai nilai manual lama.</div><?php endif ?></div>
        <?php endforeach ?>
        <?php if (!empty($definition['config'])): ?>
        <?php $isIntegrationObject = in_array($selectedType['kode'] ?? '', ['album_foto_drive', 'embed_internal'], true); ?>
        <?php if ($isIntegrationObject): ?><details class="border rounded p-3 mb-3"><summary class="fw-semibold">Pengaturan tampilan dan teknis</summary><div class="pt-3"><p class="form-text">Pengaturan ini biasanya tidak perlu diubah. Gunakan nilai bawaan kecuali ada kebutuhan khusus.</p><?php else: ?><h5 class="mb-3">Tampilan</h5><?php endif ?>
        <?php endif ?>
        <?php foreach ($definition['config'] as $key => $kind): $value = old('opsi.' . $key, $savedConfig[$key] ?? ''); ?>
            <div class="mb-3"><label class="form-label" for="opsi-<?= esc($key) ?>"><?= esc($key === 'mode' && ($selectedType['kode'] ?? '') === 'kalender' ? 'Tampilan awal' : ucfirst(str_replace('_',' ',$key))) ?></label>
            <?php if ($kind==='columns'): $columns = old('opsi.kolom', $savedConfig['kolom'] ?? [['field'=>'judul','label'=>'Judul'],['field'=>'tanggal','label'=>'Tanggal']]); $columnFields = ['judul'=>'Judul','ringkasan'=>'Ringkasan','tanggal'=>'Tanggal mulai','tanggal_selesai'=>'Tanggal selesai','lokasi'=>'Lokasi','isi'=>'Deskripsi','file_id'=>'Lampiran','tautan'=>'Tautan artikel']; ?>
                <div class="form-text mb-2">Pilih field baris yang akan ditampilkan. Maksimal 8 kolom; field tidak boleh berulang.</div>
                <div id="datatable-column-rows">
                <?php $columnRows = max(1, count($columns)); for ($i=0; $i<$columnRows; $i++): $column = $columns[$i] ?? ['field'=>'','label'=>'']; ?>
                    <div class="row g-2 mb-2 datatable-column-row"><div class="col-md-5"><label class="form-label" for="kolom-field-<?= $i ?>">Kolom <?= $i+1 ?></label><select id="kolom-field-<?= $i ?>" class="form-select" name="opsi[kolom][<?= $i ?>][field]"><option value="">— Tidak digunakan —</option><?php foreach ($columnFields as $field=>$label): ?><option value="<?= esc($field) ?>" <?= ($column['field'] ?? '')===$field?'selected':'' ?>><?= esc($label) ?></option><?php endforeach ?></select></div><div class="col-md-6"><label class="form-label" for="kolom-label-<?= $i ?>">Nama kolom yang tampil</label><input id="kolom-label-<?= $i ?>" class="form-control" maxlength="60" name="opsi[kolom][<?= $i ?>][label]" value="<?= esc($column['label'] ?? '') ?>" placeholder="Contoh: Nama Dokumen"></div><div class="col-md-1 d-flex align-items-end"><button type="button" class="btn btn-outline-danger w-100 datatable-column-remove" aria-label="Hapus kolom">&times;</button></div></div>
                <?php endfor ?>
                </div><button type="button" class="btn btn-sm btn-outline-primary" id="datatable-column-add">+ Tambah Kolom</button>
            <?php elseif ($kind==='palette'): ?><select id="opsi-<?= esc($key) ?>" class="form-select" name="opsi[<?= esc($key) ?>]"><option value="">Default</option><?php foreach (['forest'=>'Forest Green','emerald'=>'Emerald','teal'=>'Teal','mint'=>'Mint','gold'=>'Gold (aksen)','white'=>'Putih'] as $palette=>$label): ?><option value="<?= $palette ?>" <?= $value===$palette?'selected':'' ?>><?= esc($label) ?></option><?php endforeach ?></select>
            <?php elseif (str_starts_with($kind,'select:')): ?><select id="opsi-<?= esc($key) ?>" class="form-select" name="opsi[<?= esc($key) ?>]" <?php if (in_array($key, ['urutkan_berdasarkan','arah_urutan'], true)): ?>aria-describedby="datatable-sort-help"<?php endif ?>><?php if (in_array($key,['dataset_sumber','dataset_kode'],true)): ?><option value="">Gunakan data manual / lokal</option><?php endif ?><?php foreach (explode(',',substr($kind,7)) as $option): ?><option value="<?= esc($option) ?>" <?= (string)$value===$option?'selected':'' ?>><?= esc($key === 'urutkan_berdasarkan' ? (['urutan'=>'Urutan manual','judul'=>'Judul','tanggal'=>'Tanggal mulai','tanggal_selesai'=>'Tanggal selesai'][$option] ?? $option) : ($key === 'arah_urutan' ? ($option === 'asc' ? 'Menaik (A–Z / terlama)' : 'Menurun (Z–A / terbaru)') : ($datasetOptionLabels[$option] ?? ucfirst($option)))) ?></option><?php endforeach ?></select><?php if ($key === 'arah_urutan'): ?><div id="datatable-sort-help" class="form-text">Jika memilih tanggal, data tanpa tanggal akan mengikuti urutan database di bagian akhir.</div><?php endif ?><?php if ($key === 'dataset_kode'): ?><div class="form-text">Kosongkan untuk memakai nilai manual. Jika dataset SAPA dipilih, hanya snapshot SAPA tervalidasi yang ditampilkan; saat snapshot belum tersedia, halaman publik menampilkan keterangan data belum tersedia dan tidak memakai nilai manual lama.</div><?php endif ?>
            <?php elseif ($kind==='year'): ?><select id="opsi-<?= esc($key) ?>" class="form-select" name="opsi[<?= esc($key) ?>]"><option value="">Semua Tahun</option><?php foreach ($years as $year): ?><option value="<?= (int)$year['id'] ?>" <?= (string)$value===(string)$year['id']?'selected':'' ?>><?= (int)$year['tahun'] ?></option><?php endforeach ?></select>
            <?php elseif ($kind==='check'): ?><input type="hidden" name="opsi[<?= esc($key) ?>]" value="0"><div class="form-check"><input id="opsi-<?= esc($key) ?>" class="form-check-input" type="checkbox" name="opsi[<?= esc($key) ?>]" value="1" <?= $value?'checked':'' ?>></div>
            <?php else: ?><input id="opsi-<?= esc($key) ?>" class="form-control" type="<?= $kind==='number'?'number':'text' ?>" name="opsi[<?= esc($key) ?>]" value="<?= esc($value) ?>"><?php endif ?></div>
        <?php endforeach ?>
        <?php if (!empty($isIntegrationObject)): ?></div></details><?php endif ?>
        <hr>
        <?php if (empty($returnPageId) || $editing): ?><p class="text-muted small mb-3">Instance ini tersimpan di Library dan dapat digunakan pada satu atau beberapa halaman melalui Page Editor.</p><?php else: ?><div class="alert alert-info py-2 small mb-3">Setelah disimpan, instance ini otomatis ditambahkan sebagai blok pada halaman yang sedang Anda edit.</div><?php endif ?>
        <div class="form-check mb-2"><input class="form-check-input" type="checkbox" value="1" name="aktif" id="aktif" <?= old('aktif', $row['aktif'] ?? 1) ? 'checked' : '' ?>><label class="form-check-label" for="aktif">Aktif</label></div>
        <div class="form-check"><input class="form-check-input" type="checkbox" value="1" name="is_mockup" id="is_mockup" <?= old('is_mockup', $row['is_mockup'] ?? 0) ? 'checked' : '' ?>><label class="form-check-label" for="is_mockup">Belum diverifikasi (mockup)</label></div>
    </div><div class="card-footer d-flex gap-2"><button class="btn btn-primary">Simpan</button><a class="btn btn-outline-secondary" href="<?= !empty($returnPageId) ? site_url('manager/halaman/' . (int) $returnPageId . '/editor') : site_url('manager/objek') ?>">Batal</a></div></div>
</form>
<script>
document.addEventListener('DOMContentLoaded', function () {
 const rows = document.getElementById('grafik-rows'); const add = document.getElementById('grafik-add');
 if (!rows || !add) return;
 function refresh() { const items = rows.querySelectorAll('.grafik-row'); items.forEach(row => { row.querySelector('.grafik-remove').disabled = items.length <= 1; }); add.disabled = items.length >= 30; }
 add.addEventListener('click', function () { if (rows.querySelectorAll('.grafik-row').length >= 30) return; const clone = rows.querySelector('.grafik-row').cloneNode(true); clone.querySelectorAll('input').forEach(input => input.value = ''); rows.appendChild(clone); refresh(); clone.querySelector('input').focus(); });
 rows.addEventListener('click', function (event) { const button = event.target.closest('.grafik-remove'); if (!button || rows.querySelectorAll('.grafik-row').length <= 1) return; button.closest('.grafik-row').remove(); refresh(); });
 refresh();
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
 const rows = document.getElementById('datatable-column-rows'); const add = document.getElementById('datatable-column-add');
 if (!rows || !add) return;
 const refresh = () => { const items = rows.querySelectorAll('.datatable-column-row'); items.forEach((row,index) => { row.querySelectorAll('select,input').forEach(input => { const field = input.tagName === 'SELECT' || input.name.endsWith('[field]'); input.name = 'opsi[kolom]['+index+']['+(field?'field':'label')+']'; }); row.querySelector('.datatable-column-remove').disabled = items.length <= 1; }); add.disabled = items.length >= 8; };
 add.addEventListener('click', function () { if (rows.querySelectorAll('.datatable-column-row').length >= 8) return; const clone = rows.querySelector('.datatable-column-row').cloneNode(true); clone.querySelectorAll('select,input').forEach(input => input.value = ''); rows.appendChild(clone); refresh(); clone.querySelector('select').focus(); });
 rows.addEventListener('click', function (event) { const button = event.target.closest('.datatable-column-remove'); if (!button || rows.querySelectorAll('.datatable-column-row').length <= 1) return; button.closest('.datatable-column-row').remove(); refresh(); });
 refresh();
});
</script>
<?= $this->endSection() ?>


