 @extends('layouts.admin')

@section('title', $machine->name . ' | SajiHangat')

@section('content')

    @php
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

    <header class="mb-8 flex flex-wrap items-end justify-between gap-4">
        <div>
            <div class="mb-2 flex items-center gap-2 text-xs font-semibold text-sajihangat-muted">
                <a href="{{ route('admin.machines.index') }}" class="hover:text-sajihangat-primary">Mesin</a>
                <span>/</span>
                <span class="text-sajihangat-primary">{{ $machine->name }}</span>
            </div>

            <h2 class="text-2xl font-extrabold tracking-tight sm:text-3xl">
                {{ $machine->name }}
            </h2>

            <p class="mt-2 text-sm leading-6 text-sajihangat-muted">
                {{ $machine->location }} · {{ $machine->ip_address ?: 'IP belum diatur' }}
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.machines.index') }}" class="btn-secondary">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m15 18-6-6 6-6"/>
                </svg>
                Kembali
            </a>

            <button
                type="button"
                class="btn-secondary"
                data-machine="{{ json_encode($machineData) }}"
                onclick="openMachineModal(JSON.parse(this.dataset.machine))"
            >
                Edit Mesin
            </button>

            <button type="button" onclick="openSlotModal()" class="btn-primary">
                <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 5v14M5 12h14"/>
                </svg>
                Tambah Slot
            </button>
        </div>
    </header>

    <div class="mb-8 grid grid-cols-1 gap-5 lg:grid-cols-3">

        <!-- Informasi mesin -->
        <section class="panel p-6 lg:col-span-2">
            <div class="mb-5 flex items-center justify-between gap-3">
                <h3 class="text-base font-extrabold">Informasi Mesin</h3>

                <span class="inline-flex items-center gap-2 rounded-full px-3 py-1.5 text-[11px] font-bold {{ $badge }}">
                    <span class="h-2 w-2 rounded-full {{ $dot }}"></span>
                    {{ ucfirst($machine->status) }}
                </span>
            </div>

            <div class="grid grid-cols-2 gap-4 sm:grid-cols-4">
                <div class="rounded-xl bg-[#FCF8F2] p-4">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-sajihangat-muted">Slot</p>
                    <p class="mt-1 text-xl font-extrabold">{{ $stats['slots'] }}</p>
                </div>

                <div class="rounded-xl bg-[#FCF8F2] p-4">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-sajihangat-muted">Total Stok</p>
                    <p class="mt-1 text-xl font-extrabold">{{ $stats['stock'] }}</p>
                </div>

                <div class="rounded-xl bg-[#FCF8F2] p-4">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-sajihangat-muted">Kapasitas</p>
                    <p class="mt-1 text-xl font-extrabold">{{ $stats['capacity'] }}</p>
                </div>

                <div class="rounded-xl bg-[#FFF5D9] p-4">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-[#A66B00]">Menipis</p>
                    <p class="mt-1 text-xl font-extrabold text-[#B77908]">{{ $stats['low'] }}</p>
                </div>
            </div>

            <div class="mt-5 grid grid-cols-1 gap-3 text-xs sm:grid-cols-2">
                <div class="flex items-center justify-between rounded-lg border border-sajihangat-border px-4 py-3">
                    <span class="text-sajihangat-muted">Lokasi</span>
                    <span class="font-bold">{{ $machine->location }}</span>
                </div>

                <div class="flex items-center justify-between rounded-lg border border-sajihangat-border px-4 py-3">
                    <span class="text-sajihangat-muted">IP Address</span>
                    <span class="font-bold">{{ $machine->ip_address ?: '—' }}</span>
                </div>
            </div>
        </section>

        <!-- Telemetri -->
        <section class="panel p-6">
            <div class="mb-5 flex items-center justify-between gap-3">
                <h3 class="text-base font-extrabold">Telemetri Terakhir</h3>

                <span class="rounded-full bg-[#FFF4EA] px-2.5 py-1 text-[10px] font-bold text-sajihangat-primary">
                    60–65°C
                </span>
            </div>

            @if ($telemetry)
                <p class="text-[10px] font-bold uppercase tracking-wider text-sajihangat-muted">Suhu</p>

                <p class="mt-1 text-3xl font-extrabold text-sajihangat-primary">
                    {{ $telemetry->temperature !== null ? number_format((float) $telemetry->temperature, 1, ',', '.') . ' °C' : '—' }}
                </p>

                <div class="mt-5 grid grid-cols-2 gap-3">
                    <div class="rounded-lg bg-[#FCF8F2] p-3">
                        <p class="text-[10px] font-semibold text-sajihangat-muted">Kelembapan</p>
                        <p class="mt-1 text-sm font-extrabold">
                            {{ $telemetry->humidity !== null ? number_format((float) $telemetry->humidity, 1, ',', '.') . ' %' : '—' }}
                        </p>
                    </div>

                    <div class="rounded-lg bg-[#FCF8F2] p-3">
                        <p class="text-[10px] font-semibold text-sajihangat-muted">Tegangan</p>
                        <p class="mt-1 text-sm font-extrabold">
                            {{ $telemetry->voltage !== null ? number_format((float) $telemetry->voltage, 1, ',', '.') . ' V' : '—' }}
                        </p>
                    </div>
                </div>

                <div class="mt-4 space-y-2 text-xs">
                    <div class="flex items-center justify-between">
                        <span class="text-sajihangat-muted">Status sensor</span>
                        <span class="font-bold">{{ $telemetry->sensor_status ?: '—' }}</span>
                    </div>

                    <div class="flex items-center justify-between">
                        <span class="text-sajihangat-muted">Direkam</span>
                        <span class="font-bold">
                            {{ $telemetry->recorded_at ? $telemetry->recorded_at->format('d M Y H:i') : '—' }}
                        </span>
                    </div>
                </div>
            @else
                <div class="py-8 text-center">
                    <p class="text-sm font-bold">Belum ada data telemetri</p>
                    <p class="mt-1 text-xs text-sajihangat-muted">
                        Data akan muncul setelah MQTT subscriber menerima payload mesin ini.
                    </p>
                </div>
            @endif
        </section>

    </div>

    <!-- Slot mesin -->
    <section class="panel mb-8 overflow-hidden">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-sajihangat-border px-5 py-5 sm:px-6">
            <div>
                <h3 class="text-base font-extrabold">Slot Mesin</h3>
                <p class="mt-1 text-xs text-sajihangat-muted">
                    Stok per slot menjadi acuan stok mesin. Inventory dihitung ulang otomatis.
                </p>
            </div>

            <span class="rounded-full bg-[#FCF8F2] px-3 py-1.5 text-[10px] font-bold text-sajihangat-muted">
                {{ $machine->slots->count() }} SLOT
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[720px] text-left text-sm">
                <thead class="bg-[#FCF8F2] text-[10px] uppercase tracking-wider text-sajihangat-muted">
                    <tr>
                        <th class="px-6 py-4 font-extrabold">Nomor Slot</th>
                        <th class="px-6 py-4 font-extrabold">Produk</th>
                        <th class="px-6 py-4 font-extrabold">Stok</th>
                        <th class="px-6 py-4 font-extrabold">Status</th>
                        <th class="px-6 py-4 text-right font-extrabold">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-sajihangat-border">
                    @forelse ($machine->slots as $slot)
                        @php
                            $slotBadge = match ($slot->status) {
                                'active' => 'bg-[#E7F7EC] text-[#27834B]',
                                'empty' => 'bg-[#FFF5D9] text-[#A66B00]',
                                default => 'bg-[#F3F4F6] text-[#6B7280]',
                            };

                            $isLow = (int) $slot->current_stock > 0
                                && (int) $slot->current_stock <= 2
                                && $slot->status !== 'disabled';

                            $slotData = [
                                'product_id' => $slot->product_id,
                                'slot_number' => $slot->slot_number,
                                'capacity' => $slot->capacity,
                                'current_stock' => $slot->current_stock,
                                'status' => $slot->status,
                                'update_url' => route('admin.machines.slots.update', [$machine, $slot]),
                            ];
                        @endphp

                        <tr class="transition hover:bg-[#FFFCF8]">
                            <td class="px-6 py-4">
                                <span class="inline-flex min-w-[44px] items-center justify-center rounded-lg bg-[#FFF0E5] px-2.5 py-1.5 text-xs font-extrabold text-sajihangat-primary">
                                    {{ $slot->slot_number }}
                                </span>
                            </td>

                            <td class="px-6 py-4">
                                <p class="font-bold">
                                    {{ $slot->product->name ?? 'Produk tidak ditemukan' }}
                                </p>
                                <p class="mt-1 text-[10px] text-sajihangat-muted">
                                    {{ $slot->product->category->name ?? '—' }}
                                </p>
                            </td>

                            <td class="px-6 py-4">
                                <span class="text-xs font-extrabold {{ $isLow ? 'text-[#B77908]' : 'text-sajihangat-dark' }}">
                                    {{ $slot->current_stock }} / {{ $slot->capacity }}
                                </span>
                            </td>

                            <td class="px-6 py-4">
                                <span class="inline-flex rounded-full px-2.5 py-1 text-[10px] font-bold {{ $slotBadge }}">
                                    {{ ucfirst($slot->status) }}
                                </span>
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <button
                                        type="button"
                                        class="btn-secondary !px-3 !py-2 !text-xs"
                                        data-slot="{{ json_encode($slotData) }}"
                                        onclick="openSlotModal(JSON.parse(this.dataset.slot))"
                                    >
                                        Edit
                                    </button>

                                    <form
                                        method="POST"
                                        action="{{ route('admin.machines.slots.destroy', [$machine, $slot]) }}"
                                        onsubmit="return confirm('Hapus slot {{ $slot->slot_number }}? Stok inventory akan dihitung ulang.');"
                                    >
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
                            <td colspan="5" class="px-6 py-12 text-center">
                                <p class="text-sm font-bold">Belum ada slot</p>
                                <p class="mt-1 text-xs text-sajihangat-muted">
                                    Tambahkan slot dan pilih produk untuk mulai mengisi stok mesin.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <!-- Riwayat -->
    <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">

        <section class="panel overflow-hidden">
            <div class="border-b border-sajihangat-border px-5 py-4">
                <h3 class="text-sm font-extrabold">Riwayat Status</h3>
            </div>

            <div class="divide-y divide-sajihangat-border">
                @forelse ($machine->statusLogs as $log)
                    <div class="flex items-start justify-between gap-3 px-5 py-3.5">
                        <div>
                            <p class="text-xs font-bold">{{ ucfirst($log->status) }}</p>
                            <p class="mt-1 text-[11px] text-sajihangat-muted">
                                {{ $log->description ?: 'Tanpa keterangan' }}
                            </p>
                        </div>

                        <span class="shrink-0 text-[10px] font-semibold text-sajihangat-muted">
                            {{ $log->started_at ? $log->started_at->format('d M Y H:i') : $log->created_at->format('d M Y H:i') }}
                        </span>
                    </div>
                @empty
                    <p class="px-5 py-8 text-center text-xs text-sajihangat-muted">
                        Belum ada riwayat status.
                    </p>
                @endforelse
            </div>
        </section>

        <section class="panel overflow-hidden">
            <div class="border-b border-sajihangat-border px-5 py-4">
                <h3 class="text-sm font-extrabold">Riwayat Maintenance</h3>
            </div>

            <div class="divide-y divide-sajihangat-border">
                @forelse ($machine->maintenanceLogs as $log)
                    <div class="flex items-start justify-between gap-3 px-5 py-3.5">
                        <div>
                            <p class="text-xs font-bold">{{ $log->title }}</p>
                            <p class="mt-1 text-[11px] text-sajihangat-muted">
                                {{ ucfirst($log->type) }} · {{ str_replace('_', ' ', ucfirst($log->status)) }}
                            </p>
                        </div>

                        <span class="shrink-0 text-[10px] font-semibold text-sajihangat-muted">
                            {{ $log->started_at ? $log->started_at->format('d M Y H:i') : $log->created_at->format('d M Y H:i') }}
                        </span>
                    </div>
                @empty
                    <p class="px-5 py-8 text-center text-xs text-sajihangat-muted">
                        Belum ada riwayat maintenance.
                    </p>
                @endforelse
            </div>
        </section>

    </div>

    @include('admin.machines.partials.machine-form')
    @include('admin.machines.partials.slot-form')

@endsection