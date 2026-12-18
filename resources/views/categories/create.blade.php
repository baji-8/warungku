
<x-app-layout>
    <div class="min-h-screen bg-gray-50 py-8 dark:bg-gray-950">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">

            {{-- Page Header --}}
            <div class="mb-8">
                <a href="{{ route('categories.index') }}"
                   class="inline-flex items-center gap-2 text-sm font-medium text-gray-500 transition hover:text-indigo-600 dark:text-gray-400 dark:hover:text-indigo-400">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                         stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                    Back to Categories
                </a>

                <h1 class="mt-4 text-2xl font-bold text-gray-900 dark:text-white">
                    Create Category
                </h1>

                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                    Add a new category to organize your store products.
                </p>
            </div>

            {{-- Form Card --}}
            <div class="rounded-xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">

                <form action="{{ route('categories.store') }}" method="POST">
                    @csrf

                    <div class="space-y-6 p-6 sm:p-8">

                        {{-- Category Name --}}
                        <div>
                            <label for="name"
                                   class="mb-2 block text-sm font-semibold text-gray-700 dark:text-gray-200">
                                Category Name
                                <span class="text-red-500">*</span>
                            </label>

                            <input
                                type="text"
                                name="name"
                                id="name"
                                value="{{ old('name') }}"
                                placeholder="e.g. Food, Beverages, Household"
                                required
                                autofocus
                                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 placeholder-gray-400 shadow-sm outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 dark:border-gray-600 dark:bg-gray-900 dark:text-white dark:placeholder-gray-500"
                            >

                            @error('name')
                                <p class="mt-2 text-sm text-red-600 dark:text-red-400">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Description --}}
                        <div>
                            <label for="description"
                                   class="mb-2 block text-sm font-semibold text-gray-700 dark:text-gray-200">
                                Description
                                <span class="font-normal text-gray-400">(Optional)</span>
                            </label>

                            <textarea
                                name="description"
                                id="description"
                                rows="4"
                                placeholder="Write a short description about this category..."
                                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 placeholder-gray-400 shadow-sm outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 dark:border-gray-600 dark:bg-gray-900 dark:text-white dark:placeholder-gray-500"
                            >{{ old('description') }}</textarea>

                            @error('description')
                                <p class="mt-2 text-sm text-red-600 dark:text-red-400">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                    </div>

                    {{-- Form Actions --}}
                    <div class="flex flex-col-reverse gap-3 rounded-b-xl border-t border-gray-200 bg-gray-50 px-6 py-4 dark:border-gray-700 dark:bg-gray-800/70 sm:flex-row sm:justify-end sm:px-8">

                        <a href="{{ route('categories.index') }}"
                           class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-5 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-100 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 dark:hover:bg-gray-600">
                            Cancel
                        </a>

                        <button type="submit"
                                class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800">
                            Save Category
                        </button>

                    </div>
                </form>

            </div>

            <p class="mt-4 text-xs text-gray-500 dark:text-gray-400">
                Note: Category names must be unique.
            </p>

        </div>
    </div>
</x-app-layout>
