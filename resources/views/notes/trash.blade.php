@extends('layouts.app')

@section('title', 'Trash')

@section('content')
    <div class="container mx-auto px-4 py-8 sm:px-6 lg:px-8">
        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-6 mb-8">
            <h1 class="text-3xl sm:text-4xl font-bold tracking-tight text-gray-900 dark:text-white">
                🗑️ Trash
            </h1>

            @if ($notes->isNotEmpty())
                <form action="{{ route('trash.empty') }}" method="POST"
                    onsubmit="return confirm('Are you sure you want to permanently delete all notes in trash? This action cannot be undone.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full font-medium text-white bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 focus:ring-2 focus:ring-red-500 focus:outline-none transition transform hover:scale-105">
                        <x-heroicon-o-trash class="h-5 w-5" />
                        Empty Trash
                    </button>
                </form>
            @endif
        </div>

        {{-- Notes List --}}
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl overflow-hidden ring-1 ring-gray-200 dark:ring-gray-700">
            <div class="divide-y divide-gray-200 dark:divide-gray-700">
                @forelse($notes as $note)
                    <div class="p-6 md:p-8 transition hover:bg-gray-50 dark:hover:bg-gray-700 hover:shadow-sm">
                        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-6">
                            {{-- Note Content --}}
                            <div class="flex-1 min-w-0">
                                <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-1 truncate">
                                    {{ $note->title }}
                                </h2>
                                <p class="text-sm text-gray-600 dark:text-gray-300 line-clamp-3">
                                    {{ Str::limit(strip_tags($note->content), 200) }}
                                </p>

                                <div class="mt-3 flex flex-wrap gap-4 text-sm text-gray-500 dark:text-gray-400">
                                    <div class="flex items-center">
                                        <x-heroicon-o-calendar class="mr-1.5 h-4 w-4" />
                                        <span>Deleted on {{ $note->deleted_at->format('M d, Y') }}</span>
                                    </div>
                                    @if ($note->category)
                                        <div class="flex items-center">
                                            <span class="inline-block h-3 w-3 rounded-full mr-1.5"
                                                style="background-color: {{ $note->category->color }}"></span>
                                            <span>{{ $note->category->name }}</span>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            {{-- Action Buttons --}}
                            <div class="flex-shrink-0 flex space-x-2 mt-4 sm:mt-0">
                                {{-- Restore --}}
                                <form action="{{ route('trash.restore', $note->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                        class="p-2 rounded-full text-blue-500 hover:text-blue-600 dark:text-blue-400 dark:hover:text-blue-300 hover:bg-blue-50 dark:hover:bg-blue-900/40 focus:ring-2 focus:ring-blue-500 transition"
                                        title="Restore Note">
                                        <x-heroicon-o-arrow-path class="h-5 w-5 transform hover:rotate-45 transition" />
                                    </button>
                                </form>

                                {{-- Permanently Delete --}}
                                <form action="{{ route('trash.destroy', $note->id) }}" method="POST"
                                    onsubmit="return confirm('Are you sure you want to permanently delete this note?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="p-2 rounded-full text-red-500 hover:text-red-600 dark:text-red-400 dark:hover:text-red-300 hover:bg-red-50 dark:hover:bg-red-900/40 focus:ring-2 focus:ring-red-500 transition"
                                        title="Delete Permanently">
                                        <x-heroicon-o-trash class="h-5 w-5 transform hover:scale-110 transition" />
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    {{-- Empty State --}}
                    <div class="p-12 text-center flex flex-col items-center justify-center">
                        <x-heroicon-o-trash class="h-20 w-20 text-gray-300 dark:text-gray-600 mb-4" />
                        <h3 class="text-xl font-semibold text-gray-900 dark:text-white">Trash is empty</h3>
                        <p class="text-md text-gray-500 dark:text-gray-400">Deleted notes will appear here until permanently
                            removed.</p>
                    </div>
                @endforelse
            </div>

            {{-- Pagination --}}
            @if ($notes->hasPages())
                <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800">
                    {{ $notes->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
