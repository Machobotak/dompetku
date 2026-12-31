
import { api, ApiError } from '../api';

document.addEventListener('alpine:init', () => {
    Alpine.data('dompetTransactions', () => ({
        loading: true,
        saving: false,
        deleting: false,

        search: '',
        filterType: 'all',
        startDate: '',
        endDate: '',

        transactions: [],
        categories: [],

        currentPage: 1,
        perPage: 10,

        modalOpen: false,
        editingId: null,

        deleteModalOpen: false,
        selectedTransaction: null,

        detailModalOpen: false,
        detailTransaction: null,

        toast: '',
        toastType: 'success',

        form: {
            type: 'expense',
            category_id: '',
            amount: '',
            date: new Date().toISOString().slice(0, 10),
            description: '',
        },

        errors: {},

        get availableCategories() {
            return this.categories.filter(
                category => category.type === this.form.type
            );
        },

        get filteredTransactions() {
            return this.transactions.filter(transaction => {
                const searchText = this.search.toLowerCase();
                const description = (transaction.description || '').toLowerCase();
                const category = (transaction.category || '').toLowerCase();

                const matchesSearch =
                    description.includes(searchText) ||
                    category.includes(searchText);

                const matchesType =
                    this.filterType === 'all' ||
                    transaction.type === this.filterType;

                const matchesStartDate =
                    !this.startDate || transaction.date >= this.startDate;

                const matchesEndDate =
                    !this.endDate || transaction.date <= this.endDate;

                return matchesSearch &&
                    matchesType &&
                    matchesStartDate &&
                    matchesEndDate;
            });
        },

        get totalPages() {
            return Math.max(
                1,
                Math.ceil(this.filteredTransactions.length / this.perPage)
            );
        },

        get paginatedTransactions() {
            const start = (this.currentPage - 1) * this.perPage;

            return this.filteredTransactions.slice(
                start,
                start + this.perPage
            );
        },

        get totalIncome() {
            return this.transactions
                .filter(item => item.type === 'income')
                .reduce((total, item) => total + Number(item.amount || 0), 0);
        },

        get totalExpense() {
            return this.transactions
                .filter(item => item.type === 'expense')
                .reduce((total, item) => total + Number(item.amount || 0), 0);
        },

        get balance() {
            return this.totalIncome - this.totalExpense;
        },

        async init() {
            await Promise.all([
                this.loadCategories(),
                this.loadTransactions(),
            ]);

            this.loading = false;
        },

        async loadCategories() {
            try {
                const result = await api.get('/api/categories');
                const data = result.data;

                this.categories = Array.isArray(data)
                    ? data
                    : (data?.data || []);
            } catch (error) {
                this.showToast(
                    error.message || 'Kategori gagal dimuat.',
                    'error'
                );

                if (error.status === 401) {
                    window.location.href = '/login';
                }
            }
        },

        async loadTransactions() {
            this.loading = true;

            try {
                let allTransactions = [];
                let page = 1;
                let lastPage = 1;

                do {
                    const result = await api.get(
                        `/api/transactions?per_page=100&page=${page}`
                    );

                    const data = result.data;

                    const rows = Array.isArray(data)
                        ? data
                        : (data?.data || []);

                    allTransactions = allTransactions.concat(rows);
                    lastPage = Number(result.meta?.last_page || 1);
                    page++;
                } while (page <= lastPage);

                this.transactions = allTransactions.map(item => ({
                    ...item,
                    type: item.category?.type || '',
                    category: item.category?.name || '',
                    categoryColor: item.category?.color || '',
                    description: item.note || '',
                }));

                if (this.currentPage > this.totalPages) {
                    this.currentPage = this.totalPages;
                }
            } catch (error) {
                this.showToast(
                    error.message || 'Transaksi gagal dimuat.',
                    'error'
                );

                if (error.status === 401) {
                    window.location.href = '/login';
                }
            } finally {
                this.loading = false;
            }
        },

        openCreateModal() {
            this.editingId = null;
            this.errors = {};

            this.form = {
                type: 'expense',
                category_id: '',
                amount: '',
                date: new Date().toISOString().slice(0, 10),
                description: '',
            };

            this.modalOpen = true;
        },

        openEditModal(transaction) {
            this.editingId = transaction.id;
            this.errors = {};

            this.form = {
                type: transaction.type,
                category_id: transaction.category_id || '',
                amount: transaction.amount,
                date: transaction.date,
                description: transaction.description || '',
            };

            this.modalOpen = true;
        },

        closeModal() {
            if (this.saving) return;

            this.modalOpen = false;
            this.editingId = null;
            this.errors = {};
        },

        async saveTransaction() {
            this.errors = {};

            const amount = Number(this.form.amount);

            if (!this.form.category_id) {
                this.errors.category_id = 'Kategori wajib dipilih.';
                return;
            }

            if (
                this.form.amount === '' ||
                !Number.isFinite(amount) ||
                amount <= 0
            ) {
                this.errors.amount = 'Nominal harus lebih dari 0.';
                return;
            }

            if (!this.form.date) {
                this.errors.date = 'Tanggal wajib diisi.';
                return;
            }

            this.saving = true;

            try {
                const payload = {
                    category_id: Number(this.form.category_id),
                    amount,
                    date: this.form.date,
                    note: this.form.description.trim() || null,
                };

                if (this.editingId) {
                    await api.put(
                        `/api/transactions/${this.editingId}`,
                        payload
                    );
                    this.showToast('Transaksi berhasil diperbarui.');
                } else {
                    await api.post('/api/transactions', payload);
                    this.showToast('Transaksi berhasil ditambahkan.');
                }

                this.modalOpen = false;
                this.editingId = null;
                this.currentPage = 1;

                await this.loadTransactions();
            } catch (error) {
                if (error instanceof ApiError && error.status === 422) {
                    const validationErrors = error.errors || {};

                    Object.keys(validationErrors).forEach(key => {
                        this.errors[key] = validationErrors[key][0];
                    });

                    this.showToast(
                        'Periksa kembali data transaksi.',
                        'error'
                    );
                } else {
                    this.showToast(
                        error.message || 'Transaksi gagal disimpan.',
                        'error'
                    );
                }

                if (error.status === 401) {
                    window.location.href = '/login';
                }
            } finally {
                this.saving = false;
            }
        },

        openDetailModal(transaction) {
            this.detailTransaction = transaction;
            this.detailModalOpen = true;
        },

        closeDetailModal() {
            this.detailModalOpen = false;
            this.detailTransaction = null;
        },

        confirmDelete(transaction) {
            this.selectedTransaction = transaction;
            this.deleteModalOpen = true;
        },

        async deleteTransaction() {
            if (!this.selectedTransaction || this.deleting) return;

            this.deleting = true;

            try {
                await api.delete(
                    `/api/transactions/${this.selectedTransaction.id}`
                );

                this.showToast('Transaksi berhasil dihapus.');
                this.deleteModalOpen = false;
                this.selectedTransaction = null;

                await this.loadTransactions();
            } catch (error) {
                this.showToast(
                    error.message || 'Transaksi gagal dihapus.',
                    'error'
                );

                if (error.status === 401) {
                    window.location.href = '/login';
                }
            } finally {
                this.deleting = false;
            }
        },

        formatCurrency(value) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                maximumFractionDigits: 0,
            }).format(Number(value) || 0);
        },

        formatType(type) {
            return type === 'income' ? 'Pemasukan' : 'Pengeluaran';
        },

        showToast(message, type = 'success') {
            this.toast = message;
            this.toastType = type;

            setTimeout(() => {
                this.toast = '';
            }, 3500);
        },

        resetFilters() {
            this.search = '';
            this.filterType = 'all';
            this.startDate = '';
            this.endDate = '';
            this.currentPage = 1;
        },

        changePage(page) {
            if (page < 1 || page > this.totalPages) return;

            this.currentPage = page;
        },
    }));
});
