# AGENTS.md — Aturan Permanen Proyek (CodeBugs Student Edition)

Dokumen ini adalah kontrak aturan permanen untuk seluruh AI Agent dan pengembang pada proyek Laravel **CodeBugs Student Edition**. Utamakan kesederhanaan, konsistensi, keamanan, dan kemudahan dipahami oleh siswa pemula.

## 1. Standar Teknologi Wajib

- **Backend:** Laravel MVC Monolith (PHP 8.3+, Eloquent ORM).
- **Database:** MySQL (konfigurasi standar di `.env.example`; SQLite in-memory diizinkan khusus PHPUnit).
- **Frontend:** Laravel Blade, Bootstrap 5, CSS standar (`resources/css/app.css`), Vanilla JavaScript (`resources/js/app.js`).
- **Otorisasi (Fase Backend):** `spatie/laravel-permission`.
- **Pengujian:** PHPUnit (`tests/Unit`, `tests/Feature`), Playwright (`tests/E2E`), dan Browser MCP (pemeriksaan visual, console error, dan network).

## 2. Skill & MCP Ekosistem CodeBugs

1. **Ponytail:** Jaga kode tetap sederhana, tulis perubahan terkecil yang menyelesaikan masalah, dan hindari *overengineering*.
2. **Superpowers:** Gunakan alur *brainstorming &rarr; planning &rarr; debugging &rarr; verification* berbasis bukti aktual.
3. **Laravel Boost:** Gunakan untuk konteks dan dokumentasi Laravel (`php artisan boost:mcp`), namun aturan arsitektur pada dokumen ini selalu menang apabila terdapat perbedaan rekomendasi.
4. **FigCraft MCP:** Gunakan untuk membaca desain UI/UX dan mengekstrak aset ke `public/assets/`.
5. **Playwright & Browser MCP:** Gunakan untuk pengujian E2E otomatis serta verifikasi visual, console browser, dan network request.

## 3. Larangan Arsitektur (Mutlak)

Dilarang menggunakan atau menambahkan:

- Tailwind CSS.
- React, Vue, atau Inertia.
- Service Layer atau Action Class tambahan.
- Repository Pattern atau Custom Design Pattern yang tidak diperlukan.
- Blade Components (`<x-...>` atau `app/View/Components`).
- Form Request terpisah (`app/Http/Requests`) — lakukan validasi sederhana langsung menggunakan `$request->validate([...])` di Controller.
- Microservices atau API terpisah tanpa kebutuhan eksplisit yang disetujui.
- Library/package tambahan tanpa persetujuan pengguna.

## 4. Standar Penamaan

- **Controller:** `PascalCase` (contoh: `BukuController.php`).
- **Model:** `PascalCase` tunggal/singular (contoh: `Buku.php`).
- **Tabel Database:** `snake_case` jamak/plural secara konsisten.
- **Kolom Database:** `snake_case`.
- **Method Controller/Model:** `camelCase`.
- **Route URL:** `kebab-case`.
- **File Blade:** `snake_case` atau nama standar CRUD (`index.blade.php`, `create.blade.php`, `edit.blade.php`, `show.blade.php`).
- Gunakan satu bahasa penamaan secara konsisten sesuai domain bisnis yang disepakati.

## 5. Standar Layout Blade

- Gunakan direktif standar: `@extends`, `@section`, `@yield`, `@include`, `@foreach`, dan `@if`.
- Pisahkan layout utama (`resources/views/layouts/app.blade.php`) serta bagian `navbar`, `sidebar`, dan `footer` di `resources/views/partials/` menggunakan `@include`.
- Jangan mengulang struktur HTML penuh (`<!DOCTYPE html>`) di setiap halaman.

## 6. Aturan Memory, Keamanan, dan Eksekusi Agent

- Direktori `/memory/` digunakan untuk mencatat konteks (`CONTEXT.md`), aturan (`RULES.md`), keputusan (`DECISIONS.md`), progres (`PROGRESS.md`), dan `checkpoints/`. Direktori ini diabaikan oleh Git (`/memory/` di `.gitignore`).
- **Keamanan:** Dilarang keras menyimpan password, API key, `APP_KEY`, token, atau informasi sensitif di `memory/` maupun `docs/`.
- **Disiplin Agent:**
  - Jangan mengarang aturan bisnis atau membuat fitur/folder fitur yang belum disetujui.
  - Jangan mengubah dokumen kontrak di `docs/` atau menghapus file tanpa izin.
  - Jangan melakukan `git commit`, `git push`, atau deployment tanpa izin eksplisit.
  - Jangan pernah mengklaim pengujian berhasil sebelum menjalankan perintah uji dan membaca hasil aktualnya.
  - Selalu jelaskan kode menggunakan bahasa yang sederhana dan mudah dipahami siswa pemula.
