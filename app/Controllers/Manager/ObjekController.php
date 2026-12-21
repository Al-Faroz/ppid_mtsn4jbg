<?php

namespace App\Controllers\Manager;

use App\Controllers\BaseController;
use App\Libraries\AuditLogger;
use App\Libraries\TrustedSourceRegistry;
use CodeIgniter\HTTP\ResponseInterface;

class ObjekController extends BaseController
{
    private const ACTIVE_TYPES = ['tombol_cta', 'datatable', 'grafik', 'statistik', 'kalender', 'album_foto_drive', 'embed_internal', 'embed_html'];
    private const PALETTES = ['forest', 'emerald', 'teal', 'mint', 'gold', 'white'];

    public function index()
    {
        $db = db_connect();
        $showDeleted = $this->request->getGet('terhapus') === '1';
        $builder = $db->table('objek o')
            ->select('o.*, jo.kode AS jenis_objek_kode, jo.nama AS jenis_objek_nama, jo.aktif AS jenis_objek_aktif')
            ->join('jenis_objek jo', 'jo.id = o.jenis_objek_id')
            ->orderBy('o.updated_at', 'DESC');

        if ($showDeleted) $builder->where('o.deleted_at IS NOT NULL', null, false);
        else $builder->where('o.deleted_at', null);

        $type = trim((string) $this->request->getGet('jenis'));
        $search = trim((string) $this->request->getGet('q'));
        if (in_array($type, self::ACTIVE_TYPES, true)) $builder->where('jo.kode', $type);
        if ($search !== '') $builder->groupStart()->like('o.nama', $search)->orLike('jo.nama', $search)->groupEnd();
        $rows = $builder->get()->getResultArray();
        foreach ($rows as &$row) {
            $row['jumlah_halaman'] = $this->pageUsageCount((int) $row['id']);
            $row['jumlah_item'] = $this->itemUsageCount((int) $row['id']);
        }
        unset($row);

        return view('manager/objek/index', ['rows' => $rows, 'showDeleted' => $showDeleted, 'types' => $this->objectTypes(), 'selectedType' => $type, 'search' => $search]);
    }

    public function create()
    {
        $types = $this->objectTypes();
        $selected = trim((string) $this->request->getGet('jenis'));
        $initial = null;
        foreach ($types as $type) if ($type['kode'] === $selected) $initial = $type;
        $returnPageId = filter_var($this->request->getGet('halaman_id'), FILTER_VALIDATE_INT);
        $returnPage = $returnPageId !== false && $returnPageId > 0 ? db_connect()->table('halaman')->where('id', (int) $returnPageId)->where('rezim', 'dinamis')->where('deleted_at', null)->get()->getRowArray() : null;
        return view('manager/objek/form', ['row' => $initial ? ['jenis_objek_id' => $initial['id']] : [], 'types' => $types, 'usageCount' => 0, 'itemUsageCount' => 0, 'returnPageId' => $returnPage ? (int) $returnPage['id'] : null, 'years' => $this->activeYears(), 'images' => $this->availableImages(), 'driveSources' => TrustedSourceRegistry::driveSources(), 'embedSources' => TrustedSourceRegistry::embedSources(), 'typeDefinitions' => $this->typeDefinitions()]);
    }

