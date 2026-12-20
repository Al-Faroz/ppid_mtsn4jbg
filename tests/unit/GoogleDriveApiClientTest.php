<?php

use App\Contracts\DriveAccessTokenProviderInterface;
use App\Services\GoogleDriveApiClient;
use CodeIgniter\Test\CIUnitTestCase;

/** @internal */
final class GoogleDriveApiClientTest extends CIUnitTestCase
{
    private function tokenProvider(): DriveAccessTokenProviderInterface
    {
        return new class implements DriveAccessTokenProviderInterface {
            public function accessToken(): string
            {
                return 'unit-test-token';
            }
        };
    }

    public function testListsOnlyValidatedImageMetadataFromApprovedFolder(): void
    {
        $captured = [];
        $client = new GoogleDriveApiClient($this->tokenProvider(), static function (string $url, array $options) use (&$captured): array {
            $captured = [$url, $options];
            return [
                'status' => 200,
                'body' => json_encode([
                    'nextPageToken' => 'next-page',
                    'files' => [
                        [
                            'id' => 'AbCdEfGhIjKlMnOpQrStUvWx',
                            'name' => 'Foto kegiatan.jpg',
                            'mimeType' => 'image/jpeg',
                            'modifiedTime' => '2026-12-19T08:00:00.000Z',
                            'size' => '2048',
                            'description' => 'Dokumentasi',
                            'webViewLink' => 'https://drive.google.com/file/d/AbCdEfGhIjKlMnOpQrStUvWx/view',
                            'thumbnailLink' => 'https://lh3.googleusercontent.com/thumbnail',
                        ],
                        [
                            'id' => 'BcCdEfGhIjKlMnOpQrStUvWx',
                            'name' => 'Bukan gambar',
                            'mimeType' => 'application/pdf',
                        ],
                        [
                            'id' => 'CcCdEfGhIjKlMnOpQrStUvWx',
                            'name' => 'Ilustrasi.svg',
                            'mimeType' => 'image/svg+xml',
                        ],
                    ],
                ], JSON_THROW_ON_ERROR),
            ];
        });

        $result = $client->listImageFiles('1AbCdEfGhIjKlMnOpQrStUvWx', 'page-2', 2000);

        $this->assertCount(1, $result['files']);
        $this->assertSame('image/jpeg', $result['files'][0]['mime_type']);
        $this->assertSame(2048, $result['files'][0]['size']);
        $this->assertSame('2026-12-19 08:00:00', $result['files'][0]['modified_time']);
        $this->assertSame('next-page', $result['next_page_token']);
        parse_str((string) parse_url($captured[0], PHP_URL_QUERY), $query);
        $this->assertSame("'1AbCdEfGhIjKlMnOpQrStUvWx' in parents and trashed = false and mimeType contains 'image/'", $query['q']);
        $this->assertSame('1000', $query['pageSize']);
        $this->assertSame('page-2', $query['pageToken']);
        $this->assertSame('Bearer unit-test-token', $captured[1]['headers']['Authorization']);
        $this->assertFalse($captured[1]['allow_redirects']);
    }

    public function testMalformedDriveFileMetadataRejectsTheWholeSnapshot(): void
    {
        $client = new GoogleDriveApiClient($this->tokenProvider(), static fn (): array => [
            'status' => 200,
            'body' => json_encode(['files' => [
                ['id' => 'AbCdEfGhIjKlMnOpQrStUvWx', 'name' => 'Foto valid.jpg', 'mimeType' => 'image/jpeg'],
                ['id' => '../invalid', 'name' => 'Metadata rusak', 'mimeType' => 'image/jpeg'],
            ]], JSON_THROW_ON_ERROR),
        ]);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('snapshot dibatalkan');
        $client->listImageFiles('1AbCdEfGhIjKlMnOpQrStUvWx');
    }

