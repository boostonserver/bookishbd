@extends('adminlte::page')

@section('title', 'Translator Details')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="m-0 text-dark">{{ $translator->name }}</h1>
            <small class="text-muted">Translator Profile & Translated Books</small>
        </div>

        <div>
            <a href="{{ route('admin.translators.index') }}" class="btn btn-default mr-2">
                <i class="fas fa-arrow-left mr-1"></i> Back
            </a>
            <a href="{{ route('admin.translators.edit', $translator) }}" class="btn btn-warning font-weight-bold">
                <i class="fas fa-edit mr-1"></i> Edit Translator
            </a>
        </div>
    </div>
@stop

@section('content')
    <div class="row">
        {{-- Profile Card --}}
        <div class="col-md-4">
            <div class="card card-primary card-outline">
                <div class="card-body box-profile text-center">
                    @if ($translator->photo_url)
                        <img class="profile-user-img img-fluid img-circle elevation-2 mb-3"
                             src="{{ $translator->photo_url }}"
                             alt="{{ $translator->name }}"
                             style="width: 130px; height: 130px; object-fit: cover;">
                    @else
                        <div class="d-inline-flex align-items-center justify-content-center bg-light border rounded-circle mb-3 elevation-1"
                             style="width: 130px; height: 130px;">
                            <i class="fas fa-language fa-4x text-muted"></i>
                        </div>
                    @endif

                    <h3 class="profile-username font-weight-bold mb-1">{{ $translator->name }}</h3>
                    @if ($translator->name_bn)
                        <p class="text-muted mb-2 font-weight-bold" style="font-size: 1.1rem;">{{ $translator->name_bn }}</p>
                    @endif

                    <div class="mb-3">
                        @if ($translator->is_active)
                            <span class="badge badge-success px-3 py-1">Active</span>
                        @else
                            <span class="badge badge-secondary px-3 py-1">Inactive</span>
                        @endif
                    </div>

                    <ul class="list-group list-group-unbordered text-left mb-3">
                        <li class="list-group-item">
                            <b>Slug</b> <span class="float-right text-muted"><code>{{ $translator->slug }}</code></span>
                        </li>
                        @if ($translator->country_code)
                            <li class="list-group-item">
                                <b>Country</b> <span class="float-right">{{ $translator->country_code }}</span>
                            </li>
                        @endif
                        @if ($translator->birth_date)
                            <li class="list-group-item">
                                <b>Birth Date</b> <span class="float-right">{{ $translator->birth_date->format('d M, Y') }}</span>
                            </li>
                        @endif
                        @if ($translator->death_date)
                            <li class="list-group-item">
                                <b>Death Date</b> <span class="float-right">{{ $translator->death_date->format('d M, Y') }}</span>
                            </li>
                        @endif
                        @if ($translator->website)
                            <li class="list-group-item">
                                <b>Website</b> <a href="{{ $translator->website }}" target="_blank" class="float-right text-truncate" style="max-width: 150px;">{{ $translator->website }}</a>
                            </li>
                        @endif
                        <li class="list-group-item">
                            <b>Translated Books</b> <span class="float-right font-weight-bold badge badge-primary badge-pill">{{ $translator->products->count() }}</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- Bio & Translated Products List --}}
        <div class="col-md-8">
            <div class="card card-outline card-secondary mb-4">
                <div class="card-header"><h3 class="card-title font-weight-bold"><i class="fas fa-book-reader mr-1"></i> Biography</h3></div>
                <div class="card-body">
                    @if ($translator->bio)
                        <p class="mb-3">{{ $translator->bio }}</p>
                    @endif
                    @if ($translator->bio_bn)
                        <div class="p-3 bg-light rounded border">
                            <h6 class="font-weight-bold text-dark mb-2">বাংলা পরিচিতি:</h6>
                            <p class="mb-0">{{ $translator->bio_bn }}</p>
                        </div>
                    @endif
                    @if (!$translator->bio && !$translator->bio_bn)
                        <p class="text-muted mb-0">No biography details provided.</p>
                    @endif
                </div>
            </div>

            <div class="card card-outline card-primary">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title font-weight-bold"><i class="fas fa-book mr-1"></i> Translated Books ({{ $translator->products->count() }})</h3>
                </div>
                <div class="card-body p-0">
                    @if ($translator->products->isNotEmpty())
                        <div class="table-responsive">
                            <table class="table table-striped table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Book Name</th>
                                        <th>Price</th>
                                        <th>Status</th>
                                        <th class="text-right">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($translator->products as $product)
                                        <tr>
                                            <td>
                                                <strong>{{ $product->name }}</strong>
                                                <div class="text-muted small">SKU: {{ $product->sku }}</div>
                                            </td>
                                            <td>{{ $product->currency }} {{ number_format((float) $product->price, 0) }}</td>
                                            <td>
                                                <span class="badge badge-{{ $product->status->value === 'active' ? 'success' : 'secondary' }}">
                                                    {{ ucfirst($product->status->value) }}
                                                </span>
                                            </td>
                                            <td class="text-right">
                                                <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-xs btn-default">
                                                    <i class="fas fa-edit"></i> Edit Book
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4 text-muted">
                            <i class="fas fa-book-open fa-2x mb-2 text-secondary" style="opacity: 0.5;"></i>
                            <p class="mb-0">No books have been linked to this translator yet.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@stop
