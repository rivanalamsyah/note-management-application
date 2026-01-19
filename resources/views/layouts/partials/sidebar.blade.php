<div
    class="flex min-h-0 flex-1 flex-col bg-white/80 dark:bg-gray-900/80 backdrop-blur-lg border-r border-gray-100 dark:border-gray-700/50 transition-all duration-300 ease-in-out hover:shadow-lg">
    <div class="flex flex-1 flex-col overflow-y-auto pt-5 pb-4">
        <div class="flex flex-shrink-0 items-center px-4 group">
            {{-- <x-application-logo class="h-8 w-auto transition-transform duration-300 group-hover:scale-110" /> --}}
            <x-application-logo class="h-10 w-10 text-blue-600 dark:text-white" />
            <h1
                class="ml-3 text-xl font-bold text-gray-900 dark:text-white bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">
                My Daily Notes</h1>
        </div>

        <nav class="mt-8 flex-1 space-y-2 px-3">
            <x-nav.link href="{{ route('dashboard') }}" :active="request()->routeIs('dashboard')" class="group relative overflow-hidden">
                <span
                    class="absolute left-0 top-0 h-full w-1 bg-blue-500 opacity-0 transition-all duration-300 group-hover:opacity-100 group-[.active]:opacity-100"></span>
                <div
                    class="flex items-center p-3 rounded-lg transition-all duration-200 group-hover:bg-gray-100/50 dark:group-hover:bg-gray-700/50 group-[.active]:bg-gray-100 dark:group-[.active]:bg-gray-700">
                    <svg class="h-5 w-5 text-gray-500 dark:text-gray-400 group-hover:text-blue-500 dark:group-hover:text-blue-400 group-[.active]:text-blue-500 dark:group-[.active]:text-blue-400 transition-colors"
                        fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                    </svg>
                    <span
                        class="ml-3 text-gray-700 dark:text-gray-300 group-hover:text-gray-900 dark:group-hover:text-white group-[.active]:text-gray-900 dark:group-[.active]:text-white transition-colors">Dashboard</span>
                    <span
                        class="ml-auto opacity-0 group-hover:opacity-100 group-[.active]:opacity-100 transition-opacity">
                        <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                        </svg>
                    </span>
                </div>
            </x-nav.link>

            <x-nav.link href="{{ route('notes.index') }}" :active="request()->routeIs('notes.*')" class="group relative overflow-hidden">
                <span
                    class="absolute left-0 top-0 h-full w-1 bg-blue-500 opacity-0 transition-all duration-300 group-hover:opacity-100 group-[.active]:opacity-100"></span>
                <div
                    class="flex items-center p-3 rounded-lg transition-all duration-200 group-hover:bg-gray-100/50 dark:group-hover:bg-gray-700/50 group-[.active]:bg-gray-100 dark:group-[.active]:bg-gray-700">
                    <svg class="h-5 w-5 text-gray-500 dark:text-gray-400 group-hover:text-blue-500 dark:group-hover:text-blue-400 group-[.active]:text-blue-500 dark:group-[.active]:text-blue-400 transition-colors"
                        fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                    </svg>
                    <span
                        class="ml-3 text-gray-700 dark:text-gray-300 group-hover:text-gray-900 dark:group-hover:text-white group-[.active]:text-gray-900 dark:group-[.active]:text-white transition-colors">Notes</span>
                    <span
                        class="ml-auto opacity-0 group-hover:opacity-100 group-[.active]:opacity-100 transition-opacity">
                        <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                        </svg>
                    </span>
                </div>
            </x-nav.link>

            <x-nav.link href="{{ route('categories.index') }}" :active="request()->routeIs('categories.*')" class="group relative overflow-hidden">
                <span
                    class="absolute left-0 top-0 h-full w-1 bg-blue-500 opacity-0 transition-all duration-300 group-hover:opacity-100 group-[.active]:opacity-100"></span>
                <div
                    class="flex items-center p-3 rounded-lg transition-all duration-200 group-hover:bg-gray-100/50 dark:group-hover:bg-gray-700/50 group-[.active]:bg-gray-100 dark:group-[.active]:bg-gray-700">
                    <svg class="h-5 w-5 text-gray-500 dark:text-gray-400 group-hover:text-blue-500 dark:group-hover:text-blue-400 group-[.active]:text-blue-500 dark:group-[.active]:text-blue-400 transition-colors"
                        fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6Z" />
                    </svg>
                    <span
                        class="ml-3 text-gray-700 dark:text-gray-300 group-hover:text-gray-900 dark:group-hover:text-white group-[.active]:text-gray-900 dark:group-[.active]:text-white transition-colors">Categories</span>
                    <span
                        class="ml-auto opacity-0 group-hover:opacity-100 group-[.active]:opacity-100 transition-opacity">
                        <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                        </svg>
                    </span>
                </div>
            </x-nav.link>

            <x-nav.link href="{{ route('trash.index') }}" :active="request()->routeIs('trash.*')" class="group relative overflow-hidden">
                <span
                    class="absolute left-0 top-0 h-full w-1 bg-blue-500 opacity-0 transition-all duration-300 group-hover:opacity-100 group-[.active]:opacity-100"></span>
                <div
                    class="flex items-center p-3 rounded-lg transition-all duration-200 group-hover:bg-gray-100/50 dark:group-hover:bg-gray-700/50 group-[.active]:bg-gray-100 dark:group-[.active]:bg-gray-700">
                    <svg class="h-5 w-5 text-gray-500 dark:text-gray-400 group-hover:text-blue-500 dark:group-hover:text-blue-400 group-[.active]:text-blue-500 dark:group-[.active]:text-blue-400 transition-colors"
                        fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                    </svg>
                    <span
                        class="ml-3 text-gray-700 dark:text-gray-300 group-hover:text-gray-900 dark:group-hover:text-white group-[.active]:text-gray-900 dark:group-[.active]:text-white transition-colors">Trash</span>
                    <span
                        class="ml-auto opacity-0 group-hover:opacity-100 group-[.active]:opacity-100 transition-opacity">
                        <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                        </svg>
                    </span>
                </div>
            </x-nav.link>
        </nav>
    </div>

    <div class="flex flex-shrink-0 border-t border-gray-200/50 dark:border-gray-700/50 p-4 group">
        <a href="{{ route('profile.edit') }}"
            class="flex items-center w-full rounded-lg p-2 transition-all duration-200 hover:bg-gray-100/50 dark:hover:bg-gray-700/50">

            {{-- Inisial Avatar --}}
            <div class="flex-shrink-0 relative">
                <div
                    class="h-10 w-10 rounded-full bg-blue-600 text-white flex items-center justify-center font-semibold text-sm uppercase border-2 border-gray-200 dark:border-gray-600 transition-all duration-300 group-hover:border-blue-400">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <span
                    class="absolute bottom-0 right-0 block h-3 w-3 rounded-full bg-green-500 ring-2 ring-white dark:ring-gray-800"></span>
            </div>

            {{-- Nama dan link --}}
            <div class="ml-3 overflow-hidden">
                <p class="text-sm font-medium text-gray-700 dark:text-gray-300 truncate">{{ Auth::user()->name }}</p>
                <p
                    class="text-xs font-medium text-gray-500 dark:text-gray-400 truncate transition-colors group-hover:text-blue-500 dark:group-hover:text-blue-400">
                    View profile</p>
            </div>

            {{-- Icon Arrow --}}
            <svg class="ml-auto h-4 w-4 text-gray-400 opacity-0 group-hover:opacity-100 transition-opacity"
                fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
            </svg>
        </a>
    </div>
</div>
