@extends('layouts.peserta')

@section('title', 'Penukaran Poin - Sistem Limbah Organik')

@section('content')
    <div class="space-y-6">
        <div class="grid gap-6 lg:grid-cols-5">
            <div class="overflow-hidden rounded-3xl border border-blue-100 bg-white shadow-lg lg:col-span-2">
                <div class="bg-gradient-to-r from-blue-700 via-blue-600 to-cyan-500 p-6 text-white">
                    <span class="rounded-full bg-white/20 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-white">
                        10 Poin = Rp 1.000
                    </span>
                    <h1 class="mt-3 text-2xl font-bold">Tukar Poin ke Rupiah</h1>
                    <p class="mt-1 text-sm text-blue-50">
                        Minimal penukaran <strong>10 poin</strong> dan wajib <strong>kelipatan 10</strong>. Saat diajukan, saldo poin Anda langsung terpotong.
                    </p>

                    <div class="mt-5 rounded-2xl border border-white/25 bg-white/15 p-4 backdrop-blur-xs">
                        <p class="text-xs font-semibold uppercase tracking-wide text-sky-100">Saldo Poin Tersedia</p>
                        <p class="mt-1 text-3xl font-extrabold text-white">
                            {{ number_format($user->points) }} Poin
                        </p>
                        <p class="text-xs font-medium text-sky-100">
                            Setara Rp {{ number_format(\App\Models\PointRedemption::calculateRupiah($user->points), 0, ',', '.') }}
                        </p>
                    </div>
                </div>

                <form method="POST" action="{{ route('peserta.redemptions.store') }}" class="space-y-4 p-6">
                    @csrf

                    <div>
                        <label for="points_spent" class="block text-sm font-semibold text-slate-700">Jumlah Poin Ditukar</label>
                        <input
                            id="points_spent"
                            type="number"
                            name="points_spent"
                            min="10"
                            step="10"
                            max="{{ max(10, $user->points) }}"
                            value="{{ old('points_spent', $user->points >= 10 ? 10 : '') }}"
                            placeholder="Contoh: 10, 20, 50"
                            required
                            class="mt-1.5 block w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 py-2.5 text-sm transition focus:border-blue-600 focus:bg-white focus:ring-4 focus:ring-blue-500/15 focus:outline-none"
                        >
                        @error('points_spent')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="rounded-2xl border border-blue-200 bg-blue-50/80 px-4 py-3 text-sm text-blue-950">
                        <p class="text-xs font-semibold uppercase tracking-wide text-blue-700">Estimasi Nominal Diterima</p>
                        <p id="rupiah-preview" class="mt-0.5 text-xl font-extrabold text-blue-800">Rp 0</p>
                        <p id="points-hint" class="mt-0.5 text-xs text-blue-700"></p>
                    </div>

                    <div>
                        <label for="reward_name" class="block text-sm font-semibold text-slate-700">Metode Pencairan</label>
                        <select id="reward_name" name="reward_name"
                                class="mt-1.5 block w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 py-2.5 text-sm transition focus:border-blue-600 focus:bg-white focus:ring-4 focus:ring-blue-500/15 focus:outline-none">
                            @php
                                $selectedMethod = old('reward_name', 'Penukaran Rupiah (Tunai)');
                            @endphp
                            <option value="Penukaran Rupiah (Tunai)" {{ $selectedMethod === 'Penukaran Rupiah (Tunai)' ? 'selected' : '' }}>Penukaran Rupiah (Tunai)</option>
                            <option value="Transfer Bank" {{ $selectedMethod === 'Transfer Bank' ? 'selected' : '' }}>Transfer Bank</option>
                            <option value="E-Wallet (DANA / OVO / GoPay)" {{ $selectedMethod === 'E-Wallet (DANA / OVO / GoPay)' ? 'selected' : '' }}>E-Wallet (DANA / OVO / GoPay)</option>
                        </select>
                        @error('reward_name')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="notes" class="block text-sm font-semibold text-slate-700">Catatan / Nomor Rekening / E-Wallet (Opsional)</label>
                        <textarea id="notes" name="notes" rows="2" placeholder="Contoh: DANA 081234567890 a.n. Budi"
                                  class="mt-1.5 block w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 py-2.5 text-sm transition focus:border-blue-600 focus:bg-white focus:ring-4 focus:ring-blue-500/15 focus:outline-none">{{ old('notes') }}</textarea>
                        @error('notes')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                            class="w-full rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 px-4 py-3 text-sm font-bold text-white shadow-sm transition hover:from-blue-700 hover:to-indigo-700 cursor-pointer disabled:cursor-not-allowed disabled:from-slate-300 disabled:to-slate-300"
                            {{ $user->points < 10 ? 'disabled' : '' }}>
                        {{ $user->points < 10 ? 'Saldo Poin Belum Mencukupi (Min. 10 Poin)' : 'Ajukan Penukaran Poin' }}
                    </button>
                </form>
            </div>

            <div class="rounded-3xl border border-blue-100 bg-white p-6 shadow-xs lg:col-span-3">
                <h2 class="text-lg font-bold text-slate-900">Riwayat Penukaran Poin Anda</h2>
                <p class="mt-0.5 text-sm text-slate-600">Pantau status pengajuan penukaran poin Anda.</p>

                @if ($redemptions->isEmpty())
                    <div class="mt-5 rounded-2xl border border-blue-200 bg-blue-50 px-4 py-3.5 text-sm text-blue-900">
                        Belum ada riwayat penukaran poin.
                    </div>
                @else
                    <div class="mt-5 overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200 text-sm">
                            <thead class="bg-blue-50/70">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-blue-900">Tanggal</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-blue-900">Metode</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-blue-900">Poin</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-blue-900">Nominal (Rp)</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-blue-900">Status</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-blue-900">Catatan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 bg-white">
                                @foreach ($redemptions as $redemption)
                                    <tr class="transition hover:bg-blue-50/40">
                                        <td class="whitespace-nowrap px-4 py-3 text-slate-700">{{ $redemption->created_at->format('d M Y H:i') }}</td>
                                        <td class="px-4 py-3 font-semibold text-slate-900">{{ $redemption->reward_name }}</td>
                                        <td class="px-4 py-3 font-semibold text-slate-900">{{ number_format($redemption->points_spent) }}</td>
                                        <td class="whitespace-nowrap px-4 py-3 font-bold text-blue-700">
                                            Rp {{ number_format($redemption->rupiah_amount, 0, ',', '.') }}
                                        </td>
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
                                        </td>
                                        <td class="px-4 py-3 text-slate-600">{{ $redemption->notes ?: '-' }}</td>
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
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const pointsInput = document.getElementById('points_spent');
        const rupiahPreview = document.getElementById('rupiah-preview');
        const pointsHint = document.getElementById('points-hint');
        const rupiahPerPoint = {{ \App\Models\PointRedemption::RUPIAH_PER_POINT }};
        const minPoints = {{ \App\Models\PointRedemption::MIN_POINTS }};
        const step = {{ \App\Models\PointRedemption::POINT_STEP }};
        const maxBalance = {{ (int) $user->points }};

        function formatRupiah(amount) {
            return 'Rp ' + amount.toLocaleString('id-ID');
        }

        function updateCalculation() {
            const raw = parseInt(pointsInput.value || '0', 10);
            const validPoints = Number.isNaN(raw) || raw < 0 ? 0 : raw;
            const rupiah = validPoints * rupiahPerPoint;

            rupiahPreview.textContent = formatRupiah(rupiah);

            if (validPoints === 0) {
                pointsHint.textContent = 'Masukkan jumlah poin minimal 10 (kelipatan 10).';
            } else if (validPoints < minPoints || validPoints % step !== 0) {
                pointsHint.textContent = 'Jumlah poin harus minimal 10 dan kelipatan 10.';
            } else if (validPoints > maxBalance) {
                pointsHint.textContent = 'Melebihi saldo poin tersedia (' + maxBalance + ' poin).';
            } else {
                pointsHint.textContent = validPoints + ' poin = ' + formatRupiah(rupiah);
            }
        }

        pointsInput.addEventListener('input', updateCalculation);
        updateCalculation();
    });
</script>
@endpush
