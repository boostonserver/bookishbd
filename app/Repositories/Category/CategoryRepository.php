<?php

namespace App\Repositories\Category;

use App\Models\Category;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class CategoryRepository implements CategoryRepositoryInterface
{
    public function paginate(array $filters, int $perPage = 15): LengthAwarePaginator
    {
        return Category::query()
            ->with('parent:id,name')
            ->withCount('children')
            ->when(
                filled($filters['search'] ?? null),
                function (Builder $query) use ($filters): void {
                    $search = trim((string) $filters['search']);

                    $query->where(function (Builder $query) use ($search): void {
                        $query
                            ->where('name', 'like', "%{$search}%")
                            ->orWhere('slug', 'like', "%{$search}%");
                    });
                }
            )
            ->when(
                ($filters['status'] ?? null) === 'active',
                fn (Builder $query): Builder => $query->where('is_active', true)
            )
            ->when(
                ($filters['status'] ?? null) === 'inactive',
                fn (Builder $query): Builder => $query->where('is_active', false)
            )
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function create(array $data): Category
    {
        return Category::query()->create($data);
    }

    public function update(Category $category, array $data): Category
    {
        $category->fill($data)->save();

        return $category->refresh();
    }

    public function delete(Category $category): void
    {
        $category->delete();
    }

    public function slugExists(string $slug, ?int $ignoreId = null): bool
    {
        return Category::query()
            ->withTrashed()
            ->where('slug', $slug)
            ->when(
                $ignoreId !== null,
                fn (Builder $query, $ignoreId): Builder => $query->where('id', '!=', $ignoreId)
            )
            ->exists();
    }

    public function hasChildren(int $categoryId): bool
    {
        return Category::query()
            ->where('parent_id', $categoryId)
            ->exists();
    }

    public function wouldCreateCycle(Category $category, int $candidateParentId): bool
    {
        if ((int) $category->getKey() === $candidateParentId) {
            return true;
        }

        $currentId = $candidateParentId;
        $visited = [];

        while ($currentId !== null) {
            if ($currentId === $category->getKey()) {
                return true;
            }

            if (isset($visited[$currentId])) {
                return true;
            }

            $visited[$currentId] = true;

            $currentId = Category::query()
                ->whereKey($currentId)
                ->value('parent_id');
        }

        return false;
    }

    public function activeOrdered(): Collection
    {
        return Category::query()
            ->active()
            ->ordered()
            ->get([
                'id',
                'parent_id',
                'name',
                'slug',
                'description',
                'image',
                'is_featured',
                'sort_order',
                'meta_title',
                'meta_description',
            ]);
    }

    public function featuredOrdered(): Collection
    {
        return Category::query()
            ->active()
            ->where('is_featured', true)
            ->ordered()
            ->get([
                'id',
                'parent_id',
                'name',
                'slug',
                'description',
                'image',
                'is_featured',
                'sort_order',
                'meta_title',
                'meta_description',
            ]);
    }

    public function allOrderedForOptions(): Collection
    {
        return Category::query()
            ->ordered()
            ->get(['id', 'parent_id', 'name', 'sort_order']);
    }
}
