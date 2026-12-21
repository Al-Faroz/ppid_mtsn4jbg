<?php
$data = is_array($object['data'] ?? null) ? $object['data'] : [];
$overview = is_array($object['sapa_overview'] ?? null) ? $object['sapa_overview'] : null;
$label = trim((string) ($data['label'] ?? $object['nama'] ?? 'Statistik'));
$description = trim((string) ($data['keterangan'] ?? ''));
$palette = ['forest','emerald','teal','mint','gold','white'];
$config = is_array($object['config'] ?? null) ? $object['config'] : [];
$requestedColor = (string) ($config['warna'] ?? 'emerald');
$color = in_array($requestedColor, $palette, true) ? $requestedColor : 'emerald';
?>
<?php if (($object['sapa_metric'] ?? null) !== null && $overview === null): ?>
<section class="page-block object-card statistic-card statistic-card--<?= esc($color, 'attr') ?>">
    <h2><?= esc($label) ?></h2>
    <p class="stat-value"><span class="stat-number" data-count-up="true"><?= esc((string) ($data['nilai'] ?? '—')) ?></span><?php if (trim((string) ($data['satuan'] ?? '')) !== ''): ?><span class="stat-unit"><?= esc($data['satuan']) ?></span><?php endif ?></p>
    <?php if ($description !== ''): ?><p class="muted"><?= esc($description) ?></p><?php endif ?>
</section>
<?php elseif (array_key_exists('sapa_metric', $object) && $object['sapa_metric'] === null): ?>
<section class="page-block object-card statistic-card statistic-card--<?= esc($color, 'attr') ?>">
    <h2><?= esc($label) ?></h2>
    <p class="muted" role="status">Data SAPA belum tersedia. Statistik akan tampil setelah sinkronisasi berhasil.</p>
</section>
<?php elseif ($overview !== null): ?>
<section class="page-block object-card sapa-dashboard" aria-label="Survei Aspirasi dan Pelayanan SAPA">
    <header class="sapa-heading"><p class="sapa-eyebrow">Survei Aspirasi dan Pelayanan <strong>SAPA</strong></p></header>
    <?php if (empty($overview['available'])): ?>
        <p class="muted" role="status">Data SAPA belum tersedia. Statistik akan tampil setelah sinkronisasi berhasil.</p>
    <?php else: ?>
        <div class="sapa-kpis">
            <article class="sapa-kpi"><span>Total ulasan</span><strong><?= number_format((int) ($overview['jumlah_ulasan'] ?? 0), 0, ',', '.') ?></strong><small>ulasan publik</small></article>
            <article class="sapa-kpi sapa-kpi-rating"><span>Rata-rata penilaian</span><strong><?= number_format((float) ($overview['rata_rata'] ?? 0), 1, ',', '.') ?><small> / 5</small></strong><small>nilai keseluruhan</small></article>
        </div>
        <div class="sapa-detail-grid">
            <section class="sapa-panel" aria-label="Distribusi penilaian">
                <h3>Sebaran penilaian</h3>
                <?php foreach (range(5, 1) as $star): $count = (int) ($overview['sebaran_bintang'][$star] ?? 0); $total = max(1, (int) ($overview['jumlah_ulasan'] ?? 0)); $width = min(100, max(0, $count / $total * 100)); ?>
                <div class="sapa-distribution-row"><span><?= $star ?> bintang</span><progress class="sapa-bar" aria-label="<?= $star ?> bintang" value="<?= number_format($width, 2, '.', '') ?>" max="100"><?= number_format($width, 2, '.', '') ?>%</progress><strong><?= number_format($count, 0, ',', '.') ?></strong></div>
                <?php endforeach ?>
            </section>
            <section class="sapa-panel" aria-label="Penilaian per layanan">
                <h3>Penilaian per layanan</h3>
                <?php if (empty($overview['per_layanan'])): ?><p class="muted">Belum ada rincian penilaian per layanan.</p>
                <?php else: foreach ($overview['per_layanan'] as $service): ?>
                <div class="sapa-service-row"><div><strong><?= esc($service['layanan'] ?? '') ?></strong><small><?= number_format((int) ($service['jumlah'] ?? 0), 0, ',', '.') ?> ulasan</small></div><span><?= number_format((float) ($service['rata_rata'] ?? 0), 1, ',', '.') ?><small> / 5</small></span></div>
                <?php endforeach; endif ?>
            </section>
        </div>
        <?php if (!empty($overview['ulasan_terbaru'])): ?>
        <section class="sapa-panel sapa-recent-reviews" aria-label="Ulasan terbaru masyarakat">
            <h3>Ulasan terbaru</h3>
            <?php foreach ($overview['ulasan_terbaru'] as $review): $stars = max(0, min(5, (int) ($review['bintang'] ?? 0))); ?>
            <article class="sapa-review"><header><strong><?= esc($review['nama'] ?? 'Anonim') ?></strong><span><?= str_repeat('★', $stars) ?><?= str_repeat('☆', 5 - $stars) ?></span></header><p class="muted small"><?= esc($review['layanan'] ?? '') ?> · <?= esc($review['waktu_label'] ?? '') ?></p><?php if (trim((string) ($review['komentar'] ?? '')) !== ''): ?><blockquote><?= nl2br(esc($review['komentar'])) ?></blockquote><?php endif ?></article>
            <?php endforeach ?>
        </section>
        <?php endif ?>
    <?php endif ?>
    <?php if (!empty($object['is_mockup'])): ?><span class="mockup-note">Data simulasi</span><?php endif ?>
</section>
<?php else: ?>
<section class="page-block object-card statistic-card statistic-card--<?= esc($color, 'attr') ?>">
    <h2><?= esc($label) ?></h2>
    <p class="stat-value"><span class="stat-number" data-count-up="true"><?= esc((string) ($data['nilai'] ?? '—')) ?></span><?php if (trim((string) ($data['satuan'] ?? '')) !== ''): ?><span class="stat-unit"><?= esc($data['satuan']) ?></span><?php endif ?></p>
    <?php if ($description !== ''): ?><p class="muted"><?= esc($description) ?></p><?php endif ?>
    <?php if (!empty($object['is_mockup'])): ?><span class="mockup-note">Data simulasi</span><?php endif ?>
</section>
<?php endif ?>