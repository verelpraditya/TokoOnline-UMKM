@extends('layouts.store')

@section('title', 'Status Pesanan · ' . config('app.name', 'Artha Berkah Jaya'))

@section('content')
@php
    $statusSteps = [
        ['key' => 'placed',            'label' => 'Pesanan Diterima'],
        ['key' => 'processing',        'label' => 'Diproses'],
        ['key' => 'ready_for_pickup',  'label' => $order->fulfillment_method === 'delivery' ? 'Dikirim' : 'Siap Diambil'],
        ['key' => 'completed',         'label' => 'Selesai'],
    ];
    $statusOrder = ['placed', 'processing', 'ready_for_pickup', 'out_for_delivery', 'completed'];
    $currentIdx  = array_search($order->status, $statusOrder);
    if ($currentIdx === false) $currentIdx = 0;

    $paymentBadge = match($order->payment_status) {
        'paid'           => ['label' => 'Lunas', 'class' => 'badge-green'],
        'pending'        => ['label' => 'Menunggu', 'class' => 'badge-amber'],
        'failed'         => ['label' => 'Gagal', 'class' => 'badge-rose'],
        'expired'        => ['label' => 'Kedaluwarsa', 'class' => 'badge-rose'],
        default          => ['label' => 'Belum Bayar', 'class' => 'badge-slate'],
    };
@endphp

