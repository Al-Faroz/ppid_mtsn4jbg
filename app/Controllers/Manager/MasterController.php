<?php

namespace App\Controllers\Manager;

use App\Controllers\BaseController;
use App\Libraries\AuditLogger;
use App\Libraries\TrustedSourceRegistry;
use CodeIgniter\Shield\Models\UserModel;

class MasterController extends BaseController
{
    private const SETTINGS = [
        'umum' => ['nama_situs','nama_madrasah','alamat','email','telepon','logo_path','favicon_path','footer_teks','footer_kredit'],
        'sosial' => ['instagram','youtube','x','facebook','whatsapp'],
        'link' => ['link_sapa','link_permohonan','link_keberatan','link_pengaduan','link_kotak_lapor','link_buku_tamu','tampil_disclaimer_keluar'],
        'wp' => ['wp_base_url','wp_ttl','wp_timeout','wp_jumlah_beranda','wp_atribusi_teks','wp_atribusi_url'],
        'sapa' => ['sapa_url_sumber','sapa_timeout','sapa_ttl','sapa_jadwal_aktif'],
        'seo' => ['seo_judul_default','seo_deskripsi_default','seo_og_default','seo_robots_default'],
        'landing' => ['landing_hero_background','landing_hero_slides','landing_hero_autoplay'],
        'integrasi' => ['drive_album_sources','embed_internal_sources'],
    ];

    public function index(string $resource = 'tahun')
    {
        $allowed = ['tahun','menu','submenu','users','activity'];
        if (! in_array($resource, $allowed, true)) return $this->response->setStatusCode(404)->setBody('404 Not Found');
        if (in_array($resource, ['menu','submenu','users','activity'], true) && ! $this->isSuperAdmin()) return $this->forbidden();

        $db = db_connect();
        $rows = match ($resource) {
            'tahun' => $db->table('tahun')->orderBy('tahun','DESC')->get()->getResultArray(),
            'menu' => $db->table('menu')->orderBy('urutan')->get()->getResultArray(),
            'submenu' => $db->table('sub_menu')->orderBy('menu_id')->orderBy('urutan')->get()->getResultArray(),
            'users' => (new UserModel())->withDeleted()->findAll(),
            default => $db->table('log_audit')->orderBy('created_at','DESC')->limit(200)->get()->getResultArray(),
        };
        return view('manager/master/index', ['resource'=>$resource,'rows'=>$rows]);
    }

    public function create(string $resource)
    {
        if (! $this->canManage($resource)) return $this->forbidden();
        return view('manager/master/form', ['resource'=>$resource,'row'=>[],'menus'=>db_connect()->table('menu')->where('deleted_at',null)->get()->getResultArray(),'pages'=>db_connect()->table('halaman')->where('deleted_at',null)->get()->getResultArray()]);
    }

    public function store(string $resource)
    {
        if (! $this->canManage($resource)) return $this->forbidden();
        if ($resource === 'users') return $this->saveUser();
        $db = db_connect(); $now = date('Y-m-d H:i:s'); $data = $this->validatedData($resource);
        if ($data instanceof \CodeIgniter\HTTP\ResponseInterface) return $data;
        $data['created_at'] = $now; $data['updated_at'] = $now;
        $table = $this->table($resource);
        if (! $table) return $this->response->setStatusCode(404);
        $db->transBegin();
        try {
            $this->lockNavigationReferences($db, $resource, $data);
            $db->table($table)->insert($data);
            $id = (int) $db->insertID();
            (new AuditLogger($db))->record('buat',$resource,$id,'Membuat data '.$resource);
            if ($db->transStatus() === false) throw new \RuntimeException('Transaksi pembuatan data gagal.');
            $db->transCommit();
        } catch (\Throwable $exception) {
            $db->transRollback();
            log_message('error', 'Master create gagal: {message}', ['message' => $exception->getMessage()]);
            return redirect()->back()->withInput()->with('error','Data gagal ditambahkan.');
        }
        return redirect()->to(site_url('manager/master/'.$resource))->with('message','Data berhasil ditambahkan.');
    }

    public function edit(string $resource, int $id)
    {
        if (! $this->canManage($resource)) return $this->forbidden();
        if ($resource === 'users') { $row=(new UserModel())->find($id); if (!$row) return $this->response->setStatusCode(404); return view('manager/master/form', ['resource'=>$resource,'row'=>$row,'menus'=>[],'pages'=>[]]); }
        $table = $this->table($resource); if (! $table) return $this->response->setStatusCode(404);
        $row = db_connect()->table($table)->where('id',$id)->get()->getRowArray();
        if (! $row) return $this->response->setStatusCode(404);
        return view('manager/master/form', ['resource'=>$resource,'row'=>$row,'menus'=>db_connect()->table('menu')->where('deleted_at',null)->get()->getResultArray(),'pages'=>db_connect()->table('halaman')->where('deleted_at',null)->get()->getResultArray()]);
    }

    public function update(string $resource, int $id)
    {
        if (! $this->canManage($resource)) return $this->forbidden();
        if ($resource === 'users') return $this->saveUser($id);
        $table = $this->table($resource); if (! $table) return $this->response->setStatusCode(404);
        $db = db_connect();
        if (! $db->table($table)->where('id',$id)->countAllResults()) return $this->response->setStatusCode(404);
        $data = $this->validatedData($resource); if ($data instanceof \CodeIgniter\HTTP\ResponseInterface) return $data;
        $data['updated_at'] = date('Y-m-d H:i:s');
        $db->transBegin();
        try {
            if ($resource === 'menu') {
                // Menu is the parent lock for every navigation mutation. Acquire
                // it before the target Page, matching Menu delete and restore.
                $lockedRecord = $db->query(
                    'SELECT id FROM menu WHERE id = ? AND deleted_at IS NULL FOR UPDATE',
                    [$id]
                )->getRowArray();
                if (! $lockedRecord) throw new \RuntimeException('Menu tidak ditemukan atau sudah dihapus.');
                $this->lockNavigationReferences($db, $resource, $data);
            } elseif ($resource === 'submenu') {
                // Canonical child order: parent Menu -> target Page -> Sub-menu.
                $this->lockNavigationReferences($db, $resource, $data);
                $lockedRecord = $db->query(
                    'SELECT id FROM sub_menu WHERE id = ? AND deleted_at IS NULL FOR UPDATE',
                    [$id]
                )->getRowArray();
                if (! $lockedRecord) throw new \RuntimeException('Sub-menu tidak ditemukan atau sudah dihapus.');
            }
            $db->table($table)->where('id',$id)->update($data);
            (new AuditLogger($db))->record('ubah',$resource,$id,'Memperbarui data '.$resource);
            if ($db->transStatus() === false) throw new \RuntimeException('Transaksi perubahan data gagal.');
            $db->transCommit();
        } catch (\Throwable $exception) {
            $db->transRollback();
            log_message('error', 'Master update gagal: {message}', ['message' => $exception->getMessage()]);
            return redirect()->back()->withInput()->with('error','Data gagal diperbarui.');
        }
        return redirect()->to(site_url('manager/master/'.$resource))->with('message','Data berhasil diperbarui.');
    }

