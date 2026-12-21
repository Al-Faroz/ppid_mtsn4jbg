<?php

namespace App\\Libraries;

use RuntimeException;
use ZipArchive;

final class EmbedHtmlPackage
{
    private const MAX_ARCHIVE_BYTES = 20971520;
    private const MAX_FILES = 300;
    private const MAX_FILE_BYTES = 10485760;
    private const MAX_TOTAL_BYTES = 52428800;
    private const ALLOWED = ['html','htm','css','js','mjs','json','txt','svg','png','jpg','jpeg','gif','webp','ico','woff','woff2','ttf','otf','map'];
    private const MIME = [
        'html' => 'text/html; charset=UTF-8', 'htm' => 'text/html; charset=UTF-8',
        'css' => 'text/css; charset=UTF-8', 'js' => 'text/javascript; charset=UTF-8',
        'mjs' => 'text/javascript; charset=UTF-8', 'json' => 'application/json; charset=UTF-8',
        'txt' => 'text/plain; charset=UTF-8', 'svg' => 'image/svg+xml',
        'png' => 'image/png', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg',
        'gif' => 'image/gif', 'webp' => 'image/webp', 'ico' => 'image/x-icon',
        'woff' => 'font/woff', 'woff2' => 'font/woff2', 'ttf' => 'font/ttf',
        'otf' => 'font/otf', 'map' => 'application/json',
    ];

    public function install(string $archive, int $objectId): array
    {
        if (! class_exists(ZipArchive::class)) throw new RuntimeException('Ekstensi PHP ZipArchive belum tersedia.');
        if (! is_file($archive) || filesize($archive) > self::MAX_ARCHIVE_BYTES) throw new RuntimeException('Ukuran ZIP tidak valid atau melebihi 20 MB.');
        $zip = new ZipArchive();
        if ($zip->open($archive) !== true) throw new RuntimeException('Arsip ZIP tidak dapat dibuka.');
        $tempRoot = WRITEPATH . 'uploads/html-packages/.tmp-' . bin2hex(random_bytes(12));
        $total = 0;
        $count = 0;
        $hasIndex = false;
        try {
            if (! mkdir($tempRoot, 0750, true) && ! is_dir($tempRoot)) throw new RuntimeException('Direktori sementara gagal dibuat.');
            for ($i = 0; $i < $zip->numFiles; $i++) {
                $stat = $zip->statIndex($i);
                if (! is_array($stat)) throw new RuntimeException('Metadata file ZIP tidak valid.');
                // Encrypted entries are not accepted, even if the ZIP library
                // would otherwise defer the error until getStream().
                if ((int) ($stat['encryption_method'] ?? 0) !== 0) {
                    throw new RuntimeException('ZIP terenkripsi tidak diizinkan.');
                }
                // Reject Unix symbolic links explicitly. Extraction is manual,
                // but accepting link entries makes package intent ambiguous.
                if (method_exists($zip, 'getExternalAttributesIndex')) {
                    $opsys = 0;
                    $attributes = 0;
                    if ($zip->getExternalAttributesIndex($i, $opsys, $attributes)
                        && $opsys === ZipArchive::OPSYS_UNIX
                    ) {
                        $unixMode = ($attributes >> 16) & 0170000;
                        if ($unixMode === 0120000) {
                            throw new RuntimeException('ZIP memuat symbolic link yang tidak diizinkan.');
                        }
                    }
                }
                $name = str_replace('\\', '/', (string) $stat['name']);
                if ($name === '' || str_starts_with($name, '/') || preg_match('/^[a-zA-Z]:/', $name) || str_contains($name, "\0")) throw new RuntimeException('ZIP memuat path absolut atau tidak valid.');
                $parts = explode('/', $name);
                if (in_array('..', $parts, true) || in_array('.', $parts, true)) throw new RuntimeException('ZIP memuat path traversal.');
                if (str_ends_with($name, '/')) continue;
                if (++$count > self::MAX_FILES) throw new RuntimeException('Jumlah file dalam ZIP melebihi 300.');
                $size = (int) ($stat['size'] ?? 0);
                $compressed = max(1, (int) ($stat['comp_size'] ?? 0));
                if ($size < 0 || $size > self::MAX_FILE_BYTES || ($size / $compressed) > 100) throw new RuntimeException('Ukuran atau rasio kompresi file ZIP tidak aman.');
                $total += $size;
                if ($total > self::MAX_TOTAL_BYTES) throw new RuntimeException('Total hasil ekstraksi melebihi 50 MB.');
                $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
                if (! in_array($ext, self::ALLOWED, true)) throw new RuntimeException('Jenis file tidak diizinkan: ' . $ext);
                if (in_array($ext, ['zip','php','phtml','phar','cgi','exe','sh','bat','cmd'], true)) throw new RuntimeException('Arsip atau file executable tidak diizinkan.');
                $target = $tempRoot . DIRECTORY_SEPARATOR . implode(DIRECTORY_SEPARATOR, $parts);
                $dir = dirname($target);
                if (! is_dir($dir) && ! mkdir($dir, 0750, true) && ! is_dir($dir)) throw new RuntimeException('Direktori paket gagal dibuat.');
                $in = $zip->getStream((string) $stat['name']);
                if (! is_resource($in)) throw new RuntimeException('File ZIP tidak dapat dibaca.');
                $out = fopen($target, 'xb');
                if (! is_resource($out)) { fclose($in); throw new RuntimeException('File hasil ekstraksi gagal dibuat.'); }
                $written = stream_copy_to_stream($in, $out, self::MAX_FILE_BYTES + 1);
                fclose($in); fclose($out);
                if ($written !== $size || $written > self::MAX_FILE_BYTES) throw new RuntimeException('Ukuran hasil ekstraksi tidak sesuai metadata.');
                if (strtolower($name) === 'index.html') $hasIndex = true;
            }
            if (! $hasIndex) throw new RuntimeException('Paket wajib memiliki index.html di direktori utama.');
            $zip->close();
            $checksum = hash_file('sha256', $archive);
            $version = date('YmdHis') . '-' . substr($checksum, 0, 12);
            $base = WRITEPATH . 'uploads/html-packages/' . $objectId;
            if (! is_dir($base) && ! mkdir($base, 0750, true) && ! is_dir($base)) throw new RuntimeException('Direktori penyimpanan paket gagal dibuat.');
            $destination = $base . '/' . $version;
            if (! rename($tempRoot, $destination)) throw new RuntimeException('Paket tidak dapat dipindahkan ke penyimpanan final.');
            return ['version' => $version, 'entrypoint' => 'index.html', 'checksum' => $checksum, 'bytes' => (int) filesize($archive), 'file_count' => $count, 'installed_at' => date('c'), 'status' => 'active'];
        } catch (\\Throwable $e) {
            $zip->close();
            $this->removeTree($tempRoot);
            throw $e;
        }
    }

