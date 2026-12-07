<?php

namespace App\Http\Requests\Admin\Order;

use App\Http\Requests\Admin\Concerns\NormalizesBanglaDigits;
use Illuminate\Foundation\Http\FormRequest;

class TrackOrderRequest extends FormRequest
{
    use NormalizesBanglaDigits;

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'order_number' => strtoupper(trim((string) $this->input('order_number'))),
            'phone' => $this->normalizeBangladeshPhone($this->input('phone')),
        ]);
    }

    public function rules(): array
    {
        return [
            'order_number' => ['required', 'string', 'max:32'],
            'phone' => ['required', 'regex:/^(?:\+?88)?01[3-9]\d{8}$/', 'max:32'],
        ];
    }
}
