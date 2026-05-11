<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\TransactionController;

// Auth
Route::get('/',     [AuthController::class, 'loginForm'])->name('login');
Route::post('/login',  [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected routes
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // POS Kasir
    Route::get('/pos',              [PosController::class, 'index'])->name('pos.index');
    Route::get('/pos/products',     [PosController::class, 'getProducts'])->name('pos.products');

    // Transaksi
    Route::post('/transactions',            [TransactionController::class, 'store'])->name('transactions.store');
    Route::get('/transactions',             [TransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transactions/{transaction}', [TransactionController::class, 'show'])->name('transactions.show');
    Route::get('/transactions/{transaction}/receipt', [TransactionController::class, 'receipt'])->name('transactions.receipt');

    // Kategori
    Route::resource('categories', CategoryController::class)->except(['show']);

    // Produk
    Route::resource('products', ProductController::class)->except(['show']);
});
