<?php
/**
 * Shared Button CTA renderer contract for Page Editor preview and CDA.
 *
 * Expected variables:
 * - $data: validated CTA data (label, url, teks_aksesibilitas)
 * - $config: validated CTA config (gaya, buka_tab_baru)
 *
 * The caller must pass the same validated instance data to preview and public
 * rendering. Destinations are validated on write by ObjekController.
 */
$data = is_array($data ?? null) ? $data : [];
$config = is_array($config ?? null) ? $config : [];
$label = trim((string) ($data['label'] ?? ''));
$destination = trim((string) ($data['url'] ?? ''));
$accessibleText = trim((string) ($data['teks_aksesibilitas'] ?? ''));
$styleClass = ($config['gaya'] ?? 'primary') === 'outline' ? 'btn-outline-primary' : 'btn-primary';
$newTab = ($config['buka_tab_baru'] ?? false) === true;
$href = str_starts_with($destination, '/') && ! str_starts_with($destination, '//')
    ? site_url(ltrim($destination, '/'))
    : $destination;
?>
<?php if ($label !== '' && $destination !== ''): ?>
<a
    class="btn <?= esc($styleClass, 'attr') ?>"
    href="<?= esc($href, 'attr') ?>"
    <?= $accessibleText !== '' ? 'aria-label="' . esc($accessibleText, 'attr') . '"' : '' ?>
    <?= $newTab ? 'target="_blank" rel="noopener noreferrer"' : '' ?>
><?= esc($label) ?></a>
<?php endif ?>
