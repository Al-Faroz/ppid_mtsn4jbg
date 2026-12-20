<?php
$data = is_array($object['data'] ?? null) ? $object['data'] : [];
$overview = is_array($object['sapa_overview'] ?? null) ? $object['sapa_overview'] : null;
$label = (string) ($data['label'] ?? $object['nama']);
$description = (string) ($data['keterangan'] ?? '');
$description = preg_replace('/\\bon[a-z]+\\s*=/i', '', $description) ?? '';
$palette = ['forest' => '#145b49', 'emerald' => '#16845d', 'teal' => '#168c91', 'mint' => '#69a98d', 'gold' => '#c18b2b', 'white' => '#64748b'];
$statColor = $palette[$object['config']['warna'] ?? 'emerald'] ?? $palette['emerald'];
?>
<?php if ($overview !== null): ?>
<section class="page-block object-card sapa-dashboard" aria-labelledby="sapa-title-<?= (int) $object['id'] ?>">
    <div class="sapa-heading">
        <div><p class="sapa-eyebrow">Survei Aspirasi dan Pelayanan</p><h2 id="sapa-title-<?= (int) $object['id'] ?>">Penilaian Layanan SAPA</h2><p class="muted">Ringkasan ulasan publik yang tercatat pada sistem SAPA.</p></div>
        <span class="sapa-source">Data SAPA</span>
    </div>
    <?php if (empty($overview['available'])): ?>
        <p class="muted">Data SAPA belum tersedia. Statistik akan tampil setelah sinkronisasi berhasil.</p>
    <?php else: ?>
        <div class="sapa-kpis">
            <div class="sapa-kpi"><span>Total ulasan</span><strong><?= number_format((int) $overview['jumlah_ulasan'], 0, ',', '.') ?></strong><small>ulasan publik</small></div>
            <div class="sapa-kpi sapa-kpi-rating"><span>Rata-rata penilaian</span><strong><?= number_format((float) $overview['rata_rata'], 1, ',', '.') ?><small> / 5</small></strong><small>nilai keseluruhan</small></div>
        </div>
        <div class="sapa-detail-grid">
            <section class="sapa-panel" aria-label="Distribusi penilaian">
                <h3>Sebaran penilaian</h3>
                <?php foreach (range(5, 1) as $star): $count = (int) ($overview['sebaran_bintang'][$star] ?? 0); $total = max(1, (int) $overview['jumlah_ulasan']); $width = min(100, max(0, ($count / $total) * 100)); ?>
                    <div class="sapa-distribution-row"><span><?= $star ?> bintang</span><div class="sapa-bar"><span style="width:<?= number_format($width, 2, '.', '') ?>%"></span></div><strong><?= number_format($count, 0, ',', '.') ?></strong></div>
                <?php endforeach ?>
            </section>
            <section class="sapa-panel" aria-label="Penilaian per layanan">
                <h3>Penilaian per layanan</h3>
                <?php if (empty($overview['per_layanan'])): ?><p class="muted">Belum ada rincian penilaian per layanan.</p>
                <?php else: ?>
                    <?php foreach ($overview['per_layanan'] as $service): ?>
                        <div class="sapa-service-row"><div><strong><?= esc($service['layanan']) ?></strong><small><?= number_format((int) $service['jumlah'], 0, ',', '.') ?> ulasan</small></div><span><?= number_format((float) $service['rata_rata'], 1, ',', '.') ?><small> / 5</small></span></div>
                    <?php endforeach ?>
                <?php endif ?>
                <?php if ((int) ($overview['jumlah_layanan'] ?? count($overview['per_layanan'] ?? [])) > count($overview['per_layanan'] ?? [])): ?><p class="sapa-more-note">Menampilkan 6 dari <?= (int) $overview['jumlah_layanan'] ?> layanan.</p><?php endif ?>
            </section>
        </div>
        <?php if (!empty($overview['ulasan_terbaru'])): ?>
            <section class="sapa-panel sapa-recent-reviews" aria-label="Ulasan terbaru masyarakat">
                <h3>Ulasan terbaru</h3>
                <?php foreach ($overview['ulasan_terbaru'] as $review): ?>
                    <article class="sapa-review">
                        <header><strong><?= esc($review['nama']) ?></strong><span><?= str_repeat('★', (int) $review['bintang']) ?><?= str_repeat('☆', 5 - (int) $review['bintang']) ?></span></header>
                        <p class="muted small"><?= esc($review['layanan']) ?> · <?= esc($review['waktu_label']) ?></p>
                        <?php if ($review['komentar'] !== ''): ?><blockquote><?= nl2br(esc($review['komentar'])) ?></blockquote><?php endif ?>
                    </article>
                <?php endforeach ?>
            </section>
        <?php endif ?>
        <p class="muted small sapa-footnote">Sumber: SAPA · Snapshot terakhir: <?= esc($overview['meta']['last_success'] ?? 'belum tersedia') ?><?php if (!empty($overview['meta']['stale'])): ?> · Data mungkin kedaluwarsa<?php endif ?></p>
    <?php endif ?>
    <?php if (!empty($object['is_mockup'])): ?><span class="mockup-note">Data simulasi</span><?php endif ?>
</section>
<?php else: ?>
<section class="page-block object-card">
    <h2><?= esc($label) ?></h2>
    <div class="stat-value" style="color:<?= esc($statColor, 'attr') ?>"><?= esc((string) ($data['nilai'] ?? '—')) ?> <?= esc($data['satuan'] ?? '') ?></div>
    <?php if (!empty($data['keterangan'])): ?><p class="muted"><?= esc($description) ?></p><?php endif ?>
    <?php if (!empty($object['dataset_meta'])): ?><p class="muted small">Sumber: SAPA<?php if (!empty($object['dataset_meta']['last_success'])): ?> · Snapshot: <?= esc($object['dataset_meta']['last_success']) ?><?php endif ?><?php if (!empty($object['dataset_meta']['stale'])): ?> · Data mungkin kedaluwarsa<?php endif ?></p><?php endif ?>
    <?php if (!empty($object['is_mockup'])): ?><span class="mockup-note">Data simulasi</span><?php endif ?>
</section>
<?php endif ?>
