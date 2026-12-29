<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SesiAbsensi extends Model
{
    protected $primaryKey = 'id_sesi';
    protected $fillable = ['id_program', 'id_periode', 'id_user_pembuat', 'nama_sesi', 'jenis_kegiatan', 'tanggal', 'keterangan', 'status'];
    protected $casts = ['tanggal' => 'date'];

    public function pembuat()
    {
        return $this->belongsTo(User::class, 'id_user_pembuat');
    }

    public function periode()
    {
        return $this->belongsTo(Periode::class, 'id_periode', 'id_periode');
    }

    public function absensis()
    {
        return $this->hasMany(Absensi::class, 'id_sesi', 'id_sesi');
    }
}