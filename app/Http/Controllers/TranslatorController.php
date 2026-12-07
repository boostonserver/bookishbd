<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Author;
use App\Models\Category;
use App\Models\Product;
use App\Models\Publisher;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

final class TranslatorController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('search', ''));

        $translators = Author::query()
            ->active()
            ->whereHas('translatedProducts', static fn ($query) => $query->published())
            ->withCount([
                'translatedProducts as published_products_count' => static fn ($query) => $query->published(),
            ])
            ->search($search)
            ->orderByDesc('published_products_count')
            ->orderByRaw('COALESCE(name_bn, name)')
            ->paginate(24)
            ->withQueryString();

        return view('translators.index', compact('translators', 'search'));
    }

    public function show(Author $translator, Request $request): \Illuminate\Http\RedirectResponse
    {
        abort_unless($translator->is_active, 404);

        return redirect()->route('authors.show', ['author' => $translator->slug] + $request->query(), 301);
    }
}