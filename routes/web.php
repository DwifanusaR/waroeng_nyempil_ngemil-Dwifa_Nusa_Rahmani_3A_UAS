<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MakananController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\TransaksiController;
use App\Http\Controllers\Admin\PenggunaController;

// ==========================================
// HALAMAN PENGUNJUNG
// ==========================================

Route::get('/', [HomeController::class, 'beranda'])
    ->name('user.beranda');

Route::get('/katalog-makanan', [HomeController::class, 'katalogMakanan'])
    ->name('user.katalog-makanan');


// ==========================================
// KERANJANG BELANJA
// ==========================================

Route::get('/keranjang', [CartController::class, 'index'])
    ->name('user.keranjang.index');

Route::post('/keranjang/{menu}', [CartController::class, 'store'])
    ->name('user.keranjang.store');

Route::patch('/keranjang/{menu}', [CartController::class, 'update'])
    ->name('user.keranjang.update');

Route::delete('/keranjang/{menu}', [CartController::class, 'destroy'])
    ->name('user.keranjang.destroy');


// ==========================================
// CHECKOUT
// ==========================================

Route::middleware('auth')->group(function () {

    Route::get('/checkout', [CheckoutController::class, 'index'])
        ->name('user.checkout.index');

    Route::post('/checkout', [CheckoutController::class, 'store'])
        ->name('user.checkout.store');

});


// ==========================================
// PENGARAH SETELAH LOGIN
// ==========================================

Route::get('/dashboard', function () {

    if (Auth::user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('user.beranda');

})->middleware('auth')->name('dashboard');


// ==========================================
// PROFIL PENGGUNA
// ==========================================

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});


// ==========================================
// HALAMAN ADMIN
// ==========================================

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {

        // DASHBOARD
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // DATA MAKANAN
        Route::resource('data-makanan', MakananController::class)
            ->parameters(['data-makanan' => 'menu']);

        // DATA KATEGORI
        Route::resource('kategori', KategoriController::class)
            ->except('show');

        // ==========================================
        // TRANSAKSI
        // ==========================================

        Route::get('/transaksi', [TransaksiController::class, 'index'])
            ->name('transaksi.index');

        Route::get('/transaksi/{transaksi}', [TransaksiController::class, 'show'])
            ->name('transaksi.show');

        Route::patch('/transaksi/{transaksi}', [TransaksiController::class, 'update'])
            ->name('transaksi.update');

        // ==========================================
        // DATA PENGGUNA
        // ==========================================

        Route::get('/pengguna', [PenggunaController::class, 'index'])
            ->name('pengguna.index');
    });
       

// ==========================================
// ROUTE AUTHENTICATION BREEZE
// ==========================================

require __DIR__.'/auth.php';
