<?php

namespace App\Http\Requests\Storefront;

use Illuminate\Foundation\Http\FormRequest;

final class UpdateCartItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, array<int, string>> */
    public function rules(): array
    {
        return [
            'quantity' => ['required', 'integer', 'min:1', 'max:20'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'quantity.required' => 'পণ্যের পরিমাণ নির্বাচন করুন।',
            'quantity.integer' => 'পণ্যের পরিমাণ অবশ্যই পূর্ণসংখ্যা হতে হবে।',
            'quantity.min' => 'কমপক্ষে একটি পণ্য নির্বাচন করুন।',
            'quantity.max' => 'একবারে সর্বোচ্চ ২০টি পণ্য রাখা যাবে।',
        ];
    }
}
