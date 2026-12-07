@extends('adminlte::page')

@section('title', 'Payment Gateways')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap" style="gap: 12px;">
        <div>
            <h1 class="mb-0" style="font-size: 22px;">
                <i class="fas fa-money-check-alt mr-2 text-primary"></i>Payment Gateways &amp; Checkout Control
            </h1>
            <small class="text-muted">
                বিকাশ মার্চেন্ট (Auto API), বিকাশ পার্সোনাল, ব্যাংক ট্রান্সফার ও ক্যাশ অন ডেলিভারি পরিচালনা করুন।
            </small>
        </div>

        <div class="d-flex align-items-center" style="gap: 8px;">
            <a href="{{ route('admin.orders.index', ['payment_status' => 'pending_verification']) }}" class="btn btn-sm btn-warning font-weight-bold">
                <i class="fas fa-clock mr-1"></i> ম্যানুয়াল পেমেন্ট যাচাই তালিকা
            </a>
            <a href="{{ route('admin.settings.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="fas fa-sliders-h mr-1"></i> Application Settings
            </a>
        </div>
    </div>
@stop

@section('content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
            <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
            <h5><i class="fas fa-exclamation-triangle mr-1"></i> তথ্য সংরক্ষণে সমস্যা হয়েছে:</h5>
            <ul class="mb-0 pl-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row mb-3">
        <div class="col-md-3 col-sm-6 mb-2">
            <div class="info-box mb-0 shadow-sm">
                <span class="info-box-icon {{ $config['bkash_merchant_enabled'] ? 'bg-success' : 'bg-secondary' }}">
                    <i class="fas fa-bolt"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">bKash Merchant API</span>
                    <span class="info-box-number">
                        @if ($config['bkash_merchant_enabled'])
                            Active ({{ $config['bkash_merchant_sandbox'] ? 'Sandbox' : 'Live' }})
                        @else
                            Inactive
                        @endif
                    </span>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 mb-2">
            <div class="info-box mb-0 shadow-sm">
                <span class="info-box-icon {{ $config['bkash_personal_enabled'] ? 'bg-success' : 'bg-secondary' }}">
                    <i class="fas fa-mobile-alt"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">bKash Personal</span>
                    <span class="info-box-number">{{ $config['bkash_personal_enabled'] ? 'Active' : 'Inactive' }}</span>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 mb-2">
            <div class="info-box mb-0 shadow-sm">
                <span class="info-box-icon {{ $config['bank_transfer_enabled'] ? 'bg-success' : 'bg-secondary' }}">
                    <i class="fas fa-university"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Bank Transfer</span>
                    <span class="info-box-number">{{ $config['bank_transfer_enabled'] ? count($config['bank_accounts']) . ' Banks' : 'Inactive' }}</span>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 mb-2">
            <div class="info-box mb-0 shadow-sm">
                <span class="info-box-icon {{ $config['cod_enabled'] ? 'bg-primary' : 'bg-secondary' }}">
                    <i class="fas fa-hand-holding-usd"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Cash on Delivery</span>
                    <span class="info-box-number">{{ $config['cod_enabled'] ? 'Enabled' : 'Disabled' }}</span>
                </div>
            </div>
        </div>
    </div>

    <form action="{{ route('admin.payment-gateways.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row">
            {{-- LEFT COLUMN: bKash Merchant + bKash Personal --}}
            <div class="col-lg-6">
                {{-- 1. bKash Merchant API --}}
                <div class="card card-outline card-danger shadow-sm">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h3 class="card-title font-weight-bold mb-0">
                            <i class="fas fa-bolt mr-1 text-danger"></i> bKash Merchant API (স্বয়ংক্রিয় Tokenized Checkout)
                        </h3>
                        <span class="badge {{ $config['bkash_merchant_enabled'] ? 'badge-success' : 'badge-secondary' }} ml-auto">
                            {{ $config['bkash_merchant_enabled'] ? ($config['bkash_merchant_sandbox'] ? 'Active • Sandbox' : 'Active • Live') : 'Disabled' }}
                        </span>
                    </div>

                    <div class="card-body">
                        <div class="d-flex flex-wrap justify-content-between align-items-center border-bottom pb-3 mb-3" style="gap: 12px;">
                            <div class="custom-control custom-switch">
                                <input type="hidden" name="payment_bkash_merchant_enabled" value="0">
                                <input type="checkbox" class="custom-control-input" id="payment_bkash_merchant_enabled" name="payment_bkash_merchant_enabled" value="1"
                                    @checked(old('payment_bkash_merchant_enabled', $config['bkash_merchant_enabled']))>
                                <label class="custom-control-label font-weight-bold" for="payment_bkash_merchant_enabled">
                                    bKash Merchant অনলাইন পেমেন্ট চালু করুন
                                </label>
                            </div>

                            <div class="custom-control custom-switch">
                                <input type="hidden" name="payment_bkash_merchant_sandbox" value="0">
                                <input type="checkbox" class="custom-control-input" id="payment_bkash_merchant_sandbox" name="payment_bkash_merchant_sandbox" value="1"
                                    @checked(old('payment_bkash_merchant_sandbox', $config['bkash_merchant_sandbox']))>
                                <label class="custom-control-label" for="payment_bkash_merchant_sandbox">
                                    Sandbox Mode (Test API)
                                </label>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label for="bkash_app_key">App Key <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="bkash_app_key" name="payment_bkash_merchant_app_key"
                                    value="{{ old('payment_bkash_merchant_app_key', $config['bkash_merchant_app_key']) }}" placeholder="bKash App Key">
                            </div>
                            <div class="col-md-6 form-group">
                                <label for="bkash_app_secret">
                                    App Secret
                                    @if ($config['has_bkash_app_secret'])
                                        <span class="badge badge-info ml-1">Saved (Encrypted)</span>
                                    @endif
                                </label>
                                <input type="password" class="form-control" id="bkash_app_secret" name="payment_bkash_merchant_app_secret"
                                    autocomplete="new-password" placeholder="{{ $config['has_bkash_app_secret'] ? '•••••• (অপরিবর্তিত রাখতে খালি রাখুন)' : 'App Secret লিখুন' }}">
                            </div>
                            <div class="col-md-6 form-group">
                                <label for="bkash_username">Username <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="bkash_username" name="payment_bkash_merchant_username"
                                    value="{{ old('payment_bkash_merchant_username', $config['bkash_merchant_username']) }}" placeholder="Merchant Username">
                            </div>
                            <div class="col-md-6 form-group">
                                <label for="bkash_password">
                                    Password
                                    @if ($config['has_bkash_password'])
                                        <span class="badge badge-info ml-1">Saved (Encrypted)</span>
                                    @endif
                                </label>
                                <input type="password" class="form-control" id="bkash_password" name="payment_bkash_merchant_password"
                                    autocomplete="new-password" placeholder="{{ $config['has_bkash_password'] ? '•••••• (অপরিবর্তিত রাখতে খালি রাখুন)' : 'Password লিখুন' }}">
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="custom-control custom-switch">
                                <input type="hidden" name="payment_bkash_merchant_auto_confirm" value="0">
                                <input type="checkbox" class="custom-control-input" id="payment_bkash_merchant_auto_confirm" name="payment_bkash_merchant_auto_confirm" value="1"
                                    @checked(old('payment_bkash_merchant_auto_confirm', $config['bkash_merchant_auto_confirm']))>
                                <label class="custom-control-label" for="payment_bkash_merchant_auto_confirm">
                                    সফল বিকাশ পেমেন্টের পর Pending অর্ডার স্বয়ংক্রিয়ভাবে <strong>Confirmed</strong> করুন
                                </label>
                            </div>
                        </div>

                        <div class="bg-light border rounded p-2 mb-3 d-flex justify-content-between align-items-center flex-wrap" style="gap: 8px;">
                            <div class="small">
                                <strong>Callback URL (bKash Portal):</strong>
                                <code class="d-block text-dark">{{ route('payments.bkash.callback') }}</code>
                            </div>
                            <button type="button" class="btn btn-xs btn-outline-secondary" onclick="navigator.clipboard?.writeText('{{ route('payments.bkash.callback') }}'); this.textContent='Copied!';">
                                Copy URL
                            </button>
                        </div>

                        <div class="d-flex align-items-center flex-wrap" style="gap: 10px;">
                            <button type="button" id="btn-test-bkash" class="btn btn-outline-primary btn-sm font-weight-bold">
                                <i class="fas fa-plug mr-1"></i> Test bKash API Connection
                            </button>
                            <span id="bkash-test-result" class="small"></span>
                        </div>
                    </div>
                </div>

                {{-- 2. bKash Personal --}}
                <div class="card card-outline card-warning shadow-sm">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h3 class="card-title font-weight-bold mb-0">
                            <i class="fas fa-mobile-alt mr-1 text-warning"></i> bKash Personal / Agent (ম্যানুয়াল সেন্ড মানি)
                        </h3>
                        <span class="badge {{ $config['bkash_personal_enabled'] ? 'badge-success' : 'badge-secondary' }} ml-auto">
                            {{ $config['bkash_personal_enabled'] ? 'Active' : 'Disabled' }}
                        </span>
                    </div>

                    <div class="card-body">
                        <div class="alert alert-light border small py-2 mb-3">
                            <i class="fas fa-info-circle text-primary mr-1"></i>
                            মার্চেন্ট API চালু থাকলেও আপনি <strong>bKash Personal</strong> একসাথে চালু রাখতে পারবেন। গ্রাহক চেকআউটে উভয় বিকল্প দেখতে পাবেন।
                        </div>

                        <div class="form-group border-bottom pb-3">
                            <div class="custom-control custom-switch">
                                <input type="hidden" name="payment_bkash_personal_enabled" value="0">
                                <input type="checkbox" class="custom-control-input" id="payment_bkash_personal_enabled" name="payment_bkash_personal_enabled" value="1"
                                    @checked(old('payment_bkash_personal_enabled', $config['bkash_personal_enabled']))>
                                <label class="custom-control-label font-weight-bold" for="payment_bkash_personal_enabled">
                                    bKash Personal (TrxID ভিত্তিক ম্যানুয়াল যাচাই) চালু করুন
                                </label>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label for="bkash_personal_number">আপনার বিকাশ নম্বর <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="bkash_personal_number" name="payment_bkash_personal_number"
                                    value="{{ old('payment_bkash_personal_number', $config['bkash_personal_number']) }}" placeholder="017XXXXXXXX">
                            </div>
                            <div class="col-md-6 form-group">
                                <label for="bkash_personal_type">নম্বরের ধরন</label>
                                <select class="form-control" id="bkash_personal_type" name="payment_bkash_personal_account_type">
                                    <option value="personal" @selected(old('payment_bkash_personal_account_type', $config['bkash_personal_account_type']) === 'personal')>
                                        Personal (Send Money)
                                    </option>
                                    <option value="agent" @selected(old('payment_bkash_personal_account_type', $config['bkash_personal_account_type']) === 'agent')>
                                        Agent (Cash Out)
                                    </option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="bkash_personal_instructions">গ্রাহকের জন্য নির্দেশনা (চেকআউটে দেখাবে)</label>
                            <textarea class="form-control" id="bkash_personal_instructions" name="payment_bkash_personal_instructions" rows="2">{{ old('payment_bkash_personal_instructions', $config['bkash_personal_instructions']) }}</textarea>
                        </div>

                        <div class="row align-items-center">
                            <div class="col-md-7 form-group">
                                <label for="payment_bkash_personal_qr">বিকাশ QR কোড ছবি (ঐচ্ছিক)</label>
                                <input type="file" class="form-control-file" id="payment_bkash_personal_qr" name="payment_bkash_personal_qr" accept=".jpg,.jpeg,.png,.webp">
                                @if (!empty($config['bkash_personal_qr_url']))
                                    <div class="custom-control custom-checkbox mt-2">
                                        <input type="checkbox" class="custom-control-input" id="remove_bkash_personal_qr" name="remove_bkash_personal_qr" value="1">
                                        <label class="custom-control-label text-danger small" for="remove_bkash_personal_qr">বর্তমান QR কোড সরিয়ে ফেলুন</label>
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-5 text-center">
                                @if (!empty($config['bkash_personal_qr_url']))
                                    <img src="{{ $config['bkash_personal_qr_url'] }}" alt="bKash QR" class="img-thumbnail" style="max-height: 96px;">
                                @endif
                            </div>
                        </div>

                        <div class="form-group mb-0 pt-2 border-top">
                            <div class="custom-control custom-switch">
                                <input type="hidden" name="payment_bkash_personal_require_proof" value="0">
                                <input type="checkbox" class="custom-control-input" id="payment_bkash_personal_require_proof" name="payment_bkash_personal_require_proof" value="1"
                                    @checked(old('payment_bkash_personal_require_proof', $config['bkash_personal_require_proof']))>
                                <label class="custom-control-label" for="payment_bkash_personal_require_proof">
                                    বিকাশ পার্সোনাল অর্ডারে স্ক্রিনশট আপলোড বাধ্যতামূলক করুন (অন্যথায় ঐচ্ছিক)
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- RIGHT COLUMN: Bank Transfer + COD & Pre-Order Policy --}}
            <div class="col-lg-6">
                {{-- 3. Bank Transfer --}}
                <div class="card card-outline card-info shadow-sm">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h3 class="card-title font-weight-bold mb-0">
                            <i class="fas fa-university mr-1 text-info"></i> Bank Transfer (ব্যাংক ডিপোজিট / ট্রান্সফার)
                        </h3>
                        <span class="badge {{ $config['bank_transfer_enabled'] ? 'badge-success' : 'badge-secondary' }} ml-auto">
                            {{ $config['bank_transfer_enabled'] ? 'Active' : 'Disabled' }}
                        </span>
                    </div>

                    <div class="card-body">
                        <div class="form-group border-bottom pb-3">
                            <div class="custom-control custom-switch">
                                <input type="hidden" name="payment_bank_transfer_enabled" value="0">
                                <input type="checkbox" class="custom-control-input" id="payment_bank_transfer_enabled" name="payment_bank_transfer_enabled" value="1"
                                    @checked(old('payment_bank_transfer_enabled', $config['bank_transfer_enabled']))>
                                <label class="custom-control-label font-weight-bold" for="payment_bank_transfer_enabled">
                                    Bank Transfer পেমেন্ট চালু করুন
                                </label>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="bank_transfer_instructions">গ্রাহকের জন্য ব্যাংক পেমেন্ট নির্দেশনা</label>
                            <textarea class="form-control" id="bank_transfer_instructions" name="payment_bank_transfer_instructions" rows="2">{{ old('payment_bank_transfer_instructions', $config['bank_transfer_instructions']) }}</textarea>
                        </div>

                        <div class="form-group border-bottom pb-3">
                            <div class="custom-control custom-switch">
                                <input type="hidden" name="payment_bank_transfer_require_proof" value="0">
                                <input type="checkbox" class="custom-control-input" id="payment_bank_transfer_require_proof" name="payment_bank_transfer_require_proof" value="1"
                                    @checked(old('payment_bank_transfer_require_proof', $config['payment_bank_transfer_require_proof'] ?? $config['bank_transfer_require_proof']))>
                                <label class="custom-control-label" for="payment_bank_transfer_require_proof">
                                    সব ব্যাংক অর্ডারে ডিপোজিট রসিদ / স্ক্রিনশট বাধ্যতামূলক করুন
                                </label>
                            </div>
                            <small class="text-muted d-block mt-1">
                                বন্ধ থাকলে গ্রাহক TrxID/Reference অথবা রসিদ/স্ক্রিনশট — যেকোনো একটি দিয়েই অর্ডার সাবমিট করতে পারবেন।
                            </small>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="mb-0 font-weight-bold">ব্যাংক অ্যাকাউন্ট তালিকা</label>
                            <button type="button" id="btn-add-bank" class="btn btn-sm btn-outline-info font-weight-bold">
                                <i class="fas fa-plus mr-1"></i> ব্যাংক অ্যাকাউন্ট যোগ করুন
                            </button>
                        </div>

                        @php
                            $oldBanks = old('bank_accounts', $config['bank_accounts']);
                            if (!is_array($oldBanks)) {
                                $oldBanks = [];
                            }
                        @endphp

                        <div id="bank-accounts-repeater" class="space-y-3">
                            @forelse ($oldBanks as $idx => $bank)
                                <div class="bank-account-row card border mb-2">
                                    <div class="card-body p-3">
                                        <input type="hidden" name="bank_accounts[{{ $idx }}][id]" value="{{ $bank['id'] ?? '' }}">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <div class="custom-control custom-switch">
                                                <input type="hidden" name="bank_accounts[{{ $idx }}][is_active]" value="0">
                                                <input type="checkbox" class="custom-control-input" id="bank-active-{{ $idx }}" name="bank_accounts[{{ $idx }}][is_active]" value="1"
                                                    @checked(!array_key_exists('is_active', $bank) || filter_var($bank['is_active'], FILTER_VALIDATE_BOOLEAN))>
                                                <label class="custom-control-label small font-weight-bold" for="bank-active-{{ $idx }}">Active in Checkout</label>
                                            </div>
                                            <button type="button" class="btn btn-xs btn-outline-danger btn-remove-bank">
                                                <i class="fas fa-trash-alt mr-1"></i> Remove
                                            </button>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6 form-group mb-2">
                                                <input type="text" class="form-control form-control-sm" name="bank_accounts[{{ $idx }}][bank_name]" value="{{ $bank['bank_name'] ?? '' }}" placeholder="Bank Name (যেমন: Islami Bank Bangladesh)" required>
                                            </div>
                                            <div class="col-md-6 form-group mb-2">
                                                <input type="text" class="form-control form-control-sm" name="bank_accounts[{{ $idx }}][branch_name]" value="{{ $bank['branch_name'] ?? '' }}" placeholder="Branch Name (যেমন: Motijheel Branch)">
                                            </div>
                                            <div class="col-md-6 form-group mb-2">
                                                <input type="text" class="form-control form-control-sm" name="bank_accounts[{{ $idx }}][account_title]" value="{{ $bank['account_title'] ?? '' }}" placeholder="Account Title (যেমন: BookishBD)">
                                            </div>
                                            <div class="col-md-6 form-group mb-2">
                                                <input type="text" class="form-control form-control-sm" name="bank_accounts[{{ $idx }}][account_number]" value="{{ $bank['account_number'] ?? '' }}" placeholder="Account Number" required>
                                            </div>
                                            <div class="col-md-6 form-group mb-0">
                                                <input type="text" class="form-control form-control-sm" name="bank_accounts[{{ $idx }}][routing_number]" value="{{ $bank['routing_number'] ?? '' }}" placeholder="Routing Number (ঐচ্ছিক)">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div id="no-banks-placeholder" class="text-muted small border rounded p-3 text-center bg-light">
                                    কোনো ব্যাংক অ্যাকাউন্ট যোগ করা হয়নি। উপরে "+ ব্যাংক অ্যাকাউন্ট যোগ করুন" বাটনে ক্লিক করুন।
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                {{-- 4. Cash on Delivery & Pre-Order Advance Settings --}}
                <div class="card card-outline card-primary shadow-sm">
                    <div class="card-header">
                        <h3 class="card-title font-weight-bold mb-0">
                            <i class="fas fa-hand-holding-usd mr-1 text-primary"></i> Cash on Delivery (COD) &amp; Pre-Order Policy
                        </h3>
                    </div>

                    <div class="card-body">
                        <div class="form-group border-bottom pb-3">
                            <div class="custom-control custom-switch">
                                <input type="hidden" name="payment_cod_enabled" value="0">
                                <input type="checkbox" class="custom-control-input" id="payment_cod_enabled" name="payment_cod_enabled" value="1"
                                    @checked(old('payment_cod_enabled', $config['cod_enabled']))>
                                <label class="custom-control-label font-weight-bold" for="payment_cod_enabled">
                                    Cash on Delivery (হাতে পেয়ে মূল্য পরিশোধ) চালু করুন
                                </label>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="payment_cod_note">COD সংক্ষিপ্ত নোট (চেকআউটে দেখাবে)</label>
                            <textarea class="form-control" id="payment_cod_note" name="payment_cod_note" rows="2">{{ old('payment_cod_note', $config['cod_note']) }}</textarea>
                        </div>

                        <div class="form-group mb-0 pt-2 border-top">
                            <div class="custom-control custom-switch">
                                <input type="hidden" name="payment_pre_order_allow_advance_online" value="0">
                                <input type="checkbox" class="custom-control-input" id="payment_pre_order_allow_advance_online" name="payment_pre_order_allow_advance_online" value="1"
                                    @checked(old('payment_pre_order_allow_advance_online', $config['pre_order_allow_advance_online']))>
                                <label class="custom-control-label font-weight-bold" for="payment_pre_order_allow_advance_online">
                                    প্রি-অর্ডারে আংশিক অগ্রিম + বাকি COD সুবিধা দিন
                                </label>
                            </div>
                            <small class="text-muted d-block mt-1">
                                চালু থাকলে প্রি-অর্ডার গ্রাহকরা বিকাশ/ব্যাংকের মাধ্যমে শুধুমাত্র অগ্রিম ও ডেলিভারি চার্জ দিয়ে বাকি টাকা ডেলিভারির সময় দিতে পারবেন।
                            </small>
                        </div>
                    </div>

                    <div class="card-footer d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary font-weight-bold px-4">
                            <i class="fas fa-save mr-1"></i> Save Payment Gateway Settings
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
@stop

