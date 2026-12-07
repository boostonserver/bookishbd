<?php

namespace App\Repositories\Slider;

use App\Models\Slider;
use App\Repositories\Slider\SliderRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use RuntimeException;

class SliderRepository implements SliderRepositoryInterface
{
    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return Slider::query()
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->paginate($perPage);
    }

    public function active(): Collection
    {
        return Slider::query()
            ->currentlyVisible()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    public function create(array $data): Slider
    {
        return Slider::query()->create($data);
    }

    public function update(
        Slider $slider,
        array $data
    ): Slider {
        $slider->fill($data);
        $slider->saveOrFail();

        return $slider->refresh();
    }

    public function delete(Slider $slider): void
    {
        if (! $slider->delete()) {
            throw new RuntimeException(
                'The slider could not be deleted.'
            );
        }
    }
}