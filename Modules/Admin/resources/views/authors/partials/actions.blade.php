@canany(['author.view', 'author.update', 'author.delete', 'author.restore', 'author.force_delete'])
    <div class="d-inline-flex align-items-center justify-content-center flex-wrap gap-1" style="gap: 4px;">
        @if (!$trashed)
            {{-- Direct Login Button (Admin Impersonate) --}}
            <a href="{{ route('admin.authors.impersonate', $author) }}" 
               target="_blank" 
               class="btn btn-xs shadow-sm" 
               style="background: #181512; border-color: #181512; color: #E8C96A; font-weight: 600; padding: 2px 8px; border-radius: 4px;"
               title="Login to Author Dashboard in new tab">
                <i class="fas fa-sign-in-alt mr-1"></i> Login
            </a>

            @can('author.view')
                <a href="{{ route('admin.authors.show', $author) }}" 
                   class="btn btn-xs btn-outline-info shadow-sm" 
                   title="View Information"
                   style="padding: 2px 7px; border-radius: 4px;">
                    <i class="fas fa-eye"></i>
                </a>
            @endcan

            @can('author.update')
                <a href="{{ route('admin.authors.edit', $author) }}" 
                   class="btn btn-xs btn-outline-secondary shadow-sm" 
                   title="Edit Author"
                   style="padding: 2px 7px; border-radius: 4px;">
                    <i class="fas fa-edit text-primary"></i>
                </a>
            @endcan

            @can('author.delete')
                <button type="button" 
                        class="btn btn-xs btn-outline-danger shadow-sm" 
                        data-toggle="modal" 
                        data-target="#softDeleteAuthor{{ $author->id }}"
                        title="Move to Trash"
                        style="padding: 2px 7px; border-radius: 4px;">
                    <i class="fas fa-trash"></i>
                </button>
            @endcan
        @else
            @can('author.restore')
                <button type="button" 
                        class="btn btn-xs btn-outline-success shadow-sm" 
                        data-toggle="modal" 
                        data-target="#restoreAuthor{{ $author->id }}"
                        title="Restore"
                        style="padding: 2px 7px; border-radius: 4px;">
                    <i class="fas fa-undo"></i>
                </button>
            @endcan

            @can('author.force_delete')
                <button type="button" 
                        class="btn btn-xs btn-outline-danger shadow-sm" 
                        data-toggle="modal" 
                        data-target="#forceDeleteAuthor{{ $author->id }}"
                        title="Delete Permanently"
                        style="padding: 2px 7px; border-radius: 4px;">
                    <i class="fas fa-times"></i>
                </button>
            @endcan
        @endif
    </div>

    @if (!$trashed)
        @can('author.delete')
            <div class="modal fade" id="softDeleteAuthor{{ $author->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header bg-warning">
                            <h5 class="modal-title font-weight-bold"><i class="fas fa-trash mr-1"></i> Move Author to Trash?</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>

                        <div class="modal-body text-left">
                            Move <strong>{{ $author->name }}</strong> to trash?
                            This keeps the record recoverable.
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Cancel</button>

                            <form action="{{ route('admin.authors.destroy', $author) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-warning btn-sm font-weight-bold" type="submit">Move to Trash</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endcan
    @else
        @can('author.restore')
            <div class="modal fade" id="restoreAuthor{{ $author->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header bg-success text-white">
                            <h5 class="modal-title font-weight-bold"><i class="fas fa-undo mr-1"></i> Restore Author?</h5>
                            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>

                        <div class="modal-body text-left">
                            Restore <strong>{{ $author->name }}</strong> to the active author list?
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Cancel</button>

                            <form action="{{ route('admin.authors.restore', $author->id) }}" method="POST">
                                @csrf
                                <button class="btn btn-success btn-sm font-weight-bold" type="submit">Restore</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endcan

        @can('author.force_delete')
            <div class="modal fade" id="forceDeleteAuthor{{ $author->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header bg-danger text-white">
                            <h5 class="modal-title font-weight-bold"><i class="fas fa-times mr-1"></i> Permanently Delete Author?</h5>
                            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>

                        <div class="modal-body text-left">
                            Permanently delete <strong>{{ $author->name }}</strong>?
                            This action cannot be undone.
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Cancel</button>

                            <form action="{{ route('admin.authors.force-delete', $author->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm font-weight-bold" type="submit">Delete Permanently</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endcan
    @endif
@endcanany
