<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel Admin - Sistem Limbah Organik')</title>
    @include('partials.assets')
</head>
<body class="min-h-screen flex flex-col bg-gradient-to-br from-slate-100 via-blue-50/70 to-sky-50 text-slate-900 antialiased">
    <header class="sticky top-0 z-30 border-b border-blue-900/40 bg-gradient-to-r from-slate-900 via-blue-950 to-indigo-950 text-white shadow-md">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-4 px-4 py-3.5 sm:px-6">
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2.5 text-base font-bold text-white transition hover:text-sky-300">
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-blue-500 to-cyan-400 text-white shadow-sm">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </span>
                    <span>Admin Limbah Organik</span>
                </a>
                <span class="rounded-full border border-sky-400/30 bg-sky-500/20 px-2.5 py-0.5 text-xs font-semibold uppercase tracking-wide text-sky-200">
                    Admin
                </span>
            </div>

            <nav class="flex flex-wrap items-center gap-2">
                <a href="{{ route('admin.dashboard') }}"
                   class="rounded-xl px-3.5 py-2 text-sm font-semibold transition {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600 text-white shadow-xs' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                    Dashboard Admin
                </a>
                <a href="{{ route('admin.submissions.index') }}"
                   class="rounded-xl px-3.5 py-2 text-sm font-semibold transition {{ request()->routeIs('admin.submissions.*') ? 'bg-blue-600 text-white shadow-xs' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                    Setoran Masuk (Pending)
                </a>
                <a href="{{ route('admin.redemptions.index') }}"
                   class="rounded-xl px-3.5 py-2 text-sm font-semibold transition {{ request()->routeIs('admin.redemptions.*') ? 'bg-blue-600 text-white shadow-xs' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                    Kelola Penukaran Poin
                </a>
                <span class="hidden rounded-full bg-white/10 px-3 py-1 text-xs font-medium text-sky-100 sm:inline">
                    {{ auth()->user()->name }}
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
        Panel Administrasi &mdash; Sistem Limbah Organik (Botol &amp; Kaleng)
    </footer>

    @stack('scripts')
</body>
</html>
