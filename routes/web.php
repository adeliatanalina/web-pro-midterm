<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SellerController;

// HOME
Route::get('/', fn() => view('home'))->name('home');

// AUTH (pakai nama method yang ADA di AuthController)
Route::get('/login',    [AuthController::class, 'showLogin'])->name('login');
Route::post('/login',   [AuthController::class, 'login'])->name('login.submit');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register',[AuthController::class, 'register'])->name('register.submit');
Route::post('/logout',  [AuthController::class, 'logout'])->name('logout');

// CART contoh
Route::get('/cart', function () {
    if (!auth()->check()) return redirect()->route('login')->with('info','Please login to view your cart.');
    return 'Cart page (placeholder)';
})->name('cart');

// SELLER (middleware 'seller' sudah kamu daftarkan di app/Http/Kernel.php)


// ... (route home, auth, cart tetap seperti sebelumnya) ...

// ========= SELLER AREA =========
// Pakai FQCN middleware: \App\Http\Middleware\EnsureSeller::class
Route::middleware([\App\Http\Middleware\EnsureSeller::class])->group(function () {
    Route::get('/seller',                  [SellerController::class, 'dashboard'])->name('seller.dashboard');
    Route::post('/seller/products',        [SellerController::class, 'storeProduct'])->name('seller.products.store');
    Route::delete('/seller/products/{id}', [SellerController::class, 'destroyProduct'])->name('seller.products.destroy');
    Route::get('/seller/orders',           [SellerController::class, 'orders'])->name('seller.orders');
});



