@extends('layouts.store')

@section('title', config('app.name', 'Artha Berkah Jaya'))

@section('content')
@php
    $bannerCount = $banners->count();
@endphp

<div
    class="flex min-h-screen flex-col bg-slate-50"
    x-data="storeCatalog({
        categories: @js($categories->map(fn ($c) => [
            'id'            => $c->id,
            'name'          => $c->name,
            'slug'          => $c->slug,
            'product_count' => $c->products->count(),
        ])->values()),
        cart: @js($cartSummary),
        bannerCount: {{ $bannerCount }},
        endpoints: {
            add:     '{{ route('store.cart.items.store') }}',
            summary: '{{ route('store.cart.summary') }}',
            update:  '{{ url('/cart/items') }}',
        }
    })"
    x-init="initBanner({{ $bannerCount }}); initScrollSpy()"
>

    <header class="sticky top-0 z-30 bg-white shadow-sm">

        <div class="flex items-center justify-between px-4 pt-4 pb-3">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-emerald-600">Toko Sembako</p>
                <h1 class="mt-0.5 text-xl font-extrabold leading-tight tracking-tight text-slate-900">
                    {{ config('app.name', 'Artha Berkah Jaya') }}
                </h1>
            </div>

            <button
                type="button"
                class="press-effect flex h-10 w-10 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-500 shadow-sm transition hover:border-slate-300 hover:text-slate-800"
                @click="openPublicMenu()"
                aria-label="Menu"
            >
                <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                </svg>
            </button>
        </div>

        <div class="px-4 pb-3">
            <div class="relative">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5">
                    <svg class="h-4 w-4 text-slate-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 15.803a7.5 7.5 0 0 0 10.607 0Z" />
                    </svg>
                </div>
                <input
                    type="search"
                    x-model.debounce.250ms="searchQuery"
                    placeholder="Cari produk..."
                    autocomplete="off"
                    class="input-base w-full rounded-xl py-2.5 pl-9 pr-10 text-sm border-slate-200 focus:border-emerald-500 focus:ring-emerald-500"
                >
                <button
                    x-show="isSearching"
                    x-cloak
                    @click="clearSearch()"
                    type="button"
                    class="absolute inset-y-0 right-0 flex items-center px-3 text-slate-400 hover:text-slate-600"
                    aria-label="Hapus pencarian"
                >
                    <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        <div x-show="!isSearching" class="overflow-x-auto scrollbar-hide px-4 pb-3" x-ref="chipBar">
            <div class="flex items-center gap-2 w-max">
                @foreach ($categories as $category)
                    <button
                        type="button"
                        data-chip-cat="{{ $category->id }}"
                        class="press-effect inline-flex shrink-0 items-center gap-1.5 rounded-full border px-3.5 py-1.5 text-xs font-semibold transition-all duration-200"
                        :class="activeCategoryId === {{ $category->id }}
                            ? 'border-emerald-600 bg-emerald-600 text-white shadow-sm'
                            : 'border-slate-200 bg-white text-slate-600 hover:border-slate-300'"
                        @click="selectCategory({{ $category->id }})"
                    >
                        <span class="inline-flex h-4 w-4 items-center justify-center">
                            <x-store.category-icon :slug="$category->slug" class="h-3.5 w-3.5" />
                        </span>
                        {{ $category->name }}
                    </button>
                @endforeach

                <button
                    type="button"
                    class="press-effect inline-flex shrink-0 items-center gap-1.5 rounded-full border border-dashed border-slate-300 bg-white px-3.5 py-1.5 text-xs font-medium text-slate-500 transition hover:border-slate-400 hover:text-slate-700"
                    @click="openCategorySheet()"
                >
                    <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
                    </svg>
                    Semua
                </button>
            </div>
        </div>

        <div class="h-px bg-slate-100"></div>
    </header>

    <main class="flex-1 pb-36">

        @if (session('status'))
            <div class="mx-4 mt-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">
                {{ session('status') }}
            </div>
        @endif

        @if ($banners->isNotEmpty())
            <div class="relative mt-4 overflow-hidden px-4">
                <div class="relative overflow-hidden rounded-2xl" style="min-height:160px;">
                    @foreach ($banners as $i => $banner)
                        <div
                            x-show="bannerIndex === {{ $i }}"
                            x-cloak
                            x-transition:enter="transition ease-out duration-400"
                            x-transition:enter-start="opacity-0 scale-[1.02]"
                            x-transition:enter-end="opacity-100 scale-100"
                            x-transition:leave="transition ease-in duration-200"
                            x-transition:leave-start="opacity-100"
                            x-transition:leave-end="opacity-0"
                            class="absolute inset-0"
                        >
                            @if ($banner->image_path)
                                @php
                                    $linkHref = match($banner->link_type) {
                                        'url'  => $banner->link_target,
                                        default => null,
                                    };
                                @endphp
                                @if ($linkHref)
                                    <a href="{{ $linkHref }}">
                                @endif
                                    <img
                                        src="{{ asset($banner->image_path) }}"
                                        alt="{{ $banner->title }}"
                                        class="h-full w-full rounded-2xl object-cover"
                                        style="min-height:160px;"
                                    >
                                    <div class="absolute inset-0 rounded-2xl bg-gradient-to-t from-black/60 via-black/10 to-transparent"></div>
                                    <div class="absolute bottom-0 left-0 p-4">
                                        @if ($banner->title)
                                            <p class="text-sm font-bold leading-tight text-white drop-shadow">{{ $banner->title }}</p>
                                        @endif
                                        @if ($banner->subtitle)
                                            <p class="mt-0.5 text-xs text-white/80">{{ $banner->subtitle }}</p>
                                        @endif
                                    </div>
                                @if ($linkHref)
                                    </a>
                                @endif
                            @else
                                <div class="flex h-40 items-center rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-600 p-5">
                                    @if ($banner->title)
                                        <p class="text-lg font-bold text-white">{{ $banner->title }}</p>
                                    @endif
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>

                @if ($bannerCount > 1)
                    <div class="mt-3 flex items-center justify-center gap-1.5">
                        @foreach ($banners as $i => $banner)
                            <button
                                type="button"
                                @click="goToBanner({{ $i }})"
                                class="transition-all duration-200 rounded-full"
                                :class="bannerIndex === {{ $i }} ? 'w-5 h-1.5 bg-emerald-600' : 'w-1.5 h-1.5 bg-slate-300'"
                                aria-label="Banner {{ $i + 1 }}"
                            ></button>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif

        {{-- SEARCH RESULTS (overlay) --}}
        <div x-show="isSearching" x-cloak class="px-4 pt-5">
            <div class="mb-3 flex items-center justify-between">
                <p class="text-sm font-semibold text-slate-700">
                    Hasil: "<span x-text="searchQuery" class="text-emerald-600"></span>"
                </p>
                <button @click="clearSearch()" type="button" class="text-xs font-medium text-slate-400 hover:text-slate-600">
                    Bersihkan
                </button>
            </div>

            <div class="grid grid-cols-2 gap-3">
                @foreach ($categories as $category)
                    @foreach ($category->products as $product)
                        @php
                            $dv  = $product->variants->firstWhere('is_default', true) ?? $product->variants->first();
                            $qty = $cartSummary['quantity_map'][$dv?->id ?? 0] ?? 0;
                        @endphp
                        <div
                            x-show="productMatchesSearch('{{ addslashes($product->name) }}', '{{ addslashes($product->variants->pluck('variant_label')->filter()->join(' ')) }}')"
                            x-cloak
                        >
                            <x-store.product-card :product="$product" :default-variant="$dv" :quantity="$qty" />
                        </div>
                    @endforeach
                @endforeach
            </div>
        </div>

        {{-- ALL CATEGORIES — scroll semua sekaligus --}}
        <div x-show="!isSearching" class="space-y-6 pt-4">
            @forelse ($categories as $category)
                <section id="cat-{{ $category->id }}" data-cat-id="{{ $category->id }}" class="scroll-mt-44">

                    <div class="mx-4 mb-3 flex items-center gap-3">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600 shadow-sm">
                            <x-store.category-icon :slug="$category->slug" class="h-6 w-6" />
                        </span>
                        <div class="min-w-0 flex-1">
                            <h2 class="text-[15px] font-bold text-slate-900 leading-tight">{{ $category->name }}</h2>
                            @if ($category->description)
                                <p class="mt-0.5 text-xs text-slate-400 leading-snug truncate">{{ $category->description }}</p>
                            @endif
                        </div>
                        <span class="shrink-0 rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-bold text-slate-500">
                            {{ $category->products->count() }}
                        </span>
                    </div>

                    <div class="grid grid-cols-2 gap-3 px-4">
                        @forelse ($category->products as $product)
                            @php
                                $defaultVariant = $product->variants->firstWhere('is_default', true) ?? $product->variants->first();
                                $quantity = $cartSummary['quantity_map'][$defaultVariant?->id ?? 0] ?? 0;
                            @endphp
                            <x-store.product-card :product="$product" :default-variant="$defaultVariant" :quantity="$quantity" />
                        @empty
                            <div class="col-span-2 rounded-2xl border border-dashed border-slate-100 bg-slate-50 px-4 py-8 text-center">
                                <p class="text-xs text-slate-400">Belum ada produk di kategori ini.</p>
                            </div>
                        @endforelse
                    </div>
                </section>
            @empty
                <section class="mx-4 mt-6 rounded-2xl border border-dashed border-slate-200 bg-white px-6 py-14 text-center">
                    <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-slate-100">
                        <svg class="h-8 w-8 text-slate-300" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                        </svg>
                    </div>
                    <h2 class="text-base font-bold text-slate-700">Katalog belum tersedia</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-400">Tambahkan kategori dan produk dari panel admin.</p>
                </section>
            @endforelse
        </div>

    </main>

    {{-- Scroll to top button --}}
    <button
        type="button"
        x-data="{ show: false }"
        x-init="
            window.addEventListener('scroll', () => {
                show = window.scrollY > 320;
            }, { passive: true });
        "
        x-show="show"
        x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 translate-y-2"
        @click="window.scrollTo({ top: 0, behavior: 'smooth' })"
        class="fixed bottom-28 right-4 z-40 flex h-11 w-11 items-center justify-center rounded-full bg-white text-slate-600 shadow-lg border border-slate-200 hover:bg-emerald-50 hover:text-emerald-600 hover:border-emerald-200 transition"
        aria-label="Kembali ke atas"
    >
        <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 10.5 12 3m0 0 7.5 7.5M12 3v18" />
        </svg>
    </button>

    <x-store.sticky-cart-bar />
    <x-store.mini-cart-drawer />
    <x-store.category-sheet :categories="$categories" />
    <x-store.public-menu-drawer />

    <div
        x-data="toastManager()"
        x-on:show-toast.window="add($event.detail.message, $event.detail.type)"
        class="fixed bottom-36 left-1/2 z-[60] w-full max-w-[480px] -translate-x-1/2 px-4 space-y-2 pointer-events-none"
    >
        <template x-for="toast in toasts" :key="toast.id">
            <div
                x-show="toast.visible"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                x-transition:leave="transition ease-in duration-250"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95"
                class="pointer-events-auto flex items-center gap-3 rounded-2xl px-4 py-3 shadow-lg text-sm font-medium"
                :class="{
                    'bg-slate-900 text-white': toast.type === 'info',
                    'bg-emerald-600 text-white': toast.type === 'success',
                    'bg-rose-600 text-white': toast.type === 'error',
                }"
            >
                <span class="shrink-0">
                    <svg x-show="toast.type === 'success'" class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                    </svg>
                    <svg x-show="toast.type === 'error'" class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                    <svg x-show="toast.type === 'info'" class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />
                    </svg>
                </span>
                <span x-text="toast.message" class="min-w-0 flex-1"></span>
                <button
                    type="button"
                    @click="remove(toast.id)"
                    class="shrink-0 opacity-70 hover:opacity-100 transition"
                    aria-label="Tutup"
                >
                    <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </template>
    </div>

</div>
@endsection
