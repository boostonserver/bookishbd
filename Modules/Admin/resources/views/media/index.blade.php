@extends('adminlte::page')

@section('title', 'Media Library')

@section('content_header')
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-2">
        <div>
            <h1 class="m-0 font-weight-bold">Media Library</h1>
            <small class="text-muted">Manage, search, and upload reusable media assets across your store.</small>
        </div>
        <div class="mt-2 mt-sm-0">
            <button type="button" id="btn-toggle-uploader" class="btn btn-primary shadow-sm">
                <i class="fas fa-upload mr-1"></i> Add New Media
            </button>
        </div>
    </div>
@stop

@section('content')
    {{-- Drag & Drop Upload Zone (Collapsible) --}}
    <div id="media-uploader-box" class="card card-outline card-primary shadow-sm mb-4 d-none">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title font-weight-bold"><i class="fas fa-cloud-upload-alt mr-1"></i> Upload New Media</h3>
            <button type="button" class="close text-secondary" id="btn-close-uploader" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="card-body">
            <div id="dropzone" class="border border-primary rounded p-4 text-center bg-light" style="border-style: dashed !important; border-width: 2px !important; cursor: pointer;">
                <div class="py-4">
                    <i class="fas fa-images fa-3x text-primary mb-3"></i>
                    <h5 class="font-weight-bold">Drop files anywhere to upload</h5>
                    <p class="text-muted small mb-3">or</p>
                    <label for="media-file-input" class="btn btn-outline-primary px-4 py-2 mb-0 shadow-sm" style="cursor: pointer;">
                        <i class="fas fa-folder-open mr-1"></i> Select Files
                    </label>
                    <input type="file" id="media-file-input" class="d-none" multiple accept="image/jpeg,image/png,image/webp,image/gif,image/svg+xml,image/avif,application/pdf">
                    <p class="text-muted small mt-3 mb-0">Maximum upload file size: 10 MB per file. Supported: JPG, PNG, WebP, GIF, SVG, AVIF, PDF.</p>
                </div>
            </div>

            {{-- Upload Progress List --}}
            <div id="upload-progress-container" class="mt-3 d-none">
                <h6 class="font-weight-bold text-muted mb-2">Uploading Files...</h6>
                <div id="upload-progress-list"></div>
            </div>
        </div>
    </div>

    {{-- Filter Bar --}}
    <div class="card shadow-sm mb-3">
        <div class="card-body py-2">
            <form method="GET" action="{{ route('admin.media.index') }}" id="media-filter-form" class="row align-items-center">
                <div class="col-md-3 col-sm-6 mb-2 mb-md-0">
                    <select name="mime_type" class="form-control form-control-sm" onchange="this.form.submit()">
                        <option value="all" @selected(($filters['mime_type'] ?? '') === 'all')>All media items</option>
                        <option value="image" @selected(($filters['mime_type'] ?? 'image') === 'image')>Images only</option>
                    </select>
                </div>

                <div class="col-md-3 col-sm-6 mb-2 mb-md-0">
                    <select name="date" class="form-control form-control-sm" onchange="this.form.submit()">
                        <option value="all" @selected(empty($filters['date']) || $filters['date'] === 'all')>All dates</option>
                        @foreach ($distinctDates as $dateOption)
                            <option value="{{ $dateOption['year_month'] }}" @selected(($filters['date'] ?? '') === $dateOption['year_month'])>
                                {{ $dateOption['label'] }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4 col-sm-8 mb-2 mb-md-0 ml-auto">
                    <div class="input-group input-group-sm">
                        <input type="text" name="search" class="form-control" placeholder="Search media by title or filename..." value="{{ $filters['search'] ?? '' }}">
                        <div class="input-group-append">
                            <button type="submit" class="btn btn-default">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>
                </div>

                @if(!empty($filters['search']) || !empty($filters['date']) && $filters['date'] !== 'all' || ($filters['mime_type'] ?? '') === 'all')
                    <div class="col-md-auto col-sm-4 text-md-right">
                        <a href="{{ route('admin.media.index') }}" class="btn btn-sm btn-link text-danger p-0">
                            <i class="fas fa-times-circle mr-1"></i> Reset
                        </a>
                    </div>
                @endif
            </form>
        </div>
    </div>

    {{-- Media Grid --}}
    <div class="card shadow-sm">
        <div class="card-body p-3">
            @if ($mediaItems->isEmpty())
                <div class="text-center py-5">
                    <div class="mb-3">
                        <i class="fas fa-photo-video fa-4x text-muted" style="opacity: 0.4;"></i>
                    </div>
                    <h5 class="text-muted font-weight-bold">No media items found.</h5>
                    <p class="text-muted small">Upload your first book covers, banners, or photos to build your library.</p>
                    <button type="button" class="btn btn-outline-primary btn-sm mt-2" onclick="document.getElementById('btn-toggle-uploader').click()">
                        <i class="fas fa-upload mr-1"></i> Upload Files
                    </button>
                </div>
            @else
                <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-6 row-cols-xl-8 g-2" id="media-grid">
                    @foreach ($mediaItems as $media)
                        <div class="col mb-3">
                            <div class="card h-100 border shadow-none media-card" 
                                 data-id="{{ $media->id }}" 
                                 data-url="{{ $media->url }}"
                                 data-title="{{ $media->title }}"
                                 data-filename="{{ $media->file_name }}"
                                 data-size="{{ $media->formatted_size }}"
                                 data-dimensions="{{ $media->dimensions_text }}"
                                 data-mimetype="{{ $media->mime_type }}"
                                 data-alt="{{ $media->alt_text }}"
                                 data-caption="{{ $media->caption }}"
                                 data-description="{{ $media->description }}"
                                 data-date="{{ $media->created_at?->format('F d, Y') }}"
                                 style="cursor: pointer; transition: all 0.2s ease-in-out;">
                                <div class="position-relative" style="padding-top: 100%; background: #f8f9fa; overflow: hidden; border-radius: 4px;">
                                    @if(str_starts_with($media->mime_type ?? '', 'image/'))
                                        <img src="{{ $media->url }}" alt="{{ $media->alt_text ?: $media->title }}" class="position-absolute w-100 h-100" style="top: 0; left: 0; object-fit: cover;">
                                    @else
                                        <div class="position-absolute w-100 h-100 d-flex flex-column justify-content-center align-items-center text-secondary" style="top: 0; left: 0;">
                                            <i class="fas fa-file-pdf fa-2x text-danger mb-1"></i>
                                            <span class="small font-weight-bold text-truncate px-2">{{ $media->file_name }}</span>
                                        </div>
                                    @endif
                                </div>
                                <div class="p-1 text-truncate small text-dark font-weight-500" title="{{ $media->title ?: $media->file_name }}">
                                    {{ $media->title ?: $media->file_name }}
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Pagination --}}
                <div class="d-flex justify-content-between align-items-center mt-3 pt-2 border-top">
                    <span class="small text-muted">Showing {{ $mediaItems->firstItem() ?? 0 }} to {{ $mediaItems->lastItem() ?? 0 }} of {{ $mediaItems->total() }} media items</span>
                    <div>
                        {{ $mediaItems->links('pagination::bootstrap-4') }}
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- Attachment Details Modal (WordPress-Style) --}}
    <div class="modal fade" id="media-details-modal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-light py-2">
                    <h5 class="modal-title font-weight-bold" id="modal-title-heading">Attachment details</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body p-0">
                    <div class="row no-gutters">
                        {{-- Left Column: Image Preview --}}
                        <div class="col-lg-7 d-flex justify-content-center align-items-center p-4 bg-dark" style="min-height: 400px; max-height: 70vh;">
                            <img id="modal-preview-img" src="" alt="" class="img-fluid rounded" style="max-height: 65vh; object-fit: contain; box-shadow: 0 4px 15px rgba(0,0,0,0.5);">
                        </div>

                        {{-- Right Column: Metadata & Edit Form --}}
                        <div class="col-lg-5 p-4 bg-white" style="max-height: 70vh; overflow-y: auto;">
                            <div class="border-bottom pb-3 mb-3 small text-muted">
                                <div><strong>File name:</strong> <span id="modal-file-name" class="text-dark"></span></div>
                                <div><strong>File type:</strong> <span id="modal-file-type" class="text-dark"></span></div>
                                <div><strong>Uploaded on:</strong> <span id="modal-file-date" class="text-dark"></span></div>
                                <div><strong>File size:</strong> <span id="modal-file-size" class="text-dark"></span></div>
                                <div id="modal-file-dimensions-wrap"><strong>Dimensions:</strong> <span id="modal-file-dimensions" class="text-dark"></span></div>
                            </div>

                            <form id="media-update-form">
                                <input type="hidden" id="modal-media-id">

                                <div class="form-group mb-2">
                                    <label for="modal-alt-text" class="small font-weight-bold mb-1">Alternative Text</label>
                                    <input type="text" id="modal-alt-text" class="form-control form-control-sm" placeholder="Describe the image for SEO and screen readers">
                                </div>

                                <div class="form-group mb-2">
                                    <label for="modal-title" class="small font-weight-bold mb-1">Title</label>
                                    <input type="text" id="modal-title" class="form-control form-control-sm">
                                </div>

                                <div class="form-group mb-2">
                                    <label for="modal-caption" class="small font-weight-bold mb-1">Caption</label>
                                    <textarea id="modal-caption" class="form-control form-control-sm" rows="2" placeholder="Optional caption"></textarea>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="modal-description" class="small font-weight-bold mb-1">Description</label>
                                    <textarea id="modal-description" class="form-control form-control-sm" rows="2" placeholder="Optional description"></textarea>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="modal-file-url" class="small font-weight-bold mb-1">File URL</label>
                                    <div class="input-group input-group-sm">
                                        <input type="text" id="modal-file-url" class="form-control bg-light" readonly>
                                        <div class="input-group-append">
                                            <button type="button" id="btn-copy-url" class="btn btn-outline-secondary">
                                                <i class="fas fa-copy mr-1"></i> Copy URL
                                            </button>
                                        </div>
                                    </div>
                                    <span id="copy-feedback" class="text-success small d-none font-weight-bold mt-1">Copied to clipboard!</span>
                                </div>

                                <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                                    <button type="button" id="btn-delete-media" class="btn btn-link text-danger p-0 small font-weight-bold">
                                        <i class="fas fa-trash-alt mr-1"></i> Delete permanently
                                    </button>
                                    <button type="submit" id="btn-save-media" class="btn btn-primary btn-sm shadow-sm">
                                        <i class="fas fa-save mr-1"></i> Save Changes
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
<style>
    .media-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(0,0,0,0.12) !important;
        border-color: #007bff !important;
    }
    .media-card.selected {
        border-color: #007bff !important;
        box-shadow: 0 0 0 2px #007bff !important;
    }
    #dropzone.dragover {
        background: #e8f4fd !important;
        border-color: #0056b3 !important;
    }
