<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;

class Keanggotaan extends Model
{
        use \App\Models\Concerns\DicatatAudit;
    protected $primaryKey = 'id_keanggotaan';
    protected $fillable = ['id_anggota', 'id_periode', 'id_divisi', 'id_jabatan', 'tanggal_mulai', 'tanggal_selesai', 'status'];
    protected $casts = ['tanggal_mulai' => 'date', 'tanggal_selesai' => 'date'];

    protected static function booted(): void
    {
        static::saving(function (Keanggotaan $k) {
            if ($k->divisi?->id_periode != $k->id_periode || $k->jabatan?->id_periode != $k->id_periode) {
                throw ValidationException::withMessages(['id_periode' => 'Divisi dan jabatan harus dari periode yang sama.']);
            }
        });
    }

    public function anggota()
    {
        return $this->belongsTo(Anggota::class, 'id_anggota', 'id_anggota');
    }

    public function periode()
    {
        return $this->belongsTo(Periode::class, 'id_periode', 'id_periode');
    }

    public function divisi()
    {
        return $this->belongsTo(Divisi::class, 'id_divisi', 'id_divisi');
    }

    public function jabatan()
    {
        return $this->belongsTo(Jabatan::class, 'id_jabatan', 'id_jabatan');
    }
}