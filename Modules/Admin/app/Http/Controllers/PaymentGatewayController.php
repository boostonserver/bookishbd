<?php

declare(strict_types=1);

namespace Modules\Admin\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\Payment\BkashMerchantService;
use App\Services\Payment\PaymentGatewayService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class PaymentGatewayController extends Controller
{
    public function index(PaymentGatewayService $gatewayService): View
    {
        $config = $gatewayService->adminConfigData();

        return view('admin::payment-gateways.index', compact('config'));
    }

    public function update(Request $request, PaymentGatewayService $gatewayService): RedirectResponse
    {
        $validated = $request->validate([
            'payment_cod_enabled' => ['nullable', 'boolean'],
            'payment_cod_note' => ['nullable', 'string', 'max:500'],

            'payment_bkash_merchant_enabled' => ['nullable', 'boolean'],
            'payment_bkash_merchant_sandbox' => ['nullable', 'boolean'],
            'payment_bkash_merchant_app_key' => ['nullable', 'string', 'max:190'],
            'payment_bkash_merchant_app_secret' => ['nullable', 'string', 'max:190'],
            'payment_bkash_merchant_username' => ['nullable', 'string', 'max:190'],
            'payment_bkash_merchant_password' => ['nullable', 'string', 'max:190'],
            'payment_bkash_merchant_auto_confirm' => ['nullable', 'boolean'],

            'payment_bkash_personal_enabled' => ['nullable', 'boolean'],
            'payment_bkash_personal_number' => ['nullable', 'string', 'max:30'],
            'payment_bkash_personal_account_type' => ['nullable', 'string', 'in:personal,agent'],
            'payment_bkash_personal_qr' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_bkash_personal_qr' => ['nullable', 'boolean'],
            'payment_bkash_personal_require_proof' => ['nullable', 'boolean'],
            'payment_bkash_personal_instructions' => ['nullable', 'string', 'max:1000'],

            'payment_bank_transfer_enabled' => ['nullable', 'boolean'],
            'bank_accounts' => ['nullable', 'array'],
            'bank_accounts.*.id' => ['nullable', 'string', 'max:64'],
            'bank_accounts.*.bank_name' => ['nullable', 'string', 'max:120'],
            'bank_accounts.*.branch_name' => ['nullable', 'string', 'max:120'],
            'bank_accounts.*.account_title' => ['nullable', 'string', 'max:150'],
            'bank_accounts.*.account_number' => ['nullable', 'string', 'max:80'],
            'bank_accounts.*.routing_number' => ['nullable', 'string', 'max:40'],
            'bank_accounts.*.is_active' => ['nullable', 'boolean'],
            'payment_bank_transfer_require_proof' => ['nullable', 'boolean'],
            'payment_bank_transfer_instructions' => ['nullable', 'string', 'max:1000'],

            'payment_pre_order_allow_advance_online' => ['nullable', 'boolean'],
        ]);

        $codEnabled = $request->boolean('payment_cod_enabled');
        $merchantEnabled = $request->boolean('payment_bkash_merchant_enabled');
        $personalEnabled = $request->boolean('payment_bkash_personal_enabled');
        $bankEnabled = $request->boolean('payment_bank_transfer_enabled');

        if (! $codEnabled && ! $merchantEnabled && ! $personalEnabled && ! $bankEnabled) {
            return back()
                ->withInput()
                ->withErrors([
                    'gateway' => 'কমপক্ষে একটি পেমেন্ট গেটওয়ে (COD, bKash অথবা Bank Transfer) অবশ্যই সক্রিয় রাখতে হবে।',
                ]);
        }

        $current = $gatewayService->merchantCredentials();

        if ($merchantEnabled) {
            $appKey = trim((string) ($validated['payment_bkash_merchant_app_key'] ?? ''));
            $username = trim((string) ($validated['payment_bkash_merchant_username'] ?? ''));
            $appSecret = trim((string) ($validated['payment_bkash_merchant_app_secret'] ?? '')) !== ''
                ? trim((string) $validated['payment_bkash_merchant_app_secret'])
                : $current['app_secret'];
            $password = trim((string) ($validated['payment_bkash_merchant_password'] ?? '')) !== ''
                ? trim((string) $validated['payment_bkash_merchant_password'])
                : $current['password'];

            if ($appKey === '' || $username === '' || $appSecret === '' || $password === '') {
                return back()
                    ->withInput()
                    ->withErrors([
                        'payment_bkash_merchant_app_key' => 'bKash Merchant API সক্রিয় করতে App Key, App Secret, Username এবং Password সবগুলো ঘর পূরণ করুন।',
                    ]);
            }
        }

        if ($personalEnabled && trim((string) ($validated['payment_bkash_personal_number'] ?? '')) === '') {
            return back()
                ->withInput()
                ->withErrors([
                    'payment_bkash_personal_number' => 'bKash Personal সক্রিয় করতে আপনার বিকাশ নম্বর লিখুন।',
                ]);
        }

        if ($bankEnabled) {
            $hasValidBank = collect($validated['bank_accounts'] ?? [])
                ->contains(static function ($row): bool {
                    if (! is_array($row)) {
                        return false;
                    }

                    $active = array_key_exists('is_active', $row)
                        ? filter_var($row['is_active'], FILTER_VALIDATE_BOOLEAN)
                        : true;

                    return $active
                        && trim((string) ($row['bank_name'] ?? '')) !== ''
                        && trim((string) ($row['account_number'] ?? '')) !== '';
                });

            if (! $hasValidBank) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'bank_accounts' => 'Bank Transfer সক্রিয় করতে কমপক্ষে একটি সক্রিয় ব্যাংক অ্যাকাউন্ট (ব্যাংকের নাম ও অ্যাকাউন্ট নম্বরসহ) যোগ করুন।',
                    ]);
            }
        }

        $gatewayService->updateAdminConfig(
            array_merge($validated, [
                'payment_cod_enabled' => $codEnabled,
                'payment_bkash_merchant_enabled' => $merchantEnabled,
                'payment_bkash_merchant_sandbox' => $request->boolean('payment_bkash_merchant_sandbox'),
                'payment_bkash_merchant_auto_confirm' => $request->boolean('payment_bkash_merchant_auto_confirm'),
                'payment_bkash_personal_enabled' => $personalEnabled,
                'payment_bkash_personal_require_proof' => $request->boolean('payment_bkash_personal_require_proof'),
                'payment_bank_transfer_enabled' => $bankEnabled,
                'payment_bank_transfer_require_proof' => $request->boolean('payment_bank_transfer_require_proof'),
                'payment_pre_order_allow_advance_online' => $request->boolean('payment_pre_order_allow_advance_online'),
            ]),
            $request->file('payment_bkash_personal_qr'),
            $request->boolean('remove_bkash_personal_qr'),
        );

        return redirect()
            ->route('admin.payment-gateways.index')
            ->with('success', 'পেমেন্ট গেটওয়ে কনফিগারেশন সফলভাবে সংরক্ষণ করা হয়েছে।');
    }

    public function testBkash(Request $request, BkashMerchantService $bkashService): JsonResponse
    {
        $result = $bkashService->testConnection([
            'sandbox' => $request->boolean('sandbox'),
            'app_key' => $request->input('app_key'),
            'app_secret' => $request->input('app_secret'),
            'username' => $request->input('username'),
            'password' => $request->input('password'),
        ]);

        return response()->json($result, $result['success'] ? 200 : 422);
    }
}
