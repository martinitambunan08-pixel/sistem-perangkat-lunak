<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MachineSlot;
use App\Models\ProductInventory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ProductInventoryController extends Controller
{
    public function index()
    {
        $inventories = ProductInventory::with([
            'machine',
            'product',
        ])->latest()->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar inventory berhasil diambil.',
            'data' => $inventories,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'machine_id' => ['required', 'integer', 'exists:machines,id'],
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['sometimes', 'integer', 'min:0'],
            'minimum_stock' => ['required', 'integer', 'min:0'],
            'maximum_stock' => ['required', 'integer', 'min:0'],
            'last_restocked_at' => ['nullable', 'date'],
        ]);

        $inventory = DB::transaction(function () use ($validated) {
            $slots = MachineSlot::where('machine_id', $validated['machine_id'])
                ->where('product_id', $validated['product_id'])
                ->where('status', '!=', 'disabled')
                ->lockForUpdate()
                ->get();

            if ($slots->isEmpty()) {
                throw ValidationException::withMessages([
                    'machine_id' => 'Belum ada slot aktif untuk produk ini pada mesin tersebut.',
                ]);
            }

            $quantity = (int) $slots->sum('current_stock');

            return ProductInventory::updateOrCreate(
                [
                    'machine_id' => $validated['machine_id'],
                    'product_id' => $validated['product_id'],
                ],
                [
                    'quantity' => $quantity,
                    'minimum_stock' => $validated['minimum_stock'],
                    'maximum_stock' => $validated['maximum_stock'],
                    'last_restocked_at' => $validated['last_restocked_at'] ?? null,
                ]
            );
        });

        $inventory->load(['machine', 'product']);

        return response()->json([
            'success' => true,
            'message' => 'Inventory berhasil dibuat atau disinkronkan dengan stok slot.',
            'data' => $inventory,
        ], 201);
    }

    public function show(ProductInventory $productInventory)
    {
        $productInventory->load([
            'machine',
            'product',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Detail inventory berhasil diambil.',
            'data' => $productInventory,
        ]);
    }

    public function update(Request $request, ProductInventory $productInventory)
    {
        $validated = $request->validate([
            'minimum_stock' => ['sometimes', 'integer', 'min:0'],
            'maximum_stock' => ['sometimes', 'integer', 'min:0'],
            'last_restocked_at' => ['nullable', 'date'],
        ]);

        DB::transaction(function () use ($productInventory, $validated) {
            $inventory = ProductInventory::whereKey($productInventory->id)
                ->lockForUpdate()
                ->firstOrFail();

            $slots = MachineSlot::where('machine_id', $inventory->machine_id)
                ->where('product_id', $inventory->product_id)
                ->where('status', '!=', 'disabled')
                ->lockForUpdate()
                ->get();

            if ($slots->isEmpty()) {
                throw ValidationException::withMessages([
                    'quantity' => 'Tidak dapat menghitung stok karena slot aktif belum tersedia.',
                ]);
            }

            $inventory->fill($validated);
            $inventory->quantity = (int) $slots->sum('current_stock');
            $inventory->save();
        });

        $productInventory->refresh()->load(['machine', 'product']);

        return response()->json([
            'success' => true,
            'message' => 'Inventory berhasil diperbarui dan disinkronkan dengan stok slot.',
            'data' => $productInventory,
        ]);
    }

    public function destroy(ProductInventory $productInventory)
    {
        return response()->json([
            'success' => false,
            'message' => 'Inventory tidak dapat dihapus melalui API karena dibutuhkan untuk sinkronisasi stok.',
        ], 422);
    }
}