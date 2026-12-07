{{-- WordPress-Style Global Media Picker Modal --}}
<div class="modal fade" id="wp-media-picker-modal" tabindex="-1" role="dialog" aria-hidden="true" style="z-index: 1060;">
    <div class="modal-dialog modal-xl modal-dialog-centered" role="document" style="max-width: 92vw; height: 90vh;">
        <div class="modal-content border-0 shadow-lg h-100 d-flex flex-column">
            
            {{-- Modal Header with Tabs --}}
            <div class="modal-header bg-light py-2 px-3 border-bottom d-flex align-items-center">
                <h5 class="modal-title font-weight-bold mr-4" id="media-picker-title">Select or Upload Media</h5>
                
                <ul class="nav nav-pills" id="media-picker-tabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link py-1 px-3" id="tab-picker-upload-link" data-toggle="pill" href="#tab-picker-upload" role="tab">
                            <i class="fas fa-upload mr-1"></i> Upload files
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active py-1 px-3" id="tab-picker-library-link" data-toggle="pill" href="#tab-picker-library" role="tab">
                            <i class="fas fa-images mr-1"></i> Media Library
                        </a>
                    </li>
                </ul>

                <button type="button" class="close ml-auto" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            {{-- Modal Body with Tab Contents --}}
            <div class="modal-body p-0 flex-grow-1 overflow-hidden" style="position: relative;">
                <div class="tab-content h-100" id="media-picker-tabContent">
                    
                    {{-- TAB 1: UPLOAD FILES --}}
                    <div class="tab-pane fade h-100 p-4" id="tab-picker-upload" role="tabpanel">
                        <div class="d-flex flex-column justify-content-center align-items-center h-100 border border-primary rounded bg-light text-center p-4" id="picker-dropzone" style="border-style: dashed !important; border-width: 2px !important; cursor: pointer;">
                            <i class="fas fa-cloud-upload-alt fa-4x text-primary mb-3"></i>
                            <h4 class="font-weight-bold">Drop files to upload</h4>
                            <p class="text-muted mb-3">or</p>
                            <label for="picker-file-input" class="btn btn-outline-primary px-4 py-2 shadow-sm mb-0" style="cursor: pointer;">
                                <i class="fas fa-folder-open mr-1"></i> Select Files
                            </label>
                            <input type="file" id="picker-file-input" class="d-none" multiple accept="image/jpeg,image/png,image/webp,image/gif,image/svg+xml,image/avif">
                            <p class="text-muted small mt-3 mb-0">Maximum upload file size: 10 MB per image.</p>

                            <div id="picker-upload-status" class="mt-3 d-none">
                                <span class="spinner-border spinner-border-sm text-primary mr-1" role="status"></span>
                                <span class="text-primary font-weight-bold" id="picker-upload-text">Uploading files...</span>
                            </div>
                        </div>
                    </div>

                    {{-- TAB 2: MEDIA LIBRARY GRID & ATTACHMENT SIDEBAR --}}
                    <div class="tab-pane fade show active h-100" id="tab-picker-library" role="tabpanel">
                        <div class="d-flex h-100">
                            
                            {{-- Left side: Search bar & Grid --}}
                            <div class="d-flex flex-column flex-grow-1 h-100 border-right" style="overflow: hidden;">
                                
                                {{-- Filter & Search Toolbar --}}
                                <div class="p-2 border-bottom bg-white d-flex flex-wrap align-items-center justify-content-between">
                                    <div class="d-flex align-items-center mb-1 mb-md-0">
                                        <select id="picker-filter-date" class="form-control form-control-sm mr-2" style="width: auto;">
                                            <option value="all">All dates</option>
                                        </select>
                                    </div>
                                    <div class="mb-1 mb-md-0" style="width: 260px;">
                                        <div class="input-group input-group-sm">
                                            <input type="text" id="picker-search" class="form-control" placeholder="Search media...">
                                            <div class="input-group-append">
                                                <button class="btn btn-default" type="button" id="btn-picker-search">
                                                    <i class="fas fa-search"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Grid Area --}}
                                <div class="p-3 flex-grow-1 overflow-auto bg-light" id="picker-grid-container">
                                    <div class="row row-cols-3 row-cols-sm-4 row-cols-md-5 row-cols-lg-6 g-2" id="picker-media-grid">
                                        {{-- Injected dynamically via JS --}}
                                    </div>
                                    
                                    <div id="picker-loading" class="text-center py-4 d-none">
                                        <div class="spinner-border text-primary" role="status">
                                            <span class="sr-only">Loading...</span>
                                        </div>
                                    </div>

                                    <div id="picker-empty" class="text-center py-5 d-none">
                                        <i class="fas fa-images fa-3x text-muted mb-2"></i>
                                        <p class="text-muted font-weight-bold mb-0">No media files found.</p>
                                    </div>
                                </div>
                            </div>

                            {{-- Right side: Attachment Preview & Info Sidebar --}}
                            <div class="p-3 bg-white d-none d-md-block" id="picker-sidebar" style="width: 320px; min-width: 320px; overflow-y: auto;">
                                <h6 class="font-weight-bold text-uppercase text-muted border-bottom pb-2 mb-3" style="font-size: 0.8rem; letter-spacing: 0.5px;">Attachment Details</h6>
                                
                                <div id="picker-sidebar-content" class="d-none">
                                    <div class="text-center mb-3 p-2 bg-light rounded border">
                                        <img id="picker-sidebar-preview" src="" alt="" class="img-fluid rounded" style="max-height: 140px; object-fit: contain;">
                                    </div>

                                    <div class="small text-muted mb-3 border-bottom pb-2">
                                        <div class="text-truncate font-weight-bold text-dark" id="picker-sidebar-filename"></div>
                                        <div id="picker-sidebar-date"></div>
                                        <div id="picker-sidebar-size"></div>
                                        <div id="picker-sidebar-dimensions"></div>
                                    </div>

                                    <div class="form-group mb-2">
                                        <label for="picker-sidebar-alt" class="small font-weight-bold mb-1">Alt Text</label>
                                        <input type="text" id="picker-sidebar-alt" class="form-control form-control-sm" placeholder="Image alt text">
                                    </div>

                                    <div class="form-group mb-0">
                                        <label for="picker-sidebar-title" class="small font-weight-bold mb-1">Title</label>
                                        <input type="text" id="picker-sidebar-title" class="form-control form-control-sm">
                                    </div>
                                </div>

                                <div id="picker-sidebar-placeholder" class="text-center py-5 text-muted small">
                                    <i class="fas fa-mouse-pointer fa-2x mb-2 text-secondary" style="opacity: 0.4;"></i>
                                    <p class="mb-0">Click any image to view details and select.</p>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>

            {{-- Modal Footer --}}
            <div class="modal-footer bg-light py-2 px-3 border-top d-flex justify-content-between align-items-center">
                <div class="small text-muted" id="picker-selection-status">
                    <span id="picker-selected-count">0</span> item(s) selected
                </div>
                <div>
                    <button type="button" class="btn btn-default btn-sm mr-2" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary btn-sm px-4 shadow-sm" id="btn-picker-confirm" disabled>
                        <i class="fas fa-check mr-1"></i> <span id="btn-picker-confirm-text">Select</span>
                    </button>
                </div>
            </div>

        </div>
    </div>
