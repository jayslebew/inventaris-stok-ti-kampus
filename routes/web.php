<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\StockTransactionController;
use App\Http\Controllers\SupplierController;
use Illuminate\Support\Facades\Route;

// Autentikasi (Guest)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
});

// Area Terproteksi (Wajib Login — Admin & User)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard Utama
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Modul 1: Supplier / Vendor TI (Read & Detail semua role, Create/Edit/Delete khusus Admin)
    Route::get('/suppliers', [SupplierController::class, 'index'])->name('suppliers.index');
    Route::middleware('role:admin')->group(function () {
        Route::get('/suppliers/create', [SupplierController::class, 'create'])->name('suppliers.create');
        Route::post('/suppliers', [SupplierController::class, 'store'])->name('suppliers.store');
        Route::get('/suppliers/{supplier}/edit', [SupplierController::class, 'edit'])->name('suppliers.edit');
        Route::put('/suppliers/{supplier}', [SupplierController::class, 'update'])->name('suppliers.update');
        Route::delete('/suppliers/{supplier}', [SupplierController::class, 'destroy'])->name('suppliers.destroy');
    });
    Route::get('/suppliers/{supplier}', [SupplierController::class, 'show'])
        ->whereNumber('supplier')
        ->name('suppliers.show');

    // Modul 2: Barang & Stok Infrastruktur TI (Read & Detail semua role, Create/Edit/Delete khusus Admin)
    Route::get('/items', [ItemController::class, 'index'])->name('items.index');
    Route::middleware('role:admin')->group(function () {
        Route::get('/items/create', [ItemController::class, 'create'])->name('items.create');
        Route::post('/items', [ItemController::class, 'store'])->name('items.store');
        Route::get('/items/{item}/edit', [ItemController::class, 'edit'])->name('items.edit');
        Route::put('/items/{item}', [ItemController::class, 'update'])->name('items.update');
        Route::delete('/items/{item}', [ItemController::class, 'destroy'])->name('items.destroy');
    });
    Route::get('/items/{item}', [ItemController::class, 'show'])
        ->whereNumber('item')
        ->name('items.show');

    // Modul 3: Transaksi Barang Masuk & Keluar (Read & Detail semua role, CRUD dengan RBAC)
    Route::get('/transactions', [StockTransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transactions/create', [StockTransactionController::class, 'create'])->name('transactions.create');
    Route::post('/transactions', [StockTransactionController::class, 'store'])->name('transactions.store');
    Route::get('/transactions/{transaction}', [StockTransactionController::class, 'show'])
        ->whereNumber('transaction')
        ->name('transactions.show');
    Route::get('/transactions/{transaction}/edit', [StockTransactionController::class, 'edit'])->name('transactions.edit');
    Route::put('/transactions/{transaction}', [StockTransactionController::class, 'update'])->name('transactions.update');
    Route::delete('/transactions/{transaction}', [StockTransactionController::class, 'destroy'])->name('transactions.destroy');
});