    public function filePath(int $objectId, array $metadata, string $relative): ?string
    {
        if (($metadata['status'] ?? '') !== 'active' || ! preg_match('/^[0-9]{14}-[a-f0-9]{12}$/', (string) ($metadata['version'] ?? ''))) return null;
        $relative = str_replace('\\', '/', $relative);
        if ($relative === '' || str_starts_with($relative, '/') || str_contains($relative, "\0") || in_array('..', explode('/', $relative), true)) return null;
        $path = WRITEPATH . 'uploads/html-packages/' . $objectId . '/' . $metadata['version'] . '/' . $relative;
        $root = realpath(WRITEPATH . 'uploads/html-packages/' . $objectId . '/' . $metadata['version']);
        $real = realpath($path);
        if ($root === false || $real === false || ! str_starts_with($real, $root . DIRECTORY_SEPARATOR) || ! is_file($real)) return null;
        return $real;
    }

    public static function mime(string $path): string
    {
        return self::MIME[strtolower(pathinfo($path, PATHINFO_EXTENSION))] ?? 'application/octet-stream';
    }

    private function removeTree(string $path): void
    {
        if (! is_dir($path)) return;
        foreach (new \\RecursiveIteratorIterator(new \\RecursiveDirectoryIterator($path, \\FilesystemIterator::SKIP_DOTS), \\RecursiveIteratorIterator::CHILD_FIRST) as $item) {
            $item->isDir() ? @rmdir($item->getPathname()) : @unlink($item->getPathname());
        }
        @rmdir($path);
    }
}
