<?php

namespace Modules\Admin\Http\Controllers;

use App\DataTables\RoleDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Role\StoreRequest;
use App\Http\Requests\Role\UpdateRequest;
use App\Models\Role;
use App\Services\RoleService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(protected RoleService $service)
    {
        // 
    }

    /**
     * Display a listing of the resource.
     */
    public function index(RoleDataTable $dataTable)
    {
        $this->authorize('viewAny', Role::class);

        return $dataTable->render('roles.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize('create', Role::class);

        return view('roles.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequest $request): RedirectResponse
    {
        $this->authorize('create', Role::class);

        $this->service->store($request->validated());

        return redirect()
            ->route('roles.index')
            ->with('success', 'Role created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Role $role)
    {
        $this->authorize('view', $role);

        return view('roles.show', compact('role'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Role $role)
    {
        $this->authorize('update', $role);

        return view('roles.edit', compact('role'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, Role $role): RedirectResponse
    {
        $this->authorize('update', $role);
        $this->service->update($role, $request->validated());
        return redirect()
            ->route('roles.index')
            ->with('success', 'Role updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Role $role): JsonResponse
    {
        $this->authorize('delete', $role);

        $this->service->delete($role);

        return response()->json([
            'success' => true,
            'message' => 'Role moved to trash.'
        ]);
    }

    /**
     * Restore a soft-deleted resource.
     */
    public function restore(Role $role)
    {
        $this->authorize('restore', $role);
        $this->service->restore($role);

        return response()->json([
            'success' => true,
            'message' => 'Role restored successfully.'
        ]);
    }

    public function bulkRestore(Request $request)
    {
        $request->validate([
            'ids' => ['required', 'array']
        ]);

        $roles = $this->service->findMany($request->ids);

        foreach ($roles as $role) {
            $this->authorize('restore', $role);
            $this->service->restore($role);
        }

        return response()->json([
            'message' => 'Roles restored successfully'
        ]);
    }
    /**
     * Permanently delete the specified resource.
     */
    public function forceDelete(Role $role)
    {
        $this->authorize('forceDelete', $role);

        $this->service->forceDelete($role);

        return response()->json([
            'success' => true,
            'message' => 'Role permanently deleted.'
        ]);
    }

    public function bulkDelete(Request $request): JsonResponse
    {
        $request->validate([
            'ids' => ['required', 'array'],
            'ids.*' => ['integer']
        ]);

        $roles = $this->service->findMany($request->ids);

        foreach ($roles as $role) {
            $this->authorize('delete', $role);

            $this->service->delete($role);
        }

        return response()->json([
            'success' => true,
            'message' => 'Roles moved to trash.'
        ]);
    }
}