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

        return array_values(array_filter($slides, static function ($slide): bool {
            if (! is_array($slide)) {
                return false;
            }

            foreach (['judul', 'deskripsi', 'portal_label', 'portal_url', 'manajemen_label', 'manajemen_url'] as $field) {
                if (! isset($slide[$field]) || ! is_string($slide[$field]) || trim($slide[$field]) === '') {
                    return false;
                }
            }

            return true;
        }));
    }

    private static function isLegacySample(array $slides): bool
    {
        if (count($slides) !== 2 || ! is_array($slides[0] ?? null) || ! is_array($slides[1] ?? null)) {
            return false;
        }

        $firstDescription = $slides[0]['deskripsi'] ?? null;
        $secondDescription = $slides[1]['deskripsi'] ?? null;

        return ($slides[0]['judul'] ?? null) === 'Selamat Datang di PPID MTsN 4 Jombang'
            && ($slides[1]['judul'] ?? null) === 'Informasi Publik Lebih Mudah Diakses'
            && is_string($firstDescription)
            && is_string($secondDescription)
            && str_contains(strtolower($firstDescription), 'simulasi')
            && str_contains(strtolower($secondDescription), 'simulasi');
    }
}
