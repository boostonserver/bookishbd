@extends('adminlte::page')

@section('title', 'Create Translator')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="m-0 text-dark">Create Translator</h1>
            <small class="text-muted">Add a new book translator to the system.</small>
        </div>
        <a href="{{ route('admin.translators.index') }}" class="btn btn-default">
            <i class="fas fa-arrow-left mr-1"></i> Back to Translators
        </a>
    </div>
@stop

@section('content')
    <form action="{{ route('admin.translators.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="card card-primary card-outline">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-user-plus mr-1"></i> Translator Profile Information</h3>
            </div>
            <div class="card-body">
                @include('admin::translators.partials.form')
            </div>
            <div class="card-footer d-flex justify-content-between">
                <a href="{{ route('admin.translators.index') }}" class="btn btn-default">Cancel</a>
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-save mr-1"></i> Create Translator
                </button>
            </div>
        </div>
    </form>
@stop
