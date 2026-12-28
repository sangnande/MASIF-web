<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransaksiKeuangan extends Model
{
    protected $table = 'transaksi_keuangans';

    protected $fillable = [
        'anggaran_id',
        'tanggal_transaksi',
        'jenis_transaksi',
        'jumlah',
        'deskripsi',
        'status',
        'recorded_by',
        'alasan_pembatalan',
        'cancelled_at',
        'cancelled_by',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_transaksi' => 'date',
            'jumlah' => 'decimal:2',
            'cancelled_at' => 'datetime',
        ];
    }

    public function anggaran(): BelongsTo
    {
        return $this->belongsTo(Anggaran::class, 'anggaran_id');
    }

    public function pencatat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    public function pembatal(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cancelled_by');
    }
}
