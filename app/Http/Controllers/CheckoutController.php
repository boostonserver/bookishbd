<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\DTO\CheckoutData;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Exceptions\CheckoutException;
use App\Http\Requests\Storefront\Checkout\QuoteCheckoutRequest;
use App\Http\Requests\Storefront\Checkout\StoreCheckoutRequest;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderPayment;
use App\Models\Product;
use App\Services\Cart\SessionCartService;
use App\Services\Orders\CheckoutService;
use App\Services\Orders\OrderStatusService;
use App\Services\Payment\BkashMerchantService;
use App\Services\Payment\PaymentGatewayService;
use App\Services\SettingService;
use App\Services\Wallet\WalletService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use RealRashid\SweetAlert\Facades\Alert;
use Throwable;

final class CheckoutController extends Controller
{
    public function __construct(private readonly SettingService $settings)
    {
    }

    public function show(Request $request, SessionCartService $cart): View|RedirectResponse
    {
        if (! $this->guestCheckoutAllowed($request)) {
            return redirect()->route('customer.login')->with(
                'warning',
                'Checkout করতে customer account-এ login করুন।'
            );
        }

        $direct = $request->query('mode') === 'direct';
        $rawItems = $direct
            ? (array) $request->session()->get('checkout.direct_items', [])
            : (array) $request->session()->get(SessionCartService::SESSION_KEY, []);
        $rawCombos = $direct
            ? []
            : (array) $request->session()->get(SessionCartService::COMBO_SESSION_KEY, []);

        if ($rawItems === [] && $rawCombos === []) {
            Alert::warning('কার্ট খালি', 'আপনার কার্টে কোনো পণ্য নেই।');

            return redirect()->route('index')->with('warning', 'আপনার কার্টে কোনো পণ্য নেই।');
        }

        $snapshot = $cart->snapshot(
            $rawItems,
            $rawCombos,
            $request->user('customer')?->getKey(),
        );

        if (! $direct) {
            $request->session()->put(SessionCartService::SESSION_KEY, $snapshot['session_items']);
            $request->session()->put(SessionCartService::COMBO_SESSION_KEY, $snapshot['session_combos']);
        }

        $cartData = $snapshot['data'];

        if ($cartData['is_empty'] || ! $cartData['can_checkout']) {
            return redirect()->route('index')->with(
                'warning',
                'কার্টের একটি বা একাধিক পণ্য বর্তমানে checkout-এর জন্য পাওয়া যাচ্ছে না।'
            );
        }

        $idempotencyKey = $request->session()->get('checkout.idempotency_key');
        if (! is_string($idempotencyKey) || ! Str::isUuid($idempotencyKey)) {
            $idempotencyKey = (string) Str::uuid();
            $request->session()->put('checkout.idempotency_key', $idempotencyKey);
        }

        $cartItems = collect($cartData['items']);
        $customer = $request->user('customer');
        $termsRequired = (bool) $this->settings->get('terms_acceptance_required', true);
        $paymentGateways = app(PaymentGatewayService::class)->publicCheckoutConfig();

        return view('checkout.index', compact(
            'cartItems',
            'cartData',
            'idempotencyKey',
            'customer',
            'termsRequired',
            'paymentGateways',
        ));
    }

