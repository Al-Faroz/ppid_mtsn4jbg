<?php

namespace App\Controllers\Manager;

use App\Controllers\BaseController;
use App\Libraries\AuditLogger;
use RuntimeException;

class HalamanController extends BaseController
{
    public function editor(int $id)
    {
        $db = db_connect();
        $page = $db->table('halaman')->where('id', $id)->where('deleted_at', null)->get()->getRowArray();
        if (! $page) return $this->response->setStatusCode(404)->setBody('404 Not Found');
        $service = new \App\Services\PageBlockService($db);
        $blocks = $service->listForPage($id);
        $deletedBlocks = array_values(array_filter(
            $service->listForPage($id, true),
            static fn (array $block): bool => $block['deleted_at'] !== null
        ));
        $objects = $db->table('objek o')->select('o.id,o.nama,o.aktif,o.data,jo.kode,jo.nama AS jenis_nama')
            ->join('jenis_objek jo','jo.id=o.jenis_objek_id')->where('o.deleted_at',null)->where('o.aktif',1)->where('jo.aktif',1)
            ->whereIn('jo.kode',['tombol_cta','datatable','grafik','statistik','kalender','album_foto_drive','embed_internal','embed_html'])
            ->orderBy('jo.nama')->orderBy('o.nama')->get()->getResultArray();
        return view('manager/halaman/editor', [
            'page' => $page,
            'blocks' => $blocks,
            'deletedBlocks' => $deletedBlocks,
            'objects' => $objects,
            'mediaSearchUrl' => site_url('manager/media/search'),
        ]);
    }

    public function saveEditor(int $id)
    {
        $db = db_connect();
        $page = $db->table('halaman')->where('id',$id)->where('deleted_at',null)->get()->getRowArray();
        if (! $page) return $this->response->setStatusCode(404)->setBody('404 Not Found');
        $service = new \App\Services\PageBlockService($db);
        $action = (string) $this->request->getPost('action');
        $db->transBegin();
        try {
            // Serialize every Page Editor mutation against page soft-deletion.
            $lockedPage = $db->query(
                'SELECT id FROM halaman WHERE id = ? AND deleted_at IS NULL FOR UPDATE',
                [$id]
            )->getRowArray();
            if (! $lockedPage) throw new RuntimeException('Halaman tidak ditemukan atau telah dihapus.');

            switch ($action) {
                case 'add_text':
                    $blockId = $service->createRichText($id);
                    (new AuditLogger($db))->record('buat','halaman_blok',$blockId,'Menambahkan blok Teks Kaya');
                    break;
                case 'attach_object':
                    $objectId = filter_var($this->request->getPost('objek_id'), FILTER_VALIDATE_INT);
                    if ($objectId === false || $objectId < 1) throw new \RuntimeException('Pilih Objek yang valid.');
                    $blockId = $service->attachObject($id,(int)$objectId);
                    (new AuditLogger($db))->record('buat','halaman_blok',$blockId,'Menambahkan blok Objek');
                    break;
                case 'save_text':
                    $blockId = filter_var($this->request->getPost('block_id'),FILTER_VALIDATE_INT);
                    if ($blockId === false || $blockId < 1) throw new \RuntimeException('Identitas blok tidak valid.');
                    $service->updateRichText($id,(int)$blockId,(string)$this->request->getPost('konten'));
                    (new AuditLogger($db))->record('ubah','halaman_blok',(int)$blockId,'Memperbarui blok Teks Kaya');
                    break;
                case 'toggle':
                    $blockId = filter_var($this->request->getPost('block_id'),FILTER_VALIDATE_INT);
                    if ($blockId === false || $blockId < 1) throw new \RuntimeException('Identitas blok tidak valid.');
                    $service->setActive($id,(int)$blockId,$this->request->getPost('aktif')==='1');
                    (new AuditLogger($db))->record('ubah','halaman_blok',(int)$blockId,'Mengubah status blok');
                    break;
                case 'delete':
                    $blockId = filter_var($this->request->getPost('block_id'),FILTER_VALIDATE_INT);
                    if ($blockId === false || $blockId < 1) throw new \RuntimeException('Identitas blok tidak valid.');
                    $service->softDelete($id,(int)$blockId);
                    (new AuditLogger($db))->record('hapus','halaman_blok',(int)$blockId,'Menghapus blok dari halaman');
                    break;
                case 'restore':
                    $blockId = filter_var($this->request->getPost('block_id'), FILTER_VALIDATE_INT);
                    if ($blockId === false || $blockId < 1) throw new \RuntimeException('Identitas blok tidak valid.');
                    $service->restore($id, (int) $blockId);
                    (new AuditLogger($db))->record('pulihkan', 'halaman_blok', (int) $blockId, 'Memulihkan blok pada halaman');
                    break;
                case 'move':
                    $blockId = filter_var($this->request->getPost('block_id'),FILTER_VALIDATE_INT);
                    $direction = (string)$this->request->getPost('direction');
                    $blocks = $service->listForPage($id);
                    $ids = array_map(static fn($block)=>(int)$block['id'],$blocks);
                    $position = $blockId === false ? false : array_search((int)$blockId,$ids,true);
                    if ($position === false || !in_array($direction,['up','down'],true)) throw new \RuntimeException('Perintah pengurutan blok tidak valid.');
                    $target = $direction==='up' ? $position-1 : $position+1;
                    if (isset($ids[$target])) {
                        [$ids[$position],$ids[$target]]=[$ids[$target],$ids[$position]];
                        $service->reorder($id,$ids);
                    }
                    (new AuditLogger($db))->record('ubah','halaman_blok',(int)$blockId,'Mengubah urutan blok');
                    break;
                default:
                    throw new \RuntimeException('Aksi editor tidak dikenal.');
            }
            if ($db->transStatus() === false) throw new \RuntimeException('Transaksi Page Editor gagal.');
            $db->transCommit();
        } catch (\Throwable $exception) {
            $db->transRollback();
            log_message('error','Editor Halaman gagal: {message}',['message'=>$exception->getMessage()]);
            return redirect()->to(site_url('manager/halaman/'.$id.'/editor'))->withInput()->with('error',$exception->getMessage());
        }
        return redirect()->to(site_url('manager/halaman/'.$id.'/editor'))->with('message','Perubahan blok berhasil disimpan.');
    }

