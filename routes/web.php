<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProdukController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\StokController;

// Login
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

// Dashboard Kasir sementara
Route::get('/kasir/dashboard', function () {
    return 'Halaman Kasir';
})->middleware('auth')->name('kasir.dashboard');

// Semua halaman Admin harus login

Route::middleware('auth')
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/produk', [ProdukController::class, 'index'])
            ->name('produk.index');

        Route::post('/produk/simpan', [ProdukController::class, 'store'])
            ->name('produk.store');
            
            
    });
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/produk', [ProdukController::class, 'index'])->name('produk.index');
    Route::post('/produk/simpan', [ProdukController::class, 'store'])->name('produk.store');
    Route::put('/produk/{id}', [ProdukController::class, 'update'])->name('produk.update');
    Route::delete('/produk/{id}', [ProdukController::class, 'destroy'])->name('produk.destroy');


// Kategori
Route::get('/kategori', [KategoriController::class, 'index'])
    ->name('kategori.index');

Route::post('/kategori/simpan', [KategoriController::class, 'store'])
    ->name('kategori.store');

Route::put('/kategori/{id}', [KategoriController::class, 'update'])
    ->name('kategori.update');

Route::delete('/kategori/{id}', [KategoriController::class, 'destroy'])
    ->name('kategori.destroy');


Route::get('/stok', [StokController::class, 'index'])
    ->name('stok.index');

Route::post('/stok/masuk', [StokController::class, 'store'])
    ->name('stok.store');

});


// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');
