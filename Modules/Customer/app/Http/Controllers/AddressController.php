<?php

namespace Modules\Customer\Http\Controllers;

use App\Models\CustomerAddress;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Modules\Customer\Http\Requests\StoreAddressRequest;

final class AddressController
{
    public function index(Request $request): View
    {
        return view('customer::addresses.index', [
            'addresses' => $request->user('customer')->addresses()->get(),
        ]);
    }

    public function store(StoreAddressRequest $request): RedirectResponse
    {
        $customer = $request->user('customer');
        $data = $request->validated();
        $makeDefault = (bool) ($data['is_default'] ?? false) || ! $customer->addresses()->exists();
        $data['is_default'] = $makeDefault;

        DB::transaction(function () use ($customer, $data, $makeDefault): void {
            if ($makeDefault) {
                $customer->addresses()->update(['is_default' => false]);
            }

            $customer->addresses()->create($data);
        });

        return back()->with('status', 'Address saved successfully.');
    }

    public function update(StoreAddressRequest $request, int $address): RedirectResponse
    {
        $customer = $request->user('customer');
        $model = $customer->addresses()->findOrFail($address);
        $data = $request->validated();
        $makeDefault = (bool) ($data['is_default'] ?? false);

        DB::transaction(function () use ($customer, $model, $data, $makeDefault): void {
            if ($makeDefault) {
                $customer->addresses()->whereKeyNot($model->getKey())->update(['is_default' => false]);
            }

            $model->update($data);
        });

        return back()->with('status', 'Address updated successfully.');
    }

    public function destroy(Request $request, int $address): RedirectResponse
    {
        $customer = $request->user('customer');
        /** @var CustomerAddress $model */
        $model = $customer->addresses()->findOrFail($address);
        $wasDefault = $model->is_default;

        DB::transaction(function () use ($customer, $model, $wasDefault): void {
            $model->delete();

            if ($wasDefault) {
                $customer->addresses()->first()?->update(['is_default' => true]);
            }
        });

        return back()->with('status', 'Address removed.');
    }
}
