<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class IuranKas extends Model
{
    protected $table = 'iuran_kas';

    protected $fillable = [
        'user_id',
        'bulan',
        'tahun',
        'jumlah_tagihan',
        'total_dibayar',
        'status',
        'keterangan',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'bulan' => 'integer',
            'tahun' => 'integer',
            'jumlah_tagihan' => 'decimal:2',
            'total_dibayar' => 'decimal:2',
        ];
    }

    public function anggota(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function pembayarans(): HasMany
    {
        return $this->hasMany(IuranKasPembayaran::class, 'iuran_kas_id');
    }

    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
