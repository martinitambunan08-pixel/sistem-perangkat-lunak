<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | SajiHangat</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['DM Sans', 'sans-serif'],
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
                        }
                    }
                }
            }
        }
    </script>
</head>

<body class="flex min-h-screen items-center justify-center bg-sajihangat-background px-4 py-8 font-sans text-sajihangat-dark">

    <main class="w-full max-w-md">
        <div class="rounded-2xl border border-sajihangat-border bg-white p-6 shadow-[0_8px_35px_rgba(67,42,24,0.06)] sm:p-8">

            {{-- Logo dan identitas --}}
            <div class="mb-7 text-center">
                <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-sajihangat-primary shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         viewBox="0 0 64 64"
                         fill="none"
                         class="h-9 w-9"
                         aria-hidden="true">
                        <path d="M15 34H42C42 45 35 51 28 51C21 51 15 44 15 34Z"
                              stroke="white" stroke-width="3.5" stroke-linejoin="round"/>
                        <path d="M12 34H45" stroke="white" stroke-width="3.5" stroke-linecap="round"/>
                        <path d="M22 25C18 21 26 19 22 14" stroke="white" stroke-width="3" stroke-linecap="round"/>
                        <path d="M30 25C26 21 34 19 30 14" stroke="white" stroke-width="3" stroke-linecap="round"/>
                        <path d="M38 25C34 21 42 19 38 14" stroke="white" stroke-width="3" stroke-linecap="round"/>
                        <path d="M43 31L49 10C50 7 54 8 55 11" stroke="white" stroke-width="3.5" stroke-linecap="round"/>
                    </svg>
                </div>

                <span class="inline-block rounded-full bg-[#F8EBDD] px-3 py-1 text-[10px] font-extrabold uppercase tracking-[1.5px] text-sajihangat-primary">
                    Portal Manajemen Mesin
                </span>

                <h1 class="mt-4 text-2xl font-extrabold tracking-tight">
                    Login Admin
                </h1>

                <p class="mt-2 text-sm leading-6 text-sajihangat-muted">
                    Masuk untuk mengelola menu harian, stok makanan, dan monitoring mesin SajiHangat.
                </p>
            </div>

            {{-- Pesan kesalahan --}}
            @if ($errors->any())
                <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
                    <p class="mb-2 font-bold">Login belum berhasil.</p>
                    <ul class="list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Form login --}}
            <form method="POST" action="{{ route('admin.login.submit') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="mb-2 block text-sm font-bold text-sajihangat-dark">
                        Email Admin
                    </label>

                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="username"
                        placeholder="admin@vending.test"
                        class="w-full rounded-xl border border-[#E5D9CB] bg-[#FFFCF8] px-4 py-3 text-sm outline-none transition focus:border-sajihangat-primary focus:bg-white focus:ring-4 focus:ring-[#BD360D]/10"
                    >
                </div>

                <div>
                    <label for="password" class="mb-2 block text-sm font-bold text-sajihangat-dark">
                        Password
                    </label>

                    <div class="relative">
                        <input
                            id="password"
                            type="password"
                            name="password"
                            required
                            autocomplete="current-password"
                            placeholder="Masukkan password"
                            class="w-full rounded-xl border border-[#E5D9CB] bg-[#FFFCF8] py-3 pl-4 pr-12 text-sm outline-none transition focus:border-sajihangat-primary focus:bg-white focus:ring-4 focus:ring-[#BD360D]/10"
                        >

                        <button
                            type="button"
                            id="togglePassword"
                            aria-label="Tampilkan password"
                            aria-pressed="false"
                            aria-controls="password"
                            class="absolute inset-y-0 right-0 flex w-12 items-center justify-center rounded-r-xl text-sajihangat-muted transition hover:text-sajihangat-primary focus:outline-none focus:ring-2 focus:ring-inset focus:ring-sajihangat-primary"
                        >
                            {{-- Ikon mata --}}
                            <svg id="eyeIcon"
                                 xmlns="http://www.w3.org/2000/svg"
                                 width="21"
                                 height="21"
                                 viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.8"
                                 stroke-linecap="round"
                                 stroke-linejoin="round"
                                 aria-hidden="true">
                                <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>

                    <p id="passwordHint" class="mt-2 text-xs text-sajihangat-muted" aria-live="polite">
                        Password disembunyikan.
                    </p>
                </div>

                <button
                    type="submit"
                    class="flex w-full items-center justify-center gap-2 rounded-xl bg-sajihangat-primary px-4 py-3.5 text-sm font-extrabold text-white shadow-sm transition hover:bg-sajihangat-hover focus:outline-none focus:ring-4 focus:ring-[#BD360D]/20"
                >
                    Masuk ke Dashboard

                    <svg xmlns="http://www.w3.org/2000/svg"
                         width="18" height="18"
                         viewBox="0 0 24 24"
                         fill="none" stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         stroke-linejoin="round"
                         aria-hidden="true">
                        <path d="M5 12h14"/>
                        <path d="m12 5 7 7-7 7"/>
                    </svg>
                </button>
            </form>

            <div class="mt-7 border-t border-sajihangat-border pt-5 text-center">
                <p class="mb-3 text-xs text-sajihangat-muted">
                    Belum ingin masuk sebagai admin?
                </p>

                <a href="{{ route('customer.menu') }}"
                   class="inline-flex items-center justify-center rounded-xl border border-sajihangat-border px-4 py-2.5 text-sm font-bold text-sajihangat-primary transition hover:border-sajihangat-primary hover:bg-[#FFFCF8]">
                    Lihat Menu Customer
                </a>
            </div>
        </div>

        <p class="mt-5 text-center text-xs text-sajihangat-muted">
            &copy; {{ date('Y') }} SajiHangat · Sistem Manajemen Vending Machine
        </p>
    </main>

    <script>
        const passwordInput = document.getElementById('password');
        const togglePassword = document.getElementById('togglePassword');
        const eyeIcon = document.getElementById('eyeIcon');
        const passwordHint = document.getElementById('passwordHint');

        togglePassword.addEventListener('click', function () {
            const isHidden = passwordInput.type === 'password';

            passwordInput.type = isHidden ? 'text' : 'password';

            togglePassword.setAttribute(
                'aria-label',
                isHidden ? 'Sembunyikan password' : 'Tampilkan password'
            );

            togglePassword.setAttribute(
                'aria-pressed',
                isHidden ? 'true' : 'false'
            );

            passwordHint.textContent = isHidden
                ? 'Password sedang ditampilkan.'
                : 'Password disembunyikan.';

            if (isHidden) {
                eyeIcon.innerHTML = `
                    <path d="M3 3l18 18"/>
                    <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                    <path d="M9.9 5.2A10.8 10.8 0 0 1 12 5c6.4 0 10 7 10 7a15.8 15.8 0 0 1-4 4.7"/>
                    <path d="M6.2 6.2C3.5 8.1 2 12 2 12s3.6 7 10 7a10.6 10.6 0 0 0 4-.8"/>
                `;
            } else {
                eyeIcon.innerHTML = `
                    <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/>
                    <circle cx="12" cy="12" r="3"/>
                `;
            }
        });
    </script>
</body>
</html>