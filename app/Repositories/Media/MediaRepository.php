<?php

declare(strict_types=1);

namespace App\Repositories\Media;

use App\Models\Media;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class MediaRepository implements MediaRepositoryInterface
{
    public function paginate(array $filters, int $perPage = 40): LengthAwarePaginator
    {
        $query = Media::query();

        if (!empty($filters['search'])) {
            $query->search((string) $filters['search']);
        }

        if (!empty($filters['date'])) {
            $query->byDate((string) $filters['date']);
        }

        if (!empty($filters['mime_type']) && $filters['mime_type'] !== 'all') {
            if ($filters['mime_type'] === 'image') {
                $query->where('mime_type', 'like', 'image/%');
            } else {
                $query->where('mime_type', (string) $filters['mime_type']);
            }
        }

        return $query->latest('id')->paginate($perPage);
    }

    public function findById(int $id): ?Media
    {
        return Media::query()->find($id);
    }

    public function create(array $data): Media
    {
        return Media::query()->create($data);
    }

    public function update(Media $media, array $data): Media
    {
        $media->update($data);
        return $media->refresh();
    }

    public function delete(Media $media): void
    {
        $media->delete();
    }

    public function distinctDates(): Collection
    {
        $dates = Media::query()
            ->selectRaw('DATE_FORMAT(created_at, "%Y-%m") as ym, created_at')
            ->orderByDesc('created_at')
            ->get()
            ->unique('ym');

        return $dates->map(function ($item) {
            $carbon = Carbon::parse($item->created_at);
            return [
                'year_month' => $carbon->format('Y-m'),
                'label' => $carbon->format('F Y'),
            ];
        })->values();
    }
}
