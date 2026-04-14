<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <p class="text-xs font-medium uppercase tracking-[0.24em] text-emerald-600">Master Data</p>
                <h1 class="mt-2 text-2xl font-semibold tracking-tight text-slate-950">Banner promo</h1>
            </div>

            <a href="{{ route('admin.banners.create') }}" class="inline-flex items-center rounded-2xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-700">
                Tambah Banner
            </a>
        </div>
    </x-slot>

    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-left text-slate-500">
                        <tr>
                            <th class="px-6 py-4 font-semibold">Banner</th>
                            <th class="px-6 py-4 font-semibold">Link</th>
                            <th class="px-6 py-4 font-semibold">Urutan</th>
                            <th class="px-6 py-4 font-semibold">Status</th>
                            <th class="px-6 py-4 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($banners as $banner)
                            <tr>
                                <td class="px-6 py-4 align-top">
                                    <div class="flex items-start gap-4">
                                        <div class="h-16 w-24 overflow-hidden rounded-2xl bg-slate-100">
                                            @if ($banner->image_path)
                                                <img src="/{{ $banner->image_path }}" alt="{{ $banner->title }}" class="h-full w-full object-cover">
                                            @endif
                                        </div>
                                        <div>
                                            <p class="font-semibold text-slate-900">{{ $banner->title }}</p>
                                            @if ($banner->subtitle)
                                                <p class="mt-1 text-slate-500">{{ $banner->subtitle }}</p>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 align-top text-slate-600">
                                    <p class="font-medium text-slate-800">{{ strtoupper($banner->link_type) }}</p>
                                    <p class="mt-1 break-all text-slate-500">{{ $banner->link_target ?: '-' }}</p>
                                </td>
                                <td class="px-6 py-4 align-top text-slate-600">{{ $banner->sort_order }}</td>
                                <td class="px-6 py-4 align-top">
                                    <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $banner->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                                        {{ $banner->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 align-top text-right">
                                    <a href="{{ route('admin.banners.edit', $banner) }}" class="text-sm font-semibold text-emerald-700 hover:text-emerald-800">Edit</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-slate-500">Belum ada banner promo. Tambahkan banner untuk landing toko.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($banners->hasPages())
                <div class="border-t border-slate-200 px-6 py-4">
                    {{ $banners->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
