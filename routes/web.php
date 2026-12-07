<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\QuestionController;
use App\Http\Middleware\EnsureIsAdmin;

// 1. HALAMAN PELANGGAN / PUBLIK
Route::get('/', [HomeController::class, 'index'])->name('beranda');
Route::get('/home', [HomeController::class, 'index'])->name('home');
Route::get('/menu', [HomeController::class, 'menu'])->name('menu');
Route::post('/question/store', [QuestionController::class, 'store'])->name('question.store');

// 2. AUTENTIKASI (LOGIN & LOGOUT)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// 3. HALAMAN KHUSUS ADMIN
Route::middleware(['auth', EnsureIsAdmin::class])->group(function () {
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/pesanan', [AdminController::class, 'pesanan'])->name('pesanan');

        Route::get('/menu', [AdminController::class, 'menu'])->name('menu');
        Route::post('/menu', [AdminController::class, 'storeMenu'])->name('menu.store');
        Route::put('/menu/{id}', [AdminController::class, 'updateMenu'])->name('menu.update');
        Route::delete('/menu/{id}', [AdminController::class, 'destroyMenu'])->name('menu.destroy');
    });

    Route::resource('pelanggan', PelangganController::class);
    Route::resource('user', UserController::class);
});
