@props([
    'product',
    'defaultVariant',
    'quantity' => 0,
])

@php
    $isPurchasable = $defaultVariant
        && $product->is_active
        && $defaultVariant->is_active
        && $defaultVariant->is_in_stock;

    $displayPrice      = $defaultVariant?->price_amount ?? 0;
    $compareAtPrice    = $defaultVariant?->compare_at_amount ?? 0;
    $hasDiscount       = $compareAtPrice > $displayPrice;
    $variantId         = $defaultVariant?->id ?? 0;

    // For search data attributes
    $allVariantLabels  = $product->variants->pluck('variant_label')->filter()->join(' ');
@endphp

<article
    class="group relative flex h-full flex-col overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-card transition-shadow hover:shadow-card-lg"
    data-product-name="{{ $product->name }}"
    data-variant-label="{{ $allVariantLabels }}"
>
    {{-- Product image --}}
    <div class="relative overflow-hidden bg-slate-50" style="aspect-ratio: 1/1;">
        @if ($product->image_path)
            <img
                src="{{ asset($product->image_path) }}"
                alt="{{ $product->name }}"
                class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-[1.03]"
                loading="lazy"
            >
        @else
            <div class="flex h-full w-full flex-col items-center justify-center bg-gradient-to-br from-slate-100 to-slate-200">
                <span class="text-3xl font-extrabold text-slate-300">{{ strtoupper(substr($product->name, 0, 1)) }}</span>
            </div>
        @endif

        {{-- Discount badge --}}
        @if ($hasDiscount)
            @php
                $discountPct = round((($compareAtPrice - $displayPrice) / $compareAtPrice) * 100);
            @endphp
            <span class="absolute left-2 top-2 rounded-lg bg-rose-500 px-1.5 py-0.5 text-[10px] font-bold text-white shadow">
                -{{ $discountPct }}%
            </span>
        @endif

        {{-- Out of stock overlay --}}
        @unless ($isPurchasable)
            <div class="absolute inset-0 flex items-center justify-center bg-white/70 backdrop-blur-[2px]">
                <span class="rounded-full bg-slate-800/80 px-3 py-1 text-xs font-semibold text-white">Habis</span>
            </div>
        @endunless
    </div>

    {{-- Card body --}}
    <div class="flex flex-1 flex-col p-3">
        {{-- Name --}}
        <h3 class="line-clamp-2 text-[13px] font-semibold leading-[1.35] text-slate-800">{{ $product->name }}</h3>

        {{-- Variant label if exists --}}
        @if ($defaultVariant?->variant_label)
            <p class="mt-1 text-[11px] text-slate-400">{{ $defaultVariant->variant_label }}</p>
        @endif

        {{-- Price --}}
        <div class="mt-2 flex-1">
            @if ($hasDiscount)
                <p class="text-[11px] font-medium text-slate-400 line-through">Rp{{ number_format($compareAtPrice, 0, ',', '.') }}</p>
                <p class="text-[14px] font-extrabold tracking-tight text-rose-600">Rp{{ number_format($displayPrice, 0, ',', '.') }}</p>
            @else
                <p class="text-[14px] font-extrabold tracking-tight text-slate-900">Rp{{ number_format($displayPrice, 0, ',', '.') }}</p>
            @endif
        </div>

        {{-- Add to cart / Qty stepper --}}
        <div
            class="mt-3 shrink-0"
            x-data="{
                get qty() { return cart.quantity_map[{{ $variantId }}] ?? 0; }
            }"
        >
            @if ($defaultVariant && $isPurchasable)

                {{-- Quantity stepper (shown when qty > 0) --}}
                <div
                    x-show="qty > 0"
                    x-cloak
                    x-transition:enter="transition ease-out duration-150"
                    x-transition:enter-start="opacity-0 scale-95"
                    x-transition:enter-end="opacity-100 scale-100"
                    class="flex items-center justify-between rounded-xl border border-emerald-200 bg-emerald-50 p-0.5"
                >
                    <button
                        type="button"
                        class="press-effect flex h-8 w-8 items-center justify-center rounded-lg text-emerald-700 transition hover:bg-emerald-100 active:bg-emerald-200 disabled:opacity-50"
                        @click="updateCartItem({{ $variantId }}, qty - 1)"
                        :disabled="isUpdating({{ $variantId }})"
                        aria-label="Kurangi"
                    >
                        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14" />
                        </svg>
                    </button>
                    <span
                        x-text="qty"
                        class="min-w-[24px] text-center text-[13px] font-bold text-slate-900"
                    ></span>
                    <button
                        type="button"
                        class="press-effect flex h-8 w-8 items-center justify-center rounded-lg text-emerald-700 transition hover:bg-emerald-100 active:bg-emerald-200 disabled:opacity-50"
                        @click="updateCartItem({{ $variantId }}, qty + 1)"
                        :disabled="isUpdating({{ $variantId }})"
                        aria-label="Tambah"
                    >
                        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                    </button>
                </div>

                {{-- Add button (shown when qty = 0) --}}
                <button
                    type="button"
                    x-show="qty === 0"
                    class="press-effect flex w-full items-center justify-center gap-1.5 rounded-xl bg-emerald-600 py-2 text-[13px] font-semibold text-white shadow-sm transition hover:bg-emerald-700 active:bg-emerald-800 disabled:opacity-60"
                    @click="addToCart({{ $variantId }})"
                    :disabled="isUpdating({{ $variantId }})"
                    aria-label="Tambah {{ $product->name }} ke keranjang"
                >
                    <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Tambah
                </button>

            @elseif ($defaultVariant && !$isPurchasable)
                <button
                    type="button"
                    disabled
                    class="flex w-full items-center justify-center rounded-xl border border-slate-200 bg-slate-50 py-2 text-[13px] font-medium text-slate-400 cursor-not-allowed"
                >
                    Habis
                </button>
            @endif
        </div>
    </div>
</article>