@section('js')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const testBtn = document.getElementById('btn-test-bkash');
    const testResult = document.getElementById('bkash-test-result');

    if (testBtn && testResult) {
        testBtn.addEventListener('click', function () {
            testBtn.disabled = true;
            testResult.className = 'small text-info font-weight-bold';
            testResult.textContent = 'Testing bKash API connection...';

            fetch('{{ route("admin.payment-gateways.test-bkash") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                },
                body: JSON.stringify({
                    sandbox: document.getElementById('payment_bkash_merchant_sandbox').checked ? 1 : 0,
                    app_key: document.getElementById('bkash_app_key').value,
                    app_secret: document.getElementById('bkash_app_secret').value,
                    username: document.getElementById('bkash_username').value,
                    password: document.getElementById('bkash_password').value,
                }),
            })
            .then(res => res.json().then(data => ({ ok: res.ok, data })))
            .then(({ ok, data }) => {
                testBtn.disabled = false;
                if (ok && data.success) {
                    testResult.className = 'small text-success font-weight-bold';
                    testResult.textContent = '✓ ' + (data.message || 'Connected!');
                } else {
                    testResult.className = 'small text-danger font-weight-bold';
                    testResult.textContent = '✗ ' + (data.message || 'Connection failed.');
                }
            })
            .catch(() => {
                testBtn.disabled = false;
                testResult.className = 'small text-danger font-weight-bold';
                testResult.textContent = '✗ Server error while testing bKash connection.';
            });
        });
    }

    const repeater = document.getElementById('bank-accounts-repeater');
    const addBankBtn = document.getElementById('btn-add-bank');
    let nextBankIndex = document.querySelectorAll('.bank-account-row').length;

    if (repeater && addBankBtn) {
        addBankBtn.addEventListener('click', function () {
            const placeholder = document.getElementById('no-banks-placeholder');
            if (placeholder) placeholder.remove();

            const idx = nextBankIndex++;
            const row = document.createElement('div');
            row.className = 'bank-account-row card border mb-2';
            row.innerHTML = `
                <div class="card-body p-3">
                    <input type="hidden" name="bank_accounts[${idx}][id]" value="">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div class="custom-control custom-switch">
                            <input type="hidden" name="bank_accounts[${idx}][is_active]" value="0">
                            <input type="checkbox" class="custom-control-input" id="bank-active-${idx}" name="bank_accounts[${idx}][is_active]" value="1" checked>
                            <label class="custom-control-label small font-weight-bold" for="bank-active-${idx}">Active in Checkout</label>
                        </div>
                        <button type="button" class="btn btn-xs btn-outline-danger btn-remove-bank">
                            <i class="fas fa-trash-alt mr-1"></i> Remove
                        </button>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group mb-2">
                            <input type="text" class="form-control form-control-sm" name="bank_accounts[${idx}][bank_name]" placeholder="Bank Name (যেমন: Islami Bank Bangladesh)" required>
                        </div>
                        <div class="col-md-6 form-group mb-2">
                            <input type="text" class="form-control form-control-sm" name="bank_accounts[${idx}][branch_name]" placeholder="Branch Name (যেমন: Motijheel Branch)">
                        </div>
                        <div class="col-md-6 form-group mb-2">
                            <input type="text" class="form-control form-control-sm" name="bank_accounts[${idx}][account_title]" placeholder="Account Title (যেমন: BookishBD)">
                        </div>
                        <div class="col-md-6 form-group mb-2">
                            <input type="text" class="form-control form-control-sm" name="bank_accounts[${idx}][account_number]" placeholder="Account Number" required>
                        </div>
                        <div class="col-md-6 form-group mb-0">
                            <input type="text" class="form-control form-control-sm" name="bank_accounts[${idx}][routing_number]" placeholder="Routing Number (ঐচ্ছিক)">
                        </div>
                    </div>
                </div>
            `;
            repeater.appendChild(row);
        });

        repeater.addEventListener('click', function (e) {
            const btn = e.target.closest('.btn-remove-bank');
            if (!btn) return;
            const row = btn.closest('.bank-account-row');
            if (row) row.remove();
        });
    }
});
</script>
@stop
