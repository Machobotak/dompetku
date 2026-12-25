import { api, ApiError } from '../api';

document.addEventListener('alpine:init', () => {
    Alpine.data('dompetCategories', () => ({
        loading: true,
        saving: false,
        deleting: false,
        error: '',
        categories: [],
        modalOpen: false,
        deleteModalOpen: false,
        editingId: null,
        deletingCategory: null,
        toast: '',
        toastType: 'success',

        form: {
            name: '',
            type: 'expense',
            color: '#6366F1',
        },

        errors: {},

        get incomeCategories() {
            return this.categories.filter(category => category.type === 'income');
        },

        get expenseCategories() {
            return this.categories.filter(category => category.type === 'expense');
        },

        async init() {
            await this.loadCategories();
        },

        async loadCategories() {
            this.loading = true;
            this.error = '';

            try {
                const result = await api.get('/api/categories');
                const data = result.data;

                this.categories = Array.isArray(data)
                    ? data
                    : (data?.data || []);
            } catch (error) {
                this.error = error.message || 'Kategori gagal dimuat.';

                if (error.status === 401) {
                    window.location.href = '/login';
                }
            } finally {
                this.loading = false;
            }
        },

        openCreateModal(type = 'expense') {
            this.editingId = null;
            this.form = {
                name: '',
                type,
                color: '#6366F1',
            };
            this.errors = {};
            this.modalOpen = true;
        },

        openEditModal(category) {
            this.editingId = category.id;
            this.form = {
                name: category.name,
                type: category.type,
                color: category.color,
            };
            this.errors = {};
            this.modalOpen = true;
        },

        closeModal() {
            if (this.saving) return;

            this.modalOpen = false;
            this.errors = {};
        },

        async saveCategory() {
            this.errors = {};

            if (!this.form.name.trim()) {
                this.errors.name = ['Nama kategori wajib diisi.'];
                return;
            }

            this.saving = true;

            try {
                const payload = {
                    name: this.form.name.trim(),
                    type: this.form.type,
                    color: this.form.color,
                };

                if (this.editingId) {
                    await api.put(`/api/categories/${this.editingId}`, payload);
                    this.showToast('Kategori berhasil diperbarui.');
                } else {
                    await api.post('/api/categories', payload);
                    this.showToast('Kategori berhasil ditambahkan.');
                }

                this.modalOpen = false;
                await this.loadCategories();
            } catch (error) {
                if (error instanceof ApiError && error.status === 422) {
                    this.errors = error.errors || {};
                    this.showToast('Periksa kembali data kategori.', 'error');
                } else {
                    this.showToast(error.message || 'Kategori gagal disimpan.', 'error');
                }

                if (error.status === 401) {
                    window.location.href = '/login';
                }
            } finally {
                this.saving = false;
            }
        },

        openDeleteModal(category) {
            this.deletingCategory = category;
            this.deleteModalOpen = true;
        },

        async deleteCategory() {
            if (!this.deletingCategory) return;

            this.deleting = true;

            try {
                await api.delete(`/api/categories/${this.deletingCategory.id}`);
                this.showToast('Kategori berhasil dihapus.');
                this.deleteModalOpen = false;
                this.deletingCategory = null;
                await this.loadCategories();
            } catch (error) {
                if (error.status === 422) {
                    const message = error.errors?.category?.[0]
                        || error.message
                        || 'Kategori tidak dapat dihapus.';
                    this.showToast(message, 'error');
                } else {
                    this.showToast(error.message || 'Kategori gagal dihapus.', 'error');
                }
            } finally {
                this.deleting = false;
            }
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
    }));
});
