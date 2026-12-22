<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\DailyMenu;
use App\Models\Machine;
use App\Models\MachineSlot;

class MenuController extends Controller
{
    public function index()
    {
        $menus = DailyMenu::with(['items.product'])
            ->where('status', 'active')
            ->whereDate('menu_date', '>=', today())
            ->orderByDesc('menu_date')
            ->get();

        // Ambil slot aktif dari semua mesin yang aktif.
        $activeMachineIds = Machine::where('status', 'active')
            ->pluck('id');

        $slotsByProduct = MachineSlot::whereIn(
                'machine_id',
                $activeMachineIds
            )
            ->where('status', 'active')
            ->get()
            ->keyBy('product_id');

        return view('customer.menu', compact(
            'menus',
            'slotsByProduct'
        ));
    }
}