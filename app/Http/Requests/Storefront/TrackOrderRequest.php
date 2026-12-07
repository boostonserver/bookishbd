<?php

namespace App\Http\Requests\Storefront;

use App\Support\BangladeshPhone;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

final class TrackOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * The tracking endpoint is consumed by storefront JavaScript.
     */
    public function expectsJson(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'order_number' => mb_strtoupper(
                trim((string) $this->input('order_number', ''))
            ),
            'phone' => BangladeshPhone::normalize(
                (string) $this->input('phone', '')
            ),
        ]);
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'order_number' => [
                'required',
                'string',
                'max:32',
                'regex:/^BB-\d{6}-[A-Z0-9]{8}$/',
            ],
            'phone' => [
                'required',
                'string',
                'regex:/^01[3-9]\d{8}$/',
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'order_number.required' => 'অর্ডার নম্বর লিখুন।',
            'order_number.regex' => 'সঠিক অর্ডার নম্বর লিখুন, যেমন BB-260729-E4ZFA7HS।',
            'phone.required' => 'অর্ডারে ব্যবহৃত মোবাইল নম্বর লিখুন।',
            'phone.regex' => 'সঠিক বাংলাদেশি মোবাইল নম্বর লিখুন, যেমন 01862004888।',
        ];
    }

    protected function failedValidation(Validator $validator): never
    {
        throw new HttpResponseException(
            response()->json([
                'message' => 'অর্ডার ট্র্যাকিং তথ্য যাচাই করুন।',
                'errors' => $validator->errors()->toArray(),
            ], 422)
        );
    }
}
