# DompetKu

DompetKu adalah aplikasi web untuk mencatat pemasukan dan pengeluaran pribadi. Pengguna membuat akun, mencatat uang masuk dan keluar per kategori, lalu melihat total dan sisa saldonya. Setiap pengguna hanya bisa melihat dan mengubah datanya sendiri.

Project ini dibuat untuk tugas besar UAS mata kuliah Pemrograman Web.

## Status fitur

- [x] Database, relasi, dan data demo
- [x] Register, login, dan logout (halaman web dan API)
- [x] API kategori
- [x] API ringkasan saldo
- [x] API transaksi (daftar, detail, tambah, ubah, hapus, pencarian, filter, paginasi)
- [x] Koleksi Postman
- [x] Halaman Dashboard, Transaksi, dan Kategori yang terhubung ke API
- [x] Konversi saldo ke USD

## Halaman aplikasi

| Halaman | Alamat | Isi |
| --- | --- | --- |
| Login | `/login` | Masuk dengan email dan password, serta tombol untuk membuat akun |
| Register | `/register` | Membuat akun baru |
| Dashboard | `/dashboard` | Total pemasukan, total pengeluaran, saldo, estimasi saldo dalam USD, dan 5 transaksi terakhir |
| Transaksi | `/transactions` | Tambah, lihat detail, ubah, dan hapus transaksi. Ada pencarian, filter jenis dan rentang tanggal, serta 10 data per halaman |
| Kategori | `/categories` | Tambah, ubah, dan hapus kategori pemasukan dan pengeluaran, lengkap dengan pilihan warna |
| Profil | `/profile` | Mengubah nama, email, dan password, atau menghapus akun |

Alamat `/` diarahkan ke halaman login. Pengguna yang sudah login langsung masuk ke Dashboard.

Halaman Dashboard, Transaksi, dan Kategori menampilkan indikator saat data dimuat, keterangan saat data masih kosong, dan notifikasi saat data berhasil atau gagal diproses. Warna kategori dipakai sebagai label di tabel transaksi.

## Teknologi

