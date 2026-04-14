@props([
    'category',
    'active' => false,
])

<button
    type="button"
    data-category-chip="{{ $category->id }}"
    @click="selectCategory({{ $category->id }})"
    @class([
        'shrink-0 rounded-full border px-4 py-2.5 text-sm font-semibold transition focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 focus:ring-offset-slate-50',
        'border-emerald-600 bg-emerald-600 text-white shadow-sm' => $active,
        'border-slate-200 bg-white text-slate-600 hover:border-slate-300 hover:text-slate-900' => ! $active,
    ])
    :class="activeCategoryId === {{ $category->id }} ? 'border-emerald-600 bg-emerald-600 text-white shadow-sm' : 'border-slate-200 bg-white text-slate-600 hover:border-slate-300 hover:text-slate-900'"
    aria-pressed="{{ $active ? 'true' : 'false' }}"
>
    {{ $category->name }}
</button>
