<?php

namespace Modules\Admin\Http\Requests\Publisher;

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
        return $this->user('admin')?->can('publisher.update') === true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email:rfc',
                'max:255',
                Rule::unique('publishers', 'email')->ignore(
                    $this->route('publisher')?->getKey()
                ),
            ],
            'phone' => ['nullable', 'string', 'max:50'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'media_photo_path' => ['nullable', 'string', 'max:2048'],
            'remove_photo' => ['nullable', 'boolean'],
            'address' => ['nullable', 'string', 'max:1000'],
            'website' => ['nullable', 'url', 'max:2048'],
            'description' => ['nullable', 'string', 'max:10000'],
            'description_bn' => ['nullable', 'string', 'max:10000'],
            'is_active' => ['required', 'boolean'],
            'is_verified' => ['required', 'boolean'],
            'email_verified' => ['nullable', 'boolean'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ];
    }
}
