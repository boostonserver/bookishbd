<?php

namespace App\Http\Requests\Admin\Order;

use App\Enums\OrderStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateOrderStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user('admin')?->can('orders.update') ?? false;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::enum(OrderStatus::class)],
            'note' => ['nullable', 'string', 'max:500'],
            'is_customer_visible' => ['sometimes', 'boolean'],
            'force_preorder_cancellation' => ['sometimes', 'boolean'],
            'admin_note' => ['nullable', 'string', 'max:2000'],
            'courier_name' => ['nullable', 'required_if:status,shipped', 'string', 'max:100'],
            'tracking_code' => ['nullable', 'required_if:status,shipped', 'string', 'max:100'],
        ];
    }
}
