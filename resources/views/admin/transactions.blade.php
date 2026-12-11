@extends('layouts.admin')

@section('title', 'Transaksi | SajiHangat')

@section('content')

    <header class="mb-8">
        <div class="mb-2 flex items-center gap-2 text-xs font-semibold text-sajihangat-muted">
            <span>Admin</span>
            <span>/</span>
            <span class="text-sajihangat-primary">Transaksi</span>
        </div>

        <h2 class="text-2xl font-extrabold tracking-tight sm:text-3xl">
            Transaksi
        </h2>

        <p class="mt-2 text-sm leading-6 text-sajihangat-muted">
            Riwayat pembayaran dan pesanan pelanggan. Data bersifat baca saja.
        </p>
    </header>

    <!-- Statistik -->
    <section class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <article class="panel p-5">
            <p class="text-xs font-semibold text-sajihangat-muted">Pendapatan Hari Ini</p>
            <p class="mt-2 text-2xl font-extrabold tracking-tight text-sajihangat-green">
                Rp {{ number_format((float) $stats['paid_today'], 0, ',', '.') }}
            </p>
            <p class="mt-2 text-xs text-sajihangat-muted">Hanya pembayaran berstatus lunas</p>
        </article>

        <article class="panel p-5">
            <p class="text-xs font-semibold text-sajihangat-muted">Transaksi Lunas</p>
            <p class="mt-2 text-3xl font-extrabold tracking-tight">{{ number_format($stats['paid_count'], 0, ',', '.') }}</p>
            <p class="mt-2 text-xs text-sajihangat-muted">Dari {{ number_format($stats['total'], 0, ',', '.') }} pembayaran</p>
        </article>

        <article class="panel p-5">
            <p class="text-xs font-semibold text-sajihangat-muted">Menunggu Pembayaran</p>
            <p class="mt-2 text-3xl font-extrabold tracking-tight text-[#B77908]">{{ number_format($stats['pending_count'], 0, ',', '.') }}</p>
            <p class="mt-2 text-xs text-sajihangat-muted">Status pending</p>
        </article>

        <article class="panel p-5">
            <p class="text-xs font-semibold text-sajihangat-muted">Total Refund</p>
            <p class="mt-2 text-2xl font-extrabold tracking-tight text-[#B42318]">
                Rp {{ number_format((float) $stats['refunded'], 0, ',', '.') }}
            </p>
            <p class="mt-2 text-xs text-sajihangat-muted">Dana yang dikembalikan</p>
        </article>
    </section>

    <!-- Filter -->
    <section class="panel mb-6 p-5">
        <form method="GET" action="{{ route('admin.transactions') }}" class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-6">
            <div class="lg:col-span-2">
                <label for="filter_search" class="form-label">Cari</label>
                <input id="filter_search" type="text" name="search" value="{{ request('search') }}"
                       placeholder="No. order / ID transaksi" class="form-input">
            </div>

            <div>
                <label for="filter_status" class="form-label">Status</label>
                <select id="filter_status" name="status" class="form-input">
                    <option value="">Semua status</option>
                    <option value="paid" @selected(request('status') === 'paid')>Lunas</option>
                    <option value="pending" @selected(request('status') === 'pending')>Pending</option>
                    <option value="failed" @selected(request('status') === 'failed')>Gagal</option>
                    <option value="refunded" @selected(request('status') === 'refunded')>Refund</option>
                </select>
            </div>

            <div>
                <label for="filter_method" class="form-label">Metode</label>
                <select id="filter_method" name="method" class="form-input">
                    <option value="">Semua metode</option>
                    @foreach ($methods as $method)
                        <option value="{{ $method }}" @selected(request('method') === $method)>
                            {{ ucfirst(str_replace('_', ' ', $method)) }}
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

            <div class="flex items-end gap-2 sm:col-span-2 lg:col-span-6">
                <button type="submit" class="btn-primary">Terapkan</button>
                <a href="{{ route('admin.transactions') }}" class="btn-secondary">Reset</a>
            </div>
        </form>
    </section>

    <!-- Tabel pembayaran -->
    <section class="panel mb-6 overflow-hidden">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-sajihangat-border px-5 py-5 sm:px-6">
            <div>
                <h3 class="text-base font-extrabold">Riwayat Pembayaran</h3>
                <p class="mt-1 text-xs text-sajihangat-muted">Terbaru ditampilkan lebih dulu.</p>
            </div>

            <span class="rounded-full bg-[#FCF8F2] px-3 py-1.5 text-[10px] font-bold text-sajihangat-muted">
                {{ method_exists($payments, 'total') ? $payments->total() : $payments->count() }} PEMBAYARAN
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[980px] text-left text-sm">
                <thead class="bg-[#FCF8F2] text-[10px] uppercase tracking-wider text-sajihangat-muted">
                    <tr>
                        <th class="px-6 py-4 font-extrabold">Waktu</th>
                        <th class="px-6 py-4 font-extrabold">No. Order</th>
                        <th class="px-6 py-4 font-extrabold">Mesin</th>
                        <th class="px-6 py-4 font-extrabold">Metode</th>
                        <th class="px-6 py-4 font-extrabold">Jumlah</th>
                        <th class="px-6 py-4 font-extrabold">Status</th>
                        <th class="px-6 py-4 font-extrabold">ID Transaksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-sajihangat-border">
                    @forelse ($payments as $payment)
                        @php
                            $badge = match ($payment->payment_status) {
                                'paid'     => 'bg-[#E7F7EC] text-[#27834B]',
                                'pending'  => 'bg-[#FFF5D9] text-[#A66B00]',
                                'refunded' => 'bg-[#EEF2FF] text-[#4338CA]',
                                default    => 'bg-[#FDE8E8] text-[#B42318]',
                            };

                            $label = match ($payment->payment_status) {
                                'paid'     => 'Lunas',
                                'pending'  => 'Pending',
                                'refunded' => 'Refund',
                                default    => 'Gagal',
                            };
                        @endphp

                        <tr class="transition hover:bg-[#FFFCF8]">
                            <td class="px-6 py-4">
                                <p class="text-xs font-bold">{{ $payment->created_at?->format('d M Y') }}</p>
                                <p class="mt-1 text-[10px] text-sajihangat-muted">{{ $payment->created_at?->format('H:i') }} WIB</p>
                            </td>

                            <td class="px-6 py-4 text-xs font-semibold">
                                {{ $payment->order->order_number ?? '—' }}
                            </td>

                            <td class="px-6 py-4 text-xs text-sajihangat-muted">
                                {{ $payment->order->machine->name ?? '—' }}
                            </td>

                            <td class="px-6 py-4 text-xs font-semibold capitalize">
                                {{ str_replace('_', ' ', $payment->payment_method) }}
                            </td>

                            <td class="px-6 py-4 text-xs font-extrabold">
                                Rp {{ number_format((float) $payment->amount, 0, ',', '.') }}
                            </td>

                            <td class="px-6 py-4">
                                <span class="inline-flex rounded-full px-2.5 py-1 text-[10px] font-bold {{ $badge }}">
                                    {{ $label }}
                                </span>
                            </td>

                            <td class="px-6 py-4 text-[10px] text-sajihangat-muted">
                                {{ $payment->transaction_id ?: '—' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-14 text-center">
                                <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-[#FFF0E5] text-sajihangat-primary">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M4 3h16v18H4z"/>
                                        <path d="M8 7h8M8 11h8M8 15h5"/>
                                    </svg>
                                </div>
                                <p class="text-sm font-bold">Belum ada transaksi</p>
                                <p class="mt-1 text-xs text-sajihangat-muted">Transaksi akan muncul setelah pelanggan melakukan pembayaran.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if (method_exists($payments, 'hasPages') && $payments->hasPages())
            <div class="border-t border-sajihangat-border px-5 py-4">
                {{ $payments->links() }}
            </div>
        @endif
    </section>

    <!-- Pesanan terbaru -->
    <section class="panel overflow-hidden">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-sajihangat-border px-5 py-5 sm:px-6">
            <div>
                <h3 class="text-base font-extrabold">Pesanan Terbaru</h3>
                <p class="mt-1 text-xs text-sajihangat-muted">8 pesanan terakhir dari semua mesin.</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[760px] text-left text-sm">
                <thead class="bg-[#FCF8F2] text-[10px] uppercase tracking-wider text-sajihangat-muted">
                    <tr>
                        <th class="px-6 py-4 font-extrabold">No. Order</th>
                        <th class="px-6 py-4 font-extrabold">Mesin</th>
                        <th class="px-6 py-4 font-extrabold">Item</th>
                        <th class="px-6 py-4 font-extrabold">Total</th>
                        <th class="px-6 py-4 font-extrabold">Status</th>
                        <th class="px-6 py-4 font-extrabold">Waktu</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-sajihangat-border">
                    @forelse ($orders as $order)
                        @php
                            $orderBadge = match ($order->status) {
                                'completed'  => 'bg-[#E7F7EC] text-[#27834B]',
                                'paid'       => 'bg-[#E7F7EC] text-[#27834B]',
                                'processing' => 'bg-[#EEF2FF] text-[#4338CA]',
                                'pending'    => 'bg-[#FFF5D9] text-[#A66B00]',
                                default      => 'bg-[#FDE8E8] text-[#B42318]',
                            };
                        @endphp

                        <tr class="transition hover:bg-[#FFFCF8]">
                            <td class="px-6 py-4 text-xs font-bold">{{ $order->order_number }}</td>
                            <td class="px-6 py-4 text-xs text-sajihangat-muted">{{ $order->machine->name ?? '—' }}</td>
                            <td class="px-6 py-4 text-xs font-semibold">{{ $order->order_items_count }} item</td>
                            <td class="px-6 py-4 text-xs font-extrabold">
                                Rp {{ number_format((float) $order->total_price, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex rounded-full px-2.5 py-1 text-[10px] font-bold {{ $orderBadge }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-xs text-sajihangat-muted">
                                {{ $order->created_at?->format('d M Y H:i') ?? '—' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <p class="text-sm font-bold">Belum ada pesanan</p>
                                <p class="mt-1 text-xs text-sajihangat-muted">Pesanan pelanggan akan tampil di sini.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

@endsection
