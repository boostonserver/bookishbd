<?php

declare(strict_types=1);

namespace App\Services\Payment;

use App\Enums\PaymentMethod;
use App\Models\Setting;
use App\Services\SettingService;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

final class PaymentGatewayService
{
    private const PROOF_DISK = 'local';

    private const PUBLIC_DISK = 'public';

    public function __construct(
        private readonly SettingService $settingService,
    ) {}

    public function encryptSecret(?string $plainValue): string
    {
        $trimmed = trim((string) $plainValue);

        if ($trimmed === '') {
            return '';
        }

        return Crypt::encryptString($trimmed);
    }

    public function decryptSecret(?string $storedValue): string
    {
        $trimmed = trim((string) $storedValue);

        if ($trimmed === '') {
            return '';
        }

        try {
            return Crypt::decryptString($trimmed);
        } catch (DecryptException) {
            return $trimmed;
        }
    }

    public function isCodEnabled(): bool
    {
        return (bool) $this->settingService->get('payment_cod_enabled', true);
    }

    public function codNote(): string
    {
        $note = trim((string) $this->settingService->get(
            'payment_cod_note',
            'পণ্য হাতে পেয়ে ডেলিভারিম্যানের কাছে নগদ অর্থ পরিশোধ করুন।'
        ));

        return $note !== ''
            ? $note
            : 'পণ্য হাতে পেয়ে ডেলিভারিম্যানের কাছে নগদ অর্থ পরিশোধ করুন।';
    }

    public function isBkashMerchantEnabled(): bool
    {
        return (bool) $this->settingService->get('payment_bkash_merchant_enabled', false)
            && $this->isBkashMerchantConfigured();
    }

    public function isBkashMerchantConfigured(): bool
    {
        $credentials = $this->merchantCredentials();

        return $credentials['app_key'] !== ''
            && $credentials['app_secret'] !== ''
            && $credentials['username'] !== ''
            && $credentials['password'] !== '';
    }

    /**
     * @return array{
     *     enabled: bool,
     *     sandbox: bool,
     *     app_key: string,
     *     app_secret: string,
     *     username: string,
     *     password: string,
     *     auto_confirm: bool
     * }
     */
    public function merchantCredentials(): array
    {
        return [
            'enabled' => (bool) $this->settingService->get('payment_bkash_merchant_enabled', false),
            'sandbox' => (bool) $this->settingService->get('payment_bkash_merchant_sandbox', true),
            'app_key' => trim((string) $this->settingService->get('payment_bkash_merchant_app_key', '')),
            'app_secret' => $this->decryptSecret(
                (string) $this->settingService->get('payment_bkash_merchant_app_secret', '')
            ),
            'username' => trim((string) $this->settingService->get('payment_bkash_merchant_username', '')),
            'password' => $this->decryptSecret(
                (string) $this->settingService->get('payment_bkash_merchant_password', '')
            ),
            'auto_confirm' => (bool) $this->settingService->get('payment_bkash_merchant_auto_confirm', true),
        ];
    }

    public function isBkashPersonalEnabled(): bool
    {
        return (bool) $this->settingService->get('payment_bkash_personal_enabled', false)
            && $this->bkashPersonalNumber() !== '';
    }

    public function bkashPersonalNumber(): string
    {
        return trim((string) $this->settingService->get('payment_bkash_personal_number', ''));
    }

    public function bkashPersonalAccountType(): string
    {
        $type = trim((string) $this->settingService->get('payment_bkash_personal_account_type', 'personal'));

        return in_array($type, ['personal', 'agent'], true) ? $type : 'personal';
    }

    public function bkashPersonalQrUrl(): ?string
    {
        $path = trim((string) $this->settingService->get('payment_bkash_personal_qr', ''));

        if ($path === '') {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://', '/'])) {
            return $path;
        }

        return asset('storage/'.ltrim($path, '/'));
    }

    public function isBkashPersonalProofRequired(): bool
    {
        return (bool) $this->settingService->get('payment_bkash_personal_require_proof', false);
    }

