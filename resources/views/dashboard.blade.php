@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="space-y-8">
        <!-- Stats Cards -->
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
            <!-- Total Notes Card -->
            <div
                class="relative overflow-hidden rounded-xl bg-gradient-to-br from-blue-50 to-blue-100 dark:from-blue-900/40 dark:to-blue-900/80 p-6 shadow-lg transition-all duration-300 hover:shadow-xl hover:-translate-y-1">
                <div class="absolute -right-4 -top-4 h-24 w-24 rounded-full bg-blue-200/30 dark:bg-blue-800/20"></div>
                <div class="relative z-10 flex items-center">
                    <div
                        class="flex h-12 w-12 items-center justify-center rounded-lg bg-white/80 dark:bg-gray-800/80 shadow-sm backdrop-blur-sm">
                        <svg class="h-6 w-6 text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                        </svg>
                    </div>
                    <div class="ml-5">
                        <p class="text-sm font-medium text-blue-800/80 dark:text-blue-200/80">Total Notes</p>
                        <p class="mt-1 text-2xl font-semibold text-blue-900 dark:text-white">{{ $stats['total_notes'] }}</p>
                        <div class="mt-1 flex items-center text-xs text-blue-700 dark:text-blue-300">
                            <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8-8 8-4-4-6 6" />
                            </svg>
                            <span class="ml-1">+2.4% from last week</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pinned Notes Card -->
            <div
                class="relative overflow-hidden rounded-xl bg-gradient-to-br from-green-50 to-green-100 dark:from-green-900/40 dark:to-green-900/80 p-6 shadow-lg transition-all duration-300 hover:shadow-xl hover:-translate-y-1">
                <div class="absolute -right-4 -top-4 h-24 w-24 rounded-full bg-green-200/30 dark:bg-green-800/20"></div>
                <div class="relative z-10 flex items-center">
                    <div
                        class="flex h-12 w-12 items-center justify-center rounded-lg bg-white/80 dark:bg-gray-800/80 shadow-sm backdrop-blur-sm">
                        <svg class="h-6 w-6 text-green-600 dark:text-green-400" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M18.375 12.739l-7.693 7.693a4.5 4.5 0 0 1-6.364-6.364l10.94-10.94A3 3 0 1 1 19.5 7.372L8.552 18.32m.009-.01-.01.01m5.699-9.941-7.81 7.81a1.5 1.5 0 0 0 2.112 2.13" />
                        </svg>
                    </div>
                    <div class="ml-5">
                        <p class="text-sm font-medium text-green-800/80 dark:text-green-200/80">Pinned Notes</p>
                        <p class="mt-1 text-2xl font-semibold text-green-900 dark:text-white">{{ $stats['pinned_notes'] }}
                        </p>
                        <div class="mt-1 flex items-center text-xs text-green-700 dark:text-green-300">
                            <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8-8 8-4-4-6 6" />
                            </svg>
                            <span class="ml-1">+5.1% from last week</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Categories Card -->
            <div
                class="relative overflow-hidden rounded-xl bg-gradient-to-br from-amber-50 to-amber-100 dark:from-amber-900/40 dark:to-amber-900/80 p-6 shadow-lg transition-all duration-300 hover:shadow-xl hover:-translate-y-1">
                <div class="absolute -right-4 -top-4 h-24 w-24 rounded-full bg-amber-200/30 dark:bg-amber-800/20"></div>
                <div class="relative z-10 flex items-center">
                    <div
                        class="flex h-12 w-12 items-center justify-center rounded-lg bg-white/80 dark:bg-gray-800/80 shadow-sm backdrop-blur-sm">
                        <svg class="h-6 w-6 text-amber-600 dark:text-amber-400" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6Z" />
                        </svg>
                    </div>
                    <div class="ml-5">
                        <p class="text-sm font-medium text-amber-800/80 dark:text-amber-200/80">Categories</p>
                        <p class="mt-1 text-2xl font-semibold text-amber-900 dark:text-white">
                            {{ $stats['total_categories'] }}</p>
                        <div class="mt-1 flex items-center text-xs text-amber-700 dark:text-amber-300">
                            <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8-8 8-4-4-6 6" />
                            </svg>
                            <span class="ml-1">+1.2% from last week</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Weekly Notes Card -->
            <div
                class="relative overflow-hidden rounded-xl bg-gradient-to-br from-purple-50 to-purple-100 dark:from-purple-900/40 dark:to-purple-900/80 p-6 shadow-lg transition-all duration-300 hover:shadow-xl hover:-translate-y-1">
                <div class="absolute -right-4 -top-4 h-24 w-24 rounded-full bg-purple-200/30 dark:bg-purple-800/20"></div>
                <div class="relative z-10 flex items-center">
                    <div
                        class="flex h-12 w-12 items-center justify-center rounded-lg bg-white/80 dark:bg-gray-800/80 shadow-sm backdrop-blur-sm">
                        <svg class="h-6 w-6 text-purple-600 dark:text-purple-400" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                        </svg>
                    </div>
                    <div class="ml-5">
                        <p class="text-sm font-medium text-purple-800/80 dark:text-purple-200/80">Notes This Week</p>
                        <p class="mt-1 text-2xl font-semibold text-purple-900 dark:text-white">{{ $stats['weekly_notes'] }}
                        </p>
                        <div class="mt-1 flex items-center text-xs text-purple-700 dark:text-purple-300">
                            <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8-8 8-4-4-6 6" />
                            </svg>
                            <span class="ml-1">+8.7% from last week</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Notes Section -->
        <div
            class="overflow-hidden rounded-xl border border-gray-100 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-lg transition-all duration-300 hover:shadow-xl">
            <div
                class="px-6 py-5 border-b border-gray-100 dark:border-gray-700 flex items-center justify-between bg-gradient-to-r from-blue-50 to-purple-50 dark:from-gray-800 dark:to-gray-800/50">
                <div>
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Recent Notes</h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Your most recently created or updated notes</p>
                </div>
                <a href="{{ route('notes.index') }}"
                    class="inline-flex items-center rounded-full bg-white dark:bg-gray-700 px-4 py-2 text-sm font-medium text-blue-600 dark:text-blue-400 shadow-sm ring-1 ring-gray-200 dark:ring-gray-600 hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors duration-200">
                    View all
                    <svg class="ml-1 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                    </svg>
                </a>
            </div>
            <div class="divide-y divide-gray-100 dark:divide-gray-700">
                @forelse($recentNotes as $note)
                    <div class="group p-6 hover:bg-gray-50/50 dark:hover:bg-gray-700/50 transition-colors duration-200">
                        <div class="flex items-start justify-between">
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center space-x-2">
                                    <h3 class="text-base font-semibold text-gray-900 dark:text-white">
                                        <a href="{{ route('notes.show', $note) }}"
                                            class="hover:text-blue-600 dark:hover:text-blue-400 transition-colors duration-200">{{ $note->title }}</a>
                                    </h3>
                                    @if ($note->is_pinned)
                                        <span
                                            class="inline-flex items-center rounded-full bg-yellow-50 dark:bg-yellow-900/30 px-2 py-0.5 text-xs font-medium text-yellow-700 dark:text-yellow-400">
                                            <svg class="mr-1 h-3 w-3" fill="none" viewBox="0 0 24 24"
                                                stroke-width="2" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M18.375 12.739l-7.693 7.693a4.5 4.5 0 0 1-6.364-6.364l10.94-10.94A3 3 0 1 1 19.5 7.372L8.552 18.32m.009-.01-.01.01m5.699-9.941-7.81 7.81a1.5 1.5 0 0 0 2.112 2.13" />
                                            </svg>
                                            Pinned
                                        </span>
                                    @endif
                                </div>
                                <p class="mt-2 text-sm text-gray-600 dark:text-gray-300 line-clamp-2">{{ $note->content }}
                                </p>
                                <div
                                    class="mt-3 flex flex-wrap items-center gap-3 text-xs text-gray-500 dark:text-gray-400">
                                    <div class="flex items-center">
                                        <svg class="mr-1.5 h-3.5 w-3.5 flex-shrink-0" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                                        </svg>
                                        <span>{{ $note->created_at->format('M d, Y') }}</span>
                                    </div>
                                    @if ($note->category)
                                        <div class="flex items-center">
                                            <span class="mr-1.5 inline-block h-3 w-3 rounded-full"
                                                style="background-color: {{ $note->category->color }}"></span>
                                            <span>{{ $note->category->name }}</span>
                                        </div>
                                    @endif
                                    <div class="flex items-center">
                                        <svg class="mr-1.5 h-3.5 w-3.5 flex-shrink-0" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                        </svg>
                                        <span>{{ $note->created_at->diffForHumans() }}</span>
                                    </div>
                                </div>
                            </div>
                            <div
                                class="ml-4 flex-shrink-0 opacity-0 group-hover:opacity-100 transition-opacity duration-200">
                                <a href="{{ route('notes.edit', $note) }}"
                                    class="inline-flex items-center rounded-full p-1.5 text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-600 hover:text-gray-600 dark:hover:text-gray-200">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m5.231 13.481L15 17.25m-4.5-15H5.625c-.621 0-1.125.504-1.125 1.125v16.5c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Zm3.75 11.625a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                        </svg>
                        <h3 class="mt-2 text-sm font-semibold text-gray-900 dark:text-white">No recent notes</h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Get started by creating your first note.
                        </p>
                        <div class="mt-6">
                            <a href="{{ route('notes.create') }}"
                                class="inline-flex items-center rounded-md bg-gradient-to-r from-blue-600 to-purple-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:from-blue-500 hover:to-purple-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 transition-all duration-200">
                                <svg class="-ml-0.5 mr-1.5 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                </svg>
                                New Note
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Notes by Category Section -->
        <div
            class="overflow-hidden rounded-xl border border-gray-100 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-lg transition-all duration-300 hover:shadow-xl">
            <div
                class="px-6 py-5 border-b border-gray-100 dark:border-gray-700 bg-gradient-to-r from-green-50 to-blue-50 dark:from-gray-800 dark:to-gray-800/50">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Notes by Category</h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Organize your notes by categories</p>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @forelse($categoriesWithNotes as $category)
                        <div
                            class="relative overflow-hidden rounded-lg border border-gray-100 dark:border-gray-700 bg-white dark:bg-gray-800 p-5 shadow-sm transition-all duration-300 hover:shadow-md hover:-translate-y-1">
                            <div class="absolute -right-5 -top-5 h-16 w-16 rounded-full opacity-10"
                                style="background-color: {{ $category->color }}"></div>
                            <div class="relative z-10">
                                <div class="flex items-center">
                                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium"
                                        style="background-color: {{ $category->color }}20; color: {{ $category->color }};">
                                        {{ $category->name }}
                                    </span>
                                    <span
                                        class="ml-auto text-sm font-medium text-gray-900 dark:text-white">{{ $category->notes_count }}
                                        notes</span>
                                </div>
                                <div class="mt-4">
                                    <h3 class="text-sm font-semibold text-gray-900 dark:text-white">
                                        <a href="{{ route('categories.show', $category) }}"
                                            class="hover:text-blue-600 dark:hover:text-blue-400 transition-colors duration-200">
                                            <span class="absolute inset-0" aria-hidden="true"></span>
                                            View all notes
                                        </a>
                                    </h3>
                                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Click to see all notes in this
                                        category</p>
                                </div>
                                <div class="mt-4 flex justify-between text-xs text-gray-500 dark:text-gray-400">
                                    <span>Last updated: {{ $category->updated_at->format('M d') }}</span>
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="sm:col-span-2 lg:col-span-3">
                            <div
                                class="text-center rounded-lg border-2 border-dashed border-gray-300 dark:border-gray-600 p-12">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6Z" />
                                </svg>
                                <h3 class="mt-2 text-sm font-semibold text-gray-900 dark:text-white">No categories with
                                    notes</h3>
                                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Create a category and add some
                                    notes to see them here.</p>
                                <div class="mt-6">
                                    <a href="{{ route('categories.create') }}"
                                        class="inline-flex items-center rounded-md bg-gradient-to-r from-green-600 to-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:from-green-500 hover:to-blue-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-green-600 transition-all duration-200">
                                        <svg class="-ml-0.5 mr-1.5 h-5 w-5" fill="none" viewBox="0 0 24 24"
                                            stroke-width="2" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 4.5v15m7.5-7.5h-15" />
                                        </svg>
                                        New Category
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection