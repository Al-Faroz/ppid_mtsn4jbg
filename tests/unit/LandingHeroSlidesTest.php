<?php

use App\Libraries\LandingHeroSlides;
use CodeIgniter\Test\CIUnitTestCase;

/** @internal */
final class LandingHeroSlidesTest extends CIUnitTestCase
{
    public function testEmptyAndMalformedSettingsResolveToNoSlides(): void
    {
        $this->assertSame([], LandingHeroSlides::decode(null));
        $this->assertSame([], LandingHeroSlides::decode(''));
        $this->assertSame([], LandingHeroSlides::decode('not-json'));
        $this->assertSame([], LandingHeroSlides::decode('{}'));
    }

    public function testKnownLegacySimulationSlidesAreSuppressed(): void
    {
        $legacy = [
            [
                'judul' => 'Selamat Datang di PPID MTsN 4 Jombang',
                'deskripsi' => 'Konten ini merupakan simulasi dan dapat diubah melalui Dashboard.',
            ],
            [
                'judul' => 'Informasi Publik Lebih Mudah Diakses',
                'deskripsi' => 'Konten simulasi untuk pengembangan.',
            ],
        ];

        $this->assertSame([], LandingHeroSlides::decode(json_encode($legacy)));
    }

    public function testOperatorAuthoredSlidesArePreserved(): void
    {
        $slides = [[
            'judul' => 'Pesan dari Madrasah',
            'deskripsi' => 'Naskah yang telah disiapkan dan diverifikasi.',
            'portal_label' => 'Portal Utama',
            'portal_url' => '/',
            'manajemen_label' => 'Manajemen',
            'manajemen_url' => '/manager',
        ]];

        $this->assertSame($slides, LandingHeroSlides::decode(json_encode($slides)));
    }
}
