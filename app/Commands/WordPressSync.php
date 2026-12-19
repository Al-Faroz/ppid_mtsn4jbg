<?php

namespace App\Commands;

use App\Services\WordPressNewsSyncService;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class WordPressSync extends BaseCommand
{
    protected $group = 'PPID';
    protected $name = 'wordpress:sync';
    protected $description = 'Sinkronisasi cache berita publik dari WordPress Matsafour.';
    protected $usage = 'wordpress:sync [--force]';
    protected $options = [
        '--force' => 'Jalankan sinkronisasi meskipun cache masih berlaku.',
    ];

    public function run(array $params)
    {
        $force = CLI::getOption('force') !== null;
        $settings = service('settings');
        $ttl = max(0, (int) ($settings->get('Ppid.wp_ttl') ?? 900));
        $latest = db_connect()->table('wp_cache_post')->selectMax('diambil_pada')->get()->getRowArray()['diambil_pada'] ?? null;
        if (!$force && $latest && $ttl > 0 && strtotime($latest) > time() - $ttl) {
            CLI::write('Cache WordPress masih berlaku; sinkronisasi dilewati.', 'yellow');
            return EXIT_SUCCESS;
        }

        $result = (new WordPressNewsSyncService())->sync($force ? 'manual' : 'otomatis');
        if (!$result['success']) {
            CLI::error('Sinkronisasi WordPress gagal: ' . $result['message']);
            return EXIT_ERROR;
        }
        CLI::write('Sinkronisasi WordPress berhasil: ' . $result['count'] . ' artikel pada ' . $result['synced_at'], 'green');
        return EXIT_SUCCESS;
    }
}
