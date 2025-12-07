<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TransactionController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware(['api_auth', 'admin'])->group(function () {
    Route::resource('products', ProductController::class);
});

Route::middleware(['api_auth'])->group(function () {
    Route::get('/transaksi/create/{id}', [TransactionController::class, 'create'])->name('transaksi.create');
    Route::post('/transaksi/store', [TransactionController::class, 'store'])->name('transaksi.store');
    Route::get('/transaksi', [TransactionController::class, 'index'])->name('transaction.index');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['api_auth'])
    ->name('dashboard');

Route::middleware('api_auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
