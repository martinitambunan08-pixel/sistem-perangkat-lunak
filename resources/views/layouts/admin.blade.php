<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard Admin | SajiHangat')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Arial', 'Helvetica', 'sans-serif'],
                    },
                    colors: {
                        sajihangat: {
                            primary: '#BD360D',
                            hover: '#9E2C0B',
                            cream: '#F3E5CF',
                            background: '#FAF8F4',
                            dark: '#30251F',
                            muted: '#88796E',
                            border: '#EDE3D6',
                            green: '#27834B',
                        }
                    },
                    boxShadow: {
                        soft: '0 4px 20px rgba(67, 42, 24, 0.045)',
                    }
                }
            }
        }
    </script>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            background: #FAF8F4;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            border-radius: 10px;
            color: #715D4D;
            font-size: 13px;
            font-weight: 600;
            transition: all .2s ease;
        }

        .nav-item:hover:not(.nav-active):not(.nav-disabled) {
            background: #F9EBDD;
            color: #BD360D;
        }

        .nav-active {
            background: #BD360D;
            color: white;
            box-shadow: 0 4px 10px rgba(189, 54, 13, .16);
        }

        .nav-disabled {
            color: #AA9D91;
            cursor: default;
        }

        .panel {
            background: white;
            border: 1px solid #EDE3D6;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(67, 42, 24, .035);
        }

        .icon-box {
            width: 42px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            flex-shrink: 0;
        }

        .form-label {
            display: block;
            margin-bottom: 6px;
            color: #88796E;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .8px;
            text-transform: uppercase;
        }

        .form-input {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #E5D9CB;
            border-radius: 10px;
            background: #fff;
            color: #30251F;
            font-size: 13px;
            outline: none;
            transition: border-color .15s ease, box-shadow .15s ease;
        }

        .form-input:focus {
            border-color: #BD360D;
            box-shadow: 0 0 0 3px rgba(189, 54, 13, .1);
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 16px;
            border-radius: 10px;
            background: #BD360D;
            color: #fff;
            font-size: 13px;
            font-weight: 700;
            transition: background .15s ease;
        }

        .btn-primary:hover {
            background: #9E2C0B;
        }

        .btn-secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 16px;
            border: 1px solid #E5D9CB;
            border-radius: 10px;
            background: #fff;
            color: #715D4D;
            font-size: 13px;
            font-weight: 700;
            transition: all .15s ease;
        }

        .btn-secondary:hover {
            border-color: #BD360D;
            color: #BD360D;
        }

        .btn-danger {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 16px;
            border: 1px solid #F3C6C6;
            border-radius: 10px;
            background: #FFF5F5;
            color: #B42318;
            font-size: 13px;
            font-weight: 700;
            transition: all .15s ease;
        }

        .btn-danger:hover {
            background: #FDE8E8;
        }

        @media (max-width: 767px) {
            .sidebar {
                width: 100%;
                min-height: auto;
            }
        }
    </style>

    @stack('styles')
</head>

<body class="min-h-screen font-sans text-sajihangat-dark">

@php
    $adminName = auth()->user()->name ?? 'Admin SajiHangat';
    $adminEmail = auth()->user()->email ?? 'admin@vending.test';
@endphp

<div class="min-h-screen md:flex">

    @include('admin.partials.sidebar')

    <!-- MAIN CONTENT -->
    <main class="min-w-0 flex-1 p-4 sm:p-6 md:ml-[245px] md:p-8 lg:p-10">

        @if (session('success'))
            <div class="mb-6 flex items-start gap-3 rounded-xl border border-[#B7E4C7] bg-[#E7F7EC] px-4 py-3 text-sm font-semibold text-[#1E6B3A]">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mt-0.5 shrink-0">
                    <path d="M20 6 9 17l-5-5"/>
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-[#F3C6C6] bg-[#FFF5F5] px-4 py-3 text-sm text-[#B42318]">
                <p class="mb-1 font-bold">Ada data yang perlu diperbaiki:</p>
                <ul class="list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')

        <footer class="mt-8 flex flex-wrap items-center justify-between gap-2 border-t border-sajihangat-border pb-3 pt-5 text-[11px] text-sajihangat-muted">
            <p>&copy; {{ date('Y') }} SajiHangat. Sistem Manajemen Vending Machine.</p>
            <p>Dikembangkan untuk kebutuhan monitoring sistem.</p>
        </footer>

    </main>
</div>

@stack('scripts')

</body>
</html>
