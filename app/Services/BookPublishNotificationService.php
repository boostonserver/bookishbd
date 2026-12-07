<?php

declare(strict_types=1);

namespace App\Services;

use App\Mail\NewBookPublishedMail;
use App\Models\Customer;
use App\Models\Product;
use App\Notifications\NewBookPublishedNotification;
use Illuminate\Support\Facades\Log;
use Throwable;

class BookPublishNotificationService
{
    /**
     * Dispatch multi-channel notifications (Database alert & Safe SMTP email) to all followers of
     * the product's authors and publisher.
     */
    public static function notifyFollowers(Product $product): void
    {
        try {
            // Load relations if not loaded
            $product->loadMissing(['authors', 'publisher']);

            $followersMap = []; // [customer_id => ['customer' => Customer, 'source_type' => string, 'source_name' => string]]

            // 1. Collect followers of Authors
            foreach ($product->authors as $author) {
                $followers = $author->followers()->get();
                foreach ($followers as $follower) {
                    if (!isset($followersMap[$follower->id])) {
                        $followersMap[$follower->id] = [
                            'customer' => $follower,
                            'source_type' => 'author',
                            'source_name' => $author->name_bn ?: $author->name,
                        ];
                    }
                }
            }

            // 2. Collect followers of Publisher
            if ($product->publisher) {
                $pubFollowers = $product->publisher->followers()->get();
                foreach ($pubFollowers as $follower) {
                    if (!isset($followersMap[$follower->id])) {
                        $followersMap[$follower->id] = [
                            'customer' => $follower,
                            'source_type' => 'publisher',
                            'source_name' => $product->publisher->name,
                        ];
                    }
                }
            }

            if (empty($followersMap)) {
                Log::info("[BookPublishNotificationService] No followers found for Product #{$product->id} ({$product->name}).");
                return;
            }

            Log::info("[BookPublishNotificationService] Notifying " . count($followersMap) . " followers for Product #{$product->id} ({$product->name}).");

            foreach ($followersMap as $data) {
                /** @var Customer $customer */
                $customer = $data['customer'];
                $sourceType = $data['source_type'];
                $sourceName = $data['source_name'];

                // 1. In-app database notification
                try {
                    $customer->notify(new NewBookPublishedNotification($product, $sourceType, $sourceName));
                } catch (Throwable $e) {
                    Log::warning("[BookPublishNotificationService] Database notification failed for customer #{$customer->id}: " . $e->getMessage());
                }

                // 2. Safe SMTP Email notification
                if (!empty($customer->email)) {
                    SafeMailService::send($customer->email, new NewBookPublishedMail($product, $customer, $sourceType, $sourceName));
                }
            }
        } catch (Throwable $e) {
            Log::warning("[BookPublishNotificationService] Notification dispatch encountered an issue: " . $e->getMessage());
        }
    }
}

