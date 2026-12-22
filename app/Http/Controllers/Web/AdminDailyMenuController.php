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
    // Daftar produk untuk kebutuhan halaman admin.
    $products = Product::with('category')
        ->orderBy('name')
        ->get();

    // Query daftar menu beserta produk, pembuat, dan jumlah porsinya.
    $menuQuery = DailyMenu::with(['items.product', 'creator'])
        ->withCount('items')
        ->withSum('items', 'initial_portions')
        ->withSum('items', 'remaining_portions')
        ->orderByDesc('menu_date');

    // Filter berdasarkan bulan.
    $month = request('month');

    if (
        is_string($month) &&
        preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $month)
    ) {
        [$year, $monthNumber] = explode('-', $month);

        $menuQuery
            ->whereYear('menu_date', (int) $year)
            ->whereMonth('menu_date', (int) $monthNumber);
    }

    // Filter berdasarkan status.
    if (in_array(request('status'), ['draft', 'active', 'archived'], true)) {
        $menuQuery->where('status', request('status'));
    }

    $menus = $menuQuery->paginate(10)->withQueryString();

    // Statistik keseluruhan menu, tidak terpengaruh filter tabel.
    $stats = [
        'total' => DailyMenu::count(),
        'active' => DailyMenu::where('status', 'active')->count(),
        'draft' => DailyMenu::where('status', 'draft')->count(),
        'portions' => DailyMenuItem::sum('remaining_portions'),
    ];

    // Gunakan view dengan desain lengkap dan tombol aksi.
    return view('admin.daily-menu.index', compact(
        'products',
        'menus',
        'stats'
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

    $newStatus = $validated['status'];

    if ($newStatus !== 'active') {
        $dailyMenu->update(['status' => $newStatus]);

        $label = $newStatus === 'archived'
            ? 'diarsipkan.'
            : 'dikembalikan ke draft.';

        return back()->with(
            'success',
            'Menu harian berhasil ' . $label
        );
    }

    $dailyMenu->load('items');

    $activeMachineIds = \App\Models\Machine::where(
        'status',
        'active'
    )->pluck('id');

    $slots = \App\Models\MachineSlot::whereIn(
        'machine_id',
        $activeMachineIds
    )
        ->orderBy('machine_id')
        ->orderBy('slot_number')
        ->get();

    if ($dailyMenu->items->count() > $slots->count()) {
        return back()->with(
            'error',
            'Jumlah produk menu melebihi jumlah slot mesin yang tersedia.'
        );
    }

    if ($slots->isEmpty() && $dailyMenu->items->isNotEmpty()) {
        return back()->with(
            'error',
            'Tidak ada slot pada mesin yang berstatus aktif.'
        );
    }

    $wasActive = $dailyMenu->status === 'active';

    \Illuminate\Support\Facades\DB::transaction(
        function () use (
            $dailyMenu,
            $slots,
            $activeMachineIds,
            $wasActive
        ) {
            \App\Models\DailyMenu::where('status', 'active')
                ->whereDate('menu_date', '>=', today())
                ->where('id', '!=', $dailyMenu->id)
                ->update(['status' => 'archived']);

            $dailyMenu->update(['status' => 'active']);

            $assignedSlotIds = [];
            $assignments = [];

            // Pertahankan slot produk yang sudah sesuai dengan menu.
            foreach ($dailyMenu->items as $item) {
                $slot = $slots->first(
                    fn ($candidate) =>
                        (int) $candidate->product_id === (int) $item->product_id
                        && !in_array(
                            $candidate->id,
                            $assignedSlotIds
                        )
                );

                if ($slot) {
                    $assignments[$item->id] = $slot;
                    $assignedSlotIds[] = $slot->id;
                }
            }

            // Produk yang belum memiliki slot memakai slot yang tersisa.
            foreach ($dailyMenu->items as $item) {
                if (isset($assignments[$item->id])) {
                    continue;
                }

                $slot = $slots->first(
                    fn ($candidate) =>
                        !in_array(
                            $candidate->id,
                            $assignedSlotIds
                        )
                );

                if (!$slot) {
                    throw new \RuntimeException(
                        'Slot mesin tidak cukup untuk menu aktif.'
                    );
                }

                $assignments[$item->id] = $slot;
                $assignedSlotIds[] = $slot->id;
            }

            // Sinkronkan produk dan stok ke slot mesin.
            foreach ($dailyMenu->items as $item) {
                $slot = $assignments[$item->id];

                $sameProduct = (int) $slot->product_id
                    === (int) $item->product_id;

                $slot->product_id = $item->product_id;

                if (!$wasActive || !$sameProduct) {
                    $slot->current_stock =
                        (int) $item->remaining_portions;
                }

                $slot->status = (int) $slot->current_stock > 0
                    ? 'active'
                    : 'empty';

                $slot->save();
            }

            // Slot yang tidak digunakan tidak boleh menawarkan menu lama.
            foreach ($slots as $slot) {
                if (!in_array($slot->id, $assignedSlotIds)) {
                    $slot->status = 'disabled';
                    $slot->save();
                }
            }
        }
    );

    return back()->with(
        'success',
        'Menu harian berhasil diaktifkan dan slot mesin disinkronkan.'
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