const getCsrfToken = () =>
    document.querySelector('meta[name="csrf-token"]')?.content ?? '';

class ApiError extends Error {
    constructor(message, status, errors = {}) {
        super(message);
        this.name = 'ApiError';
        this.status = status;
        this.errors = errors;
    }
}

async function request(url, options = {}) {
    const method = (options.method || 'GET').toUpperCase();

    const headers = {
        Accept: 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': getCsrfToken(),
        ...options.headers,
    };

    if (options.body && !(options.body instanceof FormData)) {
        headers['Content-Type'] = 'application/json';
    }

    const response = await fetch(url, {
        ...options,
        method,
        headers,
        credentials: 'same-origin',
    });

    if (response.status === 204) {
        return null;
    }

    const contentType = response.headers.get('content-type') || '';
    const result = contentType.includes('application/json')
        ? await response.json()
        : {};

    if (!response.ok) {
        let message = result.message || 'Terjadi kesalahan pada server.';

        if (response.status === 401) {
            message = 'Sesi login berakhir. Silakan login kembali.';
        } else if (response.status === 403) {
            message = 'Kamu tidak memiliki akses ke data ini.';
        } else if (response.status === 404) {
            message = 'Data atau halaman tidak ditemukan.';
        } else if (response.status === 422) {
            message = result.message || 'Periksa kembali data yang kamu masukkan.';
        }

        throw new ApiError(message, response.status, result.errors || {});
    }

    return result;
}

export const api = {
    get(url) {
        return request(url);
    },

    post(url, data) {
        return request(url, {
            method: 'POST',
            body: data instanceof FormData ? data : JSON.stringify(data),
        });
    },

    put(url, data) {
        return request(url, {
            method: 'PUT',
            body: JSON.stringify(data),
        });
    },

    delete(url) {
        return request(url, { method: 'DELETE' });
    },
};

export { ApiError };
