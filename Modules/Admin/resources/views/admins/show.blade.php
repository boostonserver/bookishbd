@extends('adminlte::page')

@section('title', 'Admin Details')

@section('content')
    <x-adminlte-card title="Admin Information" theme="info">
        <dl class="row">
            <dt class="col-sm-3">Name</dt>
            <dd class="col-sm-9">{{ $admin->name }}</dd>

            <dt class="col-sm-3">Email</dt>
            <dd class="col-sm-9">{{ $admin->email }}</dd>

            <dt class="col-sm-3">Email Verified At</dt>
            <dd class="col-sm-9">{{ $admin->email_verified_at }}</dd>

            <dt class="col-sm-3">Created At</dt>
            <dd class="col-sm-9">{{ $admin->created_at }}</dd>
        </dl>

        <a href="{{ route('admin.admins.index') }}" class="btn btn-secondary">Back</a>
        <a href="{{ route('admin.admins.edit', $admin) }}" class="btn btn-warning">Edit</a>
    </x-adminlte-card>
@stop
