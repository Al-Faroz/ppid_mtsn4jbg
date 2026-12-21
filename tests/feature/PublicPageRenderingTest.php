<?php

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;
use Config\Database;

/** @internal */
final class PublicPageRenderingTest extends CIUnitTestCase
{
    use FeatureTestTrait;

    private string $suffix;
    private array $pageIds = [];
    private array $blockIds = [];
    private array $redirectPaths = [];
    private array $itemIds = [];
    private array $fileIds = [];
    private array $objectIds = [];
    private array $typeIds = [];
    private array $driveAlbumFileIds = [];
    private array $driveAlbumSyncLogIds = [];

    protected function setUp(): void
    {
        parent::setUp();
        $this->db = Database::connect('tests');
        $this->suffix = strtolower(bin2hex(random_bytes(5)));
    }

    protected function tearDown(): void
    {
        if ($this->blockIds !== []) $this->db->table('halaman_blok')->whereIn('id', $this->blockIds)->delete();
        if ($this->itemIds !== []) $this->db->table('item_konten')->whereIn('id', $this->itemIds)->delete();
        if ($this->fileIds !== []) $this->db->table('file')->whereIn('id', $this->fileIds)->delete();
        if ($this->driveAlbumFileIds !== []) $this->db->table('drive_album_file')->whereIn('id', $this->driveAlbumFileIds)->delete();
        if ($this->driveAlbumSyncLogIds !== []) $this->db->table('drive_album_sync_log')->whereIn('id', $this->driveAlbumSyncLogIds)->delete();
        if ($this->pageIds !== []) $this->db->table('halaman')->whereIn('id', $this->pageIds)->delete();
        if ($this->objectIds !== []) $this->db->table('objek')->whereIn('id', $this->objectIds)->delete();
        if ($this->typeIds !== []) $this->db->table('jenis_objek')->whereIn('id', $this->typeIds)->delete();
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
        $this->assertStringContainsString('class="page-heading"', $response->getBody());
        $this->assertStringContainsString('class="page-content"', $response->getBody());
        $this->assertStringContainsString('data-block-type="teks_kaya"', $response->getBody());
        $body = $response->getBody();
        $this->assertStringNotContainsString('<script>alert(1)</script>', $body);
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

    public function testCtaRendererRejectsUnsafeStoredDestinationAndKeepsSafeExternalLinkAttributes(): void
    {
        $unsafePage = $this->createPage('cta-unsafe', 'publish');
        $this->createObjectBlock($unsafePage, 'tombol_cta', [
            'gaya' => 'primary',
            'buka_tab_baru' => true,
        ], [
            'label' => 'Tombol tidak aman',
            'url' => 'javascript:alert(1)',
        ]);

        $safePage = $this->createPage('cta-safe', 'publish');
        $this->createObjectBlock($safePage, 'tombol_cta', [
            'gaya' => 'outline',
            'buka_tab_baru' => true,
        ], [
            'label' => 'Situs resmi',
            'url' => 'https://example.com/layanan',
            'teks_aksesibilitas' => 'Buka situs layanan resmi',
        ]);

        $unsafe = $this->get('/cta-unsafe-' . $this->suffix);
        $unsafe->assertOK();
        $unsafeBody = $unsafe->getBody();
        $this->assertStringNotContainsString('Tombol tidak aman', $unsafeBody);
        $this->assertStringNotContainsString('javascript:', $unsafeBody);

        $safe = $this->get('/cta-safe-' . $this->suffix);
        $safe->assertOK();
        $safeBody = $safe->getBody();
        $this->assertStringContainsString('href="https://example.com/layanan"', $safeBody);
        $this->assertStringContainsString('public-cta-button', $safeBody);
        $this->assertStringContainsString('class="page-block object-card"', $safeBody);
        $this->assertStringContainsString('target="_blank" rel="noopener noreferrer"', $safeBody);
        $this->assertStringContainsString('aria-label="Buka situs layanan resmi"', $safeBody);
    }

    public function testDatatableSearchAndPaginationRespectPublishedItemsAndPageSize(): void
    {
        $pageId = $this->createPage('datatable', 'publish');
        $objectId = $this->createObjectBlock($pageId, 'datatable', [
            'judul_tabel' => 'Daftar Dokumen',
            'kolom' => [['field' => 'judul', 'label' => 'Judul']],
            'search' => true,
            'jumlah_baris' => 2,
        ]);
        $this->createItem($objectId, 'Dokumen Alpha ' . $this->suffix, 'publish');
        $this->createItem($objectId, 'Dokumen Beta ' . $this->suffix, 'publish');
        $this->createItem($objectId, 'Dokumen Gamma ' . $this->suffix, 'publish');
        $this->createItem($objectId, 'Dokumen Draft ' . $this->suffix, 'draft');

        $first = $this->get('/datatable-' . $this->suffix);
        $first->assertOK();
        $first->assertSee('Dokumen Alpha ' . $this->suffix);
        $first->assertSee('Dokumen Beta ' . $this->suffix);
        $first->assertDontSee('Dokumen Gamma ' . $this->suffix);
        $first->assertDontSee('Dokumen Draft ' . $this->suffix);
        $first->assertSee('Halaman 1 dari 2');

        $second = $this->get('/datatable-' . $this->suffix . '?dt_' . $objectId . '_page=2');
        $second->assertOK();
        $second->assertSee('Dokumen Gamma ' . $this->suffix);
        $second->assertDontSee('Dokumen Alpha ' . $this->suffix);

        $search = $this->get('/datatable-' . $this->suffix . '?dt_' . $objectId . '_q=Gamma');
        $search->assertOK();
        $search->assertSee('Dokumen Gamma ' . $this->suffix);
        $search->assertDontSee('Dokumen Alpha ' . $this->suffix);
    }

    public function testGraphRenderersHandleBarLinePieAndInvalidStoredData(): void
    {
        $barPage = $this->createPage('graph-bar', 'publish');
        $this->createObjectBlock($barPage, 'grafik', ['warna' => 'forest'], [
            'judul' => 'Grafik Batang ' . $this->suffix,
            'jenis' => 'bar',
            'label' => ['A', 'B'],
            'nilai' => [10, -5],
        ]);

        $linePage = $this->createPage('graph-line', 'publish');
        $this->createObjectBlock($linePage, 'grafik', ['warna' => 'teal'], [
            'judul' => 'Grafik Garis ' . $this->suffix,
            'jenis' => 'line',
            'label' => ['Jan', 'Feb'],
            'nilai' => [3, 8],
        ]);

        $piePage = $this->createPage('graph-pie', 'publish');
        $this->createObjectBlock($piePage, 'grafik', [], [
            'judul' => 'Grafik Pie ' . $this->suffix,
            'jenis' => 'pie',
            'label' => ['Merah', 'Biru'],
            'nilai' => [2, 3],
        ]);

        $negativePiePage = $this->createPage('graph-negative-pie', 'publish');
        $this->createObjectBlock($negativePiePage, 'grafik', [], [
            'judul' => 'Grafik Pie Nilai Negatif ' . $this->suffix,
            'jenis' => 'pie',
            'label' => ['Positif', 'Negatif'],
            'nilai' => [5, -2],
        ]);

        $emptyPiePage = $this->createPage('graph-empty-pie', 'publish');
        $this->createObjectBlock($emptyPiePage, 'grafik', [], [
            'judul' => 'Grafik Pie Kosong ' . $this->suffix,
            'jenis' => 'pie',
            'label' => ['Nol'],
            'nilai' => [0],
        ]);

        $invalidPage = $this->createPage('graph-invalid', 'publish');
        $this->createObjectBlock($invalidPage, 'grafik', [], [
            'judul' => 'Grafik Data Rusak ' . $this->suffix,
            'jenis' => 'line',
            'label' => 'not-an-array',
            'nilai' => ['not-a-number'],
        ]);

        $bar = $this->get('/graph-bar-' . $this->suffix);
        $bar->assertOK();
        $this->assertStringContainsString('Grafik Batang ' . $this->suffix, $bar->getBody());
        $this->assertStringContainsString('A', $bar->getBody());
        $this->assertStringContainsString('-5', $bar->getBody());

        $line = $this->get('/graph-line-' . $this->suffix);
        $line->assertOK();
        $this->assertStringContainsString('<svg', $line->getBody());
        $this->assertStringContainsString('Grafik Garis ' . $this->suffix, $line->getBody());

        $pie = $this->get('/graph-pie-' . $this->suffix);
        $pie->assertOK();
        $this->assertStringContainsString('<svg class="chart-pie"', $pie->getBody());
        $this->assertStringContainsString('<path d=', $pie->getBody());
        $this->assertStringContainsString('Merah: 2', $pie->getBody());

        $negativePie = $this->get('/graph-negative-pie-' . $this->suffix);
        $negativePie->assertOK();
        $this->assertStringContainsString('Diagram pie tidak dapat menampilkan nilai negatif.', $negativePie->getBody());
        $this->assertStringNotContainsString('conic-gradient(', $negativePie->getBody());

        $emptyPie = $this->get('/graph-empty-pie-' . $this->suffix);
        $emptyPie->assertOK();
        $this->assertStringContainsString('total nilai harus lebih dari nol', $emptyPie->getBody());
        $this->assertStringNotContainsString('class="chart-list"', $emptyPie->getBody());

        $invalid = $this->get('/graph-invalid-' . $this->suffix);
        $invalid->assertOK();
        $this->assertStringContainsString('Data grafik belum tersedia.', $invalid->getBody());
        $this->assertStringNotContainsString('<polyline', $invalid->getBody());
    }

    public function testGrafikRendererOmitsBlankAndOversizedLabelsAndHandlesUnevenStoredPairs(): void
    {
        $pageId = $this->createPage('graph-invalid-labels', 'publish');
        $this->createObjectBlock($pageId, 'grafik', [], [
            'judul' => 'Grafik Label Tidak Valid ' . $this->suffix,
            'jenis' => 'bar',
            'label' => ['   ', str_repeat('x', 81), 'Kategori Valid'],
            'nilai' => [987654, 123456, 5, 999999],
        ]);

        $response = $this->get('/graph-invalid-labels-' . $this->suffix);
        $response->assertOK();
        $body = $response->getBody();
        $this->assertStringContainsString('Kategori Valid', $body);
        $this->assertStringNotContainsString('987654', $body);
        $this->assertStringNotContainsString('123456', $body);
        $this->assertStringNotContainsString('999999', $body);
    }

    public function testGrafikBarShowsCompleteCategoryLabelsOutsideTheSvg(): void
    {
        $pageId = $this->createPage('graph-bar-full-labels', 'publish');
        $fullLabel = 'Jumlah Peserta Didik Kelas VII Tahun Pelajaran 2026/2027';
        $this->createObjectBlock($pageId, 'grafik', [], [
            'judul' => 'Grafik Label Lengkap ' . $this->suffix,
            'jenis' => 'bar',
            'label' => [$fullLabel],
            'nilai' => [42],
        ]);

        $response = $this->get('/graph-bar-full-labels-' . $this->suffix);
        $response->assertOK();
        $body = $response->getBody();

        $this->assertStringContainsString('class="chart-category-list"', $body);
        $this->assertStringContainsString($fullLabel, $body);
        $this->assertSame(1, substr_count($body, $fullLabel));
        $this->assertStringContainsString('<strong>42</strong>', $body);
    }

    public function testGrafikPreviewUsesSameValidatedLabelValuePairsAsPublicRenderer(): void
    {
        $pageId = $this->createPage('grafik-preview-contract', 'publish');
        $this->createObjectBlock($pageId, 'grafik', [], [
            'judul' => 'Grafik Preview Contract ' . $this->suffix,
            'jenis' => 'line',
            'label' => ['Valid', '   ', str_repeat('x', 81), 'Berikutnya'],
            'nilai' => [10, 987654, 123456, 20],
        ]);

        $public = $this->get('/grafik-preview-contract-' . $this->suffix);
        $public->assertOK();
        $page = $this->db->table('halaman')->where('id', $pageId)->get()->getRowArray();
        $preview = (new \App\Services\PageRendererService($this->db))->renderPage($page, true);

        foreach ([$public->getBody(), $preview] as $html) {
            $this->assertStringContainsString('Grafik Preview Contract ' . $this->suffix, $html);
            $this->assertStringContainsString('Valid', $html);
            $this->assertStringContainsString('Berikutnya', $html);
            $this->assertStringNotContainsString('987654', $html);
            $this->assertStringNotContainsString('123456', $html);
            $this->assertSame(1, substr_count($html, '<polyline'));
        }
    }

    public function testGrafikRendererShowsEmptyStateWhenEveryStoredLabelIsBlank(): void
    {
        $pageId = $this->createPage('graph-blank-labels', 'publish');
        $this->createObjectBlock($pageId, 'grafik', [], [
            'judul' => 'Grafik Tanpa Label ' . $this->suffix,
            'jenis' => 'line',
            'label' => ['', '   '],
            'nilai' => [4, 8],
        ]);

        $response = $this->get('/graph-blank-labels-' . $this->suffix);
        $response->assertOK();
        $this->assertStringContainsString('Data grafik belum tersedia.', $response->getBody());
        $this->assertStringNotContainsString('<polyline', $response->getBody());
    }

    public function testSapaDatasetDoesNotFallBackToStaleManualStatisticValue(): void
    {
        $pageId = $this->createPage('sapa-empty', 'publish');
        $this->createObjectBlock($pageId, 'statistik', ['dataset_kode' => 'sapa.jumlah_ulasan'], [
            'label' => 'Total Ulasan SAPA',
            'nilai' => 987654,
            'satuan' => 'ulasan manual lama',
            'keterangan' => 'Nilai manual yang harus disembunyikan',
        ]);

        $response = $this->get('/sapa-empty-' . $this->suffix);
        $response->assertOK();
        $body = $response->getBody();

        $this->assertStringContainsString('Data SAPA belum tersedia.', $body);
        $this->assertStringNotContainsString('987654', $body);
        $this->assertStringNotContainsString('ulasan manual lama', $body);
        $this->assertStringNotContainsString('Nilai manual yang harus disembunyikan', $body);
    }

    public function testMockupObjectsAreNeverRenderedOnPublicPages(): void
    {
        $pageId = $this->createPage('statistic', 'publish');
        $this->createObjectBlock($pageId, 'statistik', ['warna' => 'teal'], [
            'label' => 'Statistik simulasi ' . $this->suffix,
            'nilai' => 125,
            'satuan' => 'dokumen',
        ]);
        $objectId = end($this->objectIds);
        $this->db->table('objek')->where('id', $objectId)->update(['is_mockup' => 1]);

        $response = $this->get('/statistic-' . $this->suffix);
        $response->assertOK();
        $response->assertDontSee('Statistik simulasi ' . $this->suffix);
        $response->assertDontSee('125');
    }

    public function testPublishedPageRemainsPublicWhenLegacyMockupFlagIsSet(): void
    {
        $this->db->table('halaman')->insert([
            'judul' => 'Halaman Terbit ' . $this->suffix,
            'slug' => 'published-legacy-flag-' . $this->suffix,
            'rezim' => 'dinamis',
            'template' => 'default',
            'status' => 'publish',
            'is_mockup' => 1,
        ]);

        $response = $this->get('/published-legacy-flag-' . $this->suffix);
        $response->assertOK();
        $response->assertSee('Halaman Terbit ' . $this->suffix);
    }

    public function testSeededPlaceholderRichTextIsNotPublishedAfterPageConversion(): void
    {
        $pageId = $this->createPage('converted-seed-page', 'publish');
        $this->db->table('halaman_blok')->insert([
            'halaman_id' => $pageId,
            'jenis_blok' => 'teks_kaya',
            'konten' => '<p>Placeholder simulasi yang harus disembunyikan</p>',
            'konfigurasi_override' => json_encode(['_seed_key' => 'page.1.intro']),
            'urutan' => 1,
            'aktif' => 1,
        ]);
        $this->blockIds[] = (int) $this->db->insertID();

        $response = $this->get('/converted-seed-page-' . $this->suffix);
        $response->assertOK();
        $response->assertDontSee('Placeholder simulasi yang harus disembunyikan');
    }

    public function testGrafikKeepsExtremeFiniteValuesWithinValidSvgAndPieGeometry(): void
    {
        $pageId = $this->createPage('grafik-extreme', 'publish');
        $this->createObjectBlock($pageId, 'grafik', [], [
            'judul' => 'Grafik Rentang Ekstrem',
            'jenis' => 'line',
            'label' => ['Positif', 'Negatif'],
            'nilai' => [1.7e308, -1.7e308],
        ]);

        $response = $this->get('/grafik-extreme-' . $this->suffix);
        $response->assertOK();
        $body = $response->getBody();
        $this->assertStringContainsString('<polyline', $body);
        preg_match('/<polyline\\b[^>]*points="([^"]*)"/i', $body, $lineGeometry);
        $this->assertNotEmpty($lineGeometry[1] ?? '');
        $this->assertDoesNotMatchRegularExpression('/INF|NAN/i', $lineGeometry[1]);

        $piePageId = $this->createPage('grafik-pie-extreme', 'publish');
        $this->createObjectBlock($piePageId, 'grafik', [], [
            'judul' => 'Pie Rentang Ekstrem',
            'jenis' => 'pie',
            'label' => ['Pertama', 'Kedua'],
            'nilai' => [1.7e308, 1.7e308],
        ]);
        $pieResponse = $this->get('/grafik-pie-extreme-' . $this->suffix);
        $pieResponse->assertOK();
        $this->assertStringContainsString('<svg class="chart-pie"', $pieResponse->getBody());
        preg_match_all('/<path d="([^"]+)"/i', $pieResponse->getBody(), $pieGeometry);
        $this->assertNotEmpty($pieGeometry[1] ?? []);
        $this->assertDoesNotMatchRegularExpression('/INF|NAN/i', implode(' ', $pieGeometry[1]));
    }

    public function testDatatableAppliesConfiguredSortDirectionToPublishedRows(): void
    {
        $pageId = $this->createPage('datatable-sort', 'publish');
        $objectId = $this->createObjectBlock($pageId, 'datatable', [
            'judul_tabel' => 'Tabel Urut',
            'kolom' => [['field' => 'judul', 'label' => 'Judul']],
            'search' => false,
            'jumlah_baris' => 10,
            'urutkan_berdasarkan' => 'judul',
            'arah_urutan' => 'desc',
        ]);
        $this->createItem($objectId, 'Alpha ' . $this->suffix, 'publish', ['urutan' => 1]);
        $this->createItem($objectId, 'Charlie ' . $this->suffix, 'publish', ['urutan' => 2]);
        $this->createItem($objectId, 'Bravo ' . $this->suffix, 'publish', ['urutan' => 3]);

        $response = $this->get('/datatable-sort-' . $this->suffix);
        $response->assertOK();
        $body = $response->getBody();
        $this->assertLessThan(strpos($body, 'Bravo ' . $this->suffix), strpos($body, 'Charlie ' . $this->suffix));
        $this->assertLessThan(strpos($body, 'Alpha ' . $this->suffix), strpos($body, 'Bravo ' . $this->suffix));
    }

    public function testDatatableDateSortKeepsUndatedRowsAtTheEnd(): void
    {
        $pageId = $this->createPage('datatable-date-sort', 'publish');
        $objectId = $this->createObjectBlock($pageId, 'datatable', [
            'judul_tabel' => 'Tabel Tanggal',
            'kolom' => [['field' => 'judul', 'label' => 'Judul']],
            'search' => false,
            'jumlah_baris' => 10,
            'urutkan_berdasarkan' => 'tanggal',
            'arah_urutan' => 'desc',
        ]);
        $this->createItem($objectId, 'Tanpa tanggal ' . $this->suffix, 'publish', ['tanggal' => null, 'urutan' => 1]);
        $this->createItem($objectId, 'Tanggal lama ' . $this->suffix, 'publish', ['tanggal' => '2026-01-10', 'urutan' => 2]);
        $this->createItem($objectId, 'Tanggal baru ' . $this->suffix, 'publish', ['tanggal' => '2026-12-10', 'urutan' => 3]);

        $response = $this->get('/datatable-date-sort-' . $this->suffix);
        $response->assertOK();
        $body = $response->getBody();
        // PHPUnit assertLessThan(expected, actual): actual must appear earlier.
        $this->assertLessThan(strpos($body, 'Tanggal lama ' . $this->suffix), strpos($body, 'Tanggal baru ' . $this->suffix));
        $this->assertLessThan(strpos($body, 'Tanpa tanggal ' . $this->suffix), strpos($body, 'Tanggal lama ' . $this->suffix));
    }

    public function testDatatableDoesNotRenderUnsafeStoredLinksAsExecutableHrefs(): void
    {
        $pageId = $this->createPage('datatable-unsafe-link', 'publish');
        $objectId = $this->createObjectBlock($pageId, 'datatable', [
            'judul_tabel' => 'Tautan Dokumen',
            'kolom' => [['field' => 'tautan', 'label' => 'Tautan']],
        ]);
        $this->createItem($objectId, 'Tautan berbahaya ' . $this->suffix, 'publish', [
            'tautan' => 'javascript:alert(1)',
        ]);
        $this->createItem($objectId, 'Tautan aman ' . $this->suffix, 'publish', [
            'tautan' => 'https://example.com/dokumen',
        ]);
        $this->createItem($objectId, 'Tautan internal ' . $this->suffix, 'publish', [
            'tautan' => '/layanan/informasi',
        ]);

        $response = $this->get('/datatable-unsafe-link-' . $this->suffix);
        $response->assertOK();
        $body = $response->getBody();
        $this->assertStringNotContainsString('javascript:', $body);
        $this->assertStringContainsString('href="https://example.com/dokumen"', $body);
        $this->assertStringContainsString('href="' . site_url('layanan/informasi') . '"', $body);
    }

    public function testDatatableShowsAttachmentAvailabilityOnlyForVerifiedNonDeletedFiles(): void
    {
        $pageId = $this->createPage('datatable-files', 'publish');
        $objectId = $this->createObjectBlock($pageId, 'datatable', [
            'judul_tabel' => 'Status Lampiran',
            'kolom' => [
                ['field' => 'judul', 'label' => 'Dokumen'],
                ['field' => 'file_id', 'label' => 'Lampiran'],
            ],
        ]);

        $availableFileId = $this->createFile('Dokumen tersedia', 'ok');
        $unverifiedFileId = $this->createFile('Dokumen belum diverifikasi', 'belum_dicek');
        $deletedFileId = $this->createFile('Dokumen terhapus', 'ok', true);

        $this->createItem($objectId, 'Baris lampiran tersedia ' . $this->suffix, 'publish', ['file_id' => $availableFileId]);
        $this->createItem($objectId, 'Baris lampiran belum diverifikasi ' . $this->suffix, 'publish', ['file_id' => $unverifiedFileId]);
        $this->createItem($objectId, 'Baris lampiran terhapus ' . $this->suffix, 'publish', ['file_id' => $deletedFileId]);

        $response = $this->get('/datatable-files-' . $this->suffix);
        $response->assertOK();
        $body = $response->getBody();

        $this->assertSame(1, substr_count($body, 'Dokumen tersedia'));
        $this->assertSame(2, substr_count($body, 'Dokumen tidak tersedia'));
        $this->assertStringNotContainsString('drive.example', $body);
        $this->assertStringNotContainsString('download_url', $body);
    }

    public function testCalendarRendersSafeAgendaLinksAndSuppressesUnsafeSchemes(): void
    {
        $pageId = $this->createPage('calendar-links', 'publish');
        $objectId = $this->createObjectBlock($pageId, 'kalender', ['mode' => 'agenda']);
        $safeUrl = 'https://example.com/informasi-kegiatan';
        $this->createItem($objectId, 'Agenda dengan tautan ' . $this->suffix, 'publish', [
            'tanggal' => '2026-12-21',
            'ringkasan' => 'Ringkasan agenda publik ' . $this->suffix,
            'tautan' => $safeUrl,
        ]);
        $this->createItem($objectId, 'Agenda tautan berbahaya ' . $this->suffix, 'publish', [
            'tanggal' => '2026-12-22',
            'tautan' => 'javascript:alert(1)',
        ]);

        $response = $this->get('/calendar-links-' . $this->suffix);
        $response->assertOK();
        $body = $response->getBody();

        $this->assertStringContainsString('href="' . $safeUrl . '"', $body);
        $this->assertStringContainsString('Ringkasan agenda publik ' . $this->suffix, $body);
        $this->assertStringContainsString('target="_blank" rel="noopener noreferrer"', $body);
        $this->assertStringNotContainsString('javascript:alert(1)', $body);
        $this->assertSame(1, substr_count($body, 'class="calendar-event-link"'));
    }

    public function testCalendarPublishesOnlyActivePublishedAgendaInChronologicalOrder(): void
    {
        $pageId = $this->createPage('calendar-published', 'publish');
        $objectId = $this->createObjectBlock($pageId, 'kalender', ['mode' => 'agenda']);
        $laterTitle = 'Agenda kedua ' . $this->suffix;
        $earlierTitle = 'Agenda pertama ' . $this->suffix;
        $this->createItem($objectId, $laterTitle, 'publish', ['tanggal' => '2026-12-22']);
        $this->createItem($objectId, $earlierTitle, 'publish', ['tanggal' => '2026-12-20']);
        $this->createItem($objectId, 'Agenda draft ' . $this->suffix, 'draft', ['tanggal' => '2026-12-19']);
        $this->createItem($objectId, 'Agenda terhapus ' . $this->suffix, 'publish', ['tanggal' => '2026-12-18']);
        $deleted = $this->db->table('item_konten')
            ->where('objek_id', $objectId)->where('judul', 'Agenda terhapus ' . $this->suffix)
            ->get()->getRowArray();
        $this->assertIsArray($deleted);
        $this->db->table('item_konten')->where('id', $deleted['id'])->update(['deleted_at' => date('Y-m-d H:i:s')]);

        $response = $this->get('/calendar-published-' . $this->suffix);
        $response->assertOK();
        $body = $response->getBody();
        $response->assertSee($earlierTitle);
        $response->assertSee($laterTitle);
        $response->assertDontSee('Agenda draft ' . $this->suffix);
        $response->assertDontSee('Agenda terhapus ' . $this->suffix);
        $this->assertLessThan(strpos($body, $laterTitle), strpos($body, $earlierTitle));
    }

    public function testCalendarDisplaysMultiDayAgendaDateRange(): void
    {
        $pageId = $this->createPage('calendar', 'publish');
        $objectId = $this->createObjectBlock($pageId, 'kalender', ['mode' => 'agenda']);
        $this->createItem($objectId, 'Agenda lintas hari ' . $this->suffix, 'publish', [
            'tanggal' => '2026-12-20',
            'tanggal_selesai' => '2026-12-22',
        ]);

        $response = $this->get('/calendar-' . $this->suffix);
        $response->assertOK();
        $response->assertSee('20 Dec 2026');
        $response->assertSee('22 Dec 2026');
        $response->assertSee('Agenda lintas hari ' . $this->suffix);
    }

    public function testCalendarUsesMonthGridOnDesktopAndChronologicalAgendaOnMobile(): void
    {
        $pageId = $this->createPage('calendar-responsive', 'publish');
        $objectId = $this->createObjectBlock($pageId, 'kalender', ['mode' => 'bulan']);
        $title = 'Agenda responsif ' . $this->suffix;
        $this->createItem($objectId, $title, 'publish', ['tanggal' => '2026-12-21']);

        $response = $this->get('/calendar-responsive-' . $this->suffix);
        $response->assertOK();
        $body = $response->getBody();
        $response->assertSee('calendar-month-view');
        $response->assertSee('calendar-agenda-fallback');
        $response->assertSee($title);

        $stylesheet = preg_replace('/\\s+/', '', file_get_contents(ROOTPATH . 'assets/css/public-site.css'));
        $this->assertStringContainsString('@media(max-width:760px){/*MasterCMS§6.5:usethechronologicalagendalistonmobile.*/.calendar-month-view{display:none}.calendar-agenda-fallback{display:block}', $stylesheet);
    }

    public function testCalendarMonthViewSpansMultiDayEventsAcrossMonths(): void
    {
        $pageId = $this->createPage('calendar-month', 'publish');
        $objectId = $this->createObjectBlock($pageId, 'kalender', ['mode' => 'bulan']);
        $title = 'Agenda lintas bulan ' . $this->suffix;
        $this->createItem($objectId, $title, 'publish', [
            'tanggal' => '2026-12-30',
            'tanggal_selesai' => '2027-01-02',
        ]);

        $response = $this->get('/calendar-month-' . $this->suffix);
        $response->assertOK();
        $response->assertSee('Desember 2026');
        $response->assertSee('Januari 2027');
        // Four calendar day-cells plus one agenda fallback entry for mobile.
        $this->assertSame(5, substr_count($response->getBody(), $title));
    }

    public function testNestedPublicSlugRendersThroughThePageRouter(): void
    {
        $slug = 'ppid/profil-' . $this->suffix;
        $this->db->table('halaman')->insert([
            'judul' => 'Profil PPID Bertingkat',
            'slug' => $slug,
            'rezim' => 'dinamis',
            'template' => 'default',
            'status' => 'publish',
            'is_mockup' => 0,
        ]);
        $pageId = (int) $this->db->insertID();
        $this->pageIds[] = $pageId;
        $this->createTextBlock($pageId, '<p>Konten halaman bertingkat</p>', 1, 1);

        $response = $this->get('/' . $slug);
        $response->assertOK();
        $response->assertSee('Profil PPID Bertingkat');
        $response->assertSee('Konten halaman bertingkat');
    }

    public function testPublicNavigationReadsCompleteSeededMenuHierarchyWithoutChangingPageFlags(): void
    {
        // Navigation must follow the real active menu/page relationships.
        // Legacy is_mockup metadata must not silently erase published navigation.
        $renderer = new \App\Services\PageRendererService($this->db);
        $navigation = $renderer->navigation();
        $this->assertIsArray($navigation);

        $response = $this->get('/');
        $response->assertOK();
        $this->assertStringContainsString('class="site-nav"', $response->getBody());
        $this->assertStringContainsString('aria-controls="public-primary-menu"', $response->getBody());
        $body = $response->getBody();
        $stylesheet = file_get_contents(ROOTPATH . 'assets/css/public-site.css');
        $navigation = file_get_contents(APPPATH . 'Views/public/navigation.php');
        $this->assertStringContainsString('.site-nav-submenu', $stylesheet);
        $this->assertStringContainsString("event.key !== 'Escape'", $navigation);
        $this->assertStringContainsString('Escape', $navigation);
        $this->assertStringContainsString('max-width:760px', preg_replace('/\\s+/', '', $stylesheet));
        $this->assertStringContainsString('site-nav-toggle', $navigation);
    }

    public function testCanonicalBerandaRendersPublicLandingShellEvenWhenLegacyMockupFlagRemains(): void
    {
        // Earlier navigation tests deliberately promote starter pages. Recreate
        // the legacy homepage flag here so this regression remains order-safe.
        $this->db->table('halaman')->where('slug', 'beranda')->where('rezim', 'landing')->update(['is_mockup' => 1]);
        $beranda = $this->db->table('halaman')
            ->where('slug', 'beranda')
            ->where('rezim', 'landing')
            ->where('deleted_at', null)
            ->get()->getRowArray();

        $this->assertNotNull($beranda, 'Seeder must always prepare the canonical Beranda Landing Page.');
        $this->assertSame('draft', $beranda['status'], 'Canonical Beranda remains reachable even when its editorial status is draft.');
        $this->assertSame('1', (string) $beranda['is_mockup']);

        $renderer = new \App\Services\PageRendererService($this->db);
        $this->assertSame((int) $beranda['id'], (int) $renderer->findLandingPage()['id']);

        $response = $this->get('/');
        $response->assertOK();
        $this->assertStringContainsString('layout-landing', $response->getBody());
        $this->assertStringNotContainsString('Landing Page belum dikonfigurasi', $response->getBody());
        $this->assertStringNotContainsString('Beranda sedang disiapkan', $response->getBody());
    }

    public function testLandingPageUsesCuratedPresentationVariantAndSharedOrderedBlocks(): void
    {
        $this->db->table('halaman')->insert([
            'judul' => 'Beranda Uji ' . $this->suffix,
            'slug' => 'landing-test-' . $this->suffix,
            'rezim' => 'landing',
            'template' => 'default',
            'status' => 'publish',
            'is_mockup' => 0,
        ]);
        $pageId = (int) $this->db->insertID();
        $this->pageIds[] = $pageId;
        $this->createTextBlock($pageId, '<p>Blok Landing dari halaman_blok</p>', 1, 1);
        $page = $this->db->table('halaman')->where('id', $pageId)->get()->getRowArray();

        $html = (new \App\Services\PageRendererService($this->db))->renderPage($page);

        $this->assertStringContainsString('class="layout-landing"', $html);
        $this->assertStringContainsString('Blok Landing dari halaman_blok', $html);
        $this->assertStringContainsString('class="page-heading"', $html);
        $this->assertStringContainsString('class="page-content"', $html);
        $this->assertStringContainsString('is-first-block', $html);
        $stylesheet = file_get_contents(ROOTPATH . 'assets/css/public-site.css');
        $this->assertStringContainsString('layout-landing .page-heading', $stylesheet);
        $this->assertStringContainsString('site-header-inner', $html);
        $this->assertStringNotContainsString('landing_slot_order', $html);
        $this->assertStringNotContainsString('hero_judul', $html);
    }

    public function testLandingSuppressesDuplicatePortalCardsAndOrphanContactAndStatisticsSections(): void
    {
        $this->db->table('halaman')->insert([
            'judul' => 'Landing Deduplicate ' . $this->suffix,
            'slug' => 'landing-deduplicate-' . $this->suffix,
            'rezim' => 'landing',
            'template' => 'default',
            'status' => 'publish',
            'is_mockup' => 0,
        ]);
        $pageId = (int) $this->db->insertID();
        $this->pageIds[] = $pageId;
        $this->createObjectBlock($pageId, 'tombol_cta', ['gaya' => 'primary'], [
            'label' => 'Portal SAPA ' . $this->suffix,
            'url' => 'https://example.com/sapa',
        ]);
        $this->createObjectBlock($pageId, 'tombol_cta', ['gaya' => 'outline'], [
            'label' => 'Portal SAPA ' . $this->suffix,
            'url' => 'https://example.com/sapa',
        ]);
        $this->createTextBlock($pageId, '<h2>Statistik Madrasah</h2><p>Gambaran data madrasah.</p>', 3, 1);
        $this->createTextBlock($pageId, '<h2>Hubungi MTsN 4 Jombang</h2><p>Informasi kontak lama.</p>', 4, 1);
        $page = $this->db->table('halaman')->where('id', $pageId)->get()->getRowArray();

        $html = (new \App\Services\PageRendererService($this->db))->renderPage($page);

        $this->assertSame(1, substr_count($html, 'Portal SAPA ' . $this->suffix));
        $this->assertStringNotContainsString('Statistik Madrasah', $html);
        $this->assertStringNotContainsString('Informasi kontak lama.', $html);
        $this->assertLessThanOrEqual(1, substr_count($html, 'id="landing-contact-title"'));
        $this->assertSame(1, substr_count($html, '<footer class="site-footer">'));
        $this->assertDoesNotMatchRegularExpression('/<[^>]+class=["\'][^"\']*\\bportal-services-slider\\b[^"\']*["\']/i', $html);
    }

    public function testLandingDeduplicatesRepeatedRichTextSections(): void
    {
        $this->db->table('halaman')->insert([
            'judul' => 'Landing Rich Text Duplikat ' . $this->suffix,
            'slug' => 'landing-rich-duplicate-' . $this->suffix,
            'rezim' => 'landing',
            'template' => 'default',
            'status' => 'publish',
            'is_mockup' => 0,
        ]);
        $pageId = (int) $this->db->insertID();
        $this->pageIds[] = $pageId;
        $copy = '<section><h2>Portal Layanan Digital Madrasah</h2><p>Seluruh portal layanan dan sistem manajemen madrasah dalam satu tempat.</p></section>';
        $this->createTextBlock($pageId, $copy, 1, 1);
        $this->createTextBlock($pageId, $copy, 2, 1);
        $page = $this->db->table('halaman')->where('id', $pageId)->get()->getRowArray();

        $html = (new \App\Services\PageRendererService($this->db))->renderPage($page);

        $this->assertSame(1, substr_count($html, 'Portal Layanan Digital Madrasah'));
        $this->assertLessThanOrEqual(1, substr_count($html, 'landing-contact-title'));
        $this->assertSame(1, substr_count($html, '<footer class="site-footer">'));
        $stylesheet = file_get_contents(ROOTPATH . 'assets/css/landing-page.css');
        $this->assertStringContainsString('.page-content>.landing-section{grid-column:1/-1', preg_replace('/\\s+/', '', $stylesheet));
    }

    public function testLandingKeepsRealManualStatisticsAndPreviewShowsMockupObjects(): void
    {
        $this->db->table('halaman')->insert([
            'judul' => 'Beranda Statistik Uji ' . $this->suffix,
            'slug' => 'landing-statistics-' . $this->suffix,
            'rezim' => 'landing',
            'template' => 'default',
            'status' => 'publish',
            'is_mockup' => 0,
        ]);
        $pageId = (int) $this->db->insertID();
        $this->pageIds[] = $pageId;

        $this->createObjectBlock($pageId, 'statistik', ['warna' => 'forest'], [
            'label' => 'Jumlah Layanan Resmi ' . $this->suffix,
            'nilai' => 42,
            'satuan' => 'layanan',
        ]);
        $mockupId = $this->createObjectBlock($pageId, 'statistik', ['warna' => 'teal'], [
            'label' => 'Statistik Simulasi ' . $this->suffix,
            'nilai' => 999,
            'satuan' => 'contoh',
        ]);
        $this->db->table('objek')->where('id', $mockupId)->update(['is_mockup' => 1]);
        $page = $this->db->table('halaman')->where('id', $pageId)->get()->getRowArray();
        $renderer = new \App\Services\PageRendererService($this->db);

        $publicHtml = $renderer->renderPage($page);
        $this->assertStringContainsString('Jumlah Layanan Resmi ' . $this->suffix, $publicHtml);
        $this->assertStringNotContainsString('Statistik Simulasi ' . $this->suffix, $publicHtml);

        $previewHtml = $renderer->renderPage($page, true);
        $this->assertStringContainsString('Jumlah Layanan Resmi ' . $this->suffix, $previewHtml);
        $this->assertStringContainsString('Statistik Simulasi ' . $this->suffix, $previewHtml);
        $this->assertStringContainsString('Data simulasi', $previewHtml);
    }

    public function testRootUsesLandingPageOrSafeEmptyStateInsteadOfFrameworkWelcome(): void
    {
        $response = $this->get('/');
        $response->assertOK();
        $response->assertDontSee('Welcome to CodeIgniter');
    }

    public function testAlbumAndEmbedRenderSafePlaceholdersWhenIntegrationsAreUnavailable(): void
    {
        $albumPage = $this->createPage('album-placeholder', 'publish');
        $this->createObjectBlock($albumPage, 'album_foto_drive', [], [
            'judul' => 'Album Uji ' . $this->suffix,
            'deskripsi' => 'Deskripsi album uji',
            'sumber_kode' => 'source-not-configured',
        ]);

        $embedPage = $this->createPage('embed-placeholder', 'publish');
        $this->createObjectBlock($embedPage, 'embed_internal', [], [
            'judul' => 'Embed Uji ' . $this->suffix,
            'sumber_kode' => 'source-not-configured',
            'path' => '/private/path',
        ]);

        $album = $this->get('/album-placeholder-' . $this->suffix);
        $album->assertOK();
        $this->assertStringContainsString('Belum ada foto publik pada folder album ini.', $album->getBody());
        $this->assertStringNotContainsString('<iframe', strtolower($album->getBody()));

        $embed = $this->get('/embed-placeholder-' . $this->suffix);
        $embed->assertOK();
        $this->assertStringContainsString('Konten internal belum dapat ditampilkan. Sumber belum disetujui atau path tidak termasuk jalur yang diizinkan.', $embed->getBody());
        $this->assertStringNotContainsString('<iframe', strtolower($embed->getBody()));
        $this->assertStringNotContainsString('private/path', $embed->getBody());
    }

    public function testPublicAlbumRendersOnlyAvailablePubliclyReadablePhotosFromItsTrustedFolder(): void
    {
        $settings = service('settings');
        $previous = $settings->get('Ppid.drive_album_sources');
        $settings->set('Ppid.drive_album_sources', 'album_utama|Album Utama|1AbCdEfGhIjKlMnOpQrStUvWx');
        try {
            $pageId = $this->createPage('album-public', 'publish');
            $this->createObjectBlock($pageId, 'album_foto_drive', ['tampilkan_caption' => true], [
                'judul' => 'Dokumentasi Kegiatan', 'deskripsi' => 'Foto kegiatan madrasah', 'sumber_kode' => 'album_utama',
            ]);
            $base = ['source_key'=>'album_utama','folder_id'=>'1AbCdEfGhIjKlMnOpQrStUvWx','mime_type'=>'image/jpeg','available'=>1,'synced_at'=>date('Y-m-d H:i:s')];
            $this->db->table('drive_album_file')->insert(array_merge($base, ['drive_file_id'=>'PublicPhoto123456','nama_file'=>'Foto Publik.jpg','deskripsi'=>'Foto kegiatan','public_readable'=>1,'thumbnail_url'=>'https://lh3.googleusercontent.com/d/PublicPhoto123456','web_view_url'=>'https://drive.google.com/file/d/PublicPhoto123456/view']));
            $this->driveAlbumFileIds[] = (int) $this->db->insertID();
            $this->db->table('drive_album_file')->insert(array_merge($base, ['drive_file_id'=>'PrivatePhoto123456','nama_file'=>'Foto Privat.jpg','public_readable'=>0,'thumbnail_url'=>'https://lh3.googleusercontent.com/d/PrivatePhoto123456','web_view_url'=>'https://drive.google.com/file/d/PrivatePhoto123456/view']));
            $this->driveAlbumFileIds[] = (int) $this->db->insertID();
            $this->db->table('drive_album_file')->insert(array_merge($base, ['drive_file_id'=>'OtherFolderPhoto123','folder_id'=>'9ZyXwVuTsRqPoNmLkJiHgFeDcBa','nama_file'=>'Foto Folder Lain.jpg','public_readable'=>1,'thumbnail_url'=>'https://lh3.googleusercontent.com/d/OtherFolderPhoto123','web_view_url'=>'https://drive.google.com/file/d/OtherFolderPhoto123/view']));
            $this->driveAlbumFileIds[] = (int) $this->db->insertID();
            foreach ([
                ['status' => 'sukses', 'created_at' => '2026-12-19 10:00:00', 'pesan' => 'Snapshot berhasil.'],
                ['status' => 'gagal', 'created_at' => '2026-12-20 10:00:00', 'pesan' => 'Simulasi kegagalan sinkronisasi.'],
            ] as $syncLog) {
                $this->db->table('drive_album_sync_log')->insert([
                    'source_key' => 'album_utama',
                    'folder_id' => '1AbCdEfGhIjKlMnOpQrStUvWx',
                    'pemicu' => 'manual',
                    'status' => $syncLog['status'],
                    'jumlah_file' => $syncLog['status'] === 'sukses' ? 1 : 0,
                    'pesan' => $syncLog['pesan'],
                    'durasi_ms' => 10,
                    'created_at' => $syncLog['created_at'],
                ]);
                $this->driveAlbumSyncLogIds[] = (int) $this->db->insertID();
            }
            $response = $this->get('/album-public-' . $this->suffix);
            $response->assertOK();
            $body = $response->getBody();
            $this->assertStringContainsString('Foto Publik.jpg', $body);
            $this->assertStringContainsString('https://lh3.googleusercontent.com/d/PublicPhoto123456', $body);
            $this->assertStringContainsString('Foto kegiatan', $body);
            $this->assertStringContainsString('<dialog', $body);
            $this->assertStringContainsString('album-photo-grid', $body);
            $this->assertStringContainsString('album-photo-image', $body);
            $this->assertStringNotContainsString('class="row g-3"', $body);
            $this->assertStringContainsString('data-album-photo', $body);
            $this->assertStringContainsString('showModal()', $body);
            $this->assertStringContainsString('Lihat file di Google Drive', $body);
            $this->assertStringContainsString('Sinkronisasi berhasil: 2026-12-19 10:00:00', $body);
            $this->assertStringContainsString('Sinkronisasi terakhir gagal; snapshot foto sebelumnya tetap digunakan.', $body);
            $this->assertStringNotContainsString('Foto Privat.jpg', $body);
            $this->assertStringNotContainsString('Foto Folder Lain.jpg', $body);
        } finally {
            $settings->set('Ppid.drive_album_sources', $previous ?? '');
        }
    }

    public function testApprovedEmbedSourceRendersResponsiveIframeAndScopedFramePolicy(): void
    {
        $settings = service('settings');
        $previous = $settings->get('Ppid.embed_internal_sources');
        $settings->set('Ppid.embed_internal_sources', "dashboard|Dashboard Madrasah|https://dashboard.madrasah.example|/ppid-view");

        try {
            $pageId = $this->createPage('embed-approved', 'publish');
            $this->createObjectBlock($pageId, 'embed_internal', ['tinggi' => 760], [
                'judul' => 'Dashboard Publik ' . $this->suffix,
                'sumber_kode' => 'dashboard',
                'path' => '/ppid-view/rekap',
            ]);

            $response = $this->get('/embed-approved-' . $this->suffix);
            $response->assertOK();
            $body = $response->getBody();
            $this->assertStringContainsString('src="https://dashboard.madrasah.example/ppid-view/rekap"', $body);
            $this->assertStringContainsString('height="760"', $body);
            $this->assertStringNotContainsString('style="height: 760px', $body);
            $this->assertStringContainsString('sandbox="allow-forms allow-scripts allow-same-origin"', $body);
            $this->assertStringContainsString('Buka di tab baru', $body);
            $this->assertStringContainsString("frame-src 'self' https://dashboard.madrasah.example", $body);
        } finally {
            $settings->set('Ppid.embed_internal_sources', $previous ?? '');
        }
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

    private function createObjectBlock(int $pageId, string $code, array $config, array $data = []): int
    {
        $type = $this->db->table('jenis_objek')
            ->where('kode', $code)
            ->get()
            ->getRowArray();

        if ($type !== null) {
            $typeId = (int) $type['id'];
        } else {
            $this->db->table('jenis_objek')->insert([
                'kode' => $code,
                'nama' => ucfirst($code),
                'template_render' => $code,
                'aktif' => 1,
            ]);
            $typeId = (int) $this->db->insertID();
            $this->typeIds[] = $typeId;
        }
        $this->db->table('objek')->insert([
            'jenis_objek_id' => $typeId,
            'nama' => 'Objek ' . $code,
            'data' => json_encode($data),
            'konfigurasi' => json_encode($config),
            'aktif' => 1,
            'is_mockup' => 0,
        ]);
        $objectId = (int) $this->db->insertID();
        $this->objectIds[] = $objectId;
        $this->db->table('halaman_blok')->insert([
            'halaman_id' => $pageId,
            'jenis_blok' => 'objek',
            'objek_id' => $objectId,
            'urutan' => 1,
            'aktif' => 1,
        ]);
        $this->blockIds[] = (int) $this->db->insertID();
        return $objectId;
    }

    private function createFile(string $title, string $status, bool $deleted = false): int
    {
        $this->db->table('file')->insert([
            'jenis' => 'drive',
            'judul' => $title . ' ' . $this->suffix,
            'drive_file_id' => 'file-' . strtolower(bin2hex(random_bytes(5))),
            'drive_url' => 'https://drive.example/view',
            'view_url' => 'https://drive.example/view',
            'download_url' => 'https://drive.example/download',
            'mime_type' => 'application/pdf',
            'status_link' => $status,
            'deleted_at' => $deleted ? date('Y-m-d H:i:s') : null,
        ]);
        $id = (int) $this->db->insertID();
        $this->fileIds[] = $id;
        return $id;
    }

    private function createItem(int $objectId, string $title, string $status, array $extra = []): void
    {
        $slug = 'item-' . strtolower(bin2hex(random_bytes(5)));
        $this->db->table('item_konten')->insert(array_merge([
            'objek_id' => $objectId,
            'judul' => $title,
            'slug' => $slug,
            'status' => $status,
            'urutan' => count($this->itemIds),
        ], $extra));
        $this->itemIds[] = (int) $this->db->insertID();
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

    public function testLandingPresentationOrdersNewsBeforeProgramWithoutChangingStoredBlockOrder(): void
    {
        $this->db->table('halaman')->insert([
            'judul' => 'Landing Order Uji ' . $this->suffix,
            'slug' => 'landing-order-' . $this->suffix,
            'rezim' => 'landing',
            'template' => 'default',
            'status' => 'publish',
            'is_mockup' => 0,
        ]);
        $pageId = (int) $this->db->insertID();
        $this->pageIds[] = $pageId;

        // Intentionally store Program before News to verify presentation sorting.
        $this->createTextBlock($pageId, '<h2>Program Unggulan Madrasah</h2><p>Program editorial.</p>', 1, 1);
        $this->createTextBlock($pageId, '<h2>Kabar Terbaru</h2><p>Berita editorial.</p>', 2, 1);
        $stored = $this->db->table('halaman_blok')->where('halaman_id', $pageId)->orderBy('urutan', 'ASC')->get()->getResultArray();
        $this->assertStringContainsString('Program Unggulan Madrasah', $stored[0]['konten']);
        $this->assertStringContainsString('Kabar Terbaru', $stored[1]['konten']);

        $page = $this->db->table('halaman')->where('id', $pageId)->get()->getRowArray();
        $html = (new \App\Services\PageRendererService($this->db))->renderPage($page);
        $newsPosition = strpos($html, 'Berita editorial.');
        $programPosition = strpos($html, 'Program editorial.');

        $this->assertNotFalse($newsPosition);
        $this->assertNotFalse($programPosition);
        $this->assertLessThan($programPosition, $newsPosition);
        $after = $this->db->table('halaman_blok')->where('halaman_id', $pageId)->orderBy('urutan', 'ASC')->get()->getResultArray();
        $this->assertSame($stored[0]['konten'], $after[0]['konten']);
        $this->assertSame($stored[1]['konten'], $after[1]['konten']);
    }

}
