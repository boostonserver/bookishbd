@extends('admin::layouts.app')

@section('title', 'Create Author')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="m-0 text-dark">Create Author</h1>
            <small class="text-muted">Add an author to your book catalogue.</small>
        </div>

        <a href="{{ route('admin.authors.index') }}" class="btn btn-outline-secondary mt-2 mt-md-0">
            <i class="fas fa-arrow-left mr-1"></i> Back to Authors
        </a>
    </div>
@stop

@section('content')
    <x-adminlte-card title="Author Information" theme="primary" icon="fas fa-pen-nib">
        <form method="POST"
              action="{{ route('admin.authors.store') }}"
              enctype="multipart/form-data">
            @csrf

            @include('admin::authors.partials.form')

            <div class="card-footer px-0 pb-0 d-flex justify-content-end">
                <a href="{{ route('admin.authors.index') }}" class="btn btn-default mr-2">
                    Cancel
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save mr-1"></i> Create Author
                </button>
            </div>
        </form>
    </x-adminlte-card>
@stop
