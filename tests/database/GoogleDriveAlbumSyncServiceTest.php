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
        $db->table('settings')->where('class', 'Ppid')->where('key', 'drive_album_sources')->where('context', null)->delete();
        $db->table('settings')->insert([
            'class' => 'Ppid',
            'key' => 'drive_album_sources',
            'value' => 'test-album|Test Album|' . self::FOLDER,
            'type' => 'string',
            'context' => null,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public function testSyncAutomaticallyMakesPubliclyReadableFolderPhotosAvailable(): void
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
        $this->assertSame(1, (int) $row['available']);
        $this->assertSame('https://lh3.googleusercontent.com/d/' . $id, $row['thumbnail_url']);
        $log = $db->table('drive_album_sync_log')->where('source_key', 'test-album')->orderBy('id', 'DESC')->get(1)->getRowArray();
        $this->assertSame(self::FOLDER, $log['folder_id']);
    }

    public function testSyncPreservesApprovalAndMarksRemovedFilesUnavailable(): void
    {
        $db = Database::connect('tests');
        $id = 'AbCdEfGhIjKlMnOpQrStUvWx';
        $db->table('drive_album_file')->insert([
            'source_key' => 'test-album', 'folder_id' => self::FOLDER, 'drive_file_id' => $id,
            'nama_file' => 'Foto lama.jpg', 'mime_type' => 'image/jpeg',
            'available' => 1, 'synced_at' => date('Y-m-d H:i:s'),
        ]);
        $service = new GoogleDriveAlbumSyncService($this->client(['first' => ['files' => [[
            'id' => $id, 'name' => 'Foto baru.jpg', 'mimeType' => 'image/jpeg',
        ]]]], [$id => []]), $db);
        $this->assertTrue($service->sync('test-album', self::FOLDER)['success']);
        $row = $db->table('drive_album_file')->where('source_key', 'test-album')->get()->getRowArray();
        $this->assertSame(0, (int) $row['public_readable']);

        $empty = new GoogleDriveAlbumSyncService($this->client(['first' => ['files' => []]], []), $db);
        $this->assertTrue($empty->sync('test-album', self::FOLDER)['success']);
        $row = $db->table('drive_album_file')->where('source_key', 'test-album')->get()->getRowArray();
        $this->assertSame(0, (int) $row['available']);
    }

    public function testPermissionOnLaterPageMakesPhotoPublicInAlbumSnapshot(): void
    {
        $id = 'AbCdEfGhIjKlMnOpQrStUvWx';
        $token = new class implements DriveAccessTokenProviderInterface {
            public function accessToken(): string { return 'unit-test-token'; }
        };
        $permissionRequests = 0;
        $client = new GoogleDriveApiClient($token, static function (string $url, array $options) use (&$permissionRequests, $id): array {
            if (str_contains($url, '/permissions?')) {
                $permissionRequests++;
                return [
                    'status' => 200,
                    'body' => $permissionRequests === 1
                        ? '{"nextPageToken":"permissions-page-2","permissions":[{"type":"user","role":"writer"}]}'
                        : '{"permissions":[{"type":"anyone","role":"reader"}]}',
                ];
            }
            return [
                'status' => 200,
                'body' => json_encode(['files' => [[
                    'id' => $id, 'name' => 'Foto publik.jpg', 'mimeType' => 'image/jpeg',
                ]]], JSON_THROW_ON_ERROR),
            ];
        });

        $db = Database::connect('tests');
        $service = new GoogleDriveAlbumSyncService($client, $db);
        $result = $service->sync('test-album', self::FOLDER);

        $this->assertTrue($result['success']);
        $this->assertSame(2, $permissionRequests);
        $row = $db->table('drive_album_file')->where('source_key', 'test-album')
            ->where('drive_file_id', $id)->get()->getRowArray();
        $this->assertSame(1, (int) $row['public_readable']);
        $this->assertSame(1, (int) $row['available']);
    }

    public function testPermissionApiFailurePreservesPreviousAlbumSnapshot(): void
    {
        $db = Database::connect('tests');
        $id = 'AbCdEfGhIjKlMnOpQrStUvWx';
        $db->table('drive_album_file')->insert([
            'source_key' => 'test-album', 'folder_id' => self::FOLDER, 'drive_file_id' => $id,
            'nama_file' => 'Foto lama.jpg', 'mime_type' => 'image/jpeg',
            'available' => 1, 'public_readable' => 1, 'synced_at' => date('Y-m-d H:i:s'),
        ]);
        $token = new class implements DriveAccessTokenProviderInterface {
            public function accessToken(): string { return 'unit-test-token'; }
        };
        $client = new GoogleDriveApiClient($token, static function (string $url, array $options): array {
            if (str_contains($url, '/permissions?')) {
                return ['status' => 503, 'body' => '{}'];
            }
            return ['status' => 200, 'body' => '{"files":[{"id":"AbCdEfGhIjKlMnOpQrStUvWx","name":"Foto baru.jpg","mimeType":"image/jpeg"}]}'];
        });

        $service = new GoogleDriveAlbumSyncService($client, $db);
        $this->assertFalse($service->sync('test-album', self::FOLDER)['success']);
        $row = $db->table('drive_album_file')->where('source_key', 'test-album')
            ->where('drive_file_id', $id)->get()->getRowArray();
        $this->assertSame('Foto lama.jpg', $row['nama_file']);
        $this->assertSame(1, (int) $row['available']);
        $this->assertSame(1, (int) $row['public_readable']);
    }

    public function testSnapshotIsRejectedWhenTrustedFolderChangesDuringRemoteRead(): void
    {
        $db = Database::connect('tests');
        $id = 'AbCdEfGhIjKlMnOpQrStUvWx';
        $db->table('drive_album_file')->insert([
            'source_key' => 'test-album', 'folder_id' => self::FOLDER, 'drive_file_id' => $id,
            'nama_file' => 'Foto lama.jpg', 'mime_type' => 'image/jpeg',
            'available' => 1, 'public_readable' => 1, 'synced_at' => date('Y-m-d H:i:s'),
        ]);
        $db->table('settings')->where('class', 'Ppid')->where('key', 'drive_album_sources')->where('context', null)
            ->update(['value' => 'test-album|Test Album|1ZyXwVuTsRqPoNmLkJiHgFeDcBa']);

        $service = new GoogleDriveAlbumSyncService($this->client(['first' => ['files' => [[
            'id' => $id, 'name' => 'Foto baru.jpg', 'mimeType' => 'image/jpeg',
        ]]]], [$id => [['type' => 'anyone', 'role' => 'reader']]]), $db);

        $result = $service->sync('test-album', self::FOLDER);
        $this->assertFalse($result['success']);
        $row = $db->table('drive_album_file')->where('source_key', 'test-album')->where('drive_file_id', $id)->get()->getRowArray();
        $this->assertSame('Foto lama.jpg', $row['nama_file']);
        $this->assertSame(1, (int) $row['available']);
        $this->assertStringContainsString('berubah selama sinkronisasi', $result['message']);
    }

    public function testSyncUsesPerSourceAdvisoryLockToRejectOverlappingRuns(): void
    {
        $lockDb = Database::connect('tests', false);
        $serviceDb = Database::connect('tests', false);
        $lockName = 'ppid_drive_' . substr(hash('sha256', 'test-album'), 0, 48);
        $lock = $lockDb->query('SELECT GET_LOCK(?, 0) AS acquired', [$lockName])->getRowArray();
        $this->assertSame(1, (int) ($lock['acquired'] ?? 0));

        try {
            $service = new GoogleDriveAlbumSyncService($this->client(['first' => ['files' => []]], []), $serviceDb);
            $result = $service->sync('test-album', self::FOLDER);
            $this->assertFalse($result['success']);
            $this->assertStringContainsString('sedang berjalan', $result['message']);
        } finally {
            $lockDb->query('SELECT RELEASE_LOCK(?)', [$lockName]);
            $lockDb->close();
            $serviceDb->close();
        }
    }

    public function testApiFailurePreservesPreviousSnapshot(): void
    {
        $db = Database::connect('tests');
        $id = 'AbCdEfGhIjKlMnOpQrStUvWx';
        $db->table('drive_album_file')->insert([
            'source_key' => 'test-album', 'folder_id' => self::FOLDER, 'drive_file_id' => $id,
            'nama_file' => 'Foto.jpg', 'mime_type' => 'image/jpeg',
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
    }
}
