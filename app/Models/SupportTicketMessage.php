<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SupportTicketMessage extends Model
{
    use HasFactory;

    protected $table = 'support_ticket_messages';

    protected $fillable = [
        'ticket_id',
        'sender_type',
        'sender_id',
        'sender_name',
        'message',
        'attachments',
        'is_internal_note',
    ];

    protected $casts = [
        'attachments' => 'array',
        'is_internal_note' => 'boolean',
    ];

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(SupportTicket::class, 'ticket_id');
    }

    public function getSenderDisplayNameAttribute(): string
    {
        if (!empty($this->sender_name)) {
            return $this->sender_name;
        }

        if ($this->sender_type === 'admin') {
            return 'Support Team (Admin)';
        }

        if ($this->sender_type === 'publisher') {
            return optional($this->ticket->publisher)->name ?? 'Publisher';
        }

        return ucfirst($this->sender_type);
    }
}
