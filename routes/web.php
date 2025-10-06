<?php

use Illuminate\Support\Facades\Route;

// Route utama
Route::get('/', function () {
    return redirect('/dashboard');
});

// Route dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
});

Route::get('/siswa', function () {
    return view('siswa.index');
});

Route::get('/absensi', function () {
    return view('absensi.index');
});

Route::get('/laporan', function () {
    return view('laporan.index');
});
