# Design Specification (DESIGN_SPEC)

## 1. Prinsip Antarmuka
- Bersih, responsif, dan mudah dipahami siswa pemula.
- Menggunakan komponen standar **Bootstrap 5** (`navbar`, `nav-pills`, `card`, `table`, `badge`, `btn`, `alert`, `row`/`col-*`) tanpa modifikasi rumit.
- Menggunakan CSS standar secukupnya di `resources/css/app.css` untuk tata letak kerangka (`sidebar` + area konten utama).

## 2. Struktur Layout Blade
Seluruh halaman mewarisi `resources/views/layouts/app.blade.php`:
- `partials/navbar.blade.php` — Bilah navigasi atas dan tombol pembuka menu pada layar kecil.
- `partials/sidebar.blade.php` — Navigasi samping kiri (`240px` pada desktop, dapat dibuka-tutup pada layar mobile melalui Vanilla JS).
- `@yield('content')` — Kontainer utama tempat setiap halaman merender kontennya melalui `@section('content')`.
- `partials/footer.blade.php` — Kaki halaman aplikasi.

## 3. Alur Desain dengan FigCraft MCP
Apabila tersedia file desain `.figcraft` pada fase fitur:
1. Baca struktur frame, tipografi, dan warna melalui **FigCraft MCP**.
2. Ekstrak gambar ke `public/assets/images/` dan ikon ke `public/assets/icons/`.
3. Terjemahkan tata letak ke kelas grid & utilitas standar Bootstrap 5 di dalam file Blade (tanpa Blade Components dan tanpa Tailwind CSS).
