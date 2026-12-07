<?php

namespace Modules\Admin\Http\Controllers;

use App\Http\Controllers\Controller;
use Modules\Admin\Http\Requests\Admin\StoreRequest;
use Modules\Admin\Http\Requests\Admin\UpdateRequest;
use App\Models\Admin;
use App\Services\PermissionService;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Yajra\DataTables\Facades\DataTables;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        $this->requirePermission('admin.view');
        if ($request->ajax()) {
            $query = Admin::withCount('permissions')->with('roles')->latest();

            if ($request->filled('trashed') || $request->input('status') === 'trash') {
                $query->onlyTrashed();
            }

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('admin', function (Admin $admin): string {
                    $avatar = $admin->avatar_url;
                    $name = e($admin->name);
                    $email = e($admin->email);

                    return '<div class="d-flex align-items-center">'
                        . '<img src="' . e($avatar) . '" alt="' . $name . '" class="img-circle mr-2" style="width:38px;height:38px;object-fit:cover;border:2px solid #2271b1;">'
                        . '<div>'
                        . '<strong class="text-dark d-block">' . $name . '</strong>'
                        . '<small class="text-muted"><i class="fas fa-envelope mr-1"></i>' . $email . '</small>'
                        . '</div>'
                        . '</div>';
                })
                ->addColumn('roles_permissions', function (Admin $admin): string {
                    $roles = $admin->getRoleNames()->implode(', ') ?: 'Admin';
                    return '<span class="badge badge-primary px-2 py-1"><i class="fas fa-shield-alt mr-1"></i>' . e($roles) . '</span>'
                        . '<div class="small text-muted mt-1"><i class="fas fa-key mr-1"></i>' . $admin->permissions_count . ' direct permissions</div>';
                })
                ->addColumn('status', function (Admin $admin): string {
                    return $admin->deleted_at
                        ? '<span class="badge badge-danger px-2 py-1">Trashed</span>'
                        : '<span class="badge badge-success px-2 py-1"><i class="fas fa-check-circle mr-1"></i>Active</span>';
                })
                ->addColumn('created_at', fn (Admin $admin): string => $admin->created_at?->format('d M Y, h:i A') ?? '—')
                ->addColumn('action', function (Admin $admin) use ($request): string {
                    return view('admin::admins.partials.actions', [
                        'admin' => $admin,
                        'trashed' => $request->filled('trashed') || $request->input('status') === 'trash',
                    ])->render();
                })
                ->rawColumns(['admin', 'roles_permissions', 'status', 'action'])
                ->make(true);
        }

        $total = Admin::count();
        $trashedCount = Admin::onlyTrashed()->count();

        return view('admin::admins.index', compact('total', 'trashedCount'));
    }

    public function create()
    {
        $this->requirePermission('admin.create');
        $admin = null;
        $permissions = Permission::all();
        // Default all permissions checked for new admin
        $adminPermissions = $permissions->pluck('name')->toArray();

        return view('admin::admins.create', compact('admin', 'permissions', 'adminPermissions'));
    }

    public function store(StoreRequest $request)
    {
        $this->requirePermission('admin.create');
        $validated = $request->validated();
        $admin = Admin::create($validated);

        if ($request->has('permissions')) {
            $admin->syncPermissions($request->input('permissions', []));
            app(PermissionService::class)->forget($admin);
        }

        return redirect()
            ->route('admin.admins.index')
            ->with('success', 'নতুন অ্যাডমিন এবং নির্বাচিত পারমিশন সফলভাবে তৈরি করা হয়েছে।');
    }

    public function show(Admin $admin)
    {
        $this->requirePermission('admin.view');
        return view('admin::admins.show', compact('admin'));
    }

    public function edit(Admin $admin)
    {
        $this->requirePermission('admin.update');
        $permissions = Permission::all();
        $adminPermissions = $admin->getDirectPermissions()->pluck('name')->toArray();

        return view('admin::admins.edit', compact('admin', 'permissions', 'adminPermissions'));
    }

    public function update(UpdateRequest $request, Admin $admin)
    {
        $this->requirePermission('admin.update');
        $data = $request->validated();

        // If password is not provided, don't overwrite
        if (empty($data['password'])) {
            unset($data['password']);
        }

        $admin->update($data);

        if ($request->has('permissions')) {
            $admin->syncPermissions($request->input('permissions', []));
            app(PermissionService::class)->forget($admin);
        }

        return redirect()
            ->route('admin.admins.index')
            ->with('success', 'অ্যাডমিন তথ্য ও পারমিশন সফলভাবে আপডেট করা হয়েছে।');
    }

    public function destroy(Admin $admin)
    {
        $this->requirePermission('admin.delete');
        $admin->delete();

        return back()
            ->with('success', 'Admin moved to trash.');
    }

    public function permissions(Admin $admin)
    {
        $this->requirePermission('admin.permission.manage');
        $permissions = Permission::all();
        $adminPermissions = $admin
            ->getDirectPermissions()
            ->pluck('name')
            ->toArray();

        return view('admin::admins.permissions', compact(
            'admin',
            'permissions',
            'adminPermissions'
        ));
    }

    public function updatePermissions(Request $request, Admin $admin)
    {
        $this->requirePermission('admin.permission.manage');
        $permissions = $request->input('permissions', []);

        $admin->syncPermissions($permissions);

        // Clear cache (IMPORTANT for your system)
        app(PermissionService::class)->forget($admin);

        return back()->with('success', 'Permissions updated successfully.');
    }

    public function restore($id)
    {
        $this->requirePermission('admin.restore');
        $admin = Admin::withTrashed()->findOrFail($id);
        $admin->restore();

        return back()->with('success', 'Admin restored successfully.');
    }

    public function forceDelete($id)
    {
        $this->requirePermission('admin.force_delete');
        $admin = Admin::withTrashed()->findOrFail($id);
        $admin->forceDelete();

        return back()->with('success', 'Admin permanently deleted.');
    }

    private function requirePermission(string $permission): void
    {
        abort_unless(request()->user('admin')?->can($permission) === true, 403);
    }
}