    public function testRejectsInvalidFolderBeforeMakingRequest(): void
    {
        $called = false;
        $client = new GoogleDriveApiClient($this->tokenProvider(), static function () use (&$called): array {
            $called = true;
            return ['status' => 200, 'body' => '{"files":[]}'];
        });

        $this->expectException(RuntimeException::class);
        try {
            $client->listImageFiles('../../private');
        } finally {
            $this->assertFalse($called);
        }
    }

    public function testPublicPermissionRequiresAnyoneReader(): void
    {
        $client = new GoogleDriveApiClient($this->tokenProvider(), static fn (): array => [
            'status' => 200,
            'body' => json_encode(['permissions' => [
                ['type' => 'domain', 'role' => 'reader'],
                ['type' => 'anyone', 'role' => 'commenter'],
            ]], JSON_THROW_ON_ERROR),
        ]);
        $this->assertFalse($client->isPubliclyReadable('AbCdEfGhIjKlMnOpQrStUvWx'));

        $publicClient = new GoogleDriveApiClient($this->tokenProvider(), static fn (): array => [
            'status' => 200,
            'body' => '{"permissions":[{"type":"anyone","role":"reader"}]}',
        ]);
        $this->assertTrue($publicClient->isPubliclyReadable('AbCdEfGhIjKlMnOpQrStUvWx'));
    }

    public function testPublicPermissionIsFoundOnLaterSharedDrivePage(): void
    {
        $requests = [];
        $client = new GoogleDriveApiClient($this->tokenProvider(), static function (string $url, array $options) use (&$requests): array {
            $requests[] = $url;
            parse_str((string) parse_url($url, PHP_URL_QUERY), $query);
            if (($query['pageToken'] ?? null) === 'second-page') {
                return [
                    'status' => 200,
                    'body' => '{"permissions":[{"type":"anyone","role":"reader"}]}',
                ];
            }
            return [
                'status' => 200,
                'body' => '{"nextPageToken":"second-page","permissions":[{"type":"user","role":"writer"}]}',
            ];
        });

        $this->assertTrue($client->isPubliclyReadable('AbCdEfGhIjKlMnOpQrStUvWx'));
        $this->assertCount(2, $requests);
        parse_str((string) parse_url($requests[0], PHP_URL_QUERY), $firstQuery);
        parse_str((string) parse_url($requests[1], PHP_URL_QUERY), $secondQuery);
        $this->assertSame('100', $firstQuery['pageSize']);
        $this->assertSame('second-page', $secondQuery['pageToken']);
    }

    public function testRepeatedPermissionPageTokenIsRejected(): void
    {
        $client = new GoogleDriveApiClient($this->tokenProvider(), static fn (): array => [
            'status' => 200,
            'body' => '{"nextPageToken":"repeat","permissions":[]}',
        ]);

        $this->expectException(RuntimeException::class);
        $client->isPubliclyReadable('AbCdEfGhIjKlMnOpQrStUvWx');
    }

    public function testApiErrorsAndMalformedPayloadsAreRejected(): void
    {
        $denied = new GoogleDriveApiClient($this->tokenProvider(), static fn (): array => [
            'status' => 403,
            'body' => '{"error":"forbidden"}',
        ]);
        try {
            $denied->listImageFiles('1AbCdEfGhIjKlMnOpQrStUvWx');
            $this->fail('HTTP 403 harus ditolak.');
        } catch (RuntimeException $exception) {
            $this->assertStringContainsString('HTTP 403', $exception->getMessage());
        }

        $malformed = new GoogleDriveApiClient($this->tokenProvider(), static fn (): array => [
            'status' => 200,
            'body' => 'not-json',
        ]);
        $this->expectException(RuntimeException::class);
        $malformed->listImageFiles('1AbCdEfGhIjKlMnOpQrStUvWx');
    }

    public function testRejectsMalformedFileAndPermissionIdentifiers(): void
    {
        $client = new GoogleDriveApiClient($this->tokenProvider(), static fn (): array => [
            'status' => 200,
            'body' => '{"permissions":[]}',
        ]);
        $this->expectException(RuntimeException::class);
        $client->isPubliclyReadable('../other-file');
    }
}
