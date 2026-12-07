<?php

namespace App\Services;

use App\DTO\ThemeData;
use App\Repositories\Theme\ThemeRepositoryInterface;

class ThemeService
{
    public function __construct(protected ThemeRepositoryInterface $repository)
    {
        //
    }

    public function current(): ThemeData
    {
        return $this->repository->current();
    }

    public function reload(): ThemeData
    {
        $this->repository->clear();

        return $this->repository->refresh();
    }
}
