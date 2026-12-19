<?php

namespace App\Services;

use CodeIgniter\Database\BaseConnection;
use RuntimeException;
use Throwable;

/**
 * Synchronizes a complete, validated Drive folder snapshot into local metadata.
 * Photos in the trusted folder are public when Drive reports an anyone-reader
 * permission. Operators manage the album through the selected trusted source.
 */
class GoogleDriveAlbumSyncService
{
    private GoogleDriveApiClient $client;
    private BaseConnection $db;

    public function __construct(?GoogleDriveApiClient $client = null, ?BaseConnection $db = null)
    {
        $this->client = $client ?? new GoogleDriveApiClient(new GoogleServiceAccountTokenProvider());
        $this->db = $db ?? db_connect();
    }

    public function sync(string $sourceKey, string $folderId, string $trigger = 'manual'): array
    {
        $started = microtime(true);
        $transactionStarted = false;
        try {
            if (! preg_match('/^[a-z0-9][a-z0-9_-]{1,49}$/', $sourceKey)) {
                throw new RuntimeException('Kunci sumber album Google Drive tidak valid.');
            }
            if (! preg_match('/^[A-Za-z0-9_-]{10,200}$/', $folderId)) {
                throw new RuntimeException('ID folder Google Drive tidak valid.');
            }

            // Complete all remote reads before opening a DB transaction. A
            // failed/partial API snapshot must never mark cached files missing.
            $files = [];
            $pageToken = null;
            $seenTokens = [];
            do {
                $page = $this->client->listImageFiles($folderId, $pageToken, 1000);
                foreach ($page['files'] as $file) {
                    $files[$file['id']] = $file;
                }
                $pageToken = $page['next_page_token'];
                if ($pageToken !== null) {
                    if (isset($seenTokens[$pageToken])) {
                        throw new RuntimeException('Pagination Google Drive berulang; snapshot dibatalkan.');
                    }
                    $seenTokens[$pageToken] = true;
                }
                if (count($seenTokens) > 1000) {
                    throw new RuntimeException('Jumlah halaman Google Drive melebihi batas aman.');
                }
            } while ($pageToken !== null);

            $permissions = [];
            foreach (array_keys($files) as $fileId) {
                $permissions[$fileId] = $this->client->isPubliclyReadable($fileId);
            }

            $now = date('Y-m-d H:i:s');
            $this->db->transBegin();
            $transactionStarted = true;
            $currentIds = array_keys($files);

            foreach ($files as $fileId => $file) {
                $existing = $this->db->table('drive_album_file')->where('source_key', $sourceKey)
                    ->where('drive_file_id', $fileId)->get()->getRowArray();
                $values = [
                    'source_key' => $sourceKey,
                    'folder_id' => $folderId,
                    'drive_file_id' => $fileId,
                    'nama_file' => $file['name'],
                    'mime_type' => $file['mime_type'],
                    'modified_time' => $file['modified_time'],
                    'ukuran_bytes' => $file['size'],
                    'deskripsi' => $file['description'],
                    'public_readable' => $permissions[$fileId] ? 1 : 0,
                    'thumbnail_url' => $file['thumbnail_link'],
                    'web_view_url' => $file['web_view_link'],
                    'available' => 1,
                    'synced_at' => $now,
                    'updated_at' => $now,
                ];
                if ($existing) {
                    $this->db->table('drive_album_file')->where('id', (int) $existing['id'])->update($values);
                } else {
                    $values['created_at'] = $now;
                    $this->db->table('drive_album_file')->insert($values);
                }
            }

            // A file moved out of the configured folder or removed from Drive
            // is no longer part of the current album snapshot.
            $stale = $this->db->table('drive_album_file')->where('source_key', $sourceKey);
            if ($currentIds === []) {
                $stale->update(['available' => 0, 'updated_at' => $now]);
            } else {
                $stale->whereNotIn('drive_file_id', $currentIds)->update(['available' => 0, 'updated_at' => $now]);
            }

            $this->db->table('drive_album_sync_log')->insert([
                'source_key' => $sourceKey,
                'pemicu' => $trigger === 'otomatis' ? 'otomatis' : 'manual',
                'status' => 'sukses',
                'jumlah_file' => count($files),
                'pesan' => 'Snapshot metadata Google Drive berhasil diperbarui.',
                'durasi_ms' => (int) round((microtime(true) - $started) * 1000),
                'created_at' => $now,
            ]);
            if ($this->db->transStatus() === false) {
                throw new RuntimeException('Penyimpanan snapshot Google Drive gagal.');
            }
            $this->db->transCommit();
            $transactionStarted = false;

            return ['success' => true, 'count' => count($files), 'synced_at' => $now];
        } catch (Throwable $exception) {
            if ($transactionStarted) {
                $this->db->transRollback();
            }
            $message = substr($exception->getMessage(), 0, 480);
            try {
                $this->db->table('drive_album_sync_log')->insert([
                    'source_key' => preg_match('/^[a-z0-9][a-z0-9_-]{1,49}$/', $sourceKey) ? $sourceKey : 'invalid',
                    'pemicu' => $trigger === 'otomatis' ? 'otomatis' : 'manual',
                    'status' => 'gagal',
                    'jumlah_file' => 0,
                    'pesan' => $message,
                    'durasi_ms' => (int) round((microtime(true) - $started) * 1000),
                    'created_at' => date('Y-m-d H:i:s'),
                ]);
            } catch (Throwable $logException) {
                log_message('error', 'Gagal mencatat sinkronisasi album Drive: {message}', ['message' => $logException->getMessage()]);
            }
            log_message('warning', 'Sinkronisasi album Drive gagal: {message}', ['message' => $message]);
            return ['success' => false, 'message' => $message];
        }
    }
}
