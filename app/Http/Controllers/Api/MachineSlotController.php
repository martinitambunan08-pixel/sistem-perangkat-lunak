<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MachineSlot;
use App\Models\ProductInventory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class MachineSlotController extends Controller
{
    public function index()
    {
        $slots = MachineSlot::with(['machine', 'product'])
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar slot mesin berhasil diambil.',
            'data' => $slots,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'machine_id' => ['required', 'integer', 'exists:machines,id'],
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'slot_number' => [
                'required',
                'string',
                'max:50',
                Rule::unique('machine_slots', 'slot_number')
                    ->where('machine_id', $request->input('machine_id')),
            ],
            'capacity' => ['required', 'integer', 'min:0'],
            'current_stock' => ['required', 'integer', 'min:0'],
            'status' => ['required', 'string', 'max:50'],
        ]);

        if ($validated['current_stock'] > $validated['capacity']) {
            throw ValidationException::withMessages([
                'current_stock' => 'Stok saat ini tidak boleh melebihi kapasitas slot.',
            ]);
        }

        $slot = DB::transaction(function () use ($validated) {
            $slot = MachineSlot::create($validated);

            $this->syncInventory(
                (int) $slot->machine_id,
                (int) $slot->product_id
            );

            return $slot;
        });

        $slot->load(['machine', 'product']);

        return response()->json([
            'success' => true,
            'message' => 'Slot berhasil dibuat dan inventaris disinkronkan.',
            'data' => $slot,
        ], 201);
    }

    public function show(MachineSlot $machineSlot)
    {
        $machineSlot->load(['machine', 'product']);

        return response()->json([
            'success' => true,
            'message' => 'Detail slot mesin berhasil diambil.',
            'data' => $machineSlot,
        ]);
    }

    public function update(Request $request, MachineSlot $machineSlot)
    {
        $validated = $request->validate([
            'machine_id' => ['sometimes', 'integer', 'exists:machines,id'],
            'product_id' => ['sometimes', 'integer', 'exists:products,id'],
            'slot_number' => [
                'sometimes',
                'string',
                'max:50',
                Rule::unique('machine_slots', 'slot_number')
                    ->where(
                        'machine_id',
                        $request->input('machine_id', $machineSlot->machine_id)
                    )
                    ->ignore($machineSlot->id),
            ],
            'capacity' => ['sometimes', 'integer', 'min:0'],
            'current_stock' => ['sometimes', 'integer', 'min:0'],
            'status' => ['sometimes', 'string', 'max:50'],
        ]);

        $slot = DB::transaction(function () use ($validated, $machineSlot) {
            $slot = MachineSlot::whereKey($machineSlot->id)
                ->lockForUpdate()
                ->firstOrFail();

            $oldMachineId = (int) $slot->machine_id;
            $oldProductId = (int) $slot->product_id;

            $newCapacity = (int) ($validated['capacity'] ?? $slot->capacity);
            $newStock = (int) ($validated['current_stock'] ?? $slot->current_stock);

            if ($newStock > $newCapacity) {
                throw ValidationException::withMessages([
                    'current_stock' => 'Stok saat ini tidak boleh melebihi kapasitas slot.',
                ]);
            }

            $slot->update($validated);

            $this->syncInventory($oldMachineId, $oldProductId);

            if (
                (int) $slot->machine_id !== $oldMachineId
                || (int) $slot->product_id !== $oldProductId
            ) {
                $this->syncInventory(
                    (int) $slot->machine_id,
                    (int) $slot->product_id
                );
            }

            return $slot;
        });

        $slot->load(['machine', 'product']);

        return response()->json([
            'success' => true,
            'message' => 'Slot berhasil diperbarui dan inventaris disinkronkan.',
            'data' => $slot,
        ]);
    }

    public function destroy(MachineSlot $machineSlot)
    {
        DB::transaction(function () use ($machineSlot) {
            $slot = MachineSlot::whereKey($machineSlot->id)
                ->lockForUpdate()
                ->firstOrFail();

            $machineId = (int) $slot->machine_id;
            $productId = (int) $slot->product_id;

            $slot->delete();

            $this->syncInventory($machineId, $productId);
        });

        return response()->json([
            'success' => true,
            'message' => 'Slot berhasil dihapus dan inventaris disinkronkan.',
        ]);
    }

    /**
     * Hitung ulang inventaris berdasarkan stok seluruh slot
     * yang tidak berstatus disabled pada mesin dan produk yang sama.
     */
    private function syncInventory(int $machineId, int $productId): void
    {
        $slots = MachineSlot::where('machine_id', $machineId)
            ->where('product_id', $productId)
            ->where('status', '!=', 'disabled')
            ->get();

        $inventory = ProductInventory::firstOrNew([
            'machine_id' => $machineId,
            'product_id' => $productId,
        ]);

        if (! $inventory->exists) {
            $inventory->minimum_stock = 2;
            $inventory->maximum_stock = max(
                10,
                (int) $slots->sum('capacity')
            );
        }

        $inventory->quantity = (int) $slots->sum('current_stock');
        $inventory->save();
    }
}