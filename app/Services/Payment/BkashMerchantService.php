<?php

declare(strict_types=1);

namespace App\Services\Payment;

use App\Models\Order;
use App\Models\OrderPayment;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;

final class BkashMerchantService
{
    private const SANDBOX_BASE_URL = 'https://tokenized.sandbox.bka.sh/v1.2.0-beta';

    private const LIVE_BASE_URL = 'https://tokenized.pay.bka.sh/v1.2.0-beta';

    private const REQUEST_TIMEOUT_SECONDS = 25;

    public function __construct(
        private readonly PaymentGatewayService $gatewayService,
    ) {}

    /**
     * Initiate a bKash Tokenized Checkout session for an order payment.
     *
     * @return array{
     *     payment_id: string,
     *     bkash_url: string,
     *     merchant_invoice_number: string,
     *     amount: string,
     *     raw_response: array<string, mixed>
     * }
     */
    public function createPayment(Order $order, OrderPayment $payment): array
    {
        $credentials = $this->validatedCredentials();
        $idToken = $this->resolveIdToken($credentials);

        $amount = round((float) $payment->amount, 2);
        if ($amount <= 0) {
            throw new RuntimeException('Payable amount must be greater than zero.');
        }

        $merchantInvoiceNumber = $this->buildMerchantInvoiceNumber($order, $payment);
        $payerReference = $this->sanitizePayerReference(
            $order->customer_phone ?: $order->public_id
        );

        $payload = [
            'mode' => '0011',
            'payerReference' => $payerReference,
            'callbackURL' => route('payments.bkash.callback'),
            'amount' => number_format($amount, 2, '.', ''),
            'currency' => 'BDT',
            'intent' => 'sale',
            'merchantInvoiceNumber' => $merchantInvoiceNumber,
        ];

        $response = $this->sendAuthorizedRequest(
            $credentials,
            '/tokenized/checkout/create',
            $payload,
            $idToken
        );

        // Retry once with a fresh token if bKash reports expired authorization.
        if ($response->status() === 401) {
            $idToken = $this->grantToken($credentials, true);
            $response = $this->sendAuthorizedRequest(
                $credentials,
                '/tokenized/checkout/create',
                $payload,
                $idToken
            );
        }

        $data = $this->decodeResponse($response, 'bKash payment creation');

        if (
            ($data['statusCode'] ?? null) !== '0000'
            || empty($data['paymentID'])
            || empty($data['bkashURL'])
        ) {
            $message = (string) ($data['statusMessage'] ?? $data['errorMessage'] ?? 'Unable to initialize bKash payment.');
            Log::warning('bKash Merchant createPayment rejected', [
                'order_number' => $order->order_number,
                'payment_public_id' => $payment->public_id,
                'statusCode' => $data['statusCode'] ?? null,
                'statusMessage' => $message,
            ]);

            throw new RuntimeException('বিকাশ গেটওয়ে ত্রুটি: '.$message);
        }

        return [
            'payment_id' => (string) $data['paymentID'],
            'bkash_url' => (string) $data['bkashURL'],
            'merchant_invoice_number' => $merchantInvoiceNumber,
            'amount' => (string) ($data['amount'] ?? $payload['amount']),
            'raw_response' => $data,
        ];
    }

    /**
     * Execute an authorized bKash payment and fall back to status query when ambiguous.
     *
     * @return array<string, mixed>
     */
    public function executePayment(string $paymentId): array
    {
        $credentials = $this->validatedCredentials();
        $idToken = $this->resolveIdToken($credentials);

        try {
            $response = $this->sendAuthorizedRequest(
                $credentials,
                '/tokenized/checkout/execute',
                ['paymentID' => $paymentId],
                $idToken
            );

            if ($response->status() === 401) {
                $idToken = $this->grantToken($credentials, true);
                $response = $this->sendAuthorizedRequest(
                    $credentials,
                    '/tokenized/checkout/execute',
                    ['paymentID' => $paymentId],
                    $idToken
                );
            }

            $data = $this->decodeResponse($response, 'bKash payment execution');

            if (
                ($data['statusCode'] ?? null) === '0000'
                && strcasecmp((string) ($data['transactionStatus'] ?? ''), 'Completed') === 0
            ) {
                return $data;
            }

            // On uncertain execution state, query status before declaring failure.
            if (in_array((string) ($data['statusCode'] ?? ''), ['2023', '2056', ''], true)) {
                $queried = $this->queryPayment($paymentId, $credentials, $idToken);
                if (
                    ($queried['statusCode'] ?? null) === '0000'
                    && strcasecmp((string) ($queried['transactionStatus'] ?? ''), 'Completed') === 0
                ) {
                    return $queried;
                }
            }

            return $data;
        } catch (Throwable $exception) {
            Log::warning('bKash executePayment failed; attempting queryPayment fallback', [
                'payment_id' => $paymentId,
                'error' => $exception->getMessage(),
            ]);

            return $this->queryPayment($paymentId, $credentials, $idToken);
        }
    }

