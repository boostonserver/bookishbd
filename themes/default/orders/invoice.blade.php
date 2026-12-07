<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice {{ $order->order_number }}</title>
    @vite(['resources/css/frontend.css'])
    <link rel="stylesheet" href="{{ asset('themes/default/assets/css/style.css') }}?v={{ filemtime(public_path('themes/default/assets/css/style.css')) }}">
    <style>@media print {.no-print{display:none!important} body{background:#fff!important}}</style>
</head>
<body class="bg-royal-light text-text-brown min-h-screen p-6 md:p-12 font-sans flex flex-col items-center">
<div class="w-full max-w-3xl bg-white border-2 border-border-gold rounded-3xl p-8 shadow-xl space-y-6">
    <div class="flex justify-between items-start border-b border-border-gold/40 pb-5">
        <div>
            <div class="font-sans font-bold text-lg">GRANTHO<span class="text-text-gold">BAZAR</span></div>
            <p class="text-[10px] text-gray-500 mt-1">ই-কমার্স অর্ডার ইনভয়েস</p>
        </div>
        <div class="text-right">
            <h1 class="font-sans text-xl font-bold text-text-gold uppercase">Receipt / Invoice</h1>
            <p class="text-[10px] text-gray-500 font-mono">Invoice: {{ $order->order_number }}</p>
            <p class="text-[10px] text-gray-500">তারিখ: {{ optional($order->placed_at)->format('d M Y') }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-[11px] text-gray-600">
        <div>
            <span class="font-bold text-text-brown uppercase block mb-1">বিলিং / শিপিং:</span>
            <p class="font-bold text-text-brown">{{ $order->customer_name }}</p>
            <p>মোবাইল: {{ $order->customer_phone }}</p>
            <p>{{ $order->shipping_address_line_1 }}, {{ $order->shipping_area }}, {{ $order->shipping_district }}</p>
        </div>
        <div class="md:text-right">
            <span class="font-bold text-text-brown uppercase block mb-1">পেমেন্ট:</span>
            <p>{{ $order->payment_method->bengaliLabel() }}</p>
            <p>{{ str($order->payment_status->value)->headline() }}</p>
            @php
                $latestInvoicePayment = $order->payments
                    ->where('method', '!=', \App\Enums\PaymentMethod::Wallet->value)
                    ->sortByDesc('id')
                    ->first();
            @endphp
            @if($latestInvoicePayment?->provider_transaction_id)
                <p class="font-mono text-[10px] text-text-gold">TrxID: {{ $latestInvoicePayment->provider_transaction_id }}</p>
            @endif
            <p class="mt-1 font-bold">Order type: {{ str($order->order_kind)->headline() }}</p>
            @if($order->contains_preorder && $order->preorder_fulfillment_status)
                <p>Pre-order: {{ str($order->preorder_fulfillment_status)->headline() }}</p>
            @endif
        </div>
    </div>

    <div class="border border-border-gold rounded-2xl overflow-hidden text-xs">
        <table class="w-full text-left">
            <thead class="bg-royal-gold border-b border-border-gold"><tr><th class="p-3">আইটেম</th><th class="p-3 text-center">পরিমাণ</th><th class="p-3 text-right">ইউনিট মূল্য</th><th class="p-3 text-right">মোট</th></tr></thead>
            <tbody>
            @foreach($order->items as $item)
                <tr class="border-b border-border-gold/20">
                    <td class="p-3">
                        <strong>{{ $item->name }}</strong>
                        <span class="ml-1 rounded-full border border-border-gold bg-royal-gold px-2 py-0.5 text-[8px] font-extrabold uppercase text-text-gold">{{ $item->line_type }}</span>
                        @if($item->preOrderConfiguration)
                            <span class="ml-1 rounded-full border border-indigo-200 bg-indigo-50 px-2 py-0.5 text-[8px] font-extrabold uppercase text-indigo-700">{{ $item->preOrderConfiguration->status->label() }}</span>
                        @endif
                        <br><span class="text-gray-500">{{ $item->sku }}</span>
                        @if($item->fulfillment_not_before)
                            <br><span class="text-[9px] font-bold text-indigo-700">Expected release: {{ $item->fulfillment_not_before->format('d M Y') }}</span>
                        @endif
                    </td>
                    <td class="p-3 text-center">{{ $item->quantity }}</td>
                    <td class="p-3 text-right font-mono">৳ {{ number_format((float) $item->unit_price, 0) }}</td>
                    <td class="p-3 text-right font-mono">৳ {{ number_format((float) $item->line_total, 0) }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>

    <div class="flex justify-end pt-3 text-xs">
        <div class="w-72 space-y-1.5 font-bold text-gray-700">
            <div class="flex justify-between"><span>সাবটোটাল:</span><span>৳ {{ number_format((float) $order->subtotal, 0) }}</span></div>
            <div class="flex justify-between"><span>ছাড়:</span><span>-৳ {{ number_format((float) $order->discount_total, 0) }}</span></div>
            <div class="flex justify-between"><span>কুরিয়ার:</span><span>৳ {{ number_format((float) $order->shipping_total, 0) }}</span></div>
            <div class="flex justify-between text-base text-text-gold pt-2 border-t border-border-gold/30"><span>সর্বমোট:</span><span>৳ {{ number_format((float) $order->grand_total, 0) }}</span></div>
            <div class="flex justify-between rounded bg-emerald-50 px-2 py-1 text-emerald-800"><span>এখন পরিশোধযোগ্য:</span><span>৳ {{ number_format((float) $order->amount_due_now, 0) }}</span></div>
            <div class="flex justify-between rounded bg-gray-100 px-2 py-1"><span>বাকি:</span><span>৳ {{ number_format((float) $order->balance_due, 0) }}</span></div>
        </div>
    </div>

    <div class="flex justify-center pt-6 border-t border-borderGold/30 no-print">
        <button onclick="window.print()" class="inline-flex items-center gap-2 px-6 py-2.5 bg-gradient-to-r from-gold to-[#E8C96A] text-[#12100E] font-bold text-xs rounded-xl shadow-md hover:brightness-105 transition">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="6 9 6 2 18 2 18 9"></polyline>
                <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                <rect x="6" y="14" width="12" height="8"></rect>
            </svg>
            <span>চালান প্রিন্ট / PDF</span>
        </button>
    </div>
</div>
</body>
</html>
