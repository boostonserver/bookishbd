<?php

declare(strict_types=1);

namespace App\Mail;

use App\Models\SupportTicket;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class TicketCreatedAdminMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly SupportTicket $ticket
    ) {}

    public function build(): self
    {
        return $this->subject('[Granthobazar Support] New Ticket: ' . $this->ticket->ticket_number . ' - ' . $this->ticket->subject)
            ->view('emails.tickets.created-admin');
    }
}
