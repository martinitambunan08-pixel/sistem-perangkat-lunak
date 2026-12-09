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
        $machines = Schema::hasTable('machines')
            ? Machine::query()
                ->withCount('slots')
                ->withSum('slots', 'current_qty')
                ->orderBy('name')
                ->get()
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

        if (Schema::hasTable('machine_slots')) {
            $lowStockSlots = MachineSlot::where('current_qty', '<=', 2)
                ->where('status', '!=', 'disabled')
                ->count();
        } elseif (Schema::hasTable('product_inventories')) {
            $lowStockSlots = ProductInventory::where('quantity', '<=', 2)->count();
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
            ],
            'machines'        => $machines,
            'latestTelemetry' => $latestTelemetry,
        ]);
    }
}
