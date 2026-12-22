<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nama_role', 'jenis_role', 'deskripsi'])]
/**
 * @property int $id_role
 * @property string $nama_role
 * @property string $jenis_role
 * @property string|null $deskripsi
 */
class Role extends Model
{
    protected $primaryKey = 'id_role';

    public function userRoles(): HasMany
    {
        return $this->hasMany(UserRole::class, 'id_role', 'id_role');
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'user_roles', 'id_role', 'id_user')
            ->withPivot(['id_user_role', 'id_periode', 'tanggal_mulai', 'tanggal_berakhir', 'status'])
            ->withTimestamps();
    }

    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class, 'role_permissions', 'id_role', 'id_permission');
    }
}
