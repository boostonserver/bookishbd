@extends('adminlte::page')

@section('title', 'Category Management')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="m-0">Categories</h1>
            <small class="text-muted">Manage storefront category hierarchy and visibility.</small>
        </div>

        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">
            <i class="fas fa-plus mr-1"></i> Add Category
        </a>
    </div>
@stop

@section('content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle mr-1"></i>
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if ($errors->has('category'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle mr-1"></i>
            {{ $errors->first('category') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="card card-outline card-primary">
        <div class="card-header">
            <form method="GET" action="{{ route('admin.categories.index') }}">
                <div class="row">
                    <div class="col-md-5 mb-2 mb-md-0">
                        <label class="sr-only" for="search">Search</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-search"></i></span>
                            </div>
                            <input id="search" type="search" name="search" value="{{ $filters['search'] }}"
                                class="form-control" placeholder="Search by name or slug">
                        </div>
                    </div>

                    <div class="col-md-3 mb-2 mb-md-0">
                        <label class="sr-only" for="status">Status</label>
                        <select id="status" name="status" class="form-control">
                            <option value="">All statuses</option>
                            <option value="active" @selected($filters['status'] === 'active')>Active</option>
                            <option value="inactive" @selected($filters['status'] === 'inactive')>Inactive</option>
                        </select>
                    </div>

                    <div class="col-md-2 mb-2 mb-md-0">
                        <label class="sr-only" for="per_page">Per page</label>
                        <select id="per_page" name="per_page" class="form-control">
                            @foreach ([10, 15, 25, 50] as $size)
                                <option value="{{ $size }}" @selected($perPage === $size)>
                                    {{ $size }} per page
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2 d-flex">
                        <button type="submit" class="btn btn-primary flex-grow-1 mr-1">Filter</button>
                        <a href="{{ route('admin.categories.index') }}" class="btn btn-default" title="Reset filters">
                            <i class="fas fa-undo"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0">
                    <thead>
                        <tr>
                            <th style="width: 70px">Image</th>
                            <th>Name</th>
                            <th>Parent</th>
                            <th>Slug</th>
                            <th class="text-center">Children</th>
                            <th class="text-center">Order</th>
                            <th class="text-center">Status</th>
                            <th class="text-right" style="width: 145px">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($categories as $category)
                            <tr>
                                <td>
                                    @if ($category->image_url)
                                        <img src="{{ $category->image_url }}" alt="{{ $category->name }}"
                                            class="img-thumbnail" style="width: 48px; height: 48px; object-fit: cover;">
                                    @else
                                        <div class="bg-light border rounded d-flex align-items-center justify-content-center"
                                            style="width: 48px; height: 48px;">
                                            <i class="fas fa-image text-muted"></i>
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <strong>{{ $category->name }}</strong>
                                    @if ($category->is_featured)
                                        <span class="badge badge-warning ml-1">Featured</span>
                                    @endif
                                </td>
                                <td>{{ $category->parent?->name ?? '-' }}</td>
                                <td><code>{{ $category->slug }}</code></td>
                                <td class="text-center">{{ $category->children_count }}</td>
                                <td class="text-center">{{ $category->sort_order }}</td>
                                <td class="text-center">
                                    <span class="badge badge-{{ $category->is_active ? 'success' : 'secondary' }}">
                                        {{ $category->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td class="text-right text-nowrap">
                                    <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm btn-info"
                                        title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <form action="{{ route('admin.categories.destroy', $category) }}" method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Delete this category? This action can be restored only from the database.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="fas fa-folder-open fa-2x mb-2 d-block"></i>
                                    No categories found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if ($categories->hasPages())
            <div class="card-footer clearfix">
                <div class="float-left text-muted pt-2">
                    Showing {{ $categories->firstItem() }}–{{ $categories->lastItem() }}
                    of {{ $categories->total() }}
                </div>
                <div class="float-right">
                    {{ $categories->links() }}
                </div>
            </div>
        @endif
    </div>
@stop
