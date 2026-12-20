<?php
/**
 * Shared Button CTA renderer contract for Page Editor preview and CDA.
 *
 * Expected variables:
 * - $data: validated CTA data (label, url, teks_aksesibilitas)
 * - $config: validated CTA config (gaya, buka_tab_baru)
 *
 * The caller passes the same instance data to preview and public rendering.
 * Destinations are validated on write and rechecked here before output.
 */
$data = is_array($data ?? null) ? $data : [];
$config = is_array($config ?? null) ? $config : [];
$label = trim((string) ($data['label'] ?? ''));
$destination = trim((string) ($data['url'] ?? ''));
$accessibleText = trim((string) ($data['teks_aksesibilitas'] ?? ''));
$styleClass = ($config['gaya'] ?? 'primary') === 'outline' ? 'btn-outline-primary public-cta-button--outline' : 'btn-primary public-cta-button--primary';
$newTab = ($config['buka_tab_baru'] ?? false) === true;

// Revalidate at render time as stored rows may predate current validation or
// be changed outside the manager form. Attribute escaping alone does not
// prevent executable URL schemes such as javascript:.
$allowedDestination = false;
if ($destination !== '' && ! preg_match('/[\\x00-\\x20\\x7f]/', $destination) && ! str_contains($destination, '\\')) {
    if (str_starts_with($destination, '/') && ! str_starts_with($destination, '//')) {
        $path = rawurldecode(rawurldecode((string) (parse_url($destination, PHP_URL_PATH) ?? '')));
        $allowedDestination = ! preg_match('~%(?:2f|5c|0[0-9a-f]|1[0-9a-f])~i', $destination)
            && ! preg_match('~(?:^|/)\\.\\.(?:/|$)~', $path);
    } else {
        $parts = parse_url($destination);
        $allowedDestination = filter_var($destination, FILTER_VALIDATE_URL) !== false
            && is_array($parts)
            && isset($parts['scheme'], $parts['host'])
            && in_array(strtolower($parts['scheme']), ['http', 'https'], true)
            && ! isset($parts['user'])
            && ! isset($parts['pass']);
    }
}
if (! $allowedDestination) $destination = '';
$href = $destination !== '' && str_starts_with($destination, '/')
    ? site_url(ltrim($destination, '/'))
    : $destination;
?>
<?php if ($label !== '' && $destination !== ''): ?>
<a
    class="btn <?= esc($styleClass, 'attr') ?> public-cta-button"
    href="<?= esc($href, 'attr') ?>"
    <?= $accessibleText !== '' ? 'aria-label="' . esc($accessibleText, 'attr') . '"' : '' ?>
    <?= $newTab ? 'target="_blank" rel="noopener noreferrer"' : '' ?>
><?= esc($label) ?></a>
<?php endif ?>
