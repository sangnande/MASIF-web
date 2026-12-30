<?php

namespace App\Services;

use App\Contracts\AuditLogWriter;
use App\Models\Role;
use App\Models\Periode;
use App\Models\User;
use App\Models\UserRole;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class RoleAssignmentService
{
    public function __construct(
        private readonly AuditLogWriter $auditLog,
        private readonly AnggotaAccountService $anggotaAccountService,
    ) {}

    public function assign(User $user, Role $role, ?int $periodId = null, ?string $startDate = null): UserRole
    {
        $cacheOwner = $user;

        return DB::transaction(function () use ($user, $cacheOwner, $role, $periodId, $startDate): UserRole {
            $this->validatePeriod($periodId);

            $user = User::query()->lockForUpdate()->findOrFail($user->getKey());
            $basicRoleCount = UserRole::query()
                ->where('id_user', $user->getKey())
                ->active()
                ->whereHas('role', fn ($query) => $query->where('jenis_role', 'dasar'))
                ->count();

            if ($role->jenis_role === 'admin' && $basicRoleCount !== 1) {
                throw ValidationException::withMessages([
                    'role' => 'User harus memiliki tepat satu role dasar aktif sebelum diberikan role admin.',
                ]);
            }

            /** @var Collection<int, UserRole> $activeInCategory */
            $activeInCategory = UserRole::query()
                ->where('id_user', $user->getKey())
                ->active()
                ->whereHas('role', fn ($query) => $query->where('jenis_role', $role->jenis_role))
                ->get();

            if ($activeInCategory->count() > 1) {
                throw ValidationException::withMessages([
                    'role' => 'User memiliki lebih dari satu role aktif pada jenis yang sama; perbaiki penugasan terlebih dahulu.',
                ]);
            }

            if ($activeInCategory->contains(fn (UserRole $assignment) => (int) $assignment->id_role === (int) $role->getKey())) {
                if ($role->nama_role === 'Anggota') {
                    $this->anggotaAccountService->ensureForUser($user);
                }

                return $activeInCategory->first(fn (UserRole $assignment) => (int) $assignment->id_role === (int) $role->getKey());
            }

            if ($activeInCategory->isNotEmpty()) {
                $kind = $role->jenis_role === 'dasar' ? 'dasar' : 'admin';
                throw ValidationException::withMessages([
                    'role' => "User sudah memiliki role {$kind} aktif. Gunakan changeRole untuk menggantinya.",
                ]);
            }

            $assignment = $user->userRoles()->create([
                'id_role' => $role->getKey(),
                'id_periode' => $periodId,
                'tanggal_mulai' => $this->resolveStartDate($role, $startDate),
                'status' => 'aktif',
            ]);

            $user->clearPermissionsCache();
            $cacheOwner->clearPermissionsCache();
            if ($role->nama_role === 'Anggota') {
                $this->anggotaAccountService->ensureForUser($user);
            }
            DB::afterCommit(fn () => $this->auditLog->record('role.assigned', [
                'actor_user_id' => auth()->id(),
                'target_user_id' => $user->getKey(),
                'role_id' => $role->getKey(),
            ]));

            return $assignment;
        });
    }

    public function changeRole(User $user, Role $role, ?int $periodId = null, ?string $startDate = null): UserRole
    {
        $cacheOwner = $user;

        return DB::transaction(function () use ($user, $cacheOwner, $role, $periodId, $startDate): UserRole {
            $this->validatePeriod($periodId);

            $user = User::query()->lockForUpdate()->findOrFail($user->getKey());
            if ($role->jenis_role === 'admin' && UserRole::query()->where('id_user', $user->getKey())->active()->whereHas('role', fn ($query) => $query->where('jenis_role', 'dasar'))->count() !== 1) {
                throw ValidationException::withMessages([
                    'role' => 'User harus memiliki tepat satu role dasar aktif sebelum diberikan role admin.',
                ]);
            }

            /** @var Collection<int, UserRole> $previous */
            $previous = UserRole::query()
                ->where('id_user', $user->getKey())
                ->active()
                ->whereHas('role', fn ($query) => $query->where('jenis_role', $role->jenis_role))
                ->get();

            foreach ($previous as $assignment) {
                $assignment->update([
                    'status' => 'nonaktif',
                    'tanggal_berakhir' => today()->toDateString(),
                ]);
            }

            $assignment = $user->userRoles()->create([
                'id_role' => $role->getKey(),
                'id_periode' => $periodId,
                'tanggal_mulai' => $this->resolveStartDate($role, $startDate),
                'status' => 'aktif',
            ]);

            $user->clearPermissionsCache();
            $cacheOwner->clearPermissionsCache();
            if ($role->nama_role === 'Anggota') {
                $this->anggotaAccountService->ensureForUser($user);
            }
            DB::afterCommit(fn () => $this->auditLog->record('role.changed', [
                'actor_user_id' => auth()->id(),
                'target_user_id' => $user->getKey(),
                'previous_role_ids' => $previous->pluck('id_role')->all(),
                'new_role_id' => $role->getKey(),
            ]));

            return $assignment;
        });
    }

    public function revoke(User $user, UserRole $assignment): void
    {
        $cacheOwner = $user;

        DB::transaction(function () use ($user, $cacheOwner, $assignment): void {
            $user = User::query()->lockForUpdate()->findOrFail($user->getKey());
            $assignment = UserRole::query()
                ->where('id_user', $user->getKey())
                ->with('role')
                ->findOrFail($assignment->getKey());

            if ($assignment->role?->jenis_role === 'dasar') {
                throw ValidationException::withMessages([
                    'role' => 'Role dasar tidak dapat dicabut tanpa menetapkan role dasar pengganti.',
                ]);
            }

            $assignment->update([
                'status' => 'nonaktif',
                'tanggal_berakhir' => today()->toDateString(),
            ]);
            $user->clearPermissionsCache();
            $cacheOwner->clearPermissionsCache();

            DB::afterCommit(fn () => $this->auditLog->record('role.revoked', [
                'actor_user_id' => auth()->id(),
                'target_user_id' => $user->getKey(),
                'role_id' => $assignment->id_role,
            ]));
        });
    }

    private function resolveStartDate(Role $role, ?string $startDate): string
    {
        $date = $startDate ?? today()->toDateString();
        $rules = ['tanggal_mulai' => ['required', 'date']];

        if ($role->jenis_role === 'dasar') {
            $rules['tanggal_mulai'][] = 'before_or_equal:today';
        }

        Validator::make(['tanggal_mulai' => $date], $rules)->validate();

        return $date;
    }

    private function validatePeriod(?int $periodId): void
    {
        if ($periodId === null) {
            return;
        }

        if (! Periode::query()->whereKey($periodId)->exists()) {
            throw ValidationException::withMessages([
                'id_periode' => 'Periode yang dipilih tidak ditemukan.',
            ]);
        }
    }
}
