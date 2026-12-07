@extends('adminlte::page')

@section('title', 'Edit Publisher')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="m-0 text-dark">Edit Publisher</h1>
            <small class="text-muted">Update {{ $publisher->name }}</small>
        </div>

        <a href="{{ route('admin.publishers.index') }}" class="btn btn-outline-secondary mt-2 mt-md-0">
            <i class="fas fa-arrow-left"></i> Back to List
        </a>
    </div>
@stop

@section('content')
    <x-adminlte-card title="Publisher Information" theme="warning" icon="fas fa-building">
        <form method="POST" action="{{ route('admin.publishers.update', $publisher) }}" enctype="multipart/form-data">
            @csrf
            @method('PATCH')

            @include('admin::publishers.partials.form')

            <div class="card-footer px-0 pb-0">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Save Changes
                </button>
                <a href="{{ route('admin.publishers.index') }}" class="btn btn-default">Cancel</a>
            </div>
        </form>
    </x-adminlte-card>
@stop
