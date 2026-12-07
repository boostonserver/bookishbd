<?php

namespace App\Repositories\Order;

use App\Models\Order;
use Illuminate\Contracts\Pagination\CursorPaginator;

interface OrderRepositoryInterface
{
    /** @param array<string,mixed> $filters */
    public function cursorPaginateForAdmin(array $filters, int $perPage = 30): CursorPaginator;

    public function findByIdempotencyKey(string $key): ?Order;

    public function findForTracking(string $orderNumber, string $phone): ?Order;

    public function findByPublicId(string $publicId): Order;

    /** @param array<string,mixed> $attributes */
    public function create(array $attributes): Order;
}