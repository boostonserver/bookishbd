<?php

namespace App\Repositories\Theme;

use App\DTO\ThemeData;
use App\Models\Theme;
use Illuminate\Support\Facades\Cache;

class ThemeRepository implements ThemeRepositoryInterface
{
    private const CACHE_KEY = 'theme.current';

    public function current(): ThemeData
    {
        $data = Cache::rememberForever(
            self::CACHE_KEY,
            fn () => $this->refreshArray()
        );

        return ThemeData::fromArray($data);
    }

    public function refresh(): ThemeData
    {
        Cache::forget(self::CACHE_KEY);

        return $this->current();
    }

    private function refreshArray(): array
    {
        $theme = Theme::where('active', true)->firstOrFail();

        return ThemeData::fromModel($theme)->toArray();
    }

    public function clear(): void
    {
        Cache::forget(self::CACHE_KEY);
    }
}
