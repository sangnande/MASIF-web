<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use App\Services\RoleAssignmentService;
use Illuminate\Database\Seeder;

class TestRoleAccountsSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            $this->command?->warn('TestRoleAccountsSeeder hanya boleh dijalankan pada local/testing.');

            return;
        }

        $accounts = [
            [
                'email' => 'test.anggota@example.test',
                'name' => 'Test Anggota',
                'username' => 'test_anggota',
                'roles' => ['Anggota'],
            ],
            [
                'email' => 'test.pembina@example.test',
                'name' => 'Test Pembina',
                'username' => 'test_pembina',
                'roles' => ['Pembina'],
            ],
            [
                'email' => 'test.admin-pik@example.test',
                'name' => 'Test Admin PIK',
                'username' => 'test_admin_pik',
                'roles' => ['Anggota', 'Admin PIK'],
            ],
            [
                'email' => 'test.admin-sekretaris@example.test',
                'name' => 'Test Admin Sekretaris',
                'username' => 'test_admin_sekretaris',
                'roles' => ['Anggota', 'Admin Sekretaris'],
            ],
            [
                'email' => 'test.admin-keuangan@example.test',
                'name' => 'Test Admin Keuangan',
                'username' => 'test_admin_keuangan',
                'roles' => ['Anggota', 'Admin Keuangan'],
            ],
            [
                'email' => 'test.admin-pengkaderan@example.test',
                'name' => 'Test Admin Pengkaderan',
                'username' => 'test_admin_pengkad',
                'roles' => ['Anggota', 'Admin Pengkaderan'],
            ],
            [
                'email' => 'test.super-admin@example.test',
                'name' => 'Test Super Admin',
                'username' => 'test_super_admin',
                'roles' => ['Anggota', 'Super Admin'],
            ],
        ];

        $service = app(RoleAssignmentService::class);

        foreach ($accounts as $account) {
            $user = User::query()->updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'username' => $account['username'],
                    'password' => 'Password123!',
                    'status' => 'approved',
                    'status_akun' => 'aktif',
                    'email_verified_at' => now(),
                ]
            );

            foreach ($account['roles'] as $roleName) {
                $role = Role::query()
                    ->where('nama_role', $roleName)
                    ->firstOrFail();

                $service->assign($user, $role);
            }
        }

        $this->command?->info('Akun test role sudah siap. Password semua akun: Password123!');
    }
}
