<?php

namespace Config;

use CodeIgniter\Shield\Config\AuthGroups as ShieldAuthGroups;

/**
 * PPID roles. Authorization is group-based as specified in docs/05.
 */
class AuthGroups extends ShieldAuthGroups
{
    public string $defaultGroup = 'operator';

    public array $groups = [
        'superadmin' => [
            'title'       => 'Super Admin',
            'description' => 'Akses penuh pengelolaan CMS PPID.',
        ],
        'operator' => [
            'title'       => 'Operator',
            'description' => 'Mengelola konten, kategori, tahun, dan struktur organisasi.',
        ],
    ];

    public array $permissions = [
        'admin.access'      => 'Dapat mengakses area administrasi.',
        'admin.settings'    => 'Dapat mengelola pengaturan sistem.',
        'content.manage'    => 'Dapat mengelola konten PPID.',
        'navigation.manage' => 'Dapat mengelola menu dan navigasi.',
        'users.manage'      => 'Dapat mengelola pengguna.',
        'system.manage'     => 'Dapat mengelola sistem.',
    ];

    public array $matrix = [
        'superadmin' => ['admin.*', 'content.*', 'navigation.*', 'users.*', 'system.*'],
        'operator'   => ['admin.access', 'content.manage'],
    ];
}
