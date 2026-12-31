
<x-app-layout>
    <div
        x-data="dompetCategories"
        class="min-h-screen bg-slate-50 px-4 py-8 sm:px-6 lg:px-8"
    >
        <div class="mx-auto max-w-7xl">

            <!-- Header -->
            <div class="mb-8">
                <div class="mb-2 flex items-center gap-2 text-sm text-slate-400">
                    <span>DompetKu</span>
                    <span>/</span>
                    <span class="font-medium text-blue-600">Kategori</span>
                </div>

                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h1 class="text-3xl font-bold tracking-tight text-blue-950">
                            Kategori
                        </h1>
                        <p class="mt-2 text-sm text-slate-500">
                            Atur kategori pemasukan dan pengeluaran agar keuanganmu lebih terorganisir.
                        </p>
                    </div>

                    <div class="flex items-center gap-2 rounded-xl border border-blue-100 bg-white px-4 py-3 shadow-sm">
                        <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                            <x-icon name="tag" class="h-5 w-5" />
                        </span>
                        <div>
                            <p class="text-xs font-semibold text-blue-950">
                                Kelola Kategori
                            </p>
                            <p class="text-[11px] text-slate-400">
                                Atur keuanganmu
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Loading -->
            <div
                x-show="loading"
                class="rounded-2xl border border-slate-200 bg-white p-10 text-center shadow-sm"
            >
                <div class="mx-auto mb-3 h-8 w-8 animate-spin rounded-full border-4 border-blue-100 border-t-blue-600"></div>
                <p class="text-sm text-slate-500">
                    Memuat kategori...
                </p>
            </div>

            <!-- Error -->
            <div
                x-show="!loading && error"
                x-cloak
                class="mb-6 flex items-center gap-3 rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700"
            >
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-rose-100">
                    <x-icon name="warning" class="h-5 w-5" />
                </span>
                <p x-text="error"></p>
            </div>

            <!-- Category Content -->
            <div
                x-show="!loading"
                x-cloak
                class="grid gap-6 lg:grid-cols-2"
            >

                <!-- Pemasukan -->
                <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm transition hover:shadow-md">

                    <div class="border-b border-slate-100 bg-gradient-to-r from-emerald-50/80 to-white px-6 py-6">
                        <div class="flex items-center justify-between gap-3">
                            <div class="flex items-center gap-4">
                                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700">
                                    <x-icon name="trending-up" class="h-6 w-6" />
                                </div>

                                <div>
                                    <h2 class="text-lg font-bold text-blue-950">
                                        Pemasukan
                                    </h2>
                                    <p class="mt-1 text-xs text-slate-500">
                                        Kategori untuk uang masuk
                                    </p>
                                </div>
                            </div>

                            <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-bold text-emerald-700">
                                Income
                            </span>
                        </div>
                    </div>

                    <div class="p-6">
                        <div class="mb-5 flex items-center justify-between">
                            <div>
                                <p class="text-xs font-medium text-slate-400">
                                    Daftar kategori
                                </p>
                                <p class="mt-1 text-sm font-semibold text-slate-700">
                                    <span x-text="incomeCategories.length"></span>
                                    kategori tersedia
                                </p>
                            </div>

                            <button
                                type="button"
                                @click="openCreateModal('income')"
                                class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-md shadow-blue-600/15 transition hover:-translate-y-0.5 hover:bg-blue-700"
                            >
                                <x-icon name="plus" class="h-4 w-4" />
                                Tambah
                            </button>
                        </div>

                        <div class="space-y-3">
                            <template x-for="category in incomeCategories" :key="category.id">
                                <div class="group flex items-center justify-between gap-3 rounded-xl border border-slate-100 bg-slate-50/80 p-4 transition hover:border-emerald-100 hover:bg-emerald-50/40">

                                    <div class="flex min-w-0 items-center gap-3">
                                        <span
                                            class="h-10 w-1 shrink-0 rounded-full"
                                            :style="`background-color: ${category.color}`"
                                        ></span>

                                        <span
                                            class="h-3.5 w-3.5 shrink-0 rounded-full ring-4 ring-white"
                                            :style="`background-color: ${category.color}`"
                                        ></span>

                                        <span
                                            class="truncate text-sm font-semibold text-slate-800"
                                            x-text="category.name"
                                        ></span>
                                    </div>

                                    <div class="flex shrink-0 items-center gap-1">
                                        <button
                                            type="button"
                                            @click="openEditModal(category)"
                                            class="rounded-lg px-3 py-2 text-xs font-semibold text-blue-600 transition hover:bg-blue-50"
                                        >
                                            Edit
                                        </button>

                                        <button
                                            type="button"
                                            @click="openDeleteModal(category)"
                                            class="rounded-lg px-3 py-2 text-xs font-semibold text-rose-600 transition hover:bg-rose-50"
                                        >
                                            Hapus
                                        </button>
                                    </div>
                                </div>
                            </template>

                            <div
                                x-show="incomeCategories.length === 0"
                                class="rounded-xl border border-dashed border-emerald-200 bg-emerald-50/30 px-5 py-10 text-center"
                            >
                                <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                                    <x-icon name="trending-up" class="h-6 w-6" />
                                </div>
                                <p class="text-sm font-semibold text-slate-700">
                                    Belum ada kategori pemasukan
                                </p>
                                <p class="mt-1 text-xs text-slate-400">
                                    Tambahkan kategori untuk uang masukmu.
                                </p>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Pengeluaran -->
                <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm transition hover:shadow-md">

                    <div class="border-b border-slate-100 bg-gradient-to-r from-rose-50/80 to-white px-6 py-6">
                        <div class="flex items-center justify-between gap-3">
                            <div class="flex items-center gap-4">
                                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-rose-100 text-rose-700">
                                    <x-icon name="trending-down" class="h-6 w-6" />
                                </div>

                                <div>
                                    <h2 class="text-lg font-bold text-blue-950">
                                        Pengeluaran
                                    </h2>
                                    <p class="mt-1 text-xs text-slate-500">
                                        Kategori untuk uang keluar
                                    </p>
                                </div>
                            </div>

                            <span class="rounded-full bg-rose-100 px-3 py-1 text-xs font-bold text-rose-700">
                                Expense
                            </span>
                        </div>
                    </div>

                    <div class="p-6">
                        <div class="mb-5 flex items-center justify-between">
                            <div>
                                <p class="text-xs font-medium text-slate-400">
                                    Daftar kategori
                                </p>
                                <p class="mt-1 text-sm font-semibold text-slate-700">
                                    <span x-text="expenseCategories.length"></span>
                                    kategori tersedia
                                </p>
                            </div>

                            <button
                                type="button"
                                @click="openCreateModal('expense')"
                                class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-md shadow-blue-600/15 transition hover:-translate-y-0.5 hover:bg-blue-700"
                            >
                                <x-icon name="plus" class="h-4 w-4" />
                                Tambah
                            </button>
                        </div>

                        <div class="space-y-3">
                            <template x-for="category in expenseCategories" :key="category.id">
                                <div class="group flex items-center justify-between gap-3 rounded-xl border border-slate-100 bg-slate-50/80 p-4 transition hover:border-rose-100 hover:bg-rose-50/40">

                                    <div class="flex min-w-0 items-center gap-3">
                                        <span
                                            class="h-10 w-1 shrink-0 rounded-full"
                                            :style="`background-color: ${category.color}`"
                                        ></span>

                                        <span
                                            class="h-3.5 w-3.5 shrink-0 rounded-full ring-4 ring-white"
                                            :style="`background-color: ${category.color}`"
                                        ></span>

                                        <span
                                            class="truncate text-sm font-semibold text-slate-800"
                                            x-text="category.name"
                                        ></span>
                                    </div>

                                    <div class="flex shrink-0 items-center gap-1">
                                        <button
                                            type="button"
                                            @click="openEditModal(category)"
                                            class="rounded-lg px-3 py-2 text-xs font-semibold text-blue-600 transition hover:bg-blue-50"
                                        >
                                            Edit
                                        </button>

                                        <button
                                            type="button"
                                            @click="openDeleteModal(category)"
                                            class="rounded-lg px-3 py-2 text-xs font-semibold text-rose-600 transition hover:bg-rose-50"
                                        >
                                            Hapus
                                        </button>
                                    </div>
                                </div>
                            </template>

                            <div
                                x-show="expenseCategories.length === 0"
                                class="rounded-xl border border-dashed border-rose-200 bg-rose-50/30 px-5 py-10 text-center"
                            >
                                <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-xl bg-rose-50 text-rose-600">
                                    <x-icon name="trending-down" class="h-6 w-6" />
                                </div>
                                <p class="text-sm font-semibold text-slate-700">
                                    Belum ada kategori pengeluaran
                                </p>
                                <p class="mt-1 text-xs text-slate-400">
                                    Tambahkan kategori untuk uang keluar.
                                </p>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>

        <!-- Modal Tambah / Edit -->
        <div
            x-show="modalOpen"
            x-cloak
            x-transition.opacity
            class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-blue-950/40 p-4 backdrop-blur-sm"
            @keydown.escape.window="closeModal()"
        >
            <div
                x-show="modalOpen"
                x-transition
                @click.outside="closeModal()"
                class="my-auto w-full max-w-md overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-2xl"
            >
                <div class="flex items-center justify-between border-b border-slate-100 px-6 py-5">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-blue-500">
                            DompetKu
                        </p>
                        <h2
                            class="mt-1 text-xl font-bold text-blue-950"
                            x-text="editingId ? 'Edit Kategori' : 'Tambah Kategori'"
                        ></h2>
                    </div>

                    <button
                        type="button"
                        @click="closeModal()"
                        class="flex h-9 w-9 items-center justify-center rounded-full bg-slate-100 text-slate-500 transition hover:bg-rose-50 hover:text-rose-600" aria-label="Tutup"
                    >
                        <x-icon name="close" class="h-5 w-5" />
                    </button>
                </div>

                <form @submit.prevent="saveCategory()" class="space-y-5 p-6">

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">
                            Nama Kategori
                        </label>

                        <input
                            type="text"
                            x-model="form.name"
                            placeholder="Contoh: Gaji Bulanan"
                            class="w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700 placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-2 focus:ring-blue-100"
                        >

                        <template x-if="errors.name">
                            <p class="mt-2 text-xs font-medium text-rose-600" x-text="errors.name[0]"></p>
                        </template>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">
                            Jenis Kategori
                        </label>

                        <select
                            x-model="form.type"
                            class="w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700 focus:border-blue-500 focus:bg-white focus:ring-2 focus:ring-blue-100"
                        >
                            <option value="income">Pemasukan</option>
                            <option value="expense">Pengeluaran</option>
                        </select>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">
                            Warna Kategori
                        </label>

                        <div class="flex items-center gap-3 rounded-xl border border-slate-200 bg-slate-50 p-3">
                            <input
                                type="color"
                                x-model="form.color"
                                class="h-10 w-12 cursor-pointer rounded-lg border-0 bg-transparent"
                            >

                            <div>
                                <p class="text-xs font-semibold text-slate-700">
                                    Pilih warna
                                </p>
                                <p class="text-xs text-slate-400" x-text="form.color"></p>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 border-t border-slate-100 pt-5">
                        <button
                            type="button"
                            @click="closeModal()"
                            class="rounded-xl border border-slate-200 px-5 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50"
                        >
                            Batal
                        </button>

                        <button
                            type="submit"
                            :disabled="saving"
                            class="rounded-xl bg-blue-600 px-6 py-2.5 text-sm font-semibold text-white shadow-md shadow-blue-600/20 transition hover:bg-blue-700 disabled:opacity-50"
                            x-text="saving ? 'Menyimpan...' : 'Simpan'"
                        ></button>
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
        >
            <div class="w-full max-w-sm rounded-2xl border border-slate-100 bg-white p-6 shadow-2xl">
                <div class="mb-5 flex h-12 w-12 items-center justify-center rounded-xl bg-rose-50 text-rose-600">
                    <x-icon name="warning" class="h-6 w-6" />
                </div>

                <h2 class="text-lg font-bold text-blue-950">
                    Hapus Kategori?
                </h2>

                <p class="mt-2 text-sm leading-relaxed text-slate-500">
                    Yakin ingin menghapus kategori
                    <strong class="font-semibold text-slate-700" x-text="deletingCategory?.name"></strong>?
                </p>

                <div class="mt-7 flex justify-end gap-3">
                    <button
                        type="button"
                        @click="deleteModalOpen = false"
                        class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50"
                    >
                        Batal
                    </button>

                    <button
                        type="button"
                        @click="deleteCategory()"
                        :disabled="deleting"
                        class="rounded-xl bg-rose-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-rose-700 disabled:opacity-50"
                        x-text="deleting ? 'Menghapus...' : 'Hapus'"
                    ></button>
                </div>
            </div>
        </div>

        <!-- Toast -->
        <div
            x-show="toast"
            x-cloak
            x-transition
            class="fixed bottom-5 right-5 z-[60] max-w-sm rounded-xl px-5 py-3.5 text-sm font-semibold text-white shadow-xl"
            :class="toastType === 'success' ? 'bg-emerald-600' : 'bg-rose-600'"
            x-text="toast"
        ></div>
    </div>
</x-app-layout>
