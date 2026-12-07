<?php

namespace Modules\Admin\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Modules\Admin\Http\Requests\Customer\StoreRequest;
use Modules\Admin\Http\Requests\Customer\UpdateRequest;
use Throwable;
use Yajra\DataTables\Facades\DataTables;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $this->requirePermission('customer.view');
        if ($request->ajax()) {
            $query = Customer::query()->withCount('orders')->latest('id');

            if ($request->boolean('trashed') || $request->input('status') === 'trash') {
                $query->onlyTrashed();
            } elseif ($request->input('status') === 'active') {
                $query->where('is_active', true);
            } elseif ($request->input('status') === 'suspended') {
                $query->where('is_active', false);
            }

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('checkbox', function (Customer $customer): string {
                    return '<input type="checkbox" name="ids[]" value="'.$customer->id.'" class="customer-row-cb">';
                })
                ->editColumn('customer', function (Customer $customer): string {
                    $photoUrl = $customer->photo_url ?: 'https://ui-avatars.com/api/?name='.urlencode($customer->name).'&background=0D8ABC&color=fff';
                    $html = '<div class="d-flex align-items-center">';
                    $html .= '<img src="'.e($photoUrl).'" alt="'.e($customer->name).'" class="img-circle mr-2" style="width:36px;height:36px;object-fit:cover;border:1.5px solid #0d8abc;">';
                    $html .= '<div>';
                    $html .= '<strong class="text-dark d-block">'.e($customer->name).'</strong>';
                    if ($customer->phone) {
                        $html .= '<small class="text-muted d-block"><i class="fas fa-phone mr-1"></i>'.e($customer->phone).'</small>';
                    }
                    $html .= '</div>';
                    $html .= '</div>';

                    return $html;
                })
                ->editColumn('email_verified_at', function (Customer $customer): string {
                    $isVerified = $customer->is_verified || $customer->email_verified_at !== null;
                    $badgeClass = $isVerified ? 'btn-outline-success' : 'btn-outline-secondary';
                    $badgeText = $isVerified ? '<i class="fas fa-check-circle mr-1"></i>Verified' : 'Unverified';

                    return '<button type="button" class="btn btn-xs '.$badgeClass.' js-toggle-verify shadow-sm" data-url="'.route('admin.customers.toggle-verify', $customer).'" title="Click to toggle verification">'.$badgeText.'</button>';
                })
                ->addColumn('status', function (Customer $customer): string {
                    if ($customer->trashed()) {
                        return '<span class="badge badge-danger">Trashed</span>';
                    }

                    $isActive = $customer->is_active;
                    $btnClass = $isActive ? 'btn-outline-success' : 'btn-outline-danger';
                    $btnText = $isActive ? '<i class="fas fa-toggle-on mr-1"></i>Active' : '<i class="fas fa-toggle-off mr-1"></i>Suspended';

                    return '<button type="button" class="btn btn-xs '.$btnClass.' js-toggle-status shadow-sm" data-url="'.route('admin.customers.toggle-status', $customer).'" title="Click to toggle status">'.$btnText.'</button>';
                })
                ->editColumn('orders_count', fn (Customer $customer): string => '<span class="badge badge-info px-2 py-1">'.$customer->orders_count.' orders</span>')
                ->editColumn('created_at', fn (Customer $customer): string => $customer->created_at?->format('d M Y, h:i A') ?? '—')
                ->addColumn('action', function (Customer $customer) use ($request): string {
                    return view('admin::customers.partials.actions', [
                        'customer' => $customer,
                        'trashed' => $request->boolean('trashed') || $request->input('status') === 'trash',
                    ])->render();
                })
                ->rawColumns(['checkbox', 'customer', 'email_verified_at', 'status', 'orders_count', 'action'])
                ->make(true);
        }

        $total = Customer::count();
        $activeCount = Customer::where('is_active', true)->count();
        $suspendedCount = Customer::where('is_active', false)->count();
        $trashedCount = Customer::onlyTrashed()->count();

        return view('admin::customers.index', compact('total', 'activeCount', 'suspendedCount', 'trashedCount'));
    }

    public function bulkAction(Request $request)
    {
        $this->requirePermission('customer.update');

        $validated = $request->validate([
            'action' => ['required', 'string', 'in:active,suspended,verify,trash,restore,delete'],
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['required', 'integer'],
            'captcha_answer' => ['nullable', 'string'],
            'captcha_expected' => ['nullable', 'string'],
        ]);

        if ($validated['action'] === 'delete') {
            $this->requirePermission('customer.force-delete');
            $answer = trim((string) ($validated['captcha_answer'] ?? ''));
            $expected = trim((string) ($validated['captcha_expected'] ?? ''));
            if ($expected === '' || $answer !== $expected) {
                return back()->with('error', 'নিরাপত্তা ক্যাপচা সঠিক হয়নি! ডিলিট বাতিল করা হয়েছে।');
            }
        }

        $ids = $validated['ids'];
        $count = count($ids);

        match ($validated['action']) {
            'active' => Customer::whereIn('id', $ids)->update(['is_active' => true]),
            'suspended' => Customer::whereIn('id', $ids)->update(['is_active' => false]),
            'verify' => Customer::whereIn('id', $ids)->update(['is_verified' => true, 'email_verified_at' => now()]),
            'trash' => Customer::whereIn('id', $ids)->delete(),
            'restore' => Customer::onlyTrashed()->whereIn('id', $ids)->restore(),
            'delete' => Customer::onlyTrashed()->whereIn('id', $ids)->forceDelete(),
        };

        return back()->with('success', "{$count} জন কাস্টমারের ওপর বাল্ক অ্যাকশন সফলভাবে সম্পন্ন হয়েছে।");
    }

    public function create()
    {
        $this->requirePermission('customer.create');
        $customer = null;

        return view('admin::customers.create', compact('customer'));
    }

    public function store(StoreRequest $request)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active', true);
        $data['is_verified'] = $request->boolean('is_verified', false);

        if ($request->boolean('email_verified') || $data['is_verified']) {
            $data['email_verified_at'] = now();
        }

        $mediaPhotoPath = $request->input('media_photo_path');
        unset($data['photo'], $data['media_photo_path'], $data['email_verified']);

        $photoPath = null;

        try {
            if ($request->hasFile('photo')) {
                $photoPath = app(\App\Services\Image\ImageOptimizationService::class)->storeOptimized(
                    $request->file('photo'),
                    'customers',
                    'public',
                    600,
                    600,
                    85,
                    'webp'
                );
                $data['photo'] = $photoPath;
            } elseif (filled($mediaPhotoPath)) {
                $data['photo'] = $mediaPhotoPath;
            }

            $createdCustomer = Customer::create($data);

            try {
                app(\App\Services\Wallet\WalletService::class)->awardRegistrationBonus($createdCustomer);
                app(\App\Services\Points\PointService::class)->autoLinkGuestOrdersByPhone($createdCustomer);
            } catch (Throwable $e) {
                // ignore bonus error on admin create
            }
        } catch (Throwable $exception) {
            if ($photoPath) {
                Storage::disk('public')->delete($photoPath);
            }

            throw $exception;
        }

        return redirect()
            ->route('admin.customers.index')
            ->with('success', 'Customer created successfully.');
    }

    public function show(Customer $customer)
    {
        $this->requirePermission('customer.view');
        $customer->loadCount('orders')->load(['addresses', 'orders' => fn ($q) => $q->latest()->limit(5)]);
        return view('admin::customers.show', compact('customer'));
    }

    public function edit(Customer $customer)
    {
        $this->requirePermission('customer.update');
        return view('admin::customers.edit', compact('customer'));
    }

    public function update(UpdateRequest $request, Customer $customer)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active', true);
        $data['is_verified'] = $request->boolean('is_verified', false);

        if ($request->boolean('email_verified') || $data['is_verified']) {
            $data['email_verified_at'] = $customer->email_verified_at ?? now();
        } else {
            $data['email_verified_at'] = null;
        }

        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        $mediaPhotoPath = $request->input('media_photo_path');
        $shouldRemoveOldPhoto = $request->boolean('remove_photo');
        unset($data['photo'], $data['media_photo_path'], $data['remove_photo'], $data['email_verified']);

        $oldPhoto = $customer->photo;
        $newPhoto = null;

        try {
            if ($request->hasFile('photo')) {
                $newPhoto = app(\App\Services\Image\ImageOptimizationService::class)->storeOptimized(
                    $request->file('photo'),
                    'customers',
                    'public',
                    600,
                    600,
                    85,
                    'webp'
                );
                $data['photo'] = $newPhoto;
                $shouldRemoveOldPhoto = true;
            } elseif (filled($mediaPhotoPath)) {
                $data['photo'] = $mediaPhotoPath;
                $shouldRemoveOldPhoto = true;
            } elseif ($shouldRemoveOldPhoto) {
                $data['photo'] = null;
            }

            $customer->update($data);
        } catch (Throwable $exception) {
            if ($newPhoto) {
                Storage::disk('public')->delete($newPhoto);
            }

            throw $exception;
        }

        if ($shouldRemoveOldPhoto && $oldPhoto && $oldPhoto !== $newPhoto && !Str::startsWith($oldPhoto, ['http://', 'https://', '/'])) {
            Storage::disk('public')->delete($oldPhoto);
        }

        return redirect()
            ->route('admin.customers.index')
            ->with('success', 'Customer profile updated successfully.');
    }

    public function toggleStatus(Customer $customer)
    {
        $this->requirePermission('customer.update');
        $customer->update(['is_active' => !$customer->is_active]);

        return response()->json([
            'success' => true,
            'is_active' => $customer->is_active,
            'message' => 'Customer status updated successfully.',
        ]);
    }

    public function toggleVerify(Customer $customer)
    {
        $this->requirePermission('customer.update');
        $newStatus = !$customer->is_verified;
        $customer->update([
            'is_verified' => $newStatus,
            'email_verified_at' => $newStatus ? ($customer->email_verified_at ?? now()) : null,
        ]);

        return response()->json([
            'success' => true,
            'is_verified' => $customer->is_verified,
            'message' => 'Customer verification updated successfully.',
        ]);
    }

    public function destroy(Customer $customer)
    {
        $this->requirePermission('customer.delete');
        $customer->delete();

        return back()->with('success', 'Customer moved to trash.');
    }

    public function restore(int $id)
    {
        $this->requirePermission('customer.restore');
        $customer = Customer::onlyTrashed()->findOrFail($id);
        $customer->restore();

        return back()->with('success', 'Customer restored successfully.');
    }

    public function forceDelete(int $id)
    {
        $this->requirePermission('customer.force-delete');
        $customer = Customer::onlyTrashed()->findOrFail($id);

        try {
            $customer->forceDelete();
        } catch (QueryException $exception) {
            report($exception);

            return back()->with(
                'error',
                'This Customer cannot be permanently deleted because related records still depend on it.'
            );
        }

        return back()->with('success', 'Customer permanently deleted.');
    }

    public function impersonate(Customer $customer)
    {
        $this->requirePermission('customer.view');
        \Illuminate\Support\Facades\Auth::guard('customer')->login($customer);
        return redirect()->route('customer.dashboard');
    }

    private function requirePermission(string $permission): void
    {
        abort_unless(request()->user('admin')?->can($permission) === true, 403);
    }

}
