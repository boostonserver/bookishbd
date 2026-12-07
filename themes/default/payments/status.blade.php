<x-layouts.app :pageTitle="'পেমেন্ট সম্পন্ন করুন | ' . $order->order_number">
@php
    $bkashPersonal = $gateways['bkash_personal'] ?? [];
    $bankTransfer = $gateways['bank_transfer'] ?? [];
    $bankAccounts = is_array($bankTransfer['accounts'] ?? null) ? $bankTransfer['accounts'] : [];
    $payableAmount = (float) ($order->amount_due_now > 0 ? $order->amount_due_now : $order->balance_due);
    $defaultSwitchMethod = !empty($bkashPersonal['enabled'])
        ? 'bkash_personal'
        : (!empty($bankTransfer['enabled']) ? 'bank_transfer' : ($canSwitchToCod ? 'cod' : ''));
    $selectedSwitchMethod = old('payment_method', $defaultSwitchMethod);
@endphp

<main class="max-w-[1040px] mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 flex-1" style="font-family: 'Hind Siliguri', sans-serif;">
    <nav class="mb-6 flex items-center gap-2 text-xs text-[#8C7E6D]" aria-label="Breadcrumb">
        <a href="{{ route('index') }}" class="hover:text-[#9A7318] transition">হোম</a>
        <span>/</span>
        <a href="{{ route('orders.track', ['order' => $order->order_number]) }}" class="hover:text-[#9A7318] transition">অর্ডার ট্র্যাকিং</a>
        <span>/</span>
        <span class="text-[#181512] font-semibold">পেমেন্ট অবস্থা</span>
    </nav>

    <div class="rounded-2xl border border-[#EBE1CF] bg-white shadow-xs overflow-hidden">
        <div class="px-6 py-5 sm:px-8 sm:py-6 border-b border-[#EBE1CF] bg-[#FAF7F0] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <span class="inline-flex items-center gap-1.5 rounded-full border border-[#E5D5B8] bg-[#FAF5EA] px-3 py-0.5 text-[11px] font-semibold text-[#8C6314]">
                    অর্ডার #{{ $order->order_number }}
                </span>
                <h1 class="mt-2 text-xl sm:text-2xl font-semibold text-[#181512]">
                    @if($order->payment_status === \App\Enums\PaymentStatus::Paid)
                        পেমেন্ট সম্পন্ন হয়েছে
                    @elseif($order->payment_method->isManual() && $order->payment_status === \App\Enums\PaymentStatus::Pending)
                        ম্যানুয়াল পেমেন্ট যাচাইয়ের অপেক্ষায়
                    @else
                        পেমেন্ট সম্পন্ন করুন
                    @endif
                </h1>
                <p class="mt-1 text-xs sm:text-sm text-[#6C5E4E]">
                    গ্রাহক: {{ $order->customer_name }} ({{ $order->customer_phone }})
                </p>
            </div>

            <div class="rounded-xl border border-[#E5D5B8] bg-white px-4 py-3 text-left sm:text-right shrink-0">
                <span class="text-[11px] text-[#8C7E6D] block">সর্বমোট অর্ডার মূল্য</span>
                <strong class="text-lg font-semibold font-mono text-[#181512]">৳ {{ number_format((float) $order->grand_total, 0) }}</strong>
                @if($canPay && $payableAmount > 0)
                    <span class="block text-xs text-[#8C6314] font-medium mt-0.5">
                        এখন পরিশোধযোগ্য: <span class="font-mono font-semibold">৳ {{ number_format($payableAmount, 0) }}</span>
                    </span>
                @endif
            </div>
        </div>

        <div class="p-6 sm:p-8 space-y-6">
            @if(session('payment_error'))
                <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs sm:text-sm text-red-700" role="alert">
                    {{ session('payment_error') }}
                </div>
            @endif

            @if(session('payment_warning'))
                <div class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-xs sm:text-sm text-amber-800" role="alert">
                    {{ session('payment_warning') }}
                </div>
            @endif

            @if($errors->any())
                <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-700" role="alert">
                    <p class="font-semibold mb-1">নিচের তথ্যগুলো সংশোধন করুন:</p>
                    <ul class="list-disc pl-5 space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if(! $canPay)
                <div class="rounded-xl border border-[#EBE1CF] bg-[#FAF7F0] p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <p class="text-sm font-semibold text-[#181512]">
                            বর্তমান পেমেন্ট মাধ্যম: {{ $order->payment_method->bengaliLabel() }}
                        </p>
                        <p class="text-xs text-[#6C5E4E] mt-1">
                            অর্ডারটির বর্তমান অবস্থা অনুযায়ী এই মুহূর্তে অতিরিক্ত পেমেন্টের প্রয়োজন নেই।
                        </p>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <a href="{{ route('orders.track', ['order' => $order->order_number]) }}" class="h-10 px-4 inline-flex items-center justify-center rounded-xl bg-[#181512] text-[#E8C96A] text-xs font-semibold hover:bg-[#25201A] transition" style="text-decoration:none;">
                            অর্ডার ট্র্যাক করুন
                        </a>
                        <a href="{{ route('orders.invoice', ['order' => $order, 'token' => $token]) }}" class="h-10 px-4 inline-flex items-center justify-center rounded-xl border border-[#D9CDB8] bg-white text-[#181512] text-xs font-semibold hover:bg-[#FAF5EA] transition" style="text-decoration:none;">
                            ইনভয়েস দেখুন
                        </a>
                    </div>
                </div>
            @else
                @if($canRetryBkash)
                    <div class="rounded-2xl border border-[#E2136E]/25 bg-[#FFF5F9] p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="space-y-1">
                            <div class="flex items-center gap-2">
                                <span class="inline-flex h-7 w-7 items-center justify-center rounded-lg bg-[#E2136E] text-white text-xs font-bold">b</span>
                                <h2 class="text-base font-semibold text-[#181512]">বিকাশ অনলাইন পেমেন্টের মাধ্যমে তাৎক্ষণিক পরিশোধ</h2>
                            </div>
                            <p class="text-xs sm:text-sm text-[#574B3E]">
                                বিকাশের অফিসিয়াল গেটওয়েতে গিয়ে ৳ {{ number_format($payableAmount, 0) }} তাৎক্ষণিক পরিশোধ করুন — অর্ডার স্বয়ংক্রিয়ভাবে যাচাই হয়ে যাবে।
                            </p>
                        </div>

                        <form action="{{ route('payments.bkash.retry', ['order' => $order]) }}" method="POST" class="shrink-0">
                            @csrf
                            <input type="hidden" name="token" value="{{ $token }}">
                            <button type="submit" class="w-full sm:w-auto h-11 px-6 rounded-xl bg-[#E2136E] hover:bg-[#C60F60] text-white text-xs sm:text-sm font-semibold transition cursor-pointer inline-flex items-center justify-center gap-2">
                                <span>আবার বিকাশ পেমেন্ট করুন</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                            </button>
                        </form>
                    </div>
                @endif

                @if(!empty($bkashPersonal['enabled']) || !empty($bankTransfer['enabled']) || $canSwitchToCod)
                    <div class="rounded-2xl border border-[#EBE1CF] bg-white p-5 sm:p-6">
                        <h2 class="text-base font-semibold text-[#181512]">অথবা অন্য পেমেন্ট মাধ্যম নির্বাচন করুন</h2>
                        <p class="text-xs text-[#6C5E4E] mt-1">অনলাইন পেমেন্টে সমস্যা হলে নিচের যেকোনো বিকল্প মাধ্যমে অর্ডারটির পেমেন্ট সম্পন্ন করতে পারেন।</p>

                        <form action="{{ route('payments.switch', ['order' => $order]) }}" method="POST" enctype="multipart/form-data" class="mt-5 space-y-5" id="switch-payment-form">
                            @csrf
                            <input type="hidden" name="token" value="{{ $token }}">

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                @if(!empty($bkashPersonal['enabled']))
                                    <label class="flex items-center gap-3 p-3.5 rounded-xl border border-[#D9CDB8] bg-[#FAF7F0] cursor-pointer hover:border-[#C9A84C] transition">
                                        <input type="radio" name="payment_method" value="bkash_personal" class="switch-method-radio" @checked($selectedSwitchMethod === 'bkash_personal')>
                                        <span class="text-xs sm:text-sm font-semibold text-[#181512]">বিকাশ পার্সোনাল (সেন্ড মানি)</span>
                                    </label>
                                @endif

                                @if(!empty($bankTransfer['enabled']) && count($bankAccounts) > 0)
                                    <label class="flex items-center gap-3 p-3.5 rounded-xl border border-[#D9CDB8] bg-[#FAF7F0] cursor-pointer hover:border-[#C9A84C] transition">
                                        <input type="radio" name="payment_method" value="bank_transfer" class="switch-method-radio" @checked($selectedSwitchMethod === 'bank_transfer')>
                                        <span class="text-xs sm:text-sm font-semibold text-[#181512]">ব্যাংক ট্রান্সফার / ডিপোজিট</span>
                                    </label>
                                @endif

                                @if($canSwitchToCod)
                                    <label class="flex items-center gap-3 p-3.5 rounded-xl border border-[#D9CDB8] bg-[#FAF7F0] cursor-pointer hover:border-[#C9A84C] transition">
                                        <input type="radio" name="payment_method" value="cod" class="switch-method-radio" @checked($selectedSwitchMethod === 'cod')>
                                        <span class="text-xs sm:text-sm font-semibold text-[#181512]">ক্যাশ অন ডেলিভারি (COD)</span>
                                    </label>
                                @endif
                            </div>

                            @if(!empty($bkashPersonal['enabled']))
                                <div id="switch-panel-bkash_personal" class="switch-panel {{ $selectedSwitchMethod === 'bkash_personal' ? '' : 'hidden' }} rounded-xl border border-[#E5D5B8] bg-[#FAF7F0] p-4 sm:p-5 space-y-4">
                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-white border border-[#EBE1CF] rounded-xl p-4">
                                        <div>
                                            <span class="text-[11px] text-[#8C7E6D] block">বিকাশ {{ ($bkashPersonal['account_type'] ?? 'personal') === 'agent' ? 'এজেন্ট' : 'পার্সোনাল' }} নম্বর</span>
                                            <div class="flex items-center gap-2 mt-1">
                                                <strong class="font-mono text-base font-semibold text-[#181512]" id="status-bkash-num">{{ $bkashPersonal['number'] ?? '' }}</strong>
                                                <button type="button" onclick="copyTextValue('{{ $bkashPersonal['number'] ?? '' }}', this)" class="px-2.5 py-1 rounded-lg border border-[#E5D5B8] bg-[#FAF5EA] text-[11px] font-semibold text-[#8C6314] hover:bg-[#F3EAD3] transition cursor-pointer">
                                                    কপি করুন
                                                </button>
                                            </div>
                                            <p class="text-xs text-[#6C5E4E] mt-1">{{ $bkashPersonal['instructions'] ?? '' }}</p>
                                        </div>
                                        @if(!empty($bkashPersonal['qr_url']))
                                            <img src="{{ $bkashPersonal['qr_url'] }}" alt="bKash QR Code" class="w-24 h-24 rounded-xl border border-[#EBE1CF] object-contain bg-white p-1 shrink-0">
                                        @endif
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-xs font-semibold text-[#4A3E2D] mb-1.5">আপনার বিকাশ নম্বর <span class="text-red-500">*</span></label>
                                            <input type="tel" name="sender_number" value="{{ old('sender_number') }}" placeholder="017XXXXXXXX" class="w-full h-11 px-3.5 rounded-xl border border-[#D9CDB8] bg-white text-xs sm:text-sm font-mono text-[#181512] focus:outline-none focus:border-[#C9A84C]">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-semibold text-[#4A3E2D] mb-1.5">Transaction ID (TrxID) <span class="text-red-500">*</span></label>
                                            <input type="text" name="transaction_id" value="{{ old('transaction_id') }}" placeholder="যেমন: BI92X7M1P0" class="w-full h-11 px-3.5 rounded-xl border border-[#D9CDB8] bg-white text-xs sm:text-sm font-mono uppercase text-[#181512] focus:outline-none focus:border-[#C9A84C]">
                                        </div>
                                    </div>
                                </div>
                            @endif

                            @if(!empty($bankTransfer['enabled']) && count($bankAccounts) > 0)
                                <div id="switch-panel-bank_transfer" class="switch-panel {{ $selectedSwitchMethod === 'bank_transfer' ? '' : 'hidden' }} rounded-xl border border-[#E5D5B8] bg-[#FAF7F0] p-4 sm:p-5 space-y-4">
                                    <p class="text-xs text-[#6C5E4E]">{{ $bankTransfer['instructions'] ?? '' }}</p>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                        @foreach($bankAccounts as $bank)
                                            <div class="rounded-xl border border-[#EBE1CF] bg-white p-3.5 text-xs space-y-1">
                                                <div class="flex items-center justify-between gap-2">
                                                    <strong class="text-sm text-[#181512]">{{ $bank['bank_name'] }}</strong>
                                                    <button type="button" onclick="copyTextValue('{{ $bank['account_number'] }}', this)" class="px-2 py-0.5 rounded-md border border-[#E5D5B8] bg-[#FAF5EA] text-[11px] font-semibold text-[#8C6314] cursor-pointer">নম্বর কপি</button>
                                                </div>
                                                @if($bank['branch_name'] !== '')
                                                    <p class="text-[#6C5E4E]">শাখা: {{ $bank['branch_name'] }}</p>
                                                @endif
                                                @if($bank['account_title'] !== '')
                                                    <p class="text-[#6C5E4E]">হিসাবের নাম: {{ $bank['account_title'] }}</p>
                                                @endif
                                                <p class="font-mono font-semibold text-[#181512]">A/C: {{ $bank['account_number'] }}</p>
                                                @if($bank['routing_number'] !== '')
                                                    <p class="font-mono text-[11px] text-[#8C7E6D]">Routing: {{ $bank['routing_number'] }}</p>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-xs font-semibold text-[#4A3E2D] mb-1.5">কোন ব্যাংকে পাঠিয়েছেন <span class="text-red-500">*</span></label>
                                            <select name="bank_id" class="w-full h-11 px-3.5 rounded-xl border border-[#D9CDB8] bg-white text-xs sm:text-sm text-[#181512] focus:outline-none focus:border-[#C9A84C]">
                                                <option value="">ব্যাংক নির্বাচন করুন</option>
                                                @foreach($bankAccounts as $bank)
                                                    <option value="{{ $bank['id'] }}" @selected(old('bank_id') === $bank['id'])>
                                                        {{ $bank['bank_name'] }} ({{ $bank['account_number'] }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-semibold text-[#4A3E2D] mb-1.5">ট্রান্সফারের মাধ্যম <span class="text-red-500">*</span></label>
                                            <select name="transfer_type" class="w-full h-11 px-3.5 rounded-xl border border-[#D9CDB8] bg-white text-xs sm:text-sm text-[#181512] focus:outline-none focus:border-[#C9A84C]">
                                                <option value="ibanking" @selected(old('transfer_type', 'ibanking') === 'ibanking')>অনলাইন / অ্যাপ ট্রান্সফার (BEFTN / NPSB / RTGS)</option>
                                                <option value="branch_deposit" @selected(old('transfer_type') === 'branch_deposit')>সরাসরি ব্যাংক ব্রাঞ্চ ডিপোজিট</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-semibold text-[#4A3E2D] mb-1.5">প্রেরকের অ্যাকাউন্ট নাম <span class="text-red-500">*</span></label>
                                            <input type="text" name="sender_name" value="{{ old('sender_name') }}" placeholder="যিনি টাকা পাঠিয়েছেন তাঁর নাম" class="w-full h-11 px-3.5 rounded-xl border border-[#D9CDB8] bg-white text-xs sm:text-sm text-[#181512] focus:outline-none focus:border-[#C9A84C]">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-semibold text-[#4A3E2D] mb-1.5">Transaction Reference / TrxID <span class="text-[11px] font-normal text-[#8C7E6D]">(রসিদ দিলে ঐচ্ছিক)</span></label>
                                            <input type="text" name="transaction_id" value="{{ old('transaction_id') }}" placeholder="ট্রানজেকশন রেফারেন্স নম্বর" class="w-full h-11 px-3.5 rounded-xl border border-[#D9CDB8] bg-white text-xs sm:text-sm font-mono uppercase text-[#181512] focus:outline-none focus:border-[#C9A84C]">
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <div id="switch-proof-wrapper" class="{{ in_array($selectedSwitchMethod, ['bkash_personal', 'bank_transfer'], true) ? '' : 'hidden' }} rounded-xl border border-[#EBE1CF] bg-white p-4">
                                <label class="block text-xs font-semibold text-[#4A3E2D] mb-1.5">
                                    পেমেন্ট স্ক্রিনশট / ব্যাংক ডিপোজিট রসিদ (JPG, PNG, WebP বা PDF — সর্বোচ্চ 5 MB)
                                </label>
                                <input type="file" name="payment_proof" accept=".jpg,.jpeg,.png,.webp,.pdf" class="block w-full text-xs text-[#6C5E4E] file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border file:border-[#E5D5B8] file:bg-[#FAF5EA] file:text-[#8C6314] file:font-semibold hover:file:bg-[#F3EAD3]">
                            </div>

                            @if($canSwitchToCod)
                                <div id="switch-panel-cod" class="switch-panel {{ $selectedSwitchMethod === 'cod' ? '' : 'hidden' }} rounded-xl border border-[#E5D5B8] bg-[#FAF7F0] p-4 text-xs text-[#574B3E]">
                                    পণ্য হাতে পাওয়ার পর ডেলিভারিম্যানের কাছে সম্পূর্ণ টাকা (৳ {{ number_format((float) $order->grand_total - (float) $order->wallet_deduction, 0) }}) নগদে পরিশোধ করবেন।
                                </div>
                            @endif

                            <div class="pt-2">
                                <button type="submit" class="h-11 px-6 rounded-xl bg-[#181512] hover:bg-[#25201A] text-[#E8C96A] border border-[#C9A84C]/50 text-xs sm:text-sm font-semibold transition cursor-pointer">
                                    পেমেন্ট তথ্য জমা দিন ও অর্ডার নিশ্চিত করুন
                                </button>
                            </div>
                        </form>
                    </div>
                @endif
            @endif
        </div>
    </div>
</main>

<script>
    function copyTextValue(text, btn) {
        if (!text) return;
        navigator.clipboard?.writeText(text).then(function () {
            const orig = btn.textContent;
            btn.textContent = 'কপি হয়েছে!';
            setTimeout(() => { btn.textContent = orig; }, 1600);
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        const radios = document.querySelectorAll('.switch-method-radio');
        const panels = document.querySelectorAll('.switch-panel');
        const proofBox = document.getElementById('switch-proof-wrapper');

        function syncSwitchUI() {
            const checked = document.querySelector('.switch-method-radio:checked');
            const val = checked ? checked.value : '';

            panels.forEach(p => {
                p.classList.add('hidden');
                p.querySelectorAll('input, select').forEach(el => { el.disabled = true; });
            });

            if (val) {
                const target = document.getElementById('switch-panel-' + val);
                if (target) {
                    target.classList.remove('hidden');
                    target.querySelectorAll('input, select').forEach(el => { el.disabled = false; });
                }
            }

            if (proofBox) {
                const showProof = val === 'bkash_personal' || val === 'bank_transfer';
                proofBox.classList.toggle('hidden', !showProof);
                proofBox.querySelectorAll('input').forEach(el => { el.disabled = !showProof; });
            }
        }

        radios.forEach(r => r.addEventListener('change', syncSwitchUI));
        syncSwitchUI();
    });
</script>
</x-layouts.app>
