
document.addEventListener('alpine:init', () => {
    Alpine.data('dompetTransactions', () => ({
        loading: false,
        saving: false,

        search: '',
        filterType: 'all',
        startDate: '',
        endDate: '',

        transactions: [],

        // Pagination
        currentPage: 1,
        perPage: 5,

        // Modal tambah/edit
        modalOpen: false,
        editingId: null,

        // Modal hapus
        deleteModalOpen: false,
        selectedTransaction: null,

        // Modal detail
        detailModalOpen: false,
        detailTransaction: null,

        // Toast
        toast: '',
        toastType: 'success',

        // Form transaksi
        form: {
            type: 'expense',
            category_id: '',
            amount: '',
            date: new Date().toISOString().slice(0, 10),
            description: '',
        },

        errors: {},

        // Data transaksi berdasarkan filter
        get filteredTransactions() {
            return this.transactions.filter(transaction => {
                const searchText = this.search.toLowerCase();

                const description = transaction.description?.toLowerCase() || '';
                const category = transaction.category?.toLowerCase() || '';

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

        // Total halaman
        get totalPages() {
            return Math.max(
                1,
                Math.ceil(this.filteredTransactions.length / this.perPage)
            );
        },

        // Data untuk halaman aktif
        get paginatedTransactions() {
            const start = (this.currentPage - 1) * this.perPage;

            return this.filteredTransactions.slice(
                start,
                start + this.perPage
            );
        },

        // Total pemasukan
        get totalIncome() {
            return this.transactions
                .filter(item => item.type === 'income')
                .reduce((total, item) => total + Number(item.amount || 0), 0);
        },

        // Total pengeluaran
        get totalExpense() {
            return this.transactions
                .filter(item => item.type === 'expense')
                .reduce((total, item) => total + Number(item.amount || 0), 0);
        },

        // Saldo keseluruhan
        get balance() {
            return this.totalIncome - this.totalExpense;
        },

        // Modal tambah transaksi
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

        // Modal edit transaksi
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

        // Tutup modal tambah/edit
        closeModal() {
            if (this.saving) return;

            this.modalOpen = false;
            this.editingId = null;
            this.errors = {};
        },

        // Validasi dan proses form
        saveTransaction() {
            this.errors = {};

            const amount = Number(this.form.amount);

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

            // API transaksi masih menunggu backend.
            if (this.editingId) {
                this.showToast(
                    'Fitur edit menunggu API Transaksi dari backend.',
                    'info'
                );
            } else {
                this.showToast(
                    'Form siap. Penyimpanan menunggu API Transaksi dari backend.',
                    'info'
                );
            }
        },

        // Modal detail transaksi
        openDetailModal(transaction) {
            this.detailTransaction = transaction;
            this.detailModalOpen = true;
        },

        // Tutup modal detail
        closeDetailModal() {
            this.detailModalOpen = false;
            this.detailTransaction = null;
        },

        // Modal konfirmasi hapus
        confirmDelete(transaction) {
            this.selectedTransaction = transaction;
            this.deleteModalOpen = true;
        },

        // Proses hapus transaksi
        deleteTransaction() {
            if (!this.selectedTransaction) return;

            // API transaksi masih menunggu backend.
            this.showToast(
                'Penghapusan menunggu API Transaksi dari backend.',
                'info'
            );

            this.deleteModalOpen = false;
            this.selectedTransaction = null;
        },

        // Format rupiah
        formatCurrency(value) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                maximumFractionDigits: 0,
            }).format(Number(value) || 0);
        },

        // Format jenis transaksi
        formatType(type) {
            return type === 'income' ? 'Pemasukan' : 'Pengeluaran';
        },

        // Notifikasi
        showToast(message, type = 'success') {
            this.toast = message;
            this.toastType = type;

            setTimeout(() => {
                this.toast = '';
            }, 3500);
        },

        // Reset filter
        resetFilters() {
            this.search = '';
            this.filterType = 'all';
            this.startDate = '';
            this.endDate = '';
            this.currentPage = 1;
        },

        // Ganti halaman
        changePage(page) {
            if (page < 1 || page > this.totalPages) return;

            this.currentPage = page;
        },
    }));
});
