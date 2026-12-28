<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use App\Services\RoleAssignmentService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AdminKeuanganSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            $this->command?->warn('Admin Keuangan development seeder hanya dapat dijalankan pada environment local atau testing.');

            return;
        }

        $email = 'admin.keuangan@masif.com';
        $username = 'admin.keuangan';
        $password = (string) env('MASIF_ADMIN_KEUANGAN_PASSWORD', '');

        $emailOwner = User::query()->where('email', $email)->first();
        $usernameOwner = User::query()->where('username', $username)->first();

        if ($emailOwner && $usernameOwner && $emailOwner->isNot($usernameOwner)) {
            throw new RuntimeException('Email dan username ditujukan untuk akun user yang berbeda.');
        }

        $owner = $emailOwner ?? $usernameOwner;

        if ($owner && $emailOwner && $usernameOwner === null) {
            if (User::query()->where('username', $username)->whereKeyNot($owner->getKey())->exists()) {
                throw new RuntimeException('Username sudah digunakan oleh akun lain.');
            }
        }

        if ($owner && $usernameOwner && $emailOwner === null) {
            if (User::query()->where('email', $email)->whereKeyNot($owner->getKey())->exists()) {
                throw new RuntimeException('Email sudah digunakan oleh akun lain.');
            }
        }

        $roleAnggota = Role::query()->find(1);
        $roleAdminKeuangan = Role::query()->find(7);

        if (! $roleAnggota || $roleAnggota->nama_role !== 'Anggota') {
            throw new RuntimeException('Role Anggota (id_role=1) tidak ditemukan atau tidak sesuai.');
        }

        if (! $roleAdminKeuangan || $roleAdminKeuangan->nama_role !== 'Admin Keuangan') {
            throw new RuntimeException('Role Admin Keuangan (id_role=7) tidak ditemukan atau tidak sesuai.');
        }

        if ($owner === null && $password === '') {
            $this->command?->warn('Akun development Admin Keuangan tidak dibuat: isi MASIF_ADMIN_KEUANGAN_PASSWORD.');

            return;
        }

        DB::transaction(function () use ($owner, $email, $username, $password, $roleAnggota, $roleAdminKeuangan): void {
            $user = $owner ?? new User();
            $attributes = [
                'name' => 'Admin Keuangan',
                'username' => $username,
                'email' => $email,
                'status' => 'approved',
                'status_akun' => 'aktif',
                'email_verified_at' => now(),
            ];

            if ($owner === null) {
                $attributes['password'] = Hash::make($password);
            }

            $user->fill($attributes);
            $user->save();

            $service = app(RoleAssignmentService::class);
            $service->assign($user, $roleAnggota);
            $service->assign($user, $roleAdminKeuangan);
        });

        $this->command?->info('Akun Admin Keuangan siap: '.$email);
    }
}
