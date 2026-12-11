<?php

use App\Http\Controllers\Web\AdminDashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\MenuController;
use App\Http\Controllers\Web\AdminAuthController;
use App\Http\Controllers\Web\AdminDailyMenuController;

Route::get('/', function () {
    return redirect('/menu');
});

Route::get('/menu', [MenuController::class, 'index'])->name('customer.menu');

// Route Auth Admin
Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');

Route::middleware('auth')->group(function () {
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');
});

Route::get('/admin/daily-menus', [
    AdminDailyMenuController::class,
    'index'
])->name('admin.daily-menus.index');

Route::post('/admin/daily-menus', [
    AdminDailyMenuController::class,
    'store'
])->name('admin.daily-menus.store');