<?php
$config = $object['config'];
$columns = $config['kolom'] ?? [['field' => 'judul', 'label' => 'Judul']];
$pagination = $pagination ?? [];
$searchEnabled = ! empty($pagination['search_enabled']);
$isWordPressDataset = ($object['dataset_source'] ?? '') === 'WordPress Matsafour';
$isWordPressCards = $isWordPressDataset && ($config['tampilan'] ?? '') === 'kartu';
$datasetMeta = is_array($object['dataset_meta'] ?? null) ? $object['dataset_meta'] : [];
$baseUrl = site_url(uri_string());

// Stored item links are untrusted at render time: escape() protects HTML
// attributes but does not make javascript:/data: URL schemes safe.
$safeItemUrl = static function ($value): ?string {
    $url = trim((string) $value);
    if ($url === '' || preg_match('/[\\x00-\\x20\\x7f]/', $url) || str_contains($url, '\\\\')) return null;
    if (str_starts_with($url, '/') && ! str_starts_with($url, '//')) {
        $path = (string) (parse_url($url, PHP_URL_PATH) ?? '');
        for ($i = 0; $i < 3; $i++) {
            $decoded = rawurldecode($path);
            if ($decoded === $path) break;
            $path = $decoded;
        }
        return ! str_starts_with($path, '//')
            && ! str_contains($path, '\\\\')
            && ! preg_match('~(?:^|/)\\.\\.(?:/|$)~', $path)
            && ! preg_match('/[\\x00-\\x1f\\x7f]/', $path)
            && ! preg_match('~%(?:2f|5c|0[0-9a-f]|1[0-9a-f])~i', $url)
            ? site_url(ltrim($url, '/'))
            : null;
    }
    $parts = parse_url($url);
    return filter_var($url, FILTER_VALIDATE_URL) !== false
        && is_array($parts)
        && isset($parts['scheme'], $parts['host'])
        && strtolower($parts['scheme']) === 'https'
        && ! isset($parts['user']) && ! isset($parts['pass'])
        ? $url
        : null;
};
?>
<section class="page-block object-card">
    <?php if (($page['rezim'] ?? '') !== 'landing' && empty($config['sembunyikan_judul'])): ?><h2><?= esc($config['judul_tabel'] ?? $object['nama']) ?></h2><?php endif ?>
    <?php if ($isWordPressDataset): ?><p class="muted small" role="status">Sumber: WordPress Matsafour<?php if (!empty($datasetMeta['last_success'])): ?> · Snapshot: <?= esc($datasetMeta['last_success']) ?><?php endif ?><?php if (($datasetMeta['status'] ?? '') === 'gagal'): ?> · Sinkronisasi terakhir gagal; snapshot sebelumnya tetap digunakan.<?php elseif (!empty($datasetMeta['stale']) && !empty($datasetMeta['last_success'])): ?> · Data mungkin kedaluwarsa.<?php elseif (empty($datasetMeta['last_success'])): ?> · Belum ada snapshot sinkronisasi yang berhasil.<?php endif ?></p><?php endif ?>
    <?php if (!empty($config['pengantar']) && !($isWordPressCards && ($page['rezim'] ?? '') === 'landing')): ?><p><?= esc($config['pengantar']) ?></p><?php endif ?>

    <?php if ($searchEnabled): ?>
        <form method="get" action="<?= esc($baseUrl, 'attr') ?>" class="datatable-search">
            <?php foreach ((service('request')->getGet() ?? []) as $key => $value): if (!in_array($key, [$pagination['query_key'], $pagination['page_key']], true) && is_scalar($value)): ?>
                <input type="hidden" name="<?= esc($key, 'attr') ?>" value="<?= esc((string) $value, 'attr') ?>">
            <?php endif; endforeach ?>
            <label for="datatable-search-<?= (int) $object['id'] ?>">Cari data</label>
            <input id="datatable-search-<?= (int) $object['id'] ?>" type="search" name="<?= esc($pagination['query_key'], 'attr') ?>" value="<?= esc($pagination['search'], 'attr') ?>" maxlength="100">
            <button type="submit">Cari</button>
            <?php if ($pagination['search'] !== ''): ?><a href="<?= esc($baseUrl, 'attr') ?>">Reset</a><?php endif ?>
        </form>
    <?php endif ?>
    <?php if (!$items): ?><p class="muted"><?= $searchEnabled && $pagination['search'] !== '' ? 'Tidak ada data yang cocok dengan pencarian.' : 'Belum ada data yang dipublikasikan.' ?></p><?php elseif ($isWordPressCards): ?>
        <div class="news-card-grid">
            <?php foreach ($items as $item): $safeNewsUrl = $safeItemUrl($item['tautan'] ?? null); ?>
                <article class="news-card">
                    <?php if (!empty($item['gambar'])): ?>
                        <?php if ($safeNewsUrl !== null): ?><a class="news-card-image-link" href="<?= esc($safeNewsUrl, 'attr') ?>" target="_blank" rel="noopener noreferrer"><?php endif ?>
                        <img class="news-card-image" src="<?= esc($item['gambar'], 'attr') ?>" alt="<?= esc($item['judul'], 'attr') ?>" loading="lazy" decoding="async">
                        <?php if ($safeNewsUrl !== null): ?></a><?php endif ?>
                    <?php else: ?>
                        <div class="news-card-image-placeholder" role="img" aria-label="Foto berita belum tersedia"><span>Dokumentasi belum tersedia</span></div>
                    <?php endif ?>
                    <div class="news-card-body">
                        <?php if (!empty($item['tanggal'])): ?><time class="news-card-date" datetime="<?= esc(date('c', strtotime((string) $item['tanggal'])), 'attr') ?>"><?php $ts = strtotime((string) $item['tanggal']); $bulan = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des']; ?><?= esc(date('d', $ts) . ' ' . $bulan[(int) date('n', $ts) - 1] . ' ' . date('Y', $ts)) ?></time><?php endif ?>
                        <h3><?php if ($safeNewsUrl !== null): ?><a href="<?= esc($safeNewsUrl, 'attr') ?>" target="_blank" rel="noopener noreferrer"><?= esc($item['judul']) ?></a><?php else: ?><?= esc($item['judul']) ?><?php endif ?></h3>
                        <?php if (!empty($item['ringkasan'])): ?><p><?= esc($item['ringkasan']) ?></p><?php endif ?>
                        <?php if ($safeNewsUrl !== null): ?><a class="news-card-readmore" href="<?= esc($safeNewsUrl, 'attr') ?>" target="_blank" rel="noopener noreferrer">Baca berita</a><?php endif ?>
                    </div>
                </article>
            <?php endforeach ?>
        </div>
    <?php else: ?>
        <div class="responsive-table"><table><thead><tr><?php foreach ($columns as $column): ?><th><?= esc($column['label'] ?? '') ?></th><?php endforeach ?></tr></thead><tbody>
        <?php foreach ($items as $item): ?><tr><?php foreach ($columns as $column): $field = $column['field'] ?? 'judul'; ?><td><?php if ($field === 'file_id' && !empty($item['file_id'])): ?><?= !empty($item['file_verified']) && (string) $item['file_status'] === 'ok' ? 'Dokumen tersedia' : 'Dokumen tidak tersedia' ?><?php elseif ($field === 'tautan' && ($safeUrl = $safeItemUrl($item['tautan'] ?? null)) !== null): ?><a href="<?= esc($safeUrl, 'attr') ?>" target="_blank" rel="noopener noreferrer"><?= (($config['profil_dokumen'] ?? '') === 'dengan_dokumen') ? 'Buka dokumen' : 'Buka tautan' ?></a><?php elseif ($field === 'tautan'): ?>—<?php elseif ($field === 'isi'): ?><?= esc(strip_tags((string)($item[$field] ?? ''))) ?><?php else: ?><?= esc((string)($item[$field] ?? '')) ?><?php endif ?></td><?php endforeach ?></tr><?php endforeach ?>
        </tbody></table></div>
    <?php endif ?>
        <?php if ($pagination['pages'] > 1): ?>
            <nav class="datatable-pagination" aria-label="Paginasi tabel">
                <span>Halaman <?= (int) $pagination['page'] ?> dari <?= (int) $pagination['pages'] ?> · <?= (int) $pagination['total'] ?> data</span>
                <?php for ($page = 1; $page <= $pagination['pages']; $page++): ?>
                    <?php if ($page !== 1 && $page !== (int) $pagination['pages'] && abs($page - (int) $pagination['page']) > 2) continue; ?>
                    <?php $params = array_merge($_GET ?? [], [$pagination['query_key'] => $pagination['search'], $pagination['page_key'] => $page]); ?>
                    <a href="<?= esc($baseUrl . '?' . http_build_query($params), 'attr') ?>" <?= $page === $pagination['page'] ? 'aria-current="page"' : '' ?>><?= $page ?></a>
                <?php endfor ?>
            </nav>
        <?php endif ?>
</section>