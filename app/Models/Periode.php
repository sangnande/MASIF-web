<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;

class Periode extends Model
{
    protected $primaryKey = 'id_periode';
    protected $fillable = ['nama_periode', 'tanggal_mulai', 'tanggal_selesai', 'status'];
    protected $casts = ['tanggal_mulai' => 'date', 'tanggal_selesai' => 'date'];

    protected static function booted(): void
    {
        static::saving(function (Periode $periode): void {
            if ($periode->status !== 'aktif') {
                return;
            }

            $query = static::query()->where('status', 'aktif');

            if ($periode->exists) {
                $query->where($periode->getKeyName(), '!=', $periode->getKey());
            }

            if ($query->exists()) {
                throw ValidationException::withMessages([
                    'status' => 'Sudah ada periode aktif lain.',
                ]);
            }
        });
    }

    public function divisis()
    {
        return $this->hasMany(Divisi::class, 'id_periode', 'id_periode');
    }

    public function jabatans()
    {
        return $this->hasMany(Jabatan::class, 'id_periode', 'id_periode');
    }

    public function keanggotaans()
    {
        return $this->hasMany(Keanggotaan::class, 'id_periode', 'id_periode');
    }
}