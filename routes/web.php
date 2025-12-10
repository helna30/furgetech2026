<?php

use Illuminate\Support\Facades\Route;

// 1. HALAMAN UTAMA — LANDING PAGE MIRIP DICODING (WAJIB DI ATAS!)
Route::get('/', function () {
    return view('landing');   // ← pastikan file resources/views/landing.blade.php masih ada
})->name('home');

// 2. Auth routes dari Breeze (login, register, dll)
require __DIR__.'/auth.php';

// 3. Admin Dashboard (hanya untuk admin)
Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');   // ← file Tabler.io yang sudah cantik
    })->name('admin.dashboard');
});

// 4. Dashboard user biasa (opsional, Breeze otomatis bikin)
Route::get('/dashboard', function () {
    return redirect('/admin/dashboard'); // atau return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');
