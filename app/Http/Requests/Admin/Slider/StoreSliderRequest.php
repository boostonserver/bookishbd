<?php

namespace App\Http\Requests\Admin\Slider;

use Illuminate\Foundation\Http\FormRequest;

class StoreSliderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user('admin')?->can('slider.create') === true;
    }

    public function rules(): array
    {
        return [
            'badge' => [
                'nullable',
                'string',
                'max:120',
            ],
            'title' => [
                'nullable',
                'string',
                'max:255',
            ],
            'subtitle' => [
                'nullable',
                'string',
                'max:1500',
            ],
            'button_text' => [
                'nullable',
                'string',
                'max:100',
            ],
            'button_url' => [
                'nullable',
                'string',
                'max:2048',
            ],
            'open_in_new_tab' => [
                'nullable',
                'boolean',
            ],
            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp,avif',
                'max:5120',
                'required_without:image_path',
            ],
            'image_path' => [
                'nullable',
                'string',
                'max:500',
                'required_without:image',
            ],
            'image_alt' => [
                'nullable',
                'string',
                'max:255',
            ],
            'sort_order' => [
                'required',
                'integer',
                'min:0',
                'max:65535',
            ],
            'is_active' => [
                'nullable',
                'boolean',
            ],
            'starts_at' => [
                'nullable',
                'date',
            ],
            'ends_at' => [
                'nullable',
                'date',
                'after_or_equal:starts_at',
            ],
        ];
    }
}