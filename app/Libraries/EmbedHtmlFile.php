<?php

namespace App\Libraries;

use RuntimeException;

final class EmbedHtmlFile
{
    private const MAX_BYTES = 5 * 1024 * 1024;

    public function install(string $source, int $objectId): array
    {
        if (! is_file($source) || ! is_readable($source)) {
            throw new RuntimeException('File HTML tidak dapat dibaca.');
        }
        $size = filesize($source);
        if ($size === false || $size < 1 || $size > self::MAX_BYTES) {
            throw new RuntimeException('Ukuran file HTML harus antara 1 byte dan 5 MB.');
        }
        $content = file_get_contents($source);
        if (! is_string($content) || trim($content) === '') {
            throw new RuntimeException('File HTML kosong atau tidak valid.');
        }
        if (preg_match('/<\s*(?:\?php|%|script\s+type\s*=\s*["\']?application\/x-httpd-php)/i', $content)) {
            throw new RuntimeException('Konten server-side tidak diizinkan.');
        }

        $checksum = hash('sha256', $content);
        $version = date('YmdHis') . '-' . substr($checksum, 0, 12);
        $base = WRITEPATH . 'uploads/html-embeds/' . $objectId;
        if (! is_dir($base) && ! mkdir($base, 0750, true) && ! is_dir($base)) {
            throw new RuntimeException('Direktori penyimpanan HTML gagal dibuat.');
        }
        $destination = $base . '/' . $version . '.html';
        $temporary = $destination . '.tmp-' . bin2hex(random_bytes(6));
        if (file_put_contents($temporary, $content, LOCK_EX) !== $size) {
            @unlink($temporary);
            throw new RuntimeException('File HTML gagal disimpan secara utuh.');
        }
        if (! rename($temporary, $destination)) {
            @unlink($temporary);
            throw new RuntimeException('File HTML tidak dapat dipasang.');
        }

        return [
            'version' => $version,
            'filename' => $version . '.html',
            'checksum' => $checksum,
            'bytes' => $size,
            'installed_at' => date('c'),
            'status' => 'active',
        ];
    }

    public function delete(int $objectId, array $metadata): void
    {
        $path = $this->filePath($objectId, $metadata);
        if ($path !== null && is_file($path)) {
            @unlink($path);
        }
    }

    public function filePath(int $objectId, array $metadata): ?string
    {
        $filename = (string) ($metadata['filename'] ?? '');
        if (($metadata['status'] ?? '') !== 'active'
            || ! preg_match('/^[0-9]{14}-[a-f0-9]{12}\.html$/', $filename)
        ) {
            return null;
        }
        $root = realpath(WRITEPATH . 'uploads/html-embeds/' . $objectId);
        $path = realpath(WRITEPATH . 'uploads/html-embeds/' . $objectId . '/' . $filename);
        if ($root === false || $path === false
            || dirname($path) !== $root || ! is_file($path) || ! is_readable($path)
        ) {
            return null;
        }
        return $path;
    }
}
