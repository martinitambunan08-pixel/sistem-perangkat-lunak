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



/* LANDING PAGE SAJIHANGAT - FULL SCREEN */
.kiosk-landing {
    position: relative;
    isolation: isolate;

    /* Memenuhi lebar layar */
    width: 100vw;
    max-width: none;
    margin-left: calc(50% - 50vw);

    /* Memenuhi tinggi layar */
    min-height: calc(100vh - 76px);

    display: flex;
    align-items: center;
    justify-content: center;

    overflow: hidden;
    padding: 60px 24px;

    background: #28150d;
    color: white;
    text-align: center;
}

/* FOTO LATAR BELAKANG DENGAN ANIMASI */
.kiosk-landing::before {
    content: "";
    position: absolute;
    inset: 0;
    z-index: 0;

    background-image:
        url('https://images.unsplash.com/photo-1555939594-58d7cb561ad1?auto=format&fit=crop&w=2400&q=90');

    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;

    transform: scale(1.04);
    animation: heroZoom 22s ease-in-out infinite alternate;

    will-change: transform;
}

/* LAPISAN PENCAHAYAAN */
.kiosk-landing::after {
    content: "";
    position: absolute;
    inset: 0;
    z-index: 0;

    background:
        linear-gradient(
            90deg,
            rgba(28, 13, 7, 0.76) 0%,
            rgba(28, 13, 7, 0.42) 50%,
            rgba(28, 13, 7, 0.60) 100%
        ),
        linear-gradient(
            0deg,
            rgba(20, 10, 5, 0.45),
            transparent 60%
        );
}

/* ANIMASI ZOOM PERLAHAN */
@keyframes heroZoom {
    from {
        transform: scale(1.04);
    }

    to {
        transform: scale(1.15);
    }
}

/* KONTEN TETAP DI ATAS FOTO */
.kiosk-content {
    position: relative;
    z-index: 1;
    width: 100%;
    max-width: 1000px;
}

.kiosk-label {
    display: inline-block;
    padding: 10px 18px;
    margin-bottom: 22px;
    border: 1px solid rgba(255,255,255,.4);
    border-radius: 30px;
    background: rgba(255,255,255,.12);
    font-size: 14px;
    letter-spacing: 1px;
}


.kiosk-label {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
}

.kiosk-label-logo {
    width: 30px;
    height: 30px;
    flex: 0 0 30px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: var(--primary);
    border-radius: 8px;
    padding: 4px;
}

.kiosk-label-logo svg {
    display: block;
    width: 100%;
    height: 100%;
}

.kiosk-content h2 {
    margin: 0 0 20px;
    font-size: clamp(38px, 6vw, 72px);
    line-height: 1.08;
    font-weight: 800;
}

.kiosk-content h2 span {
    color: #ffb27d;
}

.kiosk-content p {
    max-width: 620px;
    margin: 0 auto 32px;
    color: #f4e9e1;
    font-size: clamp(16px, 2vw, 21px);
    line-height: 1.7;
}

