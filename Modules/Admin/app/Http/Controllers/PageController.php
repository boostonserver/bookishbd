<?php

declare(strict_types=1);

namespace Modules\Admin\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PageController extends Controller
{
    public function index(Request $request): View
    {
        $query = Page::query()->latest();

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search): void {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $pages = $query->paginate(15)->withQueryString();

        return view('admin::pages.index', compact('pages'));
    }

    public function create(): View
    {
        $page = new Page([
            'status' => 'published',
        ]);

        return view('admin::pages.create', compact('page'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:pages,slug'],
            'content' => ['nullable', 'string'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string'],
            'status' => ['required', 'string', 'in:published,draft'],
        ]);

        if (blank($validated['slug'] ?? null)) {
            $validated['slug'] = Str::slug($validated['title']);
            if (blank($validated['slug'])) {
                $validated['slug'] = 'page-' . Str::lower(Str::random(6));
            }
            // Ensure unique slug
            $originalSlug = $validated['slug'];
            $count = 1;
            while (Page::where('slug', $validated['slug'])->exists()) {
                $validated['slug'] = "{$originalSlug}-" . (++$count);
            }
        } else {
            $validated['slug'] = Str::slug($validated['slug']);
        }

        Page::create($validated);

        return redirect()
            ->route('admin.pages.index')
            ->with('success', 'নতুন পৃষ্ঠা সফলভাবে তৈরি করা হয়েছে।');
    }

    public function edit(Page $page): View
    {
        return view('admin::pages.edit', compact('page'));
    }

    public function update(Request $request, Page $page): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('pages', 'slug')->ignore($page->id)],
            'content' => ['nullable', 'string'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string'],
            'status' => ['required', 'string', 'in:published,draft'],
        ]);

        $validated['slug'] = Str::slug($validated['slug']);

        $page->update($validated);

        return redirect()
            ->route('admin.pages.index')
            ->with('success', 'পৃষ্ঠাটি সফলভাবে আপডেট করা হয়েছে।');
    }

    public function destroy(Page $page): RedirectResponse
    {
        if ($page->is_system) {
            return redirect()
                ->route('admin.pages.index')
                ->with('error', 'সিস্টেম পেজ সরাসরি মুছে ফেলা যাবে না। তবে আপনি ড্রাফট করে রাখতে পারেন।');
        }

        $page->delete();

        return redirect()
            ->route('admin.pages.index')
            ->with('success', 'পৃষ্ঠাটি সফলভাবে মুছে ফেলা হয়েছে।');
    }
}
