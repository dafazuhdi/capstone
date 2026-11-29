@if (session('success'))
    <div x-data="{ open: true }" x-show="open" class="mb-5 flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs text-emerald-800" role="status">
        <span class="font-semibold">Berhasil.</span>
        <span class="flex-1">{{ session('success') }}</span>
        <button type="button" @click="open = false" class="text-emerald-600 hover:text-emerald-900" aria-label="Tutup">&times;</button>
    </div>
@endif
@if (session('error'))
    <div x-data="{ open: true }" x-show="open" class="mb-5 flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-800" role="alert">
        <span class="font-semibold">Gagal.</span>
        <span class="flex-1">{{ session('error') }}</span>
        <button type="button" @click="open = false" class="text-red-600 hover:text-red-900" aria-label="Tutup">&times;</button>
    </div>
@endif
@if ($errors->any() && ! request()->routeIs('login'))
    <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-800" role="alert">
        <p class="font-semibold mb-1">Periksa kembali isian Anda:</p>
        <ul class="list-disc pl-5 space-y-0.5">
            @foreach ($errors->all() as $message)
                <li>{{ $message }}</li>
            @endforeach
        </ul>
    </div>
@endif
