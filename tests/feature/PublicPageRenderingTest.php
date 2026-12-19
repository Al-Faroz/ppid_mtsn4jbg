<?php

use CodeIgniter\\Test\\CIUnitTestCase;
use CodeIgniter\\Test\\FeatureTestTrait;
use Config\\Database;

/** @internal */
final class PublicPageRenderingTest extends CIUnitTestCase
{
    use FeatureTestTrait;

    private string $suffix;
    private array $pageIds = [];
    private array $blockIds = [];
    private array $redirectPaths = [];

    protected function setUp(): void
    {
        parent::setUp();
        $this->db = Database::connect('tests');
        $this->suffix = strtolower(bin2hex(random_bytes(5)));
    }

    protected function tearDown(): void
    {
        if ($this->blockIds !== []) $this->db->table('halaman_blok')->whereIn('id', $this->blockIds)->delete();
        if ($this->pageIds !== []) $this->db->table('halaman')->whereIn('id', $this->pageIds)->delete();
        if ($this->redirectPaths !== []) $this->db->table('redirect')->whereIn('dari_path', $this->redirectPaths)->delete();
        parent::tearDown();
    }

    public function testPublishedDynamicPageRendersSanitizedRichText(): void
    {
        $pageId = $this->createPage('publish', 'publish');
        $this->createTextBlock($pageId, '<p>Konten publik aman</p><script>alert(1)</script><img src=x onerror="alert(2)"><a href="javascript:alert(3)">tautan</a>', 1, 1);

        $response = $this->get('/publish-' . $this->suffix);

        $response->assertOK();
        $response->assertSee('Halaman publish');
        $response->assertSee('Konten publik aman');
        $body = $response->getBody();
        $this->assertStringNotContainsString('<script', $body);
        $this->assertStringNotContainsString('onerror', $body);
        $this->assertStringNotContainsString('javascript:', $body);
    }

    public function testDraftAndSoftDeletedPagesAreNotPublic(): void
    {
        $this->createPage('draft', 'draft');
        $deletedId = $this->createPage('deleted', 'publish');
        $this->db->table('halaman')->where('id', $deletedId)->update(['deleted_at' => date('Y-m-d H:i:s')]);

        $this->get('/draft-' . $this->suffix)->assertStatus(404);
        $this->get('/deleted-' . $this->suffix)->assertStatus(404);
    }

    public function testOldSlugRedirectsDirectlyToPublishedPage(): void
    {
        $targetSlug = 'current-' . $this->suffix;
        $this->createPage('current', 'publish');
        $this->createRedirect('/legacy-' . $this->suffix, '/' . $targetSlug);

        $response = $this->get('/legacy-' . $this->suffix);

        $response->assertRedirect();
        $response->assertRedirectTo(site_url($targetSlug));
        $this->assertSame(301, $response->response()->getStatusCode());
    }

    public function testRedirectDoesNotExposeDraftOrDeletedDestination(): void
    {
        $draftSlug = 'draft-target-' . $this->suffix;
        $deletedSlug = 'deleted-target-' . $this->suffix;
        $deletedId = $this->createPage('deleted-target', 'publish');
        $this->createPage('draft-target', 'draft');
        $this->db->table('halaman')->where('id', $deletedId)->update(['deleted_at' => date('Y-m-d H:i:s')]);
        $this->createRedirect('/legacy-draft-' . $this->suffix, '/' . $draftSlug);
        $this->createRedirect('/legacy-deleted-' . $this->suffix, '/' . $deletedSlug);

        $this->get('/legacy-draft-' . $this->suffix)->assertStatus(404);
        $this->get('/legacy-deleted-' . $this->suffix)->assertStatus(404);
    }

    public function testInvalidAndSelfReferentialRedirectTargetsReturn404(): void
    {
        $selfPath = '/self-' . $this->suffix;
        $this->createRedirect('/invalid-' . $this->suffix, '//example.com/path');
        $this->createRedirect($selfPath, $selfPath);

        $this->get('/invalid-' . $this->suffix)->assertStatus(404);
        $this->get($selfPath)->assertStatus(404);
    }

    public function testRendererHonorsBlockOrderAndActiveState(): void
    {
        $pageId = $this->createPage('ordered', 'publish');
        $this->createTextBlock($pageId, '<p>Blok kedua</p>', 2, 1);
        $this->createTextBlock($pageId, '<p>Blok pertama</p>', 1, 1);
        $this->createTextBlock($pageId, '<p>Blok nonaktif</p>', 3, 0);

        $response = $this->get('/ordered-' . $this->suffix);
        $response->assertOK();
        $body = $response->getBody();
        $this->assertLessThan(strpos($body, 'Blok kedua'), strpos($body, 'Blok pertama'));
        $response->assertDontSee('Blok nonaktif');
    }

    public function testRootUsesLandingPageOrSafeEmptyStateInsteadOfFrameworkWelcome(): void
    {
        $response = $this->get('/');
        $response->assertOK();
        $response->assertDontSee('Welcome to CodeIgniter');
    }

    private function createPage(string $slug, string $status): int
    {
        $actualSlug = $slug . '-' . $this->suffix;
        $this->db->table('halaman')->insert([
            'judul' => 'Halaman ' . $slug,
            'slug' => $actualSlug,
            'rezim' => 'dinamis',
            'template' => 'default',
            'status' => $status,
            'is_mockup' => 0,
        ]);
        $id = (int) $this->db->insertID();
        $this->pageIds[] = $id;
        return $id;
    }

    private function createRedirect(string $from, string $to, int $status = 301): void
    {
        $this->db->table('redirect')->insert([
            'dari_path' => $from,
            'ke_path' => $to,
            'kode_http' => $status,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
        $this->redirectPaths[] = $from;
    }

    private function createTextBlock(int $pageId, string $html, int $order, int $active): void
    {
        $this->db->table('halaman_blok')->insert([
            'halaman_id' => $pageId,
            'jenis_blok' => 'teks_kaya',
            'objek_id' => null,
            'konten' => $html,
            'urutan' => $order,
            'aktif' => $active,
        ]);
        $this->blockIds[] = (int) $this->db->insertID();
    }
}
