<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin\Coupon;

use App\Enums\CouponType;
use App\Models\Coupon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateCouponRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user('admin')?->can('coupon.update') ?? true;
    }

    protected function prepareForValidation(): void
    {
        $code = strtoupper(trim((string) $this->input('code', '')));
        $type = $this->input('type', CouponType::Percentage->value);
        $amount = $this->input('amount');
        if ($type === CouponType::FreeShipping->value && ($amount === null || $amount === '')) {
            $amount = 0;
        }

        // Normalize customer emails & phones if entered as newline or comma delimited text
        $customerEmails = $this->input('customer_emails');
        if (is_string($customerEmails)) {
            $customerEmails = array_values(array_filter(array_map('trim', preg_split('/[\r\n,]+/', $customerEmails))));
        }

        $customerPhones = $this->input('customer_phones');
        if (is_string($customerPhones)) {
            $customerPhones = array_values(array_filter(array_map('trim', preg_split('/[\r\n,]+/', $customerPhones))));
        }

        $this->merge([
            'code' => $code,
            'amount' => $amount,
            'exclude_sale_items' => $this->boolean('exclude_sale_items'),
            'allow_on_combos' => $this->boolean('allow_on_combos'),
            'allow_on_preorders' => $this->boolean('allow_on_preorders'),
            'individual_use_only' => $this->boolean('individual_use_only'),
            'is_active' => $this->has('is_active') ? $this->boolean('is_active') : false,
            'customer_emails' => $customerEmails,
            'customer_phones' => $customerPhones,
        ]);
    }

    public function rules(): array
    {
        /** @var Coupon|string|int $coupon */
        $coupon = $this->route('coupon');
        $couponId = $coupon instanceof Coupon ? $coupon->id : (int) $coupon;

        return [
            'code' => ['required', 'string', 'max:64', 'alpha_dash:ascii', Rule::unique('coupons', 'code')->ignore($couponId)],
            'name' => ['nullable', 'string', 'max:191'],
            'description' => ['nullable', 'string', 'max:2000'],
            'type' => ['required', Rule::enum(CouponType::class)],
            'amount' => ['required_unless:type,'.CouponType::FreeShipping->value, 'numeric', 'min:0'],
            'max_discount_amount' => ['nullable', 'numeric', 'min:0'],
            'min_spend' => ['nullable', 'numeric', 'min:0'],
            'max_spend' => ['nullable', 'numeric', 'min:0'],
            'exclude_sale_items' => ['nullable', 'boolean'],
            'allow_on_combos' => ['nullable', 'boolean'],
            'allow_on_preorders' => ['nullable', 'boolean'],
            'individual_use_only' => ['nullable', 'boolean'],
            'target_type' => ['required', 'string', Rule::in(['all', 'category', 'product', 'customer'])],
            'target_ids' => ['nullable', 'array'],
            'target_ids.*' => ['integer'],
            'customer_emails' => ['nullable', 'array'],
            'customer_emails.*' => ['string', 'email'],
            'customer_phones' => ['nullable', 'array'],
            'customer_phones.*' => ['string'],
            'usage_limit_total' => ['nullable', 'integer', 'min:1'],
            'usage_limit_per_user' => ['nullable', 'integer', 'min:1'],
            'starts_at' => ['nullable', 'date'],
            'expires_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v): void {
            if ($this->input('type') === CouponType::Percentage->value) {
                $amount = (float) $this->input('amount', 0);
                if ($amount <= 0 || $amount > 100) {
                    $v->errors()->add('amount', 'Percentage discount must be between 1 and 100.');
                }
            }

            if ($this->input('target_type') === 'category' && empty($this->input('target_ids'))) {
                $v->errors()->add('target_ids', 'Please select at least one eligible category.');
            }

            if ($this->input('target_type') === 'product' && empty($this->input('target_ids'))) {
                $v->errors()->add('target_ids', 'Please select at least one eligible product.');
            }
        });
    }
}
