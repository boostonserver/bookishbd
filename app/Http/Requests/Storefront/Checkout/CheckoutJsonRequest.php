<?php

namespace App\Http\Requests\Storefront\Checkout;

use App\Enums\PaymentMethod;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

abstract class CheckoutJsonRequest extends FormRequest
{
    /**
     * Checkout endpoints are called by the storefront JavaScript and must
     * never convert validation failures into browser redirects.
     */
    public function expectsJson(): bool
    {
        return true;
    }

    protected function failedValidation(Validator $validator): never
    {
        throw new HttpResponseException(
            response()->json([
                'message' => 'দেওয়া তথ্যগুলো যাচাই করুন।',
                'errors' => $validator->errors()->toArray(),
            ], 422)
        );
    }

    protected function failedAuthorization(): never
    {
        throw new HttpResponseException(
            response()->json([
                'message' => 'এই checkout অনুরোধটি অনুমোদিত নয়।',
                'errors' => [
                    'authorization' => ['Checkout অনুরোধটি সম্পন্ন করার অনুমতি পাওয়া যায়নি।'],
                ],
            ], 403)
        );
    }


    /** @return list<string> */
    protected function enabledPaymentMethods(): array
    {
        return array_values(array_map(
            static fn (PaymentMethod $method): string => $method->value,
            array_filter(
                PaymentMethod::cases(),
                static fn (PaymentMethod $method): bool => (bool) config(
                    "orders.payment_methods.{$method->value}.enabled",
                    false
                )
            )
        ));
    }

    protected function defaultPaymentMethod(): ?string
    {
        return $this->enabledPaymentMethods()[0] ?? null;
    }

    protected function normalizedCouponCode(): ?string
    {
        $coupon = trim((string) $this->input('coupon_code', ''));

        return $coupon === '' ? null : mb_strtoupper($coupon);
    }
}
