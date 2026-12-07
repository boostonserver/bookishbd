<?php

namespace Modules\Customer\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CustomerResetPasswordNotification extends Notification
{
    use Queueable;

    public function __construct(public readonly string $token)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $url = route('customer.password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ]);

        $appName = config('mail.from.name') ?: config('app.name', 'Granthobazar');

        return (new MailMessage)
            ->subject("🔐 পাসওয়ার্ড রিসেট লিংক - {$appName}")
            ->greeting("আসসালামু আলাইকুম, " . ($notifiable->name ?: 'সম্মানিত গ্রাহক') . "!")
            ->line("আপনার {$appName} অ্যাকাউন্টের পাসওয়ার্ড রিসেট করার জন্য একটি অনুরোধ পেয়েছি।")
            ->action('পাসওয়ার্ড রিসেট করুন', $url)
            ->line('এই পাসওয়ার্ড রিসেট লিংকটির মেয়াদ আগামী ৬০ মিনিট পর্যন্ত কার্যকর থাকবে।')
            ->line('আপনি যদি পাসওয়ার্ড পরিবর্তনের কোনো অনুরোধ না করে থাকেন, তবে কোনো পদক্ষেপ নেয়ার প্রয়োজন নেই।')
            ->salutation("ধন্যবাদ,\n{$appName} টিম");
    }
}
