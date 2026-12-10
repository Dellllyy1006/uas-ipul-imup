@extends('layouts.peserta')

@section('title', 'Dashboard Peserta - Sistem Limbah Organik')

@section('content')
    @php
        $user = auth()->user();
    @endphp

    <div class="space-y-6">
        <div class="rounded-3xl bg-gradient-to-r from-blue-800 via-blue-600 to-sky-500 p-6 text-white shadow-lg sm:p-8">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <span class="inline-flex rounded-full bg-white/20 px-3 py-0.5 text-xs font-semibold uppercase tracking-wider text-sky-50">
                        Role: {{ ucfirst($user->role) }}
                    </span>
                    <h1 class="mt-2 text-2xl font-bold sm:text-3xl">Dashboard Peserta &mdash; {{ $user->name }}</h1>
                    <p class="mt-0.5 text-sm text-blue-100">{{ $user->email }}</p>
                </div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <a href="{{ route('peserta.submissions.create') }}" class="rounded-xl bg-white px-4 py-2.5 text-sm font-bold text-blue-700 shadow-sm transition hover:bg-sky-50">
                        + Input Setoran Limbah
                    </a>
                    <a href="{{ route('peserta.redemptions.index') }}" class="rounded-xl border border-white/40 bg-white/15 px-4 py-2.5 text-sm font-semibold text-white backdrop-blur-xs transition hover:bg-white/25">
                        Tukar Poin
                    </a>
                </div>
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-2xl border border-blue-100 border-l-4 border-l-blue-600 bg-white p-5 shadow-xs">
                <p class="text-xs font-semibold uppercase tracking-wider text-blue-600">Poin Anda</p>
                <p class="mt-1.5 text-3xl font-extrabold text-slate-900">{{ number_format($stats['points']) }}</p>
                <p class="mt-1 text-xs text-slate-500">Setara Rp {{ number_format(\App\Models\PointRedemption::calculateRupiah($stats['points']), 0, ',', '.') }}</p>
            </div>
            <div class="rounded-2xl border border-blue-100 border-l-4 border-l-sky-500 bg-white p-5 shadow-xs">
                <p class="text-xs font-semibold uppercase tracking-wider text-sky-600">Total Setoran</p>
                <p class="mt-1.5 text-3xl font-extrabold text-slate-900">{{ number_format($stats['total']) }}</p>
                <p class="mt-1 text-xs text-slate-500">Semua setoran tercatat</p>
            </div>
            <div class="rounded-2xl border border-blue-100 border-l-4 border-l-amber-500 bg-white p-5 shadow-xs">
                <p class="text-xs font-semibold uppercase tracking-wider text-amber-600">Menunggu Verifikasi</p>
                <p class="mt-1.5 text-3xl font-extrabold text-amber-700">{{ number_format($stats['pending']) }}</p>
                <p class="mt-1 text-xs text-slate-500">Dalam antrean admin</p>
            </div>
            <div class="rounded-2xl border border-blue-100 border-l-4 border-l-emerald-500 bg-white p-5 shadow-xs">
                <p class="text-xs font-semibold uppercase tracking-wider text-emerald-600">Disetujui</p>
                <p class="mt-1.5 text-3xl font-extrabold text-emerald-700">{{ number_format($stats['approved']) }}</p>
                <p class="mt-1 text-xs text-slate-500">Berhasil terverifikasi</p>
            </div>
        </div>

        <div class="rounded-2xl border border-blue-100 bg-white p-6 shadow-xs sm:p-8">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4">
                <h2 class="text-lg font-bold text-slate-900">Setoran Terbaru</h2>
                <a href="{{ route('peserta.submissions.index') }}" class="rounded-xl border border-blue-200 bg-blue-50 px-3.5 py-1.5 text-sm font-semibold text-blue-700 transition hover:bg-blue-100">
                    Lihat Semua Riwayat
                </a>
            </div>

            @if ($recentSubmissions->isEmpty())
                <p class="mt-4 text-sm text-slate-600">
                    Belum ada data setoran limbah. Klik tombol <strong>+ Input Setoran Limbah</strong> untuk mulai menyetor Botol atau Kaleng.
                </p>
            @else
                <div class="mt-4 overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-blue-50/70">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-blue-900">Tanggal</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-blue-900">Jenis Limbah</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-blue-900">Ukuran / Jumlah</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-blue-900">Status</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-blue-900">Poin</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @foreach ($recentSubmissions as $submission)
                                <tr class="transition hover:bg-blue-50/40">
                                    <td class="whitespace-nowrap px-4 py-3 text-slate-700">{{ $submission->created_at->format('d M Y H:i') }}</td>
                                    <td class="px-4 py-3 font-semibold text-slate-900">{{ ucfirst($submission->waste_type) }}</td>
                                    <td class="px-4 py-3 text-slate-700">
                                        @if ($submission->waste_type === \App\Models\WasteSubmission::TYPE_BOTOL)
                                            {{ number_format($submission->quantity) }} pcs
                                        @else
                                            {{ number_format($submission->weight_grams) }} gram
                                        @endif
                                    </td>
                                    <td class="px-4 py-3">
                                        @php
                                            $statusClasses = match ($submission->status) {
                                                'approved' => 'bg-emerald-100 text-emerald-800',
                                                'rejected' => 'bg-rose-100 text-rose-800',
                                                default => 'bg-amber-100 text-amber-800',
                                            };
                                        @endphp
                                        <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold uppercase {{ $statusClasses }}">
                                            {{ ucfirst($submission->status) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 font-bold text-blue-700">{{ $submission->points_earned }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection
