<?php
namespace App\Controllers\Manager;
use App\Controllers\BaseController;
class DashboardController extends BaseController
{
    public function index(): string
    {
        $db = db_connect();
        $pages = $this->countActive($db, 'halaman');
        $items = $this->countActive($db, 'item_konten');
        $drafts = $this->countStatus($db, 'halaman', 'draft') + $this->countStatus($db, 'item_konten', 'draft');
        $unverified = $this->countMockups($db, 'halaman') + $this->countMockups($db, 'objek') + $this->countMockups($db, 'struktur_organisasi');
        return view('manager/dashboard', [
            'summary' => ['pages' => $pages, 'items' => $items, 'drafts' => $drafts, 'unverified' => $unverified],
            'wpSync' => $this->latestSync($db, 'wp_log_sinkron'),
            'sapaSync' => $this->latestSync($db, 'sapa_log_sinkron'),
        ]);
    }
    public function system(): string
    {
        return view('manager/system');
    }

    private function countActive($db, string $table): int
    {
        return (int) $db->table($table)->where('deleted_at', null)->countAllResults();
    }
    private function countStatus($db, string $table, string $status): int
    {
        return (int) $db->table($table)->where('deleted_at', null)->where('status', $status)->countAllResults();
    }
    private function countMockups($db, string $table): int
    {
        return (int) $db->table($table)->where('deleted_at', null)->where('is_mockup', 1)->countAllResults();
    }
    private function latestSync($db, string $table): ?array
    {
        return $db->table($table)->orderBy('created_at', 'DESC')->limit(1)->get()->getRowArray() ?: null;
    }
}
