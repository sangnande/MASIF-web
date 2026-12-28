<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Periode extends Model
{
    protected $primaryKey = 'id_periode';
    protected $fillable = ['nama_periode', 'tanggal_mulai', 'tanggal_selesai', 'status'];
    protected $casts = ['tanggal_mulai' => 'date', 'tanggal_selesai' => 'date'];

    public function divisis()
    {
        return $this->hasMany(Divisi::class, 'id_periode', 'id_periode');
    }

    public function jabatans()
    {
        return $this->hasMany(Jabatan::class, 'id_periode', 'id_periode');
    }
}