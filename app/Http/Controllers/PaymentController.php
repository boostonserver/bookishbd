<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Jobs\SendOrderPlacedNotification;
use App\Models\Order;
use App\Models\OrderPayment;
use App\Models\OrderStatusHistory;
use App\Services\Orders\OrderPaymentService;
use App\Services\Payment\BkashMerchantService;
use App\Services\Payment\PaymentGatewayService;
use App\Services\SettingService;
use App\Support\Money;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Throwable;

final class PaymentController extends Controller
{
    public function bkashCallback(
        Request $request,
        BkashMerchantService $bkashService,
        OrderPaymentService $paymentService,
        SettingService $settings,
    ): RedirectResponse {
        $paymentId = trim((string) $request->query('paymentID', ''));
        $status = strtolower(trim((string) $request->query('status', '')));

        if ($paymentId === '') {
            return redirect()
                ->route('orders.track')
                ->with('payment_error', 'বিকাশ পেমেন্ট রেফারেন্স (paymentID) পাওয়া যায়নি।');
        }

        /** @var OrderPayment|null $payment */
        $payment = OrderPayment::query()
            ->with('order')
            ->where('provider', PaymentMethod::BkashMerchant->value)
            ->where('provider_reference', $paymentId)
            ->latest('id')
            ->first();

        if (! $payment instanceof OrderPayment || ! $payment->order instanceof Order) {
            return redirect()
                ->route('orders.track')
                ->with('payment_error', 'সংশ্লিষ্ট অর্ডারটি খুঁজে পাওয়া যায়নি। অনুগ্রহ করে অর্ডার নম্বর দিয়ে ট্র্যাক করুন।');
        }

        $order = $payment->order;
        $statusRoute = route('payments.status', [
            'order' => $order,
            'token' => $order->access_token,
        ]);

        if ($payment->status === PaymentStatus::Paid) {
            return $this->redirectSuccessToTracking($request, $order, (string) $payment->provider_transaction_id);
        }

        if ($status === 'cancel') {
            $paymentService->markGatewayFailed(
                $payment,
                'গ্রাহক বিকাশ পেমেন্ট বাতিল করেছেন।',
                ['callback_status' => 'cancel', 'paymentID' => $paymentId]
            );

            return redirect($statusRoute)
                ->with('payment_warning', 'আপনি বিকাশ পেমেন্ট বাতিল করেছেন। নিচে থেকে পুনরায় চেষ্টা করুন অথবা অন্য মাধ্যম বেছে নিন।');
        }

        if ($status === 'failure') {
            $paymentService->markGatewayFailed(
                $payment,
                'বিকাশ পেমেন্ট সম্পন্ন হয়নি (Failure callback)।',
                ['callback_status' => 'failure', 'paymentID' => $paymentId]
            );

            return redirect($statusRoute)
                ->with('payment_error', 'বিকাশ পেমেন্ট ব্যর্থ হয়েছে। অনুগ্রহ করে আবার চেষ্টা করুন অথবা অন্য পেমেন্ট মাধ্যম ব্যবহার করুন।');
        }

        try {
            $result = $bkashService->executePayment($paymentId);
        } catch (Throwable $exception) {
            Log::error('bKash callback execution exception', [
                'order_number' => $order->order_number,
                'payment_id' => $paymentId,
                'error' => $exception->getMessage(),
            ]);

            $paymentService->markGatewayFailed(
                $payment,
                'বিকাশ সার্ভারের সাথে সংযোগ বিচ্ছিন্ন হয়েছে: '.$exception->getMessage(),
                ['paymentID' => $paymentId]
            );

            return redirect($statusRoute)
                ->with('payment_error', 'বিকাশ পেমেন্ট যাচাই করতে সমস্যা হয়েছে। কিছুক্ষণ পর আবার চেষ্টা করুন।');
        }

        $statusCode = (string) ($result['statusCode'] ?? '');
        $trxStatus = (string) ($result['transactionStatus'] ?? '');
        $trxId = trim((string) ($result['trxID'] ?? ''));
        $paidAmount = (float) ($result['amount'] ?? 0);
        $expectedAmount = (float) $payment->amount;
        $returnedInvoice = trim((string) ($result['merchantInvoiceNumber'] ?? ''));
        $expectedInvoice = trim((string) ($payment->provider_payload['merchant_invoice_number'] ?? $order->order_number));

        $isCompleted = $statusCode === '0000'
            && strcasecmp($trxStatus, 'Completed') === 0
            && $trxId !== ''
            && abs($paidAmount - $expectedAmount) < 0.50
            && ($returnedInvoice === '' || str_starts_with($returnedInvoice, $order->order_number) || $returnedInvoice === $expectedInvoice);

        if (! $isCompleted) {
            $reason = (string) ($result['statusMessage'] ?? $result['errorMessage'] ?? 'বিকাশ পেমেন্ট যাচাই সফল হয়নি।');

            $paymentService->markGatewayFailed($payment, $reason, $result);

            return redirect($statusRoute)
                ->with('payment_error', 'বিকাশ পেমেন্ট অসম্পূর্ণ: '.$reason);
        }

        $autoConfirm = (bool) $settings->get('payment_bkash_merchant_auto_confirm', true);
        $updatedOrder = $paymentService->markGatewayPaid($payment, $result, $autoConfirm);

        $this->dispatchPlacedNotificationOnce($updatedOrder);

        return $this->redirectSuccessToTracking($request, $updatedOrder, $trxId);
    }

