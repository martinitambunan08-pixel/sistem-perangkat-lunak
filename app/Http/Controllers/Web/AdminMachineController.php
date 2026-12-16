<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Machine;
use App\Models\MachineSlot;
use App\Models\Product;
use App\Models\ProductInventory;
use App\Models\TelemetryData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AdminMachineController extends Controller
{
    private const MACHINE_STATUSES = ['active', 'inactive', 'maintenance', 'offline'];

    private const SLOT_STATUSES = ['active', 'empty', 'disabled'];

    public function index()
    {
        $slotStockColumn = Schema::hasColumn('machine_slots', 'current_stock')
            ? 'current_stock'
            : null;

        $machineQuery = Machine::query()
            ->withCount('slots')
            ->orderBy('name');

        if ($slotStockColumn !== null) {
            $machineQuery->withSum('slots as slots_sum_current_qty', $slotStockColumn);
        }

        $machines = $machineQuery->get();
        $latestTelemetry = $this->latestTelemetry($machines->pluck('id'));

        $stats = [
            'total'     => $machines->count(),
            'active'    => $machines->where('status', 'active')->count(),
            'attention' => $machines->whereIn('status', ['maintenance', 'offline'])->count(),
            'inactive'  => $machines->where('status', 'inactive')->count(),
            'slots'     => $machines->sum('slots_count'),
            'low_stock' => $slotStockColumn !== null
                ? MachineSlot::where($slotStockColumn, '>', 0)
                    ->where($slotStockColumn, '<=', 2)
                   ->where('status', '!=', 'disabled')
                   ->count()
                : 0,
        ];

        return view('admin.machines.index', compact('machines', 'latestTelemetry', 'stats'));
    }

    public function show(Machine $machine)
    {
        $machine->load([
            'slots.product.category',
            'inventories.product',
            'statusLogs' => fn ($query) => $query->latest()->limit(10),
            'maintenanceLogs' => fn ($query) => $query->latest()->limit(10),
        ]);

        $telemetry = $machine->telemetryData()
            ->orderByDesc('recorded_at')
            ->orderByDesc('id')
            ->first();

        $products = Product::with('category')->orderBy('name')->get();

        $stats = [
            'slots'    => $machine->slots->count(),
            'stock' => $machine->slots->sum('current_stock'),
            'capacity' => $machine->slots->sum('capacity'),
            'low'      => $machine->slots
                ->filter(fn ($slot) =>
                (int) $slot->current_stock > 0
                && (int) $slot->current_stock <= 2
                && $slot->status !== 'disabled'
                )
                ->count(),
        ];

        return view('admin.machines.show', compact('machine', 'telemetry', 'products', 'stats'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->machineRules());

        Machine::create($validated);

        return back()->with('success', 'Mesin baru berhasil ditambahkan.');
    }

    public function update(Request $request, Machine $machine)
    {
        $validated = $request->validate($this->machineRules());

        $machine->update($validated);

        return back()->with('success', 'Data mesin berhasil diperbarui.');
    }

    public function updateStatus(Request $request, Machine $machine)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(self::MACHINE_STATUSES)],
        ]);

        $machine->update($validated);

        return back()->with('success', 'Status mesin berhasil diperbarui.');
    }

    public function storeSlot(Request $request, Machine $machine)
    {
        $validated = $this->validateSlot($request, $machine);

        DB::transaction(function () use ($machine, $validated) {
            $slot = $machine->slots()->create($validated);

            $this->syncInventory($machine->id, $slot->product_id);
        });

        return back()->with('success', 'Slot mesin berhasil ditambahkan.');
    }

    public function updateSlot(Request $request, Machine $machine, MachineSlot $slot)
    {
        abort_unless((int) $slot->machine_id === (int) $machine->id, 404);

        $oldProductId = (int) $slot->product_id;

        $validated = $this->validateSlot($request, $machine, $slot);

        DB::transaction(function () use ($machine, $slot, $validated, $oldProductId) {
            $slot->update($validated);

            $this->syncInventory($machine->id, $oldProductId);
            $this->syncInventory($machine->id, (int) $slot->product_id);
        });

        return back()->with('success', 'Slot mesin berhasil diperbarui.');
    }

    public function destroySlot(Machine $machine, MachineSlot $slot)
    {
        abort_unless((int) $slot->machine_id === (int) $machine->id, 404);

        $productId = (int) $slot->product_id;

        DB::transaction(function () use ($machine, $slot, $productId) {
            $slot->delete();

            $this->syncInventory($machine->id, $productId);
        });

        return back()->with('success', 'Slot mesin berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function machineRules(): array
    {
        return [
            'name'       => ['required', 'string', 'max:255'],
            'location'   => ['required', 'string', 'max:255'],
            'ip_address' => ['nullable', 'string', 'max:45'],
            'status'     => ['required', Rule::in(self::MACHINE_STATUSES)],
        ];
    }

    /**
     * @return array<string, mixed>
     */


    private function validateSlot(Request $request,Machine $machine,?MachineSlot $slot = null): array {
        $validated = $request->validate([
            'product_id' => [
            'required',
            'integer',
            'exists:products,id',
        ],
        'slot_number' => [
            'required',
            'string',
            'max:20',
            Rule::unique('machine_slots', 'slot_number')
                ->where(fn ($query) =>
                    $query->where('machine_id', $machine->id)
                )
                ->ignore($slot?->id),
        ],
        'capacity' => [
            'required',
            'integer',
            'min:1',
            'max:1000',
        ],
        'current_stock' => [
            'required',
            'integer',
            'min:0',
        ],
        'status' => [
            'required',
            Rule::in(self::SLOT_STATUSES),
        ],
    ]);

    if (
        (int) $validated['current_stock']
        > (int) $validated['capacity']
    ) {
        throw ValidationException::withMessages([
            'current_stock' =>
                'Jumlah stok tidak boleh melebihi kapasitas slot.',
        ]);
    }

    return $validated;
}

    
/**
 * Slot yang tidak disabled menjadi sumber kebenaran stok.
 * Inventory dihitung ulang dari total stok slot.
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

    /**
     * @param  \Illuminate\Support\Collection<int, int|string>  $machineIds
     * @return \Illuminate\Support\Collection<int, TelemetryData>
     */
    private function latestTelemetry($machineIds)
    {
        if ($machineIds->isEmpty()) {
            return collect();
        }

        return TelemetryData::whereIn('machine_id', $machineIds)
            ->orderByDesc('recorded_at')
            ->orderByDesc('id')
            ->get()
            ->unique('machine_id')
            ->keyBy('machine_id');
    }
}
