<?php

namespace App\Controllers\Manager;

use App\Controllers\BaseController;
use App\Libraries\AuditLogger;
use CodeIgniter\HTTP\ResponseInterface;

class MediaController extends BaseController
{
    private const MAX_UPLOAD_BYTES = 5242880;

    private const IMAGE_TYPES = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/gif' => 'gif',
        'image/webp' => 'webp',
    ];

    public function index()
    {
        $db = db_connect();
        $query = trim((string) $this->request->getGet('q'));
        $query = mb_substr($query, 0, 100);
        $page = max(1, (int) $this->request->getGet('page'));
        $perPage = 25;

        $builder = $db->table('file')->where('jenis', 'lokal')->where('deleted_at', null);
        if ($query !== '') {
            $builder->groupStart()->like('judul', $query)->orLike('teks_alt', $query)->groupEnd();
        }
        $totalRows = (clone $builder)->countAllResults();
        $rows = $builder->orderBy('created_at', 'DESC')->orderBy('id', 'DESC')
            ->limit($perPage, ($page - 1) * $perPage)->get()->getResultArray();

        $deletedRows = $db->table('file')->where('jenis', 'lokal')->where('deleted_at IS NOT NULL', null, false)
            ->orderBy('deleted_at', 'DESC')->orderBy('id', 'DESC')->limit(50)->get()->getResultArray();

        return view('manager/media/index', [
            'rows' => $rows,
            'deletedRows' => $deletedRows,
            'query' => $query,
            'page' => $page,
            'perPage' => $perPage,
            'totalRows' => $totalRows,
            'totalPages' => max(1, (int) ceil($totalRows / $perPage)),
        ]);
    }

    /**
     * Search active local images for the Page Editor picker.
     * The endpoint is read-only and remains behind the manager role filter.
     */
    public function search(): ResponseInterface
    {
        $query = trim((string) $this->request->getGet('q'));
        $query = mb_substr($query, 0, 100);
        $page = max(1, (int) $this->request->getGet('page'));
        $perPage = 24;

        $builder = db_connect()->table('file')
            ->select('id, judul, teks_alt, mime_type, lebar, tinggi')
            ->where('jenis', 'lokal')
            ->where('deleted_at', null)
            ->whereIn('mime_type', array_keys(self::IMAGE_TYPES));

        if ($query !== '') {
            $builder->groupStart()->like('judul', $query)->orLike('teks_alt', $query)->groupEnd();
        }

        $rows = $builder->orderBy('created_at', 'DESC')->orderBy('id', 'DESC')
            ->limit($perPage + 1, ($page - 1) * $perPage)->get()->getResultArray();
        $hasMore = count($rows) > $perPage;
        if ($hasMore) {
            array_pop($rows);
        }

        $items = array_map(static function (array $row): array {
            return [
                'id' => (int) $row['id'],
                'title' => (string) $row['judul'],
                'alt' => (string) ($row['teks_alt'] ?? $row['judul']),
                'url' => site_url('media/' . (int) $row['id']),
                'width' => (int) $row['lebar'],
                'height' => (int) $row['tinggi'],
            ];
        }, $rows);

        return $this->response->setJSON([
            'items' => $items,
            'has_more' => $hasMore,
            'page' => $page,
        ]);
    }

    public function upload()
    {
        $wantsJson = str_contains(strtolower($this->request->getHeaderLine('Accept')), 'application/json');
        $uploadError = fn (string $message, int $status = 422) => $wantsJson
            ? $this->response->setStatusCode($status)->setJSON(['error' => $message, 'csrf_name' => csrf_token(), 'csrf_hash' => csrf_hash()])
            : redirect()->back()->with('error', $message);
        $upload = $this->request->getFile('media');
        if (! $upload || ! $upload->isValid() || $upload->hasMoved()) {
            return $uploadError('Pilih file gambar yang valid untuk diunggah.');
        }

        if (! $this->validate([
            'judul' => 'permit_empty|max_length[200]',
            'teks_alt' => 'permit_empty|max_length[255]',
        ])) {
            return $uploadError(implode(' ', $this->validator->getErrors()));
        }

        $sizeBytes = (int) $upload->getSize();
        $originalTitle = pathinfo($upload->getName(), PATHINFO_FILENAME);
        if ($sizeBytes < 1 || $sizeBytes > self::MAX_UPLOAD_BYTES) {
            return $uploadError('Ukuran gambar harus lebih dari 0 dan maksimal 5 MB.');
        }

        $mime = $upload->getMimeType();
        if (! isset(self::IMAGE_TYPES[$mime])) {
            return $uploadError('Format yang didukung: JPG, PNG, GIF, dan WebP.');
        }

        $imageInfo = @getimagesize($upload->getTempName());
        if (! is_array($imageInfo) || ($imageInfo['mime'] ?? null) !== $mime
            || (int) $imageInfo[0] > 6000 || (int) $imageInfo[1] > 6000
            || ((int) $imageInfo[0] * (int) $imageInfo[1]) > 20000000) {
            return $uploadError('Gambar tidak valid atau dimensinya melebihi batas 6000 × 6000 piksel / 20 megapiksel.');
        }

        $directory = WRITEPATH . 'uploads/media';
        if (! is_dir($directory) && ! mkdir($directory, 0750, true) && ! is_dir($directory)) {
            return $uploadError('Direktori Media Library tidak dapat disiapkan.', 500);
        }

        $filename = bin2hex(random_bytes(16)) . '.' . self::IMAGE_TYPES[$mime];
        try {
            $upload->move($directory, $filename);
            $now = date('Y-m-d H:i:s');
            $db = db_connect();
            $db->transBegin();
            $db->table('file')->insert([
                'jenis' => 'lokal',
                'judul' => substr(trim((string) $this->request->getPost('judul')) ?: $originalTitle, 0, 200),
                'mime_type' => $mime,
                'path_lokal' => 'uploads/media/' . $filename,
                'lebar' => (int) $imageInfo[0],
                'tinggi' => (int) $imageInfo[1],
                'ukuran_byte' => $sizeBytes,
                'teks_alt' => trim((string) $this->request->getPost('teks_alt')) ?: null,
                'dibuat_oleh' => (int) auth()->user()->id,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            $id = (int) $db->insertID();
            if ($id < 1) {
                throw new \RuntimeException('Record media tidak berhasil dibuat.');
            }
            (new AuditLogger($db))->record('buat', 'file', $id, 'Mengunggah gambar ke Media Library');
            if ($db->transStatus() === false) {
                throw new \RuntimeException('Transaksi Media Library gagal.');
            }
            $db->transCommit();
        } catch (\Throwable $exception) {
            if (isset($db)) {
                $db->transRollback();
            }
            $storedPath = $directory . DIRECTORY_SEPARATOR . $filename;
            if (is_file($storedPath)) {
                @unlink($storedPath);
            }
            log_message('error', 'Upload Media Library gagal: {message}', ['message' => $exception->getMessage()]);
            return $uploadError('Gambar gagal disimpan ke Media Library.', 500);
        }

        if ($wantsJson) {
            return $this->response->setJSON(['csrf_name' => csrf_token(), 'csrf_hash' => csrf_hash(), 'item' => [
                'id' => $id,
                'title' => (string) ($this->request->getPost('judul') ?: $originalTitle),
                'alt' => (string) ($this->request->getPost('teks_alt') ?: ''),
                'url' => site_url('media/' . $id),
                'width' => (int) $imageInfo[0],
                'height' => (int) $imageInfo[1],
            ]]);
        }
        return redirect()->to(site_url('manager/media'))->with('message', 'Gambar berhasil ditambahkan ke Media Library.');
    }

    public function update(int $id)
    {
        if (! $this->validate([
            'judul' => 'required|max_length[200]',
            'teks_alt' => 'permit_empty|max_length[255]',
        ])) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $db = db_connect();
        $db->transBegin();
        try {
            $row = $db->query(
                'SELECT id FROM file WHERE id = ? AND jenis = ? AND deleted_at IS NULL FOR UPDATE',
                [$id, 'lokal']
            )->getRowArray();
            if (! $row) {
                $db->transRollback();
                return $this->response->setStatusCode(404)->setBody('404 Not Found');
            }

            $db->table('file')->where('id', $id)->update([
                'judul' => trim((string) $this->request->getPost('judul')),
                'teks_alt' => trim((string) $this->request->getPost('teks_alt')) ?: null,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
            (new AuditLogger($db))->record('ubah', 'file', $id, 'Memperbarui metadata Media Library');
            if ($db->transStatus() === false) {
                throw new \RuntimeException('Transaksi metadata media gagal.');
            }
            $db->transCommit();
        } catch (\Throwable $exception) {
            $db->transRollback();
            log_message('error', 'Metadata Media Library gagal: {message}', ['message' => $exception->getMessage()]);
            return redirect()->back()->withInput()->with('error', 'Metadata gambar gagal diperbarui.');
        }

        return redirect()->to(site_url('manager/media'))->with('message', 'Metadata gambar berhasil diperbarui.');
    }


    public function delete(int $id)
    {
        $db = db_connect();
        $db->transBegin();
        try {
            // Every new media reference locks this row before it is written.
            // Lock first, then inspect references, to prevent delete/attach races.
            $row = $db->query(
                'SELECT id FROM file WHERE id = ? AND jenis = ? AND deleted_at IS NULL FOR UPDATE',
                [$id, 'lokal']
            )->getRowArray();
            if (! $row) {
                $db->transRollback();
                return $this->response->setStatusCode(404)->setBody('404 Not Found');
            }

            $usedByBlocks = $db->table('halaman_blok_media')->where('file_id', $id)->countAllResults();
            $usedAsOg = $db->table('halaman')->where('og_file_id', $id)->countAllResults();
            $usedByItems = $db->table('item_konten')->where('file_id', $id)->countAllResults();
            $usedByOrganization = $db->table('struktur_organisasi')->where('foto_file_id', $id)->countAllResults();
            $usedByWordPress = $db->table('wp_cache_post')->where('gambar_path_lokal', '/media/' . $id)->countAllResults();

            // Read the latest persisted values directly after taking the file
            // lock; do not rely on a possibly stale in-request Settings cache.
            $settingRows = $db->table('settings')->select('key,value')
                ->where('class', 'Ppid')->whereIn('key', ['logo_path', 'favicon_path', 'landing_hero_background', 'seo_og_default'])
                ->where('context', null)->orderBy('id', 'DESC')->get()->getResultArray();
            $settingValues = [];
            foreach ($settingRows as $settingRow) {
                if (! array_key_exists($settingRow['key'], $settingValues)) {
                    $settingValues[$settingRow['key']] = (string) ($settingRow['value'] ?? '');
                }
            }
            $mediaPath = '/media/' . $id;
            $usedAsLogo = ($settingValues['logo_path'] ?? '') === $mediaPath;
            $usedAsFavicon = ($settingValues['favicon_path'] ?? '') === $mediaPath;
            $usedAsLandingBackground = ($settingValues['landing_hero_background'] ?? '') === $mediaPath;
            $usedAsOgImage = ($settingValues['seo_og_default'] ?? '') === $mediaPath;

            if ($usedByBlocks + $usedAsOg + $usedByItems + $usedByOrganization + $usedByWordPress > 0 || $usedAsLogo || $usedAsFavicon || $usedAsLandingBackground || $usedAsOgImage) {
                $db->transRollback();
                return redirect()->to(site_url('manager/media'))
                    ->with('error', 'Gambar masih digunakan oleh konten, berita WordPress, atau identitas situs (logo, favicon, Hero, atau Open Graph). Lepaskan seluruh referensi sebelum menghapusnya.');
            }

            $now = date('Y-m-d H:i:s');
            $db->table('file')->where('id', $id)->update(['deleted_at' => $now, 'updated_at' => $now]);
            (new AuditLogger($db))->record('hapus', 'file', $id, 'Menghapus gambar dari Media Library (soft delete)');
            if ($db->transStatus() === false) {
                throw new \RuntimeException('Transaksi penghapusan media gagal.');
            }
            $db->transCommit();
        } catch (\Throwable $exception) {
            $db->transRollback();
            log_message('error', 'Penghapusan Media Library gagal: {message}', ['message' => $exception->getMessage()]);
            return redirect()->to(site_url('manager/media'))->with('error', 'Gambar gagal dihapus.');
        }

        return redirect()->to(site_url('manager/media'))->with('message', 'Gambar dihapus dari Media Library (soft delete).');
    }

    public function restore(int $id)
    {
        $db = db_connect();
        $db->transBegin();
        try {
            $row = $db->query(
                'SELECT * FROM file WHERE id = ? AND jenis = ? AND deleted_at IS NOT NULL FOR UPDATE',
                [$id, 'lokal']
            )->getRowArray();
            if (! $row) {
                $db->transRollback();
                return $this->response->setStatusCode(404)->setBody('404 Not Found');
            }

            // Do not reactivate an archive record whose physical image is missing,
            // outside the media directory, or no longer matches its stored MIME type.
            $relativePath = str_replace('\\', '/', trim((string) ($row['path_lokal'] ?? '')));
            $mediaRoot = realpath(WRITEPATH . 'uploads/media');
            $imagePath = realpath(WRITEPATH . $relativePath);
            $imageInfo = $imagePath !== false && is_file($imagePath) ? @getimagesize($imagePath) : false;
            $imageSize = $imagePath !== false && is_file($imagePath) ? filesize($imagePath) : false;
            $imageWidth = is_array($imageInfo) ? (int) ($imageInfo[0] ?? 0) : 0;
            $imageHeight = is_array($imageInfo) ? (int) ($imageInfo[1] ?? 0) : 0;
            if (
                $mediaRoot === false
                || $imagePath === false
                || ! str_starts_with($imagePath, $mediaRoot . DIRECTORY_SEPARATOR)
                || ! is_file($imagePath)
                || $imageInfo === false
                || ! isset(self::IMAGE_TYPES[$row['mime_type'] ?? ''])
                || ($imageInfo['mime'] ?? null) !== ($row['mime_type'] ?? null)
                || $imageSize === false
                || $imageSize < 1
                || $imageSize > self::MAX_UPLOAD_BYTES
                || $imageWidth < 1
                || $imageHeight < 1
                || $imageWidth > 6000
                || $imageHeight > 6000
                || ($imageWidth * $imageHeight) > 20000000
            ) {
                $db->transRollback();
                return redirect()->to(site_url('manager/media'))->with('error', 'Berkas gambar arsip tidak ditemukan atau tidak valid; gambar tidak dipulihkan.');
            }

            $db->table('file')->where('id', $id)->update([
                'deleted_at' => null,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
            (new AuditLogger($db))->record('pulihkan', 'file', $id, 'Memulihkan gambar ke Media Library');
            if ($db->transStatus() === false) {
                throw new \RuntimeException('Transaksi pemulihan media gagal.');
            }
            $db->transCommit();
        } catch (\Throwable $exception) {
            $db->transRollback();
            log_message('error', 'Pemulihan Media Library gagal: {message}', ['message' => $exception->getMessage()]);
            return redirect()->to(site_url('manager/media'))->with('error', 'Gambar gagal dipulihkan.');
        }

        return redirect()->to(site_url('manager/media'))->with('message', 'Gambar berhasil dipulihkan ke Media Library.');
    }


    /**
     * Public image delivery. Only active local image records can be served.
     */
    public function show(int $id): ResponseInterface
    {
        $row = db_connect()->table('file')->where('id', $id)->where('jenis', 'lokal')
            ->where('deleted_at', null)->get()->getRowArray();
        if (! $row || ! isset(self::IMAGE_TYPES[$row['mime_type'] ?? ''])) {
            return $this->response->setStatusCode(404);
        }

        $relative = (string) ($row['path_lokal'] ?? '');
        if (! str_starts_with($relative, 'uploads/media/') || str_contains($relative, '..')) {
            return $this->response->setStatusCode(404);
        }

        $root = realpath(WRITEPATH . 'uploads/media');
        $path = realpath(WRITEPATH . $relative);
        if ($root === false || $path === false || ! str_starts_with($path, $root . DIRECTORY_SEPARATOR) || ! is_file($path)) {
            return $this->response->setStatusCode(404);
        }

        // Revalidate the physical asset at delivery time. Database metadata is not
        // sufficient because files may be replaced or altered after upload.
        $size = filesize($path);
        $imageInfo = @getimagesize($path);
        if (
            $size === false
            || $size < 1
            || $size > self::MAX_UPLOAD_BYTES
            || ! is_array($imageInfo)
            || ($imageInfo['mime'] ?? null) !== $row['mime_type']
            || (int) ($imageInfo[0] ?? 0) < 1
            || (int) ($imageInfo[1] ?? 0) < 1
            || (int) ($imageInfo[0] ?? 0) > 6000
            || (int) ($imageInfo[1] ?? 0) > 6000
            || ((int) $imageInfo[0] * (int) $imageInfo[1]) > 20000000
        ) {
            return $this->response->setStatusCode(404);
        }

        $body = file_get_contents($path);
        if ($body === false || strlen($body) !== $size) {
            return $this->response->setStatusCode(404);
        }

        return $this->response
            ->setStatusCode(200)
            ->setHeader('Content-Type', $row['mime_type'])
            ->setHeader('Content-Length', (string) $size)
            ->setHeader('Content-Disposition', 'inline; filename="media-' . $id . '.' . self::IMAGE_TYPES[$row['mime_type']] . '"')
            ->setHeader('X-Content-Type-Options', 'nosniff')
            ->setHeader('Cache-Control', 'public, max-age=3600')
            ->setHeader('Content-Security-Policy', "default-src 'none'; sandbox")
            ->setBody($body);
    }
}
