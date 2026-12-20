<?php

namespace App\Services;

use App\Contracts\DriveAccessTokenProviderInterface;
use Closure;
use RuntimeException;
use Throwable;

/**
 * Read-only Google Drive v3 adapter.
 *
 * Authentication is injected so the credential strategy can be selected
 * independently from Drive listing, metadata normalization, and permission
 * policy. The default transport never follows redirects.
 */
class GoogleDriveApiClient
{
    private const API_BASE = 'https://www.googleapis.com/drive/v3';

    /** @var Closure(string, array<string, mixed>): array{status:int,body:string} */
    private Closure $transport;

    public function __construct(
        private DriveAccessTokenProviderInterface $tokens,
        ?Closure $transport = null
    ) {
        $this->transport = $transport ?? static function (string $url, array $options): array {
            $response = service('curlrequest')->get($url, $options);

            return [
                'status' => $response->getStatusCode(),
                'body' => (string) $response->getBody(),
            ];
        };
    }

    /**
     * List image metadata from one approved folder. This method does not
     * decide whether any image is safe for public display.
     *
     * @return array{files:list<array<string,mixed>>,next_page_token:?string}
     */
    public function listImageFiles(string $folderId, ?string $pageToken = null, int $pageSize = 100): array
    {
        $folderId = trim($folderId);
        if (! preg_match('/^[A-Za-z0-9_-]{10,200}$/', $folderId)) {
            throw new RuntimeException('ID folder Google Drive tidak valid.');
        }
        if ($pageToken !== null && (trim($pageToken) === '' || strlen($pageToken) > 2048)) {
            throw new RuntimeException('Token halaman Google Drive tidak valid.');
        }

        $query = "'" . $folderId . "' in parents and trashed = false and mimeType contains 'image/'";
        $params = [
            'q' => $query,
            'pageSize' => max(1, min(1000, $pageSize)),
            'orderBy' => 'name',
            'fields' => 'nextPageToken,files(id,name,mimeType,modifiedTime,size,description,webViewLink,thumbnailLink,trashed)',
            'supportsAllDrives' => 'true',
            'includeItemsFromAllDrives' => 'true',
        ];
        if ($pageToken !== null) {
            $params['pageToken'] = $pageToken;
        }

        $payload = $this->get('/files', $params);
        $files = $payload['files'] ?? null;
        if (! is_array($files) || ! array_is_list($files)) {
            throw new RuntimeException('Daftar file Google Drive tidak sesuai format API.');
        }

        $normalized = [];
        $allowedImageTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'image/avif'];
        foreach ($files as $file) {
            if (! is_array($file)
                || ! preg_match('/^[A-Za-z0-9_-]{10,200}$/', (string) ($file['id'] ?? ''))
                || ! is_string($file['name'] ?? null)
                || trim($file['name']) === ''
                || ! is_string($file['mimeType'] ?? null)
                || ! str_starts_with(strtolower($file['mimeType']), 'image/')
                || (isset($file['trashed']) && ! is_bool($file['trashed']))
            ) {
                throw new RuntimeException('Metadata file Google Drive tidak lengkap atau tidak valid; snapshot dibatalkan.');
            }
            if (($file['trashed'] ?? false) === true
                || ! in_array(strtolower($file['mimeType']), $allowedImageTypes, true)
            ) {
                continue;
            }

            $normalized[] = [
                'id' => (string) $file['id'],
                'name' => substr(trim($file['name']), 0, 255),
                'mime_type' => (string) $file['mimeType'],
                'modified_time' => $this->normalizeDate($file['modifiedTime'] ?? null),
                'size' => $this->normalizeSize($file['size'] ?? null),
                'description' => substr(trim((string) ($file['description'] ?? '')), 0, 2000),
                'web_view_link' => $this->safeGoogleDriveUrl($file['webViewLink'] ?? ('https://drive.google.com/file/d/' . $file['id'] . '/view')),
                'thumbnail_link' => $this->safeGoogleDriveUrl($file['thumbnailLink'] ?? ('https://lh3.googleusercontent.com/d/' . $file['id'])),
            ];
        }

        $next = $payload['nextPageToken'] ?? null;
        if ($next !== null && (! is_string($next) || trim($next) === '' || strlen($next) > 2048)) {
            throw new RuntimeException('Token halaman lanjutan Google Drive tidak valid.');
        }

