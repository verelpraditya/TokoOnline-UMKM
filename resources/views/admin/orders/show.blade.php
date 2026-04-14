<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <p class="text-xs font-medium uppercase tracking-[0.24em] text-emerald-600">Detail Order</p>
                <h1 class="mt-2 text-2xl font-semibold tracking-tight text-slate-950">{{ $order->order_code }}</h1>
            </div>
            <a href="{{ route('admin.orders.index') }}" class="text-sm font-semibold text-slate-600 hover:text-slate-900">
                &larr; Semua Order
            </a>
        </div>
    </x-slot>

    @php
        $statusMeta = [
            'placed' => ['label' => 'Baru', 'class' => 'bg-amber-50 text-amber-700 ring-amber-200'],
            'processing' => ['label' => 'Diproses', 'class' => 'bg-blue-50 text-blue-700 ring-blue-200'],
            'ready_for_pickup' => ['label' => 'Siap Ambil', 'class' => 'bg-violet-50 text-violet-700 ring-violet-200'],
            'out_for_delivery' => ['label' => 'Dikirim', 'class' => 'bg-cyan-50 text-cyan-700 ring-cyan-200'],
            'completed' => ['label' => 'Selesai', 'class' => 'bg-emerald-50 text-emerald-700 ring-emerald-200'],
            'cancelled' => ['label' => 'Dibatalkan', 'class' => 'bg-rose-50 text-rose-700 ring-rose-200'],
            'expired' => ['label' => 'Expired', 'class' => 'bg-slate-100 text-slate-500 ring-slate-200'],
        ][$order->status] ?? ['label' => $order->status, 'class' => 'bg-slate-100 text-slate-600 ring-slate-200'];

        $statusLabels = [
            'processing' => 'Proses',
            'ready_for_pickup' => 'Siap Ambil',
            'out_for_delivery' => 'Kirim',
            'completed' => 'Selesai',
            'cancelled' => 'Batalkan',
        ];
    @endphp

    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">

        {{-- Flash messages --}}
        @if (session('success'))
            <div class="mb-6 rounded-2xl bg-emerald-50 px-5 py-4 text-sm font-medium text-emerald-800 ring-1 ring-emerald-200">
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="mb-6 rounded-2xl bg-rose-50 px-5 py-4 text-sm font-medium text-rose-800 ring-1 ring-rose-200">
                {{ session('error') }}
            </div>
        @endif

        <div class="grid gap-6 lg:grid-cols-3">

            {{-- Main Content --}}
            <div class="space-y-6 lg:col-span-2">

                {{-- Order Items --}}
                <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-100 px-6 py-4">
                        <h2 class="font-semibold text-slate-900">Item Pesanan</h2>
                    </div>
                    <div class="divide-y divide-slate-100">
                        @foreach ($order->items as $item)
                            <div class="flex items-center gap-4 px-6 py-4">
                                <div class="flex-1">
                                    <p class="font-medium text-slate-900">{{ $item->product_name_snapshot }}</p>
                                    @if ($item->variant_label_snapshot)
                                        <p class="mt-0.5 text-sm text-slate-500">{{ $item->variant_label_snapshot }}</p>
                                    @endif
                                    @if ($item->sku_snapshot)
                                        <p class="mt-0.5 text-xs text-slate-400">SKU: {{ $item->sku_snapshot }}</p>
                                    @endif
                                </div>
                                <div class="text-right">
                                    <p class="text-sm text-slate-500">{{ $item->qty }} &times; Rp {{ number_format($item->unit_price_amount, 0, ',', '.') }}</p>
                                    <p class="mt-0.5 font-semibold text-slate-900">Rp {{ number_format($item->line_total_amount, 0, ',', '.') }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="border-t border-slate-100 bg-slate-50 px-6 py-4">
                        <div class="flex justify-between text-sm text-slate-600">
                            <span>Subtotal</span>
                            <span>Rp {{ number_format($order->subtotal_amount, 0, ',', '.') }}</span>
                        </div>
                        @if ($order->discount_amount > 0)
                            <div class="mt-1 flex justify-between text-sm text-emerald-700">
                                <span>Diskon</span>
                                <span>&minus; Rp {{ number_format($order->discount_amount, 0, ',', '.') }}</span>
                            </div>
                        @endif
                        @if ($order->delivery_fee_amount > 0)
                            <div class="mt-1 flex justify-between text-sm text-slate-600">
                                <span>Ongkir</span>
                                <span>Rp {{ number_format($order->delivery_fee_amount, 0, ',', '.') }}</span>
                            </div>
                        @endif
                        <div class="mt-3 flex justify-between border-t border-slate-200 pt-3 font-semibold text-slate-900">
                            <span>Total</span>
                            <span>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                {{-- Payment History --}}
                <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-100 px-6 py-4">
                        <h2 class="font-semibold text-slate-900">Riwayat Payment</h2>
                    </div>
                    @forelse ($order->payments as $payment)
                        @php
                            $pMeta = [
                                'unpaid' => ['label' => 'Belum Bayar', 'class' => 'bg-rose-50 text-rose-700'],
                                'pending' => ['label' => 'Pending', 'class' => 'bg-amber-50 text-amber-700'],
                                'paid' => ['label' => 'Lunas', 'class' => 'bg-emerald-50 text-emerald-700'],
                                'failed' => ['label' => 'Gagal', 'class' => 'bg-rose-50 text-rose-700'],
                                'expired' => ['label' => 'Expired', 'class' => 'bg-slate-100 text-slate-500'],
                            ][$payment->status] ?? ['label' => $payment->status, 'class' => 'bg-slate-100 text-slate-600'];
                        @endphp
                        <div class="px-6 py-4 border-b border-slate-100 last:border-b-0">
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">
                                        {{ $payment->method === 'cash_outlet' ? 'Cash di Outlet' : 'QRIS Pakasir' }}
                                    </p>
                                    <p class="mt-1 text-sm text-slate-500">Kode: {{ $payment->payment_code }}</p>
                                    @if ($payment->provider_reference)
                                        <p class="mt-0.5 text-xs text-slate-400">Ref: {{ $payment->provider_reference }}</p>
                                    @endif
                                    @if ($payment->paid_at)
                                        <p class="mt-1 text-xs text-emerald-600">Lunas: {{ $payment->paid_at->format('d M Y H:i') }}</p>
                                    @endif
                                    @if ($payment->cashier)
                                        <p class="mt-0.5 text-xs text-slate-500">Kasir: {{ $payment->cashier->name }}</p>
                                    @endif
                                </div>
                                <div class="text-right">
                                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $pMeta['class'] }}">
                                        {{ $pMeta['label'] }}
                                    </span>
                                    <p class="mt-1 font-semibold text-slate-900">Rp {{ number_format($payment->amount, 0, ',', '.') }}</p>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="px-6 py-8 text-center text-sm text-slate-500">Belum ada data payment.</div>
                    @endforelse
                </div>

            </div>

            {{-- Sidebar --}}
            <div class="space-y-6">

                {{-- Status & Actions --}}
                <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-100 px-6 py-4">
                        <h2 class="font-semibold text-slate-900">Status Order</h2>
                    </div>
                    <div class="px-6 py-5">
                        <span class="inline-flex items-center rounded-full px-3 py-1 text-sm font-semibold ring-1 {{ $statusMeta['class'] }}">
                            {{ $statusMeta['label'] }}
                        </span>

                        @if (count($nextStatuses) > 0)
                            <div class="mt-5 space-y-2">
                                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Ubah Status</p>

                                @foreach ($nextStatuses as $nextStatus)
                                    @if ($nextStatus === 'cancelled')
                                        <div x-data="{ open: false }">
                                            <button
                                                @click="open = !open"
                                                class="w-full rounded-xl border border-rose-200 bg-rose-50 px-4 py-2.5 text-sm font-semibold text-rose-700 transition hover:bg-rose-100">
                                                Batalkan Order
                                            </button>
                                            <div x-show="open" x-cloak class="mt-3">
                                                <form method="POST" action="{{ route('admin.orders.status.update', $order) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="cancelled">
                                                    <textarea
                                                        name="cancel_reason"
                                                        rows="3"
                                                        placeholder="Alasan pembatalan..."
                                                        class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm text-slate-900 placeholder-slate-400 focus:border-rose-400 focus:outline-none focus:ring-2 focus:ring-rose-100"
                                                        required></textarea>
                                                    <button type="submit"
                                                        class="mt-2 w-full rounded-xl bg-rose-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-rose-700">
                                                        Konfirmasi Batalkan
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    @else
                                        <form method="POST" action="{{ route('admin.orders.status.update', $order) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="{{ $nextStatus }}">
                                            <button type="submit"
                                                class="w-full rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-700">
                                                {{ $statusLabels[$nextStatus] ?? $nextStatus }}
                                            </button>
                                        </form>
                                    @endif
                                @endforeach
                            </div>
                        @endif

                        {{-- Mark Cash Paid --}}
                        @if (
                            $order->payment_method === 'cash_outlet' &&
                            $order->payment_status !== 'paid' &&
                            !in_array($order->status, ['cancelled', 'expired'])
                        )
                            <div class="mt-4 border-t border-slate-100 pt-4">
                                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 mb-2">Payment Cash</p>
                                <form method="POST" action="{{ route('admin.orders.cash-paid', $order) }}">
                                    @csrf
                                    <button type="submit"
                                        class="w-full rounded-xl border border-emerald-300 bg-emerald-50 px-4 py-2.5 text-sm font-semibold text-emerald-800 transition hover:bg-emerald-100">
                                        Tandai Sudah Bayar Cash
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Customer Info --}}
                <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-100 px-6 py-4">
                        <h2 class="font-semibold text-slate-900">Info Customer</h2>
                    </div>
                    <div class="px-6 py-5 space-y-3 text-sm">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Nama</p>
                            <p class="mt-1 font-medium text-slate-900">{{ $order->customer_name }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">WhatsApp</p>
                            <a href="https://wa.me/{{ preg_replace('/^0/', '62', $order->customer_phone) }}"
                               target="_blank"
                               class="mt-1 inline-block font-medium text-emerald-700 hover:underline">
                                {{ $order->customer_phone }}
                            </a>
                        </div>
                        @if ($order->customer_note)
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Catatan</p>
                                <p class="mt-1 text-slate-700">{{ $order->customer_note }}</p>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Fulfillment Info --}}
                <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-100 px-6 py-4">
                        <h2 class="font-semibold text-slate-900">Fulfillment</h2>
                    </div>
                    <div class="px-6 py-5 space-y-3 text-sm">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Metode</p>
                            <p class="mt-1 font-medium text-slate-900">
                                {{ $order->fulfillment_method === 'pickup' ? 'Pickup di Toko' : 'Delivery' }}
                            </p>
                        </div>
                        @if ($order->fulfillment_method === 'delivery')
                            @if ($order->delivery_recipient_name)
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Penerima</p>
                                    <p class="mt-1 text-slate-900">{{ $order->delivery_recipient_name }}</p>
                                    @if ($order->delivery_phone)
                                        <p class="text-slate-500">{{ $order->delivery_phone }}</p>
                                    @endif
                                </div>
                            @endif
                            @if ($order->delivery_address)
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Alamat</p>
                                    <p class="mt-1 text-slate-900">{{ $order->delivery_address }}</p>
                                    @if ($order->delivery_city)
                                        <p class="text-slate-500">{{ $order->delivery_city }}</p>
                                    @endif
                                </div>
                            @endif
                            @if ($order->delivery_notes)
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Catatan Pengiriman</p>
                                    <p class="mt-1 text-slate-700">{{ $order->delivery_notes }}</p>
                                </div>
                            @endif
                        @endif
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Dibuat</p>
                            <p class="mt-1 text-slate-600">{{ $order->placed_at?->format('d M Y, H:i') }}</p>
                        </div>
                    </div>
                </div>

                {{-- Cancel Reason (if cancelled) --}}
                @if ($order->status === 'cancelled' && $order->cancel_reason)
                    <div class="overflow-hidden rounded-3xl border border-rose-200 bg-rose-50 shadow-sm">
                        <div class="border-b border-rose-200 px-6 py-4">
                            <h2 class="font-semibold text-rose-800">Alasan Pembatalan</h2>
                        </div>
                        <div class="px-6 py-5">
                            <p class="text-sm text-rose-700">{{ $order->cancel_reason }}</p>
                        </div>
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>
