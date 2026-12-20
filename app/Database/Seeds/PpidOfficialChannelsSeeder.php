<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PpidOfficialChannelsSeeder extends Seeder
{
    public function run()
    {
        $settings = service('settings');
        $official = [
            'website_resmi' => 'https://mtsn4jombang.sch.id',
            'instagram' => 'https://www.instagram.com/mtsn4jombang/',
            'tiktok' => 'https://www.tiktok.com/@mtsn4jombang',
            'facebook' => 'https://www.facebook.com/KabarMatsaFour',
            'youtube' => 'https://www.youtube.com/@MTsN4JBG',
            'whatsapp' => 'https://wa.me/6285646409921',
            'email' => 'mtsnegeri4jombang@gmail.com',
            'telepon' => '(0321) 862263',
            'link_sapa' => 'https://sapa.mtsn4jombang.online/',
            'link_permohonan' => 'https://sapa.mtsn4jombang.online/',
            'link_keberatan' => 'https://sapa.mtsn4jombang.online/',
            'link_pengaduan' => 'https://sapa.mtsn4jombang.online/',
            'link_kotak_lapor' => 'https://sapa.mtsn4jombang.online/',
            'link_buku_tamu' => 'https://sapa.mtsn4jombang.online/',
            'sapa_url_sumber' => 'https://sapa.mtsn4jombang.online/',
        ];

        foreach ($official as $key => $value) {
            $settingKey = 'Ppid.' . $key;
            $current = $settings->get($settingKey);

            // Official channel values are bootstrap defaults, not recurring
            // overrides. Preserve every non-empty value already managed in CMA.
            if ($current === null || (is_string($current) && trim($current) === '')) {
                $settings->set($settingKey, $value);
            }
        }
    }
}