    public function delete(string $resource, int $id)
    {
        if (! $this->canManage($resource)) return $this->forbidden();
        if ($resource==='users') {
            $model = new UserModel();
            $target = $model->find($id);
            if (! $target) return $this->response->setStatusCode(404);
            if ((int) $target->id === (int) auth()->user()->id) {
                return redirect()->back()->with('error','Akun yang sedang digunakan tidak boleh menghapus dirinya sendiri.');
            }
            $db = db_connect();
            $db->transBegin();
            try {
                $activeSuperAdmins = $this->lockActiveSuperAdminIds($db);
                if (in_array($id, $activeSuperAdmins, true) && count($activeSuperAdmins) <= 1) {
                    $db->transRollback();
                    return redirect()->back()->with('error','Super Admin terakhir tidak boleh dihapus.');
                }
                $model->delete($id);
                (new AuditLogger($db))->record('hapus','user',$id,'Menghapus akun pengguna (soft delete)');
                if ($db->transStatus() === false) throw new \RuntimeException('Transaksi penghapusan akun gagal.');
                $db->transCommit();
            } catch (\Throwable $exception) {
                $db->transRollback();
                log_message('error', 'Penghapusan akun gagal: {message}', ['message' => $exception->getMessage()]);
                return redirect()->back()->with('error','Akun pengguna gagal dihapus.');
            }
            return redirect()->back()->with('message','Akun pengguna dipindahkan ke daftar terhapus.');
        }
        $db=db_connect(); $table=$this->table($resource); if (!$table) return $this->response->setStatusCode(404);
        if (! $db->table($table)->where('id',$id)->countAllResults()) return $this->response->setStatusCode(404);
        if ($resource === 'tahun') {
            $column = 'tahun_id';
            if ($db->table('item_konten')->where($column,$id)->countAllResults()>0) {
                return redirect()->back()->with('error','Data masih digunakan oleh item konten dan tidak dapat dihapus.');
            }
        }
        $deletedAt = date('Y-m-d H:i:s');
        $db->transBegin();
        try {
            if ($resource === 'menu') {
                $lockedMenu = $db->query(
                    'SELECT id, halaman_id FROM menu WHERE id = ? AND deleted_at IS NULL FOR UPDATE',
                    [$id]
                )->getRowArray();
                if (! $lockedMenu) throw new \RuntimeException('Menu tidak ditemukan atau sudah dihapus.');

                // Canonical navigation lock order: Menu -> all target Pages -> Sub-menu rows.
                $pageIds = [];
                if ((int) ($lockedMenu['halaman_id'] ?? 0) > 0) {
                    $pageIds[] = (int) $lockedMenu['halaman_id'];
                }
                $children = $db->table('sub_menu')->select('id, halaman_id')
                    ->where('menu_id', $id)->where('deleted_at', null)
                    ->orderBy('halaman_id', 'ASC')->orderBy('id', 'ASC')
                    ->get()->getResultArray();
                foreach ($children as $child) {
                    $pageId = (int) ($child['halaman_id'] ?? 0);
                    if ($pageId > 0) $pageIds[] = $pageId;
                }
                $pageIds = array_values(array_unique($pageIds));
                sort($pageIds, SORT_NUMERIC);
                foreach ($pageIds as $pageId) {
                    $db->query('SELECT id FROM halaman WHERE id = ? FOR UPDATE', [$pageId])->getRowArray();
                }
                $lockedChildren = $db->query(
                    'SELECT id FROM sub_menu WHERE menu_id = ? AND deleted_at IS NULL ORDER BY id ASC FOR UPDATE',
                    [$id]
                )->getResultArray();

                // Mark only children deleted by this cascade. A submenu deleted
                // independently must never be restored with its parent.
                if ($lockedChildren !== []) {
                    $db->table('sub_menu')->where('menu_id', $id)->where('deleted_at', null)->update([
                        'deleted_at' => $deletedAt,
                        'deleted_with_menu' => 1,
                        'updated_at' => $deletedAt,
                    ]);
                }
            } elseif ($resource === 'submenu') {
                // Match update/restore lock order: parent Menu -> target Page -> Sub-menu.
                $candidate = $db->table('sub_menu')->select('menu_id, halaman_id')
                    ->where('id', $id)->where('deleted_at', null)->get()->getRowArray();
                if (! $candidate) throw new \RuntimeException('Sub-menu tidak ditemukan atau sudah dihapus.');

                $parent = $db->query(
                    'SELECT id FROM menu WHERE id = ? AND deleted_at IS NULL FOR UPDATE',
                    [(int) $candidate['menu_id']]
                )->getRowArray();
                if (! $parent) throw new \RuntimeException('Menu induk tidak ditemukan atau sudah dihapus.');

                $page = $db->query(
                    "SELECT id FROM halaman WHERE id = ? AND rezim = 'dinamis' AND deleted_at IS NULL FOR UPDATE",
                    [(int) $candidate['halaman_id']]
                )->getRowArray();
                if (! $page) throw new \RuntimeException('Halaman tujuan Sub-menu tidak ditemukan atau sudah dihapus.');

                $lockedSubmenu = $db->query(
                    'SELECT id FROM sub_menu WHERE id = ? AND menu_id = ? AND halaman_id = ? AND deleted_at IS NULL FOR UPDATE',
                    [$id, (int) $candidate['menu_id'], (int) $candidate['halaman_id']]
                )->getRowArray();
                if (! $lockedSubmenu) throw new \RuntimeException('Sub-menu berubah selama proses penghapusan.');
            }
            $db->table($table)->where('id',$id)->update(['deleted_at'=>$deletedAt,'updated_at'=>$deletedAt]);
            (new AuditLogger($db))->record('hapus',$resource,$id,'Menghapus (soft delete) '.$resource);
            if ($db->transStatus() === false) throw new \RuntimeException('Transaksi penghapusan data gagal.');
            $db->transCommit();
        } catch (\Throwable $exception) {
            $db->transRollback();
            log_message('error', 'Master delete gagal: {message}', ['message' => $exception->getMessage()]);
            return redirect()->back()->with('error','Data gagal dihapus.');
        }
        return redirect()->back()->with('message','Data dipindahkan ke daftar terhapus.');
    }

