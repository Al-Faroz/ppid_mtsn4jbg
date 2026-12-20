<?php

use CodeIgniter\Test\CIUnitTestCase;

/** @internal */
final class DriveAlbumSyncCommandTest extends CIUnitTestCase
{
    public function testScheduledCommandUsesOnlyTrustedSourcesAndAutomaticTrigger(): void
    {
        $source = file_get_contents(APPPATH . 'Commands/DriveAlbumSync.php');
        $this->assertStringContainsString('TrustedSourceRegistry::driveSources()', $source);
        $this->assertStringContainsString('->sync($source[\'key\'], $source[\'folder_id\'], \'otomatis\')', $source);
        $this->assertStringContainsString('protected $name = \'drive:sync-albums\'', $source);
        $this->assertStringContainsString('return EXIT_ERROR', $source);
    }

    public function testSyncSerializesSameSourceAndRevalidatesFolderBeforePublishingSnapshot(): void
    {
        $source = file_get_contents(APPPATH . 'Services/GoogleDriveAlbumSyncService.php');
        $lock = strpos($source, 'SELECT GET_LOCK(?, 0)');
        $remoteRead = strpos($source, '$this->client->listImageFiles');
        $transaction = strpos($source, '$this->db->transBegin()');
        $typeLock = strpos($source, 'SELECT id FROM jenis_objek WHERE kode = ? FOR UPDATE');
        $settingRead = strpos($source, "->where('key', 'drive_album_sources')");
        $identityCheck = strpos($source, 'hash_equals(');
        $snapshotWrite = strpos($source, "->table('drive_album_file')");

        foreach ([$lock, $remoteRead, $transaction, $typeLock, $settingRead, $identityCheck, $snapshotWrite] as $position) {
            $this->assertNotFalse($position);
        }
        $this->assertLessThan($remoteRead, $lock);
        $this->assertLessThan($transaction, $remoteRead);
        $this->assertLessThan($typeLock, $transaction);
        $this->assertLessThan($settingRead, $typeLock);
        $this->assertLessThan($identityCheck, $settingRead);
        $this->assertLessThan($snapshotWrite, $identityCheck);
        $this->assertStringContainsString("->orderBy('id', 'DESC')->get(1)", $source);
        $this->assertStringContainsString('SELECT RELEASE_LOCK(?)', $source);
        $this->assertStringContainsString('finally {', $source);
    }

    public function testDriveSyncHistoryIsScopedToFolderIdentityAndUpgradePatchIsRegistered(): void
    {
        $schema = file_get_contents(ROOTPATH . 'database/schema.sql');
        $patch = file_get_contents(ROOTPATH . 'database/patches/008_drive_sync_log_folder_identity.sql');
        $upgrade = file_get_contents(ROOTPATH . 'scripts/db-upgrade-v3.1.ps1');
        $service = file_get_contents(APPPATH . 'Services/GoogleDriveAlbumSyncService.php');
        $controller = file_get_contents(APPPATH . 'Controllers/Manager/ObjekController.php');

        $this->assertStringContainsString('folder_id VARCHAR(200) NULL', $schema);
        $this->assertStringContainsString('ALTER TABLE drive_album_sync_log ADD COLUMN folder_id VARCHAR(200) NULL', $patch);
        $this->assertStringContainsString('CREATE INDEX idx_drive_album_sync_source_folder_created', $patch);
        $this->assertStringContainsString('008_drive_sync_log_folder_identity.sql', $upgrade);
        $this->assertStringContainsString('\'folder_id\' => $folderId', $service);
        $this->assertStringContainsString('->where(\'folder_id\', $folderId)', $controller);
    }

    public function testDriveSourceManagementAndPublicAlbumRendererUseSameAllowlist(): void
    {
        $command = file_get_contents(APPPATH . 'Commands/DriveAlbumSync.php');
        $controller = file_get_contents(APPPATH . 'Controllers/Manager/ObjekController.php');
        $renderer = file_get_contents(APPPATH . 'Services/PageRendererService.php');
        $this->assertStringContainsString('TrustedSourceRegistry::driveSources()', $command);
        $this->assertStringContainsString('TrustedSourceRegistry::driveSources()', $controller);
        $this->assertStringContainsString('TrustedSourceRegistry::driveSources()', $renderer);
    }
}