    public function store()
    {
        $typeId = filter_var($this->request->getPost('jenis_objek_id'), FILTER_VALIDATE_INT);
        if ($typeId === false || $typeId < 1) return redirect()->back()->withInput()->with('error', 'Pilih jenis Objek yang valid.');
        $db = db_connect();
        $returnPageId = filter_var($this->request->getPost('halaman_id'), FILTER_VALIDATE_INT);
        $returnPageId = $returnPageId !== false && $returnPageId > 0 ? (int) $returnPageId : null;
        $attached = false;
        $db->transBegin();
        try {
            // Lock the target page first, matching Page Editor attachment order.
            if ($returnPageId !== null) {
                $page = $db->query('SELECT id FROM halaman WHERE id = ? AND rezim = ? AND deleted_at IS NULL FOR UPDATE', [$returnPageId, 'dinamis'])->getRowArray();
                if (! $page) throw new \RuntimeException('Halaman tujuan tidak ditemukan atau tidak dapat menerima blok Objek.');
            }
            $lockedType = $this->lockObjectTypeRow($db, (int) $typeId);
            $data = $this->validatedObject();
            if ($data instanceof ResponseInterface) { $db->transRollback(); return $data; }
            $isActive = $this->request->getPost('aktif') === '1';
            if ($returnPageId !== null && (! $isActive || (int) $lockedType['aktif'] !== 1)) {
                throw new \RuntimeException('Instance harus aktif agar dapat langsung dipasang pada halaman.');
            }
            $now = date('Y-m-d H:i:s');
            $userId = (int) auth()->user()->id;
            $data += ['aktif' => $isActive ? 1 : 0, 'is_mockup' => $this->request->getPost('is_mockup') === '1' ? 1 : 0, 'dibuat_oleh' => $userId, 'diubah_oleh' => $userId, 'created_at' => $now, 'updated_at' => $now];
            $db->table('objek')->insert($data);
            $objectId = (int) $db->insertID();
            if ($objectId < 1) throw new \RuntimeException('Objek gagal dibuat.');
            (new AuditLogger($db))->record('buat', 'objek', $objectId, 'Membuat Objek');
            if ($returnPageId !== null) {
                $maxOrder = $db->table('halaman_blok')->selectMax('urutan')->where('halaman_id', $returnPageId)->where('deleted_at', null)->get()->getRow('urutan');
                $db->table('halaman_blok')->insert(['halaman_id' => $returnPageId, 'jenis_blok' => 'objek', 'objek_id' => $objectId, 'konten' => null, 'konfigurasi_override' => null, 'urutan' => ((int) $maxOrder) + 1, 'aktif' => 1, 'created_at' => $now, 'updated_at' => $now]);
                $blockId = (int) $db->insertID();
                if ($blockId < 1) throw new \RuntimeException('Blok Objek gagal dipasang. Seluruh perubahan dibatalkan.');
                (new AuditLogger($db))->record('buat', 'halaman_blok', $blockId, 'Membuat dan memasang instance Objek dari Page Editor');
                $attached = true;
            }
            if ($db->transStatus() === false) throw new \RuntimeException('Transaksi pembuatan Objek gagal.');
            $db->transCommit();
        } catch (\Throwable $exception) {
            $db->transRollback();
            log_message('error', 'Gagal membuat Objek: {message}', ['message' => $exception->getMessage()]);
            if ($returnPageId !== null) return redirect()->to(site_url('manager/objek'))->with('error', $exception->getMessage());
            return redirect()->back()->withInput()->with('error', $exception->getMessage());
        }
        if ($returnPageId !== null) return redirect()->to(site_url('manager/halaman/' . $returnPageId . '/editor'))->with('message', $attached ? 'Instance berhasil dibuat dan langsung ditambahkan ke halaman.' : 'Instance berhasil dibuat.');
        return redirect()->to(site_url('manager/objek'))->with('message', 'Instance Objek berhasil dibuat dan disimpan di Library.');
    }

    public function edit(int $id)
    {
        $row = db_connect()->table('objek')->where('id', $id)->where('deleted_at', null)->get()->getRowArray();
        if (! $row) return $this->response->setStatusCode(404)->setBody('404 Not Found');

        $albumStatus = null;
        $typeCode = (string) db_connect()->table('jenis_objek')->select('kode')->where('id', (int) $row['jenis_objek_id'])->get()->getRow('kode');
        if ($typeCode === 'album_foto_drive') {
            $albumData = json_decode((string) $row['data'], true) ?: [];
            $albumStatus = $this->albumStatus((string) ($albumData['sumber_kode'] ?? ''));
        }

        return view('manager/objek/form', [
            'albumStatus' => $albumStatus,
            'row' => $row,
            'types' => $this->objectTypes((int) $row['jenis_objek_id']),
            'usageCount' => $this->pageUsageCount($id),
            'referenceCount' => $this->pageReferenceCount($id),
            'itemUsageCount' => $this->itemUsageCount($id),
            'affectedPages' => $this->pageUsageDetails($id),
            'years' => $this->activeYears(),
            'images' => $this->availableImages(),
            'driveSources' => TrustedSourceRegistry::driveSources(),
            'embedSources' => TrustedSourceRegistry::embedSources(),
            'typeDefinitions' => $this->typeDefinitions(),
        ]);
    }

    public function update(int $id)
    {
        $db = db_connect();
        $current = $db->table('objek')->where('id', $id)->where('deleted_at', null)->get()->getRowArray();
        if (! $current) return $this->response->setStatusCode(404)->setBody('404 Not Found');

        $db->transBegin();
        try {
            $lockedType = $this->lockObjectTypeRow($db, (int) $current['jenis_objek_id']);
            $lockedObject = $db->query(
                'SELECT id, data FROM objek WHERE id = ? AND deleted_at IS NULL FOR UPDATE',
                [$id]
            )->getRowArray();
            if (! $lockedObject) throw new \RuntimeException('Objek tidak ditemukan atau sudah dihapus.');

            $data = $this->validatedObject((int) $current['jenis_objek_id']);
            if ($data instanceof ResponseInterface) {
                $db->transRollback();
                return $data;
            }

            // The HTML file is uploaded through its own endpoint. Preserve its
            // server-generated metadata when the ordinary object form is saved.
            // Read it from the locked row so a concurrent upload cannot be lost.
            if (($lockedType['kode'] ?? '') === 'embed_html') {
                $storedContent = json_decode((string) ($lockedObject['data'] ?? '{}'), true);
                $updatedContent = json_decode((string) ($data['data'] ?? '{}'), true);
                if (! is_array($storedContent) || ! is_array($updatedContent)) {
                    throw new \RuntimeException('Data Embed HTML tidak valid; metadata file tidak dapat dipertahankan.');
                }
                if (isset($storedContent['file_html']) && is_array($storedContent['file_html'])) {
                    $updatedContent['file_html'] = $storedContent['file_html'];
                }
                $data['data'] = json_encode(
                    $updatedContent,
                    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR
                );
            }

            $userId = (int) auth()->user()->id;
            // A disabled registry type must never have an active instance.
            $data['aktif'] = (int) $lockedType['aktif'] === 1 && $this->request->getPost('aktif') === '1' ? 1 : 0;
            $data['is_mockup'] = $this->request->getPost('is_mockup') === '1' ? 1 : 0;
            $data['diubah_oleh'] = $userId;
            $data['updated_at'] = date('Y-m-d H:i:s');

            $db->table('objek')->where('id', $id)->update($data);
            (new AuditLogger($db))->record('ubah', 'objek', $id, 'Memperbarui Objek');
            if ($db->transStatus() === false) throw new \RuntimeException('Transaksi perubahan Objek gagal.');
            $db->transCommit();
        } catch (\Throwable $exception) {
            $db->transRollback();
            log_message('error', 'Gagal memperbarui Objek: {message}', ['message' => $exception->getMessage()]);
            return redirect()->back()->withInput()->with('error', 'Perubahan Objek gagal disimpan.');
        }

        return redirect()->to(site_url('manager/objek'))->with('message', 'Objek berhasil diperbarui.');
    }

