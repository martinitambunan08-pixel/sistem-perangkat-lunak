@extends('layouts.admin')

@section('title', 'Menu Harian | SajiHangat Admin')

@section('content')
    {{-- Header halaman --}}
    <div class="mb-8 flex flex-col justify-between gap-5 sm:flex-row sm:items-center">
        <div>
            <div class="mb-3 flex items-center gap-2 text-xs font-semibold text-sajihangat-muted">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-sajihangat-primary">
                    Admin
                </a>
                <span>/</span>
                <span class="text-sajihangat-primary">Menu Harian</span>
            </div>

            <h1 class="text-3xl font-extrabold tracking-tight text-sajihangat-dark">
                Manajemen Menu Harian
            </h1>

            <p class="mt-2 text-sm text-sajihangat-muted">
                Kelola pilihan makanan, harga, dan jumlah porsi yang tersedia setiap hari.
            </p>
        </div>

        <a href="{{ route('admin.dashboard') }}" class="btn-secondary shrink-0">
            <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17"
                 viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="m15 18-6-6 6-6"/>
            </svg>
            Kembali ke Dashboard
        </a>
    </div>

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

        <form action="{{ route('admin.daily-menus.store') }}" method="POST" class="p-5 sm:p-7">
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

    {{-- Daftar menu tersimpan --}}
    <section class="panel overflow-hidden">
        <div class="flex flex-col justify-between gap-2 border-b border-sajihangat-border px-5 py-5 sm:flex-row sm:items-center sm:px-7">
            <div>
                <h2 class="text-lg font-extrabold text-sajihangat-dark">
                    Daftar Menu Tersimpan
                </h2>
                <p class="mt-1 text-sm text-sajihangat-muted">
                    Menu harian yang sudah disimpan beserta status dan sisa porsinya.
                </p>
            </div>

            <span class="w-fit rounded-full bg-[#F8EBDD] px-3 py-1 text-xs font-bold text-sajihangat-primary">
                {{ $menus->total() }} menu
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[650px] border-collapse text-left text-sm">
                <thead class="bg-[#FAF8F4] text-[11px] uppercase tracking-wider text-sajihangat-muted">
                    <tr>
                        <th class="px-5 py-4 font-extrabold sm:px-7">Tanggal</th>
                        <th class="px-5 py-4 font-extrabold">Status</th>
                        <th class="px-5 py-4 font-extrabold sm:px-7">Daftar Makanan</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-sajihangat-border">
                    @forelse ($menus as $menu)
                        <tr class="align-top transition hover:bg-[#FFFCF8]">
                            <td class="whitespace-nowrap px-5 py-5 font-semibold text-sajihangat-dark sm:px-7">
                                {{ $menu->menu_date->format('d/m/Y') }}
                            </td>

                            <td class="px-5 py-5">
                                <span class="inline-flex rounded-full px-3 py-1 text-xs font-bold
                                    {{ $menu->status === 'active'
                                        ? 'bg-[#E4F5E9] text-[#27834B]'
                                        : 'bg-[#FFF2D6] text-[#946200]' }}">
                                    {{ ucfirst($menu->status) }}
                                </span>
                            </td>

                            <td class="px-5 py-5 sm:px-7">
                                <div class="space-y-3">
                                    @forelse ($menu->items as $item)
                                        <div class="flex flex-col justify-between gap-1 sm:flex-row sm:gap-4">
                                            <span class="font-medium text-sajihangat-dark">
                                                {{ $item->product->name ?? 'Produk dihapus' }}
                                            </span>

                                            <span class="whitespace-nowrap text-xs text-sajihangat-muted">
                                                Rp{{ number_format($item->product->price ?? 0, 0, ',', '.') }}
                                                / porsi
                                                <span class="ml-1 font-semibold text-sajihangat-dark">
                                                    (tersisa {{ $item->remaining_portions }})
                                                </span>
                                            </span>
                                        </div>
                                    @empty
                                        <span class="text-sm text-sajihangat-muted">
                                            Belum ada item
                                        </span>
                                    @endforelse
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-5 py-12 text-center text-sm text-sajihangat-muted">
                                Belum ada menu yang tersimpan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-sajihangat-border px-5 py-4 sm:px-7">
            {{ $menus->links() }}
        </div>
    </section>
@endsection