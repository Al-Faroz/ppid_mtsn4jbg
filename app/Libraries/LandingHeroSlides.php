<?php

namespace App\Libraries;

/**
 * Normalizes configured Hero slides and suppresses only the two known legacy
 * sample slides persisted by older seeders/controllers. Operator-authored
 * slides remain untouched.
 */
final class LandingHeroSlides
{
    public static function decode(mixed $json): array
    {
        if (! is_string($json) || trim($json) === '') {
            return [];
        }

        $slides = json_decode($json, true);
        if (! is_array($slides) || ! array_is_list($slides) || self::isLegacySample($slides)) {
            return [];
        }

        return array_values(array_filter(
            $slides,
            static fn ($slide): bool => is_array($slide)
                && trim((string) ($slide['judul'] ?? '')) !== ''
        ));
    }

    private static function isLegacySample(array $slides): bool
    {
        if (count($slides) !== 2 || ! is_array($slides[0] ?? null) || ! is_array($slides[1] ?? null)) {
            return false;
        }

        return ($slides[0]['judul'] ?? null) === 'Selamat Datang di PPID MTsN 4 Jombang'
            && ($slides[1]['judul'] ?? null) === 'Informasi Publik Lebih Mudah Diakses'
            && str_contains(strtolower((string) ($slides[0]['deskripsi'] ?? '')), 'simulasi')
            && str_contains(strtolower((string) ($slides[1]['deskripsi'] ?? '')), 'simulasi');
    }
}
