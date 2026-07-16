# Smart-Hub Frontend

Frontend Web Application untuk Smart-Hub Management System.

## Tech Stack
- Laravel 13
- Inertia.js
- Vue 3
- Tailwind CSS
- Supabase (PostgreSQL)

## Cara Install
1. Clone repo ini
2. Jalankan `composer install`
3. Jalankan `npm install`
4. Copy `.env.example` ke `.env` dan sesuaikan
5. Jalankan `php artisan key:generate`
6. Jalankan `php artisan migrate`
7. Jalankan `php artisan serve` dan `npm run dev`

## Fitur
- Login dengan autentikasi API token
- Manajemen Data Peralatan (list, create, delete)
- Manajemen Peminjaman (list, create, update status)
- Mobile responsive
- Integrasi dengan Smart-Hub Backend API