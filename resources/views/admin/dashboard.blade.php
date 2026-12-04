<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin — Smart Vending Machine</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Mono:wght@600;700&family=Roboto:wght@400;500;700;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Roboto', 'sans-serif'],
                        mono: ['Roboto Mono', 'monospace'],
                    },
                    colors: {
                        vending: {
                            primary: '#BF360C',
                            hover: '#992A08',
                            secondary: '#FFF3E0',
                            bg: '#FDFBF7',
                            accent: '#FFB300',
                            dark: '#222222',
                            online: '#2E7D32',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="min-h-screen bg-vending-bg text-vending-dark font-sans">
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <aside class="w-64 bg-white border-r border-amber-200/70 flex flex-col justify-between p-5 shadow-xs">
            <div>
                <div class="mb-8">
                    <span class="text-xs uppercase tracking-wider font-bold text-vending-primary">Smart Vending</span>
                    <h2 class="text-xl font-bold text-vending-dark mt-0.5">Admin Panel</h2>
                </div>

                <nav class="space-y-2 text-sm font-medium">
                    <a href="{{ route('admin.dashboard') }}" class="block rounded-xl bg-vending-secondary text-vending-primary border border-amber-300/60 px-4 py-3 font-bold">
                        Dashboard
                    </a>
                    <span class="block rounded-xl text-slate-400 px-4 py-3 bg-vending-bg cursor-not-allowed">
                        Menu & Slot Stok (Segera)
                    </span>
                    <span class="block rounded-xl text-slate-400 px-4 py-3 bg-vending-bg cursor-not-allowed">
                        Transaksi QRIS (Segera)
                    </span>
                </nav>
            </div>

            <div class="pt-4 border-t border-amber-100">
                <div class="mb-3 px-1">
                    <p class="text-sm font-bold text-vending-dark">{{ $user->name ?? 'Admin Vending' }}</p>
                    <p class="text-xs text-slate-500">{{ $user->email ?? 'admin@vending.test' }}</p>
                </div>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="w-full rounded-xl bg-vending-primary hover:bg-vending-hover text-white text-sm font-bold py-2.5 transition shadow-xs cursor-pointer">
                        Logout
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-8">
            <div class="mb-8">
                <h1 class="text-2xl font-black text-vending-dark">Ringkasan Sistem</h1>
                <p class="text-sm text-slate-600 mt-1">Pemantauan status mesin, suhu ruang pemanas, stok, dan transaksi smart vending machine.</p>
            </div>

            <!-- Stat Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
                <div class="bg-white border border-amber-200/70 rounded-2xl p-5 shadow-xs">
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Mesin Aktif</p>
                    <p class="text-3xl font-mono font-bold text-vending-dark mt-2">{{ $stats['active_machines'] }}</p>
                </div>
                <div class="bg-white border border-amber-200/70 rounded-2xl p-5 shadow-xs">
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Transaksi Hari Ini</p>
                    <p class="text-3xl font-mono font-bold text-vending-dark mt-2">{{ $stats['today_orders'] }}</p>
                </div>
                <div class="bg-white border border-amber-200/70 rounded-2xl p-5 shadow-xs">
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Pendapatan Hari Ini</p>
                    <p class="text-3xl font-mono font-bold text-vending-online mt-2">Rp {{ number_format($stats['today_revenue'], 0, ',', '.') }}</p>
                </div>
                <div class="bg-white border border-amber-200/70 rounded-2xl p-5 shadow-xs">
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Slot Stok Menipis</p>
                    <p class="text-3xl font-mono font-bold text-vending-accent mt-2">{{ $stats['low_stock_slots'] }}</p>
                </div>
            </div>

            <!-- Monitoring Table -->
            <div class="bg-white border border-amber-200/70 rounded-2xl overflow-hidden shadow-xs">
                <div class="px-6 py-4 border-b border-amber-100 bg-vending-secondary/70 flex items-center justify-between">
                    <h2 class="text-base font-bold text-vending-dark">Status Mesin & Suhu Pemanas</h2>
                    <span class="text-xs font-bold text-vending-primary bg-vending-secondary border border-amber-300/70 px-3 py-1 rounded-full">
                        Target: 60°C - 70°C
                    </span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-vending-bg text-slate-600 text-xs uppercase font-bold tracking-wider border-b border-amber-100">
                            <tr>
                                <th class="px-6 py-3.5">Kode Mesin</th>
                                <th class="px-6 py-3.5">Lokasi</th>
                                <th class="px-6 py-3.5">Suhu Ruang</th>
                                <th class="px-6 py-3.5">Status</th>
                                <th class="px-6 py-3.5">Stok</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-amber-100/70">
                            @foreach ($machines as $machine)
                                <tr class="hover:bg-vending-secondary/30 transition">
                                    <td class="px-6 py-4 font-bold text-vending-dark">{{ $machine['code'] }}</td>
                                    <td class="px-6 py-4 text-slate-700 font-medium">{{ $machine['location'] }}</td>
                                    <td class="px-6 py-4 font-mono font-bold text-vending-primary">{{ $machine['temp'] }}</td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-100 text-vending-online px-3 py-1 text-xs font-bold">
                                            <span class="w-2 h-2 rounded-full bg-vending-online"></span>
                                            {{ $machine['status'] }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 font-medium text-slate-700">{{ $machine['stock'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>