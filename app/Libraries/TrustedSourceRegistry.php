<?php

namespace App\Libraries;

/**
 * Parses administrator-managed allowlists for trusted external integrations.
 * Operators select source keys; they never submit arbitrary folder IDs or origins.
 */
class TrustedSourceRegistry
{
    public static function driveSources(?string $raw = null): array
    {
        $raw ??= (string) service('settings')->get('Ppid.drive_album_sources');
        $sources = [];
        foreach (preg_split('/\R/u', $raw) ?: [] as $line) {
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
        foreach (preg_split('/\R/u', $raw) ?: [] as $line) {
            $line = trim($line);
            if ($line === '' || str_starts_with($line, '#')) continue;
            $parts = array_map('trim', explode('|', $line));
            if (count($parts) !== 4) continue;
            [$key, $label, $origin, $prefix] = $parts;
            $url = parse_url($origin);
            $validOrigin = is_array($url)
                && strtolower((string) ($url['scheme'] ?? '')) === 'https'
                && isset($url['host'])
                && ! array_key_exists('user', $url)
                && ! array_key_exists('pass', $url)
                && ! array_key_exists('path', $url)
                && ! array_key_exists('query', $url)
                && ! array_key_exists('fragment', $url)
                && filter_var($origin, FILTER_VALIDATE_URL);
            $validPrefix = preg_match('#^/[A-Za-z0-9/_~.-]*$#D', $prefix) === 1
                && ! str_starts_with($prefix, '//')
                && ! in_array('..', explode('/', $prefix), true);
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

    /**
     * Return referenced source keys that would be removed or repointed by a
     * proposed allowlist update. Display labels may change without changing
     * the underlying trusted destination.
     *
     * @param array<string, list<string>> $references Source key => object names
     * @param list<string> $identityFields Fields that define the trusted target
     * @return array<string, list<string>>
     */
    public static function findReferencedSourceChanges(
        array $references,
        array $current,
        array $proposed,
        array $identityFields
    ): array {
        $changed = [];
        foreach ($references as $key => $objectNames) {
            if (! isset($current[$key])) continue;
            if (! isset($proposed[$key])) {
                $changed[$key] = array_values($objectNames);
                continue;
            }
            foreach ($identityFields as $field) {
                if (($current[$key][$field] ?? null) !== ($proposed[$key][$field] ?? null)) {
                    $changed[$key] = array_values($objectNames);
                    break;
                }
            }
        }
        return $changed;
    }

    public static function resolveEmbedUrl(string $sourceKey, string $path, ?array $sources = null): ?string
    {
        $sources ??= self::embedSources();
        if (! isset($sources[$sourceKey])) return null;
        if (preg_match('#^/[A-Za-z0-9/_~.-]*$#D', $path) !== 1
            || str_starts_with($path, '//')
            || in_array('..', explode('/', $path), true)) return null;
        $prefix = $sources[$sourceKey]['path_prefix'];
        if ($prefix !== '/' && $path !== $prefix && ! str_starts_with($path, $prefix . '/')) return null;
        return $sources[$sourceKey]['origin'] . $path;
    }
}
