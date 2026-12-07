@extends('admin::layouts.app')

@section('title', 'Special Offers (স্পেশাল অফারসমূহ)')

@push('admin_css')
    @vite('Modules/Admin/resources/assets/css/offers.css')
@endpush

@push('admin_js')
    <script src="{{ asset('js/admin-offers.js') }}?v={{ file_exists(public_path('js/admin-offers.js')) ? filemtime(public_path('js/admin-offers.js')) : '1.0' }}"></script>
@endpush

@section('page_header')
    <div class="admin-page-header">
        <div>
            <span class="admin-page-eyebrow">Promotion Management (প্রচারণা ও অফার ব্যবস্থাপনা)</span>
            <h1 class="admin-page-title"><i class="fas fa-tags mr-2 text-primary"></i>Special Offers & Discounts (স্পেশাল অফার ও ডিসকাউন্ট)</h1>
            <p class="admin-page-subtitle">
                বইয়ের নির্দিষ্ট ছাড়, কম্বো ক্যাম্পেইন, সময়সূচী এবং ব্যবহারের সীমা ব্যবস্থাপনা করুন।
            </p>
        </div>

        @can('offer.create')
            <a href="{{ route('admin.offers.create') }}" class="btn btn-primary font-weight-bold">
                <i class="fas fa-plus mr-1" aria-hidden="true"></i>
                Create Offer (নতুন অফার তৈরি করুন)
            </a>
        @endcan
    </div>
@stop