    public function bkashPersonalInstructions(): string
    {
        $text = trim((string) $this->settingService->get(
            'payment_bkash_personal_instructions',
            'নিচের বিকাশ নম্বরে "Send Money" করে আপনার বিকাশ নম্বর ও Transaction ID (TrxID) লিখে অর্ডার নিশ্চিত করুন।'
        ));

        return $text !== ''
            ? $text
            : 'নিচের বিকাশ নম্বরে "Send Money" করে আপনার বিকাশ নম্বর ও Transaction ID (TrxID) লিখে অর্ডার নিশ্চিত করুন।';
    }

    public function isBankTransferEnabled(): bool
    {
        return (bool) $this->settingService->get('payment_bank_transfer_enabled', false)
            && $this->bankAccounts(true) !== [];
    }

    public function isBankTransferProofRequired(): bool
    {
        return (bool) $this->settingService->get('payment_bank_transfer_require_proof', false);
    }

    public function bankTransferInstructions(): string
    {
        $text = trim((string) $this->settingService->get(
            'payment_bank_transfer_instructions',
            'পছন্দের ব্যাংক অ্যাকাউন্টে ফান্ড ট্রান্সফার বা ডিপোজিট করে Transaction Reference অথবা পেমেন্ট রসিদ/স্ক্রিনশট আপলোড করুন।'
        ));

        return $text !== ''
            ? $text
            : 'পছন্দের ব্যাংক অ্যাকাউন্টে ফান্ড ট্রান্সফার বা ডিপোজিট করে Transaction Reference অথবা পেমেন্ট রসিদ/স্ক্রিনশট আপলোড করুন।';
    }

    public function allowPreOrderAdvanceOnline(): bool
    {
        return (bool) $this->settingService->get('payment_pre_order_allow_advance_online', true);
    }

    /**
     * @return list<array{
     *     id: string,
     *     bank_name: string,
     *     branch_name: string,
     *     account_title: string,
     *     account_number: string,
     *     routing_number: string,
     *     is_active: bool
     * }>
     */
    public function bankAccounts(bool $activeOnly = true): array
    {
        $raw = $this->settingService->get('payment_bank_accounts', []);

        if (is_string($raw)) {
            $decoded = json_decode($raw, true);
            $raw = is_array($decoded) ? $decoded : [];
        }

        if (! is_array($raw)) {
            return [];
        }

        $accounts = [];

        foreach ($raw as $index => $item) {
            if (! is_array($item)) {
                continue;
            }

            $bankName = trim((string) ($item['bank_name'] ?? ''));
            $accountNumber = trim((string) ($item['account_number'] ?? ''));

            if ($bankName === '' || $accountNumber === '') {
                continue;
            }

            $isActive = array_key_exists('is_active', $item)
                ? filter_var($item['is_active'], FILTER_VALIDATE_BOOLEAN)
                : true;

            if ($activeOnly && ! $isActive) {
                continue;
            }

            $id = trim((string) ($item['id'] ?? ''));
            if ($id === '') {
                $id = 'bank_'.($index + 1);
            }

            $accounts[] = [
                'id' => $id,
                'bank_name' => $bankName,
                'branch_name' => trim((string) ($item['branch_name'] ?? '')),
                'account_title' => trim((string) ($item['account_title'] ?? '')),
                'account_number' => $accountNumber,
                'routing_number' => trim((string) ($item['routing_number'] ?? '')),
                'is_active' => $isActive,
            ];
        }

        return $accounts;
    }

    /**
     * @return array{
     *     id: string,
     *     bank_name: string,
     *     branch_name: string,
     *     account_title: string,
     *     account_number: string,
     *     routing_number: string,
     *     is_active: bool
     * }|null
     */
    public function findBankAccount(string $bankId): ?array
    {
        $target = trim($bankId);

        if ($target === '') {
            return null;
        }

        foreach ($this->bankAccounts(true) as $account) {
            if ($account['id'] === $target) {
                return $account;
            }
        }

        return null;
    }

