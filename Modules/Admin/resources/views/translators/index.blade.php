@extends('adminlte::page')

@section('title', 'Translator Management')
@section('plugins.Datatables', true)

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="m-0 text-dark">Translator Management (অনুবাদক)</h1>
            <small class="text-muted">Manage translator profiles used across the book catalogue.</small>
        </div>

        <div class="d-flex align-items-center mt-2 mt-md-0">
            <div class="btn-group mr-2">
                <a href="{{ route('admin.translators.index') }}"
                   class="btn {{ request()->missing('trashed') ? 'btn-primary' : 'btn-outline-primary' }}">
                    <i class="fas fa-list mr-1"></i> Active
                    <span class="badge badge-light ml-1">{{ $total ?? 0 }}</span>
                </a>

                <a href="{{ route('admin.translators.index', ['trashed' => 1]) }}"
                   class="btn {{ request()->boolean('trashed') ? 'btn-danger' : 'btn-outline-danger' }}">
                    <i class="fas fa-trash mr-1"></i> Trash
                    <span class="badge badge-light ml-1">{{ $trashedCount ?? 0 }}</span>
                </a>
            </div>

            <a href="{{ route('admin.translators.create') }}" class="btn btn-success">
                <i class="fas fa-plus mr-1"></i> New Translator
            </a>
        </div>
    </div>
@stop

@section('content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="card card-outline {{ request()->boolean('trashed') ? 'card-danger' : 'card-primary' }}">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-language mr-1"></i>
                {{ request()->boolean('trashed') ? 'Trashed Translators' : 'Translators List' }}
            </h3>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table id="translators-table" class="table table-bordered table-striped table-hover text-sm w-100">
                    <thead>
                        <tr>
                            <th style="width: 50px;">#</th>
                            <th>Translator</th>
                            <th>Slug</th>
                            <th>Verification</th>
                            <th>Status</th>
                            <th>Created</th>
                            <th style="width: 100px;" class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
@stop

@section('js')
    <script>
        $(function () {
            const table = $('#translators-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: '{{ route('admin.translators.index', request()->query()) }}',
                columns: [
                    { data: 'DT_RowIndex', name: 'id', orderable: false, searchable: false },
                    { data: 'translator', name: 'name' },
                    { data: 'slug', name: 'slug' },
                    { data: 'verification', name: 'is_verified', className: 'text-center' },
                    { data: 'status', name: 'is_active', className: 'text-center' },
                    { data: 'created_at', name: 'created_at' },
                    { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center' },
                ],
                order: [[5, 'desc']],
                pageLength: 25,
            });

            // Toggle Verify Handler
            $(document).on('click', '.js-toggle-verify', function (e) {
                e.preventDefault();
                const btn = $(this);
                const url = btn.data('url');
                btn.prop('disabled', true).addClass('opacity-50');

                $.ajax({
                    url: url,
                    type: 'PATCH',
                    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    success: function (res) {
                        table.ajax.reload(null, false);
                    },
                    error: function () {
                        alert('Could not update translator verification.');
                        btn.prop('disabled', false).removeClass('opacity-50');
                    }
                });
            });

            // Toggle Status Handler
            $(document).on('click', '.js-toggle-status', function (e) {
                e.preventDefault();
                const btn = $(this);
                const url = btn.data('url');
                btn.prop('disabled', true).addClass('opacity-50');

                $.ajax({
                    url: url,
                    type: 'PATCH',
                    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    success: function (res) {
                        table.ajax.reload(null, false);
                    },
                    error: function () {
                        alert('Could not update translator status.');
                        btn.prop('disabled', false).removeClass('opacity-50');
                    }
                });
            });
        });
    </script>
@stop
