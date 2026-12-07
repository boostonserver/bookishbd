@extends('adminlte::page')

@section('title', 'Admin Management (অ্যাডমিন ব্যবস্থাপনা)')
@section('plugins.Datatables', true)

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="m-0 text-dark font-weight-bold">
                <i class="fas fa-users-cog mr-2 text-primary"></i>Admin Management (অ্যাডমিন তালিকা)
            </h1>
            <small class="text-muted">সিস্টেম অ্যাডমিনিস্ট্রেটরদের তালিকা, রোল ও পারমিশন পরিচালনা করুন।</small>
        </div>

        @can('admin.create')
            <a href="{{ route('admin.admins.create') }}" class="btn btn-success font-weight-bold shadow-sm">
                <i class="fas fa-user-plus mr-1"></i> New Admin (নতুন অ্যাডমিন)
            </a>
        @endcan
    </div>
@stop

@section('content')
    @if (session('success'))
        <x-adminlte-alert theme="success" title="Success" dismissable>
            <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
        </x-adminlte-alert>
    @endif

    @if (session('error'))
        <x-adminlte-alert theme="danger" title="Error" dismissable>
            <i class="fas fa-exclamation-triangle mr-1"></i> {{ session('error') }}
        </x-adminlte-alert>
    @endif

    {{-- WordPress-Style Status Tabs --}}
    <ul class="subsubsub wp-status-tabs mb-3">
        <li class="all">
            <a href="{{ route('admin.admins.index') }}" @class(['current' => request()->missing('status') && request()->missing('trashed')])>
                All Admins (সকল অ্যাডমিন) <span class="count">({{ $total ?? 0 }})</span>
            </a> |
        </li>
        <li class="trash">
            <a href="{{ route('admin.admins.index', ['status' => 'trash']) }}" @class(['current' => request('status') === 'trash' || request()->filled('trashed')]) class="text-danger">
                Trash (ট্র্যাশ) <span class="count">({{ $trashedCount ?? 0 }})</span>
            </a>
        </li>
    </ul>

    <div class="card card-outline card-primary shadow-sm">
        <div class="card-body p-3">
            <div class="table-responsive">
                <table id="users-table" class="table table-hover table-striped table-bordered table-sm text-sm mb-0 w-100">
                    <thead>
                        <tr>
                            <th style="width: 40px;" class="text-center">#</th>
                            <th>Administrator (অ্যাডমিন)</th>
                            <th>Role & Permissions</th>
                            <th class="text-center" style="width: 90px;">Status</th>
                            <th>Joined</th>
                            <th class="text-center" style="width: 140px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
@stop

@section('css')
    <style>
        .wp-status-tabs {
            list-style: none;
            padding: 0;
            margin: 8px 0 16px 0;
            font-size: 13px;
            color: #666;
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            align-items: center;
        }
        .wp-status-tabs li { display: inline; }
        .wp-status-tabs li a {
            color: #0073aa;
            text-decoration: none;
            padding: 4px 8px;
            border-radius: 4px;
            transition: all 0.2s ease;
        }
        .wp-status-tabs li a:hover {
            color: #00a0d2;
            background: #eef2f7;
        }
        .wp-status-tabs li a.current {
            font-weight: 700;
            color: #111;
            background: #e2e8f0;
        }
        .wp-status-tabs li a .count { color: #64748b; font-weight: normal; }
        .wp-status-tabs li a.current .count { color: #0f172a; font-weight: bold; }
    </style>
@stop

@section('js')
    <script>
        $(function() {
            $('#users-table').DataTable({
                destroy: true,
                processing: true,
                serverSide: true,
                responsive: true,
                autoWidth: false,
                ajax: {
                    url: '{{ route('admin.admins.index') }}',
                    data: {
                        status: '{{ request('status') }}',
                        trashed: '{{ request()->filled('trashed') || request('status') === 'trash' ? 1 : 0 }}'
                    }
                },
                order: [[1, 'asc']],
                columns: [
                    {
                        data: 'DT_RowIndex',
                        orderable: false,
                        searchable: false,
                        className: 'text-center align-middle',
                        width: '40px'
                    },
                    {
                        data: 'admin',
                        name: 'name',
                        className: 'align-middle'
                    },
                    {
                        data: 'roles_permissions',
                        name: 'permissions_count',
                        searchable: false,
                        className: 'align-middle'
                    },
                    {
                        data: 'status',
                        name: 'status',
                        className: 'text-center align-middle',
                        width: '90px'
                    },
                    {
                        data: 'created_at',
                        name: 'created_at',
                        className: 'align-middle',
                        width: '140px'
                    },
                    {
                        data: 'action',
                        orderable: false,
                        searchable: false,
                        className: 'text-center align-middle text-nowrap',
                        width: '140px'
                    }
                ]
            });
        });
    </script>
@stop
