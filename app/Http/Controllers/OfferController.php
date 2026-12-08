<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\Storefront\IndexOfferRequest;
use App\Models\Offer;
use App\Services\Offer\StorefrontOfferService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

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

    public function show(Request $request, Offer $offer): View|\Illuminate\Http\RedirectResponse
    {
        if ($offer->kind === \App\Enums\OfferKind::Publisher) {
            return redirect()->route('offers.publishers.show', $offer->slug);
        }

        $filters = [
            'search' => trim((string) $request->input('search', '')),
            'category' => trim((string) $request->input('category', '')),
            'author' => trim((string) $request->input('author', '')),
            'publisher' => trim((string) $request->input('publisher', '')),
            'min_price' => $request->filled('min_price') && is_numeric($request->input('min_price')) ? (float) $request->input('min_price') : null,
            'max_price' => $request->filled('max_price') && is_numeric($request->input('max_price')) ? (float) $request->input('max_price') : null,
            'stock' => $request->input('stock'),
            'sort' => (string) $request->input('sort', 'best_selling'),
        ];

        $perPage = (int) $request->input('per_page', 24);

        return view('offers.show', $this->offers->details($offer, $perPage, $filters));
    }
}