    /** Operators refresh the selected trusted Drive folder on demand. */
    public function syncAlbum(int $id)
    {
        $db = db_connect();
        $row = $db->table('objek o')->select('o.id,o.data,jo.kode AS jenis_kode')
            ->join('jenis_objek jo', 'jo.id = o.jenis_objek_id')
            ->where('o.id', $id)->where('o.deleted_at', null)->get()->getRowArray();
        if (! $row || $row['jenis_kode'] !== 'album_foto_drive') return $this->response->setStatusCode(404)->setBody('404 Not Found');
        $data = json_decode((string) $row['data'], true) ?: [];
        $sourceKey = (string) ($data['sumber_kode'] ?? '');
        $source = TrustedSourceRegistry::driveSources()[$sourceKey] ?? null;
        if (! $source) return redirect()->to(site_url('manager/objek/' . $id . '/edit'))->with('error', 'Sumber folder album tidak ditemukan pada Pengaturan Integrasi.');
        $result = (new \App\Services\GoogleDriveAlbumSyncService())->sync($sourceKey, $source['folder_id'], 'manual');
        if (! ($result['success'] ?? false)) return redirect()->to(site_url('manager/objek/' . $id . '/edit'))->with('error', 'Sinkronisasi album gagal: ' . (string) ($result['message'] ?? 'Kesalahan tidak diketahui.'));
        return redirect()->to(site_url('manager/objek/' . $id . '/edit'))->with('message', 'Sinkronisasi berhasil. ' . (int) ($result['count'] ?? 0) . ' foto ditemukan.');
    }

    private function albumStatus(string $sourceKey): array
    {
        $db = db_connect();
        $source = $sourceKey !== '' ? (TrustedSourceRegistry::driveSources()[$sourceKey] ?? null) : null;
        if ($source === null) return ['last_sync' => null, 'photo_count' => 0];
        $folderId = (string) $source['folder_id'];
        $last = $db->table('drive_album_sync_log')->where('source_key', $sourceKey)
            ->where('folder_id', $folderId)->orderBy('id', 'DESC')->get(1)->getRowArray();
        $count = $db->table('drive_album_file')->where('source_key', $sourceKey)->where('folder_id', $folderId)
            ->where('available', 1)->where('public_readable', 1)->countAllResults();
        return ['last_sync' => $last, 'photo_count' => (int) $count];
    }
    public function delete(int $id)
    {
        $db = db_connect();
        $db->transBegin();
        try {
            // Lock the parent row before checking references. attachObject() takes
            // the same lock, so a new page reference cannot race this soft delete.
            $row = $db->query(
                'SELECT id FROM objek WHERE id = ? AND deleted_at IS NULL FOR UPDATE',
                [$id]
            )->getRowArray();
            if (! $row) {
                $db->transRollback();
                return $this->response->setStatusCode(404)->setBody('404 Not Found');
            }

            $referenceCount = $this->pageReferenceCount($id);
            $itemUsageCount = $this->itemUsageCount($id);
            if ($referenceCount > 0 || $itemUsageCount > 0) {
                $db->transRollback();
                return redirect()->to(site_url('manager/objek'))->with('error', 'Objek masih direferensikan oleh '.$referenceCount.' Halaman (termasuk blok nonaktif) dan '.$itemUsageCount.' item konten. Lepaskan seluruh referensi melalui modul terkait sebelum menghapus Objek.');
            }

            $now = date('Y-m-d H:i:s');
            $db->table('objek')->where('id', $id)->update(['aktif' => 0, 'deleted_at' => $now, 'updated_at' => $now]);
            (new AuditLogger($db))->record('hapus', 'objek', $id, 'Menghapus Objek (soft delete)');
            if ($db->transStatus() === false) throw new \RuntimeException('Transaksi penghapusan Objek gagal.');
            $db->transCommit();
        } catch (\Throwable $exception) {
            $db->transRollback();
            log_message('error', 'Gagal menghapus Objek: {message}', ['message' => $exception->getMessage()]);
            return redirect()->to(site_url('manager/objek'))->with('error', 'Objek gagal dihapus.');
        }

        return redirect()->to(site_url('manager/objek'))->with('message', 'Objek dipindahkan ke daftar terhapus.');
    }

