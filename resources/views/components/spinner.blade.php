<div {{ $attributes->merge(['class' => 'flex items-center justify-center gap-3 py-8 text-sm text-slate-500']) }}>
    <span class="h-5 w-5 animate-spin rounded-full border-2 border-indigo-600 border-t-transparent"></span>
    <span>{{ $slot->isEmpty() ? 'Memuat data...' : $slot }}</span>
</div>
