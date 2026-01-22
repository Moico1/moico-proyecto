<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\CheckoutController;
use Illuminate\Support\Facades\Route;

// Home y productos públicos
Route::get('/', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');

// Checkout & Factura
Route::get('/checkout/{product}', [CheckoutController::class, 'start'])->name('checkout.start');
Route::post('/checkout/{product}', [CheckoutController::class, 'submit'])->name('checkout.submit');

// Dashboard (post-login)
Route::get('/dashboard', function () {
    $user = auth()->user();
    if ($user && ($user->is_admin ?? false)) {
        return redirect()->route('admin.dashboard');
    }
    return view('dashboard');
})->middleware('auth')->name('dashboard');

// Admin
require __DIR__ . '/admin.php';

// Auth (login/logout)
require __DIR__ . '/auth.php';
