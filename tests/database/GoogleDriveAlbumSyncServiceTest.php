<?php

use App\Contracts\DriveAccessTokenProviderInterface;
use App\Services\GoogleDriveAlbumSyncService;
use App\Services\GoogleDriveApiClient;
use CodeIgniter\Test\CIUnitTestCase;
use Config\Database;

/** @internal */
final class GoogleDriveAlbumSyncServiceTest extends CIUnitTestCase
{
    private const FOLDER = '1AbCdEfGhIjKlMnOpQrStUvWx';

    private function client(array $pages, array $permissions, ?callable $onRequest = null): GoogleDriveApiClient
    {
        $token = new class implements DriveAccessTokenProviderInterface {
            public function accessToken(): string { return 'unit-test-token'; }
        };
        return new GoogleDriveApiClient($token, static function (string $url, array $options) use ($pages, $permissions, $onRequest): array {
            if ($onRequest) $onRequest($url);
            if (str_contains($url, '/permissions?')) {
                preg_match('~/files/([^/]+)/permissions~', $url, $match);
                $id = rawurldecode($match[1] ?? '');
                return ['status' => 200, 'body' => json_encode(['permissions' => $permissions[$id] ?? []], JSON_THROW_ON_ERROR)];
            }
            parse_str((string) parse_url($url, PHP_URL_QUERY), $query);
            $key = $query['pageToken'] ?? 'first';
            return ['status' => 200, 'body' => json_encode($pages[$key] ?? ['files' => []], JSON_THROW_ON_ERROR)];
        });
    }

    protected function setUp(): void
    {
        parent::setUp();
        $db = Database::connect('tests');
        $db->table('drive_album_file')->where('source_key', 'test-album')->delete();
        $db->table('drive_album_sync_log')->where('source_key', 'test-album')->delete();
    }

    public function testSyncStoresMetadataAndRequiresSeparatePublicationApproval(): void
    {
        $id = 'AbCdEfGhIjKlMnOpQrStUvWx';
        $client = $this->client(['first' => ['files' => [[
            'id' => $id, 'name' => 'Foto.jpg', 'mimeType' => 'image/jpeg', 'size' => '1000',
        ]]]], [$id => [['type' => 'anyone', 'role' => 'reader']]]);
        $db = Database::connect('tests');
        $service = new GoogleDriveAlbumSyncService($client, $db);

        $result = $service->sync('test-album', self::FOLDER);
        $this->assertTrue($result['success']);
        $row = $db->table('drive_album_file')->where('source_key', 'test-album')->get()->getRowArray();
        $this->assertSame(1, (int) $row['public_readable']);
        $this->assertSame(0, (int) $row['publication_approved']);
        $this->assertSame(1, (int) $row['available']);
    }

    public function testSyncPreservesApprovalAndMarksRemovedFilesUnavailable(): void
    {
        $db = Database::connect('tests');
        $id = 'AbCdEfGhIjKlMnOpQrStUvWx';
        $db->table('drive_album_file')->insert([
            'source_key' => 'test-album', 'folder_id' => self::FOLDER, 'drive_file_id' => $id,
            'nama_file' => 'Foto lama.jpg', 'mime_type' => 'image/jpeg', 'publication_approved' => 1,
            'available' => 1, 'synced_at' => date('Y-m-d H:i:s'),
        ]);
        $service = new GoogleDriveAlbumSyncService($this->client(['first' => ['files' => [[
            'id' => $id, 'name' => 'Foto baru.jpg', 'mimeType' => 'image/jpeg',
        ]]]], [$id => []]), $db);
        $this->assertTrue($service->sync('test-album', self::FOLDER)['success']);
        $row = $db->table('drive_album_file')->where('source_key', 'test-album')->get()->getRowArray();
        $this->assertSame(1, (int) $row['publication_approved']);
        $this->assertSame(0, (int) $row['public_readable']);

        $empty = new GoogleDriveAlbumSyncService($this->client(['first' => ['files' => []]], []), $db);
        $this->assertTrue($empty->sync('test-album', self::FOLDER)['success']);
        $row = $db->table('drive_album_file')->where('source_key', 'test-album')->get()->getRowArray();
        $this->assertSame(0, (int) $row['available']);
    }

    public function testApiFailurePreservesPreviousSnapshot(): void
    {
        $db = Database::connect('tests');
        $id = 'AbCdEfGhIjKlMnOpQrStUvWx';
        $db->table('drive_album_file')->insert([
            'source_key' => 'test-album', 'folder_id' => self::FOLDER, 'drive_file_id' => $id,
            'nama_file' => 'Foto.jpg', 'mime_type' => 'image/jpeg', 'publication_approved' => 1,
            'available' => 1, 'synced_at' => date('Y-m-d H:i:s'),
        ]);
        $badClient = new GoogleDriveApiClient(
            new class implements DriveAccessTokenProviderInterface { public function accessToken(): string { return 'x'; } },
            static fn (): array => ['status' => 503, 'body' => '{}']
        );
        $service = new GoogleDriveAlbumSyncService($badClient, $db);
        $this->assertFalse($service->sync('test-album', self::FOLDER)['success']);
        $row = $db->table('drive_album_file')->where('source_key', 'test-album')->get()->getRowArray();
        $this->assertSame(1, (int) $row['available']);
        $this->assertSame(1, (int) $row['publication_approved']);
    }
}
