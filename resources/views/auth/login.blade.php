@extends('layouts.app')

@section('title', 'Login - Sistem Limbah Organik')

@section('content')
    <div class="mx-auto max-w-md overflow-hidden rounded-3xl border border-blue-100 bg-white shadow-lg">
        <div class="bg-gradient-to-r from-blue-800 via-blue-600 to-cyan-500 px-6 py-6 text-white sm:px-8">
            <span class="inline-flex rounded-full bg-white/20 px-3 py-0.5 text-xs font-semibold uppercase tracking-wider">
                Autentikasi Manual
            </span>
            <h1 class="mt-2 text-2xl font-bold">Login Sistem</h1>
            <p class="mt-1 text-sm text-blue-50">Masuk menggunakan akun Peserta atau Admin Anda.</p>
        </div>

        <div class="p-6 sm:p-8">
            <form method="POST" action="{{ route('login.attempt') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-700">Alamat Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email"
                           class="mt-1.5 block w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 py-2.5 text-sm transition focus:border-blue-600 focus:bg-white focus:ring-4 focus:ring-blue-500/15 focus:outline-none">
                    @error('email')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-slate-700">Kata Sandi</label>
                    <input id="password" type="password" name="password" required autocomplete="current-password"
                           class="mt-1.5 block w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 py-2.5 text-sm transition focus:border-blue-600 focus:bg-white focus:ring-4 focus:ring-blue-500/15 focus:outline-none">
                    @error('password')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center gap-2">
                    <input id="remember" type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}
                           class="h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                    <label for="remember" class="text-sm text-slate-700">Ingat sesi saya</label>
                </div>

                <button type="submit" class="w-full rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 px-4 py-3 text-sm font-bold text-white shadow-sm transition hover:from-blue-700 hover:to-indigo-700 cursor-pointer">
                    Masuk
                </button>
            </form>

            <p class="mt-5 text-center text-sm text-slate-600">
                Belum punya akun? <a href="{{ route('register') }}" class="font-semibold text-blue-600 hover:underline">Daftar sebagai Peserta</a>
            </p>

            @if (app()->environment('local'))
                <div class="mt-5 rounded-2xl border border-blue-100 bg-blue-50/80 p-4 text-xs text-blue-950">
                    <p class="font-bold text-blue-800">Akun Seeder Lokal (Password: <code class="rounded bg-white px-1.5 py-0.5 font-mono text-blue-700">password</code>)</p>
                    <p class="mt-1.5">Admin: <code class="font-mono text-blue-700">admin@limbah.test</code></p>
                    <p class="mt-0.5">Peserta: <code class="font-mono text-blue-700">peserta@limbah.test</code> / <code class="font-mono text-blue-700">budi@limbah.test</code></p>
                </div>
            @endif
        </div>
    </div>
@endsection
