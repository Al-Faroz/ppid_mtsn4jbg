<?php

namespace App\Controllers\Manager;

use App\Controllers\BaseController;
use App\Libraries\AuditLogger;
use CodeIgniter\HTTP\ResponseInterface;

class ObjekController extends BaseController
{
    private const ACTIVE_TYPES = ['teks_kaya', 'gambar_tunggal', 'tombol_cta', 'datatable', 'grafik', 'statistik', 'kalender'];
    private const PALETTES = ['forest', 'emerald', 'teal', 'mint', 'gold', 'white'];

    public function index()
    {
        $db = db_connect();
        $showDeleted = $this->request->getGet('terhapus') === '1';
        $builder = $db->table('objek o')
            ->select('o.*, jo.kode AS jenis_objek_kode, jo.nama AS jenis_objek_nama')
            ->join('jenis_objek jo', 'jo.id = o.jenis_objek_id')
            ->orderBy('o.updated_at', 'DESC');

        if ($showDeleted) $builder->where('o.deleted_at IS NOT NULL', null, false);
        else $builder->where('o.deleted_at', null);

        $type = trim((string) $this->request->getGet('jenis'));
        $search = trim((string) $this->request->getGet('q'));
        if (in_array($type, self::ACTIVE_TYPES, true)) $builder->where('jo.kode', $type);
        if ($search !== '') $builder->groupStart()->like('o.nama', $search)->orLike('jo.nama', $search)->groupEnd();
        $rows = $builder->get()->getResultArray();
        foreach ($rows as &$row) $row['jumlah_halaman'] = $this->pageUsageCount((int) $row['id']);

        return view('manager/objek/index', ['rows' => $rows, 'showDeleted' => $showDeleted, 'types' => $this->objectTypes(), 'selectedType' => $type, 'search' => $search]);
    }

    public function create()
    {
        $types = $this->objectTypes();
        $selected = trim((string) $this->request->getGet('jenis'));
        $initial = null;
        foreach ($types as $type) if ($type['kode'] === $selected) $initial = $type;
        $pages = $this->referencePages();
        $references = [];
        $returnPageId = filter_var($this->request->getGet('halaman_id'), FILTER_VALIDATE_INT);
        if ($returnPageId !== false) {
            foreach ($pages as $page) if ((int) $page['id'] === (int) $returnPageId) $references[] = ['id' => 1, 'halaman_id' => (int) $returnPageId, 'urutan' => $this->pageReferenceCount((int) $returnPageId) + 1, 'aktif' => 1];
        }
        return view('manager/objek/form', ['row' => $initial ? ['jenis_objek_id' => $initial['id']] : [], 'types' => $types, 'usageCount' => 0, 'pages' => $pages, 'references' => $references, 'returnPageId' => $returnPageId ?: null, 'categories' => $this->activeCategories(), 'years' => $this->activeYears(), 'images' => $this->availableImages(), 'typeDefinitions' => $this->typeDefinitions()]);
    }

