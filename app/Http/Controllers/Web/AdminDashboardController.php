<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Machine;
use App\Models\MachineSlot;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ProductInventory;
use App\Models\TelemetryData;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $activeMachines = Schema::hasTable('machines')
            ? Machine::count()
            : 0;

        $todayOrders = Schema::hasTable('orders')
            ? Order::whereDate('created_at', today())->count()
            : 0;

        $todayRevenue = Schema::hasTable('payments')
            ? Payment::whereDate('created_at', today())->sum('amount')
            : 0;

        $lowStockSlots = 0;
        if (Schema::hasTable('product_inventories')) {
            $invCol = Schema::hasColumn('product_inventories', 'quantity')
                ? 'quantity'
                : (Schema::hasColumn('product_inventories', 'stock') ? 'stock' : null);

            if ($invCol) {
                $lowStockSlots = ProductInventory::where($invCol, '<=', 2)->count();
            }
        }

        $machines = Schema::hasTable('machines')
            ? Machine::all()
            : collect();

        $latestTelemetry = Schema::hasTable('telemetry_data')
            ? TelemetryData::latest()->limit(6)->get()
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

    public function menuStock()
    {
        $products = Schema::hasTable('products')
            ? Product::all()
            : collect();

        $slots = Schema::hasTable('machine_slots')
            ? MachineSlot::all()
            : collect();

        $inventories = Schema::hasTable('product_inventories')
            ? ProductInventory::all()
            : collect();

        return view('admin.menu-stock', [
            'user'        => auth()->user(),
            'products'    => $products,
            'slots'       => $slots,
            'inventories' => $inventories,
        ]);
    }

    public function transactions()
    {
        $payments = Schema::hasTable('payments')
            ? Payment::latest()->paginate(10)
            : collect();

        $orders = Schema::hasTable('orders')
            ? Order::latest()->limit(10)->get()
            : collect();

        return view('admin.transactions', [
            'user'         => auth()->user(),
            'payments'     => $payments,
            'orders'       => $orders,
        ]);
    }
}