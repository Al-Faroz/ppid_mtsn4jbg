<?php
namespace App\Controllers\Manager;

use App\Controllers\BaseController;
use App\Libraries\AuditLogger;
use CodeIgniter\HTTP\ResponseInterface;

class ItemKontenController extends BaseController
{
    private const DOCUMENT_MIME_TYPES = [
        'application/pdf',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
    ];
    public function index(?int $objekId = null)
    {
        $db = db_connect();
        if ($objekId === null) {
            $objects = $db->table('objek o')->select('o.id,o.nama,o.aktif,o.is_mockup,jo.kode AS jenis_kode')
                ->join('jenis_objek jo','jo.id=o.jenis_objek_id')->whereIn('jo.kode',['datatable','kalender'])
                ->where('jo.aktif',1)->where('o.aktif',1)->where('o.deleted_at',null)->orderBy('o.nama')->get()->getResultArray();
            foreach ($objects as &$object) $object['jumlah_item'] = $db->table('item_konten')->where('objek_id',$object['id'])->where('deleted_at',null)->countAllResults();
            unset($object);
            return view('manager/item_konten/objects',['objects'=>$objects]);
        }
        $object = $this->findDatatable($objekId);
        if (!$object) return $this->response->setStatusCode(404)->setBody('404 Not Found');
        $query = mb_substr(trim((string)$this->request->getGet('q')),0,100);
        $deleted = $this->request->getGet('terhapus') === '1';
        $page = max(1,(int)$this->request->getGet('page'));
        $config = json_decode((string)($object['konfigurasi'] ?? '{}'),true) ?: [];
        $perPage = max(1,min(100,(int)($config['jumlah_baris'] ?? 10)));
        $builder = $db->table('item_konten i')->select('i.*,f.judul AS file_judul,f.status_link AS file_status,f.deleted_at AS file_deleted_at,f.mime_type AS file_mime_type')->join('file f','f.id=i.file_id','left')->where('i.objek_id',$objekId);
        if ($deleted) $builder->where('i.deleted_at IS NOT NULL',null,false); else $builder->where('i.deleted_at',null);
        if ($query !== '') $builder->groupStart()->like('i.judul',$query)->orLike('i.ringkasan',$query)->orLike('i.isi',$query)->groupEnd();
        $total = (clone $builder)->countAllResults();
        $rows = $builder->orderBy('i.urutan','ASC')->orderBy('i.id','DESC')->limit($perPage,($page-1)*$perPage)->get()->getResultArray();
        return view('manager/item_konten/index',['object'=>$object,'rows'=>$rows,'query'=>$query,'showDeleted'=>$deleted,'page'=>$page,'perPage'=>$perPage,'total'=>$total,'totalPages'=>max(1,(int)ceil($total/$perPage))]);
    }

    public function create(int $objekId)
    {
        $object=$this->findDatatable($objekId);
        if (!$object) return $this->response->setStatusCode(404)->setBody('404 Not Found');
        $nextOrder = (int) db_connect()->table('item_konten')
            ->selectMax('urutan')->where('objek_id', $objekId)->where('deleted_at', null)
            ->get()->getRow('urutan') + 1;
        return view('manager/item_konten/form',['object'=>$object,'row'=>['urutan'=>$nextOrder],'files'=>$this->documentFiles()]);
    }

