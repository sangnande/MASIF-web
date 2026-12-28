<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Support\AuditLogPresenter;

class AuditLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'actor_user_id',
        'action',
        'entity_type',
        'entity_id',
        'before',
        'after',
        'context',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'before' => 'array',
            'after' => 'array',
            'context' => 'array',
            'created_at' => 'datetime',
        ];
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_user_id');
    }

    public function getBeforeDisplayAttribute(): string
    {
        return app(AuditLogPresenter::class)
            ->snapshot($this->before, $this->action, 'before');
    }

    public function getAfterDisplayAttribute(): string
    {
        return app(AuditLogPresenter::class)
            ->snapshot($this->after, $this->action, 'after');
    }

    public function getContextDisplayAttribute(): string
    {
        return app(AuditLogPresenter::class)->context($this->context);
    }
}
