<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use CodeIgniter\Shield\Entities\User;
use CodeIgniter\Shield\Models\UserModel;

class PpidAdminSeeder extends Seeder
{
    public function run()
    {
        $email = trim((string) env('PPID_SUPERADMIN_EMAIL', ''));
        $password = (string) env('PPID_SUPERADMIN_PASSWORD', '');
        $username = trim((string) env('PPID_SUPERADMIN_USERNAME', 'superadmin'));

        if ($email === '' || $password === '') {
            log_message('warning', 'PPID Super Admin belum dibuat: isi PPID_SUPERADMIN_EMAIL dan PPID_SUPERADMIN_PASSWORD di .env, lalu jalankan DatabaseSeeder kembali.');
            return;
        }

        $users = model(UserModel::class);
        $user = $users->findByCredentials(['email' => $email]);

        if ($user === null) {
            $user = new User([
                'username' => $username !== '' ? $username : null,
                'email'    => $email,
                'password' => $password,
                'active'   => true,
            ]);

            $users->save($user);
            $user = $users->findById($users->getInsertID());
        }

        if ($user !== null) {
            helper('setting');
        }

        if ($user !== null && ! $user->inGroup('superadmin')) {
            $user->syncGroups('superadmin');
        }
    }
}
