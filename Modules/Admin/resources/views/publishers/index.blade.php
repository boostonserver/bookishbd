@extends('adminlte::page')

@section('title', 'Publisher Management (প্রকাশনী ব্যবস্থাপনা)')
@section('plugins.Datatables', true)

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="m-0 font-weight-bold" style="color: #181512;"><i class="fas fa-building mr-2 text-primary"></i>Publisher Management (প্রকাশনী তালিকা)</h1>
            <small class="text-muted">বই ক্যাটালগের প্রকাশনী প্রোফাইল, তথ্য ও ভেরিফিকেশন পরিচালনা করুন।</small>
        </div>

        @can('publisher.create')
            <a href="{{ route('admin.publishers.create') }}" 
               class="btn btn-sm shadow-sm font-weight-bold" 
               style="background: #C9A84C; border-color: #C9A84C; color: #181512; padding: 7px 16px; border-radius: 4px;">
                <i class="fas fa-plus mr-1"></i> New Publisher (নতুন প্রকাশনী)
            </a>
        @endcan
    </div>
@stop

@section('content')
    @if (session('success'))
        <x-adminlte-alert theme="success" title="Success" dismissable>
            {{ session('success') }}
        </x-adminlte-alert>
    @endif

    @if (session('error'))
        <x-adminlte-alert theme="danger" title="Unable to complete action" dismissable>
            {{ session('error') }}
        </x-adminlte-alert>
    @endif

    {{-- WordPress-Style Status Tabs --}}
    <ul class="subsubsub wp-status-tabs mb-3">
        <li class="all">
            <a href="{{ route('admin.publishers.index') }}" @class(['current' => request()->missing('status') && request()->missing('trashed')])>
                All (সকল প্রকাশনী) <span class="count">({{ $total ?? 0 }})</span>
            </a> |
        </li>
        <li class="active">
            <a href="{{ route('admin.publishers.index', ['status' => 'active']) }}" @class(['current' => request('status') === 'active'])>
                Active (সক্রিয়) <span class="count">({{ $activeCount ?? 0 }})</span>
            </a> |
        </li>
        <li class="inactive">
            <a href="{{ route('admin.publishers.index', ['status' => 'inactive']) }}" @class(['current' => request('status') === 'inactive'])>
                Inactive (নিষ্ক্রিয়) <span class="count">({{ $inactiveCount ?? 0 }})</span>
            </a> |
        </li>
        <li class="trash">
            <a href="{{ route('admin.publishers.index', ['status' => 'trash']) }}" @class(['current' => request('status') === 'trash' || request()->filled('trashed')]) class="text-danger">
                Trash (ট্র্যাশ) <span class="count">({{ $trashedCount ?? 0 }})</span>
            </a>
        </li>
    </ul>

    <div class="card card-outline card-primary shadow-sm">
        {{-- Bulk Actions Form --}}
        <form id="publisherBulkForm" method="POST" action="{{ route('admin.publishers.bulk-action') }}">
            @csrf
            <input type="hidden" name="captcha_answer" id="publisherCaptchaAnswer">
            <input type="hidden" name="captcha_expected" id="publisherCaptchaExpected">

            {{-- Bulk Actions Toolbar --}}
            <div class="px-3 pt-3 pb-2 border-bottom bg-light">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div class="d-flex align-items-center flex-wrap" style="gap: 8px;">
                        <select name="action" id="publisherBulkActionSelect" class="form-control form-control-sm d-inline-block w-auto">
                            <option value="">— বাল্ক অ্যাকশন নির্বাচন করুন (Bulk Actions) —</option>
                            @if(request('status') === 'trash' || request()->filled('trashed'))
                                <option value="restore">♻️ রিস্টোর করুন (Restore Selected)</option>
                                <option value="delete">🗑️ স্থায়ীভাবে মুছে ফেলুন (Delete Permanently - ক্যাপচা সহ)</option>
                            @else
                                <option value="active">✅ সক্রিয় করুন (Mark as Active)</option>
                                <option value="inactive">⏸️ নিষ্ক্রিয় করুন (Mark as Inactive)</option>
                                <option value="verify">🛡️ ভেরিফাই করুন (Mark as Verified)</option>
                                <option value="trash">🗑️ ট্র্যাশে পাঠান (Move to Trash)</option>
                            @endif
                        </select>
                        <button type="button" id="publisherBulkApplyBtn" class="btn btn-outline-primary btn-sm font-weight-bold" disabled>
                            <i class="fas fa-bolt mr-1"></i> প্রয়োগ করুন (Apply)
                        </button>
                        <span id="publisherBulkCounter" class="badge badge-info ml-2" style="display: none; font-size: 12px; padding: 6px 10px;">
                            0 টি প্রকাশনী নির্বাচিত
                        </span>
                    </div>
                    <div class="text-muted small">
                        <i class="fas fa-info-circle mr-1"></i> একাধিক প্রকাশনী সিলেক্ট করে একসাথে স্ট্যাটাস পরিবর্তন করুন
                    </div>
                </div>
            </div>

            <div class="card-body p-3">
                <div class="table-responsive">
                    <table id="publishers-table" class="table table-hover table-striped table-bordered table-sm text-sm mb-0 w-100">
                        <thead>
                            <tr>
                                <th style="width: 36px;" class="text-center">
                                    <input type="checkbox" id="publisherSelectAll" title="Select All">
                                </th>
                                <th style="width: 40px;" class="text-center">#</th>
                                <th>Publisher (প্রকাশনীর নাম)</th>
                                <th>Email</th>
                                <th class="text-center" style="width: 85px;">Books</th>
                                <th class="text-center" style="width: 90px;">Verification</th>
                                <th class="text-center" style="width: 90px;">Status</th>
                                <th style="width: 140px;">Created</th>
                                <th class="text-center" style="width: 175px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </form>
    </div>

    {{-- Safety Captcha Modal for Delete Permanently --}}
    <div class="modal fade" id="publisherBulkActionModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title font-weight-bold">
                        <i class="fas fa-shield-alt mr-2 text-warning"></i>নিরাপত্তা যাচাইকরণ (Security Verification)
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p class="mb-2">আপনি নির্বাচিত <strong id="modalPublisherCount" class="text-danger">0</strong> টি প্রকাশনীকে <strong id="modalPublisherAction" class="text-primary"></strong> করতে যাচ্ছেন।</p>
                    <div class="alert alert-warning py-2 small mb-3">
                        <i class="fas fa-exclamation-triangle mr-1"></i> স্থায়ীভাবে মুছে ফেলা ডেটা আর ফিরে পাওয়া যাবে না। নিশ্চিত করতে নিচের যোগফল দিন:
                    </div>

                    <div class="form-group text-center my-3">
                        <label class="d-block font-weight-bold text-muted mb-1">নিরাপত্তা যোগফল যাচাই:</label>
                        <span id="publisherCaptchaBadge" class="badge badge-dark p-2 px-3 mb-2" style="font-size: 18px; letter-spacing: 2px;">5 + 3 = ?</span>
                        <input type="number" id="publisherCaptchaInput" class="form-control form-control-lg text-center font-weight-bold mx-auto" style="max-width: 160px;" placeholder="উত্তর লিখুন">
                        <div id="publisherCaptchaFeedback" class="small mt-1 text-muted">সঠিক ফলাফল টাইপ করুন</div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">বাতিল করুন (Cancel)</button>
                    <button type="button" id="publisherModalConfirmBtn" class="btn btn-danger font-weight-bold" disabled>
                        <i class="fas fa-trash mr-1"></i> নিশ্চিত করছি (Confirm & Delete)
                    </button>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
    <style>
        .wp-status-tabs {
            list-style: none;
            padding: 0;
            margin: 8px 0 16px 0;
            font-size: 13px;
            color: #666;
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            align-items: center;
        }
        .wp-status-tabs li { display: inline; }
        .wp-status-tabs li a {
            color: #0073aa;
            text-decoration: none;
            padding: 4px 8px;
            border-radius: 4px;
            transition: all 0.2s ease;
        }
        .wp-status-tabs li a:hover {
            color: #00a0d2;
            background: #eef2f7;
        }
        .wp-status-tabs li a.current {
            font-weight: 700;
            color: #111;
            background: #e2e8f0;
        }
        .wp-status-tabs li a .count { color: #64748b; font-weight: normal; }
        .wp-status-tabs li a.current .count { color: #0f172a; font-weight: bold; }
    </style>
@stop

@section('js')
    <script>
        $(function () {
            const table = $('#publishers-table').DataTable({
                destroy: true,
                processing: true,
                serverSide: true,
                responsive: true,
                autoWidth: false,
                ajax: {
                    url: '{{ route('admin.publishers.index') }}',
                    data: {
                        status: '{{ request('status') }}',
                        trashed: '{{ request()->boolean('trashed') || request('status') === 'trash' ? 1 : 0 }}'
                    }
                },
                order: [[2, 'asc']],
                columns: [
                    { data: 'checkbox', orderable: false, searchable: false, className: 'text-center align-middle', width: '36px' },
                    { data: 'DT_RowIndex', orderable: false, searchable: false, className: 'text-center align-middle', width: '40px' },
                    { data: 'publisher', name: 'name', className: 'align-middle' },
                    { data: 'email', name: 'email', className: 'align-middle' },
                    { data: 'products_count', name: 'products_count', className: 'text-center align-middle', searchable: false, width: '80px' },
                    { data: 'email_verified_at', name: 'is_verified', className: 'text-center align-middle', width: '85px' },
                    { data: 'status', orderable: false, searchable: false, className: 'text-center align-middle', width: '85px' },
                    { data: 'created_at', name: 'created_at', className: 'align-middle', width: '130px' },
                    { data: 'action', orderable: false, searchable: false, className: 'text-center align-middle', width: '175px' }
                ]
            });

            // Toggle Verify Handler
            $(document).on('click', '.js-toggle-verify', function (e) {
                e.preventDefault();
                const btn = $(this);
                const url = btn.data('url');
                btn.prop('disabled', true).addClass('opacity-50');

                $.ajax({
                    url: url,
                    type: 'PATCH',
                    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    success: function () { table.ajax.reload(null, false); },
                    error: function () {
                        alert('Could not update verification status.');
                        btn.prop('disabled', false).removeClass('opacity-50');
                    }
                });
            });

            // Toggle Status Handler
            $(document).on('click', '.js-toggle-status', function (e) {
                e.preventDefault();
                const btn = $(this);
                const url = btn.data('url');
                btn.prop('disabled', true).addClass('opacity-50');

                $.ajax({
                    url: url,
                    type: 'PATCH',
                    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    success: function () { table.ajax.reload(null, false); },
                    error: function () {
                        alert('Could not update status.');
                        btn.prop('disabled', false).removeClass('opacity-50');
                    }
                });
            });

            // Bulk actions logic
            const bulkForm = document.getElementById('publisherBulkForm');
            const bulkSelect = document.getElementById('publisherBulkActionSelect');
            const applyBtn = document.getElementById('publisherBulkApplyBtn');
            const bulkCounter = document.getElementById('publisherBulkCounter');
            const modal = $('#publisherBulkActionModal');
            const modalCount = document.getElementById('modalPublisherCount');
            const modalAction = document.getElementById('modalPublisherAction');
            const modalConfirmBtn = document.getElementById('publisherModalConfirmBtn');
            const captchaBadge = document.getElementById('publisherCaptchaBadge');
            const captchaInput = document.getElementById('publisherCaptchaInput');
            const captchaFeedback = document.getElementById('publisherCaptchaFeedback');
            const hiddenCaptchaAnswer = document.getElementById('publisherCaptchaAnswer');
            const hiddenCaptchaExpected = document.getElementById('publisherCaptchaExpected');

            let captchaAnswer = 0;

            function updateBulkState() {
                const checkedBoxes = document.querySelectorAll('.publisher-row-cb:checked');
                const count = checkedBoxes.length;

                if (count > 0) {
                    bulkCounter.style.display = 'inline-block';
                    bulkCounter.textContent = `${count} টি প্রকাশনী নির্বাচিত`;
                } else {
                    bulkCounter.style.display = 'none';
                }

                if (count > 0 && bulkSelect && bulkSelect.value) {
                    applyBtn.removeAttribute('disabled');
                } else if (applyBtn) {
                    applyBtn.setAttribute('disabled', 'disabled');
                }
            }

            $(document).on('change', '#publisherSelectAll', function () {
                const isChecked = this.checked;
                document.querySelectorAll('.publisher-row-cb').forEach(cb => cb.checked = isChecked);
                updateBulkState();
            });

            $(document).on('change', '.publisher-row-cb', function () {
                const all = document.querySelectorAll('.publisher-row-cb');
                const checked = document.querySelectorAll('.publisher-row-cb:checked');
                const master = document.getElementById('publisherSelectAll');
                if (master) master.checked = (all.length > 0 && all.length === checked.length);
                updateBulkState();
            });

            if (bulkSelect) {
                bulkSelect.addEventListener('change', updateBulkState);
            }

            function generateCaptcha() {
                const num1 = Math.floor(Math.random() * 9) + 1;
                const num2 = Math.floor(Math.random() * 9) + 1;
                captchaAnswer = num1 + num2;
                captchaBadge.textContent = `${num1} + ${num2} = ?`;
                captchaInput.value = '';
                captchaInput.classList.remove('is-valid', 'is-invalid');
                captchaFeedback.textContent = 'সঠিক ফলাফল টাইপ করুন';
                captchaFeedback.className = 'small mt-1 text-muted';
                modalConfirmBtn.setAttribute('disabled', 'disabled');

                if (hiddenCaptchaExpected) hiddenCaptchaExpected.value = captchaAnswer;
            }

            if (captchaInput) {
                captchaInput.addEventListener('input', function () {
                    const val = parseInt(captchaInput.value, 10);
                    if (val === captchaAnswer) {
                        captchaInput.classList.add('is-valid');
                        captchaInput.classList.remove('is-invalid');
                        captchaFeedback.textContent = 'যাচাই সফল হয়েছে! ✅';
                        captchaFeedback.className = 'small mt-1 text-success font-weight-bold';
                        modalConfirmBtn.removeAttribute('disabled');
                        if (hiddenCaptchaAnswer) hiddenCaptchaAnswer.value = captchaInput.value;
                    } else {
                        captchaInput.classList.remove('is-valid');
                        captchaInput.classList.add('is-invalid');
                        captchaFeedback.textContent = 'ভুল উত্তর! সঠিক যোগফল দিন';
                        captchaFeedback.className = 'small mt-1 text-danger';
                        modalConfirmBtn.setAttribute('disabled', 'disabled');
                    }
                });
            }

            if (applyBtn) {
                applyBtn.addEventListener('click', function () {
                    const checkedBoxes = document.querySelectorAll('.publisher-row-cb:checked');
                    if (checkedBoxes.length === 0 || !bulkSelect.value) return;

                    if (bulkSelect.value === 'delete') {
                        const actionText = bulkSelect.options[bulkSelect.selectedIndex].text;
                        modalCount.textContent = checkedBoxes.length;
                        modalAction.textContent = `"${actionText}"`;
                        generateCaptcha();
                        modal.modal('show');
                    } else {
                        bulkForm.submit();
                    }
                });
            }

            if (modalConfirmBtn) {
                modalConfirmBtn.addEventListener('click', function () {
                    modal.modal('hide');
                    bulkForm.submit();
                });
            }
        });
    </script>
@stop