    public function restore(string $resource, int $id)
    {
        if (! $this->canManage($resource)) return $this->forbidden();
        if ($resource==='users') {
            $model = (new UserModel())->withDeleted();
            $user = $model->find($id);
            if (! $user || empty($user->deleted_at)) return $this->response->setStatusCode(404);
            $db = db_connect();
            $db->transBegin();
            try {
                $model->builder()->where('id',$id)->update(['deleted_at'=>null]);
                (new AuditLogger($db))->record('pulihkan','user',$id,'Memulihkan akun pengguna');
                if ($db->transStatus() === false) throw new \RuntimeException('Transaksi pemulihan akun gagal.');
                $db->transCommit();
            } catch (\Throwable $exception) {
                $db->transRollback();
                log_message('error', 'Pemulihan akun gagal: {message}', ['message' => $exception->getMessage()]);
                return redirect()->back()->with('error','Akun pengguna gagal dipulihkan.');
            }
            return redirect()->back()->with('message','Akun pengguna berhasil dipulihkan.');
        }
        $table = $this->table($resource);
        if (! $table) return $this->response->setStatusCode(404);

        $db = db_connect();
        $now = date('Y-m-d H:i:s');
        $db->transBegin();
        $restoredSubmenus = 0;
        $skippedSubmenus = 0;

        try {
            // Match menu deletion lock order: parent Menu before Sub-menu row.
            if ($resource === 'submenu') {
                $candidate = $db->table('sub_menu')->select('menu_id, halaman_id')
                    ->where('id', $id)->where('deleted_at IS NOT NULL', null, false)
                    ->get()->getRowArray();
                if (! $candidate) {
                    $db->transRollback();
                    return $this->response->setStatusCode(404);
                }
                $parent = $db->query(
                    'SELECT id FROM menu WHERE id = ? AND deleted_at IS NULL FOR UPDATE',
                    [(int) $candidate['menu_id']]
                )->getRowArray();
                if (! $parent) {
                    $db->transRollback();
                    return redirect()->back()->with('error', 'Pulihkan Menu induk sebelum memulihkan Sub-menu.');
                }
                $targetPage = $db->query(
                    "SELECT id FROM halaman WHERE id = ? AND rezim = 'dinamis' AND deleted_at IS NULL FOR UPDATE",
                    [(int) $candidate['halaman_id']]
                )->getRowArray();
                if (! $targetPage) {
                    $db->transRollback();
                    return redirect()->back()->with('error', 'Pulihkan Halaman tujuan sebelum memulihkan Sub-menu.');
                }
            }

            $row = $db->query(
                "SELECT * FROM {$table} WHERE id = ? AND deleted_at IS NOT NULL FOR UPDATE",
                [$id]
            )->getRowArray();
            if (! $row) {
                $db->transRollback();
                return $this->response->setStatusCode(404);
            }

            if (in_array($resource, ['menu', 'submenu'], true)) {
                $this->lockNavigationReferences($db, $resource, $row);
            }

            $db->table($table)->where('id', $id)->update([
                'deleted_at' => null,
                'updated_at' => $now,
            ]);

            if ($resource === 'menu') {
                // Lock target pages before child rows: Menu -> Halaman -> Sub-menu.
                // This is the canonical navigation lock order shared with submenu
                // updates/restores and prevents a page from being deleted while a
                // cascaded child is being reconsidered for restoration.
                $candidates = $db->table('sub_menu')
                    ->select('id, halaman_id')
                    ->where('menu_id', $id)
                    ->where('deleted_at IS NOT NULL', null, false)
                    ->where('deleted_with_menu', 1)
                    ->orderBy('halaman_id', 'ASC')
                    ->orderBy('id', 'ASC')
                    ->get()->getResultArray();

                $pageIds = array_values(array_unique(array_map(
                    'intval',
                    array_column($candidates, 'halaman_id')
                )));
                sort($pageIds, SORT_NUMERIC);

                $restorablePageIds = [];
                foreach ($pageIds as $pageId) {
                    $targetPage = $db->query(
                        'SELECT id, rezim, deleted_at FROM halaman WHERE id = ? FOR UPDATE',
                        [$pageId]
                    )->getRowArray();

                    if ($targetPage
                        && $targetPage['rezim'] === 'dinamis'
                        && $targetPage['deleted_at'] === null) {
                        $restorablePageIds[$pageId] = true;
                    }
                }

                // Acquire child locks only after every target page lock.
                $children = $db->query(
                    'SELECT id, halaman_id FROM sub_menu
                     WHERE menu_id = ? AND deleted_at IS NOT NULL AND deleted_with_menu = 1
                     ORDER BY id ASC FOR UPDATE',
                    [$id]
                )->getResultArray();

                foreach ($children as $child) {
                    if (isset($restorablePageIds[(int) $child['halaman_id']])) {
                        $db->table('sub_menu')->where('id', (int) $child['id'])->update([
                            'deleted_at' => null,
                            'deleted_with_menu' => 0,
                            'updated_at' => $now,
                        ]);
                        $restoredSubmenus++;
                    } else {
                        // Keep the child deleted; its destination must be restored first.
                        $skippedSubmenus++;
                    }
                }
            } elseif ($resource === 'submenu') {
                $db->table('sub_menu')->where('id', $id)->update(['deleted_with_menu' => 0]);
            }

            (new AuditLogger($db))->record('pulihkan', $resource, $id, 'Memulihkan '.$resource);
            if ($db->transStatus() === false) throw new \RuntimeException('Transaksi pemulihan data gagal.');
            $db->transCommit();
        } catch (\Throwable $exception) {
            $db->transRollback();
            log_message('error', 'Master restore gagal: {message}', ['message' => $exception->getMessage()]);
            return redirect()->back()->with('error','Data gagal dipulihkan.');
        }

        $message = 'Data berhasil dipulihkan.';
        if ($resource === 'menu' && $skippedSubmenus > 0) {
            $message .= ' '.$restoredSubmenus.' Sub-menu ikut dipulihkan; '.$skippedSubmenus.' tetap terhapus karena Halaman tujuannya belum aktif.';
        }
        return redirect()->back()->with('message', $message);
    }

    public function purgeActivity()
    {
        if (! $this->isSuperAdmin()) return $this->forbidden();

        $cutoff = date('Y-m-d H:i:s', strtotime('-1 year'));
        $db = db_connect();
        $db->transBegin();

        try {
            $deleted = $db->table('log_audit')->where('created_at <', $cutoff)->countAllResults();

            if ($deleted > 0) {
                $db->table('log_audit')->where('created_at <', $cutoff)->delete();
            }

            // Keep the retention event in the same transaction as the purge:
            // a failed audit insert must roll back the destructive operation.
            (new AuditLogger($db))->record(
                'hapus_retensi',
                'activity',
                null,
                'Menghapus '.$deleted.' catatan Activity Log yang berusia lebih dari satu tahun'
            );

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Transaksi retensi Activity Log gagal.');
            }

            $db->transCommit();
        } catch (\Throwable $exception) {
            $db->transRollback();
            log_message('error', 'Purge Activity Log gagal: {message}', ['message' => $exception->getMessage()]);
            return redirect()->to(site_url('manager/master/activity'))
                ->with('error', 'Penghapusan Activity Log gagal; tidak ada perubahan yang disimpan.');
        }

