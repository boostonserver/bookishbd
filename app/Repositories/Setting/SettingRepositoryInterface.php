<?php

namespace App\Repositories\Setting;

use App\Models\Setting;
use Illuminate\Database\Eloquent\Collection;

interface SettingRepositoryInterface
{
    /**
     * Return every setting ordered for the admin interface.
     *
     * @return Collection<int, Setting>
     */
    public function all(): Collection;

    /**
     * Find settings using their unique keys.
     *
     * @param  array<int, string>  $keys
     * @return Collection<string, Setting>
     */
    public function findByKeys(array $keys): Collection;

    public function updateValue(Setting $setting, ?string $value): void;
}