    public function store(int $objekId)
    {
        $db = db_connect();
        $db->transBegin();
        try {
            $object = $this->lockManageableObject($db, $objekId);
            if (! $object) {
                $db->transRollback();
                return $this->response->setStatusCode(404)->setBody('404 Not Found');
            }

            $data = $this->validatedItem($object);
            if ($data instanceof ResponseInterface) {
                $db->transRollback();
                return $data;
            }
            if (! $this->lockDocumentFile($db, $data['file_id'] ?? null)) {
                throw new \RuntimeException('Lampiran tidak lagi aktif atau tidak memenuhi syarat dokumen.');
            }

            // Assign the next sequence while the parent object is locked.
            // The form shows this value, but the server remains authoritative on create.
            $lastOrder = (int) $db->table('item_konten')->selectMax('urutan')
                ->where('objek_id', $objekId)->where('deleted_at', null)
                ->get()->getRow('urutan');
            $data['urutan'] = $lastOrder + 1;

            $now = date('Y-m-d H:i:s');
            $userId = (int) auth()->user()->id;
            $data += [
                'objek_id' => $objekId,
                'dibuat_oleh' => $userId,
                'diubah_oleh' => $userId,
                'created_at' => $now,
                'updated_at' => $now,
            ];
            $db->table('item_konten')->insert($data);
            $id = (int) $db->insertID();
            if ($id < 1) throw new \RuntimeException('Item tidak berhasil dibuat.');
            (new AuditLogger($db))->record('buat', 'item_konten', $id, 'Membuat item Datatable');
            if ($db->transStatus() === false) throw new \RuntimeException('Transaksi item gagal.');
            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Gagal membuat item Datatable: {message}', ['message' => $e->getMessage()]);
            $message = ENVIRONMENT === 'development'
                ? 'Item gagal disimpan: ' . $e->getMessage()
                : 'Item gagal disimpan. Tidak ada perubahan yang disimpan.';
            return redirect()->back()->withInput()->with('error', $message);
        }
        return redirect()->to(site_url('manager/item-konten/' . $objekId))->with('message', 'Item berhasil ditambahkan.');
    }


    public function edit(int $objekId,int $id)
    {
        $object=$this->findDatatable($objekId);
        $row=db_connect()->table('item_konten')->where('id',$id)->where('objek_id',$objekId)->where('deleted_at',null)->get()->getRowArray();
        if (!$object || !$row) return $this->response->setStatusCode(404)->setBody('404 Not Found');
        return view('manager/item_konten/form',['object'=>$object,'row'=>$row,'files'=>$this->documentFiles()]);
    }

    public function update(int $objekId, int $id)
    {
        $db = db_connect();
        $db->transBegin();
        try {
            $object = $this->lockManageableObject($db, $objekId);
            if (! $object) {
                $db->transRollback();
                return $this->response->setStatusCode(404)->setBody('404 Not Found');
            }

            $current = $db->query(
                'SELECT id FROM item_konten WHERE id = ? AND objek_id = ? AND deleted_at IS NULL FOR UPDATE',
                [$id, $objekId]
            )->getRowArray();
            if (! $current) {
                $db->transRollback();
                return $this->response->setStatusCode(404)->setBody('404 Not Found');
            }

            $data = $this->validatedItem($object, $id);
            if ($data instanceof ResponseInterface) {
                $db->transRollback();
                return $data;
            }
            if (! $this->lockDocumentFile($db, $data['file_id'] ?? null)) {
                throw new \RuntimeException('Lampiran tidak lagi aktif atau tidak memenuhi syarat dokumen.');
            }

            $data['diubah_oleh'] = (int) auth()->user()->id;
            $data['updated_at'] = date('Y-m-d H:i:s');
            $db->table('item_konten')->where('id', $id)->where('objek_id', $objekId)->update($data);
            (new AuditLogger($db))->record('ubah', 'item_konten', $id, 'Memperbarui item Datatable');
            if ($db->transStatus() === false) throw new \RuntimeException('Transaksi perubahan item gagal.');
            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Gagal memperbarui item Datatable: {message}', ['message' => $e->getMessage()]);
            return redirect()->back()->withInput()->with('error', 'Perubahan item gagal disimpan.');
        }
        return redirect()->to(site_url('manager/item-konten/' . $objekId))->with('message', 'Item berhasil diperbarui.');
    }


