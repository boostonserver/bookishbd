<?php

namespace Modules\Admin\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDocumentationRequest;
use App\Http\Requests\UpdateDocumentationRequest;
use App\Models\Documentation;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DocumentationController extends Controller
{
    public function index(): View
    {
        $documentations = Documentation::query()
            ->with('children')
            ->whereNull('parent_id')
            ->orderBy('sort_order')
            ->orderBy('title')
            ->get();

        return view('admin::documentation.index', compact('documentations'));
    }

    public function create(): View
    {
        $parents = Documentation::query()
            ->whereNull('parent_id')
            ->orderBy('title')
            ->get();

        return view('admin::documentation.create', compact('parents'));
    }

    public function store(StoreDocumentationRequest $request): RedirectResponse
    {
        $documentation = Documentation::create([
            ...$request->validated(),
            'created_by' => auth('admin')->id(),
            'updated_by' => auth('admin')->id(),
        ]);

        return redirect()
            ->route('admin.documentations.show', $documentation)
            ->with('success', 'Documentation created successfully.');
    }

    public function show(Documentation $documentation): View
    {
        $documentation->load([
            'parent',
            'children',
            'createdBy',
            'updatedBy',
        ]);

        return view(
            'admin::documentation.show',
            compact('documentation')
        );
    }

    public function edit(
        Documentation $documentation
    ): View {
        $parents = Documentation::query()
            ->whereNull('parent_id')
            ->whereKeyNot($documentation->id)
            ->orderBy('title')
            ->get();

        return view(
            'admin::documentation.edit',
            compact('documentation', 'parents')
        );
    }

    public function update(
        UpdateDocumentationRequest $request,
        Documentation $documentation
    ): RedirectResponse {
        $documentation->update([
            ...$request->validated(),
            'updated_by' => auth('admin')->id(),
        ]);

        return redirect()
            ->route('admin.documentations.show', $documentation)
            ->with('success', 'Documentation updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(
        Documentation $documentation
    ): RedirectResponse {
        $documentation->delete();

        return redirect()
            ->route('admin.documentations.index')
            ->with('success', 'Documentation deleted successfully.');
    }
}