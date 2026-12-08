# CodeBugs Student Edition — Starter Proyek Laravel

Fondasi proyek **Laravel MVC Monolith** yang dirancang khusus untuk siswa pemula agar mudah dipelajari, konsisten, aman, dan bebas dari kerumitan arsitektur yang tidak perlu (*zero overengineering*).

## 1. Teknologi Utama

- **Framework:** Laravel 13 (PHP 8.4+) dengan arsitektur MVC standar (Route &rarr; Controller &rarr; Model &rarr; Blade).
- **Tampilan (UI):** Laravel Blade + **Bootstrap 5** + CSS standar + Vanilla JavaScript (dibundle melalui Vite).
- **Database:** MySQL 8.0 dengan Eloquent ORM + **phpMyAdmin 5.2** untuk manajemen tabel melalui browser.
- **Lingkungan Kontainer:** Docker & Docker Compose (`app` PHP 8.4-FPM, `web` Nginx, `db` MySQL 8.0, `phpmyadmin` phpMyAdmin 5.2).
- **Otorisasi (Fase Backend):** Spatie Laravel Permission (`spatie/laravel-permission`).
- **Pengujian:** PHPUnit (`tests/Unit`, `tests/Feature`), Playwright (`tests/E2E`), dan Browser MCP.

## 2. Skill & MCP Pendukung

Proyek ini mendukung alur pengembangan terstruktur menggunakan:
- **Ponytail:** Menjaga kode tetap sederhana dan ringkas.
- **Superpowers:** Brainstorming, perencanaan, debugging sistematis, dan verifikasi berbasis bukti.
- **Laravel Boost:** Konteks & dokumentasi Laravel (`php artisan boost:mcp`).
- **FigCraft MCP:** Membaca desain UI/UX dan mengekstrak aset ke `public/assets/`.
- **Playwright & Browser MCP:** Pengujian otomatis E2E serta pengecekan visual, console browser, dan network.

## 3. Struktur Folder Penting

```text
scaffold_project/
├── app/
│   ├── Http/Controllers/     # Tempat logika request & validasi sederhana
│   └── Models/               # Model Eloquent ORM (berhubungan dengan tabel database)
├── database/
│   ├── migrations/           # Definisi struktur tabel database
│   ├── seeders/              # Data awal database
│   └── factories/            # Pembuat data contoh untuk pengujian
├── docker/
│   ├── entrypoint.sh         # Auto-setup & auto-watcher perubahan CSS/JS otomatis di container
│   └── nginx/default.conf    # Konfigurasi server web Nginx di dalam Docker
├── resources/
│   ├── views/
│   │   ├── layouts/          # Layout utama HTML (app.blade.php)
│   │   ├── partials/         # Potongan navbar, sidebar, dan footer (@include)
│   │   ├── auth/             # Tempat halaman login/register pada fase auth
│   │   └── dashboard/        # Halaman dashboard
│   ├── css/app.css           # Import Bootstrap 5 & CSS standar proyek
│   └── js/app.js             # Import Bootstrap 5 JS & Vanilla JS
├── public/assets/            # Gambar (images/) dan ikon (icons/) statis
├── routes/web.php            # Daftar alamat URL aplikasi web
├── tests/                    # Pengujian Unit, Feature (PHPUnit), dan E2E (Playwright)
├── docs/                     # Dokumen kontrak proyek (PRD, TRD, DRD, ERD, dll.)
├── memory/                   # Catatan progres & checkpoint kerja AI (diabaikan Git)
├── Dockerfile                # Definisi image PHP 8.4-FPM (Bookworm) + Composer + Node 22 LTS
├── docker-compose.yml        # Orkestrasi container app, web (Nginx), db (MySQL 8.0), dan phpmyadmin
└── AGENTS.md                 # Aturan permanen arsitektur proyek
```

## 4. Cara Menjalankan Proyek dengan Docker Desktop (1 Perintah)

1. **Pastikan aplikasi Docker Desktop sudah menyala** (status hijau *Engine running*).
2. **Nyalakan seluruh stack `codebugs-student` (`app`, `web`, `db`, dan `phpmyadmin`):**
   ```bash
   docker compose up -d --build
   ```
   > Container `codebugs-app` otomatis membuat `.env` (jika belum ada), menjalankan `composer install`, membuat `APP_KEY`, menjalankan `php artisan migrate`, mem-build aset Bootstrap 5, serta **memantau perubahan `resources/css/` & `resources/js/` secara otomatis** (siswa cukup `Ctrl + S` di VS Code lalu Refresh `F5` di browser tanpa perlu mengetik `npm run build`).
3. **Buka aplikasi & phpMyAdmin langsung dari Docker Desktop atau browser:**
   - **Aplikasi Web Laravel:** Klik port `8000:80` di Docker Desktop atau buka `http://localhost:8000`
   - **phpMyAdmin (`codebugs_student`):** Klik port `8080:80` di Docker Desktop atau buka `http://localhost:8080`
4. **Mengelola sehari-hari lewat GUI Docker Desktop:**
   - Gunakan tombol **▶ Start** / **■ Stop** pada grup **`codebugs-student`** di tab **Containers** Docker Desktop (atau `docker compose up -d` / `docker compose down`).
   - Gunakan tab **Exec** pada container **`codebugs-app`** di Docker Desktop untuk menjalankan perintah `php artisan ...` secara langsung.

## 5. Cara Menjalankan Pengujian

- **PHPUnit (di dalam container Docker):**
  ```bash
  docker compose exec app php artisan test
  ```
- **Playwright (End-to-End Test terhadap aplikasi Docker di port `8000`):**
  Pastikan container Docker sedang berjalan (`docker compose up -d`) dan browser Chromium Playwright sudah terpasang di host (`npx playwright install chromium`), lalu jalankan:
  ```bash
  npm run test:e2e
  ```
