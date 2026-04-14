<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <p class="text-xs font-medium uppercase tracking-[0.24em] text-emerald-600">Admin</p>
                <h1 class="mt-2 text-2xl font-semibold tracking-tight text-slate-950">Dashboard Operasional</h1>
            </div>
            <span class="rounded-full bg-emerald-50 px-3 py-1 text-sm font-medium text-emerald-700">
                {{ now()->format('d M Y') }}
            </span>
        </div>
    </x-slot>

    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8 space-y-8">

        {{-- Stats Grid --}}
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <a href="{{ route('admin.orders.index', ['status' => 'placed']) }}"
               class="group rounded-3xl border border-amber-200 bg-amber-50 p-5 shadow-sm transition hover:shadow-md">
                <p class="text-sm font-medium text-amber-700">Order Baru</p>
                <p class="mt-3 text-4xl font-bold text-amber-800">{{ $stats['placed'] }}</p>
                <p class="mt-2 text-xs font-semibold text-amber-600 group-hover:underline">Lihat &rarr;</p>
            </a>

            <a href="{{ route('admin.orders.index', ['status' => 'processing']) }}"
               class="group rounded-3xl border border-blue-200 bg-blue-50 p-5 shadow-sm transition hover:shadow-md">
                <p class="text-sm font-medium text-blue-700">Sedang Diproses</p>
                <p class="mt-3 text-4xl font-bold text-blue-800">{{ $stats['processing'] }}</p>
                <p class="mt-2 text-xs font-semibold text-blue-600 group-hover:underline">Lihat &rarr;</p>
            </a>

            <a href="{{ route('admin.orders.index') }}"
               class="group rounded-3xl border border-violet-200 bg-violet-50 p-5 shadow-sm transition hover:shadow-md">
                <p class="text-sm font-medium text-violet-700">Siap / Dikirim</p>
                <p class="mt-3 text-4xl font-bold text-violet-800">{{ $stats['ready_or_delivery'] }}</p>
                <p class="mt-2 text-xs font-semibold text-violet-600 group-hover:underline">Lihat &rarr;</p>
            </a>

            <div class="rounded-3xl border border-emerald-200 bg-emerald-50 p-5 shadow-sm">
                <p class="text-sm font-medium text-emerald-700">Selesai Hari Ini</p>
                <p class="mt-3 text-4xl font-bold text-emerald-800">{{ $stats['today_completed'] }}</p>
                <p class="mt-2 text-xs text-emerald-600">order completed</p>
            </div>

            <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Pendapatan Hari Ini</p>
                <p class="mt-3 text-2xl font-bold text-slate-900">
                    Rp {{ number_format($stats['today_revenue'], 0, ',', '.') }}
                </p>
                <p class="mt-2 text-xs text-slate-500">dari order paid & completed</p>
            </div>

            @if ($stats['unpaid_cash'] > 0)
                <a href="{{ route('admin.orders.index', ['status' => 'placed']) }}"
                   class="group rounded-3xl border border-rose-200 bg-rose-50 p-5 shadow-sm transition hover:shadow-md">
                    <p class="text-sm font-medium text-rose-700">Cash Belum Bayar</p>
                    <p class="mt-3 text-4xl font-bold text-rose-800">{{ $stats['unpaid_cash'] }}</p>
                    <p class="mt-2 text-xs font-semibold text-rose-600 group-hover:underline">Tandai lunas &rarr;</p>
                </a>
            @else
                <div class="rounded-3xl border border-slate-200 bg-slate-50 p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">Cash Belum Bayar</p>
                    <p class="mt-3 text-4xl font-bold text-slate-400">0</p>
                    <p class="mt-2 text-xs text-slate-400">semua lunas</p>
                </div>
            @endif
        </div>

        {{-- Quick Nav --}}
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('admin.orders.index') }}"
               class="inline-flex items-center gap-2 rounded-2xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-700">
                Semua Order
            </a>
            <a href="{{ route('admin.products.index') }}"
               class="inline-flex items-center gap-2 rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                Produk
            </a>
            <a href="{{ route('admin.categories.index') }}"
               class="inline-flex items-center gap-2 rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                Kategori
            </a>
            <a href="{{ route('admin.banners.index') }}"
               class="inline-flex items-center gap-2 rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                Banner
            </a>
        </div>

        {{-- Recent Orders --}}
        <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
                <h2 class="font-semibold text-slate-900">Order Terbaru</h2>
                <a href="{{ route('admin.orders.index') }}" class="text-sm font-semibold text-emerald-700 hover:text-emerald-800">
                    Lihat semua &rarr;
                </a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($recentOrders as $order)
                    @php
                        $sm = [
                            'placed' => ['label' => 'Baru', 'class' => 'bg-amber-50 text-amber-700'],
                            'processing' => ['label' => 'Diproses', 'class' => 'bg-blue-50 text-blue-700'],
                            'ready_for_pickup' => ['label' => 'Siap Ambil', 'class' => 'bg-violet-50 text-violet-700'],
                            'out_for_delivery' => ['label' => 'Dikirim', 'class' => 'bg-cyan-50 text-cyan-700'],
                            'completed' => ['label' => 'Selesai', 'class' => 'bg-emerald-50 text-emerald-700'],
                            'cancelled' => ['label' => 'Dibatalkan', 'class' => 'bg-rose-50 text-rose-700'],
                        ][$order->status] ?? ['label' => $order->status, 'class' => 'bg-slate-100 text-slate-600'];
                    @endphp
                    <a href="{{ route('admin.orders.show', $order) }}"
                       class="flex items-center justify-between gap-4 px-6 py-4 transition hover:bg-slate-50">
                        <div>
                            <p class="font-semibold text-slate-900">{{ $order->order_code }}</p>
                            <p class="mt-0.5 text-sm text-slate-500">
                                {{ $order->customer_name }} &middot;
                                {{ $order->placed_at?->diffForHumans() }}
                            </p>
                        </div>
                        <div class="flex items-center gap-3">
                            <p class="font-semibold text-slate-900">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                            <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $sm['class'] }}">
                                {{ $sm['label'] }}
                            </span>
                        </div>
                    </a>
                @empty
                    <div class="px-6 py-12 text-center text-sm text-slate-500">
                        Belum ada order masuk. Bagikan link toko ke pelanggan.
                    </div>
                @endforelse
            </div>
        </div>

    </div>
</x-app-layout>
