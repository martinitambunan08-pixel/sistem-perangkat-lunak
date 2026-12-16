<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Machine;
use App\Models\MachineSlot;
use App\Models\ProductCategory;
use App\Models\ProductInventory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AdminInventoryController extends Controller
{
    public function index(Request $request)
    {
        $machines = Machine::orderBy('name')->get();
        $categories = ProductCategory::orderBy('name')->get();

        $query = ProductInventory::query()->with(['machine.slots', 'product.category']);

        if ($request->filled('machine_id')) {
            $query->where('machine_id', $request->integer('machine_id'));
        }

        if ($request->filled('category_id')) {
            $query->whereHas('product', function ($productQuery) use ($request) {
                $productQuery->where('category_id', $request->integer('category_id'));
            });
        }

        if ($request->filled('status')) {
            match ($request->string('status')->value()) {
                'empty' => $query->where('quantity', '<=', 0),
                'low'   => $query->where('quantity', '>', 0)
                    ->whereColumn('quantity', '<=', 'minimum_stock'),
                'ok'    => $query->whereColumn('quantity', '>', 'minimum_stock'),
                default => null,
            };
        }

        $inventories = $query
            ->orderBy('machine_id')
            ->orderBy('product_id')
            ->paginate(12)
            ->withQueryString();

        $stats = [
            'total' => ProductInventory::count(),
            'low'   => ProductInventory::where('quantity', '>', 0)
                ->whereColumn('quantity', '<=', 'minimum_stock')
                ->count(),
            'empty' => ProductInventory::where('quantity', '<=', 0)->count(),
        ];

        return view('admin.menu-stock', compact('inventories', 'machines', 'categories', 'stats'));
    }

    public function restock(Request $request, ProductInventory $inventory)
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:9999'],
        ]);

        DB::transaction(function () use ($inventory, $validated) {
            $slots = MachineSlot::where('machine_id', $inventory->machine_id)
                ->where('product_id', $inventory->product_id)
                ->where('status', '!=', 'disabled')
                ->lockForUpdate()
                ->get();

            if ($slots->isEmpty()) {
                throw ValidationException::withMessages([
                    'quantity' => 'Belum ada slot aktif untuk produk ini pada mesin tersebut. Tambahkan slot terlebih dahulu di halaman Mesin.',
                ]);
            }

            $freeCapacity = (int) $slots->sum(
                fn ($slot) => max(0, (int) $slot->capacity - (int) $slot->current_stock)
            );

            if ((int) $validated['quantity'] > $freeCapacity) {
                throw ValidationException::withMessages([
                    'quantity' => "Kapasitas slot tidak cukup. Sisa kapasitas yang tersedia: {$freeCapacity} pcs.",
                ]);
            }

            $remaining = (int) $validated['quantity'];

            foreach ($slots as $slot) {
                if ($remaining <= 0) {
                    break;
                }

                $space = max(0, (int) $slot->capacity - (int) $slot->current_stock);
                $addition = min($space, $remaining);

                if ($addition <= 0) {
                    continue;
                }

                $slot->current_stock = (int) $slot->current_stock + $addition;

                if ($slot->current_stock > 0 && $slot->status === 'empty') {
                    $slot->status = 'active';
                }

                $slot->save();
                $remaining -= $addition;
            }

            $inventory->update([
                'quantity'         => (int) $slots->sum('current_stock'),
                'last_restocked_at' => now(),
            ]);
        });

        return back()->with('success', 'Stok berhasil ditambahkan ke slot mesin.');
    }
}