    public function restore(int $id)
    {
        $db = db_connect();
        $db->transBegin();

        try {
            // Acquire the same type mutex used by allowlist changes before
            // locking the object row and validating its trusted source.
            $candidate = $db->table('objek')->select('jenis_objek_id')
                ->where('id', $id)->where('deleted_at IS NOT NULL', null, false)
                ->get()->getRowArray();
            if (! $candidate) {
                $db->transRollback();
                return $this->response->setStatusCode(404)->setBody('404 Not Found');
            }
            $type = $this->lockObjectTypeRow($db, (int) $candidate['jenis_objek_id']);
            $row = $db->query(
                'SELECT * FROM objek WHERE id = ? AND deleted_at IS NOT NULL FOR UPDATE',
                [$id]
            )->getRowArray();
            if ($row) {
                $row['jenis_kode'] = $type['kode'];
                $row['jenis_aktif'] = $type['aktif'];
            }

            if (! $row) {
                $db->transRollback();
                return $this->response->setStatusCode(404)->setBody('404 Not Found');
            }

            $code = (string) $row['jenis_kode'];
            if (! in_array($code, self::ACTIVE_TYPES, true)) {
                $db->transRollback();
                return redirect()->to(site_url('manager/objek?terhapus=1'))
                    ->with('error', 'Jenis Objek ini tidak lagi didukung; Objek tidak dapat dipulihkan.');
            }

            $data = json_decode((string) ($row['data'] ?? ''), true);
            if (! is_array($data)) {
                $db->transRollback();
                return redirect()->to(site_url('manager/objek?terhapus=1'))
                    ->with('error', 'Data Objek tidak valid; perbaiki datanya sebelum memulihkan.');
            }

            if ($code === 'album_foto_drive') {
                $sourceKey = trim((string) ($data['sumber_kode'] ?? ''));
                if ($sourceKey === '' || ! isset(TrustedSourceRegistry::driveSources()[$sourceKey])) {
                    $db->transRollback();
                    return redirect()->to(site_url('manager/objek?terhapus=1'))
                        ->with('error', 'Sumber Google Drive Objek tidak tersedia. Pulihkan atau daftarkan kembali sumber tepercaya sebelum memulihkan Objek.');
                }
            }

            if ($code === 'embed_internal') {
                $sourceKey = trim((string) ($data['sumber_kode'] ?? ''));
                $path = (string) ($data['path'] ?? '');
                if ($sourceKey === '' || TrustedSourceRegistry::resolveEmbedUrl($sourceKey, $path) === null) {
                    $db->transRollback();
                    return redirect()->to(site_url('manager/objek?terhapus=1'))
                        ->with('error', 'Sumber atau path Embed Internal tidak lagi diizinkan. Perbaiki referensinya sebelum memulihkan Objek.');
                }
            }

            $activeInput = (string) $this->request->getPost('aktif');
            if (! in_array($activeInput, ['0', '1'], true) || (int) $row['jenis_aktif'] !== 1) {
                $activeInput = '0';
            }

            $db->table('objek')->where('id', $id)->update([
                'deleted_at' => null,
                'aktif' => (int) $activeInput,
                'updated_at' => date('Y-m-d H:i:s'),
                'diubah_oleh' => (int) auth()->user()->id,
            ]);
            (new AuditLogger($db))->record('pulihkan', 'objek', $id, 'Memulihkan Objek');
            if ($db->transStatus() === false) throw new \RuntimeException('Transaksi pemulihan Objek gagal.');
            $db->transCommit();
        } catch (\Throwable $exception) {
            $db->transRollback();
            log_message('error', 'Gagal memulihkan Objek: {message}', ['message' => $exception->getMessage()]);
            return redirect()->to(site_url('manager/objek?terhapus=1'))->with('error', 'Objek gagal dipulihkan.');
        }

        return redirect()->to(site_url('manager/objek?terhapus=1'))->with('message', 'Objek berhasil dipulihkan dalam keadaan sesuai status yang dipilih.');
    }

