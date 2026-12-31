@props([
    'title' => 'Belum ada data',
    'description' => 'Data yang tersedia akan ditampilkan di sini.',
    'icon' => 'clock'
])

<div {{ $attributes->merge(['class' => 'p-12 text-center']) }}>
    <div class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-full bg-slate-100 text-slate-500">
        <x-icon :name="$icon" class="h-7 w-7" />
    </div>
    <h3 class="font-semibold text-slate-800">{{ $title }}</h3>
    <p class="mt-1 text-sm text-slate-500">{{ $description }}</p>
    {{ $slot }}
</div>
