<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

final class PageController extends Controller
{
    public function show(string $slug): View
    {
        $page = Page::query()
            ->where('slug', $slug)
            ->published()
            ->first();

        if (! $page && in_array($slug, ['terms', 'privacy-policy', 'return-policy'], true)) {
            if (class_exists(\Database\Seeders\PageSeeder::class)) {
                (new \Database\Seeders\PageSeeder())->run();
                $page = Page::query()->where('slug', $slug)->published()->first();
            }
        }

        if (! $page) {
            abort(404);
        }

        $allPolicyPages = Page::query()
            ->where('is_system', true)
            ->published()
            ->get();

        return view('pages.show', compact('page', 'allPolicyPages'));
    }

    public function terms(): View
    {
        return $this->show('terms');
    }

    public function privacy(): View
    {
        return $this->show('privacy-policy');
    }

    public function returns(): View
    {
        return $this->show('return-policy');
    }

    public function policyJson(string $type): JsonResponse
    {
        $slug = match ($type) {
            'terms' => 'terms',
            'privacy' => 'privacy-policy',
            'returns' => 'return-policy',
            default => $type,
        };

        $page = Page::query()
            ->where('slug', $slug)
            ->published()
            ->first();

        if (! $page && in_array($slug, ['terms', 'privacy-policy', 'return-policy'], true)) {
            if (class_exists(\Database\Seeders\PageSeeder::class)) {
                (new \Database\Seeders\PageSeeder())->run();
                $page = Page::query()->where('slug', $slug)->published()->first();
            }
        }

        if (! $page) {
            return response()->json([
                'success' => false,
                'message' => 'Policy page not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'title' => $page->title,
            'slug' => $page->slug,
            'content' => $page->content,
            'updated_at' => $page->updated_at?->format('d M Y'),
        ]);
    }
}