    public function status(
        Request $request,
        Order $order,
        PaymentGatewayService $gatewayService,
    ): View {
        $this->authorizeOrder($request, $order);
        $order->load(['items', 'payments', 'statusHistories']);

        $token = $order->access_token;
        $gateways = $gatewayService->publicCheckoutConfig();
        $latestPayment = $order->payments
            ->where('method', '!=', PaymentMethod::Wallet->value)
            ->sortByDesc('id')
            ->first();

        $canPay = ! in_array($order->status, [OrderStatus::Cancelled, OrderStatus::Refunded], true)
            && ! in_array($order->payment_status, [PaymentStatus::Paid], true)
            && ! ($order->payment_status === PaymentStatus::PartiallyPaid
                && ($order->metadata['pricing']['pre_order_payment_option'] ?? 'full') === 'advance');

        $canRetryBkash = $canPay && $gatewayService->isBkashMerchantEnabled();
        $canSwitchToCod = $canPay
            && $gatewayService->isCodEnabled()
            && ! $order->contains_preorder
            && ! $this->isSundarbanShipping($order);

        return view('payments.status', compact(
            'order',
            'token',
            'gateways',
            'latestPayment',
            'canPay',
            'canRetryBkash',
            'canSwitchToCod',
        ));
    }

    public function retryBkash(
        Request $request,
        Order $order,
        BkashMerchantService $bkashService,
        PaymentGatewayService $gatewayService,
    ): RedirectResponse {
        $this->authorizeOrder($request, $order);

        $statusRoute = route('payments.status', [
            'order' => $order,
            'token' => $order->access_token,
        ]);

        if (! $gatewayService->isBkashMerchantEnabled()) {
            return redirect($statusRoute)
                ->with('payment_error', 'বিকাশ অনলাইন পেমেন্ট গেটওয়ে বর্তমানে বন্ধ রয়েছে। অনুগ্রহ করে অন্য মাধ্যম নির্বাচন করুন।');
        }

        if (
            in_array($order->status, [OrderStatus::Cancelled, OrderStatus::Refunded], true)
            || $order->payment_status === PaymentStatus::Paid
        ) {
            return redirect($statusRoute)
                ->with('payment_error', 'এই অর্ডারটির পেমেন্ট অবস্থা পরিবর্তনের জন্য উপযুক্ত নয়।');
        }

        $payableMinor = $this->resolveOnlinePayableMinor($order);
        if ($payableMinor <= 0) {
            return redirect($statusRoute)
                ->with('payment_error', 'এই অর্ডারে কোনো অনলাইন বকেয়া পাওয়া যায়নি।');
        }

        /** @var OrderPayment $payment */
        $payment = DB::transaction(function () use ($order, $payableMinor): OrderPayment {
            /** @var Order $lockedOrder */
            $lockedOrder = Order::query()->lockForUpdate()->findOrFail($order->getKey());

            $lockedOrder->payments()
                ->where('method', '!=', PaymentMethod::Wallet->value)
                ->whereIn('status', [PaymentStatus::Pending->value, PaymentStatus::Unpaid->value])
                ->update([
                    'status' => PaymentStatus::Cancelled->value,
                    'updated_at' => now(),
                ]);

            $lockedOrder->forceFill([
                'payment_method' => PaymentMethod::BkashMerchant,
                'payment_status' => $lockedOrder->payment_status === PaymentStatus::PartiallyPaid
                    ? PaymentStatus::PartiallyPaid
                    : PaymentStatus::Pending,
                'version' => $lockedOrder->version + 1,
            ])->save();

            return $lockedOrder->payments()->create([
                'provider' => PaymentMethod::BkashMerchant->value,
                'method' => PaymentMethod::BkashMerchant->value,
                'status' => PaymentStatus::Pending,
                'currency' => $lockedOrder->currency ?: 'BDT',
                'amount' => Money::fromMinor($payableMinor),
                'provider_payload' => [
                    'retry_attempt' => true,
                    'amount_due_now' => Money::fromMinor($payableMinor),
                    'balance_due' => $lockedOrder->balance_due,
                ],
            ]);
        });

        try {
            $result = $bkashService->createPayment($order, $payment);
            $payment->forceFill([
                'provider_reference' => $result['payment_id'],
                'provider_payload' => array_merge((array) $payment->provider_payload, [
                    'bkash_payment_id' => $result['payment_id'],
                    'merchant_invoice_number' => $result['merchant_invoice_number'],
                    'bkash_url' => $result['bkash_url'],
                    'bkash_create_response' => $result['raw_response'],
                ]),
            ])->save();

            return redirect()->away($result['bkash_url']);
        } catch (Throwable $exception) {
            $payment->forceFill([
                'status' => PaymentStatus::Failed,
                'failed_at' => now(),
                'provider_payload' => array_merge((array) $payment->provider_payload, [
                    'initiation_error' => $exception->getMessage(),
                ]),
            ])->save();

            return redirect($statusRoute)
                ->with('payment_error', $exception->getMessage());
        }
    }