.kiosk-start-button {
    min-height: 66px;
    padding: 18px 36px;

    border: 2px solid rgba(255, 255, 255, 0.65);
    border-radius: 16px;

    background: linear-gradient(135deg, #ed4b12, #bd360d);
    color: white;

    font-size: 19px;
    font-weight: 800;
    cursor: pointer;

    box-shadow:
        0 10px 30px rgba(189, 54, 13, 0.35),
        0 0 24px rgba(255, 110, 50, 0.15);

    transition:
        transform 0.3s ease,
        box-shadow 0.3s ease,
        background 0.3s ease;
}

.kiosk-start-button:hover {
    background: linear-gradient(135deg, #ff6228, #c9360b);
    transform: translateY(-4px) scale(1.02);

    box-shadow:
        0 14px 38px rgba(189, 54, 13, 0.50),
        0 0 30px rgba(255, 130, 70, 0.30);
}

.kiosk-start-button:active {
    transform: scale(0.97);
}

.kiosk-hint {
    margin-top: 20px;
    color: #f1dfd3;
    font-size: 13px;
}

.kiosk-menu-actions {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 16px;
    margin-bottom: 24px;
}

.kiosk-back-button {
    padding: 12px 18px;
    border: 1px solid var(--border);
    border-radius: 10px;
    background: white;
    color: var(--text);
    font-weight: 700;
    cursor: pointer;
}

.kiosk-back-button:hover {
    background: #fae8df;
}

.kiosk-hidden {
    display: none !important;
}

@media (max-width: 760px) {
    .kiosk-landing {
        min-height: calc(100vh - 76px);
        padding: 30px 18px;
    }

    .kiosk-start-button {
        width: 100%;
        max-width: 360px;
        font-size: 17px;
    }

    .kiosk-menu-actions {
        align-items: flex-start;
        flex-direction: column;
    }


@media (max-width: 760px) {
    .kiosk-landing {
        width: 100vw;
        margin-left: calc(50% - 50vw);
        min-height: calc(100svh - 76px);
        padding: 40px 20px;
    }

    .kiosk-content h2 {
        font-size: clamp(36px, 9vw, 54px);
    }

    .kiosk-content p {
        font-size: 16px;
    }

    .kiosk-start-button {
        width: 100%;
        max-width: 360px;
    }
}

/* Hormati pengaturan pengurangan animasi */
@media (prefers-reduced-motion: reduce) {
    .kiosk-landing::before {
        animation: none;
        transform: scale(1.04);
    }

    .kiosk-start-button {
        transition: none;
    }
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


    </div>
</header>

<main class="page">

    
<!-- LANDING PAGE KIOSK -->
<section class="kiosk-landing" id="kiosk-landing">
    <div class="kiosk-content">
        
<div class="kiosk-label">
    <span class="kiosk-label-logo" aria-hidden="true">
        <svg viewBox="0 0 64 64"
             fill="none"
             xmlns="http://www.w3.org/2000/svg">
            <path d="M15 34H42C42 45 35 51 28 51C21 51 15 44 15 34Z"
                  stroke="white"
                  stroke-width="3.5"
                  stroke-linejoin="round"/>
            <path d="M12 34H45"
                  stroke="white"
                  stroke-width="3.5"
                  stroke-linecap="round"/>
            <path d="M22 25C18 21 26 19 22 14"
                  stroke="white"
                  stroke-width="3"
                  stroke-linecap="round"/>
            <path d="M30 25C26 21 34 19 30 14"
                  stroke="white"
                  stroke-width="3"
                  stroke-linecap="round"/>
            <path d="M38 25C34 21 42 19 38 14"
                  stroke="white"
                  stroke-width="3"
                  stroke-linecap="round"/>
            <path d="M43 31L49 10C50 7 54 8 55 11"
                  stroke="white"
                  stroke-width="3.5"
                  stroke-linecap="round"/>
        </svg>
    </span>
    <span>SAJIHANGAT · MESIN PENJUAL MAKANAN PANAS</span>
</div>

        <h2>
            Makanan Hangat,<br>
            <span>Praktis Setiap Saat.</span>
        </h2>

        <p>
            Nikmati makanan siap saji yang hangat dan lezat.
            Pilih menu favoritmu, lakukan pembayaran,
            lalu ambil pesanan langsung dari mesin.
        </p>

        <button
            type="button"
            class="kiosk-start-button"
            id="start-order-button"
        >
            🍲 &nbsp; Pilih Menu Makanan
        </button>

        
        <div class="kiosk-hint">
            Sentuh tombol untuk memulai pemesanan
        </div>
    </div>
</section>

<!-- HALAMAN MENU CUSTOMER -->
<main class="page kiosk-hidden" id="kiosk-menu">

    <div class="kiosk-menu-actions">
        <div>
            <h2 style="margin:0 0 8px;">Menu Makanan</h2>
            <p style="margin:0;color:var(--muted);">
                Pilih makanan yang tersedia di mesin.
            </p>
        </div>

        <button
            type="button"
            class="kiosk-back-button"
            id="back-to-landing"
        >
            ← Kembali ke Beranda
        </button>
    </div>

    <section class="info-bar" id="informasi">
        <span>♨ Sistem penyimpanan makanan hangat</span>
        <span class="temperature">🌡 Target 60–65°C</span>
    </section>

    <section id="menu-makanan">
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
                                data-machine-id="{{ $slot?->machine_id ?? '' }}"
                                {{ $item->remaining_portions < 1 || !$slot ? 'disabled' : '' }}
                            >
                                🛒 Pesan Makanan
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






<script>
document.addEventListener('DOMContentLoaded', function () {

    const landingPage = document.getElementById('kiosk-landing');
    const menuPage = document.getElementById('kiosk-menu');

    document.getElementById('start-order-button')
        .addEventListener('click', function () {
            landingPage.classList.add('kiosk-hidden');
            menuPage.classList.remove('kiosk-hidden');

            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });

    document.getElementById('back-to-landing')
        .addEventListener('click', function () {
            menuPage.classList.add('kiosk-hidden');
            landingPage.classList.remove('kiosk-hidden');

            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });

    const money = value =>
        'Rp' + Number(value).toLocaleString('id-ID');

    const orderUrl = '{{ url('/api/v1/orders') }}';
    const paymentUrl = '{{ url('/api/v1/payments/simulate') }}';
    const dispenseUrl = '{{ url('/api/v1/payments') }}';

    async function postJson(url, data) {
        const response = await fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify(data)
        });

        let result;

        try {
            result = await response.json();
        } catch {
            throw new Error('Respons server tidak dapat dibaca.');
        }

        if (!response.ok || result.success === false) {
            throw new Error(
                result.message || 'Permintaan gagal diproses.'
            );
        }

        return result;
    }

    function makeDemoQR() {
        const size = 25;
        let cells = '';

        function inFinder(x, y, ox, oy) {
            const dx = x - ox;
            const dy = y - oy;

            if (dx < 0 || dx > 6 || dy < 0 || dy > 6) {
                return null;
            }

            return (
                dx === 0 || dx === 6 ||
                dy === 0 || dy === 6 ||
                (dx >= 2 && dx <= 4 && dy >= 2 && dy <= 4)
            );
        }

        for (let y = 0; y < size; y++) {
            for (let x = 0; x < size; x++) {
                let dark = null;

                for (const [ox, oy] of [
                    [0, 0], [18, 0], [0, 18]
                ]) {
                    const finder = inFinder(x, y, ox, oy);

                    if (finder !== null) {
                        dark = finder;
                        break;
                    }
                }

                if (dark === null) {
                    dark = ((x * 17 + y * 31 + x * y * 7) % 11) < 5;
                }

                if (dark) {
                    cells +=
                        `<rect x="${x}" y="${y}" width="1" height="1" fill="#17211d"/>`;
                }
            }
        }

        return `
            <svg viewBox="-1 -1 27 27"
                 xmlns="http://www.w3.org/2000/svg"
                 aria-label="Kode QR simulasi">
                <rect x="-1" y="-1" width="27" height="27" fill="white"/>
                ${cells}
            </svg>`;
    }

    function showScreen({
        title,
        message,
        details = '',
        icon = '',
        buttons = []
    }) {
        return new Promise(resolve => {
            const overlay = document.createElement('div');

            overlay.style.cssText = `
                position:fixed;inset:0;z-index:99999;
                display:flex;align-items:center;justify-content:center;
                padding:16px;overflow-y:auto;
                background:rgba(20,25,23,.72);
                font-family:Arial,Helvetica,sans-serif;
            `;

            overlay.innerHTML = `
                <section style="
                    width:100%;max-width:440px;max-height:94vh;
                    overflow-y:auto;background:#fff;color:#30251f;
                    border-radius:20px;padding:28px 24px;
                    text-align:center;box-sizing:border-box;
                    box-shadow:0 20px 60px rgba(0,0,0,.25);
                ">
                    <div data-icon style="
                        width:70px;height:70px;margin:0 auto 18px;
                        display:flex;align-items:center;justify-content:center;
                        border-radius:50%;background:#f6e9df;
                        color:#bd360d;font-size:38px;font-weight:bold;
                    "></div>

                    <h2 data-title style="
                        margin:0 0 10px;font-size:25px;line-height:1.3;
                    "></h2>

                    <p data-message style="
                        margin:0 0 14px;color:#62574f;
                        font-size:15px;line-height:1.6;
                    "></p>

                    <div data-details style="
                        white-space:pre-line;font-size:13px;
                        line-height:1.7;color:#76695f;
                        margin-bottom:20px;
                    "></div>

                    <div data-buttons style="
                        display:flex;flex-direction:column;gap:10px;
                    "></div>
                </section>
            `;

            overlay.querySelector('[data-icon]').textContent = icon;
            overlay.querySelector('[data-title]').textContent = title;
            overlay.querySelector('[data-message]').textContent = message;
            overlay.querySelector('[data-details]').textContent = details;

            const buttonContainer =
                overlay.querySelector('[data-buttons]');

            buttons.forEach((item, index) => {
                const button = document.createElement('button');

                button.type = 'button';
                button.textContent = item.label;
                button.style.cssText = `
                    width:100%;min-height:48px;padding:13px 16px;
                    border:1px solid ${index === 0 ? '#bd360d' : '#ded5cd'};
                    border-radius:10px;
                    background:${index === 0 ? '#bd360d' : '#fff'};
                    color:${index === 0 ? '#fff' : '#51443c'};
                    font-size:15px;font-weight:700;cursor:pointer;
                `;

                button.addEventListener('click', () => {
                    overlay.remove();
                    resolve(item.value);
                });

                buttonContainer.appendChild(button);
            });

            document.body.appendChild(overlay);
        });
    }

    function showPaymentDemo(productName, price) {
        return new Promise(resolve => {
            const overlay = document.createElement('div');

            overlay.style.cssText = `
                position:fixed;inset:0;z-index:99999;
                display:flex;align-items:center;justify-content:center;
                padding:16px;overflow-y:auto;
                background:rgba(20,25,23,.72);
                font-family:Arial,Helvetica,sans-serif;
            `;

            overlay.innerHTML = `
                <section style="
                    width:100%;max-width:430px;max-height:94vh;
                    overflow-y:auto;background:#fff;color:#30251f;
                    border-radius:20px;padding:24px;
                    text-align:center;box-sizing:border-box;
                    box-shadow:0 20px 60px rgba(0,0,0,.25);
                ">
                    <h2 style="margin:0 0 8px;font-size:25px">
                        Pembayaran
                    </h2>

                    <p style="margin:0 0 20px;color:#76695f;font-size:14px">
                        Periksa kembali pesanan dan jumlah pembayaran.
                    </p>

                    <div style="
                        padding:16px;border:1px solid #eee3d8;
                        border-radius:12px;background:#faf8f4;
                        margin-bottom:18px;
                    ">
                        <div data-product style="
                            font-weight:700;font-size:16px;margin-bottom:8px;
                        "></div>

                        <div data-amount style="
                            font-size:29px;font-weight:800;color:#bd360d;
                        "></div>
                    </div>

                    <div style="
                        width:190px;height:190px;margin:0 auto 10px;
                        padding:10px;border:1px solid #eee3d8;
                        border-radius:12px;box-sizing:border-box;
                    " data-qr></div>

                    <p style="
                        margin:0 0 18px;color:#76695f;
                        font-size:11px;line-height:1.5;
                    ">
                        Mode pembayaran simulasi untuk pengujian.
                    </p>

                    <button type="button" data-success style="
                        width:100%;padding:14px;border:0;border-radius:10px;
                        background:#bd360d;color:#fff;font-size:15px;
                        font-weight:700;cursor:pointer;
                    ">
                        Konfirmasi Pembayaran
                    </button>

                    <button type="button" data-fail style="
                        width:100%;padding:13px;margin-top:10px;
                        border:1px solid #ded5cd;border-radius:10px;
                        background:#fff;color:#51443c;font-size:14px;
                        cursor:pointer;
                    ">
                        Simulasikan Pembayaran Gagal
                    </button>

                    <button type="button" data-cancel style="
                        width:100%;padding:12px;margin-top:6px;
                        border:0;background:transparent;color:#76695f;
                        font-size:14px;cursor:pointer;
                    ">
                        Kembali
                    </button>
                </section>
            `;

            overlay.querySelector('[data-product]').textContent =
                productName;

            overlay.querySelector('[data-amount]').textContent =
                money(price);

            overlay.querySelector('[data-qr]').innerHTML = makeDemoQR();

            document.body.appendChild(overlay);

            let finished = false;

            function finish(value) {
                if (finished) return;
                finished = true;
                overlay.remove();
                resolve(value);
            }

            overlay.querySelector('[data-success]').addEventListener(
                'click', () => finish('success')
            );

            overlay.querySelector('[data-fail]').addEventListener(
                'click', () => finish('failed')
            );

            overlay.querySelector('[data-cancel]').addEventListener(
                'click', () => finish('cancel')
            );
        });
    }

    async function processOrder(button, productName, machineId, slotCode, price) {
        let order = null;
        let payment = null;

        const orderResult = await postJson(orderUrl, {
            customer_id: 1,
            machine_id: machineId,
            slot_code: slotCode,
            quantity: 1,
            total_price: price
        });

        order = orderResult.data;

        if (!order || !order.id) {
            throw new Error('Nomor pesanan tidak diterima dari server.');
        }

        const paymentResult = await postJson(paymentUrl, {
            order_id: order.id,
            status: 'success'
        });

        payment = paymentResult.data;

        if (!payment || !payment.id) {
            throw new Error('Data pembayaran tidak diterima dari server.');
        }

        const paidChoice = await showScreen({
            icon: '✓',
            title: 'Pembayaran Berhasil',
            message: 'Pembayaran telah dikonfirmasi. Pesanan sedang diproses.',
            details:
                'Nomor pesanan: ' + (order.order_number || order.id) +
                '\nMakanan: ' + productName +
                '\nTotal: ' + money(price),
            buttons: [
                { label: 'Lanjutkan', value: 'continue' }
            ]
        });

        if (paidChoice !== 'continue') return;

        const dispenseResult = await postJson(
            dispenseUrl + '/' + payment.id + '/confirm-dispense',
            {
                machine_id: machineId,
                slot_number: slotCode,
                quantity: 1
            }
        );

        if (!dispenseResult.success) {
            throw new Error(
                dispenseResult.message ||
                'Mesin belum dapat mengeluarkan makanan.'
            );
        }

        const readyChoice = await showScreen({
            icon: '✓',
            title: 'Pesanan Siap Diambil',
            message: 'Silakan ambil makanan Anda dari tempat pengeluaran.',
            details:
                'Nomor pesanan: ' + (order.order_number || order.id) +
                '\nMakanan: ' + productName,
            buttons: [
                { label: 'Makanan Sudah Diambil', value: 'taken' }
            ]
        });

        if (readyChoice === 'taken') {
            await showScreen({
                icon: '✓',
                title: 'Terima Kasih!',
                message: 'Terima kasih telah menggunakan SajiHangat.',
                details:
                    'Pesanan: ' + (order.order_number || order.id) +
                    '\nStatus pengeluaran: selesai',
                buttons: [
                    { label: 'Kembali ke Menu', value: 'home' }
                ]
            });
        }

        window.location.reload();
    }

    document.querySelectorAll('.order-button').forEach(button => {
        button.addEventListener('click', async function () {
            if (button.disabled) return;

            const machineId = Number(button.dataset.machineId);
            const slotCode = button.dataset.slotCode;
            const price = Number(button.dataset.price);
            const card = button.closest('.food-card');

            const productName = card
                .querySelector('.food-name')
                .textContent.trim();

            if (
                !machineId ||
                !slotCode ||
                !Number.isFinite(price) ||
                price <= 0
            ) {
                await showScreen({
                    icon: '!',
                    title: 'Pesanan Tidak Tersedia',
                    message: 'Data mesin, slot, atau harga tidak valid.',
                    buttons: [
                        { label: 'Kembali ke Menu', value: 'home' }
                    ]
                });
                return;
            }

            const originalText = button.innerHTML;

            button.disabled = true;
            button.textContent = 'Menyiapkan pembayaran...';

            try {
                let choice = await showPaymentDemo(productName, price);

                while (choice === 'failed') {
                    const retry = await showScreen({
                        icon: '×',
                        title: 'Pembayaran Gagal',
                        message: 'Pembayaran belum berhasil. Silakan coba kembali.',
                        details: 'Belum ada pesanan yang dibuat.',
                        buttons: [
                            { label: 'Coba Pembayaran Kembali', value: 'retry' },
                            { label: 'Kembali ke Menu', value: 'cancel' }
                        ]
                    });

                    if (retry !== 'retry') {
                        return;
                    }

                    choice = await showPaymentDemo(productName, price);
                }

                if (choice === 'cancel') {
                    return;
                }

                button.textContent = 'Memproses pesanan...';

                await processOrder(
                    button,
                    productName,
                    machineId,
                    slotCode,
                    price
                );

            } catch (error) {
                await showScreen({
                    icon: '!',
                    title: 'Pesanan Belum Selesai',
                    message: error.message,
                    details:
                        'Jangan langsung membuat pesanan baru. ' +
                        'Status pembayaran dan pesanan perlu dipastikan terlebih dahulu.',
                    buttons: [
                        { label: 'Kembali ke Menu', value: 'home' }
                    ]
                });
            } finally {
                button.disabled = false;
                button.innerHTML = originalText;
            }
        });
    });
});
</script>
</body>
</html>