| Bagian | Teknologi |
| --- | --- |
| Backend | Laravel 13, PHP 8.3 ke atas |
| Database | MySQL |
| Login halaman web | Laravel Breeze (session) |
| Login API | Laravel Sanctum (token atau session) |
| Tampilan | Blade, Tailwind CSS, Alpine.js, Vite |
| Kurs mata uang | API publik [Frankfurter](https://frankfurter.dev) |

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
    A -->|kurs IDR ke USD| K[API Frankfurter]
```

### Konversi saldo ke USD

Dashboard mengambil kurs IDR ke USD langsung dari API Frankfurter, lalu mengalikannya dengan saldo. Kurs yang berhasil diambil disimpan di `localStorage`. Kalau Frankfurter tidak bisa dihubungi, Dashboard memakai kurs terakhir yang tersimpan beserta tanggalnya. Kalau belum ada kurs tersimpan, bagian ini menampilkan "Tidak tersedia" dan data lainnya tetap tampil.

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
| `resources/views` | Halaman Blade |
| `resources/views/components` | Komponen tampilan yang dipakai ulang, misalnya logo, ikon, dan label kategori |
| `resources/js/api.js` | Pembungkus Fetch: header CSRF, format JSON, dan pesan error |
| `resources/js/app.js` | Logika halaman Dashboard dan kurs USD |
| `resources/js/pages` | Logika halaman Transaksi dan Kategori |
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

Kalau tidak sedang mengubah tampilan, `npm run dev` bisa diganti dengan `npm run build` yang cukup dijalankan sekali. Setelah mengambil perubahan baru dengan `git pull`, jalankan lagi `npm run build` supaya tampilannya ikut diperbarui.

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
| GET | `/api/transactions` | Daftar, pencarian, filter, dan paginasi transaksi | 200 | Selesai |
| POST | `/api/transactions` | Menambah transaksi | 201 | Selesai |
| GET | `/api/transactions/{id}` | Detail transaksi | 200 | Selesai |
| PUT | `/api/transactions/{id}` | Mengubah transaksi | 200 | Selesai |
| DELETE | `/api/transactions/{id}` | Menghapus transaksi | 204 | Selesai |

### Data yang dikirim

| Endpoint | Isi |
| --- | --- |
| `POST /api/register` | `name`, `email`, `password` (minimal 8 karakter), `password_confirmation` |
| `POST /api/login` | `email`, `password` |
| `POST` dan `PUT /api/categories` | `name`, `type` (`income` atau `expense`), `color` (misalnya `#22C55E`) |
| `POST` dan `PUT /api/transactions` | `category_id` (kategori milik sendiri), `amount` (angka lebih dari 0, maksimal 2 angka di belakang koma), `date` (`YYYY-MM-DD`), `note` (opsional, maksimal 255 karakter) |
| `GET /api/transactions` | Query `search`, `category_id`, `type` (`income` atau `expense`), `month` (`YYYY-MM`), `per_page` (1 sampai 100, bawaan 15), `page` (mulai 1). Semua opsional dan bisa digabung |
| `GET /api/summary` | `month` di URL, opsional, misalnya `?month=2026-12`. Tanpa `month`, semua transaksi dihitung |

Contoh isi body transaksi:

```json
{
  "category_id": 3,
  "amount": 25000,
  "date": "2026-12-25",
  "note": "Makan siang"
}
```

Urutan daftar transaksi dari tanggal terbaru, lalu `id` terbesar. `search` mencocokkan catatan transaksi atau nama kategorinya.

### Pesan validasi

Pesan kegagalan (422) disimpan di Form Request, jadi pemanggil dapat membaca letak kesalahannya dari `errors`.

Transaksi:

| Aturan | Pesan |
| --- | --- |
| `category_id` kosong | Kategori wajib dipilih |
| `category_id` bukan angka | Kategori tidak valid |
| `category_id` tidak ada atau bukan milik user | Kategori tidak ditemukan |
| `amount` kosong | Nominal wajib diisi |
| `amount` bukan angka | Nominal harus berupa angka |
| `amount` nol atau negatif | Nominal harus lebih dari 0 |
| `amount` terlalu besar | Nominal terlalu besar |
| `amount` lebih dari 2 desimal | Nominal maksimal 2 angka di belakang koma |
| `date` kosong | Tanggal wajib diisi |
| `date` salah format | Tanggal harus berformat YYYY-MM-DD, misalnya 2026-12-25 |
| `note` bukan teks | Catatan harus berupa teks |
| `note` lebih dari 255 karakter | Catatan maksimal 255 karakter |
| `type` filter bukan `income`/`expense` | Tipe harus income atau expense |
| `month` filter salah | Bulan harus berformat YYYY-MM, misalnya 2026-12 |
| `per_page` di luar 1 sampai 100 | Jumlah per halaman minimal 1, atau Jumlah per halaman maksimal 100 |
| `page` kurang dari 1 | Halaman minimal 1 |
| `search` lebih dari 255 karakter | Pencarian maksimal 255 karakter |

Kategori:

| Aturan | Pesan |
| --- | --- |
| `name` kosong | Nama kategori wajib diisi |
| `name` lebih dari 255 karakter | Nama kategori maksimal 255 karakter |
| `type` kosong | Tipe wajib dipilih |
| `type` bukan `income`/`expense` | Tipe harus income atau expense |
| `color` kosong | Warna wajib diisi |
| `color` bukan hex | Warna harus berformat hex, misalnya #22C55E |

Menghapus kategori yang masih dipakai transaksi dibalas 422 dengan pesan `Kategori masih dipakai transaksi, jadi tidak bisa dihapus`.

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

Contoh daftar transaksi yang berhalaman:

```json
{
  "message": "Daftar transaksi",
  "data": [
    {
      "id": 12,
      "category_id": 3,
      "amount": 25000,
      "date": "2026-12-25",
      "note": "Makan siang",
      "category": {
        "id": 3,
        "name": "Makan",
        "type": "expense",
        "color": "#F97316"
      }
    }
  ],
  "meta": {
    "current_page": 1,
    "per_page": 15,
    "total": 30,
    "last_page": 2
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

## Koleksi Postman

Semua endpoint API beserta kasus berhasil dan gagalnya ada di `postman/DompetKu.postman_collection.json`.

Cara memakai:

1. Jalankan `php artisan migrate --seed` dan `php artisan serve`.
2. Buka Postman, pilih **Import**, lalu ambil file `postman/DompetKu.postman_collection.json`.
3. Pastikan variabel `baseUrl` berisi `http://localhost:8000/api`.
4. Jalankan folder secara berurutan: **Auth**, **Akun Kedua (persiapan uji 403)**, **Kategori**, **Transaksi**, **Ringkasan**, **Logout**.

Folder **Auth** menyimpan token ke variabel `token`, dan **Akun Kedua** membuat akun lain untuk menguji 403. `category_id`, `transaction_id`, dan variabel lain diisi otomatis oleh request sebelumnya, jadi urutan folder perlu dijaga. Script di level koleksi mengisi `current_month` dan `long_search`.

Isi folder:

| Folder | Request | Cakupan |
| --- | --- | --- |
| Auth | 6 | Register 201 dan 422, login 200 dan 401, data user 200 dan 401 |
| Akun Kedua (persiapan uji 403) | 4 | Register, login, membuat kategori dan transaksi milik akun lain |
| Kategori | 19 | Daftar, tambah, detail, ubah, hapus; berhasil, 422, 403, 404, 401 |
| Transaksi | 39 | Daftar, pencarian, filter `category_id`/`type`/`month`, paginasi, request daftar 422 dan 401, tambah, detail, ubah, hapus; berhasil, 422, 403, 404, 401 |
| Ringkasan | 4 | Ringkasan 200, filter bulan, 422, 401 |
| Logout | 2 | Logout 204 dan token tidak berlaku lagi (401) |

Setiap request punya test script yang memeriksa status code, `message`, dan `errors` bila 422. Kalau semua request dijalankan dengan benar, seluruh folder hijau.

## Hasil pengujian

Tes otomatis memakai PHPUnit dan SQLite sementara:

```powershell
php artisan test --compact tests/Feature/Api/TransactionTest.php
php artisan test --compact
```

Hasil terakhir:

- `tests/Feature/Api/TransactionTest.php`: 36 tes, 142 assertion, semua lulus. Mencakup daftar dengan pencarian, filter `category_id`, `type`, `month`, paginasi dan `meta`, request daftar yang tidak valid (tipe, bulan, `per_page`, `page`, `category_id`, `search` panjang), tambah, detail, ubah, hapus, 422, 403, 404, dan 401.
- Seluruh tes project: 103 tes, 334 assertion, semua lulus.
- Koleksi Postman berisi 74 request dalam 6 folder, sudah dijalankan berurutan dengan Newman: 74 request, 196 assertion, 0 gagal.

## Menjalankan tes

```powershell
php artisan test
```

Tes memakai database SQLite sementara, jadi data di MySQL tidak berubah.
