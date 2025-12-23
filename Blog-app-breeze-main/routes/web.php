<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

// 🔹 Halaman utama: tampilkan daftar posting tanpa login
Route::get('/', [PostController::class, 'index'])->name('posts.index');

// 🔹 CRUD post: hanya boleh dilakukan oleh user login
Route::resource('posts', PostController::class)->except(['index'])->middleware('auth');

// 🔹 Dashboard (hanya untuk user yang login & terverifikasi)
Route::get('/dashboard', [PostController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// 🔹 Profil user
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
