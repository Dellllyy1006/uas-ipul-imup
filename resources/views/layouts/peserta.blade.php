<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel Peserta - Sistem Limbah Organik')</title>
    @include('partials.assets')
</head>
<body class="min-h-screen flex flex-col bg-gradient-to-br from-sky-50 via-blue-50/70 to-indigo-50/50 text-slate-900 antialiased">
    <header class="sticky top-0 z-30 border-b border-blue-600/20 bg-gradient-to-r from-blue-700 via-blue-600 to-sky-600 text-white shadow-md">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-4 px-4 py-3.5 sm:px-6">
            <div class="flex items-center gap-3">
                <a href="{{ route('peserta.dashboard') }}" class="inline-flex items-center gap-2.5 text-base font-bold text-white transition hover:text-sky-100">
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-white/20 text-white backdrop-blur-xs">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                    </span>
                    <span>Sistem Limbah Organik</span>
                </a>
                <span class="rounded-full border border-white/25 bg-white/15 px-2.5 py-0.5 text-xs font-semibold uppercase tracking-wide text-white">
                    Peserta
                </span>
            </div>

            <nav class="flex flex-wrap items-center gap-2">
                <a href="{{ route('peserta.dashboard') }}"
                   class="rounded-xl px-3.5 py-2 text-sm font-semibold transition {{ request()->routeIs('peserta.dashboard') ? 'bg-white text-blue-700 shadow-xs' : 'text-blue-50 hover:bg-white/15' }}">
                    Dashboard
                </a>
                <a href="{{ route('peserta.submissions.create') }}"
                   class="rounded-xl px-3.5 py-2 text-sm font-semibold transition {{ request()->routeIs('peserta.submissions.create') ? 'bg-white text-blue-700 shadow-xs' : 'bg-sky-400/25 text-white ring-1 ring-white/30 hover:bg-white/25' }}">
                    + Input Setoran
                </a>
                <a href="{{ route('peserta.submissions.index') }}"
                   class="rounded-xl px-3.5 py-2 text-sm font-semibold transition {{ request()->routeIs('peserta.submissions.index') ? 'bg-white text-blue-700 shadow-xs' : 'text-blue-50 hover:bg-white/15' }}">
                    Riwayat Setoran
                </a>
                <a href="{{ route('peserta.redemptions.index') }}"
                   class="rounded-xl px-3.5 py-2 text-sm font-semibold transition {{ request()->routeIs('peserta.redemptions.*') ? 'bg-white text-blue-700 shadow-xs' : 'text-blue-50 hover:bg-white/15' }}">
                    Tukar Poin
                </a>
                <span class="rounded-full border border-white/30 bg-blue-900/35 px-3 py-1 text-xs font-bold text-sky-100">
                    Poin: {{ auth()->user()->points }}
                </span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="rounded-xl bg-rose-500 px-3.5 py-2 text-sm font-semibold text-white shadow-xs transition hover:bg-rose-600 cursor-pointer">
                        Logout
                    </button>
                </form>
            </nav>
        </div>
    </header>

    <main class="mx-auto w-full max-w-6xl flex-1 px-4 py-8 sm:px-6">
        @include('partials.flash')
        @yield('content')
    </main>

    <footer class="border-t border-blue-100 bg-white/80 py-4 text-center text-xs text-slate-500">
        Portal Peserta &mdash; Sistem Limbah Organik (Botol &amp; Kaleng)
    </footer>

    @stack('scripts')
</body>
</html>
