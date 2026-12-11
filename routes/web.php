<?php

use App\Http\Controllers\Web\AdminAuthController;
use App\Http\Controllers\Web\AdminDailyMenuController;
use App\Http\Controllers\Web\AdminDashboardController;
use App\Http\Controllers\Web\AdminInventoryController;
use App\Http\Controllers\Web\AdminMachineController;
use App\Http\Controllers\Web\AdminTelemetryController;
use App\Http\Controllers\Web\AdminTransactionController;
use App\Http\Controllers\Web\MenuController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/menu');
});

Route::get('/menu', [MenuController::class, 'index'])
    ->name('customer.menu');

// Login dan autentikasi admin
Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])
    ->name('admin.login');

Route::post('/admin/login', [AdminAuthController::class, 'login'])
    ->name('admin.login.submit');

Route::middleware('auth')->group(function () {
    // Dashboard dan logout
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
        ->name('admin.dashboard');

    Route::post('/admin/logout', [AdminAuthController::class, 'logout'])
        ->name('admin.logout');

    // Pengelolaan mesin
    Route::get('/admin/machines', [AdminMachineController::class, 'index'])
        ->name('admin.machines.index');

    Route::post('/admin/machines', [AdminMachineController::class, 'store'])
        ->name('admin.machines.store');

    Route::get('/admin/machines/{machine}', [AdminMachineController::class, 'show'])
        ->name('admin.machines.show');

    Route::put('/admin/machines/{machine}', [AdminMachineController::class, 'update'])
        ->name('admin.machines.update');

    Route::patch('/admin/machines/{machine}/status', [AdminMachineController::class, 'updateStatus'])
        ->name('admin.machines.status');

    // Slot mesin
    Route::post('/admin/machines/{machine}/slots', [AdminMachineController::class, 'storeSlot'])
        ->name('admin.machines.slots.store');

    Route::put('/admin/machines/{machine}/slots/{slot}', [AdminMachineController::class, 'updateSlot'])
        ->name('admin.machines.slots.update');

    Route::delete('/admin/machines/{machine}/slots/{slot}', [AdminMachineController::class, 'destroySlot'])
        ->name('admin.machines.slots.destroy');

    // Stok makanan
    Route::get('/admin/menu-stock', [AdminInventoryController::class, 'index'])
        ->name('admin.menu-stock');

    Route::post('/admin/menu-stock/{inventory}/restock', [AdminInventoryController::class, 'restock'])
        ->name('admin.menu-stock.restock');

    // Menu harian - nama route lokal
    Route::get('/admin/daily-menus', [AdminDailyMenuController::class, 'index'])
        ->name('admin.daily-menus.index');

    Route::post('/admin/daily-menus', [AdminDailyMenuController::class, 'store'])
        ->name('admin.daily-menus.store');

    // Menu harian - kompatibilitas dengan nama route dari GitHub
    Route::get('/admin/daily-menu', [AdminDailyMenuController::class, 'index'])
        ->name('admin.daily-menu.index');

    Route::post('/admin/daily-menu', [AdminDailyMenuController::class, 'store'])
        ->name('admin.daily-menu.store');

    Route::get('/admin/daily-menu/{dailyMenu}', [AdminDailyMenuController::class, 'show'])
        ->name('admin.daily-menu.show');

    Route::put('/admin/daily-menu/{dailyMenu}', [AdminDailyMenuController::class, 'update'])
        ->name('admin.daily-menu.update');

    Route::patch('/admin/daily-menu/{dailyMenu}/status', [AdminDailyMenuController::class, 'updateStatus'])
        ->name('admin.daily-menu.status');

    Route::delete('/admin/daily-menu/{dailyMenu}', [AdminDailyMenuController::class, 'destroy'])
        ->name('admin.daily-menu.destroy');

    Route::post('/admin/daily-menu/{dailyMenu}/items', [AdminDailyMenuController::class, 'storeItem'])
        ->name('admin.daily-menu.items.store');

    Route::put('/admin/daily-menu/{dailyMenu}/items/{item}', [AdminDailyMenuController::class, 'updateItem'])
        ->name('admin.daily-menu.items.update');

    Route::delete('/admin/daily-menu/{dailyMenu}/items/{item}', [AdminDailyMenuController::class, 'destroyItem'])
        ->name('admin.daily-menu.items.destroy');

    // Transaksi
    Route::get('/admin/transactions', [AdminTransactionController::class, 'index'])
        ->name('admin.transactions');

    // Telemetry MQTT
    Route::get('/admin/telemetry', [AdminTelemetryController::class, 'index'])
        ->name('admin.telemetry');
});