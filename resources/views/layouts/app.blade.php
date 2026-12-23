@php
    $hasBottomNav = auth()->check() && ! auth()->user()->isAdmin();
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="description" content="SIAP-BPS — Sistem Informasi Agenda Pegawai BPS Kabupaten Cirebon.">

        <title>{{ config('app.name') }} — Sistem Informasi Agenda Pegawai</title>

        <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-slate-50 font-sans text-slate-900 antialiased">
        <a
            href="#main-content"
            class="sr-only z-[60] rounded-lg bg-brand-600 px-4 py-2 text-sm font-semibold text-white focus:not-sr-only focus:fixed focus:left-4 focus:top-4"
        >Lewati ke konten utama</a>

        <div
            x-data="{ sidebarOpen: false }"
            x-on:keydown.escape.window="sidebarOpen = false"
            class="min-h-screen"
        >
            <div
                x-cloak
                x-show="sidebarOpen"
                x-transition.opacity
                class="fixed inset-0 z-50 bg-slate-950/60 backdrop-blur-sm lg:hidden"
                x-on:click="sidebarOpen = false"
                aria-hidden="true"
            ></div>

            @include('layouts.sidebar')

            <div class="flex min-h-screen flex-col lg:pl-72">
                @include('layouts.topbar')

                <main id="main-content" class="mx-auto w-full max-w-[1600px] flex-1 px-4 pt-6 sm:px-6 lg:px-8 lg:pt-8 {{ $hasBottomNav ? 'pb-24 lg:pb-10' : 'pb-10' }}">
                    <x-flash-message />

                    {{ $slot }}
                </main>

                <footer class="border-t border-slate-200/70 px-4 py-5 sm:px-6 lg:px-8 {{ $hasBottomNav ? 'hidden lg:block' : '' }}">
                    <div class="mx-auto flex max-w-[1600px] flex-col gap-1 text-xs text-slate-500 sm:flex-row sm:items-center sm:justify-between">
                        <p>&copy; {{ now()->year }} BPS Kabupaten Cirebon. Seluruh hak cipta dilindungi.</p>
                        <p>SIAP-BPS v1.0 &middot; Zona waktu Asia/Jakarta</p>
                    </div>
                </footer>
            </div>

            @include('layouts.bottom-nav')
        </div>

        @stack('modals')
        @stack('scripts')
    </body>
</html>
