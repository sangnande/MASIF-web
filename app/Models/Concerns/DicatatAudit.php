<?php

namespace App\Models\Concerns;

use App\Contracts\AuditLogWriter;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

trait DicatatAudit
{
    protected static function bootDicatatAudit(): void
    {
        static::created(fn (Model $m) => self::tulisAudit($m, 'created', null, $m->getAttributes()));

        static::updated(function (Model $m) {
            $after = $m->getChanges();
            unset($after['updated_at']);
            if (! $after) {
                return;
            }

            $before = [];
            foreach (array_keys($after) as $kolom) {
                $before[$kolom] = $m->getRawOriginal($kolom);
            }

            self::tulisAudit($m, 'updated', $before, $after);
        });
    }

    private static function tulisAudit(Model $m, string $aksi, ?array $before, array $after): void
    {
        app(AuditLogWriter::class)->record(Str::snake(class_basename($m)).'.'.$aksi, [
            'actor_user_id' => auth()->id(),
            'entity_type' => $m::class,
            'entity_id' => $m->getKey(),
            'before' => $before,
            'after' => $after,
        ]);
    }
}
