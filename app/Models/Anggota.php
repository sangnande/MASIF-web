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
            'actor_user_id' => auth()->id(),
            'entity_type' => Anggota::class,
            'entity_id' => $a->id_anggota,
        ]));

        static::updated(function (Anggota $a) {
            $changes = $a->getChanges();
            unset($changes['updated_at']);
            if ($changes === []) {
                return;
            }

            $before = [];
            foreach (array_keys($changes) as $field) {
                $before[$field] = $a->getOriginal($field);
            }

            app(AuditLogWriter::class)->record('anggota.updated', [
                'actor_user_id' => auth()->id(),
                'entity_type' => Anggota::class,
                'entity_id' => $a->id_anggota,
                'kolom_diubah' => array_keys($changes),
                'before' => $before,
                'after' => $changes,
            ]);
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function keanggotaans()
    {
        return $this->hasMany(Keanggotaan::class, 'id_anggota', 'id_anggota');
    }

    public function absensis()
    {
        return $this->hasMany(Absensi::class, 'id_anggota', 'id_anggota');
    }

    public function poins()
    {
        return $this->hasMany(Poin::class, 'id_anggota', 'id_anggota');
    }
}