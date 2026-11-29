<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LoanController;

Auth::routes();

Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Data buku
    Route::resource('books', BookController::class);

    // Data kategori
    Route::resource('categories', CategoryController::class);

    // Data anggota
    Route::resource('members', MemberController::class);

    // Transaksi peminjaman
    Route::resource('loans', LoanController::class)->only([
        'index',
        'create',
        'store',
        'show'
    ]);

    // Pengembalian buku
    Route::post('/loans/{loan}/details/{detail}/return', [
        LoanController::class,
        'returnBook'
    ])->name('loans.return');

    // Khusus admin
    Route::middleware(['admin'])->group(function () {
        Route::resource('users', UserController::class);
    });
});
