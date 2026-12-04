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
            ->orderByDesc('menu_date')
            ->get();

        // Ambil mesin aktif pertama untuk demo pelanggan.
        $machine = Machine::where('status', 'active')
            ->orderBy('id')
            ->first();

        // Hubungkan produk dengan nomor slot yang sebenarnya.
        $slotsByProduct = collect();

        if ($machine) {
            $slotsByProduct = MachineSlot::where('machine_id', $machine->id)
                ->where('status', 'active')
                ->get()
                ->keyBy('product_id');
        }

        return view('customer.menu', compact(
            'menus',
            'machine',
            'slotsByProduct'
        ));
    }
}