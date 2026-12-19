<?= $this->extend('manager/layout') ?>
<?= $this->section('title') ?>Media Library<?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
    <div><h4 class="fw-bold mb-1">Media Library</h4><p class="text-muted mb-0">Kelola gambar lokal untuk konten Teks Kaya. File yang masih digunakan tidak dapat dihapus.</p></div>
    <a class="btn btn-outline-secondary" href="<?= site_url('manager/halaman') ?>">Kembali ke Halaman</a>
</div>
<?php if (session('message')): ?><div class="alert alert-success"><?= esc(session('message')) ?></div><?php endif ?>
<?php if (session('error')): ?><div class="alert alert-danger"><?= esc(session('error')) ?></div><?php endif ?>

<div class="card mb-4">
    <div class="card-header"><strong>Unggah gambar</strong></div>
    <div class="card-body">
        <form method="post" action="<?= site_url('manager/media/upload') ?>" enctype="multipart/form-data" class="row g-3">
            <?= csrf_field() ?>
            <div class="col-md-6"><label class="form-label" for="media">File gambar</label><input class="form-control" type="file" name="media" id="media" accept="image/jpeg,image/png,image/gif,image/webp" required><small class="text-muted">JPG, PNG, GIF, WebP · Maksimal 5 MB.</small></div>
            <div class="col-md-3"><label class="form-label" for="judul">Nama media</label><input class="form-control" type="text" name="judul" id="judul" maxlength="200" placeholder="Nama gambar"></div>
            <div class="col-md-3"><label class="form-label" for="teks_alt">Teks alternatif</label><input class="form-control" type="text" name="teks_alt" id="teks_alt" maxlength="255" placeholder="Deskripsi gambar"></div>
            <div class="col-12"><button class="btn btn-primary">Unggah ke Media Library</button></div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2"><strong>Gambar tersimpan</strong><span class="badge bg-label-primary"><?= (int) $totalRows ?> file</span></div>
    <div class="card-body border-bottom">
        <form method="get" action="<?= site_url('manager/media') ?>" class="row g-2">
            <div class="col"><input type="search" class="form-control" name="q" value="<?= esc($query) ?>" placeholder="Cari nama atau teks alternatif gambar..." aria-label="Cari media"></div>
            <div class="col-auto"><button class="btn btn-outline-primary">Cari</button></div>
            <?php if ($query !== ''): ?><div class="col-auto"><a class="btn btn-outline-secondary" href="<?= site_url('manager/media') ?>">Reset</a></div><?php endif ?>
        </form>
    </div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Pratinjau</th><th>Metadata</th><th>Dimensi / Ukuran</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php if (!$rows): ?><tr><td colspan="4" class="text-center text-muted py-5">Belum ada gambar. Unggah gambar pertama untuk digunakan di editor.</td></tr><?php endif ?>
            <?php foreach ($rows as $row): ?>
                <tr>
                    <td style="width:130px"><img src="<?= site_url('media/' . (int) $row['id']) ?>" alt="<?= esc($row['teks_alt'] ?? '') ?>" style="max-width:110px;max-height:80px;object-fit:contain" loading="lazy"></td>
                    <td style="min-width:220px">
                        <form method="post" action="<?= site_url('manager/media/' . (int) $row['id']) ?>" class="d-grid gap-2">
                            <?= csrf_field() ?>
                            <input class="form-control form-control-sm" name="judul" maxlength="200" value="<?= esc($row['judul']) ?>" aria-label="Nama media">
                            <input class="form-control form-control-sm" name="teks_alt" maxlength="255" value="<?= esc($row['teks_alt'] ?? '') ?>" placeholder="Teks alternatif" aria-label="Teks alternatif">
                            <button class="btn btn-sm btn-outline-primary">Simpan metadata</button>
                        </form>
                    </td>
                    <td class="small text-muted"><?= (int) $row['lebar'] ?> × <?= (int) $row['tinggi'] ?> px<br><?= number_format(((int) $row['ukuran_byte']) / 1024, 1, ',', '.') ?> KB<br><?= esc($row['mime_type']) ?></td>
                    <td><div class="d-flex flex-column gap-2"><a class="btn btn-sm btn-outline-secondary" href="<?= site_url('media/' . (int) $row['id']) ?>" target="_blank" rel="noopener">Lihat</a><form method="post" action="<?= site_url('manager/media/' . (int) $row['id'] . '/delete') ?>" onsubmit="return confirm('Hapus gambar ini dari Media Library?');"><?= csrf_field() ?><button class="btn btn-sm btn-outline-danger">Hapus</button></form></div></td>
                </tr>
            <?php endforeach ?>
            </tbody>
        </table>
    </div>
    <?php if ($totalPages > 1): ?>
    <div class="card-footer d-flex justify-content-between align-items-center">
        <span class="small text-muted">Halaman <?= (int) $page ?> dari <?= (int) $totalPages ?></span>
        <div class="d-flex gap-2">
            <?php if ($page > 1): ?><a class="btn btn-sm btn-outline-secondary" href="<?= site_url('manager/media') . '?q=' . rawurlencode($query) . '&page=' . ($page - 1) ?>">Sebelumnya</a><?php endif ?>
            <?php if ($page < $totalPages): ?><a class="btn btn-sm btn-outline-secondary" href="<?= site_url('manager/media') . '?q=' . rawurlencode($query) . '&page=' . ($page + 1) ?>">Berikutnya</a><?php endif ?>
        </div>
    </div>
    <?php endif ?>
</div>

<div class="card mt-4">
    <div class="card-header d-flex justify-content-between align-items-center"><strong>Arsip terhapus</strong><span class="badge bg-label-secondary"><?= count($deletedRows) ?> file terakhir (maks. 50)</span></div>
    <div class="table-responsive"><table class="table align-middle mb-0">
        <thead><tr><th>Nama media</th><th>Teks alternatif</th><th>Dihapus pada</th><th>Aksi</th></tr></thead>
        <tbody>
        <?php if (!$deletedRows): ?><tr><td colspan="4" class="text-center text-muted py-4">Belum ada media terhapus.</td></tr><?php endif ?>
        <?php foreach ($deletedRows as $deleted): ?>
            <tr>
                <td><?= esc($deleted['judul']) ?></td>
                <td><?= esc($deleted['teks_alt'] ?? '') ?></td>
                <td class="small text-muted"><?= esc($deleted['deleted_at']) ?></td>
                <td><form method="post" action="<?= site_url('manager/media/' . (int) $deleted['id'] . '/restore') ?>"><?= csrf_field() ?><button class="btn btn-sm btn-outline-primary">Pulihkan</button></form></td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table></div>
</div>
<?= $this->endSection() ?>
