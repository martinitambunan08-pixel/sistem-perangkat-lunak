<!-- SIDEBAR -->
<aside class="sidebar flex flex-col justify-between bg-sajihangat-cream md:fixed md:inset-y-0 md:left-0 md:w-[245px] md:overflow-y-auto md:border-r md:border-[#E5D4BC]">

    <div class="p-5 md:p-6">

        <!-- Brand -->
        <a href="{{ route('admin.dashboard') }}" class="mb-8 flex w-full shrink-0 items-center gap-[9px]">

            <div class="flex h-[38px] w-[38px] shrink-0 items-center justify-center rounded-[9px] bg-[#C9360B]">
                <svg viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" aria-label="Logo SajiHangat" class="block h-[25px] w-[25px]">
                    <path d="M15 34H42C42 45 35 51 28 51C21 51 15 44 15 34Z" stroke="white" stroke-width="3.5" stroke-linejoin="round"/>
                    <path d="M12 34H45" stroke="white" stroke-width="3.5" stroke-linecap="round"/>
                    <path d="M22 25C18 21 26 19 22 14" stroke="white" stroke-width="3" stroke-linecap="round"/>
                    <path d="M30 25C26 21 34 19 30 14" stroke="white" stroke-width="3" stroke-linecap="round"/>
                    <path d="M38 25C34 21 42 19 38 14" stroke="white" stroke-width="3" stroke-linecap="round"/>
                    <path d="M43 31L49 10C50 7 54 8 55 11" stroke="white" stroke-width="3.5" stroke-linecap="round"/>
                </svg>
            </div>

            <div class="min-w-0 flex-1">
                <h1 class="m-0 whitespace-nowrap text-[23px] font-extrabold leading-[1.2] tracking-[-0.5px] text-[#C9360B]">
                    SajiHangat
                </h1>

                <p class="mt-[2px] whitespace-nowrap text-[12px] leading-[1.3] text-[#65564D]">
                    Portal Manajemen Mesin
                </p>
            </div>

        </a>

        <!-- Navigation -->
        <p class="mb-3 px-3 text-[10px] font-extrabold uppercase tracking-[2px] text-[#9B8069]">
            Menu Utama
        </p>

        <nav class="space-y-2">

            <a href="{{ route('admin.dashboard') }}"
               class="nav-item {{ request()->routeIs('admin.dashboard') ? 'nav-active' : '' }}">
                <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="7" height="9" rx="1"/>
                    <rect x="14" y="3" width="7" height="5" rx="1"/>
                    <rect x="14" y="12" width="7" height="9" rx="1"/>
                    <rect x="3" y="16" width="7" height="5" rx="1"/>
                </svg>
                Dashboard
            </a>

            <a href="{{ route('admin.machines.index') }}"
               class="nav-item {{ request()->routeIs('admin.machines.*') ? 'nav-active' : '' }}">
                <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="4" y="2" width="16" height="20" rx="2"/>
                    <path d="M8 6h8M8 10h8M8 14h5"/>
                </svg>
                Mesin
            </a>

            <a href="{{ route('admin.daily-menu.index') }}"
               class="nav-item {{ request()->routeIs('admin.daily-menu.*') ? 'nav-active' : '' }}">
                <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 8a2 2 0 0 0-2-2h-3"/>
                    <path d="M3 8a2 2 0 0 1 2-2h3"/>
                    <path d="M3 8v12h18V8"/>
                    <path d="M8 6V4a4 4 0 0 1 8 0v2"/>
                    <path d="M3 12h18"/>
                </svg>
                Menu Harian
            </a>

            <a href="{{ route('admin.menu-stock') }}"
               class="nav-item {{ request()->routeIs('admin.menu-stock*') ? 'nav-active' : '' }}">
                <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 8a2 2 0 0 0-2-2h-3"/>
                    <path d="M3 8a2 2 0 0 1 2-2h3"/>
                    <rect x="3" y="8" width="18" height="13" rx="2"/>
                    <path d="M12 12v5M9.5 14.5h5"/>
                </svg>
                Stok Makanan
            </a>

            <a href="{{ route('admin.transactions') }}"
               class="nav-item {{ request()->routeIs('admin.transactions*') ? 'nav-active' : '' }}">
                <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 3h16v18H4z"/>
                    <path d="M8 7h8M8 11h8M8 15h5"/>
                </svg>
                Transaksi
            </a>

            <a href="{{ route('admin.telemetry') }}"
               class="nav-item {{ request()->routeIs('admin.telemetry*') ? 'nav-active' : '' }}">
                <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 12h3l3-8 5 16 3-8h4"/>
                </svg>
                Telemetri
            </a>

        </nav>

        <div class="my-6 border-t border-[#DDC8AD]"></div>

        <p class="mb-3 px-3 text-[10px] font-extrabold uppercase tracking-[2px] text-[#9B8069]">
            Bantuan
        </p>

        <div class="nav-item nav-disabled">
            <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/>
                <path d="M9.5 9a2.5 2.5 0 0 1 4.8 1c0 2-2.3 2.3-2.3 4"/>
                <path d="M12 17h.01"/>
            </svg>
            Pusat Bantuan
            <span class="ml-auto text-[9px]">Segera</span>
        </div>

    </div>

    <!-- Admin Profile -->
    <div class="border-t border-[#DDC8AD] p-5">

        <div class="mb-4 flex items-center gap-3">
            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-sajihangat-primary font-bold text-white">
                {{ strtoupper(substr($adminName, 0, 1)) }}
            </div>

            <div class="min-w-0 flex-1">
                <p class="truncate text-sm font-bold text-sajihangat-dark">
                    {{ $adminName }}
                </p>
                <p class="truncate text-xs text-[#806B59]">
                    {{ $adminEmail }}
                </p>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit"
                    class="flex w-full items-center justify-center gap-2 rounded-xl border border-[#D7BCA4] bg-white px-4 py-3 text-sm font-bold text-sajihangat-primary transition hover:border-sajihangat-primary hover:bg-[#FFF6EE]">
                <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                    <path d="M16 17l5-5-5-5"/>
                    <path d="M21 12H9"/>
                </svg>
                Logout
            </button>
        </form>

    </div>
</aside>