    /**
     * @return list<string>
     */
    public function enabledCheckoutMethodValues(): array
    {
        $methods = [];

        if ($this->isCodEnabled()) {
            $methods[] = PaymentMethod::CashOnDelivery->value;
        }

        if ($this->isBkashMerchantEnabled()) {
            $methods[] = PaymentMethod::BkashMerchant->value;
        }

        if ($this->isBkashPersonalEnabled()) {
            $methods[] = PaymentMethod::BkashPersonal->value;
        }

        if ($this->isBankTransferEnabled()) {
            $methods[] = PaymentMethod::BankTransfer->value;
        }

        return $methods;
    }

    public function defaultCheckoutMethod(): string
    {
        $enabled = $this->enabledCheckoutMethodValues();

        if ($enabled !== []) {
            return $enabled[0];
        }

        return PaymentMethod::CashOnDelivery->value;
    }

    public function firstOnlineMethod(): ?string
    {
        foreach ([
            PaymentMethod::BkashMerchant->value,
            PaymentMethod::BkashPersonal->value,
            PaymentMethod::BankTransfer->value,
        ] as $candidate) {
            if (in_array($candidate, $this->enabledCheckoutMethodValues(), true)) {
                return $candidate;
            }
        }

        return null;
    }

    /**
     * Public checkout configuration safe to serialize for storefront rendering.
     *
     * @return array<string, mixed>
     */
    public function publicCheckoutConfig(): array
    {
        return [
            'enabled_methods' => $this->enabledCheckoutMethodValues(),
            'default_method' => $this->defaultCheckoutMethod(),
            'first_online_method' => $this->firstOnlineMethod(),
            'allow_pre_order_advance_online' => $this->allowPreOrderAdvanceOnline(),
            'cod' => [
                'enabled' => $this->isCodEnabled(),
                'note' => $this->codNote(),
            ],
            'bkash_merchant' => [
                'enabled' => $this->isBkashMerchantEnabled(),
                'sandbox' => (bool) $this->settingService->get('payment_bkash_merchant_sandbox', true),
            ],
            'bkash_personal' => [
                'enabled' => $this->isBkashPersonalEnabled(),
                'number' => $this->bkashPersonalNumber(),
                'account_type' => $this->bkashPersonalAccountType(),
                'qr_url' => $this->bkashPersonalQrUrl(),
                'require_proof' => $this->isBkashPersonalProofRequired(),
                'instructions' => $this->bkashPersonalInstructions(),
            ],
            'bank_transfer' => [
                'enabled' => $this->isBankTransferEnabled(),
                'accounts' => $this->bankAccounts(true),
                'require_proof' => $this->isBankTransferProofRequired(),
                'instructions' => $this->bankTransferInstructions(),
            ],
        ];
    }

    /**
     * Store uploaded payment proof securely in private storage.
     *
     * @return array{
     *     disk: string,
     *     path: string,
     *     original_name: string,
     *     mime_type: string,
     *     size: int
     * }
     */
    public function storePaymentProof(UploadedFile $file, string $prefix = 'proof'): array
    {
        $extension = strtolower($file->getClientOriginalExtension() ?: $file->guessExtension() ?: 'bin');
        $safePrefix = preg_replace('/[^a-zA-Z0-9_-]/', '', $prefix) ?: 'proof';
        $directory = 'payment-proofs/'.now()->format('Y/m');
        $filename = $safePrefix.'_'.Str::uuid()->toString().'.'.$extension;

        $storedPath = Storage::disk(self::PROOF_DISK)->putFileAs(
            $directory,
            $file,
            $filename
        );

        if ($storedPath === false) {
            throw new \RuntimeException('Failed to store payment proof file.');
        }

        return [
            'disk' => self::PROOF_DISK,
            'path' => $storedPath,
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => (string) ($file->getClientMimeType() ?: $file->getMimeType() ?: 'application/octet-stream'),
            'size' => (int) ($file->getSize() ?: 0),
        ];
    }

