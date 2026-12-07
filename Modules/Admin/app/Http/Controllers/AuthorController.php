<?php

namespace Modules\Admin\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Author;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Modules\Admin\Http\Requests\Author\StoreRequest;
use Modules\Admin\Http\Requests\Author\UpdateRequest;
use Throwable;
use Yajra\DataTables\Facades\DataTables;

class AuthorController extends Controller
{
    public function index(Request $request)
    {
        $this->requirePermission('author.view');
        if ($request->ajax()) {
            $query = Author::query()
                ->select([
                    'id',
                    'name',
                    'name_bn',
                    'email',
                    'phone',
                    'slug',
                    'photo',
                    'is_active',
                    'is_verified',
                    'created_at',
                    'deleted_at',
                ]);

            if ($request->boolean('trashed') || $request->input('status') === 'trash') {
                $query->onlyTrashed();
            } elseif ($request->input('status') === 'active') {
                $query->where('is_active', true);
            } elseif ($request->input('status') === 'inactive') {
                $query->where('is_active', false);
            }

            return DataTables::eloquent($query)
                ->addIndexColumn()
                ->addColumn('checkbox', function (Author $author): string {
                    return '<input type="checkbox" name="ids[]" value="'.$author->id.'" class="author-row-cb">';
                })
                ->addColumn('author', function (Author $author): string {
                    $name = e($author->name);
                    $nameBn = $author->name_bn
                        ? '<div class="text-muted small">' . e($author->name_bn) . '</div>'
                        : '';
                    $email = $author->email
                        ? '<div class="text-muted small"><i class="fas fa-envelope mr-1"></i>' . e($author->email) . '</div>'
                        : '';

                    $avatar = $author->photo
                        ? '<img src="' . e($author->photo_url) . '" alt="' . $name . '" class="img-circle elevation-1 mr-2" style="width:42px;height:42px;object-fit:cover;border:1.5px solid #c9a84c;">'
                        : '<span class="d-inline-flex align-items-center justify-content-center bg-light border rounded-circle mr-2" style="width:42px;height:42px;"><i class="fas fa-user-edit text-muted"></i></span>';

                    return '<div class="d-flex align-items-center">'
                        . $avatar
                        . '<div><strong>' . $name . '</strong>' . $nameBn . $email . '</div>'
                        . '</div>';
                })
                ->editColumn('slug', fn (Author $author): string => e($author->slug))
                ->addColumn('verification', function (Author $author): string {
                    $isVerified = (bool) $author->is_verified;
                    $btnClass = $isVerified ? 'btn-outline-success' : 'btn-outline-secondary';
                    $btnText = $isVerified ? '<i class="fas fa-check-circle mr-1"></i>Verified' : 'Unverified';

                    return '<button type="button" class="btn btn-xs '.$btnClass.' js-toggle-verify shadow-sm" data-url="'.route('admin.authors.toggle-verify', $author).'" title="Click to toggle verification">'.$btnText.'</button>';
                })
                ->addColumn('status', function (Author $author): string {
                    if ($author->trashed()) {
                        return '<span class="badge badge-danger">Trashed</span>';
                    }

                    $isActive = (bool) $author->is_active;
                    $btnClass = $isActive ? 'btn-outline-success' : 'btn-outline-danger';
                    $btnText = $isActive ? '<i class="fas fa-toggle-on mr-1"></i>Active' : '<i class="fas fa-toggle-off mr-1"></i>Inactive';

                    return '<button type="button" class="btn btn-xs '.$btnClass.' js-toggle-status shadow-sm" data-url="'.route('admin.authors.toggle-status', $author).'" title="Click to toggle status">'.$btnText.'</button>';
                })
                ->editColumn(
                    'created_at',
                    fn (Author $author): string => $author->created_at?->format('d M Y, h:i A') ?? '—'
                )
                ->addColumn('action', function (Author $author) use ($request): string {
                    return view('admin::authors.partials.actions', [
                        'author' => $author,
                        'trashed' => $request->boolean('trashed') || $request->input('status') === 'trash',
                    ])->render();
                })
                ->rawColumns(['checkbox', 'author', 'verification', 'status', 'action'])
                ->toJson();
        }

        return view('admin::authors.index', [
            'total' => Author::query()->count(),
            'activeCount' => Author::query()->where('is_active', true)->count(),
            'inactiveCount' => Author::query()->where('is_active', false)->count(),
            'trashedCount' => Author::onlyTrashed()->count(),
        ]);
    }

