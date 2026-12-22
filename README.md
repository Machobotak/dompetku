# DompetKu

DompetKu adalah aplikasi web untuk mencatat pemasukan dan pengeluaran pribadi. Pengguna membuat akun, mencatat uang masuk dan keluar per kategori, lalu melihat total dan sisa saldonya. Setiap pengguna hanya bisa melihat dan mengubah datanya sendiri.

Project ini dibuat untuk tugas besar UAS mata kuliah Pemrograman Web.

## Status fitur

- [x] Database, relasi, dan data demo
- [x] Register, login, dan logout (halaman web dan API)
- [x] API kategori
- [x] API ringkasan saldo
- [ ] API transaksi
- [ ] Halaman Dashboard, Transaksi, dan Kategori
- [ ] Konversi saldo ke USD

## Teknologi

| Bagian | Teknologi |
| --- | --- |
| Backend | Laravel 13, PHP 8.3 ke atas |
| Database | MySQL |
| Login halaman web | Laravel Breeze (session) |
| Login API | Laravel Sanctum (token atau session) |
| Tampilan | Blade, Tailwind CSS, Alpine.js, Vite |

## Arsitektur

Halaman dan API berada dalam satu project Laravel. Laravel mengirim kerangka halaman lewat Blade, lalu JavaScript di halaman itu mengambil dan mengirim data ke `/api` dengan Fetch tanpa reload.

```mermaid
flowchart LR
    A[Halaman Blade + Fetch] -->|session| B[auth:sanctum]
    P[Postman] -->|Bearer token| B
    B -->|401 kalau belum login| C[Policy + Form Request]
    C -->|403 atau 422 kalau ditolak| D[Controller API]
    D --> E[Model Eloquent]
    E --> F[(MySQL)]
    D -->|JSON| A
```

### Struktur folder

| Lokasi | Isi |
| --- | --- |
| `routes/web.php` | Route halaman |
| `routes/api.php` | Route API |
| `app/Http/Controllers/Api` | Controller API yang mengembalikan JSON |
| `app/Http/Requests/Api` | Aturan validasi dan pesan error |
| `app/Http/Resources` | Bentuk data JSON yang dikirim |
| `app/Policies` | Aturan kepemilikan data |
| `app/Models` | Model dan relasi |
| `database/migrations`, `database/seeders` | Struktur tabel dan data demo |
| `bootstrap/app.php` | Format JSON untuk error API |
| `tests/Feature` | Tes otomatis |

### Struktur data

```mermaid
erDiagram
    users ||--o{ categories : punya
    users ||--o{ transactions : punya
    categories ||--o{ transactions : dipakai
    users {
        bigint id PK
        string name
        string email UK
        string password
    }
    categories {
        bigint id PK
        bigint user_id FK
        string name
        enum type "income atau expense"
        string color
    }
    transactions {
        bigint id PK
        bigint user_id FK
        bigint category_id FK
        decimal amount
        date date
        string note "boleh kosong"
    }
```

Tipe transaksi mengikuti tipe kategorinya. Kategori yang masih dipakai transaksi tidak bisa dihapus.

## Cara instalasi

Siapkan PHP 8.3 ke atas, Composer, Node.js, Git, dan MySQL. Buat database MySQL kosong bernama `dompetku`, lalu jalankan:

```powershell
git clone https://github.com/Machobotak/dompetku.git
cd dompetku
composer install
npm install
copy .env.example .env
php artisan key:generate
```

Kalau MySQL memakai password, isi `DB_PASSWORD` di `.env`. Setelah itu buat tabel dan data demonya:

```powershell
php artisan migrate --seed
```

Jalankan dua perintah ini di dua terminal terpisah:

```powershell
php artisan serve
```

```powershell
npm run dev
```

Buka http://localhost:8000/login.

## Akun uji

| Email | Password |
| --- | --- |
| `demo@dompetku.test` | `password` |

Akun ini dibuat oleh seeder dan berisi 6 kategori serta 30 transaksi.

## Dokumentasi API

Alamat dasarnya `http://localhost:8000/api`. Selain register dan login, semua endpoint butuh login. Di Postman, ambil token dari `POST /api/login`, lalu kirim lewat header `Authorization: Bearer <token>`. Halaman web memakai session login, dan harus mengirim header `X-CSRF-TOKEN` untuk POST, PUT, dan DELETE.

| Method | Endpoint | Kegunaan | Sukses | Status |
| --- | --- | --- | --- | --- |
| POST | `/api/register` | Membuat akun | 201 | Selesai |
| POST | `/api/login` | Mendapat token | 200 | Selesai |
| POST | `/api/logout` | Menghapus token yang dipakai | 204 | Selesai |
| GET | `/api/user` | Data user yang login | 200 | Selesai |
| GET | `/api/categories` | Daftar kategori | 200 | Selesai |
| POST | `/api/categories` | Menambah kategori | 201 | Selesai |
| GET | `/api/categories/{id}` | Detail kategori | 200 | Selesai |
| PUT | `/api/categories/{id}` | Mengubah kategori | 200 | Selesai |
| DELETE | `/api/categories/{id}` | Menghapus kategori | 204 | Selesai |
| GET | `/api/summary` | Total pemasukan, pengeluaran, dan saldo | 200 | Selesai |
| GET | `/api/transactions` | Daftar, pencarian, filter, dan paginasi transaksi | 200 | **Belum selesai** |
| POST | `/api/transactions` | Menambah transaksi | 201 | **Belum selesai** |
| GET | `/api/transactions/{id}` | Detail transaksi | 200 | **Belum selesai** |
| PUT | `/api/transactions/{id}` | Mengubah transaksi | 200 | **Belum selesai** |
| DELETE | `/api/transactions/{id}` | Menghapus transaksi | 204 | **Belum selesai** |

### Data yang dikirim

| Endpoint | Isi |
| --- | --- |
| `POST /api/register` | `name`, `email`, `password` (minimal 8 karakter), `password_confirmation` |
| `POST /api/login` | `email`, `password` |
| `POST` dan `PUT /api/categories` | `name`, `type` (`income` atau `expense`), `color` (misalnya `#22C55E`) |
| `GET /api/summary` | `month` di URL, opsional, misalnya `?month=2026-12`. Tanpa `month`, semua transaksi dihitung |

### Format JSON

Berhasil. `meta` hanya ada di daftar yang berhalaman:

```json
{
  "message": "Ringkasan keuangan",
  "data": {
    "month": "2026-12",
    "income": 1500000,
    "expense": 250000,
    "balance": 1250000
  }
}
```

Validasi gagal (422):

```json
{
  "message": "Data tidak valid",
  "errors": {
    "name": ["Nama kategori wajib diisi"]
  }
}
```

Error lain hanya berisi `message`:

| Status | Artinya |
| --- | --- |
| 401 | Belum login, atau email dan password salah |
| 403 | Data milik orang lain |
| 404 | Data tidak ditemukan |
| 422 | Validasi gagal, atau kategori masih dipakai transaksi |
| 429 | Terlalu sering mencoba login atau register (maksimal 10 kali per menit) |

## Menjalankan tes

```powershell
php artisan test
```

Tes memakai database SQLite sementara, jadi data di MySQL tidak berubah.
