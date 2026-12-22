<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MachineSlot;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\ProductInventory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    // POST /api/v1/payments/simulate
    public function simulate(Request $request)
    {
        $validated = $request->validate([
            'order_id' => ['required', 'integer', 'exists:orders,id'],
            'status' => ['required', 'string', 'in:success,failed'],
        ]);

        return DB::transaction(function () use ($validated) {
            $order = Order::whereKey($validated['order_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($order->status === 'completed') {
                return response()->json([
                    'success' => false,
                    'message' => 'Pesanan sudah selesai dan tidak dapat dibayar ulang.',
                ], 422);
            }

            if ($order->status === 'paid') {
                return response()->json([
                    'success' => false,
                    'message' => 'Pesanan sudah dibayar.',
                ], 422);
            }

            $isSuccessful = $validated['status'] === 'success';

            $payment = Payment::create([
                'order_id' => $order->id,
                'payment_method' => 'QRIS',
                'amount' => $order->total_price,
                'payment_status' => $isSuccessful ? 'paid' : 'failed',
                'transaction_id' => (string) Str::uuid(),
                'paid_at' => $isSuccessful ? now() : null,
            ]);

            if ($isSuccessful) {
                $order->status = 'paid';
                $order->save();
            }

            return response()->json([
                'success' => true,
                'message' => $isSuccessful
                    ? 'Simulasi pembayaran berhasil.'
                    : 'Simulasi pembayaran gagal.',
                'data' => $payment,
            ], 201);
        });
    }

    // POST /api/v1/payments/{id}/confirm-dispense
    public function confirmDispense(Request $request, $id)
    {
        $validated = $request->validate([
            'machine_id' => ['required', 'integer', 'exists:machines,id'],
            'slot_number' => ['required', 'string'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        return DB::transaction(function () use ($id, $validated) {
            // 1. Kunci pembayaran agar tidak diproses bersamaan.
            $payment = Payment::whereKey($id)
                ->lockForUpdate()
                ->first();

            if (!$payment) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data pembayaran tidak ditemukan.',
                ], 404);
            }

            if ($payment->payment_status !== 'paid') {
                return response()->json([
                    'success' => false,
                    'message' => 'Pembayaran belum berhasil.',
                ], 422);
            }

            // 2. Kunci pesanan.
            $order = Order::whereKey($payment->order_id)
                ->lockForUpdate()
                ->first();

            if (!$order) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pesanan tidak ditemukan.',
                ], 404);
            }

            if ($order->status === 'completed') {
                return response()->json([
                    'success' => false,
                    'message' => 'Pesanan sudah selesai diproses.',
                ], 422);
            }

            if ($order->status !== 'paid') {
                return response()->json([
                    'success' => false,
                    'message' => 'Status pesanan belum siap untuk pengeluaran makanan.',
                ], 422);
            }

            // 3. Pastikan mesin sesuai dengan pesanan.
            if ((int) $order->machine_id !== (int) $validated['machine_id']) {
                return response()->json([
                    'success' => false,
                    'message' => 'Mesin tidak sesuai dengan pesanan.',
                ], 422);
            }

            // 4. Ambil detail produk yang benar-benar dipesan.
            $items = OrderItem::where('order_id', $order->id)
                ->lockForUpdate()
                ->get();

            // Implementasi ini mendukung satu produk per pesanan.
            if ($items->count() !== 1) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pesanan harus memiliki tepat satu detail produk.',
                ], 422);
            }

            $item = $items->first();

            if ((int) $item->quantity !== (int) $validated['quantity']) {
                return response()->json([
                    'success' => false,
                    'message' => 'Jumlah pengeluaran tidak sesuai dengan jumlah pesanan.',
                ], 422);
            }

            // 5. Cari slot yang diminta secara tepat.
            // Tidak mengambil slot aktif lain sebagai fallback.
            
            $slot = MachineSlot::where(
                'machine_id',
                $validated['machine_id']
                )
                
                ->where('slot_number', $validated['slot_number'])
                ->lockForUpdate()
                ->first();
                
            if (!$slot) {
                return response()->json([
                    'success' => false,
                    'message' => 'Slot yang diminta tidak ditemukan pada mesin ini.',
                    
                    ], 404);
                }


            // Pastikan slot berisi produk yang dipesan.
            if ((int) $slot->product_id !== (int) $item->product_id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Produk pada slot tidak sesuai dengan pesanan.',
                ], 422);
            }

            if ($slot->status !== 'active') {
                return response()->json([
                    'success' => false,
                    'message' => 'Slot tidak aktif.',
                ], 422);
            }

            // 6. Periksa dan kurangi stok slot.
            $availableStock = (int) $slot->current_stock;
            $quantity = (int) $validated['quantity'];

            if ($availableStock < $quantity) {
                return response()->json([
                    'success' => false,
                    'message' => 'Stok makanan tidak mencukupi.',
                ], 422);
            }


            // 6. Periksa keamanan mesin sebelum stok dikurangi.
            $machine = \App\Models\Machine::with('heaterSetting')
                ->find($validated['machine_id']);

            if (!$machine || $machine->status !== 'active') {
                return response()->json([
                    'success' => false,
                    'message' => 'Pengeluaran ditolak: mesin tidak aktif.',
                ], 422);
            }

            $heaterSetting = $machine->heaterSetting;

            if (!$heaterSetting) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pengeluaran ditolak: pengaturan suhu belum tersedia.',
                ], 422);
            }

            $telemetry = \App\Models\TelemetryData::where(
                'machine_id',
                $machine->id
            )
                ->orderByDesc('recorded_at')
                ->orderByDesc('id')
                ->first();

            if (!$telemetry || !$telemetry->recorded_at
                || $telemetry->temperature === null) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pengeluaran ditolak: data suhu belum tersedia.',
                ], 422);
            }

            $recordedAt = $telemetry->recorded_at;

            $isFresh = $recordedAt->between(
                now()->subSeconds(60),
                now()->addSeconds(5)
            );

            if (!$isFresh) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pengeluaran ditolak: data sensor sudah kedaluwarsa.',
                ], 422);
            }

            if (strtolower(trim((string) $telemetry->sensor_status)) !== 'normal') {
                return response()->json([
                    'success' => false,
                    'message' => 'Pengeluaran ditolak: kondisi sensor tidak normal.',
                ], 422);
            }

            $temperature = (float) $telemetry->temperature;
            $minimumTemperature = (float) $heaterSetting->minimum_temperature;
            $maximumTemperature = (float) $heaterSetting->maximum_temperature;

            if (
                $temperature < $minimumTemperature
                || $temperature > $maximumTemperature
            ) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pengeluaran ditolak: suhu mesin di luar batas aman.',
                    'data' => [
                        'temperature' => $temperature,
                        'minimum_temperature' => $minimumTemperature,
                        'maximum_temperature' => $maximumTemperature,
                    ],
                ], 422);
            }

           // Kurangi stok fisik slot setelah seluruh pemeriksaan lolos.
           $slot->current_stock = $availableStock - $quantity;
           
           if ($slot->current_stock === 0) {
            $slot->status = 'empty';
        }
        
        $slot->save();

            $slot->save();

            // 7. Sinkronkan stok inventaris dengan total stok slot
            // produk pada mesin yang sama.
            $totalStock = MachineSlot::where(
                'machine_id',
                $validated['machine_id']
            )
                ->where('product_id', $item->product_id)
                ->where('status', '!=', 'disabled')
                ->sum('current_stock');

            $inventory = ProductInventory::where(
                'machine_id',
                $validated['machine_id']
            )
                ->where('product_id', $item->product_id)
                ->lockForUpdate()
                ->first();

            if (!$inventory) {
                $inventory = new ProductInventory();
                $inventory->machine_id = $validated['machine_id'];
                $inventory->product_id = $item->product_id;
            }

            $inventory->quantity = (int) $totalStock;
            $inventory->save();

            // 8. Tandai pesanan selesai setelah stok berhasil diperbarui.
            $order->status = 'completed';
            $order->save();

            return response()->json([
                'success' => true,
                'message' => 'Pengeluaran makanan berhasil dan stok telah disinkronkan.',
                'data' => [
                    'payment_id' => $payment->id,
                    'order_id' => $order->id,
                    'machine_id' => $slot->machine_id,
                    'product_id' => $slot->product_id,
                    'slot_number' => $slot->slot_number,
                    'quantity_dispensed' => $quantity,
                    'remaining_current_stock' => (int) $slot->current_stock,
                    'inventory_quantity' => (int) $inventory->quantity,
                    'order_status' => $order->status,
                ],
            ]);
        });
    }
}