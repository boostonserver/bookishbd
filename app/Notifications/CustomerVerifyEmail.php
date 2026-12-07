<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\URL;

class CustomerVerifyEmail extends Notification
{
    use Queueable;

    /**
     * Get the notification's delivery channels.
     */
    public function via(mixed $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Build the mail representation of the notification.
     */
    public function toMail(mixed $notifiable): MailMessage
    {
        $verificationUrl = $this->verificationUrl($notifiable);

        return (new MailMessage)
            ->subject('ইমেইল ভেরিফিকেশন | Granthobazar')
            ->greeting('প্রিয় ' . ($notifiable->name ?: 'গ্রাহক') . ',')
            ->line('Granthobazar-এ স্বাগতম! আপনার অ্যাকাউন্টটি সুরক্ষিত ও সক্রিয় করতে অনুগ্রহ করে নিচের বাটনে ক্লিক করে ইমেইল ভেরিফিকেশন সম্পন্ন করুন।')
            ->action('ইমেইল ভেরিফাই করুন', $verificationUrl)
            ->line('বাটনটিতে কাজ না করলে নিচের লিংকটি ব্রাউজারে পেস্ট করুন:')
            ->line($verificationUrl)
            ->line('আপনি যদি এই অ্যাকাউন্টটি তৈরি না করে থাকেন, তবে কোনো পদক্ষেপ নেওয়ার প্রয়োজন নেই।')
            ->salutation("শুভেচ্ছান্তে,\nGranthobazar Team");
    }

    /**
     * Get the verification URL for the given notifiable.
     */
    protected function verificationUrl(mixed $notifiable): string
    {
        return URL::temporarySignedRoute(
            'customer.verification.verify',
            Carbon::now()->addMinutes(Config::get('auth.verification.expire', 60)),
            [
                'id' => $notifiable->getKey(),
                'hash' => sha1($notifiable->getEmailForVerification()),
            ]
        );
    }
}