    public function bulkAction(Request $request)
    {
        $this->requirePermission('author.update');

        $validated = $request->validate([
            'action' => ['required', 'string', 'in:active,inactive,verify,trash,restore,delete'],
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['required', 'integer'],
            'captcha_answer' => ['nullable', 'string'],
            'captcha_expected' => ['nullable', 'string'],
        ]);

        if ($validated['action'] === 'delete') {
            $this->requirePermission('author.force-delete');
            $answer = trim((string) ($validated['captcha_answer'] ?? ''));
            $expected = trim((string) ($validated['captcha_expected'] ?? ''));
            if ($expected === '' || $answer !== $expected) {
                return back()->with('error', 'নিরাপত্তা ক্যাপচা সঠিক হয়নি! ডিলিট বাতিল করা হয়েছে।');
            }
        }

        $ids = $validated['ids'];
        $count = count($ids);

        match ($validated['action']) {
            'active' => Author::whereIn('id', $ids)->update(['is_active' => true]),
            'inactive' => Author::whereIn('id', $ids)->update(['is_active' => false]),
            'verify' => Author::whereIn('id', $ids)->update(['is_verified' => true, 'email_verified_at' => now()]),
            'trash' => Author::whereIn('id', $ids)->delete(),
            'restore' => Author::onlyTrashed()->whereIn('id', $ids)->restore(),
            'delete' => Author::onlyTrashed()->whereIn('id', $ids)->forceDelete(),
        };

        return back()->with('success', "{$count} জন লেখকের ওপর বাল্ক অ্যাকশন সফলভাবে সম্পন্ন হয়েছে।");
    }

    public function create()
    {
        $this->requirePermission('author.create');
        return view('admin::authors.create', [
            'author' => null,
        ]);
    }

    public function store(StoreRequest $request)
    {
        $data = $request->validated();

        $data['slug'] = $this->uniqueSlug($data['slug'] ?: $data['name']);
        $data['is_active'] = $request->boolean('is_active', true);
        $data['is_verified'] = $request->boolean('is_verified', false);
        if (blank($data['email'] ?? null)) {
            $data['email'] = $data['slug'] . '-' . Str::lower(Str::random(5)) . '@author.granthobazar.com';
        }

        if ($request->boolean('email_verified') || blank($request->input('email_verified'))) {
            $data['email_verified_at'] = now();
        }
        unset($data['email_verified']);

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            $data['password'] = Hash::make('password');
        }

        $mediaPhotoPath = $request->input('media_photo_path');
        unset($data['photo'], $data['media_photo_path']);

        $photoPath = null;

