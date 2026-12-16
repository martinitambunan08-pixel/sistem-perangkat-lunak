@extends('layouts.admin')

@section('title', 'Stok Makanan | SajiHangat')

@section('content')

    <header class="mb-8">
        <div class="mb-2 flex items-center gap-2 text-xs font-semibold text-sajihangat-muted">
            <span>Admin</span>
            <span>/</span>
            <span class="text-sajihangat-primary">Stok Makanan</span>
        </div>

        <h2 class="text-2xl font-extrabold tracking-tight sm:text-3xl">
            Stok Makanan
        </h2>

        <p class="mt-2 text-sm leading-6 text-sajihangat-muted">
            Pantau stok per mesin dan lakukan restock. Stok mengikuti jumlah pada slot mesin.
        </p>
    </header>

    <!-- Statistik -->
    <section class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <article class="panel p-5">
            <p class="text-xs font-semibold text-sajihangat-muted">Total Item Inventory</p>
            <p class="mt-2 text-3xl font-extrabold tracking-tight">{{ $stats['total'] }}</p>
            <p class="mt-2 text-xs text-sajihangat-muted">Kombinasi mesin × produk</p>
        </article>

        <article class="panel p-5">
            <p class="text-xs font-semibold text-sajihangat-muted">Stok Menipis</p>
            <p class="mt-2 text-3xl font-extrabold tracking-tight text-[#B77908]">{{ $stats['low'] }}</p>
            <p class="mt-2 text-xs text-sajihangat-muted">Di bawah atau sama dengan minimum</p>
        </article>

        <article class="panel p-5">
            <p class="text-xs font-semibold text-sajihangat-muted">Stok Habis</p>
            <p class="mt-2 text-3xl font-extrabold tracking-tight text-[#B42318]">{{ $stats['empty'] }}</p>
            <p class="mt-2 text-xs text-sajihangat-muted">Perlu segera diisi ulang</p>
        </article>
    </section>

    <!-- Filter -->
    <section class="panel mb-6 p-5">
        <form method="GET" action="{{ route('admin.menu-stock') }}" class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div>
                <label for="filter_machine" class="form-label">Mesin</label>
                <select id="filter_machine" name="machine_id" class="form-input">
                    <option value="">Semua mesin</option>
                    @foreach ($machines as $machine)
                        <option value="{{ $machine->id }}" @selected((string) request('machine_id') === (string) $machine->id)>
                            {{ $machine->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="filter_category" class="form-label">Kategori</label>
                <select id="filter_category" name="category_id" class="form-input">
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) request('category_id') === (string) $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="filter_status" class="form-label">Status Stok</label>
                <select id="filter_status" name="status" class="form-input">
                    <option value="">Semua status</option>
                    <option value="ok" @selected(request('status') === 'ok')>Aman</option>
                    <option value="low" @selected(request('status') === 'low')>Menipis</option>
                    <option value="empty" @selected(request('status') === 'empty')>Habis</option>
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="btn-primary">Terapkan</button>
                <a href="{{ route('admin.menu-stock') }}" class="btn-secondary">Reset</a>
            </div>
        </form>
    </section>

    <!-- Tabel -->
    <section class="panel overflow-hidden">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-sajihangat-border px-5 py-5 sm:px-6">
            <div>
                <h3 class="text-base font-extrabold">Daftar Stok</h3>
                <p class="mt-1 text-xs text-sajihangat-muted">
                    Inventory dihitung ulang otomatis setiap slot berubah.
                </p>
            </div>

            <span class="rounded-full bg-[#FCF8F2] px-3 py-1.5 text-[10px] font-bold text-sajihangat-muted">
                {{ $inventories->total() }} ITEM
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[900px] text-left text-sm">
                <thead class="bg-[#FCF8F2] text-[10px] uppercase tracking-wider text-sajihangat-muted">
                    <tr>
                        <th class="px-6 py-4 font-extrabold">Mesin</th>
                        <th class="px-6 py-4 font-extrabold">Produk</th>
                        <th class="px-6 py-4 font-extrabold">Stok</th>
                        <th class="px-6 py-4 font-extrabold">Min / Max</th>
                        <th class="px-6 py-4 font-extrabold">Slot</th>
                        <th class="px-6 py-4 font-extrabold">Status</th>
                        <th class="px-6 py-4 font-extrabold">Terakhir Restock</th>
                        <th class="px-6 py-4 text-right font-extrabold">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-sajihangat-border">
                    @forelse ($inventories as $inventory)
                        @php
                            $quantity = (int) $inventory->quantity;
                            $minimum = (int) $inventory->minimum_stock;
                            $maximum = (int) $inventory->maximum_stock;

                            if ($quantity <= 0) {
                                $stockStatus = 'empty';
                                $stockBadge = 'bg-[#FDE8E8] text-[#B42318]';
                                $stockLabel = 'Habis';
                            } elseif ($quantity <= $minimum) {
                                $stockStatus = 'low';
                                $stockBadge = 'bg-[#FFF5D9] text-[#A66B00]';
                                $stockLabel = 'Menipis';
                            } else {
                                $stockStatus = 'ok';
                                $stockBadge = 'bg-[#E7F7EC] text-[#27834B]';
                                $stockLabel = 'Aman';
                            }

                            $slots = $inventory->machine
                                ? $inventory->machine->slots->where('product_id', $inventory->product_id)
                                : collect();

                            $activeSlots = $slots->where('status', '!=', 'disabled');
                            $freeCapacity = (int) $activeSlots->sum(
                                fn ($slot) => max(
                                    0,
                                    (int) $slot->capacity - (int) $slot->current_stock
                                )
                            );

                            $slotLabel = $slots
                                ->map(fn ($slot) => $slot->slot_number . ' (' . $slot->current_stock . '/' . $slot->capacity . ')')
                                ->implode(', ');

                            $restockData = [
                                'url'     => route('admin.menu-stock.restock', $inventory),
                                'product' => $inventory->product->name ?? 'Produk',
                                'machine' => $inventory->machine->name ?? 'Mesin',
                                'current' => $quantity,
                                'free'    => $freeCapacity,
                            ];
                        @endphp

                        <tr class="transition hover:bg-[#FFFCF8]">
                            <td class="px-6 py-4">
                                <p class="text-xs font-bold">{{ $inventory->machine->name ?? '—' }}</p>
                                <p class="mt-1 text-[10px] text-sajihangat-muted">
                                    {{ $inventory->machine->location ?? '—' }}
                                </p>
                            </td>

                            <td class="px-6 py-4">
                                <p class="font-bold">{{ $inventory->product->name ?? '—' }}</p>
                                <p class="mt-1 text-[10px] text-sajihangat-muted">
                                    {{ $inventory->product->category->name ?? '—' }}
                                </p>
                            </td>

                            <td class="px-6 py-4">
                                <span class="text-base font-extrabold {{ $stockStatus === 'empty' ? 'text-[#B42318]' : ($stockStatus === 'low' ? 'text-[#B77908]' : 'text-sajihangat-dark') }}">
                                    {{ number_format($quantity, 0, ',', '.') }}
                                </span>
                                <span class="text-[10px] text-sajihangat-muted">pcs</span>
                            </td>

                            <td class="px-6 py-4 text-xs font-semibold text-sajihangat-muted">
                                {{ $minimum }} / {{ $maximum }}
                            </td>

                            <td class="px-6 py-4 text-xs text-sajihangat-muted">
                                {{ $slotLabel ?: 'Belum ada slot' }}
                            </td>

                            <td class="px-6 py-4">
                                <span class="inline-flex rounded-full px-2.5 py-1 text-[10px] font-bold {{ $stockBadge }}">
                                    {{ $stockLabel }}
                                </span>
                            </td>

                            <td class="px-6 py-4 text-xs text-sajihangat-muted">
                                {{ $inventory->last_restocked_at ? $inventory->last_restocked_at->format('d M Y H:i') : '—' }}
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end">
                                    @if ($freeCapacity > 0)
                                        <button type="button"
                                                class="btn-primary !px-3 !py-2 !text-xs"
                                                data-restock="{{ json_encode($restockData) }}"
                                                onclick="openRestockModal(JSON.parse(this.dataset.restock))">
                                            Restock
                                        </button>
                                    @else
                                        <span class="text-[10px] font-semibold text-sajihangat-muted">
                                            Slot penuh
                                        </span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-14 text-center">
                                <p class="text-sm font-bold">Tidak ada data stok</p>
                                <p class="mt-1 text-xs text-sajihangat-muted">
                                    Ubah filter atau tambahkan slot pada halaman Mesin.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($inventories->hasPages())
            <div class="border-t border-sajihangat-border px-5 py-4">
                {{ $inventories->links() }}
            </div>
        @endif
    </section>

    <!-- Modal Restock -->
    <div id="restockModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 p-4">
        <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
            <div class="mb-5 flex items-center justify-between gap-3">
                <h3 class="text-lg font-extrabold">Restock Stok</h3>
                <button type="button" onclick="closeRestockModal()" class="flex h-9 w-9 items-center justify-center rounded-lg border border-sajihangat-border text-sajihangat-muted transition hover:border-sajihangat-primary hover:text-sajihangat-primary" aria-label="Tutup">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 6 6 18M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <div class="mb-4 rounded-xl bg-[#FCF8F2] p-4 text-xs">
                <p class="font-bold" id="restockProduct">—</p>
                <p class="mt-1 text-sajihangat-muted" id="restockMachine">—</p>
                <div class="mt-3 flex items-center justify-between">
                    <span class="text-sajihangat-muted">Stok saat ini</span>
                    <span class="font-bold" id="restockCurrent">0 pcs</span>
                </div>
                <div class="mt-1 flex items-center justify-between">
                    <span class="text-sajihangat-muted">Sisa kapasitas slot</span>
                    <span class="font-bold text-sajihangat-green" id="restockFree">0 pcs</span>
                </div>
            </div>

            <form id="restockForm" method="POST" action="">
                @csrf

                <div>
                    <label for="restock_quantity" class="form-label">Jumlah Tambahan</label>
                    <input id="restock_quantity" name="quantity" type="number" min="1" class="form-input" required>
                    <p class="mt-1.5 text-[10px] text-sajihangat-muted">
                        Stok akan ditambahkan ke slot secara berurutan sampai kapasitas penuh.
                    </p>
                </div>

                <div class="mt-5 flex justify-end gap-2">
                    <button type="button" onclick="closeRestockModal()" class="btn-secondary">Batal</button>
                    <button type="submit" class="btn-primary">Tambah Stok</button>
                </div>
            </form>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        function openRestockModal(data) {
            const modal = document.getElementById('restockModal');
            const form = document.getElementById('restockForm');
            const quantity = document.getElementById('restock_quantity');

            form.action = data.url;
            quantity.max = data.free;
            quantity.value = data.free > 0 ? Math.min(data.free, 1) : '';

            document.getElementById('restockProduct').textContent = data.product;
            document.getElementById('restockMachine').textContent = data.machine;
            document.getElementById('restockCurrent').textContent = data.current + ' pcs';
            document.getElementById('restockFree').textContent = data.free + ' pcs';

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeRestockModal() {
            const modal = document.getElementById('restockModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        document.getElementById('restockModal').addEventListener('click', function (event) {
            if (event.target === this) {
                closeRestockModal();
            }
        });
    </script>
@endpush
