<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#ffffff">

    <title>@yield('title', config('app.name', 'Artha Berkah Jaya'))</title>

    {{-- Inter font from Google Fonts — variable font, semua weight --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Top loading bar — muncul saat halaman pertama kali load --}}
    <style>
        #page-loader {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            z-index: 9999;
            background: linear-gradient(90deg, #10b981, #34d399, #6ee7b7, #34d399, #10b981);
            background-size: 300% 100%;
            animation: loader-grow 1s ease-out forwards, loader-shimmer 1s linear infinite;
            transform-origin: left;
        }
        @keyframes loader-grow {
            0%   { transform: scaleX(0); opacity: 1; }
            80%  { transform: scaleX(1); opacity: 1; }
            100% { transform: scaleX(1); opacity: 0; }
        }
        @keyframes loader-shimmer {
            0%   { background-position: 100% 0; }
            100% { background-position: -100% 0; }
        }
    </style>
</head>
<body class="bg-slate-50 font-sans text-slate-900 antialiased">

    {{-- Top page loading bar --}}
    <div id="page-loader"></div>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var el = document.getElementById('page-loader');
            if (el) { setTimeout(function () { el.style.display = 'none'; }, 1100); }
        });
    </script>

    {{-- App shell — max 560px, centered on desktop --}}
    <div class="relative mx-auto flex min-h-screen w-full max-w-[560px] flex-col bg-white">
        @yield('content')
    </div>

    @stack('scripts')
</body>
</html>
