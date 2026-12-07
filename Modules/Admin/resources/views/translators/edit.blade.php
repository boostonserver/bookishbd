@extends('adminlte::page')

@section('title', 'Edit Translator')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="m-0 text-dark">Edit Translator</h1>
            <small class="text-muted">Update {{ $translator->name }}'s details.</small>
        </div>
        <a href="{{ route('admin.translators.index') }}" class="btn btn-default">
            <i class="fas fa-arrow-left mr-1"></i> Back to Translators
        </a>
    </div>
@stop

@section('content')
    <form action="{{ route('admin.translators.update', $translator) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="card card-warning card-outline">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-edit mr-1"></i> Edit Profile: {{ $translator->name }}</h3>
            </div>
            <div class="card-body">
                @include('admin::translators.partials.form', ['translator' => $translator])
            </div>
            <div class="card-footer d-flex justify-content-between">
                <a href="{{ route('admin.translators.index') }}" class="btn btn-default">Cancel</a>
                <button type="submit" class="btn btn-warning font-weight-bold">
                    <i class="fas fa-save mr-1"></i> Update Translator
                </button>
            </div>
        </div>
    </form>
@stop
