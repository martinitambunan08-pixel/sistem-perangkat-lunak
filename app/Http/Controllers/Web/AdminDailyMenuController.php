<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\DailyMenu;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AdminDailyMenuController extends Controller
{
    public function index()
    {
        $products = Product::with('category')
            ->orderBy('name')
            ->get();

        $menus = DailyMenu::with(['items.product'])
            ->orderByDesc('menu_date')
            ->paginate(10);

        return view('admin.daily-menus.index', compact(
            'products',
            'menus'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'menu_date' => [
                'required',
                'date',
                Rule::unique('daily_menus', 'menu_date'),
            ],
            'status' => [
                'required',
                Rule::in(['draft', 'active']),
            ],
            'product_ids' => ['required', 'array', 'min:1'],
            'product_ids.*' => [
                'required',
                'integer',
                'distinct',
                'exists:products,id',
            ],
            'prices' => ['required', 'array'],
            'prices.*' => ['required', 'numeric', 'min:0'],
            'portions' => ['required', 'array'],
            'portions.*' => ['required', 'integer', 'min:0'],
        ]);

        foreach ($validated['product_ids'] as $productId) {
            if (
                !array_key_exists($productId, $validated['prices']) ||
                !array_key_exists($productId, $validated['portions'])
            ) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'product_ids' => 'Harga dan jumlah porsi setiap produk wajib diisi.',
                    ]);
            }
        }

        DB::transaction(function () use ($validated) {
            $menu = DailyMenu::create([
                'menu_date' => $validated['menu_date'],
                'status' => $validated['status'],
                'created_by' => auth()->id(),
            ]);

            foreach ($validated['product_ids'] as $productId) {
                $product = Product::findOrFail($productId);

                // Harga disimpan pada produk agar konsisten
                // dengan harga yang dibaca web customer.
                $product->update([
                    'price' => $validated['prices'][$productId],
                    'is_available' => true,
                ]);

                $portions = (int) $validated['portions'][$productId];

                $menu->items()->create([
                    'product_id' => $productId,
                    'initial_portions' => $portions,
                    'remaining_portions' => $portions,
                ]);
            }
        });

        return redirect()
            ->route('admin.daily-menus.index')
            ->with('success', 'Menu harian berhasil disimpan.');
    }
}