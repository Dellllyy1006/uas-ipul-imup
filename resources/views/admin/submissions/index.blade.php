@extends('layouts.admin')

@section('title', 'Riwayat & Verifikasi Setoran - Admin Sistem Limbah Organik')

@section('content')
    <div class="rounded-3xl border border-blue-100 bg-white p-6 shadow-xs sm:p-8">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-100 pb-5">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">
                    @if ($statusFilter === \App\Models\WasteSubmission::STATUS_PENDING)
                        Daftar Setoran Masuk (Pending)
                    @elseif ($statusFilter === \App\Models\WasteSubmission::STATUS_APPROVED)
                        Riwayat Setoran Disetujui (Approved)
                    @elseif ($statusFilter === \App\Models\WasteSubmission::STATUS_REJECTED)
                        Riwayat Setoran Ditolak (Rejected)
                    @else
                        Riwayat Semua Setoran Limbah
                    @endif
                </h1>
                <p class="mt-0.5 text-sm text-slate-600">
                    Filter dan kelola riwayat setoran limbah Botol &amp; Kaleng berdasarkan status verifikasi.
                </p>
            </div>
            <span class="rounded-full bg-blue-100 px-3.5 py-1 text-xs font-bold uppercase tracking-wide text-blue-800">
                @if ($statusFilter === \App\Models\WasteSubmission::STATUS_PENDING)
                    Total Pending: {{ $submissions->total() }}
                @else
                    Total Data: {{ $submissions->total() }}
                @endif
            </span>
        </div>

        <div class="mt-5 flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap gap-2">
                @php
                    $tabs = [
                        \App\Models\WasteSubmission::STATUS_PENDING => 'Pending',
                        \App\Models\WasteSubmission::STATUS_APPROVED => 'Approved',
                        \App\Models\WasteSubmission::STATUS_REJECTED => 'Rejected',
                        'all' => 'Semua',
                    ];
                @endphp
                @foreach ($tabs as $key => $label)
                    <a href="{{ route('admin.submissions.index', ['status' => $key]) }}"
                       class="rounded-xl px-3.5 py-2 text-xs font-semibold uppercase tracking-wide transition {{ $statusFilter === $key ? 'bg-blue-600 text-white shadow-xs' : 'border border-blue-100 bg-blue-50/60 text-blue-800 hover:bg-blue-100' }}">
                        {{ $label }} ({{ $statusCounts[$key] ?? 0 }})
                    </a>
                @endforeach
            </div>

            <form method="GET" action="{{ route('admin.submissions.index') }}" class="flex items-center gap-2">
                <label for="status" class="text-xs font-semibold uppercase tracking-wide text-slate-500">Filter Status:</label>
                <select id="status" name="status" onchange="this.form.submit()"
                        class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-semibold text-slate-700 focus:border-blue-600 focus:outline-none">
                    <option value="pending" {{ $statusFilter === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="approved" {{ $statusFilter === 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="rejected" {{ $statusFilter === 'rejected' ? 'selected' : '' }}>Rejected</option>
                    <option value="all" {{ $statusFilter === 'all' ? 'selected' : '' }}>Semua</option>
                </select>
                <button type="submit" class="rounded-xl border border-blue-200 bg-blue-50 px-3.5 py-2 text-xs font-semibold text-blue-700 hover:bg-blue-100 cursor-pointer">
                    Terapkan
                </button>
            </form>
        </div>

        @if ($submissions->isEmpty())
            <div class="mt-6 rounded-2xl border border-blue-200 bg-blue-50 px-4 py-3.5 text-sm text-blue-900">
                Tidak ada setoran pada filter status <strong>{{ $statusFilter }}</strong> saat ini.
            </div>
        @else
            <div class="mt-6 overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-blue-50/80">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-blue-900">#</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-blue-900">Tanggal Masuk</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-blue-900">Peserta</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-blue-900">Jenis Limbah</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-blue-900">Jumlah / Estimasi Berat</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-blue-900">Grade</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-blue-900">Poin</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-blue-900">Catatan</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-blue-900">Status</th>
                            <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wider text-blue-900">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @foreach ($submissions as $index => $submission)
                            <tr class="transition hover:bg-blue-50/40">
                                <td class="px-4 py-3 text-slate-500">{{ $submissions->firstItem() + $index }}</td>
                                <td class="whitespace-nowrap px-4 py-3 text-slate-700">
                                    {{ $submission->created_at->format('d M Y H:i') }}
                                </td>
                                <td class="px-4 py-3">
                                    <p class="font-semibold text-slate-900">{{ $submission->user->name }}</p>
                                    <p class="text-xs text-slate-500">{{ $submission->user->email }}</p>
                                </td>
                                <td class="px-4 py-3 font-semibold text-slate-900">
                                    {{ ucfirst($submission->waste_type) }}
                                </td>
                                <td class="px-4 py-3 text-slate-700">
                                    @if ($submission->waste_type === \App\Models\WasteSubmission::TYPE_BOTOL)
                                        {{ number_format($submission->quantity) }} pcs
                                    @else
                                        {{ number_format($submission->weight_grams) }} gram
                                    @endif
                                </td>
                                <td class="px-4 py-3 font-semibold text-blue-800">
                                    {{ $submission->grade ?: '-' }}
                                </td>
                                <td class="px-4 py-3 font-bold text-blue-700">
                                    {{ number_format($submission->points_earned) }}
                                </td>
                                <td class="px-4 py-3 text-slate-600">
                                    {{ $submission->notes ?: '-' }}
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
                                    @if ($submission->verifier)
                                        <p class="mt-1 text-xs text-slate-500">oleh {{ $submission->verifier->name }}</p>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 text-right">
                                    <a href="{{ route('admin.submissions.show', $submission) }}"
                                       class="inline-flex items-center rounded-xl bg-blue-600 px-3.5 py-1.5 text-xs font-semibold text-white shadow-xs transition hover:bg-blue-700">
                                        {{ $submission->status === \App\Models\WasteSubmission::STATUS_PENDING ? 'Detail & Grading' : 'Lihat Detail' }}
                                    </a>
                                </td>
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