@section('page_content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show offer-alert" role="alert">
            <i class="fas fa-check-circle" aria-hidden="true"></i>
            <div>{{ session('success') }}</div>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if ($errors->has('offer'))
        <div class="alert alert-danger offer-alert" role="alert">
            <i class="fas fa-exclamation-circle" aria-hidden="true"></i>
            <div>{{ $errors->first('offer') }}</div>
        </div>
    @endif

    <div class="row offer-stat-grid">
        <div class="col-xl-3 col-sm-6">
            <div class="offer-stat-card">
                <span class="offer-stat-card__icon"><i class="fas fa-tags"></i></span>
                <div>
                    <small>Total Offers (মোট অফার)</small>
                    <strong>{{ number_format($counts['total']) }}</strong>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="offer-stat-card">
                <span class="offer-stat-card__icon offer-stat-card__icon--success"><i class="fas fa-bolt"></i></span>
                <div>
                    <small>Live Now (চলমান রয়েছে)</small>
                    <strong>{{ number_format($counts['live']) }}</strong>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="offer-stat-card">
                <span class="offer-stat-card__icon offer-stat-card__icon--info"><i class="fas fa-clock"></i></span>
                <div>
                    <small>Scheduled (আসন্ন/নির্ধারিত)</small>
                    <strong>{{ number_format($counts['scheduled']) }}</strong>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="offer-stat-card">
                <span class="offer-stat-card__icon offer-stat-card__icon--combo"><i class="fas fa-boxes"></i></span>
                <div>
                    <small>Combo Campaigns (কম্বো অফার)</small>
                    <strong>{{ number_format($counts['combos']) }}</strong>
                </div>
            </div>
        </div>
    </div>

    {{-- WordPress-Style Status Tabs --}}
    <ul class="subsubsub wp-status-tabs">
        <li class="all"><a href="{{ route('admin.offers.index') }}" @class(['current' => empty($filters['status'])])>All (সকল অফার)</a></li>
        <li class="active"><a href="{{ route('admin.offers.index', ['status' => 'active']) }}" @class(['current' => ($filters['status'] ?? null) === 'active'])>Active (সক্রিয়)</a></li>
        <li class="draft"><a href="{{ route('admin.offers.index', ['status' => 'draft']) }}" @class(['current' => ($filters['status'] ?? null) === 'draft'])>Drafts (খসড়া)</a></li>
        <li class="inactive"><a href="{{ route('admin.offers.index', ['status' => 'inactive']) }}" @class(['current' => ($filters['status'] ?? null) === 'inactive'])>Inactive (নিষ্ক্রিয়)</a></li>
        <li class="archived"><a href="{{ route('admin.offers.index', ['status' => 'archived']) }}" @class(['current' => ($filters['status'] ?? null) === 'archived'])>Archived (আর্কাইভ)</a></li>
    </ul>

    <section class="admin-card">
        <header class="admin-card__header offer-filter-header">
            <div>
                <span class="admin-card__eyebrow">Campaign Catalog (ক্যাম্পেইন ক্যাটালগ)</span>
                <h2 class="card-title">All Offers (সকল অফার)</h2>
            </div>

            <span class="offer-result-count">
                {{ $offers->total() }} {{ Str::plural('offer', $offers->total()) }} (মোট)
            </span>
        </header>

        <div class="offer-filter-panel">
            <form method="GET" action="{{ route('admin.offers.index') }}">
                <div class="row align-items-end">
                    <div class="col-xl-4 col-md-6">
                        <div class="form-group">
                            <label for="search">Search (অনুসন্ধান)</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-search"></i></span>
                                </div>
                                <input
                                    id="search"
                                    type="search"
                                    name="search"
                                    value="{{ $filters['search'] ?? '' }}"
                                    class="form-control"
                                    placeholder="নাম, স্লাগ বা আইডি দিয়ে খুঁজুন"
                                >
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-2 col-md-3">
                        <div class="form-group">
                            <label for="kind">Type (ধরন)</label>
                            <select id="kind" name="kind" class="form-control">
                                <option value="">All Types (সকল ধরন)</option>
                                @foreach ($kinds as $kind)
                                    <option value="{{ $kind->value }}" @selected(($filters['kind'] ?? null) === $kind->value)>
                                        {{ $kind->label() }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-xl-2 col-md-3">
                        <div class="form-group">
                            <label for="status">Status (অবস্থা)</label>
                            <select id="status" name="status" class="form-control">
                                <option value="">All Statuses (সকল অবস্থা)</option>
                                @foreach ($statuses as $status)
                                    <option value="{{ $status->value }}" @selected(($filters['status'] ?? null) === $status->value)>
                                        {{ $status->label() }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-xl-2 col-md-4">
                        <div class="form-group">
                            <label for="availability">Availability (কার্যকারিতা)</label>
                            <select id="availability" name="availability" class="form-control">
                                <option value="">Any Time (যেকোনো সময়)</option>
                                <option value="live" @selected(($filters['availability'] ?? null) === 'live')>Live Now (বর্তমানে সক্রিয়)</option>
                                <option value="scheduled" @selected(($filters['availability'] ?? null) === 'scheduled')>Scheduled (নির্ধারিত)</option>
                                <option value="expired" @selected(($filters['availability'] ?? null) === 'expired')>Expired (মেয়াদোত্তীর্ণ)</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-xl-2 col-md-4">
                        <div class="form-group">
                            <label for="per_page">Page Size (প্রতি পেজে)</label>
                            <select id="per_page" name="per_page" class="form-control">
                                @foreach ([20, 50, 100] as $size)
                                    <option value="{{ $size }}" @selected($perPage === $size)>{{ $size }} per page</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end offer-filter-actions">
                    <a href="{{ route('admin.offers.index') }}" class="btn btn-default mr-2">Reset (রিসেট)</a>
                    <button type="submit" class="btn btn-primary font-weight-bold">
                        <i class="fas fa-filter mr-1" aria-hidden="true"></i>
                        Apply Filters (ফিল্টার করুন)
                    </button>
                </div>
            </form>
        </div>

        <form id="offerBulkForm" method="POST" action="{{ route('admin.offers.bulk-action') }}">
            @csrf

            {{-- Bulk Actions Toolbar --}}
            <div class="px-3 pt-3">
                <div class="bulk-actions-toolbar d-flex align-items-center justify-content-between flex-wrap">
                    <div class="d-flex align-items-center flex-wrap" style="gap: 8px;">
                        <select name="action" id="offerBulkActionSelect" class="bulk-actions-select form-control d-inline-block w-auto">
                            <option value="">— বাল্ক অ্যাকশন নির্বাচন করুন (Bulk Actions) —</option>
                            <option value="active">সক্রিয় করুন (Mark as Active)</option>
                            <option value="draft">খসড়া করুন (Mark as Draft)</option>
                            <option value="inactive">নিষ্ক্রিয় করুন (Mark as Inactive)</option>
                            <option value="archived">আর্কাইভ করুন (Mark as Archived)</option>
                            <option value="delete">ডিলিট করুন (Delete)</option>
                        </select>
                        <button type="button" id="offerBulkApplyBtn" class="btn btn-outline-primary btn-sm font-weight-bold" disabled>
                            <i class="fas fa-bolt mr-1"></i> প্রয়োগ করুন (Apply)
                        </button>
                        <span id="offerBulkCounter" class="badge badge-info ml-2" style="display: none; font-size: 12px; padding: 6px 10px;">
                            0 টি অফার নির্বাচিত
                        </span>
                    </div>
                    <div class="text-muted small">
                        <i class="fas fa-info-circle mr-1"></i> একাধিক অফার সিলেক্ট করে একসাথে স্ট্যাটাস পরিবর্তন বা মুছুন
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover offer-table mb-0" id="offersTable">
                    <thead>
                        <tr>
                            <th style="width: 42px" class="text-center">
                                <input type="checkbox" id="offerSelectAll" class="bulk-custom-checkbox" title="Select All (সবগুলো নির্বাচন করুন)">
                            </th>
                            <th>Offer (অফার)</th>
                            <th>Benefit (ছাড়ের সুবিধা)</th>
                            <th>Targets (আওতাভুক্ত বই/ক্যাটাগরি)</th>
                            <th>Availability (সময়সীমা)</th>
                            <th>Usage (ব্যবহার সীমা)</th>
                            <th>Status (স্ট্যাটাস)</th>
                            <th class="text-right">Actions (পদক্ষেপ)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($offers as $offer)
                            @php
                                $isLive = $offer->isCurrentlyActive();
                                $isScheduled = $offer->starts_at?->isFuture() ?? false;
                                $isExpired = $offer->ends_at?->isPast() ?? false;
                                $statusClass = match ($offer->status->value) {
                                    'active' => $isLive ? 'success' : 'info',
                                    'draft' => 'warning',
                                    'inactive' => 'secondary',
                                    'archived' => 'dark',
                                };

                                $discountLabel = match ($offer->discount_method->value) {
                                    'percentage' => rtrim(rtrim(number_format((float) $offer->discount_value, 2), '0'), '.').'% off',
                                    'fixed_amount' => $offer->currency.' '.number_format((float) $offer->discount_value, 0).' off',
                                    'fixed_price' => $offer->currency.' '.number_format((float) $offer->discount_value, 0).' price',
                                };
                            @endphp
                            <tr id="offer-row-{{ $offer->id }}">
                                <td class="text-center">
                                    <input type="checkbox" name="ids[]" value="{{ $offer->id }}" class="bulk-custom-checkbox offer-row-cb">
                                </td>
                                <td data-label="Offer">
                                <div class="offer-name-cell">
                                    <span class="offer-type-icon">
                                        <i class="{{ $offer->kind->icon() }}" aria-hidden="true"></i>
                                    </span>
                                    <div>
                                        <strong>{{ $offer->name }}</strong>
                                        <div class="small text-muted">
                                            {{ $offer->kind->label() }} · Priority {{ $offer->priority }}
                                        </div>
                                        @if ($offer->is_featured)
                                            <span class="badge badge-warning mt-1">Featured</span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td data-label="Benefit">
                                <strong>{{ $discountLabel }}</strong>
                                @if ($offer->minimum_subtotal)
                                    <div class="small text-muted">
                                        Min. {{ $offer->currency }} {{ number_format((float) $offer->minimum_subtotal, 0) }}
                                    </div>
                                @endif
                            </td>
                            <td data-label="Targets">
                                @if ($offer->kind->value === 'combo')
                                    <span class="badge badge-light border">
                                        {{ $offer->combo_items_count }} combo items
                                    </span>
                                @elseif ($offer->kind->value === 'publisher')
                                    <span class="badge badge-info border">
                                        <i class="fas fa-book-open mr-1"></i>{{ $offer->publisher?->name ?: 'Publisher Offer' }}
                                    </span>
                                @else
                                    <span class="badge badge-light border">{{ $offer->products_count }} products</span>
                                    <span class="badge badge-light border">{{ $offer->categories_count }} categories</span>
                                @endif
                            </td>
                            <td data-label="Availability">
                                @if ($isLive)
                                    <span class="offer-live-dot"><span></span> Live now</span>
                                @elseif ($isScheduled)
                                    <span class="text-info font-weight-bold">Scheduled</span>
                                @elseif ($isExpired)
                                    <span class="text-muted font-weight-bold">Expired</span>
                                @else
                                    <span class="text-muted">Not live</span>
                                @endif
                                <div class="small text-muted mt-1">
                                    {{ $offer->starts_at?->format('d M Y, h:i A') ?? 'Immediate' }}
                                    <br>
                                    {{ $offer->ends_at?->format('d M Y, h:i A') ?? 'No expiry' }}
                                </div>
                            </td>
                            <td data-label="Usage">
                                <strong>{{ number_format($offer->redemption_count) }}</strong>
                                <span class="text-muted">
                                    / {{ $offer->usage_limit ? number_format($offer->usage_limit) : '∞' }}
                                </span>
                                @if ($offer->per_customer_limit)
                                    <div class="small text-muted">{{ $offer->per_customer_limit }} per customer</div>
                                @endif
                            </td>
                            <td data-label="Status">
                                <span class="badge badge-{{ $statusClass }}">{{ $offer->status->label() }}</span>
                            </td>
                            <td data-label="Actions" class="text-right text-nowrap">
                                @can('offer.update')
                                    <a href="{{ route('admin.offers.edit', $offer) }}" class="btn btn-sm btn-info" title="Edit offer">
                                        <i class="fas fa-edit" aria-hidden="true"></i>
                                    </a>
                                @endcan

                                @can('offer.delete')
                                    <button type="button" class="btn btn-sm btn-danger single-delete-offer-btn" data-id="{{ $offer->id }}" data-name="{{ $offer->name }}" title="Delete offer">
                                        <i class="fas fa-trash" aria-hidden="true"></i>
                                    </button>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="offer-empty-state">
                                <i class="fas fa-tags" aria-hidden="true"></i>
                                <h3>No offers found (কোনো অফার পাওয়া যায়নি)</h3>
                                <p>নতুন অফার তৈরি করুন অথবা ফিল্টারের মান পরিবর্তন করে পুনরায় চেষ্টা করুন।</p>
                                @can('offer.create')
                                    <a href="{{ route('admin.offers.create') }}" class="btn btn-primary btn-sm font-weight-bold">
                                        <i class="fas fa-plus mr-1"></i> Create First Offer (প্রথম অফার তৈরি করুন)
                                    </a>
                                @endcan
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        </form>

        @if ($offers->hasPages())
            <footer class="card-footer d-flex justify-content-between align-items-center flex-wrap">
                <span class="text-muted small">
                    Showing {{ $offers->firstItem() }}–{{ $offers->lastItem() }} of {{ $offers->total() }} (মোট {{ $offers->total() }} টির মধ্যে {{ $offers->firstItem() }} থেকে {{ $offers->lastItem() }} প্রদর্শন করা হচ্ছে)
                </span>
                {{ $offers->links() }}
            </footer>
        @endif
    </section>

    {{-- Universal Security Captcha Confirmation Modal for Offers --}}
    <div class="modal fade" id="offerBulkConfirmModal" tabindex="-1" role="dialog" aria-labelledby="offerBulkConfirmModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 12px; overflow: hidden;">
                <div class="modal-header security-modal-header d-flex align-items-center justify-content-between">
                    <h5 class="modal-title font-weight-bold" id="offerBulkConfirmModalLabel">
                        <i class="fas fa-shield-alt text-warning mr-2"></i> নিরাপত্তা যাচাই ও অ্যাকশন নিশ্চিতকরণ
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body security-modal-body text-center">
                    <div class="alert alert-warning border-0 mb-3 text-left" style="background: #fff8e5; color: #8a5300; border-radius: 10px;">
                        <i class="fas fa-exclamation-triangle mr-1"></i>
                        আপনি <strong id="offerModalSelectedCount">0</strong> টি নির্বাচিত অফারের উপর <strong id="offerModalActionName">অ্যাকশন</strong> প্রয়োগ করতে যাচ্ছেন।
                    </div>

                    <p class="text-muted mb-2 font-weight-bold">
                        অনিচ্ছাকৃত ভুল এড়াতে নিচের গাণিতিক ক্যাপচাটি সমাধান করুন:
                    </p>

                    <div class="my-3">
                        <div class="security-captcha-badge shadow-sm" id="offerCaptchaChallengeBadge">
                            ৭ + ৫ = ?
                        </div>
                    </div>

                    <div class="form-group mb-2 mx-auto" style="max-width: 200px;">
                        <input type="number" id="offerCaptchaInput" class="form-control security-captcha-input" placeholder="উত্তর লিখুন..." autocomplete="off">
                        <div id="offerCaptchaFeedback" class="small mt-1 text-muted">সঠিক ফলাফল টাইপ করুন</div>
                    </div>
                </div>
                <div class="modal-footer bg-light justify-content-between">
                    <button type="button" class="btn btn-secondary font-weight-bold" data-dismiss="modal">
                        <i class="fas fa-times mr-1"></i> বাতিল করুন (Cancel)
                    </button>
                    <button type="button" id="offerModalConfirmBtn" class="btn btn-primary font-weight-bold" disabled>
                        <i class="fas fa-check-circle mr-1"></i> নিশ্চিত করুন ও কার্যকর করুন
                    </button>
                </div>
            </div>
        </div>
    </div>
@stop

@push('admin_js')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const selectAll = document.getElementById('offerSelectAll');
        const rowCheckboxes = document.querySelectorAll('.offer-row-cb');
        const bulkSelect = document.getElementById('offerBulkActionSelect');
        const applyBtn = document.getElementById('offerBulkApplyBtn');
        const counterBadge = document.getElementById('offerBulkCounter');
        const bulkForm = document.getElementById('offerBulkForm');

        const modal = $('#offerBulkConfirmModal');
        const modalCount = document.getElementById('offerModalSelectedCount');
        const modalAction = document.getElementById('offerModalActionName');
        const captchaBadge = document.getElementById('offerCaptchaChallengeBadge');
        const captchaInput = document.getElementById('offerCaptchaInput');
        const captchaFeedback = document.getElementById('offerCaptchaFeedback');
        const modalConfirmBtn = document.getElementById('offerModalConfirmBtn');

        let captchaAnswer = 0;

        function updateBulkState() {
            const checkedBoxes = document.querySelectorAll('.offer-row-cb:checked');
            const count = checkedBoxes.length;

            if (count > 0) {
                counterBadge.style.display = 'inline-block';
                counterBadge.textContent = `${count} টি অফার নির্বাচিত`;
                if (bulkSelect.value !== '') {
                    applyBtn.removeAttribute('disabled');
                } else {
                    applyBtn.setAttribute('disabled', 'disabled');
                }
            } else {
                counterBadge.style.display = 'none';
                applyBtn.setAttribute('disabled', 'disabled');
            }

            // Row highlight
            rowCheckboxes.forEach(cb => {
                const tr = cb.closest('tr');
                if (cb.checked) {
                    tr.classList.add('row-selected');
                } else {
                    tr.classList.remove('row-selected');
                }
            });

            if (selectAll) {
                selectAll.checked = (count === rowCheckboxes.length && count > 0);
            }
        }

        if (selectAll) {
            selectAll.addEventListener('change', function () {
                rowCheckboxes.forEach(cb => {
                    cb.checked = selectAll.checked;
                });
                updateBulkState();
            });
        }

        rowCheckboxes.forEach(cb => {
            cb.addEventListener('change', updateBulkState);
        });

        if (bulkSelect) {
            bulkSelect.addEventListener('change', updateBulkState);
        }

        // Generate Math Captcha
        function generateCaptcha() {
            const num1 = Math.floor(Math.random() * 9) + 2;
            const num2 = Math.floor(Math.random() * 8) + 1;
            captchaAnswer = num1 + num2;
            captchaBadge.textContent = `${num1} + ${num2} = ?`;
            captchaInput.value = '';
            captchaInput.classList.remove('is-valid', 'is-invalid');
            captchaFeedback.textContent = 'সঠিক ফলাফল টাইপ করুন';
            captchaFeedback.className = 'small mt-1 text-muted';
            modalConfirmBtn.setAttribute('disabled', 'disabled');
        }

        // Validate Captcha
        if (captchaInput) {
            captchaInput.addEventListener('input', function () {
                const val = parseInt(captchaInput.value, 10);
                if (val === captchaAnswer) {
                    captchaInput.classList.add('is-valid');
                    captchaInput.classList.remove('is-invalid');
                    captchaFeedback.textContent = 'যাচাই সফল হয়েছে! ✅';
                    captchaFeedback.className = 'small mt-1 text-success font-weight-bold';
                    modalConfirmBtn.removeAttribute('disabled');
                } else {
                    captchaInput.classList.remove('is-valid');
                    captchaInput.classList.add('is-invalid');
                    captchaFeedback.textContent = 'ভুল উত্তর! সঠিক যোগফল দিন';
                    captchaFeedback.className = 'small mt-1 text-danger';
                    modalConfirmBtn.setAttribute('disabled', 'disabled');
                }
            });
        }

        // Apply Button Click -> Show Modal
        if (applyBtn) {
            applyBtn.addEventListener('click', function () {
                const checkedBoxes = document.querySelectorAll('.offer-row-cb:checked');
                if (checkedBoxes.length === 0 || !bulkSelect.value) return;

                const actionText = bulkSelect.options[bulkSelect.selectedIndex].text;
                modalCount.textContent = checkedBoxes.length;
                modalAction.textContent = `"${actionText}"`;

                if (bulkSelect.value === 'delete') {
                    modalConfirmBtn.className = 'btn btn-danger font-weight-bold';
                } else {
                    modalConfirmBtn.className = 'btn btn-primary font-weight-bold';
                }

                generateCaptcha();
                modal.modal('show');
            });
        }

        // Modal Confirm & Submit Form
        if (modalConfirmBtn) {
            modalConfirmBtn.addEventListener('click', function () {
                modal.modal('hide');
                bulkForm.submit();
            });
        }

        // Single row delete with captcha
        document.querySelectorAll('.single-delete-offer-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                const offerId = btn.getAttribute('data-id');
                const offerName = btn.getAttribute('data-name');

                rowCheckboxes.forEach(cb => cb.checked = false);
                const targetCb = document.querySelector(`.offer-row-cb[value="${offerId}"]`);
                if (targetCb) targetCb.checked = true;

                bulkSelect.value = 'delete';
                updateBulkState();

                modalCount.textContent = `1 ("${offerName}")`;
                modalAction.textContent = '"ডিলিট করুন (Delete)"';
                modalConfirmBtn.className = 'btn btn-danger font-weight-bold';

                generateCaptcha();
                modal.modal('show');
            });
        });
    });
</script>
@endpush
