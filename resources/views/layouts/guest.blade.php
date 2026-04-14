<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Artha Berkah Jaya') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-950 font-sans text-slate-900 antialiased">
    <div class="relative flex min-h-screen items-center justify-center overflow-hidden px-4 py-10">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top,_rgba(22,163,74,0.22),_transparent_35%),linear-gradient(180deg,_#020617,_#0f172a)]"></div>

        <div class="relative w-full max-w-md overflow-hidden rounded-[28px] border border-white/10 bg-white/95 p-6 shadow-2xl shadow-emerald-950/20 backdrop-blur xl:p-8">
            <div class="mb-8 flex items-center justify-center">
                <a href="{{ route('store.home') }}" class="inline-flex items-center gap-3 text-slate-900">
                    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-600 text-lg font-bold text-white">AB</span>
                    <span class="text-left">
                        <span class="block text-sm font-medium uppercase tracking-[0.24em] text-slate-500">UMKM Store</span>
                        <span class="block text-lg font-semibold">{{ config('app.name', 'Artha Berkah Jaya') }}</span>
                    </span>
                </a>
            </div>

            {{ $slot }}
        </div>
    </div>
</body>
</html>
