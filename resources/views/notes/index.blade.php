@extends('layouts.app')

@section('title', 'Knowledge Hub')

@section('content')
    <div class="mb-10">
        <!-- Header with advanced controls -->
        <div class="flex flex-col space-y-4 md:space-y-0 md:flex-row md:items-center md:justify-between mb-8">
            <div>
                <h1 class="text-3xl font-extrabold text-gray-900 dark:text-white tracking-tight">Knowledge Hub</h1>
                <p class="mt-2 text-sm text-gray-500 dark:text-gray-400 flex items-center">
                    <span class="flex items-center">
                        <x-heroicon-o-sparkles class="h-4 w-4 mr-1.5 text-blue-500" />
                        <span>{{ $notes->total() }} curated notes</span>
                    </span>
                    <span class="mx-2">•</span>
                    <span class="flex items-center">
                        <x-heroicon-o-bookmark class="h-4 w-4 mr-1.5 text-yellow-500" />
                        <span>{{ $pinnedCount }} pinned</span>
                    </span>
                </p>
            </div>

            <div class="flex flex-col space-y-3 sm:space-y-0 sm:flex-row sm:space-x-3">
                <!-- Advanced Search & Filter -->
                <div class="relative flex items-center">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <x-heroicon-o-magnifying-glass class="h-4 w-4 text-gray-400" />
                    </div>
                    <input type="text" id="search-notes" placeholder="Search notes..."
                        class="block w-full pl-10 pr-3 py-2.5 rounded-xl border-0 bg-white dark:bg-gray-800 text-gray-900 dark:text-white shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-600 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blue-500 text-sm leading-6 transition-all duration-150">
                </div>

                <div class="relative w-full sm:w-48">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <x-heroicon-o-tag class="h-4 w-4 text-gray-400" />
                    </div>
                    <select id="filter-category"
                        class="block w-full appearance-none bg-white dark:bg-gray-800 rounded-xl border-0 py-2.5 pl-10 pr-10 text-gray-900 dark:text-white shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-600 focus:ring-2 focus:ring-blue-500 text-sm leading-6 transition-all duration-150">
                        <option value="">All Categories</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(request('category') == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                        <x-heroicon-o-chevron-down class="h-4 w-4 text-gray-400" />
                    </div>
                </div>

                <a href="{{ route('notes.create') }}"
                    class="flex items-center justify-center space-x-2 px-4 py-2.5 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 rounded-xl shadow-sm text-sm font-medium text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-all duration-150 transform hover:scale-[1.02]">
                    <x-heroicon-o-plus class="h-5 w-5" />
                    <span>New Note</span>
                </a>
            </div>
        </div>

        <!-- Stats Overview -->
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4 mb-8">
            <div
                class="bg-gradient-to-br from-blue-50 to-blue-100 dark:from-blue-900/30 dark:to-blue-800/20 rounded-2xl p-5 shadow-sm border border-blue-100 dark:border-blue-900/50">
                <div class="flex items-center space-x-3">
                    <div class="p-2 rounded-lg bg-blue-100 dark:bg-blue-900/50">
                        <x-heroicon-o-document-text class="h-6 w-6 text-blue-600 dark:text-blue-400" />
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Notes</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $notes->total() }}</p>
                    </div>
                </div>
            </div>

            <div
                class="bg-gradient-to-br from-yellow-50 to-yellow-100 dark:from-yellow-900/30 dark:to-yellow-800/20 rounded-2xl p-5 shadow-sm border border-yellow-100 dark:border-yellow-900/50">
                <div class="flex items-center space-x-3">
                    <div class="p-2 rounded-lg bg-yellow-100 dark:bg-yellow-900/50">
                        <x-heroicon-o-bookmark class="h-6 w-6 text-yellow-600 dark:text-yellow-400" />
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Pinned</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $pinnedCount }}</p>
                    </div>
                </div>
            </div>

            <div
                class="bg-gradient-to-br from-green-50 to-green-100 dark:from-green-900/30 dark:to-green-800/20 rounded-2xl p-5 shadow-sm border border-green-100 dark:border-green-900/50">
                <div class="flex items-center space-x-3">
                    <div class="p-2 rounded-lg bg-green-100 dark:bg-green-900/50">
                        <x-heroicon-o-check-circle class="h-6 w-6 text-green-600 dark:text-green-400" />
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Completed</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $completedCount }}</p>
                    </div>
                </div>
            </div>

            <div
                class="bg-gradient-to-br from-purple-50 to-purple-100 dark:from-purple-900/30 dark:to-purple-800/20 rounded-2xl p-5 shadow-sm border border-purple-100 dark:border-purple-900/50">
                <div class="flex items-center space-x-3">
                    <div class="p-2 rounded-lg bg-purple-100 dark:bg-purple-900/50">
                        <x-heroicon-o-archive-box class="h-6 w-6 text-purple-600 dark:text-purple-400" />
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Archived</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $archivedCount }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Notes Grid -->
        @if ($notes->isNotEmpty())
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                @foreach ($notes as $note)
                    <div
                        class="group relative rounded-2xl bg-white dark:bg-gray-800 p-6 shadow-sm hover:shadow-lg border border-gray-100 dark:border-gray-700 transition-all duration-300 hover:-translate-y-1">
                        <!-- Pinned Badge -->
                        @if ($note->is_pinned)
                            <div class="absolute top-4 right-4">
                                <span
                                    class="inline-flex items-center rounded-full bg-yellow-50 dark:bg-yellow-900/20 px-2.5 py-0.5 text-xs font-medium text-yellow-800 dark:text-yellow-200">
                                    <x-heroicon-o-map-pin class="h-3.5 w-3.5 mr-1" />
                                    Pinned
                                </span>
                            </div>
                        @endif

                        <!-- Note Content -->
                        <div class="flex flex-col h-full">
                            <!-- Category Tag -->
                            @if ($note->category)
                                <div class="mb-3">
                                    <span
                                        class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium capitalize"
                                        style="background-color: {{ $note->category->color }}20; color: {{ $note->category->color }};">
                                        {{ $note->category->name }}
                                    </span>
                                </div>
                            @endif

                            <!-- Title -->
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2 line-clamp-2">
                                <a href="{{ route('notes.show', $note) }}"
                                    class="hover:text-blue-600 dark:hover:text-blue-400 transition-colors duration-150 after:absolute after:inset-0">
                                    {{ $note->title }}
                                </a>
                            </h3>

                            <!-- Content Preview -->
                            <p class="text-sm text-gray-600 dark:text-gray-300 line-clamp-3 mb-4 flex-1">
                                {{ $note->content }}
                            </p>

                            <!-- Footer -->
                            <div class="mt-auto pt-4 border-t border-gray-100 dark:border-gray-700">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center space-x-2">
                                        <span class="text-xs text-gray-500 dark:text-gray-400">
                                            {{ $note->created_at->diffForHumans() }}
                                        </span>
                                    </div>

                                    <!-- Action Buttons -->
                                    <div
                                        class="flex items-center space-x-1 opacity-0 group-hover:opacity-100 transition-opacity duration-200">
                                        <button
                                            class="p-1.5 text-gray-400 hover:text-blue-500 dark:hover:text-blue-400 rounded-full hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors duration-150 tooltip"
                                            data-tooltip="Edit">
                                            <x-heroicon-o-pencil-square class="h-5 w-5" />
                                        </button>
                                        <button
                                            class="p-1.5 text-gray-400 hover:text-yellow-500 dark:hover:text-yellow-400 rounded-full hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors duration-150 tooltip"
                                            data-tooltip="Pin">
                                            <x-heroicon-o-bookmark class="h-5 w-5" />
                                        </button>
                                        <form action="{{ route('notes.destroy', $note) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="p-1.5 text-gray-400 hover:text-red-500 dark:hover:text-red-400 rounded-full hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors duration-150 tooltip"
                                                data-tooltip="Delete"
                                                onclick="return confirm('Are you sure you want to delete this note?')">
                                                <x-heroicon-o-trash class="h-5 w-5" />
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <!-- Empty State -->
            <div class="mt-16 text-center">
                <div class="mx-auto max-w-md px-4">
                    <div
                        class="rounded-2xl bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-800 dark:to-gray-900/50 p-8 shadow-sm border border-dashed border-gray-300 dark:border-gray-600">
                        <div
                            class="mx-auto h-24 w-24 flex items-center justify-center rounded-full bg-blue-50 dark:bg-blue-900/20">
                            <x-heroicon-o-sparkles class="h-12 w-12 text-blue-500 dark:text-blue-400" />
                        </div>
                        <h3 class="mt-6 text-lg font-medium text-gray-900 dark:text-white">Your knowledge hub awaits</h3>
                        <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                            Capture ideas, organize thoughts, and build your personal knowledge base.
                        </p>
                        <div class="mt-6">
                            <a href="{{ route('notes.create') }}"
                                class="inline-flex items-center rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 px-5 py-2.5 text-sm font-medium text-white shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-all duration-150 transform hover:scale-[1.02]">
                                <x-heroicon-o-plus class="mr-2 h-5 w-5" />
                                Create your first note
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Pagination -->
        @if ($notes->hasPages())
            <div class="mt-10">
                {{ $notes->onEachSide(1)->links('vendor.pagination.advanced') }}
            </div>
        @endif
    </div>
