<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController; 
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController; 
// 1. Import Controller Order untuk Admin
use App\Http\Controllers\Admin\OrderController; 
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - CS_STORE Admin & User Panel
|--------------------------------------------------------------------------
*/

// 1. Landing Page
Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : view('welcome');
});

// 2. Proteksi Grup Route (Wajib Login)
Route::middleware(['auth', 'verified'])->group(function () {
    
    // DASHBOARD: Bisa diakses Admin dan User Biasa
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // --- FITUR KERANJANG & CHECKOUT (Hanya untuk User) ---
    Route::controller(CartController::class)->group(function () {
        Route::get('/cart', 'index')->name('cart.index');
        Route::post('/cart/add', 'store')->name('cart.add');
        Route::post('/cart/increment/{id}', 'increment')->name('cart.increment');
        Route::post('/cart/decrement/{id}', 'decrement')->name('cart.decrement');
        Route::delete('/cart/delete/{id}', 'destroy')->name('cart.destroy');
        
        // Route Checkout, Pembayaran, & Struk
        Route::post('/cart/checkout', 'checkout')->name('cart.checkout');
        Route::get('/cart/payment/{id}', 'payment')->name('cart.payment');
        Route::get('/cart/receipt/{id}', 'receipt')->name('cart.receipt');

        // --- ROUTE RIWAYAT BELANJA (BARU!) ---
        Route::get('/cart/history', 'history')->name('cart.history'); 
    });

    // --- AREA KHUSUS ADMIN ---
    Route::middleware(['admin'])->group(function () {
        // Resource Produk (CRUD)
        Route::resource('products', ProductController::class);

        // Route Kelola Pesanan Masuk
        Route::get('/admin/orders', [OrderController::class, 'index'])->name('admin.orders.index');
        Route::patch('/admin/orders/{id}/status', [OrderController::class, 'updateStatus'])->name('admin.orders.update');
    });

    // MANAJEMEN PROFIL
    Route::controller(ProfileController::class)->group(function () {
        Route::get('/profile', 'edit')->name('profile.edit');
        Route::patch('/profile', 'update')->name('profile.update');
        Route::delete('/profile', 'destroy')->name('profile.destroy');
    });
});

require __DIR__.'/auth.php';