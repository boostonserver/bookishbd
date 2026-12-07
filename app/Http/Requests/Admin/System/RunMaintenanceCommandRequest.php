<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin\System;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class RunMaintenanceCommandRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user('admin')?->can('system.maintenance.execute') === true;
    }

    public function rules(): array
    {
        return [
            'command' => [
                'required',
                'string',
                Rule::in(array_keys((array) config('system_maintenance.commands', []))),
            ],
            'confirmation' => ['nullable', 'string', 'max:80'],
            'password' => ['nullable', 'string', 'max:255'],
        ];
    }
}
