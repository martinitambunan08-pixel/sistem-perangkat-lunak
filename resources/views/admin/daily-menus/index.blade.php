
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Harian | SajiHangat Admin</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f8f5f0;
            color: #292524;
        }

        header {
            background: #9f2d12;
            color: white;
            padding: 22px 6%;
        }

        header h1 {
            margin: 0 0 6px;
            font-size: 25px;
        }

        header p {
            margin: 0;
            color: #ffe5d5;
            font-size: 14px;
        }

        main {
            max-width: 1100px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 22px;
        }

        .topbar h2 {
            margin: 0 0 6px;
        }

        .muted {
            color: #78716c;
            font-size: 14px;
        }

        .panel {
            background: white;
            padding: 25px;
            border-radius: 14px;
            margin-bottom: 25px;
            box-shadow: 0 3px 15px #00000008;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 22px;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        input, select {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #d6d3d1;
            border-radius: 8px;
            font-size: 14px;
            background: white;
        }

        .product-list {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }

        .product-card {
            border: 1px solid #e7e5e4;
            border-radius: 12px;
            padding: 16px;
        }

        .product-heading {
            display: flex;
            gap: 10px;
            align-items: flex-start;
            margin-bottom: 15px;
        }

        .product-heading input[type="checkbox"] {
            width: 18px;
            height: 18px;
            margin-top: 2px;
            accent-color: #c9360b;
        }

        .product-name {
            font-weight: bold;
            margin-bottom: 5px;
        }

        .product-fields {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .product-fields label {
            font-size: 12px;
        }

        .button {
            display: inline-block;
            border: none;
            border-radius: 8px;
            padding: 12px 18px;
            font-weight: bold;
            font-size: 14px;
            cursor: pointer;
            text-decoration: none;
        }

        .primary {
            background: #c9360b;
            color: white;
        }

        .secondary {
            background: #f5e7dc;
            color: #9f2d12;
        }

        .success, .error {
            padding: 13px 15px;
            border-radius: 8px;
            margin-bottom: 18px;
        }

        .success {
            background: #dcfce7;
            color: #166534;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 550px;
        }

        th, td {
            padding: 13px;
            border-bottom: 1px solid #e7e5e4;
            text-align: left;
            font-size: 14px;
        }

        th {
            background: #faf7f3;
        }

        .status {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 12px;
            background: #fef3c7;
            color: #92400e;
        }

        .status.active {
            background: #dcfce7;
            color: #166534;
        }

        .empty {
            color: #78716c;
            text-align: center;
            padding: 25px;
        }

        @media (max-width: 700px) {
            .form-grid, .product-list {
                grid-template-columns: 1fr;
            }

            .panel {
                padding: 17px;
            }
        }
    </style>
</head>

<body>
<header>
    <h1>SajiHangat | Admin</h1>
    <p>Pengelolaan menu makanan dan stok porsi harian</p>
</header>

<main>
    <div class="topbar">
        <div>
            <h2>Menu Harian</h2>
            <div class="muted">
                Pilih makanan yang tersedia untuk ditampilkan kepada customer.
            </div>
        </div>

        <a href="{{ route('admin.dashboard') }}" class="button secondary">
            Kembali ke Dashboard
        </a>
    </div>

    @if (session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="error">
            <strong>Data belum berhasil disimpan:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="panel">
        <h3>Tambah Menu Harian</h3>
        <p class="muted">
            Harga akan memperbarui harga produk di database.
            Pilih status Aktif agar menu dapat ditampilkan oleh halaman customer.
        </p>

        <form action="{{ route('admin.daily-menus.store') }}" method="POST">
            @csrf

            <div class="form-grid">
                <div>
                    <label for="menu_date">Tanggal Menu</label>
                    <input
                        type="date"
                        id="menu_date"
                        name="menu_date"
                        value="{{ old('menu_date', now()->toDateString()) }}"
                        required
                    >
                </div>

                <div>
                    <label for="status">Status Menu</label>
                    <select id="status" name="status" required>
                        <option value="draft"
                            {{ old('status') === 'draft' ? 'selected' : '' }}>
                            Draft
                        </option>
                        <option value="active"
                            {{ old('status', 'active') === 'active' ? 'selected' : '' }}>
                            Aktif
                        </option>
                    </select>
                </div>
            </div>

            <h3>Pilih Produk</h3>
            <p class="muted">
                Centang produk, lalu masukkan harga dan jumlah porsi yang tersedia.
            </p>

            <div class="product-list">
                @forelse ($products as $product)
                    <div class="product-card">
                        <div class="product-heading">
                            <input
                                type="checkbox"
                                id="product_{{ $product->id }}"
                                name="product_ids[]"
                                value="{{ $product->id }}"
                                {{ in_array(
                                    $product->id,
                                    old('product_ids', [])
                                ) ? 'checked' : '' }}
                            >

                            <div>
                                <label
                                    for="product_{{ $product->id }}"
                                    class="product-name"
                                >
                                    {{ $product->name }}
                                </label>

                                <div class="muted">
                                    {{ $product->category->name ?? 'Tanpa kategori' }}
                                </div>
                            </div>
                        </div>

                        <div class="product-fields">
                            <div>
                                <label for="price_{{ $product->id }}">
                                    Harga (Rp)
                                </label>
                                <input
                                    type="number"
                                    id="price_{{ $product->id }}"
                                    name="prices[{{ $product->id }}]"
                                    min="0"
                                    step="500"
                                    value="{{ old(
                                        'prices.' . $product->id,
                                        (int) $product->price
                                    ) }}"
                                    required
                                >
                            </div>

                            <div>
                                <label for="portions_{{ $product->id }}">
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
                                >
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="empty">Belum ada produk di database.</p>
                @endforelse
            </div>

            <div style="margin-top: 24px;">
                <button type="submit" class="button primary">
                    Simpan Menu
                </button>
            </div>
        </form>
    </section>

    <section class="panel">
        <h3>Daftar Menu Tersimpan</h3>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Daftar Makanan</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($menus as $menu)
                        <tr>
                            <td>
                                {{ $menu->menu_date->format('d/m/Y') }}
                            </td>

                            <td>
                                <span class="status {{ $menu->status }}">
                                    {{ ucfirst($menu->status) }}
                                </span>
                            </td>

                            <td>
                                @forelse ($menu->items as $item)
                                    <div>
                                        {{ $item->product->name ?? 'Produk dihapus' }}
                                        —
                                        {{ number_format(
                                            $item->product->price ?? 0,
                                            0,
                                            ',',
                                            '.'
                                        ) }}
                                        / porsi
                                        (tersisa {{ $item->remaining_portions }})
                                    </div>
                                @empty
                                    <span class="muted">Belum ada item</span>
                                @endforelse
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="empty">
                                Belum ada menu yang tersimpan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 20px;">
            {{ $menus->links() }}
        </div>
    </section>
</main>
</body>
</html>