    public function switchMethod(
        Request $request,
        Order $order,
        PaymentGatewayService $gatewayService,
        OrderPaymentService $paymentService,
    ): RedirectResponse {
        $this->authorizeOrder($request, $order);

        if (
            in_array($order->status, [OrderStatus::Cancelled, OrderStatus::Refunded], true)
            || $order->payment_status === PaymentStatus::Paid
        ) {
            return redirect()
                ->route('payments.status', ['order' => $order, 'token' => $order->access_token])
                ->with('payment_error', 'এই অর্ডারটির পেমেন্ট মাধ্যম আর পরিবর্তন করা যাবে না।');
        }

        $validated = $request->validate([
            'payment_method' => ['required', 'string', 'in:bkash_personal,bank_transfer,cod'],
            'sender_number' => ['nullable', 'string', 'max:25'],
            'transaction_id' => ['nullable', 'string', 'max:100'],
            'sender_name' => ['nullable', 'string', 'max:120'],
            'bank_id' => ['nullable', 'string', 'max:64'],
            'transfer_type' => ['nullable', 'string', 'in:ibanking,branch_deposit'],
            'payment_proof' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],
        ], [
            'payment_method.required' => 'একটি পেমেন্ট পদ্ধতি নির্বাচন করুন।',
            'payment_proof.mimes' => 'JPG, PNG, WebP অথবা PDF ফাইল আপলোড করুন।',
            'payment_proof.max' => 'ফাইলটি সর্বোচ্চ ৫ মেগাবাইট হতে পারবে।',
        ]);

        $targetMethod = PaymentMethod::from((string) $validated['payment_method']);
        if (! in_array($targetMethod->value, $gatewayService->enabledCheckoutMethodValues(), true)) {
            throw ValidationException::withMessages([
                'payment_method' => 'নির্বাচিত পেমেন্ট পদ্ধতিটি বর্তমানে সক্রিয় নয়।',
            ]);
        }

        if ($targetMethod === PaymentMethod::CashOnDelivery) {
            if ($order->contains_preorder || $this->isSundarbanShipping($order)) {
                throw ValidationException::withMessages([
                    'payment_method' => 'প্রি-অর্ডার বা সুন্দরবন কুরিয়ারের অর্ডারে ক্যাশ অন ডেলিভারি প্রযোজ্য নয়।',
                ]);
            }
        }

