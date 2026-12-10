@extends('layouts.app')

@section('title', 'Beranda - Sistem Limbah Organik (Botol & Kaleng)')

@section('content')
    <div class="space-y-8">
        <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-blue-800 via-blue-600 to-cyan-500 p-8 text-white shadow-xl sm:p-12">
            <div class="pointer-events-none absolute -top-24 -right-24 h-72 w-72 rounded-full bg-white/10 blur-2xl"></div>
            <div class="pointer-events-none absolute -bottom-24 -left-16 h-64 w-64 rounded-full bg-sky-300/20 blur-2xl"></div>

            <div class="relative z-10 max-w-3xl">
                <span class="inline-flex items-center gap-2 rounded-full border border-white/25 bg-white/15 px-3.5 py-1 text-xs font-semibold uppercase tracking-wider text-sky-50 backdrop-blur-xs">
                    Laravel 12 Monolit &bull; Eco-Blue Platform
                </span>
                <h1 class="mt-4 text-3xl font-extrabold tracking-tight text-white sm:text-4xl">
                    Sistem Limbah Organik (Botol &amp; Kaleng)
                </h1>
                <p class="mt-3 text-base leading-relaxed text-blue-50 sm:text-lg">
                    Kelola penyetoran botol &amp; kaleng lebih mudah, transparan, dan terukur. Dapatkan poin otomatis sesuai kualitas limbah dan tukarkan menjadi Rupiah.
                </p>

                <div class="mt-7 flex flex-wrap gap-3">
                    @guest
                        <a href="{{ route('register') }}" class="inline-flex items-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-bold text-blue-700 shadow-md transition hover:bg-sky-50">
                            Daftar sebagai Peserta &rarr;
                        </a>
                        <a href="{{ route('login') }}" class="inline-flex items-center rounded-xl border border-white/40 bg-white/10 px-5 py-3 text-sm font-semibold text-white backdrop-blur-xs transition hover:bg-white/20">
                            Login Sekarang
                        </a>
                    @else
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-bold text-blue-700 shadow-md transition hover:bg-sky-50">
                            Buka Dashboard &rarr;
                        </a>
                    @endguest
                </div>
            </div>
        </section>

        <section class="grid gap-5 sm:grid-cols-3">
            <div class="rounded-2xl border border-blue-100 bg-white p-6 shadow-xs transition hover:-translate-y-0.5 hover:shadow-md">
                <div class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-blue-100 text-blue-700">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                </div>
                <h2 class="mt-4 text-lg font-bold text-slate-900">Setoran Botol &amp; Kaleng</h2>
                <p class="mt-1.5 text-sm text-slate-600">
                    Input dinamis sesuai jenis limbah: jumlah (<strong>pcs</strong>) untuk Botol dan estimasi berat (<strong>gram</strong>) untuk Kaleng.
                </p>
            </div>

            <div class="rounded-2xl border border-blue-100 bg-white p-6 shadow-xs transition hover:-translate-y-0.5 hover:shadow-md">
                <div class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-sky-100 text-sky-700">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                    </svg>
                </div>
                <h2 class="mt-4 text-lg font-bold text-slate-900">Grading &amp; Poin Otomatis</h2>
                <p class="mt-1.5 text-sm text-slate-600">
                    Verifikasi transparan dengan Grade A&ndash;D dan perhitungan poin otomatis yang masuk langsung ke saldo peserta.
                </p>
            </div>

            <div class="rounded-2xl border border-blue-100 bg-white p-6 shadow-xs transition hover:-translate-y-0.5 hover:shadow-md">
                <div class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-100 text-indigo-700">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h2 class="mt-4 text-lg font-bold text-slate-900">Tukar Poin ke Rupiah</h2>
                <p class="mt-1.5 text-sm text-slate-600">
                    Tukarkan kelipatan 10 poin menjadi Rupiah (<strong>10 poin = Rp 1.000</strong>) secara instan dengan proteksi saldo aman.
                </p>
            </div>
        </section>
    </div>
@endsection
