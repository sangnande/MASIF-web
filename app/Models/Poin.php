<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Poin extends Model
{
    protected $primaryKey = 'id_poin';
    protected $fillable = ['id_anggota', 'id_aturan_poin', 'id_sesi', 'id_absensi', 'id_user_pencatat', 'tanggal', 'jumlah_poin', 'keterangan'];
    protected $casts = ['tanggal' => 'date'];

    public function anggota()
    {
        return $this->belongsTo(Anggota::class, 'id_anggota', 'id_anggota');
    }
    
    public function aturanPoin()
    {
        return $this->belongsTo(AturanPoin::class, 'id_aturan_poin', 'id_aturan_poin');
    }

    public function sesi()
    {
        return $this->belongsTo(SesiAbsensi::class, 'id_sesi', 'id_sesi');
    }

    public function absensi()
    {
        return $this->belongsTo(Absensi::class, 'id_absensi', 'id_absensi');
    }
}