<?php

namespace App\Repositories\Category;

use App\Models\Category;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface CategoryRepositoryInterface
{
    /**
     * @param  array{search?: string|null, status?: string|null}  $filters
     */
    public function paginate(array $filters, int $perPage = 15): LengthAwarePaginator;

    public function create(array $data): Category;

    public function update(Category $category, array $data): Category;

    public function delete(Category $category): void;

    public function slugExists(string $slug, ?int $ignoreId = null): bool;

    public function hasChildren(int $categoryId): bool;

    public function wouldCreateCycle(Category $category, int $candidateParentId): bool;

    /** @return Collection<int, Category> */
    public function activeOrdered(): Collection;

    /** @return Collection<int, Category> */
    public function featuredOrdered(): Collection;

    /** @return Collection<int, Category> */
    public function allOrderedForOptions(): Collection;
}
