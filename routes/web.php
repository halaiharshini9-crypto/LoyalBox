<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\QrCodeController;
use App\Http\Controllers\RewardController;

Route::get('/', fn () => auth()->check() ? redirect()->route('dashboard') : view('welcome'))->name('home');
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/scan', [QrCodeController::class, 'showScan'])->name('scan');
    Route::post('/scan', [QrCodeController::class, 'redeem'])->middleware('throttle:10,1')->name('scan.redeem');
    Route::get('/rewards', [RewardController::class, 'index'])->name('rewards');
    Route::post('/rewards/{reward}/redeem', [RewardController::class, 'redeem'])->name('rewards.redeem');
    Route::get('/history', [RewardController::class, 'history'])->name('history');

    Route::middleware('can:manage-system')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/products', [ProductController::class, 'index'])->name('products');
        Route::post('/products', [ProductController::class, 'store'])->name('products.store');
        Route::post('/products/{product}/codes', [QrCodeController::class, 'generate'])->name('codes.generate');
        Route::get('/codes', [QrCodeController::class, 'index'])->name('codes');
        Route::get('/customers', [DashboardController::class, 'customers'])->name('customers');
    });
});
