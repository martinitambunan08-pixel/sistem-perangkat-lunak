<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\DailyMenu;
use App\Models\DailyMenuItem;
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
                        'product_ids' =>
                            'Harga dan jumlah porsi setiap produk wajib diisi.',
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

    public function show(DailyMenu $dailyMenu)
    {
        $dailyMenu->load('items.product.category');

        $products = Product::with('category')
            ->where('is_available', true)
            ->orderBy('name')
            ->get();

        $usedProductIds = $dailyMenu->items
            ->pluck('product_id')
            ->all();

        return view('admin.daily-menu.show', [
            'menu' => $dailyMenu,
            'products' => $products
                ->whereNotIn('id', $usedProductIds)
                ->values(),
            'usedProducts' => $products
                ->whereIn('id', $usedProductIds)
                ->values(),
        ]);
    }

    public function update(Request $request, DailyMenu $dailyMenu)
    {
        $validated = $request->validate([
            'menu_date' => [
                'required',
                'date',
                Rule::unique('daily_menus', 'menu_date')
                    ->ignore($dailyMenu->id),
            ],
        ]);

        $dailyMenu->update([
            'menu_date' => $validated['menu_date'],
        ]);

        return back()->with(
            'success',
            'Tanggal menu berhasil diperbarui.'
        );
    }

    public function updateStatus(
        Request $request,
        DailyMenu $dailyMenu
    ) {
        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in(['draft', 'active', 'archived']),
            ],
        ]);

        $dailyMenu->update([
            'status' => $validated['status'],
        ]);

        $label = match ($validated['status']) {
            'active' => 'diaktifkan.',
            'archived' => 'diarsipkan.',
            default => 'dikembalikan ke draft.',
        };

        return back()->with(
            'success',
            'Menu harian berhasil ' . $label
        );
    }

    public function destroy(DailyMenu $dailyMenu)
    {
        $dailyMenu->delete();

        return redirect()
            ->route('admin.daily-menu.index')
            ->with('success', 'Menu harian berhasil dihapus.');
    }

    public function storeItem(
        Request $request,
        DailyMenu $dailyMenu
    ) {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'initial_portions' => [
                'required',
                'integer',
                'min:1',
                'max:9999',
            ],
        ]);

        if (
            $dailyMenu->items()
                ->where('product_id', $validated['product_id'])
                ->exists()
        ) {
            return back()
                ->withErrors([
                    'product_id' => 'Produk ini sudah ada pada menu tersebut.',
                ])
                ->withInput();
        }

        $dailyMenu->items()->create([
            'product_id' => $validated['product_id'],
            'initial_portions' => $validated['initial_portions'],
            'remaining_portions' => $validated['initial_portions'],
        ]);

        return back()->with(
            'success',
            'Produk berhasil ditambahkan ke menu.'
        );
    }

    public function updateItem(
        Request $request,
        DailyMenu $dailyMenu,
        DailyMenuItem $item
    ) {
        abort_unless(
            $item->daily_menu_id === $dailyMenu->id,
            404
        );

        $validated = $request->validate([
            'initial_portions' => [
                'required',
                'integer',
                'min:1',
                'max:9999',
            ],
            'remaining_portions' => [
                'required',
                'integer',
                'min:0',
                'lte:initial_portions',
            ],
        ]);

        $item->update($validated);

        return back()->with(
            'success',
            'Porsi menu berhasil diperbarui.'
        );
    }

    public function destroyItem(
        DailyMenu $dailyMenu,
        DailyMenuItem $item
    ) {
        abort_unless(
            $item->daily_menu_id === $dailyMenu->id,
            404
        );

        $item->delete();

        return back()->with(
            'success',
            'Produk berhasil dihapus dari menu.'
        );
    }
}