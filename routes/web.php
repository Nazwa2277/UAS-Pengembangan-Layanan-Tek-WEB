<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\TransaksiController;

use App\Http\Controllers\ShopController;

// Public Shop Routes
Route::get('/', [ShopController::class, 'index'])->name('shop.index');
Route::get('/produk/{id}', [ShopController::class, 'show'])->name('shop.show');

// Cart Routes (require login)
Route::prefix('cart')->middleware('auth')->group(function () {
    Route::get('/', [ShopController::class, 'viewCart'])->name('cart.index');
    Route::post('/add/{id}', [ShopController::class, 'addToCart'])->name('cart.add');
    Route::post('/remove/{id}', [ShopController::class, 'removeFromCart'])->name('cart.remove');
    Route::post('/update/{id}', [ShopController::class, 'updateCart'])->name('cart.update');
});

// Checkout Routes (require login)
Route::middleware('auth')->group(function () {
    Route::get('/checkout', [ShopController::class, 'checkout'])->name('checkout.index');
    Route::post('/checkout', [ShopController::class, 'processCheckout'])->name('checkout.process');
    Route::get('/checkout/success/{id}', [ShopController::class, 'success'])->name('checkout.success');
});

// Auth Routes (guest only)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Logout (authenticated only)
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Protected Admin Routes (require login)
Route::middleware('auth')->prefix('admin')->group(function () {
    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Laporan Transaksi
    Route::get('transaksi/laporan', [TransaksiController::class, 'laporan'])->name('transaksi.laporan');

    // Resource Routes for CRUD operations
    Route::resource('kategori', KategoriController::class);
    Route::resource('produk', ProdukController::class);
    Route::resource('supplier', SupplierController::class);
    Route::resource('transaksi', TransaksiController::class);
    Route::get('transaksi-laporan', [TransaksiController::class, 'laporan'])->name('transaksi.laporan');
    Route::get('transaksi-pdf', [TransaksiController::class, 'cetakPdf'])->name('transaksi.pdf');
});