    public function delete(int $objekId, int $id)
    {
        $db = db_connect();
        $db->transBegin();
        try {
            if (! $this->lockManageableObject($db, $objekId)) {
                $db->transRollback();
                return $this->response->setStatusCode(404)->setBody('404 Not Found');
            }
            $row = $db->query(
                'SELECT id FROM item_konten WHERE id = ? AND objek_id = ? AND deleted_at IS NULL FOR UPDATE',
                [$id, $objekId]
            )->getRowArray();
            if (! $row) {
                $db->transRollback();
                return $this->response->setStatusCode(404)->setBody('404 Not Found');
            }

            $now = date('Y-m-d H:i:s');
            $db->table('item_konten')->where('id', $id)->where('objek_id', $objekId)
                ->update(['deleted_at' => $now, 'updated_at' => $now]);
            (new AuditLogger($db))->record('hapus', 'item_konten', $id, 'Menghapus item Datatable (soft delete)');
            if ($db->transStatus() === false) throw new \RuntimeException('Transaksi penghapusan item gagal.');
            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Gagal menghapus item Datatable: {message}', ['message' => $e->getMessage()]);
            return redirect()->to(site_url('manager/item-konten/' . $objekId))->with('error', 'Item gagal dihapus.');
        }
        return redirect()->to(site_url('manager/item-konten/' . $objekId))->with('message', 'Item dipindahkan ke daftar terhapus.');
    }


    public function restore(int $objekId, int $id)
    {
        $db = db_connect();
        $db->transBegin();
        try {
            if (! $this->lockManageableObject($db, $objekId)) {
                $db->transRollback();
                return $this->response->setStatusCode(404)->setBody('404 Not Found');
            }
            $row = $db->query(
                'SELECT id, file_id FROM item_konten WHERE id = ? AND objek_id = ? AND deleted_at IS NOT NULL FOR UPDATE',
                [$id, $objekId]
            )->getRowArray();
            if (! $row) {
                $db->transRollback();
                return $this->response->setStatusCode(404)->setBody('404 Not Found');
            }
            if (! $this->lockDocumentFile($db, $row['file_id'] !== null ? (int) $row['file_id'] : null)) {
                throw new \RuntimeException('Lampiran item tidak lagi aktif atau tidak memenuhi syarat dokumen; item tidak dapat dipulihkan.');
            }

            $db->table('item_konten')->where('id', $id)->where('objek_id', $objekId)->update([
                'deleted_at' => null,
                'updated_at' => date('Y-m-d H:i:s'),
                'diubah_oleh' => (int) auth()->user()->id,
            ]);
            (new AuditLogger($db))->record('pulihkan', 'item_konten', $id, 'Memulihkan item Datatable');
            if ($db->transStatus() === false) throw new \RuntimeException('Transaksi pemulihan item gagal.');
            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Gagal memulihkan item Datatable: {message}', ['message' => $e->getMessage()]);
            return redirect()->to(site_url('manager/item-konten/' . $objekId . '?terhapus=1'))->with('error', 'Item gagal dipulihkan.');
        }
        return redirect()->to(site_url('manager/item-konten/' . $objekId . '?terhapus=1'))->with('message', 'Item berhasil dipulihkan.');
    }


    /**
     * Lock the object type and its instance in the same order as ObjectController.
     * This serializes Item creation against object deletion and type deactivation.
     */
    private function lockManageableObject($db, int $objectId): ?array
    {
        $candidate = $db->table('objek')->select('jenis_objek_id')
            ->where('id', $objectId)->where('deleted_at', null)->get()->getRowArray();
        if (! $candidate) return null;

        $type = $db->query(
            'SELECT id, kode, aktif FROM jenis_objek WHERE id = ? FOR UPDATE',
            [(int) $candidate['jenis_objek_id']]
        )->getRowArray();
        if (! $type || (int) $type['aktif'] !== 1
            || ! in_array($type['kode'], ['datatable', 'kalender'], true)) return null;

        $object = $db->query(
            'SELECT o.*, jo.kode AS jenis_kode, jo.aktif AS jenis_aktif
             FROM objek o
             INNER JOIN jenis_objek jo ON jo.id = o.jenis_objek_id
             WHERE o.id = ? AND o.deleted_at IS NULL
             FOR UPDATE',
            [$objectId]
        )->getRowArray();

        if (! $object || (int) $object['aktif'] !== 1 || (int) $object['jenis_aktif'] !== 1
            || (int) $object['jenis_objek_id'] !== (int) $candidate['jenis_objek_id']
            || ! in_array($object['jenis_kode'], ['datatable', 'kalender'], true)) return null;

        return $object;
    }

