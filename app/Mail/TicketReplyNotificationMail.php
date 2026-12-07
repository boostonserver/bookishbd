<?php

declare(strict_types=1);

namespace App\Mail;

use App\Models\SupportTicket;
use App\Models\SupportTicketMessage;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class TicketReplyNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly SupportTicket $ticket,
        public readonly SupportTicketMessage $ticketMessage,
        public readonly string $recipientType = 'admin'
    ) {}

    public function build(): self
    {
        $subjectPrefix = $this->recipientType === 'admin'
            ? '[Granthobazar Staff] New Reply on Ticket #' . $this->ticket->ticket_number
            : '????? ??????? ????? #' . $this->ticket->ticket_number . '-? ???? ????? ????? ?????';

        return $this->subject($subjectPrefix)
            ->view('emails.tickets.reply');
    }
}
