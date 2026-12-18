
<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100">
                Quick Add
            </h2>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                Tambahkan produk atau perbarui harga dengan cepat.
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">

            {{-- Notifikasi sukses --}}
            @if (session('success'))
                <div class="mb-5 rounded-xl border border-green-200 bg-green-50 p-4 text-sm font-medium text-green-800 dark:border-green-900 dark:bg-green-950/40 dark:text-green-300">
                    {{ session('success') }}
                </div>
            @endif

            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900 sm:p-8">

                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                        Masukkan Nama Produk dan Harga
                    </h3>

                    <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                        Cukup ketik nama produk diikuti harganya.
                    </p>
                </div>

                <form action="{{ route('quick-add.parse') }}" method="POST">
                    @csrf

                    <label for="input" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Input Produk
                    </label>

                    <input
                        type="text"
                        name="input"
                        id="input"
                        value="{{ old('input') }}"
                        placeholder="Contoh: minyak goreng 15k"
                        autocomplete="off"
                        autofocus
                        class="block w-full rounded-xl border-gray-300 bg-white px-4 py-4 text-base text-gray-900 placeholder-gray-400 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-800 dark:text-white dark:placeholder-gray-500"
                    >

                    @error('input')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror

                    <div class="mt-5">
                        <button
                            type="submit"
                            class="inline-flex w-full items-center justify-center rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 sm:w-auto"
                        >
                            Proses Input
                        </button>
                    </div>
                </form>

                <div class="mt-8 rounded-xl bg-gray-50 p-5 dark:bg-gray-800/70">
                    <h4 class="text-sm font-semibold text-gray-800 dark:text-gray-100">
                        Contoh Format
                    </h4>

                    <div class="mt-3 space-y-2 text-sm text-gray-600 dark:text-gray-300">
                        <p>Minyak goreng 15k</p>
                        <p>Beras Ramos 15000</p>
                        <p>Indomie goreng 3.500</p>
                        <p>Gula pasir 18k</p>
                    </div>
                </div>

                {{-- Hasil parsing --}}
                @if (session('parsed_product'))
                    @php
                        $parsed = session('parsed_product');
                        $matchedProducts = $parsed['matched_products'] ?? collect();
                    @endphp

                    <div class="mt-6 rounded-xl border border-green-200 bg-green-50 p-5 dark:border-green-900 dark:bg-green-950/40">
                        <h4 class="font-semibold text-green-800 dark:text-green-300">
                            Hasil Parsing Berhasil
                        </h4>

                        <div class="mt-3 space-y-2 text-sm text-green-900 dark:text-green-200">
                            <p>
                                Nama Produk:
                                <strong>{{ $parsed['name'] }}</strong>
                            </p>

                            <p>
                                Harga Input:
                                <strong>
                                    Rp{{ number_format($parsed['price'], 0, ',', '.') }}
                                </strong>
                            </p>
                        </div>
                    </div>

                    {{-- Produk ditemukan --}}
                    @if ($matchedProducts->isNotEmpty())
                        <div class="mt-5 rounded-xl border border-indigo-200 bg-indigo-50 p-5 dark:border-indigo-900 dark:bg-indigo-950/40">
                            <h4 class="font-semibold text-indigo-800 dark:text-indigo-300">
                                Produk Ditemukan!
                            </h4>

                            @foreach ($matchedProducts as $product)
                                <div class="mt-4 rounded-lg bg-white p-4 dark:bg-gray-900">

                                    <p class="font-semibold text-gray-900 dark:text-white">
                                        {{ $product->name }}
                                    </p>

                                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                        Kategori: {{ $product->category?->name ?? 'Tanpa kategori' }}
                                    </p>

                                    <p class="text-sm text-gray-500 dark:text-gray-400">
                                        Satuan: {{ $product->unit }}
                                    </p>

                                    <div class="mt-3 grid grid-cols-2 gap-3">
                                        <div>
                                            <p class="text-xs text-gray-500 dark:text-gray-400">
                                                Harga Saat Ini
                                            </p>

                                            <p class="font-semibold text-gray-900 dark:text-white">
                                                Rp{{ number_format($product->current_price, 0, ',', '.') }}
                                            </p>
                                        </div>

                                        <div>
                                            <p class="text-xs text-gray-500 dark:text-gray-400">
                                                Harga Input
                                            </p>

                                            <p class="font-semibold text-indigo-600 dark:text-indigo-400">
                                                Rp{{ number_format($parsed['price'], 0, ',', '.') }}
                                            </p>
                                        </div>
                                    </div>

                                    {{-- Tombol konfirmasi perubahan harga --}}
                                    <form
                                        action="{{ route('quick-add.update-price') }}"
                                        method="POST"
                                        class="mt-5"
                                    >
                                        @csrf

                                        <input
                                            type="hidden"
                                            name="product_id"
                                            value="{{ $product->id }}"
                                        >

                                        <input
                                            type="hidden"
                                            name="price"
                                            value="{{ $parsed['price'] }}"
                                        >

                                        <button
                                            type="submit"
                                            onclick="return confirm('Yakin ingin memperbarui harga produk ini?')"
                                            class="w-full rounded-xl bg-indigo-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-indigo-700"
                                        >
                                            Konfirmasi Perubahan Harga
                                        </button>
                                    </form>

                                </div>
                            @endforeach
                        </div>

                    @else
                        {{-- Produk belum ditemukan --}}
                        <div class="mt-5 rounded-xl border border-amber-200 bg-amber-50 p-5 dark:border-amber-900 dark:bg-amber-950/40">
                            <h4 class="font-semibold text-amber-800 dark:text-amber-300">
                                Produk Belum Ditemukan
                            </h4>

                            <p class="mt-2 text-sm text-amber-800 dark:text-amber-200">
                                Produk ini belum ada di database. Nantinya kamu bisa melanjutkan
                                dengan mengisi satuan dan kategori sebelum menyimpan produk baru.
                            </p>
                        </div>
                    @endif
                @endif

            </div>
        </div>
    </div>
</x-app-layout>
