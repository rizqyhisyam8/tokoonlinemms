<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Pelanggan\CartController;
use App\Http\Controllers\Pelanggan\CatalogController;
use App\Http\Controllers\Pelanggan\OrderController as PelangganOrderController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/', fn () => redirect()->route('login'));
    Route::get('/login', [LoginController::class, 'index'])->name('login');
    Route::post('/login', [LoginController::class, 'handleLogin'])->name('login.post');
    Route::get('/register', [RegisterController::class, 'index'])->name('register');
    Route::post('/register', [RegisterController::class, 'handleRegister'])->name('register.post');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    Route::middleware('role:admin')->group(function () {
        Route::prefix('admin')->as('admin.')->group(function () {
            Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

            Route::prefix('pesanan')->as('pesanan.')->controller(AdminOrderController::class)->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/laporan-pdf', 'cetakLaporan')->name('laporan');
                Route::get('/{order}', 'show')->name('show');
                Route::patch('/{order}/status', 'updateStatus')->name('update-status');
                Route::get('/{order}/invoice-pdf', 'cetakInvoice')->name('invoice');
            });
        });

        Route::prefix('master-data')->as('master-data.')->group(function () {
            Route::prefix('kategori')->as('kategori.')->controller(CategoryController::class)->group(function () {
                Route::get('/', 'index')->name('index');
                Route::post('/', 'store')->name('store');
                Route::delete('/{kategori}', 'destroy')->name('destroy');
            });

            Route::prefix('produk')->as('produk.')->controller(ProductController::class)->group(function () {
                Route::get('/', 'index')->name('index');
                Route::post('/', 'store')->name('store');
                Route::delete('/{produk}', 'destroy')->name('destroy');
            });
        });
    });

    Route::middleware('role:pelanggan')->group(function () {
        Route::get('/katalog', [CatalogController::class, 'index'])->name('katalog.index');

        Route::prefix('pelanggan')->as('pelanggan.')->group(function () {
            Route::prefix('keranjang')->as('keranjang.')->controller(CartController::class)->group(function () {
                Route::get('/', 'index')->name('index');
                Route::post('/', 'store')->name('store');
                Route::patch('/{cart}', 'update')->name('update');
                Route::delete('/{cart}', 'destroy')->name('destroy');
            });

            Route::post('/checkout', [PelangganOrderController::class, 'checkout'])->name('checkout');

            Route::prefix('pesanan')->as('pesanan.')->controller(PelangganOrderController::class)->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/{order}', 'show')->name('show');
                Route::post('/{order}/upload-bukti', 'uploadBukti')->name('upload-bukti');
            });
        });
    });
});