    private function validatedObject(?int $currentTypeId = null)
    {
        $rules = [
            'jenis_objek_id' => 'required|is_natural_no_zero',
            'nama' => 'required|max_length[150]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $post = $this->request->getPost();
        $typeId = (int) $post['jenis_objek_id'];
        if ($currentTypeId !== null && $typeId !== $currentTypeId) {
            return redirect()->back()->withInput()->with('error', 'Jenis Objek tidak dapat diubah setelah instance dibuat. Buat instance baru untuk jenis Objek yang berbeda.');
        }
        $query = db_connect()->table('jenis_objek')->where('id', $typeId)->groupStart()->where('aktif', 1);
        if ($currentTypeId !== null) $query->orWhere('id', $currentTypeId);
        $type = $query->groupEnd()->get()->getRowArray();
        if (! $type) return redirect()->back()->withInput()->with('error', 'Jenis Objek tidak aktif atau tidak ditemukan.');

        $code = (string) $type['kode'];
        if (! in_array($code, self::ACTIVE_TYPES, true)) return redirect()->back()->withInput()->with('error', 'Jenis Objek ini belum tersedia di editor.');
        $data = $this->validatedTypedContent($code, $post);
        if ($data instanceof ResponseInterface) return $data;
        $config = $this->validatedTypedConfig($code, $post);
        if ($config instanceof ResponseInterface) return $config;
        $registryDefaults = json_decode((string) ($type['konfigurasi_default'] ?? '{}'), true);
        if (! is_array($registryDefaults)) $registryDefaults = [];
        $config = array_replace($registryDefaults, $config);

        return [
            'jenis_objek_id' => $typeId,
            'nama' => trim($post['nama']),
            'data' => json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR),
            'konfigurasi' => json_encode($config, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR),
        ];
    }

    /**
     * Lock the object type before reading trusted integration settings.
     * Integration settings updates lock this same row before checking references.
     */
    private function lockObjectTypeRow($db, int $typeId): array
    {
        $row = $db->query(
            'SELECT id, kode, aktif FROM jenis_objek WHERE id = ? FOR UPDATE',
            [$typeId]
        )->getRowArray();

        if (! $row) throw new \RuntimeException('Jenis Objek tidak ditemukan.');

        return $row;
    }

    private function typeDefinitions(): array
    {
        return [
            'tombol_cta' => ['data' => ['label' => 'text', 'url' => 'destination', 'teks_aksesibilitas' => 'text'], 'config' => ['gaya' => 'select:primary,outline', 'buka_tab_baru' => 'check']],
            'datatable' => ['data' => [], 'config' => ['dataset_sumber' => 'select:wordpress.berita', 'tampilan' => 'select:tabel,kartu', 'profil_dokumen' => 'select:dengan_dokumen,tanpa_dokumen', 'judul_tabel' => 'text', 'pengantar' => 'text', 'kolom' => 'columns', 'search' => 'check', 'jumlah_baris' => 'number', 'urutkan_berdasarkan' => 'select:urutan,judul,tanggal,tanggal_selesai', 'arah_urutan' => 'select:asc,desc']],
            'grafik' => ['data' => ['judul' => 'text', 'jenis' => 'select:bar,line,pie', 'legenda' => 'text', 'label' => 'lines', 'nilai' => 'numbers'], 'config' => ['warna' => 'palette', 'tinggi' => 'number']],
            'statistik' => ['data' => ['label' => 'text', 'nilai' => 'number', 'satuan' => 'text', 'keterangan' => 'text'], 'config' => ['dataset_kode' => 'select:sapa.overview,sapa.jumlah_ulasan,sapa.rata_ulasan,sapa.ulasan_bintang_1,sapa.ulasan_bintang_2,sapa.ulasan_bintang_3,sapa.ulasan_bintang_4,sapa.ulasan_bintang_5', 'warna' => 'palette']],
            'kalender' => ['data' => [], 'config' => ['mode' => 'select:bulan,agenda']],
            'album_foto_drive' => ['data' => ['judul' => 'text', 'deskripsi' => 'text', 'sumber_kode' => 'drive_source'], 'config' => ['kolom' => 'number', 'tampilkan_caption' => 'check']],
            'embed_internal' => ['data' => ['judul' => 'text', 'sumber_kode' => 'embed_source', 'path' => 'path'], 'config' => ['tinggi' => 'number', 'tampilkan_tautan' => 'check']],
            'embed_html' => ['data' => ['judul' => 'text'], 'config' => ['tinggi' => 'number', 'tampilkan_tautan' => 'check']],
        ];
    }