    public function index()
    {
        $builder = db_connect()->table('halaman h')
            ->select('h.*')
            ->orderBy('h.updated_at', 'DESC');

        $showDeleted = $this->request->getGet('terhapus') === '1';
        if ($showDeleted) {
            $builder->where('h.deleted_at IS NOT NULL', null, false);
        } else {
            $builder->where('h.deleted_at', null);
        }

        $query = mb_substr(trim((string) $this->request->getGet('q')), 0, 100);
        $status = (string) $this->request->getGet('status');
        if ($query !== '') {
            $builder->groupStart()->like('h.judul', $query)->orLike('h.slug', $query)->groupEnd();
        }
        if (! $showDeleted && in_array($status, ['draft', 'publish'], true)) {
            $builder->where('h.status', $status);
        }

        return view('manager/halaman/index', [
            'rows' => $builder->get()->getResultArray(),
            'showDeleted' => $showDeleted,
            'query' => $query,
            'selectedStatus' => $status,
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
        return redirect()->to(site_url('manager/halaman/' . $id . '/editor'))->with('message', 'Halaman berhasil dibuat. Silakan mulai menyusun konten.');
    }

    public function edit(int $id)
    {
        $row = db_connect()->table('halaman')->where('id', $id)->where('deleted_at', null)->get()->getRowArray();
        if (! $row) return $this->response->setStatusCode(404)->setBody('404 Not Found');

        return view('manager/halaman/form', ['row' => $row]);
    }

    public function update(int $id)
    {
        $db = db_connect();
        $current = $db->table('halaman')->where('id', $id)->where('deleted_at', null)->get()->getRowArray();
        if (! $current) return $this->response->setStatusCode(404)->setBody('404 Not Found');

        $data = $this->validatedPage($current);
        if ($data instanceof \CodeIgniter\HTTP\ResponseInterface) return $data;
        if ($current['rezim'] === 'landing') {
            $data['slug'] = $current['slug'];
        }
        if ($this->slugExists($data['slug'], $id)) {
            return redirect()->back()->withInput()->with('error', 'Slug sudah digunakan, termasuk oleh Halaman yang terhapus.');
        }

        $now = date('Y-m-d H:i:s');
        $data['diubah_oleh'] = (int) auth()->user()->id;
        $data['is_mockup'] = 0; // Saving editorial metadata converts a seeded placeholder into an operator-owned page.
        $data['updated_at'] = $now;

        $db->transBegin();
        try {
            // Serialize metadata/slug changes against page deletion and other editors.
            $lockedCurrent = $db->query(
                'SELECT id, slug, rezim, template FROM halaman WHERE id = ? AND deleted_at IS NULL FOR UPDATE',
                [$id]
            )->getRowArray();
            if (! $lockedCurrent) {
                throw new RuntimeException('Halaman tidak ditemukan atau telah dihapus.');
            }
            if ($lockedCurrent['rezim'] === 'landing') {
                $data['slug'] = $lockedCurrent['slug'];
                $data['template'] = $lockedCurrent['template'];
            } elseif (trim((string) ($this->request->getPost('template') ?? '')) === '') {
                $data['template'] = $lockedCurrent['template'];
            }
            if ($this->slugExists($data['slug'], $id)) {
                throw new RuntimeException('Slug sudah digunakan, termasuk oleh Halaman yang terhapus.');
            }

            if ($lockedCurrent['slug'] !== $data['slug']) {
                $oldPath = '/' . $lockedCurrent['slug'];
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
            (new AuditLogger($db))->record('ubah', 'halaman', $id, 'Memperbarui Halaman');
            if ($db->transStatus() === false) {
                throw new RuntimeException('Transaksi perubahan Halaman gagal.');
            }
            $db->transCommit();
        } catch (\Throwable $exception) {
            $db->transRollback();
            log_message('error', 'Perubahan Halaman gagal: {message}', ['message' => $exception->getMessage()]);
            return redirect()->back()->withInput()->with('error', 'Perubahan Halaman gagal disimpan.'); 
        }
        return redirect()->to(site_url('manager/halaman'))->with('message', 'Halaman berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $db = db_connect();
        $row = $db->table('halaman')->where('id', $id)->where('deleted_at', null)->get()->getRowArray();
        if (! $row) return $this->response->setStatusCode(404)->setBody('404 Not Found');
        if ($row['rezim'] === 'landing') return $this->response->setStatusCode(403)->setBody('Halaman Beranda tidak dapat dihapus.');

        $now = date('Y-m-d H:i:s');
        $db->transBegin();
        try {
            $lockedPage = $db->query(
                'SELECT id FROM halaman WHERE id = ? AND deleted_at IS NULL FOR UPDATE',
                [$id]
            )->getRowArray();
            if (! $lockedPage) {
                $db->transRollback();
                return $this->response->setStatusCode(404)->setBody('404 Not Found');
            }

            $menuReferences = $db->table('menu')->where('halaman_id', $id)->countAllResults();
            $submenuReferences = $db->table('sub_menu')->where('halaman_id', $id)->countAllResults();
            if ($menuReferences > 0 || $submenuReferences > 0) {
                $db->transRollback();
                return redirect()->back()->with('error', 'Halaman masih menjadi tujuan navigasi ('.$menuReferences.' Menu, '.$submenuReferences.' Sub-menu). Ubah atau lepaskan referensi navigasi sebelum menghapus Halaman.');
            }

            $db->table('halaman')->where('id', $id)->update(['status' => 'draft', 'deleted_at' => $now, 'updated_at' => $now]);
            (new AuditLogger($db))->record('hapus', 'halaman', $id, 'Menghapus Halaman (soft delete)');
            if ($db->transStatus() === false) {
                throw new \RuntimeException('Transaksi penghapusan Halaman gagal.');
            }
            $db->transCommit();
        } catch (\Throwable $exception) {
            $db->transRollback();
            log_message('error', 'Penghapusan Halaman gagal: {message}', ['message' => $exception->getMessage()]);
            return redirect()->back()->with('error', 'Halaman gagal dihapus.');
        }
        return redirect()->to(site_url('manager/halaman'))->with('message', 'Halaman dipindahkan ke daftar terhapus.');
    }

    public function restore(int $id)
    {
        $db = db_connect();
        $row = $db->table('halaman')->where('id', $id)->where('deleted_at IS NOT NULL', null, false)->get()->getRowArray();
        if (! $row || $row['rezim'] === 'landing') return $this->response->setStatusCode(404)->setBody('404 Not Found');

        $db->transBegin();
        try {
            // Serialize restore against another restore and page deletion.
            $lockedPage = $db->query(
                'SELECT id FROM halaman WHERE id = ? AND deleted_at IS NOT NULL FOR UPDATE',
                [$id]
            )->getRowArray();
            if (! $lockedPage) {
                throw new RuntimeException('Halaman tidak lagi tersedia pada daftar terhapus.');
            }

            $db->table('halaman')->where('id', $id)->where('deleted_at IS NOT NULL', null, false)->update([
                'deleted_at' => null,
                'status' => 'draft',
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
            (new AuditLogger($db))->record('pulihkan', 'halaman', $id, 'Memulihkan Halaman');
            if ($db->transStatus() === false) {
                throw new \RuntimeException('Transaksi pemulihan Halaman gagal.');
            }
            $db->transCommit();
        } catch (\Throwable $exception) {
            $db->transRollback();
            log_message('error', 'Pemulihan Halaman gagal: {message}', ['message' => $exception->getMessage()]);
            return redirect()->back()->withInput()->with('error', 'Halaman gagal dipulihkan.');
        }
        return redirect()->to(site_url('manager/halaman?terhapus=1'))->with('message', 'Halaman berhasil dipulihkan.');
    }

    public function publish(int $id)
    {
        return $this->changePublicationStatus($id, 'publish');
    }

    public function unpublish(int $id)
    {
        return $this->changePublicationStatus($id, 'draft');
    }

    private function changePublicationStatus(int $id, string $status)
    {
        $db = db_connect();
        $page = $db->table('halaman')->where('id', $id)->where('deleted_at', null)->get()->getRowArray();
        if (! $page) return $this->response->setStatusCode(404)->setBody('404 Not Found');
        if (! in_array($status, ['draft', 'publish'], true)) return $this->response->setStatusCode(400);
        $now = date('Y-m-d H:i:s');
        $db->transBegin();
        try {
            // Serialize publication against page deletion and concurrent status changes.
            $lockedPage = $db->query(
                'SELECT id, status, is_mockup FROM halaman WHERE id = ? AND deleted_at IS NULL FOR UPDATE',
                [$id]
            )->getRowArray();
            if (! $lockedPage) {
                throw new RuntimeException('Halaman tidak ditemukan atau telah dihapus.');
            }
            if ($lockedPage['status'] === $status
                && ! ($status === 'publish' && (int) ($lockedPage['is_mockup'] ?? 0) === 1)) {
                $db->transCommit();
                return redirect()->to(site_url('manager/halaman/' . $id . '/editor'))
                    ->with('message', $status === 'publish' ? 'Halaman sudah berstatus terbit.' : 'Halaman sudah berstatus draft.');
            }

            $db->table('halaman')->where('id', $id)->where('deleted_at', null)->update([
                'status' => $status,
                'is_mockup' => $status === 'publish' ? 0 : (int) ($lockedPage['is_mockup'] ?? 0),
                'diubah_oleh' => (int) auth()->user()->id,
                'updated_at' => $now,
            ]);
            (new AuditLogger($db))->record(
                $status === 'publish' ? 'terbitkan' : 'tarik_publikasi',
                'halaman',
                $id,
                $status === 'publish' ? 'Menerbitkan Halaman' : 'Menarik Halaman dari publikasi'
            );
            if ($db->transStatus() === false) throw new RuntimeException('Perubahan status publikasi gagal.');
            $db->transCommit();
        } catch (\Throwable $exception) {
            $db->transRollback();
            log_message('error', 'Perubahan publikasi Halaman gagal: {message}', ['message' => $exception->getMessage()]);
            return redirect()->to(site_url('manager/halaman/' . $id . '/editor'))->with('error', 'Status publikasi gagal diperbarui.');
        }

        return redirect()->to(site_url('manager/halaman/' . $id . '/editor'))
            ->with('message', $status === 'publish' ? 'Halaman berhasil diterbitkan.' : 'Halaman ditarik dari publikasi dan menjadi draft.');
    }

    private function validatedPage(?array $current = null)
    {
        $rules = [
            'judul' => 'required|max_length[200]',
            'slug' => 'required|max_length[200]',
            'ringkasan' => 'permit_empty|max_length[65535]',
            'status' => 'required|in_list[draft,publish]',
            'template' => 'permit_empty|in_list[default,article,wide]',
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
        $slug = strtolower(trim((string) ($post['slug'] ?? '')));
        if (! preg_match('~^[a-z0-9_-]+(?:/[a-z0-9_-]+)*$~D', $slug)) {
            return redirect()->back()->withInput()->with('error', 'Slug hanya boleh berisi huruf kecil, angka, tanda hubung, garis bawah, dan pemisah / antarsegmen.');
        }
        if (count(explode('/', $slug)) > 4) {
            return redirect()->back()->withInput()->with('error', 'Slug Halaman maksimal terdiri dari 4 segmen URL.');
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
            'slug' => $slug,
            'template' => ($current['rezim'] ?? 'dinamis') === 'landing'
                ? (string) ($current['template'] ?? 'default')
                : (trim((string) ($post['template'] ?? '')) ?: (string) ($current['template'] ?? 'default')),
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
