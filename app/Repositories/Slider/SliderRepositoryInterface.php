<?php

namespace App\Repositories\Slider;

use App\Models\Slider;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface SliderRepositoryInterface
{
    /**
     * @return LengthAwarePaginator<Slider>
     */
    public function paginate(int $perPage = 15): LengthAwarePaginator;

    /**
     * @return Collection<int, Slider>
     */
    public function active(): Collection;

    public function create(array $data): Slider;

    public function update(
        Slider $slider,
        array $data
    ): Slider;

    public function delete(Slider $slider): void;
}