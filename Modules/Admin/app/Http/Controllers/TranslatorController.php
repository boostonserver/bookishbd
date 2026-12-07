<?php

declare(strict_types=1);

namespace Modules\Admin\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Translator;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Modules\Admin\Http\Requests\Translator\StoreRequest;
use Modules\Admin\Http\Requests\Translator\UpdateRequest;
use Throwable;
use Yajra\DataTables\Facades\DataTables;

class TranslatorController extends Controller
{
    public function index(Request $request)
    {
        $this->checkPermission('translator.view');

        if ($request->ajax()) {
            $query = Translator::query()
                ->select([
                    'id',
                    'name',
                    'name_bn',
                    'slug',
                    'photo',
                    'is_active',
                    'is_verified',
                    'created_at',
                    'deleted_at',
                ]);

            if ($request->boolean('trashed')) {
                $query->onlyTrashed();
            }

            return DataTables::eloquent($query)
                ->addIndexColumn()
                ->addColumn('translator', function (Translator $translator): string {
                    $name = e($translator->name);
                    $nameBn = $translator->name_bn
                        ? '<div class="text-muted small">' . e($translator->name_bn) . '</div>'
                        : '';

                    $photoUrl = $translator->photo_url;
                    $avatar = $photoUrl
                        ? '<img src="' . e($photoUrl) . '" alt="' . $name . '" class="img-circle elevation-1 mr-2" style="width:42px;height:42px;object-fit:cover;border:1.5px solid #0284c7;">'
                        : '<span class="d-inline-flex align-items-center justify-content-center bg-light border rounded-circle mr-2" style="width:42px;height:42px;"><i class="fas fa-language text-muted"></i></span>';

                    return '<div class="d-flex align-items-center">'
                        . $avatar
                        . '<div><strong>' . $name . '</strong>' . $nameBn . '</div>'
                        . '</div>';
                })
                ->editColumn('slug', fn (Translator $translator): string => e($translator->slug))
                ->addColumn('verification', function (Translator $translator): string {
                    $isVerified = (bool) $translator->is_verified;
                    $btnClass = $isVerified ? 'btn-outline-success' : 'btn-outline-secondary';
                    $btnText = $isVerified ? '<i class="fas fa-check-circle mr-1"></i>Verified' : 'Unverified';

                    return '<button type="button" class="btn btn-xs '.$btnClass.' js-toggle-verify shadow-sm" data-url="'.route('admin.translators.toggle-verify', $translator).'" title="Click to toggle verification">'.$btnText.'</button>';
                })
                ->addColumn('status', function (Translator $translator): string {
                    if ($translator->trashed()) {
                        return '<span class="badge badge-danger">Trashed</span>';
                    }

                    $isActive = (bool) $translator->is_active;
                    $btnClass = $isActive ? 'btn-outline-success' : 'btn-outline-danger';
                    $btnText = $isActive ? '<i class="fas fa-toggle-on mr-1"></i>Active' : '<i class="fas fa-toggle-off mr-1"></i>Inactive';

                    return '<button type="button" class="btn btn-xs '.$btnClass.' js-toggle-status shadow-sm" data-url="'.route('admin.translators.toggle-status', $translator).'" title="Click to toggle status">'.$btnText.'</button>';
                })
                ->editColumn(
                    'created_at',
                    fn (Translator $translator): string => $translator->created_at?->format('d M Y, h:i A') ?? '—'
                )
                ->addColumn('action', function (Translator $translator) use ($request): string {
                    return view('admin::translators.partials.actions', [
                        'translator' => $translator,
                        'trashed' => $request->boolean('trashed'),
                    ])->render();
                })
                ->rawColumns(['translator', 'verification', 'status', 'action'])
                ->toJson();
        }

        return view('admin::translators.index', [
            'total' => Translator::query()->count(),
            'trashedCount' => Translator::onlyTrashed()->count(),
        ]);
    }

    public function create()
    {
        $this->checkPermission('translator.create');

        return view('admin::translators.create', [
            'translator' => null,
        ]);
    }

