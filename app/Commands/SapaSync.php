<?php

namespace App\Commands;

use App\Services\SapaStatisticsSyncService;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class SapaSync extends BaseCommand
{
    protected $group = 'PPID';
    protected $name = 'sapa:sync';
    protected $description = 'Sinkronisasi statistik ulasan publik SAPA ke cache CMS.';
    protected $usage = 'sapa:sync [--force]';
    protected $options = [
        '--force' => 'Jalankan sinkronisasi meskipun jadwal otomatis dinonaktifkan.',
    ];

    public function run(array $params)
    {
        $force = CLI::getOption('force') !== null;
        $settings = service('settings');

        if (! $force && ! (bool) $settings->get('Ppid.sapa_jadwal_aktif')) {
            CLI::write('Sinkronisasi otomatis SAPA nonaktif. Aktifkan pengaturan atau gunakan --force.', 'yellow');
            return EXIT_SUCCESS;
        }

        $result = (new SapaStatisticsSyncService())->sync($force ? 'manual' : 'otomatis');
        if (! $result['success']) {
            CLI::error('Sinkronisasi SAPA gagal: ' . $result['message']);
            return EXIT_ERROR;
        }

        CLI::write('Sinkronisasi SAPA berhasil: ' . $result['count'] . ' metrik diperbarui pada ' . $result['synced_at'], 'green');
        return EXIT_SUCCESS;
    }
}
