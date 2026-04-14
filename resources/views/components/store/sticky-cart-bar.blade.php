{{-- Sticky Cart Bar --}}
<div
    x-show="cart.item_count > 0"
    x-cloak
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="translate-y-full opacity-0"
    x-transition:enter-end="translate-y-0 opacity-100"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="translate-y-0 opacity-100"
    x-transition:leave-end="translate-y-full opacity-0"
    class="fixed inset-x-0 bottom-0 z-40 px-3 pb-4"
>
    <div class="mx-auto w-full max-w-[560px]">
        <button
            type="button"
            class="press-effect flex w-full items-center justify-between gap-3 rounded-2xl bg-emerald-600 px-4 py-3.5 text-white shadow-brand-lg transition hover:bg-emerald-700 active:bg-emerald-800"
            @click="cartOpen = true"
            aria-label="Buka keranjang belanja"
        >
            {{-- Left: icon + count + label --}}
            <div class="flex items-center gap-3">
                <div class="relative">
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-white/20">
                        <svg class="h-4.5 w-4.5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                        </svg>
                    </div>
                    {{-- Badge --}}
                    <span
                        x-text="cart.item_count"
                        class="absolute -right-1.5 -top-1.5 flex h-5 w-5 items-center justify-center rounded-full bg-amber-400 text-[10px] font-bold text-amber-900 shadow"
                    ></span>
                </div>
                <div class="text-left">
                    <p class="text-sm font-semibold text-white leading-tight">Lihat Keranjang</p>
                    <p class="text-xs text-emerald-100 leading-tight" x-text="`${cart.item_count} item`"></p>
                </div>
            </div>

            {{-- Right: total price --}}
            <div class="flex items-center gap-2">
                <span class="text-base font-bold text-white" x-text="formatRupiah(cart.subtotal_amount)"></span>
                <svg class="h-4 w-4 text-emerald-200" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                </svg>
            </div>
        </button>
    </div>
</div>
