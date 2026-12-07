<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\PreOrder\PreOrderService;
use Illuminate\Contracts\View\View;

final class PreOrderController extends Controller
{
    public function __construct(private readonly PreOrderService $preOrders)
    {
    }

    public function index(): View
    {
        return view('preorders.index', [
            'products' => $this->preOrders->paginate(24),
        ]);
    }
}
