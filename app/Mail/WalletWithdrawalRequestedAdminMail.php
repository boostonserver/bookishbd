<?php

declare(strict_types=1);

namespace App\Mail;

use App\Models\CustomerWalletWithdrawal;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class WalletWithdrawalRequestedAdminMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly CustomerWalletWithdrawal $withdrawal
    ) {}

    public function build(): self
    {
        $amountFormatted = number_format((float) $this->withdrawal->amount, 2);
        $subject = "[Granthobazar Wallet] New Withdrawal Request: ৳{$amountFormatted} by {$this->withdrawal->customer->name}";

        return $this->subject($subject)
            ->view('emails.wallet.withdrawal-requested-admin');
    }
}
