@extends('layouts.peserta')

@section('title', 'Input Setoran Limbah - Sistem Limbah Organik')

@section('content')
    <div class="mx-auto max-w-xl overflow-hidden rounded-3xl border border-blue-100 bg-white shadow-lg">
        <div class="flex flex-wrap items-center justify-between gap-3 bg-gradient-to-r from-blue-700 via-blue-600 to-sky-500 px-6 py-5 text-white sm:px-8">
            <div>
                <h1 class="text-2xl font-bold">Input Setoran Limbah</h1>
                <p class="mt-0.5 text-sm text-blue-100">
                    Pilih jenis limbah untuk mengisi sendiri total <strong>Botol (pcs)</strong> atau <strong>Kaleng (gram)</strong>.
                </p>
            </div>
            <a href="{{ route('peserta.submissions.index') }}" class="rounded-xl border border-white/30 bg-white/15 px-3.5 py-2 text-xs font-semibold text-white backdrop-blur-xs transition hover:bg-white/25">
                Riwayat Setoran
            </a>
        </div>

        <form method="POST" action="{{ route('peserta.submissions.store') }}" id="waste-submission-form" class="space-y-4 p-6 sm:p-8">
            @csrf

            <div>
                <label for="waste_type" class="block text-sm font-semibold text-slate-700">Jenis Limbah</label>
                <select id="waste_type" name="waste_type" required
                        class="mt-1.5 block w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 py-2.5 text-sm transition focus:border-blue-600 focus:bg-white focus:ring-4 focus:ring-blue-500/15 focus:outline-none">
                    <option value="">-- Pilih Jenis Limbah --</option>
                    <option value="botol" {{ old('waste_type') === 'botol' ? 'selected' : '' }}>Botol (satuan pcs)</option>
                    <option value="kaleng" {{ old('waste_type') === 'kaleng' ? 'selected' : '' }}>Kaleng (satuan gram)</option>
                </select>
                @error('waste_type')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div id="botol-field-group" class="rounded-2xl border border-blue-100 bg-blue-50/50 p-4 {{ old('waste_type') === 'botol' ? '' : 'hidden' }}">
                <label for="quantity" class="block text-sm font-semibold text-blue-900">Jumlah (pcs)</label>
                <p class="mt-0.5 text-xs text-blue-700">Isi sendiri total jumlah botol dalam satuan <strong>pcs</strong>.</p>
                <div class="relative mt-2">
                    <input
                        id="quantity"
                        type="number"
                        name="quantity"
                        min="1"
                        step="1"
                        value="{{ old('quantity') }}"
                        placeholder="Contoh: 15"
                        class="block w-full rounded-xl border border-blue-200 bg-white py-2.5 pr-16 pl-3.5 text-sm transition focus:border-blue-600 focus:ring-4 focus:ring-blue-500/15 focus:outline-none"
                        {{ old('waste_type') === 'botol' ? '' : 'disabled' }}
                    >
                    <span class="pointer-events-none absolute inset-y-0 right-3.5 flex items-center text-xs font-bold uppercase tracking-wide text-blue-600">
                        pcs
                    </span>
                </div>
                @error('quantity')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div id="kaleng-field-group" class="rounded-2xl border border-sky-100 bg-sky-50/60 p-4 {{ old('waste_type') === 'kaleng' ? '' : 'hidden' }}">
                <label for="weight_grams" class="block text-sm font-semibold text-sky-900">Total Berat Kaleng / Estimasi Berat (gram)</label>
                <p class="mt-0.5 text-xs text-sky-700">Isi sendiri total berat kaleng Anda dalam satuan <strong>gram</strong>.</p>
                <div class="relative mt-2">
                    <input
                        id="weight_grams"
                        type="number"
                        name="weight_grams"
                        min="1"
                        step="1"
                        value="{{ old('weight_grams') }}"
                        placeholder="Contoh: 500"
                        class="block w-full rounded-xl border border-sky-200 bg-white py-2.5 pr-20 pl-3.5 text-sm transition focus:border-blue-600 focus:ring-4 focus:ring-blue-500/15 focus:outline-none"
                        {{ old('waste_type') === 'kaleng' ? '' : 'disabled' }}
                    >
                    <span class="pointer-events-none absolute inset-y-0 right-3.5 flex items-center text-xs font-bold uppercase tracking-wide text-sky-700">
                        gram
                    </span>
                </div>
                @error('weight_grams')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div id="submission-total-preview" class="hidden rounded-2xl border border-blue-200 bg-gradient-to-r from-blue-50 to-sky-50 px-4 py-3 text-sm text-blue-950">
                Total Setoran Diisi: <strong id="submission-total-text" class="text-blue-700">-</strong>
            </div>

            <div>
                <label for="notes" class="block text-sm font-semibold text-slate-700">Catatan (Opsional)</label>
                <textarea id="notes" name="notes" rows="3" placeholder="Tambahkan keterangan kondisi botol/kaleng jika perlu"
                          class="mt-1.5 block w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 py-2.5 text-sm transition focus:border-blue-600 focus:bg-white focus:ring-4 focus:ring-blue-500/15 focus:outline-none">{{ old('notes') }}</textarea>
                @error('notes')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="w-full rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 px-4 py-3 text-sm font-bold text-white shadow-sm transition hover:from-blue-700 hover:to-indigo-700 cursor-pointer">
                Kirim Setoran Limbah
            </button>
        </form>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const wasteTypeSelect = document.getElementById('waste_type');
        const botolGroup = document.getElementById('botol-field-group');
        const kalengGroup = document.getElementById('kaleng-field-group');
        const quantityInput = document.getElementById('quantity');
        const weightGramsInput = document.getElementById('weight_grams');
        const totalPreview = document.getElementById('submission-total-preview');
        const totalText = document.getElementById('submission-total-text');

        function updateTotalPreview() {
            const selected = wasteTypeSelect.value;
            if (selected === 'botol') {
                const qty = parseInt(quantityInput.value || '0', 10);
                totalPreview.classList.remove('hidden');
                totalText.textContent = qty > 0 ? qty.toLocaleString('id-ID') + ' pcs Botol' : '0 pcs Botol';
            } else if (selected === 'kaleng') {
                const grams = parseInt(weightGramsInput.value || '0', 10);
                totalPreview.classList.remove('hidden');
                totalText.textContent = grams > 0 ? grams.toLocaleString('id-ID') + ' gram Kaleng' : '0 gram Kaleng';
            } else {
                totalPreview.classList.add('hidden');
            }
        }

        function toggleDynamicFields() {
            const selected = wasteTypeSelect.value;

            const isBotol = selected === 'botol';
            const isKaleng = selected === 'kaleng';

            botolGroup.classList.toggle('hidden', !isBotol);
            quantityInput.disabled = !isBotol;
            quantityInput.required = isBotol;
            if (!isBotol) {
                quantityInput.value = '';
            }

            kalengGroup.classList.toggle('hidden', !isKaleng);
            weightGramsInput.disabled = !isKaleng;
            weightGramsInput.required = isKaleng;
            if (!isKaleng) {
                weightGramsInput.value = '';
            }

            updateTotalPreview();
        }

        wasteTypeSelect.addEventListener('change', toggleDynamicFields);
        quantityInput.addEventListener('input', updateTotalPreview);
        weightGramsInput.addEventListener('input', updateTotalPreview);
        toggleDynamicFields();
    });
</script>
@endpush
