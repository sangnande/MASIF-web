<?php

namespace App\Models;

use App\Contracts\AuditLogWriter;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;

class Anggota extends Model
{
    protected $primaryKey = 'id_anggota';
    protected $fillable = ['id_user', 'nama', 'nim', 'no_hp', 'alamat', 'status_anggota'];

    protected static function booted(): void
    {
        static::saving(function (Anggota $anggota) {
            if ($anggota->user?->isPembina()) {
                throw ValidationException::withMessages(['id_user' => 'Pembina bukan Anggota.']);
            }
        });

        static::created(fn (Anggota $a) => app(AuditLogWriter::class)->record('anggota.created', [
            'actor_user_id' => auth()->id(), 'entity_type' => Anggota::class, 'entity_id' => $a->id_anggota,
        ]));

        static::updated(fn (Anggota $a) => app(AuditLogWriter::class)->record('anggota.updated', [
            'actor_user_id' => auth()->id(), 'entity_type' => Anggota::class, 'entity_id' => $a->id_anggota,
            'kolom_diubah' => array_keys($a->getChanges()),
        ]));
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function keanggotaans()
    {
        return $this->hasMany(Keanggotaan::class, 'id_anggota', 'id_anggota');
    }

    public function poins()
    {
        return $this->hasMany(Poin::class, 'id_anggota', 'id_anggota');
    }
}
