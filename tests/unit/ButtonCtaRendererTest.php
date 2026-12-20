<?php

use CodeIgniter\\Test\\CIUnitTestCase;

/** @internal */
final class ButtonCtaRendererTest extends CIUnitTestCase
{
    public function testRendererEscapesContentAndAddsSafeNewTabAttributes(): void
    {
        $html = view('components/objects/button_cta', [
            'data' => [
                'label' => '<Layanan>',
                'url' => 'https://example.org/layanan?a=1&b=2',
                'teks_aksesibilitas' => 'Buka layanan',
            ],
            'config' => ['gaya' => 'outline', 'buka_tab_baru' => true],
        ]);

        $this->assertStringContainsString('href="https&#x3A;&#x2F;&#x2F;example.org&#x2F;layanan&#x3F;a&#x3D;1&amp;b&#x3D;2"', $html);
        // Keep the Bootstrap base-class contract while allowing the public
        // renderer's dedicated style hooks to coexist in the same class list.
        $this->assertStringContainsString('class="btn btn-outline-primary', $html);
        $this->assertStringContainsString('public-cta-button--outline', $html);
        $this->assertStringContainsString('public-cta-button', $html);
        $this->assertStringContainsString('aria-label="Buka&#x20;layanan"', $html);
        $this->assertStringContainsString('target="_blank" rel="noopener noreferrer"', $html);
        $this->assertStringContainsString('&lt;Layanan&gt;', $html);
        $this->assertStringNotContainsString('<Layanan>', $html);
    }

    public function testRendererDoesNotAddNewTabAttributesWhenDisabled(): void
    {
        $html = view('components/objects/button_cta', [
            'data' => ['label' => 'Layanan', 'url' => '/layanan', 'teks_aksesibilitas' => ''],
            'config' => ['gaya' => 'primary', 'buka_tab_baru' => false],
        ]);

        $this->assertStringContainsString('class="btn btn-primary', $html);
        $this->assertStringContainsString('public-cta-button--primary', $html);
        $this->assertStringContainsString('public-cta-button', $html);
        $this->assertStringContainsString('href="' . esc(site_url('layanan'), 'attr') . '"', $html);
        $this->assertStringNotContainsString('target="_blank"', $html);
        $this->assertStringNotContainsString('rel="noopener noreferrer"', $html);
    }
}
