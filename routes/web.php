<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProdukController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\StokController;
use App\Http\Controllers\Admin\TransaksiController;
use App\Http\Controllers\Admin\PesananController;
use App\Http\Controllers\Admin\LaporanController;

// Halaman Publik (Pengunjung tanpa login: Beranda/Profil UMKM & Katalog)
Route::get('/', [PublicController::class, 'beranda'])->name('beranda');
Route::get('/katalog', [PublicController::class, 'katalog'])->name('katalog');
Route::get('/katalog/{id_produk}', [PublicController::class, 'detailProduk'])->name('katalog.detail');

// Login
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');

// Dashboard Kasir
Route::get('/kasir/dashboard', function () {
    return 'Halaman Kasir';
})->middleware(['auth', 'role:kasir'])->name('kasir.dashboard');

// Semua halaman Admin harus login dan ber-role admin
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Produk
        Route::get('/produk', [ProdukController::class, 'index'])->name('produk.index');
        Route::post('/produk/simpan', [ProdukController::class, 'store'])->name('produk.store');
        Route::put('/produk/{id}', [ProdukController::class, 'update'])->name('produk.update');
        Route::delete('/produk/{id}', [ProdukController::class, 'destroy'])->name('produk.destroy');

        // Kategori
        Route::get('/kategori', [KategoriController::class, 'index'])->name('kategori.index');
        Route::post('/kategori/simpan', [KategoriController::class, 'store'])->name('kategori.store');
        Route::put('/kategori/{id}', [KategoriController::class, 'update'])->name('kategori.update');
        Route::delete('/kategori/{id}', [KategoriController::class, 'destroy'])->name('kategori.destroy');

        // Stok
        Route::get('/stok', [StokController::class, 'index'])->name('stok.index');
        Route::post('/stok/masuk', [StokController::class, 'store'])->name('stok.store');

        // Transaksi -> URL: /admin/transaksi, Nama route: admin.transaksi.index
        Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');

        // Pesanan
        Route::get('/pesanan', [PesananController::class, 'index'])
            ->name('pesanan.index');

        Route::put('/pesanan/{id}/status', [PesananController::class, 'updateStatus'])
            ->name('pesanan.updateStatus');

        // Laporan
        Route::get('/laporan', [LaporanController::class, 'index'])
            ->name('laporan.index');
    });

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');