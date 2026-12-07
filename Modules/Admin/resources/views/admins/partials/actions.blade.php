@canany(['admin.view', 'admin.create', 'admin.update', 'admin.delete', 'admin.restore', 'admin.force_delete',
    'admin.permission.manage'])
    
    <div class="d-inline-flex align-items-center justify-content-center" style="gap: 5px;">
        {{-- NORMAL MODE --}}
        @if (empty($trashed))
            @can('admin.permission.manage')
                <a href="{{ route('admin.admins.permissions', $admin) }}"
                   class="btn btn-xs btn-outline-info"
                   title="Manage Permissions"
                   style="padding: 3px 7px; border-radius: 4px;">
                    <i class="fas fa-shield-alt"></i>
                </a>
            @endcan

            @can('admin.update')
                <a href="{{ route('admin.admins.edit', $admin) }}"
                   class="btn btn-xs btn-outline-primary"
                   title="Edit Admin"
                   style="padding: 3px 7px; border-radius: 4px;">
                    <i class="fas fa-edit"></i>
                </a>
            @endcan

            @can('admin.delete')
                @if(auth()->guard('admin')->id() !== $admin->id)
                    <button type="button" class="btn btn-xs btn-outline-danger"
                            data-toggle="modal" data-target="#softDeleteModal{{ $admin->id }}"
                            title="Move to Trash"
                            style="padding: 3px 7px; border-radius: 4px;">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                @endif
            @endcan

        {{-- TRASHED MODE --}}
        @else
            @can('admin.restore')
                <button type="button" class="btn btn-xs btn-outline-success"
                        data-toggle="modal" data-target="#restoreModal{{ $admin->id }}"
                        title="Restore Admin"
                        style="padding: 3px 7px; border-radius: 4px;">
                    <i class="fas fa-undo"></i>
                </button>
            @endcan

            @can('admin.force_delete')
                <button type="button" class="btn btn-xs btn-outline-danger"
                        data-toggle="modal" data-target="#forceDeleteModal{{ $admin->id }}"
                        title="Delete Permanently"
                        style="padding: 3px 7px; border-radius: 4px;">
                    <i class="fas fa-times"></i>
                </button>
            @endcan
        @endif
    </div>

    {{-- SOFT DELETE MODAL --}}
    @can('admin.delete')
        <div class="modal fade" id="softDeleteModal{{ $admin->id }}" tabindex="-1" role="dialog"
            aria-labelledby="softDeleteLabel{{ $admin->id }}" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-warning text-dark">
                        <h5 class="modal-title" id="softDeleteLabel{{ $admin->id }}">Confirm Delete</h5>
                        <button type="button" class="close text-dark" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        Are you sure you want to <strong>move to trash</strong> admin <em>{{ $admin->name }}</em>?
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <form action="{{ route('admin.admins.destroy', $admin) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-warning">Yes, Move to Trash</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endcan

    {{-- RESTORE MODAL --}}
    @can('admin.restore')
        <div class="modal fade" id="restoreModal{{ $admin->id }}" tabindex="-1" role="dialog"
            aria-labelledby="restoreLabel{{ $admin->id }}" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-success text-white">
                        <h5 class="modal-title" id="restoreLabel{{ $admin->id }}">Confirm Restore</h5>
                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        Are you sure you want to <strong>restore</strong> admin <em>{{ $admin->name }}</em>?
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <form action="{{ route('admin.admins.restore', $admin->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-success">Yes, Restore</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endcan

    {{-- FORCE DELETE MODAL --}}
    @can('admin.force_delete')
        <div class="modal fade" id="forceDeleteModal{{ $admin->id }}" tabindex="-1" role="dialog"
            aria-labelledby="forceDeleteLabel{{ $admin->id }}" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title" id="forceDeleteLabel{{ $admin->id }}">Confirm Permanent Delete</h5>
                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        Are you sure you want to <strong>permanently delete</strong> admin <em>{{ $admin->name }}</em>? This
                        action cannot be undone.
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <form action="{{ route('admin.admins.force-delete', $admin->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Yes, Delete Permanently</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endcan

@endcanany
