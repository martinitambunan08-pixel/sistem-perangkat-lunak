
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SajiHangat | Menu Makanan</title>

    <style>
        :root {
            --primary: #BD360D;
            --primary-dark: #9E2C0B;
            --cream: #FFFFFF;
            --background: #FAF8F4;
            --text: #30251F;
            --muted: #88796E;
            --border: #EDE3D6;
            --green: #27834B;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            color: var(--text);
            background: var(--background);
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        /* HEADER */
        .topbar {
            position: sticky;
            top: 0;
            z-index: 10;
            background: #fff;
            border-bottom: 1px solid #eee5df;
        }

        .topbar-inner {
            max-width: 1440px;
            min-height: 76px;
            margin: 0 auto;
            padding: 10px 32px;
            display: flex;
            align-items: center;
            gap: 24px;
        }

        /* LOGO KECIL */
        .brand-logo {
            display: flex;
            align-items: center;
            gap: 9px;
            flex-shrink: 0;
        }

        .brand-icon {
            width: 38px;
            height: 38px;
            flex: 0 0 38px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 9px;
            background: var(--primary);
        }

        .brand-icon svg {
            display: block;
            width: 25px;
            height: 25px;
        }

        .brand-text h1 {
            margin: 0;
            color: var(--primary);
            font-size: 23px;
            font-weight: 800;
            line-height: 1.2;
            letter-spacing: -0.5px;
        }

        .brand-text p {
            margin: 2px 0 0;
            color: #65564d;
            font-size: 12px;
            line-height: 1.3;
        }

        .header-spacer {
            flex: 1;
        }

        .header-link {
            padding: 11px 15px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            white-space: nowrap;
        }

        .header-link:hover,
        .header-link.active {
            color: var(--primary);
            background: #fae8df;
        }

        .profile-icon {
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            color: white;
            background: var(--primary-dark);
            font-size: 18px;
        }

        /* KONTEN */
        .page {
            max-width: 1440px;
            min-height: 600px;
            margin: 0 auto;
            padding: 28px 32px 45px;
        }

        .welcome-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 22px;
        }

        .welcome-row h2 {
            margin: 0 0 7px;
            font-size: 27px;
        }

        .welcome-row p {
            margin: 0;
            color: var(--muted);
            font-size: 14px;
        }

        .online-badge {
            padding: 10px 15px;
            border-radius: 24px;
            background: #efe1cc;
            color: #74472f;
            font-size: 13px;
            font-weight: bold;
            white-space: nowrap;
        }

        .info-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 13px 17px;
            margin-bottom: 28px;
            border-radius: 10px;
            background: #f1ebe7;
            color: #765b50;
            font-size: 14px;
        }

        .temperature {
            padding: 7px 10px;
            border-radius: 6px;
            background: #eadbd4;
            color: var(--primary);
            font-weight: bold;
            white-space: nowrap;
        }

        .section-heading {
            margin-bottom: 18px;
        }

        .section-heading h3 {
            margin: 0 0 6px;
            font-size: 23px;
        }

        .section-heading p {
            margin: 0;
            color: var(--muted);
            font-size: 14px;
        }

        .menu-date {
            margin: 0 0 15px;
            color: var(--muted);
            font-size: 13px;
        }

        /* KARTU MAKANAN */
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 20px;
            margin-bottom: 28px;
        }

        .food-card {
            min-width: 0;
            display: flex;
            flex-direction: column;
            padding: 14px;
            border: 1px solid var(--border);
            border-radius: 14px;
            background: var(--cream);
            box-shadow: 0 2px 8px #30251F08;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .food-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 22px #30251F12;
        }

        .food-photo {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 190px;
            overflow: hidden;
            border-radius: 9px;
            background: #d9c6ac;
        }

        .food-photo img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .food-placeholder {
            font-size: 48px;
        }

        .availability {
            position: absolute;
            top: 10px;
            left: 10px;
            padding: 6px 11px;
            border-radius: 20px;
            background: #f5e9d6;
            color: #40352c;
            font-size: 12px;
            font-weight: bold;
        }

        .availability.sold-out {
            background: #f9d9d3;
            color: #9f2411;
        }

        .food-name {
            margin: 13px 0 7px;
            font-size: 18px;
            line-height: 1.35;
            overflow-wrap: anywhere;
        }

        .food-description {
            margin: 0 0 8px;
            color: #6d5748;
            font-size: 13px;
            line-height: 1.5;
        }

        .food-price {
            margin: 0 0 9px;
            color: var(--primary);
            font-size: 22px;
            font-weight: bold;
        }

        .food-stock {
            margin: 0 0 13px;
            color: #6d5748;
            font-size: 13px;
        }

        .order-button {
            width: 100%;
            min-height: 43px;
            margin-top: auto;
            border: 0;
            border-radius: 8px;
            background: var(--primary);
            color: #fff;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
        }

        .order-button:hover:not(:disabled) {
            background: var(--primary-dark);
        }

        .order-button:disabled {
            background: #aaa09a;
            cursor: not-allowed;
        }

        .empty-state {
            grid-column: 1 / -1;
            padding: 35px;
            border-radius: 12px;
            background: #f1e7db;
            color: var(--muted);
            text-align: center;
        }

        /* NAVIGASI BAWAH */
        .bottom-nav {
            border-top: 1px solid #eee5df;
            background: #fff;
        }

        .bottom-nav-inner {
            max-width: 1440px;
            margin: 0 auto;
            padding: 13px 25px;
            display: flex;
            justify-content: center;
            gap: 45px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 13px;
            border-radius: 8px;
            color: #755d51;
            font-size: 14px;
        }

        .nav-item.active {
            background: #fae8df;
            color: var(--primary);
            font-weight: bold;
        }

        .nav-icon {
            font-size: 19px;
        }

        footer {
            padding: 20px;
            color: #8b7a70;
            font-size: 12px;
            text-align: center;
        }

        /* RESPONSIVE */
        @media (max-width: 1100px) {
            .topbar-inner {
                padding: 10px 22px;
                gap: 12px;
            }

            .menu-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }

            .page {
                padding-right: 22px;
                padding-left: 22px;
            }

            .food-photo {
                height: 170px;
            }

            .header-link {
                padding: 10px;
                font-size: 12px;
            }
        }

        @media (max-width: 760px) {
            .topbar-inner {
                flex-wrap: wrap;
            }

            .header-link {
                display: none;
            }

            .menu-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 12px;
            }

            .page {
                padding: 22px 14px 30px;
            }

            .food-photo {
                height: 145px;
            }

            .food-name {
                font-size: 16px;
            }

            .food-price {
                font-size: 18px;
            }

            .welcome-row h2 {
                font-size: 23px;
            }

            .bottom-nav-inner {
                justify-content: space-around;
                gap: 4px;
                padding: 10px 5px;
            }

            .nav-item {
                gap: 5px;
                padding: 8px 6px;
                font-size: 12px;
            }
        }
    </style>
