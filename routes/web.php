
<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Hanya untuk tamu (belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'store'])
        ->name('login.store');
});

// Hanya untuk pengguna yang sudah login
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])
        ->name('logout');

    Route::get('/', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::put('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])
        ->name('profile.password');

    // Master data
    Route::resource('categories', CategoryController::class)
        ->except('show');

    Route::resource('products', ProductController::class)
        ->except('show');

    Route::resource('customers', CustomerController::class)
        ->except('show');

    // Transaksi penjualan (Pertemuan 3)
    Route::get('/sales/{sale}/print', [SaleController::class, 'print'])
        ->name('sales.print');

    Route::patch('/sales/{sale}/pay', [SaleController::class, 'pay'])
        ->name('sales.pay');

    Route::patch('/sales/{sale}/cancel', [SaleController::class, 'cancel'])
        ->name('sales.cancel');

    Route::resource('sales', SaleController::class)
        ->only(['index', 'create', 'store', 'show']);

    // Hanya admin
    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class)
            ->except(['show', 'destroy']);
    });
});