    /**
     * Configuration payload for the Admin Payment Gateways panel.
     *
     * @return array<string, mixed>
     */
    public function adminConfigData(): array
    {
        $credentials = $this->merchantCredentials();

        return [
            'cod_enabled' => $this->isCodEnabled(),
            'cod_note' => $this->codNote(),
            'bkash_merchant_enabled' => $credentials['enabled'],
            'bkash_merchant_sandbox' => $credentials['sandbox'],
            'bkash_merchant_configured' => $this->isBkashMerchantConfigured(),
            'bkash_merchant_app_key' => $credentials['app_key'],
            'has_bkash_app_secret' => $credentials['app_secret'] !== '',
            'bkash_merchant_username' => $credentials['username'],
            'has_bkash_password' => $credentials['password'] !== '',
            'bkash_merchant_auto_confirm' => $credentials['auto_confirm'],
            'bkash_personal_enabled' => (bool) $this->settingService->get('payment_bkash_personal_enabled', false),
            'bkash_personal_number' => $this->bkashPersonalNumber(),
            'bkash_personal_account_type' => $this->bkashPersonalAccountType(),
            'bkash_personal_qr_url' => $this->bkashPersonalQrUrl(),
            'bkash_personal_qr_path' => (string) $this->settingService->get('payment_bkash_personal_qr', ''),
            'bkash_personal_require_proof' => $this->isBkashPersonalProofRequired(),
            'bkash_personal_instructions' => $this->bkashPersonalInstructions(),
            'bank_transfer_enabled' => (bool) $this->settingService->get('payment_bank_transfer_enabled', false),
            'bank_accounts' => $this->bankAccounts(false),
            'bank_transfer_require_proof' => $this->isBankTransferProofRequired(),
            'bank_transfer_instructions' => $this->bankTransferInstructions(),
            'pre_order_allow_advance_online' => $this->allowPreOrderAdvanceOnline(),
        ];
    }

    /**
     * Save admin gateway settings, encrypting API secrets and normalizing bank accounts.
     *
     * @param  array<string, mixed>  $input
     */
    public function updateAdminConfig(
        array $input,
        ?UploadedFile $qrFile = null,
        bool $removeQr = false,
    ): void {
        $bankAccounts = $this->normalizeSubmittedBankAccounts(
            is_array($input['bank_accounts'] ?? null) ? $input['bank_accounts'] : []
        );

        $values = [
            'payment_cod_enabled' => (bool) ($input['payment_cod_enabled'] ?? false),
            'payment_cod_note' => trim((string) ($input['payment_cod_note'] ?? '')),
            'payment_bkash_merchant_enabled' => (bool) ($input['payment_bkash_merchant_enabled'] ?? false),
            'payment_bkash_merchant_sandbox' => (bool) ($input['payment_bkash_merchant_sandbox'] ?? true),
            'payment_bkash_merchant_app_key' => trim((string) ($input['payment_bkash_merchant_app_key'] ?? '')),
            'payment_bkash_merchant_username' => trim((string) ($input['payment_bkash_merchant_username'] ?? '')),
            'payment_bkash_merchant_auto_confirm' => (bool) ($input['payment_bkash_merchant_auto_confirm'] ?? true),
            'payment_bkash_personal_enabled' => (bool) ($input['payment_bkash_personal_enabled'] ?? false),
            'payment_bkash_personal_number' => trim((string) ($input['payment_bkash_personal_number'] ?? '')),
            'payment_bkash_personal_account_type' => in_array(
                (string) ($input['payment_bkash_personal_account_type'] ?? 'personal'),
                ['personal', 'agent'],
                true
            ) ? (string) $input['payment_bkash_personal_account_type'] : 'personal',
            'payment_bkash_personal_require_proof' => (bool) ($input['payment_bkash_personal_require_proof'] ?? false),
            'payment_bkash_personal_instructions' => trim((string) ($input['payment_bkash_personal_instructions'] ?? '')),
            'payment_bank_transfer_enabled' => (bool) ($input['payment_bank_transfer_enabled'] ?? false),
            'payment_bank_accounts' => $bankAccounts,
            'payment_bank_transfer_require_proof' => (bool) ($input['payment_bank_transfer_require_proof'] ?? false),
            'payment_bank_transfer_instructions' => trim((string) ($input['payment_bank_transfer_instructions'] ?? '')),
            'payment_pre_order_allow_advance_online' => (bool) ($input['payment_pre_order_allow_advance_online'] ?? true),
        ];

        $newAppSecret = trim((string) ($input['payment_bkash_merchant_app_secret'] ?? ''));
        if ($newAppSecret !== '') {
            $values['payment_bkash_merchant_app_secret'] = $this->encryptSecret($newAppSecret);
        }

        $newPassword = trim((string) ($input['payment_bkash_merchant_password'] ?? ''));
        if ($newPassword !== '') {
            $values['payment_bkash_merchant_password'] = $this->encryptSecret($newPassword);
        }

        $files = [];
        if ($qrFile instanceof UploadedFile) {
            $files['payment_bkash_personal_qr'] = $qrFile;
        }

        $this->settingService->updateMany($values, $files);

        if ($removeQr && ! ($qrFile instanceof UploadedFile)) {
            $this->clearBkashPersonalQr();
        }

        $this->clearBkashTokenCache();
    }

