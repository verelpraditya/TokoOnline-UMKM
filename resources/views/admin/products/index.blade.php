<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <p class="text-xs font-medium uppercase tracking-[0.24em] text-emerald-600">Master Data</p>
                <h1 class="mt-2 text-2xl font-semibold tracking-tight text-slate-950">Produk dan varian</h1>
            </div>

            <a href="{{ route('admin.products.create') }}" class="inline-flex items-center rounded-2xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-700">
                Tambah Produk
            </a>
        </div>
    </x-slot>

    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-left text-slate-500">
                        <tr>
                            <th class="px-6 py-4 font-semibold">Produk</th>
                            <th class="px-6 py-4 font-semibold">Kategori</th>
                            <th class="px-6 py-4 font-semibold">Varian</th>
                            <th class="px-6 py-4 font-semibold">Urutan</th>
                            <th class="px-6 py-4 font-semibold">Status</th>
                            <th class="px-6 py-4 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($products as $product)
                            <tr>
                                <td class="px-6 py-4 align-top">
                                    <div class="flex items-start gap-4">
                                        <div class="h-16 w-16 overflow-hidden rounded-2xl bg-slate-100">
                                            @if ($product->image_path)
                                                <img src="/{{ $product->image_path }}" alt="{{ $product->name }}" class="h-full w-full object-cover">
                                            @endif
                                        </div>
                                        <div>
                                            <p class="font-semibold text-slate-900">{{ $product->name }}</p>
                                            <p class="mt-1 text-slate-500">{{ $product->slug }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 align-top text-slate-600">{{ $product->category?->name }}</td>
                                <td class="px-6 py-4 align-top text-slate-600">
                                    <p>{{ $product->variants->count() }} varian</p>
                                    <p class="mt-1 text-xs text-slate-500">{{ $product->variants->where('is_in_stock', true)->count() }} tersedia</p>
                                </td>
                                <td class="px-6 py-4 align-top text-slate-600">{{ $product->sort_order }}</td>
                                <td class="px-6 py-4 align-top">
                                    <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $product->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                                        {{ $product->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 align-top text-right">
                                    <a href="{{ route('admin.products.edit', $product) }}" class="text-sm font-semibold text-emerald-700 hover:text-emerald-800">Edit</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-slate-500">Belum ada produk. Tambahkan produk pertama untuk mulai membangun katalog toko.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($products->hasPages())
                <div class="border-t border-slate-200 px-6 py-4">
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
