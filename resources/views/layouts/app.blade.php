<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Limbah Organik (Botol & Kaleng)')</title>
    @include('partials.assets')
</head>
<body class="min-h-screen flex flex-col bg-gradient-to-br from-sky-50 via-blue-50/70 to-indigo-50 text-slate-900 antialiased">
    <header class="sticky top-0 z-30 border-b border-blue-100/80 bg-white/90 backdrop-blur-md shadow-xs">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-4 px-4 py-3.5 sm:px-6">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 text-base font-bold text-blue-900 transition hover:text-blue-700">
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-blue-600 to-indigo-600 text-white shadow-sm">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                </span>
                <span>Sistem Limbah Organik <span class="text-blue-600">(Botol &amp; Kaleng)</span></span>
            </a>

            <nav class="flex items-center gap-2.5">
                @auth
                    <a href="{{ route('dashboard') }}" class="rounded-xl border border-blue-200 bg-blue-50 px-4 py-2 text-sm font-semibold text-blue-700 transition hover:bg-blue-100">
                        Dashboard
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rounded-xl bg-rose-600 px-4 py-2 text-sm font-semibold text-white shadow-xs transition hover:bg-rose-700 cursor-pointer">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:border-blue-300 hover:bg-blue-50/60 hover:text-blue-700">
                        Login
                    </a>
                    <a href="{{ route('register') }}" class="rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:from-blue-700 hover:to-indigo-700">
                        Daftar Peserta
                    </a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="mx-auto w-full max-w-6xl flex-1 px-4 py-8 sm:px-6">
        @include('partials.flash')
        @yield('content')
    </main>

    <footer class="border-t border-blue-100 bg-white/80 py-4 text-center text-xs text-slate-500">
        &copy; {{ date('Y') }} Sistem Limbah Organik (Botol &amp; Kaleng) &mdash; Laravel 12 Monolit
    </footer>

    @stack('scripts')
</body>
</html>
