
<x-app-layout>
    <div class="min-h-screen bg-gray-50 py-8 dark:bg-gray-950">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">

            {{-- Page Header --}}
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                        Price History
                    </h1>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Track all selling price changes for your products.
                    </p>
                </div>

                <a href="{{ route('products.index') }}"
                   class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">
                    Back to Products
                </a>
            </div>

            {{-- Main Card --}}
            <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900">

                {{-- Search --}}
                <div class="border-b border-gray-200 p-5 dark:border-gray-800">
                    <form action="{{ route('price-histories.index') }}" method="GET"
                          class="flex flex-col gap-3 sm:flex-row">

                        <div class="flex-1">
                            <input
                                type="text"
                                name="search"
                                value="{{ $search }}"
                                placeholder="Search by product name..."
                                class="w-full rounded-lg border-gray-300 text-sm text-gray-900 shadow-sm placeholder:text-gray-400 focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                            >
                        </div>

                        <div class="flex gap-2">
                            <button type="submit"
                                    class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700">
                                Search
                            </button>

                            @if ($search)
                                <a href="{{ route('price-histories.index') }}"
                                   class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800">
                                    Reset
                                </a>
                            @endif
                        </div>
                    </form>
                </div>

                {{-- Table --}}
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
                                    Selling Price
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                    Date & Time
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100 bg-white dark:divide-gray-800 dark:bg-gray-900">
                            @forelse ($priceHistories as $history)
                                <tr class="transition hover:bg-gray-50 dark:hover:bg-gray-800/50">
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500 dark:text-gray-400">
                                        {{ $priceHistories->firstItem() + $loop->index }}
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4">
                                        <div class="text-sm font-semibold text-gray-900 dark:text-white">
                                            {{ $history->product->name ?? 'Product deleted' }}
                                        </div>
                                        @if ($history->product)
                                            <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                                {{ $history->product->unit }}
                                            </div>
                                        @endif
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600 dark:text-gray-300">
                                        {{ $history->product?->category?->name ?? '-' }}
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4">
                                        <span class="inline-flex rounded-lg bg-emerald-50 px-3 py-1.5 text-sm font-semibold text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400">
                                            Rp{{ number_format($history->price, 0, ',', '.') }}
                                        </span>
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600 dark:text-gray-300">
                                        {{ $history->created_at?->format('d M Y, H:i') ?? '-' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-16 text-center">
                                        <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-gray-100 dark:bg-gray-800">
                                            <svg class="h-6 w-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                      d="M12 8v4l3 2m6-2a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                                            </svg>
                                        </div>

                                        <h3 class="mt-4 text-sm font-semibold text-gray-900 dark:text-white">
                                            No price history found
                                        </h3>

                                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                            Price records will appear here when products are created or updated.
                                        </p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                @if ($priceHistories->hasPages())
                    <div class="border-t border-gray-200 px-5 py-4 dark:border-gray-800">
                        {{ $priceHistories->links() }}
                    </div>
                @endif

                {{-- Footer --}}
                @if ($priceHistories->total() > 0)
                    <div class="border-t border-gray-100 px-6 py-4 dark:border-gray-800">
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            Showing {{ $priceHistories->firstItem() }}
                            to {{ $priceHistories->lastItem() }}
                            of {{ $priceHistories->total() }} price records
                        </p>
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>
