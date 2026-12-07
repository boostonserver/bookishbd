<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin\DeliveryRate;

final class UpdateDeliveryRateRequest extends StoreDeliveryRateRequest
{
    public function authorize(): bool
    {
        return $this->user('admin')?->can('delivery-charge.update') === true;
    }
}