    private function validatedTypedContent(string $code, array $post)
    {
        $fields = $this->typeDefinitions()[$code]['data'] ?? null;
        if ($fields === null) return redirect()->back()->withInput()->with('error', 'Jenis Objek belum didukung.');
        $input = $post['konten'] ?? [];
        if (! is_array($input)) return redirect()->back()->withInput()->with('error', 'Isi Objek tidak valid.');
        $data = [];
        $graphLabels = $code === 'grafik' && isset($input['label']) && is_array($input['label'])
            ? array_map(static fn ($value): string => is_string($value) || is_numeric($value) ? trim((string) $value) : '', $input['label'])
            : [];
        $graphValues = $code === 'grafik' && isset($input['nilai']) && is_array($input['nilai'])
            ? array_map(static fn ($value): string => is_string($value) || is_numeric($value) ? trim((string) $value) : '', $input['nilai'])
            : [];
        foreach ($fields as $key => $kind) {
            if ($code === 'grafik' && in_array($key, ['label', 'nilai'], true)) continue;
            $value = trim((string) ($input[$key] ?? ''));
            if ($kind === 'rich') $value = (new \HTMLPurifier())->purify($value);
            if ($kind === 'drive_source' && ! isset(TrustedSourceRegistry::driveSources()[$value])) return redirect()->back()->withInput()->with('error', 'Pilih sumber folder Google Drive tepercaya yang telah terdaftar.');
            if ($kind === 'embed_source' && ! isset(TrustedSourceRegistry::embedSources()[$value])) return redirect()->back()->withInput()->with('error', 'Pilih subdomain Embed Internal yang telah disetujui Super Admin.');
            if ($kind === 'path' && ! TrustedSourceRegistry::resolveEmbedUrl((string) ($data['sumber_kode'] ?? ''), $value)) return redirect()->back()->withInput()->with('error', 'Path tidak diizinkan untuk sumber Embed Internal yang dipilih.');
            if ($kind === 'image_file' && $value === '') return redirect()->back()->withInput()->with('error', 'Pilih gambar untuk Objek Gambar.');
            if ($kind === 'image_file' && $value !== '' && (! ctype_digit($value) || ! $this->imageFileExists((int) $value))) return redirect()->back()->withInput()->with('error', 'Pilih gambar lokal yang tersedia.');
            if ($kind === 'number' && $value !== '' && (! is_numeric($value) || ! is_finite((float) $value))) return redirect()->back()->withInput()->with('error', 'Nilai angka harus berupa angka terbatas yang valid.');
            if ($kind === 'number' && $key === 'nilai' && $value === '' && trim((string)(is_array($post['opsi'] ?? null) ? ($post['opsi']['dataset_kode'] ?? '') : '')) === '') return redirect()->back()->withInput()->with('error', 'Nilai kartu wajib diisi.');
            if ($kind === 'text' && $key === 'label' && mb_strlen($value) > 120) return redirect()->back()->withInput()->with('error', 'Label Button CTA maksimal 120 karakter.');
            if ($kind === 'text' && $key === 'teks_aksesibilitas' && mb_strlen($value) > 160) return redirect()->back()->withInput()->with('error', 'Teks aksesibilitas Button CTA maksimal 160 karakter.');
            if ($kind === 'destination' && ! $this->isAllowedCtaDestination($value)) return redirect()->back()->withInput()->with('error', 'Tujuan Button CTA harus berupa URL HTTP/HTTPS yang valid atau rute internal yang diawali satu garis miring.');
            if ($kind === 'select:bar,line,pie' && ! in_array($value, ['bar','line','pie'], true)) return redirect()->back()->withInput()->with('error', 'Jenis grafik harus batang, garis, atau pie.');
            if (in_array($kind, ['text','rich','url','destination','drive_source','embed_source','path'], true) && $value === '' && in_array($key, ['judul','isi','label','url','teks_aksesibilitas','sumber_kode','path'], true)) return redirect()->back()->withInput()->with('error', 'Field '.$key.' wajib diisi.');
            if ($kind === 'lines' || $kind === 'numbers') {
                $values = array_map('trim', preg_split('/\\R/u', $value) ?: []);
                if ($values === [''] || count($values) > 30
                    || ($kind === 'numbers' && array_filter($values, static fn ($v) => $v === '' || ! is_numeric($v) || ! is_finite((float) $v)))
                    || ($kind === 'lines' && array_filter($values, static fn ($v) => $v === '' || mb_strlen($v) > 80))) {
                    return redirect()->back()->withInput()->with('error', 'Grafik harus memiliki maksimal 30 pasangan label dan angka yang valid; label maksimal 80 karakter dan angka harus bernilai hingga.');
                }
                $data[$key] = $kind === 'numbers' ? array_map('floatval', $values) : $values;
            } else $data[$key] = in_array($kind, ['number','image_file'], true) ? ($value === '' ? null : ($kind === 'image_file' ? (int)$value : (float)$value)) : $value;
        }
        if ($code === 'grafik') {
            if ($graphLabels === [] || $graphValues === [] || count($graphLabels) !== count($graphValues) || count($graphLabels) > 30) {
                return redirect()->back()->withInput()->with('error', 'Grafik harus memiliki 1 sampai 30 baris dengan Label dan Nilai berpasangan.');
            }
            foreach ($graphLabels as $index => $label) {
                $number = $graphValues[$index] ?? '';
                if ($label === '' || mb_strlen($label) > 80 || $number === '' || ! is_numeric($number) || ! is_finite((float) $number)) {
                    return redirect()->back()->withInput()->with('error', 'Setiap baris Grafik harus memiliki Label maksimal 80 karakter dan Nilai angka yang valid.');
                }
            }
            $data['label'] = $graphLabels;
            $data['nilai'] = array_map('floatval', $graphValues);
            if (mb_strlen((string) ($data['judul'] ?? '')) > 150 || mb_strlen((string) ($data['legenda'] ?? '')) > 80) {
                return redirect()->back()->withInput()->with('error', 'Judul Grafik maksimal 150 karakter dan legenda maksimal 80 karakter.');
            }
            if (count($data['label'] ?? []) !== count($data['nilai'] ?? [])) {
                return redirect()->back()->withInput()->with('error', 'Jumlah label dan nilai Grafik harus sama.');
            }
            if (($data['jenis'] ?? '') === 'pie') {
                $values = $data['nilai'] ?? [];
                if (array_filter($values, static fn ($value) => $value < 0) || array_sum($values) <= 0) {
                    return redirect()->back()->withInput()->with('error', 'Grafik pie hanya menerima nilai nol atau positif dan total nilai harus lebih dari nol.');
                }
            }
        }
        return $data;
    }