    /** Lock an attached document until the item mutation commits. */
    private function lockDocumentFile($db, ?int $fileId): bool
    {
        if ($fileId === null) return true;
        $placeholders = implode(',', array_fill(0, count(self::DOCUMENT_MIME_TYPES), '?'));
        $bindings = array_merge([$fileId], self::DOCUMENT_MIME_TYPES);
        $row = $db->query(
            "SELECT id FROM file
             WHERE id = ? AND deleted_at IS NULL AND status_link = 'ok'
               AND mime_type IN ($placeholders)
             FOR UPDATE",
            $bindings
        )->getRowArray();

        return $row !== null;
    }

    private function findDatatable(int $id): ?array
    {
        return db_connect()->table('objek o')->select('o.*,jo.kode AS jenis_kode')->join('jenis_objek jo','jo.id=o.jenis_objek_id')
            ->where('o.id',$id)->whereIn('jo.kode',['datatable','kalender'])->where('jo.aktif',1)->where('o.aktif',1)->where('o.deleted_at',null)->get()->getRowArray() ?: null;
    }

    private function validatedItem(array $object, ?int $ignoreId = null)
    {
        $post = $this->request->getPost();
        $objectType = (string) ($object['jenis_kode'] ?? 'datatable');

        // Kalender keeps its dedicated agenda contract. Datatable fields, by contrast,
        // are strictly driven by the columns saved in the Object configuration.
        if ($objectType === 'kalender') {
            $rules = [
                'judul' => 'required|max_length[255]',
                'slug' => 'permit_empty|max_length[255]',
                'ringkasan' => 'permit_empty|max_length[2000]',
                'isi' => 'permit_empty|max_length[60000]',
                'tautan' => 'permit_empty|max_length[2048]',
                'lokasi' => 'permit_empty|max_length[255]',
                'tanggal' => 'required|valid_date[Y-m-d]',
                'tanggal_selesai' => 'permit_empty|valid_date[Y-m-d]',
                'waktu_mulai' => 'permit_empty|regex_match[/^(?:[01][0-9]|2[0-3]):[0-5][0-9]$/]',
                'waktu_selesai' => 'permit_empty|regex_match[/^(?:[01][0-9]|2[0-3]):[0-5][0-9]$/]',
                'status' => 'required|in_list[draft,publish]',
                'urutan' => 'permit_empty|integer',
            ];
            if (! $this->validate($rules)) return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
            $title = trim((string) $post['judul']);
            $start = trim((string) ($post['tanggal'] ?? ''));
            $end = trim((string) ($post['tanggal_selesai'] ?? ''));
            $timeStart = trim((string) ($post['waktu_mulai'] ?? ''));
            $timeEnd = trim((string) ($post['waktu_selesai'] ?? ''));
            if ($end !== '' && $end < $start) return redirect()->back()->withInput()->with('error', 'Tanggal selesai tidak boleh lebih awal dari tanggal mulai.');
            if (($end === '' || $start === $end) && $timeStart !== '' && $timeEnd !== '' && $timeEnd < $timeStart) return redirect()->back()->withInput()->with('error', 'Waktu selesai tidak boleh lebih awal dari waktu mulai pada tanggal yang sama.');
            $rawSlug = trim((string) ($post['slug'] ?? ''));
            $slug = $this->slugify($rawSlug !== '' ? $rawSlug : $title);
            if ($slug === '') return redirect()->back()->withInput()->with('error', 'Slug tidak dapat dibentuk dari judul; isi slug secara manual.');
            $duplicate = db_connect()->table('item_konten')->where('slug', $slug);
            if ($ignoreId !== null) $duplicate->where('id !=', $ignoreId);
            if ($duplicate->countAllResults() > 0) return redirect()->back()->withInput()->with('error', 'Slug item sudah digunakan.');
            return [
                'judul' => $title, 'slug' => $slug,
                'ringkasan' => trim((string) ($post['ringkasan'] ?? '')) ?: null,
                'isi' => trim((string) ($post['isi'] ?? '')) ?: null,
                'tautan' => trim((string) ($post['tautan'] ?? '')) ?: null,
                'tanggal' => $start ?: null, 'waktu_mulai' => $timeStart ?: null,
                'tanggal_selesai' => $end ?: null, 'waktu_selesai' => $timeEnd ?: null,
                'lokasi' => trim((string) ($post['lokasi'] ?? '')) ?: null,
                'file_id' => null, 'urutan' => (int) ($post['urutan'] ?? 0),
                'status' => (string) $post['status'],
            ];
        }

        $config = json_decode((string) ($object['konfigurasi'] ?? '{}'), true) ?: [];
        $columns = is_array($config['kolom'] ?? null) && $config['kolom'] !== []
            ? $config['kolom'] : [['field' => 'judul', 'label' => 'Judul']];
        $allowed = ['judul', 'ringkasan', 'tautan', 'isi', 'tanggal', 'tanggal_selesai', 'lokasi', 'file_id'];
        $fields = [];
        foreach ($columns as $column) {
            $field = is_array($column) ? (string) ($column['field'] ?? '') : '';
            if (in_array($field, $allowed, true) && ! in_array($field, $fields, true)) $fields[] = $field;
        }
        if ($fields === []) return redirect()->back()->withInput()->with('error', 'Datatable belum memiliki kolom input yang valid. Atur kolom pada konfigurasi Objek.');

        $withDocument = ($config['profil_dokumen'] ?? 'tanpa_dokumen') === 'dengan_dokumen';
        // These are system-level fields: validate them even when they are not
        // displayed as configurable Datatable columns.
        $rules = [
            'slug' => 'permit_empty|max_length[255]',
            'status' => 'required|in_list[draft,publish]',
            'urutan' => 'permit_empty|integer',
            'tanggal' => 'permit_empty|valid_date[Y-m-d]',
            'tanggal_selesai' => 'permit_empty|valid_date[Y-m-d]',
            'file_id' => 'permit_empty|integer',
        ];
        foreach ($fields as $field) {
            $rules[$field] = match ($field) {
                'judul' => 'required|max_length[255]',
                'ringkasan' => 'permit_empty|max_length[2000]',
                'tautan' => 'permit_empty|max_length[2048]',
                'isi' => 'permit_empty|max_length[60000]',
                'tanggal', 'tanggal_selesai' => 'permit_empty|valid_date[Y-m-d]',
                'lokasi' => 'permit_empty|max_length[255]',
                'file_id' => 'permit_empty|integer',
                default => 'permit_empty',
            };
        }
        if (! $this->validate($rules)) return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));

        $current = $ignoreId !== null
            ? db_connect()->table('item_konten')->where('id', $ignoreId)->where('objek_id', (int) $object['id'])->get()->getRowArray()
            : [];
        $data = [];
        foreach ($allowed as $field) $data[$field] = $current[$field] ?? null;
        foreach ($fields as $field) {
            $value = trim((string) ($post[$field] ?? ''));
            $data[$field] = $value === '' ? null : ($field === 'file_id' ? (int) $value : $value);
        }
        // Attachment is governed by the document profile, not by whether its
        // selector is configured as a visible data column.
        if ($withDocument) {
            $rawFileId = trim((string) ($post['file_id'] ?? ''));
            $data['file_id'] = $rawFileId === '' ? null : (int) $rawFileId;
        }

        // The database still requires a title for identity/search. If the operator
        // did not expose "judul" as a visible column, derive it from the first filled
        // configured text column without adding an unconfigured input to the form.
        $title = trim((string) ($data['judul'] ?? ''));
        if ($title === '') {
            foreach ($fields as $field) {
                if (in_array($field, ['ringkasan', 'tautan', 'isi', 'lokasi'], true) && trim((string) ($data[$field] ?? '')) !== '') {
                    $title = mb_substr(trim((string) $data[$field]), 0, 255);
                    break;
                }
            }
        }
        if ($title === '') return redirect()->back()->withInput()->with('error', 'Isi minimal satu kolom teks. Tambahkan kolom Judul atau isi kolom teks pertama.');
        $data['judul'] = $title;

        $link = trim((string) ($data['tautan'] ?? ''));
        if ($link !== '') {
            $parts = parse_url($link);
            $isInternal = str_starts_with($link, '/') && ! str_starts_with($link, '//') && ! preg_match('/[\\x00-\\x20\\\\\\\\]/', $link);
            $isHttps = filter_var($link, FILTER_VALIDATE_URL) !== false && is_array($parts)
                && strtolower((string) ($parts['scheme'] ?? '')) === 'https' && ! isset($parts['user']) && ! isset($parts['pass']);
            if (! $isInternal && ! $isHttps) return redirect()->back()->withInput()->with('error', 'Tautan harus berupa path internal atau URL HTTPS yang valid.');
        }

        // Reject contradictory date ranges even if a client submits values for
        // date fields that are not currently exposed in the configured columns.
        $submittedStart = trim((string) ($post['tanggal'] ?? ''));
        $submittedEnd = trim((string) ($post['tanggal_selesai'] ?? ''));
        if ($submittedStart !== '' && $submittedEnd !== '' && $submittedEnd < $submittedStart) {
            return redirect()->back()->withInput()->with('error', 'Tanggal selesai tidak boleh lebih awal dari tanggal mulai.');
        }
        $start = (string) ($data['tanggal'] ?? '');
        $end = (string) ($data['tanggal_selesai'] ?? '');

        $rawSlug = trim((string) ($post['slug'] ?? ''));
        $slug = $this->slugify($rawSlug !== '' ? $rawSlug : $title);
        if ($slug === '') return redirect()->back()->withInput()->with('error', 'Slug tidak dapat dibentuk dari judul; isi slug secara manual.');
        $duplicate = db_connect()->table('item_konten')->where('slug', $slug);
        if ($ignoreId !== null) $duplicate->where('id !=', $ignoreId);
        if ($duplicate->countAllResults() > 0) return redirect()->back()->withInput()->with('error', 'Slug item sudah digunakan.');

        $submittedFileId = trim((string) ($post['file_id'] ?? ''));
        $fileId = $data['file_id'] !== null ? (int) $data['file_id'] : null;
        if (! $withDocument && $submittedFileId !== '') {
            return redirect()->back()->withInput()->with('error', 'Datatable tanpa dokumen tidak menerima lampiran.');
        }
        if (! $withDocument && $fileId !== null) return redirect()->back()->withInput()->with('error', 'Datatable tanpa dokumen tidak menerima lampiran.');
        if ($withDocument && $post['status'] === 'publish' && $fileId === null) return redirect()->back()->withInput()->with('error', 'Lampiran wajib dipilih sebelum item diterbitkan pada tabel profil dokumen.');
        if ($fileId !== null && ! $this->documentFileExists($fileId)) return redirect()->back()->withInput()->with('error', 'Lampiran tidak ditemukan atau sudah dihapus.');

        return $data + ['slug' => $slug, 'urutan' => (int) ($post['urutan'] ?? 0), 'status' => (string) $post['status']];
    }

    private function documentFiles(): array
    {
        return db_connect()->table('file')->select('id,judul,mime_type,jenis')->where('deleted_at',null)->where('status_link','ok')->whereIn('mime_type', self::DOCUMENT_MIME_TYPES)->orderBy('judul')->get()->getResultArray();
    }

    private function documentFileExists(int $id): bool
    {
        return db_connect()->table('file')->where('id',$id)->where('deleted_at',null)->where('status_link','ok')->whereIn('mime_type', self::DOCUMENT_MIME_TYPES)->countAllResults()===1;
    }

    private function slugify(string $value): string
    {
        $value=mb_strtolower(trim($value)); $ascii=iconv('UTF-8','ASCII//TRANSLIT//IGNORE',$value);
        $value=$ascii!==false?$ascii:$value; $value=preg_replace('/[^a-z0-9]+/','-',$value) ?? '';
        return trim($value,'-');
    }
}
