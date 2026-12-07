<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Offer;
use App\Services\Offer\StorefrontOfferService;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class PublisherOfferController extends Controller
{
    public function __construct(
        private readonly StorefrontOfferService $offers
    ) {}

    public function index(): View
    {
        return view('offers.publishers', [
            'offers' => $this->offers->publisherOffers(16),
        ]);
    }

    public function show(Request $request, Offer $offer): View
    {
        $filters = [
            'category' => $request->query('category'),
            'min_price' => $request->query('min_price'),
            'max_price' => $request->query('max_price'),
        ];

        return view('offers.publisher-show', $this->offers->publisherOfferDetails($offer, $filters));
    }
}
