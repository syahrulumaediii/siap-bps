<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="robots" content="noindex, nofollow">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Akses Ditolak — {{ config('app.name') }}</title>

        <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-slate-50 font-sans text-slate-900 antialiased">
        <div class="relative flex min-h-screen items-center justify-center overflow-hidden px-5 py-10">
            <div class="pointer-events-none absolute -left-28 -top-28 h-96 w-96 rounded-full bg-brand-100/70 blur-3xl" aria-hidden="true"></div>
            <div class="pointer-events-none absolute -bottom-32 -right-28 h-96 w-96 rounded-full bg-red-100/50 blur-3xl" aria-hidden="true"></div>

            <div class="relative w-full max-w-lg">
                <div class="mb-8 flex justify-center">
                    <x-brand-logo />
                </div>

                <div class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-[0_30px_80px_-32px_rgba(15,23,42,0.3)]">
                    <div class="h-1.5 bg-gradient-to-r from-red-500 via-orange-400 to-amber-300"></div>

                    <div class="p-7 text-center sm:p-10">
                        <div class="mx-auto grid h-16 w-16 place-items-center rounded-2xl bg-red-50 text-red-600 ring-1 ring-red-100">
                            <x-icon name="shield-check" class="h-8 w-8" />
                        </div>

                        <p class="mt-6 text-xs font-bold uppercase tracking-[0.18em] text-red-500">Error 403</p>
                        <h1 class="mt-2 text-2xl font-extrabold tracking-[-0.03em] text-slate-950">Akses Ditolak</h1>
                        <p class="mx-auto mt-3 max-w-sm text-sm leading-6 text-slate-500">
                            Anda tidak memiliki izin untuk mengakses halaman ini. Halaman tersebut hanya tersedia untuk pengguna dengan hak akses yang sesuai.
                        </p>

                        <div class="mt-8 flex flex-col gap-2.5 sm:flex-row sm:justify-center">
                            @auth
                                <a
                                    href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}"
                                    class="siap-btn-primary"
                                >
                                    <x-icon name="arrow-left" class="h-4 w-4" />
                                    Kembali ke Dashboard
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="siap-btn-primary">
                                    <x-icon name="arrow-left" class="h-4 w-4" />
                                    Kembali ke Halaman Masuk
                                </a>
                            @endauth
                        </div>

                        <p class="mt-6 text-[11px] leading-5 text-slate-400">
                            Jika Anda merasa seharusnya memiliki akses, silakan hubungi Administrator SIAP-BPS.
                        </p>
                    </div>
                </div>

                <p class="mt-6 text-center text-[11px] text-slate-400">
                    SIAP-BPS &middot; BPS Kabupaten Cirebon
                </p>
            </div>
        </div>
    </body>
</html>