    /**
     * Query the authoritative status of a bKash payment.
     *
     * @param  array<string, mixed>|null  $credentials
     * @return array<string, mixed>
     */
    public function queryPayment(
        string $paymentId,
        ?array $credentials = null,
        ?string $idToken = null,
    ): array {
        $credentials ??= $this->validatedCredentials();
        $idToken ??= $this->resolveIdToken($credentials);

        $response = $this->sendAuthorizedRequest(
            $credentials,
            '/tokenized/checkout/payment/status',
            ['paymentID' => $paymentId],
            $idToken
        );

        if ($response->status() === 401) {
            $idToken = $this->grantToken($credentials, true);
            $response = $this->sendAuthorizedRequest(
                $credentials,
                '/tokenized/checkout/payment/status',
                ['paymentID' => $paymentId],
                $idToken
            );
        }

        return $this->decodeResponse($response, 'bKash payment status query');
    }

    /**
     * Test Admin credentials by issuing a fresh token grant call directly.
     *
     * @param  array<string, mixed>  $overrideCredentials
     * @return array{
     *     success: bool,
     *     mode: string,
     *     message: string
     * }
     */
    public function testConnection(array $overrideCredentials = []): array
    {
        $stored = $this->gatewayService->merchantCredentials();

        $credentials = [
            'enabled' => true,
            'sandbox' => array_key_exists('sandbox', $overrideCredentials)
                ? (bool) $overrideCredentials['sandbox']
                : $stored['sandbox'],
            'app_key' => trim((string) ($overrideCredentials['app_key'] ?? '')) !== ''
                ? trim((string) $overrideCredentials['app_key'])
                : $stored['app_key'],
            'app_secret' => trim((string) ($overrideCredentials['app_secret'] ?? '')) !== ''
                ? trim((string) $overrideCredentials['app_secret'])
                : $stored['app_secret'],
            'username' => trim((string) ($overrideCredentials['username'] ?? '')) !== ''
                ? trim((string) $overrideCredentials['username'])
                : $stored['username'],
            'password' => trim((string) ($overrideCredentials['password'] ?? '')) !== ''
                ? trim((string) $overrideCredentials['password'])
                : $stored['password'],
        ];

        $mode = $credentials['sandbox'] ? 'Sandbox' : 'Live';

        if (
            $credentials['app_key'] === ''
            || $credentials['app_secret'] === ''
            || $credentials['username'] === ''
            || $credentials['password'] === ''
        ) {
            return [
                'success' => false,
                'mode' => $mode,
                'message' => 'App Key, App Secret, Username, এবং Password সবগুলো ঘর পূরণ করুন।',
            ];
        }

        try {
            $token = $this->grantToken($credentials, false);

            return [
                'success' => $token !== '',
                'mode' => $mode,
                'message' => $token !== ''
                    ? "bKash {$mode} API connection successful! Token granted."
                    : "bKash {$mode} API did not return a valid token.",
            ];
        } catch (Throwable $exception) {
            return [
                'success' => false,
                'mode' => $mode,
                'message' => $exception->getMessage(),
            ];
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedCredentials(): array
    {
        $credentials = $this->gatewayService->merchantCredentials();

        if (! $credentials['enabled']) {
            throw new RuntimeException('বিকাশ মার্চেন্ট অনলাইন গেটওয়ে বর্তমানে সক্রিয় নয়।');
        }

        if (
            $credentials['app_key'] === ''
            || $credentials['app_secret'] === ''
            || $credentials['username'] === ''
            || $credentials['password'] === ''
        ) {
            throw new RuntimeException('বিকাশ মার্চেন্ট API তথ্য অসম্পূর্ণ রয়েছে।');
        }

        return $credentials;
    }

    /**
     * @param  array<string, mixed>  $credentials
     */
    private function baseUrl(array $credentials): string
    {
        return ! empty($credentials['sandbox'])
            ? self::SANDBOX_BASE_URL
            : self::LIVE_BASE_URL;
    }

    /**
     * @param  array<string, mixed>  $credentials
     */
    private function tokenCacheKey(array $credentials): string
    {
        return 'bkash_merchant_token:'.md5(
            (string) $credentials['app_key']
            .'|'.(string) $credentials['username']
            .'|'.(! empty($credentials['sandbox']) ? '1' : '0')
        );
    }

    /**
     * @param  array<string, mixed>  $credentials
     */
    private function resolveIdToken(array $credentials): string
    {
        $cacheKey = $this->tokenCacheKey($credentials);
        $cached = Cache::get($cacheKey);

        if (is_string($cached) && $cached !== '') {
            return $cached;
        }

        return $this->grantToken($credentials, true);
    }

    /**
     * @param  array<string, mixed>  $credentials
     */
    private function grantToken(array $credentials, bool $shouldCache): string
    {
        $url = $this->baseUrl($credentials).'/tokenized/checkout/token/grant';

        $response = Http::timeout(self::REQUEST_TIMEOUT_SECONDS)
            ->acceptJson()
            ->withHeaders([
                'Content-Type' => 'application/json',
                'username' => (string) $credentials['username'],
                'password' => (string) $credentials['password'],
            ])
            ->post($url, [
                'app_key' => (string) $credentials['app_key'],
                'app_secret' => (string) $credentials['app_secret'],
            ]);

        $data = $this->decodeResponse($response, 'bKash token grant');

        $token = trim((string) ($data['id_token'] ?? ''));

        if ($token === '' || (($data['statusCode'] ?? '0000') !== '0000' && isset($data['statusCode']))) {
            $message = (string) ($data['statusMessage'] ?? $data['msg'] ?? 'bKash authentication failed.');
            throw new RuntimeException($message);
        }

        if ($shouldCache) {
            $ttlSeconds = max(300, min(3000, ((int) ($data['expires_in'] ?? 3600)) - 300));
            Cache::put($this->tokenCacheKey($credentials), $token, now()->addSeconds($ttlSeconds));
        }

        return $token;
    }

    /**
     * @param  array<string, mixed>  $credentials
     * @param  array<string, mixed>  $payload
     */
    private function sendAuthorizedRequest(
        array $credentials,
        string $endpoint,
        array $payload,
        string $idToken,
    ): Response {
        $url = $this->baseUrl($credentials).$endpoint;

        return Http::timeout(self::REQUEST_TIMEOUT_SECONDS)
            ->acceptJson()
            ->withHeaders([
                'Content-Type' => 'application/json',
                'Authorization' => $idToken,
                'X-APP-Key' => (string) $credentials['app_key'],
            ])
            ->post($url, $payload);
    }

    /**
     * @return array<string, mixed>
     */
    private function decodeResponse(Response $response, string $context): array
    {
        $json = $response->json();

        if (! is_array($json)) {
            Log::error("{$context}: Non-JSON response received", [
                'status' => $response->status(),
                'body_snippet' => mb_substr($response->body(), 0, 500),
            ]);

            throw new RuntimeException("{$context} returned an invalid response (HTTP {$response->status()}).");
        }

        return $json;
    }

    private function buildMerchantInvoiceNumber(Order $order, OrderPayment $payment): string
    {
        $suffix = strtoupper(substr(str_replace('-', '', (string) $payment->public_id), -6));

        return substr($order->order_number.'-'.$suffix, 0, 48);
    }

    private function sanitizePayerReference(string $raw): string
    {
        $clean = preg_replace('/[^0-9A-Za-z]/', '', $raw) ?: 'BookishBD';

        return substr($clean, 0, 30);
    }
}
