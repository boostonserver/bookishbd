@extends('adminlte::page')

@section('title', 'Create Publisher')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="m-0 text-dark">Create Publisher</h1>
            <small class="text-muted">Add a new publisher to the book store</small>
        </div>

        <a href="{{ route('admin.publishers.index') }}" class="btn btn-outline-secondary mt-2 mt-md-0">
            <i class="fas fa-arrow-left"></i> Back to List
        </a>
    </div>
@stop

@section('content')
    <x-adminlte-card title="Publisher Information" theme="info" icon="fas fa-building">
        <form method="POST" action="{{ route('admin.publishers.store') }}" enctype="multipart/form-data">
            @csrf

            @include('admin::publishers.partials.form')

            <div class="card-footer px-0 pb-0">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Create Publisher
                </button>
                <a href="{{ route('admin.publishers.index') }}" class="btn btn-default">Cancel</a>
            </div>
        </form>
    </x-adminlte-card>
@stop
