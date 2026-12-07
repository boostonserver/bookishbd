<?php

namespace App\Repositories\Setting;

use App\Models\Setting;
use App\Repositories\Setting\SettingRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class EloquentSettingRepository implements SettingRepositoryInterface
{
    public function all(): Collection
    {
        return Setting::query()
            ->orderBy('group')
            ->orderBy('id')
            ->get();
    }

    public function findByKeys(array $keys): Collection
    {
        return Setting::query()
            ->whereIn('key', array_values(array_unique($keys)))
            ->get()
            ->keyBy('key');
    }

    public function updateValue(Setting $setting, ?string $value): void
    {
        $setting->forceFill([
            'value' => $value,
        ])->saveOrFail();
    }
}