# Data Requirements Document (DRD)

> **Status:** Kerangka Fase Scaffold (Tanpa tabel bisnis)

## 1. Standar Penamaan Database
- **DBMS Utama:** MySQL (`utf8mb4_unicode_ci`).
- **Nama Tabel:** `snake_case` dan bentuk jamak/plural secara konsisten.
- **Nama Kolom:** `snake_case` (contoh: `created_at`, `user_id`).
- **Primary Key:** `id` (`BIGINT UNSIGNED AUTO_INCREMENT`).
- **Foreign Key:** `<singular_table>_id` dengan constraint `constrained()->cascadeOnDelete()` atau sesuai aturan domain yang disepakati.

## 2. Tabel Sistem Bawaan Framework (Fase Scaffold)
Hanya migrasi sistem bawaan Laravel yang ada pada fase scaffold:
1. `0001_01_01_000000_create_users_table.php` (`users`, `password_reset_tokens`, `sessions`)
2. `0001_01_01_000001_create_cache_table.php` (`cache`, `cache_locks`)
3. `0001_01_01_000002_create_jobs_table.php` (`jobs`, `job_batches`, `failed_jobs`)

## 3. Kamus Data Bisnis (Diisi pada Fase Berikutnya)
Tabel dan kolom domain bisnis harus didefinisikan dan disetujui di bagian ini sebelum menjalankan `php artisan make:migration`.
