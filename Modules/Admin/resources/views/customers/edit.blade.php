@extends('adminlte::page')

@section('title', 'Edit Customer')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="m-0 text-dark">Edit Customer</h1>
            <small class="text-muted">Update {{ $customer->name }}</small>
        </div>

        <a href="{{ route('admin.customers.index') }}" class="btn btn-outline-secondary mt-2 mt-md-0">
            <i class="fas fa-arrow-left"></i> Back to List
        </a>
    </div>
@stop

@section('content')
    <x-adminlte-card title="Customer Information" theme="warning" icon="fas fa-users">
        <form method="POST" action="{{ route('admin.customers.update', $customer) }}" enctype="multipart/form-data">
            @csrf
            @method('PATCH')

            @include('admin::customers.partials.form')

            <div class="card-footer px-0 pb-0">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Save Changes
                </button>
                <a href="{{ route('admin.customers.index') }}" class="btn btn-default">Cancel</a>
            </div>
        </form>
    </x-adminlte-card>
@stop
