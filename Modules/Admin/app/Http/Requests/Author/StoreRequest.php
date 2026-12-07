<?php

namespace Modules\Admin\Http\Requests\Author;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge([
            'slug' => $this->filled('slug') ? strtolower(trim((string) $this->slug)) : null,
            'country_code' => $this->filled('country_code')
                ? strtoupper(trim((string) $this->country_code))
                : null,
            'is_active' => $this->boolean('is_active'),
            'is_verified' => $this->boolean('is_verified'),
        ]);
    }

    public function authorize(): bool
    {
        return $this->user('admin')?->can('author.create') === true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'name_bn' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'string', 'email', 'max:255', Rule::unique('authors', 'email')],
            'phone' => ['nullable', 'string', 'max:50'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('authors', 'slug'),
            ],
            'bio' => ['nullable', 'string', 'max:10000'],
            'bio_bn' => ['nullable', 'string', 'max:10000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'media_photo_path' => ['nullable', 'string', 'max:2048'],
            'website' => ['nullable', 'url', 'max:2048'],
            'birth_date' => ['nullable', 'date', 'before_or_equal:today'],
            'death_date' => ['nullable', 'date', 'after_or_equal:birth_date', 'before_or_equal:today'],
            'country_code' => ['nullable', 'string', 'size:2', 'regex:/^[A-Z]{2}$/'],
            'is_active' => ['required', 'boolean'],
            'is_verified' => ['required', 'boolean'],
            'email_verified' => ['nullable', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name_bn' => 'Bangla name',
            'bio_bn' => 'Bangla biography',
            'country_code' => 'country code',
        ];
    }
}
