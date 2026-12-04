<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — Smart Vending Machine</title>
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
<body class="min-h-screen bg-vending-bg text-vending-dark flex items-center justify-center p-6">
    <div class="w-full max-w-md bg-white border border-amber-200/80 rounded-2xl p-8 shadow-sm">
        <div class="mb-6">
            <span class="inline-block text-xs uppercase tracking-wider font-bold text-vending-primary bg-vending-secondary px-3 py-1 rounded-full">
                Smart Vending Machine
            </span>
            <h1 class="text-2xl font-bold text-vending-dark mt-3">Login Admin</h1>
            <p class="text-sm text-slate-600 mt-1">Masuk untuk mengelola panel admin smart vending machine.</p>
        </div>

        @if ($errors->any())
            <div class="mb-5 rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium text-vending-dark mb-1.5">Email</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    placeholder="admin@vending.test"
                    class="w-full rounded-xl border border-slate-300 bg-vending-bg/50 px-4 py-2.5 text-sm text-vending-dark focus:border-vending-primary focus:bg-white focus:outline-none"
                >
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-vending-dark mb-1.5">Password</label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    placeholder="••••••••"
                    class="w-full rounded-xl border border-slate-300 bg-vending-bg/50 px-4 py-2.5 text-sm text-vending-dark focus:border-vending-primary focus:bg-white focus:outline-none"
                >
            </div>

            <button
                type="submit"
                class="w-full rounded-xl bg-vending-primary hover:bg-vending-hover text-white text-sm font-bold py-3 transition shadow-sm cursor-pointer"
            >
                Masuk ke Dashboard
            </button>
        </form>

        <div class="mt-6 pt-4 border-t border-amber-100 flex items-center justify-between text-xs text-slate-500">
            <span>Palet Tema: Warm Food</span>
            <a href="{{ route('customer.menu') }}" class="font-medium text-vending-primary hover:underline">
                Ke Halaman Menu
            </a>
        </div>
    </div>
</body>
</html>