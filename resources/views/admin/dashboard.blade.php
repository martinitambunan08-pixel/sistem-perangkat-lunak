
@extends('layouts.admin')

@section('title', 'Dashboard Admin | SajiHangat')

@section('content')
    @php
        $adminName = $user->name ?? 'Admin SajiHangat';
    @endphp

    {{-- Header --}}
    <header class="mb-8 flex flex-wrap items-center justify-between gap-4">
        <div>
            <div class="mb-2 flex items-center gap-2 text-xs font-semibold text-sajihangat-muted">
                <span>Admin</span>
                <span>/</span>
                <span class="text-sajihangat-primary">Dashboard</span>
            </div>

            <h2 class="text-2xl font-extrabold tracking-tight sm:text-3xl">
                Dashboard Overview
            </h2>

            <p class="mt-2 text-sm leading-6 text-sajihangat-muted">
                Pantau operasional dan kondisi vending machine SajiHangat.
            </p>
        </div>

        <div class="flex items-center gap-3 rounded-xl border border-sajihangat-border bg-white px-4 py-3 shadow-soft">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#FFF0E5] text-sajihangat-primary">
                <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21"
                     viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="4" width="18" height="17" rx="2"/>
                    <path d="M16 2v4M8 2v4M3 10h18"/>
                </svg>
            </div>

            <div>
                <p class="text-[10px] font-bold uppercase tracking-wider text-sajihangat-muted">
                    Tanggal
                </p>
                <p class="text-sm font-bold">{{ now()->format('d M Y') }}</p>
            </div>
        </div>
    </header>

    {{-- Welcome --}}
    <section class="relative mb-7 overflow-hidden rounded-2xl bg-gradient-to-r from-[#A82D0A] to-[#D54B1A] p-6 text-white shadow-soft sm:p-8">
        <div class="relative z-10 max-w-xl">
            <p class="mb-2 text-xs font-bold uppercase tracking-[2px] text-orange-100">
                Sistem Manajemen SajiHangat
            </p>

            <h3 class="text-xl font-extrabold sm:text-2xl">
                Selamat datang, {{ $adminName }}!
            </h3>

            <p class="mt-2 max-w-lg text-sm leading-6 text-orange-50">
                Kelola operasional mesin makanan panas, pantau stok,
                dan tinjau ringkasan transaksi dari satu dashboard.
            </p>
        </div>

        <div class="pointer-events-none absolute -right-5 -top-12 h-48 w-48 rounded-full border-[25px] border-white/10"></div>
        <div class="pointer-events-none absolute -bottom-20 right-28 h-40 w-40 rounded-full bg-white/5"></div>
    </section>

    {{-- Statistics --}}
    <section class="mb-8">
        <div class="mb-4 flex items-center justify-between">
            <h3 class="text-base font-extrabold">Ringkasan Sistem</h3>
            <span class="text-xs text-sajihangat-muted">Data dashboard</span>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-5">

            {{-- Jumlah Mesin --}}
            <article class="panel p-5">
                <div class="mb-4 flex items-center justify-between">
                    <div class="icon-box bg-[#FFF0E5] text-sajihangat-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                             viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="4" y="2" width="16" height="20" rx="2"/>
                            <path d="M8 6h8M8 10h8M9 17h6"/>
                        </svg>
                    </div>

                    <span class="rounded-full bg-[#FDF0E6] px-2.5 py-1 text-[10px] font-bold text-sajihangat-primary">
                        MESIN
                    </span>
                </div>

                <p class="text-xs font-semibold text-sajihangat-muted">Jumlah Mesin</p>
                <p class="mt-2 text-3xl font-extrabold">
                    {{ number_format($stats['active_machines'] ?? 0, 0, ',', '.') }}
                </p>
                <p class="mt-2 text-xs text-sajihangat-muted">Total mesin tercatat</p>
            </article>

            {{-- Pesanan Hari Ini --}}
            <article class="panel p-5">
                <div class="mb-4 flex items-center justify-between">
                    <div class="icon-box bg-[#EAF3FF] text-[#3268B2]">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                             viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M6 2h12l3 6v12a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8l3-6Z"/>
                            <path d="M3 8h18M9 13h6"/>
                        </svg>
                    </div>

                    <span class="rounded-full bg-[#EAF3FF] px-2.5 py-1 text-[10px] font-bold text-[#3268B2]">
                        ORDER
                    </span>
                </div>

                <p class="text-xs font-semibold text-sajihangat-muted">Pesanan Hari Ini</p>
                <p class="mt-2 text-3xl font-extrabold">
                    {{ number_format($stats['today_orders'] ?? 0, 0, ',', '.') }}
                </p>
                <p class="mt-2 text-xs text-sajihangat-muted">Jumlah pesanan hari ini</p>
            </article>

            {{-- Pendapatan Hari Ini --}}
            <article class="panel p-5">
                <div class="mb-4 flex items-center justify-between">
                    <div class="icon-box bg-[#E7F7EC] text-sajihangat-green">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                             viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="2" y="5" width="20" height="14" rx="2"/>
                            <path d="M2 10h20M6 15h3"/>
                        </svg>
                    </div>

                    <span class="rounded-full bg-[#E7F7EC] px-2.5 py-1 text-[10px] font-bold text-sajihangat-green">
                        REVENUE
                    </span>
                </div>

                <p class="text-xs font-semibold text-sajihangat-muted">Pendapatan Hari Ini</p>
                <p class="mt-2 break-words text-2xl font-extrabold sm:text-3xl">
                    Rp {{ number_format($stats['today_revenue'] ?? 0, 0, ',', '.') }}
                </p>
                <p class="mt-2 text-xs text-sajihangat-muted">Pembayaran berstatus paid</p>
            </article>

            {{-- Stok Menipis --}}
            <article class="panel p-5">
                <div class="mb-4 flex items-center justify-between">
                    <div class="icon-box bg-[#FFF5D9] text-[#B77908]">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                             viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m12 3 10 18H2L12 3Z"/>
                            <path d="M12 9v5M12 17h.01"/>
                        </svg>
                    </div>

                    <span class="rounded-full bg-[#FFF5D9] px-2.5 py-1 text-[10px] font-bold text-[#A66B00]">
                        PERHATIAN
                    </span>
                </div>

                <p class="text-xs font-semibold text-sajihangat-muted">Stok Menipis</p>
                <p class="mt-2 text-3xl font-extrabold text-[#B77908]">
                    {{ number_format($stats['low_stock_slots'] ?? 0, 0, ',', '.') }}
                </p>
                <p class="mt-2 text-xs text-sajihangat-muted">Slot yang perlu diperiksa</p>
            </article>

            {{-- Slot Kosong --}}
            <article class="panel p-5">
                <div class="mb-4 flex items-center justify-between">
                    <div class="icon-box bg-[#FCE7E7] text-[#B42318]">
                        <svg xmlns="http://www.w3.org/2000/svg"
                             width="22" height="22"
                             viewBox="0 0 24 24"
                             fill="none" stroke="currentColor"
                             stroke-width="1.8"
                             stroke-linecap="round"
                             stroke-linejoin="round">
                            <rect x="3" y="3" width="18" height="18" rx="2"/>
                            <path d="M8 8h8M8 12h8M8 16h4"/>
                        </svg>
                    </div>

                    <span class="rounded-full bg-[#FCE7E7] px-2.5 py-1 text-[10px] font-bold text-[#B42318]">
                        KOSONG
                    </span>
                </div>

                <p class="text-xs font-semibold text-sajihangat-muted">Slot Kosong</p>
                <p class="mt-2 text-3xl font-extrabold text-[#B42318]">
                    {{ number_format($stats['empty_stock_slots'] ?? 0, 0, ',', '.') }}
                </p>
                <p class="mt-2 text-xs text-sajihangat-muted">Slot yang perlu diisi ulang</p>
            </article>

        </div>
    </section>

    {{-- Machine Monitoring --}}
    <section class="panel mb-8 overflow-hidden">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-sajihangat-border px-5 py-5 sm:px-6">
            <div>
                <h3 class="text-base font-extrabold">Monitoring Mesin</h3>
                <p class="mt-1 text-xs text-sajihangat-muted">
                    Status operasional, suhu, lokasi, dan persediaan
                </p>
            </div>

            <span class="inline-flex items-center gap-2 rounded-full border border-[#F0D7C5] bg-[#FFF4EA] px-3 py-2 text-[10px] font-bold text-sajihangat-primary">
                TARGET SUHU 60–65°C
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#FCF8F2] text-[10px] uppercase tracking-wider text-sajihangat-muted">
                    <tr>
                        <th class="px-5 py-4 font-extrabold">Informasi Mesin</th>
                        <th class="px-5 py-4 font-extrabold">Lokasi</th>
                        <th class="px-5 py-4 font-extrabold">Suhu</th>
                        <th class="px-5 py-4 font-extrabold">Status</th>
                        <th class="px-5 py-4 font-extrabold">Stok</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-sajihangat-border">
                    @forelse ($machines as $machine)
                        @php
                            $telemetry = $latestTelemetry[$machine->id] ?? null;

                            $temperatureValue = $telemetry && $telemetry->temperature !== null
                                ? (float) $telemetry->temperature
                                : null;

                            $temperature = $temperatureValue !== null
                                ? number_format($temperatureValue, 1, ',', '.') . ' °C'
                                : 'Belum ada data';

                            $stock = (int) ($machine->slots_sum_current_qty ?? 0);

                            $machineStatus = strtolower((string) $machine->status);

                            $isMachineActive = in_array(
                                $machineStatus,
                                ['online', 'active', 'aktif', 'normal'],
                                true
                            );

                            if (!$isMachineActive) {
                                $conditionLabel = 'Nonaktif';
                                $conditionClass = 'bg-gray-100 text-gray-600';
                                $temperatureClass = 'bg-gray-100 text-gray-600';
                            } elseif ($temperatureValue === null) {
                                $conditionLabel = 'Belum ada data';
                                $conditionClass = 'bg-gray-100 text-gray-600';
                                $temperatureClass = 'bg-gray-100 text-gray-600';
                            } elseif ($temperatureValue < 60) {
                                $conditionLabel = 'Suhu rendah';
                                $conditionClass = 'bg-[#FFF5D9] text-[#A66B00]';
                                $temperatureClass = 'bg-[#FFF5D9] text-[#A66B00]';
                            } elseif ($temperatureValue > 65) {
                                $conditionLabel = 'Suhu tinggi';
                                $conditionClass = 'bg-[#FCE7E7] text-[#B42318]';
                                $temperatureClass = 'bg-[#FCE7E7] text-[#B42318]';
                            } else {
                                $conditionLabel = 'Normal';
                                $conditionClass = 'bg-[#E7F7EC] text-[#27834B]';
                                $temperatureClass = 'bg-[#E7F7EC] text-[#27834B]';
                            }
                        @endphp

                        <tr class="hover:bg-[#FFFCF8]">
                            <td class="px-5 py-4">
                                <p class="font-bold">{{ $machine->name }}</p>
                                <p class="mt-1 text-[10px] text-sajihangat-muted">
                                    {{ $machine->slots_count ?? 0 }} slot · Vending Machine
                                </p>
                            </td>

                            <td class="px-5 py-4 text-xs text-sajihangat-muted">
                                {{ $machine->location ?: 'Belum ditentukan' }}
                            </td>

                            <td class="px-5 py-4">
                                <span class="inline-flex rounded-lg px-3 py-2 font-bold {{ $temperatureClass }}">
                                    {{ $temperature }}
                                </span>
                            </td>

                            <td class="px-5 py-4">
                                <span class="inline-flex items-center gap-2 rounded-full px-3 py-2 text-[11px] font-bold {{ $conditionClass }}">
                                    <span class="h-2 w-2 rounded-full bg-current"></span>
                                    {{ $conditionLabel }}
                                </span>
                            </td>

                            <td class="px-5 py-4 text-xs font-bold">
                                {{ number_format($stock, 0, ',', '.') }} pcs
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center">
                                <p class="text-sm font-bold">Belum ada data mesin</p>
                                <p class="mt-1 text-xs text-sajihangat-muted">
                                    Data mesin akan ditampilkan setelah tersedia.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-2 border-t border-sajihangat-border bg-[#FCF8F2] px-5 py-4">
            <p class="text-xs text-sajihangat-muted">
                Total mesin:
                <span class="font-bold text-sajihangat-dark">{{ $machines->count() }}</span>
            </p>

            <p class="text-[10px] text-sajihangat-muted">
                SajiHangat · Admin Panel
            </p>
        </div>
    </section>
@endsection