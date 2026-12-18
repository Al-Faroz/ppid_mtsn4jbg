<?php

namespace App\Controllers\Manager;

use App\Controllers\BaseController;
use App\Libraries\AuditLogger;

class HalamanController extends BaseController
{
    public function editor(int $id)
    {
        $db = db_connect();
        $page = $db->table('halaman')->where('id', $id)->where('rezim', 'dinamis')->where('deleted_at', null)->get()->getRowArray();
        if (! $page) return $this->response->setStatusCode(404)->setBody('404 Not Found');
        $objects = $db->table('objek o')->select('o.id,o.nama,o.aktif,o.data,o.konfigurasi,jo.kode,jo.nama AS jenis_nama')
            ->join('jenis_objek jo','jo.id=o.jenis_objek_id')->where('o.deleted_at',null)->whereIn('jo.kode',['teks_kaya','gambar_tunggal','tombol_cta','datatable','grafik','statistik','kalender'])->orderBy('jo.nama')->orderBy('o.nama')->get()->getResultArray();
        $references = $db->table('halaman_objek')->where('halaman_id',$id)->orderBy('urutan')->get()->getResultArray();
        return view('manager/halaman/editor',['page'=>$page,'objects'=>$objects,'references'=>$references]);
    }

    public function saveEditor(int $id)
    {
        $db = db_connect();
        $page = $db->table('halaman')->where('id',$id)->where('rezim','dinamis')->where('deleted_at',null)->get()->getRowArray();
        if (! $page) return $this->response->setStatusCode(404)->setBody('404 Not Found');
        $submitted = $this->request->getPost('objek');
        if (! is_array($submitted)) return redirect()->back()->withInput()->with('error','Susunan Objek tidak valid.');
        $current = $db->table('halaman_objek')->select('objek_id')->where('halaman_id',$id)->get()->getResultArray();
        $currentObjectIds = array_map('intval', array_column($current, 'objek_id'));
        $objectQuery = $db->table('objek o')->select('o.id')->join('jenis_objek jo','jo.id=o.jenis_objek_id')->where('o.deleted_at',null)->whereIn('jo.kode',['teks_kaya','gambar_tunggal','tombol_cta','datatable','grafik','statistik','kalender']);
        $objectQuery->groupStart()->where('o.aktif',1);
        if ($currentObjectIds !== []) $objectQuery->orWhereIn('o.id',$currentObjectIds);
        $validIds = array_map('intval',array_column($objectQuery->groupEnd()->get()->getResultArray(),'id'));
        $now=date('Y-m-d H:i:s'); $selected=[]; $db->transStart();
        foreach ($submitted as $objectId=>$entry) {
            if (! is_array($entry) || ($entry['pilih']??'')!=='1') continue;
            $objectId=filter_var($objectId,FILTER_VALIDATE_INT); $order=filter_var($entry['urutan']??'0',FILTER_VALIDATE_INT);
            if ($objectId===false || !in_array((int)$objectId,$validIds,true) || $order===false || $order<0 || $order>65535) { $db->transRollback(); return redirect()->back()->withInput()->with('error','Pilih Objek aktif dan urutan yang valid.'); }
            $selected[(int)$objectId]=['aktif'=>($entry['aktif']??'')==='1'?1:0,'urutan'=>$order,'updated_at'=>$now];
        }
        $current=$db->table('halaman_objek')->where('halaman_id',$id)->get()->getResultArray(); $existing=[];
        foreach($current as $ref){$oid=(int)$ref['objek_id'];$existing[]=$oid;if(!isset($selected[$oid]))$db->table('halaman_objek')->where('id',$ref['id'])->delete();else$db->table('halaman_objek')->where('id',$ref['id'])->update($selected[$oid]);}
        foreach($selected as $oid=>$ref)if(!in_array($oid,$existing,true))$db->table('halaman_objek')->insert($ref+['halaman_id'=>$id,'objek_id'=>$oid,'created_at'=>$now]);
        $db->transComplete(); if(!$db->transStatus())return redirect()->back()->withInput()->with('error','Susunan Objek gagal disimpan.');
        (new AuditLogger())->record('ubah','halaman',$id,'Memperbarui susunan Objek Halaman');
        return redirect()->to(site_url('manager/halaman/'.$id.'/editor'))->with('message','Susunan Objek berhasil disimpan.');
    }
    public function index()
    {
        $builder = db_connect()->table('halaman h')
            ->select('h.*, jk.nama AS jenis_konten_nama, jk.kode AS jenis_konten_kode')
            ->join('jenis_konten jk', 'jk.id = h.jenis_konten_id', 'left')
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
        return view('manager/halaman/form', ['row' => []]);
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
        try {
            $id = (new \App\Services\PageBlockService())->createPage($data);
        } catch (\Throwable $exception) {
            log_message('error', 'Gagal membuat Halaman: {message}', ['message' => $exception->getMessage()]);
            return redirect()->back()->withInput()->with('error', 'Halaman gagal dibuat. Tidak ada perubahan yang disimpan.');
        }
        return redirect()->to(site_url('manager/halaman'))->with('message', 'Halaman berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $row = db_connect()->table('halaman')->where('id', $id)->where('deleted_at', null)->get()->getRowArray();
        if (! $row) return $this->response->setStatusCode(404)->setBody('404 Not Found');
        if ($row['rezim'] === 'landing') return $this->response->setStatusCode(403)->setBody('Halaman Beranda dikelola melalui Pengaturan Beranda.');

        return view('manager/halaman/form', ['row' => $row]);
    }

    public function update(int $id)
    {
        $db = db_connect();
        $current = $db->table('halaman')->where('id', $id)->where('deleted_at', null)->get()->getRowArray();
        if (! $current) return $this->response->setStatusCode(404)->setBody('404 Not Found');
        if ($current['rezim'] === 'landing') return $this->response->setStatusCode(403)->setBody('Halaman Beranda tidak dapat diubah melalui modul Halaman.');

        $currentTypeId = $current['jenis_konten_id'] === null ? null : (int) $current['jenis_konten_id'];
        $data = $this->validatedPage($currentTypeId);
        if ($data instanceof \CodeIgniter\HTTP\ResponseInterface) return $data;
        if ($this->slugExists($data['slug'], $id)) {
            return redirect()->back()->withInput()->with('error', 'Slug sudah digunakan, termasuk oleh Halaman yang terhapus.');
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
        // Jenis Konten is legacy metadata, not a requirement for CMS v3.0 pages.
        $typeId = $currentTypeId;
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
            'template' => 'default',
            'ringkasan' => trim((string) ($post['ringkasan'] ?? '')),
            'status' => $post['status'],
            'meta_title' => trim((string) ($post['meta_title'] ?? '')) ?: null,
            'meta_description' => trim((string) ($post['meta_description'] ?? '')) ?: null,
            'meta_keywords' => trim((string) ($post['meta_keywords'] ?? '')) ?: null,
            'canonical_url' => trim((string) ($post['canonical_url'] ?? '')) ?: null,
            'robots' => trim((string) ($post['robots'] ?? '')) ?: null,
        ];
    }

    private function slugExists(string $slug, ?int $exceptId = null): bool
    {
        $builder = db_connect()->table('halaman')->where('slug', $slug);
        if ($exceptId !== null) $builder->where('id !=', $exceptId);
        return $builder->countAllResults() > 0;
    }

}
