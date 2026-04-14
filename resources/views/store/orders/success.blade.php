@extends('layouts.store')

@section('title', 'Pesanan Berhasil · ' . config('app.name', 'Artha Berkah Jaya'))

@section('content')
<div class="flex min-h-screen flex-col bg-slate-50">

    <main class="flex-1 flex flex-col items-center justify-center px-4 py-10" x-data>

        {{-- Animated checkmark --}}
        <div class="relative flex h-28 w-28 items-center justify-center">
            {{-- Outer ring pulse --}}
            <div class="absolute inset-0 rounded-full bg-emerald-100 animate-ping opacity-30"></div>
            <div class="absolute inset-0 rounded-full bg-emerald-100"></div>
            {{-- Inner circle --}}
            <div class="relative flex h-20 w-20 items-center justify-center rounded-full bg-emerald-500 shadow-lg shadow-emerald-200">
                <svg class="h-10 w-10 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                </svg>
            </div>
        </div>

        <div class="mt-6 text-center">
            <h1 class="text-2xl font-extrabold text-slate-900">Pesanan Dibuat!</h1>
            <p class="mt-2 text-sm leading-relaxed text-slate-500">
                Terima kasih telah berbelanja di <span class="font-semibold text-emerald-600">{{ config('app.name') }}</span>.<br>
                Pesanan kamu sudah kami terima.
            </p>
        </div>

        {{-- Order summary card --}}
        <div class="mt-8 w-full max-w-sm space-y-3">

            {{-- Kode pesanan --}}
            <div class="card-lg p-5">
                <p class="text-center text-[10px] font-bold uppercase tracking-widest text-slate-400 mb-2">Kode Pesanan</p>
                <div class="flex items-center justify-center gap-2" x-data="{ copied: false }">
                    <span class="rounded-xl bg-emerald-50 px-4 py-2 font-mono text-base font-bold text-emerald-700 tracking-wide border border-emerald-100">
                        {{ $order->order_code }}
                    </span>
                    <button
                        type="button"
                        class="flex h-9 w-9 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-400 hover:bg-emerald-50 hover:text-emerald-600 hover:border-emerald-200 transition"
                        @click="
                            navigator.clipboard.writeText('{{ $order->order_code }}');
                            copied = true;
                            setTimeout(() => copied = false, 2000);
                        "
                        aria-label="Salin kode pesanan"
                    >
                        <template x-if="!copied">
                            <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 17.25v3.375c0 .621-.504 1.125-1.125 1.125h-9.5a1.125 1.125 0 0 1-1.125-1.125V7.875c0-.621.504-1.125 1.125-1.125H6.75m11.25-2.25h-7.5A1.125 1.125 0 0 0 9.375 5.625v10.5c0 .621.504 1.125 1.125 1.125h7.5c.621 0 1.125-.504 1.125-1.125V5.625c0-.621-.504-1.125-1.125-1.125Z" />
                            </svg>
                        </template>
                        <template x-if="copied">
                            <svg class="h-4 w-4 text-emerald-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                            </svg>
                        </template>
                    </button>
                </div>
                <p class="mt-2 text-center text-[11px] text-slate-400">Simpan kode ini untuk melacak pesanan.</p>
            </div>

            {{-- Info ringkas --}}
            <div class="card-lg divide-y divide-slate-50 overflow-hidden">
                <div class="flex items-center justify-between px-5 py-3.5">
                    <span class="text-xs font-semibold text-slate-500">Total Pembayaran</span>
                    <span class="text-sm font-extrabold text-slate-900">{{ 'Rp'.number_format($order->total_amount, 0, ',', '.') }}</span>
                </div>
                <div class="flex items-center justify-between px-5 py-3.5">
                    <span class="text-xs font-semibold text-slate-500">Metode Bayar</span>
                    <span class="text-sm font-bold text-slate-800">
                        @if ($order->payment_method === 'cash_outlet')
                            {{ $order->fulfillment_method === 'delivery' ? 'COD' : 'Cash di Outlet' }}
                        @else
                            QRIS
                        @endif
                    </span>
                </div>
                <div class="flex items-center justify-between px-5 py-3.5">
                    <span class="text-xs font-semibold text-slate-500">Cara Terima</span>
                    <span class="text-sm font-bold text-slate-800">
                        {{ $order->fulfillment_method === 'delivery' ? 'Diantar ke Alamat' : 'Ambil Sendiri' }}
                    </span>
                </div>
            </div>

            {{-- Next step hint --}}
            @if ($order->payment_method === 'qris_pakasir' && $payment)
                <div class="rounded-2xl border border-violet-200 bg-violet-50 px-4 py-3.5 flex items-start gap-3">
                    <svg class="h-5 w-5 text-violet-500 mt-0.5 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                    </svg>
                    <p class="text-xs leading-relaxed text-violet-700">Lanjutkan pembayaran dengan scan QRIS. Klik tombol di bawah untuk membuka halaman pembayaran.</p>
                </div>
            @elseif ($order->fulfillment_method === 'delivery')
                <div class="rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3.5 flex items-start gap-3">
                    <svg class="h-5 w-5 text-amber-500 mt-0.5 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12" />
                    </svg>
                    <p class="text-xs leading-relaxed text-amber-700">Pesanan akan segera disiapkan dan dikirim ke alamat Anda. Siapkan pembayaran tunai saat kurir tiba.</p>
                </div>
            @else
                <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3.5 flex items-start gap-3">
                    <svg class="h-5 w-5 text-emerald-500 mt-0.5 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016c.896 0 1.7-.393 2.25-1.015a3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.189-1.19A1.5 1.5 0 0 1 5.378 3h13.243a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72M6.75 18h3.75a.75.75 0 0 0 .75-.75V13.5a.75.75 0 0 0-.75-.75H6.75a.75.75 0 0 0-.75.75v3.75c0 .414.336.75.75.75Z" />
                    </svg>
                    <p class="text-xs leading-relaxed text-emerald-700">Pesanan sedang disiapkan. Datanglah ke outlet kami dan bayar tunai saat mengambil pesanan.</p>
                </div>
            @endif
        </div>

        {{-- CTAs --}}
        <div class="mt-6 w-full max-w-sm space-y-3">
            @if ($order->payment_method === 'qris_pakasir' && $payment)
                <a
                    href="{{ route('store.payments.qris.show', ['order' => $order->order_code, 'token' => $order->access_token, 'payment' => $payment->id]) }}"
                    class="btn-primary w-full justify-center py-4 text-[15px]"
                >
                    <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 3.75 9.375v-4.5ZM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 0 1-1.125-1.125v-4.5ZM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 13.5 9.375v-4.5Z" />
                    </svg>
                    Bayar dengan QRIS
                </a>
            @endif

            <a
                href="{{ route('store.orders.show', ['order' => $order->order_code, 'token' => $order->access_token]) }}"
                class="{{ $order->payment_method === 'qris_pakasir' ? 'btn-secondary' : 'btn-primary' }} w-full justify-center py-4 text-[15px]"
            >
                <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25ZM6.75 12h.008v.008H6.75V12Zm0 3h.008v.008H6.75V15Zm0 3h.008v.008H6.75V18Z" />
                </svg>
                Lihat Detail Pesanan
            </a>

            <a href="{{ route('store.home') }}" class="btn-secondary w-full justify-center py-3.5 text-sm">
                Lanjut Belanja
            </a>
        </div>

    </main>
</div>
@endsection
