<?php

namespace App\Libraries;

/**
 * Parses administrator-managed allowlists for trusted external integrations.
 * Configuration is deliberately line-based so operators never submit raw URLs.
 */
class TrustedSourceRegistry
{
    public static function driveSources(?string $raw = null): array
    {
        $raw ??= (string) service('settings')->get('Ppid.drive_album_sources');
        $sources = [];
        foreach (preg_split('/\r\n|\r|\n/', $raw) ?: [] as $line) {
            $line = trim($line);
            if ($line === '' || str_starts_with($line, '#')) continue;
            $parts = array_map('trim', explode('|', $line));
            if (count($parts) !== 3) continue;
            [$key, $label, $folderId] = $parts;
            if (! preg_match('/^[a-z0-9][a-z0-9_-]{1,49}$/', $key)
                || $label === '' || mb_strlen($label) > 100
                || ! preg_match('/^[A-Za-z0-9_-]{10,200}$/', $folderId)
                || isset($sources[$key])) continue;
            $sources[$key] = ['key' => $key, 'label' => $label, 'folder_id' => $folderId];
        }
        return $sources;
    }

    public static function embedSources(?string $raw = null): array
    {
        $raw ??= (string) service('settings')->get('Ppid.embed_internal_sources');
        $sources = [];
        foreach (preg_split('/\r\n|\r|\n/', $raw) ?: [] as $line) {
            $line = trim($line);
            if ($line === '' || str_starts_with($line, '#')) continue;
            $parts = array_map('trim', explode('|', $line));
            if (count($parts) !== 4) continue;
            [$key, $label, $origin, $prefix] = $parts;
            $url = parse_url($origin);
            $validOrigin = is_array($url)
                && strtolower((string) ($url['scheme'] ?? '')) === 'https'
                && isset($url['host'])
                && ! array_key_exists('user', $url) && ! array_key_exists('pass', $url) && ! array_key_exists('path', $url) && ! array_key_exists('query', $url) && ! array_key_exists('fragment', $url)
                && filter_var($origin, FILTER_VALIDATE_URL);
            $validPrefix = $prefix !== ''
                && str_starts_with($prefix, '/')
                && ! str_starts_with($prefix, '//')
                && ! preg_match('/[\x00-\x20\\?#]/', $prefix)
                && ! in_array('..', explode('/', rawurldecode($prefix)), true);
            if (! preg_match('/^[a-z0-9][a-z0-9_-]{1,49}$/', $key)
                || $label === '' || mb_strlen($label) > 100
                || ! $validOrigin || ! $validPrefix || isset($sources[$key])) continue;
            $sources[$key] = [
                'key' => $key,
                'label' => $label,
                'origin' => rtrim($origin, '/'),
                'path_prefix' => rtrim($prefix, '/') ?: '/',
            ];
        }
        return $sources;
    }

    public static function resolveEmbedUrl(string $sourceKey, string $path, ?array $sources = null): ?string
    {
        $sources ??= self::embedSources();
        if (! isset($sources[$sourceKey])) return null;
        if ($path === '' || ! str_starts_with($path, '/') || str_starts_with($path, '//')
            || preg_match('/[\x00-\x20\\?#]/', $path)) return null;
        $decoded = rawurldecode($path);
        if (str_contains($decoded, '\\') || in_array('..', explode('/', $decoded), true)) return null;
        $prefix = $sources[$sourceKey]['path_prefix'];
        if ($prefix !== '/' && $path !== $prefix && ! str_starts_with($path, $prefix . '/')) return null;
        $parts = parse_url($path);
        if (! is_array($parts) || array_key_exists('scheme', $parts) || array_key_exists('host', $parts) || array_key_exists('user', $parts) || array_key_exists('pass', $parts) || array_key_exists('query', $parts) || array_key_exists('fragment', $parts)) return null;
        return $sources[$sourceKey]['origin'] . $path;
    }
}