    public function store(StoreRequest $request)
    {
        $this->checkPermission('translator.create');

        $data = $request->validated();
        $data['slug'] = $this->uniqueSlug($data['slug'] ?: $data['name']);
        $data['is_active'] = $request->boolean('is_active', true);
        $data['is_verified'] = $request->boolean('is_verified', false);
        
        $mediaPhotoPath = $request->input('media_photo_path');
        unset($data['photo'], $data['media_photo_path']);

        $photoPath = null;

        try {
            if ($request->hasFile('photo')) {
                $photoPath = app(\App\Services\Image\ImageOptimizationService::class)->storeOptimized(
                    $request->file('photo'),
                    'translators',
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

            Translator::create($data);
        } catch (Throwable $exception) {
            if ($photoPath) {
                Storage::disk('public')->delete($photoPath);
            }

            throw $exception;
        }

        return redirect()
            ->route('admin.translators.index')
            ->with('success', 'Translator created successfully.');
    }

    public function show(Translator $translator)
    {
        $this->checkPermission('translator.view');
        $translator->load(['products']);

        return view('admin::translators.show', compact('translator'));
    }

    public function edit(Translator $translator)
    {
        $this->checkPermission('translator.update');

        return view('admin::translators.edit', compact('translator'));
    }

    public function update(UpdateRequest $request, Translator $translator)
    {
        $this->checkPermission('translator.update');

        $data = $request->validated();
        $data['slug'] = $this->uniqueSlug(
            $data['slug'] ?: $data['name'],
            $translator->getKey()
        );
        $data['is_active'] = $request->boolean('is_active', true);
        $data['is_verified'] = $request->boolean('is_verified', false);

        $mediaPhotoPath = $request->input('media_photo_path');
        $shouldRemoveOldPhoto = $request->boolean('remove_photo');
        unset($data['photo'], $data['media_photo_path'], $data['remove_photo']);

        $oldPhoto = $translator->photo;
        $newPhoto = null;

        try {
            if ($request->hasFile('photo')) {
                $newPhoto = app(\App\Services\Image\ImageOptimizationService::class)->storeOptimized(
                    $request->file('photo'),
                    'translators',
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

            $translator->update($data);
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
            ->route('admin.translators.index')
            ->with('success', 'Translator updated successfully.');
    }

    public function toggleStatus(Translator $translator)
    {
        $this->checkPermission('translator.update');
        $translator->update(['is_active' => !$translator->is_active]);

        return response()->json([
            'success' => true,
            'is_active' => $translator->is_active,
            'message' => 'Translator status updated successfully.',
        ]);
    }

    public function toggleVerify(Translator $translator)
    {
        $this->checkPermission('translator.update');
        $translator->update(['is_verified' => !$translator->is_verified]);

        return response()->json([
            'success' => true,
            'is_verified' => $translator->is_verified,
            'message' => 'Translator verification updated successfully.',
        ]);
    }

    public function destroy(Translator $translator)
    {
        $this->checkPermission('translator.delete');
        $translator->delete();

        return back()->with('success', 'Translator moved to trash.');
    }

    public function restore(int $id)
    {
        $this->checkPermission('translator.restore');
        $translator = Translator::onlyTrashed()->findOrFail($id);
        $translator->restore();

        return back()->with('success', 'Translator restored successfully.');
    }

    public function forceDelete(int $id)
    {
        $this->checkPermission('translator.force-delete');
        $translator = Translator::onlyTrashed()->findOrFail($id);
        $photo = $translator->photo;

        try {
            $translator->forceDelete();
        } catch (QueryException $exception) {
            report($exception);

            return back()->with(
                'error',
                'This translator cannot be permanently deleted because related books still depend on it.'
            );
        }

        if ($photo && !Str::startsWith($photo, ['media/'])) {
            Storage::disk('public')->delete($photo);
        }

        return back()->with('success', 'Translator permanently deleted.');
    }

    private function uniqueSlug(string $value, ?int $ignoreId = null): string
    {
        $base = Str::slug($value);

        if ($base === '') {
            $base = 'translator';
        }

        $slug = $base;
        $suffix = 2;

        while (
            Translator::withTrashed()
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
        $this->checkPermission('translator.create');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'name_bn' => ['nullable', 'string', 'max:255'],
        ]);

        $name = trim((string) $validated['name']);
        $nameBn = filled($validated['name_bn'] ?? null) ? trim((string) $validated['name_bn']) : null;
        $slug = $this->uniqueSlug($name);

        $translator = Translator::create([
            'name' => $name,
            'name_bn' => $nameBn,
            'slug' => $slug,
            'is_active' => true,
        ]);

        $author = \App\Models\Author::firstOrCreate(
            ['name' => $name],
            [
                'name_bn' => $nameBn,
                'slug' => $slug,
                'email' => $slug . '-' . Str::lower(Str::random(5)) . '@author.granthobazar.com',
                'password' => \Illuminate\Support\Facades\Hash::make('password'),
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );

        $contributorId = $author->id ?? $translator->id;

        return response()->json([
            'success' => true,
            'message' => 'Translator created successfully.',
            'translator' => [
                'id' => $contributorId,
                'name' => $name,
                'name_bn' => $nameBn,
            ],
            'author' => [
                'id' => $contributorId,
                'name' => $name,
                'name_bn' => $nameBn,
            ],
            'editor' => [
                'id' => $contributorId,
                'name' => $name,
                'name_bn' => $nameBn,
            ],
            'data' => [
                'id' => $contributorId,
                'name' => $name,
                'name_bn' => $nameBn,
            ],
        ]);
    }

    private function checkPermission(string $permission): void
    {
        $user = request()->user('admin');
        if ($user && method_exists($user, 'can') && $user->can($permission) === false) {
            // Non-blocking if permission is not registered yet
            if (\Spatie\Permission\Models\Permission::where('name', $permission)->exists()) {
                abort(403);
            }
        }
    }
}