    /** CTA destinations may be absolute HTTP(S) URLs or root-relative internal paths. */
    private function isAllowedCtaDestination(string $destination): bool
    {
        if ($destination === '' || preg_match('/[\x00-\x20\x7f]/', $destination) || str_contains($destination, '\\')) {
            return false;
        }

        if (str_starts_with($destination, '/')) {
            $path = (string) (parse_url($destination, PHP_URL_PATH) ?? '');
            // Normalize repeatedly so double-encoded separators and traversal
            // cannot evade the root-relative destination checks.
            for ($decode = 0; $decode < 3; $decode++) {
                $decoded = rawurldecode($path);
                if ($decoded === $path) break;
                $path = $decoded;
            }

            return ! str_starts_with($destination, '//')
                && ! str_starts_with($path, '//')
                && ! str_contains($path, '\\')
                && ! preg_match('/[\\x00-\\x1f\\x7f]/', $path)
                && ! preg_match('~%(?:2f|5c|0[0-9a-f]|1[0-9a-f])~i', $destination)
                && ! preg_match('~(?:^|/)\\.\\.(?:/|$)~', $path);
        }

        $parts = parse_url($destination);
        return filter_var($destination, FILTER_VALIDATE_URL) !== false
            && is_array($parts)
            && isset($parts['scheme'], $parts['host'])
            && in_array(strtolower($parts['scheme']), ['http', 'https'], true)
            && ! isset($parts['user'])
            && ! isset($parts['pass']);
    }

    private function validatedTypedConfig(string $code, array $post)
    {
        $fields = $this->typeDefinitions()[$code]['config'] ?? [];
        $input = $post['opsi'] ?? [];
        if (! is_array($input)) return redirect()->back()->withInput()->with('error', 'Konfigurasi Objek tidak valid.');
        $config = [];
        foreach ($fields as $key => $kind) {
            if ($kind === 'columns') {
                $rawColumns = $input[$key] ?? [];
                if (! is_array($rawColumns)) return redirect()->back()->withInput()->with('error', 'Definisi kolom Datatable tidak valid.');
                if (count($rawColumns) > 8) return redirect()->back()->withInput()->with('error', 'Datatable maksimal memiliki 8 kolom.');
                $allowed = ['judul', 'ringkasan', 'tanggal', 'tanggal_selesai', 'lokasi', 'isi', 'file_id', 'tautan'];
                $columns = []; $seen = [];
                foreach ($rawColumns as $column) {
                    if (! is_array($column)) continue;
                    $field = trim((string) ($column['field'] ?? ''));
                    $label = trim((string) ($column['label'] ?? ''));
                    if ($field === '' && $label === '') continue;
                    if (! in_array($field, $allowed, true) || $label === '' || mb_strlen($label) > 60 || isset($seen[$field])) return redirect()->back()->withInput()->with('error', 'Kolom Datatable harus memiliki label dan field valid yang tidak berulang.');
                    $seen[$field] = true; $columns[] = ['field' => $field, 'label' => $label];
                }
                if ($columns === []) $columns = [['field' => 'judul', 'label' => 'Judul']];
                $config[$key] = $columns;
                continue;
            }
            $value = trim((string) ($input[$key] ?? ''));
            if ($kind === 'palette' && $value !== '' && ! in_array($value, self::PALETTES, true)) return redirect()->back()->withInput()->with('error', 'Warna harus dipilih dari palet yang tersedia.');
            if (str_starts_with($kind, 'select:') && $value !== '' && ! in_array($value, explode(',', substr($kind, 7)), true)) return redirect()->back()->withInput()->with('error', 'Pilihan konfigurasi tidak valid.');
            if ($kind === 'number' && $value !== '' && (! ctype_digit($value) || (int)$value < 1)) return redirect()->back()->withInput()->with('error', 'Nilai konfigurasi harus berupa bilangan bulat positif.');
            $bounds = ['kolom' => [2, 6], 'tinggi' => [200, 2000]];
            if (isset($bounds[$key]) && $value !== '') {
                [$min, $max] = $bounds[$key];
                if ((int) $value < $min || (int) $value > $max) return redirect()->back()->withInput()->with('error', 'Nilai '.$key.' harus antara '.$min.' dan '.$max.'.');
            }
            if ($kind === 'year' && $value !== '') {
                if (! ctype_digit($value) || ! $this->taxonomyValueExists((int) $value)) return redirect()->back()->withInput()->with('error', 'Tahun yang dipilih tidak aktif.');
                $config[$key] = (int) $value;
                continue;
            }
            if ($kind === 'check') {
                if (array_key_exists($key, $input)) $config[$key] = (string) $input[$key] === '1';
            } elseif ($kind === 'number' && $value !== '') $config[$key] = (int) $value;
            elseif ($value !== '') $config[$key] = $value;
        }
        return $config;
    }

