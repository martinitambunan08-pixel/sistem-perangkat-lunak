@extends('layouts.admin')

@section('title', 'Menu Harian | SajiHangat')

@section('content')
    <header class="mb-8 flex flex-wrap items-end justify-between gap-4">
        <div>
            <div class="mb-2 flex items-center gap-2 text-xs font-semibold text-sajihangat-muted">
                <span>Admin</span>
                <span>/</span>
                <span class="text-sajihangat-primary">Menu Harian</span>
            </div>

            <h2 class="text-2xl font-extrabold tracking-tight sm:text-3xl">
                Menu Harian
            </h2>

            <p class="mt-2 text-sm leading-6 text-sajihangat-muted">
                Susun menu per tanggal dan atur jumlah porsi. Menu berstatus aktif akan tampil di halaman pelanggan.
            </p>
        </div>

        <button type="button" onclick="openMenuModal()" class="btn-primary">
            <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 5v14M5 12h14"/>
            </svg>
            Buat Menu
        </button>
    </header>

    {{-- Form tambah menu --}}
    <section class="panel mb-7 overflow-hidden">
        <div class="border-b border-sajihangat-border px-5 py-5 sm:px-7">
            <h2 class="text-lg font-extrabold text-sajihangat-dark">
                Tambah Menu Harian
            </h2>
            <p class="mt-1 text-sm leading-6 text-sajihangat-muted">
                Harga akan memperbarui harga produk di database.
                Pilih status Aktif agar menu dapat ditampilkan oleh halaman customer.
            </p>
        </div>

        <form action="{{ route('admin.daily-menu.store') }}" method="POST" class="p-5 sm:p-7">
            @csrf

            {{-- Tanggal dan status --}}
            <div class="mb-8 grid grid-cols-1 gap-5 md:grid-cols-2">
                <div>
                    <label for="menu_date" class="mb-2 block text-sm font-semibold text-sajihangat-dark">
                        Tanggal Menu
                    </label>

                    <input
                        type="date"
                        id="menu_date"
                        name="menu_date"
                        value="{{ old('menu_date', now()->toDateString()) }}"
                        required
                        class="form-input"
                    >
                </div>

                <div>
                    <label for="status" class="mb-2 block text-sm font-semibold text-sajihangat-dark">
                        Status Menu
                    </label>

                    <select id="status" name="status" required class="form-input">
                        <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>
                            Draft
                        </option>
                        <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>
                            Aktif
                        </option>
                    </select>
                </div>
            </div>

            {{-- Pilihan produk --}}
            <div class="mb-5">
                <h3 class="text-lg font-bold text-sajihangat-dark">
                    Pilih Produk
                </h3>
                <p class="mt-1 text-sm text-sajihangat-muted">
                    Centang produk, lalu masukkan harga dan jumlah porsi yang tersedia.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-4 xl:grid-cols-2">
                @forelse ($products as $product)
                    <div class="rounded-xl border border-sajihangat-border bg-white p-4 transition hover:border-[#D9B69A] sm:p-5">
                        <div class="mb-5 flex items-start gap-3">
                            <input
                                type="checkbox"
                                id="product_{{ $product->id }}"
                                name="product_ids[]"
                                value="{{ $product->id }}"
                                {{ in_array($product->id, old('product_ids', [])) ? 'checked' : '' }}
                                class="mt-1 h-4 w-4 shrink-0 cursor-pointer accent-[#BD360D]"
                            >

                            <div class="min-w-0">
                                <label
                                    for="product_{{ $product->id }}"
                                    class="cursor-pointer text-sm font-bold text-sajihangat-dark"
                                >
                                    {{ $product->name }}
                                </label>

                                <p class="mt-1 text-xs text-sajihangat-muted">
                                    {{ $product->category->name ?? 'Tanpa kategori' }}
                                </p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                            <div>
                                <label
                                    for="price_{{ $product->id }}"
                                    class="mb-2 block text-xs font-semibold text-sajihangat-dark"
                                >
                                    Harga (Rp)
                                </label>

                                <input
                                    type="number"
                                    id="price_{{ $product->id }}"
                                    name="prices[{{ $product->id }}]"
                                    min="0"
                                    step="500"
                                    value="{{ old('prices.' . $product->id, (int) $product->price) }}"
                                    required
                                    class="form-input"
                                >
                            </div>

                            <div>
                                <label
                                    for="portions_{{ $product->id }}"
                                    class="mb-2 block text-xs font-semibold text-sajihangat-dark"
                                >
                                    Jumlah Porsi
                                </label>

                                <input
                                    type="number"
                                    id="portions_{{ $product->id }}"
                                    name="portions[{{ $product->id }}]"
                                    min="0"
                                    step="1"
                                    value="{{ old('portions.' . $product->id, 10) }}"
                                    required
                                    class="form-input"
                                >
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="rounded-xl border border-dashed border-sajihangat-border px-5 py-10 text-center xl:col-span-2">
                        <p class="text-sm text-sajihangat-muted">
                            Belum ada produk di database.
                        </p>
                    </div>
                @endforelse
            </div>

            <div class="mt-7 flex justify-end border-t border-sajihangat-border pt-5">
                <button type="submit" class="btn-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17"
                         viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l7 7v9a2 2 0 0 1-2 2Z"/>
                        <path d="M17 21v-8H7v8"/>
                        <path d="M7 3v5h8"/>
                    </svg>
                    Simpan Menu
                </button>
            </div>
        </form>
    </section>

    
{{-- Statistik --}}
    <section class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <article class="panel p-5">
            <p class="text-xs font-semibold text-sajihangat-muted">Total Menu</p>
            <p class="mt-2 text-3xl font-extrabold tracking-tight">{{ $stats['total'] }}</p>
            <p class="mt-2 text-xs text-sajihangat-muted">Seluruh tanggal menu</p>
        </article>

        <article class="panel p-5">
            <p class="text-xs font-semibold text-sajihangat-muted">Menu Aktif</p>
            <p class="mt-2 text-3xl font-extrabold tracking-tight text-sajihangat-green">{{ $stats['active'] }}</p>
            <p class="mt-2 text-xs text-sajihangat-muted">Tampil di halaman pelanggan</p>
        </article>

        <article class="panel p-5">
            <p class="text-xs font-semibold text-sajihangat-muted">Draft</p>
            <p class="mt-2 text-3xl font-extrabold tracking-tight text-[#B77908]">{{ $stats['draft'] }}</p>
            <p class="mt-2 text-xs text-sajihangat-muted">Belum dipublikasikan</p>
        </article>

        <article class="panel p-5">
            <p class="text-xs font-semibold text-sajihangat-muted">Porsi Tersisa</p>
            <p class="mt-2 text-3xl font-extrabold tracking-tight text-sajihangat-primary">
                {{ number_format($stats['portions'], 0, ',', '.') }}
            </p>
            <p class="mt-2 text-xs text-sajihangat-muted">Akumulasi seluruh menu</p>
        </article>
    </section>

    {{-- Filter --}}
    <section class="panel mb-6 p-5">
        <form method="GET" action="{{ route('admin.daily-menu.index') }}"
              class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div>
                <label for="filter_month" class="form-label">Bulan</label>
                <input id="filter_month" type="month" name="month"
                       value="{{ request('month') }}" class="form-input">
            </div>

            <div>
                <label for="filter_status" class="form-label">Status</label>
                <select id="filter_status" name="status" class="form-input">
                    <option value="">Semua status</option>
                    <option value="draft" @selected(request('status') === 'draft')>Draft</option>
                    <option value="active" @selected(request('status') === 'active')>Aktif</option>
                    <option value="archived" @selected(request('status') === 'archived')>Arsip</option>
                </select>
            </div>

            <div class="flex items-end gap-2 sm:col-span-2">
                <button type="submit" class="btn-primary">Terapkan</button>
                <a href="{{ route('admin.daily-menu.index') }}" class="btn-secondary">Reset</a>
            </div>
        </form>
    </section>

    {{-- Tabel menu --}}
    <section class="panel overflow-hidden">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-sajihangat-border px-5 py-5 sm:px-6">
            <div>
                <h3 class="text-base font-extrabold">Daftar Menu</h3>
                <p class="mt-1 text-xs text-sajihangat-muted">
                    Klik Detail untuk mengatur produk dan porsi.
                </p>
            </div>

            <span class="rounded-full bg-[#FCF8F2] px-3 py-1.5 text-[10px] font-bold text-sajihangat-muted">
                {{ $menus->total() }} MENU
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[1100px] text-left text-sm">
                <thead class="bg-[#FCF8F2] text-[10px] uppercase tracking-wider text-sajihangat-muted">
                    <tr>
                        <th class="px-6 py-4 font-extrabold">Tanggal</th>
                        <th class="px-6 py-4 font-extrabold">Produk</th>
                        <th class="px-6 py-4 font-extrabold">Porsi</th>
                        <th class="px-6 py-4 font-extrabold">Status</th>
                        <th class="px-6 py-4 font-extrabold">Dibuat Oleh</th>
                        <th class="px-6 py-4 text-right font-extrabold">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-sajihangat-border">
                    @forelse ($menus as $menu)
                        @php
                            $statusBadge = match ($menu->status) {
                                'active' => 'bg-[#E7F7EC] text-[#27834B]',
                                'archived' => 'bg-[#F3F4F6] text-[#6B7280]',
                                default => 'bg-[#FFF5D9] text-[#A66B00]',
                            };

                            $statusLabel = match ($menu->status) {
                                'active' => 'Aktif',
                                'archived' => 'Arsip',
                                default => 'Draft',
                            };

                            $totalPortions = (int) ($menu->items_sum_initial_portions ?? 0);
                            $remainingPortions = (int) ($menu->items_sum_remaining_portions ?? 0);
                        @endphp

                        <tr class="transition hover:bg-[#FFFCF8]">
                            <td class="px-6 py-5">
                                <p class="font-bold">{{ $menu->menu_date->format('d M Y') }}</p>
                                <p class="mt-1 text-[10px] text-sajihangat-muted">
                                    {{ $menu->menu_date->translatedFormat('l') }}
                                </p>
                            </td>

                            <td class="px-6 py-5 text-xs font-bold text-sajihangat-dark">
                                {{ $menu->items_count }} produk
                            </td>

                            <td class="px-6 py-5">
                                <span class="text-xs font-bold">
                                    {{ number_format($remainingPortions, 0, ',', '.') }}
                                </span>
                                <span class="text-[10px] text-sajihangat-muted">
                                    / {{ number_format($totalPortions, 0, ',', '.') }} porsi
                                </span>
                            </td>

                            <td class="px-6 py-5">
                                <span class="inline-flex rounded-full px-2.5 py-1 text-[10px] font-bold {{ $statusBadge }}">
                                    {{ $statusLabel }}
                                </span>
                            </td>

                            <td class="px-6 py-5 text-xs text-sajihangat-muted">
                                {{ $menu->creator->name ?? '—' }}
                            </td>

                            <td class="px-6 py-5">
                                <div class="flex flex-wrap items-center justify-end gap-2">
                                    <a href="{{ route('admin.daily-menu.show', $menu) }}"
                                       class="btn-secondary !px-3 !py-2 !text-xs">
                                        Detail
                                    </a>

                                    @if ($menu->status === 'active')
                                        <form method="POST"
                                              action="{{ route('admin.daily-menu.status', $menu) }}"
                                              onsubmit="return confirm('Kembalikan menu ini ke Draft?')">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="draft">

                                            <button type="submit" class="btn-secondary !px-3 !py-2 !text-xs">
                                                Jadikan Draft
                                            </button>
                                        </form>

                                        <form method="POST"
                                              action="{{ route('admin.daily-menu.status', $menu) }}"
                                              onsubmit="return confirm('Arsipkan menu ini?')">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="archived">

                                            <button type="submit" class="btn-secondary !px-3 !py-2 !text-xs">
                                                Arsipkan
                                            </button>
                                        </form>
                                    @elseif ($menu->status === 'draft')
                                        <form method="POST"
                                              action="{{ route('admin.daily-menu.status', $menu) }}"
                                              onsubmit="return confirm('Aktifkan menu ini?')">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="active">

                                            <button type="submit" class="btn-primary !px-3 !py-2 !text-xs">
                                                Aktifkan
                                            </button>
                                        </form>
                                    @endif

                                    <form method="POST"
                                          action="{{ route('admin.daily-menu.destroy', $menu) }}"
                                          onsubmit="return confirm('Hapus menu {{ $menu->menu_date->format('d M Y') }} beserta seluruh produknya?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn-danger !px-3 !py-2 !text-xs">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-14 text-center">
                                <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-[#FFF0E5] text-sajihangat-primary">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M3 6h18M3 12h18M3 18h12"/>
                                    </svg>
                                </div>

                                <p class="text-sm font-bold">Belum ada menu harian</p>
                                <p class="mt-1 text-xs text-sajihangat-muted">
                                    Buat menu pertama untuk tanggal tertentu.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($menus->hasPages())
            <div class="border-t border-sajihangat-border px-5 py-4">
                {{ $menus->links() }}
            </div>
        @endif
    </section>
@endsection
