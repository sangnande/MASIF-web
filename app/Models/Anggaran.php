<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Anggaran extends Model
{
    use SoftDeletes;

    protected $table = 'anggarans';

    protected $fillable = [
        'sumber_dana',
        'jumlah_anggaran',
        'tahun_anggaran',
        'keterangan',
        'status',
        'alasan_pembatalan',
        'cancelled_at',
        'cancelled_by',
    ];

    protected function casts(): array
    {
        return [
            'jumlah_anggaran' => 'decimal:2',
            'tahun_anggaran' => 'integer',
            'cancelled_at' => 'datetime',
        ];
    }

    public function transaksiKeuangans(): HasMany
    {
        return $this->hasMany(TransaksiKeuangan::class, 'anggaran_id');
    }
}