@extends('adminlte::page')

@section('title', 'Manage Permissions')

@inject('permService', 'App\Services\PermissionService')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="m-0 text-dark">Manage Permissions</h1>
            <small class="text-muted">Assign permissions to user</small>
        </div>

        <a href="{{ route('admin.admins.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>
@stop

@section('content')

    <x-adminlte-card title="Admin Info" theme="info" icon="fas fa-user">
        <strong>Name:</strong> {{ $admin->name }} <br>
        <strong>Email:</strong> {{ $admin->email }}
    </x-adminlte-card>

    <form method="POST" action="{{ route('admin.admins.update.permissions', $admin) }}">
        @csrf

        <x-adminlte-card title="Permissions" theme="primary" icon="fas fa-key" collapsible>

            <div class="row">

                @foreach ($permissions->groupBy(function ($perm) {
            return explode('.', $perm->name)[0];
        }) as $module => $modulePermissions)
                    <div class="col-md-4 mb-3">
                        <x-adminlte-card title="{{ ucfirst($module) }}" theme="secondary" icon="fas fa-folder" collapsible>

                            {{-- Select All --}}
                            <div class="mb-2 text-right">
                                <button type="button" class="btn btn-xs btn-outline-primary select-all">
                                    Select All
                                </button>
                            </div>

                            @foreach ($modulePermissions as $permission)
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" name="permissions[]"
                                        value="{{ $permission->name }}" id="perm_{{ $permission->id }}"
                                        {{ in_array($permission->name, $adminPermissions) ? 'checked' : '' }}>

                                    <label class="form-check-label" for="perm_{{ $permission->id }}">
                                        {{ $permService->permissionLabel($permission->name) }}
                                    </label>
                                </div>
                            @endforeach

                        </x-adminlte-card>
                    </div>
                @endforeach

            </div>

        </x-adminlte-card>

        <div class="text-right">
            <button type="submit" class="btn btn-success">
                <i class="fas fa-save"></i> Save Permissions
            </button>
        </div>
    </form>
@stop

@section('js')
    <script>
        $(document).on('click', '.select-all', function() {
            let card = $(this).closest('.card');

            card.find('input[type="checkbox"]').prop('checked', true);
        });
    </script>
@stop