        try {
            if ($request->hasFile('photo')) {
                $photoPath = app(\App\Services\Image\ImageOptimizationService::class)->storeOptimized(
                    $request->file('photo'),
                    'authors',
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

            Author::create($data);
        } catch (Throwable $exception) {
            if ($photoPath) {
                Storage::disk('public')->delete($photoPath);
            }

            throw $exception;
        }

        return redirect()
            ->route('admin.authors.index')
            ->with('success', 'Author created successfully.');
    }

    public function show(Author $author)
    {
        $this->requirePermission('author.view');
        return view('admin::authors.show', compact('author'));
    }

    public function edit(Author $author)
    {
        $this->requirePermission('author.update');
        return view('admin::authors.edit', compact('author'));
    }

    public function update(UpdateRequest $request, Author $author)
    {
        $data = $request->validated();

        $data['slug'] = $this->uniqueSlug(
            $data['slug'] ?: $data['name'],
            $author->getKey()
        );
        $data['is_active'] = $request->boolean('is_active', true);
        $data['is_verified'] = $request->boolean('is_verified', false);

        if ($request->boolean('email_verified')) {
            $data['email_verified_at'] = $author->email_verified_at ?? now();
        } else {
            $data['email_verified_at'] = null;
        }
        unset($data['email_verified']);

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $mediaPhotoPath = $request->input('media_photo_path');
        $shouldRemoveOldPhoto = $request->boolean('remove_photo');
        unset($data['photo'], $data['media_photo_path'], $data['remove_photo']);

        $oldPhoto = $author->photo;
        $newPhoto = null;

        try {
            if ($request->hasFile('photo')) {
                $newPhoto = app(\App\Services\Image\ImageOptimizationService::class)->storeOptimized(
                    $request->file('photo'),
                    'authors',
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

            $author->update($data);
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
            ->route('admin.authors.index')
            ->with('success', 'Author updated successfully.');
    }

    public function impersonate(Author $author)
    {
        $this->requirePermission('author.view');
        \Illuminate\Support\Facades\Auth::guard('author')->login($author);
        return redirect()->route('author.dashboard');
    }

    public function toggleStatus(Author $author)
    {
        $this->requirePermission('author.update');
        $author->update(['is_active' => !$author->is_active]);

        return response()->json([
            'success' => true,
            'is_active' => $author->is_active,
            'message' => 'Author status updated successfully.',
        ]);
    }

    public function toggleVerify(Author $author)
    {
        $this->requirePermission('author.update');
        $author->update(['is_verified' => !$author->is_verified]);

        return response()->json([
            'success' => true,
            'is_verified' => $author->is_verified,
            'message' => 'Author verification updated successfully.',
        ]);
    }

    public function destroy(Author $author)
    {
        $this->requirePermission('author.delete');
        $author->delete();

        return back()->with('success', 'Author moved to trash.');
    }

    public function restore(int $id)
    {
        $this->requirePermission('author.restore');
        $author = Author::onlyTrashed()->findOrFail($id);
        $author->restore();

        return back()->with('success', 'Author restored successfully.');
    }

    public function forceDelete(int $id)
    {
        $this->requirePermission('author.force-delete');
        $author = Author::onlyTrashed()->findOrFail($id);
        $photo = $author->photo;

        try {
            $author->forceDelete();
        } catch (QueryException $exception) {
            report($exception);

            return back()->with(
                'error',
                'This author cannot be permanently deleted because related records still depend on it.'
            );
        }

        if ($photo) {
            Storage::disk('public')->delete($photo);
        }

        return back()->with('success', 'Author permanently deleted.');
    }

    private function uniqueSlug(string $value, ?int $ignoreId = null): string
    {
        $base = Str::slug($value);

        if ($base === '') {
            $base = 'author';
        }

        $slug = $base;
        $suffix = 2;

        while (
            Author::withTrashed()
                ->where('slug', $slug)
                ->when(
                    $ignoreId,
                    fn ($query) => $query->where('id', '!=', $ignoreId)
                )
                ->exists()
        ) {
            $slug = "{$base}-{$suffix}";
            $suffix++;
        }

        return $slug;
    }

    public function quickStore(Request $request)
    {
        $this->requirePermission('author.create');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'name_bn' => ['nullable', 'string', 'max:255'],
        ]);

        $slug = $this->uniqueSlug($validated['name']);
        $email = $slug . '-' . Str::lower(Str::random(5)) . '@author.granthobazar.com';

        $author = Author::create([
            'name' => trim((string) $validated['name']),
            'name_bn' => filled($validated['name_bn'] ?? null) ? trim((string) $validated['name_bn']) : null,
            'slug' => $slug,
            'email' => $email,
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
            'is_active' => true,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Author created successfully.',
            'author' => [
                'id' => $author->id,
                'name' => $author->name,
                'name_bn' => $author->name_bn,
            ],
            'translator' => [
                'id' => $author->id,
                'name' => $author->name,
                'name_bn' => $author->name_bn,
            ],
            'editor' => [
                'id' => $author->id,
                'name' => $author->name,
                'name_bn' => $author->name_bn,
            ],
            'data' => [
                'id' => $author->id,
                'name' => $author->name,
                'name_bn' => $author->name_bn,
            ],
        ]);
    }

    private function requirePermission(string $permission): void
    {
        abort_unless(request()->user('admin')?->can($permission) === true, 403);
    }
}
