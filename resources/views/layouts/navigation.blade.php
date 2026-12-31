
<nav x-data="{ open: false }" class="sticky top-0 z-40 border-b border-slate-200 bg-white shadow-sm">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between">

            <!-- Logo -->
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-600 text-xl font-bold text-white">
                    D
                </div>
                <div>
                    <span class="text-xl font-extrabold tracking-tight text-slate-900">DompetKu</span>
                    <p class="-mt-1 text-xs text-slate-500">Personal Finance Tracker</p>
                </div>
            </a>

            <!-- Desktop Navigation -->
            <div class="hidden items-center gap-2 sm:flex">

                <a href="{{ route('dashboard') }}"
                   class="rounded-lg px-4 py-2 text-sm font-semibold transition
                   {{ request()->routeIs('dashboard') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-100' }}">
                    Dashboard
                </a>

                <a href="{{ route('transactions.index') }}"
                   class="rounded-lg px-4 py-2 text-sm font-semibold transition
                   {{ request()->routeIs('transactions.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-100' }}">
                    Transaksi
                </a>

                <a href="{{ route('categories.index') }}"
                   class="rounded-lg px-4 py-2 text-sm font-semibold transition
                   {{ request()->routeIs('categories.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-100' }}">
                    Kategori
                </a>

                <!-- User Menu -->
                <div class="ml-4 flex items-center gap-3 border-l border-slate-200 pl-5">
                    <div class="text-right">
                        <p class="text-sm font-semibold text-slate-800">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-slate-500">Pengguna DompetKu</p>
                    </div>

                    <a href="{{ route('profile.edit') }}"
                       class="rounded-lg border border-slate-200 px-3 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50">
                        Profil
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="rounded-lg bg-rose-50 px-3 py-2 text-sm font-semibold text-rose-600 hover:bg-rose-100">
                            Keluar
                        </button>
                    </form>
                </div>
            </div>

            <!-- Mobile Menu Button -->
            <button @click="open = !open"
                    class="rounded-lg p-2 text-slate-600 hover:bg-slate-100 sm:hidden"
                    aria-label="Buka menu">
                <svg x-show="!open" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>

                <svg x-show="open" x-cloak xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>

    <!-- Mobile Navigation -->
    <div x-show="open" x-cloak x-transition
         class="border-t border-slate-200 bg-white px-4 py-4 sm:hidden">

        <div class="mb-3 border-b border-slate-100 pb-3">
            <p class="font-semibold text-slate-800">{{ Auth::user()->name }}</p>
            <p class="text-xs text-slate-500">{{ Auth::user()->email }}</p>
        </div>

        <a href="{{ route('dashboard') }}"
           class="mb-1 block rounded-lg px-3 py-3 text-sm font-semibold transition
           {{ request()->routeIs('dashboard') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-100' }}">
            Dashboard
        </a>

        <a href="{{ route('transactions.index') }}"
           class="mb-1 block rounded-lg px-3 py-3 text-sm font-semibold transition
           {{ request()->routeIs('transactions.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-100' }}">
            Transaksi
        </a>

        <a href="{{ route('categories.index') }}"
           class="mb-1 block rounded-lg px-3 py-3 text-sm font-semibold transition
           {{ request()->routeIs('categories.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-100' }}">
            Kategori
        </a>

        <a href="{{ route('profile.edit') }}"
           class="mt-2 block rounded-lg px-3 py-3 text-sm font-medium text-slate-600 hover:bg-slate-100">
            Profil
        </a>

        <form method="POST" action="{{ route('logout') }}" class="mt-2">
            @csrf
            <button type="submit"
                    class="w-full rounded-lg bg-rose-50 px-3 py-3 text-left text-sm font-semibold text-rose-600 hover:bg-rose-100">
                Keluar
            </button>
        </form>
    </div>
</nav>
