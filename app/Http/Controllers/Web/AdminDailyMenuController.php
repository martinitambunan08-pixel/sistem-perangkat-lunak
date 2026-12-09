<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\DailyMenu;
use App\Models\DailyMenuItem;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminDailyMenuController extends Controller
{
    public function index(Request $request)
    {
        $query = DailyMenu::query()
            ->with('creator')
            ->withCount('items')
            ->withSum('items', 'initial_portions')
            ->withSum('items', 'remaining_portions');

        if ($request->filled('month') && preg_match('/^\d{4}-\d{2}$/', (string) $request->input('month'))) {
            $month = Carbon::createFromFormat('Y-m', (string) $request->input('month'));

            $query->whereBetween('menu_date', [
                $month->copy()->startOfMonth()->toDateString(),
                $month->copy()->endOfMonth()->toDateString(),
            ]);
        }

        if ($request->filled('status') && in_array($request->input('status'), ['draft', 'active', 'archived'], true)) {
            $query->where('status', $request->input('status'));
        }

        $menus = $query
            ->orderByDesc('menu_date')
            ->paginate(10)
            ->withQueryString();

        $stats = [
            'total'    => DailyMenu::count(),
            'active'   => DailyMenu::where('status', 'active')->count(),
            'draft'    => DailyMenu::where('status', 'draft')->count(),
            'portions' => (int) DailyMenuItem::sum('remaining_portions'),
        ];

        return view('admin.daily-menu.index', compact('menus', 'stats'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'menu_date' => ['required', 'date', Rule::unique('daily_menus', 'menu_date')],
        ]);

        $menu = DailyMenu::create([
            'menu_date' => $validated['menu_date'],
            'status'    => 'draft',
            'created_by' => auth()->id(),
        ]);

        return redirect()
            ->route('admin.daily-menu.show', $menu)
            ->with('success', 'Menu harian berhasil dibuat. Tambahkan produk ke menu.');
    }

    public function show(DailyMenu $dailyMenu)
    {
        $dailyMenu->load(['items.product.category', 'creator']);

        $products = Product::query()
            ->with('category')
            ->where('is_available', true)
            ->orderBy('name')
            ->get();

        $usedProductIds = $dailyMenu->items->pluck('product_id')->all();

        return view('admin.daily-menu.show', [
            'menu'     => $dailyMenu,
            'products' => $products->whereNotIn('id', $usedProductIds)->values(),
            'usedProducts' => $products->whereIn('id', $usedProductIds)->values(),
        ]);
    }

    public function update(Request $request, DailyMenu $dailyMenu)
    {
        $validated = $request->validate([
            'menu_date' => ['required', 'date', Rule::unique('daily_menus', 'menu_date')->ignore($dailyMenu->id)],
        ]);

        $dailyMenu->update(['menu_date' => $validated['menu_date']]);

        return back()->with('success', 'Tanggal menu berhasil diperbarui.');
    }

    public function updateStatus(Request $request, DailyMenu $dailyMenu)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['draft', 'active', 'archived'])],
        ]);

        $dailyMenu->update(['status' => $validated['status']]);

        $label = match ($validated['status']) {
            'active'   => 'diaktifkan dan tampil di menu pelanggan.',
            'archived' => 'diarsipkan.',
            default    => 'dikembalikan ke draft.',
        };

        return back()->with('success', "Menu {$dailyMenu->menu_date->format('d M Y')} berhasil {$label}");
    }

    public function destroy(DailyMenu $dailyMenu)
    {
        $dailyMenu->delete();

        return redirect()
            ->route('admin.daily-menu.index')
            ->with('success', 'Menu harian berhasil dihapus.');
    }

    public function storeItem(Request $request, DailyMenu $dailyMenu)
    {
        $validated = $request->validate([
            'product_id'       => ['required', 'exists:products,id'],
            'initial_portions' => ['required', 'integer', 'min:1', 'max:9999'],
        ]);

        if ($dailyMenu->items()->where('product_id', $validated['product_id'])->exists()) {
            return back()->withErrors(['product_id' => 'Produk ini sudah ada pada menu tersebut.'])->withInput();
        }

        $dailyMenu->items()->create([
            'product_id'         => $validated['product_id'],
            'initial_portions'   => $validated['initial_portions'],
            'remaining_portions' => $validated['initial_portions'],
        ]);

        return back()->with('success', 'Produk berhasil ditambahkan ke menu.');
    }

    public function updateItem(Request $request, DailyMenu $dailyMenu, DailyMenuItem $item)
    {
        abort_unless($item->daily_menu_id === $dailyMenu->id, 404);

        $validated = $request->validate([
            'initial_portions'   => ['required', 'integer', 'min:1', 'max:9999'],
            'remaining_portions' => ['required', 'integer', 'min:0', 'lte:initial_portions'],
        ]);

        $item->update($validated);

        return back()->with('success', 'Porsi menu berhasil diperbarui.');
    }

    public function destroyItem(DailyMenu $dailyMenu, DailyMenuItem $item)
    {
        abort_unless($item->daily_menu_id === $dailyMenu->id, 404);

        $item->delete();

        return back()->with('success', 'Produk berhasil dihapus dari menu.');
    }
}
