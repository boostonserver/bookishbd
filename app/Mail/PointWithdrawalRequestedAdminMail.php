<?php

declare(strict_types=1);

namespace App\Mail;

use App\Models\PointWithdrawal;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PointWithdrawalRequestedAdminMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly PointWithdrawal $withdrawal
    ) {}

    public function build(): self
    {
        $amountFormatted = number_format((float) $this->withdrawal->amount_bdt, 2);
        $subject = "[Granthobazar Points] New Withdrawal Request: ৳{$amountFormatted} by {$this->withdrawal->customer->name}";

        return $this->subject($subject)
            ->view('emails.points.withdrawal-requested-admin');
    }
}
