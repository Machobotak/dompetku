<x-app-layout>
    <div x-data="dompetDashboard" class="min-h-screen bg-slate-50">
        <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">

            <div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                <div>
                    <p class="text-sm font-medium text-indigo-600">RINGKASAN KEUANGAN</p>
                    <h1 class="mt-1 text-3xl font-bold tracking-tight text-slate-900">
                        Dashboard
                    </h1>
                    <p class="mt-2 text-sm text-slate-500">
                        Selamat datang kembali, {{ Auth::user()->name }}!
                    </p>
                </div>

                <div class="rounded-xl border border-slate-200 bg-white px-4 py-3 shadow-sm">
                    <p class="text-xs text-slate-500">Tanggal hari ini</p>
                    <p class="font-semibold text-slate-800">
                        {{ now()->translatedFormat('l, d F Y') }}
                    </p>
                </div>
            </div>

            <div class="mb-6 grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3">

                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-medium text-slate-500">Total Pemasukan</span>
                        <span class="rounded-xl bg-emerald-100 p-3 text-emerald-700"><x-icon name="trending-up" class="h-6 w-6" /></span>
                    </div>
                    <p class="mt-5 text-2xl font-bold text-slate-900"
                       x-text="formatRupiah(summary.income)">Rp0</p>
                    <p class="mt-2 text-xs text-slate-500">Akumulasi seluruh pemasukan</p>
                </div>

                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-medium text-slate-500">Total Pengeluaran</span>
                        <span class="rounded-xl bg-rose-100 p-3 text-rose-700"><x-icon name="trending-down" class="h-6 w-6" /></span>
                    </div>
                    <p class="mt-5 text-2xl font-bold text-slate-900"
                       x-text="formatRupiah(summary.expense)">Rp0</p>
                    <p class="mt-2 text-xs text-slate-500">Akumulasi seluruh pengeluaran</p>
                </div>

                <div class="rounded-2xl bg-indigo-600 p-6 shadow-sm sm:col-span-2 xl:col-span-1">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-medium text-indigo-100">Saldo Saat Ini</span>
                        <span class="rounded-xl bg-white/15 p-3 text-white"><x-icon name="wallet" class="h-6 w-6" /></span>
                    </div>
                    <p class="mt-5 text-2xl font-bold text-white"
                       x-text="formatRupiah(summary.balance)">Rp0</p>
                    <p class="mt-2 text-xs text-indigo-100">Pemasukan dikurangi pengeluaran</p>
                </div>

            </div>

            <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                    <div>
                        <p class="text-sm font-medium text-slate-500">Estimasi Saldo dalam USD</p>
                        <p class="mt-2 text-3xl font-bold text-slate-900"
                           x-text="formatUsd(summary.balance)">Memuat...</p>
                        <p class="mt-2 text-xs text-slate-500" x-text="usdStatus"></p>
                    </div>
                    <div class="inline-flex items-center gap-2 self-start rounded-xl bg-blue-50 px-4 py-3 text-sm font-medium text-blue-700">
                        IDR <x-icon name="arrow-right" class="h-4 w-4" /> USD
                    </div>
                </div>
            </div>

            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="flex flex-col justify-between gap-3 border-b border-slate-100 px-6 py-5 sm:flex-row sm:items-center">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">Transaksi Terakhir</h2>
                        <p class="mt-1 text-sm text-slate-500">5 aktivitas keuangan terbaru</p>
                    </div>
                    <span class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700">
                        Aktivitas terbaru
                    </span>
                </div>

                <div x-show="loading" class="flex items-center justify-center gap-3 p-12 text-slate-500">
                    <span class="h-5 w-5 animate-spin rounded-full border-2 border-indigo-600 border-t-transparent"></span>
                    Memuat data...
                </div>

                <div x-show="!loading && transactions.length === 0"
                     x-cloak class="p-12 text-center">
                    <div class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-full bg-slate-100 text-slate-500">
                        <x-icon name="clock" class="h-7 w-7" />
                    </div>
                    <h3 class="font-semibold text-slate-800">Belum ada transaksi</h3>
                    <p class="mt-1 text-sm text-slate-500">
                        Transaksi terbaru akan ditampilkan di sini.
                    </p>
                </div>

                <div x-show="!loading && transactions.length > 0" class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                            <tr>
                                <th class="px-6 py-4">Catatan</th>
                                <th class="px-6 py-4">Kategori</th>
                                <th class="px-6 py-4">Tanggal</th>
                                <th class="px-6 py-4 text-right">Nominal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <template x-for="transaction in transactions" :key="transaction.id">
                                <tr class="hover:bg-slate-50">
                                    <td class="px-6 py-4 font-medium text-slate-800"
                                        x-text="transaction.note || 'Tanpa catatan'"></td>
                                    <td class="px-6 py-4">
                                        <x-category-badge name="transaction.category?.name" color="transaction.category?.color" />
                                    </td>
                                    <td class="px-6 py-4 text-slate-500"
                                        x-text="transaction.date"></td>
                                    <td class="px-6 py-4 text-right font-semibold"
                                        :class="transaction.category?.type === 'income' ? 'text-emerald-600' : 'text-rose-600'"
                                        x-text="(transaction.category?.type === 'income' ? '+' : '-') + formatRupiah(transaction.amount)">
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

        <div x-show="toast" x-cloak
             class="fixed bottom-5 right-5 z-50 max-w-sm rounded-xl px-5 py-4 text-sm font-medium text-white shadow-lg"
             :class="toastType === 'error' ? 'bg-rose-600' : 'bg-emerald-600'"
             x-text="toast">
        </div>
    </div>
</x-app-layout>