        $trxId = mb_strtoupper(trim((string) ($validated['transaction_id'] ?? '')));
        $senderNumber = $this->normalizeBdPhone((string) ($validated['sender_number'] ?? ''));
        $senderName = trim((string) ($validated['sender_name'] ?? ''));
        $bankId = trim((string) ($validated['bank_id'] ?? ''));
        $transferType = trim((string) ($validated['transfer_type'] ?? ''));
        $hasProofFile = $request->hasFile('payment_proof');

        $bankAccount = null;

        if ($targetMethod === PaymentMethod::BkashPersonal) {
            if (! preg_match('/^01[3-9]\d{8}$/', $senderNumber)) {
                throw ValidationException::withMessages([
                    'sender_number' => 'সঠিক ১১ ডিজিটের বিকাশ নম্বর দিন (যেমন 017XXXXXXXX)।',
                ]);
            }
            if (mb_strlen($trxId) < 5) {
                throw ValidationException::withMessages([
                    'transaction_id' => 'সঠিক বিকাশ Transaction ID (TrxID) লিখুন।',
                ]);
            }
            if ($this->duplicateManualTrxExists(PaymentMethod::BkashPersonal->value, $trxId)) {
                throw ValidationException::withMessages([
                    'transaction_id' => 'এই Transaction ID (TrxID) ইতোমধ্যে আরেকটি অর্ডারে ব্যবহৃত হয়েছে।',
                ]);
            }
            if ($gatewayService->isBkashPersonalProofRequired() && ! $hasProofFile) {
                throw ValidationException::withMessages([
                    'payment_proof' => 'বিকাশ পেমেন্টের স্ক্রিনশট আপলোড করা আবশ্যক।',
                ]);
            }
        } elseif ($targetMethod === PaymentMethod::BankTransfer) {
            if (mb_strlen($senderName) < 2) {
                throw ValidationException::withMessages([
                    'sender_name' => 'প্রেরকের (Sender) ব্যাংক অ্যাকাউন্ট হোল্ডারের নাম লিখুন।',
                ]);
            }
            $bankAccount = $gatewayService->findBankAccount($bankId);
            if ($bankAccount === null) {
                throw ValidationException::withMessages([
                    'bank_id' => 'একটি ব্যাংক অ্যাকাউন্ট নির্বাচন করুন।',
                ]);
            }
            if (! in_array($transferType, ['ibanking', 'branch_deposit'], true)) {
                throw ValidationException::withMessages([
                    'transfer_type' => 'ব্যাংক ট্রান্সফারের মাধ্যম নির্বাচন করুন।',
                ]);
            }
            $hasTrx = mb_strlen($trxId) >= 3;
            if ($gatewayService->isBankTransferProofRequired() && ! $hasProofFile) {
                throw ValidationException::withMessages([
                    'payment_proof' => 'ব্যাংক রসিদ বা স্ক্রিনশট আপলোড করা আবশ্যক।',
                ]);
            }
            if (! $hasTrx && ! $hasProofFile) {
                throw ValidationException::withMessages([
                    'payment_proof' => 'ব্যাংক Transaction Reference অথবা রসিদ/স্ক্রিনশট দিন (অন্তত একটি আবশ্যক)।',
                ]);
            }
            if ($hasTrx && $this->duplicateManualTrxExists(PaymentMethod::BankTransfer->value, $trxId)) {
                throw ValidationException::withMessages([
                    'transaction_id' => 'এই ব্যাংক Reference / TrxID ইতোমধ্যে আরেকটি অর্ডারে ব্যবহৃত হয়েছে।',
                ]);
            }
        }

        $storedProof = null;
        if ($targetMethod->isManual() && $hasProofFile) {
            $storedProof = $gatewayService->storePaymentProof($request->file('payment_proof'), $targetMethod->value);
        }

