import Alpine from 'alpinejs';
import { api, ApiError } from './api';
import './pages/categories';
import './pages/transactions';

window.Alpine = Alpine;

Alpine.data('dompetDashboard', () => ({
    loading: true,
    error: '',
    summary: {
        income: 0,
        expense: 0,
        balance: 0,
    },
    transactions: [],
    usdRate: null,
    usdStatus: 'Memuat kurs...',
    toast: '',
    toastType: 'success',

    formatRupiah(value) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            maximumFractionDigits: 0,
        }).format(Number(value) || 0);
    },

    formatUsd(value) {
        if (this.usdRate === null) return 'Tidak tersedia';

        return new Intl.NumberFormat('en-US', {
            style: 'currency',
            currency: 'USD',
        }).format((Number(value) || 0) * this.usdRate);
    },

    async init() {
        await Promise.all([
            this.loadSummary(),
            this.loadTransactions(),
            this.loadExchangeRate(),
        ]);

        this.loading = false;
    },

    async loadSummary() {
        try {
            const result = await api.get('/api/summary');
            this.summary = result.data;
        } catch (error) {
            this.error = error.message || 'Ringkasan gagal dimuat.';
            this.showToast(this.error, 'error');

            if (error.status === 401) {
                window.location.href = '/login';
            }
        }
    },

    async loadTransactions() {
        try {
            const result = await api.get('/api/transactions?per_page=5');
            const data = result.data;

            this.transactions = Array.isArray(data)
                ? data
                : (data?.data || []);
        } catch (error) {
            if (error.status === 404) {
                this.transactions = [];
                console.warn('Endpoint transaksi belum tersedia.');
                return;
            }

            this.showToast('Transaksi gagal dimuat: ' + error.message, 'error');
        }
    },

    async loadExchangeRate() {
        const cacheKey = 'dompetku_usd_rate';
        const cached = localStorage.getItem(cacheKey);

        try {
            const response = await fetch(
                'https://api.frankfurter.dev/v1/latest?base=IDR&symbols=USD'
            );

            if (!response.ok) {
                throw new Error('Layanan kurs sedang tidak tersedia.');
            }

            const result = await response.json();
            const rate = Number(result.rates?.USD);

            if (!Number.isFinite(rate) || rate <= 0) {
                throw new Error('Data kurs tidak valid.');
            }

            this.usdRate = rate;
            this.usdStatus = 'Kurs terbaru · ' + result.date;

            localStorage.setItem(cacheKey, JSON.stringify({
                rate,
                date: result.date,
            }));
        } catch (error) {
            if (cached) {
                try {
                    const previous = JSON.parse(cached);

                    if (Number(previous.rate) > 0) {
                        this.usdRate = Number(previous.rate);
                        this.usdStatus = 'Menggunakan kurs terakhir · ' + previous.date;
                        return;
                    }
                } catch {
                    localStorage.removeItem(cacheKey);
                }
            }

            this.usdRate = null;
            this.usdStatus = 'Kurs tidak tersedia';
        }
    },

    showToast(message, type = 'success') {
        this.toast = message;
        this.toastType = type;

        setTimeout(() => {
            this.toast = '';
        }, 3500);
    },
}));

Alpine.start();
