# Inventaris Barang

Aplikasi web untuk mengelola data barang (CRUD) dengan login berbasis token.

## Teknologi

- **Backend:** Laravel 13 (REST API) + Laravel Sanctum
- **Frontend:** Vue 3 + Vite + Vue Router + Pinia + Axios
- **Database:** MySQL 8

## Fitur

- Register, login, dan logout dengan token
- Tambah, lihat, ubah, dan hapus produk
- Pencarian dan pagination
- Validasi data dengan pesan error per field

## Endpoint API

| Method | URL | Keterangan |
| --- | --- | --- |
| POST | `/api/register` | Daftar akun |
| POST | `/api/login` | Login, mendapat token |
| POST | `/api/logout` | Logout (perlu token) |
| GET | `/api/products` | Daftar produk (`?search=`, `?page=`) |
| POST | `/api/products` | Tambah produk |
| GET | `/api/products/{id}` | Detail produk |
| PUT | `/api/products/{id}` | Ubah produk |
| DELETE | `/api/products/{id}` | Hapus produk |

## Cara menjalankan

### Backend

```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
# atur DB_* di .env, buat database "inventaris"
php artisan migrate
php artisan serve
```

### Frontend

```bash
cd frontend
npm install
cp .env.example .env
npm run dev
```

Buka http://localhost:5173