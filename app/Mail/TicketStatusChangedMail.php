<?php

declare(strict_types=1);

namespace App\Mail;

use App\Models\SupportTicket;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class TicketStatusChangedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly SupportTicket $ticket
    ) {}

    public function build(): self
    {
        return $this->subject('????? ??????? ????? #' . $this->ticket->ticket_number . '-?? ????????? ?????: ' . $this->ticket->status->label())
            ->view('emails.tickets.status-changed');
    }
}