        try {
            $updatedOrder = DB::transaction(function () use (
                $order,
                $targetMethod,
                $gatewayService,
                $paymentService,
                $trxId,
                $senderNumber,
                $senderName,
                $bankAccount,
                $transferType,
                $storedProof,
            ): Order {
                /** @var Order $lockedOrder */
                $lockedOrder = Order::query()->lockForUpdate()->findOrFail($order->getKey());

                $lockedOrder->payments()
                    ->where('method', '!=', PaymentMethod::Wallet->value)
                    ->whereIn('status', [
                        PaymentStatus::Pending->value,
                        PaymentStatus::Unpaid->value,
                        PaymentStatus::Failed->value,
                    ])
                    ->update([
                        'status' => PaymentStatus::Cancelled->value,
                        'updated_at' => now(),
                    ]);

                $payableMinor = $this->resolveOnlinePayableMinor($lockedOrder);

                if ($targetMethod === PaymentMethod::CashOnDelivery) {
                    $remainingMinor = max(0, Money::toMinor($lockedOrder->grand_total) - Money::toMinor($lockedOrder->wallet_deduction));
                    $lockedOrder->forceFill([
                        'payment_method' => PaymentMethod::CashOnDelivery,
                        'amount_due_now' => Money::fromMinor(0),
                        'balance_due' => Money::fromMinor($remainingMinor),
                        'version' => $lockedOrder->version + 1,
                    ])->save();

                    $lockedOrder->payments()->create([
                        'provider' => PaymentMethod::CashOnDelivery->value,
                        'method' => PaymentMethod::CashOnDelivery->value,
                        'status' => PaymentStatus::Unpaid,
                        'currency' => $lockedOrder->currency ?: 'BDT',
                        'amount' => Money::fromMinor($remainingMinor),
                        'provider_payload' => [
                            'switched_from_online' => true,
                        ],
                    ]);
                } else {
                    $payload = [
                        'switched_method' => true,
                        'submitted_trx_id' => $trxId !== '' ? $trxId : null,
                        'proof' => $storedProof,
                    ];
                    $providerRef = null;

                    if ($targetMethod === PaymentMethod::BkashPersonal) {
                        $providerRef = $senderNumber;
                        $payload = array_merge($payload, [
                            'sender_number' => $senderNumber,
                            'store_bkash_number' => $gatewayService->bkashPersonalNumber(),
                            'store_bkash_type' => $gatewayService->bkashPersonalAccountType(),
                        ]);
                    } elseif ($targetMethod === PaymentMethod::BankTransfer && $bankAccount !== null) {
                        $providerRef = $senderName;
                        $payload = array_merge($payload, [
                            'sender_name' => $senderName,
                            'transfer_type' => $transferType,
                            'bank_id' => $bankAccount['id'],
                            'bank_name' => $bankAccount['bank_name'],
                            'branch_name' => $bankAccount['branch_name'],
                            'account_title' => $bankAccount['account_title'],
                            'account_number' => $bankAccount['account_number'],
                        ]);
                    }

                    $lockedOrder->forceFill([
                        'payment_method' => $targetMethod,
                        'amount_due_now' => Money::fromMinor($payableMinor),
                        'version' => $lockedOrder->version + 1,
                    ])->save();

                    $lockedOrder->payments()->create([
                        'provider' => $targetMethod->value,
                        'method' => $targetMethod->value,
                        'status' => PaymentStatus::Pending,
                        'currency' => $lockedOrder->currency ?: 'BDT',
                        'amount' => Money::fromMinor($payableMinor),
                        'provider_transaction_id' => $trxId !== '' ? Str::limit($trxId, 120, '') : null,
                        'provider_reference' => $providerRef !== null ? Str::limit($providerRef, 120, '') : null,
                        'provider_payload' => $payload,
                    ]);
                }

                OrderStatusHistory::query()->create([
                    'order_id' => $lockedOrder->getKey(),
                    'from_status' => $lockedOrder->status,
                    'to_status' => $lockedOrder->status,
                    'note' => 'গ্রাহক পেমেন্ট পদ্ধতি পরিবর্তন করে '.$targetMethod->bengaliLabel().' নির্বাচন করেছেন।',
                    'is_customer_visible' => true,
                    'metadata' => [
                        'type' => 'payment_method_switched',
                        'payment_method' => $targetMethod->value,
                    ],
                ]);

                return $paymentService->refreshPaymentState($lockedOrder);
            });
        } catch (Throwable $exception) {
            if (is_array($storedProof) && ! empty($storedProof['path']) && ! empty($storedProof['disk'])) {
                Storage::disk((string) $storedProof['disk'])->delete((string) $storedProof['path']);
            }

            throw $exception;
        }

        $this->dispatchPlacedNotificationOnce($updatedOrder);

        $request->session()->put('recent_order_id', $updatedOrder->id);
        $request->session()->flash('recent_invoice_url', route('orders.invoice', [
            'order' => $updatedOrder,
            'token' => $updatedOrder->access_token,
        ]));

