<?php

namespace Modules\Admin\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Category\IndexCategoryRequest;
use App\Http\Requests\Admin\Category\StoreCategoryRequest;
use App\Http\Requests\Admin\Category\UpdateCategoryRequest;
use App\Models\Category;
use App\Services\CategoryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function __construct(
        private readonly CategoryService $categoryService
    ) {
    }

    public function index(IndexCategoryRequest $request): View
    {
        $validated = $request->validated();
        $filters = [
            'search' => $validated['search'] ?? null,
            'status' => $validated['status'] ?? null,
        ];
        $perPage = (int) ($validated['per_page'] ?? 15);

        return view('admin::categories.index', [
            'categories' => $this->categoryService->paginate($filters, $perPage),
            'filters' => $filters,
            'perPage' => $perPage,
        ]);
    }

    public function create(): View
    {
        $this->requirePermission('category.create');
        return view('admin::categories.create', [
            'parentOptions' => $this->categoryService->parentOptions(),
        ]);
    }

    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        $this->categoryService->create(
            $request->safe()->except('image'),
            $request->file('image')
        );

        return to_route('admin.categories.index')
            ->with('success', 'Category created successfully.');
    }

    public function quickStore(Request $request): JsonResponse
    {
        $this->requirePermission('category.create');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'parent_id' => [
                'nullable',
                'integer',
                Rule::exists('categories', 'id')->whereNull('deleted_at'),
            ],
        ]);

        $category = $this->categoryService->create([
            'name' => $validated['name'],
            'parent_id' => $validated['parent_id'] ?? null,
            'is_active' => true,
            'is_featured' => false,
            'sort_order' => 0,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Category created successfully.',
            'category' => [
                'id' => (int) $category->id,
                'name' => (string) $category->name,
                'parent_id' => $category->parent_id ? (int) $category->parent_id : null,
            ],
        ], 201);
    }

    public function edit(Category $category): View
    {
        $this->requirePermission('category.update');
        return view('admin::categories.edit', [
            'category' => $category,
            'parentOptions' => $this->categoryService->parentOptions($category),
        ]);
    }

    public function update(
        UpdateCategoryRequest $request,
        Category $category
    ): RedirectResponse {
        $this->categoryService->update(
            $category,
            $request->safe()->except('image'),
            $request->file('image')
        );

        return to_route('admin.categories.index')
            ->with('success', 'Category updated successfully.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        $this->requirePermission('category.delete');
        $this->categoryService->delete($category);

        return to_route('admin.categories.index')
            ->with('success', 'Category deleted successfully.');
    }

    private function requirePermission(string $permission): void
    {
        abort_unless(request()->user('admin')?->can($permission) === true, 403);
    }

}
