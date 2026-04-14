@extends('layouts.store')

@section('title', 'Pembayaran QRIS · ' . config('app.name', 'Artha Berkah Jaya'))

@section('content')
<div
    class="flex min-h-screen flex-col bg-slate-50"
    x-data="qrisPaymentPage({
        initialStatus: '{{ $payment->status }}',
        expiresAt: @js(optional($payment->expired_at)->toIso8601String()),
        statusUrl: '{{ route('store.payments.status', ['order' => $order->order_code, 'token' => $order->access_token, 'payment' => $payment->id]) }}',
        redirectUrl: '{{ route('store.orders.show', ['order' => $order->order_code, 'token' => $order->access_token]) }}'
    })"
    x-init="init()"
>

    {{-- Header --}}
    <header class="sticky top-0 z-20 border-b border-slate-100 bg-white px-4 py-3">
        <div class="flex items-center gap-3">
            <a
                href="{{ route('store.orders.show', ['order' => $order->order_code, 'token' => $order->access_token]) }}"
                class="press-effect flex h-9 w-9 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-500 shadow-card hover:border-slate-300 hover:text-slate-800 transition"
                aria-label="Kembali ke status pesanan"
            >
                <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                </svg>
            </a>
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-widest text-emerald-600">Pembayaran</p>
                <h1 class="text-base font-extrabold text-slate-900 leading-tight">Scan QRIS</h1>
            </div>
        </div>
    </header>

    <main class="flex-1 px-4 py-5 pb-8 space-y-4">

        @if (session('status'))
            <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700 flex items-center gap-2">
                <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                </svg>
                {{ session('status') }}
            </div>
        @endif

        {{-- ── Main QR Card ── --}}
        <section class="card-lg overflow-hidden text-center">
            {{-- Status banner --}}
            <div
                class="py-3 px-4 text-sm font-semibold transition-colors"
                :class="{
                    'bg-amber-50 text-amber-700':               status === 'pending',
                    'bg-emerald-50 text-emerald-700':           status === 'paid',
                    'bg-rose-50 text-rose-700':                 status === 'expired' || status === 'failed',
                }"
            >
                <span x-text="statusLabel()"></span>
            </div>

            <div class="p-5">
                {{-- Amount --}}
                <p class="text-[11px] font-bold uppercase tracking-widest text-slate-400">Total Pembayaran</p>
                <p class="mt-1 text-3xl font-extrabold tracking-tight text-slate-900">{{ 'Rp'.number_format($payment->amount, 0, ',', '.') }}</p>

                {{-- QR Code --}}
                <div class="mx-auto mt-5 w-full max-w-[240px]">
                    @if ($payment->provider_qr_string)
                        <div class="overflow-hidden rounded-2xl border-4 border-slate-100 bg-white p-3 shadow-card-lg">
                            <img
                                src="{{ $payment->provider_qr_string }}"
                                alt="QRIS {{ $payment->payment_code }}"
                                class="h-full w-full rounded-xl"
                            >
                        </div>
                    @else
                        <div class="flex aspect-square items-center justify-center rounded-2xl border-2 border-dashed border-slate-200 bg-slate-50">
                            <div class="text-center">
                                <svg class="mx-auto h-10 w-10 text-slate-300" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 3.75 9.375v-4.5Z" />
                                </svg>
                                <p class="mt-2 text-xs font-medium text-slate-400">QRIS tidak tersedia</p>
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Instruction --}}
                <p class="mt-4 text-xs leading-relaxed text-slate-500">
                    Buka aplikasi mobile banking atau e-wallet Anda,<br>
                    lalu scan QR code di atas.
                </p>
            </div>

            {{-- Detail info --}}
            <div class="border-t border-slate-100 divide-y divide-slate-50">
                <div class="flex items-center justify-between px-5 py-3 text-sm">
                    <span class="text-slate-500">Kode Pesanan</span>
                    <span class="font-semibold text-slate-800">{{ $order->order_code }}</span>
                </div>
                <div class="flex items-center justify-between px-5 py-3 text-sm">
                    <span class="text-slate-500">Referensi</span>
                    <span class="font-semibold text-slate-800 text-right">{{ $payment->provider_reference ?? $payment->payment_code }}</span>
                </div>
                <div class="flex items-center justify-between px-5 py-3 text-sm">
                    <span class="text-slate-500">Sisa Waktu</span>
                    <span
                        class="font-bold tabular-nums transition-colors"
                        :class="secondsRemaining <= 60 ? 'text-rose-600' : 'text-slate-800'"
                        x-text="formattedCountdown"
                    ></span>
                </div>
            </div>
        </section>

        {{-- ── Paid: success state ── --}}
        <div
            x-show="status === 'paid'"
            x-cloak
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            class="rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-5 text-center"
        >
            <div class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-full bg-emerald-100">
                <svg class="h-7 w-7 text-emerald-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                </svg>
            </div>
            <p class="text-base font-bold text-emerald-800">Pembayaran Berhasil!</p>
            <p class="mt-1 text-sm text-emerald-600">Mengalihkan ke halaman pesanan...</p>
        </div>

        {{-- ── Expired / Failed ── --}}
        <form
            method="POST"
            action="{{ route('store.payments.retry', ['order' => $order->order_code, 'token' => $order->access_token]) }}"
            x-show="status === 'expired' || status === 'failed'"
            x-cloak
        >
            @csrf
            <button type="submit" class="btn-primary w-full justify-center py-4 text-sm">
                Buat Ulang Pembayaran QRIS
            </button>
        </form>

        {{-- Back to order --}}
        <a
            href="{{ route('store.orders.show', ['order' => $order->order_code, 'token' => $order->access_token]) }}"
            class="btn-secondary w-full justify-center py-3.5 text-sm"
        >
            Lihat Status Pesanan
        </a>

    </main>
