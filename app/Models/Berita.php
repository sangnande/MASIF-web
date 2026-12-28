<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'judul',
    'ringkasan',
    'isi',
    'link_instagram',
    'foto',
    'tanggal_terbit',
    'status',
    'created_by',
    'updated_by',
])]
class Berita extends Model
{
    use SoftDeletes;

    public const STATUS = [
        'draft' => 'Draft',
        'terbit' => 'Terbit',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_terbit' => 'date',
        ];
    }

    /** Hanya berita yang sudah terbit (dipakai halaman publik). */
    public function scopeTerbit(Builder $query): Builder
    {
        return $query->where('status', 'terbit');
    }

    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function pengubah(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
