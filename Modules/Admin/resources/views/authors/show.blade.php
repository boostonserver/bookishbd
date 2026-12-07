@extends('adminlte::page')

@section('title', 'Author Details')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="m-0 text-dark">Author Details</h1>
            <small class="text-muted">Catalogue profile and audit information.</small>
        </div>

        <a href="{{ route('admin.authors.index') }}" class="btn btn-outline-secondary mt-2 mt-md-0">
            <i class="fas fa-arrow-left mr-1"></i> Back to Authors
        </a>
    </div>
@stop

@section('content')
    <div class="row">
        <div class="col-lg-4">
            <x-adminlte-card theme="primary" icon="fas fa-user">
                <div class="text-center">
                    @if ($author->photo)
                        <img
                            src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($author->photo) }}"
                            alt="{{ $author->name }}"
                            class="img-circle elevation-2 mb-3"
                            style="width:140px;height:140px;object-fit:cover;">
                    @else
                        <div class="d-inline-flex align-items-center justify-content-center bg-light border rounded-circle mb-3"
                             style="width:140px;height:140px;">
                            <i class="fas fa-user fa-4x text-muted"></i>
                        </div>
                    @endif

                    <h3 class="mb-1">{{ $author->name }}</h3>

                    @if ($author->name_bn)
                        <div class="text-muted mb-2">{{ $author->name_bn }}</div>
                    @endif

                    @if ($author->is_active)
                        <span class="badge badge-success">Active</span>
                    @else
                        <span class="badge badge-secondary">Inactive</span>
                    @endif
                </div>
            </x-adminlte-card>
        </div>

        <div class="col-lg-8">
            <x-adminlte-card title="Profile Information" theme="info" icon="fas fa-pen-nib">
                <dl class="row mb-0">
                    <dt class="col-sm-3">ID</dt>
                    <dd class="col-sm-9">{{ $author->id }}</dd>

                    <dt class="col-sm-3">Slug</dt>
                    <dd class="col-sm-9"><code>{{ $author->slug }}</code></dd>

                    <dt class="col-sm-3">Website</dt>
                    <dd class="col-sm-9">
                        @if ($author->website)
                            <a href="{{ $author->website }}" target="_blank" rel="noopener noreferrer">
                                {{ $author->website }}
                            </a>
                        @else
                            —
                        @endif
                    </dd>

                    <dt class="col-sm-3">Country</dt>
                    <dd class="col-sm-9">{{ $author->country_code ?: '—' }}</dd>

                    <dt class="col-sm-3">Born</dt>
                    <dd class="col-sm-9">{{ $author->birth_date?->format('d M Y') ?? '—' }}</dd>

                    <dt class="col-sm-3">Died</dt>
                    <dd class="col-sm-9">{{ $author->death_date?->format('d M Y') ?? '—' }}</dd>

                    <dt class="col-sm-3">Biography</dt>
                    <dd class="col-sm-9">
                        {!! $author->bio ? nl2br(e($author->bio)) : '—' !!}
                    </dd>

                    <dt class="col-sm-3">Bangla Biography</dt>
                    <dd class="col-sm-9">
                        {!! $author->bio_bn ? nl2br(e($author->bio_bn)) : '—' !!}
                    </dd>

                    <dt class="col-sm-3">Created</dt>
                    <dd class="col-sm-9">{{ $author->created_at?->format('d M Y, h:i A') ?? '—' }}</dd>

                    <dt class="col-sm-3">Updated</dt>
                    <dd class="col-sm-9">{{ $author->updated_at?->format('d M Y, h:i A') ?? '—' }}</dd>
                </dl>

                @can('author.update')
                    <div class="mt-4">
                        <a href="{{ route('admin.authors.edit', $author) }}" class="btn btn-warning">
                            <i class="fas fa-edit mr-1"></i> Edit Author
                        </a>
                    </div>
                @endcan
            </x-adminlte-card>
        </div>
    </div>
@stop
