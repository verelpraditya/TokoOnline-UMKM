<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <p class="text-xs font-medium uppercase tracking-[0.24em] text-emerald-600">Operasional</p>
                <h1 class="mt-2 text-2xl font-semibold tracking-tight text-slate-950">Daftar Order</h1>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="text-sm font-semibold text-slate-600 hover:text-slate-900">
                &larr; Dashboard
            </a>
        </div>
    </x-slot>

    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">

        {{-- Filter Bar --}}
        <form method="GET" action="{{ route('admin.orders.index') }}" class="mb-6 flex flex-wrap items-end gap-3">
            <div class="flex-1 min-w-[200px]">
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">Cari</label>
                <input
                    type="text"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Kode order, nama, nomor HP..."
                    class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-100"
                >
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">Status</label>
                <select name="status" class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-100">
                    <option value="">Semua Status</option>
                    <option value="placed" {{ $status === 'placed' ? 'selected' : '' }}>Baru</option>
                    <option value="processing" {{ $status === 'processing' ? 'selected' : '' }}>Diproses</option>
                    <option value="ready_for_pickup" {{ $status === 'ready_for_pickup' ? 'selected' : '' }}>Siap Ambil</option>
                    <option value="out_for_delivery" {{ $status === 'out_for_delivery' ? 'selected' : '' }}>Dikirim</option>
                    <option value="completed" {{ $status === 'completed' ? 'selected' : '' }}>Selesai</option>
                    <option value="cancelled" {{ $status === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">Fulfillment</label>
                <select name="fulfillment" class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-100">
                    <option value="">Semua</option>
                    <option value="pickup" {{ $fulfillment === 'pickup' ? 'selected' : '' }}>Pickup</option>
                    <option value="delivery" {{ $fulfillment === 'delivery' ? 'selected' : '' }}>Delivery</option>
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-700">
                    Filter
                </button>
                @if ($status || $fulfillment || $search)
                    <a href="{{ route('admin.orders.index') }}" class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        {{-- Status Summary Pills --}}
        <div class="mb-6 flex flex-wrap gap-2">
            @php
                $statusLabels = [
                    'placed' => ['label' => 'Baru', 'color' => 'bg-amber-50 text-amber-700 ring-amber-200'],
                    'processing' => ['label' => 'Diproses', 'color' => 'bg-blue-50 text-blue-700 ring-blue-200'],
                    'ready_for_pickup' => ['label' => 'Siap Ambil', 'color' => 'bg-violet-50 text-violet-700 ring-violet-200'],
                    'out_for_delivery' => ['label' => 'Dikirim', 'color' => 'bg-cyan-50 text-cyan-700 ring-cyan-200'],
                    'completed' => ['label' => 'Selesai', 'color' => 'bg-emerald-50 text-emerald-700 ring-emerald-200'],
                    'cancelled' => ['label' => 'Dibatalkan', 'color' => 'bg-rose-50 text-rose-700 ring-rose-200'],
                ];
            @endphp
            @foreach ($statusLabels as $key => $meta)
                @if (($statusCounts[$key] ?? 0) > 0)
                    <a href="{{ route('admin.orders.index', ['status' => $key]) }}"
                       class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold ring-1 {{ $meta['color'] }} {{ $status === $key ? 'ring-2' : '' }}">
                        {{ $meta['label'] }}
                        <span class="font-bold">{{ $statusCounts[$key] }}</span>
                    </a>
                @endif
            @endforeach
        </div>

        {{-- Orders Table --}}
        <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-left text-slate-500">
                        <tr>
                            <th class="px-6 py-4 font-semibold">Order</th>
                            <th class="px-6 py-4 font-semibold">Customer</th>
                            <th class="px-6 py-4 font-semibold">Fulfillment</th>
                            <th class="px-6 py-4 font-semibold">Payment</th>
                            <th class="px-6 py-4 font-semibold">Total</th>
                            <th class="px-6 py-4 font-semibold">Status</th>
                            <th class="px-6 py-4 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($orders as $order)
                            @php
                                $statusMeta = [
                                    'placed' => ['label' => 'Baru', 'class' => 'bg-amber-50 text-amber-700'],
                                    'processing' => ['label' => 'Diproses', 'class' => 'bg-blue-50 text-blue-700'],
                                    'ready_for_pickup' => ['label' => 'Siap Ambil', 'class' => 'bg-violet-50 text-violet-700'],
                                    'out_for_delivery' => ['label' => 'Dikirim', 'class' => 'bg-cyan-50 text-cyan-700'],
                                    'completed' => ['label' => 'Selesai', 'class' => 'bg-emerald-50 text-emerald-700'],
                                    'cancelled' => ['label' => 'Dibatalkan', 'class' => 'bg-rose-50 text-rose-700'],
                                    'expired' => ['label' => 'Expired', 'class' => 'bg-slate-100 text-slate-500'],
                                ][$order->status] ?? ['label' => $order->status, 'class' => 'bg-slate-100 text-slate-600'];

                                $paymentMeta = [
                                    'unpaid' => ['label' => 'Belum Bayar', 'class' => 'text-rose-600'],
                                    'pending' => ['label' => 'Pending', 'class' => 'text-amber-600'],
                                    'paid' => ['label' => 'Lunas', 'class' => 'text-emerald-600'],
                                    'failed' => ['label' => 'Gagal', 'class' => 'text-rose-600'],
                                    'expired' => ['label' => 'Expired', 'class' => 'text-slate-500'],
                                ][$order->payment_status] ?? ['label' => $order->payment_status, 'class' => 'text-slate-600'];
                            @endphp
                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-6 py-4 align-middle">
                                    <p class="font-semibold text-slate-900">{{ $order->order_code }}</p>
                                    <p class="mt-0.5 text-xs text-slate-500">{{ $order->placed_at?->format('d M Y H:i') }}</p>
                                </td>
                                <td class="px-6 py-4 align-middle">
                                    <p class="font-medium text-slate-900">{{ $order->customer_name }}</p>
                                    <p class="mt-0.5 text-xs text-slate-500">{{ $order->customer_phone }}</p>
                                </td>
                                <td class="px-6 py-4 align-middle">
                                    <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-700">
                                        {{ $order->fulfillment_method === 'pickup' ? 'Pickup' : 'Delivery' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 align-middle">
                                    <p class="text-xs font-semibold uppercase {{ $paymentMeta['class'] }}">{{ $paymentMeta['label'] }}</p>
                                    <p class="mt-0.5 text-xs text-slate-500">{{ $order->payment_method === 'cash_outlet' ? 'Cash' : 'QRIS' }}</p>
                                </td>
                                <td class="px-6 py-4 align-middle font-semibold text-slate-900">
                                    Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 align-middle">
                                    <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $statusMeta['class'] }}">
                                        {{ $statusMeta['label'] }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 align-middle text-right">
                                    <a href="{{ route('admin.orders.show', $order) }}"
                                       class="text-sm font-semibold text-emerald-700 hover:text-emerald-800">
                                        Detail &rarr;
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-16 text-center text-slate-500">
                                    Tidak ada order ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($orders->hasPages())
                <div class="border-t border-slate-200 px-6 py-4">
                    {{ $orders->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