</div>

<style>
    .picker-item {
        position: relative;
        padding-top: 100%;
        background: #f1f3f5;
        border: 2px solid transparent;
        border-radius: 4px;
        overflow: hidden;
        cursor: pointer;
        transition: all 0.15s ease-in-out;
    }
    .picker-item:hover {
        border-color: #007bff;
        transform: scale(1.02);
    }
    .picker-item.selected {
        border-color: #007bff;
        box-shadow: 0 0 0 3px rgba(0,123,255,0.4);
    }
    .picker-item-check {
        position: absolute;
        top: 6px;
        right: 6px;
        width: 22px;
        height: 22px;
        background: #007bff;
        color: #fff;
        border-radius: 50%;
        display: none;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.3);
        z-index: 2;
    }
    .picker-item.selected .picker-item-check {
        display: flex;
    }
    #picker-dropzone.dragover {
        background: #e8f4fd !important;
        border-color: #0056b3 !important;
    }
</style>

<script>
window.wpMediaPicker = (function () {
    let config = {
        mode: 'single', // 'single' or 'multiple'
        title: 'Select Media',
        buttonText: 'Select',
        onSelect: null,
    };

    let allMedia = [];
    let selectedItems = [];
    let modalEl = null;

    function init() {
        modalEl = $('#wp-media-picker-modal');
        setupEvents();
    }

    function open(options) {
        config = Object.assign({
            mode: 'single',
            title: 'Select or Upload Media',
            buttonText: 'Select',
            onSelect: null,
        }, options || {});

        selectedItems = [];
        updateSelectionUI();

        document.getElementById('media-picker-title').textContent = config.title;
        document.getElementById('btn-picker-confirm-text').textContent = config.buttonText;

        // Switch to Media Library tab by default
        $('#tab-picker-library-link').tab('show');

        // Load media list
        loadMediaList();

        if (modalEl) {
            modalEl.modal('show');
        }
    }

    function loadMediaList(search = '', date = '') {
        const grid = document.getElementById('picker-media-grid');
        const loading = document.getElementById('picker-loading');
        const empty = document.getElementById('picker-empty');

        grid.innerHTML = '';
        loading.classList.remove('d-none');
        empty.classList.add('d-none');

        let url = `/admin/media?per_page=60`;
        if (search) url += `&search=${encodeURIComponent(search)}`;
        if (date && date !== 'all') url += `&date=${encodeURIComponent(date)}`;

        fetch(url, {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(res => res.json())
        .then(data => {
            loading.classList.add('d-none');
            allMedia = data.data || [];

            if (!allMedia.length) {
                empty.classList.remove('d-none');
                return;
            }

            renderGrid(allMedia);
        })
        .catch(err => {
            loading.classList.add('d-none');
            console.error(err);
        });
    }

    function renderGrid(items) {
        const grid = document.getElementById('picker-media-grid');
        grid.innerHTML = '';

        items.forEach(item => {
            const isSelected = selectedItems.some(i => i.id === item.id);
            const col = document.createElement('div');
            col.className = 'col mb-2';
            col.innerHTML = `
                <div class="picker-item ${isSelected ? 'selected' : ''}" data-id="${item.id}">
                    <div class="picker-item-check"><i class="fas fa-check"></i></div>
                    <img src="${item.url}" alt="${item.alt_text || item.title}" class="position-absolute w-100 h-100" style="top:0; left:0; object-fit: cover;">
                </div>
            `;

            col.querySelector('.picker-item').addEventListener('click', function () {
                toggleItemSelection(item, this);
            });

            grid.appendChild(col);
        });
    }

    function toggleItemSelection(item, el) {
        if (config.mode === 'single') {
            selectedItems = [item];
            document.querySelectorAll('.picker-item').forEach(i => i.classList.remove('selected'));
            el.classList.add('selected');
        } else {
            const index = selectedItems.findIndex(i => i.id === item.id);
            if (index > -1) {
                selectedItems.splice(index, 1);
                el.classList.remove('selected');
            } else {
                selectedItems.push(item);
                el.classList.add('selected');
            }
        }

        updateSelectionUI();
        updateSidebar(item);
    }

    function updateSelectionUI() {
        const count = selectedItems.length;
        document.getElementById('picker-selected-count').textContent = count;
        document.getElementById('btn-picker-confirm').disabled = count === 0;
    }

    function updateSidebar(item) {
        const sidebarContent = document.getElementById('picker-sidebar-content');
        const sidebarPlaceholder = document.getElementById('picker-sidebar-placeholder');

        if (!item) {
            sidebarContent.classList.add('d-none');
            sidebarPlaceholder.classList.remove('d-none');
            return;
        }

        sidebarPlaceholder.classList.add('d-none');
        sidebarContent.classList.remove('d-none');

        document.getElementById('picker-sidebar-preview').src = item.url;
        document.getElementById('picker-sidebar-filename').textContent = item.file_name;
        document.getElementById('picker-sidebar-date').textContent = item.created_at ? new Date(item.created_at).toLocaleDateString() : '';
        document.getElementById('picker-sidebar-size').textContent = item.formatted_size || '';
        document.getElementById('picker-sidebar-dimensions').textContent = item.dimensions_text || '';
        document.getElementById('picker-sidebar-alt').value = item.alt_text || '';
        document.getElementById('picker-sidebar-title').value = item.title || '';
    }

    function setupEvents() {
        // Search & Filter
        const searchInput = document.getElementById('picker-search');
        const searchBtn = document.getElementById('btn-picker-search');
        const dateSelect = document.getElementById('picker-filter-date');

        searchBtn?.addEventListener('click', () => {
            loadMediaList(searchInput.value.trim(), dateSelect.value);
        });

        searchInput?.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') {
                e.preventDefault();
                loadMediaList(searchInput.value.trim(), dateSelect.value);
            }
        });

        dateSelect?.addEventListener('change', () => {
            loadMediaList(searchInput.value.trim(), dateSelect.value);
        });

        // Confirm button
        document.getElementById('btn-picker-confirm')?.addEventListener('click', function () {
            if (typeof config.onSelect === 'function' && selectedItems.length) {
                config.onSelect(config.mode === 'single' ? selectedItems[0] : selectedItems);
            }
            modalEl.modal('hide');
        });

        // Dropzone & File Upload inside Picker
        const dropzone = document.getElementById('picker-dropzone');
        const fileInput = document.getElementById('picker-file-input');
        const uploadStatus = document.getElementById('picker-upload-status');
        const uploadText = document.getElementById('picker-upload-text');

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
            if (dt.files.length) handleUpload(dt.files);
        });

        fileInput?.addEventListener('change', function () {
            if (this.files.length) handleUpload(this.files);
        });

        function handleUpload(files) {
            if (!files || !files.length) return;

            uploadStatus.classList.remove('d-none');
            uploadText.textContent = `Uploading ${files.length} file(s)...`;

            const formData = new FormData();
            for (let i = 0; i < files.length; i++) {
                formData.append('files[]', files[i]);
            }
            if (files.length === 1) {
                formData.append('file', files[0]);
            }

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') 
                || document.querySelector('input[name="_token"]')?.value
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
            .then(res => {
                const contentType = res.headers.get('content-type') || '';
                if (contentType.includes('application/json')) {
                    return res.json().then(data => ({ ok: res.ok, status: res.status, data: data }));
                }
                return res.text().then(text => ({
                    ok: res.ok,
                    status: res.status,
                    data: { success: res.ok, message: res.ok ? 'Uploaded successfully' : ('Server error: HTTP ' + res.status) }
                }));
            })
            .then(result => {
                uploadStatus.classList.add('d-none');
                if (fileInput) fileInput.value = '';

                if (result.ok && result.data && result.data.success !== false) {
                    const uploadedMedia = result.data.media;
                    if (uploadedMedia) {
                        const items = Array.isArray(uploadedMedia) ? uploadedMedia : [uploadedMedia];
                        if (config.mode === 'single') {
                            selectedItems = [items[0]];
                        } else {
                            items.forEach(it => {
                                if (!selectedItems.some(s => s.id === it.id)) {
                                    selectedItems.push(it);
                                }
                            });
                        }
                        updateSelectionUI();
                    }
                    $('#tab-picker-library-link').tab('show');
                    loadMediaList();
                } else {
                    const msg = result.data?.message || ('Upload failed with HTTP status ' + result.status);
                    alert(msg);
                }
            })
            .catch(err => {
                uploadStatus.classList.add('d-none');
                if (fileInput) fileInput.value = '';
                console.error('Media upload error:', err);
                alert('A network error occurred while uploading. Please check the file size or connection.');
            });
        }
    }

    document.addEventListener('DOMContentLoaded', init);

    return {
        open: open
    };
})();
</script>
