
<x-app-layout>
    <div class="min-h-screen bg-gray-50 py-8 dark:bg-gray-950">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">

            {{-- Page Header --}}
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                    Price Management
                </h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Manage and update your product selling prices.
                </p>
            </div>

            {{-- Success Message --}}
            @if (session('success'))
                <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700 dark:border-emerald-500/20 dark:bg-emerald-500/10 dark:text-emerald-400">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Main Card --}}
            <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900">

                {{-- Search --}}
                <div class="border-b border-gray-200 p-5 dark:border-gray-800">
                    <form action="{{ route('prices.index') }}" method="GET"
                          class="flex flex-col gap-3 sm:flex-row">

                        <div class="flex-1">
                            <input
                                type="text"
                                name="search"
                                value="{{ $search }}"
                                placeholder="Search product name..."
                                class="w-full rounded-lg border-gray-300 text-sm text-gray-900 shadow-sm placeholder:text-gray-400 focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                            >
                        </div>

                        <div class="flex gap-2">
                            <button type="submit"
                                    class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700">
                                Search
                            </button>

                            @if ($search)
                                <a href="{{ route('prices.index') }}"
                                   class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800">
                                    Reset
                                </a>
                            @endif
                        </div>
                    </form>
                </div>

                {{-- Product Table --}}
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-800">
                        <thead class="bg-gray-50 dark:bg-gray-800/60">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                    No.
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                    Product
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                    Category
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                    Current Price
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                    Update Price
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100 bg-white dark:divide-gray-800 dark:bg-gray-900">
                            @forelse ($products as $product)
                                <tr class="transition hover:bg-gray-50 dark:hover:bg-gray-800/50">

                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500 dark:text-gray-400">
                                        {{ $products->firstItem() + $loop->index }}
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4">
                                        <div class="text-sm font-semibold text-gray-900 dark:text-white">
                                            {{ $product->name }}
                                        </div>
                                        <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                            {{ $product->unit }}
                                        </div>
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600 dark:text-gray-300">
                                        {{ $product->category?->name ?? '-' }}
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4">
                                        <span class="inline-flex rounded-lg bg-emerald-50 px-3 py-1.5 text-sm font-semibold text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400">
                                            Rp{{ number_format($product->current_price, 0, ',', '.') }}
                                        </span>
                                    </td>

                                    <td class="min-w-64 px-6 py-4">
                                        <form action="{{ route('prices.update', $product) }}"
                                              method="POST"
                                              class="flex items-center gap-2">
                                            @csrf
                                            @method('PATCH')

                                            <input
                                                type="number"
                                                name="price"
                                                min="0"
                                                step="1"
                                                required
                                                value="{{ $product->current_price }}"
                                                class="w-32 rounded-lg border-gray-300 text-sm text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                                            >

                                            <button type="submit"
                                                    class="whitespace-nowrap rounded-lg bg-indigo-600 px-3 py-2 text-xs font-semibold text-white transition hover:bg-indigo-700">
                                                Update
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-16 text-center">
                                        <h3 class="text-sm font-semibold text-gray-900 dark:text-white">
                                            No products found
                                        </h3>
                                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                            Add a product first to manage its selling price.
                                        </p>
                                        <a href="{{ route('products.create') }}"
                                           class="mt-4 inline-flex rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                                            Add Product
                                        </a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                @if ($products->hasPages())
                    <div class="border-t border-gray-200 px-5 py-4 dark:border-gray-800">
                        {{ $products->links() }}
                    </div>
                @endif

                {{-- Footer --}}
                @if ($products->total() > 0)
                    <div class="border-t border-gray-100 px-6 py-4 dark:border-gray-800">
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            Showing {{ $products->firstItem() }}
                            to {{ $products->lastItem() }}
                            of {{ $products->total() }} products
                        </p>
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>
