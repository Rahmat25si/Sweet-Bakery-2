<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\QuestionController;

// Halaman Pelanggan (Front-End)
Route::get('/', [HomeController::class, 'index'])->name('beranda');
Route::get('/home', [HomeController::class, 'index'])->name('home');
Route::get('/menu', [HomeController::class, 'menu'])->name('menu');

// Proses Pemesanan
Route::post('/question/store', [QuestionController::class, 'store'])->name('question.store');

// Halaman Admin Sweet Bakery
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/pesanan', [AdminController::class, 'pesanan'])->name('pesanan');
});

// Halaman CRUD dari Modul
Route::resource('pelanggan', PelangganController::class);
Route::resource('user', UserController::class);

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/pesanan', [AdminController::class, 'pesanan'])->name('pesanan');

    // Tambahkan 4 baris rute Manajemen Menu berikut:
    Route::get('/menu', [AdminController::class, 'menu'])->name('menu');
    Route::post('/menu', [AdminController::class, 'storeMenu'])->name('menu.store');
    Route::put('/menu/{id}', [AdminController::class, 'updateMenu'])->name('menu.update');
    Route::delete('/menu/{id}', [AdminController::class, 'destroyMenu'])->name('menu.destroy');
});



use App\Http\Controllers\AuthController;

// Rute Autentikasi Login & Logout
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Proteksi halaman Admin dengan middleware auth
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/menu', [AdminController::class, 'menu'])->name('menu');
    Route::post('/menu', [AdminController::class, 'storeMenu'])->name('menu.store');
    Route::put('/menu/{id}', [AdminController::class, 'updateMenu'])->name('menu.update');
    Route::delete('/menu/{id}', [AdminController::class, 'destroyMenu'])->name('menu.destroy');
    Route::get('/pesanan', [AdminController::class, 'pesanan'])->name('pesanan');
});

Route::middleware('auth')->group(function () {
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/menu', [AdminController::class, 'menu'])->name('menu');
        Route::post('/menu', [AdminController::class, 'storeMenu'])->name('menu.store');
        Route::put('/menu/{id}', [AdminController::class, 'updateMenu'])->name('menu.update');
        Route::delete('/menu/{id}', [AdminController::class, 'destroyMenu'])->name('menu.destroy');
        Route::get('/pesanan', [AdminController::class, 'pesanan'])->name('pesanan');
    });

    // Pindahkan juga rute pelanggan & user yang sudah ada di routes/web.php ke dalam blok ini:
    Route::resource('pelanggan', PelangganController::class);
    Route::resource('user', UserController::class);
});
