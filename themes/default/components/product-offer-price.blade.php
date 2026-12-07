<div {{ $attributes->class(['flex flex-wrap items-baseline gap-x-2 gap-y-1']) }}>
    <span class="text-lg font-bold text-slate-950">
        {{ $quote->currency }} {{ $quote->finalTotal() }}
    </span>

    @if ($quote->hasDiscount())
        <span class="text-sm text-slate-500 line-through">
            {{ $quote->currency }} {{ $quote->originalTotal() }}
        </span>

        <span class="rounded-full bg-amber-100 px-2 py-0.5 text-xs font-semibold text-amber-900">
            {{ $quote->offer->badge_text ?: $quote->offer->name }}
        </span>
    @endif
</div>
