<?php

declare(strict_types=1);

namespace App\Repositories\Media;

use App\Models\Media;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface MediaRepositoryInterface
{
    /**
     * @param array{search?: ?string, date?: ?string, mime_type?: ?string} $filters
     */
    public function paginate(array $filters, int $perPage = 40): LengthAwarePaginator;

    public function findById(int $id): ?Media;

    public function create(array $data): Media;

    public function update(Media $media, array $data): Media;

    public function delete(Media $media): void;

    /**
     * @return Collection<int, array{year_month: string, label: string}>
     */
    public function distinctDates(): Collection;
}
