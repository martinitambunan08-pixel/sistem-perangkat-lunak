<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\ReportController;
use App\Http\Controllers\Api\MachineController;
use App\Http\Controllers\Api\ProductInventoryController;
use App\Http\Controllers\Api\MachineSlotController;
use App\Http\Controllers\Api\MachineStatusLogController;
use App\Http\Controllers\Api\TelemetryDataController;
use App\Http\Controllers\Api\MaintenanceLogController;
use App\Http\Controllers\Api\V1\DailyMenuController;
use App\Models\TelemetryData;

// AUTHENTIKASI
Route::post('/v1/auth/login', [AuthController::class, 'login']);

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// PRODUK
// Membaca produk tetap publik untuk mendukung tampilan pelanggan.
Route::get('/v1/products', [ProductController::class, 'index']);
Route::get('/v1/products/{product}', [ProductController::class, 'show']);

Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::post('/v1/products', [ProductController::class, 'store']);
    Route::put('/v1/products/{product}', [ProductController::class, 'update']);
    Route::delete('/v1/products/{product}', [ProductController::class, 'destroy']);
});

// MENU HARIAN
Route::get('/v1/daily-menus', [DailyMenuController::class, 'index']);
Route::get('/v1/daily-menus/{id}', [DailyMenuController::class, 'show']);

Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::post('/v1/daily-menus', [DailyMenuController::class, 'store']);
    Route::put('/v1/daily-menus/{id}', [DailyMenuController::class, 'update']);
    Route::delete('/v1/daily-menus/{id}', [DailyMenuController::class, 'destroy']);
    Route::post('/v1/daily-menus/{id}/activate', [DailyMenuController::class, 'activate']);
});

// PESANAN
// POST orders tetap publik sementara karena frontend belum memakai token.
Route::post('/v1/orders', [OrderController::class, 'store']);

Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::get('/v1/orders', [OrderController::class, 'index']);
    Route::get('/v1/orders/{order}', [OrderController::class, 'show']);
    Route::put('/v1/orders/{order}', [OrderController::class, 'update']);
    Route::post('/v1/orders/{order}/items', [OrderController::class, 'addItem']);
    Route::get('/v1/orders/{order}/payments', [OrderController::class, 'payments']);
    Route::post('/v1/orders/{order}/payments', [OrderController::class, 'addPayment']);

    // LAPORAN
    Route::get('/v1/reports/daily', [ReportController::class, 'daily']);
});

// PEMBAYARAN
// Dipertahankan publik untuk kompatibilitas frontend saat ini.
// CATATAN: endpoint ini belum aman untuk penggunaan produksi.
Route::post('/v1/payments/simulate', [PaymentController::class, 'simulate']);
Route::post('/v1/payments/{id}/confirm-dispense', [
    PaymentController::class,
    'confirmDispense',
]);

// MESIN: pembacaan publik, perubahan hanya admin
Route::get('/machines', [MachineController::class, 'index']);
Route::get('/machines/{machine}', [MachineController::class, 'show']);

Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::post('/machines', [MachineController::class, 'store']);
    Route::put('/machines/{machine}', [MachineController::class, 'update']);
    Route::delete('/machines/{machine}', [MachineController::class, 'destroy']);

    Route::get('/machines/{machine}/monitoring', [
        MachineController::class,
        'monitoring',
    ]);

    // INVENTARIS
    Route::get('/inventories', [ProductInventoryController::class, 'index']);
    Route::post('/inventories', [ProductInventoryController::class, 'store']);
    Route::get('/inventories/{productInventory}', [ProductInventoryController::class, 'show']);
    Route::put('/inventories/{productInventory}', [ProductInventoryController::class, 'update']);
    Route::delete('/inventories/{productInventory}', [ProductInventoryController::class, 'destroy']);

    // SLOT MESIN
    Route::get('/machine-slots', [MachineSlotController::class, 'index']);
    Route::post('/machine-slots', [MachineSlotController::class, 'store']);
    Route::get('/machine-slots/{machineSlot}', [MachineSlotController::class, 'show']);
    Route::put('/machine-slots/{machineSlot}', [MachineSlotController::class, 'update']);
    Route::delete('/machine-slots/{machineSlot}', [MachineSlotController::class, 'destroy']);

    // LOG STATUS MESIN
    Route::get('/machine-status-logs', [MachineStatusLogController::class, 'index']);
    Route::post('/machine-status-logs', [MachineStatusLogController::class, 'store']);
    Route::get('/machine-status-logs/{machineStatusLog}', [MachineStatusLogController::class, 'show']);
    Route::put('/machine-status-logs/{machineStatusLog}', [MachineStatusLogController::class, 'update']);
    Route::delete('/machine-status-logs/{machineStatusLog}', [MachineStatusLogController::class, 'destroy']);

    // TELEMETRY
    Route::get('/telemetry', [TelemetryDataController::class, 'index']);
    Route::get('/telemetry/latest/{machine_id}', function ($machine_id) {
        $telemetry = TelemetryData::where('machine_id', $machine_id)
            ->orderByDesc('recorded_at')
            ->orderByDesc('id')
            ->first();

        if (!$telemetry) {
            return response()->json([
                'success' => false,
                'message' => 'Data telemetry untuk mesin ini belum tersedia.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Data telemetry terbaru berhasil diambil.',
            'data' => $telemetry->load('machine'),
        ]);
    });

    Route::get('/telemetry/{telemetryData}', [TelemetryDataController::class, 'show']);
    Route::post('/telemetry', [TelemetryDataController::class, 'store']);
    Route::put('/telemetry/{telemetryData}', [TelemetryDataController::class, 'update']);
    Route::delete('/telemetry/{telemetryData}', [TelemetryDataController::class, 'destroy']);

    // LOG PEMELIHARAAN
    Route::get('/maintenance-logs', [MaintenanceLogController::class, 'index']);
    Route::post('/maintenance-logs', [MaintenanceLogController::class, 'store']);
    Route::get('/maintenance-logs/{maintenanceLog}', [MaintenanceLogController::class, 'show']);
    Route::put('/maintenance-logs/{maintenanceLog}', [MaintenanceLogController::class, 'update']);
    Route::delete('/maintenance-logs/{maintenanceLog}', [MaintenanceLogController::class, 'destroy']);
});