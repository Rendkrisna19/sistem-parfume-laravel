<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Admin\KatalogController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CategoryController;


/*
|--------------------------------------------------------------------------
| Public & Guest Routes
|--------------------------------------------------------------------------
*/

// Landing Page & Katalog Utama (Bisa diakses tanpa login)
Route::get('/', [KatalogController::class, 'index'])->name('katalog.index');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);

    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

Route::post('/midtrans/callback', [App\Http\Controllers\Admin\KatalogController::class, 'callback'])->name('midtrans.callback');
Route::post('/orders/{id}/update-status-local', [App\Http\Controllers\Admin\KatalogController::class, 'updateStatusLocal'])->name('orders.update_local');

/*
|--------------------------------------------------------------------------
| Authenticated Routes (Harus Login)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    /* --- Customer Routes --- */
    Route::get('/cart', [KatalogController::class, 'cart'])->name('cart');
    Route::get('/checkout', [KatalogController::class, 'checkout'])->name('checkout');
    Route::get('/profile', [KatalogController::class, 'profile'])->name('profile');
    Route::get('/orders', [KatalogController::class, 'orders'])->name('orders.index');
    Route::post('/checkout', [KatalogController::class, 'processCheckout'])->name('checkout.process');
    Route::get('/orders/{id}', [KatalogController::class, 'showOrder'])->name('orders.show'); // Untuk halaman bayar

    /* --- Admin Routes --- */
    // Kita gunakan prefix 'admin' agar URL menjadi /admin/products, /admin/transactions, dll.
    Route::prefix('admin')->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
        // Dashboard Admin
        Route::get('/', function () {
            return view('admin.index');
        })->name('admin.index');
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');

        // Manajemen Produk
        Route::controller(ProductController::class)->group(function () {
            Route::get('/products', 'index')->name('products.index');
            Route::post('/products', 'store')->name('products.store');
            Route::put('/products/{id}', 'update')->name('products.update');
            Route::delete('/products/{id}', 'destroy')->name('products.destroy');
        });

        Route::resource('categories', App\Http\Controllers\Admin\CategoryController::class)->except(['create', 'show', 'edit']);
        Route::get('/', [DashboardController::class, 'index'])->name('admin.index');

        // Manajemen Transaksi
        Route::controller(TransactionController::class)->group(function () {
            Route::get('/transactions', 'index')->name('transactions.index');
            Route::put('/transactions/{id}/status', 'updateStatus')->name('transactions.update_status');
        });
    });
});
