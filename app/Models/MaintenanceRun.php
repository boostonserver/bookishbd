<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

final class MaintenanceRun extends Model
{
    protected $fillable = [
        'public_id',
        'admin_id',
        'command_key',
        'command_label',
        'display_command',
        'status',
        'exit_code',
        'output',
        'started_at',
        'finished_at',
        'duration_ms',
        'ip_address',
        'user_agent',
    ];

    protected function casts(): array
    {
        return [
            'exit_code' => 'integer',
            'started_at' => 'immutable_datetime',
            'finished_at' => 'immutable_datetime',
            'duration_ms' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (MaintenanceRun $run): void {
            $run->public_id ??= (string) Str::ulid();
        });
    }

    public function getRouteKeyName(): string
    {
        return 'public_id';
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(Admin::class)->withTrashed();
    }
}
