<?php

declare(strict_types=1);

namespace Modules\Customer\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Author;
use App\Models\Customer;
use App\Models\Publisher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use RealRashid\SweetAlert\Facades\Alert;

class FollowingController extends Controller
{
    public function index(Request $request): View
    {
        /** @var Customer $customer */
        $customer = Auth::guard('customer')->user();

        $authors = $customer->followedAuthors()
            ->withCount('products')
            ->latest('customer_follows.created_at')
            ->paginate(12, ['*'], 'authors_page');

        $publishers = $customer->followedPublishers()
            ->withCount('products')
            ->latest('customer_follows.created_at')
            ->paginate(12, ['*'], 'publishers_page');

        $notifications = $customer->notifications()
            ->latest()
            ->take(20)
            ->get();

        return view('customer::following.index', compact('customer', 'authors', 'publishers', 'notifications'));
    }

    public function unfollowAuthor(Author $author): RedirectResponse
    {
        /** @var Customer $customer */
        $customer = Auth::guard('customer')->user();
        $customer->unfollow($author);

        $name = $author->name_bn ?: $author->name;
        Alert::success('আনফলো করা হয়েছে', "আপনি {$name}-কে আনফলো করেছেন।");

        return back();
    }

    public function unfollowPublisher(Publisher $publisher): RedirectResponse
    {
        /** @var Customer $customer */
        $customer = Auth::guard('customer')->user();
        $customer->unfollow($publisher);

        Alert::success('আনফলো করা হয়েছে', "আপনি {$publisher->name}-কে আনফলো করেছেন।");

        return back();
    }
}

