<div class="dropdown text-center">
    <button
        class="btn btn-sm btn-outline-secondary dropdown-toggle"
        type="button"
        data-toggle="dropdown"
        aria-haspopup="true"
        aria-expanded="false">
        Actions
    </button>

    <div class="dropdown-menu dropdown-menu-right">
        @if (!$trashed)
            <a class="dropdown-item" href="{{ route('admin.translators.show', $translator) }}">
                <i class="fas fa-info-circle text-info mr-2"></i> View
            </a>

            <a class="dropdown-item" href="{{ route('admin.translators.edit', $translator) }}">
                <i class="fas fa-edit text-warning mr-2"></i> Edit
            </a>

            <div class="dropdown-divider"></div>
            <button
                class="dropdown-item text-danger"
                type="button"
                data-toggle="modal"
                data-target="#softDeleteTranslator{{ $translator->id }}">
                <i class="fas fa-trash mr-2"></i> Move to Trash
            </button>
        @else
            <button
                class="dropdown-item text-success"
                type="button"
                data-toggle="modal"
                data-target="#restoreTranslator{{ $translator->id }}">
                <i class="fas fa-undo mr-2"></i> Restore
            </button>

            <div class="dropdown-divider"></div>
            <button
                class="dropdown-item text-danger"
                type="button"
                data-toggle="modal"
                data-target="#forceDeleteTranslator{{ $translator->id }}">
                <i class="fas fa-times mr-2"></i> Delete Permanently
            </button>
        @endif
    </div>
</div>

@if (!$trashed)
    <div class="modal fade" id="softDeleteTranslator{{ $translator->id }}" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header bg-warning">
                    <h5 class="modal-title">Move Translator to Trash?</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    Move <strong>{{ $translator->name }}</strong> to trash?
                    This keeps the record recoverable.
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>

                    <form action="{{ route('admin.translators.destroy', $translator) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-warning" type="submit">Move to Trash</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@else
    <div class="modal fade" id="restoreTranslator{{ $translator->id }}" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title">Restore Translator?</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    Restore <strong>{{ $translator->name }}</strong> to the active translator list?
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>

                    <form action="{{ route('admin.translators.restore', $translator->id) }}" method="POST">
                        @csrf
                        <button class="btn btn-success" type="submit">Restore</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="forceDeleteTranslator{{ $translator->id }}" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">Permanently Delete Translator?</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    Permanently delete <strong>{{ $translator->name }}</strong>?
                    This action cannot be undone.
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>

                    <form action="{{ route('admin.translators.force-delete', $translator->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger" type="submit">Delete Permanently</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endif
