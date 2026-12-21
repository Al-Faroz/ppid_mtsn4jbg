<?php

use App\Services\PageBlockService;
use CodeIgniter\Test\CIUnitTestCase;
use Config\Database;

/**
 * Regression contract for the legacy HTML boundary used by the Rich Text V2 migration.
 *
 * @internal
 */
final class RichTextSanitizerContractTest extends CIUnitTestCase
{
    private PageBlockService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new PageBlockService(Database::connect('tests'));
    }

    public function testNestedListsAndComplexTablesSurviveOutputSanitization(): void
    {
        $html = '<ol><li>Induk<ul><li>Anak pertama</li><li>Anak kedua<ol><li>Cucu</li></ol></li></ul></li></ol>'
            . '<table summary="Rekap"><caption>Rekap layanan</caption>'
            . '<thead><tr><th scope="col" rowspan="2">Nama</th><th scope="col" colspan="2">Jumlah</th></tr>'
            . '<tr><th scope="col">A</th><th scope="col">B</th></tr></thead>'
            . '<tbody><tr><td rowspan="2">Unit 1</td><td>10</td><td>20</td></tr>'
            . '<tr><td colspan="2">30</td></tr></tbody><tfoot><tr><td colspan="3">Total</td></tr></tfoot></table>';

        $safe = $this->service->sanitizeRichTextForOutput($html);

        $this->assertStringContainsString('<ol>', $safe);
        $this->assertStringContainsString('<ul>', $safe);
        $this->assertStringContainsString('Cucu', $safe);
        $this->assertStringContainsString('<caption>Rekap layanan</caption>', $safe);
        $this->assertStringContainsString('scope="col"', $safe);
        $this->assertStringContainsString('rowspan="2"', $safe);
        $this->assertStringContainsString('colspan="2"', $safe);
        $this->assertStringContainsString('<tfoot>', $safe);
        $this->assertSame($safe, $this->service->sanitizeRichTextForOutput($safe));
    }

    public function testAllowedLinkSchemesAndInternalReferencesSurvive(): void
    {
        $html = '<a href="https://example.org/path">HTTPS</a>'
            . '<a href="http://example.org/path">HTTP</a>'
            . '<a href="mailto:ppid@example.org">Email</a>'
            . '<a href="/informasi/layanan">Internal</a>'
            . '<a href="#dokumen">Fragment</a>';

        $safe = $this->service->sanitizeRichTextForOutput($html);

        $this->assertStringContainsString('href="https://example.org/path"', $safe);
        $this->assertStringContainsString('href="http://example.org/path"', $safe);
        $this->assertStringContainsString('href="mailto:ppid@example.org"', $safe);
        $this->assertStringContainsString('href="/informasi/layanan"', $safe);
        $this->assertStringContainsString('href="#dokumen"', $safe);
    }

    public function testActiveAndProtocolRelativeLinkSchemesLoseTheirHref(): void
    {
        $html = '<a href="javascript:alert(1)">JS</a>'
            . '<a href="data:text/html,evil">Data</a>'
            . '<a href="vbscript:msgbox(1)">VB</a>'
            . '<a href="//outside.example/path">Protocol relative</a>'
            . '<a href="file:///etc/passwd">File</a>';

        $safe = $this->service->sanitizeRichTextForOutput($html);

        $this->assertStringNotContainsString('javascript:', strtolower($safe));
        $this->assertStringNotContainsString('data:', strtolower($safe));
        $this->assertStringNotContainsString('vbscript:', strtolower($safe));
        $this->assertStringNotContainsString('outside.example', strtolower($safe));
        $this->assertStringNotContainsString('file://', strtolower($safe));
        $this->assertStringContainsString('JS', $safe);
        $this->assertStringContainsString('Protocol relative', $safe);
    }

    public function testUnsupportedRichTextV2ElementsAreNotSilentlyEnabledInLegacySanitizer(): void
    {
        $html = '<h1>Heading baru</h1><h5>Subheading</h5><s>Coret</s>'
            . '<sub>2</sub><sup>3</sup><code>inline()</code>'
            . '<span style="color:red;background:url(javascript:evil)">Warna</span>';

        $safe = $this->service->sanitizeRichTextForOutput($html);

        $this->assertStringNotContainsString('<h1', strtolower($safe));
        $this->assertStringNotContainsString('<h5', strtolower($safe));
        $this->assertStringNotContainsString('<s>', strtolower($safe));
        $this->assertStringNotContainsString('<sub>', strtolower($safe));
        $this->assertStringNotContainsString('<sup>', strtolower($safe));
        $this->assertStringNotContainsString('<code>', strtolower($safe));
        $this->assertStringNotContainsString('style=', strtolower($safe));
        $this->assertSame($safe, $this->service->sanitizeRichTextForOutput($safe));
    }
}
