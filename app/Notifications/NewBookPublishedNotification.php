<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Mail\NewBookPublishedMail;
use App\Models\Product;
use App\Services\SafeMailService;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewBookPublishedNotification extends Notification
{
    use Queueable;

    public function __construct(
        public readonly Product $product,
        public readonly string $sourceType = 'author',
        public readonly string $sourceName = ''
    ) {
    }

    public function via(object $notifiable): array
    {
        // Database channel is always used
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $name = $this->sourceName ?: ($this->sourceType === 'publisher' ? optional($this->product->publisher)->name : optional($this->product->authors->first())->name);

        return [
            'type' => 'new_book_published',
            'product_id' => $this->product->id,
            'product_name' => $this->product->name,
            'product_slug' => $this->product->slug,
            'product_image' => $this->product->primary_image_url,
            'price' => (float) ($this->product->price ?? $this->product->regular_price ?? 0),
            'source_type' => $this->sourceType,
            'source_name' => $name,
            'title' => "নতুন বই: {$this->product->name}",
            'message' => "আপনার পছন্দের {$name} এর নতুন বই '{$this->product->name}' গ্রন্থবাজারে প্রকাশিত হয়েছে!",
            'url' => route('products.show', $this->product->slug),
            'published_at' => now()->toIso8601String(),
        ];
    }
}

