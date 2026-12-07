@php
    $editing = isset($category);
@endphp

@if ($errors->any())
    <div class="alert alert-danger">
        <strong>Please correct the following errors:</strong>
        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row">
    <div class="col-lg-8">
        <div class="card card-outline card-primary">
            <div class="card-header">
                <h3 class="card-title">Category Details</h3>
            </div>

            <div class="card-body">
                <div class="form-group">
                    <label for="name">Name <span class="text-danger">*</span></label>
                    <input id="name" type="text" name="name" value="{{ old('name', $category->name ?? '') }}"
                        class="form-control @error('name') is-invalid @enderror" maxlength="120" required autofocus>
                    @error('name')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="slug">Slug</label>
                    <input id="slug" type="text" name="slug" value="{{ old('slug', $category->slug ?? '') }}"
                        class="form-control @error('slug') is-invalid @enderror" maxlength="160"
                        placeholder="Leave blank to generate automatically">
                    <small class="form-text text-muted">
                        A unique slug is generated from the name when this field is empty.
                    </small>
                    @error('slug')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="6"
                        class="form-control @error('description') is-invalid @enderror" maxlength="5000">{{ old('description', $category->description ?? '') }}</textarea>
                    @error('description')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>

        <div class="card card-outline card-secondary">
            <div class="card-header">
                <h3 class="card-title">SEO</h3>
            </div>

            <div class="card-body">
                <div class="form-group">
                    <label for="meta_title">Meta Title</label>
                    <input id="meta_title" type="text" name="meta_title"
                        value="{{ old('meta_title', $category->meta_title ?? '') }}"
                        class="form-control @error('meta_title') is-invalid @enderror" maxlength="160">
                    @error('meta_title')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group mb-0">
                    <label for="meta_description">Meta Description</label>
                    <textarea id="meta_description" name="meta_description" rows="3"
                        class="form-control @error('meta_description') is-invalid @enderror" maxlength="255">{{ old('meta_description', $category->meta_description ?? '') }}</textarea>
                    @error('meta_description')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card card-outline card-info">
            <div class="card-header">
                <h3 class="card-title">Organization</h3>
            </div>

            <div class="card-body">
                <div class="form-group">
                    <label for="parent_id">Parent Category</label>
                    <select id="parent_id" name="parent_id"
                        class="form-control @error('parent_id') is-invalid @enderror">
                        <option value="">Root category</option>
                        @foreach ($parentOptions as $option)
                            <option value="{{ $option['id'] }}" @selected((string) old('parent_id', $category->parent_id ?? '') === (string) $option['id'])>
                                {{ $option['label'] }}
                            </option>
                        @endforeach
                    </select>
                    @error('parent_id')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="sort_order">Sort Order</label>
                    <input id="sort_order" type="number" name="sort_order"
                        value="{{ old('sort_order', $category->sort_order ?? 0) }}"
                        class="form-control @error('sort_order') is-invalid @enderror" min="0">
                    @error('sort_order')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="image">Image</label>

                    @if ($editing && $category->image_url)
                        <div class="mb-2">
                            <img src="{{ $category->image_url }}" alt="{{ $category->name }}" class="img-thumbnail"
                                style="max-height: 160px; object-fit: cover;">
                        </div>
                    @endif

                    <div class="custom-file">
                        <input id="image" type="file" name="image"
                            class="custom-file-input @error('image') is-invalid @enderror"
                            accept="image/jpeg,image/png,image/webp">
                        <label class="custom-file-label" for="image">Choose image</label>
                    </div>
                    <small class="form-text text-muted">JPG, PNG, or WebP. Maximum 4 MB.</small>
                    @error('image')
                        <span class="text-danger small">{{ $message }}</span>
                    @enderror
                </div>

                <hr>

                <div class="custom-control custom-switch mb-3">
                    <input id="is_active" type="checkbox" name="is_active" value="1"
                        class="custom-control-input" @checked((bool) old('is_active', $category->is_active ?? true))>
                    <label class="custom-control-label" for="is_active">Active</label>
                </div>

                <div class="custom-control custom-switch">
                    <input id="is_featured" type="checkbox" name="is_featured" value="1"
                        class="custom-control-input" @checked((bool) old('is_featured', $category->is_featured ?? false))>
                    <label class="custom-control-label" for="is_featured">Featured</label>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body d-flex justify-content-between">
                <a href="{{ route('admin.categories.index') }}" class="btn btn-default">Cancel</a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save mr-1"></i>
                    {{ $editing ? 'Update Category' : 'Create Category' }}
                </button>
            </div>
        </div>
    </div>
</div>
