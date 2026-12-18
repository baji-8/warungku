<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>WarungKu - Simple Store Price Management</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet">

    <script>
        const savedTheme = localStorage.getItem('warungku-theme');

        if (savedTheme === 'dark') {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-gray-50 text-gray-900 dark:bg-gray-950 dark:text-gray-100">

    <div class="min-h-screen flex flex-col">

        {{-- Navigation --}}
        <header class="border-b border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
            <nav class="mx-auto flex max-w-7xl items-center justify-between px-6 py-5 lg:px-8">

                <a href="{{ url('/') }}" class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-600 text-lg font-bold text-white">
                        W
                    </div>

                    <span class="text-xl font-bold tracking-tight text-gray-900 dark:text-white">
                        WarungKu
                    </span>
                </a>

                <div class="flex items-center gap-3">
                    @auth
                        <a href="{{ route('dashboard') }}"
                           class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                           class="rounded-lg px-4 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-800">
                            Login
                        </a>
                    @endauth
                </div>

            </nav>
        </header>

        {{-- Main Content --}}
        <main class="flex flex-1 items-center justify-center px-6 py-16">

            <div class="mx-auto grid w-full max-w-7xl items-center gap-16 lg:grid-cols-2">

                {{-- Hero Text --}}
                <section>
                    <div class="mb-6 inline-flex items-center rounded-full border border-indigo-100 bg-indigo-50 px-4 py-2 text-sm font-medium text-indigo-700 dark:border-indigo-900 dark:bg-indigo-950/50 dark:text-indigo-300">
                        Simple Store Price Management
                    </div>

                    <h1 class="max-w-2xl text-4xl font-extrabold tracking-tight text-gray-900 sm:text-5xl lg:text-6xl dark:text-white">
                        Manage Your Store Prices
                        <span class="text-indigo-600 dark:text-indigo-400">
                            Easily.
                        </span>
                    </h1>

                    <p class="mt-6 max-w-xl text-lg leading-8 text-gray-600 dark:text-gray-400">
                        WarungKu membantu mengelola produk, mencari harga dengan cepat,
                        dan mencatat perubahan harga barang dalam satu aplikasi sederhana.
                    </p>

                    <div class="mt-9 flex flex-wrap items-center gap-4">
                        @auth
                            <a href="{{ route('dashboard') }}"
                               class="rounded-xl bg-indigo-600 px-7 py-3.5 text-sm font-semibold text-white shadow-lg shadow-indigo-600/20 transition hover:bg-indigo-700">
                                Open Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}"
                               class="rounded-xl bg-indigo-600 px-7 py-3.5 text-sm font-semibold text-white shadow-lg shadow-indigo-600/20 transition hover:bg-indigo-700">
                                Get Started
                            </a>
                        @endauth
                    </div>
                </section>

                {{-- Feature Preview --}}
                <section class="rounded-3xl border border-gray-200 bg-white p-6 shadow-xl shadow-gray-200/50 sm:p-8 dark:border-gray-800 dark:bg-gray-900 dark:shadow-none">

                    <div class="mb-8 flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
                                Welcome to
                            </p>
                            <h2 class="mt-1 text-2xl font-bold text-gray-900 dark:text-white">
                                WarungKu
                            </h2>
                        </div>

                        <div class="rounded-xl bg-indigo-50 p-3 dark:bg-indigo-950">
                            <svg class="h-7 w-7 text-indigo-600 dark:text-indigo-400"
                                 fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="1.8"
                                      d="M3 10h18M5 10V7l2-3h10l2 3v3M5 10v10h14V10M9 20v-6h6v6" />
                            </svg>
                        </div>
                    </div>

                    <div class="space-y-4">

                        <div class="flex items-center gap-4 rounded-2xl bg-gray-50 p-4 dark:bg-gray-800">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-indigo-100 text-indigo-600 dark:bg-indigo-950 dark:text-indigo-400">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <circle cx="11" cy="11" r="7" stroke-width="2"/>
                                    <path stroke-linecap="round" stroke-width="2" d="m16 16 4 4"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-900 dark:text-white">Quick Product Search</h3>
                                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                    Find product prices quickly.
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-4 rounded-2xl bg-gray-50 p-4 dark:bg-gray-800">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-emerald-600 dark:bg-emerald-950 dark:text-emerald-400">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          stroke-width="2" d="M12 5v14m-7-7h14"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-900 dark:text-white">Easy Product Management</h3>
                                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                    Organize products and categories.
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-4 rounded-2xl bg-gray-50 p-4 dark:bg-gray-800">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-amber-600 dark:bg-amber-950 dark:text-amber-400">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          stroke-width="2" d="M12 8v4l3 2m6-2a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-900 dark:text-white">Price History</h3>
                                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                    Keep track of previous prices.
                                </p>
                            </div>
                        </div>

                    </div>

                    <div class="mt-6 rounded-2xl border border-indigo-100 bg-indigo-50 p-5 dark:border-indigo-900 dark:bg-indigo-950/40">
                        <p class="text-sm font-medium text-indigo-700 dark:text-indigo-300">
                            Everything in one place.
                        </p>
                        <p class="mt-1 text-sm text-indigo-600 dark:text-indigo-400">
                            A simpler way to manage your neighborhood store.
                        </p>
                    </div>

                </section>

            </div>
        </main>

        {{-- Footer --}}
        <footer class="border-t border-gray-200 bg-white py-6 dark:border-gray-800 dark:bg-gray-900">
            <p class="text-center text-sm text-gray-500 dark:text-gray-400">
                © {{ date('Y') }} WarungKu. All rights reserved.
            </p>
        </footer>

    </div>

</body>
</html>
