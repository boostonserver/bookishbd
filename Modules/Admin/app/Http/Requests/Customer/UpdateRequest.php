<?php

namespace Modules\Admin\Http\Requests\Customer;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_active' => $this->boolean('is_active'),
            'is_verified' => $this->boolean('is_verified'),
        ]);
    }

    public function authorize(): bool
    {
        return $this->user('admin')?->can('customer.update') === true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email:rfc',
                'max:255',
                Rule::unique('customers', 'email')->ignore(
                    $this->route('customer')?->getKey()
                ),
            ],
            'phone' => ['nullable', 'string', 'max:50'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'media_photo_path' => ['nullable', 'string', 'max:2048'],
            'remove_photo' => ['nullable', 'boolean'],
            'is_active' => ['required', 'boolean'],
            'is_verified' => ['required', 'boolean'],
            'email_verified' => ['nullable', 'boolean'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ];
    }
}
