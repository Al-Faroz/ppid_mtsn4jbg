<?php

namespace App\\Commands;

use App\\Libraries\\TrustedSourceRegistry;
use App\\Services\\GoogleDriveAlbumSyncService;
use CodeIgniter\\CLI\\BaseCommand;
use CodeIgniter\\CLI\\CLI;

/**
 * Scheduled synchronization for every configured trusted Drive album folder.
 */
class DriveAlbumSync extends BaseCommand
{
    protected $group = 'PPID';
    protected $name = 'drive:sync-albums';
    protected $description = 'Sinkronisasi metadata foto publik dari seluruh folder Album Google Drive tepercaya.';
    protected $usage = 'drive:sync-albums';

    public function run(array $params)
    {
        $sources = TrustedSourceRegistry::driveSources();
        if ($sources === []) {
            CLI::write('Belum ada sumber folder Google Drive tepercaya. Sinkronisasi dilewati.', 'yellow');
            return EXIT_SUCCESS;
        }

        $service = new GoogleDriveAlbumSyncService();
        $failed = 0;
        $total = 0;

        foreach ($sources as $source) {
            CLI::write('Sinkronisasi: ' . $source['label'] . ' (' . $source['key'] . ')');
            $result = $service->sync($source['key'], $source['folder_id'], 'otomatis');
            if (! ($result['success'] ?? false)) {
                $failed++;
                CLI::error('Gagal: ' . $source['label'] . ' — ' . (string) ($result['message'] ?? 'Kesalahan tidak diketahui.'));
                continue;
            }

            $count = (int) ($result['count'] ?? 0);
            $total += $count;
            CLI::write('Berhasil: ' . $count . ' foto ditemukan.', 'green');
        }

        if ($failed > 0) {
            CLI::error('Sinkronisasi selesai dengan ' . $failed . ' sumber gagal. Snapshot sumber gagal tetap dipertahankan.');
            return EXIT_ERROR;
        }

        CLI::write('Seluruh sumber Drive berhasil disinkronkan. Total metadata foto: ' . $total . '.', 'green');
        return EXIT_SUCCESS;
    }
}
