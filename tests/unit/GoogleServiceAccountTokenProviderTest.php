<?php

use App\Services\GoogleServiceAccountTokenProvider;
use CodeIgniter\Test\CIUnitTestCase;

/** @internal */
final class GoogleServiceAccountTokenProviderTest extends CIUnitTestCase
{
    private function credentialsFile(): array
    {
        $key = openssl_pkey_new(['private_key_type' => OPENSSL_KEYTYPE_RSA, 'private_key_bits' => 2048]);
        $this->assertNotFalse($key);
        $privateKey = '';
        $this->assertTrue(openssl_pkey_export($key, $privateKey));

        $path = tempnam(sys_get_temp_dir(), 'ppid-drive-');
        $this->assertNotFalse($path);
        file_put_contents($path, json_encode([
            'type' => 'service_account',
            'client_email' => 'ppid-drive-test@example.iam.gserviceaccount.com',
            'private_key' => $privateKey,
            'private_key_id' => 'test-key-id',
            'token_uri' => 'https://oauth2.googleapis.com/token',
        ], JSON_THROW_ON_ERROR));

        return [$path, $privateKey];
    }

    public function testCreatesAndReusesShortLivedBearerTokenWithoutPersistingCredentials(): void
    {
        [$path] = $this->credentialsFile();
        $requests = [];
        try {
            $provider = new GoogleServiceAccountTokenProvider($path, static function (string $url, array $options) use (&$requests): array {
                $requests[] = [$url, $options];
                return [
                    'status' => 200,
                    'body' => '{"access_token":"short-lived-token","token_type":"Bearer","expires_in":3600}',
                ];
            });

            $this->assertSame('short-lived-token', $provider->accessToken());
            $this->assertSame('short-lived-token', $provider->accessToken());
            $this->assertCount(1, $requests);
            $this->assertSame('https://oauth2.googleapis.com/token', $requests[0][0]);
            $this->assertFalse($requests[0][1]['allow_redirects']);

            parse_str((string) $requests[0][1]['form_params']['grant_type'], $unused);
            $assertion = explode('.', $requests[0][1]['form_params']['assertion']);
            $this->assertCount(3, $assertion);
            $claims = json_decode(base64_decode(strtr($assertion[1], '-_', '+/') . str_repeat('=', (4 - strlen($assertion[1]) % 4) % 4)), true, 512, JSON_THROW_ON_ERROR);
            $this->assertSame('ppid-drive-test@example.iam.gserviceaccount.com', $claims['iss']);
            $this->assertSame('https://www.googleapis.com/auth/drive.readonly', $claims['scope']);
            $this->assertSame('https://oauth2.googleapis.com/token', $claims['aud']);
        } finally {
            @unlink($path);
        }
    }

    public function testRejectsCredentialFilesInsideRepository(): void
    {
        $path = ROOTPATH . 'drive-service-account-test.json';
        file_put_contents($path, '{}');
        try {
            $provider = new GoogleServiceAccountTokenProvider($path, static fn (): array => [
                'status' => 200,
                'body' => '{"access_token":"x","token_type":"Bearer","expires_in":3600}',
            ]);
            $this->expectException(RuntimeException::class);
            $provider->accessToken();
        } finally {
            @unlink($path);
        }
    }

    public function testRejectsMalformedOAuthTokenResponse(): void
    {
        [$path] = $this->credentialsFile();
        try {
            $provider = new GoogleServiceAccountTokenProvider($path, static fn (): array => [
                'status' => 200,
                'body' => '{"access_token":"bad","token_type":"MAC","expires_in":3600}',
            ]);
            $this->expectException(RuntimeException::class);
            $provider->accessToken();
        } finally {
            @unlink($path);
        }
    }

    public function testMissingCredentialsFailClosedBeforeNetworkRequest(): void
    {
        $called = false;
        $provider = new GoogleServiceAccountTokenProvider('', static function () use (&$called): array {
            $called = true;
            return ['status' => 200, 'body' => '{}'];
        });

        $this->expectException(RuntimeException::class);
        try {
            $provider->accessToken();
        } finally {
            $this->assertFalse($called);
        }
    }
}
