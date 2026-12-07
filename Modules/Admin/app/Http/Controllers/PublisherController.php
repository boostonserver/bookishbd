<?php

namespace Modules\Admin\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Publisher;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Modules\Admin\Http\Requests\Publisher\StoreRequest;
use Modules\Admin\Http\Requests\Publisher\UpdateRequest;
use Throwable;
use Yajra\DataTables\Facades\DataTables;

class PublisherController extends Controller
{
    public function index(Request $request)
    {
        $this->requirePermission('publisher.view');
        if ($request->ajax()) {
            $query = Publisher::query()->withCount('products')->latest('id');

            if ($request->boolean('trashed') || $request->input('status') === 'trash') {
                $query->onlyTrashed();
            } elseif ($request->input('status') === 'active') {
                $query->where('is_active', true);
            } elseif ($request->input('status') === 'inactive') {
                $query->where('is_active', false);
            }

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('checkbox', function (Publisher $publisher): string {
                    return '<input type="checkbox" name="ids[]" value="'.$publisher->id.'" class="publisher-row-cb">';
                })
                ->editColumn('publisher', function (Publisher $publisher): string {
                    $photoUrl = $publisher->photo_url ?: 'https://ui-avatars.com/api/?name='.urlencode($publisher->name).'&background=D4AF37&color=fff';
                    $html = '<div class="d-flex align-items-center">';
                    $html .= '<img src="'.e($photoUrl).'" alt="'.e($publisher->name).'" class="img-circle mr-2" style="width:36px;height:36px;object-fit:cover;border:1.5px solid #d4af37;">';
                    $html .= '<div>';
                    $html .= '<strong class="text-dark d-block">'.e($publisher->name).'</strong>';
                    if ($publisher->phone) {
                        $html .= '<small class="text-muted d-block"><i class="fas fa-phone mr-1"></i>'.e($publisher->phone).'</small>';
                    }
                    $html .= '</div>';
                    $html .= '</div>';

                    return $html;
                })
                ->editColumn('email_verified_at', function (Publisher $publisher): string {
                    $isVerified = $publisher->is_verified || $publisher->email_verified_at !== null;
                    $badgeText = $isVerified ? '<i class="fas fa-check-circle mr-1"></i>Verified' : 'Unverified';

                    return '<button type="button" class="btn btn-xs '.($isVerified ? 'btn-outline-success' : 'btn-outline-secondary').' js-toggle-verify shadow-sm" data-url="'.route('admin.publishers.toggle-verify', $publisher).'" title="Click to toggle verification">'.$badgeText.'</button>';
                })
                ->addColumn('status', function (Publisher $publisher): string {
                    if ($publisher->trashed()) {
                        return '<span class="badge badge-danger">Trashed</span>';
                    }

                    $isActive = $publisher->is_active;
                    $btnClass = $isActive ? 'btn-outline-success' : 'btn-outline-danger';
                    $btnText = $isActive ? '<i class="fas fa-toggle-on mr-1"></i>Active' : '<i class="fas fa-toggle-off mr-1"></i>Inactive';

                    return '<button type="button" class="btn btn-xs '.$btnClass.' js-toggle-status shadow-sm" data-url="'.route('admin.publishers.toggle-status', $publisher).'" title="Click to toggle status">'.$btnText.'</button>';
                })
                ->editColumn('products_count', fn (Publisher $publisher): string => '<span class="badge badge-info px-2 py-1">'.$publisher->products_count.' books</span>')
                ->editColumn('created_at', fn (Publisher $publisher): string => $publisher->created_at?->format('d M Y, h:i A') ?? '—')
                ->addColumn('action', function (Publisher $publisher) use ($request): string {
                    return view('admin::publishers.partials.actions', [
                        'publisher' => $publisher,
                        'trashed' => $request->boolean('trashed') || $request->input('status') === 'trash',
                    ])->render();
                })
                ->rawColumns(['checkbox', 'publisher', 'email_verified_at', 'status', 'products_count', 'action'])
                ->make(true);
        }

        $total = Publisher::count();
        $activeCount = Publisher::where('is_active', true)->count();
        $inactiveCount = Publisher::where('is_active', false)->count();
        $trashedCount = Publisher::onlyTrashed()->count();

        return view('admin::publishers.index', compact('total', 'activeCount', 'inactiveCount', 'trashedCount'));
    }

    public function bulkAction(Request $request)
    {
        $this->requirePermission('publisher.update');

        $validated = $request->validate([
            'action' => ['required', 'string', 'in:active,inactive,verify,trash,restore,delete'],
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['required', 'integer'],
            'captcha_answer' => ['nullable', 'string'],
            'captcha_expected' => ['nullable', 'string'],
        ]);

        if ($validated['action'] === 'delete') {
            $this->requirePermission('publisher.force-delete');
            $answer = trim((string) ($validated['captcha_answer'] ?? ''));
            $expected = trim((string) ($validated['captcha_expected'] ?? ''));
            if ($expected === '' || $answer !== $expected) {
                return back()->with('error', 'নিরাপত্তা ক্যাপচা সঠিক হয়নি! ডিলিট বাতিল করা হয়েছে।');
            }
        }

        $ids = $validated['ids'];
        $count = count($ids);

        match ($validated['action']) {
            'active' => Publisher::whereIn('id', $ids)->update(['is_active' => true]),
            'inactive' => Publisher::whereIn('id', $ids)->update(['is_active' => false]),
            'verify' => Publisher::whereIn('id', $ids)->update(['is_verified' => true, 'email_verified_at' => now()]),
            'trash' => Publisher::whereIn('id', $ids)->delete(),
            'restore' => Publisher::onlyTrashed()->whereIn('id', $ids)->restore(),
            'delete' => Publisher::onlyTrashed()->whereIn('id', $ids)->forceDelete(),
        };

        return back()->with('success', "{$count} টি প্রকাশনীর ওপর বাল্ক অ্যাকশন সফলভাবে সম্পন্ন হয়েছে।");
    }

