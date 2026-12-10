@extends('layouts.peserta')

@section('title', 'Riwayat Setoran Limbah - Sistem Limbah Organik')

@section('content')
    <div class="rounded-2xl border border-blue-100 bg-white p-6 shadow-xs sm:p-8">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-100 pb-5">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Riwayat Setoran Limbah</h1>
                <p class="mt-0.5 text-sm text-slate-600">Daftar seluruh setoran Botol &amp; Kaleng milik Anda.</p>
            </div>
            <a href="{{ route('peserta.submissions.create') }}" class="rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:from-blue-700 hover:to-indigo-700">
                + Tambah Setoran
            </a>
        </div>

        @if ($submissions->isEmpty())
            <div class="mt-6 rounded-2xl border border-blue-200 bg-blue-50 px-4 py-3.5 text-sm text-blue-900">
                Anda belum memiliki riwayat setoran limbah. Silakan buat setoran baru melalui tombol <strong>+ Tambah Setoran</strong>.
            </div>
        @else
            <div class="mt-6 overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-blue-50/70">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-blue-900">#</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-blue-900">Tanggal</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-blue-900">Jenis Limbah</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-blue-900">Jumlah / Estimasi Berat</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-blue-900">Grade</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-blue-900">Status</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-blue-900">Poin</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-blue-900">Catatan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @foreach ($submissions as $index => $submission)
                            <tr class="transition hover:bg-blue-50/40">
                                <td class="px-4 py-3 text-slate-500">{{ $submissions->firstItem() + $index }}</td>
                                <td class="whitespace-nowrap px-4 py-3 text-slate-700">{{ $submission->created_at->format('d M Y H:i') }}</td>
                                <td class="px-4 py-3 font-semibold text-slate-900">{{ ucfirst($submission->waste_type) }}</td>
                                <td class="px-4 py-3 text-slate-700">
                                    @if ($submission->waste_type === \App\Models\WasteSubmission::TYPE_BOTOL)
                                        {{ number_format($submission->quantity) }} pcs
                                    @else
                                        {{ number_format($submission->weight_grams) }} gram
                                    @endif
                                </td>
                                <td class="px-4 py-3 font-semibold text-blue-800">{{ $submission->grade ?: '-' }}</td>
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
                                <td class="px-4 py-3 text-slate-600">{{ $submission->notes ?: '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $submissions->links() }}
            </div>
        @endif
    </div>
@endsection
