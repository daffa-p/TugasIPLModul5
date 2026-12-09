<?php

declare(strict_types=1);

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\UserController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth', 'active.user'])->group(function (): void {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Area khusus Admin (Kasir mengakses URL ini otomatis mendapat 403)
    Route::middleware(['auth', 'active.user', 'role:admin'])
        ->prefix('admin')
        ->name('admin.')
        ->group(function (): void {
            Route::get('/panel', function () {
                return view('dashboard');
            })->name('panel');
            Route::resource('users', UserController::class)->except(['show']);
            Route::resource('categories', CategoryController::class)->except(['show']);
            Route::resource('products', ProductController::class)->except(['show']);
            Route::resource('customers', CustomerController::class)->except(['show']);
        });

    // Area transaksi Kasir & Admin (sesuai kebutuhan akses riwayat/kasir)
    Route::middleware(['role:kasir,admin'])
        ->group(function (): void {
            Route::get('/pos/check', function () {
                return view('dashboard');
            })->name('pos.check');
        });
});

require __DIR__.'/auth.php';