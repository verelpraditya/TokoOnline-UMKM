@props(['categories'])

{{-- Backdrop --}}
<div
    x-show="categorySheetOpen"
    x-cloak
    x-transition:enter="transition ease-out duration-200"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in duration-150"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    class="fixed inset-0 z-50 bg-slate-950/50 backdrop-blur-[2px]"
    @click="closeCategorySheet()"
></div>

<aside
    x-show="categorySheetOpen"
    x-cloak
    x-transition:enter="transition ease-[cubic-bezier(0.32,0.72,0,1)] duration-300"
    x-transition:enter-start="translate-y-full"
    x-transition:enter-end="translate-y-0"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="translate-y-0"
    x-transition:leave-end="translate-y-full"
    class="fixed inset-x-0 bottom-0 z-50 mx-auto flex max-h-[80vh] w-full max-w-[560px] flex-col overflow-hidden rounded-t-3xl bg-white shadow-drawer"
    role="dialog"
    aria-modal="true"
    aria-labelledby="category-sheet-title"
>
    {{-- Drag handle --}}
    <div class="flex justify-center pt-3 pb-1">
        <div class="h-1 w-10 rounded-full bg-slate-200"></div>
    </div>

    {{-- Header --}}
    <div class="flex items-center justify-between px-5 py-3">
        <div>
            <h2 id="category-sheet-title" class="text-lg font-bold text-slate-900">Semua Kategori</h2>
            <p class="mt-0.5 text-sm text-slate-400">{{ $categories->count() }} kategori tersedia</p>
        </div>
        <button
            type="button"
            class="press-effect flex h-8 w-8 items-center justify-center rounded-full bg-slate-100 text-slate-500 hover:bg-slate-200 hover:text-slate-700 focus:outline-none"
            @click="closeCategorySheet()"
            aria-label="Tutup"
        >
            <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    {{-- Grid --}}
    <div class="flex-1 overflow-y-auto overscroll-contain px-4 pb-6 pt-2">
        <div class="grid grid-cols-2 gap-3">
            @foreach ($categories as $category)
                <button
                    type="button"
                    class="press-effect flex flex-col items-center gap-3 rounded-2xl border p-4 text-center transition-all duration-150 focus:outline-none"
                    :class="activeCategoryId === {{ $category->id }}
                        ? 'border-emerald-300 bg-emerald-50 shadow-sm'
                        : 'border-slate-100 bg-white hover:border-slate-200 hover:bg-slate-50'"
                    @click="selectCategory({{ $category->id }})"
                    aria-label="Pilih kategori {{ $category->name }}"
                >
                    {{-- Icon --}}
                    <span
                        class="inline-flex h-14 w-14 items-center justify-center rounded-2xl transition-colors duration-150"
                        :class="activeCategoryId === {{ $category->id }} ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-500'"
                    >
                        <x-store.category-icon :slug="$category->slug" class="h-7 w-7" />
                    </span>

                    {{-- Label --}}
                    <span class="min-w-0 w-full">
                        <span
                            class="block text-sm font-semibold leading-tight transition-colors"
                            :class="activeCategoryId === {{ $category->id }} ? 'text-emerald-800' : 'text-slate-800'"
                        >{{ $category->name }}</span>
                        <span class="mt-1 block text-[11px] text-slate-400">{{ $category->products->count() }} produk</span>
                    </span>

                    {{-- Active indicator --}}
                    <div
                        x-show="activeCategoryId === {{ $category->id }}"
                        x-cloak
                        class="flex h-5 w-5 items-center justify-center rounded-full bg-emerald-600"
                    >
                        <svg class="h-3 w-3 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                    </div>
                </button>
            @endforeach
        </div>
    </div>
</aside>
