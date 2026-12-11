<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $accounts = [
            [
                'username' => 'superadmin',
                'name' => 'Super Admin SIAP PKL',
                'email' => 'superadmin@siappkl.local',
                'role' => 'super_admin',
            ],
            [
                'username' => 'admin',
                'name' => 'Admin Instansi',
                'email' => 'admin@siappkl.local',
                'role' => 'admin_instansi',
            ],
        ];

        foreach ($accounts as $account) {
            if (!User::where('username', $account['username'])->exists()) {
                $password = $account['username'] === 'superadmin'
                    ? config('services.seed_accounts.super_admin_password')
                    : config('services.seed_accounts.admin_password');

                if (empty($password)) {
                    throw new RuntimeException(
                        'Password akun seeder belum diatur di file .env.'
                    );
                }

                $account['password'] = Hash::make($password);
                $account['is_active'] = true;

                User::create($account);
            }
        }
    }
}
