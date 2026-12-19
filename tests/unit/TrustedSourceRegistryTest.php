<?php

use App\Libraries\TrustedSourceRegistry;
use CodeIgniter\Test\CIUnitTestCase;

/** @internal */
final class TrustedSourceRegistryTest extends CIUnitTestCase
{
    public function testDriveSourcesOnlyAcceptUniqueWellFormedFolderEntries(): void
    {
        $sources = TrustedSourceRegistry::driveSources(
            "album_utama|Album Utama|1AbCdEfGhIjKlMnOpQrStUvWxYz\n"
            . "album_utama|Duplikat|1ZyXwVuTsRqPoNmLkJiHgFeDcBa\n"
            . "invalid|Tanpa ID|"
        );

        $this->assertCount(1, $sources);
        $this->assertSame('1AbCdEfGhIjKlMnOpQrStUvWxYz', $sources['album_utama']['folder_id']);
    }

    public function testReferencedDriveAndEmbedSourcesCannotBeRemovedOrRepointed(): void
    {
        $references = [
            'album_utama' => ['Album Dokumentasi'],
            'dashboard' => ['Dashboard Publik'],
        ];
        $current = [
            'album_utama' => ['folder_id' => '1AbCdEfGhIjKlMnOpQrStUvWxYz', 'label' => 'Album Utama'],
            'dashboard' => ['origin' => 'https://dashboard.madrasah.example', 'path_prefix' => '/ppid-view', 'label' => 'Dashboard'],
        ];
        $proposed = [
            'album_utama' => ['folder_id' => '1AbCdEfGhIjKlMnOpQrStUvWxYz', 'label' => 'Dokumentasi Madrasah'],
            'dashboard' => ['origin' => 'https://new-dashboard.madrasah.example', 'path_prefix' => '/ppid-view', 'label' => 'Dashboard'],
        ];

        $changed = TrustedSourceRegistry::findReferencedSourceChanges(
            $references,
            $current,
            $proposed,
            ['folder_id']
        );
        $this->assertSame([], $changed, 'The Drive check must compare only the folder identity.');

        $changed = TrustedSourceRegistry::findReferencedSourceChanges(
            $references,
            $current,
            $proposed,
            ['origin', 'path_prefix']
        );
        $this->assertSame(['dashboard' => ['Dashboard Publik']], $changed);

        $proposedWithoutDrive = $proposed;
        unset($proposedWithoutDrive['album_utama']);
        $changed = TrustedSourceRegistry::findReferencedSourceChanges(
            $references,
            $current,
            $proposedWithoutDrive,
            ['folder_id']
        );
        $this->assertSame(['album_utama' => ['Album Dokumentasi']], $changed);
    }

    public function testEmbedUrlMustStayInsideApprovedHttpsOriginAndPathPrefix(): void
    {
        $sources = TrustedSourceRegistry::embedSources(
            "dashboard|Dashboard Internal|https://dashboard.madrasah.example|/ppid-view"
        );

        $this->assertArrayHasKey('dashboard', $sources);
        $this->assertSame(
            'https://dashboard.madrasah.example/ppid-view/rekap',
            TrustedSourceRegistry::resolveEmbedUrl('dashboard', '/ppid-view/rekap', $sources)
        );
        $this->assertNull(TrustedSourceRegistry::resolveEmbedUrl('dashboard', '/other/rekap', $sources));
        $this->assertNull(TrustedSourceRegistry::resolveEmbedUrl('dashboard', 'https://evil.example/ppid-view', $sources));
        $this->assertNull(TrustedSourceRegistry::resolveEmbedUrl('dashboard', '/ppid-view/%2e%2e/admin', $sources));
        $this->assertNull(TrustedSourceRegistry::resolveEmbedUrl('dashboard', '/ppid-view/page?next=https://evil.example', $sources));
        $this->assertNull(TrustedSourceRegistry::resolveEmbedUrl('dashboard', '/ppid-view/%252e%252e/admin', $sources));
        $this->assertNull(TrustedSourceRegistry::resolveEmbedUrl('unknown', '/ppid-view/rekap', $sources));
    }

    public function testEmbedRegistryRejectsNonHttpsOriginsAndPathTraversal(): void
    {
        $sources = TrustedSourceRegistry::embedSources(
            "http_app|HTTP App|http://internal.example|/app\n"
            . "traversal|Traversal|https://internal.example|/app/../admin"
        );

        $this->assertSame([], $sources);
    }
}
