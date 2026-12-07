<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\Storefront\StoreCartItemRequest;
use App\Http\Requests\Storefront\StoreComboCartItemRequest;
use App\Http\Requests\Storefront\UpdateCartItemRequest;
use App\Http\Requests\Storefront\UpdateComboCartItemRequest;
use App\Services\Cart\SessionCartService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class CartController extends Controller
{
    public function __construct(private readonly SessionCartService $cart) {}

    public function index(Request $request): JsonResponse { return $this->response($request); }

    public function store(StoreCartItemRequest $request): JsonResponse
    {
        $product = $this->cart->findPublishedProduct($request->validated('product_id'));
        $items = $this->cart->add($this->items($request), $product, (int) $request->validated('quantity'), $this->customerId($request));
        $request->session()->put(SessionCartService::SESSION_KEY, $items);
        return $this->response($request, 'পণ্যটি সফলভাবে কার্টে যোগ হয়েছে।', 201);
    }

    public function update(UpdateCartItemRequest $request, int $productId): JsonResponse
    {
        $product = $this->cart->findPublishedProduct($productId);
        $items = $this->cart->update($this->items($request), $product, (int) $request->validated('quantity'), $this->customerId($request));
        $request->session()->put(SessionCartService::SESSION_KEY, $items);
        return $this->response($request, 'কার্টের পরিমাণ আপডেট হয়েছে।');
    }

    public function destroy(Request $request, int $productId): JsonResponse
    {
        $request->session()->put(SessionCartService::SESSION_KEY, $this->cart->remove($this->items($request), $productId));
        return $this->response($request, 'পণ্যটি কার্ট থেকে সরানো হয়েছে।');
    }

    public function storeCombo(StoreComboCartItemRequest $request): JsonResponse
    {
        $offer = $this->cart->findActiveCombo($request->validated('offer_id'));
        $combos = $this->cart->addCombo($this->combos($request), $offer, (int) $request->validated('quantity'));
        $request->session()->put(SessionCartService::COMBO_SESSION_KEY, $combos);
        return $this->response($request, 'কম্বো অফারটি কার্টে যোগ হয়েছে।', 201);
    }

    public function updateCombo(UpdateComboCartItemRequest $request, int $offerId): JsonResponse
    {
        $offer = $this->cart->findActiveCombo($offerId);
        $request->session()->put(SessionCartService::COMBO_SESSION_KEY, $this->cart->updateCombo($this->combos($request), $offer, (int) $request->validated('quantity')));
        return $this->response($request, 'কম্বো পরিমাণ আপডেট হয়েছে।');
    }

    public function destroyCombo(Request $request, int $offerId): JsonResponse
    {
        $request->session()->put(SessionCartService::COMBO_SESSION_KEY, $this->cart->removeCombo($this->combos($request), $offerId));
        return $this->response($request, 'কম্বোটি কার্ট থেকে সরানো হয়েছে।');
    }

    private function items(Request $request): array
    {
        $items = $request->session()->get(SessionCartService::SESSION_KEY, []);
        return is_array($items) ? $items : [];
    }

    private function combos(Request $request): array
    {
        $items = $request->session()->get(SessionCartService::COMBO_SESSION_KEY, []);
        return is_array($items) ? $items : [];
    }

    private function customerId(Request $request): ?int
    {
        return $request->user('customer')?->getKey();
    }

    private function response(Request $request, ?string $message = null, int $status = 200): JsonResponse
    {
        $snapshot = $this->cart->snapshot($this->items($request), $this->combos($request), $this->customerId($request));
        $request->session()->put(SessionCartService::SESSION_KEY, $snapshot['session_items']);
        $request->session()->put(SessionCartService::COMBO_SESSION_KEY, $snapshot['session_combos']);

        return response()->json([
            'message' => $message,
            'cart_count' => $snapshot['data']['count'],
            'cart' => $snapshot['data'],
        ], $status)->header('Cache-Control', 'no-store');
    }
}
