@extends('layouts.store')

@section('title', 'Riwayat Pesanan · ' . config('app.name', 'Artha Berkah Jaya'))

@section('content')
<div class="flex min-h-screen flex-col bg-slate-50">

    {{-- Header --}}
    <header class="sticky top-0 z-20 border-b border-slate-100 bg-white px-4 py-3">
        <div class="flex items-center gap-3">
            <a
                href="{{ route('store.home') }}"
                class="press-effect flex h-9 w-9 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-500 shadow-card hover:border-slate-300 hover:text-slate-800 transition"
                aria-label="Kembali ke beranda"
            >
                <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                </svg>
            </a>
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-widest text-emerald-600">Riwayat</p>
                <h1 class="text-base font-extrabold text-slate-900 leading-tight">Lacak Pesanan</h1>
            </div>
        </div>
    </header>

    <main class="flex-1 px-4 py-5 pb-8 space-y-4">

        {{-- Search Form --}}
        <section class="card-lg p-5">
            <p class="text-[11px] font-bold uppercase tracking-widest text-slate-400">Cari</p>
            <h2 class="mt-0.5 mb-4 text-base font-bold text-slate-900">Masukkan No. HP Anda</h2>

            <form method="GET" action="{{ route('store.orders.history') }}" class="space-y-3">
                <div>
                    <label for="phone" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Nomor HP / WhatsApp <span class="text-rose-500">*</span>
                    </label>
                    <input
                        id="phone"
                        name="phone"
                        type="text"
                        inputmode="numeric"
                        value="{{ $phone }}"
                        placeholder="08xxxxxxxxxx"
                        required
                        class="input-base"
                    >
                </div>

                <div>
                    <label for="order_code" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Kode Pesanan <span class="text-slate-400 font-normal">(opsional)</span>
                    </label>
                    <input
                        id="order_code"
                        name="order_code"
                        type="text"
                        value="{{ $orderCode }}"
                        placeholder="Contoh: ABJ-20260405-XXXX"
                        class="input-base"
                    >
                </div>

                <div class="flex gap-3 pt-1">
                    <button type="submit" class="btn-primary flex-1 justify-center py-3.5 text-sm">
                        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 15.803a7.5 7.5 0 0 0 10.607 0Z" />
                        </svg>
                        Cari Pesanan
                    </button>
                    <a href="{{ route('store.home') }}" class="btn-secondary justify-center px-5 py-3.5 text-sm">
                        Batal
                    </a>
                </div>
            </form>
        </section>

        {{-- Results --}}
        @if (!$hasSearched)
            {{-- Empty state awal sebelum search --}}
            <section class="rounded-2xl border border-dashed border-slate-200 bg-white px-6 py-12 text-center">
                <div class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-full bg-emerald-50">
                    <svg class="h-7 w-7 text-emerald-300" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z" />
                    </svg>
                </div>
                <h2 class="text-sm font-bold text-slate-700">Cari pesanan Anda</h2>
                <p class="mt-1.5 text-xs leading-relaxed text-slate-400">Masukkan nomor HP yang digunakan<br>saat melakukan pesanan.</p>
            </section>

        @elseif ($orders->isEmpty())
            {{-- Empty state setelah search, tidak ditemukan --}}
            <section class="rounded-2xl border border-dashed border-slate-200 bg-white px-6 py-12 text-center">
                <div class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-full bg-rose-50">
                    <svg class="h-7 w-7 text-rose-300" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 15.803a7.5 7.5 0 0 0 10.607 0Z" />
                    </svg>
                </div>
                <h2 class="text-sm font-bold text-slate-700">Pesanan tidak ditemukan</h2>
                <p class="mt-1.5 text-xs leading-relaxed text-slate-400">Pastikan nomor HP yang dimasukkan sama<br>dengan yang dipakai saat checkout.</p>
            </section>

        @else
                <div class="space-y-3">
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider px-1">{{ $orders->count() }} pesanan ditemukan</p>

                    @foreach ($orders as $order)
                        @php
                            $payment = $order->payments->first();
                            $paymentLabel = match($order->payment_status) {
                                'paid'    => ['text' => 'Lunas',        'class' => 'badge-green'],
                                'pending' => ['text' => 'Menunggu',     'class' => 'badge-amber'],
                                'failed'  => ['text' => 'Gagal',        'class' => 'badge-rose'],
                                'expired' => ['text' => 'Kedaluwarsa',  'class' => 'badge-rose'],
                                default   => ['text' => 'Belum Bayar',  'class' => 'badge-slate'],
                            };
                        @endphp

                        <article class="card-lg overflow-hidden">
                            {{-- Status strip --}}
                            <div class="h-1 w-full {{ $order->payment_status === 'paid' ? 'bg-emerald-500' : ($order->payment_status === 'pending' ? 'bg-amber-400' : 'bg-rose-400') }}"></div>

                            <div class="p-4">
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <p class="text-xs font-bold text-slate-400 tracking-wider">{{ $order->order_code }}</p>
                                        <p class="mt-1 text-sm font-bold text-slate-900">{{ $order->customer_name }}</p>
                                        <p class="text-xs text-slate-400">{{ optional($order->placed_at)->format('d M Y · H:i') }}</p>
                                    </div>
                                    <span class="{{ $paymentLabel['class'] }}">{{ $paymentLabel['text'] }}</span>
                                </div>

                                <div class="mt-3 flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <span class="badge-slate">{{ $order->items->count() }} produk</span>
                                        <span class="text-xs text-slate-400">
                                            {{ $order->fulfillment_method === 'delivery' ? 'Dikirim' : 'Ambil sendiri' }}
                                        </span>
                                    </div>
                                    <p class="text-base font-extrabold text-slate-900">{{ 'Rp'.number_format($order->total_amount, 0, ',', '.') }}</p>
                                </div>

                                <div class="mt-4 flex gap-2">
                                    <a
                                        href="{{ route('store.orders.show', ['order' => $order->order_code, 'token' => $order->access_token]) }}"
                                        class="btn-primary flex-1 justify-center py-2.5 text-xs"
                                    >
                                        Lihat Detail
                                    </a>

                                    @if ($payment && $payment->method === 'qris_pakasir' && in_array($payment->status, ['pending', 'failed', 'expired'], true))
                                        <a
                                            href="{{ route('store.payments.qris.show', ['order' => $order->order_code, 'token' => $order->access_token, 'payment' => $payment->id]) }}"
                                            class="btn-secondary justify-center px-4 py-2.5 text-xs"
                                        >
                                            Bayar QRIS
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
        @endif

    </main>
</div>
@endsection
