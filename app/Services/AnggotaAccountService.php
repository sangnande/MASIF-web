<?php

namespace App\Services;

use App\Models\Anggota;
use App\Models\User;
use Illuminate\Support\Collection;

class AnggotaAccountService
{
    public function syncForRoleAnggota(): void
    {
        $users = User::query()
            ->where('status_akun', 'aktif')
            ->whereHas('userRoles', fn ($query) => $query
                ->active()
                ->whereHas('role', fn ($role) => $role
                    ->where('nama_role', 'Anggota')))
            ->get();

        foreach ($users as $user) {
            $this->ensureForUser($user);
        }
    }

    public function ensureForUser(User $user): ?Anggota
    {
        if ($user->status_akun !== 'aktif' || ! $user->hasRole('Anggota')) {
            return null;
        }

        $anggota = Anggota::query()
            ->where('id_user', $user->getKey())
            ->first();

        if ($anggota !== null) {
            return $anggota;
        }

        $nim = trim((string) $user->nim);
        if ($nim === '' || Anggota::query()->where('nim', $nim)->exists()) {
            $nim = 'AUTO-'.$user->getKey();
        }

        return Anggota::query()->create([
            'id_user' => $user->getKey(),
            'nama' => $user->name,
            'nim' => $nim,
            'status_anggota' => 'aktif',
        ]);
    }

    /** @return Collection<int, Anggota> */
    public function registeredAnggota(): Collection
    {
        $this->syncForRoleAnggota();

        return Anggota::query()
            ->where('status_anggota', 'aktif')
            ->whereHas('user', fn ($query) => $query
                ->where('status_akun', 'aktif')
                ->whereHas('userRoles', fn ($userRole) => $userRole
                    ->active()
                    ->whereHas('role', fn ($role) => $role
                        ->where('nama_role', 'Anggota'))))
            ->orderBy('nama')
            ->get();
    }
}
