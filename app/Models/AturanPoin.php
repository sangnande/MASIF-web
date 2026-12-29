<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AturanPoin extends Model
{
        use \App\Models\Concerns\DicatatAudit;
    protected $primaryKey = 'id_aturan_poin';
    protected $fillable = ['id_periode', 'id_program', 'nama_aturan', 'jenis_kegiatan', 'jenis_poin', 'jenis_penerima', 'nilai_poin', 'keterangan', 'status'];

    public function periode()
    {
        return $this->belongsTo(Periode::class, 'id_periode', 'id_periode');
    }
}