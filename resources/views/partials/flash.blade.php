@if (session('success') || session('status'))
    <div role="alert" class="mb-6 flex items-start gap-3.5 rounded-2xl border border-emerald-200/80 bg-white px-4 py-3.5 text-sm text-emerald-950 shadow-sm ring-1 ring-emerald-500/10">
        <span class="mt-0.5 inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-emerald-500 text-xs font-bold text-white shadow-xs">&#10003;</span>
        <div>
            <p class="font-semibold text-emerald-800">Berhasil</p>
            <p class="text-slate-700">{{ session('success') ?? session('status') }}</p>
        </div>
    </div>
@endif

@if (session('error'))
    <div role="alert" class="mb-6 flex items-start gap-3.5 rounded-2xl border border-rose-200/80 bg-white px-4 py-3.5 text-sm text-rose-950 shadow-sm ring-1 ring-rose-500/10">
        <span class="mt-0.5 inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-rose-500 text-xs font-bold text-white shadow-xs">!</span>
        <div>
            <p class="font-semibold text-rose-800">Terjadi Kesalahan</p>
            <p class="text-slate-700">{{ session('error') }}</p>
        </div>
    </div>
@endif

@if ($errors->any())
    <div role="alert" class="mb-6 flex items-start gap-3.5 rounded-2xl border border-rose-200/80 bg-white px-4 py-3.5 text-sm text-rose-950 shadow-sm ring-1 ring-rose-500/10">
        <span class="mt-0.5 inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-rose-500 text-xs font-bold text-white shadow-xs">!</span>
        <div>
            <p class="font-semibold text-rose-800">Periksa kembali input Anda:</p>
            <ul class="mt-1 list-disc space-y-0.5 pl-4 text-slate-700">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif
