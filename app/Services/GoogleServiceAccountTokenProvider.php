<?php

namespace App\Services;

use App\Contracts\DriveAccessTokenProviderInterface;
use Closure;
use RuntimeException;
use Throwable;

/**
 * Optional Google service-account OAuth provider.
 *
 * The JSON key must be mounted outside the repository and referenced through
 * PPID_GOOGLE_DRIVE_SERVICE_ACCOUNT_FILE. No credential material is persisted.
 */
class GoogleServiceAccountTokenProvider implements DriveAccessTokenProviderInterface
{
    private const TOKEN_URL = 'https://oauth2.googleapis.com/token';
    private const DRIVE_SCOPE = 'https://www.googleapis.com/auth/drive.readonly';

    /** @var Closure(string, array<string, mixed>): array{status:int,body:string} */
    private Closure $transport;
    private ?string $cachedToken = null;
    private int $cachedUntil = 0;

    public function __construct(?string $credentialsPath = null, ?Closure $transport = null)
    {
        $this->credentialsPath = $credentialsPath ?? trim((string) env('PPID_GOOGLE_DRIVE_SERVICE_ACCOUNT_FILE', ''));
        $this->transport = $transport ?? static function (string $url, array $options): array {
            $response = service('curlrequest')->post($url, $options);

            return [
                'status' => $response->getStatusCode(),
                'body' => (string) $response->getBody(),
            ];
        };
    }

    private string $credentialsPath;

    public function accessToken(): string
    {
        if ($this->cachedToken !== null && time() < $this->cachedUntil) {
            return $this->cachedToken;
        }

        $credentials = $this->readCredentials();
        $now = time();
        $header = ['alg' => 'RS256', 'typ' => 'JWT'];
        if (! empty($credentials['private_key_id'])) {
            $header['kid'] = (string) $credentials['private_key_id'];
        }
        $claims = [
            'iss' => $credentials['client_email'],
            'scope' => self::DRIVE_SCOPE,
            'aud' => self::TOKEN_URL,
            'iat' => $now,
            'exp' => $now + 3600,
        ];

        $unsigned = $this->base64Url(json_encode($header, JSON_THROW_ON_ERROR))
            . '.' . $this->base64Url(json_encode($claims, JSON_THROW_ON_ERROR));
        $privateKey = openssl_pkey_get_private($credentials['private_key']);
        if ($privateKey === false) {
            throw new RuntimeException('Private key Google Drive tidak dapat dibuka.');
        }

        try {
            $signature = '';
            if (! openssl_sign($unsigned, $signature, $privateKey, OPENSSL_ALGO_SHA256)) {
                throw new RuntimeException('JWT Google Drive gagal ditandatangani.');
            }
        } finally {
            openssl_free_key($privateKey);
        }

        $assertion = $unsigned . '.' . $this->base64Url($signature);
        try {
            $response = ($this->transport)(self::TOKEN_URL, [
                'form_params' => [
                    'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
                    'assertion' => $assertion,
                ],
                'headers' => ['Accept' => 'application/json'],
                'timeout' => 15,
                'http_errors' => false,
                'allow_redirects' => false,
            ]);
        } catch (Throwable $exception) {
            throw new RuntimeException('Permintaan token Google Drive gagal.', 0, $exception);
        }

        $status = (int) ($response['status'] ?? 0);
        if ($status < 200 || $status >= 300) {
            throw new RuntimeException('Endpoint token Google mengembalikan HTTP ' . $status . '.');
        }

        try {
            $payload = json_decode((string) ($response['body'] ?? ''), true, 512, JSON_THROW_ON_ERROR);
        } catch (Throwable $exception) {
            throw new RuntimeException('Respons token Google bukan JSON yang valid.', 0, $exception);
        }

        $token = is_array($payload) ? trim((string) ($payload['access_token'] ?? '')) : '';
        $tokenType = is_array($payload) ? strtolower(trim((string) ($payload['token_type'] ?? ''))) : '';
        $expiresIn = is_array($payload) ? filter_var($payload['expires_in'] ?? null, FILTER_VALIDATE_INT) : false;
        if ($token === '' || preg_match('/[\r\n]/', $token) || $tokenType !== 'bearer'
            || $expiresIn === false || $expiresIn < 60 || $expiresIn > 3600
        ) {
            throw new RuntimeException('Respons token Google tidak memenuhi kontrak OAuth Bearer.');
        }

        $this->cachedToken = $token;
        $this->cachedUntil = $now + max(1, $expiresIn - 60);

        return $token;
    }

    private function readCredentials(): array
    {
        if ($this->credentialsPath === '') {
            throw new RuntimeException('Path kredensial Google Drive belum dikonfigurasi.');
        }
        $path = realpath($this->credentialsPath);
        $root = realpath(ROOTPATH);
        if ($path === false || ! is_file($path) || ! is_readable($path)
            || ($root !== false && str_starts_with($path, rtrim($root, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR))
        ) {
            throw new RuntimeException('File kredensial Google Drive harus tersedia dan berada di luar repository.');
        }

        $raw = file_get_contents($path);
        if ($raw === false || strlen($raw) > 65536) {
            throw new RuntimeException('File kredensial Google Drive tidak dapat dibaca atau ukurannya tidak valid.');
        }
        try {
            $credentials = json_decode($raw, true, 512, JSON_THROW_ON_ERROR);
        } catch (Throwable $exception) {
            throw new RuntimeException('File kredensial Google Drive bukan JSON yang valid.', 0, $exception);
        }

        if (! is_array($credentials)
            || ($credentials['type'] ?? null) !== 'service_account'
            || ! filter_var($credentials['client_email'] ?? null, FILTER_VALIDATE_EMAIL)
            || ! is_string($credentials['private_key'] ?? null)
            || ! str_contains($credentials['private_key'], 'BEGIN PRIVATE KEY')
            || ($credentials['token_uri'] ?? null) !== self::TOKEN_URL
        ) {
            throw new RuntimeException('File kredensial bukan konfigurasi service account Google yang didukung.');
        }

        return $credentials;
    }

    private function base64Url(string $value): string
    {
        return rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
    }
}
