<?php

namespace App\Http\Requests\Storefront;

use Illuminate\Foundation\Http\FormRequest;

final class StoreCartItemRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        if ($this->has('product_id')) {
            $this->merge([
                'product_id' => trim((string) $this->input('product_id')),
            ]);
        }
    }

    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, array<int, string>> */
    public function rules(): array
    {
        return [
            // Supports the internal integer id and the public ULID used by older storefront cards.
            'product_id' => ['required', 'string', 'max:64'],
            'quantity' => ['required', 'integer', 'min:1', 'max:20'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'product_id.required' => 'পণ্যের পরিচিতি পাওয়া যায়নি।',
            'quantity.required' => 'পণ্যের পরিমাণ নির্বাচন করুন।',
            'quantity.integer' => 'পণ্যের পরিমাণ অবশ্যই পূর্ণসংখ্যা হতে হবে।',
            'quantity.min' => 'কমপক্ষে একটি পণ্য নির্বাচন করুন।',
            'quantity.max' => 'একবারে সর্বোচ্চ ২০টি পণ্য যোগ করা যাবে।',
        ];
    }
}
