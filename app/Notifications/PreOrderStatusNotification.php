<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Enums\PreOrderStatus;
use Carbon\CarbonInterface;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;

final class PreOrderStatusNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        private readonly string $productName,
        private readonly PreOrderStatus|string $status,
        private readonly ?CarbonInterface $expectedReleaseAt,
        private readonly string $orderNumber,
    ) {
        $this->onQueue('notifications');
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $statusLabel = $this->status instanceof PreOrderStatus
            ? $this->status->label()
            : Str::headline($this->status);

        $message = (new MailMessage())
            ->subject("Pre-order update: {$this->productName}")
            ->greeting('Pre-order update')
            ->line("Order: {$this->orderNumber}")
            ->line("Product: {$this->productName}")
            ->line('Status: '.$statusLabel);

        if ($this->expectedReleaseAt !== null) {
            $message->line('Expected release: '.$this->expectedReleaseAt->format('d M Y'));
        }

        return $message->line('Thank you for your order.');
    }
}
