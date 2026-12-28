<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;

class Absensi extends Model
{
    protected $primaryKey = 'id_absensi';
    protected $fillable = ['id_sesi', 'id_anggota', 'id_user_pencatat', 'waktu_absensi', 'status_kehadiran'];
    protected $casts = ['waktu_absensi' => 'datetime'];

    protected static function booted(): void
    {
        static::creating(function (Absensi $absensi) {
            if ($absensi->anggota?->status_anggota !== 'aktif') {
                throw ValidationException::withMessages(['id_anggota' => 'Hanya anggota aktif.']);
            }
        });
    }

    public function sesi()
    {
        return $this->belongsTo(SesiAbsensi::class, 'id_sesi', 'id_sesi');
    }

    public function anggota()
    {
        return $this->belongsTo(Anggota::class, 'id_anggota', 'id_anggota');
    }
}