</style>
@stop

@section('js')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const btnToggleUploader = document.getElementById('btn-toggle-uploader');
    const uploaderBox = document.getElementById('media-uploader-box');
    const btnCloseUploader = document.getElementById('btn-close-uploader');
    const dropzone = document.getElementById('dropzone');
    const fileInput = document.getElementById('media-file-input');
    const progressContainer = document.getElementById('upload-progress-container');
    const progressList = document.getElementById('upload-progress-list');

    // Toggle Uploader
    btnToggleUploader?.addEventListener('click', function () {
        uploaderBox.classList.toggle('d-none');
        if (!uploaderBox.classList.contains('d-none')) {
            uploaderBox.scrollIntoView({ behavior: 'smooth' });
        }
    });

    btnCloseUploader?.addEventListener('click', function () {
        uploaderBox.classList.add('d-none');
    });

    // Drag & Drop
    ['dragenter', 'dragover'].forEach(eventName => {
        dropzone?.addEventListener(eventName, (e) => {
            e.preventDefault();
            e.stopPropagation();
            dropzone.classList.add('dragover');
        });
    });

    ['dragleave', 'drop'].forEach(eventName => {
        dropzone?.addEventListener(eventName, (e) => {
            e.preventDefault();
            e.stopPropagation();
            dropzone.classList.remove('dragover');
        });
    });

    dropzone?.addEventListener('drop', (e) => {
        const dt = e.dataTransfer;
        const files = dt.files;
        if (files.length) {
            handleFileUpload(files);
        }
    });

    fileInput?.addEventListener('change', function () {
        if (this.files.length) {
            handleFileUpload(this.files);
        }
    });

    function handleFileUpload(files) {
        if (!files.length) return;
        progressContainer.classList.remove('d-none');
        progressList.innerHTML = '';

        const formData = new FormData();
        Array.from(files).forEach((file, index) => {
            formData.append('files[]', file);
            const item = document.createElement('div');
            item.className = 'mb-2';
            item.innerHTML = `
                <div class="d-flex justify-content-between small mb-1">
                    <span>${file.name} (${(file.size / 1024).toFixed(1)} KB)</span>
                    <span id="file-status-${index}" class="text-primary">Uploading...</span>
                </div>
                <div class="progress" style="height: 6px;">
                    <div id="file-progress-${index}" class="progress-bar progress-bar-striped progress-bar-animated bg-primary" role="progressbar" style="width: 100%"></div>
                </div>
            `;
            progressList.appendChild(item);
        });

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') 
            || '{{ csrf_token() }}';

        formData.append('_token', csrfToken);

        fetch("{{ route('admin.media.store') }}", {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
            },
            body: formData
        })
        .then(response => {
            const contentType = response.headers.get('content-type') || '';
            if (contentType.includes('application/json')) {
                return response.json().then(data => ({ status: response.status, ok: response.ok, data }));
            }
            return response.text().then(text => ({ status: response.status, ok: response.ok, data: { success: false, message: 'Server error: ' + response.status } }));
        })
        .then(result => {
            if (fileInput) fileInput.value = '';
            if (result.ok && result.data && result.data.success) {
                Array.from(files).forEach((_, index) => {
                    const statusEl = document.getElementById(`file-status-${index}`);
                    if (statusEl) {
                        statusEl.className = 'text-success font-weight-bold';
                        statusEl.textContent = 'Uploaded ✓';
                    }
                });
                setTimeout(() => {
                    window.location.reload();
                }, 600);
            } else {
                const msg = result.data?.message || ('Failed to upload files (Status: ' + result.status + ')');
                alert(msg);
            }
        })
        .catch(err => {
            if (fileInput) fileInput.value = '';
            console.error(err);
            alert('A network error occurred while uploading. Please check your file size or connection.');
        });
    }

    // Attachment Details Modal Handling
    const detailsModal = $('#media-details-modal');
    const modalPreviewImg = document.getElementById('modal-preview-img');
    const modalFileName = document.getElementById('modal-file-name');
    const modalFileType = document.getElementById('modal-file-type');
    const modalFileDate = document.getElementById('modal-file-date');
    const modalFileSize = document.getElementById('modal-file-size');
    const modalFileDimensionsWrap = document.getElementById('modal-file-dimensions-wrap');
    const modalFileDimensions = document.getElementById('modal-file-dimensions');
    const modalMediaId = document.getElementById('modal-media-id');
    const modalAltText = document.getElementById('modal-alt-text');
    const modalTitle = document.getElementById('modal-title');
    const modalCaption = document.getElementById('modal-caption');
    const modalDescription = document.getElementById('modal-description');
    const modalFileUrl = document.getElementById('modal-file-url');
    const btnCopyUrl = document.getElementById('btn-copy-url');
    const copyFeedback = document.getElementById('copy-feedback');
    const formMediaUpdate = document.getElementById('media-update-form');
    const btnDeleteMedia = document.getElementById('btn-delete-media');

    document.querySelectorAll('.media-card').forEach(card => {
        card.addEventListener('click', function () {
            const data = this.dataset;
            modalMediaId.value = data.id;
            modalPreviewImg.src = data.url;
            modalPreviewImg.alt = data.alt || data.title;
            modalFileName.textContent = data.filename;
            modalFileType.textContent = data.mimetype;
            modalFileDate.textContent = data.date;
            modalFileSize.textContent = data.size;

            if (data.dimensions) {
                modalFileDimensionsWrap.classList.remove('d-none');
                modalFileDimensions.textContent = data.dimensions;
            } else {
                modalFileDimensionsWrap.classList.add('d-none');
            }

            modalAltText.value = data.alt || '';
            modalTitle.value = data.title || '';
            modalCaption.value = data.caption || '';
            modalDescription.value = data.description || '';
            modalFileUrl.value = data.url;
            copyFeedback.classList.add('d-none');

            detailsModal.modal('show');
        });
    });

    // Copy URL
    btnCopyUrl?.addEventListener('click', function () {
        if (modalFileUrl.value) {
            navigator.clipboard.writeText(modalFileUrl.value).then(() => {
                copyFeedback.classList.remove('d-none');
                setTimeout(() => copyFeedback.classList.add('d-none'), 3000);
            });
        }
    });

    // Save Updates
    formMediaUpdate?.addEventListener('submit', function (e) {
        e.preventDefault();
        const id = modalMediaId.value;
        if (!id) return;

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') 
            || '{{ csrf_token() }}';

        const btnSave = document.getElementById('btn-save-media');
        const originalHtml = btnSave.innerHTML;
        btnSave.disabled = true;
        btnSave.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Saving...';

        fetch(`/admin/media/${id}`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
            body: JSON.stringify({
                title: modalTitle.value,
                alt_text: modalAltText.value,
                caption: modalCaption.value,
                description: modalDescription.value,
            })
        })
        .then(res => res.json())
        .then(data => {
            btnSave.disabled = false;
            btnSave.innerHTML = originalHtml;
            if (data.success) {
                // Update grid card dataset
                const card = document.querySelector(`.media-card[data-id="${id}"]`);
                if (card) {
                    card.dataset.title = modalTitle.value;
                    card.dataset.alt = modalAltText.value;
                    card.dataset.caption = modalCaption.value;
                    card.dataset.description = modalDescription.value;
                    const textEl = card.querySelector('.text-truncate');
                    if (textEl) textEl.textContent = modalTitle.value || card.dataset.filename;
                }
                detailsModal.modal('hide');
            } else {
                alert(data.message || 'Failed to update details.');
            }
        })
        .catch(err => {
            btnSave.disabled = false;
            btnSave.innerHTML = originalHtml;
            console.error(err);
            alert('A network error occurred.');
        });
    });

    // Delete Media
    btnDeleteMedia?.addEventListener('click', function () {
        const id = modalMediaId.value;
        if (!id) return;

        if (!confirm('Are you sure you want to delete this media item permanently? This action cannot be undone.')) {
            return;
        }

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') 
            || '{{ csrf_token() }}';

        fetch(`/admin/media/${id}`, {
            method: 'DELETE',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                detailsModal.modal('hide');
                const card = document.querySelector(`.media-card[data-id="${id}"]`);
                if (card) {
                    card.closest('.col').remove();
                }
            } else {
                alert(data.message || 'Failed to delete.');
            }
        })
        .catch(err => {
            console.error(err);
            alert('A network error occurred while deleting.');
        });
    });
});
</script>
@stop
