
<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-gray-50 dark:bg-gray-950 px-4 py-12 transition-colors duration-200">
        <div class="w-full max-w-md">

            {{-- Logo --}}
            <div class="mb-8 text-center">
                <a href="{{ url('/') }}" class="inline-flex items-center gap-3">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-600 text-xl font-bold text-white shadow-lg shadow-indigo-600/20">
                        W
                    </div>

                    <span class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white">
                        WarungKu
                    </span>
                </a>

                <h1 class="mt-8 text-2xl font-bold text-gray-900 dark:text-white">
                    Welcome back!
                </h1>

                <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                    Sign in to manage your store prices.
                </p>
            </div>

            {{-- Login Card --}}
            <div class="rounded-2xl border border-gray-200 bg-white p-8 shadow-sm dark:border-gray-800 dark:bg-gray-900">

                <x-auth-session-status
                    class="mb-4"
                    :status="session('status')"
                />

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    {{-- Email --}}
                    <div>
                        <x-input-label
                            for="email"
                            value="Email address"
                            class="font-medium text-gray-700 dark:text-gray-300"
                        />

                        <x-text-input
                            id="email"
                            class="mt-2 block w-full rounded-lg border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                            type="email"
                            name="email"
                            :value="old('email')"
                            required
                            autofocus
                            autocomplete="username"
                            placeholder="Enter your email"
                        />

                        <x-input-error
                            :messages="$errors->get('email')"
                            class="mt-2"
                        />
                    </div>

                    {{-- Password --}}
                    <div class="mt-5">
                        <x-input-label
                            for="password"
                            value="Password"
                            class="font-medium text-gray-700 dark:text-gray-300"
                        />

                        <x-text-input
                            id="password"
                            class="mt-2 block w-full rounded-lg border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                            type="password"
                            name="password"
                            required
                            autocomplete="current-password"
                            placeholder="Enter your password"
                        />

                        <x-input-error
                            :messages="$errors->get('password')"
                            class="mt-2"
                        />
                    </div>

                    {{-- Remember Me --}}
                    <div class="mt-5 flex items-center">
                        <label for="remember_me" class="inline-flex items-center">
                            <input
                                id="remember_me"
                                type="checkbox"
                                class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-800"
                                name="remember"
                            >

                            <span class="ms-2 text-sm text-gray-600 dark:text-gray-400">
                                Remember me
                            </span>
                        </label>
                    </div>

                    {{-- Login Button --}}
                    <div class="mt-7">
                        <x-primary-button class="w-full justify-center rounded-lg bg-indigo-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-indigo-700 focus:ring-indigo-500">
                            Log in
                        </x-primary-button>
                    </div>
                </form>
            </div>

            {{-- Back to Home --}}
            <div class="mt-5 text-center">
                <a
                    href="{{ url('/') }}"
                    class="text-sm text-gray-500 transition hover:text-indigo-600 dark:text-gray-400 dark:hover:text-indigo-400"
                >
                    &larr; Back to home
                </a>
            </div>

        </div>
    </div>
</x-guest-layout>
