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
