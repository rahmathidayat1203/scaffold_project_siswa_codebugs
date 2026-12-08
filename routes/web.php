<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes — Fase Scaffold (CodeBugs Student Edition)
|--------------------------------------------------------------------------
| Hanya berisi route halaman awal untuk memverifikasi layout dasar.
| Route fitur bisnis akan ditambahkan pada fase pengembangan berikutnya.
*/

Route::get('/', function () {
    return view('welcome');
})->name('beranda');

Route::get('/dashboard', function () {
    return view('dashboard.index');
})->name('dashboard');