</div>
@endsection

@push('scripts')
<script>
window.qrisPaymentPage = function qrisPaymentPage(config) {
    return {
        status:            config.initialStatus,
        expiresAt:         config.expiresAt,
        secondsRemaining:  0,
        formattedCountdown: '--:--',
        countdownTimer:    null,
        pollTimer:         null,

        init() {
            this.syncCountdown();
            this.startCountdown();
            if (this.status === 'pending') {
                this.startPolling();
            }
        },

        startCountdown() {
            if (!this.expiresAt) return;
            this.countdownTimer = setInterval(() => this.syncCountdown(), 1000);
        },

        syncCountdown() {
            if (!this.expiresAt) {
                this.formattedCountdown = '--:--';
                return;
            }
            const diff = Math.max(0, Math.floor((new Date(this.expiresAt).getTime() - Date.now()) / 1000));
            this.secondsRemaining = diff;
            const m = String(Math.floor(diff / 60)).padStart(2, '0');
            const s = String(diff % 60).padStart(2, '0');
            this.formattedCountdown = `${m}:${s}`;
            if (diff === 0 && this.status === 'pending') {
                this.status = 'expired';
                this.stopPolling();
            }
        },

        startPolling() {
            this.pollTimer = setInterval(() => this.pollStatus(), 6000);
        },

        stopPolling() {
            if (this.pollTimer) {
                clearInterval(this.pollTimer);
                this.pollTimer = null;
            }
        },

        async pollStatus() {
            try {
                const res = await fetch(config.statusUrl, {
                    headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                    credentials: 'same-origin',
                });
                if (!res.ok) return;
                const data = await res.json();
                this.status   = data.payment.status;
                this.expiresAt = data.payment.expired_at;
                this.syncCountdown();
                if (this.status === 'paid') {
                    this.stopPolling();
                    setTimeout(() => { window.location.href = data.redirect_url; }, 1400);
                }
                if (this.status === 'expired' || this.status === 'failed') {
                    this.stopPolling();
                }
            } catch (_) {}
        },

        statusLabel() {
            return {
                pending: 'Menunggu pembayaran...',
                paid:    'Pembayaran berhasil!',
                expired: 'Pembayaran kedaluwarsa',
                failed:  'Pembayaran gagal',
            }[this.status] ?? this.status;
        },
    };
};
</script>
@endpush
