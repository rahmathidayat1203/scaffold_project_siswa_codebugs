# Test Plan

## 1. Strategi Pengujian Tiga Lapis
1. **PHPUnit (`tests/Unit` & `tests/Feature`):**
   - Menguji logika unit serta HTTP response route, status code, dan elemen teks pada halaman Blade.
   - Perintah: `php artisan test`
2. **Playwright E2E (`tests/E2E`):**
   - Menguji aplikasi secara nyata pada browser headless/headed (navigasi halaman, pemuatan CSS/JS Bootstrap 5, ketiadaan console error).
   - Perintah: `npm run test:e2e`
3. **Browser MCP / Playwright MCP:**
   - Pemeriksaan visual langsung (screenshot), pemantauan `console` browser (memastikan 0 error), dan pemeriksaan status jaringan (`network` asset `200 OK`).

## 2. Cakupan Smoke Test Fase Scaffold
- `GET /` mengembalikan status `200` dan menampilkan judul fondasi proyek.
- `GET /dashboard` mengembalikan status `200` dan menampilkan ringkasan dashboard awal.
- Aset CSS dan JS Bootstrap hasil build Vite termuat dengan status `200` tanpa error di console browser.
- Interaksi navigasi dari Beranda ke Dashboard Awal berjalan lancar di Playwright E2E.