</head>

<body>

<header class="topbar">
    <div class="topbar-inner">

        <a href="{{ url('/menu') }}" class="brand-logo">
            <div class="brand-icon">
                <svg viewBox="0 0 64 64"
                     fill="none"
                     xmlns="http://www.w3.org/2000/svg"
                     aria-label="Logo SajiHangat">
                    <path d="M15 34H42C42 45 35 51 28 51C21 51 15 44 15 34Z"
                          stroke="white" stroke-width="3.5"
                          stroke-linejoin="round"/>
                    <path d="M12 34H45"
                          stroke="white" stroke-width="3.5"
                          stroke-linecap="round"/>
                    <path d="M22 25C18 21 26 19 22 14"
                          stroke="white" stroke-width="3"
                          stroke-linecap="round"/>
                    <path d="M30 25C26 21 34 19 30 14"
                          stroke="white" stroke-width="3"
                          stroke-linecap="round"/>
                    <path d="M38 25C34 21 42 19 38 14"
                          stroke="white" stroke-width="3"
                          stroke-linecap="round"/>
                    <path d="M43 31L49 10C50 7 54 8 55 11"
                          stroke="white" stroke-width="3.5"
                          stroke-linecap="round"/>
                </svg>
            </div>

            <div class="brand-text">
                <h1>SajiHangat</h1>
                <p>Menu Makanan Siap Saji</p>
            </div>
        </a>

        <div class="header-spacer"></div>

        <a href="{{ url('/menu') }}" class="header-link active">
            Beranda
        </a>

        <a href="#menu-makanan" class="header-link">
            Menu Makanan
        </a>

        <a href="#informasi" class="header-link">
            Informasi
        </a>

        <div class="profile-icon" title="Profil">♙</div>

    </div>