@endsection

@push('scripts')
    <script>
        // Category filter
        document.getElementById('filter-category').addEventListener('change', function() {
            const url = new URL(window.location.href);
            if (this.value) {
                url.searchParams.set('category', this.value);
            } else {
                url.searchParams.delete('category');
            }
            window.location.href = url.toString();
        });

        // Search functionality with debounce
        let searchTimeout;
        document.getElementById('search-notes').addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                const url = new URL(window.location.href);
                if (this.value) {
                    url.searchParams.set('search', this.value);
                } else {
                    url.searchParams.delete('search');
                }
                window.location.href = url.toString();
            }, 500);
        });

        // Initialize tooltips
        document.querySelectorAll('.tooltip').forEach(el => {
            new Tooltip(el, {
                placement: 'top',
                trigger: 'hover',
                animation: 'fade',
                delay: 100
            });
        });
    </script>
@endpush

@push('styles')
    <style>
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        ::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #555;
        }

        .dark ::-webkit-scrollbar-track {
            background: #1f2937;
        }

        .dark ::-webkit-scrollbar-thumb {
            background: #4b5563;
        }

        .dark ::-webkit-scrollbar-thumb:hover {
            background: #6b7280;
        }

        /* Smooth transitions */
        .transition-all {
            transition-property: all;
            transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Card hover effect */
        .group:hover .group-hover\:scale-\[1\.02\] {
            transform: scale(1.02);
        }
    </style>
@endpush
