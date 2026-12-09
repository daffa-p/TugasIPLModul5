<?php

declare(strict_types=1);

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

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
    Route::middleware(['role:admin'])
        ->prefix('admin')
        ->name('admin.')
        ->group(function (): void {
            Route::get('/panel', function () {
                return view('dashboard');
            })->name('panel');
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