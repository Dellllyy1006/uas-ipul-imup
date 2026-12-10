@extends('layouts.admin')

@section('title', 'Kelola Penukaran Poin - Admin Sistem Limbah Organik')

@section('content')
    <div class="rounded-3xl border border-blue-100 bg-white p-6 shadow-xs sm:p-8">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-100 pb-5">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Kelola Penukaran Poin</h1>
                <p class="mt-0.5 text-sm text-slate-600">
                    Setujui pencairan poin (<strong>Completed</strong>) atau tolak (<strong>Rejected</strong>) untuk mengembalikan poin ke peserta secara otomatis.
                </p>
            </div>
            <span class="rounded-full bg-blue-100 px-3.5 py-1 text-xs font-bold uppercase tracking-wide text-blue-800">
                Pending Penukaran: {{ $pendingCount }}
            </span>
        </div>

        <div class="mt-5 flex flex-wrap gap-2">
            @php
                $tabs = [
                    'all' => 'Semua',
                    \App\Models\PointRedemption::STATUS_PENDING => 'Pending',
                    \App\Models\PointRedemption::STATUS_COMPLETED => 'Completed',
                    \App\Models\PointRedemption::STATUS_REJECTED => 'Rejected',
                ];
            @endphp
            @foreach ($tabs as $key => $label)
                <a href="{{ route('admin.redemptions.index', ['status' => $key]) }}"
                   class="rounded-xl px-3.5 py-2 text-xs font-semibold uppercase tracking-wide transition {{ $statusFilter === $key ? 'bg-blue-600 text-white shadow-xs' : 'border border-blue-100 bg-blue-50/60 text-blue-800 hover:bg-blue-100' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        @if ($redemptions->isEmpty())
            <div class="mt-6 rounded-2xl border border-blue-200 bg-blue-50 px-4 py-3.5 text-sm text-blue-900">
                Belum ada pengajuan penukaran poin pada filter ini.
            </div>
        @else
            <div class="mt-6 overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-blue-50/80">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-blue-900">#</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-blue-900">Tanggal</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-blue-900">Peserta</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-blue-900">Metode</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-blue-900">Poin &amp; Nominal</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-blue-900">Catatan</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-blue-900">Status</th>
                            <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wider text-blue-900">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @foreach ($redemptions as $index => $redemption)
                            <tr class="transition hover:bg-blue-50/40">
                                <td class="px-4 py-3 text-slate-500">{{ $redemptions->firstItem() + $index }}</td>
                                <td class="whitespace-nowrap px-4 py-3 text-slate-700">{{ $redemption->created_at->format('d M Y H:i') }}</td>
                                <td class="px-4 py-3">
                                    <p class="font-semibold text-slate-900">{{ $redemption->user->name }}</p>
                                    <p class="text-xs text-slate-500">{{ $redemption->user->email }}</p>
                                </td>
                                <td class="px-4 py-3 font-semibold text-slate-900">{{ $redemption->reward_name }}</td>
                                <td class="whitespace-nowrap px-4 py-3">
                                    <p class="font-semibold text-slate-900">{{ number_format($redemption->points_spent) }} poin</p>
                                    <p class="text-xs font-bold text-blue-700">Rp {{ number_format($redemption->rupiah_amount, 0, ',', '.') }}</p>
                                </td>
                                <td class="px-4 py-3 text-slate-600">{{ $redemption->notes ?: '-' }}</td>
                                <td class="px-4 py-3">
                                    @php
                                        $statusClasses = match ($redemption->status) {
                                            'completed', 'approved' => 'bg-emerald-100 text-emerald-800',
                                            'rejected' => 'bg-rose-100 text-rose-800',
                                            default => 'bg-amber-100 text-amber-800',
                                        };
                                    @endphp
                                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold uppercase {{ $statusClasses }}">
                                        {{ ucfirst($redemption->status) }}
                                    </span>
                                    @if ($redemption->processor)
                                        <p class="mt-1 text-xs text-slate-500">oleh {{ $redemption->processor->name }}</p>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 text-right">
                                    @if ($redemption->status === \App\Models\PointRedemption::STATUS_PENDING)
                                        <div class="inline-flex items-center gap-2">
                                            <form method="POST" action="{{ route('admin.redemptions.complete', $redemption) }}">
                                                @csrf
                                                <button type="submit" class="rounded-xl bg-blue-600 px-3.5 py-1.5 text-xs font-semibold text-white shadow-xs transition hover:bg-blue-700 cursor-pointer">
                                                    Setujui (Completed)
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.redemptions.reject', $redemption) }}">
                                                @csrf
                                                <button type="submit" class="rounded-xl bg-rose-600 px-3.5 py-1.5 text-xs font-semibold text-white shadow-xs transition hover:bg-rose-700 cursor-pointer">
                                                    Tolak &amp; Refund
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                        <span class="text-xs text-slate-400">Selesai diproses</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $redemptions->links() }}
            </div>
        @endif
    </div>
@endsection
