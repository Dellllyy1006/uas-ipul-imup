@extends('layouts.admin')

@section('title', 'Dashboard Admin - Sistem Limbah Organik')

@section('content')
    @php
        $user = auth()->user();
    @endphp

    <div class="space-y-6">
        <div class="rounded-3xl bg-gradient-to-r from-slate-900 via-blue-900 to-blue-700 p-6 text-white shadow-lg sm:p-8">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <span class="inline-flex rounded-full border border-sky-300/30 bg-sky-400/20 px-3 py-0.5 text-xs font-semibold uppercase tracking-wider text-sky-100">
                        Role: {{ ucfirst($user->role) }}
                    </span>
                    <h1 class="mt-2 text-2xl font-bold sm:text-3xl">Dashboard Admin &mdash; {{ $user->name }}</h1>
                    <p class="mt-0.5 text-sm text-blue-100">{{ $user->email }}</p>
                </div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <a href="{{ route('admin.submissions.index') }}" class="rounded-xl bg-white px-4 py-2.5 text-sm font-bold text-blue-800 shadow-sm transition hover:bg-sky-50">
                        Lihat Setoran Masuk ({{ $stats['pending'] }})
                    </a>
                    <a href="{{ route('admin.redemptions.index') }}" class="rounded-xl border border-white/30 bg-white/15 px-4 py-2.5 text-sm font-semibold text-white backdrop-blur-xs transition hover:bg-white/25">
                        Kelola Penukaran Poin ({{ $stats['pending_redemptions'] }})
                    </a>
                </div>
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-2xl border border-blue-100 border-l-4 border-l-blue-600 bg-white p-5 shadow-xs transition hover:shadow-md">
                <p class="text-xs font-semibold uppercase tracking-wider text-blue-600">Total Peserta Terdaftar</p>
                <p class="mt-1.5 text-3xl font-extrabold text-slate-900">{{ number_format($stats['peserta']) }}</p>
                <p class="mt-1 text-xs text-slate-500">Akun berstatus peserta</p>
            </div>

            <div class="rounded-2xl border border-blue-100 border-l-4 border-l-cyan-500 bg-white p-5 shadow-xs transition hover:shadow-md">
                <p class="text-xs font-semibold uppercase tracking-wider text-cyan-700">Total Berat Kaleng Terkumpul</p>
                <p class="mt-1.5 text-3xl font-extrabold text-slate-900">{{ number_format($stats['total_kaleng_grams']) }} gram</p>
                <p class="mt-1 text-xs text-slate-500">Setoran kaleng disetujui</p>
            </div>

            <div class="rounded-2xl border border-blue-100 border-l-4 border-l-indigo-500 bg-white p-5 shadow-xs transition hover:shadow-md">
                <p class="text-xs font-semibold uppercase tracking-wider text-indigo-600">Total Botol Terkumpul</p>
                <p class="mt-1.5 text-3xl font-extrabold text-slate-900">{{ number_format($stats['total_botol_pcs']) }} pcs</p>
                <p class="mt-1 text-xs text-slate-500">Setoran botol disetujui</p>
            </div>

            <div class="rounded-2xl border border-blue-100 border-l-4 border-l-amber-500 bg-white p-5 shadow-xs transition hover:shadow-md">
                <p class="text-xs font-semibold uppercase tracking-wider text-amber-600">Pengajuan Pending</p>
                <p class="mt-1.5 text-3xl font-extrabold text-amber-700">{{ number_format($stats['total_pending']) }}</p>
                <p class="mt-1 text-xs text-slate-600">
                    {{ $stats['pending'] }} setoran &middot; {{ $stats['pending_redemptions'] }} penukaran poin
                </p>
            </div>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-blue-100 bg-white px-6 py-4 text-sm text-slate-600 shadow-xs">
            <p>
                Status verifikasi setoran:
                <a href="{{ route('admin.submissions.index', ['status' => 'approved']) }}" class="font-semibold text-emerald-700 hover:underline">{{ $stats['approved'] }} Disetujui</a> &middot;
                <a href="{{ route('admin.submissions.index', ['status' => 'rejected']) }}" class="font-semibold text-rose-700 hover:underline">{{ $stats['rejected'] }} Ditolak</a>.
            </p>
            <p>
                Gunakan menu <strong class="text-blue-800">Setoran Masuk (Pending)</strong> dan <strong class="text-blue-800">Kelola Penukaran Poin</strong> untuk memproses antrean.
            </p>
        </div>
    </div>
@endsection
