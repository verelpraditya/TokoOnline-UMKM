{{-- Backdrop --}}
<div
    x-show="cartOpen"
    x-cloak
    x-transition:enter="transition ease-out duration-200"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in duration-150"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    class="fixed inset-0 z-50 bg-slate-950/50 backdrop-blur-[2px]"
    @click="cartOpen = false"
></div>

{{-- Drawer --}}
<aside
    x-show="cartOpen"
    x-cloak
    x-transition:enter="transition ease-[cubic-bezier(0.32,0.72,0,1)] duration-300"
    x-transition:enter-start="translate-y-full"
    x-transition:enter-end="translate-y-0"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="translate-y-0"
    x-transition:leave-end="translate-y-full"
    class="fixed inset-x-0 bottom-0 z-50 mx-auto flex max-h-[88vh] w-full max-w-[560px] flex-col overflow-hidden rounded-t-3xl bg-white shadow-drawer"
    role="dialog"
    aria-modal="true"
    aria-labelledby="mini-cart-title"
>
    {{-- Drag handle --}}
    <div class="flex justify-center pt-3 pb-1">
        <div class="h-1 w-10 rounded-full bg-slate-200"></div>
    </div>

    {{-- Header --}}
    <div class="flex items-center justify-between px-5 py-3">
        <div>
            <h2 id="mini-cart-title" class="text-lg font-bold text-slate-900">Keranjang Belanja</h2>
            <p class="mt-0.5 text-sm text-slate-400" x-text="cart.item_count > 0 ? `${cart.item_count} produk ditambahkan` : 'Belum ada produk'"></p>
        </div>
        <button
            type="button"
            class="press-effect flex h-8 w-8 items-center justify-center rounded-full bg-slate-100 text-slate-500 hover:bg-slate-200 hover:text-slate-700 focus:outline-none"
            @click="cartOpen = false"
            aria-label="Tutup keranjang"
        >
            <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    {{-- Scrollable body --}}
    <div class="flex-1 overflow-y-auto overscroll-contain px-4 pb-2">

        {{-- Empty state --}}
        <div
            x-show="cart.items.length === 0"
            class="flex flex-col items-center justify-center rounded-2xl border border-dashed border-slate-200 bg-slate-50 px-6 py-12 text-center my-2"
        >
            <div class="mb-3 flex h-14 w-14 items-center justify-center rounded-full bg-white shadow-card">
                <svg class="h-7 w-7 text-slate-300" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                </svg>
            </div>
            <h3 class="text-sm font-semibold text-slate-700">Keranjang masih kosong</h3>
            <p class="mt-1.5 text-xs text-slate-400 leading-relaxed">Tambahkan produk dari katalog<br>untuk mulai belanja.</p>
        </div>

        {{-- Item list --}}
        <div class="space-y-3 py-2" x-show="cart.items.length > 0">
            <template x-for="item in cart.items" :key="item.variant_id">
                <div class="flex items-center gap-3 rounded-2xl border border-slate-100 bg-white p-3 shadow-card">

                    {{-- Thumbnail --}}
                    <div class="h-14 w-14 shrink-0 overflow-hidden rounded-xl bg-slate-100">
                        <template x-if="item.image_url">
                            <img :src="item.image_url" :alt="item.product_name" class="h-full w-full object-cover">
                        </template>
                        <template x-if="!item.image_url">
                            <div class="flex h-full w-full items-center justify-center text-lg font-bold text-slate-300">
                                <span x-text="(item.product_name || '?')[0].toUpperCase()"></span>
                            </div>
                        </template>
                    </div>

                    {{-- Info --}}
                    <div class="min-w-0 flex-1">
                        <div class="flex items-start justify-between gap-2">
                            <p class="line-clamp-1 text-[13px] font-semibold text-slate-800" x-text="item.product_name"></p>
                            <button
                                type="button"
                                class="press-effect shrink-0 rounded-lg p-1 text-slate-300 hover:bg-rose-50 hover:text-rose-500 transition"
                                @click="removeCartItem(item.variant_id)"
                                aria-label="Hapus produk"
                            >
                                <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                </svg>
                            </button>
                        </div>
                        <p class="text-[11px] text-slate-400" x-text="item.variant_label || ''"></p>

                        {{-- Price + stepper --}}
                        <div class="mt-2 flex items-center justify-between">
                            <div>
                                <p class="text-sm font-bold text-slate-900" x-text="formatRupiah(item.line_total_amount)"></p>
                                <p class="text-[11px] text-slate-400" x-text="`${formatRupiah(item.unit_price_amount)} / item`"></p>
                            </div>

                            <div class="flex items-center gap-1 rounded-xl border border-slate-200 bg-slate-50 p-0.5">
                                <button
                                    type="button"
                                    class="press-effect flex h-7 w-7 items-center justify-center rounded-lg text-slate-600 hover:bg-white hover:text-slate-900 transition"
                                    @click="updateCartItem(item.variant_id, item.qty - 1)"
                                    aria-label="Kurangi"
                                >
                                    <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14" />
                                    </svg>
                                </button>
                                <span class="min-w-[24px] text-center text-[13px] font-bold text-slate-900" x-text="item.qty"></span>
                                <button
                                    type="button"
                                    class="press-effect flex h-7 w-7 items-center justify-center rounded-lg text-slate-600 hover:bg-white hover:text-slate-900 transition"
                                    @click="updateCartItem(item.variant_id, item.qty + 1)"
                                    aria-label="Tambah"
                                >
                                    <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </div>

    {{-- Footer --}}
    <div class="border-t border-slate-100 bg-white px-4 py-4">
        <div class="mb-3 flex items-center justify-between">
            <p class="text-sm text-slate-500">Subtotal <span class="text-slate-300">·</span> <span x-text="`${cart.item_count} item`" class="font-medium text-slate-600"></span></p>
            <p class="text-lg font-extrabold text-slate-900" x-text="formatRupiah(cart.subtotal_amount)"></p>
        </div>

        <a
            href="{{ route('store.checkout.show') }}"
            class="btn-primary w-full justify-center text-sm"
            :class="cart.item_count === 0 ? 'pointer-events-none opacity-50' : ''"
        >
            Lanjut Checkout
            <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
            </svg>
        </a>
    </div>
</aside>
