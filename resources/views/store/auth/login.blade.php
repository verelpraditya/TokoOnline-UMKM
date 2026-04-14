@extends('layouts.store')

@section('title', 'Masuk Pelanggan - '.config('app.name', 'Artha Berkah Jaya'))

@section('content')
    <div class="min-h-screen bg-slate-50">
        <header class="sticky top-0 z-20 border-b border-slate-200 bg-white/95 px-4 pb-4 pt-5 backdrop-blur">
            <div class="flex items-center gap-3">
                <a href="{{ route('store.home') }}" class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-600 transition hover:border-slate-300 hover:text-slate-900" aria-label="Kembali ke katalog">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M17 10a1 1 0 01-1 1H6.414l3.293 3.293a1 1 0 11-1.414 1.414l-5-5a1 1 0 010-1.414l5-5a1 1 0 011.414 1.414L6.414 9H16a1 1 0 011 1z" clip-rule="evenodd" />
                    </svg>
                </a>
                <div>
                    <p class="text-xs font-medium uppercase tracking-[0.24em] text-emerald-600">Akun Pelanggan</p>
                    <h1 class="mt-1 text-xl font-semibold tracking-tight text-slate-950">Masuk pelanggan</h1>
                </div>
            </div>
        </header>

        <main class="px-4 py-6">
            <section class="rounded-[28px] border border-slate-200 bg-white p-6 text-center shadow-sm">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-emerald-50 text-emerald-700">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M3 4.75A1.75 1.75 0 014.75 3h10.5A1.75 1.75 0 0117 4.75v10.5A1.75 1.75 0 0115.25 17H9.5a1 1 0 110-2h5.75a.25.25 0 00.25-.25V5.25a.25.25 0 00-.25-.25H4.75a.25.25 0 00-.25.25v9.5c0 .138.112.25.25.25H10a1 1 0 110 2H4.75A1.75 1.75 0 013 15.25V4.75Z" />
                        <path d="M9.293 8.293a1 1 0 011.414 0l3 3a1 1 0 010 1.414l-3 3a1 1 0 11-1.414-1.414L10.586 13H2a1 1 0 110-2h8.586L9.293 9.707a1 1 0 010-1.414Z" />
                    </svg>
                </div>

                <h2 class="mt-5 text-2xl font-semibold tracking-tight text-slate-950">Fitur login pelanggan sedang disiapkan</h2>
                <p class="mt-3 text-sm leading-7 text-slate-500">Sementara ini Anda tetap bisa belanja tanpa login dan melihat riwayat pesanan menggunakan nomor HP yang dipakai saat checkout.</p>

                <div class="mt-6 space-y-3">
                    <a href="{{ route('store.orders.history') }}" class="inline-flex w-full items-center justify-center rounded-[22px] bg-emerald-600 px-4 py-3.5 text-sm font-semibold text-white transition hover:bg-emerald-700">
                        Lihat Riwayat Pesanan
                    </a>
                    <a href="{{ route('store.home') }}" class="inline-flex w-full items-center justify-center rounded-[22px] border border-slate-200 bg-white px-4 py-3.5 text-sm font-semibold text-slate-700 transition hover:border-slate-300 hover:text-slate-900">
                        Kembali Belanja
                    </a>
                </div>
            </section>
        </main>
    </div>
@endsection
