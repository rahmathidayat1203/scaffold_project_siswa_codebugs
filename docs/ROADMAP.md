# Project Roadmap

## Fase 1 — Project Scaffolding (Selesai pada Tahap Ini)
- [x] Audit environment & struktur proyek Laravel yang ada.
- [x] Pembersihan Tailwind CSS dan pemasangan Bootstrap 5, Laravel Boost, Spatie Permission (package), serta Playwright.
- [x] Penyusunan layout dasar Blade (`layouts/app.blade.php` & `partials/`) dan halaman awal.
- [x] Penyusunan aturan permanen `AGENTS.md`, dokumentasi kontrak `docs/`, dan sistem `memory/`.
- [x] Validasi smoke test PHPUnit, Playwright E2E, dan pemeriksaan browser via MCP.

## Fase 2 — Definisi Kontrak Bisnis & Skema Database (Tahap Berikutnya)
- [ ] Menentukan kebutuhan bisnis di `docs/PRD.md`.
- [ ] Merancang skema tabel MySQL di `docs/DRD.md` dan `docs/ERD.md`.
- [ ] Menghubungkan database MySQL aktif dan membuat migration bisnis setelah disetujui.

## Fase 3 — Autentikasi & Hak Akses
- [ ] Menyiapkan halaman login/register di `resources/views/auth/` menggunakan MVC standar.
- [ ] Mengaktifkan konfigurasi dan migration `spatie/laravel-permission` sesuai kebutuhan peran pengguna.

## Fase 4 — Implementasi Fitur CRUD MVC
- [ ] Membuat Model, Controller (dengan validasi langsung), Route (`kebab-case`), dan View Blade untuk setiap fitur yang disetujui.

## Fase 5 — Pengujian Menyeluruh & Finalisasi
- [ ] Melengkapi pengujian Feature PHPUnit dan skenario End-to-End Playwright untuk seluruh alur pengguna.
