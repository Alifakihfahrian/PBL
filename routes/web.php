<?php

use Illuminate\Support\Facades\Route;

// 1. Rute untuk Halaman Home (/)
Route::get('/', function () {
    return view('home'); 
});

// 2. Rute untuk Halaman Tentang Kami
Route::get('/tentang', function () {
    return view('tentang');
});

// 3. Rute untuk Halaman Layanan
Route::get('/layanan', function () {
    return view('layanan');
});

// 4. Rute untuk Halaman Portfolio (Opsional, boleh ditambah/tidak)
Route::get('/portfolio', function () {
    return view('portfolio');
});

// 5. Rute untuk Halaman Kontak
Route::get('/kontak', function () {
    return view('kontak');
});