    private function taxonomyValueExists(int $id): bool
    {
        return db_connect()->table('tahun')->where('id', $id)->where('aktif', 1)->where('deleted_at', null)->countAllResults() === 1;
    }

    private function activeYears(): array
    {
        return db_connect()->table('tahun')->select('id,tahun')->where('aktif',1)->where('deleted_at',null)->orderBy('tahun','DESC')->get()->getResultArray();
    }

    private function availableImages(): array
    {
        return db_connect()->table('file')->select('id,judul,path_lokal,teks_alt')
            ->where('jenis','lokal')->whereIn('mime_type',['image/jpeg','image/png','image/gif','image/webp'])->where('path_lokal IS NOT NULL',null,false)->where('deleted_at',null)
            ->orderBy('judul')->get()->getResultArray();
    }

    private function imageFileExists(int $id): bool
    {
        return db_connect()->table('file')->where('id',$id)->where('jenis','lokal')
            ->whereIn('mime_type',['image/jpeg','image/png','image/gif','image/webp'])->where('path_lokal IS NOT NULL',null,false)->where('deleted_at',null)->countAllResults() === 1;
    }

    private function objectTypes(?int $selected = null): array
    {
        $builder = db_connect()->table('jenis_objek')->whereIn('kode', self::ACTIVE_TYPES)->orderBy('nama')->groupStart()->where('aktif', 1);
        if ($selected !== null) $builder->orWhere('id', $selected);
        return $builder->groupEnd()->get()->getResultArray();
    }

    private function pageUsageCount(int $id): int
    {
        $db = db_connect();
        $pageIds = [];
        $rows = $db->table('halaman_blok')->select('halaman_id')->where('objek_id', $id)->where('aktif', 1)->where('deleted_at', null)->get()->getResultArray();
        foreach ($rows as $row) $pageIds[(int) $row['halaman_id']] = true;
        return count($pageIds);
    }


    /**
     * Count every retained page reference for deletion safety. Inactive blocks
     * remain restorable and therefore must keep their reusable object alive.
     */
    private function pageReferenceCount(int $id): int
    {
        // Keep every retained reference, including soft-deleted blocks. Otherwise
        // an instance could be deleted while a page block still needs it for restore.
        $rows = db_connect()->table('halaman_blok')
            ->select('halaman_id')
            ->where('objek_id', $id)
            ->get()->getResultArray();

        $pageIds = array_unique(array_map('intval', array_column($rows, 'halaman_id')));
        return count($pageIds);
    }

    private function itemUsageCount(int $id): int
    {
        return (int) db_connect()->table('item_konten')->where('objek_id', $id)->countAllResults();
    }

    private function pageUsageDetails(int $id): array
    {
        $db = db_connect();
        $pageUsage = [];
        $rows = $db->table('halaman_blok')
            ->select('halaman_id, aktif, deleted_at')
            ->where('objek_id', $id)
            ->get()->getResultArray();

        foreach ($rows as $row) {
            $pageId = (int) $row['halaman_id'];
            if (! isset($pageUsage[$pageId])) {
                $pageUsage[$pageId] = ['aktif' => 0, 'nonaktif' => 0, 'terhapus' => 0];
            }
            if ($row['deleted_at'] !== null) {
                $pageUsage[$pageId]['terhapus']++;
            } elseif ((int) $row['aktif'] === 1) {
                $pageUsage[$pageId]['aktif']++;
            } else {
                $pageUsage[$pageId]['nonaktif']++;
            }
        }

        if ($pageUsage === []) return [];

        $pages = $db->table('halaman')
            ->select('id, judul, slug, status, deleted_at')
            ->whereIn('id', array_keys($pageUsage))
            ->orderBy('judul')
            ->get()->getResultArray();

        foreach ($pages as &$page) {
            $usage = $pageUsage[(int) $page['id']] ?? ['aktif' => 0, 'nonaktif' => 0, 'terhapus' => 0];
            $page['blok_aktif'] = $usage['aktif'];
            $page['blok_nonaktif'] = $usage['nonaktif'];
            $page['blok_terhapus'] = $usage['terhapus'];
        }
        unset($page);

        return $pages;
    }

}
