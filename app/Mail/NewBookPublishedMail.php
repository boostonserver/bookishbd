<?php

declare(strict_types=1);

namespace App\Mail;

use App\Models\Customer;
use App\Models\Product;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewBookPublishedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly Product $product,
        public readonly Customer $customer,
        public readonly string $sourceType = 'author', // 'author' or 'publisher'
        public readonly string $sourceName = ''
    ) {
    }

    public function envelope(): Envelope
    {
        $name = $this->sourceName ?: ($this->sourceType === 'publisher' ? optional($this->product->publisher)->name : optional($this->product->authors->first())->name);
        $subject = "📚 নতুন বই প্রকাশিত হয়েছে: {$this->product->name} ({$name})";

        return new Envelope(
            subject: $subject,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.new-book-published',
        );
    }
}