    public function store()
    {
        $data = $this->validatedObject();
        if ($data instanceof ResponseInterface) return $data;
        $references = $this->validatedReferences();
        if ($references instanceof ResponseInterface) return $references;

        $now = date('Y-m-d H:i:s');
        $userId = (int) auth()->user()->id;
        $data += [
            'aktif' => $this->request->getPost('aktif') === '1' ? 1 : 0,
            'is_mockup' => $this->request->getPost('is_mockup') === '1' ? 1 : 0,
            'dibuat_oleh' => $userId,
            'diubah_oleh' => $userId,
            'created_at' => $now,
            'updated_at' => $now,
        ];

        $db = db_connect();
        $db->transStart();
        $db->table('objek')->insert($data);
        $id = (int) $db->insertID();
        $this->syncReferences($id, $references);
        $db->transComplete();
        if ($db->transStatus() === false) return redirect()->back()->withInput()->with('error', 'Objek dan referensinya gagal disimpan.');
        (new AuditLogger())->record('buat', 'objek', $id, 'Membuat Objek');

        $returnPageId = filter_var($this->request->getPost('halaman_id'), FILTER_VALIDATE_INT);
        $target = $returnPageId !== false && $returnPageId > 0 ? site_url('manager/halaman/' . $returnPageId . '/editor') : site_url('manager/objek');
        return redirect()->to($target)->with('message', 'Objek berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $row = db_connect()->table('objek')->where('id', $id)->where('deleted_at', null)->get()->getRowArray();
        if (! $row) return $this->response->setStatusCode(404)->setBody('404 Not Found');

        return view('manager/objek/form', [
            'row' => $row,
            'types' => $this->objectTypes((int) $row['jenis_objek_id']),
            'usageCount' => $this->pageUsageCount($id),
            'pages' => $this->referencePages($id),
            'references' => $this->existingReferences($id),
            'categories' => $this->activeCategories(),
            'years' => $this->activeYears(),
            'images' => $this->availableImages(),
            'typeDefinitions' => $this->typeDefinitions(),
        ]);
    }

    public function update(int $id)
    {
        $db = db_connect();
        $current = $db->table('objek')->where('id', $id)->where('deleted_at', null)->get()->getRowArray();
        if (! $current) return $this->response->setStatusCode(404)->setBody('404 Not Found');

        $data = $this->validatedObject((int) $current['jenis_objek_id']);
        if ($data instanceof ResponseInterface) return $data;
        $references = $this->validatedReferences($id);
        if ($references instanceof ResponseInterface) return $references;

        $userId = (int) auth()->user()->id;
        $data['aktif'] = $this->request->getPost('aktif') === '1' ? 1 : 0;
        $data['is_mockup'] = $this->request->getPost('is_mockup') === '1' ? 1 : 0;
        $data['diubah_oleh'] = $userId;
        $data['updated_at'] = date('Y-m-d H:i:s');

        $db->transStart();
        $db->table('objek')->where('id', $id)->update($data);
        $this->syncReferences($id, $references);
        $db->transComplete();
        if ($db->transStatus() === false) return redirect()->back()->withInput()->with('error', 'Perubahan Objek dan referensinya gagal disimpan.');
        (new AuditLogger())->record('ubah', 'objek', $id, 'Memperbarui Objek');

        return redirect()->to(site_url('manager/objek'))->with('message', 'Objek berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $db = db_connect();
        $row = $db->table('objek')->where('id', $id)->where('deleted_at', null)->get()->getRowArray();
        if (! $row) return $this->response->setStatusCode(404)->setBody('404 Not Found');
        $usageCount = $this->pageUsageCount($id);
        if ($usageCount > 0) {
            return redirect()->to(site_url('manager/objek'))->with('error', 'Objek masih direferensikan oleh '.$usageCount.' Halaman. Lepaskan referensinya sebelum menghapus Objek.');
        }

        $now = date('Y-m-d H:i:s');
        $db->table('objek')->where('id', $id)->update(['aktif' => 0, 'deleted_at' => $now, 'updated_at' => $now]);
        (new AuditLogger())->record('hapus', 'objek', $id, 'Menghapus Objek (soft delete)');

        return redirect()->to(site_url('manager/objek'))->with('message', 'Objek dipindahkan ke daftar terhapus.');
    }

    public function restore(int $id)
    {
        $db = db_connect();
        $row = $db->table('objek')->where('id', $id)->where('deleted_at IS NOT NULL', null, false)->get()->getRowArray();
        if (! $row) return $this->response->setStatusCode(404)->setBody('404 Not Found');

        $db->table('objek')->where('id', $id)->update([
            'deleted_at' => null,
            'aktif' => $this->request->getPost('aktif') === '1' ? 1 : 0,
            'updated_at' => date('Y-m-d H:i:s'),
            'diubah_oleh' => (int) auth()->user()->id,
        ]);
        (new AuditLogger())->record('pulihkan', 'objek', $id, 'Memulihkan Objek');

        return redirect()->to(site_url('manager/objek?terhapus=1'))->with('message', 'Objek berhasil dipulihkan.');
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

        return [
            'jenis_objek_id' => $typeId,
            'nama' => trim($post['nama']),
            'data' => json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR),
            'konfigurasi' => json_encode($config, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR),
        ];
    }

    private function typeDefinitions(): array
    {
        return [
            'teks_kaya' => ['data' => ['judul' => 'text', 'isi' => 'rich'], 'config' => []],
            'gambar_tunggal' => ['data' => ['file_id' => 'image_file', 'caption' => 'text', 'alt' => 'text'], 'config' => ['ukuran' => 'select:fit,medium,large']],
            'tombol_cta' => ['data' => ['label' => 'text', 'url' => 'url'], 'config' => ['gaya' => 'select:primary,outline', 'buka_tab_baru' => 'check']],
            'datatable' => ['data' => [], 'config' => ['profil_dokumen' => 'select:dengan_dokumen,tanpa_dokumen', 'mode_aksi' => 'select:detail,file', 'sumber' => 'select:sendiri,semua', 'kategori_id' => 'category', 'tahun_id' => 'year', 'filter_tahun' => 'check', 'filter_kategori' => 'check', 'search' => 'check', 'jumlah_baris' => 'number']],
            'grafik' => ['data' => ['judul' => 'text', 'jenis' => 'select:bar,line,pie', 'label' => 'lines', 'nilai' => 'numbers'], 'config' => ['warna' => 'palette', 'tinggi' => 'number']],
            'statistik' => ['data' => ['label' => 'text', 'nilai' => 'number', 'satuan' => 'text', 'keterangan' => 'text'], 'config' => ['warna' => 'palette']],
            'kalender' => ['data' => [], 'config' => ['mode' => 'select:bulan,agenda', 'bulan_awal' => 'text', 'kategori_id' => 'category', 'tahun_id' => 'year']],
        ];
    }

    private function validatedTypedContent(string $code, array $post)
    {
        $fields = $this->typeDefinitions()[$code]['data'] ?? null;
        if ($fields === null) return redirect()->back()->withInput()->with('error', 'Jenis Objek belum didukung.');
        $input = $post['konten'] ?? [];
        if (! is_array($input)) return redirect()->back()->withInput()->with('error', 'Isi Objek tidak valid.');
        $data = [];
        foreach ($fields as $key => $kind) {
            $value = trim((string) ($input[$key] ?? ''));
            if ($kind === 'rich') $value = (new \HTMLPurifier())->purify($value);
            if ($kind === 'image_file' && $value === '') return redirect()->back()->withInput()->with('error', 'Pilih gambar untuk Objek Gambar.');
            if ($kind === 'image_file' && $value !== '' && (! ctype_digit($value) || ! $this->imageFileExists((int) $value))) return redirect()->back()->withInput()->with('error', 'Pilih gambar lokal yang tersedia.');
            if ($kind === 'number' && $value !== '' && ! is_numeric($value)) return redirect()->back()->withInput()->with('error', 'Nilai angka tidak valid.');
            if ($kind === 'number' && $key === 'nilai' && $value === '') return redirect()->back()->withInput()->with('error', 'Nilai kartu wajib diisi.');
            if ($kind === 'url' && $value !== '') {
                $parts = parse_url($value);
                if (! filter_var($value, FILTER_VALIDATE_URL) || ! is_array($parts) || ! isset($parts['scheme']) || ! in_array(strtolower($parts['scheme']), ['http','https'], true)) return redirect()->back()->withInput()->with('error', 'URL tombol hanya boleh menggunakan HTTP atau HTTPS.');
            }
            if ($kind === 'select:bar,line,pie' && ! in_array($value, ['bar','line','pie'], true)) return redirect()->back()->withInput()->with('error', 'Jenis grafik harus batang, garis, atau pie.');
            if (in_array($kind, ['text','rich','url'], true) && $value === '' && in_array($key, ['judul','isi','label','url'], true)) return redirect()->back()->withInput()->with('error', 'Field '.$key.' wajib diisi.');
            if ($kind === 'lines' || $kind === 'numbers') {
                $values = array_map('trim', preg_split('/\r\n|\r|\n/', $value) ?: []);
                if ($values === [''] || ($kind === 'numbers' && array_filter($values, static fn ($v) => $v === '' || ! is_numeric($v))) || ($kind === 'lines' && array_filter($values, static fn ($v) => $v === ''))) return redirect()->back()->withInput()->with('error', 'Data grafik harus berisi label dan angka yang valid, satu per baris.');
                $data[$key] = $kind === 'numbers' ? array_map('floatval', $values) : $values;
            } else $data[$key] = in_array($kind, ['number','image_file'], true) ? ($value === '' ? null : ($kind === 'image_file' ? (int)$value : (float)$value)) : $value;
        }
        if ($code === 'grafik' && count($data['label'] ?? []) !== count($data['nilai'] ?? [])) return redirect()->back()->withInput()->with('error', 'Jumlah label dan nilai Grafik harus sama.');
        return $data;
    }

    private function validatedTypedConfig(string $code, array $post)
    {
        $fields = $this->typeDefinitions()[$code]['config'] ?? [];
        $input = $post['opsi'] ?? [];
        if (! is_array($input)) return redirect()->back()->withInput()->with('error', 'Konfigurasi Objek tidak valid.');
        $config = [];
        foreach ($fields as $key => $kind) {
            $value = trim((string) ($input[$key] ?? ''));
            if ($kind === 'palette' && $value !== '' && ! in_array($value, self::PALETTES, true)) return redirect()->back()->withInput()->with('error', 'Warna harus dipilih dari palet yang tersedia.');
            if (str_starts_with($kind, 'select:') && $value !== '' && ! in_array($value, explode(',', substr($kind, 7)), true)) return redirect()->back()->withInput()->with('error', 'Pilihan konfigurasi tidak valid.');
            if ($kind === 'number' && $value !== '' && (! ctype_digit($value) || (int)$value < 1)) return redirect()->back()->withInput()->with('error', 'Nilai konfigurasi harus berupa bilangan bulat positif.');
            if (in_array($kind, ['category','year'], true) && $value !== '') {
                if (! ctype_digit($value) || ! $this->taxonomyValueExists($kind, (int) $value)) return redirect()->back()->withInput()->with('error', 'Kategori Data atau Tahun yang dipilih tidak aktif.');
                $config[$key] = (int) $value;
                continue;
            }
            if ($kind === 'check') $config[$key] = ($input[$key] ?? '') === '1';
            elseif ($kind === 'number' && $value !== '') $config[$key] = (int) $value;
            elseif ($value !== '') $config[$key] = $value;
        }
        return $config;
    }

    private function taxonomyValueExists(string $kind, int $id): bool
    {
        $table = $kind === 'category' ? 'kategori_data' : 'tahun';
        return db_connect()->table($table)->where('id',$id)->where('aktif',1)->where('deleted_at',null)->countAllResults() === 1;
    }

    private function activeCategories(): array
    {
        return db_connect()->table('kategori_data')->select('id,nama')->where('aktif',1)->where('deleted_at',null)->orderBy('urutan')->get()->getResultArray();
    }

    private function activeYears(): array
    {
        return db_connect()->table('tahun')->select('id,tahun')->where('aktif',1)->where('deleted_at',null)->orderBy('tahun','DESC')->get()->getResultArray();
    }

    private function availableImages(): array
    {
        return db_connect()->table('file')->select('id,judul,path_lokal,teks_alt')
            ->where('jenis','lokal')->like('mime_type','image/','after')->where('path_lokal IS NOT NULL',null,false)->where('deleted_at',null)
            ->orderBy('judul')->get()->getResultArray();
    }

    private function imageFileExists(int $id): bool
    {
        return db_connect()->table('file')->where('id',$id)->where('jenis','lokal')
            ->like('mime_type','image/','after')->where('path_lokal IS NOT NULL',null,false)->where('deleted_at',null)->countAllResults() === 1;
    }

    private function objectTypes(?int $selected = null): array
    {
        $builder = db_connect()->table('jenis_objek')->whereIn('kode', self::ACTIVE_TYPES)->orderBy('nama')->groupStart()->where('aktif', 1);
        if ($selected !== null) $builder->orWhere('id', $selected);
        return $builder->groupEnd()->get()->getResultArray();
    }

    private function pageUsageCount(int $id): int
    {
        return (int) db_connect()->table('halaman_objek')->where('objek_id', $id)->countAllResults();
    }

    private function pageReferenceCount(int $pageId): int
    {
        return (int) db_connect()->table('halaman_objek')->where('halaman_id', $pageId)->countAllResults();
    }

    private function referencePages(?int $objectId = null): array
    {
        $builder = db_connect()->table('halaman h')
            ->select('h.id, h.judul, h.slug, h.deleted_at')
            ->where('h.rezim', 'dinamis')
            ->groupStart()->where('h.deleted_at', null);
        if ($objectId !== null) {
            $referencedPageIds = array_map('intval', array_column($this->existingReferences($objectId), 'halaman_id'));
            if ($referencedPageIds !== []) $builder->orWhereIn('h.id', $referencedPageIds);
        }
        return $builder->groupEnd()->orderBy('h.judul')->get()->getResultArray();
    }

    private function existingReferences(int $objectId): array
    {
        return db_connect()->table('halaman_objek')->where('objek_id', $objectId)->get()->getResultArray();
    }

    private function validatedReferences(?int $objectId = null)
    {
        $submitted = $this->request->getPost('referencias') ?? [];
        if (! is_array($submitted)) return redirect()->back()->withInput()->with('error', 'Daftar referensi Halaman tidak valid.');

        $eligible = array_column($this->referencePages($objectId), 'id');
        $allowedIds = array_map('intval', $eligible);
        $existingOverrides = [];
        if ($objectId !== null) {
            foreach ($this->existingReferences($objectId) as $existingReference) {
                $decoded = json_decode((string) ($existingReference['konfigurasi_override'] ?? ''), true);
                $existingOverrides[(int) $existingReference['halaman_id']] = is_array($decoded) ? $decoded : [];
            }
        }
        $references = [];
        foreach ($submitted as $pageId => $reference) {
            if (! is_array($reference) || ($reference['pilih'] ?? '') !== '1') continue;
            $pageId = filter_var($pageId, FILTER_VALIDATE_INT);
            if ($pageId === false || ! in_array((int) $pageId, $allowedIds, true)) {
                return redirect()->back()->withInput()->with('error', 'Halaman tidak ditemukan atau tidak dapat diedit.');
            }
            $order = filter_var($reference['urutan'] ?? '0', FILTER_VALIDATE_INT);
            if ($order === false || $order < 0 || $order > 65535) return redirect()->back()->withInput()->with('error', 'Urutan referensi harus berupa angka 0 sampai 65535.');
            $override = $existingOverrides[(int) $pageId] ?? [];
            $label = trim((string) ($reference['label'] ?? ''));
            if ($label !== '') $override['label'] = mb_substr($label, 0, 100);
            else unset($override['label']);
            $references[(int) $pageId] = [
                'aktif' => ($reference['aktif'] ?? '') === '1' ? 1 : 0,
                'urutan' => $order,
                'konfigurasi_override' => $override === [] ? null : json_encode($override, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR),
            ];
        }
        return $references;
    }

    private function syncReferences(int $objectId, array $references): void
    {
        $db = db_connect();
        $current = $db->table('halaman_objek')->where('objek_id', $objectId)->get()->getResultArray();
        $existingIds = [];
        foreach ($current as $row) {
            $pageId = (int) $row['halaman_id'];
            $existingIds[] = $pageId;
            if (! array_key_exists($pageId, $references)) {
                $db->table('halaman_objek')->where('id', $row['id'])->delete();
                continue;
            }
            $db->table('halaman_objek')->where('id', $row['id'])->update($references[$pageId] + ['updated_at' => date('Y-m-d H:i:s')]);
        }
        foreach ($references as $pageId => $reference) {
            if (in_array($pageId, $existingIds, true)) continue;
            $db->table('halaman_objek')->insert($reference + [
                'halaman_id' => $pageId,
                'objek_id' => $objectId,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
        }
    }
}