</header>

<main class="page">

    <section class="welcome-row">
        <div>
            <h2>Pilih Makanan</h2>
            <p>Nikmati makanan siap saji yang hangat dan praktis.</p>
        </div>

        <div class="online-badge">● Mesin Online</div>
    </section>

    <section class="info-bar" id="informasi">
        <span>♨ Penyajian otomatis pada suhu target 65°C</span>
        <span class="temperature">🌡 65°C</span>
    </section>

    <section id="menu-makanan">
        <div class="section-heading">
            <h3>Menu Makanan</h3>
            <p>Pilih makanan favoritmu dari menu yang tersedia.</p>
        </div>

        @forelse ($menus as $menu)

            <p class="menu-date">
                Menu tanggal {{ $menu->menu_date->format('d F Y') }}
            </p>

            <div class="menu-grid">

                @forelse ($menu->items as $item)

                    @if ($item->product && $item->product->is_available)

                        <article class="food-card">

                            <div class="food-photo">
                                @if ($item->product->image)
                                    <img
                                        src="{{ asset('storage/' . $item->product->image) }}"
                                        alt="{{ $item->product->name }}"
                                        loading="lazy"
                                    >
                                @else
                                    <span class="food-placeholder">🍲</span>
                                @endif

                                <span class="availability {{ $item->remaining_portions < 1 ? 'sold-out' : '' }}">
                                    {{ $item->remaining_portions > 0 ? 'Tersedia' : 'Stok Habis' }}
                                </span>
                            </div>

                            <h3 class="food-name">
                                {{ $item->product->name }}
                            </h3>

                            @if ($item->product->description)
                                <p class="food-description">
                                    {{ $item->product->description }}
                                </p>
                            @endif

                            <p class="food-price">
                                Rp{{ number_format((float) $item->product->price, 0, ',', '.') }}
                            </p>

                            <p class="food-stock">
                                Sisa {{ $item->remaining_portions }} porsi
                            </p>

                            
@php
    $slot = $slotsByProduct->get($item->product_id);
@endphp

<button
    class="order-button"
    type="button"
    data-product-id="{{ $item->product_id }}"
    data-price="{{ $item->product->price }}"
    data-slot-code="{{ $slot ? $slot->slot_number : '' }}"
    data-machine-id="{{ $machine?->id ?? '' }}"
    {{ $item->remaining_portions < 1 || !$slot || !$machine ? 'disabled' : '' }}
>
    🛒 &nbsp; Pesan
</button>


                        </article>

                    @endif

                @empty
                    <div class="empty-state">
                        Belum ada makanan dalam menu ini.
                    </div>
                @endforelse

            </div>

        @empty
            <div class="empty-state">
                <h3>Belum Ada Menu Aktif</h3>
                <p>Silakan periksa kembali nanti.</p>
            </div>
        @endforelse

    </section>

</main>

