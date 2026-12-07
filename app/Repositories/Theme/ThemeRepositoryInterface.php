<?php

namespace App\Repositories\Theme;

use App\DTO\ThemeData;

interface ThemeRepositoryInterface
{
    public function current(): ThemeData;

    public function refresh(): ThemeData;

    public function clear(): void;
}
