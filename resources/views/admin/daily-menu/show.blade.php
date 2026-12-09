@extends('layouts.admin')

@section('title', 'Detail Menu Harian | SajiHangat')

@section('content')

    <header class="mb-8">
        <div class="mb-2 flex items-center gap-2 text-xs font-semibold text-sajihangat-muted">
            <a href="{{ route('admin.daily-menu.index') }}" class="transition hover:text-sajihangat-primary">Menu Harian</a>
            <span>/</span>
            <span class="text-sajihangat-primary">{{ $menu->menu_date->format('d M Y') }}</span>
        </div>

        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                @php
                    $statusBadge = match ($menu->status) {
                        'active'   => 'bg-[#E7F7EC] text-[#27834B]',
                        'archived' => 'bg-[#F3F4F6] text-[#6B7280]',
                        default    => 'bg-[#FFF5D9] text-[#A66B00]',
                    };

                    $statusLabel = match ($menu->status) {
                        'active'   => 'Aktif',
                        'archived' => 'Arsip',
                        default    => 'Draft',
                    };
                @endphp

                <div class="flex flex-wrap items-center gap-3">
                    <h2 class="text-2xl font-extrabold tracking-tight sm:text-3xl">
                        {{ $menu->menu_date->format('d M Y') }}
                    </h2>

                    <span class="inline-flex rounded-full px-3 py-1 text-[10px] font-bold {{ $statusBadge }}">
                        {{ $statusLabel }}
                    </span>
                </div>

                <p class="mt-2 text-sm leading-6 text-sajihangat-muted">
                    {{ $menu->menu_date->translatedFormat('l') }} · dibuat oleh {{ $menu->creator->name ?? '—' }}
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                @if ($menu->status === 'active')
                    <form method="POST" action="{{ route('admin.daily-menu.status', $menu) }}">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="archived">
                        <button type="submit" class="btn-secondary">Arsipkan Menu</button>
                    </form>
                @else
                    <form method="POST" action="{{ route('admin.daily-menu.status', $menu) }}">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="active">
                        <button type="submit" class="btn-primary">Aktifkan Menu</button>
                    </form>
                @endif

                <a href="{{ route('admin.daily-menu.index') }}" class="btn-secondary">Kembali</a>
            </div>
        </div>
    </header>

    @php
        $totalInitial = (int) $menu->items->sum('initial_portions');
        $totalRemaining = (int) $menu->items->sum('remaining_portions');
    @endphp

    <!-- Statistik -->
    <section class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <article class="panel p-5">
            <p class="text-xs font-semibold text-sajihangat-muted">Jenis Produk</p>
            <p class="mt-2 text-3xl font-extrabold tracking-tight">{{ $menu->items->count() }}</p>
            <p class="mt-2 text-xs text-sajihangat-muted">Produk pada menu ini</p>
        </article>

        <article class="panel p-5">
            <p class="text-xs font-semibold text-sajihangat-muted">Total Porsi</p>
            <p class="mt-2 text-3xl font-extrabold tracking-tight text-sajihangat-primary">{{ number_format($totalInitial, 0, ',', '.') }}</p>
            <p class="mt-2 text-xs text-sajihangat-muted">Porsi awal yang disiapkan</p>
        </article>

        <article class="panel p-5">
            <p class="text-xs font-semibold text-sajihangat-muted">Porsi Tersisa</p>
            <p class="mt-2 text-3xl font-extrabold tracking-tight text-sajihangat-green">{{ number_format($totalRemaining, 0, ',', '.') }}</p>
            <p class="mt-2 text-xs text-sajihangat-muted">Belum terjual</p>
        </article>
    </section>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">

        <!-- Daftar produk menu -->
        <section class="panel overflow-hidden xl:col-span-2">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-sajihangat-border px-5 py-5 sm:px-6">
                <div>
                    <h3 class="text-base font-extrabold">Produk Menu</h3>
                    <p class="mt-1 text-xs text-sajihangat-muted">Atur porsi awal dan sisa porsi setiap produk.</p>
                </div>

                <span class="rounded-full bg-[#FCF8F2] px-3 py-1.5 text-[10px] font-bold text-sajihangat-muted">
                    {{ $menu->items->count() }} PRODUK
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[680px] text-left text-sm">
                    <thead class="bg-[#FCF8F2] text-[10px] uppercase tracking-wider text-sajihangat-muted">
                        <tr>
                            <th class="px-6 py-4 font-extrabold">Produk</th>
                            <th class="px-6 py-4 font-extrabold">Harga</th>
                            <th class="px-6 py-4 font-extrabold">Porsi</th>
                            <th class="px-6 py-4 text-right font-extrabold">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-sajihangat-border">
                        @forelse ($menu->items as $item)
                            @php
                                $initial = max(1, (int) $item->initial_portions);
                                $remaining = (int) $item->remaining_portions;
                                $percent = (int) round(($remaining / $initial) * 100);

                                $barColor = $percent <= 20
                                    ? 'bg-[#B42318]'
                                    : ($percent <= 50 ? 'bg-[#B77908]' : 'bg-[#27834B]');

                                $itemData = [
                                    'product'   => $item->product->name ?? 'Produk',
                                    'initial'   => $initial,
                                    'remaining' => $remaining,
                                    'url'       => route('admin.daily-menu.items.update', [$menu, $item]),
                                ];
                            @endphp

                            <tr class="transition hover:bg-[#FFFCF8]">
                                <td class="px-6 py-5">
                                    <p class="font-bold">{{ $item->product->name ?? '—' }}</p>
                                    <p class="mt-1 text-[10px] text-sajihangat-muted">
                                        {{ $item->product->category->name ?? 'Tanpa kategori' }}
                                    </p>
                                </td>

                                <td class="px-6 py-5 text-xs font-semibold text-sajihangat-muted">
                                    Rp {{ number_format((float) ($item->product->price ?? 0), 0, ',', '.') }}
                                </td>

                                <td class="px-6 py-5">
                                    <div class="flex items-center justify-between gap-3">
                                        <span class="text-xs font-bold">{{ $remaining }} / {{ $initial }}</span>
                                        <span class="text-[10px] font-bold {{ $percent <= 20 ? 'text-[#B42318]' : 'text-sajihangat-muted' }}">{{ $percent }}%</span>
                                    </div>

                                    <div class="mt-2 h-1.5 w-full overflow-hidden rounded-full bg-[#F1E7DA]">
                                        <div class="h-full rounded-full {{ $barColor }}" style="width: {{ $percent }}%"></div>
                                    </div>
                                </td>

                                <td class="px-6 py-5">
                                    <div class="flex items-center justify-end gap-2">
                                        <button type="button"
                                                class="btn-secondary !px-3 !py-2 !text-xs"
                                                data-item="{{ json_encode($itemData) }}"
                                                onclick="openItemModal(JSON.parse(this.dataset.item))">
                                            Edit
                                        </button>

                                        <form method="POST" action="{{ route('admin.daily-menu.items.destroy', [$menu, $item]) }}"
                                              onsubmit="return confirm('Hapus {{ $item->product->name ?? 'produk' }} dari menu ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-danger !px-3 !py-2 !text-xs">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-14 text-center">
                                    <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-[#FFF0E5] text-sajihangat-primary">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M3 6h18M3 12h18M3 18h12"/>
                                        </svg>
                                    </div>
                                    <p class="text-sm font-bold">Menu masih kosong</p>
                                    <p class="mt-1 text-xs text-sajihangat-muted">Tambahkan produk lewat form di samping.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Sidebar: tambah produk & ubah tanggal -->
        <div class="space-y-6">

            <section class="panel p-5 sm:p-6">
                <h3 class="text-base font-extrabold">Tambah Produk</h3>
                <p class="mt-1 text-xs text-sajihangat-muted">Pilih produk yang belum ada pada menu ini.</p>

                @if ($products->isEmpty())
                    <div class="mt-4 rounded-xl border border-dashed border-sajihangat-border bg-[#FCF8F2] p-4 text-xs text-sajihangat-muted">
                        Semua produk tersedia sudah ditambahkan ke menu.
                    </div>
                @else
                    <form method="POST" action="{{ route('admin.daily-menu.items.store', $menu) }}" class="mt-4 space-y-4">
                        @csrf

                        <div>
                            <label for="product_id" class="form-label">Produk</label>
                            <select id="product_id" name="product_id" class="form-input" required>
                                <option value="">Pilih produk</option>
                                @foreach ($products as $product)
                                    <option value="{{ $product->id }}" @selected((string) old('product_id') === (string) $product->id)>
                                        {{ $product->name }} — Rp {{ number_format((float) $product->price, 0, ',', '.') }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="initial_portions" class="form-label">Porsi Awal</label>
                            <input id="initial_portions" name="initial_portions" type="number" min="1" max="9999"
                                   value="{{ old('initial_portions', 10) }}" class="form-input" required>
                        </div>

                        <button type="submit" class="btn-primary w-full">Tambah ke Menu</button>
                    </form>
                @endif
            </section>

            <section class="panel p-5 sm:p-6">
                <h3 class="text-base font-extrabold">Tanggal Menu</h3>
                <p class="mt-1 text-xs text-sajihangat-muted">Ubah tanggal jika menu dibuat untuk hari lain.</p>

                <form method="POST" action="{{ route('admin.daily-menu.update', $menu) }}" class="mt-4 space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="menu_date_edit" class="form-label">Tanggal</label>
                        <input id="menu_date_edit" name="menu_date" type="date"
                               value="{{ old('menu_date', $menu->menu_date->toDateString()) }}" class="form-input" required>
                    </div>

                    <button type="submit" class="btn-secondary w-full">Simpan Tanggal</button>
                </form>
            </section>

        </div>
    </div>

    <!-- Modal Edit Porsi -->
    <div id="itemModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 p-4">
        <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
            <div class="mb-5 flex items-center justify-between gap-3">
                <div>
                    <h3 class="text-lg font-extrabold">Edit Porsi</h3>
                    <p class="mt-1 text-xs text-sajihangat-muted" id="itemProduct">—</p>
                </div>
                <button type="button" onclick="closeItemModal()" class="flex h-9 w-9 items-center justify-center rounded-lg border border-sajihangat-border text-sajihangat-muted transition hover:border-sajihangat-primary hover:text-sajihangat-primary" aria-label="Tutup">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 6 6 18M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <form id="itemForm" method="POST" action="">
                @csrf
                @method('PUT')

                <div class="space-y-4">
                    <div>
                        <label for="edit_initial" class="form-label">Porsi Awal</label>
                        <input id="edit_initial" name="initial_portions" type="number" min="1" max="9999" class="form-input" required>
                    </div>

                    <div>
                        <label for="edit_remaining" class="form-label">Sisa Porsi</label>
                        <input id="edit_remaining" name="remaining_portions" type="number" min="0" max="9999" class="form-input" required>
                    </div>
                </div>

                <div class="mt-5 flex justify-end gap-2">
                    <button type="button" onclick="closeItemModal()" class="btn-secondary">Batal</button>
                    <button type="submit" class="btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        function openItemModal(data) {
            const modal = document.getElementById('itemModal');
            const form = document.getElementById('itemForm');

            form.action = data.url;
            document.getElementById('itemProduct').textContent = data.product;
            document.getElementById('edit_initial').value = data.initial;
            document.getElementById('edit_remaining').max = data.initial;
            document.getElementById('edit_remaining').value = data.remaining;

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeItemModal() {
            const modal = document.getElementById('itemModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        document.getElementById('itemModal').addEventListener('click', function (event) {
            if (event.target === this) {
                closeItemModal();
            }
        });
    </script>
@endpush
