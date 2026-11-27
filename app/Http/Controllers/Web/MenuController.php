<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\DailyMenu;

class MenuController extends Controller
{
    public function index()
    {
        $menus = DailyMenu::with([
            'items.product'
        ])
            ->where('status', 'active')
            ->orderByDesc('menu_date')
            ->get();

        return view('customer.menu', compact('menus'));
    }
}