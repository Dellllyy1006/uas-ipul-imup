@extends('layouts.admin')

@section('title', 'Detail & Grading Setoran #' . $submission->id . ' - Admin')

@section('content')
    <div class="mx-auto max-w-3xl space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3 rounded-3xl bg-gradient-to-r from-slate-900 via-blue-900 to-blue-700 p-6 text-white shadow-lg">
            <div>
                <h1 class="text-2xl font-bold">Detail &amp; Grading Setoran #{{ $submission->id }}</h1>
                <p class="mt-0.5 text-sm text-blue-100">
                    Periksa detail setoran, tentukan Grade (A, B, C, atau D), sesuaikan ukuran aktual, lalu setujui atau tolak setoran.
                </p>
            </div>
            <a href="{{ route('admin.submissions.index') }}" class="rounded-xl border border-white/30 bg-white/15 px-3.5 py-2 text-xs font-semibold text-white backdrop-blur-xs transition hover:bg-white/25">
                &larr; Kembali ke Daftar Pending
            </a>
        </div>

        <div class="rounded-3xl border border-blue-100 bg-white p-6 shadow-xs">
            <h2 class="border-b border-slate-100 pb-3 text-base font-bold text-slate-900">Informasi Setoran</h2>

            <dl class="mt-4 grid gap-4 text-sm sm:grid-cols-2">
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Nama Peserta</dt>
                    <dd class="mt-1 font-semibold text-slate-900">{{ $submission->user->name }}</dd>
                    <dd class="text-xs text-slate-500">{{ $submission->user->email }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Tanggal Setor</dt>
                    <dd class="mt-1 text-slate-800">{{ $submission->created_at->format('d M Y H:i') }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Jenis Limbah</dt>
                    <dd class="mt-1 font-semibold text-blue-800">{{ ucfirst($submission->waste_type) }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Status Saat Ini</dt>
                    <dd class="mt-1">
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
                    </dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Ukuran / Jumlah Tercatat</dt>
                    <dd class="mt-1 font-semibold text-slate-900">
                        @if ($submission->waste_type === \App\Models\WasteSubmission::TYPE_BOTOL)
                            {{ number_format($submission->quantity) }} pcs
                        @else
                            {{ number_format($submission->weight_grams) }} gram
                        @endif
                    </dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Grade &amp; Poin</dt>
                    <dd class="mt-1 font-semibold text-slate-900">
                        {{ $submission->grade ? 'Grade ' . $submission->grade : 'Belum ditentukan' }}
                        @if ($submission->status === \App\Models\WasteSubmission::STATUS_APPROVED)
                            &middot; <span class="text-blue-700">+{{ $submission->points_earned }} poin</span>
                        @endif
                    </dd>
                </div>
            </dl>
        </div>

        <div class="rounded-3xl border border-blue-100 bg-white p-6 shadow-xs">
            <h2 class="border-b border-slate-100 pb-3 text-base font-bold text-slate-900">
                Penentuan Grade &amp; Penyesuaian Ukuran Aktual
            </h2>

            @if ($submission->status !== \App\Models\WasteSubmission::STATUS_PENDING)
                <div class="mt-4 rounded-2xl border border-blue-100 bg-blue-50/70 px-4 py-3 text-sm text-slate-700">
                    Setoran ini sudah berstatus <strong>{{ ucfirst($submission->status) }}</strong>
                    @if ($submission->verifier)
                        oleh <strong>{{ $submission->verifier->name }}</strong>
                        pada {{ $submission->verified_at?->format('d M Y H:i') }}
                    @endif
                    dan tidak dapat diubah lagi.
                </div>
            @else
                <div class="mt-4 rounded-2xl border border-blue-200 bg-blue-50 px-4 py-3 text-xs text-blue-950">
                    <p class="font-bold text-blue-800">Aturan Perhitungan Poin Otomatis:</p>
                    <p class="mt-1">
                        &bull; <strong>Botol:</strong> 10 poin/pcs &times; pengali Grade (A: 1.5x, B: 1.2x, C: 1.0x, D: 0.5x).<br>
                        &bull; <strong>Kaleng:</strong> 50 poin per 500 gram &times; pengali Grade (A: 1.5x, B: 1.2x, C: 1.0x, D: 0.5x).
                    </p>
                </div>

                <form id="grading-form" method="POST" action="{{ route('admin.submissions.update', $submission) }}" class="mt-5 space-y-4">
                    @csrf
                    @method('PATCH')

                    <div>
                        <label for="grade" class="block text-sm font-semibold text-slate-700">Grade Kualitas Limbah</label>
                        <select id="grade" name="grade" required
                                class="mt-1.5 block w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 py-2.5 text-sm transition focus:border-blue-600 focus:bg-white focus:ring-4 focus:ring-blue-500/15 focus:outline-none">
                            <option value="">-- Pilih Grade (A / B / C / D) --</option>
                            @foreach (\App\Models\WasteSubmission::GRADES as $gradeOption)
                                <option value="{{ $gradeOption }}" {{ old('grade', $submission->grade) === $gradeOption ? 'selected' : '' }}>
                                    Grade {{ $gradeOption }}
                                </option>
                            @endforeach
                        </select>
                        @error('grade')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    @if ($submission->waste_type === \App\Models\WasteSubmission::TYPE_BOTOL)
                        <div>
                            <label for="quantity" class="block text-sm font-semibold text-slate-700">Jumlah Botol Aktual (pcs)</label>
                            <input
                                id="quantity"
                                type="number"
                                name="quantity"
                                min="1"
                                step="1"
                                required
                                value="{{ old('quantity', $submission->quantity) }}"
                                class="mt-1.5 block w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 py-2.5 text-sm transition focus:border-blue-600 focus:bg-white focus:ring-4 focus:ring-blue-500/15 focus:outline-none"
                            >
                            @error('quantity')
                                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                    @else
                        <div>
                            <label for="weight_grams" class="block text-sm font-semibold text-slate-700">Berat Kaleng Aktual (gram)</label>
                            <input
                                id="weight_grams"
                                type="number"
                                name="weight_grams"
                                min="1"
                                step="1"
                                required
                                value="{{ old('weight_grams', $submission->weight_grams) }}"
                                class="mt-1.5 block w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 py-2.5 text-sm transition focus:border-blue-600 focus:bg-white focus:ring-4 focus:ring-blue-500/15 focus:outline-none"
                            >
                            @error('weight_grams')
                                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                    @endif

                    <div>
                        <label for="notes" class="block text-sm font-semibold text-slate-700">Catatan Verifikasi (Opsional)</label>
                        <textarea id="notes" name="notes" rows="3"
                                  class="mt-1.5 block w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 py-2.5 text-sm transition focus:border-blue-600 focus:bg-white focus:ring-4 focus:ring-blue-500/15 focus:outline-none"
                                  placeholder="Catatan hasil pengecekan fisik limbah">{{ old('notes', $submission->notes) }}</textarea>
                        @error('notes')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="rounded-2xl border border-blue-200 bg-gradient-to-r from-blue-50 to-sky-50 px-4 py-3 text-sm text-blue-950">
                        Estimasi Poin Otomatis:
                        <strong id="estimated-points-preview" class="text-blue-700">
                            {{ $estimatedPoints !== null ? $estimatedPoints . ' poin' : 'Pilih Grade terlebih dahulu' }}
                        </strong>
                    </div>

                    <div class="flex flex-wrap items-center gap-3 pt-1">
                        <button type="submit" class="rounded-xl border border-blue-200 bg-blue-50 px-4 py-2.5 text-sm font-semibold text-blue-800 transition hover:bg-blue-100 cursor-pointer">
                            Simpan Grade &amp; Data Aktual
                        </button>
                    </div>
                </form>

                <div class="mt-6 flex flex-wrap items-center gap-3 border-t border-slate-100 pt-5">
                    <form id="approve-form" method="POST" action="{{ route('admin.submissions.approve', $submission) }}">
                        @csrf
                        <input type="hidden" name="grade" id="approve-grade" value="{{ old('grade', $submission->grade) }}">
                        @if ($submission->waste_type === \App\Models\WasteSubmission::TYPE_BOTOL)
                            <input type="hidden" name="quantity" id="approve-quantity" value="{{ old('quantity', $submission->quantity) }}">
                        @else
                            <input type="hidden" name="weight_grams" id="approve-weight-grams" value="{{ old('weight_grams', $submission->weight_grams) }}">
                        @endif
                        <input type="hidden" name="notes" id="approve-notes" value="{{ old('notes', $submission->notes) }}">

                        <button type="submit" class="rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 px-5 py-2.5 text-sm font-bold text-white shadow-sm transition hover:from-blue-700 hover:to-indigo-700 cursor-pointer">
                            Approve &amp; Tambahkan Poin
                        </button>
                    </form>

                    <form id="reject-form" method="POST" action="{{ route('admin.submissions.reject', $submission) }}">
                        @csrf
                        <input type="hidden" name="notes" id="reject-notes" value="{{ old('notes', $submission->notes) }}">

                        <button type="submit" class="rounded-xl bg-rose-600 px-5 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-rose-700 cursor-pointer">
                            Tolak Setoran
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>
@endsection

@if ($submission->status === \App\Models\WasteSubmission::STATUS_PENDING)
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const multipliers = @json(\App\Services\PointCalculatorService::GRADE_MULTIPLIERS);
        const wasteType = @json($submission->waste_type);
        const botolBase = {{ \App\Services\PointCalculatorService::BOTOL_BASE_POINTS_PER_PCS }};
        const kalengUnit = {{ \App\Services\PointCalculatorService::KALENG_UNIT_GRAMS }};
        const kalengBase = {{ \App\Services\PointCalculatorService::KALENG_BASE_POINTS_PER_500G }};

        const gradeSelect = document.getElementById('grade');
        const quantityInput = document.getElementById('quantity');
        const weightInput = document.getElementById('weight_grams');
        const notesInput = document.getElementById('notes');
        const previewEl = document.getElementById('estimated-points-preview');

        const approveGrade = document.getElementById('approve-grade');
        const approveQty = document.getElementById('approve-quantity');
        const approveWeight = document.getElementById('approve-weight-grams');
        const approveNotes = document.getElementById('approve-notes');
        const rejectNotes = document.getElementById('reject-notes');

        function syncAndPreview() {
            const grade = gradeSelect.value;
            approveGrade.value = grade;
            approveNotes.value = notesInput.value;
            rejectNotes.value = notesInput.value;

            if (quantityInput && approveQty) {
                approveQty.value = quantityInput.value;
            }
            if (weightInput && approveWeight) {
                approveWeight.value = weightInput.value;
            }

            if (!grade || !multipliers[grade]) {
                previewEl.textContent = 'Pilih Grade terlebih dahulu';
                return;
            }

            const multiplier = multipliers[grade];
            let points = 0;
            if (wasteType === 'botol' && quantityInput) {
                const qty = Math.max(0, parseInt(quantityInput.value || '0', 10));
                points = Math.round(qty * botolBase * multiplier);
            } else if (wasteType === 'kaleng' && weightInput) {
                const grams = Math.max(0, parseInt(weightInput.value || '0', 10));
                const units = Math.floor(grams / kalengUnit);
                points = Math.round(units * kalengBase * multiplier);
            }

            previewEl.textContent = points + ' poin';
        }

        gradeSelect.addEventListener('change', syncAndPreview);
        if (quantityInput) quantityInput.addEventListener('input', syncAndPreview);
        if (weightInput) weightInput.addEventListener('input', syncAndPreview);
        notesInput.addEventListener('input', syncAndPreview);
        syncAndPreview();
    });
</script>
@endpush
@endif
