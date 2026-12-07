<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\TicketCategory;
use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class SupportTicket extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'support_tickets';

    protected $fillable = [
        'ticket_number',
        'user_type',
        'user_id',
        'publisher_id',
        'assigned_to_admin_id',
        'category',
        'priority',
        'status',
        'subject',
        'last_replied_at',
        'last_replied_by_type',
        'resolved_at',
        'closed_at',
    ];

    protected $casts = [
        'category' => TicketCategory::class,
        'priority' => TicketPriority::class,
        'status' => TicketStatus::class,
        'last_replied_at' => 'datetime',
        'resolved_at' => 'datetime',
        'closed_at' => 'datetime',
    ];

    public static function generateTicketNumber(): string
    {
        return 'TKT-' . date('Ym') . '-' . str_pad((string) (static::whereYear('created_at', date('Y'))->whereMonth('created_at', date('m'))->count() + 1), 4, '0', STR_PAD_LEFT);
    }

    public function publisher(): BelongsTo
    {
        return $this->belongsTo(Publisher::class);
    }

    public function assignedAdmin(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'assigned_to_admin_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(SupportTicketMessage::class, 'ticket_id')->orderBy('created_at', 'asc');
    }

    public function publicMessages(): HasMany
    {
        return $this->hasMany(SupportTicketMessage::class, 'ticket_id')->where('is_internal_note', false)->orderBy('created_at', 'asc');
    }

    public function scopeForPublisher(Builder $query, int $publisherId): Builder
    {
        return $query->where('publisher_id', $publisherId);
    }

    public function scopeOpen(Builder $query): Builder
    {
        return $query->whereIn('status', [TicketStatus::Open, TicketStatus::InProgress, TicketStatus::WaitingReply]);
    }

    public function scopeResolved(Builder $query): Builder
    {
        return $query->whereIn('status', [TicketStatus::Resolved, TicketStatus::Closed]);
    }
}
