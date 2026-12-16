<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Machine;
use App\Models\MachineSlot;
use App\Models\Order;
use App\Models\Payment;
use App\Models\ProductInventory;
use App\Models\TelemetryData;
use Illuminate\Support\Facades\Schema;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $slotStockColumn = Schema::hasTable('machine_slots')
            ? (Schema::hasColumn('machine_slots', 'current_qty')
                ? 'current_qty'
                : (Schema::hasColumn('machine_slots', 'current_stock') ? 'current_stock' : null))
            : null;

        $machineQuery = Machine::query()->orderBy('name');

        if (Schema::hasTable('machine_slots')) {
            $machineQuery->withCount('slots');

            if ($slotStockColumn !== null) {
                $machineQuery->withSum('slots as slots_sum_current_qty', $slotStockColumn);
            }
        }

        $machines = Schema::hasTable('machines')
            ? $machineQuery->get()
            : collect();

        $activeMachines = $machines->count();

        $todayOrders = Schema::hasTable('orders')
            ? Order::whereDate('created_at', today())->count()
            : 0;

        $todayRevenue = Schema::hasTable('payments')
            ? Payment::where('payment_status', 'paid')
                ->whereDate('created_at', today())
                ->sum('amount')
            : 0;

            $lowStockSlots = 0;
            $emptyStockSlots = 0;

            if ($slotStockColumn !== null) {
                $lowStockSlots = MachineSlot::where($slotStockColumn, '>', 0)
                ->where($slotStockColumn, '<=', 2)
                ->where('status', '!=', 'disabled')
                ->count();

                $emptyStockSlots = MachineSlot::where($slotStockColumn, '<=', 0)
                ->where('status', '!=', 'disabled')
                ->count();
                } elseif (Schema::hasTable('product_inventories')) {
                     $lowStockSlots = ProductInventory::where('quantity', '>', 0)
                     ->where('quantity', '<=', 2)
                     ->count();
                }

        $latestTelemetry = Schema::hasTable('telemetry_data') && $machines->isNotEmpty()
            ? TelemetryData::whereIn('machine_id', $machines->pluck('id'))
                ->orderByDesc('recorded_at')
                ->orderByDesc('id')
                ->get()
                ->unique('machine_id')
                ->keyBy('machine_id')
            : collect();

        return view('admin.dashboard', [
            'user'            => auth()->user(),
            'stats'           => [
                'active_machines' => $activeMachines,
                'today_orders'    => $todayOrders,
                'today_revenue'   => $todayRevenue,
                'low_stock_slots' => $lowStockSlots,
                'empty_stock_slots' => $emptyStockSlots,
            ],
            'machines'        => $machines,
            'latestTelemetry' => $latestTelemetry,
        ]);
    }
}
