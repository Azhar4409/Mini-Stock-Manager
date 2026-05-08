<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ItemController;
use Illuminate\Support\Facades\Route;

// Halaman Utama - Bebas Akses
Route::get('/', function () {
    return view('welcome');
});

// Grup Fitur - Harus Login
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Dashboard mengambil data dari ItemController
    Route::get('/dashboard', [ItemController::class, 'dashboard'])->name('dashboard');

    // CRUD Stok Barang
    Route::resource('items', ItemController::class);

    // Profile Management
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';