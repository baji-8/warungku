
<x-app-layout>
    <div class="min-h-screen bg-gray-50 py-8 dark:bg-gray-950">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- Page Header --}}
            <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                        Dashboard
                    </h1>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                        Welcome back, {{ Auth::user()->name }}!
                        Manage your store prices easily.
                    </p>
                </div>

                <a href="{{ route('prices.index') }}"
                class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-900">
                Manage Price
            </a>
            </div>

            {{-- Statistics --}}
            <div class="mb-8 grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">

                {{-- Total Products --}}
                <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
                            Total Products
                        </p>
                        <div class="rounded-lg bg-indigo-50 p-2.5 dark:bg-indigo-500/10">
                            <svg class="h-5 w-5 text-indigo-600 dark:text-indigo-400"
                                 fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                        </div>
                    </div>
                    <p class="mt-4 text-3xl font-bold text-gray-900 dark:text-white">
                        {{ number_format($totalProducts) }}
                    </p>
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                        Product data coming soon
                    </p>
                </div>

                {{-- Total Categories --}}
                <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
                            Total Categories
                        </p>
                        <div class="rounded-lg bg-blue-50 p-2.5 dark:bg-blue-500/10">
                            <svg class="h-5 w-5 text-blue-600 dark:text-blue-400"
                                 fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </div>
                    </div>
                    <p class="mt-4 text-3xl font-bold text-gray-900 dark:text-white">
                        {{ number_format($totalCategories) }}
                    </p>
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                        Category statistics coming soon
                    </p>
                </div>

                {{-- Price Updates --}}
                <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
                            Price Updates
                        </p>
                        <div class="rounded-lg bg-amber-50 p-2.5 dark:bg-amber-500/10">
                            <svg class="h-5 w-5 text-amber-600 dark:text-amber-400"
                                 fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                    <p class="mt-4 text-3xl font-bold text-gray-900 dark:text-white">
                        {{ number_format($priceUpdates) }}
                    </p>
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                        Price history coming soon
                    </p>
                </div>

                {{-- Latest Prices --}}
                <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
                            Latest Prices
                        </p>
                        <div class="rounded-lg bg-green-50 p-2.5 dark:bg-green-500/10">
                            <svg class="h-5 w-5 text-green-600 dark:text-green-400"
                                 fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8V6m0 2v8m0 0v2m0-10a3 3 0 100-6 3 3 0 000 6z" />
                            </svg>
                        </div>
                    </div>
                    <p class="mt-4 text-3xl font-bold text-gray-900 dark:text-white">
                        {{ number_format($latestPrices) }}
                    </p>
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                        Price information coming soon
                    </p>
                </div>

            </div>

            {{-- Welcome Section --}}
            <div class="mb-8 overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="p-6 sm:p-8">
                    <div class="flex flex-col gap-5 sm:flex-row sm:items-center">
                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-indigo-100 dark:bg-indigo-500/20">
                            <svg class="h-7 w-7 text-indigo-600 dark:text-indigo-400"
                                 fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M3 9l2-6h18l2 6M5 9v11h14V9M3 9h18" />
                            </svg>
                        </div>

                        <div>
                            <h2 class="text-lg font-bold text-gray-900 dark:text-white">
                                Welcome to WarungKu!
                            </h2>
                            <p class="mt-1 max-w-2xl text-sm leading-6 text-gray-600 dark:text-gray-400">
                                Your simple store price management system.
                                Keep product information organized and find the latest
                                selling prices whenever you need them.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Quick Access --}}
            <div>
                <h2 class="mb-4 text-lg font-bold text-gray-900 dark:text-white">
                    Quick Access
                </h2>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                    {{-- Manage Categories --}}
                    <a href="{{ route('categories.index') }}"
                       class="group rounded-xl border border-gray-200 bg-white p-6 shadow-sm transition hover:border-indigo-300 hover:shadow-md dark:border-gray-700 dark:bg-gray-800 dark:hover:border-indigo-500">

                        <div class="flex items-center justify-between">
                            <div class="rounded-lg bg-indigo-50 p-3 dark:bg-indigo-500/10">
                                <svg class="h-6 w-6 text-indigo-600 dark:text-indigo-400"
                                     fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          stroke-width="2"
                                          d="M4 6h16M4 12h16M4 18h16" />
                                </svg>
                            </div>

                            <svg class="h-5 w-5 text-gray-400 transition group-hover:translate-x-1 group-hover:text-indigo-600"
                                 fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </div>

                        <h3 class="mt-4 font-semibold text-gray-900 dark:text-white">
                            Manage Categories
                        </h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            Organize your products into different categories.
                        </p>
                    </a>

                    {{-- Manage Products --}}
                    <a href="{{ route('products.index') }}"
                       class="group rounded-xl border border-gray-200 bg-white p-6 shadow-sm transition hover:border-indigo-300 hover:shadow-md dark:border-gray-700 dark:bg-gray-800 dark:hover:border-indigo-500">

                        <div class="flex items-center justify-between">
                            <div class="rounded-lg bg-blue-50 p-3 dark:bg-blue-500/10">
                                <svg class="h-6 w-6 text-blue-600 dark:text-blue-400"
                                     fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          stroke-width="2"
                                          d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                </svg>
                            </div>

                            <svg class="h-5 w-5 text-gray-400 transition group-hover:translate-x-1 group-hover:text-indigo-600"
                                 fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </div>

                        <h3 class="mt-4 font-semibold text-gray-900 dark:text-white">
                            Manage Products
                        </h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            Add, edit, and manage your store products.
                        </p>
                    </a>

                    {{-- Product Search --}}
                    <a href="{{ route('product-search.index') }}"
                       class="group rounded-xl border border-gray-200 bg-white p-6 shadow-sm transition hover:border-indigo-300 hover:shadow-md dark:border-gray-700 dark:bg-gray-800 dark:hover:border-indigo-500">

                        <div class="flex items-center justify-between">
                            <div class="rounded-lg bg-green-50 p-3 dark:bg-green-500/10">
                                <svg class="h-6 w-6 text-green-600 dark:text-green-400"
                                     fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <circle cx="11" cy="11" r="7" />
                                    <path stroke-linecap="round" d="m16 16 4 4" />
                                </svg>
                            </div>

                            <svg class="h-5 w-5 text-gray-400 transition group-hover:translate-x-1 group-hover:text-indigo-600"
                                 fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </div>

                        <h3 class="mt-4 font-semibold text-gray-900 dark:text-white">
                            Product Search
                        </h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            Quickly find products and check their latest selling prices.
                        </p>
                    </a>

                    {{-- Quick Add --}}
                    <a href="{{ route('quick-add.index') }}"
                       class="group rounded-xl border border-indigo-200 bg-indigo-50 p-6 shadow-sm transition hover:border-indigo-400 hover:shadow-md dark:border-indigo-500/30 dark:bg-indigo-500/10 dark:hover:border-indigo-400">

                        <div class="flex items-center justify-between">
                            <div class="rounded-lg bg-indigo-100 p-3 dark:bg-indigo-500/20">
                                <svg class="h-6 w-6 text-indigo-600 dark:text-indigo-400"
                                     fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          stroke-width="2"
                                          d="M12 5v14m-7-7h14" />
                                </svg>
                            </div>

                            <svg class="h-5 w-5 text-indigo-400 transition group-hover:translate-x-1 group-hover:text-indigo-600 dark:text-indigo-300"
                                 fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </div>

                        <h3 class="mt-4 font-semibold text-indigo-900 dark:text-indigo-200">
                            Quick Add
                        </h3>
                        <p class="mt-1 text-sm text-indigo-700 dark:text-indigo-300">
                            Quickly add a product or update its price using simple input, such as 15k.
                        </p>
                    </a>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>
