<div
    class="sticky top-0 z-20 flex h-16 flex-shrink-0 bg-white/80 dark:bg-gray-900/80 backdrop-blur-lg border-b border-gray-100 dark:border-gray-700 shadow-sm transition-colors duration-300">
    <!-- Mobile menu button -->
    <button type="button"
        class="border-r border-gray-200/50 dark:border-gray-700/50 px-4 text-gray-500 hover:text-gray-700 dark:hover:text-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 lg:hidden transition-colors duration-200"
        @click="mobileMenuOpen = true">
        <span class="sr-only">Open sidebar</span>
        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
        </svg>
    </button>

    <div class="flex flex-1 justify-between px-4">
        <!-- Search bar -->
        <div class="flex flex-1 items-center">
            <div class="flex w-full max-w-lg items-center md:ml-0">
                <div class="relative w-full">
                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                        <svg class="h-5 w-5 text-gray-400 dark:text-gray-500" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                        </svg>
                    </div>
                    <input id="search" name="search"
                        class="block w-full rounded-lg border-0 bg-white/50 dark:bg-gray-800/50 py-1.5 pl-10 pr-3 text-gray-900 dark:text-white ring-1 ring-inset ring-gray-300/50 dark:ring-gray-600/50 placeholder:text-gray-400 dark:placeholder:text-gray-500 focus:ring-2 focus:ring-inset focus:ring-blue-500 sm:text-sm sm:leading-6 shadow-inner transition-all duration-200"
                        placeholder="Search notes..." type="search"
                        x-on:input.debounce.500ms="search($event.target.value)">
                </div>
            </div>
        </div>

        <!-- Right side controls -->
        <div class="ml-4 flex items-center md:ml-6 space-x-3">
            <!-- Dark mode toggle -->
            <button type="button"
                class="flex h-9 w-9 items-center justify-center rounded-full bg-white/50 dark:bg-gray-800/50 text-gray-500 hover:text-gray-700 dark:hover:text-gray-300 hover:bg-gray-100/50 dark:hover:bg-gray-700/50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-all duration-200"
                @click="darkMode = !darkMode" title="Toggle dark mode">
                <span class="sr-only">Toggle dark mode</span>
                <template x-if="!darkMode">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z" />
                    </svg>
                </template>
                <template x-if="darkMode">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" />
                    </svg>
                </template>
            </button>

            <!-- Notifications dropdown -->
            <div class="relative" x-data="{ open: false }">
                <button @click="open = !open" type="button"
                    class="flex h-9 w-9 items-center justify-center rounded-full bg-white/50 dark:bg-gray-800/50 text-gray-500 hover:text-gray-700 dark:hover:text-gray-300 hover:bg-gray-100/50 dark:hover:bg-gray-700/50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-all duration-200 relative"
                    title="Notifications">
                    <span class="sr-only">View notifications</span>
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                    </svg>
                    <span
                        class="absolute top-1 right-1 block h-2.5 w-2.5 rounded-full bg-red-500 ring-2 ring-white dark:ring-gray-900"></span>
                </button>

                <div x-show="open" x-transition:enter="transition ease-out duration-100"
                    x-transition:enter-start="transform opacity-0 scale-95"
                    x-transition:enter-end="transform opacity-100 scale-100"
                    x-transition:leave="transition ease-in duration-75"
                    x-transition:leave-start="transform opacity-100 scale-100"
                    x-transition:leave-end="transform opacity-0 scale-95" @click.away="open = false"
                    class="absolute right-0 z-10 mt-2 w-72 origin-top-right divide-y divide-gray-100/20 dark:divide-gray-700/50 rounded-lg bg-white/90 dark:bg-gray-800/90 shadow-lg ring-1 ring-black/5 backdrop-blur-lg focus:outline-none"
                    role="menu">
                    <div class="px-4 py-3">
                        <p class="text-sm font-medium text-gray-900 dark:text-white">Notifications</p>
                    </div>
                    <div class="px-4 py-3">
                        <p class="text-center text-sm text-gray-500 dark:text-gray-400">No new notifications</p>
                    </div>
                    <div class="px-4 py-2">
                        <a href="#"
                            class="block text-center text-sm font-medium text-blue-600 dark:text-blue-400 hover:text-blue-500 dark:hover:text-blue-300 transition-colors duration-200">View
                            all</a>
                    </div>
                </div>
            </div>

            <!-- Profile dropdown -->
            <div class="relative" x-data="{ open: false }">
                <button @click="open = !open" type="button"
                    class="flex max-w-xs items-center rounded-full bg-white/50 dark:bg-gray-800/50 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-all duration-200 hover:ring-1 hover:ring-gray-300/50 dark:hover:ring-gray-600/50"
                    title="User menu">
                    <span class="sr-only">Open user menu</span>

                    {{-- Inisial Avatar --}}
                    <div
                        class="h-8 w-8 rounded-full bg-blue-600 text-white flex items-center justify-center font-semibold text-sm uppercase object-cover">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                </button>
                <div x-show="open" x-transition:enter="transition ease-out duration-100"
                    x-transition:enter-start="transform opacity-0 scale-95"
                    x-transition:enter-end="transform opacity-100 scale-100"
                    x-transition:leave="transition ease-in duration-75"
                    x-transition:leave-start="transform opacity-100 scale-100"
                    x-transition:leave-end="transform opacity-0 scale-95" @click.away="open = false"
                    class="absolute right-0 z-10 mt-2 w-48 origin-top-right rounded-lg bg-white/90 dark:bg-gray-800/90 shadow-lg ring-1 ring-black/5 backdrop-blur-lg focus:outline-none"
                    role="menu">
                    <div class="px-4 py-3">
                        <p class="text-sm text-gray-900 dark:text-white">Signed in as</p>
                        <p class="truncate text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ auth()->user()->email }}</p>
                    </div>
                    <div class="py-1">
                        <a href="{{ route('profile.show') }}"
                            class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100/50 dark:hover:bg-gray-700/50 transition-colors duration-200"
                            role="menuitem">Your Profile</a>
                    </div>
                    <div class="py-1">
                        <form method="POST" action="{{ route('logout') }}" role="none">
                            @csrf
                            <button type="submit"
                                class="block w-full px-4 py-2 text-left text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100/50 dark:hover:bg-gray-700/50 transition-colors duration-200"
                                role="menuitem">Sign out</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
