@extends('layouts.admin')

@section('title', 'Telemetri | SajiHangat')

@section('content')

    <header class="mb-8">
        <div class="mb-2 flex items-center gap-2 text-xs font-semibold text-sajihangat-muted">
            <span>Admin</span>
            <span>/</span>
            <span class="text-sajihangat-primary">Telemetri</span>
        </div>

        <h2 class="text-2xl font-extrabold tracking-tight sm:text-3xl">
            Telemetri
        </h2>

        <p class="mt-2 text-sm leading-6 text-sajihangat-muted">
            Data sensor mesin: suhu, kelembapan, tegangan, dan status sensor. Data bersifat baca saja.
        </p>
    </header>

    <!-- Statistik -->
    <section class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <article class="panel p-5">
            <p class="text-xs font-semibold text-sajihangat-muted">Total Pembacaan</p>
            <p class="mt-2 text-3xl font-extrabold tracking-tight">{{ number_format($stats['total'], 0, ',', '.') }}</p>
            <p class="mt-2 text-xs text-sajihangat-muted">Seluruh riwayat telemetri</p>
        </article>

        <article class="panel p-5">
            <p class="text-xs font-semibold text-sajihangat-muted">Pembacaan Hari Ini</p>
            <p class="mt-2 text-3xl font-extrabold tracking-tight text-sajihangat-primary">{{ number_format($stats['today'], 0, ',', '.') }}</p>
            <p class="mt-2 text-xs text-sajihangat-muted">Dari {{ $stats['reporting'] }} mesin melapor</p>
        </article>

        <article class="panel p-5">
            <p class="text-xs font-semibold text-sajihangat-muted">Rata-rata Suhu Hari Ini</p>
            <p class="mt-2 text-3xl font-extrabold tracking-tight text-[#B77908]">
                {{ $stats['avg_temp'] !== null ? number_format((float) $stats['avg_temp'], 1, ',', '.') . ' °C' : '—' }}
            </p>
            <p class="mt-2 text-xs text-sajihangat-muted">Suhu penyimpanan makanan</p>
        </article>

        <article class="panel p-5">
            <p class="text-xs font-semibold text-sajihangat-muted">Mesin Terpantau</p>
            <p class="mt-2 text-3xl font-extrabold tracking-tight text-sajihangat-green">{{ $machines->count() }}</p>
            <p class="mt-2 text-xs text-sajihangat-muted">Total mesin terdaftar</p>
        </article>
    </section>

    <!-- Filter -->
    <section class="panel mb-6 p-5">
        <form method="GET" action="{{ route('admin.telemetry') }}" class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-5">
            <div>
                <label for="filter_machine" class="form-label">Mesin</label>
                <select id="filter_machine" name="machine_id" class="form-input">
                    <option value="">Semua mesin</option>
                    @foreach ($machines as $machine)
                        <option value="{{ $machine->id }}" @selected((string) request('machine_id') === (string) $machine->id)>
                            {{ $machine->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="filter_sensor" class="form-label">Status Sensor</label>
                <select id="filter_sensor" name="sensor_status" class="form-input">
                    <option value="">Semua status</option>
                    @foreach ($sensorStatuses as $sensorStatus)
                        <option value="{{ $sensorStatus }}" @selected(request('sensor_status') === $sensorStatus)>
                            {{ ucfirst(str_replace('_', ' ', $sensorStatus)) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="filter_from" class="form-label">Dari</label>
                <input id="filter_from" type="date" name="date_from" value="{{ request('date_from') }}" class="form-input">
            </div>

            <div>
                <label for="filter_to" class="form-label">Sampai</label>
                <input id="filter_to" type="date" name="date_to" value="{{ request('date_to') }}" class="form-input">
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="btn-primary">Terapkan</button>
                <a href="{{ route('admin.telemetry') }}" class="btn-secondary">Reset</a>
            </div>
        </form>
    </section>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">

        <!-- Riwayat telemetri -->
        <section class="panel overflow-hidden xl:col-span-2">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-sajihangat-border px-5 py-5 sm:px-6">
                <div>
                    <h3 class="text-base font-extrabold">Riwayat Telemetri</h3>
                    <p class="mt-1 text-xs text-sajihangat-muted">Pembacaan sensor terbaru ditampilkan lebih dulu.</p>
                </div>

                <span class="rounded-full bg-[#FCF8F2] px-3 py-1.5 text-[10px] font-bold text-sajihangat-muted">
                    {{ method_exists($readings, 'total') ? $readings->total() : $readings->count() }} DATA
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[820px] text-left text-sm">
                    <thead class="bg-[#FCF8F2] text-[10px] uppercase tracking-wider text-sajihangat-muted">
                        <tr>
                            <th class="px-6 py-4 font-extrabold">Waktu</th>
                            <th class="px-6 py-4 font-extrabold">Mesin</th>
                            <th class="px-6 py-4 font-extrabold">Suhu</th>
                            <th class="px-6 py-4 font-extrabold">Kelembapan</th>
                            <th class="px-6 py-4 font-extrabold">Tegangan</th>
                            <th class="px-6 py-4 font-extrabold">Sensor</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-sajihangat-border">
                        @forelse ($readings as $reading)
                            @php
                                $sensor = strtolower((string) $reading->sensor_status);

                                $sensorBadge = match (true) {
                                    in_array($sensor, ['ok', 'normal', 'good', 'online', 'active'], true) => 'bg-[#E7F7EC] text-[#27834B]',
                                    $sensor === '' => 'bg-[#F3F4F6] text-[#6B7280]',
                                    str_contains($sensor, 'warn') => 'bg-[#FFF5D9] text-[#A66B00]',
                                    default => 'bg-[#FDE8E8] text-[#B42318]',
                                };

                                $temp = $reading->temperature !== null ? (float) $reading->temperature : null;
                                $tempColor = $temp === null
                                    ? 'text-sajihangat-muted'
                                    : ($temp > 8 ? 'text-[#B77908]' : 'text-sajihangat-dark');
                            @endphp

                            <tr class="transition hover:bg-[#FFFCF8]">
                                <td class="px-6 py-4">
                                    <p class="text-xs font-bold">{{ $reading->recorded_at?->format('d M Y') ?? '—' }}</p>
                                    <p class="mt-1 text-[10px] text-sajihangat-muted">{{ $reading->recorded_at?->format('H:i:s') }} WIB</p>
                                </td>

                                <td class="px-6 py-4">
                                    <p class="text-xs font-bold">{{ $reading->machine->name ?? '—' }}</p>
                                    <p class="mt-1 text-[10px] text-sajihangat-muted">{{ $reading->machine->location ?? '' }}</p>
                                </td>

                                <td class="px-6 py-4">
                                    <span class="text-xs font-extrabold {{ $tempColor }}">
                                        {{ $temp !== null ? number_format($temp, 1, ',', '.') . ' °C' : '—' }}
                                    </span>
                                </td>

                                <td class="px-6 py-4 text-xs font-semibold text-sajihangat-muted">
                                    {{ $reading->humidity !== null ? number_format((float) $reading->humidity, 1, ',', '.') . ' %' : '—' }}
                                </td>

                                <td class="px-6 py-4 text-xs font-semibold text-sajihangat-muted">
                                    {{ $reading->voltage !== null ? number_format((float) $reading->voltage, 1, ',', '.') . ' V' : '—' }}
                                </td>

                                <td class="px-6 py-4">
                                    <span class="inline-flex rounded-full px-2.5 py-1 text-[10px] font-bold {{ $sensorBadge }}">
                                        {{ $reading->sensor_status ? ucfirst(str_replace('_', ' ', $reading->sensor_status)) : 'Tidak diketahui' }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-14 text-center">
                                    <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-[#FFF0E5] text-sajihangat-primary">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M3 12h3l3-8 5 16 3-8h4"/>
                                        </svg>
                                    </div>
                                    <p class="text-sm font-bold">Belum ada data telemetri</p>
                                    <p class="mt-1 text-xs text-sajihangat-muted">Data akan muncul setelah mesin mengirim pembacaan sensor.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if (method_exists($readings, 'hasPages') && $readings->hasPages())
                <div class="border-t border-sajihangat-border px-5 py-4">
                    {{ $readings->links() }}
                </div>
            @endif
        </section>

        <div class="space-y-6">

            <!-- Kondisi terakhir per mesin -->
            <section class="panel p-5 sm:p-6">
                <h3 class="text-base font-extrabold">Kondisi Terakhir</h3>
                <p class="mt-1 text-xs text-sajihangat-muted">Pembacaan terbaru tiap mesin.</p>

                <div class="mt-4 space-y-3">
                    @forelse ($machines as $machine)
                        @php
                            $latest = $latestPerMachine[$machine->id] ?? null;
                            $isStale = $latest?->recorded_at && $latest->recorded_at->lt(now()->subHours(24));
                        @endphp

                        <article class="rounded-xl border border-sajihangat-border p-4">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="truncate text-xs font-bold">{{ $machine->name }}</p>
                                    <p class="mt-1 truncate text-[10px] text-sajihangat-muted">{{ $machine->location }}</p>
                                </div>

                                <span class="shrink-0 rounded-full px-2 py-1 text-[9px] font-bold {{ $latest && ! $isStale ? 'bg-[#E7F7EC] text-[#27834B]' : 'bg-[#F3F4F6] text-[#6B7280]' }}">
                                    {{ $latest ? ($isStale ? 'Basi' : 'Live') : 'Belum ada' }}
                                </span>
                            </div>

                            @if ($latest)
                                <div class="mt-3 grid grid-cols-3 gap-2 text-center">
                                    <div class="rounded-lg bg-[#FCF8F2] py-2">
                                        <p class="text-[9px] text-sajihangat-muted">Suhu</p>
                                        <p class="mt-0.5 text-xs font-extrabold">{{ $latest->temperature !== null ? number_format((float) $latest->temperature, 1, ',', '.') . '°' : '—' }}</p>
                                    </div>
                                    <div class="rounded-lg bg-[#FCF8F2] py-2">
                                        <p class="text-[9px] text-sajihangat-muted">Lembap</p>
                                        <p class="mt-0.5 text-xs font-extrabold">{{ $latest->humidity !== null ? number_format((float) $latest->humidity, 0) . '%' : '—' }}</p>
                                    </div>
                                    <div class="rounded-lg bg-[#FCF8F2] py-2">
                                        <p class="text-[9px] text-sajihangat-muted">Tegangan</p>
                                        <p class="mt-0.5 text-xs font-extrabold">{{ $latest->voltage !== null ? number_format((float) $latest->voltage, 0) . 'V' : '—' }}</p>
                                    </div>
                                </div>

                                <p class="mt-2 text-[10px] text-sajihangat-muted">
                                    {{ $latest->recorded_at?->diffForHumans() ?? '—' }}
                                </p>
                            @else
                                <p class="mt-3 text-[10px] text-sajihangat-muted">Belum ada pembacaan sensor.</p>
                            @endif
                        </article>
                    @empty
                        <p class="text-xs text-sajihangat-muted">Belum ada mesin terdaftar.</p>
                    @endforelse
                </div>
            </section>

            <!-- Log status mesin -->
            <section class="panel p-5 sm:p-6">
                <h3 class="text-base font-extrabold">Log Status Mesin</h3>
                <p class="mt-1 text-xs text-sajihangat-muted">Perubahan status terakhir.</p>

                <div class="mt-4 space-y-3">
                    @forelse ($statusLogs as $log)
                        @php
                            $logBadge = match ($log->status) {
                                'active'      => 'bg-[#E7F7EC] text-[#27834B]',
                                'maintenance' => 'bg-[#FFF5D9] text-[#A66B00]',
                                'offline'     => 'bg-[#FDE8E8] text-[#B42318]',
                                default       => 'bg-[#F3F4F6] text-[#6B7280]',
                            };
                        @endphp

                        <div class="flex items-start gap-3 border-b border-sajihangat-border pb-3 last:border-none last:pb-0">
                            <span class="mt-1 h-2 w-2 shrink-0 rounded-full {{ $log->status === 'active' ? 'bg-[#27834B]' : ($log->status === 'maintenance' ? 'bg-[#B77908]' : ($log->status === 'offline' ? 'bg-[#B42318]' : 'bg-[#9CA3AF]')) }}"></span>

                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <p class="text-xs font-bold">{{ $log->machine->name ?? '—' }}</p>
                                    <span class="inline-flex rounded-full px-2 py-0.5 text-[9px] font-bold {{ $logBadge }}">
                                        {{ ucfirst($log->status) }}
                                    </span>
                                </div>

                                <p class="mt-1 text-[10px] text-sajihangat-muted">
                                    {{ $log->description ?: 'Tanpa keterangan' }}
                                </p>

                                <p class="mt-1 text-[10px] text-sajihangat-muted">
                                    {{ $log->started_at?->format('d M Y H:i') ?? $log->created_at?->format('d M Y H:i') ?? '—' }}
                                </p>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-sajihangat-muted">Belum ada log status.</p>
                    @endforelse
                </div>
            </section>

        </div>
    </div>

@endsection
