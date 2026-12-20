<?php
$data = $object['data'] ?? [];
$photos = array_values(array_filter(
    $object['album_photos'] ?? [],
    static fn ($photo): bool => is_array($photo)
        && trim((string) ($photo['thumbnail_url'] ?? '')) !== ''
        && trim((string) ($photo['web_view_url'] ?? '')) !== ''
));
$dialogId = 'album-dialog-' . bin2hex(random_bytes(6));
$columns = max(2, min(6, (int) ($object['config']['kolom'] ?? 4)));
?>
<section class="page-block object-card album-foto-drive">
    <h2><?= esc($data['judul'] ?? $object['nama']) ?></h2>
    <?php if (!empty($data['deskripsi'])): ?><p><?= esc($data['deskripsi']) ?></p><?php endif ?>
    <?php $syncMeta = is_array($object['album_sync_meta'] ?? null) ? $object['album_sync_meta'] : []; ?>
    <p class="muted small">Sumber: Google Drive<?php if (!empty($syncMeta['last_success'])): ?> · Sinkronisasi berhasil: <?= esc($syncMeta['last_success']) ?><?php endif ?><?php if (($syncMeta['status'] ?? '') === 'gagal'): ?> · Sinkronisasi terakhir gagal; snapshot foto sebelumnya tetap digunakan.<?php elseif (empty($syncMeta['last_success'])): ?> · Belum ada snapshot sinkronisasi yang berhasil.<?php endif ?></p>
    <?php if ($photos): ?>
        <div class="album-photo-grid album-columns-<?= $columns ?>">
            <?php foreach ($photos as $photo): ?>
                <?php $imageUrl = $photo['thumbnail_url']; $openUrl = $photo['web_view_url']; ?>
                <div class="album-photo-item">
                    <button type="button" class="album-photo-trigger" data-album-photo
                        data-photo-src="<?= esc($imageUrl, 'attr') ?>"
                        data-photo-alt="<?= esc($photo['nama_file'] ?? 'Foto album', 'attr') ?>"
                        aria-label="Perbesar foto: <?= esc($photo['nama_file'] ?? 'Foto album', 'attr') ?>"
                        aria-haspopup="dialog" aria-controls="<?= esc($dialogId, 'attr') ?>">
                        <img class="album-photo-image" src="<?= esc($imageUrl, 'attr') ?>" alt="<?= esc($photo['nama_file'] ?? 'Foto album') ?>" loading="lazy">
                    </button>
                    <?php if (!empty($object['config']['tampilkan_caption']) && !empty($photo['deskripsi'])): ?><p class="album-photo-caption"><?= esc($photo['deskripsi']) ?></p><?php endif ?>
                    <p class="album-photo-link"><a href="<?= esc($openUrl, 'attr') ?>" target="_blank" rel="noopener noreferrer">Lihat file di Google Drive</a></p>
                </div>
            <?php endforeach ?>
        </div>
        <dialog id="<?= esc($dialogId, 'attr') ?>" class="album-lightbox" aria-label="Pratinjau foto album">
            <div class="album-lightbox-header">
                <p data-album-photo-title>Pratinjau foto</p>
                <button type="button" data-album-close aria-label="Tutup pratinjau">Tutup</button>
            </div>
            <img data-album-preview alt="">
        </dialog>
        <script>
        (() => {
            const section = document.currentScript.closest('.album-foto-drive');
            if (!section) return;
            const dialog = section.querySelector('dialog.album-lightbox');
            const preview = dialog?.querySelector('[data-album-preview]');
            const title = dialog?.querySelector('[data-album-photo-title]');
            if (!dialog || !preview || !title) return;
            section.querySelectorAll('[data-album-photo]').forEach((button) => {
                button.addEventListener('click', () => {
                    preview.src = button.dataset.photoSrc || '';
                    preview.alt = button.dataset.photoAlt || 'Foto album';
                    title.textContent = preview.alt;
                    if (typeof dialog.showModal === 'function') dialog.showModal();
                    else window.open(button.dataset.photoSrc, '_blank', 'noopener');
                });
            });
            dialog.querySelector('[data-album-close]')?.addEventListener('click', () => dialog.close());
            dialog.addEventListener('click', (event) => {
                if (event.target === dialog) dialog.close();
            });
        })();
        </script>
    <?php else: ?>
        <p class="muted album-empty-state">Belum ada foto publik pada folder album ini.</p>
    <?php endif ?>
</section>