    public function buyNow(Request $request, Product $product, SessionCartService $cart): RedirectResponse
    {
        if (! $this->guestCheckoutAllowed($request)) {
            return redirect()->route('customer.login')->with(
                'warning',
                'সরাসরি checkout করতে customer account-এ login করুন।'
            );
        }

        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:20'],
        ]);

        try {
            $resolvedProduct = $cart->findPublishedProduct((int) $product->getKey());
            $snapshot = $cart->snapshot(
                [$resolvedProduct->id => (int) $data['quantity']],
                [],
                $request->user('customer')?->getKey(),
            );
        } catch (ValidationException $exception) {
            throw $exception;
        }

        if (! $snapshot['data']['can_checkout']) {
            throw ValidationException::withMessages([
                'quantity' => ['পণ্যটির চাওয়া পরিমাণ বর্তমানে অর্ডার করা যাচ্ছে না।'],
            ]);
        }

        $request->session()->put('checkout.direct_items', [
            $resolvedProduct->id => (int) $data['quantity'],
        ]);

        return redirect()->route('checkout.show', ['mode' => 'direct']);
    }

    public function quote(QuoteCheckoutRequest $request, CheckoutService $checkout): JsonResponse
    {
        if (! $this->guestCheckoutAllowed($request)) {
            return response()->json([
                'message' => 'Guest checkout is disabled. Please sign in to your customer account.',
            ], 403);
        }

        try {
            $data = CheckoutData::forQuote(
                $request->validated(),
                $request->user('customer')?->getKey(),
                $request->ip(),
                $request->userAgent(),
            );

            return response()->json(['data' => $checkout->quote($data)])
                ->header('Cache-Control', 'no-store');
        } catch (CheckoutException $exception) {
            return response()->json([
                'message' => $exception->getMessage(),
                'errors' => $exception->errors,
            ], 422);
        }
    }

    public function store(
        StoreCheckoutRequest $request,
        CheckoutService $checkout,
        PaymentGatewayService $gatewayService,
        BkashMerchantService $bkashService,
        OrderStatusService $statusService,
        WalletService $walletService,
    ): JsonResponse {
        if (! $this->guestCheckoutAllowed($request)) {
            return response()->json([
                'message' => 'Guest checkout is disabled. Please sign in to your customer account.',
            ], 403);
        }

        $storedProof = null;

        try {
            $validated = $request->validated();
            $method = PaymentMethod::from((string) $validated['payment_method']);

            if ($method->isManual() && $request->hasFile('payment_proof')) {
                $storedProof = $gatewayService->storePaymentProof(
                    $request->file('payment_proof'),
                    $method->value
                );
                $validated['manual_payment'] = array_merge(
                    (array) ($validated['manual_payment'] ?? []),
                    ['proof' => $storedProof]
                );
            }

            $data = CheckoutData::fromArray(
                $validated,
                $request->user('customer')?->getKey(),
                $request->ip(),
                $request->userAgent(),
            );

            $order = $checkout->placeOrder($data);

            $paymentRedirectUrl = null;
            if ($order->payment_method === PaymentMethod::BkashMerchant && (float) $order->amount_due_now > 0) {
                /** @var OrderPayment|null $pendingPayment */
                $pendingPayment = $order->payments
                    ->first(static fn (OrderPayment $payment): bool => $payment->provider === PaymentMethod::BkashMerchant->value
                        && $payment->status === PaymentStatus::Pending);

                if ($pendingPayment !== null) {
                    try {
                        $bkashResult = $bkashService->createPayment($order, $pendingPayment);
                        $pendingPayment->forceFill([
                            'provider_reference' => $bkashResult['payment_id'],
                            'provider_payload' => array_merge((array) $pendingPayment->provider_payload, [
                                'bkash_payment_id' => $bkashResult['payment_id'],
                                'merchant_invoice_number' => $bkashResult['merchant_invoice_number'],
                                'bkash_url' => $bkashResult['bkash_url'],
                                'bkash_create_response' => $bkashResult['raw_response'],
                            ]),
                        ])->save();
                        $paymentRedirectUrl = $bkashResult['bkash_url'];
                    } catch (Throwable $exception) {
                        $this->abortFailedGatewayOrder(
                            $order,
                            $exception->getMessage(),
                            $statusService,
                            $walletService,
                        );
                        $newKey = (string) Str::uuid();
                        $request->session()->put('checkout.idempotency_key', $newKey);

                        return response()->json([
                            'message' => $exception->getMessage(),
                            'errors' => [
                                'payment_method' => [$exception->getMessage()],
                            ],
                            'data' => [
                                'new_idempotency_key' => $newKey,
                            ],
                        ], 422)->header('Cache-Control', 'no-store');
                    }
                }
            }

            $trackingUrl = route('orders.track', [
                'order' => $order->order_number,
                'payment' => $order->payment_method->isManual() ? 'submitted' : null,
            ]);
            $invoiceUrl = route('orders.invoice', [
                'order' => $order,
                'token' => $order->access_token,
            ]);

            $request->session()->forget([
                SessionCartService::SESSION_KEY,
                SessionCartService::COMBO_SESSION_KEY,
                'checkout.direct_items',
                'checkout.idempotency_key',
            ]);

            $request->session()->put('recent_order_id', $order->id);
            $request->session()->flash('recent_invoice_url', $invoiceUrl);

            return response()->json([
                'message' => $paymentRedirectUrl !== null
                    ? 'Redirecting to bKash secure payment gateway...'
                    : 'Order placed successfully.',
                'data' => [
                    'order_number' => $order->order_number,
                    'tracking_url' => $trackingUrl,
                    'redirect_url' => $paymentRedirectUrl ?? $trackingUrl,
                    'payment_redirect_url' => $paymentRedirectUrl,
                    'invoice_url' => $invoiceUrl,
                ],
            ], 201)->header('Cache-Control', 'no-store');
        } catch (CheckoutException $exception) {
            if (is_array($storedProof) && ! empty($storedProof['path']) && ! empty($storedProof['disk'])) {
                Storage::disk((string) $storedProof['disk'])->delete((string) $storedProof['path']);
            }

            return response()->json([
                'message' => $exception->getMessage(),
                'errors' => $exception->errors,
            ], 422);
        }
    }

    private function abortFailedGatewayOrder(
        Order $order,
        string $reason,
        OrderStatusService $statusService,
        WalletService $walletService,
    ): void {
        try {
            if ((float) $order->wallet_deduction > 0 && $order->customer_id !== null) {
                $customer = Customer::find($order->customer_id);
                if ($customer !== null) {
                    $walletService->credit(
                        $customer,
                        (float) $order->wallet_deduction,
                        'order_refund',
                        "বিকাশ গেটওয়ে চালু না হওয়ায় অর্ডার #{$order->order_number}-এর ওয়ালেট ব্যালেন্স ফেরত",
                        $order->order_number
                    );
                    $order->payments()
                        ->where('method', PaymentMethod::Wallet->value)
                        ->update([
                            'status' => PaymentStatus::Refunded->value,
                            'refunded_at' => now(),
                            'updated_at' => now(),
                        ]);
                }
            }

            $statusService->change(
                $order,
                OrderStatus::Cancelled,
                null,
                'বিকাশ পেমেন্ট গেটওয়ে চালু করতে ব্যর্থ হওয়ায় অর্ডার বাতিল: '.$reason,
                ['force_preorder_cancellation' => true],
            );
        } catch (Throwable) {
            // Do not mask the primary payment initiation error if rollback cleanup throws.
        }
    }
    private function guestCheckoutAllowed(Request $request): bool
    {
        return $request->user('customer') !== null
            || (bool) $this->settings->get('guest_checkout_enabled', true);
    }

}