    public function create()
    {
        $this->requirePermission('publisher.create');
        $publisher = null;

        return view('admin::publishers.create', compact('publisher'));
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
                    'publishers',
                    'public',
                    800,
                    800,
                    85,
                    'webp'
                );
                $data['photo'] = $photoPath;
            } elseif (filled($mediaPhotoPath)) {
                $data['photo'] = $mediaPhotoPath;
            }

            Publisher::create($data);
        } catch (Throwable $exception) {
            if ($photoPath) {
                Storage::disk('public')->delete($photoPath);
            }

            throw $exception;
        }

        return redirect()
            ->route('admin.publishers.index')
            ->with('success', 'Publisher created successfully with full profile.');
    }

    public function show(Publisher $publisher)
    {
        $this->requirePermission('publisher.view');
        $publisher->loadCount('products');
        return view('admin::publishers.show', compact('publisher'));
    }

    public function edit(Publisher $publisher)
    {
        $this->requirePermission('publisher.update');
        return view('admin::publishers.edit', compact('publisher'));
    }

    public function update(UpdateRequest $request, Publisher $publisher)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active', true);
        $data['is_verified'] = $request->boolean('is_verified', false);

        if ($request->boolean('email_verified') || $data['is_verified']) {
            $data['email_verified_at'] = $publisher->email_verified_at ?? now();
        } else {
            $data['email_verified_at'] = null;
        }

        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        $mediaPhotoPath = $request->input('media_photo_path');
        $shouldRemoveOldPhoto = $request->boolean('remove_photo');
        unset($data['photo'], $data['media_photo_path'], $data['remove_photo'], $data['email_verified']);

        $oldPhoto = $publisher->photo;
        $newPhoto = null;

        try {
            if ($request->hasFile('photo')) {
                $newPhoto = app(\App\Services\Image\ImageOptimizationService::class)->storeOptimized(
                    $request->file('photo'),
                    'publishers',
                    'public',
                    800,
                    800,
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

            $publisher->update($data);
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
            ->route('admin.publishers.index')
            ->with('success', 'Publisher profile and credentials updated successfully.');
    }

    public function impersonate(Publisher $publisher)
    {
        $this->requirePermission('publisher.view');
        \Illuminate\Support\Facades\Auth::guard('publisher')->login($publisher);
        return redirect()->route('publisher.dashboard');
    }

    public function toggleStatus(Publisher $publisher)
    {
        $this->requirePermission('publisher.update');
        $publisher->update(['is_active' => !$publisher->is_active]);

        return response()->json([
            'success' => true,
            'is_active' => $publisher->is_active,
            'message' => 'Publisher status updated successfully.',
        ]);
    }

    public function toggleVerify(Publisher $publisher)
    {
        $this->requirePermission('publisher.update');
        $newStatus = !$publisher->is_verified;
        $publisher->update([
            'is_verified' => $newStatus,
            'email_verified_at' => $newStatus ? ($publisher->email_verified_at ?? now()) : null,
        ]);

        return response()->json([
            'success' => true,
            'is_verified' => $publisher->is_verified,
            'message' => 'Publisher verification updated successfully.',
        ]);
    }

    public function destroy(Publisher $publisher)
    {
        $this->requirePermission('publisher.delete');
        $publisher->delete();

        return back()->with('success', 'Publisher moved to trash.');
    }

    public function restore(int $id)
    {
        $this->requirePermission('publisher.restore');
        $publisher = Publisher::onlyTrashed()->findOrFail($id);
        $publisher->restore();

        return back()->with('success', 'Publisher restored successfully.');
    }

    public function forceDelete(int $id)
    {
        $this->requirePermission('publisher.force-delete');
        $publisher = Publisher::onlyTrashed()->findOrFail($id);

        try {
            $publisher->forceDelete();
        } catch (QueryException $exception) {
            report($exception);

            return back()->with(
                'error',
                'This Publisher cannot be permanently deleted because related records still depend on it.'
            );
        }

        return back()->with('success', 'Publisher permanently deleted.');
    }

    public function quickStore(Request $request)
    {
        $this->requirePermission('publisher.create');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255', 'unique:publishers,email'],
        ]);

        $email = $validated['email'] ?? null;
        if (blank($email)) {
            $slug = Str::slug($validated['name']) ?: 'pub';
            $email = $slug . '-' . Str::lower(Str::random(5)) . '@publisher.granthobazar.com';
        }

        $publisher = Publisher::create([
            'name' => trim((string) $validated['name']),
            'email' => $email,
            'password' => bcrypt(Str::random(16)),
            'email_verified_at' => now(),
            'is_active' => true,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Publisher created successfully.',
            'publisher' => [
                'id' => $publisher->id,
                'name' => $publisher->name,
            ],
        ]);
    }

    private function requirePermission(string $permission): void
    {
        abort_unless(request()->user('admin')?->can($permission) === true, 403);
    }
}
