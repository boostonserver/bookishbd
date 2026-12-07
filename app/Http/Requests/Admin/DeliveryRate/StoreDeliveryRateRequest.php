<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin\DeliveryRate;

use Illuminate\Foundation\Http\FormRequest;

class StoreDeliveryRateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user('admin')?->can('delivery-charge.create') === true;
    }

    protected function prepareForValidation(): void
    {
        $subAreas = $this->input('sub_areas');
        if (is_string($subAreas)) {
            $subAreas = array_values(array_filter(array_map('trim', explode(',', $subAreas))));
        }

        $this->merge([
            'zone_code' => trim((string) $this->input('zone_code')),
            'zone_name' => trim((string) $this->input('zone_name')),
            'shipping_method' => trim((string) $this->input('shipping_method')),
            'method_name' => trim((string) $this->input('method_name')),
            'base_weight_grams' => (int) $this->input('base_weight_grams', 1000),
            'base_charge' => (float) $this->input('base_charge', 0),
            'incremental_charge_per_kg' => (float) $this->input('incremental_charge_per_kg', 0),
            'sub_areas' => is_array($subAreas) ? $subAreas : null,
            'is_active' => $this->boolean('is_active'),
            'sort_order' => (int) $this->input('sort_order', 0),
        ]);
    }

    public function rules(): array
    {
        return [
            'zone_code' => ['required', 'string', 'max:50'],
            'zone_name' => ['required', 'string', 'max:120'],
            'shipping_method' => ['required', 'string', 'max:50'],
            'method_name' => ['required', 'string', 'max:120'],
            'base_weight_grams' => ['required', 'integer', 'min:100', 'max:100000'],
            'base_charge' => ['required', 'numeric', 'min:0', 'max:99999.99'],
            'incremental_charge_per_kg' => ['required', 'numeric', 'min:0', 'max:99999.99'],
            'sub_areas' => ['nullable', 'array'],
            'sub_areas.*' => ['string', 'max:80'],
            'is_active' => ['required', 'boolean'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:65535'],
        ];
    }
}
