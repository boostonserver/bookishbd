<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Author;
use App\Models\Customer;
use App\Models\Publisher;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FollowController extends Controller
{
    /**
     * Toggle follow status for an Author.
     */
    public function toggleAuthor(Request $request, Author $author): JsonResponse
    {
        /** @var Customer|null $customer */
        $customer = Auth::guard('customer')->user();

        if (!$customer) {
            return response()->json([
                'status' => 'unauthenticated',
                'message' => 'লেখককে ফলো করতে দয়া করে কাস্টমার একাউন্টে লগইন করুন।',
                'login_url' => route('customer.login'),
            ], 401);
        }

        $isFollowing = $customer->toggleFollow($author);
        $count = $author->followersCount();
        $name = $author->name_bn ?: $author->name;

        return response()->json([
            'status' => 'success',
            'following' => $isFollowing,
            'followers_count' => $count,
            'message' => $isFollowing
                ? "আপনি এখন {$name}-কে অনুসরণ করছেন।"
                : "আপনি {$name}-কে আনফলো করেছেন।",
        ]);
    }

    /**
     * Toggle follow status for a Publisher.
     */
    public function togglePublisher(Request $request, Publisher $publisher): JsonResponse
    {
        /** @var Customer|null $customer */
        $customer = Auth::guard('customer')->user();

        if (!$customer) {
            return response()->json([
                'status' => 'unauthenticated',
                'message' => 'প্রকাশনীকে ফলো করতে দয়া করে কাস্টমার একাউন্টে লগইন করুন।',
                'login_url' => route('customer.login'),
            ], 401);
        }

        $isFollowing = $customer->toggleFollow($publisher);
        $count = $publisher->followersCount();

        return response()->json([
            'status' => 'success',
            'following' => $isFollowing,
            'followers_count' => $count,
            'message' => $isFollowing
                ? "আপনি এখন {$publisher->name}-কে অনুসরণ করছেন।"
                : "আপনি {$publisher->name}-কে আনফলো করেছেন।",
        ]);
    }
}

