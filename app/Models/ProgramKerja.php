<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'nama',
    'deskripsi',
    'jenis_kegiatan',
    'tanggal_mulai',
    'tanggal_selesai',
    'status',
    'status_proposal',
    'status_lpj',
    'tampil_publik',
    'created_by',
    'updated_by',
])]
class ProgramKerja extends Model
{
    use SoftDeletes;

    // Nilai status sementara (menunggu persetujuan: DEC-04 dan DEC-08)
    public const STATUS = [
        'direncanakan' => 'Direncanakan',
        'berjalan' => 'Berjalan',
        'terlaksana' => 'Terlaksana',
    ];

    public const STATUS_ADMINISTRASI = [
        'belum_selesai' => 'Belum Selesai',
        'selesai' => 'Selesai',
    ];

    // Jenis kegiatan: umum (terbuka untuk pihak luar) atau internal (khusus anggota)
    public const JENIS_KEGIATAN = [
        'umum' => 'Umum',
        'internal' => 'Internal',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
            'tampil_publik' => 'boolean',
        ];
    }

    /**
     * Hanya proker yang boleh tampil di website publik:
     * berstatus terlaksana DAN ditandai tampil_publik.
     */
    public function scopeTampilPublik(Builder $query): Builder
    {
        return $query
            ->where('status', 'terlaksana')
            ->where('tampil_publik', true);
    }

    /** Pengguna yang membuat data (tabel users milik Kelompok 2). */
    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /** Pengguna yang terakhir mengubah data. */
    public function pengubah(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
