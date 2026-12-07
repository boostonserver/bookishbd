<?php

declare(strict_types=1);

namespace App\Http\Requests\Storefront;

use Illuminate\Foundation\Http\FormRequest;

final class UpdateComboCartItemRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array { return ['quantity' => ['required', 'integer', 'min:1', 'max:10']]; }
}
