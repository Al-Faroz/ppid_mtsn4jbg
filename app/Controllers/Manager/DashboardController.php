<?php

namespace App\Controllers\Manager;

use App\Controllers\BaseController;

class DashboardController extends BaseController
{
    public function index(): string
    {
        $db = db_connect();

        $summary = [
            'pages' => $this->countActive($db, 'halaman'),
            'publishedPages' => $this->countStatus($db, 'halaman', 'publish'),
            'draftPages' => $this->countStatus($db, 'halaman', 'draft'),
            'objects' => $this->countActive($db, 'objek', true),
            'media' => $this->countActive($db, 'file'),
            'items' => $this->countActive($db, 'item_konten'),
            'menus' => $this->countActive($db, 'menu', true),
            'submenus' => $this->countActive($db, 'sub_menu', true),
            'draftItems' => $this->countStatus($db, 'item_konten', 'draft'),
            'unverified' => $this->countMockups($db, 'halaman')
                + $this->countMockups($db, 'objek')
                + $this->countMockups($db, 'struktur_organisasi'),
        ];

        return view('manager/dashboard', [
            'summary' => $summary,
            'wpSync' => $this->latestSync($db, 'wp_log_sinkron'),
            'sapaSync' => $this->latestSync($db, 'sapa_log_sinkron'),
            'recentActivity' => $db->table('log_audit')
                ->orderBy('created_at', 'DESC')
                ->orderBy('id', 'DESC')
                ->limit(8)
                ->get()
                ->getResultArray(),
        ]);
    }

    public function system(): string
    {
        return view('manager/system');
    }

    private function countActive($db, string $table, bool $hasActiveFlag = false): int
    {
        $builder = $db->table($table)->where('deleted_at', null);
        if ($hasActiveFlag) {
            $builder->where('aktif', 1);
        }
        return (int) $builder->countAllResults();
    }

    private function countStatus($db, string $table, string $status): int
    {
        return (int) $db->table($table)
            ->where('deleted_at', null)
            ->where('status', $status)
            ->countAllResults();
    }

    private function countMockups($db, string $table): int
    {
        return (int) $db->table($table)
            ->where('deleted_at', null)
            ->where('is_mockup', 1)
            ->countAllResults();
    }

    private function latestSync($db, string $table): ?array
    {
        return $db->table($table)
            ->orderBy('created_at', 'DESC')
            ->limit(1)
            ->get()
            ->getRowArray() ?: null;
    }
}