    public function clearBkashTokenCache(): void
    {
        try {
            $creds = $this->merchantCredentials();
            $cacheKey = 'bkash_merchant_token:'.md5(
                $creds['app_key'].'|'.$creds['username'].'|'.($creds['sandbox'] ? '1' : '0')
            );
            Cache::forget($cacheKey);
        } catch (\Throwable $exception) {
            Log::warning('Failed to clear bKash token cache', [
                'error' => $exception->getMessage(),
            ]);
        }
    }

    /**
     * @param  array<int|string, mixed>  $submitted
     * @return list<array<string, mixed>>
     */
    private function normalizeSubmittedBankAccounts(array $submitted): array
    {
        $normalized = [];

        foreach (array_values($submitted) as $index => $row) {
            if (! is_array($row)) {
                continue;
            }

            $bankName = trim((string) ($row['bank_name'] ?? ''));
            $accountNumber = trim((string) ($row['account_number'] ?? ''));

            if ($bankName === '' && $accountNumber === '') {
                continue;
            }

            $rawId = trim((string) ($row['id'] ?? ''));
            $safeId = preg_replace('/[^a-zA-Z0-9_-]/', '', $rawId) ?: '';

            $normalized[] = [
                'id' => $safeId !== '' ? $safeId : 'bank_'.($index + 1).'_'.substr(md5($bankName.'|'.$accountNumber), 0, 6),
                'bank_name' => $bankName,
                'branch_name' => trim((string) ($row['branch_name'] ?? '')),
                'account_title' => trim((string) ($row['account_title'] ?? '')),
                'account_number' => $accountNumber,
                'routing_number' => trim((string) ($row['routing_number'] ?? '')),
                'is_active' => array_key_exists('is_active', $row)
                    ? filter_var($row['is_active'], FILTER_VALIDATE_BOOLEAN)
                    : true,
            ];
        }

        return $normalized;
    }

    private function clearBkashPersonalQr(): void
    {
        $setting = Setting::query()
            ->where('key', 'payment_bkash_personal_qr')
            ->first();

        if (! $setting instanceof Setting) {
            return;
        }

        $oldPath = trim((string) $setting->value);
        $setting->update(['value' => null]);

        if ($oldPath !== '' && Storage::disk(self::PUBLIC_DISK)->exists($oldPath)) {
            Storage::disk(self::PUBLIC_DISK)->delete($oldPath);
        }

        $this->settingService->clearCache();
    }
}