        return ['files' => $normalized, 'next_page_token' => $next];
    }

    /**
     * Public publication policy: only explicit "anyone" reader permission
     * qualifies. Authenticated-domain and link-within-domain permissions do not.
     */
    public function isPubliclyReadable(string $fileId): bool
    {
        if (! preg_match('/^[A-Za-z0-9_-]{10,200}$/', $fileId)) {
            throw new RuntimeException('ID file Google Drive tidak valid.');
        }

        // Shared-drive files can have paginated permission lists. Read every
        // page before concluding that a file is not publicly readable.
        $pageToken = null;
        $seenTokens = [];
        do {
            $params = [
                'pageSize' => 100,
                'fields' => 'nextPageToken,permissions(id,type,role)',
                'supportsAllDrives' => 'true',
            ];
            if ($pageToken !== null) {
                $params['pageToken'] = $pageToken;
            }

            $payload = $this->get('/files/' . rawurlencode($fileId) . '/permissions', $params);
            $permissions = $payload['permissions'] ?? null;
            if (! is_array($permissions) || ! array_is_list($permissions)) {
                throw new RuntimeException('Daftar izin Google Drive tidak sesuai format API.');
            }

            foreach ($permissions as $permission) {
                if (is_array($permission)
                    && ($permission['type'] ?? null) === 'anyone'
                    && ($permission['role'] ?? null) === 'reader'
                ) {
                    return true;
                }
            }

            $next = $payload['nextPageToken'] ?? null;
            if ($next !== null && (! is_string($next) || trim($next) === '' || strlen($next) > 2048)) {
                throw new RuntimeException('Token halaman izin Google Drive tidak valid.');
            }
            if ($next !== null) {
                if (isset($seenTokens[$next])) {
                    throw new RuntimeException('Pagination izin Google Drive berulang.');
                }
                $seenTokens[$next] = true;
                if (count($seenTokens) > 1000) {
                    throw new RuntimeException('Jumlah halaman izin Google Drive melebihi batas aman.');
                }
            }
            $pageToken = $next;
        } while ($pageToken !== null);

        return false;
    }

    private function get(string $path, array $params): array
    {
        $token = trim($this->tokens->accessToken());
        if ($token === '' || preg_match('/[\r\n]/', $token)) {
            throw new RuntimeException('Token akses Google Drive tidak tersedia atau tidak valid.');
        }

        $url = self::API_BASE . $path . '?' . http_build_query($params, '', '&', PHP_QUERY_RFC3986);
        try {
            $response = ($this->transport)($url, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'timeout' => 15,
                'http_errors' => false,
                'allow_redirects' => false,
            ]);
        } catch (Throwable $exception) {
            throw new RuntimeException('Koneksi Google Drive gagal.', 0, $exception);
        }

        $status = (int) ($response['status'] ?? 0);
        if ($status < 200 || $status >= 300) {
            throw new RuntimeException('Google Drive API mengembalikan HTTP ' . $status . '.');
        }

        try {
            $payload = json_decode((string) ($response['body'] ?? ''), true, 512, JSON_THROW_ON_ERROR);
        } catch (Throwable $exception) {
            throw new RuntimeException('Respons Google Drive bukan JSON yang valid.', 0, $exception);
        }
        if (! is_array($payload)) {
            throw new RuntimeException('Respons Google Drive tidak berbentuk objek JSON.');
        }

        return $payload;
    }

    private function normalizeDate(mixed $value): ?string
    {
        if (! is_string($value) || trim($value) === '') return null;
        try {
            return (new \DateTimeImmutable($value))->format('Y-m-d H:i:s');
        } catch (Throwable) {
            return null;
        }
    }

    private function normalizeSize(mixed $value): ?int
    {
        if ($value === null || filter_var($value, FILTER_VALIDATE_INT) === false) return null;
        $size = (int) $value;
        return $size >= 0 ? $size : null;
    }

    private function safeGoogleDriveUrl(mixed $value): ?string
    {
        if (! is_string($value) || filter_var($value, FILTER_VALIDATE_URL) === false) return null;
        $parts = parse_url($value);
        if (! is_array($parts)
            || strtolower((string) ($parts['scheme'] ?? '')) !== 'https'
            || ! in_array(strtolower((string) ($parts['host'] ?? '')), ['drive.google.com', 'lh3.googleusercontent.com', 'drive.usercontent.google.com'], true)
            || isset($parts['user']) || isset($parts['pass']) || isset($parts['port'])
            || isset($parts['fragment'])
        ) {
            return null;
        }
        return substr($value, 0, 2000);
    }
}
