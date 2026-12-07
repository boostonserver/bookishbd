@canany(['customer.view', 'customer.update', 'customer.delete', 'customer.restore', 'customer.force_delete'])
    <div class="d-inline-flex align-items-center justify-content-center text-nowrap" style="gap: 4px; white-space: nowrap;">
        @if (empty($trashed))
            {{-- Direct Login Button (Admin Impersonate) --}}
            <a href="{{ route('admin.customers.impersonate', $customer) }}" 
               target="_blank" 
               class="btn btn-xs shadow-sm" 
               style="background: #181512; border-color: #181512; color: #E8C96A; font-weight: 600; padding: 3px 8px; border-radius: 4px; white-space: nowrap;"
               title="Login to Customer Dashboard in new tab">
                <i class="fas fa-sign-in-alt mr-1"></i> Login
            </a>

            @can('customer.view')
                <a href="{{ route('admin.customers.show', $customer) }}" 
                   class="btn btn-xs btn-outline-info shadow-sm" 
                   title="View Customer Information"
                   style="padding: 2px 7px; border-radius: 4px;">
                    <i class="fas fa-eye"></i>
                </a>
            @endcan

            @can('customer.update')
                <a href="{{ route('admin.customers.edit', $customer) }}" 
                   class="btn btn-xs btn-outline-secondary shadow-sm" 
                   title="Edit Customer"
                   style="padding: 2px 7px; border-radius: 4px;">
                    <i class="fas fa-edit text-primary"></i>
                </a>
            @endcan

            @can('customer.delete')
                <button type="button" 
                        class="btn btn-xs btn-outline-danger shadow-sm" 
                        data-toggle="modal" 
                        data-target="#softDeleteCustomer{{ $customer->id }}"
                        title="Move to Trash"
                        style="padding: 2px 7px; border-radius: 4px;">
                    <i class="fas fa-trash"></i>
                </button>
            @endcan
        @else
            @can('customer.restore')
                <button type="button" 
                        class="btn btn-xs btn-outline-success shadow-sm" 
                        data-toggle="modal" 
                        data-target="#restoreCustomer{{ $customer->id }}"
                        title="Restore"
                        style="padding: 2px 7px; border-radius: 4px;">
                    <i class="fas fa-undo"></i>
                </button>
            @endcan

            @can('customer.force_delete')
                <button type="button" 
                        class="btn btn-xs btn-outline-danger shadow-sm" 
                        data-toggle="modal" 
                        data-target="#forceDeleteCustomer{{ $customer->id }}"
                        title="Delete Permanently"
                        style="padding: 2px 7px; border-radius: 4px;">
                    <i class="fas fa-times"></i>
                </button>
            @endcan
        @endif
    </div>

    @can('customer.delete')
        <div class="modal fade" id="softDeleteCustomer{{ $customer->id }}" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-warning">
                        <h5 class="modal-title">Move Customer to Trash?</h5>
                        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                    </div>

                    <div class="modal-body">
                        Move <strong>{{ $customer->name }}</strong> to trash? You can restore this record later.
                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <form action="{{ route('admin.customers.destroy', $customer) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-warning" type="submit">Move to Trash</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endcan

    @can('customer.restore')
        <div class="modal fade" id="restoreCustomer{{ $customer->id }}" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-success text-white">
                        <h5 class="modal-title">Restore Customer?</h5>
                        <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
                    </div>

                    <div class="modal-body">
                        Restore <strong>{{ $customer->name }}</strong> to the active list?
                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <form action="{{ route('admin.customers.restore', $customer->id) }}" method="POST">
                            @csrf
                            <button class="btn btn-success" type="submit">Restore</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endcan

    @can('customer.force_delete')
        <div class="modal fade" id="forceDeleteCustomer{{ $customer->id }}" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title">Permanently Delete Customer?</h5>
                        <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
                    </div>

                    <div class="modal-body">
                        Permanently delete <strong>{{ $customer->name }}</strong>? This action cannot be undone.
                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <form action="{{ route('admin.customers.force-delete', $customer->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger" type="submit">Delete Permanently</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endcan
@endcanany
