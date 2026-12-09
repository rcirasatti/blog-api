# Blog API

REST API blog (post dan komentar) berbasis **Laravel** dengan autentikasi token **Laravel Sanctum**, dijalankan dengan **Laravel Octane + RoadRunner**, serta dilengkapi Redis, Nginx (Docker), dan pengujian otomatis menggunakan Selenium.

## Fitur

- Registrasi, login, logout, dan refresh token (Sanctum).
- CRUD **post** dan **komentar**, dengan otorisasi melalui *policy* (hanya pemilik yang dapat mengubah/menghapus).
- Versi API (`/api/v1`) dan *API Resource* untuk format respons yang konsisten.
- *Rate limiting* terpisah untuk login, akses baca, dan akses tulis.
- Middleware *security headers*.
- Halaman QA sederhana (`/qa/api-client`) untuk mencoba endpoint dari browser.

## Endpoint

| Method | Endpoint | Auth | Keterangan |
|---|---|---|---|
| POST | `/api/v1/register` | – | Registrasi pengguna |
| POST | `/api/v1/login` | – | Login dan mendapatkan token |
| POST | `/api/v1/logout` | ✅ | Logout |
| POST | `/api/v1/refresh` | ✅ | Memperbarui token |
| GET | `/api/v1/posts` | – | Daftar post |
| GET | `/api/v1/posts/{post}` | – | Detail post |
| POST | `/api/v1/posts` | ✅ | Membuat post |
| PATCH | `/api/v1/posts/{post}` | ✅ | Mengubah post |
| DELETE | `/api/v1/posts/{post}` | ✅ | Menghapus post |
| GET | `/api/v1/posts/{post}/comments` | – | Daftar komentar sebuah post |
| POST | `/api/v1/posts/{post}/comments` | ✅ | Menambah komentar |
| GET | `/api/v1/comments/{comment}` | – | Detail komentar |
| PATCH | `/api/v1/comments/{comment}` | ✅ | Mengubah komentar |
| DELETE | `/api/v1/comments/{comment}` | ✅ | Menghapus komentar |

Endpoint bertanda ✅ membutuhkan header `Authorization: Bearer <token>`.

## Tech Stack

Laravel · Laravel Sanctum · Laravel Octane · RoadRunner · Redis · Nginx · Docker · PHPUnit · Selenium

## Menjalankan Proyek

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

Panduan tambahan:

- [`OCTANE_SETUP.md`](OCTANE_SETUP.md) — menjalankan aplikasi dengan Octane + RoadRunner.
- [`PANDUAN_PENGUJIAN_SELENIUM.md`](PANDUAN_PENGUJIAN_SELENIUM.md) — menjalankan pengujian otomatis Selenium.
- `docker-compose.yml` — menjalankan aplikasi bersama Redis dan Nginx menggunakan Docker.