        return redirect()->route('orders.track', [
            'order' => $updatedOrder->order_number,
            'payment' => $targetMethod->isManual() ? 'submitted' : 'cod',
        ]);
    }

    public function proof(Request $request, Order $order, OrderPayment $payment): BinaryFileResponse
    {
        $this->authorizeOrder($request, $order, true);

        abort_unless((int) $payment->order_id === (int) $order->getKey(), 404);

        $proof = (array) ($payment->provider_payload['proof'] ?? []);
        $disk = (string) ($proof['disk'] ?? 'local');
        $path = (string) ($proof['path'] ?? '');

        abort_if($path === '' || ! Storage::disk($disk)->exists($path), 404);

        $fullPath = Storage::disk($disk)->path($path);
        $mimeType = (string) ($proof['mime_type'] ?: @mime_content_type($fullPath) ?: 'application/octet-stream');
        $filename = (string) ($proof['original_name'] ?: basename($path));

        return response()->file($fullPath, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline; filename="'.addslashes($filename).'"',
            'Cache-Control' => 'private, no-store, max-age=0',
        ]);
    }

    private function authorizeOrder(Request $request, Order $order, bool $allowAdmin = false): void
    {
        $customer = $request->user('customer');
        $admin = $request->user('admin');
        $legacyUser = $request->user('web');

        $ownerAllowed = ($customer !== null && (int) $customer->getKey() === (int) $order->customer_id)
            || ($allowAdmin && $admin !== null && $admin->can('orders.view'))
            || ($legacyUser !== null && $order->user_id !== null && (int) $legacyUser->getKey() === (int) $order->user_id);

        $providedToken = $request->input('token', $request->query('token'));
        $tokenAllowed = is_string($providedToken)
            && $providedToken !== ''
            && hash_equals($order->access_token, $providedToken);

        abort_unless($ownerAllowed || $tokenAllowed, 403);
    }

    private function redirectSuccessToTracking(Request $request, Order $order, string $trxId): RedirectResponse
    {
        $request->session()->put('recent_order_id', $order->id);
        $request->session()->flash('recent_invoice_url', route('orders.invoice', [
            'order' => $order,
            'token' => $order->access_token,
        ]));

        return redirect()->route('orders.track', [
            'order' => $order->order_number,
            'payment' => 'success',
            'trx' => $trxId,
        ]);
    }

    private function dispatchPlacedNotificationOnce(Order $order): void
    {
        $metadata = (array) $order->metadata;
        if (! empty($metadata['placed_notification_sent'])) {
            return;
        }

        $metadata['placed_notification_sent'] = true;
        $order->forceFill(['metadata' => $metadata])->save();

        SendOrderPlacedNotification::dispatch($order->id)->onQueue('orders')->afterCommit();
    }

    private function resolveOnlinePayableMinor(Order $order): int
    {
        $dueNowMinor = Money::toMinor($order->amount_due_now);
        if ($dueNowMinor > 0) {
            return $dueNowMinor;
        }

        $paidMinor = (int) $order->payments()
            ->where('status', PaymentStatus::Paid->value)
            ->get()
            ->sum(static fn (OrderPayment $payment): int => Money::toMinor($payment->amount));

        return max(0, Money::toMinor($order->grand_total) - $paidMinor);
    }

    private function isSundarbanShipping(Order $order): bool
    {
        $method = (string) $order->shipping_method;

        return stripos($method, 'sundarban') !== false
            || mb_stripos($method, 'সুন্দরবন') !== false;
    }

    private function normalizeBdPhone(string $raw): string
    {
        $phone = preg_replace('/[^\d+]/u', '', $raw) ?? '';
        if (str_starts_with($phone, '+88')) {
            return substr($phone, 3);
        }

        if (str_starts_with($phone, '88') && strlen($phone) === 13) {
            return substr($phone, 2);
        }

        return $phone;
    }

    private function duplicateManualTrxExists(string $provider, string $trxId): bool
    {
        return OrderPayment::query()
            ->where('provider', $provider)
            ->where('provider_transaction_id', $trxId)
            ->whereNotIn('status', [
                PaymentStatus::Failed->value,
                PaymentStatus::Cancelled->value,
            ])
            ->exists();
    }
}