        return redirect()->to(site_url('manager/master/activity'))
            ->with('message', $deleted.' catatan Activity Log berusia lebih dari satu tahun dihapus.');
    }

    public function syncIntegration(string $source)
    {
        if (! auth()->loggedIn() || ! (auth()->user()->inGroup('superadmin') || auth()->user()->inGroup('operator'))) {
            return $this->forbidden();
        }
        $serviceClass = match ($source) {
            'wp' => \App\Services\WordPressNewsSyncService::class,
            'sapa' => \App\Services\SapaStatisticsSyncService::class,
            default => null,
        };
        if ($serviceClass === null) return $this->response->setStatusCode(404);
        $result = (new $serviceClass())->sync('manual');
        if (! ($result['success'] ?? false)) {
            return redirect()->to(site_url('manager/master/setting/' . $source))
                ->with('error', 'Sinkronisasi gagal: ' . (string) ($result['message'] ?? 'Kesalahan tidak diketahui.'));
        }
        $count = $source === 'sapa' ? (int) ($result['review_count'] ?? 0) : (int) ($result['count'] ?? 0);
        // The sync services write the audit event inside the snapshot transaction.
        // Do not emit a second, non-atomic controller-level event here.
        return redirect()->to(site_url('manager/master/setting/' . $source))
            ->with('message', 'Sinkronisasi berhasil. ' . $count . ($source === 'sapa' ? ' ulasan terbaru tersimpan.' : ' artikel tersimpan.'));
    }

    public function saveWordPressImage(int $postId)
    {
        if (! auth()->loggedIn() || ! (auth()->user()->inGroup('superadmin') || auth()->user()->inGroup('operator'))) {
            return $this->forbidden();
        }

        $reference = trim((string) $this->request->getPost('gambar_path_lokal'));
        $mediaId = null;
        if ($reference !== '') {
            if (! preg_match('~^/media/([1-9][0-9]*)$~D', $reference, $match)) {
                return redirect()->back()->with('error', 'Pilih gambar dari Media Library.');
            }
            $mediaId = (int) $match[1];
        }

        $db = db_connect();
        $db->transBegin();
        try {
            if ($mediaId !== null) {
                $media = $db->query(
                    "SELECT id FROM file WHERE id = ? AND jenis = 'lokal' AND deleted_at IS NULL AND mime_type IN ('image/jpeg','image/png','image/gif','image/webp') FOR UPDATE",
                    [$mediaId]
                )->getRowArray();
                if (! $media) throw new \RuntimeException('Gambar tidak tersedia di Media Library.');
            }

            $post = $db->query('SELECT id,judul FROM wp_cache_post WHERE wp_id = ? FOR UPDATE', [$postId])->getRowArray();
            if (! $post) throw new \RuntimeException('Artikel WordPress tidak ditemukan.');

            $db->table('wp_cache_post')->where('id', (int) $post['id'])->update([
                'gambar_path_lokal' => $mediaId === null ? null : '/media/' . $mediaId,
            ]);
            (new AuditLogger($db))->record(
                'ubah',
                'wp_cache_post',
                (int) $post['id'],
                'Mengubah gambar lokal artikel WordPress #' . $postId
            );
            if ($db->transStatus() === false) throw new \RuntimeException('Transaksi gambar artikel gagal.');
            $db->transCommit();
        } catch (\Throwable $exception) {
            $db->transRollback();
            log_message('error', 'Pengaturan gambar WordPress gagal: {message}', ['message' => $exception->getMessage()]);
            return redirect()->back()->with('error', 'Gambar artikel gagal diperbarui: ' . $exception->getMessage());
        }

        return redirect()->to(site_url('manager/master/setting/wp'))
            ->with('message', 'Gambar artikel WordPress berhasil diperbarui.');
    }

    public function settings(string $group)
    {
        if ($group === 'beranda') {
            $landing = db_connect()->table('halaman')
                ->where('slug', 'beranda')
                ->where('rezim', 'landing')
                ->where('deleted_at', null)
                ->get()->getRowArray();
            return $landing
                ? redirect()->to(site_url('manager/halaman/' . $landing['id'] . '/editor'))
                : redirect()->to(site_url('manager/halaman'))->with('error', 'Landing Page belum tersedia. Buat atau pulihkan halaman Beranda terlebih dahulu.');
        }
        if (! isset(self::SETTINGS[$group])) return $this->response->setStatusCode(404);
        if (! in_array($group, ['beranda', 'integrasi', 'wp', 'sapa', 'landing'], true) && ! $this->isSuperAdmin()) return $this->forbidden();
        $values=[]; foreach(self::SETTINGS[$group] as $key) $values[$key]=service('settings')->get('Ppid.'.$key);
        if ($group === 'landing') {
            $values['landing_hero_background'] ??= '';
            $values['landing_hero_autoplay'] ??= '7';
            $values['landing_hero_slides'] = json_encode(
                \App\Libraries\LandingHeroSlides::decode($values['landing_hero_slides'] ?? null),
                JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
            );
        }
        $syncStatus = null;
        if (in_array($group, ['wp', 'sapa'], true)) {
            $table = $group === 'wp' ? 'wp_log_sinkron' : 'sapa_log_sinkron';
            $syncStatus = [
                'latest' => db_connect()->table($table)->orderBy('id', 'DESC')->get(1)->getRowArray(),
                'success' => db_connect()->table($table)->where('status', 'sukses')->orderBy('id', 'DESC')->get(1)->getRowArray(),
            ];
        }
        $wpPosts = [];
        if ($group === 'wp') {
            $wpPosts = db_connect()->table('wp_cache_post')
                ->select('wp_id,judul,tanggal_terbit,gambar_url_asli,gambar_path_lokal')
                ->orderBy('tanggal_terbit', 'DESC')->orderBy('wp_id', 'DESC')->limit(100)->get()->getResultArray();
        }
        $mediaFiles = [];
        if (in_array($group, ['landing', 'umum', 'seo', 'wp'], true)) {
            $mediaFiles = db_connect()->table('file')->select('id,judul,path_lokal,teks_alt,mime_type')
                ->where('jenis', 'lokal')->whereIn('mime_type', ['image/jpeg', 'image/png', 'image/gif', 'image/webp'])
                ->where('deleted_at', null)->orderBy('judul', 'ASC')->get()->getResultArray();
        }
        $isSuperAdmin = $this->isSuperAdmin();
        $canEditDriveSources = $group === 'integrasi'
            && (auth()->user()->inGroup('superadmin') || auth()->user()->inGroup('operator'));
        return view('manager/master/settings', [
            'group' => $group,
            'keys' => self::SETTINGS[$group],
            'values' => $values,
            'canEdit' => $isSuperAdmin || in_array($group, ['integrasi', 'landing'], true),
            'canEditDriveSources' => $canEditDriveSources,
            'canEditEmbedSources' => $isSuperAdmin,
            'syncStatus' => $syncStatus,
            'mediaFiles' => $mediaFiles,
            'wpPosts' => $wpPosts,
        ]);
    }

    public function saveSettings(string $group)
    {
        if ($group === 'beranda') {
            return redirect()->to(site_url('manager/halaman'))->with('error', 'Konten Beranda sekarang dikelola melalui Page Editor.');
        }
        if (! isset(self::SETTINGS[$group])) return $this->response->setStatusCode(404);
        if (! in_array($group, ['beranda', 'integrasi', 'landing'], true) && ! $this->isSuperAdmin()) return $this->forbidden();
        if ($group === 'integrasi' && ! $this->isSuperAdmin()
            && $this->request->getPost('embed_internal_sources') !== null) {
            return $this->forbidden();
        }
        if ($group === 'landing') {
            $background = trim((string) $this->request->getPost('landing_hero_background'));
            if ($background !== '' && ! preg_match('~^/media/[1-9][0-9]*$~D', $background)) {
                return redirect()->back()->withInput()->with('error', 'Background harus dipilih dari Media Library (format /media/ID).');
            }
            if ($background !== '') {
                $mediaId = (int) substr($background, strlen('/media/'));
                $validMedia = db_connect()->table('file')->where('id', $mediaId)->where('jenis', 'lokal')
                    ->whereIn('mime_type', ['image/jpeg', 'image/png', 'image/gif', 'image/webp'])->where('deleted_at', null)->countAllResults();
                if ($validMedia !== 1) return redirect()->back()->withInput()->with('error', 'Gambar background tidak ditemukan di Media Library.');
            }
            $fields = ['slide_judul','slide_deskripsi','slide_portal_label','slide_portal_url','slide_manajemen_label','slide_manajemen_url'];
            $posted = [];
            foreach ($fields as $field) {
                $posted[$field] = $this->request->getPost($field) ?? [];
                if (!is_array($posted[$field])) return redirect()->back()->with('error', 'Format daftar slide tidak valid.');
            }
            $count = count($posted['slide_judul']);
            foreach ($fields as $field) if (count($posted[$field]) !== $count) return redirect()->back()->withInput()->with('error', 'Isian slide tidak konsisten.');
            if ($count > 8) return redirect()->back()->withInput()->with('error', 'Hero maksimal memiliki 8 slide. Konten boleh dikosongkan sampai data tersedia.');
            $slides = [];
            for ($i = 0; $i < $count; $i++) {
                $slide = [
                    'judul' => trim((string) $posted['slide_judul'][$i]),
                    'deskripsi' => trim((string) $posted['slide_deskripsi'][$i]),
                    'portal_label' => trim((string) $posted['slide_portal_label'][$i]),
                    'portal_url' => trim((string) $posted['slide_portal_url'][$i]),
                    'manajemen_label' => trim((string) $posted['slide_manajemen_label'][$i]),
                    'manajemen_url' => trim((string) $posted['slide_manajemen_url'][$i]),
                ];
                if ($slide['judul'] === '' || $slide['deskripsi'] === '' || $slide['portal_label'] === '' || $slide['manajemen_label'] === ''
                    || mb_strlen($slide['judul']) > 160 || mb_strlen($slide['deskripsi']) > 500) {
                    return redirect()->back()->withInput()->with('error', 'Judul, deskripsi, dan label setiap slide wajib diisi; panjang teks harus wajar.');
                }
                foreach (['portal_url','manajemen_url'] as $urlKey) {
                    if (!$this->isAllowedSettingUrl($slide[$urlKey]) || (parse_url($slide[$urlKey], PHP_URL_SCHEME) !== null && strtolower((string) parse_url($slide[$urlKey], PHP_URL_SCHEME)) !== 'https')) {
                        return redirect()->back()->withInput()->with('error', 'URL tombol slide harus HTTPS atau path internal yang valid.');
                    }
                }
                $slides[] = $slide;
            }
            $autoplay = (int) $this->request->getPost('landing_hero_autoplay');
            if ($autoplay !== 0 && ($autoplay < 5 || $autoplay > 20)) return redirect()->back()->withInput()->with('error', 'Interval slider harus 0 (nonaktif) atau 5–20 detik.');
            return $this->persistSettings([
                'landing_hero_background' => $background,
                'landing_hero_slides' => json_encode($slides, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'landing_hero_autoplay' => (string) $autoplay,
            ], 'Memperbarui pengaturan Hero Landing Page', 'Pengaturan Hero berhasil disimpan.');
        }
        $validated = [];
        foreach(self::SETTINGS[$group] as $key) {
            // Operators manage Drive folders, but only Super Admins may change
            // the Embed Internal origin/path allowlist. Omitting this key from
            // setMany() preserves the current trusted Embed configuration.
            if ($group === 'integrasi' && $key === 'embed_internal_sources' && ! $this->isSuperAdmin()) {
                continue;
            }
            $value = $this->request->getPost($key);
            // SEO image selection must not depend on JavaScript copying a
            // visible control into a hidden field. Read the actual controls
            // directly so Media Library selection and external URLs persist
            // even when the preview script fails or is unavailable.
            if ($group === 'seo' && $key === 'seo_og_default') {
                $externalOg = trim((string) $this->request->getPost('seo_og_external'));
                $mediaOg = trim((string) $this->request->getPost('seo_og_media'));
                $legacyOg = trim((string) $value);
                $value = $externalOg !== '' ? $externalOg : ($mediaOg !== '' ? $mediaOg : $legacyOg);
            }
            $value = is_string($value) ? trim($value) : $value;
            if ($key === 'logo_path') {
                $logoPath = trim((string) $value);
                if ($logoPath !== '' && !preg_match('~^/media/[1-9][0-9]*$~D', $logoPath)) {
                    return redirect()->back()->withInput()->with('error', 'Logo harus dipilih dari Media Library.');
                }
                if ($logoPath !== '') {
                    $logoId = (int) substr($logoPath, strlen('/media/'));
                    $validLogo = db_connect()->table('file')->where('id', $logoId)->where('jenis', 'lokal')
                        ->whereIn('mime_type', ['image/jpeg', 'image/png', 'image/gif', 'image/webp'])->where('deleted_at', null)->countAllResults();
                    if ($validLogo !== 1) return redirect()->back()->withInput()->with('error', 'Logo tidak ditemukan di Media Library.');
                }
                $validated[$key] = $logoPath;
                continue;
            }
            if ($key === 'favicon_path') {
                $faviconPath = trim((string) $value);
                if ($faviconPath !== '' && !preg_match('~^/media/[1-9][0-9]*$~D', $faviconPath)) {
                    return redirect()->back()->withInput()->with('error', 'Favicon harus dipilih dari Media Library.');
                }
                if ($faviconPath !== '') {
                    $faviconId = (int) substr($faviconPath, strlen('/media/'));
                    $validFavicon = db_connect()->table('file')->where('id', $faviconId)->where('jenis', 'lokal')
                        ->where('mime_type', 'image/png')
                        ->where('deleted_at', null)->countAllResults();
                    if ($validFavicon !== 1) return redirect()->back()->withInput()->with('error', 'Favicon harus berupa PNG yang tersedia di Media Library.');
                }
                $validated[$key] = $faviconPath;
                continue;
            }
            if ($key === 'wp_base_url' && $value !== '') {
                $parts = parse_url((string) $value);
                if (!is_array($parts) || strtolower((string) ($parts['scheme'] ?? '')) !== 'https'
                    || strtolower((string) ($parts['host'] ?? '')) !== 'matsafour.mtsn4jombang.sch.id'
                    || isset($parts['user']) || isset($parts['pass']) || isset($parts['port'])
                    || isset($parts['query']) || isset($parts['fragment'])
                    || (isset($parts['path']) && ! in_array($parts['path'], ['', '/'], true))) {
                    return redirect()->back()->withInput()->with('error','URL WordPress harus berupa origin HTTPS domain Matsafour tanpa port atau path tambahan.');
                }
            }
            if ($key === 'sapa_url_sumber' && $value !== '') {
                $parts = parse_url((string) $value);
                if (!is_array($parts) || strtolower((string) ($parts['scheme'] ?? '')) !== 'https'
                    || strtolower((string) ($parts['host'] ?? '')) !== 'script.google.com'
                    || !str_starts_with((string) ($parts['path'] ?? ''), '/macros/s/')
                    || !str_ends_with((string) ($parts['path'] ?? ''), '/exec')) {
                    return redirect()->back()->withInput()->with('error','Endpoint SAPA harus berupa URL HTTPS Google Apps Script yang valid.');
                }
            }
            if ($key === 'seo_og_default' && $value !== '') {
                if (preg_match('~^/media/([1-9][0-9]*)$~D', (string) $value, $match)) {
                    $mediaId = (int) $match[1];
                    $validImage = db_connect()->table('file')->where('id', $mediaId)->where('jenis', 'lokal')
                        ->whereIn('mime_type', ['image/jpeg', 'image/png', 'image/gif', 'image/webp'])
                        ->where('deleted_at', null)->countAllResults();
                    if ($validImage !== 1) return redirect()->back()->withInput()->with('error', 'Gambar Open Graph tidak ditemukan di Media Library.');
                } elseif (! filter_var((string) $value, FILTER_VALIDATE_URL)
                    || ! in_array(strtolower((string) parse_url((string) $value, PHP_URL_SCHEME)), ['http', 'https'], true)) {
                    return redirect()->back()->withInput()->with('error', 'Gambar Open Graph harus berupa URL HTTP(S) atau gambar Media Library.');
                }
            }
            if (str_starts_with($key,'link_') || str_ends_with($key,'_url') || in_array($key,['wp_base_url','sapa_url_sumber','seo_og_default'],true)) {
                if ($value !== '' && ! $this->isAllowedSettingUrl((string) $value)) {
                    return redirect()->back()->withInput()->with('error','URL harus menggunakan HTTP/HTTPS atau path lokal yang valid.');
                }
            }
            if ($key === 'drive_album_sources') {
                $lines = array_values(array_filter(array_map('trim', preg_split('/\R/u', (string) $value) ?: []), static fn ($line) => $line !== '' && ! str_starts_with($line, '#')));
                if (count(TrustedSourceRegistry::driveSources((string) $value)) !== count($lines)) {
                    return redirect()->back()->withInput()->with('error', 'Daftar folder Drive tidak valid. Gunakan format kode|nama|folder_id, satu sumber per baris.');
                }
            }
            if ($key === 'embed_internal_sources') {
                $lines = array_values(array_filter(array_map('trim', preg_split('/\R/u', (string) $value) ?: []), static fn ($line) => $line !== '' && ! str_starts_with($line, '#')));
                if (count(TrustedSourceRegistry::embedSources((string) $value)) !== count($lines)) {
                    return redirect()->back()->withInput()->with('error', 'Daftar Embed Internal tidak valid. Gunakan format kode|nama|https://origin|/path-prefix, satu sumber per baris.');
                }
            }
            $limits = [
                'wp_ttl' => [0, 86400],
                'wp_timeout' => [1, 60],
                'wp_jumlah_beranda' => [1, 24],
                'sapa_timeout' => [1, 60],
                'sapa_ttl' => [0, 86400],
            ];
            if (isset($limits[$key])) {
                [$min, $max] = $limits[$key];
                if (filter_var($value, FILTER_VALIDATE_INT) === false || (int) $value < $min || (int) $value > $max) {
                    return redirect()->back()->withInput()->with('error','Nilai '.$key.' harus berupa angka antara '.$min.' dan '.$max.'.');
                }
                $value = (string) (int) $value;
            }
            $validated[$key] = $value ?? '';
        }
        return $this->persistSettings(
            $validated,
            'Memperbarui pengaturan ' . $group,
            'Pengaturan berhasil disimpan.'
        );
    }

    /**
     * Persist a settings group and its audit event as one database transaction.
     * The Settings database handler shares the default connection and supports
     * setMany(), so a failed upsert or audit insert rolls back the entire group.
     */
    private function persistSettings(array $values, string $auditSummary, string $successMessage)
    {
        $db = db_connect();
        // The Settings package performs read-then-insert upserts. Serialize
        // CMS writers because the vendor table has no unique nullable-context key.
        $settingsLockName = 'ppid_settings_writer';
        $settingsLock = $db->query('SELECT GET_LOCK(?, 10) AS acquired', [$settingsLockName])->getRowArray();
        if ((int) ($settingsLock['acquired'] ?? 0) !== 1) {
            return redirect()->back()->withInput()->with('error', 'Pengaturan sedang disimpan oleh permintaan lain. Coba lagi sebentar.');
        }

        $transactionStarted = false;
        try {
            if (! $db->transBegin()) {
                throw new \RuntimeException('Transaksi penyimpanan pengaturan tidak dapat dimulai.');
            }
            $transactionStarted = true;
            // Serialize allowlist changes with object creation, update, and restore.
            // Object mutations lock the same jenis_objek row before reading the allowlist.
            $sourceLocks = [
                'drive_album_sources' => 'album_foto_drive',
                'embed_internal_sources' => 'embed_internal',
            ];
            foreach ($sourceLocks as $settingKey => $objectCode) {
                if (! array_key_exists($settingKey, $values)) continue;

                $lockedType = $db->query(
                    'SELECT id FROM jenis_objek WHERE kode = ? FOR UPDATE',
                    [$objectCode]
                )->getRowArray();
                if (! $lockedType) throw new \RuntimeException('Jenis Objek integrasi tidak ditemukan.');

                $changed = $this->referencedIntegrationSourceChanges($settingKey, (string) $values[$settingKey]);
                if ($changed !== []) {
                    $db->transRollback();
                    $message = $settingKey === 'drive_album_sources'
                        ? 'Folder Drive tidak dapat dihapus atau dialihkan karena masih dipakai Objek: '
                        : 'Sumber Embed Internal tidak dapat dihapus atau dialihkan karena masih dipakai Objek: ';
                    return redirect()->back()->withInput()->with('error', $message . $this->formatSourceImpact($changed));
                }
            }

            // Serialize logo/favicon assignment with Media Library deletion.
            // MediaController::delete locks the same file row before checking usage.
            $mediaSettings = [
                'logo_path' => 'image',
                'favicon_path' => 'png',
                'landing_hero_background' => 'image',
                'seo_og_default' => 'optional_image',
            ];
            foreach ($mediaSettings as $settingKey => $mediaType) {
                if (! array_key_exists($settingKey, $values)) continue;
                $mediaPath = trim((string) $values[$settingKey]);
                if ($mediaPath === '' || ($mediaType === 'optional_image' && ! preg_match('~^/media/[1-9][0-9]*$~D', $mediaPath))) continue;
                if (! preg_match('~^/media/([1-9][0-9]*)$~D', $mediaPath, $match)) {
                    throw new \RuntimeException('Referensi Media Library tidak valid.');
                }
                $mediaId = (int) $match[1];
                $mimeCondition = $mediaType === 'png' ? "mime_type = 'image/png'" : "mime_type IN ('image/jpeg', 'image/png', 'image/gif', 'image/webp')";
                $media = $db->query(
                    'SELECT id FROM file WHERE id = ? AND jenis = ? AND deleted_at IS NULL AND ' . $mimeCondition . ' FOR UPDATE',
                    [$mediaId, 'lokal']
                )->getRowArray();
                if (! $media) throw new \RuntimeException('Gambar Media Library tidak lagi tersedia.');
            }

            // The upstream Settings table has no unique key for nullable
            // contexts. Clean legacy duplicates for the keys being written,
            // retaining the newest row, before the package performs its upsert.
            $existingRows = $db->query(
                'SELECT id, `key` FROM settings
                 WHERE class = ? AND context IS NULL
                 ORDER BY id DESC FOR UPDATE',
                ['Ppid']
            )->getResultArray();
            $seenSettingKeys = [];
            $duplicateSettingIds = [];
            foreach ($existingRows as $existingRow) {
                $existingKey = (string) $existingRow['key'];
                if (isset($seenSettingKeys[$existingKey])) {
                    $duplicateSettingIds[] = (int) $existingRow['id'];
                } else {
                    $seenSettingKeys[$existingKey] = true;
                }
            }
            if ($duplicateSettingIds !== []) {
                $db->table('settings')->whereIn('id', $duplicateSettingIds)->delete();
            }

            $settings = [];
            foreach ($values as $key => $value) {
                $settings['Ppid.' . $key] = $value;
            }

            service('settings')->setMany($settings);
            (new AuditLogger($db))->record('ubah', 'setting', null, $auditSummary);

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Transaksi penyimpanan pengaturan gagal.');
            }

            if (! $db->transCommit()) {
                throw new \RuntimeException('Commit pengaturan gagal.');
            }
            $transactionStarted = false;
        } catch (\Throwable $exception) {
            if ($transactionStarted) {
                $db->transRollback();
            }
            log_message('error', 'Penyimpanan pengaturan gagal: {message}', ['message' => $exception->getMessage()]);
            return redirect()->back()->withInput()->with('error', 'Pengaturan gagal disimpan. Tidak ada perubahan yang disimpan.');
        } finally {
            try {
                $db->query('SELECT RELEASE_LOCK(?)', [$settingsLockName]);
            } catch (\Throwable $releaseException) {
                log_message('error', 'Gagal melepas lock Pengaturan: {message}', ['message' => $releaseException->getMessage()]);
            }
        }

        return redirect()->back()->with('message', $successMessage);
    }

    /**
     * Protect trusted integration targets while any retained object references them.
     * Soft-deleted objects are included so restoring them cannot silently point
     * at a different folder or application.
     */
    private function referencedIntegrationSourceChanges(string $settingKey, string $proposedRaw): array
    {
        $definition = match ($settingKey) {
            'drive_album_sources' => ['album_foto_drive', ['folder_id']],
            'embed_internal_sources' => ['embed_internal', ['origin', 'path_prefix']],
            default => null,
        };
        if ($definition === null) return [];

        [$objectCode, $identityFields] = $definition;
        // Settings hydrates rows without ORDER BY. Read the persisted current
        // value deterministically so legacy duplicates cannot change the
        // trusted-source comparison based on database row order.
        $currentRow = db_connect()->query(
            'SELECT value FROM settings
             WHERE class = ? AND `key` = ? AND context IS NULL
             ORDER BY id DESC LIMIT 1 FOR UPDATE',
            ['Ppid', $settingKey]
        )->getRowArray();
        $currentRaw = (string) ($currentRow['value'] ?? '');
        $current = $settingKey === 'drive_album_sources'
            ? TrustedSourceRegistry::driveSources($currentRaw)
            : TrustedSourceRegistry::embedSources($currentRaw);
        $proposed = $settingKey === 'drive_album_sources'
            ? TrustedSourceRegistry::driveSources($proposedRaw)
            : TrustedSourceRegistry::embedSources($proposedRaw);

        $references = [];
        $rows = db_connect()->table('objek o')
            ->select('o.nama,o.data')
            ->join('jenis_objek jo', 'jo.id = o.jenis_objek_id')
            ->where('jo.kode', $objectCode)
            ->get()->getResultArray();

        foreach ($rows as $row) {
            $data = json_decode((string) ($row['data'] ?? ''), true);
            $key = is_array($data) ? trim((string) ($data['sumber_kode'] ?? '')) : '';
            if ($key === '') continue;
            $references[$key][] = (string) $row['nama'];
        }

        return TrustedSourceRegistry::findReferencedSourceChanges(
            $references,
            $current,
            $proposed,
            $identityFields
        );
    }

    private function formatSourceImpact(array $changed): string
    {
        $parts = [];
        foreach ($changed as $key => $names) {
            $parts[] = $key . ' (' . implode(', ', array_slice($names, 0, 5)) . (count($names) > 5 ? ', …' : '') . ')';
        }
        return implode('; ', $parts);
    }

    private function saveUser(?int $id=null)
    {
        $email=trim((string)$this->request->getPost('email'));
        $username=trim((string)$this->request->getPost('username'));
        $password=(string)$this->request->getPost('password');
        $group=(string)$this->request->getPost('group');
        if (! filter_var($email,FILTER_VALIDATE_EMAIL) || $username==='' || !in_array($group,['superadmin','operator'],true)) return redirect()->back()->withInput()->with('error','Data pengguna tidak valid.');
        $model=new UserModel(); $user=$id ? $model->find($id) : null;
        if ($id && ! $user) return $this->response->setStatusCode(404);
        if ((! $id || $password !== '') && strlen($password) < 12) return redirect()->back()->withInput()->with('error','Password awal/perubahan minimal 12 karakter.');
        if ($user && (int) $user->id === (int) auth()->user()->id && $group !== 'superadmin') {
            return redirect()->back()->withInput()->with('error','Akun Super Admin yang sedang digunakan tidak boleh menurunkan hak akses dirinya sendiri.');
        }
        $db = db_connect();
        $db->transBegin();
        try {
            if ($user && $group !== 'superadmin') {
                $activeSuperAdmins = $this->lockActiveSuperAdminIds($db);
                if (in_array((int) $user->id, $activeSuperAdmins, true) && count($activeSuperAdmins) <= 1) {
                    $db->transRollback();
                    return redirect()->back()->withInput()->with('error','Super Admin terakhir tidak boleh diturunkan hak aksesnya.');
                }
            }
            if ($user) {
                $user->username = $username;
                $user->setEmail($email);
                if ($password !== '') $user->setPassword($password);
                $model->save($user);
            } else {
                $user = new \CodeIgniter\Shield\Entities\User([
                    'username' => $username,
                    'email' => $email,
                    'password' => $password,
                ]);
                $model->save($user);
                $user = $model->findById($model->getInsertID());
                if (! $user) throw new \RuntimeException('Akun baru tidak dapat dimuat kembali.');
                $user->activate();
            }
            $user->syncGroups($group);
            (new AuditLogger($db))->record($id?'ubah':'buat','user',(int)$user->id,'Memperbarui akun pengguna');
            if ($db->transStatus() === false) throw new \RuntimeException('Transaksi penyimpanan akun gagal.');
            $db->transCommit();
        } catch (\Throwable $exception) {
            $db->transRollback();
            log_message('error', 'Penyimpanan akun gagal: {message}', ['message' => $exception->getMessage()]);
            return redirect()->back()->withInput()->with('error','Pengguna gagal disimpan.');
        }
        return redirect()->to(site_url('manager/master/users'))->with('message','Pengguna berhasil disimpan.');
    }

    private function validatedData(string $resource)
    {
        $post = $this->request->getPost();

        switch ($resource) {
            case 'tahun':
                return $this->validate([
                    'tahun' => 'required|integer|greater_than[1990]|less_than[2200]',
                    'aktif' => 'permit_empty|in_list[0,1]',
                ])
                    ? ['tahun' => (int) $post['tahun'], 'aktif' => (int) ($post['aktif'] ?? 1)]
                    : redirect()->back()->withInput()->with('error', 'Tahun tidak valid.');

            case 'menu':
                if (! $this->validate([
                    'nama' => 'required|max_length[100]',
                    'urutan' => 'permit_empty|integer|greater_than_equal_to[0]',
                    'aktif' => 'permit_empty|in_list[0,1]',
                ])) {
                    return redirect()->back()->withInput()->with('error', 'Nama atau urutan menu tidak valid.');
                }

                $rawPageId = trim((string) ($post['halaman_id'] ?? ''));
                $pageId = null;
                if ($rawPageId !== '') {
                    $validatedPageId = filter_var($rawPageId, FILTER_VALIDATE_INT);
                    if ($validatedPageId === false || $validatedPageId < 1
                        || ! $this->pageReferenceExists((int) $validatedPageId, ['dinamis', 'landing'])) {
                        return redirect()->back()->withInput()->with('error', 'Halaman menu harus merujuk halaman dinamis atau Landing Page yang masih tersimpan.');
                    }
                    $pageId = (int) $validatedPageId;
                }

                return [
                    'nama' => trim((string) $post['nama']),
                    'halaman_id' => $pageId,
                    'urutan' => (int) ($post['urutan'] ?? 0),
                    'aktif' => (int) ($post['aktif'] ?? 1),
                ];

            case 'submenu':
                if (! $this->validate([
                    'menu_id' => 'required|is_natural_no_zero',
                    'halaman_id' => 'required|is_natural_no_zero',
                    'nama' => 'required|max_length[150]',
                    'urutan' => 'permit_empty|integer|greater_than_equal_to[0]',
                    'aktif' => 'permit_empty|in_list[0,1]',
                ])) {
                    return redirect()->back()->withInput()->with('error', 'Data sub-menu tidak valid.');
                }

                $menuId = (int) $post['menu_id'];
                $pageId = (int) $post['halaman_id'];
                if (! $this->menuReferenceExists($menuId)) {
                    return redirect()->back()->withInput()->with('error', 'Menu induk tidak ditemukan atau sudah dihapus.');
                }
                if (! $this->pageReferenceExists($pageId, ['dinamis'])) {
                    return redirect()->back()->withInput()->with('error', 'Sub-menu hanya boleh merujuk halaman dinamis yang masih tersimpan.');
                }

                return [
                    'menu_id' => $menuId,
                    'halaman_id' => $pageId,
                    'nama' => trim((string) $post['nama']),
                    'urutan' => (int) ($post['urutan'] ?? 0),
                    'aktif' => (int) ($post['aktif'] ?? 1),
                ];
        }

        return redirect()->back()->withInput()->with('error', 'Resource tidak didukung.');
    }

    private function lockNavigationReferences($db, string $resource, array $data): void
    {
        if (! in_array($resource, ['menu', 'submenu'], true)) return;

        if ($resource === 'submenu') {
            $parent = $db->query(
                'SELECT id FROM menu WHERE id = ? AND deleted_at IS NULL FOR UPDATE',
                [(int) ($data['menu_id'] ?? 0)]
            )->getRowArray();
            if (! $parent) throw new \RuntimeException('Menu induk tidak ditemukan atau sudah dihapus.');
        }

        $pageId = (int) ($data['halaman_id'] ?? 0);
        if ($pageId < 1) {
            if ($resource === 'submenu') throw new \RuntimeException('Sub-menu wajib memiliki Halaman tujuan.');
            return;
        }

        $regimes = $resource === 'menu' ? ['dinamis', 'landing'] : ['dinamis'];
        $placeholders = implode(',', array_fill(0, count($regimes), '?'));
        $bindings = array_merge([$pageId], $regimes);
        $page = $db->query(
            'SELECT id FROM halaman WHERE id = ? AND rezim IN (' . $placeholders . ') AND deleted_at IS NULL FOR UPDATE',
            $bindings
        )->getRowArray();
        if (! $page) throw new \RuntimeException('Halaman tujuan tidak ditemukan, sudah dihapus, atau tidak sesuai jenis navigasi.');
    }

    private function pageReferenceExists(int $pageId, array $allowedRegimes): bool
    {
        return db_connect()->table('halaman')
            ->where('id', $pageId)
            ->whereIn('rezim', $allowedRegimes)
            ->where('deleted_at', null)
            ->countAllResults() === 1;
    }

    private function menuReferenceExists(int $menuId): bool
    {
        return db_connect()->table('menu')
            ->where('id', $menuId)
            ->where('deleted_at', null)
            ->countAllResults() === 1;
    }

    /**
     * Serialize role-removal operations by locking every currently active
     * Super Admin row until the surrounding transaction commits or rolls back.
     * A second request must re-read the roster after the first change commits.
     *
     * @return list<int>
     */
    private function lockActiveSuperAdminIds($db): array
    {
        $rows = $db->query(
            'SELECT u.id FROM users AS u
             INNER JOIN auth_groups_users AS agu ON agu.user_id = u.id
             WHERE agu.`group` = ? AND u.deleted_at IS NULL AND u.active = 1
             ORDER BY u.id ASC FOR UPDATE',
            ['superadmin']
        )->getResultArray();

        return array_map('intval', array_column($rows, 'id'));
    }

    private function countSuperAdmins(): int
    {
        // Shield stores the group name directly in auth_groups_users.group;
        // soft-deleted or inactive accounts must not count as active admins.
        return (int) db_connect()->table('users u')
            ->join('auth_groups_users agu', 'agu.user_id = u.id')
            ->where('agu.group', 'superadmin')
            ->where('u.deleted_at', null)
            ->where('u.active', 1)
            ->countAllResults();
    }

    private function isAllowedSettingUrl(string $value): bool
    {
        if ($value === '' || preg_match('/[\\x00-\\x20\\\\]/', $value)) {
            return false;
        }
        if (str_starts_with($value, '/')) {
            return ! str_starts_with($value, '//');
        }
        $parts = parse_url($value);
        return is_array($parts)
            && isset($parts['scheme'], $parts['host'])
            && ! isset($parts['user'])
            && ! isset($parts['pass'])
            && in_array(strtolower($parts['scheme']), ['http', 'https'], true);
    }

    private function table(string $resource): ?string { return ['tahun'=>'tahun','menu'=>'menu','submenu'=>'sub_menu'][$resource] ?? null; }
    private function canManage(string $resource): bool
    {
        if (! in_array($resource, ['tahun', 'menu', 'submenu', 'users'], true)) {
            return false;
        }

        return $this->isSuperAdmin() || $resource === 'tahun';
    }
    private function isSuperAdmin(): bool { return auth()->loggedIn() && auth()->user()->inGroup('superadmin'); }
    private function forbidden() { return $this->response->setStatusCode(403)->setBody('403 Forbidden'); }
}
