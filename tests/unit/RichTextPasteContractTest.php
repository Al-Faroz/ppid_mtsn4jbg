<?php

use CodeIgniter\Test\CIUnitTestCase;

/**
 * Regression contract for safe formatted clipboard paste in the native editor.
 *
 * @internal
 */
final class RichTextPasteContractTest extends CIUnitTestCase
{
    public function testEditorAcceptsFormattedClipboardHtmlAndPreservesWordExcelTables(): void
    {
        $source = file_get_contents(ROOTPATH . 'app/Views/manager/halaman/editor.php');

        $this->assertIsString($source);
        $this->assertStringContainsString("clipboard.getData('text/html')", $source);
        $this->assertStringContainsString("clipboard.getData('text/plain')", $source);
        $this->assertStringContainsString("'TABLE','CAPTION','THEAD','TBODY','TFOOT','TR','TH','TD'", $source);
        $this->assertStringContainsString("'STRONG','B','EM','I','U','S','DEL'", $source);
        $this->assertStringContainsString("['colspan','rowspan']", $source);
        $this->assertStringContainsString("function safePasteUrl", $source);
        $this->assertStringContainsString("'SCRIPT','STYLE','IFRAME','OBJECT','EMBED'", $source);
        $this->assertStringNotContainsString('plain-text paste policy', $source);
    }
}
