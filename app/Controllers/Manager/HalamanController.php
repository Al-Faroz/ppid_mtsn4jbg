<?php

namespace App\Controllers\Manager;

use App\Controllers\BaseController;
use App\Libraries\AuditLogger;
use App\Libraries\PageContentTypePolicy;

class HalamanController extends BaseController
{
    public function index()
    {
        $builder = db_connect()->table('halaman h')
            ->select('h.*, jk.nama AS jenis_konten_nama, jk.kode AS jenis_konten_kode')
            ->join('jenis_konten jk', 'jk.id = h.jenis_konten_id')
            ->orderBy('h.updated_at', 'DESC');

        if ($this->request->getGet('terhapus') === '1') {
            $builder->where('h.deleted_at IS NOT NULL', null, false);
        } else {
            $builder->where('h.deleted_at', null);
        }

        return view('manager/halaman/index', [
            'rows' => $builder->get()->getResultArray(),
            'showDeleted' => $this->request->getGet('terhapus') === '1',
        ]);
    }

    public function create()
    {
        return view('manager/halaman/form', ['row' => [], 'types' => $this->contentTypes()]);
    }

    public function store()
    {
        $data = $this->validatedPage();
        if ($data instanceof \CodeIgniter\HTTP\ResponseInterface) return $data;
        if ($this->slugExists($data['slug'])) {
            return redirect()->back()->withInput()->with('error', 'Slug sudah digunakan, termasuk oleh Halaman yang terhapus.');
        }

        $now = date('Y-m-d H:i:s');
        $data += [
            'rezim' => 'dinamis',
            'is_mockup' => 0,
            'dibuat_oleh' => (int) auth()->user()->id,
            'diubah_oleh' => (int) auth()->user()->id,
            'created_at' => $now,
            'updated_at' => $now,
        ];
        $db = db_connect();
        $db->table('halaman')->insert($data);
        $id = (int) $db->insertID();
        (new AuditLogger())->record('buat', 'halaman', $id, 'Membuat Halaman');
        return redirect()->to(site_url('manager/halaman'))->with('message', 'Halaman berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $row = db_connect()->table('halaman')->where('id', $id)->where('deleted_at', null)->get()->getRowArray();
        if (! $row) return $this->response->setStatusCode(404)->setBody('404 Not Found');
        if ($row['rezim'] === 'landing') return $this->response->setStatusCode(403)->setBody('Halaman Beranda dikelola melalui Pengaturan Beranda.');

        return view('manager/halaman/form', ['row' => $row, 'types' => $this->contentTypes((int) $row['jenis_konten_id'])]);
    }

    public function update(int $id)
    {
        $db = db_connect();
        $current = $db->table('halaman')->where('id', $id)->where('deleted_at', null)->get()->getRowArray();
        if (! $current) return $this->response->setStatusCode(404)->setBody('404 Not Found');
        if ($current['rezim'] === 'landing') return $this->response->setStatusCode(403)->setBody('Halaman Beranda tidak dapat diubah melalui modul Halaman.');

        $data = $this->validatedPage((int) $current['jenis_konten_id']);
        if ($data instanceof \CodeIgniter\HTTP\ResponseInterface) return $data;
        if ($this->slugExists($data['slug'], $id)) {
            return redirect()->back()->withInput()->with('error', 'Slug sudah digunakan, termasuk oleh Halaman yang terhapus.');
        }
        if ($data['jenis_konten_id'] !== (int) $current['jenis_konten_id'] && ! $this->referencesFitContentType($id, $data['jenis_konten_id'])) {
            return redirect()->back()->withInput()->with('error', 'Jenis Konten baru tidak mengizinkan semua Objek yang sudah direferensikan Halaman ini.');
        }

        $now = date('Y-m-d H:i:s');
        $data['diubah_oleh'] = (int) auth()->user()->id;
        $data['updated_at'] = $now;

        $db->transStart();
        if ($current['slug'] !== $data['slug']) {
            $oldPath = '/' . $current['slug'];
            $newPath = '/' . $data['slug'];
            $db->table('redirect')->where('dari_path', $newPath)->delete();
            $db->table('redirect')->where('ke_path', $oldPath)->update(['ke_path' => $newPath]);
            if ($db->table('redirect')->where('dari_path', $oldPath)->countAllResults() > 0) {
                $db->table('redirect')->where('dari_path', $oldPath)->update(['ke_path' => $newPath, 'kode_http' => 301]);
            } else {
                $db->table('redirect')->insert(['dari_path' => $oldPath, 'ke_path' => $newPath, 'kode_http' => 301, 'created_at' => $now]);
            }
        }
        $db->table('halaman')->where('id', $id)->update($data);
        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->withInput()->with('error', 'Perubahan Halaman gagal disimpan.');
        }
        (new AuditLogger())->record('ubah', 'halaman', $id, 'Memperbarui Halaman');
        return redirect()->to(site_url('manager/halaman'))->with('message', 'Halaman berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $db = db_connect();
        $row = $db->table('halaman')->where('id', $id)->where('deleted_at', null)->get()->getRowArray();
        if (! $row) return $this->response->setStatusCode(404)->setBody('404 Not Found');
        if ($row['rezim'] === 'landing') return $this->response->setStatusCode(403)->setBody('Halaman Beranda tidak dapat dihapus.');

        $now = date('Y-m-d H:i:s');
        $db->table('halaman')->where('id', $id)->update(['status' => 'draft', 'deleted_at' => $now, 'updated_at' => $now]);
        (new AuditLogger())->record('hapus', 'halaman', $id, 'Menghapus Halaman (soft delete)');
        return redirect()->to(site_url('manager/halaman'))->with('message', 'Halaman dipindahkan ke daftar terhapus.');
    }

    public function restore(int $id)
    {
        $db = db_connect();
        $row = $db->table('halaman')->where('id', $id)->where('deleted_at IS NOT NULL', null, false)->get()->getRowArray();
        if (! $row || $row['rezim'] === 'landing') return $this->response->setStatusCode(404)->setBody('404 Not Found');

        if (! $this->validate(['status' => 'required|in_list[draft,publish]'])) {
            return redirect()->back()->withInput()->with('error', 'Pilih status Draft atau Publish untuk memulihkan Halaman.');
        }

        $db->table('halaman')->where('id', $id)->update([
            'deleted_at' => null,
            'status' => $this->request->getPost('status'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        (new AuditLogger())->record('pulihkan', 'halaman', $id, 'Memulihkan Halaman');
        return redirect()->to(site_url('manager/halaman?terhapus=1'))->with('message', 'Halaman berhasil dipulihkan.');
    }

    private function validatedPage(?int $currentTypeId = null)
    {
        $rules = [
            'judul' => 'required|max_length[200]',
            'slug' => 'required|alpha_dash|max_length[200]',
            'jenis_konten_id' => 'required|is_natural_no_zero',
            'ringkasan' => 'permit_empty|max_length[65535]',
            'status' => 'required|in_list[draft,publish]',
            'meta_title' => 'permit_empty|max_length[200]',
            'meta_description' => 'permit_empty|max_length[300]',
            'meta_keywords' => 'permit_empty|max_length[300]',
            'canonical_url' => 'permit_empty|valid_url_strict|max_length[255]',
            'robots' => 'permit_empty|max_length[50]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $post = $this->request->getPost();
        $typeId = (int) $post['jenis_konten_id'];
        $typeQuery = db_connect()->table('jenis_konten')->where('id', $typeId)->where('kode !=', 'landing');
        $typeQuery->groupStart()->where('aktif', 1);
        if ($currentTypeId !== null) $typeQuery->orWhere('id', $currentTypeId);
        $type = $typeQuery->groupEnd()->get()->getRowArray();
        if (! $type) {
            return redirect()->back()->withInput()->with('error', 'Jenis Konten tidak aktif atau tidak ditemukan.');
        }
        $canonical = trim((string) ($post['canonical_url'] ?? ''));
        if ($canonical !== '') {
            $parts = parse_url($canonical);
            if (! is_array($parts) || ! isset($parts['scheme'], $parts['host']) || ! in_array(strtolower($parts['scheme']), ['http', 'https'], true)) {
                return redirect()->back()->withInput()->with('error', 'Canonical URL hanya boleh menggunakan HTTP atau HTTPS.');
            }
        }

        return [
            'judul' => trim($post['judul']),
            'slug' => strtolower(trim($post['slug'])),
            'jenis_konten_id' => $typeId,
            'template' => $type['template_render'],
            'ringkasan' => trim((string) ($post['ringkasan'] ?? '')),
            'status' => $post['status'],
            'meta_title' => trim((string) ($post['meta_title'] ?? '')) ?: null,
            'meta_description' => trim((string) ($post['meta_description'] ?? '')) ?: null,
            'meta_keywords' => trim((string) ($post['meta_keywords'] ?? '')) ?: null,
            'canonical_url' => trim((string) ($post['canonical_url'] ?? '')) ?: null,
            'robots' => trim((string) ($post['robots'] ?? '')) ?: null,
        ];
    }

    private function contentTypes(?int $selected = null): array
    {
        $builder = db_connect()->table('jenis_konten')->orderBy('nama')->groupStart()->where('aktif', 1)->where('kode !=', 'landing');
        if ($selected !== null) $builder->orWhere('id', $selected);
        return $builder->groupEnd()->get()->getResultArray();
    }

    private function slugExists(string $slug, ?int $exceptId = null): bool
    {
        $builder = db_connect()->table('halaman')->where('slug', $slug);
        if ($exceptId !== null) $builder->where('id !=', $exceptId);
        return $builder->countAllResults() > 0;
    }

    private function referencesFitContentType(int $pageId, int $typeId): bool
    {
        $db = db_connect();
        $type = $db->table('jenis_konten')->select('objek_diizinkan')->where('id', $typeId)->get()->getRowArray();
        $allowed = json_decode((string) ($type['objek_diizinkan'] ?? ''), true);
        if (! is_array($allowed)) return false;

        $references = $db->table('halaman_objek ho')
            ->select('jo.kode')
            ->join('objek o', 'o.id = ho.objek_id')
            ->join('jenis_objek jo', 'jo.id = o.jenis_objek_id')
            ->where('ho.halaman_id', $pageId)
            ->get()
            ->getResultArray();

        return PageContentTypePolicy::allows($allowed, array_column($references, 'kode'));
    }
}
