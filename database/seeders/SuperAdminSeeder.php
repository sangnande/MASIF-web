<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use App\Services\RoleAssignmentService;
use Illuminate\Database\Seeder;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = (string) env('MASIF_SUPER_ADMIN_EMAIL', '');
        $password = (string) env('MASIF_SUPER_ADMIN_PASSWORD', '');

        if ($email === '' || $password === '') {
            $this->command?->warn('Akun development Super Admin tidak dibuat: isi MASIF_SUPER_ADMIN_EMAIL dan MASIF_SUPER_ADMIN_PASSWORD di .env.');

            return;
        }

        $user = User::query()->updateOrCreate(
            ['email' => $email],
            [
                'name' => (string) env('MASIF_SUPER_ADMIN_NAME', 'Super Admin MASIF'),
                'username' => (string) env('MASIF_SUPER_ADMIN_USERNAME', 'superadmin'),
                'password' => $password,
                'email_verified_at' => now(),
                'status' => 'approved',
                'status_akun' => 'aktif',
            ],
        );

        $service = app(RoleAssignmentService::class);
        $service->assign($user, Role::query()->where('nama_role', 'Anggota')->firstOrFail());
        $service->assign($user, Role::query()->where('nama_role', 'Super Admin')->firstOrFail());
    }
}
