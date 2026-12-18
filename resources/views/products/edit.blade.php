
<x-app-layout>
    <div class="min-h-screen bg-gray-50 py-8 dark:bg-gray-950">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">

            {{-- Page Header --}}
            <div class="mb-8">
                <a href="{{ route('products.index') }}"
                   class="text-sm font-medium text-indigo-600 hover:text-indigo-700 dark:text-indigo-400">
                    ← Back to Products
                </a>

                <h1 class="mt-4 text-2xl font-bold text-gray-900 dark:text-white">
                    Edit Product
                </h1>

                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                    Update your product information.
                </p>
            </div>

            {{-- Product Form --}}
            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">

                <form action="{{ route('products.update', $product) }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- Product Name --}}
                    <div class="mb-6">
                        <label for="name"
                               class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Product Name
                        </label>

                        <input
                            type="text"
                            name="name"
                            id="name"
                            value="{{ old('name', $product->name) }}"
                            required
                            class="w-full rounded-lg border-gray-300 text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                        >

                        @error('name')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Unit --}}
                    <div class="mb-6">
                        <label for="unit"
                               class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Unit / Size
                        </label>

                        <input
                            type="text"
                            name="unit"
                            id="unit"
                            value="{{ old('unit', $product->unit) }}"
                            required
                            class="w-full rounded-lg border-gray-300 text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                        >

                        @error('unit')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Category --}}
                    <div class="mb-6">
                        <label for="category_id"
                               class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Category
                        </label>

                        <select
                            name="category_id"
                            id="category_id"
                            class="w-full rounded-lg border-gray-300 text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                        >
                            <option value="">Select Category (Optional)</option>

                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>

                        @error('category_id')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Selling Price --}}
                    <div class="mb-6">
                        <label for="current_price"
                               class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Selling Price (Rp)
                        </label>

                        <input
                            type="number"
                            name="current_price"
                            id="current_price"
                            value="{{ old('current_price', $product->current_price) }}"
                            min="0"
                            step="1"
                            required
                            class="w-full rounded-lg border-gray-300 text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                        >

                        @error('current_price')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Description --}}
                    <div class="mb-6">
                        <label for="description"
                               class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Description (Optional)
                        </label>

                        <textarea
                            name="description"
                            id="description"
                            rows="4"
                            class="w-full rounded-lg border-gray-300 text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                        >{{ old('description', $product->description) }}</textarea>

                        @error('description')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Actions --}}
                    <div class="flex items-center justify-end gap-3">
                        <a href="{{ route('products.index') }}"
                           class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800">
                            Cancel
                        </a>

                        <button type="submit"
                                class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">
                            Update Product
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>
