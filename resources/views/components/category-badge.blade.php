@props(['name', 'color'])

<span
    {{ $attributes->merge(['class' => 'inline-flex items-center gap-2 whitespace-nowrap rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-700 ring-1 ring-inset ring-slate-900/5']) }}
    x-bind:style="{{ $color }} ? { backgroundColor: {{ $color }} + '26' } : {}"
>
    <span
        x-show="{{ $color }}"
        class="h-2.5 w-2.5 shrink-0 rounded-full ring-1 ring-slate-900/10"
        x-bind:style="{ backgroundColor: {{ $color }} }"
    ></span>
    <span class="max-w-[12rem] truncate" x-bind:title="{{ $name }}" x-text="{{ $name }} || '-'"></span>
</span>
