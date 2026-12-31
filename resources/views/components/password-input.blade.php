<div x-data="{ isPasswordVisible: false }" class="relative mt-1">
    <x-text-input {{ $attributes->merge(['type' => 'password', 'class' => 'block w-full rounded-lg py-2.5 pr-12']) }} x-bind:type="isPasswordVisible ? 'text' : 'password'" />

    <button
        type="button"
        @click="isPasswordVisible = !isPasswordVisible"
        class="absolute inset-y-0 right-0 flex w-12 items-center justify-center rounded-lg text-slate-400 hover:text-slate-600 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-indigo-500"
        aria-label="Tampilkan password"
        x-bind:aria-label="isPasswordVisible ? 'Sembunyikan password' : 'Tampilkan password'"
    >
        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M2.5 12S6 5.5 12 5.5 21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12Z"/>
            <circle cx="12" cy="12" r="3"/>
            <path x-show="isPasswordVisible" x-cloak d="M4 4l16 16"/>
        </svg>
    </button>
</div>
