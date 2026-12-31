
<x-app-layout>
    <div x-data="dompetTransactions" class="min-h-screen bg-slate-50 py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <!-- Header -->
            <div class="mb-8 flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <div class="mb-2 flex items-center gap-2 text-sm text-slate-400">
                        <span>DompetKu</span>
                        <span>/</span>
                        <span class="font-medium text-blue-600">Transaksi</span>
                    </div>

                    <h1 class="text-3xl font-bold tracking-tight text-blue-950">Transaksi</h1>
                    <p class="mt-2 text-sm text-slate-500">
                        Catat dan pantau setiap pemasukan serta pengeluaranmu.
                    </p>
                </div>

                <button
                    type="button"
                    @click="openCreateModal()"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-600/20 transition hover:-translate-y-0.5 hover:bg-blue-700">
                    <x-icon name="plus" class="h-4 w-4" />
                    Tambah Transaksi
                </button>
            </div>

            <!-- Ringkasan Keuangan -->
            <div class="mb-8 grid grid-cols-1 gap-5 md:grid-cols-3">

                <div class="group relative overflow-hidden rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                    <div class="absolute -right-7 -top-7 h-28 w-28 rounded-full bg-emerald-50"></div>
                    <div class="relative flex items-start justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-500">Total Pemasukan</p>
                            <p class="mt-3 text-2xl font-bold tracking-tight text-slate-800"
                               x-text="formatCurrency(totalIncome)"></p>
                            <p class="mt-2 text-xs font-medium text-emerald-600">Uang masuk</p>
                        </div>
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600"><x-icon name="trending-up" class="h-6 w-6" /></div>
                    </div>
                </div>

                <div class="group relative overflow-hidden rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                    <div class="absolute -right-7 -top-7 h-28 w-28 rounded-full bg-rose-50"></div>
                    <div class="relative flex items-start justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-500">Total Pengeluaran</p>
                            <p class="mt-3 text-2xl font-bold tracking-tight text-slate-800"
                               x-text="formatCurrency(totalExpense)"></p>
                            <p class="mt-2 text-xs font-medium text-rose-600">Uang keluar</p>
                        </div>
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-rose-50 text-rose-600"><x-icon name="trending-down" class="h-6 w-6" /></div>
                    </div>
                </div>

                <div class="relative overflow-hidden rounded-2xl bg-blue-950 p-6 shadow-lg shadow-blue-950/10 transition hover:-translate-y-1">
                    <div class="absolute -right-8 -top-10 h-36 w-36 rounded-full bg-blue-900/70"></div>
                    <div class="absolute -bottom-12 right-20 h-28 w-28 rounded-full bg-indigo-500/20"></div>
                    <div class="relative flex items-start justify-between">
                        <div>
                            <p class="text-sm font-medium text-blue-200">Saldo Keseluruhan</p>
                            <p class="mt-3 text-2xl font-bold tracking-tight text-white"
                               x-text="formatCurrency(balance)"></p>
                            <p class="mt-2 text-xs font-medium text-blue-200">
                                Pemasukan dikurangi pengeluaran
                            </p>
                        </div>
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-white/10 text-white"><x-icon name="wallet" class="h-6 w-6" /></div>
                    </div>
                </div>
            </div>

            <!-- Filter Transaksi -->
            <div class="mb-6 rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm sm:p-6">
                <div class="mb-5">
                    <h2 class="font-bold text-blue-950">Filter Transaksi</h2>
                    <p class="text-xs text-slate-400">
                        Temukan transaksi berdasarkan kata kunci, jenis, atau tanggal.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <div>
                        <label class="mb-2 block text-xs font-semibold text-slate-600">Cari transaksi</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"><x-icon name="search" class="h-4 w-4" /></span>
                            <input
                                type="text"
                                x-model="search"
                                @input="currentPage = 1"
                                placeholder="Cari deskripsi atau kategori..."
                                class="w-full rounded-xl border-slate-200 bg-slate-50 py-2.5 pl-9 pr-3 text-sm text-slate-700 placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-2 focus:ring-blue-100">
                        </div>
                    </div>

                    <div>
                        <label class="mb-2 block text-xs font-semibold text-slate-600">Jenis transaksi</label>
                        <select
                            x-model="filterType"
                            @change="currentPage = 1"
                            class="w-full rounded-xl border-slate-200 bg-slate-50 py-2.5 text-sm text-slate-700 focus:border-blue-500 focus:bg-white focus:ring-2 focus:ring-blue-100">
                            <option value="all">Semua jenis</option>
                            <option value="income">Pemasukan</option>
                            <option value="expense">Pengeluaran</option>
                        </select>
                    </div>

                    <div>
                        <label class="mb-2 block text-xs font-semibold text-slate-600">Dari tanggal</label>
                        <input
                            type="date"
                            x-model="startDate"
                            @change="currentPage = 1"
                            class="w-full rounded-xl border-slate-200 bg-slate-50 py-2.5 text-sm text-slate-700 focus:border-blue-500 focus:bg-white focus:ring-2 focus:ring-blue-100">
                    </div>

                    <div>
                        <label class="mb-2 block text-xs font-semibold text-slate-600">Sampai tanggal</label>
                        <input
                            type="date"
                            x-model="endDate"
                            @change="currentPage = 1"
                            class="w-full rounded-xl border-slate-200 bg-slate-50 py-2.5 text-sm text-slate-700 focus:border-blue-500 focus:bg-white focus:ring-2 focus:ring-blue-100">
                    </div>
                </div>

                <div class="mt-5 flex justify-end border-t border-slate-100 pt-4">
                    <button
                        type="button"
                        @click="resetFilters()"
                        class="text-xs font-semibold text-blue-600 transition hover:text-blue-800">
                        Reset semua filter
                    </button>
                </div>
            </div>

            <!-- Daftar Transaksi -->
            <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
                <div class="flex flex-col gap-2 border-b border-slate-100 px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                    <div>
                        <h2 class="text-lg font-bold text-blue-950">Daftar Transaksi</h2>
                        <p class="mt-1 text-xs text-slate-400">
                            Riwayat pemasukan dan pengeluaranmu.
                        </p>
                    </div>
                    <span class="inline-flex w-fit items-center rounded-full bg-blue-50 px-3 py-1.5 text-xs font-semibold text-blue-700">
                        Riwayat Keuangan
                    </span>
                </div>

                <!-- Loading -->
                <div x-show="loading" class="p-12 text-center text-sm text-slate-500">
                    <div class="mx-auto mb-3 h-8 w-8 animate-spin rounded-full border-4 border-blue-100 border-t-blue-600"></div>
                    Memuat data transaksi...
                </div>

                <!-- Empty State -->
                <div
                    x-show="!loading && filteredTransactions.length === 0"
                    x-cloak
                    class="px-6 py-16 text-center">
                    <div class="mx-auto mb-5 flex h-20 w-20 items-center justify-center rounded-2xl bg-blue-50 text-blue-500"><x-icon name="receipt" class="h-10 w-10" /></div>
                    <h3 class="text-base font-bold text-blue-950">Belum ada transaksi</h3>
                    <p class="mx-auto mt-2 max-w-sm text-sm leading-relaxed text-slate-400">
                        Transaksi yang kamu tambahkan akan muncul di sini.
                        Mulai catat keuanganmu agar lebih mudah dipantau.
                    </p>
                    <button
                        type="button"
                        @click="openCreateModal()"
                        class="mt-5 inline-flex items-center gap-2 rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-md shadow-blue-600/20 transition hover:bg-blue-700">
                        <x-icon name="plus" class="h-4 w-4" />
                        Tambah Transaksi
                    </button>
                </div>

                <!-- Tabel -->
                <div
                    x-show="!loading && filteredTransactions.length > 0"
                    class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100">
                        <thead class="bg-slate-50/80">
                            <tr>
                                <th class="whitespace-nowrap px-6 py-4 text-left text-[11px] font-bold uppercase tracking-wider text-slate-400">Tanggal</th>
                                <th class="whitespace-nowrap px-6 py-4 text-left text-[11px] font-bold uppercase tracking-wider text-slate-400">Deskripsi</th>
                                <th class="whitespace-nowrap px-6 py-4 text-left text-[11px] font-bold uppercase tracking-wider text-slate-400">Kategori</th>
                                <th class="whitespace-nowrap px-6 py-4 text-left text-[11px] font-bold uppercase tracking-wider text-slate-400">Jenis</th>
                                <th class="whitespace-nowrap px-6 py-4 text-right text-[11px] font-bold uppercase tracking-wider text-slate-400">Nominal</th>
                                <th class="whitespace-nowrap px-6 py-4 text-center text-[11px] font-bold uppercase tracking-wider text-slate-400">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">
                            <template x-for="transaction in paginatedTransactions" :key="transaction.id">
                                <tr class="transition hover:bg-blue-50/40">
                                    <td class="whitespace-nowrap px-6 py-5 text-sm text-slate-500" x-text="transaction.date"></td>

                                    <td class="px-6 py-5">
                                        <p class="text-sm font-semibold text-slate-800"
                                           x-text="transaction.description || '-'"></p>
                                    </td>

                                    <td class="px-6 py-5">
                                        <span class="inline-flex rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-medium text-slate-600"
                                              x-text="transaction.category || '-'"></span>
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-5">
                                        <span
                                            class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-semibold"
                                            :class="transaction.type === 'income' ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700'"
                                            x-text="formatType(transaction.type)"></span>
                                    </td>

                                    <td
                                        class="whitespace-nowrap px-6 py-5 text-right text-sm font-bold"
                                        :class="transaction.type === 'income' ? 'text-emerald-600' : 'text-slate-800'"
                                        x-text="(transaction.type === 'income' ? '+ ' : '- ') + formatCurrency(transaction.amount)">
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-5 text-center">
                                        <div class="flex items-center justify-center gap-1">
                                            <button
                                                type="button"
                                                @click="openDetailModal(transaction)"
                                                class="rounded-lg px-3 py-1.5 text-xs font-semibold text-slate-600 transition hover:bg-slate-100">
                                                Detail
                                            </button>

                                            <button
                                                type="button"
                                                @click="openEditModal(transaction)"
                                                class="rounded-lg px-3 py-1.5 text-xs font-semibold text-blue-600 transition hover:bg-blue-50">
                                                Edit
                                            </button>

                                            <button
                                                type="button"
                                                @click="confirmDelete(transaction)"
                                                class="rounded-lg px-3 py-1.5 text-xs font-semibold text-rose-600 transition hover:bg-rose-50">
                                                Hapus
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div
                    x-show="!loading && filteredTransactions.length > 0"
                    class="flex flex-col items-center justify-between gap-4 border-t border-slate-100 px-5 py-4 sm:flex-row sm:px-6">
                    <p class="text-xs text-slate-500">
                        Halaman
                        <span class="font-bold text-blue-950" x-text="currentPage"></span>
                        dari
                        <span class="font-bold text-blue-950" x-text="totalPages"></span>
                    </p>

                    <div class="flex items-center gap-2">
                        <button
                            type="button"
                            @click="changePage(currentPage - 1)"
                            :disabled="currentPage === 1"
                            class="rounded-xl border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-600 transition hover:border-blue-200 hover:bg-blue-50 disabled:cursor-not-allowed disabled:opacity-40">
                            Sebelumnya
                        </button>

                        <button
                            type="button"
                            @click="changePage(currentPage + 1)"
                            :disabled="currentPage === totalPages"
                            class="rounded-xl border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-600 transition hover:border-blue-200 hover:bg-blue-50 disabled:cursor-not-allowed disabled:opacity-40">
                            Selanjutnya
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Detail Transaksi -->
        <div
            x-show="detailModalOpen"
            x-cloak
            x-transition.opacity
            @keydown.escape.window="closeDetailModal()"
            class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-blue-950/40 p-4 backdrop-blur-sm"
            @click.self="closeDetailModal()">

            <div
                x-show="detailModalOpen"
                x-transition
                class="my-auto w-full max-w-lg overflow-hidden rounded-2xl bg-white shadow-2xl"
                @click.stop>

                <div class="flex items-center justify-between border-b border-slate-100 px-6 py-5">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-blue-500">DompetKu</p>
                        <h2 class="mt-1 text-xl font-bold text-blue-950">Detail Transaksi</h2>
                    </div>

                    <button
                        type="button"
                        @click="closeDetailModal()"
                        class="flex h-9 w-9 items-center justify-center rounded-full bg-slate-100 text-slate-500 transition hover:bg-rose-50 hover:text-rose-600" aria-label="Tutup">
                        <x-icon name="close" class="h-5 w-5" />
                    </button>
                </div>

                <div x-show="detailTransaction" class="space-y-5 p-6">
                    <div class="rounded-2xl bg-blue-950 p-5 text-white">
                        <p class="text-sm text-blue-200">Nominal transaksi</p>
                        <p
                            class="mt-2 text-2xl font-bold"
                            x-text="(detailTransaction?.type === 'income' ? '+ ' : '- ') + formatCurrency(detailTransaction?.amount)">
                        </p>
                        <span
                            class="mt-3 inline-flex rounded-full bg-white/15 px-3 py-1 text-xs font-semibold"
                            x-text="formatType(detailTransaction?.type)">
                        </span>
                    </div>

                    <div class="space-y-4">
                        <div class="flex justify-between gap-4 border-b border-slate-100 pb-3">
                            <span class="text-sm text-slate-500">ID Transaksi</span>
                            <span class="text-sm font-semibold text-slate-800" x-text="detailTransaction?.id ?? '-'"></span>
                        </div>

                        <div class="flex justify-between gap-4 border-b border-slate-100 pb-3">
                            <span class="text-sm text-slate-500">Tanggal</span>
                            <span class="text-sm font-semibold text-slate-800" x-text="detailTransaction?.date || '-'"></span>
                        </div>

                        <div class="flex justify-between gap-4 border-b border-slate-100 pb-3">
                            <span class="text-sm text-slate-500">Kategori</span>
                            <span class="text-sm font-semibold text-slate-800" x-text="detailTransaction?.category || '-'"></span>
                        </div>

                        <div class="border-b border-slate-100 pb-3">
                            <p class="text-sm text-slate-500">Deskripsi</p>
                            <p class="mt-2 break-words text-sm font-semibold text-slate-800"
                               x-text="detailTransaction?.description || 'Tidak ada deskripsi'"></p>
                        </div>
                    </div>

                    <button
                        type="button"
                        @click="closeDetailModal()"
                        class="w-full rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-700">
                        Tutup
                    </button>
                </div>
            </div>
        </div>

        <!-- Modal Tambah/Edit -->
        <div
            x-show="modalOpen"
            x-cloak
            x-transition.opacity
            @keydown.escape.window="closeModal()"
            class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-blue-950/40 p-4 backdrop-blur-sm"
            @click.self="closeModal()">

            <div
                x-show="modalOpen"
                x-transition
                class="my-auto w-full max-w-lg overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-2xl"
                @click.stop>

                <div class="flex items-center justify-between border-b border-slate-100 px-6 py-5">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-blue-500">DompetKu</p>
                        <h2
                            class="mt-1 text-xl font-bold text-blue-950"
                            x-text="editingId ? 'Edit Transaksi' : 'Tambah Transaksi'"></h2>
                    </div>

                    <button
                        type="button"
                        @click="closeModal()"
                        class="flex h-9 w-9 items-center justify-center rounded-full bg-slate-100 text-slate-500 transition hover:bg-rose-50 hover:text-rose-600" aria-label="Tutup">
                        <x-icon name="close" class="h-5 w-5" />
                    </button>
                </div>

                <form @submit.prevent="saveTransaction()" class="space-y-5 p-6">

                    <!-- Jenis Transaksi -->
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">Jenis Transaksi</label>
                        <select
                            x-model="form.type"
                            @change="form.category_id = ''"
                            class="w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700 focus:border-blue-500 focus:bg-white focus:ring-2 focus:ring-blue-100">
                            <option value="income">Pemasukan</option>
                            <option value="expense">Pengeluaran</option>
                        </select>
                    </div>

                    <!-- Kategori -->
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">
                            Kategori
                        </label>

                        <select
                            x-model="form.category_id"
                            class="w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700 focus:border-blue-500 focus:bg-white focus:ring-2 focus:ring-blue-100">

                            <option value="">Pilih kategori</option>

                            <template x-for="category in availableCategories" :key="category.id">
                                <option :value="category.id" x-text="category.name"></option>
                            </template>
                        </select>

                        <p
                            x-show="errors.category_id"
                            x-text="errors.category_id"
                            class="mt-2 text-xs font-medium text-rose-600">
                        </p>
                    </div>

                    <!-- Nominal -->
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">Nominal</label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm font-semibold text-slate-400">Rp</span>
                            <input
                                type="number"
                                min="1"
                                x-model="form.amount"
                                placeholder="0"
                                class="w-full rounded-xl border-slate-200 bg-slate-50 py-3 pl-12 pr-4 text-sm text-slate-700 focus:border-blue-500 focus:bg-white focus:ring-2 focus:ring-blue-100">
                        </div>
                        <p x-show="errors.amount" x-text="errors.amount" class="mt-2 text-xs font-medium text-rose-600"></p>
                    </div>

                    <!-- Tanggal -->
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">Tanggal</label>
                        <input
                            type="date"
                            x-model="form.date"
                            class="w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700 focus:border-blue-500 focus:bg-white focus:ring-2 focus:ring-blue-100">
                        <p x-show="errors.date" x-text="errors.date" class="mt-2 text-xs font-medium text-rose-600"></p>
                    </div>

                    <!-- Deskripsi -->
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">Deskripsi</label>
                        <textarea
                            x-model="form.description"
                            rows="3"
                            placeholder="Contoh: Belanja kebutuhan bulanan"
                            class="w-full resize-none rounded-xl border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700 placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-2 focus:ring-blue-100"></textarea>
                    </div>

                    <div class="flex justify-end gap-3 border-t border-slate-100 pt-5">
                        <button
                            type="button"
                            @click="closeModal()"
                            class="rounded-xl border border-slate-200 px-5 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                            Batal
                        </button>

                        <button
                            type="submit"
                            :disabled="saving"
                            class="rounded-xl bg-blue-600 px-6 py-2.5 text-sm font-semibold text-white shadow-md shadow-blue-600/20 transition hover:bg-blue-700 disabled:opacity-50"
                            x-text="saving ? 'Menyimpan...' : 'Simpan'">
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Modal Hapus -->
        <div
            x-show="deleteModalOpen"
            x-cloak
            x-transition.opacity
            class="fixed inset-0 z-50 flex items-center justify-center bg-blue-950/40 p-4 backdrop-blur-sm"
            @click.self="deleteModalOpen = false">

            <div class="w-full max-w-sm rounded-2xl border border-slate-100 bg-white p-6 shadow-2xl">
                <div class="mb-5 flex h-12 w-12 items-center justify-center rounded-xl bg-rose-50 text-rose-600"><x-icon name="warning" class="h-6 w-6" /></div>
                <h2 class="text-lg font-bold text-blue-950">Hapus Transaksi?</h2>
                <p class="mt-2 text-sm leading-relaxed text-slate-500">
                    Apakah kamu yakin ingin menghapus transaksi ini?
                    Tindakan ini tidak dapat dibatalkan.
                </p>

                <div class="mt-7 flex justify-end gap-3">
                    <button
                        type="button"
                        @click="deleteModalOpen = false"
                        class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                        Batal
                    </button>

                    <button
                        type="button"
                        @click="deleteTransaction()"
                        :disabled="deleting"
                        class="rounded-xl bg-rose-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-rose-700 disabled:opacity-50">
                        <span x-text="deleting ? 'Menghapus...' : 'Ya, Hapus'"></span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Toast -->
        <div
            x-show="toast"
            x-transition
            x-cloak
            class="fixed bottom-5 right-5 z-[60] max-w-sm rounded-xl px-5 py-3.5 text-sm font-semibold text-white shadow-xl"
            :class="toastType === 'success'
                ? 'bg-emerald-600'
                : toastType === 'error'
                    ? 'bg-rose-600'
                    : 'bg-blue-600'"
            x-text="toast">
        </div>
    </div>
</x-app-layout>
