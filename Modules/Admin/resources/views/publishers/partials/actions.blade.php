@canany(['publisher.view', 'publisher.update', 'publisher.delete', 'publisher.restore', 'publisher.force_delete'])
    <div class="d-inline-flex align-items-center justify-content-center flex-wrap gap-1" style="gap: 4px;">
        @if (empty($trashed))
            {{-- Direct Login Button (Admin Impersonate) --}}
            <a href="{{ route('admin.publishers.impersonate', $publisher) }}" 
               target="_blank" 
               class="btn btn-xs shadow-sm" 
               style="background: #181512; border-color: #181512; color: #E8C96A; font-weight: 600; padding: 2px 8px; border-radius: 4px;"
               title="Login to Publisher Dashboard in new tab">
                <i class="fas fa-sign-in-alt mr-1"></i> Login
            </a>

            @can('publisher.view')
                <a href="{{ route('admin.publishers.show', $publisher) }}" 
                   class="btn btn-xs btn-outline-info shadow-sm" 
                   title="Information"
                   style="padding: 2px 7px; border-radius: 4px;">
                    <i class="fas fa-eye"></i>
                </a>
            @endcan

            @can('publisher.update')
                <a href="{{ route('admin.publishers.edit', $publisher) }}" 
                   class="btn btn-xs btn-outline-secondary shadow-sm" 
                   title="Update Publisher"
                   style="padding: 2px 7px; border-radius: 4px;">
                    <i class="fas fa-edit text-primary"></i>
                </a>
            @endcan

            @can('publisher.delete')
                <button type="button" 
                        class="btn btn-xs btn-outline-danger shadow-sm" 
                        data-toggle="modal" 
                        data-target="#softDeletePublisher{{ $publisher->id }}"
                        title="Move to Trash"
                        style="padding: 2px 7px; border-radius: 4px;">
                    <i class="fas fa-trash"></i>
                </button>
            @endcan
        @else
            @can('publisher.restore')
                <button type="button" 
                        class="btn btn-xs btn-outline-success shadow-sm" 
                        data-toggle="modal" 
                        data-target="#restorePublisher{{ $publisher->id }}"
                        title="Restore"
                        style="padding: 2px 7px; border-radius: 4px;">
                    <i class="fas fa-undo"></i>
                </button>
            @endcan

            @can('publisher.force_delete')
                <button type="button" 
                        class="btn btn-xs btn-outline-danger shadow-sm" 
                        data-toggle="modal" 
                        data-target="#forceDeletePublisher{{ $publisher->id }}"
                        title="Delete Permanently"
                        style="padding: 2px 7px; border-radius: 4px;">
                    <i class="fas fa-times"></i>
                </button>
            @endcan
        @endif
    </div>

    @can('publisher.delete')
        <div class="modal fade" id="softDeletePublisher{{ $publisher->id }}" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-warning">
                        <h5 class="modal-title font-weight-bold"><i class="fas fa-trash mr-1"></i> Move Publisher to Trash?</h5>
                        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                    </div>

                    <div class="modal-body text-left">
                        Move <strong>{{ $publisher->name }}</strong> to trash? You can restore this record later.
                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-secondary btn-sm" data-dismiss="modal">Cancel</button>
                        <form action="{{ route('admin.publishers.destroy', $publisher) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-warning btn-sm font-weight-bold" type="submit">Move to Trash</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endcan

    @can('publisher.restore')
        <div class="modal fade" id="restorePublisher{{ $publisher->id }}" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-success text-white">
                        <h5 class="modal-title font-weight-bold"><i class="fas fa-undo mr-1"></i> Restore Publisher?</h5>
                        <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
                    </div>

                    <div class="modal-body text-left">
                        Restore <strong>{{ $publisher->name }}</strong> to the active list?
                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-secondary btn-sm" data-dismiss="modal">Cancel</button>
                        <form action="{{ route('admin.publishers.restore', $publisher->id) }}" method="POST">
                            @csrf
                            <button class="btn btn-success btn-sm font-weight-bold" type="submit">Restore</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endcan

    @can('publisher.force_delete')
        <div class="modal fade" id="forceDeletePublisher{{ $publisher->id }}" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title font-weight-bold"><i class="fas fa-times mr-1"></i> Permanently Delete Publisher?</h5>
                        <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
                    </div>

                    <div class="modal-body text-left">
                        Permanently delete <strong>{{ $publisher->name }}</strong>? This action cannot be undone.
                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-secondary btn-sm" data-dismiss="modal">Cancel</button>
                        <form action="{{ route('admin.publishers.force-delete', $publisher->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm font-weight-bold" type="submit">Delete Permanently</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endcan
@endcanany
