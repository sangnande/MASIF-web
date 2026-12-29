<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

#[Fillable(['id_user', 'id_role', 'id_periode', 'tanggal_mulai', 'tanggal_berakhir', 'status'])]
/**
 * @property int $id_user_role
 * @property int $id_user
 * @property int $id_role
 * @property int|null $id_periode
 * @property string $status
 * @property Role|null $role
 * @property User|null $user
 */
class UserRole extends Pivot
{
    protected $table = 'user_roles';

    protected $primaryKey = 'id_user_role';

    public $incrementing = true;

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'tanggal_berakhir' => 'date',
        ];
    }

    /** @param Builder<UserRole> $query
     * @return Builder<UserRole>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query
            ->where('status', 'aktif')
            ->whereDate('tanggal_mulai', '<=', today())
            ->where(function (Builder $query): void {
                $query->whereNull('tanggal_berakhir')
                    ->orWhereDate('tanggal_berakhir', '>=', today());
            });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'id_role', 'id_role');
    }

    public function periode(): BelongsTo
    {
        return $this->belongsTo(Periode::class, 'id_periode', 'id_periode');
    }
}
