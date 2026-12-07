@extends('admin::layouts.app')

@section('title', 'Customer Reviews')

@section('page_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <span class="text-muted text-uppercase font-weight-bold" style="font-size: 11px; letter-spacing: 0.5px;">Customer Feedback</span>
            <h1 class="h3 font-weight-bold text-dark mb-1">
                <i class="fas fa-star text-warning mr-2"></i>Reviews & Ratings
            </h1>
            <p class="text-muted small mb-0">
                Manage, moderate, approve, edit, and monitor customer reviews and ratings.
            </p>
        </div>
    </div>
@stop

@section('page_content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle mr-2"></i>
            <ul class="mb-0 pl-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    {{-- Stats Cards --}}
    <div class="row mb-4">
        <div class="col-xl-3 col-sm-6 mb-3 mb-xl-0">
            <div class="card shadow-sm border-0 h-100" style="border-radius: 10px; border-left: 4px solid #2271b1 !important;">
                <div class="card-body d-flex align-items-center justify-content-between py-3">
                    <div>
                        <div class="text-muted small font-weight-bold text-uppercase">Total Reviews</div>
                        <div class="h3 font-weight-bold text-dark mb-0 mt-1">{{ number_format($counts['all']) }}</div>
                    </div>
                    <div class="p-3 rounded-circle" style="background: #eef5fc; color: #2271b1;">
                        <i class="fas fa-comments fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6 mb-3 mb-xl-0">
            <div class="card shadow-sm border-0 h-100" style="border-radius: 10px; border-left: 4px solid #f59e0b !important;">
                <div class="card-body d-flex align-items-center justify-content-between py-3">
                    <div>
                        <div class="text-muted small font-weight-bold text-uppercase">Pending</div>
                        <div class="h3 font-weight-bold text-warning mb-0 mt-1">{{ number_format($counts['pending']) }}</div>
                    </div>
                    <div class="p-3 rounded-circle" style="background: #fffbeb; color: #f59e0b;">
                        <i class="fas fa-clock fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6 mb-3 mb-xl-0">
            <div class="card shadow-sm border-0 h-100" style="border-radius: 10px; border-left: 4px solid #10b981 !important;">
                <div class="card-body d-flex align-items-center justify-content-between py-3">
                    <div>
                        <div class="text-muted small font-weight-bold text-uppercase">Approved</div>
                        <div class="h3 font-weight-bold text-success mb-0 mt-1">{{ number_format($counts['approved']) }}</div>
                    </div>
                    <div class="p-3 rounded-circle" style="background: #ecfdf5; color: #10b981;">
                        <i class="fas fa-check-circle fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6 mb-3 mb-xl-0">
            <div class="card shadow-sm border-0 h-100" style="border-radius: 10px; border-left: 4px solid #d97706 !important;">
                <div class="card-body d-flex align-items-center justify-content-between py-3">
                    <div>
                        <div class="text-muted small font-weight-bold text-uppercase">Avg Rating</div>
                        <div class="h3 font-weight-bold text-dark mb-0 mt-1">
                            {{ $counts['avg_rating'] }} <span style="font-size: 16px; color: #f59e0b;">★</span>
                        </div>
                    </div>
                    <div class="p-3 rounded-circle" style="background: #fffbeb; color: #d97706;">
                        <i class="fas fa-star fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- WordPress-Style Status Tabs --}}
    <ul class="subsubsub wp-status-tabs mb-3 list-inline">
        <li class="list-inline-item">
            <a href="{{ route('admin.reviews.index') }}" @class(['current font-weight-bold text-primary' => empty($status)])>
                All <span class="badge badge-light border">{{ $counts['all'] }}</span>
            </a> |
        </li>
        <li class="list-inline-item">
            <a href="{{ route('admin.reviews.index', ['status' => 'pending']) }}" @class(['current font-weight-bold text-warning' => $status === 'pending'])>
                Pending <span class="badge badge-warning text-dark">{{ $counts['pending'] }}</span>
            </a> |
        </li>
        <li class="list-inline-item">
            <a href="{{ route('admin.reviews.index', ['status' => 'approved']) }}" @class(['current font-weight-bold text-success' => $status === 'approved'])>
                Approved <span class="badge badge-success">{{ $counts['approved'] }}</span>
            </a> |
        </li>
        <li class="list-inline-item">
            <a href="{{ route('admin.reviews.index', ['status' => 'rejected']) }}" @class(['current font-weight-bold text-danger' => $status === 'rejected'])>
                Rejected <span class="badge badge-danger">{{ $counts['rejected'] }}</span>
            </a>
        </li>
    </ul>

    <div class="card shadow-sm border-0" style="border-radius: 10px;">
        {{-- Filter & Search Header --}}
        <div class="card-header bg-white py-3">
            <form action="{{ route('admin.reviews.index') }}" method="GET" class="form-inline justify-content-between flex-wrap">
                @if ($status)
                    <input type="hidden" name="status" value="{{ $status }}">
                @endif

                <div class="d-flex align-items-center flex-wrap mb-2 mb-md-0">
                    <div class="input-group input-group-sm mr-2 mb-1" style="min-width: 260px;">
                        <input type="text" name="search" class="form-control" placeholder="Search customer, product or review..." value="{{ $search }}">
                        <div class="input-group-append">
                            <button class="btn btn-primary" type="submit">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>

                    <select name="rating" class="form-control form-control-sm mr-2 mb-1" onchange="this.form.submit()">
                        <option value="">All Ratings</option>
                        <option value="5" @selected($rating == 5)>★★★★★ (5 Stars)</option>
                        <option value="4" @selected($rating == 4)>★★★★☆ (4 Stars)</option>
                        <option value="3" @selected($rating == 3)>★★★☆☆ (3 Stars)</option>
                        <option value="2" @selected($rating == 2)>★★☆☆☆ (2 Stars)</option>
                        <option value="1" @selected($rating == 1)>★☆☆☆☆ (1 Star)</option>
                    </select>

                    @if ($search || $rating)
                        <a href="{{ route('admin.reviews.index', array_filter(['status' => $status])) }}" class="btn btn-sm btn-outline-secondary mb-1">
                            <i class="fas fa-times mr-1"></i>Reset
                        </a>
                    @endif
                </div>

                <div class="text-muted small">
                    Showing {{ $reviews->firstItem() ?? 0 }}-{{ $reviews->lastItem() ?? 0 }} of {{ $reviews->total() }} reviews
                </div>
            </form>
        </div>

        {{-- Bulk Action Form --}}
        <form id="bulkActionForm" action="{{ route('admin.reviews.bulk-action') }}" method="POST">
            @csrf
            <div class="bg-light px-3 py-2 border-bottom d-flex align-items-center justify-content-between flex-wrap">
                <div class="d-flex align-items-center">
                    <div class="custom-control custom-checkbox mr-3">
                        <input type="checkbox" class="custom-control-input" id="selectAll">
                        <label class="custom-control-label font-weight-bold" for="selectAll">Select All</label>
                    </div>

                    <div class="input-group input-group-sm mr-2" style="max-width: 220px;">
                        <select name="action" id="bulkActionSelect" class="form-control" required>
                            <option value="">-- Bulk Actions --</option>
                            <option value="approve">Approve</option>
                            <option value="reject">Reject</option>
                            <option value="delete">Delete</option>
                        </select>
                        <div class="input-group-append">
                            <button type="submit" class="btn btn-secondary btn-sm" id="applyBulkBtn" disabled>
                                Apply
                            </button>
                        </div>
                    </div>

                    <span id="selectedCountBadge" class="badge badge-info d-none">0 selected</span>
                </div>
            </div>

            {{-- Table --}}
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="thead-light" style="font-size: 13px;">
                        <tr>
                            <th style="width: 40px;" class="text-center">#</th>
                            <th style="min-width: 170px;">Customer</th>
                            <th style="min-width: 200px;">Product</th>
                            <th style="width: 130px;">Rating</th>
                            <th style="min-width: 240px;">Review</th>
                            <th style="width: 120px;" class="text-center">Status</th>
                            <th style="width: 130px;">Date</th>
                            <th style="width: 180px;" class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody style="font-size: 13.5px;">
                        @forelse ($reviews as $review)
                            <tr id="row-{{ $review->public_id }}">
                                <td class="text-center align-middle">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" name="ids[]" value="{{ $review->id }}" class="custom-control-input row-checkbox" id="check-{{ $review->id }}">
                                        <label class="custom-control-label" for="check-{{ $review->id }}"></label>
                                    </div>
                                </td>
                                <td class="align-middle">
                                    <div class="d-flex align-items-center">
                                        @if ($review->customer?->photo_url)
                                             <img src="{{ $review->customer->photo_url }}" alt="" class="rounded-circle mr-2" style="width: 36px; height: 36px; object-fit: cover;">
                                        @else
                                            <div class="rounded-circle mr-2 bg-secondary text-white d-flex align-items-center justify-content-center font-weight-bold" style="width: 36px; height: 36px; font-size: 13px;">
                                                {{ mb_substr($review->customer?->name ?: 'C', 0, 1) }}
                                            </div>
                                        @endif
                                        <div>
                                            <div class="font-weight-bold text-dark">{{ $review->customer?->name ?: 'Unknown' }}</div>
                                            <small class="text-muted d-block">{{ $review->customer?->phone ?: $review->customer?->email ?: 'N/A' }}</small>
                                            @if ($review->is_verified_purchase)
                                                <span class="badge badge-success px-1 py-0" style="font-size: 10px;">
                                                    <i class="fas fa-check-circle mr-1"></i>Verified Buyer
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="align-middle">
                                    @if ($review->product)
                                        <div class="d-flex align-items-center">
                                            @php
                                                $prodImg = $review->product->primaryImage?->image_url ?? asset('images/placeholder-product.png');
                                            @endphp
                                            <img src="{{ $prodImg }}" alt="" class="rounded mr-2 border" style="width: 32px; height: 44px; object-fit: cover;">
                                            <div>
                                                <a href="{{ route('products.show', $review->product->slug) }}" target="_blank" class="font-weight-bold text-dark hover:underline" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; line-height: 1.3;">
                                                    {{ $review->product->name }}
                                                </a>
                                                <small class="text-muted">৳{{ number_format((float) $review->product->price, 0) }}</small>
                                            </div>
                                        </div>
                                    @else
                                        <span class="text-muted font-italic">Deleted Product</span>
                                    @endif
                                </td>
                                <td class="align-middle">
                                    <div class="text-warning font-weight-bold" style="letter-spacing: 1px; font-size: 14px;">
                                        @for ($i = 1; $i <= 5; $i++)
                                            {{ $i <= $review->rating ? '★' : '☆' }}
                                        @endfor
                                    </div>
                                    <small class="text-muted font-weight-bold">{{ $review->rating }}.0 / 5.0</small>
                                </td>
                                <td class="align-middle">
                                    @if ($review->title)
                                        <div class="font-weight-bold text-dark mb-1">{{ $review->title }}</div>
                                    @endif
                                    <div class="text-secondary" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; line-height: 1.4;">
                                        {{ $review->body }}
                                    </div>
                                    <a href="javascript:void(0)" onclick="viewReviewDetail('{{ $review->public_id }}')" class="small text-primary font-weight-bold mt-1 d-inline-block">
                                        Read full review & details →
                                    </a>
                                </td>
                                <td class="align-middle text-center">
                                    @if ($review->status === 'approved')
                                        <span class="badge badge-success px-2 py-1"><i class="fas fa-check-circle mr-1"></i>Approved</span>
                                    @elseif ($review->status === 'pending')
                                        <span class="badge badge-warning text-dark px-2 py-1"><i class="fas fa-clock mr-1"></i>Pending</span>
                                    @else
                                        <span class="badge badge-danger px-2 py-1"><i class="fas fa-times-circle mr-1"></i>Rejected</span>
                                    @endif
                                </td>
                                <td class="align-middle text-muted small">
                                    {{ $review->created_at?->format('d M Y') }}<br>
                                    <span style="font-size: 11px;">{{ $review->created_at?->format('h:i A') }}</span>
                                </td>
                                <td class="align-middle text-right text-nowrap">
                                    {{-- Approve Button --}}
                                    @if ($review->status !== 'approved')
                                        <form action="{{ route('admin.reviews.approve', $review->public_id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-success py-1 px-2" title="Approve">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        </form>
                                    @endif

                                    {{-- Reject Button --}}
                                    @if ($review->status !== 'rejected')
                                        <form action="{{ route('admin.reviews.reject', $review->public_id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-warning text-dark py-1 px-2" title="Reject">
                                                <i class="fas fa-ban"></i>
                                            </button>
                                        </form>
                                    @endif

                                    {{-- View Modal Button --}}
                                    <button type="button" class="btn btn-sm btn-info py-1 px-2" title="View Details" onclick="viewReviewDetail('{{ $review->public_id }}')">
                                        <i class="fas fa-eye"></i>
                                    </button>

                                    {{-- Edit Modal Button --}}
                                    <button type="button" class="btn btn-sm btn-primary py-1 px-2" title="Edit" onclick="openEditModal({{ json_encode($review) }})">
                                        <i class="fas fa-edit"></i>
                                    </button>

                                    {{-- Delete Button --}}
                                    <form action="{{ route('admin.reviews.destroy', $review->public_id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this review?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger py-1 px-2" title="Delete">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="fas fa-star fa-3x mb-3 text-secondary opacity-50"></i>
                                        <h5>No reviews found!</h5>
                                        <p class="small mb-0">Customer reviews will appear here.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </form>

        {{-- Pagination --}}
        @if ($reviews->hasPages())
            <div class="card-footer bg-white py-3 d-flex justify-content-between align-items-center flex-wrap">
                <div class="small text-muted mb-2 mb-md-0">
                    Showing {{ $reviews->firstItem() }} to {{ $reviews->lastItem() }} of {{ $reviews->total() }} entries
                </div>
                <div>
                    {{ $reviews->links('pagination::bootstrap-4') }}
                </div>
            </div>
        @endif
    </div>

    {{-- Detail View Modal --}}
    <div class="modal fade" id="reviewDetailModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content shadow border-0" style="border-radius: 12px;">
                <div class="modal-header bg-light py-3">
                    <h5 class="modal-title font-weight-bold text-dark">
                        <i class="fas fa-file-alt text-primary mr-2"></i>Review Details
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body p-4" id="modalDetailContent">
                    <div class="text-center py-4">
                        <div class="spinner-border text-primary" role="status">
                            <span class="sr-only">Loading...</span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light py-2" id="modalDetailFooter">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    {{-- Edit Review Modal --}}
    <div class="modal fade" id="reviewEditModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-md" role="document">
            <div class="modal-content shadow border-0" style="border-radius: 12px;">
                <form id="reviewEditForm" action="" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-header bg-light py-3">
                        <h5 class="modal-title font-weight-bold text-dark">
                            <i class="fas fa-edit text-primary mr-2"></i>Edit Review
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="form-group">
                            <label for="editRating" class="font-weight-bold">Rating <span class="text-danger">*</span></label>
                            <select name="rating" id="editRating" class="form-control" required>
                                <option value="5">★★★★★ (5 Stars)</option>
                                <option value="4">★★★★☆ (4 Stars)</option>
                                <option value="3">★★★☆☆ (3 Stars)</option>
                                <option value="2">★★☆☆☆ (2 Stars)</option>
                                <option value="1">★☆☆☆☆ (1 Star)</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="editTitle" class="font-weight-bold">Review Title</label>
                            <input type="text" name="title" id="editTitle" class="form-control" placeholder="e.g. An excellent and insightful book" maxlength="160">
                        </div>

                        <div class="form-group">
                            <label for="editBody" class="font-weight-bold">Review Details <span class="text-danger">*</span></label>
                            <textarea name="body" id="editBody" rows="4" class="form-control" required placeholder="Enter customer review content..."></textarea>
                        </div>

                        <div class="form-group mb-0">
                            <label for="editStatus" class="font-weight-bold">Status <span class="text-danger">*</span></label>
                            <select name="status" id="editStatus" class="form-control" required>
                                <option value="pending">Pending</option>
                                <option value="approved">Approved</option>
                                <option value="rejected">Rejected</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer bg-light py-2">
                        <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary btn-sm font-weight-bold">
                            <i class="fas fa-save mr-1"></i>Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@stop

@push('admin_js')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const selectAll = document.getElementById('selectAll');
        const rowCheckboxes = document.querySelectorAll('.row-checkbox');
        const applyBtn = document.getElementById('applyBulkBtn');
        const selectedCountBadge = document.getElementById('selectedCountBadge');
        const bulkActionForm = document.getElementById('bulkActionForm');

        function updateBulkState() {
            const checked = document.querySelectorAll('.row-checkbox:checked');
            const count = checked.length;

            if (applyBtn) {
                applyBtn.disabled = count === 0;
            }

            if (selectedCountBadge) {
                if (count > 0) {
                    selectedCountBadge.textContent = count + ' selected';
                    selectedCountBadge.classList.remove('d-none');
                } else {
                    selectedCountBadge.classList.add('d-none');
                }
            }

            if (selectAll) {
                selectAll.checked = rowCheckboxes.length > 0 && count === rowCheckboxes.length;
            }
        }

        if (selectAll) {
            selectAll.addEventListener('change', function() {
                rowCheckboxes.forEach(cb => cb.checked = selectAll.checked);
                updateBulkState();
            });
        }

        rowCheckboxes.forEach(cb => {
            cb.addEventListener('change', updateBulkState);
        });

        if (bulkActionForm) {
            bulkActionForm.addEventListener('submit', function(e) {
                const action = document.getElementById('bulkActionSelect').value;
                const count = document.querySelectorAll('.row-checkbox:checked').length;

                if (!action) {
                    e.preventDefault();
                    alert('Please select an action.');
                    return;
                }

                if (count === 0) {
                    e.preventDefault();
                    alert('Please select at least one review.');
                    return;
                }

                let confirmMsg = 'Are you sure you want to apply this action to ' + count + ' selected review(s)?';
                if (action === 'delete') {
                    confirmMsg = 'Warning: You are about to permanently delete ' + count + ' review(s). Are you sure?';
                }

                if (!confirm(confirmMsg)) {
                    e.preventDefault();
                }
            });
        }
    });

    function viewReviewDetail(publicId) {
        $('#reviewDetailModal').modal('show');
        const container = document.getElementById('modalDetailContent');
        const footer = document.getElementById('modalDetailFooter');

        container.innerHTML = `
            <div class="text-center py-4">
                <div class="spinner-border text-primary" role="status">
                    <span class="sr-only">Loading...</span>
                </div>
            </div>
        `;

        fetch('/admin/reviews/' + publicId)
            .then(res => res.json())
            .then(data => {
                if (data.success && data.review) {
                    const r = data.review;
                    let starsHtml = '';
                    for (let i = 1; i <= 5; i++) {
                        starsHtml += i <= r.rating ? '★' : '☆';
                    }

                    let statusBadge = '';
                    if (r.status === 'approved') {
                        statusBadge = '<span class="badge badge-success px-2 py-1"><i class="fas fa-check-circle mr-1"></i>Approved</span>';
                    } else if (r.status === 'pending') {
                        statusBadge = '<span class="badge badge-warning text-dark px-2 py-1"><i class="fas fa-clock mr-1"></i>Pending</span>';
                    } else {
                        statusBadge = '<span class="badge badge-danger px-2 py-1"><i class="fas fa-times-circle mr-1"></i>Rejected</span>';
                    }

                    let verifiedBadge = r.is_verified_purchase 
                        ? '<span class="badge badge-success ml-2"><i class="fas fa-check-circle mr-1"></i>Verified Buyer</span>' 
                        : '';

                    container.innerHTML = `
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="p-3 bg-light rounded h-100 border">
                                    <h6 class="font-weight-bold text-dark mb-2"><i class="fas fa-user mr-1 text-primary"></i> Customer Information</h6>
                                    <p class="mb-1"><strong>Name:</strong> ${r.customer.name}</p>
                                    <p class="mb-1"><strong>Email:</strong> ${r.customer.email}</p>
                                    <p class="mb-1"><strong>Phone:</strong> ${r.customer.phone}</p>
                                    ${verifiedBadge}
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="p-3 bg-light rounded h-100 border">
                                    <h6 class="font-weight-bold text-dark mb-2"><i class="fas fa-book mr-1 text-primary"></i> Product Information</h6>
                                    <div class="d-flex align-items-center">
                                        <img src="${r.product.image}" class="rounded mr-2 border" style="width: 44px; height: 60px; object-fit: cover;">
                                        <div>
                                            <a href="/products/${r.product.slug}" target="_blank" class="font-weight-bold text-dark hover:underline">
                                                ${r.product.name}
                                            </a>
                                            <div class="small text-muted">Price: ৳${r.product.price || '0.00'}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="p-3 rounded border mb-3" style="background: #FAF5EA;">
                            <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap">
                                <div>
                                    <span class="text-warning font-weight-bold h5 mb-0" style="letter-spacing: 2px;">${starsHtml}</span>
                                    <strong class="ml-2">${r.rating}.0 / 5.0</strong>
                                </div>
                                <div>
                                    ${statusBadge}
                                    <small class="text-muted ml-2">${r.created_at}</small>
                                </div>
                            </div>

                            ${r.title ? `<h5 class="font-weight-bold text-dark mt-2 mb-2">${r.title}</h5>` : ''}
                            <div class="p-3 bg-white rounded border" style="font-size: 15px; line-height: 1.8; color: #333; white-space: pre-wrap;">${r.body}</div>
                        </div>
                    `;

                    footer.innerHTML = `
                        ${r.status !== 'approved' ? `
                            <form action="/admin/reviews/${r.public_id}/approve" method="POST" class="d-inline">
                                <input type="hidden" name="_token" value="${document.querySelector('meta[name="csrf-token"]').content}">
                                <input type="hidden" name="_method" value="PATCH">
                                <button type="submit" class="btn btn-success btn-sm font-weight-bold">
                                    <i class="fas fa-check mr-1"></i>Approve
                                </button>
                            </form>
                        ` : ''}

                        ${r.status !== 'rejected' ? `
                            <form action="/admin/reviews/${r.public_id}/reject" method="POST" class="d-inline">
                                <input type="hidden" name="_token" value="${document.querySelector('meta[name="csrf-token"]').content}">
                                <input type="hidden" name="_method" value="PATCH">
                                <button type="submit" class="btn btn-warning text-dark btn-sm font-weight-bold">
                                    <i class="fas fa-ban mr-1"></i>Reject
                                </button>
                            </form>
                        ` : ''}

                        <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Close</button>
                    `;
                } else {
                    container.innerHTML = `<div class="alert alert-danger mb-0">Failed to load review details.</div>`;
                }
            })
            .catch(err => {
                container.innerHTML = `<div class="alert alert-danger mb-0">Error: ${err.message}</div>`;
            });
    }

    function openEditModal(review) {
        const form = document.getElementById('reviewEditForm');
        form.action = '/admin/reviews/' + review.public_id;

        document.getElementById('editRating').value = review.rating || 5;
        document.getElementById('editTitle').value = review.title || '';
        document.getElementById('editBody').value = review.body || '';
        document.getElementById('editStatus').value = review.status || 'pending';

        $('#reviewEditModal').modal('show');
    }
</script>
@endpush
