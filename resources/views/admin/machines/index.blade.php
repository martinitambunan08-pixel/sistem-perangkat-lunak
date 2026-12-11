@extends('layouts.admin')

@section('title', 'Mesin | SajiHangat')

@section('content')

    <header class="mb-8 flex flex-wrap items-end justify-between gap-4">
        <div>
            <div class="mb-2 flex items-center gap-2 text-xs font-semibold text-sajihangat-muted">
                <span>Admin</span>
                <span>/</span>
                <span class="text-sajihangat-primary">Mesin</span>
            </div>

            <h2 class="text-2xl font-extrabold tracking-tight sm:text-3xl">
                Manajemen Mesin
            </h2>

            <p class="mt-2 text-sm leading-6 text-sajihangat-muted">
                Kelola data vending machine, status operasional, dan slot produk.
            </p>
        </div>

        <button type="button" onclick="openMachineModal()" class="btn-primary">
            <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 5v14M5 12h14"/>
            </svg>
            Tambah Mesin
        </button>
    </header>

    <!-- Statistik -->
    <section class="mb-8 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

        <article class="panel p-5">
            <p class="text-xs font-semibold text-sajihangat-muted">Total Mesin</p>
            <p class="mt-2 text-3xl font-extrabold tracking-tight">{{ $stats['total'] }}</p>
            <p class="mt-2 text-xs text-sajihangat-muted">Seluruh mesin terdaftar</p>
        </article>

        <article class="panel p-5">
            <p class="text-xs font-semibold text-sajihangat-muted">Mesin Aktif</p>
            <p class="mt-2 text-3xl font-extrabold tracking-tight text-sajihangat-green">{{ $stats['active'] }}</p>
            <p class="mt-2 text-xs text-sajihangat-muted">{{ $stats['inactive'] }} mesin nonaktif</p>
        </article>

        <article class="panel p-5">
            <p class="text-xs font-semibold text-sajihangat-muted">Perlu Perhatian</p>
            <p class="mt-2 text-3xl font-extrabold tracking-tight text-[#B77908]">{{ $stats['attention'] }}</p>
            <p class="mt-2 text-xs text-sajihangat-muted">Status maintenance / offline</p>
        </article>

        <article class="panel p-5">
            <p class="text-xs font-semibold text-sajihangat-muted">Slot Stok Menipis</p>
            <p class="mt-2 text-3xl font-extrabold tracking-tight text-sajihangat-primary">{{ $stats['low_stock'] }}</p>
            <p class="mt-2 text-xs text-sajihangat-muted">Dari {{ $stats['slots'] }} slot terdaftar</p>
        </article>

    </section>

    <!-- Daftar mesin -->
    <section class="panel overflow-hidden">

        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-sajihangat-border px-5 py-5 sm:px-6">
            <div>
                <h3 class="text-base font-extrabold">Daftar Mesin</h3>
                <p class="mt-1 text-xs text-sajihangat-muted">Klik detail untuk mengelola slot dan melihat riwayat mesin.</p>
            </div>

            <span class="rounded-full bg-[#FCF8F2] px-3 py-1.5 text-[10px] font-bold text-sajihangat-muted">
                {{ $machines->count() }} MESIN
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[820px] text-left text-sm">
                <thead class="bg-[#FCF8F2] text-[10px] uppercase tracking-wider text-sajihangat-muted">
                    <tr>
                        <th class="px-6 py-4 font-extrabold">Mesin</th>
                        <th class="px-6 py-4 font-extrabold">Lokasi</th>
                        <th class="px-6 py-4 font-extrabold">Status</th>
                        <th class="px-6 py-4 font-extrabold">Slot</th>
                        <th class="px-6 py-4 font-extrabold">Stok</th>
                        <th class="px-6 py-4 font-extrabold">Suhu</th>
                        <th class="px-6 py-4 text-right font-extrabold">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-sajihangat-border">
                    @forelse ($machines as $machine)
                        @php
                            $telemetry = $latestTelemetry[$machine->id] ?? null;
                            $temperature = $telemetry && $telemetry->temperature !== null
                                ? number_format((float) $telemetry->temperature, 1, ',', '.') . ' °C'
                                : '—';

                            $badge = match ($machine->status) {
                                'active'      => 'bg-[#E7F7EC] text-[#27834B]',
                                'maintenance' => 'bg-[#FFF5D9] text-[#A66B00]',
                                'offline'     => 'bg-[#FDE8E8] text-[#B42318]',
                                default       => 'bg-[#F3F4F6] text-[#6B7280]',
                            };

                            $dot = match ($machine->status) {
                                'active'      => 'bg-[#27834B]',
                                'maintenance' => 'bg-[#B77908]',
                                'offline'     => 'bg-[#B42318]',
                                default       => 'bg-[#9CA3AF]',
                            };

                            $machineData = [
                                'name'       => $machine->name,
                                'location'   => $machine->location,
                                'ip_address' => $machine->ip_address,
                                'status'     => $machine->status,
                                'update_url' => route('admin.machines.update', $machine),
                            ];
                        @endphp

                        <tr class="transition hover:bg-[#FFFCF8]">
                            <td class="px-6 py-5">
                                <div class="flex items-center gap-3">
                                    <div class="icon-box h-10 w-10 bg-[#FFF0E5] text-sajihangat-primary">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                            <rect x="4" y="2" width="16" height="20" rx="2"/>
                                            <path d="M8 6h8M8 10h8M9 17h6"/>
                                        </svg>
                                    </div>

                                    <div class="min-w-0">
                                        <p class="truncate font-bold">{{ $machine->name }}</p>
                                        <p class="mt-1 text-[10px] text-sajihangat-muted">
                                            {{ $machine->ip_address ?: 'IP belum diatur' }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            <td class="px-6 py-5 text-xs font-medium text-sajihangat-muted">
                                {{ $machine->location }}
                            </td>

                            <td class="px-6 py-5">
                                <span class="inline-flex items-center gap-2 rounded-full px-3 py-1.5 text-[11px] font-bold {{ $badge }}">
                                    <span class="h-2 w-2 rounded-full {{ $dot }}"></span>
                                    {{ ucfirst($machine->status) }}
                                </span>
                            </td>

                            <td class="px-6 py-5 text-xs font-bold text-sajihangat-dark">
                                {{ $machine->slots_count }}
                            </td>

                            <td class="px-6 py-5 text-xs font-bold text-sajihangat-dark">
                                {{ number_format((int) ($machine->slots_sum_current_qty ?? 0), 0, ',', '.') }} pcs
                            </td>

                            <td class="px-6 py-5">
                                <span class="inline-flex items-center rounded-lg bg-[#FFF0E5] px-3 py-2 text-xs font-bold text-sajihangat-primary">
                                    {{ $temperature }}
                                </span>
                            </td>

                            <td class="px-6 py-5">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.machines.show', $machine) }}" class="btn-secondary !px-3 !py-2 !text-xs">
                                        Detail
                                    </a>

                                    <button type="button"
                                            class="btn-secondary !px-3 !py-2 !text-xs"
                                            data-machine="{{ json_encode($machineData) }}"
                                            onclick="openMachineModal(JSON.parse(this.dataset.machine))">
                                        Edit
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-14 text-center">
                                <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-[#FFF0E5] text-sajihangat-primary">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="4" y="2" width="16" height="20" rx="2"/>
                                        <path d="M8 6h8M8 10h8"/>
                                    </svg>
                                </div>
                                <p class="text-sm font-bold">Belum ada mesin</p>
                                <p class="mt-1 text-xs text-sajihangat-muted">Tambahkan mesin pertama untuk mulai mengelola slot dan stok.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    @include('admin.machines.partials.machine-form')

@endsection
