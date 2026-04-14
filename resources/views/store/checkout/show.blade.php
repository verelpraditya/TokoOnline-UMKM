@extends('layouts.store')

@section('title', 'Checkout · ' . config('app.name', 'Artha Berkah Jaya'))

@section('content')
<div
    class="flex min-h-screen flex-col bg-slate-50"
    x-data="{
        fulfillment: '{{ old('fulfillment_method', 'pickup') }}',
        payment: '{{ old('payment_method', 'cash_outlet') }}',
        submitting: false,
        showConfirm: false,
        openConfirm() { this.showConfirm = true },
        closeConfirm() { this.showConfirm = false },
        confirmAndSubmit() {
            this.showConfirm = false;
            this.submitting = true;
            this.$nextTick(() => this.$refs.checkoutForm.submit());
        },
        get paymentLabel() {
            if (this.payment === 'qris_pakasir') return 'QRIS';
            return this.fulfillment === 'delivery' ? 'COD — Bayar di Tempat' : 'Cash di Outlet';
        },
        get fulfillmentLabel() {
            return this.fulfillment === 'delivery' ? 'Diantar ke Alamat' : 'Ambil Sendiri di Outlet';
        },
    }"
>

    <header class="sticky top-0 z-20 border-b border-slate-100 bg-white px-4 py-3">
        <div class="flex items-center gap-3">
            <a
                href="{{ route('store.home') }}"
                class="press-effect flex h-9 w-9 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-500 shadow-card hover:border-slate-300 hover:text-slate-800 transition"
                aria-label="Kembali ke katalog"
            >
                <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                </svg>
            </a>
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-widest text-emerald-600">Checkout</p>
                <h1 class="text-base font-extrabold text-slate-900 leading-tight">Selesaikan Pesanan</h1>
            </div>
        </div>
    </header>

    <main class="flex-1 px-4 py-5 pb-8 space-y-4">

        @if ($errors->has('cart'))
            <div class="rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-700 flex items-center gap-2">
                <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                </svg>
                {{ $errors->first('cart') }}
            </div>
        @endif

        {{-- Order Summary --}}
        <section class="card-lg overflow-hidden">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-widest text-slate-400">Ringkasan</p>
                    <h2 class="mt-0.5 text-base font-bold text-slate-900">Pesanan Anda</h2>
                </div>
                <span class="badge-green">{{ $pricing['item_count'] }} item</span>
            </div>

            <div class="divide-y divide-slate-50 px-4 py-2">
                @foreach ($pricing['items'] as $item)
                    <div class="flex items-center gap-3 py-3">
                        <div class="h-12 w-12 shrink-0 overflow-hidden rounded-xl bg-slate-100">
                            @if ($item['image_url'])
                                <img src="{{ $item['image_url'] }}" alt="{{ $item['product_name'] }}" class="h-full w-full object-cover">
                            @else
                                <div class="flex h-full w-full items-center justify-center text-sm font-bold text-slate-300">
                                    {{ strtoupper(substr($item['product_name'], 0, 1)) }}
                                </div>
                            @endif
                        </div>

                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold text-slate-800">{{ $item['product_name'] }}</p>
                            <p class="text-xs text-slate-400">{{ $item['variant_label'] ?: 'Varian utama' }} &middot; {{ 'Rp'.number_format($item['unit_price_amount'], 0, ',', '.') }}</p>
                        </div>

                        <div class="shrink-0 text-right">
                            <p class="text-sm font-bold text-slate-900">{{ 'Rp'.number_format($item['line_total_amount'], 0, ',', '.') }}</p>
                            <span class="inline-block rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-bold text-slate-500">&times;{{ $item['qty'] }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <form
            method="POST"
            action="{{ route('store.checkout.store') }}"
            x-ref="checkoutForm"
            class="space-y-4"
        >
            @csrf

            {{-- Fulfillment Method --}}
            <section class="card-lg p-5">
                <p class="text-[11px] font-bold uppercase tracking-widest text-slate-400">Pengiriman</p>
                <h2 class="mt-0.5 mb-4 text-base font-bold text-slate-900">Cara Menerima Pesanan</h2>

                <div class="grid grid-cols-2 gap-3">
                    {{-- Pickup --}}
                    <label
                        class="press-effect relative flex cursor-pointer flex-col items-center gap-2.5 rounded-2xl border-2 p-4 text-center transition-all duration-200"
                        :class="fulfillment === 'pickup'
                            ? 'border-emerald-600 bg-emerald-600 shadow-md shadow-emerald-200/50'
                            : 'border-slate-200 bg-white hover:border-slate-300 hover:shadow-sm'"
                    >
                        <input type="radio" name="fulfillment_method" value="pickup" x-model="fulfillment" class="sr-only">
                        <span
                            class="flex h-12 w-12 items-center justify-center rounded-2xl transition-colors duration-200"
                            :class="fulfillment === 'pickup' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-400'"
                        >
                            <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016c.896 0 1.7-.393 2.25-1.015a3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.189-1.19A1.5 1.5 0 0 1 5.378 3h13.243a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72M6.75 18h3.75a.75.75 0 0 0 .75-.75V13.5a.75.75 0 0 0-.75-.75H6.75a.75.75 0 0 0-.75.75v3.75c0 .414.336.75.75.75Z" />
                            </svg>
                        </span>
                        <div>
                            <p class="text-sm font-bold transition-colors duration-200" :class="fulfillment === 'pickup' ? 'text-white' : 'text-slate-700'">Ambil Sendiri</p>
                            <p class="mt-0.5 text-[11px] transition-colors duration-200" :class="fulfillment === 'pickup' ? 'text-white/70' : 'text-slate-400'">Datang ke outlet</p>
                        </div>
                    </label>

                    {{-- Delivery --}}
                    <label
                        class="press-effect relative flex cursor-pointer flex-col items-center gap-2.5 rounded-2xl border-2 p-4 text-center transition-all duration-200"
                        :class="fulfillment === 'delivery'
                            ? 'border-blue-500 bg-blue-500 shadow-md shadow-blue-200/50'
                            : 'border-slate-200 bg-white hover:border-slate-300 hover:shadow-sm'"
                    >
                        <input type="radio" name="fulfillment_method" value="delivery" x-model="fulfillment" class="sr-only">
                        <span
                            class="flex h-12 w-12 items-center justify-center rounded-2xl transition-colors duration-200"
                            :class="fulfillment === 'delivery' ? 'bg-white/20 text-white' : 'bg-blue-50 text-blue-400'"
                        >
                            <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12" />
                            </svg>
                        </span>
                        <div>
                            <p class="text-sm font-bold transition-colors duration-200" :class="fulfillment === 'delivery' ? 'text-white' : 'text-slate-700'">Diantar</p>
                            <p class="mt-0.5 text-[11px] transition-colors duration-200" :class="fulfillment === 'delivery' ? 'text-white/70' : 'text-slate-400'">Kirim ke alamat</p>
                        </div>
                    </label>
                </div>

                @error('fulfillment_method')
                    <p class="mt-2 text-xs text-rose-600">{{ $message }}</p>
                @enderror

                {{-- Delivery fields (simplified) --}}
                <div
                    x-show="fulfillment === 'delivery'"
                    x-cloak
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 -translate-y-2"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    class="mt-4 space-y-3"
                >
                    <div class="rounded-2xl border border-blue-100 bg-blue-50/60 px-4 py-3 text-xs text-blue-700">
                        <p class="font-semibold">Informasi Pengiriman</p>
                        <p class="mt-0.5 opacity-80">Isi alamat tujuan pengiriman.</p>
                    </div>

                    {{-- Alamat Lengkap --}}
                    <div>
                        <label for="delivery_address" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Alamat Lengkap <span class="text-rose-500">*</span>
                        </label>
                        <textarea
                            id="delivery_address"
                            name="delivery_address"
                            rows="3"
                            placeholder="Nama jalan, nomor rumah, RT/RW, kelurahan, kecamatan..."
                            class="input-base resize-none"
                        >{{ old('delivery_address') }}</textarea>
                        @error('delivery_address')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Catatan kurir --}}
                    <div>
                        <label for="delivery_notes" class="block text-xs font-semibold text-slate-700 mb-1.5">Catatan untuk Kurir</label>
                        <input
                            id="delivery_notes"
                            name="delivery_notes"
                            type="text"
                            value="{{ old('delivery_notes') }}"
                            placeholder="Contoh: Titip ke satpam jika tidak ada"
                            class="input-base"
                        >
                    </div>
                </div>
            </section>

            {{-- Customer Data --}}
            <section class="card-lg p-5">
                <p class="text-[11px] font-bold uppercase tracking-widest text-slate-400">Data Pembeli</p>
                <h2 class="mt-0.5 mb-4 text-base font-bold text-slate-900">Informasi Anda</h2>

                <div class="space-y-4">
                    <div>
                        <label for="customer_name" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Nama Lengkap <span class="text-rose-500">*</span>
                        </label>
                        <input
                            id="customer_name"
                            name="customer_name"
                            type="text"
                            value="{{ old('customer_name') }}"
                            placeholder="Nama Anda"
                            required
                            class="input-base"
                        >
                        @error('customer_name')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="customer_phone" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            No. HP / WhatsApp <span class="text-rose-500">*</span>
                        </label>
                        <input
                            id="customer_phone"
                            name="customer_phone"
                            type="text"
                            inputmode="numeric"
                            value="{{ old('customer_phone') }}"
                            placeholder="08xxxxxxxxxx"
                            required
                            class="input-base"
                        >
                        @error('customer_phone')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="customer_note" class="block text-xs font-semibold text-slate-700 mb-1.5">Catatan Pesanan</label>
                        <textarea
                            id="customer_note"
                            name="customer_note"
                            rows="2"
                            placeholder="Opsional — misal: minta plastik terpisah"
                            class="input-base resize-none"
                        >{{ old('customer_note') }}</textarea>
                        @error('customer_note')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </section>

            {{-- Payment Method --}}
            <section class="card-lg p-5">
                <p class="text-[11px] font-bold uppercase tracking-widest text-slate-400">Pembayaran</p>
                <h2 class="mt-0.5 mb-4 text-base font-bold text-slate-900">Metode Pembayaran</h2>

                <div class="space-y-3">
                    {{-- Cash / COD --}}
                    <label
                        class="press-effect flex cursor-pointer items-center gap-4 rounded-2xl border-2 p-4 transition-all duration-200"
                        :class="payment === 'cash_outlet'
                            ? 'border-emerald-500 bg-emerald-50 shadow-sm shadow-emerald-100/50'
                            : 'border-slate-200 bg-white hover:border-slate-300'"
                    >
                        <input type="radio" name="payment_method" value="cash_outlet" x-model="payment" class="sr-only">
                        <span
                            class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl transition-colors duration-200"
                            :class="payment === 'cash_outlet' ? 'bg-emerald-500 text-white' : 'bg-emerald-50 text-emerald-300'"
                        >
                            <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 0 1-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 0 0 3 15h-.75M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm3 0h.008v.008H18V10.5Zm-12 0h.008v.008H6V10.5Z" />
                            </svg>
                        </span>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-bold" :class="payment === 'cash_outlet' ? 'text-emerald-800' : 'text-slate-800'"
                               x-text="fulfillment === 'delivery' ? 'COD — Bayar di Tempat' : 'Cash di Outlet'"></p>
                            <p class="mt-0.5 text-xs" :class="payment === 'cash_outlet' ? 'text-emerald-600/70' : 'text-slate-400'"
                               x-text="fulfillment === 'delivery' ? 'Bayar tunai saat pesanan tiba' : 'Bayar tunai saat datang ke toko'"></p>
                        </div>
                        <div class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full transition-colors duration-200" :class="payment === 'cash_outlet' ? 'bg-emerald-500' : 'border-2 border-slate-300'">
                            <svg x-show="payment === 'cash_outlet'" class="h-3 w-3 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                            </svg>
                        </div>
                    </label>

                    {{-- QRIS --}}
                    <label
                        class="press-effect flex cursor-pointer items-center gap-4 rounded-2xl border-2 p-4 transition-all duration-200"
                        :class="payment === 'qris_pakasir'
                            ? 'border-violet-500 bg-violet-50 shadow-sm shadow-violet-100/50'
                            : 'border-slate-200 bg-white hover:border-slate-300'"
                    >
                        <input type="radio" name="payment_method" value="qris_pakasir" x-model="payment" class="sr-only">
                        <span
                            class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl transition-colors duration-200"
                            :class="payment === 'qris_pakasir' ? 'bg-violet-500 text-white' : 'bg-violet-50 text-violet-300'"
                        >
                            <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 3.75 9.375v-4.5ZM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 0 1-1.125-1.125v-4.5ZM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 13.5 9.375v-4.5ZM6.75 6.75h.75v.75h-.75v-.75ZM6.75 16.5h.75v.75h-.75v-.75ZM16.5 6.75h.75v.75h-.75v-.75ZM13.5 13.5h.75v.75h-.75v-.75ZM13.5 18.75h.75v.75h-.75v-.75ZM18 13.5h.75v.75H18v-.75ZM18 18.75h.75v.75H18v-.75ZM16.5 16.5h.75v.75h-.75v-.75Z" />
                            </svg>
                        </span>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-bold" :class="payment === 'qris_pakasir' ? 'text-violet-800' : 'text-slate-800'">QRIS</p>
                            <p class="mt-0.5 text-xs" :class="payment === 'qris_pakasir' ? 'text-violet-600/70' : 'text-slate-400'">Scan QR &amp; bayar sekarang</p>
                        </div>
                        <div class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full transition-colors duration-200" :class="payment === 'qris_pakasir' ? 'bg-violet-500' : 'border-2 border-slate-300'">
                            <svg x-show="payment === 'qris_pakasir'" class="h-3 w-3 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                            </svg>
                        </div>
                    </label>
                </div>

                @error('payment_method')
                    <p class="mt-2 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </section>

            {{-- Pricing Summary --}}
            <section class="card-lg p-5">
                <p class="text-[11px] font-bold uppercase tracking-widest text-slate-400">Pembayaran</p>
                <h2 class="mt-0.5 mb-4 text-base font-bold text-slate-900">Ringkasan Biaya</h2>

                <div class="space-y-2.5 text-sm">
                    <div class="flex items-center justify-between text-slate-600">
                        <span>Subtotal</span>
                        <span class="font-semibold text-slate-800">{{ 'Rp'.number_format($pricing['subtotal_amount'], 0, ',', '.') }}</span>
                    </div>

                    @if ($pricing['discount_amount'] > 0)
                        <div class="flex items-center justify-between text-rose-600">
                            <span>Diskon</span>
                            <span class="font-semibold">-{{ 'Rp'.number_format($pricing['discount_amount'], 0, ',', '.') }}</span>
                        </div>
                    @endif

                    <div class="flex items-center justify-between text-slate-600" x-show="fulfillment === 'delivery'">
                        <span>Ongkos Kirim</span>
                        <span class="font-semibold text-slate-800">
                            @if ($pricing['delivery_fee_amount'] > 0)
                                {{ 'Rp'.number_format($pricing['delivery_fee_amount'], 0, ',', '.') }}
                            @else
                                <span class="text-emerald-600">Gratis</span>
                            @endif
                        </span>
                    </div>

                    <div class="my-1 border-t border-dashed border-slate-200"></div>

                    <div class="flex items-center justify-between">
                        <span class="font-bold text-slate-900">Total</span>
                        <span class="text-xl font-extrabold text-slate-900">{{ 'Rp'.number_format($pricing['total_amount'], 0, ',', '.') }}</span>
                    </div>
                </div>
            </section>

            <button
                type="button"
                class="btn-primary w-full justify-center py-4 text-[15px]"
                :disabled="submitting"
                :class="submitting ? 'opacity-70 cursor-not-allowed' : ''"
                @click="openConfirm()"
            >
                <template x-if="!submitting">
                    <span class="flex items-center gap-2">
                        <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                        Buat Pesanan
                    </span>
                </template>
                <template x-if="submitting">
                    <span class="flex items-center gap-2">
                        <svg class="h-4 w-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                        </svg>
                        Memproses...
                    </span>
                </template>
            </button>

        </form>

        {{-- ── Confirm Modal ── --}}
        <div
            x-show="showConfirm"
            x-cloak
            class="fixed inset-0 z-50 flex items-end justify-center sm:items-center"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
        >
            {{-- Backdrop --}}
            <div
                class="absolute inset-0 bg-black/40 backdrop-blur-sm"
                @click="closeConfirm()"
            ></div>

            {{-- Sheet --}}
            <div
                class="relative z-10 w-full max-w-[520px] rounded-t-3xl bg-white px-5 pb-8 pt-5 sm:rounded-3xl sm:mx-4"
                x-transition:enter="transition ease-out duration-250"
                x-transition:enter-start="translate-y-full opacity-0"
                x-transition:enter-end="translate-y-0 opacity-100"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="translate-y-0 opacity-100"
                x-transition:leave-end="translate-y-full opacity-0"
            >
                {{-- Drag handle --}}
                <div class="mx-auto mb-4 h-1 w-10 rounded-full bg-slate-200"></div>

                {{-- Icon --}}
                <div class="flex justify-center mb-4">
                    <div class="flex h-16 w-16 items-center justify-center rounded-full bg-emerald-100">
                        <svg class="h-8 w-8 text-emerald-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                        </svg>
                    </div>
                </div>

                <h2 class="text-center text-lg font-extrabold text-slate-900">Konfirmasi Pesanan</h2>
                <p class="mt-1 text-center text-sm text-slate-500">Pastikan detail pesanan sudah benar sebelum melanjutkan.</p>

                {{-- Summary --}}
                <div class="mt-5 space-y-2.5">
                    <div class="flex items-center justify-between rounded-2xl bg-slate-50 px-4 py-3">
                        <span class="text-xs font-semibold text-slate-500">Total Pembayaran</span>
                        <span class="text-base font-extrabold text-slate-900">{{ 'Rp'.number_format($pricing['total_amount'], 0, ',', '.') }}</span>
                    </div>
                    <div class="flex items-center justify-between rounded-2xl bg-slate-50 px-4 py-3">
                        <span class="text-xs font-semibold text-slate-500">Cara Terima</span>
                        <span class="text-sm font-bold text-slate-800" x-text="fulfillmentLabel"></span>
                    </div>
                    <div class="flex items-center justify-between rounded-2xl bg-slate-50 px-4 py-3">
                        <span class="text-xs font-semibold text-slate-500">Metode Bayar</span>
                        <span class="text-sm font-bold text-slate-800" x-text="paymentLabel"></span>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="mt-5 flex gap-3">
                    <button
                        type="button"
                        class="btn-secondary flex-1 justify-center py-3.5 text-sm"
                        @click="closeConfirm()"
                    >Cek Lagi</button>
                    <button
                        type="button"
                        class="btn-primary flex-1 justify-center py-3.5 text-sm"
                        @click="confirmAndSubmit()"
                    >
                        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                        Ya, Buat Pesanan
                    </button>
                </div>
            </div>
        </div>

    </main>
</div>
@endsection
