<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\Storefront\IndexOfferRequest;
use App\Models\Offer;
use App\Services\Offer\StorefrontOfferService;
use Illuminate\Contracts\View\View;

final class OfferController extends Controller
{
    public function __construct(
        private readonly StorefrontOfferService $offers
    ) {}

    public function index(IndexOfferRequest $request): View
    {
        return view('offers.index', [
            'offers' => $this->offers->paginate(
                $request->kind(),
                $request->perPage()
            ),
            'selectedKind' => $request->kind(),
            'perPage' => $request->perPage(),
        ]);
    }

    public function show(Offer $offer): View|\Illuminate\Http\RedirectResponse
    {
        if ($offer->kind === \App\Enums\OfferKind::Publisher) {
            return redirect()->route('offers.publishers.show', $offer->slug);
        }

        return view('offers.show', $this->offers->details($offer));
    }
}
