<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-medium uppercase tracking-[0.24em] text-emerald-600">Master Data</p>
            <h1 class="mt-2 text-2xl font-semibold tracking-tight text-slate-950">Tambah banner</h1>
        </div>
    </x-slot>

    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <form method="POST" action="{{ route('admin.banners.store') }}" enctype="multipart/form-data">
            @include('admin.banners._form')
        </form>
    </div>
</x-app-layout>