<nav class="bottom-nav">
    <div class="bottom-nav-inner">

        <a href="{{ url('/menu') }}" class="nav-item active">
            <span class="nav-icon">⌂</span>
            <span>Beranda</span>
        </a>

        <a href="#" class="nav-item"
           onclick="alert('Halaman pesanan belum dibuat.'); return false;">
            <span class="nav-icon">▤</span>
            <span>Pesanan</span>
        </a>

        <a href="#" class="nav-item"
           onclick="alert('Halaman riwayat belum dibuat.'); return false;">
            <span class="nav-icon">▦</span>
            <span>Riwayat</span>
        </a>

        <a href="#" class="nav-item"
           onclick="alert('Halaman profil belum dibuat.'); return false;">
            <span class="nav-icon">♙</span>
            <span>Profil</span>
        </a>

    </div>
</nav>


<footer>
    Sistem Perangkat Lunak Mesin Penjual Makanan Panas Otomatis
</footer>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.order-button').forEach(function (button) {
        button.addEventListener('click', async function () {
            if (button.disabled) return;

            const machineId = Number(button.dataset.machineId);
            const slotCode = button.dataset.slotCode;
            const price = Number(button.dataset.price);
            const card = button.closest('.food-card');
            const productName = card.querySelector('.food-name')
                .textContent.trim();

            if (!machineId || !slotCode || price <= 0) {
                alert('Data mesin, slot, atau harga tidak valid.');
                return;
            }

            if (!confirm(
                'Pesan ' + productName + ' seharga Rp' +
                price.toLocaleString('id-ID') +
                '?\n\nPembayaran menggunakan simulasi QRIS.'
            )) return;

            const originalText = button.innerHTML;
            button.disabled = true;
            button.textContent = 'Memproses...';

            async function postJson(url, data) {
                const response = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(data)
                });

                const result = await response.json();

                if (!response.ok || result.success === false) {
                    throw new Error(
                        result.message || 'Permintaan gagal diproses.'
                    );
                }

                return result;
            }

            try {
                // 1. Membuat pesanan.
                const orderResult = await postJson(
                    '{{ url('/api/v1/orders') }}',
                    {
                        customer_id: 1,
                        machine_id: machineId,
                        slot_code: slotCode,
                        quantity: 1,
                        total_price: price
                    }
                );

                const order = orderResult.data;

                if (!order || !order.id) {
                    throw new Error('ID pesanan tidak ditemukan.');
                }

                // 2. Simulasi pembayaran QRIS.
                const paymentResult = await postJson(
                    '{{ url('/api/v1/payments/simulate') }}',
                    {
                        order_id: order.id,
                        status: 'success'
                    }
                );

                const payment = paymentResult.data;

                if (!payment || !payment.id) {
                    throw new Error('ID pembayaran tidak ditemukan.');
                }

                // 3. Konfirmasi pengeluaran makanan.
                await postJson(
                    '{{ url('/api/v1/payments') }}/' +
                    payment.id + '/confirm-dispense',
                    {
                        machine_id: machineId,
                        slot_number: slotCode,
                        quantity: 1
                    }
                );

                alert(
                    'Pesanan berhasil diproses!\n\n' +
                    'Nomor pesanan: ' +
                    (order.order_number || order.id) + '\n' +
                    'Makanan: ' + productName + '\n' +
                    'Total: Rp' + price.toLocaleString('id-ID') + '\n' +
                    'Pembayaran: Simulasi QRIS berhasil\n' +
                    'Status: Selesai'
                );

                window.location.reload();

            } catch (error) {
                alert(
                    'Proses pesanan belum selesai: ' +
                    error.message +
                    '\n\nJangan langsung mencoba kembali. ' +
                    'Periksa dahulu status pesanan dan stok.'
                );

                button.disabled = false;
                button.innerHTML = originalText;
            }
        });
    });
});
</script>

</body>
</html>