<div class="flex min-h-screen flex-col bg-slate-50">

    {{-- Header --}}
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
                <p class="text-[11px] font-semibold uppercase tracking-widest text-emerald-600">Status Pesanan</p>
                <h1 class="text-base font-extrabold text-slate-900 leading-tight">Detail Pesanan</h1>
            </div>
        </div>
    </header>

    <main class="flex-1 px-4 py-5 pb-8 space-y-4" x-data="{ copied: false }">

        @if (session('status'))
            <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700 flex items-center gap-2">
                <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                </svg>
                {{ session('status') }}
            </div>
        @endif

        {{-- ── Order Code Card ── --}}
        <section class="card-lg overflow-hidden">
            {{-- Top strip by payment status --}}
            <div class="h-1.5 w-full {{ $order->payment_status === 'paid' ? 'bg-emerald-500' : ($order->payment_status === 'pending' ? 'bg-amber-400' : 'bg-rose-400') }}"></div>

            <div class="p-5">
                {{-- Order code row --}}
                <div class="flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <p class="text-[10px] font-bold uppercase tracking-widest text-slate-400">Kode Pesanan</p>
                        <div class="mt-1 flex items-center gap-2">
                            <span class="rounded-lg bg-slate-100 px-3 py-1.5 font-mono text-sm font-bold text-slate-800 tracking-wide">{{ $order->order_code }}</span>
                            <button
                                type="button"
                                class="flex h-8 w-8 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-400 hover:bg-emerald-50 hover:text-emerald-600 hover:border-emerald-200 transition"
                                @click="
                                    navigator.clipboard.writeText('{{ $order->order_code }}');
                                    copied = true;
                                    setTimeout(() => copied = false, 2000);
                                "
                                aria-label="Salin kode pesanan"
                            >
                                <template x-if="!copied">
                                    <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 17.25v3.375c0 .621-.504 1.125-1.125 1.125h-9.5a1.125 1.125 0 0 1-1.125-1.125V7.875c0-.621.504-1.125 1.125-1.125H6.75m11.25-2.25h-7.5A1.125 1.125 0 0 0 9.375 5.625v10.5c0 .621.504 1.125 1.125 1.125h7.5c.621 0 1.125-.504 1.125-1.125V5.625c0-.621-.504-1.125-1.125-1.125Z" />
                                    </svg>
                                </template>
                                <template x-if="copied">
                                    <svg class="h-3.5 w-3.5 text-emerald-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                    </svg>
                                </template>
                            </button>
                        </div>
                        <p x-show="copied" x-cloak class="mt-1 text-[11px] font-medium text-emerald-600">Kode disalin!</p>
                    </div>
                    <span class="{{ $paymentBadge['class'] }} text-xs shrink-0">{{ $paymentBadge['label'] }}</span>
                </div>

                {{-- Meta info pills --}}
                <div class="mt-4 grid grid-cols-2 gap-2.5 text-sm">
                    <div class="rounded-xl bg-slate-50 px-3 py-2.5">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Pembeli</p>
                        <p class="mt-0.5 font-semibold text-slate-800 truncate">{{ $order->customer_name }}</p>
                    </div>
                    <div class="rounded-xl bg-slate-50 px-3 py-2.5">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">No. HP</p>
                        <p class="mt-0.5 font-semibold text-slate-800">{{ $order->customer_phone }}</p>
                    </div>
                    <div class="rounded-xl bg-slate-50 px-3 py-2.5">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Pembayaran</p>
                        <p class="mt-0.5 font-semibold text-slate-800">
                            @if ($order->payment_method === 'cash_outlet')
                                {{ $order->fulfillment_method === 'delivery' ? 'COD' : 'Cash' }}
                            @else
                                QRIS
                            @endif
                        </p>
                    </div>
                    <div class="rounded-xl bg-slate-50 px-3 py-2.5">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Total</p>
                        <p class="mt-0.5 font-extrabold text-slate-900">{{ 'Rp'.number_format($order->total_amount, 0, ',', '.') }}</p>
                    </div>
                    <div class="col-span-2 rounded-xl bg-slate-50 px-3 py-2.5">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Pengambilan</p>
                        <p class="mt-0.5 font-semibold text-slate-800">
                            {{ $order->fulfillment_method === 'delivery' ? 'Diantar ke Alamat' : 'Ambil Sendiri di Outlet' }}
                        </p>
                    </div>
                </div>

                {{-- Delivery address --}}
                @if ($order->fulfillment_method === 'delivery' && $order->delivery_address)
                    <div class="mt-3 rounded-xl border border-blue-100 bg-blue-50 px-3 py-2.5">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-blue-500">Alamat Pengiriman</p>
                        <p class="mt-0.5 text-sm font-medium text-blue-800 leading-relaxed">{{ $order->delivery_address }}</p>
                        @if ($order->delivery_notes)
                            <p class="mt-1 text-xs text-blue-600"><span class="font-semibold">Catatan kurir:</span> {{ $order->delivery_notes }}</p>
                        @endif
                    </div>
                @endif

                @if ($order->customer_note)
                    <div class="mt-3 rounded-xl bg-amber-50 px-3 py-2.5">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-amber-600">Catatan Pesanan</p>
                        <p class="mt-0.5 text-sm text-amber-800">{{ $order->customer_note }}</p>
                    </div>
                @endif
            </div>
        </section>

        {{-- ── Progress Steps ── --}}
        @if (!in_array($order->status, ['cancelled', 'expired']))
        <section class="card-lg p-5">
            <p class="text-[11px] font-bold uppercase tracking-widest text-slate-400 mb-4">Progress</p>
            <div class="flex items-start justify-between gap-0">
                @foreach ($statusSteps as $stepIdx => $step)
                    @php
                        $stepStatusKey = $step['key'];
                        $stepIdxInOrder = array_search($stepStatusKey, $statusOrder);
                        $isDone    = $stepIdxInOrder !== false && $stepIdxInOrder <= $currentIdx;
                        $isActive  = $stepIdxInOrder === $currentIdx;
                        $isLast    = $stepIdx === count($statusSteps) - 1;
                    @endphp
                    <div class="flex flex-1 flex-col items-center gap-1.5">
                        {{-- Circle --}}
                        <div class="relative flex items-center w-full">
                            @if ($stepIdx > 0)
                                <div class="h-0.5 flex-1 {{ $isDone ? 'bg-emerald-500' : 'bg-slate-200' }}"></div>
                            @else
                                <div class="flex-1"></div>
                            @endif
                            <div class="shrink-0 flex h-7 w-7 items-center justify-center rounded-full border-2 transition-colors {{ $isActive ? 'border-emerald-600 bg-emerald-600' : ($isDone ? 'border-emerald-500 bg-emerald-500' : 'border-slate-200 bg-white') }}">
                                @if ($isDone)
                                    <svg class="h-3.5 w-3.5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                    </svg>
                                @else
                                    <div class="h-2 w-2 rounded-full {{ $isActive ? 'bg-white' : 'bg-slate-300' }}"></div>
                                @endif
                            </div>
                            @if (!$isLast)
                                <div class="h-0.5 flex-1 {{ ($stepIdxInOrder !== false && $stepIdxInOrder < $currentIdx) ? 'bg-emerald-500' : 'bg-slate-200' }}"></div>
                            @else
                                <div class="flex-1"></div>
                            @endif
                        </div>
                        <p class="text-center text-[10px] font-semibold leading-tight {{ $isDone ? 'text-emerald-700' : 'text-slate-400' }}">{{ $step['label'] }}</p>
                    </div>
                @endforeach
            </div>
        </section>
        @endif

        {{-- ── Order Items ── --}}
        <section class="card-lg overflow-hidden">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                <h2 class="text-sm font-bold text-slate-900">Item Pesanan</h2>
                <span class="badge-slate">{{ $order->items->count() }} produk</span>
            </div>
            <div class="divide-y divide-slate-50 px-4 py-1">
                @foreach ($order->items as $item)
                    <div class="flex items-center gap-3 py-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-slate-100">
                            <span class="text-sm font-bold text-slate-300">{{ strtoupper(substr($item->product_name_snapshot, 0, 1)) }}</span>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold text-slate-800">{{ $item->product_name_snapshot }}</p>
                            <p class="text-xs text-slate-400">{{ $item->variant_label_snapshot ?: 'Varian utama' }} &middot; {{ 'Rp'.number_format($item->unit_price_amount, 0, ',', '.') }}/item</p>
                        </div>
                        <div class="shrink-0 text-right">
                            <p class="text-sm font-bold text-slate-900">{{ 'Rp'.number_format($item->line_total_amount, 0, ',', '.') }}</p>
                            <span class="text-[10px] font-bold text-slate-400">×{{ $item->qty }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="border-t border-slate-100 bg-slate-50 px-5 py-3 flex items-center justify-between">
                <p class="text-sm text-slate-500">Total Pesanan</p>
                <p class="text-base font-extrabold text-slate-900">{{ 'Rp'.number_format($order->total_amount, 0, ',', '.') }}</p>
            </div>
        </section>

        {{-- ── CTAs ── --}}

        {{-- QRIS pending --}}
        @if ($payment && $payment->method === 'qris_pakasir' && $payment->status === 'pending')
            <a
                href="{{ route('store.payments.qris.show', ['order' => $order->order_code, 'token' => $order->access_token, 'payment' => $payment->id]) }}"
                class="btn-primary w-full justify-center py-4 text-[15px]"
            >
                <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 3.75 9.375v-4.5ZM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 0 1-1.125-1.125v-4.5ZM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 13.5 9.375v-4.5ZM6.75 6.75h.75v.75h-.75v-.75ZM6.75 16.5h.75v.75h-.75v-.75ZM16.5 6.75h.75v.75h-.75v-.75ZM13.5 13.5h.75v.75h-.75v-.75ZM13.5 18.75h.75v.75h-.75v-.75ZM18 13.5h.75v.75H18v-.75ZM18 18.75h.75v.75H18v-.75ZM16.5 16.5h.75v.75h-.75v-.75Z" />
                </svg>
                Bayar dengan QRIS
            </a>
        @endif

        {{-- QRIS retry --}}
        @if ($payment && in_array($payment->status, ['expired', 'failed'], true))
            <form method="POST" action="{{ route('store.payments.retry', ['order' => $order->order_code, 'token' => $order->access_token]) }}">
                @csrf
                <button type="submit" class="btn-primary w-full justify-center py-4 text-[15px]">
                    Buat Ulang Pembayaran QRIS
                </button>
            </form>
        @endif

        {{-- Cash info --}}
        @if ($order->payment_method === 'cash_outlet')
            <div class="rounded-2xl border border-amber-200 bg-amber-50 px-5 py-4">
                <div class="flex items-start gap-3">
                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-amber-600">
                        <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 0 1-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 0 0 3 15h-.75M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm3 0h.008v.008H18V10.5Zm-12 0h.008v.008H6V10.5Z" />
                        </svg>
                    </div>
                    <div>
                        @if ($order->fulfillment_method === 'delivery')
                            <p class="text-sm font-bold text-amber-800">Bayar Saat Pesanan Tiba (COD)</p>
                            <p class="mt-1 text-xs leading-relaxed text-amber-700">Pesanan sudah tercatat. Siapkan pembayaran tunai saat kurir mengantar pesanan ke alamat Anda.</p>
                        @else
                            <p class="text-sm font-bold text-amber-800">Bayar di Outlet (Cash)</p>
                            <p class="mt-1 text-xs leading-relaxed text-amber-700">Pesanan sudah tercatat. Silakan datang ke outlet dan bayar tunai saat mengambil pesanan.</p>
                        @endif
                    </div>
                </div>
            </div>
        @endif

        {{-- Back to shop --}}
        <a
            href="{{ route('store.home') }}"
            class="btn-secondary w-full justify-center py-3.5 text-sm"
        >
            Lanjut Belanja
        </a>

    </main>
</div>
@endsection
