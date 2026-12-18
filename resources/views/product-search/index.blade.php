
<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100">
                Product Search
            </h2>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                Cari produk dan lihat harga jual terbarunya.
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">

            {{-- Search Form --}}
            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900 sm:p-8">

                <form action="{{ route('product-search.index') }}" method="GET">
                    <label for="search" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Cari Nama Produk
                    </label>

                    <div class="flex flex-col gap-3 sm:flex-row">
                        <input
                            type="text"
                            name="search"
                            id="search"
                            value="{{ $search }}"
                            placeholder="Contoh: minyak goreng"
                            autocomplete="off"
                            autofocus
                            class="block w-full rounded-xl border-gray-300 bg-white px-4 py-3 text-base text-gray-900 placeholder-gray-400 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-800 dark:text-white dark:placeholder-gray-500"
                        >

                        <button
                            type="submit"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-indigo-700"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <circle cx="11" cy="11" r="7" />
                                <path stroke-linecap="round" d="m16 16 4 4" />
                            </svg>
                            Cari
                        </button>
                    </div>
                </form>

                {{-- Search Results --}}
                @if ($search !== '')
                    <div class="mt-8 border-t border-gray-200 pt-6 dark:border-gray-800">

                        <div class="mb-5 flex items-center justify-between">
                            <div>
                                <h3 class="font-semibold text-gray-900 dark:text-white">
                                    Hasil Pencarian
                                </h3>

                                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                    Kata kunci: "{{ $search }}"
                                </p>
                            </div>

                            <span class="rounded-full bg-indigo-50 px-3 py-1 text-sm font-medium text-indigo-700 dark:bg-indigo-500/10 dark:text-indigo-300">
                                {{ $products->count() }} produk
                            </span>
                        </div>

                        @forelse ($products as $product)
                            <div class="mb-3 rounded-xl border border-gray-200 p-4 transition hover:border-indigo-300 dark:border-gray-700 dark:hover:border-indigo-700 sm:p-5">

                                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

                                    <div>
                                        <h4 class="text-base font-semibold text-gray-900 dark:text-white">
                                            {{ $product->name }}
                                        </h4>

                                        <div class="mt-1 flex flex-wrap gap-x-3 gap-y-1 text-sm text-gray-500 dark:text-gray-400">
                                            <span>
                                                {{ $product->category?->name ?? 'Tanpa kategori' }}
                                            </span>

                                            <span>•</span>

                                            <span>{{ $product->unit }}</span>
                                        </div>
                                    </div>

                                    <div class="sm:text-right">
                                        <p class="text-xs text-gray-500 dark:text-gray-400">
                                            Harga Jual
                                        </p>

                                        <p class="text-xl font-bold text-indigo-600 dark:text-indigo-400">
                                            Rp{{ number_format($product->current_price, 0, ',', '.') }}
                                        </p>
                                    </div>

                                </div>
                            </div>
                        @empty
                            <div class="rounded-xl border border-dashed border-gray-300 p-8 text-center dark:border-gray-700">
                                <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-gray-100 dark:bg-gray-800">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <circle cx="11" cy="11" r="7" />
                                        <path stroke-linecap="round" d="m16 16 4 4" />
                                    </svg>
                                </div>

                                <h4 class="font-semibold text-gray-900 dark:text-white">
                                    Produk Tidak Ditemukan
                                </h4>

                                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                    Coba gunakan kata kunci lain.
                                </p>
                            </div>
                        @endforelse

                    </div>
                @else
                    <div class="mt-8 rounded-xl bg-gray-50 p-6 text-center dark:bg-gray-800/70">
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            Masukkan nama produk untuk melihat harga jual terbarunya.
                        </p>
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>
