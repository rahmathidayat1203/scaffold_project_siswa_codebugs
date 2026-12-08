# Technical Requirements Document (TRD)

## 1. Arsitektur Aplikasi
- **Pola Arsitektur:** Laravel MVC Monolith murni (`Route -> Controller -> Model -> Blade`).
- **Validasi Input:** Dilakukan langsung di method Controller menggunakan `$request->validate([...])` agar alur data terlihat jelas bagi siswa pemula.
- **Runtime Infrastruktur:** Dijalankan melalui **Docker Desktop / Docker Compose** (grup `codebugs-student`) dengan 4 layanan terisolasi:
  1. `app` (`php:8.4-fpm-bookworm` + Composer + Node.js 22 LTS + volume terisolasi `node_modules_data` + `docker/entrypoint.sh` auto-setup otomatis `.env`, `composer install`, `APP_KEY`, `migrate`, serta *auto-watch* perubahan `resources/css/` dan `resources/js/`).
  2. `web` (`nginx:1.27-alpine`, melayani HTTP aplikasi Laravel pada port `8000`).
  3. `db` (`mysql:8.0`, melayani database MySQL pada jaringan internal `db:3306` serta `127.0.0.1:3307` di host agar tidak bentrok dengan MySQL/XAMPP bawaan Windows).
  4. `phpmyadmin` (`phpmyadmin:5.2`, melayani antarmuka web manajemen database MySQL pada `127.0.0.1:8080` yang langsung terhubung ke `db:3306`).

## 2. Spesifikasi Teknologi
| Lapisan | Teknologi | Catatan |
|---------|-----------|---------|
| Bahasa & Framework | PHP 8.4+ / Laravel 13 | Struktur bawaan Laravel dipertahankan |
| View Engine | Laravel Blade | Direktif `@extends`, `@section`, `@yield`, `@include`, `@foreach`, `@if` |
| Styling & UI | Bootstrap 5 + CSS Standar | Dibundle melalui Vite (`resources/css/app.css`) |
| Interaktivitas | Vanilla JavaScript | Tanpa framework SPA (`resources/js/app.js`) |
| Database & ORM | MySQL 8.0 + Eloquent ORM | SQLite in-memory khusus pengujian cepat PHPUnit |
| Role & Permission | `spatie/laravel-permission` | Diaktifkan pada fase backend/autentikasi |
| Pengujian | PHPUnit, Playwright, Browser MCP | Mencakup Unit, Feature, E2E, dan inspeksi browser |

## 3. Larangan Teknis
Proyek ini **melarang** penggunaan:
1. Tailwind CSS.
2. React, Vue, atau Inertia.
3. Service Layer, Repository Pattern, atau Custom Design Pattern yang tidak perlu.
4. Blade Components (`<x-...>`).
5. Form Request terpisah (`app/Http/Requests`).
6. Microservices atau API terpisah tanpa kebutuhan tertulis yang disetujui.

## 4. Standar Penamaan Kode
- **Controller:** `PascalCase` (mis. `BukuController.php`)
- **Model:** `PascalCase` singular (mis. `Buku.php`)
- **Method:** `camelCase`
- **Route URL:** `kebab-case`
- **View Blade:** `snake_case` atau nama standar CRUD (`index`, `create`, `edit`, `show`)
