@extends('adminlte::page')

@section('title', 'Point System Settings (পয়েন্ট সেটিংস)')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="m-0 font-weight-bold"><i class="fas fa-sliders-h mr-2 text-primary"></i>Point System Settings (পয়েন্ট সেটিংস)</h1>
            <small class="text-muted">গ্রাহকদের রিওয়ার্ড পয়েন্ট রেট, ক্যাশব্যাক রূপান্তর ও উত্তোলন সংক্রান্ত নীতিমালা কনফিগার করুন।</small>
        </div>
        <div>
            <a href="{{ route('admin.points.withdrawals.index') }}" class="btn btn-warning font-weight-bold shadow-sm">
                <i class="fas fa-hand-holding-usd mr-1"></i> Withdrawal Requests
            </a>
        </div>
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

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle mr-1"></i>
            <strong>অনুগ্রহ করে ফর্মের ত্রুটিগুলো সংশোধন করুন:</strong>
            <ul class="mb-0 mt-1 pl-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="row">
        <div class="col-lg-8">
            <div class="card card-outline card-primary shadow-sm" style="border-radius: 12px;">
                <div class="card-header">
                    <h3 class="card-title font-weight-bold">
                        <i class="fas fa-coins mr-1 text-warning"></i> পয়েন্ট আয় ও উত্তোলন কনফিগারেশন
                    </h3>
                </div>
                <form action="{{ route('admin.points.settings.update') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        {{-- Points Enabled Switch --}}
                        <div class="form-group border-bottom pb-3">
                            <div class="custom-control custom-switch custom-switch-lg">
                                <input type="hidden" name="points_enabled" value="0">
                                <input type="checkbox" class="custom-control-input" id="points_enabled" name="points_enabled" value="1" {{ old('points_enabled', $settings['points_enabled']) ? 'checked' : '' }}>
                                <label class="custom-control-label font-weight-bold" for="points_enabled" style="cursor: pointer; font-size: 15px;">
                                    Enable Point Loyalty System (পয়েন্ট সিস্টেম চালু রাখুন)
                                </label>
                            </div>
                            <small class="form-text text-muted mt-1">এটি বন্ধ করলে কোনো অর্ডারে পয়েন্ট যুক্ত হবে না এবং উইথড্র অপশন নিষ্ক্রিয় থাকবে।</small>
                        </div>

                        {{-- Earning Rate: 100 TK = X Points --}}
                        <div class="form-group row border-bottom pb-3">
                            <label for="points_per_100_taka" class="col-md-4 col-form-label font-weight-bold">
                                প্রতি ১০০ টাকায় পয়েন্ট (Earning Rate) <span class="text-danger">*</span>
                            </label>
                            <div class="col-md-8">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text font-weight-bold bg-light">১০০ টাকা =</span>
                                    </div>
                                    <input type="number" class="form-control form-control-lg font-weight-bold text-primary" id="points_per_100_taka" name="points_per_100_taka" value="{{ old('points_per_100_taka', $settings['points_per_100_taka']) }}" min="1" required>
                                    <div class="input-group-append">
                                        <span class="input-group-text font-weight-bold bg-light">পয়েন্ট</span>
                                    </div>
                                </div>
                                <small class="form-text text-muted mt-1">যেমন: <strong>১০০</strong> দিলে গ্রাহক প্রতি ১০০ টাকার বই কিনলে ১০০ পয়েন্ট পাবে (অর্থাৎ প্রতি ১ টাকায় ১ পয়েন্ট)।</small>
                            </div>
                        </div>

                        {{-- Redemption Rate: 100 Points = X BDT --}}
                        <div class="form-group row border-bottom pb-3">
                            <label for="taka_per_100_points" class="col-md-4 col-form-label font-weight-bold">
                                প্রতি ১০০ পয়েন্টে ক্যাশ টাকা (Withdrawal Rate) <span class="text-danger">*</span>
                            </label>
                            <div class="col-md-8">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text font-weight-bold bg-light">১০০ পয়েন্ট =</span>
                                    </div>
                                    <input type="number" step="0.01" class="form-control form-control-lg font-weight-bold text-success" id="taka_per_100_points" name="taka_per_100_points" value="{{ old('taka_per_100_points', $settings['taka_per_100_points']) }}" min="0.01" required>
                                    <div class="input-group-append">
                                        <span class="input-group-text font-weight-bold bg-light">টাকা (BDT)</span>
                                    </div>
                                </div>
                                <small class="form-text text-muted mt-1">যেমন: <strong>১০</strong> দিলে প্রতি ১০০ পয়েন্ট উত্তোলনের জন্য গ্রাহক বিকাশ/নগদে ১০ টাকা পাবে।</small>
                            </div>
                        </div>

                        {{-- Minimum Withdrawal Points --}}
                        <div class="form-group row border-bottom pb-3">
                            <label for="points_min_withdrawal" class="col-md-4 col-form-label font-weight-bold">
                                সর্বনিম্ন উত্তোলন পয়েন্ট (Min Withdrawal) <span class="text-danger">*</span>
                            </label>
                            <div class="col-md-8">
                                <div class="input-group">
                                    <input type="number" class="form-control font-weight-bold" id="points_min_withdrawal" name="points_min_withdrawal" value="{{ old('points_min_withdrawal', $settings['points_min_withdrawal']) }}" min="1" required>
                                    <div class="input-group-append">
                                        <span class="input-group-text bg-light">পয়েন্ট</span>
                                    </div>
                                </div>
                                <small class="form-text text-muted mt-1">গ্রাহকের পয়েন্ট ব্যালেন্স এই সংখ্যার সমান বা বেশি না হলে উত্তোলনের আবেদন করতে পারবে না।</small>
                            </div>
                        </div>

                        {{-- Order Credit Status --}}
                        <div class="form-group row border-bottom pb-3">
                            <label for="points_credit_status" class="col-md-4 col-form-label font-weight-bold">
                                পয়েন্ট যুক্ত হওয়ার অর্ডার স্ট্যাটাস <span class="text-danger">*</span>
                            </label>
                            <div class="col-md-8">
                                <select name="points_credit_status" id="points_credit_status" class="form-control font-weight-bold">
                                    <option value="delivered" {{ old('points_credit_status', $settings['points_credit_status']) === 'delivered' ? 'selected' : '' }}>
                                        Delivered (ডেলিভারি সম্পন্ন হওয়ার পর - প্রস্তাবিত)
                                    </option>
                                    <option value="confirmed" {{ old('points_credit_status', $settings['points_credit_status']) === 'confirmed' ? 'selected' : '' }}>
                                        Confirmed (অর্ডার কনফার্ম হওয়ার সাথে সাথে)
                                    </option>
                                </select>
                                <small class="form-text text-muted mt-1">প্রতারণা বা ক্যানসেল হওয়া অর্ডারে পয়েন্ট উইথড্র রোধ করতে <strong>Delivered</strong> রাখা নিরাপদ।</small>
                            </div>
                        </div>

                        {{-- Auto Link Guest Orders by Phone --}}
                        <div class="form-group border-bottom pb-3">
                            <div class="custom-control custom-switch">
                                <input type="hidden" name="points_auto_link_guest_orders" value="0">
                                <input type="checkbox" class="custom-control-input" id="points_auto_link_guest_orders" name="points_auto_link_guest_orders" value="1" {{ old('points_auto_link_guest_orders', $settings['points_auto_link_guest_orders']) ? 'checked' : '' }}>
                                <label class="custom-control-label font-weight-bold" for="points_auto_link_guest_orders" style="cursor: pointer;">
                                    Auto-link Prior Guest Orders by Phone Number (ফোন নম্বর দিয়ে পূর্বের গেস্ট অর্ডার অটো-লিঙ্ক)
                                </label>
                            </div>
                            <small class="form-text text-muted mt-1">সক্রিয় থাকলে, কোনো গ্রাহক রেজিস্টার করলে বা ফোন নম্বর আপডেট করলে তার ফোন নম্বরের পূর্ববর্তী গেস্ট অর্ডারগুলো স্বয়ংক্রিয়ভাবে তার অ্যাকাউন্টে যুক্ত হয়ে পয়েন্ট ক্রেডিট হবে।</small>
                        </div>

                        {{-- Admin Notification Email --}}
                        <div class="form-group row mb-0">
                            <label for="points_admin_notify_email" class="col-md-4 col-form-label font-weight-bold">
                                উইথড্রাল নোটিফিকেশন ইমেইল (SMTP)
                            </label>
                            <div class="col-md-8">
                                <input type="email" class="form-control" id="points_admin_notify_email" name="points_admin_notify_email" value="{{ old('points_admin_notify_email', $settings['points_admin_notify_email']) }}" placeholder="e.g. admin@granthobazar.com">
                                <small class="form-text text-muted mt-1">উইথড্র রিকোয়েস্ট আসলে সিস্টেমের SMTP-র মাধ্যমে এই ইমেইলে নোটিফিকেশন যাবে। ফাঁকা রাখলে ডিফল্ট অ্যাডমিন ইমেইলে যাবে।</small>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer bg-light text-right">
                        <button type="submit" class="btn btn-primary font-weight-bold px-4">
                            <i class="fas fa-save mr-1"></i> সেভ করুন (Save Settings)
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- SIDE PREVIEW HELPER CARD --}}
        <div class="col-lg-4">
            <div class="card shadow-sm border-0 mb-4" style="border-radius: 12px; background: #FAF5EA; border: 1px solid #EBE1CF !important;">
                <div class="card-body">
                    <h5 class="font-weight-bold text-dark mb-3">
                        <i class="fas fa-lightbulb text-warning mr-1"></i> লাইভ ক্যালকুলেশন প্রিভিউ
                    </h5>
                    <div class="p-3 bg-white rounded border mb-3">
                        <span class="text-muted small text-uppercase font-weight-bold">উদাহরন ১: বই অর্ডার</span>
                        <div class="mt-1 font-weight-bold text-dark" style="font-size: 15px;">
                            ৫০০ টাকার বই অর্ডার করলে:
                        </div>
                        <div class="text-primary font-weight-bold mt-1" id="previewEarnedPoints" style="font-size: 16px;">
                            🪙 <span id="earnedPointsText">৫০০</span> পয়েন্ট পাবে
                        </div>
                    </div>

                    <div class="p-3 bg-white rounded border">
                        <span class="text-muted small text-uppercase font-weight-bold">উদাহরন ২: ক্যাশ উইথড্র</span>
                        <div class="mt-1 font-weight-bold text-dark" style="font-size: 15px;">
                            ১০০০ পয়েন্ট উইথড্র রিকোয়েস্ট দিলে:
                        </div>
                        <div class="text-success font-weight-bold mt-1" id="previewWithdrawTaka" style="font-size: 16px;">
                            ৳ <span id="withdrawTakaText">১০০.০০</span> টাকা পাবে
                        </div>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm border-0" style="border-radius: 12px;">
                <div class="card-body">
                    <h6 class="font-weight-bold text-dark mb-2"><i class="fas fa-shield-alt text-success mr-1"></i> নিরাপত্তা নীতি</h6>
                    <ul class="small text-muted pl-3 mb-0">
                        <li class="mb-1">উইথড্র আবেদন করার সাথে সাথে গ্রাহকের পয়েন্ট ব্যালেন্স থেকে পয়েন্ট হোল্ড হয়ে যায়।</li>
                        <li class="mb-1">অ্যাডমিন TrxID দিয়ে অনুমোদন করলে তা চূড়ান্ত পরিশোধ হিসেবে চিহ্নিত হয়।</li>
                        <li class="mb-1">অ্যাডমিন বাতিল করলে হোল্ড করা পয়েন্ট স্বয়ংক্রিয়ভাবে গ্রাহকের ব্যালেন্সে রিফান্ড হয়ে যায়।</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@stop

@push('js')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const pointsPer100 = document.getElementById('points_per_100_taka');
        const takaPer100 = document.getElementById('taka_per_100_points');
        const earnedText = document.getElementById('earnedPointsText');
        const withdrawText = document.getElementById('withdrawTakaText');

        function updateLivePreview() {
            const p100 = parseFloat(pointsPer100.value) || 0;
            const t100 = parseFloat(takaPer100.value) || 0;

            // 500 Tk order:
            const earned = Math.round((500 / 100) * p100);
            earnedText.textContent = earned;

            // 1000 Pts withdrawal:
            const withdrawTaka = ((1000 / 100) * t100).toFixed(2);
            withdrawText.textContent = withdrawTaka;
        }

        if (pointsPer100 && takaPer100) {
            pointsPer100.addEventListener('input', updateLivePreview);
            takaPer100.addEventListener('input', updateLivePreview);
            updateLivePreview();
        }
    });
</script>
@endpush
