<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IuranKasPembayaran extends Model
{
    protected $table = 'iuran_kas_pembayarans';

    protected $fillable = [
        'iuran_kas_id',
        'transaksi_keuangan_id',
        'idempotency_key',
        'tanggal_pembayaran',
        'jumlah_bayar',
        'metode_pembayaran',
        'keterangan',
        'recorded_by',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pembayaran' => 'date',
            'jumlah_bayar' => 'decimal:2',
        ];
    }

    public function iuranKas(): BelongsTo
    {
        return $this->belongsTo(IuranKas::class, 'iuran_kas_id');
    }

    public function transaksiKeuangan(): BelongsTo
    {
        return $this->belongsTo(TransaksiKeuangan::class, 'transaksi_keuangan_id');
    }

    public function pencatat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
