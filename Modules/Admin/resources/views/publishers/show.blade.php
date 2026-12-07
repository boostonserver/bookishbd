@extends('adminlte::page')

@section('title', 'Publisher Details')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="m-0 text-dark">Publisher Details</h1>
            <small class="text-muted">Account and audit information</small>
        </div>

        <a href="{{ route('admin.publishers.index') }}" class="btn btn-outline-secondary mt-2 mt-md-0">
            <i class="fas fa-arrow-left"></i> Back to List
        </a>
    </div>
@stop

@section('content')
    <x-adminlte-card title="{{ $publisher->name }}" theme="info" icon="fas fa-building">
        <dl class="row mb-0">
            <dt class="col-sm-3">ID</dt>
            <dd class="col-sm-9">{{ $publisher->id }}</dd>

            <dt class="col-sm-3">Name</dt>
            <dd class="col-sm-9">{{ $publisher->name }}</dd>

            <dt class="col-sm-3">Email</dt>
            <dd class="col-sm-9">{{ $publisher->email }}</dd>

            <dt class="col-sm-3">Email Status</dt>
            <dd class="col-sm-9">
                @if ($publisher->email_verified_at)
                    <span class="badge badge-success">
                        Verified {{ $publisher->email_verified_at->format('d M Y, h:i A') }}
                    </span>
                @else
                    <span class="badge badge-secondary">Unverified</span>
                @endif
            </dd>

            <dt class="col-sm-3">Created</dt>
            <dd class="col-sm-9">{{ $publisher->created_at?->format('d M Y, h:i A') ?? '—' }}</dd>

            <dt class="col-sm-3">Updated</dt>
            <dd class="col-sm-9">{{ $publisher->updated_at?->format('d M Y, h:i A') ?? '—' }}</dd>
        </dl>

        <div class="mt-3">
            @can('publisher.update')
                <a href="{{ route('admin.publishers.edit', $publisher) }}" class="btn btn-warning">
                    <i class="fas fa-edit"></i> Edit
                </a>
            @endcan
        </div>
    </x-adminlte-card>
@stop
