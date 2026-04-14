@extends('layouts.store')

@section('title', 'Info Toko · ' . config('app.name', 'Artha Berkah Jaya'))

@section('content')
<div class="flex min-h-screen flex-col bg-slate-50">

    {{-- Header --}}
    <header class="sticky top-0 z-20 border-b border-slate-100 bg-white px-4 py-3">
        <div class="flex items-center gap-3">
            <a
                href="{{ route('store.home') }}"
                class="press-effect flex h-9 w-9 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-500 shadow-card hover:border-slate-300 hover:text-slate-800 transition"
                aria-label="Kembali ke beranda"
            >
                <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                </svg>
            </a>
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-widest text-emerald-600">Tentang</p>
                <h1 class="text-base font-extrabold text-slate-900 leading-tight">Info Toko</h1>
            </div>
        </div>
    </header>

    <main class="flex-1 px-4 py-5 pb-10 space-y-4">

        {{-- Hero card --}}
        <section class="card-lg overflow-hidden">
            <div class="bg-gradient-to-br from-emerald-500 to-emerald-600 px-5 pt-6 pb-8">
                <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-white/20 shadow-sm mb-4">
                    <svg class="h-8 w-8 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016c.896 0 1.7-.393 2.25-1.015a3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.189-1.19A1.5 1.5 0 0 1 5.378 3h13.243a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72M6.75 18h3.75a.75.75 0 0 0 .75-.75V13.5a.75.75 0 0 0-.75-.75H6.75a.75.75 0 0 0-.75.75v3.75c0 .414.336.75.75.75Z" />
                    </svg>
                </div>
                <h2 class="text-xl font-extrabold text-white leading-tight">{{ $store['name'] }}</h2>
                <p class="mt-1 text-sm text-white/80">{{ $store['tagline'] }}</p>
            </div>
            <div class="px-5 py-4">
                <p class="text-sm leading-relaxed text-slate-600">{{ $store['description'] }}</p>
            </div>
        </section>

        {{-- Jam Buka --}}
        <section class="card-lg p-5">
            <div class="flex items-center gap-3 mb-4">
                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-amber-100 text-amber-600">
                    <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                </div>
                <h2 class="text-sm font-bold text-slate-900">Jam Operasional</h2>
            </div>
            <div class="space-y-2">
                @foreach ($store['hours'] as $schedule)
                    <div class="flex items-center justify-between rounded-xl bg-slate-50 px-4 py-3">
                        <span class="text-sm font-medium text-slate-600">{{ $schedule['days'] }}</span>
                        <span class="text-sm font-bold text-slate-900">{{ $schedule['time'] }}</span>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Alamat --}}
        <section class="card-lg p-5">
            <div class="flex items-center gap-3 mb-4">
                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-100 text-blue-600">
                    <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                    </svg>
                </div>
                <h2 class="text-sm font-bold text-slate-900">Alamat Outlet</h2>
            </div>
            <p class="text-sm leading-relaxed text-slate-600">{{ $store['address'] }}</p>

            @if (!empty($store['maps_url']))
                <a
                    href="{{ $store['maps_url'] }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="mt-3 flex items-center gap-2 rounded-xl border border-blue-200 bg-blue-50 px-4 py-2.5 text-sm font-semibold text-blue-700 hover:bg-blue-100 transition"
                >
                    <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                    </svg>
                    Buka di Google Maps
                </a>
            @endif
        </section>

        {{-- Kontak --}}
        <section class="card-lg p-5">
            <div class="flex items-center gap-3 mb-4">
                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-100 text-emerald-600">
                    <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                    </svg>
                </div>
                <h2 class="text-sm font-bold text-slate-900">Hubungi Kami</h2>
            </div>

            <a
                href="https://wa.me/{{ $store['phone'] }}?text={{ urlencode('Halo, saya ingin bertanya tentang produk di ' . $store['name']) }}"
                target="_blank"
                rel="noopener noreferrer"
                class="flex items-center gap-4 rounded-2xl border-2 border-emerald-200 bg-emerald-50 px-4 py-3.5 hover:bg-emerald-100 transition"
            >
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-500 text-white">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347Z"/>
                        <path d="M12 0C5.373 0 0 5.373 0 12c0 2.089.535 4.05 1.474 5.756L.036 23.783a.75.75 0 0 0 .917.953l6.294-1.65A11.94 11.94 0 0 0 12 24c6.627 0 12-5.373 12-12S18.627 0 12 0Zm0 21.75a9.704 9.704 0 0 1-4.953-1.355l-.355-.211-3.682.965.981-3.586-.231-.371A9.712 9.712 0 0 1 2.25 12C2.25 6.615 6.615 2.25 12 2.25S21.75 6.615 21.75 12 17.385 21.75 12 21.75Z"/>
                    </svg>
                </div>
                <div class="min-w-0 flex-1">
                    <p class="text-sm font-bold text-emerald-800">Chat WhatsApp</p>
                    <p class="text-xs text-emerald-600">+{{ $store['phone'] }}</p>
                </div>
                <svg class="h-4 w-4 text-emerald-500 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                </svg>
            </a>
        </section>

        {{-- CTA Belanja --}}
        <a href="{{ route('store.home') }}" class="btn-primary w-full justify-center py-4 text-[15px]">
            <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
            </svg>
            Mulai Belanja
        </a>

    </main>
</div>
@endsection
