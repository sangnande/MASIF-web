<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Collection;

#[Fillable(['name', 'username', 'email', 'password', 'nim', 'angkatan', 'status', 'status_akun', 'email_verified_at'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    private ?Collection $effectivePermissionsCache = null;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function canAccessPanel(Panel $_panel): bool
    {
        return $_panel->getId() === 'login'
            && $this->status_akun === 'aktif'
            && $this->email_verified_at !== null
            && UserRole::query()
                ->where('id_user', $this->getKey())
                ->active()
                ->whereHas('role', fn ($query) => $query->where('jenis_role', 'dasar'))
                ->exists();
    }

    public function userRoles(): HasMany
    {
        return $this->hasMany(UserRole::class, 'id_user');
    }

    public function anggota(): HasOne
    {
        return $this->hasOne(Anggota::class, 'id_user');
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'user_roles', 'id_user', 'id_role')
            ->withPivot(['id_user_role', 'id_periode', 'tanggal_mulai', 'tanggal_berakhir', 'status'])
            ->withTimestamps();
    }

    public function activeRoles(): Collection
    {
        return UserRole::query()
            ->where('id_user', $this->getKey())
            ->active()
            ->with('role.permissions')
            ->get()
            ->pluck('role')
            ->filter()
            ->unique('id_role')
            ->values();
    }

    public function hasRole(string|array $roles): bool
    {
        return $this->hasAnyRole((array) $roles);
    }

    public function hasAnyRole(array $roles): bool
    {
        return UserRole::query()
            ->where('id_user', $this->getKey())
            ->active()
            ->whereHas('role', fn ($query) => $query->whereIn('nama_role', $roles))
            ->exists();
    }

    public function hasPermission(string $kode): bool
    {
        return $this->permissionsEfektif()->has($kode);
    }

    /** @return Collection<string, Permission> */
    public function permissionsEfektif(): Collection
    {
        return $this->effectivePermissionsCache ??= $this->activeRoles()
            ->flatMap(fn (Role $role) => $role->permissions)
            ->unique('id_permission')
            ->keyBy('kode_permission');
    }

    public function clearPermissionsCache(): void
    {
        $this->effectivePermissionsCache = null;
    }

    public function isPembina(): bool
    {
        return $this->hasRole('Pembina');
    }

    public function isSuperAdmin(): bool
    {
        return $this->hasRole('Super Admin');
    }

    public function canViewAnggaran(): bool
    {
        return $this->isSuperAdmin()
            || $this->hasPermission('anggaran.view')
            || $this->activeRoles()->isNotEmpty();
    }

    public function canManageAnggaran(): bool
    {
        return $this->isSuperAdmin()
            || ($this->hasRole('Admin Keuangan') && $this->hasPermission('anggaran.manage'));
    }

    public function canManageIuranKas(): bool
    {
        return $this->isSuperAdmin()
            || ($this->hasRole('Admin Keuangan') && $this->hasPermission('iuran.manage'));
    }

    public function canViewIuranKas(): bool
    {
        if ($this->isSuperAdmin() || $this->canManageIuranKas()) {
            return true;
        }

        if (! $this->hasRole('Anggota') || ! $this->hasPermission('iuran.view')) {
            return false;
        }

        return $this->activeRoles()
            ->where('jenis_role', 'admin')
            ->isEmpty();
    }

    /**
     * Tagihan iuran kas milik anggota.
     */
    public function iuranKas(): HasMany
    {
        return $this->hasMany(IuranKas::class, 'user_id');
    }

    /**
     * Pembayaran iuran kas yang dicatat oleh pengguna.
     */
    public function pembayaranIuranKas(): HasMany
    {
        return $this->hasMany(IuranKasPembayaran::class, 'recorded_by');
    }
}
