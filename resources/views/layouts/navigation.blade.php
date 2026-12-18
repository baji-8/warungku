
<nav x-data="{
    open: false,
    userMenu: false,
    isDark: document.documentElement.classList.contains('dark'),
    toggleTheme() {
        this.isDark = !this.isDark;
        document.documentElement.classList.toggle('dark', this.isDark);
        localStorage.setItem('warungku-theme', this.isDark ? 'dark' : 'light');
    }
}"
     class="sticky top-0 z-50 border-b border-gray-200 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900">

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between">

            {{-- Brand --}}
            <div class="flex items-center gap-8">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5">
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-600 text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5"
                             fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M3 9l2-6h14l2 6M5 9v11h14V9M3 9h18M9 13h6" />
                        </svg>
                    </div>

                    <span class="text-xl font-bold tracking-tight text-gray-900 dark:text-white">
                        Warung<span class="text-indigo-600 dark:text-indigo-400">Ku</span>
                    </span>
                </a>

                {{-- Desktop Navigation --}}
                <div class="hidden items-center gap-1 sm:flex">
                    <a href="{{ route('dashboard') }}"
                       class="{{ request()->routeIs('dashboard')
                            ? 'bg-indigo-50 text-indigo-700 dark:bg-indigo-500/10 dark:text-indigo-300'
                            : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-gray-800 dark:hover:text-white' }}
                            rounded-lg px-4 py-2 text-sm font-medium transition">
                        Dashboard
                    </a>

                    <a href="{{ route('categories.index') }}"
                       class="{{ request()->routeIs('categories.*')
                            ? 'bg-indigo-50 text-indigo-700 dark:bg-indigo-500/10 dark:text-indigo-300'
                            : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-gray-800 dark:hover:text-white' }}
                            rounded-lg px-4 py-2 text-sm font-medium transition">
                        Categories
                    </a>

                    <a href="{{ route('products.index') }}"
                    class="{{ request()->routeIs('products.*')
                            ? 'bg-indigo-50 text-indigo-700 dark:bg-indigo-500/10 dark:text-indigo-300'
                            : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-gray-800 dark:hover:text-white' }}
                            rounded-lg px-4 py-2 text-sm font-medium transition">
                        Products
                    </a>

                    <a href="{{ route('price-histories.index') }}"
                    class="{{ request()->routeIs('price-histories.*')
                            ? 'bg-indigo-50 text-indigo-700 dark:bg-indigo-500/10 dark:text-indigo-300'
                            : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-gray-800 dark:hover:text-white' }}
                            rounded-lg px-4 py-2 text-sm font-medium transition">
                        Price History
                    </a>
                </div>
            </div>

            {{-- Desktop User Menu --}}
            {{-- Dark Mode Toggle - Desktop --}}
            <button
                type="button"
                @click="toggleTheme()"
                class="hidden sm:inline-flex items-center justify-center rounded-lg p-2.5 text-gray-600 transition hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-800"
                :title="isDark ? 'Switch to Light Mode' : 'Switch to Dark Mode'"
            >
                <svg x-show="!isDark" class="h-5 w-5" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        stroke-width="2"
                        d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79Z" />
                </svg>

                <svg x-show="isDark" class="h-5 w-5" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor">
                    <circle cx="12" cy="12" r="4" stroke-width="2" />
                    <path stroke-linecap="round" stroke-width="2"
                        d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42" />
                </svg>
            </button>
            <div class="relative hidden sm:block">
                <button @click="userMenu = !userMenu"
                        @click.outside="userMenu = false"
                        class="flex items-center gap-3 rounded-lg px-3 py-2 transition hover:bg-gray-100 dark:hover:bg-gray-800">

                    <div class="flex h-9 w-9 items-center justify-center rounded-full bg-indigo-100 text-sm font-bold text-indigo-700 dark:bg-indigo-500/20 dark:text-indigo-300">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>

                    <div class="text-left">
                        <p class="text-sm font-semibold text-gray-800 dark:text-white">
                            {{ Auth::user()->name }}
                        </p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            Administrator
                        </p>
                    </div>

                    <svg class="h-4 w-4 text-gray-500 dark:text-gray-400"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>

                {{-- Dropdown --}}
                <div x-show="userMenu"
                     x-transition
                     x-cloak
                     class="absolute right-0 mt-2 w-48 overflow-hidden rounded-xl border border-gray-200 bg-white py-1 shadow-lg dark:border-gray-700 dark:bg-gray-800">

                    <a href="{{ route('profile.edit') }}"
                       class="block px-4 py-2.5 text-sm text-gray-700 transition hover:bg-gray-50 dark:text-gray-200 dark:hover:bg-gray-700">
                        Profile
                    </a>

                    <div class="my-1 border-t border-gray-100 dark:border-gray-700"></div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="block w-full px-4 py-2.5 text-left text-sm text-red-600 transition hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-900/20">
                            Log Out
                        </button>
                    </form>
                </div>
            </div>

            {{-- Mobile Hamburger --}}
            <div class="flex items-center sm:hidden">
                <button @click="open = !open"
                        class="rounded-lg p-2 text-gray-600 transition hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-800">

                    <svg x-show="!open" class="h-6 w-6" fill="none"
                         viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>

                    <svg x-show="open" x-cloak class="h-6 w-6" fill="none"
                         viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

        </div>
    </div>

    {{-- Mobile Navigation --}}
    <div x-show="open"
         x-transition
         x-cloak
         class="border-t border-gray-200 bg-white px-4 pb-4 pt-3 dark:border-gray-800 dark:bg-gray-900 sm:hidden">

        <div class="space-y-1">
            <a href="{{ route('dashboard') }}"
               class="{{ request()->routeIs('dashboard')
                    ? 'bg-indigo-50 text-indigo-700 dark:bg-indigo-500/10 dark:text-indigo-300'
                    : 'text-gray-600 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-800' }}
                    block rounded-lg px-4 py-2.5 text-sm font-medium">
                Dashboard
            </a>

            <a href="{{ route('categories.index') }}"
               class="{{ request()->routeIs('categories.*')
                    ? 'bg-indigo-50 text-indigo-700 dark:bg-indigo-500/10 dark:text-indigo-300'
                    : 'text-gray-600 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-800' }}
                    block rounded-lg px-4 py-2.5 text-sm font-medium">
                Categories
            </a>

            <a href="{{ route('products.index') }}"
            class="{{ request()->routeIs('products.*')
                    ? 'bg-indigo-50 text-indigo-700 dark:bg-indigo-500/10 dark:text-indigo-300'
                    : 'text-gray-600 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-800' }}
                    block rounded-lg px-4 py-2.5 text-sm font-medium">
                Products
            </a>

            <a href="{{ route('price-histories.index') }}"
            class="{{ request()->routeIs('price-histories.*')
                    ? 'bg-indigo-50 text-indigo-700 dark:bg-indigo-500/10 dark:text-indigo-300'
                    : 'text-gray-600 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-800' }}
                    block rounded-lg px-4 py-2.5 text-sm font-medium">
                Price History
            </a>
        </div>

        <div class="mt-4 border-t border-gray-200 pt-4 dark:border-gray-700">
            <button
            type="button"
            @click="toggleTheme()"
            class="mb-4 flex w-full items-center justify-between rounded-lg px-4 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-800"
        >
            <span x-text="isDark ? 'Switch to Light Mode' : 'Switch to Dark Mode'"></span>

            <svg x-show="!isDark" class="h-5 w-5" fill="none"
                viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round"
                    stroke-width="2"
                    d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79Z" />
            </svg>

            <svg x-show="isDark" class="h-5 w-5" fill="none"
                viewBox="0 0 24 24" stroke="currentColor">
                <circle cx="12" cy="12" r="4" stroke-width="2" />
                <path stroke-linecap="round" stroke-width="2"
                    d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42" />
            </svg>
        </button>
            <div class="px-4">
                <p class="text-sm font-semibold text-gray-800 dark:text-white">
                    {{ Auth::user()->name }}
                </p>
                <p class="text-xs text-gray-500 dark:text-gray-400">
                    {{ Auth::user()->email }}
                </p>
            </div>

            <div class="mt-3 space-y-1">
                <a href="{{ route('profile.edit') }}"
                   class="block rounded-lg px-4 py-2.5 text-sm text-gray-600 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-800">
                    Profile
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="block w-full rounded-lg px-4 py-2.5 text-left text-sm text-red-600 hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-900/20">
                        Log Out
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>
